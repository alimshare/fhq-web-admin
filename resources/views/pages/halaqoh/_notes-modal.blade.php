{{-- Modal Catatan Perkembangan Santri. Butuh $notesTemplate (App\Support\StructuredNotes::template()) & $halaqoh. --}}
<style type="text/css">
    /* ---- Container ---- */
    #modal-notes { width: 90%; max-width: 760px; height: 85%; max-height: 85%; border-radius: 4px; }
    #modal-notes .modal-content { padding: 0; display: flex; flex-direction: column; overflow: hidden; }
    #modal-notes .modal-footer { padding: 8px 16px; background: #fafafa; border-top: 1px solid #e0e0e0; }

    /* ---- Header ---- */
    #modal-notes .notes-header { padding: 18px 24px 12px; border-bottom: 1px solid #eee; }
    #modal-notes .notes-header h5 { margin: 0; font-size: 20px; font-weight: 500; line-height: 1.3; }
    #modal-notes .notes-header .notes-santri { margin: 4px 0 0; color: #757575; font-size: 14px; }
    #modal-notes .notes-header .notes-santri i { vertical-align: middle; margin-right: 4px; color: #00bcd4; }
    #modal-notes .notes-header .notes-santri b { color: #333; font-weight: 500; }

    /* ---- Tabs ---- */
    #modal-notes ul.notes-tabs { display: flex; margin: 0; padding: 0 12px; overflow-x: auto; background: #fff; border-bottom: 1px solid #e0e0e0; flex-shrink: 0; }
    #modal-notes ul.notes-tabs li { flex: 0 0 auto; list-style: none; }
    #modal-notes ul.notes-tabs li a { display: flex; align-items: center; gap: 6px; height: 48px; padding: 0 14px; cursor: pointer; white-space: nowrap; font-size: 13px; font-weight: 500; color: #757575; border-bottom: 3px solid transparent; transition: color .15s, border-color .15s, background .15s; }
    #modal-notes ul.notes-tabs li a:hover { color: #00838f; background: #f5fdfe; }
    #modal-notes ul.notes-tabs li a.active { color: #00acc1; border-bottom-color: #00acc1; }
    #modal-notes .notes-count { min-width: 20px; height: 20px; line-height: 20px; padding: 0 6px; border-radius: 10px; font-size: 11px; text-align: center; color: #757575; background: #eeeeee; }
    #modal-notes .notes-count.has { color: #fff; background: #00bcd4; }
    #modal-notes .notes-count:empty { display: none; }

    /* ---- Panes ---- */
    #modal-notes .notes-body { flex: 1; overflow-y: auto; padding: 18px 24px 8px; }
    #modal-notes .notes-pane { display: none; }
    #modal-notes .notes-pane.active { display: block; }
    #modal-notes .notes-hint { margin: 0 0 14px; font-size: 13px; color: #8a8a8a; }
    #modal-notes .notes-hint kbd { padding: 1px 5px; border: 1px solid #d5d5d5; border-bottom-width: 2px; border-radius: 3px; background: #fafafa; font-size: 11px; font-family: inherit; }

    /* ---- List items ---- */
    #modal-notes .notes-list { counter-reset: note-item; }
    #modal-notes .notes-item { counter-increment: note-item; position: relative; display: flex; align-items: flex-start; margin-bottom: 10px; padding: 8px 6px 8px 10px; background: #fafafa; border: 1px solid #e3e3e3; border-radius: 4px; transition: border-color .15s, box-shadow .15s, background .15s; }
    #modal-notes .notes-item:before { content: counter(note-item); flex: 0 0 24px; height: 24px; margin: 5px 10px 0 0; line-height: 24px; border-radius: 50%; text-align: center; font-size: 12px; font-weight: 500; color: #fff; background: #00bcd4; }
    #modal-notes .notes-item:focus-within { background: #fff; border-color: #00bcd4; box-shadow: 0 0 0 2px rgba(0, 188, 212, .15); }
    #modal-notes .notes-item textarea { flex: 1; min-height: 34px !important; height: 34px; max-height: 200px; margin: 0 !important; padding: 7px 4px !important; border: 0 !important; box-shadow: none !important; background: transparent !important; resize: none; overflow-y: auto; font-size: 14px; line-height: 20px; box-sizing: border-box; }
    #modal-notes .notes-item .notes-remove { flex: 0 0 34px; width: 34px; height: 34px; line-height: 34px; text-align: center; cursor: pointer; color: #bdbdbd; border-radius: 50%; transition: color .15s, background .15s; }
    #modal-notes .notes-item .notes-remove i { line-height: 34px; font-size: 20px; }
    #modal-notes .notes-item .notes-remove:hover { color: #f44336; background: #fdecea; }

    /* ---- Empty state ---- */
    #modal-notes .notes-empty { display: none; padding: 26px 10px; margin-bottom: 12px; text-align: center; color: #9e9e9e; border: 1px dashed #d0d0d0; border-radius: 4px; }
    #modal-notes .notes-empty i { display: block; font-size: 34px; line-height: 40px; color: #cfd8dc; }
    #modal-notes .notes-list:empty + .notes-empty { display: block; }

    /* ---- Add button ---- */
    #modal-notes .notes-add { display: inline-block; height: 36px; line-height: 34px; padding: 0 16px 0 10px; margin-bottom: 14px; color: #00acc1; border: 1px solid #00bcd4; border-radius: 3px; background: #fff; text-transform: none; font-weight: 500; cursor: pointer; }
    #modal-notes .notes-add i { margin-right: 4px; vertical-align: middle; line-height: 34px; }
    #modal-notes .notes-add:hover { background: #e0f7fa; }

    /* ---- Message textarea ---- */
    #modal-notes textarea.notes-content { display: block; width: 100%; min-height: 240px; margin: 0 !important; padding: 12px !important; background: #fafafa !important; border: 1px solid #e3e3e3 !important; border-radius: 4px; box-shadow: none !important; resize: vertical; font-size: 14px; line-height: 22px; box-sizing: border-box; transition: border-color .15s, box-shadow .15s; }
    #modal-notes textarea.notes-content:focus { background: #fff !important; border-color: #00bcd4 !important; box-shadow: 0 0 0 2px rgba(0, 188, 212, .15) !important; }
    #modal-notes .notes-counter { margin-top: 4px; text-align: right; font-size: 12px; color: #9e9e9e; }

    /* ---- Error + footer ---- */
    #modal-notes .notes-error { display: none; margin: 4px 0 12px; padding: 10px 12px; font-size: 13px; color: #b71c1c; background: #fdecea; border-left: 3px solid #f44336; border-radius: 2px; }
    #modal-notes .modal-footer .btn, #modal-notes .modal-footer .btn-flat { height: 36px; line-height: 36px; margin: 2px 0 2px 8px; }
    #modal-notes .modal-footer .btn { padding: 0 22px; background: #00bcd4; color: #fff; box-shadow: none; }
    #modal-notes .modal-footer .btn:hover { background: #00acc1; }
    #modal-notes .modal-footer .btn.disabled { background: #b2ebf2 !important; color: #fff !important; }
    #modal-notes .modal-footer .btn-flat { color: #616161; }

    /* Judul section: hanya tampil di layar kecil (pengganti tab) */
    #modal-notes .notes-pane-title { display: none; margin: 0 0 10px; padding-bottom: 6px; border-bottom: 2px solid #00bcd4; font-size: 14px; font-weight: 500; color: #00838f; text-transform: uppercase; letter-spacing: .4px; }

    /* Layar kecil: tanpa tab, semua section tampil berurutan */
    @media (max-width: 600px) {
        #modal-notes { width: 96%; height: 92%; max-height: 92%; }
        #modal-notes .notes-header, #modal-notes .notes-body { padding-left: 14px; padding-right: 14px; }
        #modal-notes ul.notes-tabs { display: none; }
        #modal-notes .notes-pane, #modal-notes .notes-pane.active { display: block; margin-bottom: 26px; }
        #modal-notes .notes-pane-title { display: block; }
        #modal-notes textarea.notes-content { min-height: 160px; }
    }
