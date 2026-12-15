<?php

namespace App\Http\Controllers;

use App\Exports\TransactionExport;
use App\Model\Transaction;
use App\Model\TransactionKategori;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class FinanceController extends Controller
{
    /**
     * Folder penyimpanan lampiran pada disk "public".
     */
    const ATTACHMENT_DIR = 'transactions';

    /**
     * Jumlah transaksi per halaman.
     */
    const PER_PAGE = 25;

    /**
     * Preset rentang tanggal yang tersedia di filter bar.
     */
    const PRESETS = [
        'bulan-ini'   => 'Bulan Ini',
        'bulan-lalu'  => 'Bulan Lalu',
        '30-hari'     => '30 Hari Terakhir',
        'kuartal-ini' => 'Kuartal Ini',
        'tahun-ini'   => 'Tahun Ini',
    ];

    /**
     * Daftar transaksi kas masuk & keluar beserta ringkasan saldo dan grafik.
     */
    public function index(Request $request)
    {
        $filters = $this->resolveFilters($request);
        $query   = $this->filteredQuery($filters);

        // Ringkasan dihitung atas seluruh hasil filter, bukan hanya halaman aktif.
        $totalMasuk  = (clone $query)->masuk()->sum('jumlah');
        $totalKeluar = (clone $query)->keluar()->sum('jumlah');
        $saldo       = $totalMasuk - $totalKeluar;
        $totalRow    = (clone $query)->count();

        $transactions = (clone $query)
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->paginate(self::PER_PAGE)
            ->appends($request->query());

        return view('pages.finance.index', [
            'transactions'   => $transactions,
            'totalMasuk'     => $totalMasuk,
            'totalKeluar'    => $totalKeluar,
            'saldo'          => $saldo,
            'totalRow'       => $totalRow,
            'filters'        => $filters,
            'presets'        => self::PRESETS,
            'kategoriList'   => $this->kategoriFlat(),
            'trend'          => $this->trendData($filters),
            'breakdown'      => $this->breakdownData($filters),
            'activeFilters'  => $this->activeFilterChips($filters),
        ]);
    }

    /**
     * Unduh daftar transaksi (sesuai filter aktif) sebagai file Excel.
     */
    public function export(Request $request)
    {
        $filters  = $this->resolveFilters($request);
        $filename = 'keuangan-' . date('Ymd_His') . '.xlsx';

        return (new TransactionExport)
            ->filter(
                $filters['jenis'],
                $filters['start_date'],
                $filters['end_date'],
                $filters['category_id'],
                $filters['q']
            )
            ->download($filename);
    }

    /**
     * Form tambah transaksi.
     */
    public function create()
    {
        return view('pages.finance.create', [
            'kategoriOptions' => Transaction::kategoriOptions(),
        ]);
    }

    /**
     * Simpan transaksi baru.
     */
    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['created_by'] = Auth::id();

        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store(self::ATTACHMENT_DIR, 'public');
        }

        Transaction::create($data);

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil ditambahkan.');
    }

    /**
     * Form edit transaksi.
     */
    public function edit($id)
    {
        $transaction = Transaction::findOrFail($id);

        return view('pages.finance.edit', [
            'transaction'     => $transaction,
            'kategoriOptions' => Transaction::kategoriOptions(),
        ]);
    }

    /**
     * Perbarui transaksi.
     */
    public function update(Request $request, $id)
    {
        $transaction = Transaction::findOrFail($id);
        $data = $this->validateData($request);

        if ($request->hasFile('attachment')) {
            // Ganti lampiran lama bila ada.
            $this->deleteAttachment($transaction);
            $data['attachment'] = $request->file('attachment')->store(self::ATTACHMENT_DIR, 'public');
        } elseif (filter_var($request->input('remove_attachment'), FILTER_VALIDATE_BOOLEAN)) {
            $this->deleteAttachment($transaction);
            $data['attachment'] = null;
        }

        $transaction->update($data);

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil diperbarui.');
    }

    /**
     * Hapus transaksi (beserta lampirannya).
     */
    public function destroy($id)
    {
        $transaction = Transaction::findOrFail($id);
        $this->deleteAttachment($transaction);
        $transaction->delete();

        return redirect()->route('keuangan.index')->with('success', 'Transaksi berhasil dihapus.');
    }

    /**
     * Normalisasi seluruh nilai filter dari request, termasuk menerjemahkan
     * preset rentang tanggal menjadi start_date / end_date konkret.
     */
    private function resolveFilters(Request $request)
    {
        $jenis = in_array($request->jenis, [Transaction::JENIS_MASUK, Transaction::JENIS_KELUAR], true)
            ? $request->jenis
            : null;

        $preset    = array_key_exists($request->preset, self::PRESETS) ? $request->preset : null;
        $startDate = $request->filled('start_date') ? $request->start_date : null;
        $endDate   = $request->filled('end_date') ? $request->end_date : null;

        // Preset selalu menang atas input tanggal manual.
        if ($preset) {
            list($startDate, $endDate) = $this->presetRange($preset);
        }

        return [
            'q'           => $request->filled('q') ? trim($request->q) : null,
            'jenis'       => $jenis,
            'category_id' => $request->filled('category_id') ? (int) $request->category_id : null,
            'preset'      => $preset,
            'start_date'  => $startDate,
            'end_date'    => $endDate,
        ];
    }

    /**
     * Terjemahkan preset menjadi [start_date, end_date] format Y-m-d.
     */
    private function presetRange($preset)
    {
        $now = Carbon::now();

        switch ($preset) {
            case 'bulan-ini':
                return [$now->copy()->startOfMonth()->toDateString(), $now->copy()->endOfMonth()->toDateString()];
            case 'bulan-lalu':
                $lalu = $now->copy()->subMonthNoOverflow();
                return [$lalu->copy()->startOfMonth()->toDateString(), $lalu->copy()->endOfMonth()->toDateString()];
            case '30-hari':
                return [$now->copy()->subDays(29)->toDateString(), $now->copy()->toDateString()];
            case 'kuartal-ini':
                return [$now->copy()->firstOfQuarter()->toDateString(), $now->copy()->lastOfQuarter()->toDateString()];
            case 'tahun-ini':
                return [$now->copy()->startOfYear()->toDateString(), $now->copy()->endOfYear()->toDateString()];
        }

        return [null, null];
    }

    /**
     * Bangun query daftar transaksi sesuai filter yang sudah dinormalisasi.
     *
     * @param array $filters
     * @param bool  $withJenis  false untuk mengabaikan filter jenis (dipakai grafik tren).
     */
    private function filteredQuery(array $filters, $withJenis = true)
    {
        $query = Transaction::query();

        if ($withJenis && $filters['jenis']) {
            $query->where('jenis', $filters['jenis']);
        }
        if ($filters['category_id']) {
            $query->where('category_id', $filters['category_id']);
        }
        if ($filters['start_date']) {
            $query->whereDate('tanggal', '>=', $filters['start_date']);
        }
        if ($filters['end_date']) {
            $query->whereDate('tanggal', '<=', $filters['end_date']);
        }
        if ($filters['q']) {
            $keyword = '%' . $filters['q'] . '%';
            $query->where(function ($sub) use ($keyword) {
                $sub->whereHas('kategori', function ($q) use ($keyword) {
                    $q->where('nama', 'like', $keyword);
                })->orWhere('keterangan', 'like', $keyword);
            });
        }

        return $query;
    }

    /**
     * Data grafik tren bulanan (maks 12 bulan terakhir dalam rentang filter).
     * Filter jenis sengaja diabaikan agar batang masuk & keluar tetap sepasang.
     */
    private function trendData(array $filters)
    {
        $rows = $this->filteredQuery($filters, false)
            ->selectRaw("DATE_FORMAT(tanggal, '%Y-%m') as bulan")
            ->selectRaw("SUM(CASE WHEN jenis = ? THEN jumlah ELSE 0 END) as masuk", [Transaction::JENIS_MASUK])
            ->selectRaw("SUM(CASE WHEN jenis = ? THEN jumlah ELSE 0 END) as keluar", [Transaction::JENIS_KELUAR])
            ->groupBy('bulan')
            ->orderBy('bulan', 'asc')
            ->get()
            ->slice(-12)
            ->values();

        return [
            'labels' => $rows->map(function ($row) {
                return Carbon::createFromFormat('Y-m-d', $row->bulan . '-01')->format('M Y');
            })->all(),
            'masuk'  => $rows->map(function ($row) {
                return (float) $row->masuk;
            })->all(),
            'keluar' => $rows->map(function ($row) {
                return (float) $row->keluar;
            })->all(),
        ];
    }

    /**
     * Komposisi kategori (top 6 + Lainnya) untuk jenis yang sedang difilter.
     * Tanpa filter jenis, yang ditampilkan adalah komposisi kas keluar.
     */
    private function breakdownData(array $filters)
    {
        $jenis = $filters['jenis'] ?: Transaction::JENIS_KELUAR;

        $rows = $this->filteredQuery($filters, false)
            ->where('transactions.jenis', $jenis)
            ->leftJoin('transaction_categories as tc', 'tc.id', '=', 'transactions.category_id')
            ->selectRaw("COALESCE(tc.nama, 'Tanpa Kategori') as nama")
            ->selectRaw('SUM(transactions.jumlah) as total')
            ->groupBy('tc.id', 'tc.nama')
            ->orderByDesc('total')
            ->get();

        $utama   = $rows->take(6);
        $sisanya = $rows->slice(6);

        $labels = $utama->pluck('nama')->all();
        $values = $utama->map(function ($row) {
            return (float) $row->total;
        })->all();

        if ($sisanya->count()) {
            $labels[] = 'Lainnya (' . $sisanya->count() . ')';
            $values[] = (float) $sisanya->sum('total');
        }

        return [
            'jenis'  => $jenis,
            'labels' => $labels,
            'values' => $values,
        ];
    }

    /**
     * Daftar kategori unik lintas jenis, untuk dropdown filter di halaman index.
     */
    private function kategoriFlat()
    {
        $options = Transaction::kategoriOptions();
        $all     = array_merge($options[Transaction::JENIS_MASUK], $options[Transaction::JENIS_KELUAR]);
        usort($all, fn($a, $b) => strnatcasecmp($a['nama'], $b['nama']));

        // Deduplicate by id.
        $seen = [];
        $flat = [];
        foreach ($all as $kat) {
            if (!isset($seen[$kat['id']])) {
                $seen[$kat['id']] = true;
                $flat[] = $kat;
            }
        }

        return $flat;
    }

    /**
     * Ringkasan filter aktif untuk ditampilkan sebagai chip yang bisa dilepas.
     * Tiap chip membawa querystring "tanpa dirinya sendiri".
     */
    private function activeFilterChips(array $filters)
    {
        $chips = [];

        $tanpa = function ($keys) use ($filters) {
            $sisa = array_diff_key($filters, array_flip((array) $keys));
            return array_filter($sisa, function ($value) {
                return $value !== null && $value !== '';
            });
        };

        if ($filters['q']) {
            $chips[] = ['label' => 'Cari: "' . $filters['q'] . '"', 'url' => route('keuangan.index', $tanpa('q'))];
        }
        if ($filters['jenis']) {
            $chips[] = [
                'label' => 'Jenis: ' . ($filters['jenis'] === Transaction::JENIS_MASUK ? 'Kas Masuk' : 'Kas Keluar'),
                'url'   => route('keuangan.index', $tanpa('jenis')),
            ];
        }
        if ($filters['category_id']) {
            $kat     = TransactionKategori::find($filters['category_id']);
            $chips[] = ['label' => 'Kategori: ' . ($kat ? $kat->nama : '#' . $filters['category_id']), 'url' => route('keuangan.index', $tanpa('category_id'))];
        }
        if ($filters['start_date'] || $filters['end_date']) {
            $label = $filters['preset']
                ? self::PRESETS[$filters['preset']]
                : trim($this->tanggalPendek($filters['start_date']) . ' – ' . $this->tanggalPendek($filters['end_date']), ' –');

            $chips[] = [
                'label' => 'Periode: ' . $label,
                'url'   => route('keuangan.index', $tanpa(['preset', 'start_date', 'end_date'])),
            ];
        }

        return $chips;
    }

    private function tanggalPendek($date)
    {
        return $date ? Carbon::parse($date)->format('d M Y') : '';
    }

    private function deleteAttachment(Transaction $transaction)
    {
        if ($transaction->attachment) {
            Storage::disk('public')->delete($transaction->attachment);
        }
    }

    private function validateData(Request $request)
    {
        return $request->validate([
            'tanggal'    => 'required|date',
            'jenis'      => 'required|in:masuk,keluar',
            'category_id' => 'nullable|integer|exists:transaction_categories,id',
            'jumlah'     => 'required|numeric|min:0',
            'keterangan' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);
    }
}
