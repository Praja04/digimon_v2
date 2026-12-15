{{-- Shared Excel-style Block Selection, Live Broadcast Auto-Fill, Fill-Down (⇓ / Ctrl+D), and Copy-Paste for PM "Hasil Pemeriksaan Sampel" Tables --}}
<style>
    .inspection-table thead th.th-col,
    .thickness-table thead th.th-col {
        cursor: pointer;
        user-select: none;
        transition: background-color 0.15s ease;
    }

    .inspection-table thead th.th-col:hover,
    .thickness-table thead th.th-col:hover {
        background-color: #e9f2ff !important;
    }

    .pm-th-inner {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        width: 100%;
    }

    .btn-pm-fill-down {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        padding: 0;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        background: #ffffff;
        color: #475569;
        font-size: 13px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .btn-pm-fill-down:hover {
        background: #2563eb;
        border-color: #2563eb;
        color: #ffffff;
        transform: translateY(1px);
    }

    .btn-pm-copy-col {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 22px;
        height: 22px;
        padding: 0;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        background: #ffffff;
        color: #0d9488;
        font-size: 13px;
        line-height: 1;
        cursor: pointer;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .btn-pm-copy-col:hover {
        background: #0d9488;
        border-color: #0d9488;
        color: #ffffff;
    }

    .pm-th-actions {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        flex-shrink: 0;
    }

    .inspection-table td.pm-sample-no,
    .thickness-table td.pm-sample-no {
        cursor: pointer;
        user-select: none;
    }

    .inspection-table td.cell-selected,
    .thickness-table td.cell-selected {
        background-color: rgba(37, 99, 235, 0.12) !important;
        position: relative;
    }

    .inspection-table td.cell-selected input,
    .inspection-table td.cell-selected select,
    .inspection-table td.cell-selected .option-radio-group,
    .thickness-table td.cell-selected input {
        background-color: rgba(255, 255, 255, 0.92) !important;
    }

    .inspection-table td.cell-selected-top,
    .thickness-table td.cell-selected-top {
        box-shadow: inset 0 2px 0 0 #2563eb !important;
    }

    .inspection-table td.cell-selected-bottom,
    .thickness-table td.cell-selected-bottom {
        box-shadow: inset 0 -2px 0 0 #2563eb !important;
    }

    .inspection-table td.cell-selected-left,
    .thickness-table td.cell-selected-left {
        box-shadow: inset 2px 0 0 0 #2563eb !important;
    }

    .inspection-table td.cell-selected-right,
    .thickness-table td.cell-selected-right {
        box-shadow: inset -2px 0 0 0 #2563eb !important;
    }

    @keyframes pmFillFlashAnim {
        0% { background-color: rgba(34, 197, 94, 0.28); }
        100% { background-color: transparent; }
    }

    .pm-fill-flash {
        animation: pmFillFlashAnim 0.85s ease-out;
    }
</style>

<script>
(function () {
    const PM_LOCKED = @json((bool) ($isLocked ?? false));

    function showPmToast(icon, title, timer = 1700) {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: icon,
                title: title,
                showConfirmButton: false,
                timer: timer
            });
        }
    }

    function flashCell(td) {
        if (!td) return;
        td.classList.remove('pm-fill-flash');
        void td.offsetWidth;
        td.classList.add('pm-fill-flash');
    }

    function getCellValue(td) {
        if (!td) return '';
        const checkedRadio = td.querySelector('input[type="radio"]:checked');
        if (checkedRadio) return checkedRadio.value;
        if (td.querySelector('input[type="radio"]')) return '';
        const select = td.querySelector('select');
        if (select) return select.value || '';
        const input = td.querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"])');
        if (input) return input.value || '';
        const txt = (td.textContent || '').trim();
        return txt === '-' ? '' : txt;
    }

    // Format angka dengan koma desimal agar siap paste langsung ke SAP / Excel Indonesia (identik dengan RM)
    function formatSapValue(rawVal) {
        if (rawVal === undefined || rawVal === null) return '';
        const s = rawVal.toString().trim();
        if (/^-?\d+\.\d+$/.test(s)) {
            return s.replace('.', ',');
        }
        return s;
    }

    function copyTextToClipboard(text, onSuccess, onError) {
        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(text).then(() => {
                if (typeof onSuccess === 'function') onSuccess();
            }).catch(() => fallbackExecCopy(text, onSuccess, onError));
        } else {
            fallbackExecCopy(text, onSuccess, onError);
        }
    }

    function fallbackExecCopy(text, onSuccess, onError) {
        const ta = document.createElement('textarea');
        ta.value = text;
        ta.setAttribute('readonly', '');
        ta.style.position = 'fixed';
        ta.style.top = '-9999px';
        ta.style.left = '-9999px';
        ta.style.opacity = '0';
        document.body.appendChild(ta);
        ta.focus();
        ta.select();
        ta.setSelectionRange(0, text.length);
        try {
            const ok = document.execCommand('copy');
            if (ok) {
                if (typeof onSuccess === 'function') onSuccess();
            } else if (typeof onError === 'function') {
                onError();
            }
        } catch (err) {
            if (typeof onError === 'function') onError();
        }
        document.body.removeChild(ta);
    }

    function setCellValue(td, rawVal, opts = {}) {
        if (!td) return false;
        const val = (rawVal === undefined || rawVal === null) ? '' : rawVal.toString().trim();
        const radios = td.querySelectorAll('input[type="radio"]');

        if (radios.length > 0) {
            const grp = td.querySelector('.option-radio-group');
            if (!val) {
                if (opts.allowClear) {
                    radios.forEach(r => { if (!r.disabled) r.checked = false; });
                    grp?.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                    return true;
                }
                return false;
            }
            const upper = val.toUpperCase();
            let targetRadio = null;
            radios.forEach(r => {
                if (r.value.toUpperCase() === upper) {
                    targetRadio = r;
                }
            });
            if (!targetRadio) {
                const isOkAlias = ['OK', 'SESUAI', 'PASS', '1', 'TRUE', 'BAGUS', 'STANDAR', 'YA'].includes(upper);
                const isNokAlias = ['NG', 'NOK', 'NOT OK', 'REJECT', '0', 'FALSE', 'TIDAK'].includes(upper);
                radios.forEach(r => {
                    const rv = r.value.toUpperCase();
                    if (isOkAlias && rv === 'OK') targetRadio = r;
                    if (isNokAlias && (rv === 'NG' || rv === 'NOK')) targetRadio = r;
                });
            }
            if (!targetRadio || targetRadio.disabled) return false;

            targetRadio.checked = true;
            if (grp) {
                grp.querySelectorAll('.option-radio').forEach(lbl => lbl.classList.remove('is-selected'));
                targetRadio.closest('.option-radio')?.classList.add('is-selected');
            }
            if (!opts.silent) {
                targetRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }
            flashCell(td);
            return true;
        }

        const select = td.querySelector('select');
        if (select && !select.disabled) {
            select.value = val;
            if (!opts.silent) {
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }
            flashCell(td);
            return true;
        }

        const input = td.querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"])');
        if (input && !input.disabled && !input.readOnly) {
            let cleanVal = val;
            if (input.type === 'number' || input.getAttribute('inputmode') === 'decimal') {
                cleanVal = cleanVal.replace(/,/g, '.');
            }
            input.value = cleanVal;
            if (!opts.silent) {
                input.dispatchEvent(new Event('input', { bubbles: true }));
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
            flashCell(td);
            return true;
        }

        return false;
    }

    function enhancePmTable(table) {
        if (!table || table.dataset.pmBlockEnhanced === '1') return;
        const tbody = table.querySelector('tbody');
        const thead = table.querySelector('thead');
        if (!tbody || !thead) return;
        table.dataset.pmBlockEnhanced = '1';

        const hasExistingSelection = thead.querySelectorAll('th.th-col').length > 0;
        let isBroadcasting = false;

        // 1. If table doesn't already have th.th-col (e.g. karton-kondisi-fisik, karton-berat, thickness-table),
        //    tag headers so column-click & fill-down work identically to RM & inner-outer.
        if (!hasExistingSelection) {
            const firstHeaderRow = thead.querySelector('tr');
            if (firstHeaderRow) {
                Array.from(firstHeaderRow.children).forEach((th, idx) => {
                    th.classList.add('th-col');
                    if (idx === 0) {
                        th.dataset.col = 'all';
                        th.title = 'Klik untuk blok seluruh tabel';
                    } else {
                        th.dataset.col = String(idx - 1);
                        const label = th.textContent.trim();
                        th.title = `Klik untuk blok kolom ${label}`;
                    }
                });
            }
        }

        // 2. Inject Copy-Column for SAP button (📋 — selalu aktif baik Draft maupun Final/Locked!)
        //    and Fill-Down button (⇓ — saat unlocked) into every single-column data header.
        thead.querySelectorAll('th.th-col').forEach(th => {
            const colAttr = th.dataset.col;
            if (!colAttr || !/^\d+$/.test(colAttr)) return;
            if (th.querySelector('.btn-pm-copy-col')) return;

            const colIndex = parseInt(colAttr, 10);
            const labelText = th.textContent.trim();

            const wrapper = document.createElement('div');
            wrapper.className = 'pm-th-inner';

            const span = document.createElement('span');
            span.innerHTML = th.innerHTML;

            const actions = document.createElement('span');
            actions.className = 'pm-th-actions';

            // Tombol Copy Kolom untuk SAP (1 klik salin 1 kolom penuh ke clipboard)
            const btnCopy = document.createElement('button');
            btnCopy.type = 'button';
            btnCopy.className = 'btn-pm-copy-col';
            btnCopy.dataset.colIdx = String(colIndex);
            btnCopy.title = `Copy kolom "${labelText}" untuk SAP`;
            btnCopy.innerHTML = '<i class="mdi mdi-content-copy"></i>';

            btnCopy.addEventListener('mousedown', function (e) {
                e.stopPropagation();
            });

            btnCopy.addEventListener('click', function (e) {
                e.preventDefault();
                e.stopPropagation();

                const rows = Array.from(tbody.querySelectorAll('tr')).filter(tr => !tr.classList.contains('summary-row') && !tr.classList.contains('avg-row'));
                if (!rows.length) {
                    showPmToast('warning', `Tidak ada data pada kolom "${labelText}".`);
                    return;
                }

                const lines = [];
                const copiedTds = [];
                rows.forEach(tr => {
                    const td = tr.children[colIndex + 1];
                    if (td) {
                        lines.push(formatSapValue(getCellValue(td)));
                        copiedTds.push(td);
                    }
                });

                const copyString = lines.join('\r\n');
                copyTextToClipboard(
                    copyString,
                    () => {
                        copiedTds.forEach(flashCell);
                    }
                );
            });

            actions.appendChild(btnCopy);

            // Tombol Fill-Down (hanya saat unlocked)
            if (!PM_LOCKED) {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'btn-pm-fill-down';
                btn.dataset.colIdx = String(colIndex);
                btn.title = `Salin nilai sampel ke-1 ke semua baris (${labelText})`;
                btn.innerHTML = '<i class="mdi mdi-arrow-down-bold-outline"></i>';

                btn.addEventListener('mousedown', function (e) {
                    e.stopPropagation();
                });

                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    e.stopPropagation();
                    if (PM_LOCKED) return;

                    const rows = Array.from(tbody.querySelectorAll('tr'));
                    if (rows.length <= 1) return;

                    const firstTd = rows[0]?.children[colIndex + 1];
                    const firstVal = getCellValue(firstTd);
                    if (!firstVal) {
                        showPmToast('info', `Isi nilai sampel ke-1 pada kolom "${labelText}" terlebih dahulu.`);
                        return;
                    }

                    isBroadcasting = true;
                    try {
                        for (let r = 1; r < rows.length; r++) {
                            const targetTd = rows[r]?.children[colIndex + 1];
                            setCellValue(targetTd, firstVal);
                        }
                    } finally {
                        isBroadcasting = false;
                    }
                });

                actions.appendChild(btn);
            }

            wrapper.appendChild(span);
            wrapper.appendChild(actions);
            th.innerHTML = '';
            th.appendChild(wrapper);
        });

        // 3. Built-in Excel-style Block Selection + Copy/Paste for tables that don't have it yet
        let localSelection = null;
        let localDragging = false;
        let localAnchor = null;

        function getTotalCols() {
            const firstRow = tbody.querySelector('tr');
            if (firstRow && firstRow.children.length > 1) {
                return firstRow.children.length - 1;
            }
            const cols = Array.from(thead.querySelectorAll('th.th-col'))
                .map(th => parseInt(th.dataset.col, 10))
                .filter(n => !isNaN(n));
            return cols.length ? (Math.max(...cols) + 1) : 0;
        }

        function clearLocalSelection() {
            localSelection = null;
            tbody.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right')
                .forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));
        }

        function setLocalSelection(startRow, startCol, endRow, endCol) {
            const rows = tbody.querySelectorAll('tr');
            const totalRows = rows.length;
            const totalCols = getTotalCols();
            if (!totalRows || !totalCols) return;

            const sRow = Math.max(0, Math.min(startRow, totalRows - 1));
            const eRow = Math.max(0, Math.min(endRow, totalRows - 1));
            const sCol = Math.max(0, Math.min(startCol, totalCols - 1));
            const eCol = Math.max(0, Math.min(endCol, totalCols - 1));

            localSelection = {
                startRow: sRow,
                startCol: sCol,
                endRow: eRow,
                endCol: eCol,
                minRow: Math.min(sRow, eRow),
                maxRow: Math.max(sRow, eRow),
                minCol: Math.min(sCol, eCol),
                maxCol: Math.max(sCol, eCol)
            };

            tbody.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right')
                .forEach(td => td.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));

            const isMulti = (localSelection.minRow !== localSelection.maxRow || localSelection.minCol !== localSelection.maxCol);
            if (!isMulti) return;

            for (let r = localSelection.minRow; r <= localSelection.maxRow; r++) {
                const tr = rows[r];
                if (!tr) continue;
                for (let c = localSelection.minCol; c <= localSelection.maxCol; c++) {
                    const td = tr.children[c + 1];
                    if (!td) continue;
                    td.classList.add('cell-selected');
                    if (r === localSelection.minRow) td.classList.add('cell-selected-top');
                    if (r === localSelection.maxRow) td.classList.add('cell-selected-bottom');
                    if (c === localSelection.minCol) td.classList.add('cell-selected-left');
                    if (c === localSelection.maxCol) td.classList.add('cell-selected-right');
                }
            }
        }

        function getCellCoords(el) {
            const td = el?.closest('td');
            const tr = td?.closest('tr');
            if (!td || !tr || tr.parentElement !== tbody) return null;
            const row = Array.from(tbody.children).indexOf(tr);
            const col = td.cellIndex - 1;
            if (row < 0) return null;
            return { row, col, td, tr };
        }

        if (!hasExistingSelection) {
            // Header click/drag to block columns
            thead.querySelectorAll('th.th-col').forEach(th => {
                th.addEventListener('mousedown', function (e) {
                    if (e.which !== 1) return;
                    if (e.target.closest('.btn-pm-fill-down, .btn-pm-copy-col')) return;
                    const totalRows = tbody.children.length;
                    const totalCols = getTotalCols();
                    if (!totalRows || !totalCols) return;

                    const colAttr = this.dataset.col;
                    if (colAttr === 'all') {
                        localAnchor = { type: 'all', col: 0 };
                        setLocalSelection(0, 0, totalRows - 1, totalCols - 1);
                    } else {
                        const col = parseInt(colAttr, 10);
                        if (!isNaN(col)) {
                            localAnchor = { type: 'col', col };
                            localDragging = true;
                            setLocalSelection(0, col, totalRows - 1, col);
                        }
                    }
                });

                th.addEventListener('mouseenter', function () {
                    if (!localDragging || !localAnchor || localAnchor.type !== 'col') return;
                    const totalRows = tbody.children.length;
                    const col = parseInt(this.dataset.col, 10);
                    if (!isNaN(col)) {
                        setLocalSelection(0, localAnchor.col, totalRows - 1, col);
                    }
                });
            });

            // Body cell / sample-number click & drag
            tbody.addEventListener('mousedown', function (e) {
                if (e.which !== 1) return;
                const coords = getCellCoords(e.target);
                if (!coords) return;
                const totalCols = getTotalCols();

                if (coords.col === -1) {
                    coords.td.classList.add('pm-sample-no');
                    localAnchor = { type: 'row', row: coords.row };
                    localDragging = true;
                    setLocalSelection(coords.row, 0, coords.row, totalCols - 1);
                    return;
                }

                // Keep active multi-cell selection when clicking an input or radio inside the block
                if (e.target.closest('.option-radio, input, select')) {
                    if (
                        localSelection &&
                        (localSelection.minRow !== localSelection.maxRow || localSelection.minCol !== localSelection.maxCol) &&
                        coords.row >= localSelection.minRow && coords.row <= localSelection.maxRow &&
                        coords.col >= localSelection.minCol && coords.col <= localSelection.maxCol
                    ) {
                        return;
                    }
                }

                if (e.shiftKey && localAnchor && localAnchor.type === 'cell') {
                    e.preventDefault();
                    setLocalSelection(localAnchor.row, localAnchor.col, coords.row, coords.col);
                } else {
                    localAnchor = { type: 'cell', row: coords.row, col: coords.col };
                    localDragging = true;
                    setLocalSelection(coords.row, coords.col, coords.row, coords.col);
                }
            });

            tbody.addEventListener('mouseenter', function (e) {
                if (!localDragging || !localAnchor) return;
                const coords = getCellCoords(e.target);
                if (!coords || coords.col < 0) return;

                if (localAnchor.type === 'col') {
                    setLocalSelection(0, localAnchor.col, tbody.children.length - 1, coords.col);
                } else if (localAnchor.type === 'row') {
                    setLocalSelection(localAnchor.row, 0, coords.row, getTotalCols() - 1);
                } else if (localAnchor.type === 'cell') {
                    setLocalSelection(localAnchor.row, localAnchor.col, coords.row, coords.col);
                }
            }, true);

            document.addEventListener('mouseup', function () {
                localDragging = false;
            });

            document.addEventListener('mousedown', function (e) {
                if (e.target.closest('.inspection-table, .thickness-table, .swal2-container')) return;
                clearLocalSelection();
            });

            // Keyboard shortcuts (Ctrl+A, Delete/Backspace, Esc, Shift+Arrows)
            document.addEventListener('keydown', function (e) {
                const insideThisTable = e.target.closest && e.target.closest('table') === table;
                if (!insideThisTable && !localSelection) return;

                const totalRows = tbody.children.length;
                const totalCols = getTotalCols();
                if (!totalRows || !totalCols) return;

                if ((e.ctrlKey || e.metaKey) && (e.key === 'a' || e.key === 'A') && insideThisTable) {
                    e.preventDefault();
                    localAnchor = { type: 'cell', row: 0, col: 0 };
                    setLocalSelection(0, 0, totalRows - 1, totalCols - 1);
                    return;
                }

                if (e.key === 'Escape' && localSelection) {
                    clearLocalSelection();
                    return;
                }

                if (
                    !PM_LOCKED &&
                    (e.key === 'Delete' || e.key === 'Backspace') &&
                    localSelection &&
                    (localSelection.minRow !== localSelection.maxRow || localSelection.minCol !== localSelection.maxCol)
                ) {
                    if (e.target.tagName !== 'INPUT' || (e.target.selectionStart === 0 && e.target.selectionEnd === e.target.value.length)) {
                        e.preventDefault();
                        const rows = tbody.querySelectorAll('tr');
                        isBroadcasting = true;
                        try {
                            for (let r = localSelection.minRow; r <= localSelection.maxRow; r++) {
                                for (let c = localSelection.minCol; c <= localSelection.maxCol; c++) {
                                    setCellValue(rows[r]?.children[c + 1], '', { allowClear: true });
                                }
                            }
                        } finally {
                            isBroadcasting = false;
                        }
                        return;
                    }
                }

                if (e.shiftKey && ['ArrowDown', 'ArrowUp', 'ArrowLeft', 'ArrowRight'].includes(e.key)) {
                    e.preventDefault();
                    const coords = getCellCoords(e.target) || (localSelection ? { row: localSelection.startRow, col: localSelection.startCol } : { row: 0, col: 0 });
                    if (!localAnchor || localAnchor.type !== 'cell') {
                        localAnchor = { type: 'cell', row: coords.row, col: Math.max(0, coords.col) };
                    }
                    let endRow = localSelection ? localSelection.endRow : coords.row;
                    let endCol = localSelection ? localSelection.endCol : Math.max(0, coords.col);
                    if (e.key === 'ArrowDown') endRow = Math.min(totalRows - 1, endRow + 1);
                    if (e.key === 'ArrowUp') endRow = Math.max(0, endRow - 1);
                    if (e.key === 'ArrowRight') endCol = Math.min(totalCols - 1, endCol + 1);
                    if (e.key === 'ArrowLeft') endCol = Math.max(0, endCol - 1);
                    setLocalSelection(localAnchor.row, localAnchor.col, endRow, endCol);
                }
            });

            // Paste (Ctrl+V) for tables without existing paste handler
            window.addEventListener('paste', function (e) {
                if (PM_LOCKED) return;
                if (e.target && e.target.closest && e.target.closest('.modal')) return;
                const insideThisTable = e.target && e.target.closest && e.target.closest('table') === table;
                if (!insideThisTable && !localSelection) return;

                const clipboardData = (e.clipboardData || window.clipboardData);
                if (!clipboardData) return;
                const text = clipboardData.getData('text/plain') || clipboardData.getData('text') || '';
                if (!text || !text.trim()) return;

                const lines = text.split(/\r?\n/).filter(l => l.trim().length > 0);
                if (!lines.length) return;

                const rawRows = lines.map(line => {
                    if (line.includes('\t')) return line.split('\t').map(c => c.replace(/^["']|["']$/g, '').trim());
                    if (line.includes(';')) return line.split(';').map(c => c.replace(/^["']|["']$/g, '').trim());
                    return [line.trim()];
                });

                const rows = tbody.querySelectorAll('tr');
                const totalCols = getTotalCols();
                let applied = 0;

                e.preventDefault();
                e.stopPropagation();

                isBroadcasting = true;
                try {
                    const hasMulti = localSelection && (localSelection.minRow !== localSelection.maxRow || localSelection.minCol !== localSelection.maxCol);
                    if (hasMulti && rawRows.length === 1 && rawRows[0].length === 1) {
                        const singleVal = rawRows[0][0];
                        for (let r = localSelection.minRow; r <= localSelection.maxRow; r++) {
                            for (let c = localSelection.minCol; c <= localSelection.maxCol; c++) {
                                if (setCellValue(rows[r]?.children[c + 1], singleVal)) applied++;
                            }
                        }
                    } else {
                        const activeCoords = getCellCoords(document.activeElement);
                        const startRow = localSelection ? localSelection.minRow : (activeCoords ? activeCoords.row : 0);
                        const startCol = localSelection ? localSelection.minCol : (activeCoords && activeCoords.col >= 0 ? activeCoords.col : 0);

                        rawRows.forEach((rowVals, rOff) => {
                            const r = startRow + rOff;
                            if (r >= rows.length) return;
                            rowVals.forEach((cellVal, cOff) => {
                                const c = startCol + cOff;
                                if (c >= totalCols) return;
                                if (setCellValue(rows[r]?.children[c + 1], cellVal)) applied++;
                            });
                        });
                    }
                } finally {
                    isBroadcasting = false;
                }
            }, true);
        }

        // 3b. UNIVERSAL SAP COPY (Ctrl+C) FOR ALL PM TABLES (works both unlocked & Final/Locked, per-column or multi-column!)
        window.addEventListener('copy', function (e) {
            const selectedTds = Array.from(tbody.querySelectorAll('td.cell-selected'));
            if (selectedTds.length <= 1) return;

            // Group selected tds by row index in DOM order
            const rows = Array.from(tbody.querySelectorAll('tr'));
            const byRow = new Map();
            selectedTds.forEach(td => {
                const tr = td.closest('tr');
                const rIdx = rows.indexOf(tr);
                if (rIdx < 0) return;
                if (!byRow.has(rIdx)) byRow.set(rIdx, []);
                byRow.get(rIdx).push(td);
            });

            const sortedRowIdxs = Array.from(byRow.keys()).sort((a, b) => a - b);
            const lines = sortedRowIdxs.map(rIdx => {
                const tds = byRow.get(rIdx).sort((a, b) => a.cellIndex - b.cellIndex);
                return tds.map(td => formatSapValue(getCellValue(td))).join('\t');
            });

            const copyString = lines.join('\r\n');
            const clipboardData = e.clipboardData || window.clipboardData;
            if (clipboardData) {
                e.preventDefault();
                e.stopPropagation();
                clipboardData.setData('text/plain', copyString);
                selectedTds.forEach(flashCell);
            }
        }, true);

        // 4. UNIVERSAL LIVE BROADCAST AUTO-FILL (ALL 5 PM VIEWS!)
        //    When typing into an input OR clicking a radio/select inside a blocked column/range (.cell-selected),
        //    automatically fill ALL other blocked cells in the same column!
        function broadcastFromCell(td, val, isRadioOrSelect) {
            if (isBroadcasting || PM_LOCKED || !td) return;
            if (!td.classList.contains('cell-selected')) return;

            const colCellIndex = td.cellIndex;
            const selectedInCol = Array.from(tbody.querySelectorAll('td.cell-selected'))
                .filter(cell => cell.cellIndex === colCellIndex);

            if (selectedInCol.length <= 1) return;

            isBroadcasting = true;
            try {
                selectedInCol.forEach(targetTd => {
                    if (targetTd === td) return;
                    setCellValue(targetTd, val, { allowClear: !isRadioOrSelect });
                });
            } finally {
                isBroadcasting = false;
            }

            if (isRadioOrSelect && val) {
                // Lepas blok otomatis setelah broadcast radio/dropdown agar user bisa langsung mengganti 1 baris tertentu (mis. NOK/NG) tanpa ikut mengubah semua baris lagi
                tbody.querySelectorAll('.cell-selected, .cell-selected-top, .cell-selected-bottom, .cell-selected-left, .cell-selected-right')
                    .forEach(cell => cell.classList.remove('cell-selected', 'cell-selected-top', 'cell-selected-bottom', 'cell-selected-left', 'cell-selected-right'));
                localSelection = null;
            }
        }

        tbody.addEventListener('input', function (e) {
            if (isBroadcasting || PM_LOCKED) return;
            const input = e.target;
            if (!input || input.tagName !== 'INPUT' || input.type === 'radio' || input.type === 'checkbox') return;
            const td = input.closest('td');
            broadcastFromCell(td, input.value, false);
        });

        tbody.addEventListener('change', function (e) {
            if (isBroadcasting || PM_LOCKED) return;
            const el = e.target;
            if (!el) return;
            if (el.tagName === 'INPUT' && el.type === 'radio' && el.checked) {
                const td = el.closest('td');
                broadcastFromCell(td, el.value, true);
            } else if (el.tagName === 'SELECT') {
                const td = el.closest('td');
                broadcastFromCell(td, el.value, true);
            }
        });

        // 5. UNIVERSAL Ctrl+D FILL DOWN (ALL 5 PM VIEWS!)
        document.addEventListener('keydown', function (e) {
            if (PM_LOCKED) return;
            if (!((e.ctrlKey || e.metaKey) && (e.key === 'd' || e.key === 'D'))) return;

            const selectedTds = Array.from(tbody.querySelectorAll('td.cell-selected'));
            if (selectedTds.length <= 1) return;

            e.preventDefault();
            e.stopPropagation();

            // Group selected tds by column cellIndex
            const byCol = new Map();
            selectedTds.forEach(td => {
                const ci = td.cellIndex;
                if (!byCol.has(ci)) byCol.set(ci, []);
                byCol.get(ci).push(td);
            });

            let filled = 0;
            isBroadcasting = true;
            try {
                byCol.forEach(cells => {
                    if (cells.length <= 1) return;
                    const sourceVal = getCellValue(cells[0]);
                    if (!sourceVal) return;
                    for (let i = 1; i < cells.length; i++) {
                        if (setCellValue(cells[i], sourceVal)) filled++;
                    }
                });
            } finally {
                isBroadcasting = false;
            }
        });

        // 6. Focus first input in blocked column when clicking a column header (without selecting single-cell text so Ctrl+C copies the full blocked column!)
        thead.addEventListener('click', function (e) {
            if (PM_LOCKED) return;
            if (e.target.closest('.btn-pm-fill-down, .btn-pm-copy-col')) return;
            const th = e.target.closest('th.th-col');
            if (!th) return;
            const colAttr = th.dataset.col;
            if (!colAttr || !/^\d+$/.test(colAttr)) return;
            const colIdx = parseInt(colAttr, 10);
            const firstTd = tbody.querySelector('tr')?.children[colIdx + 1];
            const firstInput = firstTd?.querySelector('input:not([type="hidden"]):not([type="radio"]):not([type="checkbox"])');
            if (firstInput && !firstInput.disabled && !firstInput.readOnly) {
                firstInput.focus();
            }
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('table.inspection-table, table.thickness-table').forEach(enhancePmTable);
    });
})();
</script>
