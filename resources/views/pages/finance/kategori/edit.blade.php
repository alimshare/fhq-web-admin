@extends('layouts.materialized')

@section('title', 'Edit Kategori')

@section('content')
<div class="row">
    <div class="col s12 m8 l6 offset-m2 offset-l3">
        <h5 class="page-title">Edit Kategori Transaksi</h5>

        <div class="card">
            <div class="card-content">
                @if($errors->any())
                <div class="card-panel red lighten-5 red-text text-darken-3"
                     style="border-left:4px solid #e53935;border-radius:4px;padding:14px 16px;margin-bottom:16px;">
                    <ul style="margin:0;padding-left:18px;list-style:disc;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('keuangan.kategori.update', $kategori->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row" style="margin-bottom:0;">
                        <div class="col s12" style="margin-bottom:16px;">
                            <label for="jenis" style="font-size:.85rem;color:#555;">Jenis Transaksi <span class="red-text">*</span></label>
                            <select name="jenis" id="jenis" class="browser-default" style="margin-top:6px;">
                                <option value="masuk"  {{ old('jenis', $kategori->jenis) === 'masuk'  ? 'selected' : '' }}>Kas Masuk</option>
                                <option value="keluar" {{ old('jenis', $kategori->jenis) === 'keluar' ? 'selected' : '' }}>Kas Keluar</option>
                            </select>
                        </div>

                        <div class="input-field col s12">
                            <input type="text" name="nama" id="nama" maxlength="100"
                                   value="{{ old('nama', $kategori->nama) }}" required>
                            <label for="nama" class="active">Nama Kategori <span class="red-text">*</span></label>
                        </div>

                        <div class="input-field col s12">
                            <input type="number" name="urutan" id="urutan" min="0" max="9999"
                                   value="{{ old('urutan', $kategori->urutan) }}">
                            <label for="urutan" class="active">Urutan Tampil</label>
                            <span class="helper-text">Angka lebih kecil tampil lebih dulu. Default: 0.</span>
                        </div>
                    </div>

                    <div style="margin-top:8px;display:flex;gap:8px;">
                        <button type="submit" class="btn waves-effect waves-light cyan">
                            <i class="mdi-content-save left"></i> Simpan Perubahan
                        </button>
                        <a href="{{ route('keuangan.kategori.index') }}" class="btn-flat waves-effect grey-text">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
