{{-- Script bersama untuk form tambah & edit transaksi. --}}
<script type="text/javascript">
$(function () {

    var KATEGORI       = @json($kategoriOptions);
    var CSRF           = '{{ csrf_token() }}';
    var QUICK_ADD_URL  = '{{ route('keuangan.kategori.quick-add') }}';
    var BULAN          = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var nf             = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    var $jumlah        = $('#jumlah');
    var $jumlahDisplay = $('#jumlahDisplay');
    var $kategori      = $('#kategori');

    /* ---------- Jenis ---------- */
    function jenisTerpilih() {
        return $('input[name=jenis]:checked').val() || 'masuk';
    }

    $('input[name=jenis]').on('change', function () {
        $('.fin-jenis-option').removeClass('is-active');
        $(this).closest('.fin-jenis-option').addClass('is-active');
        isiKategori(jenisTerpilih(), null);
        render();
    });

    /* ---------- Kategori mengikuti jenis ---------- */
    function isiKategori(jenis, pilihan) {
        var terpilih = pilihan !== null && pilihan !== undefined ? pilihan : $kategori.val();
        var daftar   = (KATEGORI[jenis] || []).slice();

        // Kategori tersimpan yang tidak ada di daftar jenis ini tetap ditawarkan,
        // supaya nilai lama tidak hilang diam-diam saat mengedit transaksi.
        if (terpilih && daftar.indexOf(terpilih) === -1) {
            daftar.push(terpilih);
        }

        var masihAda = daftar.indexOf(terpilih) !== -1;

        var html = '<option value="">— Tanpa kategori —</option>';
        daftar.forEach(function (nama) {
            var sel = (masihAda && nama === terpilih) ? ' selected' : '';
            html += '<option value="' + $('<div>').text(nama).html() + '"' + sel + '>' + $('<div>').text(nama).html() + '</option>';
        });
        if (hasOtherOpt) {
            html += '<option value="__OTHER__">+ Tambah kategori baru\u2026</option>';
        }

        $kategori.html(html);
    }

    var $prevKategori  = '';  // Nilai sebelum user memilih __OTHER__
    var hasOtherOpt   = $kategori.find('option[value="__OTHER__"]').length > 0;

    $kategori.on('change', function () {
        if ($kategori.val() === '__OTHER__') {
            bukaModalKategori();
        } else {
            render();
        }
    });

    /* ---------- Modal tambah kategori baru ---------- */
    function bukaModalKategori() {
        var jenis = jenisTerpilih();
        $('#inputKategoriBaru').val('');
        $('#modalKategoriError').hide().text('');
        $('#labelKategoriJenis').text(jenis === 'masuk' ? 'Kas Masuk' : 'Kas Keluar');
        $('#modalKategoriBaru').openModal({
            dismissible: false,
            complete: function () {
                // Jika ditutup tanpa menyimpan, kembalikan ke pilihan sebelumnya
                if ($kategori.val() === '__OTHER__') {
                    $kategori.val($prevKategori);
                    render();
                }
            }
        });
        setTimeout(function () { $('#inputKategoriBaru').focus(); }, 300);
    }

    $('#btnSimpanKategori').on('click', function () {
        var nama  = $('#inputKategoriBaru').val().trim();
        var jenis = jenisTerpilih();

        if (!nama) {
            $('#modalKategoriError').text('Nama kategori tidak boleh kosong.').show();
            return;
        }

        var $btn = $(this).prop('disabled', true).text('Menyimpan…');

        $.ajax({
            url    : QUICK_ADD_URL,
            method : 'POST',
            data   : { _token: CSRF, nama: nama, jenis: jenis },
            success: function (res) {
                // Tambahkan ke daftar lokal
                if (!KATEGORI[res.jenis]) { KATEGORI[res.jenis] = []; }
                if (KATEGORI[res.jenis].indexOf(res.nama) === -1) {
                    KATEGORI[res.jenis].push(res.nama);
                }
                // Rebuild dropdown lalu pilih kategori baru
                isiKategori(jenis, res.nama);
                render();
                $('#modalKategoriBaru').closeModal();
            },
            error  : function (xhr) {
                var msg = (xhr.responseJSON && xhr.responseJSON.message)
                    ? xhr.responseJSON.message
                    : 'Gagal menyimpan kategori. Coba lagi.';
                $('#modalKategoriError').text(msg).show();
            },
            complete: function () {
                $btn.prop('disabled', false).html('<i class="mdi-content-save left"></i> Simpan');
            }
        });
    });

    // Enter di input = klik simpan
    $('#inputKategoriBaru').on('keydown', function (e) {
        if (e.key === 'Enter') { e.preventDefault(); $('#btnSimpanKategori').trigger('click'); }
    });

    // Simpan nilai sebelum user berinteraksi dengan select
    $kategori.on('mousedown focus', function () {
        if ($kategori.val() !== '__OTHER__') { $prevKategori = $kategori.val(); }
    });

    /* ---------- Nominal ---------- */
    $jumlahDisplay.on('input', function () {
        var angka = this.value.replace(/[^\d]/g, '');
        $jumlah.val(angka);
        this.value = angka ? nf.format(parseInt(angka, 10)) : '';
        render();
    });

    function ringkasNominal(angka) {
        if (!angka) { return ''; }
        if (angka >= 1000000000) { return '± ' + (angka / 1000000000).toFixed(1).replace('.', ',') + ' miliar rupiah'; }
        if (angka >= 1000000)    { return '± ' + (angka / 1000000).toFixed(1).replace('.', ',') + ' juta rupiah'; }
        if (angka >= 1000)       { return '± ' + Math.round(angka / 1000) + ' ribu rupiah'; }
        return angka + ' rupiah';
    }

    /* ---------- Tanggal ---------- */
    function isoTanggal(offsetHari) {
        var d = new Date();
        d.setDate(d.getDate() - offsetHari);
        return d.getFullYear() + '-'
            + ('0' + (d.getMonth() + 1)).slice(-2) + '-'
            + ('0' + d.getDate()).slice(-2);
    }

    $('.js-set-today').on('click', function (e) {
        e.preventDefault();
        $('#tanggal').val(isoTanggal(0));
        render();
    });
    $('.js-set-yesterday').on('click', function (e) {
        e.preventDefault();
        $('#tanggal').val(isoTanggal(1));
        render();
    });
    $('#tanggal').on('change', render);

    /* ---------- Penghitung karakter ---------- */
    var $keterangan = $('#keterangan');
    function hitungKarakter() {
        $('#keteranganCount').text(($keterangan.val() || '').length);
    }
    $keterangan.on('input', hitungKarakter);

    /* ---------- Pratinjau ---------- */
    function render() {
        var masuk = jenisTerpilih() === 'masuk';
        var angka = parseInt($jumlah.val(), 10) || 0;

        $('#previewBadge')
            .removeClass('in out').addClass(masuk ? 'in' : 'out')
            .html('<i class="' + (masuk ? 'mdi-action-trending-up' : 'mdi-action-trending-down') + '"></i> '
                + (masuk ? 'Masuk' : 'Keluar'));

        $('#previewAmount')
            .removeClass('in out').addClass(masuk ? 'in' : 'out')
            .text((angka ? (masuk ? '+ ' : '− ') : '') + 'Rp ' + nf.format(angka));

        var katVal = $kategori.val();
        $('#previewKategori').text((katVal && katVal !== '__OTHER__') ? katVal : 'Tanpa kategori');

        var tanggal = $('#tanggal').val();
        if (tanggal) {
            var bagian = tanggal.split('-');
            $('#previewTanggal').text(parseInt(bagian[2], 10) + ' ' + BULAN[parseInt(bagian[1], 10) - 1] + ' ' + bagian[0]);
        } else {
            $('#previewTanggal').text('—');
        }

        $('#jumlahTerbilang').text(ringkasNominal(angka));
    }

    // Kondisi awal (termasuk saat kembali dari validasi gagal).
    isiKategori(jenisTerpilih(), $kategori.val());
    hitungKarakter();
    render();

});
</script>
