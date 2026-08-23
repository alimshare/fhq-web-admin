{{-- Script bersama untuk form tambah & edit transaksi. --}}
<script type="text/javascript">
$(function () {

    var KATEGORI = @json($kategoriOptions);
    var BULAN    = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    var nf       = new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 });

    var $jumlah        = $('#jumlah');
    var $jumlahDisplay = $('#jumlahDisplay');
    var $kategori      = $('#kategori');
    var $kategoriBaru  = $('#kategoriBaru');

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
        var manual   = $kategoriBaru.val();

        // Kategori tersimpan yang tidak ada di daftar jenis ini tetap ditawarkan,
        // supaya nilai lama tidak hilang diam-diam saat mengedit transaksi.
        if (terpilih && terpilih !== '__baru__' && daftar.indexOf(terpilih) === -1) {
            daftar.push(terpilih);
        }

        var masihAda = daftar.indexOf(terpilih) !== -1;

        var html = '<option value="">— Tanpa kategori —</option>';
        daftar.forEach(function (nama) {
            var sel = (masihAda && nama === terpilih) ? ' selected' : '';
            html += '<option value="' + $('<div>').text(nama).html() + '"' + sel + '>' + $('<div>').text(nama).html() + '</option>';
        });
        html += '<option value="__baru__"' + (terpilih === '__baru__' ? ' selected' : '') + '>+ Kategori baru…</option>';

        $kategori.html(html);
        if (terpilih === '__baru__') {
            $kategoriBaru.val(manual);
        }
        toggleKategoriBaru();
    }

    function toggleKategoriBaru() {
        var baru = $kategori.val() === '__baru__';
        $('#kategoriBaruWrap').toggle(baru);
        if (baru) { $kategoriBaru.focus(); }
    }

    $kategori.on('change', function () {
        toggleKategoriBaru();
        render();
    });
    $kategoriBaru.on('input', render);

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

        var kategori = $kategori.val();
        if (kategori === '__baru__') { kategori = $kategoriBaru.val(); }
        $('#previewKategori').text(kategori || 'Tanpa kategori');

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
