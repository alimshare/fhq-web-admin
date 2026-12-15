@extends('layouts.materialized')

@section('header-script')
<style type="text/css">
    .prg-form .card-panel { padding: 24px 28px; }
    .prg-form .prg-section-title { display: flex; align-items: center; margin: 0 0 4px; font-size: 1.1rem; font-weight: 500; color: #00838f; }
    .prg-form .prg-section-title i { margin-right: 8px; }
    .prg-form .prg-section-hint { margin: 0 0 18px; color: #90a4ae; font-size: .85rem; }
    .prg-form .input-field { margin-top: 1.2rem; }
    .prg-form .prg-actions { display: flex; justify-content: flex-end; gap: 10px; margin-top: 8px; }
    .prg-form .prg-tpl-box { background: #f5fbfc; border: 1px dashed #b2ebf2; border-radius: 4px; padding: 14px 16px; margin-bottom: 8px; }
    .prg-form .prg-tpl-status { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: .75rem; font-weight: 500; margin-right: 8px; }
    .prg-form .prg-tpl-status.custom { background: #e8f5e9; color: #2e7d32; }
    .prg-form .prg-tpl-status.default { background: #eceff1; color: #78909c; }
    .prg-form .prg-tpl-links a { margin-right: 16px; font-size: .9rem; }
    .prg-form .prg-tpl-links i { vertical-align: middle; font-size: 1.1rem; }
    .prg-form .prg-ph { margin-top: 16px; padding: 12px 14px; background: #fafbfc; border: 1px solid #eceff1; border-radius: 4px; }
    .prg-form .prg-ph-title { color: #00838f; font-size: .9rem; font-weight: 500; margin-bottom: 6px; }
    .prg-form .prg-ph-title i { vertical-align: middle; margin-right: 4px; }
    .prg-form .prg-ph code { background: #eceff1; padding: 1px 6px; border-radius: 3px; font-size: .8rem; display: inline-block; margin: 2px 2px; }
</style>
@endsection
@section('footer-script')
@endsection

@section('content')

    <!--breadcrumbs start-->
    <div id="breadcrumbs-wrapper">
      <div class="container">
        <div class="row">
          <div class="col s12 m12 l12">
            <h5 class="breadcrumbs-title">Program <small>Edit</small></h5>
            <ol class="breadcrumbs">
                <li><a href="/" class="cyan-text">Dashboard</a></li>
                <li><a href="/program" class="cyan-text">Program</a></li>
                <li class="active">Edit</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!--breadcrumbs end-->

    <!--start container-->
    <div class="container prg-form" style="margin-bottom: 25px; padding-top: 10px;">
        <form action="/program/save" method="POST" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="id" value="{{ $program->id }}">
            <div class="row">
                <div class="col s12 l8 offset-l2">

                    <div class="card-panel">
                        <h6 class="prg-section-title"><i class="mdi-action-info-outline"></i>{{ $program->name }}</h6>
                        <p class="prg-section-hint">Nama program tidak dapat diubah di sini.</p>
                        <div class="row" style="margin-bottom: 0">
                            <div class="input-field col s12">
                                <select name="next_program_id" id="next_program_id">
                                    <option value="">- Tidak Ada -</option>
                                    @foreach ($programs as $p)
                                        <option value="{{ $p->id }}" {{ $program->next_program_id == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <label for="next_program_id">Program Selanjutnya</label>
                            </div>
                            <div class="input-field col s12">
                                <input type="number" id="infaq" name="infaq" value="{{ old('infaq', $program->infaq !== null ? (int) $program->infaq : '') }}" min="0" step="1000" placeholder="Default: Rp {{ number_format($defaultInfaq, 0, ',', '.') }}">
                                <label for="infaq" class="active">Infaq (Rp) &mdash; override</label>
                                <span class="helper-text grey-text">Kosongkan untuk memakai infaq default (Rp {{ number_format($defaultInfaq, 0, ',', '.') }}).</span>
                                @error('infaq') <span class="red-text">{{ $message }}</span> @enderror
                            </div>
                            <div class="col s12" style="margin-top: 1.2rem">
                                <div class="switch">
                                    <label>
                                        Standar
                                        <input type="checkbox" name="is_takhassus" value="1" {{ old('is_takhassus', $program->is_takhassus) ? 'checked' : '' }}>
                                        <span class="lever"></span>
                                        Takhassus
                                    </label>
                                </div>
                                <p class="prg-section-hint" style="margin: 6px 0 0">Tipe penilaian rapot. Takhassus: nilai teori tampil sebagai praktek (Tadribat) dan nilai praktek sebagai tahfizh.</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-panel">
                        <h6 class="prg-section-title"><i class="mdi-editor-insert-drive-file"></i>Template Rapot</h6>
                        <p class="prg-section-hint">Unggah template khusus untuk program ini. Jika kosong, dipakai template default.</p>

                        <div class="prg-tpl-box">
                            @if ($program->raport_template)
                                <span class="prg-tpl-status custom">Template khusus</span>
                            @else
                                <span class="prg-tpl-status default">Template default</span>
                            @endif
                            <div class="prg-tpl-links" style="margin-top: 8px">
                                @if ($program->raport_template)
                                    <a href="{{ route('program.template', $program->id) }}"><i class="mdi-file-file-download"></i> Template saat ini</a>
                                @endif
                                <a href="{{ route('program.template.default', $program->id) }}"><i class="mdi-file-file-download"></i> Template default (contoh)</a>
                            </div>
                        </div>

                        <div class="file-field input-field">
                            <div class="btn waves-effect waves-light"><span>Pilih .docx</span><input type="file" name="raport_template" accept=".docx"></div>
                            <div class="file-path-wrapper"><input class="file-path validate" type="text" placeholder="Pilih file template (maks 5MB)"></div>
                        </div>
                        @error('raport_template') <span class="red-text">{{ $message }}</span> @enderror

                        @if ($program->raport_template)
                            <p style="margin-top: 12px">
                                <label><input type="checkbox" name="remove_raport_template" value="1"><span>Hapus template khusus (kembali ke default)</span></label>
                            </p>
                        @endif

                        <div class="prg-ph">
                            <div class="prg-ph-title"><i class="mdi-action-info-outline"></i> Placeholder yang tersedia</div>
                            <div>
                                @foreach (['santri_name','nis','program_name','semester_name','nilai_uts_teori','nilai_uts_praktek','nilai_uas_teori','nilai_uas_praktek','kehadiran','khatam','catatan','status','pengajar_name','program_next','date'] as $ph)
                                    <code>${{ '{'.$ph.'}' }}</code>
                                @endforeach
                            </div>
                            <p class="grey-text" style="font-size: .8rem; margin: 8px 0 0">Tulis placeholder persis seperti di atas di dalam dokumen Word. Unduh template default sebagai contoh penggunaan.</p>
                        </div>
                    </div>

                    <div class="prg-actions">
                        <a href="/program" class="btn grey lighten-1 waves-effect waves-light">Kembali</a>
                        <button type="submit" class="waves-effect waves-light btn green"><i class="mdi-content-save left"></i>Simpan</button>
                    </div>

                </div>
            </div>
        </form>
    </div>

@endsection
