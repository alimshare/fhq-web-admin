@php
    $waNumber  = '6285772710207';
    $waDisplay = '0857-7271-0207';
    $waAdmin   = 'Desiana / Admin FHQ';
    $waLink    = function ($text) use ($waNumber) {
        return 'https://wa.me/' . $waNumber . '?text=' . rawurlencode($text);
    };

    $bankName    = 'Bank Syariah Indonesia';
    $bankAccount = '4000777500';
    $bankHolder  = 'Yayasan Hamalatul Quran Indonesia';

    // Langkah: 1 = cari santri, 2 = isi form DU, 3 = selesai
    $step = isset($santri_name) ? (!empty($completed) ? 3 : 2) : 1;
@endphp
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0f766e">
    <title>Daftar Ulang · FHQ Bintaro Jaya</title>
    <link rel="icon" type="image/png" href="/materialized/images/favicon/favicon-32x32.png" sizes="32x32">

    <style>
        :root {
            --primary: #0f766e;
            --primary-600: #0d6560;
            --primary-50: #ecfdf8;
            --primary-100: #ccf3e8;
            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --line: #e2e8f0;
            --bg: #f1f5f4;
            --card: #ffffff;
            --amber-50: #fffbeb;
            --amber-200: #fde68a;
            --amber-800: #92400e;
            --red-50: #fef2f2;
            --red-200: #fecaca;
            --red-700: #b91c1c;
            --green-50: #f0fdf4;
            --green-200: #bbf7d0;
            --green-700: #15803d;
            --radius: 14px;
            --radius-sm: 10px;
            --shadow: 0 1px 2px rgba(15, 23, 42, .04), 0 4px 16px rgba(15, 23, 42, .06);
        }

        *, *::before, *::after { box-sizing: border-box; }

        html { -webkit-text-size-adjust: 100%; }

        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            font-size: 16px;
            line-height: 1.55;
            color: var(--ink);
            background: var(--bg);
        }

        a { color: var(--primary); text-decoration: none; }
        a:hover { text-decoration: underline; }
        b, strong { font-weight: 600; }

        :focus-visible { outline: 3px solid rgba(15, 118, 110, .35); outline-offset: 2px; }

        /* ---------- Header ---------- */
        .topbar {
            background: linear-gradient(135deg, #0f766e 0%, #115e59 100%);
            color: #fff;
            padding: 20px 0 64px;
        }
        .topbar .wrap { display: flex; align-items: center; gap: 14px; }
        .topbar img { width: 44px; height: 44px; border-radius: 50%; background: #fff; padding: 4px; object-fit: contain; }
        .topbar .brand { font-size: 13px; opacity: .85; letter-spacing: .02em; }
        .topbar h1 { margin: 0; font-size: 20px; font-weight: 700; line-height: 1.25; }

        .wrap { max-width: 1080px; margin: 0 auto; padding: 0 16px; }

        .layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-top: -44px;
            padding-bottom: 48px;
        }
        @media (min-width: 900px) {
            .layout { grid-template-columns: minmax(0, 1fr) 340px; align-items: start; }
            .aside { position: sticky; top: 20px; }
        }

        /* ---------- Card ---------- */
        .card {
            background: var(--card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            padding: 20px;
        }
        @media (min-width: 600px) { .card { padding: 28px; } }
        .card + .card { margin-top: 16px; }

        .card-title { margin: 0 0 4px; font-size: 18px; font-weight: 700; }
        .card-sub { margin: 0 0 18px; color: var(--muted); font-size: 14px; }

        .section-title {
            display: flex; align-items: center; gap: 10px;
            margin: 28px 0 12px; font-size: 15px; font-weight: 700; color: var(--ink);
        }
        .section-title:first-child { margin-top: 0; }
        .section-title .num {
            display: inline-grid; place-items: center;
            width: 24px; height: 24px; border-radius: 50%;
            background: var(--primary-100); color: var(--primary); font-size: 13px;
        }

        /* ---------- Stepper ---------- */
        .stepper { display: flex; gap: 8px; margin: 0 0 20px; padding: 0; list-style: none; }
        .stepper li {
            flex: 1; display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--muted); font-weight: 500; white-space: nowrap;
        }
        .stepper li::after { content: ""; flex: 1; height: 2px; background: var(--line); border-radius: 2px; }
        .stepper li:last-child::after { display: none; }
        .stepper .dot {
            flex: none; display: grid; place-items: center;
            width: 26px; height: 26px; border-radius: 50%;
            background: var(--line); color: var(--muted); font-size: 12px; font-weight: 700;
        }
        .stepper li.active { color: var(--ink); }
        .stepper li.active .dot { background: var(--primary); color: #fff; }
        .stepper li.done .dot { background: var(--primary-100); color: var(--primary); }
        .stepper li.done::after { background: var(--primary-100); }
        @media (max-width: 480px) { .stepper .label { display: none; } .stepper li.active .label { display: inline; } }

        /* ---------- Form controls ---------- */
        label.field-label, .field-label { display: block; margin-bottom: 6px; font-size: 14px; font-weight: 600; color: var(--ink-2); }
        .hint { margin: 6px 0 0; font-size: 13px; color: var(--muted); }

        input[type="text"], input[type="date"] {
            width: 100%; height: 48px; padding: 0 14px;
            font: inherit; color: var(--ink);
            background: #fff; border: 1.5px solid var(--line); border-radius: var(--radius-sm);
            transition: border-color .15s, box-shadow .15s;
        }
        input[type="text"]:focus, input[type="date"]:focus {
            outline: none; border-color: var(--primary); box-shadow: 0 0 0 4px rgba(15, 118, 110, .12);
        }

        .search-row { display: flex; gap: 10px; }
        .search-row input { flex: 1; min-width: 0; }
        @media (max-width: 480px) { .search-row { flex-direction: column; } .search-row input { flex: none; } }

        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            height: 48px; padding: 0 20px;
            font: inherit; font-weight: 600; white-space: nowrap;
            border: 0; border-radius: var(--radius-sm); cursor: pointer;
            transition: background .15s, transform .05s;
        }
        .btn:active { transform: translateY(1px); }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-600); text-decoration: none; }
        .btn-primary[disabled] { opacity: .7; cursor: progress; }
        .btn-block { width: 100%; }
        .btn-lg { height: 54px; font-size: 17px; }
        .btn-wa { background: #25d366; color: #fff; height: 40px; font-size: 14px; padding: 0 14px; }
        .btn-wa:hover { background: #1ebe5b; text-decoration: none; }
        .btn-ghost { background: transparent; color: var(--primary); border: 1.5px solid var(--primary-100); height: 34px; padding: 0 12px; font-size: 13px; }
        .btn-ghost:hover { background: var(--primary-50); text-decoration: none; }

        /* Option cards (radio) */
        .options { display: grid; gap: 10px; }
        .option { position: relative; display: block; cursor: pointer; }
        .option input { position: absolute; opacity: 0; inset: 0; margin: 0; cursor: pointer; }
        .option .box {
            display: flex; gap: 12px; align-items: flex-start;
            padding: 14px 16px; border: 1.5px solid var(--line); border-radius: var(--radius-sm);
            background: #fff; transition: border-color .15s, background .15s;
        }
        .option .radio {
            flex: none; width: 20px; height: 20px; margin-top: 2px;
            border: 2px solid #cbd5e1; border-radius: 50%; background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }
        .option:hover .box { border-color: #94a3b8; }
        .option input:checked + .box { border-color: var(--primary); background: var(--primary-50); }
        .option input:checked + .box .radio { border-color: var(--primary); box-shadow: inset 0 0 0 4px #fff; background: var(--primary); }
        .option input:focus-visible + .box { box-shadow: 0 0 0 4px rgba(15, 118, 110, .18); }
        .option .title { font-weight: 600; }
        .option .meta { margin-top: 2px; font-size: 14px; color: var(--muted); }

        /* Segmented (pill) radio */
        fieldset { margin: 0 0 18px; padding: 0; border: 0; min-width: 0; }
        legend { padding: 0; }
        .segmented { display: grid; grid-template-columns: repeat(3, 1fr); gap: 8px; }
        .segmented label { position: relative; display: block; cursor: pointer; }
        .segmented input { position: absolute; opacity: 0; inset: 0; margin: 0; cursor: pointer; }
        .segmented span {
            display: flex; align-items: center; justify-content: center; text-align: center;
            min-height: 48px; padding: 6px 8px;
            font-size: 15px; font-weight: 600; color: var(--ink-2);
            border: 1.5px solid var(--line); border-radius: var(--radius-sm); background: #fff;
            transition: all .15s;
        }
        .segmented label:hover span { border-color: #94a3b8; }
        .segmented input:checked + span { border-color: var(--primary); background: var(--primary); color: #fff; }
        .segmented input:focus-visible + span { box-shadow: 0 0 0 4px rgba(15, 118, 110, .18); }
        .segmented input:disabled + span { cursor: not-allowed; opacity: .5; }
        .segmented input:disabled:checked + span { opacity: 1; background: var(--muted); border-color: var(--muted); }
        .segmented input[value="CUTI"]:checked + span { background: #b45309; border-color: #b45309; }

        /* Chips */
        .chips { display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px; }
        .chip {
            display: inline-flex; align-items: center; gap: 4px;
            padding: 2px 10px; font-size: 12px; font-weight: 600;
            border-radius: 999px; background: #f1f5f9; color: var(--ink-2);
        }
        .chip.green { background: var(--primary-100); color: var(--primary); }

        /* ---------- Alerts / callouts ---------- */
        .alert {
            position: relative; display: flex; gap: 10px; align-items: flex-start;
            padding: 14px 44px 14px 16px; margin: 16px 0 0;
            border-radius: var(--radius-sm); border: 1px solid; font-size: 15px;
        }
        .alert p { margin: 0; }
        .alert p + p { margin-top: 4px; }
        .alert-danger { background: var(--red-50); border-color: var(--red-200); color: var(--red-700); }
        .alert-success { background: var(--green-50); border-color: var(--green-200); color: var(--green-700); }
        .alert .close {
            position: absolute; top: 8px; right: 8px;
            width: 30px; height: 30px; border: 0; border-radius: 8px;
            background: transparent; color: inherit; font-size: 20px; line-height: 1; cursor: pointer;
        }
        .alert .close:hover { background: rgba(0, 0, 0, .06); }

        .callout {
            display: flex; gap: 12px; padding: 14px 16px; margin-bottom: 10px;
            background: var(--amber-50); border: 1px solid var(--amber-200); border-radius: var(--radius-sm);
            color: var(--amber-800); font-size: 14px;
        }
        .callout svg { flex: none; margin-top: 2px; }

        /* ---------- Payment ---------- */
        .pay {
            border: 1.5px dashed var(--primary-100); border-radius: var(--radius);
            background: linear-gradient(180deg, var(--primary-50), #fff 70%);
            padding: 18px;
        }
        .pay .amount-label { font-size: 13px; color: var(--muted); }
        .pay .amount { font-size: 28px; font-weight: 800; color: var(--primary); letter-spacing: -.01em; }
        .bank {
            display: flex; flex-wrap: wrap; gap: 8px 16px; align-items: center; justify-content: space-between;
            margin-top: 14px; padding: 12px 14px; background: #fff; border: 1px solid var(--line); border-radius: var(--radius-sm);
        }
        .bank .name { font-size: 13px; color: var(--muted); }
        .bank .acc { font-size: 20px; font-weight: 700; letter-spacing: .04em; font-variant-numeric: tabular-nums; }
        .bank .holder { font-size: 13px; color: var(--ink-2); }

        /* ---------- Upload ---------- */
        .upload {
            position: relative; display: grid; place-items: center; text-align: center;
            min-height: 150px; padding: 20px;
            border: 2px dashed #cbd5e1; border-radius: var(--radius); background: #f8fafc;
            transition: border-color .15s, background .15s;
        }
        .upload:hover, .upload.dragover { border-color: var(--primary); background: var(--primary-50); }
        .upload input[type="file"] { position: absolute; inset: 0; width: 100%; height: 100%; opacity: 0; cursor: pointer; }
        .upload .u-title { font-weight: 600; color: var(--ink); }
        .upload .u-sub { font-size: 13px; color: var(--muted); }
        .upload .u-file { margin-top: 6px; font-size: 13px; font-weight: 600; color: var(--primary); word-break: break-all; }
        .preview { display: none; margin-top: 12px; max-width: 220px; max-height: 280px; border-radius: var(--radius-sm); border: 1px solid var(--line); }
        .preview.show { display: block; }

        /* ---------- Success ---------- */
        .success { text-align: center; padding: 12px 0 4px; }
        .success .icon {
            display: inline-grid; place-items: center; width: 68px; height: 68px; margin-bottom: 12px;
            border-radius: 50%; background: var(--green-50); color: var(--green-700);
        }
        .kv { width: 100%; margin-top: 18px; border-collapse: collapse; text-align: left; font-size: 15px; }
        .kv th, .kv td { padding: 10px 0; border-bottom: 1px solid var(--line); vertical-align: top; }
        .kv th { width: 40%; font-weight: 500; color: var(--muted); }

        /* ---------- Aside ---------- */
        .aside h2 { margin: 0 0 12px; font-size: 16px; font-weight: 700; }
        .price-list { list-style: none; margin: 0; padding: 0; }
        .price-list li {
            display: flex; justify-content: space-between; gap: 12px; align-items: baseline;
            padding: 10px 0; border-bottom: 1px solid var(--line); font-size: 14px;
        }
        .price-list li:last-child { border-bottom: 0; }
        .price-list .price { font-weight: 700; white-space: nowrap; font-variant-numeric: tabular-nums; }
        .price-list sup, .footnotes sup { color: #dc2626; font-weight: 700; }
        .footnotes { margin: 10px 0 0; padding: 0; list-style: none; font-size: 12.5px; color: var(--muted); }
        .footnotes li { display: flex; gap: 6px; margin-top: 6px; }
        .min-box {
            margin-top: 16px; padding: 12px 14px; border-radius: var(--radius-sm);
            background: var(--primary-50); font-size: 14px;
        }
        .min-box .v { font-size: 18px; font-weight: 800; color: var(--primary); }
        .min-box small { display: block; margin-top: 2px; color: var(--muted); font-size: 12.5px; }
        .divider { height: 1px; margin: 18px 0; background: var(--line); }
        .muted { color: var(--muted); }
        .small { font-size: 14px; }

        .sr-only { position: absolute; width: 1px; height: 1px; padding: 0; margin: -1px; overflow: hidden; clip: rect(0, 0, 0, 0); border: 0; }

        footer { padding: 0 0 32px; text-align: center; font-size: 13px; color: var(--muted); }
    </style>
</head>

<body>

    <header class="topbar">
        <div class="wrap">
            <img src="/images/fhq-logo.png" alt="Logo FHQ Bintaro Jaya">
            <div>
                <div class="brand">FHQ Bintaro Jaya</div>
                <h1>Konfirmasi Daftar Ulang</h1>
            </div>
        </div>
    </header>

    <main class="wrap layout">

        {{-- ================= KOLOM UTAMA ================= --}}
        <div>
            <div class="card">

                <ol class="stepper" aria-label="Langkah daftar ulang">
                    <li class="{{ $step == 1 ? 'active' : 'done' }}"><span class="dot">1</span><span class="label">Cari Santri</span></li>
                    <li class="{{ $step == 2 ? 'active' : ($step > 2 ? 'done' : '') }}"><span class="dot">2</span><span class="label">Isi Data &amp; Bukti</span></li>
                    <li class="{{ $step == 3 ? 'active' : '' }}"><span class="dot">3</span><span class="label">Selesai</span></li>
                </ol>

                {{-- Pencarian santri --}}
                <form action="" method="post" style="margin: 0">
                    @csrf
                    <label class="field-label" for="search">Cari santri</label>
                    <div class="search-row">
                        <input type="text" name="search" id="search"
                            value="{{ old('search', $search ?? '') }}"
                            placeholder="NIS, nama, atau nomor HP"
                            minlength="3" autocomplete="off" required>
                        <button type="submit" class="btn btn-primary">
                            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
                            Cek Kepesertaan
                        </button>
                    </div>
                    <p class="hint">Minimal 3 karakter. Contoh: nomor NIS atau sebagian nama santri.</p>
                    @if($semester == "36")
                        <p class="hint">Cek kepesertaan juga di: <a href="https://bit.ly/Halaqah36FHQ" target="_blank" rel="noopener">bit.ly/Halaqah36FHQ</a></p>
                    @endif
                </form>

                @if (session('alert'))
                    <div class="alert {{ session('alert.type') == 'danger' ? 'alert-danger' : 'alert-success' }}" role="alert">
                        <div><p>{!! session('alert.message') !!}</p></div>
                        <button type="button" class="close" aria-label="Tutup" onclick="this.parentElement.remove()">&times;</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger" role="alert">
                        <div>
                            @foreach ($errors->all() as $error)
                                <p>{{ $error }}</p>
                            @endforeach
                        </div>
                        <button type="button" class="close" aria-label="Tutup" onclick="this.parentElement.remove()">&times;</button>
                    </div>
                @endif
            </div>

            {{-- Hasil pencarian: pilih santri --}}
            @isset($search_results)
                <div class="card">
                    <h2 class="card-title">Pilih Santri</h2>
                    <p class="card-sub">Ditemukan {{ $search_results->count() }} santri untuk kata kunci <b>{{ $search ?? '' }}</b>.</p>

                    <form action="" method="post" style="margin: 0">
                        @csrf
                        <input type="hidden" name="search" value="{{ $search ?? '' }}">
                        <div class="options" role="radiogroup" aria-label="Daftar santri">
                            @foreach ($search_results as $item)
                                <label class="option">
                                    <input type="radio" name="santri_id" value="{{ $item->id }}" required>
                                    <span class="box">
                                        <span class="radio" aria-hidden="true"></span>
                                        <span>
                                            <span class="title">{{ $item->name }}</span>
                                            <span class="meta" style="display:block">NIS {{ $item->nis }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <button type="submit" class="btn btn-primary btn-block" style="margin-top: 16px">Lanjutkan</button>
                    </form>
                </div>
            @endisset

            @isset($santri_name)

                @if($completed)

                    {{-- Sudah daftar ulang --}}
                    <div class="card">
                        <div class="success">
                            <span class="icon" aria-hidden="true">
                                <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            </span>
                            <h2 class="card-title">Sudah Daftar Ulang</h2>
                            <p class="muted small" style="margin:0">Data daftar ulang santri ini sudah kami terima. Jazaakumullahu khairan.</p>
                        </div>
                        <table class="kv">
                            <tr><th>NIS</th><td>{{ $nis ?? '' }}</td></tr>
                            <tr><th>Nama Santri</th><td><b>{{ $santri_name ?? '' }}</b></td></tr>
                        </table>
                    </div>

                @else

                    {{-- Form daftar ulang --}}
                    <form action="" method="post" enctype="multipart/form-data" id="form-du" style="margin:0">
                        @csrf
                        <input type="hidden" name="nis" value="{{ $nis ?? '' }}">
                        <input type="hidden" name="confirm" value="Konfirmasi">

                        <div class="card">
                            <h2 class="section-title"><span class="num">1</span> Data Santri</h2>
                            <table class="kv" style="margin-top:0">
                                <tr><th>Nama Santri</th><td><b>{{ $santri_name ?? '' }}</b></td></tr>
                                <tr><th>Nomor HP</th><td>{!! $phone_masking ?? '' !!}</td></tr>
                            </table>

                            <h2 class="section-title"><span class="num">2</span> Pilih Halaqoh Saat Ini</h2>
                            <div class="options" role="radiogroup" aria-label="Daftar halaqoh">
                                @foreach ($halaqohList as $item)
                                    <label class="option">
                                        <input type="radio" name="peserta_id" value="{{ $item->peserta_id }}" @if(count($halaqohList) == 1) checked @endif required>
                                        <span class="box">
                                            <span class="radio" aria-hidden="true"></span>
                                            <span style="min-width:0">
                                                <span class="title">{{ $item->program_name }}</span>
                                                <span class="meta" style="display:block">Pengajar: {{ $item->pengajar_name }}</span>
                                                <span class="chips">
                                                    <span class="chip">{{ $item->day }}</span>
                                                    <span class="chip green">{{ empty($item->jenis_kbm) ? 'OFFLINE' : $item->jenis_kbm }}</span>
                                                </span>
                                            </span>
                                        </span>
                                    </label>
                                @endforeach
                            </div>

                            <h2 class="section-title"><span class="num">3</span> Rencana Semester Berikutnya</h2>

                            <fieldset>
                                <legend class="field-label">Pilihan hari</legend>
                                <div class="segmented">
                                    <label><input type="radio" id="sabtu" name="hari" value="SABTU" required><span>Sabtu</span></label>
                                    <label><input type="radio" id="ahad" name="hari" value="AHAD"><span>Ahad</span></label>
                                    <label><input type="radio" id="cuti" name="hari" value="CUTI"><span>Cuti</span></label>
                                </div>
                            </fieldset>

                            <fieldset id="row-jenis-kbm">
                                <legend class="field-label">Jenis KBM</legend>
                                <div class="segmented">
                                    <label><input type="radio" id="offline" name="jenis_kbm" value="OFFLINE" required><span>Offline / MRBJ</span></label>
                                    <label><input type="radio" id="online" name="jenis_kbm" value="ONLINE"><span>Online</span></label>
                                    <label><input type="radio" id="cuti-kbm" name="jenis_kbm" value="CUTI"><span>Cuti</span></label>
                                </div>
                                <p class="hint" id="hint-cuti" hidden>Jenis KBM otomatis <b>Cuti</b> karena pilihan hari adalah Cuti.</p>
                            </fieldset>

                            <div>
                                <label class="field-label" for="tgl_lahir">Tanggal lahir santri</label>
                                <input type="date" name="tgl_lahir" id="tgl_lahir" required>
                            </div>
                        </div>

                        <div class="card">
                            <h2 class="section-title"><span class="num">4</span> Pembayaran Infaq Daftar Ulang</h2>

                            <div class="pay">
                                <div class="amount-label">Infaq daftar ulang</div>
                                <div class="amount">{{ \App\Support\DaftarUlangSetting::rupiah($du['du_infaq_minimal']) }}</div>

                                <div class="bank">
                                    <div>
                                        <div class="name">{{ $bankName }}</div>
                                        <div class="acc" id="bank-acc">{{ $bankAccount }}</div>
                                        <div class="holder">a.n. {{ $bankHolder }}</div>
                                    </div>
                                    <button type="button" class="btn btn-ghost" data-copy="{{ $bankAccount }}">Salin No. Rek</button>
                                </div>
                            </div>

                            @if (!empty($du['du_notifikasi_1']) || !empty($du['du_notifikasi_2']))
                                <div style="margin-top: 16px">
                                    @foreach (['du_notifikasi_1', 'du_notifikasi_2'] as $notifKey)
                                        @if (!empty($du[$notifKey]))
                                            <div class="callout">
                                                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.6 13.4 13.4 20.6a2 2 0 0 1-2.8 0L3 13V3h10l7.6 7.6a2 2 0 0 1 0 2.8z"/><circle cx="7.5" cy="7.5" r="1.5"/></svg>
                                                <div>{!! $du[$notifKey] !!}</div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            @endif

                            <h2 class="section-title"><span class="num">5</span> Upload Bukti Transfer</h2>

                            <label class="upload" id="dropzone" for="upload">
                                <input type="file" name="upload" id="upload" accept="image/*" required>
                                <span>
                                    <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#64748b" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><path d="m17 8-5-5-5 5"/><path d="M12 3v12"/></svg>
                                    <span class="u-title" style="display:block">Ketuk untuk pilih foto bukti transfer</span>
                                    <span class="u-sub" style="display:block">Format gambar (JPG/PNG), maksimal 4 MB</span>
                                    <span class="u-file" id="upload-name" style="display:block"></span>
                                </span>
                            </label>
                            <img src="" alt="Pratinjau bukti transfer" id="preview" class="preview">

                            <p class="hint">
                                Pengajuan penundaan atau pengurangan infaq (Santri Sosial)? Hubungi admin terlebih dahulu, lalu upload Surat Keputusan Santri Sosial dari admin sebagai bukti.
                                <a href="{{ $waLink('Assalamualaykum kak, saya ingin mengajukan penundaan / pengurangan infaq (*Santri Sosial*) ...') }}" target="_blank" rel="noopener">Hubungi admin</a>
                            </p>

                            <button type="submit" class="btn btn-primary btn-block btn-lg" id="btn-submit" style="margin-top: 20px">
                                Konfirmasi Daftar Ulang
                            </button>

                            <p class="hint" style="text-align:center">
                                Butuh bantuan? <a href="{{ $waLink("Assalamu'alaykum kak, saya mau konfirmasi daftar ulang...") }}" target="_blank" rel="noopener">WhatsApp {{ $waDisplay }}</a> ({{ $waAdmin }})
                            </p>
                        </div>
                    </form>

                @endif

            @endisset
        </div>

        {{-- ================= KOLOM INFO ================= --}}
        <aside class="aside">
            <div class="card">
                <h2>Infaq Pendidikan per Semester</h2>
                <ul class="price-list">
                    <li>
                        <span>Tahsin / Tahfizh Dewasa</span>
                        <span class="price">{{ \App\Support\DaftarUlangSetting::rupiah($du['du_infaq_dewasa']) }}@if (!empty($du['du_promo_dewasa']))<sup>*</sup>@endif</span>
                    </li>
                    <li>
                        <span>Tahsin / Tahfizh Anak</span>
                        <span class="price">{{ \App\Support\DaftarUlangSetting::rupiah($du['du_infaq_anak']) }}@if (!empty($du['du_promo_anak']))<sup>**</sup>@endif</span>
                    </li>
                    <li>
                        <span>Bahasa Arab</span>
                        <span class="price">{{ \App\Support\DaftarUlangSetting::rupiah($du['du_infaq_bahasa_arab']) }}</span>
                    </li>
                </ul>

                @if (!empty($du['du_promo_dewasa']) || !empty($du['du_promo_anak']))
                    <ul class="footnotes">
                        @if (!empty($du['du_promo_dewasa']))
                            <li><sup>*</sup><span>{!! $du['du_promo_dewasa'] !!}</span></li>
                        @endif
                        @if (!empty($du['du_promo_anak']))
                            <li><sup>**</sup><span>{!! $du['du_promo_anak'] !!}</span></li>
                        @endif
                    </ul>
                @endif

                <div class="min-box">
                    Infaq daftar ulang minimal
                    <div class="v">{{ \App\Support\DaftarUlangSetting::rupiah($du['du_infaq_minimal']) }}</div>
                    <small>Sudah termasuk dalam infaq pendidikan.</small>
                </div>

                <div class="divider"></div>

                <h2>Program Santri Sosial</h2>
                <p class="small muted" style="margin-top:0">Tersedia bagi santri yang memiliki kendala terkait infaq pendidikan.</p>
                <a class="btn btn-wa" href="{{ $waLink('Assalamualaykum kak, saya mau izin tanya tentang *Program Santri Sosial* di FHQ') }}" target="_blank" rel="noopener">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm0 18.2a8.2 8.2 0 0 1-4.2-1.2l-.3-.2-3 .8.8-2.9-.2-.3A8.2 8.2 0 1 1 12 20.2zm4.5-6.1c-.2-.1-1.5-.7-1.7-.8s-.4-.1-.6.1-.7.8-.8 1-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.3-.4.7-1.3a.5.5 0 0 0 0-.4l-.8-1.9c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.8 11.9 11.9 0 0 0 4.6 4c1.7.7 2.4.8 3.2.7a2.8 2.8 0 0 0 1.8-1.3 2.3 2.3 0 0 0 .2-1.3c-.1-.1-.3-.2-.5-.3z"/></svg>
                    Hubungi {{ $waDisplay }}
                </a>
                <p class="hint">{{ $waAdmin }}</p>
            </div>
        </aside>

    </main>

    <footer>&copy; {{ date('Y') }} FHQ Bintaro Jaya</footer>

    <script>
        (function () {
            // Hari = CUTI => jenis KBM otomatis CUTI dan tidak bisa diubah
            var hintCuti = document.getElementById('hint-cuti');
            document.querySelectorAll('input[name="hari"]').forEach(function (hari) {
                hari.addEventListener('change', function () {
                    var cuti = this.value === 'CUTI';
                    document.querySelectorAll('input[name="jenis_kbm"]').forEach(function (kbm) {
                        kbm.disabled = cuti;
                        if (cuti) {
                            kbm.checked = kbm.value === 'CUTI';
                        } else if (kbm.value === 'CUTI' && kbm.checked) {
                            kbm.checked = false;
                        }
                    });
                    if (hintCuti) hintCuti.hidden = !cuti;
                });
            });

            // Upload: nama file + pratinjau
            var upload = document.getElementById('upload');
            if (upload) {
                var preview = document.getElementById('preview');
                var nameEl = document.getElementById('upload-name');
                var dropzone = document.getElementById('dropzone');

                upload.addEventListener('change', function () {
                    var file = this.files && this.files[0];
                    if (!file) { preview.classList.remove('show'); nameEl.textContent = ''; return; }
                    nameEl.textContent = file.name;
                    preview.src = URL.createObjectURL(file);
                    preview.onload = function () { URL.revokeObjectURL(preview.src); };
                    preview.classList.add('show');
                });
                ['dragenter', 'dragover'].forEach(function (e) {
                    dropzone.addEventListener(e, function () { dropzone.classList.add('dragover'); });
                });
                ['dragleave', 'drop'].forEach(function (e) {
                    dropzone.addEventListener(e, function () { dropzone.classList.remove('dragover'); });
                });
            }

            // Cegah kirim ganda
            var form = document.getElementById('form-du');
            if (form) {
                form.addEventListener('submit', function () {
                    var btn = document.getElementById('btn-submit');
                    btn.disabled = true;
                    btn.textContent = 'Mengirim...';
                });
            }

            // Salin nomor rekening
            document.querySelectorAll('[data-copy]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var text = btn.getAttribute('data-copy');
                    var done = function () {
                        var old = btn.textContent;
                        btn.textContent = 'Tersalin ✓';
                        setTimeout(function () { btn.textContent = old; }, 1600);
                    };
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done);
                    } else {
                        var ta = document.createElement('textarea');
                        ta.value = text; document.body.appendChild(ta); ta.select();
                        try { document.execCommand('copy'); done(); } catch (e) {}
                        document.body.removeChild(ta);
                    }
                });
            });
        })();
    </script>

</body>

</html>
