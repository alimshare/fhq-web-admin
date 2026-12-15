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
    .prg-form details summary { cursor: pointer; color: #00838f; font-size: .9rem; margin-top: 12px; }
    .prg-form details code { background: #eceff1; padding: 1px 6px; border-radius: 3px; font-size: .8rem; display: inline-block; margin: 2px 2px; }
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
            <h5 class="breadcrumbs-title">Program <small>Tambah</small></h5>
            <ol class="breadcrumbs">
                <li><a href="/" class="cyan-text">Dashboard</a></li>
                <li><a href="/program" class="cyan-text">Program</a></li>
                <li class="active">Tambah</li>
            </ol>
          </div>
        </div>
      </div>
    </div>
    <!--breadcrumbs end-->

    <!--start container-->
    <div class="container prg-form" style="margin-bottom: 25px; padding-top: 10px;">
        <form action="/program/store" method="POST">
            @csrf
            <div class="row">
                <div class="col s12 l8 offset-l2">

                    <div class="card-panel">
                        <h6 class="prg-section-title"><i class="mdi-action-info-outline"></i>Informasi Program</h6>
                        <p class="prg-section-hint">Data dasar yang tampil di daftar program.</p>
                        <div class="row" style="margin-bottom: 0">
                            <div class="input-field col s12 m9">
                                <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="60" required class="{{ $errors->has('name') ? 'invalid' : '' }}">
                                <label for="name">Nama Program</label>
                                @error('name') <span class="red-text">{{ $message }}</span> @enderror
                            </div>
                            <div class="input-field col s12 m3">
                                <input type="number" id="sequence" name="sequence" value="{{ old('sequence') }}">
                                <label for="sequence">Urutan</label>
                                @error('sequence') <span class="red-text">{{ $message }}</span> @enderror
                            </div>
                            <div class="input-field col s12">
                                <input type="text" id="description" name="description" value="{{ old('description') }}" maxlength="150">
                                <label for="description">Deskripsi</label>
                                @error('description') <span class="red-text">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="card-panel">
                        <h6 class="prg-section-title"><i class="mdi-editor-attach-money"></i>Biaya &amp; Jenjang</h6>
                        <p class="prg-section-hint">Infaq per peserta dan program lanjutan setelah naik tingkat.</p>
                        <div class="row" style="margin-bottom: 0">
                            <div class="input-field col s12 m6">
                                <input type="number" id="infaq" name="infaq" value="{{ old('infaq') }}" min="0" step="1000" placeholder="Default: Rp {{ number_format($defaultInfaq, 0, ',', '.') }}">
                                <label for="infaq" class="active">Infaq (Rp) &mdash; override</label>
                                <span class="helper-text grey-text">Kosongkan untuk memakai infaq default (Rp {{ number_format($defaultInfaq, 0, ',', '.') }}).</span>
                                @error('infaq') <span class="red-text">{{ $message }}</span> @enderror
                            </div>
                            <div class="input-field col s12 m6">
                                <select name="next_program_id" id="next_program_id">
                                    <option value="">- Tidak Ada -</option>
                                    @foreach ($programs as $p)
                                        <option value="{{ $p->id }}" {{ old('next_program_id') == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
                                    @endforeach
                                </select>
                                <label for="next_program_id">Program Selanjutnya</label>
                            </div>
                            <div class="col s12" style="margin-top: 1.2rem">
                                <div class="switch">
                                    <label>
                                        Standar
                                        <input type="checkbox" name="is_takhassus" value="1" {{ old('is_takhassus') ? 'checked' : '' }}>
                                        <span class="lever"></span>
                                        Takhassus
                                    </label>
                                </div>
                                <p class="prg-section-hint" style="margin: 6px 0 0">Tipe penilaian rapot. Takhassus: nilai teori tampil sebagai praktek (Tadribat) dan nilai praktek sebagai tahfizh.</p>
                            </div>
                        </div>
                    </div>

                    <div class="prg-actions">
                        <a href="/program" class="btn grey lighten-1 waves-effect waves-light">Batal</a>
                        <button type="submit" class="waves-effect waves-light btn green"><i class="mdi-content-save left"></i>Simpan</button>
                    </div>

                </div>
            </div>
        </form>
    </div>

@endsection