</style>

<div id="modal-notes" class="modal modal-fixed-footer">
    <div class="modal-content">
        <div class="notes-header">
            <h5>Catatan Perkembangan Santri</h5>
            <p class="notes-santri"><i class="mdi-social-person-outline"></i><b id="notes-santri"></b></p>
        </div>

        <ul class="notes-tabs">
            @foreach ($notesTemplate as $i => $section)
                <li>
                    <a data-pane="notes-pane-{{ $section['id'] }}" class="{{ $i == 0 ? 'active' : '' }}">
                        {{ $section['label'] }} <span class="notes-count" data-count-for="{{ $section['id'] }}"></span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="notes-body">
            @foreach ($notesTemplate as $i => $section)
                <div id="notes-pane-{{ $section['id'] }}" class="notes-pane {{ $i == 0 ? 'active' : '' }}" data-id="{{ $section['id'] }}" data-label="{{ $section['label'] }}" data-type="{{ isset($section['childs']) ? 'list' : 'content' }}">
                    <h6 class="notes-pane-title">{{ $section['label'] }} <span class="notes-count" data-count-for="{{ $section['id'] }}"></span></h6>
                    @if (isset($section['childs']))
                        <p class="notes-hint notes-edit-only">Satu poin per kotak. Tekan <kbd>Enter</kbd> untuk poin baru, <kbd>Shift</kbd> + <kbd>Enter</kbd> untuk baris baru.</p>
                        <div class="notes-list"></div>
                        <div class="notes-empty"><i class="mdi-editor-format-list-bulleted"></i>Belum ada poin</div>
                        <a class="notes-add notes-edit-only"><i class="mdi-content-add"></i>Tambah Poin</a>
                    @else
                        <textarea class="notes-content" maxlength="{{ \App\Support\StructuredNotes::MAX_CONTENT_LENGTH }}" placeholder="Tulis {{ mb_strtolower($section['label']) }}..."></textarea>
                        <div class="notes-counter"><span class="notes-counter-now">0</span> / {{ \App\Support\StructuredNotes::MAX_CONTENT_LENGTH }}</div>
                    @endif
                </div>
            @endforeach

            <div class="notes-error" id="notes-error"></div>
        </div>
    </div>
    <div class="modal-footer">
        <a href="#" class="waves-effect waves-light btn notes-edit-only" id="notes-save">Simpan</a>
        <a href="#" class="waves-effect btn-flat" id="notes-cancel">Cancel</a>
    </div>
