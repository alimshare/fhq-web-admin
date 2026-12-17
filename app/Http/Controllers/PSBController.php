<?php

namespace App\Http\Controllers;

use App\Exports\RekapDaftarUlang;
use App\Exports\RekapDaftarUlangExport;
use App\Model\Daftar\CalonSantri;
use App\Model\DaftarUlang;
use App\Model\Semester;
use App\Model\Transaction;
use App\Model\View\ViewPeserta;
use App\Support\DaftarUlangSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class PSBController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    function daftarUlang(Request $request)
    {
        $semester = !empty($request->semester_id) ?  $request->semester_id : Session::get('semesterActive')->next_semester_id;

        $data['list'] = $list = DaftarUlang::join(DB::raw('view_peserta AS v'), 'v.peserta_id', 'daftar_ulang.peserta_id')
            ->select('daftar_ulang.id', 'daftar_ulang.peserta_id', 'daftar_ulang.hari', 'daftar_ulang.jenis_kbm',
            'daftar_ulang.upload_file','daftar_ulang.created_at','daftar_ulang.verified_at',
            'daftar_ulang.tgl_lahir', 'v.nis', 'v.santri_name', 'v.pengajar_name', 'v.program_name','v.status','v.semester_name',
            'daftar_ulang.next_peserta_id', 'daftar_ulang.created_by', 'v.gender', DB::raw('v.day as hari_lama'), DB::raw('v.jenis_kbm as jenis_kbm_lama'))
            ->where('next_semester_id', $semester)
            ->orderBy('created_at', 'DESC')
            ->get();
        
        $data['pesertaNextSemester'] = ViewPeserta::where('semester_id', $semester)->select('peserta_id','santri_id','program_name','day')->get();

        $data['days'] = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')));

        $data['selectedSemesterId'] = $semester;
        $data['semesterList'] = Semester::orderBy('id', 'desc')->get(['id', 'name']);
        $data['duOpen'] = DaftarUlangSetting::isOpen();
        $data['kategoriMasuk'] = Transaction::kategoriOptions()['masuk'];
        
        if ($request->view == "gallery") {
            return view('pages.psb.daftar-ulang.list-gallery', $data);        
        }

        if (!empty($request->is_export)) {
            return Excel::download(new RekapDaftarUlangExport($list), sprintf('rekap_du_smt%s_%s.xlsx', $semester, date('Ymd_His')));
        }

        return view('pages.psb.daftar-ulang.list', $data);
    }

    function syncNextPesertDaftarUlang(Request $request) {
        $semester = !empty($request->semester_id) ?  $request->semester_id : Session::get('semesterActive')->next_semester_id;

        $list = DaftarUlang::where('next_semester_id', $semester)->with('peserta')->get();
        $pesertaNextSemester = ViewPeserta::where('semester_id', $semester)
            ->select('peserta_id','santri_id','program_name','day')
            ->get()
            ->keyBy(function($item) {
                return strtoupper(trim($item->santri_id . '_' . $item->day));
            });

        $synced = 0;
        foreach ($list as $du) {
            if (empty($du->peserta->id)) continue;

            $key = strtoupper(trim($du->peserta->santri_id . '_' . $du->hari));
            $peserta = $pesertaNextSemester->get($key);
            if (empty($peserta)) continue;

            if ($du->next_peserta_id == $peserta->peserta_id) continue;

            $du->next_peserta_id = $peserta->peserta_id;
            $du->save();
            $synced++;
        }

        return redirect()->route('du', ['semester_id'=>$semester])->with('alert', ['message'=>"Sinkronisasi peserta DU berhasil dilakukan ($synced data diperbarui)", 'type'=>'success']);
    }

    function editDaftarUlang(Request $request, $id)
    {
        $du = DaftarUlang::with('peserta')->select('daftar_ulang.*')->where('id', $id)->first();
        if (!$du) {
            return redirect()->route('du')->with('alert', ['message'=>"Data DU tidak ditemukan !", 'type'=>'danger']);
        }

        if ($request->method() == "POST") {

            if(isset($request->upload_file)) {

                $uploadFile = $du->upload_file;
                if (Storage::exists("public/daftar-ulang/$uploadFile")) {
                    Storage::delete("public/daftar-ulang/$uploadFile");
                }

                $file = $request->file('upload_file');
                $path = $file->store('/public/daftar-ulang');
                $du->upload_file = $file->hashName();

            } else {
                $du->hari = $request->hari;
                $du->jenis_kbm = $request->jenis_kbm;
                $du->tgl_lahir = $request->tgl_lahir;
            }
                
            if ($du->save()) {
                return redirect()->route('du.edit', ['id'=>$id])->with('alert', ['message'=>'Informasi DU berhasil diperbarui', 'type'=>'success']);
            }

            return redirect()->route('du.edit', ['id'=>$id])->with('alert', ['message'=>'Informasi DU gagal diperbarui', 'type'=>'danger']);

        }

        return view('pages.psb.daftar-ulang.edit', compact('du'));
    }

    function daftarUlangSummary(Request $request) {}

    function pengaturanDaftarUlang()
    {
        return view('pages.psb.daftar-ulang.pengaturan', [
            'definitions' => DaftarUlangSetting::definitions(),
            'values' => DaftarUlangSetting::values(),
        ]);
    }

    function savePengaturanDaftarUlang(Request $request)
    {
        $rules = [];
        foreach (DaftarUlangSetting::definitions() as $key => [$label, $type, $default]) {
            $rules[$key] = $type === 'int' ? 'required|integer|min:0' : ($type === 'bool' ? 'nullable|boolean' : ($type === 'text' ? 'required|string|max:100' : 'nullable|string|max:1000'));
        }
        $request->validate($rules);

        DaftarUlangSetting::save($request->only(array_keys($rules)));

        return redirect()->route('du.pengaturan')->with('alert', ['message' => 'Pengaturan Daftar Ulang berhasil disimpan', 'type' => 'success']);
    }

    function toggleDaftarUlang()
    {
        $open = !DaftarUlangSetting::isOpen();
        DaftarUlangSetting::setOpen($open);

        return redirect()->back()->with('alert', [
            'message' => $open ? 'Pendaftaran Daftar Ulang DIBUKA.' : 'Pendaftaran Daftar Ulang DITUTUP.',
            'type' => $open ? 'success' : 'warning',
        ]);
    }

    function verify(Request $request, $id) {
        $o = DaftarUlang::findOrFail($id);

        // Sudah terverifikasi -> batalkan verifikasi (transaksi terkait ikut dihapus)
        if (!empty($o->verified_at)) {
            DB::transaction(function () use ($o) {
                if ($o->transaction_id) {
                    Transaction::where('id', $o->transaction_id)->delete();
                }
                $o->verified_at = null;
                $o->transaction_id = null;
                $o->save();
            });

            return response()->json(['status' => 'ok', 'verified' => false]);
        }

        $request->validate([
            'tanggal'     => 'required|date',
            'category_id' => 'required|exists:transaction_categories,id',
            'jumlah'      => 'required|numeric|min:0',
            'keterangan'  => 'nullable|string|max:1000',
        ]);

        // Salin bukti transfer DU sebagai lampiran transaksi (salinan, agar tidak ikut terhapus bila DU dihapus)
        $attachment = null;
        $source = "public/daftar-ulang/{$o->upload_file}";
        if (!empty($o->upload_file) && Storage::exists($source)) {
            $attachment = 'transactions/' . $o->upload_file;
            if (!Storage::disk('public')->exists($attachment)) {
                Storage::disk('public')->put($attachment, Storage::get($source));
            }
        }

        DB::transaction(function () use ($o, $request, $attachment) {
            $trx = Transaction::create([
                'tanggal'     => $request->tanggal,
                'jenis'       => Transaction::JENIS_MASUK,
                'category_id' => $request->category_id,
                'jumlah'      => $request->jumlah,
                'keterangan'  => $request->keterangan,
                'attachment'  => $attachment,
                'created_by'  => Auth::id(),
            ]);

            $o->verified_at = date('Y-m-d H:i:s');
            $o->transaction_id = $trx->id;
            $o->save();
        });

        return response()->json(['status' => 'ok', 'verified' => true]);
    }

    function removeDaftarUlang(Request $request, $id) 
    {    
        $du = DaftarUlang::with('peserta')->select('daftar_ulang.*')->where('id', $id)->first();
        if (!$du) {
            return redirect()->route('du')->with('alert', ['message'=>"Data DU tidak ditemukan !", 'type'=>'danger']);
        }

        if ($du->delete()) {            
            $uploadFile = $du->upload_file;
            if (Storage::exists("public/daftar-ulang/$uploadFile")) {
                Storage::delete("public/daftar-ulang/$uploadFile");
            }

            return redirect()->route('du', ['id'=>$id])->with('alert', ['message'=>'Informasi DU berhasil dihapus, silahkan hubungi admin untuk pemulihan data jika diperlukan.', 'type'=>'success']);
        }

        return redirect()->route('du')->with('alert', ['message'=>"Data DU gagal dihapus !", 'type'=>'danger']);
    }

    function daftarCalonSantri(Request $request) {
        $daftarSemester = CalonSantri::orderByDesc('semester_psb')->distinct()->pluck('semester_psb');

        $semester = empty($request->semester_id) ?   @$daftarSemester[0] : $request->semester_id;
        
        $calonSantri = CalonSantri::select('calon_santri.registration_number','name','calon_santri.program','calon_santri.is_child',
                'jenis_kbm', 'birth_date', 'gender','day', 'calon_santri.created_at', DB::raw('placement_test.program AS program_pt'), 
                'placement_test.penguji', 'calon_santri.upload_file', 'calon_santri.phone', 'calon_santri.nis')
            ->leftJoin('placement_test', 'placement_test.registration_number', 'calon_santri.registration_number')
            ->where('semester_psb', $semester)
            ->orderBy('calon_santri.created_at', 'DESC')
            ->get();
        
        
        return view('pages.psb.psb.list', compact('daftarSemester', 'calonSantri', 'semester'));
    }
}
