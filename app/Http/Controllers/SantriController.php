<?php
 
namespace App\Http\Controllers;

use App\Model\Attendance;
use Illuminate\Http\Request;
use Ixudra\Curl\Facades\Curl;
use App\Model\Santri;
use App\Exports\GeneralExport;
use App\Exports\SantriExport;
use App\Imports\SantriImport;
use Maatwebsite\Excel\Facades\Excel;
 
class SantriController extends Controller
{
    private $data;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    //di sini isi controller santri
    public function index(){
    	$this->data['list'] = \App\Model\Santri::all();
        return view('pages.santri.list', $this->data);

    }

    public function export()
    {
        return Excel::download(new SantriExport, sprintf('santri_%s.xlsx', date('Ymd_His')));
    }

    public function template()
    {
        return Excel::download(new GeneralExport(collect([['2024001', 'Contoh Nama', 'REG-001', 'MALE', 'Jakarta', '2005-01-31', '2024-07-01', '08123456789', 'contoh@mail.com', 'Jl. Contoh No. 1', 'Kelurahan', 'Kecamatan', 'Kota', 'Propinsi', 'S1', 'Teknik', 'Karyawan', '5000000', 'Ayah', 'Wiraswasta', 'Ibu', 'IRT', 1, '', '']]), SantriExport::COLUMNS), 'template_santri.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);

        $import = new SantriImport;
        Excel::import($import, $request->file('file'));

        $message = sprintf('Import selesai: %d ditambahkan, %d diperbarui, %d dilewati.', $import->created, $import->updated, count($import->errors));
        if ($import->errors) {
            $message .= ' ' . implode('; ', array_slice($import->errors, 0, 5)) . (count($import->errors) > 5 ? '; ...' : '');
        }

        return redirect('santri')->with('alert', ['message' => $message, 'type' => $import->errors ? 'danger' : 'success']);
    }

    public function add()
    {
        return view('pages.santri.form-add');
    }

    public function edit($id)
    {
        $this->data['santri'] = \App\Model\Santri::find($id);
        return view('pages.santri.form-edit', $this->data);
    }
    
    public function save(Request $request)
    {
        $id         = $request->input('id');
        $name       = $request->input('name');
        $nis        = $request->input('nis');
        $gender     = $request->input('gender');
        $phone      = $request->input('phone');
        $birthDate  = $request->input('birth_date');

        $kelurahan      = $request->input('kelurahan');
        $kecamatan      = $request->input('kecamatan');
        $kota           = $request->input('kota');
        $propinsi       = $request->input('propinsi');
        $address        = $request->input('address');

        $message = "";
        $messageType = "success";
        
        if (!$id) {

            $santri = new \App\Model\Santri;
            $santri->nis    = $nis;
            $santri->name   = $name;
            $santri->gender = $gender;
            $santri->phone  = $phone;
            $santri->birth_date = $birthDate;
            $santri->kota        = $kota;
            $santri->kecamatan   = $kecamatan;
            $santri->kelurahan   = $kelurahan;
            $santri->propinsi    = $propinsi;
            $santri->address     = $address;

            if ($santri->save()) {
                $message = "simpan data santri berhasil";
            } else {
                $message = "simpan data santri gagal";
                $messageType = "danger";
            }

        } else {

            $santri = \App\Model\Santri::find($id);
            if (is_null($santri)) {
                return redirect('santri');
            }

            $santri->nis    = $nis;
            $santri->name   = $name;
            $santri->gender = $gender;
            $santri->phone  = $phone;
            $santri->birth_date = $birthDate;
            $santri->kota        = $kota;
            $santri->kecamatan   = $kecamatan;
            $santri->kelurahan   = $kelurahan;
            $santri->propinsi    = $propinsi;
            $santri->address     = $address;

            if ($santri->save()) {
                $message = "ubah data santri berhasil";
            } else {
                $message = "ubah data santri gagal";
                $messageType = "danger";
            }

        }

        return redirect('santri')->with('alert', ['message'=>$message, 'type'=>'success']);
    }

    public function profile(Request $request, $santriId = null)
    {
        $user = Santri::where('id', $santriId)->first();
        $halaqoh = \App\Model\View\ViewPeserta::where('santri_id', $user->id)->orderBy('semester_name','desc')->get();

        $data['profile']  = $user;
        $data['halaqoh']  = $halaqoh;

        return view('pages.profile.profile_santri',$data);
    }

    public function mutabaah(Request $request, $pesertaId)
    {
        $peserta = \App\Model\View\ViewPeserta::where('peserta_id', $pesertaId)->first();
        $user = Santri::where('id', $peserta->santri_id)->first();
        $halaqoh = \App\Model\View\ViewPeserta::where('santri_id', $user->id)->orderBy('semester_name','desc')->get();

        $data['profile']   = $user;
        $data['mutabaah']  = Attendance::where('peserta_id', $pesertaId)
            ->select('attendance.*')
            ->join('activity_report','activity_report.id','attendance.activity_id')
            ->orderBy('activity_report.tgl','asc')
            ->get();
        $data['halaqoh']  = $halaqoh;

        return view('pages.profile.profile_santri',$data);
    }
}