@extends('layouts.materialized')

@section('title', 'Pengaturan Daftar Ulang')

@section('header-script')
<style type="text/css">
    .du-setting textarea { min-height: 5rem; padding: .5rem; border: 1px solid #ccc; border-radius: 2px; }
    .du-setting .preview { background: #fff8e1; border-left: 4px solid #ffa000; padding: .5rem .75rem; margin-top: .25rem; font-size: .9rem; }
    .du-setting .hint { color: #888; font-size: .8rem; }
</style>
@endsection

@section('footer-script')
<script>
    document.querySelectorAll('.du-setting textarea[data-preview]').forEach(function (el) {
        var target = document.getElementById(el.dataset.preview);
        el.addEventListener('input', function () { target.innerHTML = el.value; });
    });
</script>
@endsection

@section('content')
    <!--breadcrumbs start-->
    <div id="breadcrumbs-wrapper">
        <div class="container">
            <div class="row">
                <div class="col s12 m12 l12">
                    <h5 class="breadcrumbs-title">Pengaturan Daftar Ulang</h5>
                    <ol class="breadcrumbs">
                        <li><a href="/" class="cyan-text">Home</a></li>
                        <li><a href="{{ route('du') }}" class="cyan-text">Daftar Ulang</a></li>
                        <li class="active">Pengaturan</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
    <!--breadcrumbs end-->

    <div class="container" style="margin-bottom: 25px">
        <section class="section du-setting">

            <div class="row">
                <div class="col s12">
                    @include('layouts.materialized.components.alert')
                    @if ($errors->any())
                        <div class="card-panel red lighten-4 red-text text-darken-4">
                            @foreach ($errors->all() as $error)
                                <div>{{ $error }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <form action="{{ route('du.pengaturan.save') }}" method="POST" autocomplete="off">
                @csrf
                <div class="row">
                    <div class="col s12">
                        <div class="card-panel">
                            <h5 class="card-title">Status Pendaftaran</h5>
                            <div class="switch" style="margin: 1rem 0">
                                <label>
                                    Ditutup
                                    <input type="checkbox" name="du_open" value="1" {{ old('du_open', $values['du_open']) ? 'checked' : '' }}>
                                    <span class="lever"></span>
                                    Dibuka
                                </label>
                            </div>
                            <label for="du_closed_title">{{ $definitions['du_closed_title'][0] }}</label>
                            <input type="text" id="du_closed_title" name="du_closed_title" maxlength="100" required
                                value="{{ old('du_closed_title', $values['du_closed_title']) }}">
                            <label for="du_closed_message">{{ $definitions['du_closed_message'][0] }}</label>
                            <textarea id="du_closed_message" name="du_closed_message" class="browser-default" style="width:100%"
                                data-preview="preview-du_closed_message">{{ old('du_closed_message', $values['du_closed_message']) }}</textarea>
                            <div class="preview" id="preview-du_closed_message">{!! old('du_closed_message', $values['du_closed_message']) !!}</div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col s12 l5">
                        <div class="card-panel">
                            <h5 class="card-title">Infaq Daftar Ulang</h5>
                            @foreach ($definitions as $key => [$label, $type, $default])
                                @continue($type !== 'int')
                                <div class="row" style="margin-bottom: 0">
                                    <div class="col s12">
                                        <label for="{{ $key }}">{{ $label }} (Rp)</label>
                                        <input type="number" id="{{ $key }}" name="{{ $key }}" min="0" step="1" required
                                            value="{{ old($key, $values[$key]) }}">
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="col s12 l7">
                        <div class="card-panel">
                            <h5 class="card-title">Notifikasi & Promo</h5>
                            <p class="hint">Boleh memakai tag HTML sederhana, misalnya <code>&lt;b&gt;teks tebal&lt;/b&gt;</code>. Kosongkan untuk menyembunyikan.</p>
                            @foreach ($definitions as $key => [$label, $type, $default])
                                @continue($type !== 'html' || $key === 'du_closed_message')
                                <div style="margin-bottom: 1.25rem">
                                    <label for="{{ $key }}">{{ $label }}</label>
                                    <textarea id="{{ $key }}" name="{{ $key }}" class="browser-default" style="width:100%"
                                        data-preview="preview-{{ $key }}">{{ old($key, $values[$key]) }}</textarea>
                                    <div class="preview" id="preview-{{ $key }}">{!! old($key, $values[$key]) !!}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col s12">
                        <button type="submit" class="btn cyan waves-effect waves-light">Simpan</button>
                        <a href="{{ route('du') }}" class="btn-flat">Kembali</a>
                    </div>
                </div>
            </form>

        </section>
    </div>
@endsection
