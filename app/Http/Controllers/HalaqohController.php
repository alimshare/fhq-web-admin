<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Model\{Semester, Halaqoh, Attendance, Pengajar, Peserta, Program, DaftarUlang};
use App\Model\View\ViewHalaqoh;
use App\Model\View\ViewPeserta;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class HalaqohController extends Controller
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
    
    /**
     * Global variable
     */
    public $data = array();

    /**
     * Get all lists reference by semester
     */
    public function lists(Request $request, $reference=null)
    {
        return view('pages.halaqoh.list');
    }

    /**
     * Add halaqoh, show a new form
     */
    public function add(Request $request)
    {
    	$this->data['program']  = Program::orderBy('name','asc')->get();
        $this->data['pengajar'] = Pengajar::orderBy('name','asc')->get();
        $this->data['days']     = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')));
        
        $this->data['hari']       = $request->get('hari');
        $this->data['program_id'] = $request->get('program');
        $this->data['kbm']        = $request->get('kbm');
        $this->data['gender']     = $request->get('gender');
        $this->data['redirectTo'] = $request->get('ref');

    	return view('pages.halaqoh.form-add', $this->data);
    }

    /**
     * Save/update halaqoh
     */
    public function save(Request $request )
    {        
        $hari           = $request->day;
        $program_id     = $request->program;
        $pengajar_id    = $request->pengajar;
        $semester_id    = Semester::getActive()->id;
        $redirectTo     = !empty($request->redirectTo) ? $request->redirectTo : '/halaqoh/add';  

        $halaqoh = Halaqoh::where('semester_id', $semester_id)
            ->where('pengajar_id', $pengajar_id)
            ->where('program_id', $program_id)
            ->where('day', $hari)
            ->where('jenis_kbm', $request->jenis_kbm)
            ->first();
            
        if (!is_null($halaqoh) && !empty($pengajar_id)) {
            return redirect($redirectTo)
                ->with('alert', ['message'=>"Halaqoh sudah tersedia!", 'type'=>'danger']);
        }

        $halaqoh = new Halaqoh;
        $halaqoh->day           = $hari;
        $halaqoh->program_id    = $program_id;
        $halaqoh->pengajar_id   = $pengajar_id;
        $halaqoh->semester_id   = $semester_id;
        $halaqoh->start_hour    = '07:00';
        $halaqoh->created_at    = date('Y-m-d H:i:s');
        $halaqoh->jenis_kbm     = $request->jenis_kbm;
        $halaqoh->gender        = $request->gender;

        if ($halaqoh->save()){
            $halaqoh->reference = $halaqoh->id;
            $halaqoh->save();

            return redirect($redirectTo)->with('alert', ['message'=>"Halaqoh berhasil dibuat", 'type'=>'success']);
        } else {
            return redirect($redirectTo)->with('alert', ['message'=>"Menambahkan peserta ke halaqoh gagal dilakukan", 'type'=>'danger']);
        }

    }

    /**
     * Detail halaqoh
     */
    public function detail(Request $request, $reference=null)
    {

        $this->data['halaqoh'] = $halaqoh = \App\Model\View\ViewHalaqoh::where('halaqoh_reference', $reference)
            ->with(['kbm'])->first();
        $this->data['peserta'] = \App\Model\View\ViewPeserta::where('halaqoh_reference', $reference)->with('daftarUlang')->get();

        $halaqohId = $halaqoh->halaqoh_id;
        $this->data['total_kehadiran'] = Attendance::selectRaw('peserta_id, COUNT(1) count_kehadiran')
        ->with('peserta')
        ->whereIn('peserta_id', function ($query) use ($halaqohId) {
            $query->select('id')->from('peserta')->where('halaqoh_id', $halaqohId);
        })
        ->where('status', 1)
        ->groupBy('peserta_id')
        ->get()->pluck('count_kehadiran', 'peserta_id');
        
    	return view('pages.halaqoh.form', $this->data);
    }

    public function editDetail(Request $request, $reference=null)
    {
        $this->data['halaqoh'] = \App\Model\View\ViewHalaqoh::where('halaqoh_reference', $reference)->first();
        $this->data['peserta'] = \App\Model\View\ViewPeserta::where('halaqoh_reference', $reference)->with('daftarUlang')->get();
        $this->data['days'] = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')));

        return view('pages.halaqoh.form-edit', $this->data);
    }

    public function saveDaftarUlang(Request $request)
    {
        if (!env('ENABLE_PENGAJAR_DU')) {
            return redirect()->back()->with('alert', ['message' => 'Fitur ini tidak aktif', 'type' => 'danger']);
        }

        $pesertaId = $request->peserta_id;
        $halaqohReference = $request->halaqoh_reference;

        $peserta = Peserta::find($pesertaId);
        if (!$peserta) {
            return redirect()->back()->with('alert', ['message' => 'Peserta tidak ditemukan', 'type' => 'danger']);
        }

        $existing = DaftarUlang::where('peserta_id', $pesertaId)->first();
        if ($existing) {
            return redirect()->back()->with('alert', ['message' => 'Daftar Ulang sudah ada untuk peserta ini', 'type' => 'warning']);
        }

        $semesterActive = Semester::getActive();

        $du = new DaftarUlang;
        $du->peserta_id = $pesertaId;
        $du->hari = $request->hari;
        $du->jenis_kbm = $request->jenis_kbm;
        $du->next_semester_id = $semesterActive->next_semester_id;
        $du->created_by = auth()->id();

        if ($du->save()) {
            return redirect("/halaqoh/{$halaqohReference}/edit")
                ->with('alert', ['message' => 'Daftar Ulang berhasil disimpan', 'type' => 'success']);
        }

        return redirect()->back()->with('alert', ['message' => 'Gagal menyimpan Daftar Ulang', 'type' => 'danger']);
    }

    public function removeDaftarUlang(Request $request, $id)
    {
        if (!env('ENABLE_PENGAJAR_DU')) {
            return redirect()->back()->with('alert', ['message' => 'Fitur ini tidak aktif', 'type' => 'danger']);
        }

        $du = DaftarUlang::find($id);
        if (!$du) {
            return redirect()->back()->with('alert', ['message' => 'Data DU tidak ditemukan', 'type' => 'danger']);
        }

        if ($du->created_by != auth()->id()) {
            return redirect()->back()->with('alert', ['message' => 'Anda tidak memiliki akses untuk menghapus data ini', 'type' => 'danger']);
        }

        if ($du->delete()) {
            return redirect()->back()->with('alert', ['message' => 'Daftar Ulang berhasil dihapus', 'type' => 'success']);
        }

        return redirect()->back()->with('alert', ['message' => 'Gagal menghapus Daftar Ulang', 'type' => 'danger']);
    }

    public function saveDetail(Request $request)
    {
        $halaqohReference = $request->halaqohReference;

        $fails = [];
        foreach ($request->data as $pesertaId => $nilai) {
            $peserta = \App\Model\Peserta::find($pesertaId);
            if ($peserta != null) {
                $peserta->nilai_uts_teori = $nilai['nilai_uts_teori'];
                $peserta->nilai_uts_praktek = $nilai['nilai_uts_praktek'];
                $peserta->nilai_uas_teori = $nilai['nilai_uas_teori'];
                $peserta->nilai_uas_praktek = $nilai['nilai_uas_praktek'];
                $peserta->khatam = $nilai['khatam'];
                $peserta->kehadiran = $nilai['kehadiran'];
                $peserta->status = $nilai['status'];
                $peserta->note = $nilai['note'];
                $peserta->management_note = $nilai['management_note'];

                try {
                    $peserta->save();
                } catch (\Exception $e) {
                    $fails[] = sprintf("Nilai <b>%s</b> gagal disimpan.<br><small>err : %s</small><br>", $peserta->santri->name, $e->getMessage());
                }            
            }
        }
        
        if (!empty($fails)) {
            return redirect()->back()->with('alert', ['message'=> join("<br>", $fails), 'type'=>'danger']);
        }

        return redirect("/halaqoh/{$halaqohReference}")->with('error', $fails);
    }

    /**
     * Edit halaqoh, show edit form
     */
    public function editView(Request $request, $halaqohReference)
    {
        $this->data['halaqoh']  = ViewHalaqoh::where('halaqoh_reference', $halaqohReference)->first();
    	$this->data['program']  = Program::orderBy('name','asc')->get();
        $this->data['pengajar'] = Pengajar::orderBy('name','asc')->get();
        $this->data['days']     = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')));
        $this->data['redirectTo'] = $request->get('ref');
        $halaqohId = $this->data['halaqoh']->halaqoh_id;
        $this->data['pesertaCount'] = Peserta::where('halaqoh_id', $halaqohId)->count();
        $this->data['kbmCount'] = \App\Model\ActivityReport::where('halaqoh_id', $halaqohId)->count();

    	return view('pages.halaqoh.edit', $this->data);
    }

    /**
     * Post Edit halaqoh, update data halaqoh based on date provided
     */
    public function editPost(Request $request)
    {
        $halaqoh    = Halaqoh::where('id', $request->input('id'))->first();
        $redirectTo = !empty($request->redirectTo) ? $request->redirectTo : 'halaqoh.manage';

        if (!$halaqoh) {
            return redirect()->route($redirectTo)->with('alert', ['message'=>"Data halaqoh tidak ditemukan", 'type'=>'danger']);
        }

        if (!empty($request->input('program'))) {
            $halaqoh->program_id    = $request->input('program');
        }

        if (!empty($request->input('pengajar'))) {
            $halaqoh->pengajar_id   = $request->input('pengajar');
        }

        if (!empty($request->input('day'))) {
            $halaqoh->day           = $request->input('day');
        }

        if (!empty($request->input('gender'))) {
            $halaqoh->gender        = $request->input('gender');
        }

        $halaqoh->jenis_kbm     = $request->input('jenis_kbm');

        if ($halaqoh->save()){
            return redirect()->route($redirectTo)->with('alert', ['message'=>"Halaqoh berhasil diubah", 'type'=>'success']);
        } else {
            return redirect()->route($redirectTo)->with('alert', ['message'=>"Perubahan informasi halaqoh gagal dilakukan", 'type'=>'danger']);
        }

    }

    /**
     * Delete halaqoh if it has no peserta
     */
    public function deleteHalaqoh(Request $request, $halaqohReference)
    {
        $viewHalaqoh = ViewHalaqoh::where('halaqoh_reference', $halaqohReference)->first();

        if (!$viewHalaqoh) {
            return redirect()->route('halaqoh.manage')->with('alert', ['message' => 'Data halaqoh tidak ditemukan', 'type' => 'danger']);
        }

        $halaqohId = $viewHalaqoh->halaqoh_id;
        $pesertaCount = Peserta::where('halaqoh_id', $halaqohId)->count();
        $kbmCount = \App\Model\ActivityReport::where('halaqoh_id', $halaqohId)->count();

        if ($pesertaCount > 0) {
            return redirect()->back()->with('alert', ['message' => 'Halaqoh tidak dapat dihapus karena masih memiliki santri', 'type' => 'danger']);
        }

        if ($kbmCount > 0) {
            return redirect()->back()->with('alert', ['message' => 'Halaqoh tidak dapat dihapus karena masih memiliki data KBM', 'type' => 'danger']);
        }

        $halaqoh = Halaqoh::find($halaqohId);

        if ($halaqoh && $halaqoh->forceDelete()) {
            $redirectTo = !empty($request->redirectTo) ? $request->redirectTo : 'halaqoh.manage';
            return redirect()->route($redirectTo)->with('alert', ['message' => 'Halaqoh berhasil dihapus', 'type' => 'success']);
        }

        return redirect()->back()->with('alert', ['message' => 'Gagal menghapus halaqoh', 'type' => 'danger']);
    }

    /**
     * Remove halaqoh
     */
    public function remove(Request $request)
    {
    	// dd($request->all());
    	$reference = $request->input('halaqoh_reference');
    	$with_data = [];


    	$this->data['halaqoh'] = $this->hit_api("halaqoh/remove/{$reference}", "delete", $with_data);
    	return redirect(url()->previous());
    }

    public function viewRaport(Request $request, $peserta_id = null)
    {
        $peserta = \App\Model\View\ViewPeserta::where('peserta_id', $peserta_id)->first();
        if (!$peserta) {
            return redirect()->back();
        }

        // Urutan: template khusus program -> template default dari Settings -> template bawaan (storage/template)
        $program = \App\Model\Program::find($peserta->program_id);
        if ($program && $program->raport_template && Storage::exists($program->raport_template)) {
            $templatePath = storage_path('app/'.$program->raport_template);
        } elseif ($defaultPath = \App\Setting::filePath('raport_template_default')) {
            $templatePath = $defaultPath;
        } else {
            $templatePath = storage_path($this->get_template($peserta->program_name));
        }
        $template = new \App\Support\XmlSafeTemplateProcessor($templatePath);
        
        $template->setValue('santri_name', $peserta->santri_name);
        $template->setValue('nis', $peserta->nis);
        $template->setValue('program_name', $peserta->program_name);
        $template->setValue('semester_name', $peserta->semester_name);
        
        if (in_array($peserta->program_name, ["TAKHASSUS"]) || in_array($peserta->program_id, explode(",", env('TAKHOSSUS_IDS', '')))) {
            $template->setValue('nilai_uts_praktek', $peserta->nilai_uts_teori);
            $template->setValue('nilai_uts_praktek_text', $this->terbilang($peserta->nilai_uts_teori));
            $template->setValue('nilai_uts_teori', "");
            $template->setValue('nilai_uts_teori_text', "");
            $template->setValue('nilai_uts_tahfizh', $peserta->nilai_uts_praktek);
            $template->setValue('nilai_uts_tahfizh_text', $this->terbilang($peserta->nilai_uts_praktek));
    
            $template->setValue('nilai_uas_praktek', $peserta->nilai_uas_teori);
            $template->setValue('nilai_uas_praktek_text', $this->terbilang($peserta->nilai_uas_teori));
            $template->setValue('nilai_uas_teori', "");
            $template->setValue('nilai_uas_teori_text', "");
            $template->setValue('nilai_uas_tahfizh', $peserta->nilai_uas_praktek);
            $template->setValue('nilai_uas_tahfizh_text', $this->terbilang($peserta->nilai_uas_praktek));
        } else {
            $template->setValue('nilai_uts_praktek', $peserta->nilai_uts_praktek);
            $template->setValue('nilai_uts_teori', $peserta->nilai_uts_teori);
            $template->setValue('nilai_uts_praktek_text', $this->terbilang($peserta->nilai_uts_praktek));
            $template->setValue('nilai_uts_teori_text', $this->terbilang($peserta->nilai_uts_teori));
            $template->setValue('nilai_uts_tahfizh', "");
            $template->setValue('nilai_uts_tahfizh_text', "");
    
            $template->setValue('nilai_uas_praktek', $peserta->nilai_uas_praktek);
            $template->setValue('nilai_uas_teori', $peserta->nilai_uas_teori);
            $template->setValue('nilai_uas_praktek_text', $this->terbilang($peserta->nilai_uas_praktek));
            $template->setValue('nilai_uas_teori_text', $this->terbilang($peserta->nilai_uas_teori));
            $template->setValue('nilai_uas_tahfizh', "");
            $template->setValue('nilai_uas_tahfizh_text', "");
        }

        $template->setValue('kehadiran', $peserta->kehadiran ?? 0);
        $template->setValue('kehadiran_grade', $kehadiranGrade = $this->get_grade_kehadiran($peserta->kehadiran));
        $template->setValue('kehadiran_text', $this->get_grade_description($kehadiranGrade));
        
        $template->setValue('khatam', $peserta->khatam ?? 0);
        $template->setValue('khatam_grade', $khatamGrade = $this->get_grade_khatam($peserta->program_name, $peserta->khatam, $peserta->gender));
        $template->setValue('khatam_text', $this->get_grade_description($khatamGrade));
        
        $template->setValue('catatan', $peserta->catatan);
        $template->setValue('status', $peserta->status ?? 'Mengulang');
        $template->setValue('pengajar_name', $peserta->pengajar_name);
        $template->setValue('program_next', $this->get_next_program($peserta->program_name, $peserta->status));
        $currentDate = date('d').' '.$this->get_month_description(date('m')). ' '. date('Y');
        $template->setValue('date', $currentDate);

        $filename = 'rapor_'.$peserta->santri_name.'_'.$peserta->semester_name.'.docx';

        $pathToFile = storage_path('export/'.$filename);
        $template->saveAs($pathToFile);

        return response()->download($pathToFile)->deleteFileAfterSend(true);
    }

    function get_template($program) {
        /** Template Rapot HCQ Al Aqsha (hcqalaqsha.org) */
        if (env("APP_NAME", "FHQ") == "HCQ") {
            return ($program == "TAHFIDZ") ? 'template/hcq_template_rapor_tahfidz.docx' : 'template/hcq_template_rapor_tahsin.docx';
        }

        /** Template Rapot HPQ Nurul Falah (hpqnurulfalah.com) */
        if (env("APP_NAME", "FHQ") == "HPQ") {
            return ($program == "TAHFIDZ") ? 'template/hpq_template_rapor_tahfidz.docx' : 'template/hpq_template_rapor_tahsin.docx';
        }

        if ($program == "TAHFIDZ") {
            return 'template/fhq_template_rapor_tahfidz.docx';
        } else if (strpos($program, "BAHASA ARAB") !== false) {
            return 'template/fhq_template_rapor_bhs_arab.docx';
        } else {
            return 'template/fhq_template_rapor_tahsin.docx';
        }
    }

    function get_month_description($monthIndex){
        $months = [
            'Januari', 'Februari','Maret','April',
            'Mei','Juni','Juli','Agustus',
            'September','Oktober','November','Desember'
        ];
        return $months[$monthIndex-1];
    }

    function get_grade_description($grade = "") {
        switch ($grade) {
            case 'B': return "Baik";
            case 'C': return "Cukup";
            case 'K': return "Kurang";
            default: return "";
        }
    }

    function get_grade_kehadiran($kehadiran = 0) {
        if ($kehadiran > 16) {
            return "B";
        } else if ($kehadiran >= 15) {
            return "C";
        } else {
            return "K";
        }
    }

    function get_grade_khatam($program = "", $khatam = 0, $gender="MALE") {
        $minKhatamIkhwan = 0;
        $minKhatamAkhwat = 0;

        if ($program == "PRA TAHSIN") {
            $minKhatamIkhwan = 0;
            $minKhatamAkhwat = 0;
        } else if ($program == "TAHSIN 1") {
            $minKhatamIkhwan = 2;
            $minKhatamAkhwat = 1;
        } else if ($program == "TAHSIN 2") {
            $minKhatamIkhwan = 3;
            $minKhatamAkhwat = 2;
        } else if ($program == "PRA TAKHASSUS") {
            $minKhatamIkhwan = 4;
            $minKhatamAkhwat = 3;
        } else if ($program == "TAKHASSUS") {
            $minKhatamIkhwan = 5;
            $minKhatamAkhwat = 4;
        }

        return $this->get_grade_khatam_by_gender($gender, $khatam, $minKhatamIkhwan, $minKhatamAkhwat);
    }

    function get_grade_khatam_by_gender($gender, $khatam, $minimumKhatamIkhwan, $minimumKhatamAkhwat) {
        $minimumKhatam = ($gender == "MALE") ? $minimumKhatamIkhwan : $minimumKhatamAkhwat;

        if ($khatam > $minimumKhatam) {
            return "B";
        } else if ($khatam == $minimumKhatam) {
            return "C";
        } else {
            return "K";
        }
    }

    function get_next_program($currentProgram = "", $status = "TETAP") {
        if ($status == "TETAP" || empty($status)) return $currentProgram;

        switch (trim($currentProgram)) {
            case 'PRA TAHSIN': return 'TAHSIN 1';
            case 'PRA TAHSIN A': return 'PRA TAHSIN B';
            case 'PRA TAHSIN B': return 'TAHSIN 1';
            case 'TAHSIN 1': return 'TAHSIN 2';
            case 'TAHSIN 2': return 'PRA TAKHASSUS';
            case 'PRA TAKHASSUS': return 'TAKHASSUS';
            case 'TAKHASSUS': return 'TAHFIDZ';
            case 'TAHFIDZ': return 'TAHFIDZ';
            case 'TADARUS': return 'TADARUS';
            case 'BAGHDADIYAH A': return 'BAGHDADIYAH B';
            case 'BAGHDADIYAH B': return 'TAHSIN A';
            case 'TAHSIN A': return 'TAHSIN B';
            case 'TAHSIN B': return 'TAHFIDZ ANAK';
            case 'TAHFIDZ ANAK': return 'TAHFIDZ ANAK';
            case 'BAHASA ARAB': return 'BAHASA ARAB';
            case 'BAHASA ARAB LEVEL 1': return 'BAHASA ARAB LEVEL 2';
            case 'BAHASA ARAB LEVEL 2': return 'BAHASA ARAB LEVEL 3';
            case 'BAHASA ARAB LEVEL 3': return 'BAHASA ARAB LEVEL 4';
            case 'BAHASA ARAB LEVEL 4': return 'BAHASA ARAB LEVEL 5';
            case 'BAHASA ARAB LEVEL 5': return 'BAHASA ARAB LEVEL 6';
            case 'BAHASA ARAB LEVEL 6': return 'BAHASA ARAB LEVEL 6';

            default: return "";
        }
    }
    
    function terbilang($nilai) {
        if($nilai<0) {
            $hasil = "minus ". trim($this->penyebut($nilai));
        } else {
            $hasil = trim($this->penyebut($nilai));
        }   
        
        if ($this->is_decimal($nilai)) {
            $explode = explode(".", $nilai);
            $hasil .= " koma " .trim($this->penyebut($explode[1]));
        }
        
        return $hasil;
    }

    function penyebut($nilai) {
        $nilai = abs($nilai);
        $huruf = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
        $temp = "";
        if ($nilai < 12) {
            $temp = " ". $huruf[$nilai];
        } else if ($nilai <20) {
            $temp = $this->penyebut($nilai - 10). " belas";
        } else if ($nilai < 100) {
            $temp = $this->penyebut($nilai/10)." puluh". $this->penyebut($nilai % 10);
        } else if ($nilai < 200) {
            $temp = " seratus" . $this->penyebut($nilai - 100);
        } else if ($nilai < 1000) {
            $temp = $this->penyebut($nilai/100) . " ratus" . $this->penyebut($nilai % 100);
        } else if ($nilai < 2000) {
            $temp = " seribu" . $this->penyebut($nilai - 1000);
        } else if ($nilai < 1000000) {
            $temp = $this->penyebut($nilai/1000) . " ribu" . $this->penyebut($nilai % 1000);
        } else if ($nilai < 1000000000) {
            $temp = $this->penyebut($nilai/1000000) . " juta" . $this->penyebut($nilai % 1000000);
        } else if ($nilai < 1000000000000) {
            $temp = $this->penyebut($nilai/1000000000) . " milyar" . $this->penyebut(fmod($nilai,1000000000));
        } else if ($nilai < 1000000000000000) {
            $temp = $this->penyebut($nilai/1000000000000) . " trilyun" . $this->penyebut(fmod($nilai,1000000000000));
        }

        return $temp;
    }

    function is_decimal( $val )
    {
        return is_numeric( $val ) && floor( $val ) != $val;
    }

    function pindah($halaqohId = null, $pesertaId = null)
    {
        $this->data['currentHalaqoh'] = '';
        $semesterActive = Semester::getActive();
        $this->data['halaqoh'] = ViewHalaqoh::where('semester_id', $semesterActive->id)->orderBy('pengajar_name')->get();

        if (!empty($halaqohId)) {
            $this->data['peserta'] = ViewPeserta::where('halaqoh_id', $halaqohId)->get();
            $this->data['currentHalaqoh'] = $halaqohId;
        }

        return view('pages.halaqoh.form-pindah', $this->data);
    }

    function pindahPost(Request $request)
    {
        $halaqohAwal = ViewHalaqoh::where('halaqoh_id', $request->old_halaqoh)->first();
        if (!$halaqohAwal) {
            return redirect('/halaqoh/pindah')->with('alert', ['message'=>"Halaqoh Awal tidak valid", 'type'=>'warning']);
        }

        $halaqohTujuan = ViewHalaqoh::where('halaqoh_id', $request->new_halaqoh)->first();
        if (!$halaqohTujuan) {
            return redirect('/halaqoh/pindah')->with('alert', ['message'=>"Halaqoh Tujuan tidak ditemukan", 'type'=>'warning']);
        }

        $peserta = Peserta::where('id', $request->peserta)->first();
        $santri = $peserta->getSantri();
        $peserta->halaqoh_id = $request->new_halaqoh;
        if ($peserta->save()){
            return redirect('/halaqoh/pindah')->with('alert', ['message'=>"Santri <b>$santri->name</b> berhasil dipindahkan ke halaqoh  :  <em>$halaqohTujuan->pengajar_name ($halaqohTujuan->program_name)</em> ", 'type'=>'success']);
        } else {
            return redirect('/halaqoh/pindah')->with('alert', ['message'=>"Pindah Halaqoh gagal dilakukan", 'type'=>'danger']);
        }
    }

    function addPeserta($halaqohId = null)
    {

        $semesterActive = \App\Model\Semester::getActive();
        $this->data['halaqoh'] = \App\Model\View\ViewHalaqoh::where('semester_id', $semesterActive->id)->orderBy('pengajar_name')->get();
        

        $queryExclude = "id not in (select santri_id from view_peserta where semester_id = $semesterActive->id)";
        if (!empty($halaqohId)) {
            /**
             *  Tampilkan nama santri yang belum ada di semester yang aktif pada program yang dipilih.
             *  cth : Abdullah 'Alim - Tahsin 2 , tidak akan bisa di assign lagi ke halaqoh Tahsin 2 lainnya, tapi bisa di assign ke Halaqoh lain seperti Bhs. Arab
             */
            $this->data['selectedHalaqoh'] = $selectedHalaqoh = \App\Model\View\ViewHalaqoh::where('halaqoh_id', $halaqohId)->first();
            $queryExclude = "id not in (select santri_id from view_peserta where semester_id = $semesterActive->id and program_id = $selectedHalaqoh->program_id)";
        }
        $this->data['peserta'] = \App\Model\Santri::whereRaw($queryExclude)->orderBy('name','asc')->get();

        return view('pages.halaqoh.form-tambah-peserta', $this->data);
    }

    function addPesertaPost(Request $request)
    {
        $halaqoh = \App\Model\View\ViewHalaqoh::where('halaqoh_id', $request->halaqoh)->first();
        if (!$halaqoh) {
            return redirect('/halaqoh/peserta/add')->with('alert', ['message'=>"Halaqoh tidak ditemukan", 'type'=>'warning']);
        }

        $santri = \App\Model\Santri::where('id', $request->santri)->first();
        if (!$santri) {
            return redirect('/halaqoh/peserta/add')->with('alert', ['message'=>"Santri tidak ditemukan", 'type'=>'warning']);
        }

        $peserta = new \App\Model\Peserta;
        $peserta->halaqoh_id = $request->halaqoh;
        $peserta->santri_id = $request->santri;

        if ($peserta->save()){

            $peserta->reference = $peserta->id;
            $peserta->save();

            return redirect('/halaqoh/peserta/add')->with('alert', ['message'=>"Santri <b>$santri->name</b> berhasil ditambakan ke halaqoh  :  <b>$halaqoh->pengajar_name ($halaqoh->program_name)</b> ", 'type'=>'success']);
        } else {
            return redirect('/halaqoh/peserta/add')->with('alert', ['message'=>"Menambahkan peserta ke halaqoh gagal dilakukan", 'type'=>'danger']);
        }
    }

    public function manage(Request $request)
    {
        $semesterActive = Semester::getActive();
        $semester = !empty($request->semester_id) ?  $request->semester_id : $semesterActive->id;
        
        $program = Program::select('id','name')->orderBy('sequence','asc')->get();
        $halaqohs = ViewHalaqoh::select('program_id', 'pengajar_name', 'day','halaqoh_reference','jenis_kbm','program_name','halaqoh_gender')->where('semester_id', $semester)->orderBy('pengajar_name','asc')->withCount(['peserta'])->get();

        $days = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')) );
        $semesterList = Semester::orderByDesc('id')->get();
        
        $data = array_fill_keys($days, []);
        foreach ($halaqohs as $key => $halaqoh) {
            $data[$halaqoh->day][$halaqoh->program_id][] = (object)[
                'pengajar'=> $halaqoh->pengajar_name, 
                'reference'=> $halaqoh->halaqoh_reference, 
                'jenis_kbm' => $halaqoh->jenis_kbm,
                'peserta_count' => $halaqoh->peserta_count,
                'day' => $halaqoh->day,
                'program' => $halaqoh->program_name,
                'kbm' => $halaqoh->jenis_kbm,
                'gender' => $halaqoh->halaqoh_gender
            ];
        }

        return view('pages.halaqoh.manage', compact('program', 'data', 'days', 'semesterList'));
    }

    public function manage_v2(Request $request)
    {
        $semesterActive = Semester::getActive();
        $semester = !empty($request->semester_id) ?  $request->semester_id : $semesterActive->id;

        $program = Program::select('id','name')->orderBy('sequence','asc')->get();
        $queryHalaqoh = ViewHalaqoh::select('halaqoh_id','program_id', 'pengajar_name', 'day','halaqoh_reference','jenis_kbm','program_name','halaqoh_gender')
            ->where('semester_id', $semester)
            ->orderBy('gender')
            ->orderBy('jenis_kbm')
            ->withCount(['peserta']);
        if (!empty($request->kbm)) $queryHalaqoh->where('jenis_kbm', $request->kbm);
        if (!empty($request->program)) $queryHalaqoh->where('program_id', $request->program);
        if (!empty($request->gender)) $queryHalaqoh->where('halaqoh_gender', $request->gender);
        $halaqohs = $queryHalaqoh->get();

        $days = explode(",", strtoupper(env('AVAILABLE_DAYS', 'SABTU,AHAD')) );
        $semesterList = Semester::orderByDesc('id')->get();
        $programList = Program::select('id','name')->orderBy('sequence','asc')->get();
        
        $data = array_fill_keys($days, []);
        foreach ($halaqohs as $key => $halaqoh) {
            $daftarPeserta = ViewPeserta::where('halaqoh_id', $halaqoh->halaqoh_id)
                ->select('peserta_reference','santri_name', 'santri.gender', DB::raw("TIMESTAMPDIFF( YEAR, santri.birth_date, CURDATE( ) ) AS umur"))
                ->leftJoin('santri', 'santri.id', 'view_peserta.santri_id')
                ->orderBy('santri.gender')
                ->orderBy('santri.birth_date')
                ->get();

            $data[$halaqoh->day][$halaqoh->program_id][] = (object)[
                'pengajar'=> $halaqoh->pengajar_name, 
                'reference'=> $halaqoh->halaqoh_reference, 
                'jenis_kbm' => $halaqoh->jenis_kbm,
                'peserta_count' => $halaqoh->peserta_count,
                'day' => $halaqoh->day,
                'program' => $halaqoh->program_name,
                'kbm' => $halaqoh->jenis_kbm,
                'peserta' => $daftarPeserta,
                'gender' => $halaqoh->halaqoh_gender
            ];
        }

        return view('pages.halaqoh.manage-v2', compact('program', 'data', 'days', 'semesterList', 'programList'));
    }

    public function cuti(Request $request)
    {
        if ($request->method() == Request::METHOD_POST) {

            $peserta = Peserta::find($request->id);
            if (!$peserta) {
                return redirect()->route('halaqoh.peserta.cuti')
                    ->with('alert', ['message'=>"Peserta tidak ditemukan", 'type'=>'danger']);
            }

            if ($peserta->delete()) {
                return redirect()->route('halaqoh.peserta.cuti')
                    ->with('alert', ['message'=>"Input Cuti peserta berhasil", 'type'=>'success']);
            }

            return redirect()->route('halaqoh.peserta.cuti')
                ->with('alert', ['message'=>"Input cuti gagal dilakukan, silahkan hubungi admin.", 'type'=>'danger']);

        }

        $semesterActiveId = Semester::getActive()->id;
        $pesertaActive = ViewPeserta::where('semester_id', $semesterActiveId)->get();
        $pesertaCuti = ViewPeserta::withTrashed()->where('semester_id', $semesterActiveId)->whereNotNull('deleted_at')->get();

        return view('pages.halaqoh.form-cuti', [
            'peserta_active' => $pesertaActive,
            'peserta_cuti'  => $pesertaCuti,
        ]);
    }

    public function cutiRestore(Request $request, $pesertaId)
    {  
        $peserta = Peserta::withTrashed()->find($pesertaId);
        if (!$peserta) {
            return redirect()->route('halaqoh.peserta.cuti')
                ->with('alert', ['message'=>"Peserta tidak ditemukan", 'type'=>'danger']);
        }

        if (empty($peserta->deleted_at)) {
            return redirect()->route('halaqoh.peserta.cuti')
                ->with('alert', ['message'=>"Status peserta tidak dapat dipulihkan", 'type'=>'danger']);
        }

        if ($peserta->restore()) {
            return redirect()->route('halaqoh.peserta.cuti')
                ->with('alert', ['message'=>"Status peserta berhasil dipulihkan", 'type'=>'success']);
        }

        return redirect()->route('halaqoh.peserta.cuti')
            ->with('alert', ['message'=>"Status peserta gagal dipulihkan, silahkan hubungi admin.", 'type'=>'danger']);
    }
}
