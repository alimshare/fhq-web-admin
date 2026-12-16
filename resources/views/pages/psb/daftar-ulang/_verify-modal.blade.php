{{-- Modal verifikasi DU: input nominal -> insert ke Transaction (kas masuk). Butuh $kategoriMasuk. --}}
<div id="modal-verify" class="modal">
    <div class="modal-content">
        <h5>Verifikasi Daftar Ulang</h5>
        <p id="verify-info" class="grey-text"></p>
        <div class="row">
            <div class="col s12 m6">
                <label for="verify-tanggal">Tanggal</label>
                <input type="date" id="verify-tanggal" value="{{ date('Y-m-d') }}">
            </div>
            <div class="col s12 m6">
                <label for="verify-kategori">Kategori (Kas Masuk)</label>
                <select id="verify-kategori" class="browser-default">
                    @foreach ($kategoriMasuk as $k)
                        <option value="{{ $k['id'] }}">{{ $k['nama'] }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col s12">
                <label for="verify-jumlah">Nominal (Rp)</label>
                <input type="number" id="verify-jumlah" min="0" step="any" placeholder="0">
            </div>
            <div class="col s12">
                <label for="verify-keterangan">Keterangan</label>
                <textarea id="verify-keterangan" class="materialize-textarea" maxlength="1000" rows="2"></textarea>
            </div>
        </div>
        <p class="red-text" id="verify-error" style="display:none"></p>
    </div>
    <div class="modal-footer">
        <a href="#" class="waves-effect btn-flat modal-action modal-close" onclick="cancelVerify()">Batal</a>
        <a href="#" class="waves-effect waves-green btn-flat" id="verify-submit" onclick="submitVerify(); return false;">Verifikasi &amp; Simpan Transaksi</a>
    </div>
</div>

<script type="text/javascript">
    let verifyTarget = null;

    function verify(e) {
        // Biarkan state checkbox ditentukan oleh hasil server
        verifyTarget = e;
        const id = $(e).data('id');
        const name = $(e).data('name') || '';

        if (!e.checked) {
            // Batalkan verifikasi
            if (!confirm('Batalkan verifikasi' + (name ? ' ' + name : '') + '? Transaksi terkait akan dihapus.')) {
                e.checked = true;
                return;
            }
            $.ajax({
                url: `/daftar-ulang/${id}/verify`,
                method: 'PATCH',
                data: { _token: '{{ csrf_token() }}' },
                success: function () { location.reload(); },
                error: function () { e.checked = true; alert('Gagal membatalkan verifikasi'); }
            });
            return;
        }

        // Verifikasi baru -> tampilkan modal input nominal
        e.checked = false;
        $('#verify-info').text(name ? 'Santri: ' + name : '');
        const program = $(e).data('program') || '';
        const nis = $(e).data('nis') || '';
        $('#verify-keterangan').val(name + ' - ' + program + '\nNIS ' + nis);
        $('#verify-jumlah').val('');
        $('#verify-error').hide();
        $('#modal-verify').openModal({ dismissible: false });
        setTimeout(function () { $('#verify-jumlah').focus(); }, 300);
    }

    function cancelVerify() {
        if (verifyTarget) verifyTarget.checked = false;
        verifyTarget = null;
    }

    function submitVerify() {
        if (!verifyTarget) return;
        const jumlah = $('#verify-jumlah').val();
        if (jumlah === '' || parseFloat(jumlah) < 0) {
            $('#verify-error').text('Nominal wajib diisi').show();
            return;
        }
        $('#verify-submit').css('pointer-events', 'none');
        $.ajax({
            url: `/daftar-ulang/${$(verifyTarget).data('id')}/verify`,
            method: 'PATCH',
            data: {
                _token: '{{ csrf_token() }}',
                tanggal: $('#verify-tanggal').val(),
                category_id: $('#verify-kategori').val(),
                jumlah: jumlah,
                keterangan: $('#verify-keterangan').val()
            },
            success: function () { location.reload(); },
            error: function (xhr) {
                const msg = xhr.responseJSON && xhr.responseJSON.errors
                    ? Object.values(xhr.responseJSON.errors).flat().join(', ')
                    : 'Gagal menyimpan verifikasi';
                $('#verify-error').text(msg).show();
                $('#verify-submit').css('pointer-events', '');
            }
        });
    }
</script>
