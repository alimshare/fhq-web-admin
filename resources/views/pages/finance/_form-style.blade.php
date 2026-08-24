{{-- Style bersama untuk form tambah & edit transaksi. --}}
<style type="text/css">
    .fin-card { border-radius: 8px; }
    .fin-card .card-content { padding: 24px; }
    .fin-section-title {
        font-size: 1.05rem;
        font-weight: 600;
        color: #37474f;
        margin: 0 0 16px;
        display: flex;
        align-items: center;
        gap: 8px;
    }
    .fin-section-title i { color: #90a4ae; }
    .fin-muted { color: #90a4ae; font-size: .82rem; }

    /* ---------- Label & field dasar ---------- */
    .fin-label {
        font-size: .75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .5px;
        color: #78909c;
        margin: 0 0 8px;
    }
    .fin-label .req { color: #e53935; }
    .fin-input {
        width: 100%;
        height: 2.8rem;
        box-sizing: border-box;
        padding: 0 12px;
        border: 1px solid #cfd8dc;
        border-radius: 4px;
        background: #fff;
        color: #37474f;
        font-size: .95rem;
        margin: 0;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .fin-input:focus {
        outline: none;
        border-color: #00bcd4;
        box-shadow: 0 0 0 3px rgba(0, 188, 212, .12);
    }
    .fin-input.has-error { border-color: #e53935; }
    select.fin-input { padding: 0 8px; }
    .fin-textarea {
        height: auto;
        min-height: 88px;
        padding: 10px 12px;
        line-height: 1.5;
        resize: vertical;
    }
    .fin-hint { display: block; font-size: .76rem; color: #b0bec5; margin-top: 6px; }
    .fin-hint a { color: #00acc1; font-weight: 600; }
    .fin-error { display: block; font-size: .78rem; color: #e53935; margin-top: 6px; font-weight: 600; }

    /* ---------- Pilihan jenis ---------- */
    .fin-jenis-group { display: flex; gap: 12px; flex-wrap: wrap; }
    .fin-jenis-option {
        flex: 1 1 180px;
        position: relative;
        display: block;
        padding: 16px 16px 16px 52px;
        border: 2px solid #eceff1;
        border-radius: 8px;
        cursor: pointer;
        background: #fff;
        transition: border-color .15s ease, background .15s ease;
    }
    .fin-jenis-option:hover { border-color: #cfd8dc; }
    .fin-jenis-option input { position: absolute; opacity: 0; pointer-events: none; }
    .fin-jenis-option i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 1.6rem;
        color: #b0bec5;
    }
    .fin-jenis-option .title { display: block; font-weight: 700; color: #455a64; font-size: .95rem; }
    .fin-jenis-option .desc { display: block; font-size: .76rem; color: #90a4ae; margin-top: 2px; }
    .fin-jenis-option.in.is-active { border-color: #43a047; background: #f1f8e9; }
    .fin-jenis-option.in.is-active i, .fin-jenis-option.in.is-active .title { color: #2e7d32; }
    .fin-jenis-option.out.is-active { border-color: #e53935; background: #fff5f5; }
    .fin-jenis-option.out.is-active i, .fin-jenis-option.out.is-active .title { color: #c62828; }

    /* ---------- Input nominal ---------- */
    .fin-money {
        display: flex;
        align-items: stretch;
        border: 1px solid #cfd8dc;
        border-radius: 4px;
        overflow: hidden;
        background: #fff;
        transition: border-color .15s ease, box-shadow .15s ease;
    }
    .fin-money:focus-within { border-color: #00bcd4; box-shadow: 0 0 0 3px rgba(0, 188, 212, .12); }
    .fin-money.has-error { border-color: #e53935; }
    .fin-money .prefix {
        display: flex;
        align-items: center;
        padding: 0 14px;
        background: #eceff1;
        color: #607d8b;
        font-weight: 700;
        font-size: .9rem;
    }
    .fin-money input {
        flex: 1;
        border: none !important;
        box-shadow: none !important;
        height: 2.8rem;
        margin: 0;
        padding: 0 12px;
        font-size: 1.25rem;
        font-weight: 700;
        color: #37474f;
        text-align: right;
        font-variant-numeric: tabular-nums;
        background: transparent;
    }
    .fin-money input:focus { outline: none; }

    /* ---------- Lampiran ---------- */
    .fin-attachment-current {
        display: flex;
        gap: 14px;
        align-items: center;
        padding: 12px;
        border: 1px solid #eceff1;
        border-radius: 8px;
        background: #fafafa;
    }
    .fin-attachment-current img {
        width: 64px;
        height: 64px;
        object-fit: cover;
        border-radius: 6px;
        display: block;
    }
    .fin-file-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        border-radius: 6px;
        background: #eceff1;
        color: #78909c;
    }
    .fin-file-icon i { font-size: 1.8rem; }
    .fin-attachment-current .meta strong { display: block; color: #455a64; font-size: .88rem; }
    .fin-attachment-current .meta a { display: inline-block; color: #00acc1; font-size: .8rem; margin: 2px 0 4px; font-weight: 600; }
    .fin-remove-check { display: block; }
    .fin-remove-check label { font-size: .8rem; color: #78909c; }

    /* ---------- Pratinjau ---------- */
    .fin-preview {
        border: 1px dashed #cfd8dc;
        border-radius: 8px;
        padding: 18px;
        text-align: center;
        margin-top: 4px;
    }
    .fin-preview .amount { font-size: 1.6rem; font-weight: 700; margin: 12px 0 4px; }
    .fin-preview .amount.in { color: #2e7d32; }
    .fin-preview .amount.out { color: #c62828; }
    .fin-preview .meta { font-size: .8rem; color: #90a4ae; margin: 0; }
    .fin-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 3px 10px;
        border-radius: 12px;
        font-size: .72rem;
        font-weight: 700;
    }
    .fin-badge i { font-size: .9rem; }
    .fin-badge.in { background: #e8f5e9; color: #2e7d32; }
    .fin-badge.out { background: #ffebee; color: #c62828; }

    .fin-tips { margin-top: 20px; }
    .fin-tips p {
        display: flex;
        gap: 8px;
        font-size: .78rem;
        color: #90a4ae;
        line-height: 1.5;
        margin: 0 0 10px;
    }
    .fin-tips i { color: #b0bec5; font-size: 1rem; flex-shrink: 0; }

    .fin-submit-bar { margin-top: 16px; }

    @media only screen and (min-width: 993px) {
        .fin-submit-bar { position: sticky; top: 16px; }
    }
</style>
