@extends('layouts.materialized')

@section('title', 'Keuangan')

@section('header-script')
<style type="text/css">
    /* ---------- Ringkasan (compact) ---------- */
    .fin-summary {
        display: flex;
        align-items: stretch;
        margin: 0 0 14px;
        border-radius: 8px;
        overflow: hidden;
    }
    .fin-summary .item {
        flex: 1 1 0;
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 18px;
        min-width: 0;
    }
    .fin-summary .item + .item { border-left: 1px solid #eceff1; }
    .fin-summary .ico {
        flex: 0 0 34px;
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .fin-summary .ico i { font-size: 1.2rem; line-height: 1; }
    .fin-summary .ico.in   { background: #e8f5e9; color: #2e7d32; }
    .fin-summary .ico.out  { background: #ffebee; color: #c62828; }
    .fin-summary .ico.bal  { background: #e0f7fa; color: #00838f; }
    .fin-summary .ico.neg  { background: #fff3e0; color: #ef6c00; }
    .fin-summary .txt { min-width: 0; }
    .fin-summary .lbl {
        display: block;
        font-size: .68rem;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #90a4ae;
        line-height: 1.2;
    }
    .fin-summary .val {
        display: block;
        font-size: 1.1rem;
        font-weight: 700;
        color: #37474f;
        line-height: 1.3;
        white-space: nowrap;
        font-variant-numeric: tabular-nums;
    }
    .fin-summary .val.in  { color: #2e7d32; }
    .fin-summary .val.out { color: #c62828; }
    .fin-summary .val.neg { color: #ef6c00; }
    @media only screen and (max-width: 600px) {
        .fin-summary { flex-direction: column; }
        .fin-summary .item + .item { border-left: 0; border-top: 1px solid #eceff1; }
    }

    /* ---------- Kartu umum ---------- */
    .fin-card { border-radius: 8px; }
    .fin-card .card-content { padding: 16px 20px; }
    .fin-section-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #37474f;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .fin-section-title i { color: #90a4ae; }
    .fin-muted { color: #90a4ae; font-size: .82rem; }
    .chart-container { position: relative; width: 100%; }

    /* ---------- Filter bar ---------- */
    .fin-filter .preset-row {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        margin-bottom: 18px;
    }
    .fin-preset {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 16px;
        background: #eceff1;
        color: #546e7a;
        font-size: .8rem;
        font-weight: 600;
        line-height: 1.4;
        white-space: nowrap;
        transition: background .15s ease, color .15s ease;
    }
    .fin-preset:hover { background: #cfd8dc; color: #37474f; }
    .fin-preset.is-active { background: #00bcd4; color: #fff; }
    .fin-filter .card-content { padding: 0; }
    .fin-filter-toggle {
        display: flex; align-items: center; justify-content: space-between;
        width: 100%; padding: 10px 20px; background: transparent; border: 0;
        cursor: pointer; text-align: left; color: #37474f; font-size: .9rem; font-weight: 600;
    }
    .fin-filter-toggle:hover,
    .fin-filter-toggle:focus { background: #fafafa; outline: none; }
    .fin-filter .input-field > label.fin-field-label {
        position: static !important;
        transform: none !important;
        display: block;
    }
    .fin-filter-toggle .left { display: flex; align-items: center; gap: 8px; }
    .fin-filter-toggle .left i { color: #90a4ae; font-size: 1.2rem; }
    .fin-filter-toggle .count {
        background: #00bcd4; color: #fff; border-radius: 10px; padding: 0 8px;
        font-size: .72rem; line-height: 18px; height: 18px;
    }
    .fin-filter-toggle .chev {
        width: 8px; height: 8px; margin: 0 4px 3px 0;
        border-right: 2px solid #90a4ae; border-bottom: 2px solid #90a4ae;
        transform: rotate(45deg); transition: transform .2s ease;
    }
    .fin-filter.is-open .fin-filter-toggle .chev { transform: rotate(-135deg); margin-bottom: -3px; }
    .fin-filter-body { display: none; padding: 4px 20px 8px; border-top: 1px solid #eceff1; }
    .fin-filter.is-open .fin-filter-body { display: block; }
    .fin-filter .input-field { margin-top: .2rem; margin-bottom: .4rem; }
    .fin-filter .preset-row { margin-bottom: 8px; }
    .fin-filter label.fin-field-label {
        position: static;
        display: block;
        font-size: .75rem;
        font-weight: 600;
        color: #90a4ae;
        text-transform: uppercase;
        letter-spacing: .4px;
        margin-bottom: 4px;
    }
    .fin-filter input[type=text],
    .fin-filter input[type=date],
    .fin-filter input[type=search] {
        height: 2.4rem;
        margin-bottom: 0;
        border-bottom: 1px solid #cfd8dc;
        box-sizing: border-box;
    }
    .fin-actions-cell { display: flex; align-items: flex-end; gap: 8px; height: 100%; }

    /* ---------- Chip filter aktif ---------- */
    .fin-active-chips {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        align-items: center;
        margin-bottom: 16px;
    }
    .fin-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 5px 8px 5px 12px;
        border-radius: 16px;
        background: #e0f7fa;
        color: #00838f;
        font-size: .78rem;
        font-weight: 600;
    }
    .fin-chip a { color: #00838f; display: inline-flex; opacity: .7; }
    .fin-chip a:hover { opacity: 1; }
    .fin-chip i { font-size: 1rem; }

    /* ---------- Tabel ---------- */
    .fin-table { border-collapse: collapse; width: 100%; }
    .fin-table th {
        text-align: left;
        padding: 12px 10px;
        font-size: .72rem;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #90a4ae;
        border-bottom: 2px solid #eceff1;
        white-space: nowrap;
    }
    .fin-table td {
        padding: 9px 10px;
        font-size: .88rem;
        color: #37474f;
        border-bottom: 1px solid #f5f5f5;
        vertical-align: middle;
    }
    .fin-table tbody tr { transition: background .12s ease; }
    .fin-table tbody tr:hover { background: #fafafa; }
    .fin-table .num { text-align: right; white-space: nowrap; font-variant-numeric: tabular-nums; }
    .fin-date { white-space: nowrap; font-weight: 600; }
    .fin-date small { display: block; font-weight: 400; color: #b0bec5; font-size: .72rem; }

    .fin-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: .72rem;
        font-weight: 700;
        white-space: nowrap;
    }
    .fin-badge i { font-size: .9rem; }
    .fin-badge.in { background: #e8f5e9; color: #2e7d32; }
    .fin-badge.out { background: #ffebee; color: #c62828; }

    .fin-kategori {
        display: inline-block;
        padding: 3px 10px;
        border-radius: 12px;
        background: #eceff1;
        color: #546e7a;
        font-size: .75rem;
        font-weight: 600;
    }
    .fin-amount { font-weight: 700; }
    .fin-amount.in { color: #2e7d32; }
    .fin-amount.out { color: #c62828; }
    .fin-note { color: #607d8b; }
    .fin-note-empty { color: #cfd8dc; font-style: italic; }

    .fin-icon-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 50%;
        color: #78909c;
        border: none;
        background: transparent;
        cursor: pointer;
        padding: 0;
        transition: background .15s ease, color .15s ease;
    }
    .fin-icon-btn:hover { background: #eceff1; color: #37474f; }
    .fin-icon-btn.danger:hover { background: #ffebee; color: #c62828; }
    .fin-icon-btn i { font-size: 1.1rem; line-height: 1; }
    .fin-row-actions { display: flex; gap: 2px; }

    /* ---------- Empty state ---------- */
    .fin-empty { text-align: center; padding: 48px 16px; }
    .fin-empty i { font-size: 3.4rem; color: #cfd8dc; }
    .fin-empty h6 { color: #546e7a; font-weight: 600; margin: 12px 0 4px; }
    .fin-empty p { color: #90a4ae; margin: 0 0 18px; }

    /* ---------- Footer tabel ---------- */
    .fin-table-foot {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-top: 8px;
    }
    .fin-table-foot .pagination { margin: 0; }
    .fin-table-foot .pagination li.active { background-color: #00bcd4; }

    .fin-toolbar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 10px;
        margin-bottom: 16px;
    }
    .fin-toolbar .btn i, .fin-toolbar .btn-flat i { line-height: inherit; }

    @media only screen and (max-width: 992px) {
        .fin-table-wrap { overflow-x: auto; }
        .fin-table { min-width: 760px; }
    }

    /* ---------- Modal bukti ---------- */
    #modalBukti .modal-content { padding: 20px 20px 0; }
    #modalBukti .bukti-img {
        display: block;
        max-width: 100%;
        max-height: 70vh;
        margin: 0 auto;
        border-radius: 4px;
        box-shadow: 0 2px 8px rgba(0,0,0,.15);
    }
    #modalBukti .bukti-frame {
        width: 100%;
        height: 70vh;
        border: none;
        border-radius: 4px;
    }
    #modalBukti .bukti-meta {
        font-size: .8rem;
        color: #90a4ae;
        margin: 8px 0 0;
        text-align: center;
    }
</style>
@endsection

@section('content')

@php
    // Parameter non-tanggal, dipakai untuk menjaga filter lain saat mengganti preset periode.
    $baseParams = array_filter([
        'q'           => $filters['q'],
        'jenis'       => $filters['jenis'],
        'category_id' => $filters['category_id'],
    ]);
    $periodeLabel = $filters['preset']
        ? $presets[$filters['preset']]
        : (($filters['start_date'] || $filters['end_date']) ? 'Periode custom' : 'Semua waktu');
@endphp

        <!--breadcrumbs start-->
        <div id="breadcrumbs-wrapper">
          <div class="container">
            <div class="row">
              <div class="col s12">
                <h5 class="breadcrumbs-title">Keuangan</h5>
                <ol class="breadcrumbs">
                    <li><a href="/" class="cyan-text">Dashboard</a></li>
                    <li class="active">Arus Kas</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!--breadcrumbs end-->


        <!--start container-->
        <div class="container" style="margin-bottom: 25px">
            <div class="section">

                @if(session('success'))
                <div class="card-panel green lighten-5 green-text text-darken-3" style="border-left: 4px solid #43a047; border-radius: 4px;">
                    {{ session('success') }}
                </div>
                @endif

                {{-- ============ Ringkasan saldo (compact) ============ --}}
                <div class="card fin-summary">
                    <div class="item">
                        <span class="ico in"><i class="mdi-action-trending-up"></i></span>
                        <span class="txt">
                            <span class="lbl">Kas Masuk</span>
                            <span class="val in">Rp {{ number_format($totalMasuk, 0, ',', '.') }}</span>
                        </span>
                    </div>
                    <div class="item">
                        <span class="ico out"><i class="mdi-action-trending-down"></i></span>
                        <span class="txt">
                            <span class="lbl">Kas Keluar</span>
                            <span class="val out">Rp {{ number_format($totalKeluar, 0, ',', '.') }}</span>
                        </span>
                    </div>
                    <div class="item">
                        <span class="ico {{ $saldo < 0 ? 'neg' : 'bal' }}"><i class="mdi-action-account-balance-wallet"></i></span>
                        <span class="txt">
                            <span class="lbl">Saldo &middot; {{ number_format($totalRow) }} transaksi{{ $saldo < 0 ? ' · minus' : '' }}</span>
                            <span class="val {{ $saldo < 0 ? 'neg' : '' }}">Rp {{ number_format($saldo, 0, ',', '.') }}</span>
                        </span>
                    </div>
                </div>
                <p class="fin-muted" style="margin: -6px 2px 14px; font-size: .75rem;">Periode: {{ $periodeLabel }}</p>

                {{-- ============ Filter ============ --}}
                <div class="row">
                    <div class="col s12">
                        <div class="card fin-card fin-filter {{ count($activeFilters) ? 'is-open' : '' }}" id="finFilter">
                            <div class="card-content">
                                <button type="button" class="fin-filter-toggle" id="finFilterToggle" aria-expanded="{{ count($activeFilters) ? 'true' : 'false' }}">
                                    <span class="left">
                                        <i class="mdi-content-filter-list"></i> Filter
                                        @if(count($activeFilters))<span class="count">{{ count($activeFilters) }} aktif</span>@endif
                                    </span>
                                    <span class="chev"></span>
                                </button>
                                <div class="fin-filter-body">
                                {{-- Preset periode --}}
                                <div class="preset-row">
                                    <a href="{{ route('keuangan.index', $baseParams) }}"
                                       class="fin-preset {{ !$filters['start_date'] && !$filters['end_date'] ? 'is-active' : '' }}">Semua Waktu</a>
                                    @foreach($presets as $key => $label)
                                    <a href="{{ route('keuangan.index', array_merge($baseParams, ['preset' => $key])) }}"
                                       class="fin-preset {{ $filters['preset'] === $key ? 'is-active' : '' }}">{{ $label }}</a>
                                    @endforeach
                                </div>

                                <form id="finFilterForm" action="{{ route('keuangan.index') }}" method="GET">
                                    {{-- Preset dikosongkan otomatis begitu tanggal diisi manual. --}}
                                    <input type="hidden" name="preset" id="finPreset" value="{{ $filters['preset'] }}">
                                    <div class="row" style="margin-bottom: 0;">
                                        <div class="input-field col s12 m3">
                                            <label class="fin-field-label" for="q">Cari</label>
                                            <input type="text" id="q" name="q" value="{{ $filters['q'] }}" placeholder="Kategori atau keterangan…" style="height: 2.4rem;">
                                        </div>
                                        <div class="input-field col s6 m2">
                                            <label class="fin-field-label">Jenis</label>
                                            <select name="jenis">
                                                <option value="">Semua</option>
                                                <option value="masuk" {{ $filters['jenis'] === 'masuk' ? 'selected' : '' }}>Kas Masuk</option>
                                                <option value="keluar" {{ $filters['jenis'] === 'keluar' ? 'selected' : '' }}>Kas Keluar</option>
                                            </select>
                                        </div>
                                        <div class="input-field col s6 m2">
                                            <label class="fin-field-label">Kategori</label>
                                            <select name="category_id">
                                                <option value="">Semua</option>
                                                @foreach($kategoriList as $kat)
                                                <option value="{{ $kat['id'] }}" {{ $filters['category_id'] == $kat['id'] ? 'selected' : '' }}>{{ $kat['nama'] }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="input-field col s6 m2">
                                            <label class="fin-field-label" for="start_date">Dari</label>
                                            <input type="date" id="start_date" name="start_date" value="{{ $filters['start_date'] }}" class="fin-date-input">
                                        </div>
                                        <div class="input-field col s6 m2">
                                            <label class="fin-field-label" for="end_date">Sampai</label>
                                            <input type="date" id="end_date" name="end_date" value="{{ $filters['end_date'] }}" class="fin-date-input">
                                        </div>
                                        <div class="input-field col s12 m1" style="display:flex; gap:4px; align-items:flex-end;">
                                            <button type="submit" class="btn-floating waves-effect waves-light cyan tooltipped" data-position="top" data-tooltip="Cari" style="width:36px;height:36px;line-height:36px;">
                                                <i class="mdi-action-search" style="line-height:36px;"></i>
                                            </button>
                                            <a href="{{ route('keuangan.index') }}" class="fin-icon-btn tooltipped" data-position="top" data-tooltip="Reset"><i class="mdi-navigation-refresh"></i></a>
                                        </div>
                                    </div>
                                </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ============ Daftar transaksi ============ --}}
                <div class="row">
                    <div class="col s12">
                        <div class="card fin-card">
                            <div class="card-content">

                                <div class="fin-toolbar">
                                    <div>
                                        <p class="fin-section-title" style="margin-bottom: 2px;"><i class="mdi-action-swap-vert"></i> Daftar Transaksi</p>
                                        <span class="fin-muted">{{ number_format($totalRow) }} transaksi &middot; {{ $periodeLabel }}</span>
                                    </div>
                                    <div>
                                        <a href="{{ route('keuangan.export', request()->only(['q', 'jenis', 'category_id', 'preset', 'start_date', 'end_date'])) }}"
                                           class="btn waves-effect waves-light green">
                                            <i class="mdi-file-file-download left"></i> Excel
                                        </a>
                                        @allow('add-keuangan')
                                        <a href="{{ route('keuangan.create') }}" class="btn waves-effect waves-light cyan">
                                            <i class="mdi-content-add left"></i> Tambah Transaksi
                                        </a>
                                        @endallow
                                    </div>
                                </div>

                                @if(count($activeFilters))
                                <div class="fin-active-chips">
                                    <span class="fin-muted">Filter aktif:</span>
                                    @foreach($activeFilters as $chip)
                                    <span class="fin-chip">
                                        {{ $chip['label'] }}
                                        <a href="{{ $chip['url'] }}" title="Hapus filter ini"><i class="mdi-navigation-close"></i></a>
                                    </span>
                                    @endforeach
                                    <a href="{{ route('keuangan.index') }}" class="fin-muted" style="text-decoration: underline;">Bersihkan semua</a>
                                </div>
                                @endif

                                @if($transactions->count())
                                <div class="fin-table-wrap">
                                    <table class="fin-table">
                                        <thead>
                                            <tr>
                                                <th style="width: 110px;">Tanggal</th>
                                                <th style="width: 110px;">Jenis</th>
                                                <th style="width: 150px;">Kategori</th>
                                                <th>Keterangan</th>
                                                <th class="num" style="width: 160px;">Jumlah</th>
                                                <th style="width: 80px;">Bukti</th>
                                                <th style="width: 90px;">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($transactions as $trx)
                                            <tr>
                                                <td class="fin-date">
                                                    {{ $trx->tanggal->format('d M Y') }}
                                                    <small>{{ $trx->tanggal->format('l') }}</small>
                                                </td>
                                                <td>
                                                    @if($trx->isMasuk())
                                                        <span class="fin-badge in"><i class="mdi-action-trending-up"></i> Masuk</span>
                                                    @else
                                                        <span class="fin-badge out"><i class="mdi-action-trending-down"></i> Keluar</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($trx->kategori)
                                                        <span class="fin-kategori">{{ $trx->kategori->nama }}</span>
                                                    @else
                                                        <span class="fin-note-empty">Tanpa kategori</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($trx->keterangan)
                                                        <span class="fin-note">{{ \Illuminate\Support\Str::limit($trx->keterangan, 90) }}</span>
                                                    @else
                                                        <span class="fin-note-empty">&mdash;</span>
                                                    @endif
                                                </td>
                                                <td class="num">
                                                    <span class="fin-amount {{ $trx->isMasuk() ? 'in' : 'out' }}">
                                                        {{ $trx->isMasuk() ? '+' : '−' }} Rp {{ number_format($trx->jumlah, 0, ',', '.') }}
                                                    </span>
                                                </td>
                                                <td>
                                                    @if($trx->attachment)
                                                        @php
                                                            $ext  = strtolower(pathinfo($trx->attachment, PATHINFO_EXTENSION));
                                                            $mime = in_array($ext, ['jpg','jpeg','png']) ? 'image' : 'pdf';
                                                        @endphp
                                                        <button type="button"
                                                                class="fin-icon-btn tooltipped js-bukti"
                                                                data-position="top" data-tooltip="Lihat bukti transaksi"
                                                                data-url="{{ $trx->attachment_url }}"
                                                                data-mime="{{ $mime }}"
                                                                data-name="{{ basename($trx->attachment) }}">
                                                            <i class="mdi-editor-attach-file"></i>
                                                        </button>
                                                    @else
                                                        <span class="fin-note-empty">&mdash;</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <div class="fin-row-actions">
                                                        @allow('edit-keuangan')
                                                        <a href="{{ route('keuangan.edit', $trx->id) }}"
                                                           class="fin-icon-btn tooltipped" data-position="top" data-tooltip="Edit">
                                                            <i class="mdi-editor-mode-edit"></i>
                                                        </a>
                                                        @endallow
                                                        @allow('delete-keuangan')
                                                        <button type="button"
                                                                class="fin-icon-btn danger tooltipped js-hapus"
                                                                data-position="top" data-tooltip="Hapus"
                                                                data-action="{{ route('keuangan.destroy', $trx->id) }}"
                                                                data-label="{{ ($trx->kategori ? $trx->kategori->nama : 'Transaksi') . ' — Rp ' . number_format($trx->jumlah, 0, ',', '.') . ' (' . $trx->tanggal->format('d M Y') . ')' }}">
                                                            <i class="mdi-action-delete"></i>
                                                        </button>
                                                        @endallow
                                                    </div>
                                                </td>
                                            </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>

                                <div class="fin-table-foot">
                                    <span class="fin-muted">
                                        Menampilkan {{ number_format($transactions->firstItem()) }}&ndash;{{ number_format($transactions->lastItem()) }}
                                        dari {{ number_format($transactions->total()) }} transaksi
                                    </span>
                                    {{ $transactions->links('pagination.materialize') }}
                                </div>

                                @else

                                <div class="fin-empty">
                                    <i class="mdi-editor-attach-money"></i>
                                    @if(count($activeFilters))
                                        <h6>Tidak ada transaksi yang cocok</h6>
                                        <p>Coba longgarkan kata kunci atau ubah rentang periodenya.</p>
                                        <a href="{{ route('keuangan.index') }}" class="btn waves-effect waves-light grey">Bersihkan Filter</a>
                                    @else
                                        <h6>Belum ada transaksi</h6>
                                        <p>Mulai catat kas masuk dan kas keluar lembaga di sini.</p>
                                        @allow('add-keuangan')
                                        <a href="{{ route('keuangan.create') }}" class="btn waves-effect waves-light cyan">
                                            <i class="mdi-content-add left"></i> Tambah Transaksi Pertama
                                        </a>
                                        @endallow
                                    @endif
                                </div>

                                @endif

                            </div>
                        </div>
                    </div>
                </div>



                {{-- ============ Grafik ============ --}}
                {{-- <div class="row">
                    <div class="col s12 l8">
                        <div class="card fin-card">
                            <div class="card-content">
                                <p class="fin-section-title"><i class="mdi-editor-insert-chart"></i> Tren Arus Kas Bulanan</p>
                                @if(count($trend['labels']))
                                    <div class="chart-container" style="height: 280px;">
                                        <canvas id="trendKasChart"></canvas>
                                    </div>
                                    <p class="fin-muted" style="margin-top: 10px;">Maksimal 12 bulan terakhir dalam rentang filter. Filter jenis tidak diterapkan agar masuk &amp; keluar tetap sebanding.</p>
                                @else
                                    <p class="fin-muted" style="padding: 40px 0; text-align: center;">Belum ada data untuk digambarkan.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col s12 l4">
                        <div class="card fin-card">
                            <div class="card-content">
                                <p class="fin-section-title">
                                    <i class="mdi-action-assessment"></i>
                                    Komposisi Kas {{ $breakdown['jenis'] === 'masuk' ? 'Masuk' : 'Keluar' }}
                                </p>
                                @if(count($breakdown['labels']))
                                    <div class="chart-container" style="height: 280px;">
                                        <canvas id="kategoriChart"></canvas>
                                    </div>
                                @else
                                    <p class="fin-muted" style="padding: 40px 0; text-align: center;">Belum ada data kategori.</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div> --}}

            </div>
        </div>

        {{-- Modal pratinjau bukti transaksi --}}
        <div id="modalBukti" class="modal modal-fixed-footer" style="max-width: 860px; width: 90%;">
            <div class="modal-content">
                <h5 id="modalBuktiTitle" style="margin-top: 0; font-size: 1rem; color: #37474f;">Bukti Transaksi</h5>
                <div id="modalBuktiBody"></div>
                <p id="modalBuktiMeta" class="bukti-meta"></p>
            </div>
            <div class="modal-footer">
                <a href="#!" class="modal-action modal-close btn-flat waves-effect grey-text">Tutup</a>
                <a id="modalBuktiBuka" href="#!" target="_blank" rel="noopener"
                   class="btn waves-effect waves-light cyan">
                    <i class="mdi-action-open-in-new left"></i> Buka di Tab Baru
                </a>
            </div>
        </div>

        {{-- Modal konfirmasi hapus (menggantikan window.confirm) --}}
        <div id="modalHapus" class="modal">
            <div class="modal-content">
                <h5 style="margin-top: 0;">Hapus transaksi?</h5>
                <p class="fin-muted" style="font-size: .9rem;">Transaksi berikut akan dihapus beserta lampirannya.</p>
                <p id="modalHapusLabel" style="font-weight: 600; color: #37474f;"></p>
            </div>
            <div class="modal-footer">
                <a href="#!" class="modal-action modal-close btn-flat waves-effect">Batal</a>
                <form id="formHapus" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn waves-effect waves-light red">Hapus</button>
                </form>
            </div>
        </div>

@endsection

@section('footer-script')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script type="text/javascript">
$(function () {

    // Filter bisa dilipat
    $('#finFilterToggle').on('click', function () {
        var open = $('#finFilter').toggleClass('is-open').hasClass('is-open');
        $(this).attr('aria-expanded', open);
    });

    // Mengetik tanggal manual berarti keluar dari preset periode.
    $('.fin-date-input').on('change', function () {
        $('#finPreset').val('');
    });

    // Pratinjau bukti transaksi
    $('.js-bukti').on('click', function () {
        var url  = $(this).data('url');
        var mime = $(this).data('mime');
        var name = $(this).data('name');

        var body = mime === 'image'
            ? '<img src="' + url + '" class="bukti-img" alt="Bukti transaksi">'
            : '<iframe src="' + url + '" class="bukti-frame"></iframe>';

        $('#modalBuktiBody').html(body);
        $('#modalBuktiMeta').text(name);
        $('#modalBuktiBuka').attr('href', url);
        $('#modalBukti').openModal({ dismissible: true });
    });

    // Bersihkan konten saat modal ditutup agar tidak ada request latar belakang
    $('#modalBukti').on('modal-close', function () {
        $('#modalBuktiBody').html('');
    });

    // Konfirmasi hapus lewat modal, bukan window.confirm.
    $('.js-hapus').on('click', function () {
        $('#formHapus').attr('action', $(this).data('action'));
        $('#modalHapusLabel').text($(this).data('label'));
        $('#modalHapus').openModal();
    });

    var rupiah = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });
    var fmt = function (value) { return 'Rp ' + rupiah.format(value); };

    // --- Tren arus kas bulanan ---
    var trend = @json($trend);
    if (trend.labels.length && document.getElementById('trendKasChart')) {
        new Chart(document.getElementById('trendKasChart'), {
            type: 'bar',
            data: {
                labels: trend.labels,
                datasets: [
                    { label: 'Kas Masuk',  data: trend.masuk,  backgroundColor: '#43a047', borderRadius: 4 },
                    { label: 'Kas Keluar', data: trend.keluar, backgroundColor: '#e53935', borderRadius: 4 }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, usePointStyle: true, pointStyle: 'circle' } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) { return ctx.dataset.label + ': ' + fmt(ctx.parsed.y); }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f0f0f0' },
                        ticks: {
                            callback: function (value) {
                                if (value >= 1000000) return (value / 1000000) + ' jt';
                                if (value >= 1000) return (value / 1000) + ' rb';
                                return value;
                            }
                        }
                    },
                    x: { grid: { display: false } }
                }
            }
        });
    }

    // --- Komposisi kategori ---
    var breakdown = @json($breakdown);
    if (breakdown.labels.length && document.getElementById('kategoriChart')) {
        new Chart(document.getElementById('kategoriChart'), {
            type: 'doughnut',
            data: {
                labels: breakdown.labels,
                datasets: [{
                    data: breakdown.values,
                    backgroundColor: ['#00acc1', '#5c6bc0', '#ffa726', '#26a69a', '#ab47bc', '#ec407a', '#78909c'],
                    borderWidth: 0
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '58%',
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 10, usePointStyle: true, pointStyle: 'circle', padding: 12 } },
                    tooltip: {
                        callbacks: {
                            label: function (ctx) {
                                var total = ctx.dataset.data.reduce(function (a, b) { return a + b; }, 0);
                                var pct = total ? Math.round(ctx.parsed / total * 100) : 0;
                                return ctx.label + ': ' + fmt(ctx.parsed) + ' (' + pct + '%)';
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>
@endsection
