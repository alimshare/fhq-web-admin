@extends('layouts.materialized')
@section('header-script')
<style type="text/css">
    .eval-card { background: #fff; border-radius: 4px; padding: 20px 24px 8px; margin-bottom: 20px; }
    .eval-card h6 { margin: 0 0 16px; padding-bottom: 8px; border-bottom: 1px solid #eee; font-weight: 500; color: #00acc1; text-transform: uppercase; font-size: 13px; letter-spacing: .5px; }
    .eval-card label { font-size: 13px; color: #757575; }
    .eval-card input[type=number], .eval-card select.browser-default { margin-bottom: 4px; }
    .eval-card .hint { display: block; margin-bottom: 12px; font-size: 12px; color: #9e9e9e; }
    .eval-card textarea.plain { width: 100%; min-height: 110px; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 14px; }

    /* Catatan terstruktur */
    .nt-tabs { display: flex; margin: 0 0 16px; padding: 0; overflow-x: auto; border-bottom: 1px solid #e0e0e0; }
    .nt-tabs li { list-style: none; flex: 0 0 auto; }
    .nt-tabs a { display: flex; align-items: center; gap: 6px; height: 44px; padding: 0 14px; cursor: pointer; white-space: nowrap; font-size: 13px; font-weight: 500; color: #757575; border-bottom: 3px solid transparent; }
    .nt-tabs a:hover { color: #00838f; background: #f5fdfe; }
    .nt-tabs a.active { color: #00acc1; border-bottom-color: #00acc1; }
    .nt-count { min-width: 20px; height: 20px; line-height: 20px; padding: 0 6px; border-radius: 10px; font-size: 11px; text-align: center; color: #757575; background: #eee; }
    .nt-count.has { color: #fff; background: #00bcd4; }
    .nt-count:empty { display: none; }
    .nt-pane { display: none; margin-bottom: 12px; }
    .nt-pane.active { display: block; }
    .nt-list { counter-reset: nt; }
    .nt-item { counter-increment: nt; display: flex; align-items: flex-start; margin-bottom: 10px; padding: 8px 6px 8px 10px; background: #fafafa; border: 1px solid #e3e3e3; border-radius: 4px; }
    .nt-item:focus-within { background: #fff; border-color: #00bcd4; box-shadow: 0 0 0 2px rgba(0,188,212,.15); }
    .nt-item:before { content: counter(nt); flex: 0 0 24px; height: 24px; margin: 5px 10px 0 0; line-height: 24px; border-radius: 50%; text-align: center; font-size: 12px; font-weight: 500; color: #fff; background: #00bcd4; }
    .nt-item textarea { flex: 1; min-height: 34px !important; height: 34px; margin: 0 !important; padding: 7px 4px !important; border: 0 !important; box-shadow: none !important; background: transparent !important; resize: none; font-size: 14px; line-height: 20px; box-sizing: border-box; }
    .nt-remove { flex: 0 0 34px; height: 34px; line-height: 34px; text-align: center; cursor: pointer; color: #bdbdbd; border-radius: 50%; }
    .nt-remove i { line-height: 34px; font-size: 20px; }
    .nt-remove:hover { color: #f44336; background: #fdecea; }
    .nt-empty { display: none; padding: 22px 10px; margin-bottom: 12px; text-align: center; color: #9e9e9e; border: 1px dashed #d0d0d0; border-radius: 4px; }
    .nt-list:empty + .nt-empty { display: block; }
    .nt-add { display: inline-block; height: 36px; line-height: 34px; padding: 0 16px 0 10px; color: #00acc1; border: 1px solid #00bcd4; border-radius: 3px; background: #fff; font-weight: 500; cursor: pointer; }
    .nt-add i { margin-right: 4px; vertical-align: middle; line-height: 34px; }
    .nt-add:hover { background: #e0f7fa; }
    .nt-content { display: block; width: 100%; min-height: 220px; padding: 12px !important; background: #fafafa !important; border: 1px solid #e3e3e3 !important; border-radius: 4px; box-shadow: none !important; resize: vertical; font-size: 14px; line-height: 22px; box-sizing: border-box; }
    .nt-content:focus { background: #fff !important; border-color: #00bcd4 !important; }
    .nt-pane-title { display: none; margin: 0 0 10px; padding-bottom: 6px; border-bottom: 2px solid #00bcd4; font-size: 14px; font-weight: 500; color: #00838f; text-transform: uppercase; letter-spacing: .4px; }

    /* Layar kecil: tanpa tab, semua section tampil berurutan */
    @media (max-width: 600px) {
        .eval-card { padding: 16px 14px 8px; }
        .nt-tabs { display: none; }
        .nt-pane, .nt-pane.active { display: block; margin-bottom: 26px; }
        .nt-pane-title { display: block; }
        .nt-content { min-height: 160px; }
    }
</style>
@endsection

@section('footer-script')
@if ($structuredNotes)
<script>
    (function () {
        const maxItem = {{ \App\Support\StructuredNotes::MAX_ITEM_LENGTH }};

        function autosize(el) { el.style.height = 'auto'; el.style.height = Math.min(el.scrollHeight, 200) + 'px'; }

        // Index input dinamis agar urut: notes[<section>][childs][]
        function addItem($pane, text) {
            const idx = $pane.data('index');
            const $row = $('<div class="nt-item"></div>');
            const $input = $('<textarea rows="1"></textarea>').attr({ name: 'notes[' + idx + '][childs][]', maxlength: maxItem }).val(text || '');
            $row.append($input).append('<a class="nt-remove" title="Hapus poin"><i class="mdi-navigation-close"></i></a>');
            $pane.find('.nt-list').append($row);
            autosize($input[0]);
            return $input;
        }

        function autosizeAll() {
            $('.nt-item textarea').each(function () { if (this.offsetParent !== null) autosize(this); });
        }

        function updateCounts() {
            $('.nt-pane').each(function () {
                const $pane = $(this), $badge = $('[data-count-for="' + $pane.data('id') + '"]');
                let n;
                if ($pane.data('type') === 'list') {
                    n = $pane.find('.nt-item textarea').filter(function () { return $.trim($(this).val()) !== ''; }).length;
                    $badge.text(n || '');
                } else {
                    n = $.trim($pane.find('.nt-content').val()) ? 1 : 0;
                    $badge.text(n ? '✓' : '');
                }
                $badge.toggleClass('has', n > 0);
            });
        }

        function showPane(id) {
            $('.nt-tabs a').removeClass('active').filter('[data-pane="' + id + '"]').addClass('active');
            $('.nt-pane').removeClass('active').filter('#' + id).addClass('active');
            autosizeAll();
        }

        $(function () {
            const initial = @json($notes);
            const byId = {};
            initial.forEach(s => byId[s.id] = s);

            $('.nt-pane').each(function () {
                const $pane = $(this), data = byId[$pane.data('id')] || {};
                if ($pane.data('type') === 'list') {
                    (data.childs || []).forEach(t => addItem($pane, t));
                } else {
                    $pane.find('.nt-content').val(data.content || '');
                }
            });
            updateCounts();
            autosizeAll();
            let resizeTimer;
            $(window).on('resize', function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(autosizeAll, 150); });

            $('.nt-tabs').on('click', 'a', function () { showPane($(this).data('pane')); });
            $('.nt-add').on('click', function () { addItem($(this).closest('.nt-pane')).focus(); updateCounts(); });
            $(document).on('click', '.nt-remove', function () { $(this).closest('.nt-item').remove(); updateCounts(); });
            $(document).on('input', '.nt-pane textarea', function () {
                if ($(this).closest('.nt-item').length) autosize(this);
                updateCounts();
            });
            // Enter = poin baru, Shift+Enter = baris baru (Enter tidak submit form)
            $(document).on('keydown', '.nt-item textarea', function (e) {
                if (e.key === 'Enter' && !e.shiftKey) {
                    e.preventDefault();
                    if ($.trim($(this).val()) === '') return;
                    addItem($(this).closest('.nt-pane')).focus();
                    updateCounts();
                }
            });
        });
    })();
</script>
@endif
<script>
    function isNumberKey(evt) {
        const c = evt.which ? evt.which : evt.keyCode;
        return !(c > 31 && (c < 48 || c > 57) && c !== 46);
    }
</script>
@endsection

@section('content')

    <!--breadcrumbs start-->
    <div id="breadcrumbs-wrapper">
      <div class="container">
        <div class="row">
          <div class="col s12 m12 l12">
            <h5 class="breadcrumbs-title">Evaluasi Santri</h5>
            <ol class="breadcrumbs">
                <li><a href="/" class="cyan-text">Dashboard</a></li>
                <li><a href="/halaqoh" class="cyan-text">Halaqoh</a></li>
                <li><a href="/halaqoh/{{ $halaqoh->halaqoh_reference }}" class="cyan-text">Detail</a></li>
                <li class="active">Evaluasi</li>
            </ol>
            <p>
                <div class="chip cyan white-text"><i class="mdi-social-person-outline"></i> {{ $peserta->santri_name }} @if($peserta->nis)<small>({{ $peserta->nis }})</small>@endif</div>
                <div class="chip cyan white-text"><i class="mdi-action-event"></i> Semester {{ $halaqoh->semester_name }}</div>
                <div class="chip cyan white-text"><i class="mdi-content-flag"></i> {{ $halaqoh->program_name }}</div>
                <div class="chip cyan white-text"><i class="mdi-social-person-outline"></i> {{ $halaqoh->pengajar_name }}</div>
            </p>
          </div>
        </div>
      </div>
    </div>
    <!--breadcrumbs end-->

    <div class="container" style="margin-bottom: 25px; padding-top: 10px;">

        <div class="row"><div class="col s12">
            @include('layouts.materialized.components.alert')
            @if ($errors->any())
                <div class="card-panel red lighten-4 red-text text-darken-4">
                    <ul style="margin:0">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul>
                </div>
            @endif
        </div></div>

        <form action="{{ route('halaqoh.peserta.evaluasi.save', ['reference' => $halaqoh->halaqoh_reference, 'pesertaId' => $peserta->peserta_id]) }}" method="POST" autocomplete="off">
            @csrf

            {{-- Nilai --}}
            <div class="eval-card z-depth-1">
                <h6>Nilai</h6>
                <div class="row">
                    <div class="col s12 m6 l3">
                        <label>UTS {{ $isTakhassus ? 'Tadribat' : 'Teori' }}</label>
                        <input type="number" step="0.1" min="0" max="100" name="nilai_uts_teori" value="{{ old('nilai_uts_teori', $peserta->nilai_uts_teori) }}" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="col s12 m6 l3">
                        <label>UTS {{ $isTakhassus ? 'Tahfidz' : 'Praktek' }}</label>
                        <input type="number" step="0.1" min="0" max="100" name="nilai_uts_praktek" value="{{ old('nilai_uts_praktek', $peserta->nilai_uts_praktek) }}" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="col s12 m6 l3">
                        <label>UAS {{ $isTakhassus ? 'Tadribat' : 'Teori' }}</label>
                        <input type="number" step="0.1" min="0" max="100" name="nilai_uas_teori" value="{{ old('nilai_uas_teori', $peserta->nilai_uas_teori) }}" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="col s12 m6 l3">
                        <label>UAS {{ $isTakhassus ? 'Tahfidz' : 'Praktek' }}</label>
                        <input type="number" step="0.1" min="0" max="100" name="nilai_uas_praktek" value="{{ old('nilai_uas_praktek', $peserta->nilai_uas_praktek) }}" onkeypress="return isNumberKey(event)">
                    </div>
                </div>
            </div>

            {{-- Khatam, kehadiran, status --}}
            <div class="eval-card z-depth-1">
                <h6>Khatam, Kehadiran &amp; Status</h6>
                <div class="row">
                    <div class="col s12 m4">
                        <label>Khatam</label>
                        <input type="number" step="0.1" min="0" name="khatam" value="{{ old('khatam', $peserta->khatam) }}" onkeypress="return isNumberKey(event)">
                    </div>
                    <div class="col s12 m4">
                        <label>Kehadiran</label>
                        <input type="number" step="0.1" min="0" name="kehadiran" value="{{ old('kehadiran', $peserta->kehadiran) }}" onkeypress="return isNumberKey(event)">
                        <span class="hint">Tercatat di absensi KBM: {{ $totalKehadiran }} pertemuan hadir</span>
                    </div>
                    <div class="col s12 m4">
                        <label>Status</label>
                        @php $status = old('status', $peserta->status); @endphp
                        <select name="status" class="browser-default">
                            <option value="">-</option>
                            <option value="TETAP" {{ $status == 'TETAP' ? 'selected' : '' }}>TETAP</option>
                            <option value="NAIK" {{ $status == 'NAIK' ? 'selected' : '' }}>NAIK</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Catatan --}}
            <div class="eval-card z-depth-1">
                <h6>Catatan</h6>
                @if ($structuredNotes)
                    <ul class="nt-tabs">
                        @foreach ($notesTemplate as $i => $section)
                            <li><a data-pane="nt-pane-{{ $section['id'] }}" class="{{ $i == 0 ? 'active' : '' }}">{{ $section['label'] }} <span class="nt-count" data-count-for="{{ $section['id'] }}"></span></a></li>
                        @endforeach
                    </ul>
                    @foreach ($notesTemplate as $i => $section)
                        <div id="nt-pane-{{ $section['id'] }}" class="nt-pane {{ $i == 0 ? 'active' : '' }}" data-id="{{ $section['id'] }}" data-index="{{ $i }}" data-type="{{ isset($section['childs']) ? 'list' : 'content' }}">
                            <h6 class="nt-pane-title">{{ $section['label'] }} <span class="nt-count" data-count-for="{{ $section['id'] }}"></span></h6>
                            <input type="hidden" name="notes[{{ $i }}][id]" value="{{ $section['id'] }}">
                            @if (isset($section['childs']))
                                <div class="nt-list"></div>
                                <div class="nt-empty">Belum ada poin</div>
                                <a class="nt-add"><i class="mdi-content-add"></i>Tambah Poin</a>
                            @else
                                <textarea class="nt-content" name="notes[{{ $i }}][content]" maxlength="{{ \App\Support\StructuredNotes::MAX_CONTENT_LENGTH }}" placeholder="Tulis {{ mb_strtolower($section['label']) }}..."></textarea>
                            @endif
                        </div>
                    @endforeach
                @else
                    <label>Catatan</label>
                    <textarea class="plain" name="note">{{ old('note', $peserta->catatan) }}</textarea>
                @endif

                <div style="margin-top: 16px">
                    <label>Catatan Manajemen</label>
                    <textarea class="plain" name="management_note">{{ old('management_note', $peserta->catatan_manajemen) }}</textarea>
                </div>
            </div>

            <div class="row" style="text-align: right;">
                <div class="col s12">
                    <a href="/halaqoh/{{ $halaqoh->halaqoh_reference }}" class="waves-effect btn-flat">Batal</a>
                    <button type="submit" class="waves-effect waves-light btn cyan"><i class="mdi-content-save right"></i>Simpan</button>
                </div>
            </div>
        </form>
    </div>

@endsection