</div>

<script type="text/javascript">
    (function () {
        const $modal = $('#modal-notes');
        const maxItem = {{ \App\Support\StructuredNotes::MAX_ITEM_LENGTH }};
        const saveUrl = (id) => '{{ url('halaqoh-detail/peserta') }}/' + id + '/notes';
        const editable = @allow('input-nilai') true @else false @endallow;
        let current = null;   // tombol yang sedang diedit
        let snapshot = '';    // kondisi awal, untuk deteksi perubahan belum tersimpan

        function autosize(el) {
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 200) + 'px';
        }

        function autosizeAll() {
            $modal.find('.notes-item textarea').each(function () { if (this.offsetParent !== null) autosize(this); });
        }

        function updateCounts() {
            $modal.find('.notes-pane').each(function () {
                const $pane = $(this), $badge = $modal.find('[data-count-for="' + $pane.data('id') + '"]');
                let n;
                if ($pane.data('type') === 'list') {
                    n = $pane.find('.notes-item textarea').filter(function () { return $.trim($(this).val()) !== ''; }).length;
                    $badge.text(n || '');
                } else {
                    const len = $.trim($pane.find('textarea.notes-content').val()).length;
                    n = len ? 1 : 0;
                    $badge.text(n ? '✓' : '');
                    $pane.find('.notes-counter-now').text($pane.find('textarea.notes-content').val().length);
                }
                $badge.toggleClass('has', n > 0);
            });
        }

        function addItem($pane, text) {
            const $row = $('<div class="notes-item"></div>');
            const $input = $('<textarea rows="1"></textarea>').attr('maxlength', maxItem).val(text || '').prop('readonly', !editable);
            $row.append($input);
            if (editable) {
                $row.append($('<a class="notes-remove" title="Hapus poin"><i class="mdi-navigation-close"></i></a>'));
            }
            $pane.find('.notes-list').append($row);
            autosize($input[0]);
            return $input;
        }

        function fill(notes) {
            const byId = {};
            (notes || []).forEach(s => byId[s.id] = s);
            $modal.find('.notes-pane').each(function () {
                const $pane = $(this), data = byId[$pane.data('id')] || {};
                if ($pane.data('type') === 'list') {
                    $pane.find('.notes-list').empty();
                    (data.childs || []).forEach(t => addItem($pane, t));
                } else {
                    $pane.find('textarea.notes-content').val(data.content || '').prop('readonly', !editable);
                }
            });
            updateCounts();
        }

        function collect() {
            return $modal.find('.notes-pane').map(function () {
                const $pane = $(this), section = { id: $pane.data('id'), label: $pane.data('label') };
                if ($pane.data('type') === 'list') {
                    section.childs = $pane.find('.notes-item textarea').map(function () { return $.trim($(this).val()); }).get().filter(Boolean);
                } else {
                    section.content = $.trim($pane.find('textarea.notes-content').val());
                }
                return section;
            }).get();
        }

        function showPane(paneId) {
            $modal.find('.notes-tabs a').removeClass('active').filter('[data-pane="' + paneId + '"]').addClass('active');
            $modal.find('.notes-pane').removeClass('active').filter('#' + paneId).addClass('active');
            $modal.find('.notes-body').scrollTop(0);
            autosizeAll(); // tinggi textarea hanya bisa dihitung saat pane terlihat (di layar kecil semua pane terlihat)
        }

        function closeNotes(force) {
            if (!force && editable && JSON.stringify(collect()) !== snapshot
                && !confirm('Perubahan belum disimpan. Tutup tanpa menyimpan?')) {
                return;
            }
            $modal.closeModal();
        }

        function save() {
            if (!current || !editable) return;
            const $btn = $('#notes-save');
            if ($btn.hasClass('disabled')) return;
            $btn.addClass('disabled').text('Menyimpan...');
            $('#notes-error').hide();

            $.ajax({
                url: saveUrl(current.data('peserta-id')),
                method: 'POST',
                data: { _token: '{{ csrf_token() }}', halaqoh_reference: '{{ $halaqoh->halaqoh_reference }}', notes: collect() },
                success: function (res) {
                    current.data('notes', res.notes).attr('data-notes', JSON.stringify(res.notes));
                    current.toggleClass('green', res.has_content).toggleClass('grey', !res.has_content);
                    closeNotes(true);
                    Materialize.toast('Catatan berhasil disimpan', 3000);
                },
                error: function (xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) || 'Gagal menyimpan catatan. Coba lagi.';
                    $('#notes-error').text(msg).show();
                    $modal.find('.notes-body').scrollTop($modal.find('.notes-body')[0].scrollHeight);
                },
                complete: function () { $btn.removeClass('disabled').text('Simpan'); }
            });
        }

        // Tab, tambah/hapus poin
        $modal.on('click', '.notes-tabs a', function () { showPane($(this).data('pane')); });
        $modal.on('click', '.notes-add', function () {
            addItem($(this).closest('.notes-pane')).focus();
            updateCounts();
        });
        $modal.on('click', '.notes-remove', function () {
            $(this).closest('.notes-item').remove();
            updateCounts();
        });

        // Ketik: auto-grow + counter. Enter = poin baru (Shift+Enter = baris baru)
        $modal.on('input', 'textarea', function () {
            if ($(this).closest('.notes-item').length) autosize(this);
            updateCounts();
        });
        $modal.on('keydown', '.notes-item textarea', function (e) {
            if (e.key === 'Enter' && !e.shiftKey && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
                if ($.trim($(this).val()) === '') return; // jangan buat poin kosong berturut-turut
                addItem($(this).closest('.notes-pane')).focus();
                updateCounts();
            }
        });
        // Ctrl/Cmd + Enter = simpan
        $modal.on('keydown', 'textarea', function (e) {
            if (e.key === 'Enter' && (e.ctrlKey || e.metaKey)) { e.preventDefault(); save(); }
        });

        $('#notes-save').on('click', function (e) { e.preventDefault(); save(); });
        $('#notes-cancel').on('click', function (e) { e.preventDefault(); closeNotes(false); });

        // Hitung ulang tinggi textarea saat layar berubah (mis. rotasi / lintas breakpoint tab)
        let resizeTimer;
        $(window).on('resize', function () { clearTimeout(resizeTimer); resizeTimer = setTimeout(autosizeAll, 150); });

        // Buka modal dari tombol di tabel
        $(document).on('click', '.btn-notes', function () {
            current = $(this);
            $('#notes-santri').text(current.data('name'));
            $('#notes-error').hide();
            $('#notes-save').removeClass('disabled').text('Simpan');
            fill(current.data('notes'));
            snapshot = JSON.stringify(collect());
            $modal.find('.notes-edit-only').toggle(editable);
            showPane($modal.find('.notes-tabs a').first().data('pane'));
            $modal.openModal({ dismissible: false });
        });
    })();
</script>
