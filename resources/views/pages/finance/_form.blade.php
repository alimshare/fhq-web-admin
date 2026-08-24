{{--
    Form transaksi kas, dipakai bersama oleh create & edit.
    Variabel: $action, $method, $submitLabel, $kategoriOptions, $transaction (nullable)
--}}
@php
    $trx        = $transaction ?? null;
    $jenisAktif = old('jenis', $trx->jenis ?? 'masuk');
    $jumlahRaw  = old('jumlah', $trx->jumlah ?? '');
    $jumlahView = $jumlahRaw !== '' && $jumlahRaw !== null ? number_format((float) $jumlahRaw, 0, ',', '.') : '';
    $kategoriAktif = old('category_id', $trx->category_id ?? '');
    $isImage    = $trx && $trx->attachment
        && \Illuminate\Support\Str::endsWith(strtolower($trx->attachment), ['.jpg', '.jpeg', '.png']);
@endphp

<form action="{{ $action }}" method="POST" enctype="multipart/form-data" id="finForm">
    @csrf
    @if($method !== 'POST')
        @method($method)
    @endif

    <div class="row">
        {{-- ================= Kolom utama ================= --}}
        <div class="col s12 l8">
            <div class="card fin-card">
                <div class="card-content">

                    @if($errors->any())
                    <div class="card-panel red lighten-5 red-text text-darken-3"
                         style="border-left: 4px solid #e53935; border-radius: 4px; padding: 14px 16px;">
                        <strong>Periksa kembali isian berikut:</strong>
                        <ul style="margin: 8px 0 0; padding-left: 18px; list-style: disc;">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Jenis: pilihan besar, bukan dropdown --}}
                    <p class="fin-label">Jenis Transaksi</p>
                    <div class="fin-jenis-group">
                        <label class="fin-jenis-option in {{ $jenisAktif === 'masuk' ? 'is-active' : '' }}">
                            <input type="radio" name="jenis" value="masuk" {{ $jenisAktif === 'masuk' ? 'checked' : '' }} required>
                            <i class="mdi-action-trending-up"></i>
                            <span class="title">Kas Masuk</span>
                            <span class="desc">Pemasukan / penerimaan</span>
                        </label>
                        <label class="fin-jenis-option out {{ $jenisAktif === 'keluar' ? 'is-active' : '' }}">
                            <input type="radio" name="jenis" value="keluar" {{ $jenisAktif === 'keluar' ? 'checked' : '' }} required>
                            <i class="mdi-action-trending-down"></i>
                            <span class="title">Kas Keluar</span>
                            <span class="desc">Pengeluaran / belanja</span>
                        </label>
                    </div>

                    <div class="row" style="margin-top: 24px;">
                        {{-- Jumlah --}}
                        <div class="col s12 m6">
                            <p class="fin-label">Jumlah <span class="req">*</span></p>
                            <div class="fin-money {{ $errors->has('jumlah') ? 'has-error' : '' }}">
                                <span class="prefix">Rp</span>
                                <input type="text" id="jumlahDisplay" inputmode="numeric" autocomplete="off"
                                       placeholder="0" value="{{ $jumlahView }}">
                            </div>
                            <input type="hidden" name="jumlah" id="jumlah" value="{{ $jumlahRaw }}">
                            @error('jumlah') <span class="fin-error">{{ $message }}</span> @enderror
                            <span class="fin-hint" id="jumlahTerbilang"></span>
                        </div>

                        {{-- Tanggal --}}
                        <div class="col s12 m6">
                            <p class="fin-label">Tanggal <span class="req">*</span></p>
                            <input type="date" name="tanggal" id="tanggal" class="fin-input {{ $errors->has('tanggal') ? 'has-error' : '' }}"
                                   value="{{ old('tanggal', $trx ? $trx->tanggal->format('Y-m-d') : date('Y-m-d')) }}" required>
                            @error('tanggal') <span class="fin-error">{{ $message }}</span> @enderror
                            <span class="fin-hint">
                                <a href="#!" class="js-set-today">Hari ini</a> &middot;
                                <a href="#!" class="js-set-yesterday">Kemarin</a>
                            </span>
                        </div>
                    </div>

                    {{-- Kategori --}}
                    <div class="row" style="margin-bottom: 0;">
                        <div class="col s12">
                            <p class="fin-label">Kategori</p>
                            <select id="kategori" name="category_id" class="browser-default fin-input">
                                <option value="">— Tanpa kategori —</option>
                                @foreach($kategoriOptions as $jenis => $daftar)
                                    <optgroup label="{{ $jenis === 'masuk' ? 'Kas Masuk' : 'Kas Keluar' }}" data-jenis="{{ $jenis }}">
                                        @foreach($daftar as $kat)
                                        <option value="{{ $kat['id'] }}" data-jenis="{{ $jenis }}"
                                            {{ (string)$kategoriAktif === (string)$kat['id'] ? 'selected' : '' }}>{{ $kat['nama'] }}</option>
                                        @endforeach
                                    </optgroup>
                                @endforeach
                                @allow('add-keuangan-kategori')
                                <option value="__OTHER__">+ Tambah kategori baru…</option>
                                @endallow
                            </select>
                            <span class="fin-hint">Pilih kategori yang sudah ada agar laporan tetap rapi.</span>
                            @error('category_id') <span class="fin-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Keterangan --}}
                    <div class="row" style="margin-bottom: 0;">
                        <div class="col s12">
                            <p class="fin-label">Keterangan</p>
                            <textarea name="keterangan" id="keterangan" class="fin-input fin-textarea" rows="3"
                                      maxlength="500" placeholder="Rincian transaksi, nama pihak terkait, nomor nota…">{{ old('keterangan', $trx->keterangan ?? '') }}</textarea>
                            <span class="fin-hint"><span id="keteranganCount">0</span>/500 karakter</span>
                            @error('keterangan') <span class="fin-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    {{-- Lampiran --}}
                    <div class="row" style="margin-bottom: 0;">
                        <div class="col s12">
                            <p class="fin-label">Bukti Transaksi</p>

                            @if($trx && $trx->attachment)
                            <div class="fin-attachment-current">
                                @if($isImage)
                                    <img src="{{ $trx->attachment_url }}" alt="Bukti transaksi">
                                @else
                                    <span class="fin-file-icon"><i class="mdi-editor-attach-file"></i></span>
                                @endif
                                <div class="meta">
                                    <strong>Lampiran tersimpan</strong>
                                    <a href="{{ $trx->attachment_url }}" target="_blank" rel="noopener">Lihat file</a>
                                    <span class="fin-remove-check">
                                        <input type="checkbox" name="remove_attachment" value="1" id="removeAttachment" class="filled-in">
                                        <label for="removeAttachment">Hapus lampiran ini</label>
                                    </span>
                                </div>
                            </div>
                            @endif

                            <div class="file-field input-field" style="margin-top: 8px;">
                                <div class="btn grey lighten-1">
                                    <span>{{ $trx && $trx->attachment ? 'Ganti File' : 'Pilih File' }}</span>
                                    <input type="file" name="attachment" id="attachment" accept=".jpg,.jpeg,.png,.pdf">
                                </div>
                                <div class="file-path-wrapper">
                                    <input class="file-path" type="text" placeholder="Opsional — jpg, png, atau pdf (maks 4 MB)">
                                </div>
                            </div>
                            @error('attachment') <span class="fin-error">{{ $message }}</span> @enderror
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- ================= Kolom pratinjau ================= --}}
        <div class="col s12 l4">
            <div class="card fin-card fin-preview-card">
                <div class="card-content">
                    <p class="fin-section-title"><i class="mdi-image-remove-red-eye"></i> Pratinjau</p>
                    <p class="fin-muted" style="margin-top: -8px;">Beginilah transaksi ini akan tampil di daftar.</p>

                    <div class="fin-preview" id="finPreview">
                        <span class="fin-badge in" id="previewBadge"><i class="mdi-action-trending-up"></i> Masuk</span>
                        <p class="amount in" id="previewAmount">Rp 0</p>
                        <p class="meta"><span id="previewKategori">Tanpa kategori</span> &middot; <span id="previewTanggal">—</span></p>
                    </div>

                    <div class="fin-tips">
                        <p><i class="mdi-action-info-outline"></i> Nominal cukup diketik angkanya, pemisah ribuan muncul otomatis.</p>
                        <p><i class="mdi-action-info-outline"></i> Unggah bukti agar transaksi mudah diaudit di kemudian hari.</p>
                    </div>
                </div>
            </div>

            <div class="fin-submit-bar">
                <button type="submit" class="btn waves-effect waves-light cyan" style="width: 100%;">
                    <i class="mdi-content-save left"></i> {{ $submitLabel }}
                </button>
                <a href="{{ route('keuangan.index') }}" class="btn-flat waves-effect grey-text" style="width: 100%; margin-top: 8px;">Batal</a>
            </div>
        </div>
    </div>
