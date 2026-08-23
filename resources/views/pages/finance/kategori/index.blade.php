@extends('layouts.materialized')

@section('title', 'Kategori Transaksi')

@section('content')
<div class="row">
    <div class="col s12">
        <h5 class="page-title">Kategori Transaksi</h5>
    </div>
</div>

@if(session('success'))
<div class="row">
    <div class="col s12">
        <div class="card-panel green lighten-5 green-text text-darken-3" style="border-left:4px solid #43a047;border-radius:4px;padding:14px 16px;">
            {{ session('success') }}
        </div>
    </div>
</div>
@endif

@if(session('error'))
<div class="row">
    <div class="col s12">
        <div class="card-panel red lighten-5 red-text text-darken-3" style="border-left:4px solid #e53935;border-radius:4px;padding:14px 16px;">
            {{ session('error') }}
        </div>
    </div>
</div>
@endif

<div class="row">
    {{-- Kas Masuk --}}
    <div class="col s12 m6">
        <div class="card">
            <div class="card-content">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <span class="card-title" style="font-size:1.1rem;font-weight:600;">
                        <i class="mdi-action-trending-up green-text" style="vertical-align:middle;margin-right:6px;"></i>
                        Kas Masuk
                    </span>
                    @allow('add-keuangan-kategori')
                    <a href="{{ route('keuangan.kategori.create', ['jenis' => 'masuk']) }}" class="btn btn-small waves-effect waves-light green">
                        <i class="mdi-content-add left"></i> Tambah
                    </a>
                    @endallow
                </div>

                @if($masuk->isEmpty())
                    <p class="grey-text center-align" style="padding:24px 0;">Belum ada kategori kas masuk.</p>
                @else
                <table class="striped responsive-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th style="width:60px;text-align:center;">Urutan</th>
                            <th style="width:80px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($masuk as $item)
                        @php $inUse = isset($usedSet['masuk|' . $item->nama]); @endphp
                        <tr>
                            <td>
                                {{ $item->nama }}
                                @if($inUse)
                                    <span style="font-size:.7rem;color:#90a4ae;margin-left:6px;">· digunakan</span>
                                @endif
                            </td>
                            <td style="text-align:center;">{{ $item->urutan }}</td>
                            <td style="text-align:right;white-space:nowrap;">
                                @allow('edit-keuangan-kategori')
                                <a href="{{ route('keuangan.kategori.edit', $item->id) }}" class="btn-flat btn-small waves-effect" title="Edit">
                                    <i class="mdi-editor-mode-edit grey-text"></i>
                                </a>
                                @endallow
                                @allow('delete-keuangan-kategori')
                                @if($inUse)
                                    <button type="button" class="btn-flat btn-small" disabled
                                            title="Tidak bisa dihapus — sudah digunakan pada transaksi"
                                            style="cursor:not-allowed;">
                                        <i class="mdi-action-delete" style="color:#cfd8dc;"></i>
                                    </button>
                                @else
                                <form action="{{ route('keuangan.kategori.destroy', $item->id) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Hapus kategori {{ addslashes($item->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-flat btn-small waves-effect" title="Hapus">
                                        <i class="mdi-action-delete red-text"></i>
                                    </button>
                                </form>
                                @endif
                                @endallow
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>

    {{-- Kas Keluar --}}
    <div class="col s12 m6">
        <div class="card">
            <div class="card-content">
                <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:16px;">
                    <span class="card-title" style="font-size:1.1rem;font-weight:600;">
                        <i class="mdi-action-trending-down red-text" style="vertical-align:middle;margin-right:6px;"></i>
                        Kas Keluar
                    </span>
                    @allow('add-keuangan-kategori')
                    <a href="{{ route('keuangan.kategori.create', ['jenis' => 'keluar']) }}" class="btn btn-small waves-effect waves-light red">
                        <i class="mdi-content-add left"></i> Tambah
                    </a>
                    @endallow
                </div>

                @if($keluar->isEmpty())
                    <p class="grey-text center-align" style="padding:24px 0;">Belum ada kategori kas keluar.</p>
                @else
                <table class="striped responsive-table">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th style="width:60px;text-align:center;">Urutan</th>
                            <th style="width:80px;"></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($keluar as $item)
                        @php $inUse = isset($usedSet['keluar|' . $item->nama]); @endphp
                        <tr>
                            <td>
                                {{ $item->nama }}
                                @if($inUse)
                                    <span style="font-size:.7rem;color:#90a4ae;margin-left:6px;">· digunakan</span>
                                @endif
                            </td>
                            <td style="text-align:center;">{{ $item->urutan }}</td>
                            <td style="text-align:right;white-space:nowrap;">
                                @allow('edit-keuangan-kategori')
                                <a href="{{ route('keuangan.kategori.edit', $item->id) }}" class="btn-flat btn-small waves-effect" title="Edit">
                                    <i class="mdi-editor-mode-edit grey-text"></i>
                                </a>
                                @endallow
                                @allow('delete-keuangan-kategori')
                                @if($inUse)
                                    <button type="button" class="btn-flat btn-small" disabled
                                            title="Tidak bisa dihapus — sudah digunakan pada transaksi"
                                            style="cursor:not-allowed;">
                                        <i class="mdi-action-delete" style="color:#cfd8dc;"></i>
                                    </button>
                                @else
                                <form action="{{ route('keuangan.kategori.destroy', $item->id) }}" method="POST" style="display:inline;"
                                      onsubmit="return confirm('Hapus kategori {{ addslashes($item->nama) }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn-flat btn-small waves-effect" title="Hapus">
                                        <i class="mdi-action-delete red-text"></i>
                                    </button>
                                </form>
                                @endif
                                @endallow
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
