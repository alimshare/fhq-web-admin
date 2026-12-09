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
              <div class="col s12">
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