</form>

@allow('add-keuangan-kategori')
{{-- Modal tambah kategori baru via AJAX --}}
<div id="modalKategoriBaru" class="modal" style="max-width: 480px; width: 92%;">
    <div class="modal-content">
        <h5 style="margin-top: 0; font-size: 1rem; font-weight: 700; color: #37474f;">Tambah Kategori Baru</h5>

        <div id="modalKategoriError"
             style="display: none; border-left: 4px solid #e53935; border-radius: 4px;
                    padding: 10px 14px; margin-bottom: 14px; background: #ffebee; color: #c62828; font-size: .85rem;"></div>

        <div class="input-field" style="margin-top: 0;">
            <input type="text" id="inputKategoriBaru" maxlength="100" autocomplete="off">
            <label for="inputKategoriBaru">Nama Kategori</label>
        </div>

        <p style="font-size: .8rem; color: #90a4ae; margin: -8px 0 0;">
            Jenis: <strong id="labelKategoriJenis"></strong>
        </p>
    </div>
    <div class="modal-footer">
        <a href="#!" id="btnBatalKategori" class="modal-action modal-close btn-flat waves-effect grey-text">Batal</a>
        <button type="button" id="btnSimpanKategori" class="btn waves-effect waves-light cyan">
            <i class="mdi-content-save left"></i> Simpan
        </button>
    </div>
</div>
@endallow
