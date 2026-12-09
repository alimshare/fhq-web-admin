@extends('layouts.materialized')

@section('header-script')
<style type="text/css">
    .prg-stat { display: flex; align-items: center; padding: 16px 20px; margin: 0 0 20px; border-radius: 2px; }
    .prg-stat .prg-stat-icon { font-size: 2.4rem; opacity: .85; margin-right: 16px; line-height: 1; }
    .prg-stat .prg-stat-value { font-size: 1.9rem; font-weight: 500; line-height: 1.1; }
    .prg-stat .prg-stat-label { font-size: .85rem; opacity: .85; text-transform: uppercase; letter-spacing: .5px; }

    .prg-toolbar { display: flex; flex-wrap: wrap; gap: 12px; align-items: center; justify-content: space-between; margin-bottom: 8px; }
    .prg-toolbar h5 { margin: 0; font-size: 1.3rem; }
    .prg-toolbar .prg-search { position: relative; flex: 1 1 220px; max-width: 360px; }
    .prg-toolbar .prg-search i { position: absolute; left: 12px; top: 50%; transform: translateY(-50%); color: #90a4ae; font-size: 1.3rem; line-height: 1; pointer-events: none; }
    .prg-toolbar .prg-search input[type=search] { box-sizing: border-box; width: 100%; height: 40px; margin: 0; padding: 0 12px 0 40px; border: 1px solid #cfd8dc; border-radius: 20px; background: #fafbfc; box-shadow: none; font-size: .95rem; transition: border-color .2s, background .2s; }
    .prg-toolbar .prg-search input[type=search]:focus { border: 1px solid #00acc1 !important; background: #fff; box-shadow: 0 0 0 2px rgba(0,172,193,.15) !important; }

    .prg-table { width: 100%; }
    .prg-table thead th { font-size: .8rem; text-transform: uppercase; letter-spacing: .5px; color: #607d8b; border-bottom: 2px solid #cfd8dc; }
    .prg-table tbody tr:hover { background: #f5fbfc; }
    .prg-table td { vertical-align: middle; }
    .prg-seq { display: inline-block; min-width: 28px; height: 28px; line-height: 28px; border-radius: 50%; background: #e0f7fa; color: #00838f; text-align: center; font-weight: 500; font-size: .85rem; }
    .prg-name { font-weight: 500; font-size: 1.05rem; color: #263238; }
    .prg-desc { color: #90a4ae; font-size: .8rem; }
    .prg-next { color: #455a64; }
    .prg-next i { vertical-align: middle; color: #90a4ae; }
    .prg-count { font-weight: 500; }
    .prg-count.is-zero { color: #b0bec5; font-weight: 400; }
    .prg-badge { display: inline-block; padding: 2px 10px; border-radius: 12px; font-size: .75rem; font-weight: 500; }
    .prg-badge.custom { background: #e8f5e9; color: #2e7d32; }
    .prg-badge.default { background: #eceff1; color: #78909c; }
    .prg-bc-action { position: absolute; right: 0.75rem; top: 50%; transform: translateY(-50%); }
    .prg-bc-action #prg-defaults-toggle { display: block; width: 40px; height: 40px; }
    .prg-bc-action #prg-defaults-toggle i { font-size: 1.5rem; line-height: 40px; }
    #prg-defaults { display: flex; flex-wrap: wrap; }
    .prg-default { display: flex; }
    .prg-default .card-panel { flex: 1; margin-top: 0; }
    .prg-default h6 { display: flex; align-items: center; margin: 0 0 4px; font-size: 1.05rem; font-weight: 500; color: #00838f; }
    .prg-default h6 i { margin-right: 8px; }
    .prg-default .prg-hint { margin: 0 0 14px; color: #90a4ae; font-size: .82rem; }
    .prg-default .prg-inline { display: flex; align-items: flex-end; gap: 12px; flex-wrap: wrap; }
    .prg-default .prg-inline .input-field { flex: 1 1 160px; margin: 0; }
    .prg-default .file-field { margin: 0; }
    .prg-default .prg-tpl-links a { margin-right: 14px; font-size: .88rem; }
    .prg-default .prg-tpl-links i { vertical-align: middle; font-size: 1.1rem; }
    .prg-empty { display: none; text-align: center; padding: 32px 0; color: #90a4ae; }

    @media (max-width: 600px) {
        .prg-hide-sm { display: none; }
    }
</style>
@endsection

@section('footer-script')
<script>
    (function () {
        var input = document.getElementById('prg-search');
        var rows = document.querySelectorAll('#prg-body tr');
        var empty = document.getElementById('prg-empty');
        var toggle = document.getElementById('prg-defaults-toggle');
        var defaults = document.getElementById('prg-defaults');
        if (toggle && defaults) {
            toggle.addEventListener('click', function (e) {
                e.preventDefault();
                var open = defaults.style.display === 'none';
                defaults.style.display = open ? '' : 'none';
                toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
                toggle.classList.toggle('orange', open);
                toggle.classList.toggle('cyan', !open);
            });
        }
        if (!input) return;
        function filter() {
            var q = input.value.trim().toLowerCase(), shown = 0;
            rows.forEach(function (tr) {
                var match = tr.getAttribute('data-name').indexOf(q) !== -1;
                tr.style.display = match ? '' : 'none';
                if (match) shown++;
            });
            empty.style.display = shown ? 'none' : 'block';
        }
        input.addEventListener('input', filter);
        input.addEventListener('search', filter); // tombol clear (x) pada input type=search
    })();
</script>
@endsection

@section('content')
@php
    $stats = collect($list)->keyBy('program_name');
    $totalHalaqoh = collect($list)->sum('halaqoh');
    $totalPeserta = collect($list)->sum('peserta');
@endphp

        <!--breadcrumbs start-->
        <div id="breadcrumbs-wrapper">
          <div class="container">
            <div class="row">
              <div class="col s12" style="position: relative">
                <div class="prg-bc-action">
                    <a href="#" id="prg-defaults-toggle" class="btn-floating btn-small waves-effect waves-light {{ $errors->any() ? 'orange darken-2' : 'cyan darken-2' }} tooltipped" data-position="left" data-tooltip="Pengaturan default (template rapot &amp; infaq)" aria-expanded="{{ $errors->any() ? 'true' : 'false' }}">
                        <i class="mdi-action-settings"></i>
                    </a>
                </div>
                <h5 class="breadcrumbs-title">Program</h5>
                <ol class="breadcrumbs">
                    <li><a href="/" class="cyan-text">Dashboard</a></li>
                    <li class="active">Program</li>
                </ol>
              </div>
            </div>
          </div>
        </div>
        <!--breadcrumbs end-->

        <!--start container-->
        <div class="container" style="margin-bottom: 25px">
            <div class="section">
                <div class="row">
                    <div class="col s12">
                        @include('layouts.materialized.components.alert')
                    </div>
                </div>

                {{-- Pengaturan default (disembunyikan, buka lewat ikon cogs) --}}
                <div class="row" id="prg-defaults" style="{{ $errors->any() ? '' : 'display: none' }}">
                    <div class="col s12 m6 prg-default">
                        <div class="card-panel">
                            <h6><i class="mdi-editor-insert-drive-file"></i>Template Rapot Default</h6>
                            <p class="prg-hint">Dipakai semua program yang belum punya template khusus. Jika kosong, dipakai template bawaan sistem.</p>
                            <form action="{{ route('program.default.raport') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                <div class="prg-tpl-links" style="margin-bottom: 10px">
                                    @if ($defaultRaport && $defaultRaport->value)
                                        <span class="prg-badge custom">Terunggah</span>
                                        <a href="{{ route('settings.download', $defaultRaport) }}"><i class="mdi-file-file-download"></i> Unduh</a>
                                        <label><input type="checkbox" name="remove_default_raport" value="1"><span>Hapus</span></label>
                                    @else
                                        <span class="prg-badge default">Bawaan sistem</span>
                                    @endif
                                </div>
                                <div class="prg-inline">
                                    <div class="file-field input-field">
                                        <div class="btn btn-small cyan darken-2 waves-effect waves-light"><span>Pilih .docx</span><input type="file" name="raport_template_default" accept=".docx"></div>
                                        <div class="file-path-wrapper"><input class="file-path validate" type="text" placeholder="Maks 5MB"></div>
                                    </div>
                                    <button type="submit" class="btn btn-small green waves-effect waves-light"><i class="mdi-content-save left"></i>Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col s12 m6 prg-default">
                        <div class="card-panel">
                            <h6><i class="mdi-editor-attach-money"></i>Infaq Default</h6>
                            <p class="prg-hint">Infaq per peserta untuk semua program. Setiap program dapat menimpanya di halaman edit.</p>
                            <form action="{{ route('program.default.infaq') }}" method="POST">
                                @csrf
                                <div class="prg-inline">
                                    <div class="input-field">
                                        <input type="number" id="default_infaq" name="default_infaq" value="{{ old('default_infaq', (int) $defaultInfaq) }}" min="0" step="1000" required>
                                        <label for="default_infaq" class="active">Infaq (Rp)</label>
                                    </div>
                                    <button type="submit" class="btn btn-small green waves-effect waves-light"><i class="mdi-content-save left"></i>Simpan</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                {{-- Ringkasan semester aktif --}}
                <div class="row">
                    <div class="col s12 m4">
                        <div class="prg-stat cyan darken-2 white-text z-depth-1">
                            <i class="mdi-social-school prg-stat-icon"></i>
                            <div>
                                <div class="prg-stat-value">{{ count($programs) }}</div>
                                <div class="prg-stat-label">Program</div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m4">
                        <div class="prg-stat teal darken-1 white-text z-depth-1">
                            <i class="mdi-social-group prg-stat-icon"></i>
                            <div>
                                <div class="prg-stat-value">{{ $totalHalaqoh }}</div>
                                <div class="prg-stat-label">Halaqoh semester aktif</div>
                            </div>
                        </div>
                    </div>
                    <div class="col s12 m4">
                        <div class="prg-stat indigo darken-1 white-text z-depth-1">
                            <i class="mdi-action-account-child prg-stat-icon"></i>
                            <div>
                                <div class="prg-stat-value">{{ $totalPeserta }}</div>
                                <div class="prg-stat-label">Peserta semester aktif</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12">
                        <div class="card-panel">
                            <div class="prg-toolbar">
                                <h5>Daftar Program</h5>
                                <div class="prg-search">
                                    <i class="mdi-action-search"></i>
                                    <input type="search" id="prg-search" placeholder="Cari program..." autocomplete="off">
                                </div>
                                <a href="/program/add" class="btn green waves-effect waves-light" title="Tambah Program">
                                    <i class="mdi-content-add left"></i>Tambah Program
                                </a>
                            </div>

                            <table class="prg-table highlight responsive-table">
                                <thead>
                                    <tr>
                                        <th style="width: 60px">Urutan</th>
                                        <th>Program</th>
                                        <th>Program Selanjutnya</th>
                                        <th class="center-align">Halaqoh</th>
                                        <th class="center-align">Peserta</th>
                                        <th class="right-align">Infaq</th>
                                        <th class="prg-hide-sm">Template Rapot</th>
                                        <th class="center-align" style="width: 80px">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="prg-body">
                                    @foreach ($programs as $p)
                                        @php $st = $stats->get($p->name); @endphp
                                        <tr data-name="{{ strtolower($p->name.' '.$p->description.' '.$p->next_program) }}">
                                            <td><span class="prg-seq">{{ $p->sequence ?? '-' }}</span></td>
                                            <td>
                                                <div class="prg-name">{{ $p->name }}</div>
                                                @if ($p->description)
                                                    <div class="prg-desc">{{ $p->description }}</div>
                                                @endif
                                            </td>
                                            <td class="prg-next">
                                                @if ($p->next_program)
                                                    <i class="mdi-navigation-arrow-forward tiny"></i> {{ $p->next_program }}
                                                @else
                                                    <span class="grey-text text-lighten-1">&mdash;</span>
                                                @endif
                                            </td>
                                            <td class="center-align"><span class="prg-count {{ ($st->halaqoh ?? 0) ? '' : 'is-zero' }}">{{ $st->halaqoh ?? 0 }}</span></td>
                                            <td class="center-align"><span class="prg-count {{ ($st->peserta ?? 0) ? '' : 'is-zero' }}">{{ $st->peserta ?? 0 }}</span></td>
                                            <td class="right-align">
                                                Rp {{ number_format($p->effectiveInfaq($defaultInfaq), 0, ',', '.') }}
                                                @if ($p->infaq === null)
                                                    <div class="prg-desc">default</div>
                                                @endif
                                            </td>
                                            <td class="prg-hide-sm">
                                                @if ($p->raport_template)
                                                    <span class="prg-badge custom">Khusus</span>
                                                @else
                                                    <span class="prg-badge default">Default</span>
                                                @endif
                                            </td>
                                            <td class="center-align">
                                                <a href="/program/edit/{{ $p->id }}" class="btn-floating btn-small waves-effect waves-light orange tooltipped" data-position="left" data-tooltip="Edit Program">
                                                    <i class="mdi-editor-mode-edit"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                            <div id="prg-empty" class="prg-empty">Tidak ada program yang cocok dengan pencarian.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--end container-->

@endsection
