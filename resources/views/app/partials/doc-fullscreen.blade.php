@if(($part ?? '') === 'styles')
<style>
    .doc-fullscreen-exit {
        display: none;
        position: fixed;
        bottom: 12px;
        right: 12px;
        z-index: 1060;
        background: rgba(15, 23, 42, 0.85);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        border-radius: 6px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
    }

    .doc-fullscreen-exit:hover {
        background: #0f172a;
        color: #ffffff;
    }

    body.doc-fullscreen-mode,
    body.doc-fullscreen-mode #layout-wrapper,
    body.doc-fullscreen-mode .main-content {
        background: #ffffff !important;
        margin-left: 0 !important;
    }

    body.doc-fullscreen-mode #page-topbar,
    body.doc-fullscreen-mode .app-menu,
    body.doc-fullscreen-mode .navbar-menu,
    body.doc-fullscreen-mode .vertical-overlay,
    body.doc-fullscreen-mode .footer,
    body.doc-fullscreen-mode .page-title-box,
    body.doc-fullscreen-mode .doc-control-card,
    body.doc-fullscreen-mode #reportTabs {
        display: none !important;
    }

    body.doc-fullscreen-mode .doc-fullscreen-exit {
        display: inline-flex;
        align-items: center;
    }

    body.doc-fullscreen-mode .main-content > .page-content {
        padding: 8px 12px !important;
        margin-top: 0 !important;
    }

    body.doc-fullscreen-mode .container-fluid {
        max-width: 100% !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
    }

    /* Rapatkan spasi vertikal lembar dokumen agar muat 1 layar di zoom 90-100% (tidak perlu zoom out sampai buram) */
    body.doc-fullscreen-mode .lembar-sheet-card {
        max-width: 1180px !important;
        margin: 0 auto !important;
        padding: 8px 14px !important;
        box-shadow: none !important;
    }

    body.doc-fullscreen-mode .lembar-sheet-card > .row.g-4 {
        --bs-gutter-x: 0.75rem;
    }

    body.doc-fullscreen-mode .doc-title-main {
        font-size: 1.35rem !important;
        margin-bottom: 4px !important;
        line-height: 1.15 !important;
    }

    body.doc-fullscreen-mode .lembar-sheet-card .row.mb-4 {
        margin-bottom: 4px !important;
    }

    body.doc-fullscreen-mode .doc-meta-table,
    body.doc-fullscreen-mode .doc-meta-grid,
    body.doc-fullscreen-mode .doc-header-table {
        margin-bottom: 6px !important;
    }

    body.doc-fullscreen-mode .doc-meta-table td {
        padding: 1px 6px !important;
        font-size: 11.5pt !important;
        color: #000000 !important;
        line-height: 1.2 !important;
    }

    body.doc-fullscreen-mode .bps-plain-input {
        padding: 1px 8px !important;
        font-size: 11pt !important;
        font-weight: 700 !important;
        color: #000000 !important;
        height: auto !important;
        line-height: 1.2 !important;
    }

    body.doc-fullscreen-mode .table-kalkulasi {
        font-size: 11.5pt !important;
        color: #000000 !important;
        line-height: 1.15 !important;
    }

    body.doc-fullscreen-mode .table-doc-excel {
        font-size: 10.5pt !important;
        color: #000000 !important;
        line-height: 1.15 !important;
        margin-bottom: 0 !important;
    }

    body.doc-fullscreen-mode .doc-excel-grid {
        --bs-gutter-x: 0.65rem;
        --bs-gutter-y: 0.5rem;
    }

    body.doc-fullscreen-mode .doc-excel-grid > .col-lg-5 {
        width: 48% !important;
        display: grid !important;
        grid-template-columns: 1fr 1fr;
        gap: 6px;
        align-items: start;
    }

    body.doc-fullscreen-mode .doc-excel-grid > .col-lg-7 {
        width: 52% !important;
    }

    body.doc-fullscreen-mode .doc-excel-grid td[style*="height: 28px"] {
        height: 20px !important;
    }

    body.doc-fullscreen-mode .signature-block .mb-4 {
        margin-bottom: 1rem !important;
    }

    body.doc-fullscreen-mode .doc-meta-grid th,
    body.doc-fullscreen-mode .doc-meta-grid td,
    body.doc-fullscreen-mode .table-kalkulasi th,
    body.doc-fullscreen-mode .table-kalkulasi td,
    body.doc-fullscreen-mode .table-doc-excel th,
    body.doc-fullscreen-mode .table-doc-excel td,
    body.doc-fullscreen-mode .lembar-sheet-card table th,
    body.doc-fullscreen-mode .lembar-sheet-card table td {
        padding: 2px 6px !important;
        line-height: 1.15 !important;
    }

    body.doc-fullscreen-mode .table-kalkulasi td:nth-child(2) {
        white-space: nowrap;
    }

    body.doc-fullscreen-mode .signature-block {
        margin-top: 6px !important;
        padding-top: 2px !important;
    }

    body.doc-fullscreen-mode .sign-space {
        height: 28px !important;
    }

    body.doc-fullscreen-mode .doc-watermark-no {
        margin-top: 4px !important;
    }

    @media print {
        .doc-fullscreen-exit {
            display: none !important;
        }
    }
</style>
@elseif(($part ?? '') === 'button')
<button type="button" id="btnToggleFullscreen" class="btn btn-dark btn-sm">
    <i class="ri-fullscreen-line me-1"></i> Mode Layar Penuh
</button>
@elseif(($part ?? '') === 'exit')
<button type="button" id="btnExitFullscreen" class="doc-fullscreen-exit no-print" title="Kembali ke tampilan normal (Esc)">
    <i class="ri-arrow-left-line me-1"></i> Kembali
</button>
@elseif(($part ?? '') === 'scripts')
<script>
    $(function() {
        function setDocFullscreen(active) {
            $('body').toggleClass('doc-fullscreen-mode', active);
            if (active) {
                window.scrollTo({ top: 0, behavior: 'instant' });
            }
        }

        $('#btnToggleFullscreen').on('click', function() {
            setDocFullscreen(!$('body').hasClass('doc-fullscreen-mode'));
        });

        $('#btnExitFullscreen').on('click', function() {
            setDocFullscreen(false);
        });

        $(document).on('keydown', function(e) {
            if (e.key === 'Escape' && $('body').hasClass('doc-fullscreen-mode')) {
                setDocFullscreen(false);
            }
        });
    });
</script>
@endif
