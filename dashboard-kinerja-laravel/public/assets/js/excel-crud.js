/**
 * Import & Export File Excel (.xlsx / .xls / .csv) untuk halaman Kelola Data CRUD Laravel.
 */
(function () {
    'use strict';

    const MONTH_KEYS = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'ags', 'sep', 'okt', 'nov', 'des'];
    let parsedImportPayload = null;
    let selectedExcelFile = null;

    function escapeHtml(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function normalizeKey(str) {
        return String(str ?? '').toLowerCase().trim().replace(/[\s\-]+/g, '_');
    }

    function normalizeRowKeys(row) {
        const out = {};
        Object.keys(row || {}).forEach((k) => {
            out[normalizeKey(k)] = row[k];
        });
        return out;
    }

    function pickField(row, candidates, fallback = '') {
        for (const key of candidates) {
            if (row[key] !== undefined && row[key] !== null && String(row[key]).trim() !== '') {
                return row[key];
            }
        }
        return fallback;
    }

    function showExcelAlert(type, message) {
        const box = document.getElementById('excelStatusAlert');
        if (!box) return;
        box.className = `alert alert-${type} py-2 px-3 small mb-3 d-flex align-items-center justify-content-between gap-2`;
        box.innerHTML = `<span>${escapeHtml(message)}</span>`;
        box.classList.remove('d-none');
    }

    function getContextParams() {
        const selSatker = document.getElementById('crudSatkerSelect');
        const selOpt = selSatker?.options?.[selSatker.selectedIndex];
        return {
            satkerId: Number(selSatker?.value || 1),
            kodeSatker: selOpt?.getAttribute('data-kode') || '',
            tahun: Number(document.getElementById('crudTahunInput')?.value || 2021),
            bulan: document.getElementById('crudBulanSelect')?.value || 'Desember',
        };
    }

    function mapSheetNameToSection(sheetName) {
        const n = normalizeKey(sheetName);
        if (n.includes('identitas') || n === 'satker') return 'satker';
        if (n.includes('smart')) return 'smart';
        if (n.includes('ikpa')) return 'ikpa';
        if (n.includes('pagu')) return 'pagu_realisasi_tahunan';
        if (n.includes('penyerapan')) return 'penyerapan_bulanan';
        if (n.includes('volume') || n === 'ro') return 'volume_ro';
        if (n.includes('komposisi') || n.includes('akun')) return 'komposisi_akun';
        if (n.includes('partisipasi')) return 'partisipasi_satker';
        return null;
    }

    function parseSectionRows(sectionKey, rawRows) {
        const rows = rawRows.map(normalizeRowKeys);
        if (rows.length === 0) return null;

        switch (sectionKey) {
            case 'satker': {
                const r = rows[0];
                return {
                    kode_satker: pickField(r, ['kode_satker', 'kode_satuan_kerja', 'kode']),
                    nama_satker: pickField(r, ['nama_satker', 'satuan_kerja', 'nama_satuan_kerja']),
                    kementerian: pickField(r, ['kementerian', 'lembaga', 'pemerintah_daerah'], 'PEMERINTAH KABUPATEN JOMBANG'),
                    tahun_aktif: pickField(r, ['tahun_aktif', 'tahun'], getContextParams().tahun),
                };
            }
            case 'smart': {
                const first = rows[0];
                return {
                    skor_total: pickField(first, ['skor_total', 'nilai_smart', 'skor'], 0),
                    predikat: pickField(first, ['predikat', 'kategori'], 'Baik'),
                    indikator: rows.map((r) => ({
                        nama_indikator: pickField(r, ['nama_indikator', 'indikator', 'nama']),
                        nilai: pickField(r, ['nilai', 'skor', 'persentase'], 0),
                        warna: pickField(r, ['warna', 'color'], ''),
                    })).filter((i) => String(i.nama_indikator).trim() !== ''),
                };
            }
            case 'ikpa': {
                const first = rows[0];
                return {
                    bulan: pickField(first, ['bulan', 'periode'], getContextParams().bulan),
                    skor_total: pickField(first, ['skor_total', 'nilai_ikpa', 'skor'], 0),
                    indikator: rows.map((r) => ({
                        nama_indikator: pickField(r, ['nama_indikator', 'indikator', 'nama']),
                        nilai: pickField(r, ['nilai', 'skor', 'persentase'], 0),
                    })).filter((i) => String(i.nama_indikator).trim() !== ''),
                };
            }
            case 'pagu_realisasi_tahunan':
                return rows.map((r) => ({
                    tahun: pickField(r, ['tahun', 'tahun_anggaran']),
                    pagu_miliar: pickField(r, ['pagu_miliar', 'pagu_anggaran', 'pagu'], 0),
                    realisasi_miliar: pickField(r, ['realisasi_miliar', 'realisasi_anggaran', 'realisasi'], 0),
                })).filter((i) => i.tahun !== '');
            case 'penyerapan_bulanan':
                return rows.map((r, i) => ({
                    bulan_ke: pickField(r, ['bulan_ke', 'no', 'urutan'], i + 1),
                    nama_bulan: pickField(r, ['nama_bulan', 'bulan']),
                    rencana_awal_triliun: pickField(r, ['rencana_awal_triliun', 'rencana_awal', 'awal'], 0),
                    realisasi_triliun: pickField(r, ['realisasi_triliun', 'realisasi'], 0),
                    rencana_revisi_triliun: pickField(r, ['rencana_revisi_triliun', 'rencana_revisi', 'revisi'], 0),
                })).filter((i) => String(i.nama_bulan).trim() !== '');
            case 'volume_ro': {
                const r = rows[0];
                return {
                    persentase: pickField(r, ['persentase', 'volume_ro', 'nilai'], 0),
                    keterangan: pickField(r, ['keterangan', 'label'], 'Realisasi Volume RO / Target Volume RO'),
                };
            }
            case 'komposisi_akun':
                return rows.map((r) => ({
                    kode_akun: pickField(r, ['kode_akun', 'kode']),
                    nama_akun: pickField(r, ['nama_akun', 'akun_2_digit', 'akun']),
                    alokasi: pickField(r, ['alokasi', 'alokasi_anggaran'], 0),
                    realisasi: pickField(r, ['realisasi', 'realisasi_anggaran'], 0),
                    warna: pickField(r, ['warna', 'color'], ''),
                })).filter((i) => String(i.nama_akun).trim() !== '' || String(i.kode_akun).trim() !== '');
            case 'partisipasi_satker':
                return rows.map((r) => {
                    const out = {
                        kode_satker: pickField(r, ['kode_satker', 'kode_satuan_kerja', 'kode']),
                        nama_satker: pickField(r, ['nama_satker', 'satuan_kerja', 'nama']),
                    };
                    MONTH_KEYS.forEach((m) => {
                        out[m] = pickField(r, [m], 0);
                    });
                    return out;
                }).filter((i) => String(i.kode_satker).trim() !== '');
            default:
                return null;
        }
    }

    function renderPreview(sheetsData) {
        const tabsEl = document.getElementById('excelPreviewTabs');
        const contentEl = document.getElementById('excelPreviewTabContent');
        if (!tabsEl || !contentEl) return;

        tabsEl.innerHTML = '';
        contentEl.innerHTML = '';

        sheetsData.forEach((sheet, idx) => {
            const tabId = `xls-prev-${idx}`;
            const activeCls = idx === 0 ? 'active' : '';
            const showCls = idx === 0 ? 'show active' : '';
            tabsEl.insertAdjacentHTML('beforeend', `
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-2 small ${activeCls}" data-bs-toggle="pill" data-bs-target="#${tabId}" type="button">
                        ${escapeHtml(sheet.sheetName)} (${sheet.rows.length})
                    </button>
                </li>
            `);

            const cols = sheet.rows.length > 0 ? Object.keys(sheet.rows[0]) : [];
            const thHtml = cols.map((c) => `<th>${escapeHtml(c)}</th>`).join('');
            const tbHtml = sheet.rows.slice(0, 50).map((r) =>
                `<tr>${cols.map((c) => `<td>${escapeHtml(r[c])}</td>`).join('')}</tr>`
            ).join('');

            contentEl.insertAdjacentHTML('beforeend', `
                <div class="tab-pane fade ${showCls}" id="${tabId}" role="tabpanel">
                    <div class="table-responsive" style="max-height: 220px;">
                        <table class="table table-sm table-bordered table-striped mb-0 small">
                            <thead class="table-light"><tr>${thHtml}</tr></thead>
                            <tbody>${tbHtml || '<tr><td class="text-muted">Sheet kosong</td></tr>'}</tbody>
                        </table>
                    </div>
                </div>
            `);
        });
    }

    function handleWorkbookUpload(file) {
        const previewBox = document.getElementById('excelPreviewBox');
        const previewList = document.getElementById('excelPreviewList');
        const btnImport = document.getElementById('btnImportExcel');

        if (!file || typeof XLSX === 'undefined') {
            parsedImportPayload = null;
            if (btnImport) btnImport.disabled = true;
            if (previewBox) previewBox.classList.add('d-none');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (evt) {
            try {
                const wb = XLSX.read(new Uint8Array(evt.target.result), { type: 'array' });
                const targetMode = document.getElementById('singleSheetTarget')?.value || 'auto';
                const payload = {};
                const summaryLines = [];
                const previewSheets = [];

                if (targetMode !== 'auto') {
                    const sheetName = wb.SheetNames[0];
                    const rawRows = XLSX.utils.sheet_to_json(wb.Sheets[sheetName], { defval: '' });
                    const parsed = parseSectionRows(targetMode, rawRows);
                    if (parsed) {
                        payload[targetMode] = parsed;
                        summaryLines.push(`<strong>${escapeHtml(sheetName)}</strong> &rarr; <code>${targetMode}</code> (${rawRows.length} baris)`);
                        previewSheets.push({ sheetName, rows: rawRows });
                    }
                } else {
                    wb.SheetNames.forEach((sheetName) => {
                        const sec = mapSheetNameToSection(sheetName);
                        if (!sec) return;
                        const rawRows = XLSX.utils.sheet_to_json(wb.Sheets[sheetName], { defval: '' });
                        const parsed = parseSectionRows(sec, rawRows);
                        if (parsed) {
                            payload[sec] = parsed;
                            summaryLines.push(`<strong>${escapeHtml(sheetName)}</strong> &rarr; <code>${sec}</code> (${rawRows.length} baris)`);
                            previewSheets.push({ sheetName, rows: rawRows });
                        }
                    });
                }

                if (summaryLines.length === 0) {
                    throw new Error('Nama sheet tidak dikenali. Gunakan "Download / Export Excel" sebagai template atau pilih Target Bagian manual.');
                }

                parsedImportPayload = payload;
                if (previewList) previewList.innerHTML = summaryLines.map((l) => `<li>${l}</li>`).join('');
                renderPreview(previewSheets);
                if (previewBox) previewBox.classList.remove('d-none');
                if (btnImport) btnImport.disabled = false;
            } catch (err) {
                parsedImportPayload = null;
                if (btnImport) btnImport.disabled = true;
                if (previewBox) previewBox.classList.add('d-none');
                showExcelAlert('danger', `Gagal membaca file Excel: ${err.message}`);
            }
        };
        reader.readAsArrayBuffer(file);
    }

    async function exportTemplateExcel() {
        if (typeof XLSX === 'undefined') {
            showExcelAlert('warning', 'Library Excel belum siap. Silakan muat ulang halaman.');
            return;
        }
        try {
            const ctx = getContextParams();
            const baseApiUrl = document.querySelector('meta[name="api-dashboard-url"]')?.getAttribute('content') || 'api/dashboard';
            const qs = new URLSearchParams({
                kode_satker: ctx.kodeSatker,
                tahun: String(ctx.tahun),
                bulan: ctx.bulan,
            });
            const res = await fetch(`${baseApiUrl}?${qs.toString()}`, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal mengambil data template.');
            }

            const { meta, data } = json;
            const wb = XLSX.utils.book_new();

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet([{
                kode_satker: meta.satker.kode_satker,
                nama_satker: meta.satker.nama_satker,
                kementerian: meta.satker.kementerian,
                tahun_aktif: meta.satker.tahun_aktif,
            }]), 'Identitas_Satker');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.smart.indikator || []).map((r, i) => ({
                    skor_total: i === 0 ? data.smart.skor_total : '',
                    predikat: i === 0 ? data.smart.predikat : '',
                    nama_indikator: r.nama_indikator,
                    nilai: r.nilai,
                    warna: r.warna,
                }))
            ), 'Nilai_SMART');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.ikpa.indikator || []).map((r, i) => ({
                    bulan: i === 0 ? data.ikpa.bulan : '',
                    skor_total: i === 0 ? data.ikpa.skor_total : '',
                    nama_indikator: r.nama_indikator,
                    nilai: r.nilai,
                }))
            ), 'Nilai_IKPA');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.pagu_realisasi_tahunan || []).map((r) => ({
                    tahun: r.tahun,
                    pagu_miliar: r.pagu_miliar,
                    realisasi_miliar: r.realisasi_miliar,
                }))
            ), 'Pagu_Realisasi_Tahunan');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.penyerapan_bulanan || []).map((r) => ({
                    bulan_ke: r.bulan_ke,
                    nama_bulan: r.nama_bulan,
                    rencana_awal_triliun: r.rencana_awal_triliun,
                    realisasi_triliun: r.realisasi_triliun,
                    rencana_revisi_triliun: r.rencana_revisi_triliun,
                }))
            ), 'Penyerapan_Bulanan');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet([{
                persentase: data.volume_ro?.persentase ?? 0,
                keterangan: data.volume_ro?.keterangan ?? '',
            }]), 'Volume_RO');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.komposisi_akun || []).map((r) => ({
                    kode_akun: r.kode_akun,
                    nama_akun: r.nama_akun,
                    alokasi: r.alokasi,
                    realisasi: r.realisasi,
                    warna: r.warna,
                }))
            ), 'Komposisi_Akun');

            XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
                (data.partisipasi_satker || []).map((r) => ({
                    kode_satker: r.kode_satker,
                    nama_satker: r.nama_satker,
                    jan: r.jan, feb: r.feb, mar: r.mar, apr: r.apr,
                    mei: r.mei, jun: r.jun, jul: r.jul, ags: r.ags,
                    sep: r.sep, okt: r.okt, nov: r.nov, des: r.des,
                }))
            ), 'Partisipasi_Satker');

            XLSX.writeFile(wb, 'Template_Dashboard_Kinerja.xlsx');
        } catch (err) {
            showExcelAlert('danger', `Gagal mengekspor Excel: ${err.message}`);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const btnDl = document.getElementById('btnDownloadTemplate');
        const dropzone = document.getElementById('excelDropzone');
        const fileInput = document.getElementById('excelFileInput');
        const fileLabel = document.getElementById('excelFileLabel');
        const targetSel = document.getElementById('singleSheetTarget');
        const btnImport = document.getElementById('btnImportExcel');

        if (btnDl) btnDl.addEventListener('click', exportTemplateExcel);

        function onSelectFile(file) {
            if (!file) return;
            selectedExcelFile = file;
            if (fileLabel) {
                fileLabel.innerHTML = `<span class="badge bg-success"><i class="bi bi-file-earmark-check me-1"></i>${escapeHtml(file.name)}</span> (${Math.max(1, Math.round(file.size / 1024))} KB)`;
            }
            handleWorkbookUpload(file);
        }

        if (dropzone && fileInput) {
            dropzone.addEventListener('click', () => fileInput.click());
            dropzone.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    fileInput.click();
                }
            });
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('is-dragover');
            });
            dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('is-dragover');
                const dropped = e.dataTransfer?.files?.[0];
                if (dropped) onSelectFile(dropped);
            });
            fileInput.addEventListener('change', (e) => onSelectFile(e.target.files?.[0]));
        }

        if (targetSel) {
            targetSel.addEventListener('change', () => {
                if (selectedExcelFile) handleWorkbookUpload(selectedExcelFile);
            });
        }

        if (btnImport) {
            btnImport.addEventListener('click', async () => {
                if (!parsedImportPayload) return;
                btnImport.disabled = true;
                try {
                    const ctx = getContextParams();
                    const importUrl = btnImport.getAttribute('data-import-url') || '';
                    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                    const res = await fetch(importUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            Accept: 'application/json',
                            'X-CSRF-TOKEN': csrf,
                        },
                        body: JSON.stringify({
                            satker_id: ctx.satkerId,
                            tahun: ctx.tahun,
                            bulan: ctx.bulan,
                            data: parsedImportPayload,
                        }),
                    });
                    const json = await res.json();
                    if (!res.ok || json.status !== 'success') {
                        throw new Error(json.message || 'Gagal mengimpor data ke database.');
                    }
                    try {
                        sessionStorage.setItem('smart_filter_state', JSON.stringify({
                            kode_satker: ctx.kodeSatker,
                            tahun: ctx.tahun,
                            bulan: ctx.bulan,
                        }));
                    } catch (_e) {}
                    showExcelAlert('success', `${json.message} Memuat ulang halaman...`);
                    setTimeout(() => window.location.reload(), 900);
                } catch (err) {
                    showExcelAlert('danger', `Gagal mengimpor Excel: ${err.message}`);
                    btnImport.disabled = false;
                }
            });
        }
    });
})();
