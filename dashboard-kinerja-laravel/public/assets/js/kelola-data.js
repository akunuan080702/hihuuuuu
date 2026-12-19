/**
 * Kelola Data & Import Excel (.xlsx / .xls / .csv)
 */
(function () {
    'use strict';

    const MONTH_KEYS = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'ags', 'sep', 'okt', 'nov', 'des'];
    let currentState = null;
    let parsedImportPayload = null;

    function escapeAttr(val) {
        return String(val ?? '')
            .replace(/&/g, '&amp;')
            .replace(/"/g, '&quot;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');
    }

    function showStatus(type, message) {
        const el = document.getElementById('statusAlert');
        el.className = `alert alert-${type} d-flex align-items-center justify-content-between flex-wrap gap-2`;
        el.innerHTML = '';

        const textSpan = document.createElement('span');
        textSpan.textContent = message;
        el.appendChild(textSpan);

        if (type === 'success') {
            const link = document.createElement('a');
            link.href = 'index.php';
            link.className = 'btn btn-sm btn-success';
            link.innerHTML = '<i class="bi bi-bar-chart-fill me-1"></i>Lihat Hasil di Dashboard';
            el.appendChild(link);
        }

        el.classList.remove('d-none');
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function normalizeKey(str) {
        return String(str ?? '')
            .toLowerCase()
            .trim()
            .replace(/[\s\-]+/g, '_');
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

    function getCsrfToken() {
        return document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    }

    async function postSave(body) {
        const res = await fetch('api/save_data.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
                'X-CSRF-Token': getCsrfToken()
            },
            body: JSON.stringify(body)
        });
        const json = await res.json();
        if (!res.ok || json.status !== 'success') {
            throw new Error(json.message || 'Gagal menyimpan data.');
        }
        return json;
    }

    // ---------- Form Row Builders ----------
    function addSmartRow(item = {}) {
        const tbody = document.querySelector('#editTableSmart tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm js-nama" value="${escapeAttr(item.nama_indikator)}"></td>
            <td><input type="number" step="0.01" class="form-control form-control-sm js-nilai" value="${escapeAttr(item.nilai ?? 0)}"></td>
            <td><input type="color" class="form-control form-control-color form-control-sm w-100 js-warna" value="${escapeAttr(item.warna || '#7cb5ec')}"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger js-del-row" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function addIkpaRow(item = {}) {
        const tbody = document.querySelector('#editTableIkpa tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm js-nama" value="${escapeAttr(item.nama_indikator)}"></td>
            <td><input type="number" step="0.01" class="form-control form-control-sm js-nilai" value="${escapeAttr(item.nilai ?? 0)}"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger js-del-row" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function addPaguRow(item = {}) {
        const tbody = document.querySelector('#editTablePagu tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="number" class="form-control form-control-sm js-tahun" value="${escapeAttr(item.tahun ?? '')}"></td>
            <td><input type="number" step="0.001" class="form-control form-control-sm js-pagu" value="${escapeAttr(item.pagu_miliar ?? 0)}"></td>
            <td><input type="number" step="0.001" class="form-control form-control-sm js-realisasi" value="${escapeAttr(item.realisasi_miliar ?? 0)}"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger js-del-row" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function addPenyerapanRow(item = {}, idx = 1) {
        const tbody = document.querySelector('#editTablePenyerapan tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td class="text-center js-bulan-ke">${escapeAttr(item.bulan_ke ?? idx)}</td>
            <td><input type="text" class="form-control form-control-sm js-nama-bulan" value="${escapeAttr(item.nama_bulan ?? '')}"></td>
            <td><input type="number" step="0.00001" class="form-control form-control-sm js-awal" value="${escapeAttr(item.rencana_awal_triliun ?? 0)}"></td>
            <td><input type="number" step="0.00001" class="form-control form-control-sm js-real" value="${escapeAttr(item.realisasi_triliun ?? 0)}"></td>
            <td><input type="number" step="0.00001" class="form-control form-control-sm js-revisi" value="${escapeAttr(item.rencana_revisi_triliun ?? 0)}"></td>
        `;
        tbody.appendChild(tr);
    }

    function addKomposisiRow(item = {}) {
        const tbody = document.querySelector('#editTableKomposisi tbody');
        const tr = document.createElement('tr');
        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm js-kode" value="${escapeAttr(item.kode_akun ?? '')}"></td>
            <td><input type="text" class="form-control form-control-sm js-nama" value="${escapeAttr(item.nama_akun ?? '')}"></td>
            <td><input type="number" class="form-control form-control-sm js-alokasi" value="${escapeAttr(item.alokasi ?? 0)}"></td>
            <td><input type="number" class="form-control form-control-sm js-realisasi" value="${escapeAttr(item.realisasi ?? 0)}"></td>
            <td><input type="color" class="form-control form-control-color form-control-sm w-100 js-warna" value="${escapeAttr(item.warna || '#7cb5ec')}"></td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger js-del-row" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    function addPartisipasiRow(item = {}) {
        const tbody = document.querySelector('#editTablePartisipasi tbody');
        const tr = document.createElement('tr');
        const checks = MONTH_KEYS.map((m) => {
            const checked = Number(item[m] ?? 1) === 1 ? 'checked' : '';
            return `<td class="text-center"><input type="checkbox" class="form-check-input js-month-${m}" ${checked}></td>`;
        }).join('');

        tr.innerHTML = `
            <td><input type="text" class="form-control form-control-sm js-kode" value="${escapeAttr(item.kode_satker ?? '')}"></td>
            <td><input type="text" class="form-control form-control-sm js-nama" value="${escapeAttr(item.nama_satker ?? '')}"></td>
            ${checks}
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-outline-danger js-del-row" title="Hapus">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;
        tbody.appendChild(tr);
    }

    // ---------- Populate Forms from API ----------
    function populateForms(json) {
        currentState = json;
        const { meta, data } = json;
        const satker = meta.satker;

        document.getElementById('inpKodeSatker').value = satker.kode_satker || '';
        document.getElementById('inpNamaSatker').value = satker.nama_satker || '';
        document.getElementById('inpKementerian').value = satker.kementerian || '';
        document.getElementById('inpTahunAktif').value = satker.tahun_aktif || 2021;

        document.getElementById('inpVolumeRoPct').value = data.volume_ro.persentase ?? 0;
        document.getElementById('inpVolumeRoKet').value = data.volume_ro.keterangan || '';

        document.getElementById('inpSmartTotal').value = data.smart.skor_total ?? 0;
        document.getElementById('inpSmartPredikat').value = data.smart.predikat || '';
        document.querySelector('#editTableSmart tbody').innerHTML = '';
        data.smart.indikator.forEach(addSmartRow);

        document.getElementById('inpIkpaBulan').value = data.ikpa.bulan || 'Desember';
        document.getElementById('inpIkpaTotal').value = data.ikpa.skor_total ?? 0;
        document.querySelector('#editTableIkpa tbody').innerHTML = '';
        data.ikpa.indikator.forEach(addIkpaRow);

        document.querySelector('#editTablePagu tbody').innerHTML = '';
        data.pagu_realisasi_tahunan.forEach(addPaguRow);

        document.querySelector('#editTablePenyerapan tbody').innerHTML = '';
        data.penyerapan_bulanan.forEach((row, idx) => addPenyerapanRow(row, idx + 1));

        document.querySelector('#editTableKomposisi tbody').innerHTML = '';
        data.komposisi_akun.forEach(addKomposisiRow);

        document.querySelector('#editTablePartisipasi tbody').innerHTML = '';
        data.partisipasi_satker.forEach(addPartisipasiRow);
    }

    function populateSatkerSelector(meta) {
        const sel = document.getElementById('manageSatkerSelect');
        if (!sel || !Array.isArray(meta.available_satker)) return;

        sel.innerHTML = meta.available_satker.map((s) => {
            const selected = String(s.kode_satker) === String(meta.satker.kode_satker) ? 'selected' : '';
            return `<option value="${escapeAttr(s.kode_satker)}" ${selected}>${escapeAttr(s.kode_satker)} - ${escapeAttr(s.nama_satker)}</option>`;
        }).join('');

        const tahunEl = document.getElementById('manageTahunInput');
        if (tahunEl && meta.tahun) tahunEl.value = meta.tahun;

        const bulanEl = document.getElementById('manageBulanSelect');
        if (bulanEl && meta.bulan) bulanEl.value = meta.bulan;
    }

    async function loadCurrentData(kodeSatker = '', tahun = '', bulan = '') {
        try {
            const query = new URLSearchParams();
            if (kodeSatker) query.set('kode_satker', kodeSatker);
            if (tahun) query.set('tahun', String(tahun));
            if (bulan) query.set('bulan', bulan);
            const url = `api/dashboard.php${query.toString() ? `?${query.toString()}` : ''}`;

            const res = await fetch(url, { headers: { Accept: 'application/json' } });
            const json = await res.json();
            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat data.');
            }
            populateSatkerSelector(json.meta);
            populateForms(json);
        } catch (err) {
            showStatus('danger', `Gagal memuat data awal: ${err.message}`);
        }
    }

    // ---------- Export Multi-sheet Template Excel ----------
    function exportTemplateExcel() {
        if (!currentState || typeof XLSX === 'undefined') {
            showStatus('warning', 'Data atau library Excel belum siap. Silakan muat ulang halaman.');
            return;
        }

        const { meta, data } = currentState;
        const wb = XLSX.utils.book_new();

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet([{
            kode_satker: meta.satker.kode_satker,
            nama_satker: meta.satker.nama_satker,
            kementerian: meta.satker.kementerian,
            tahun_aktif: meta.satker.tahun_aktif
        }]), 'Identitas_Satker');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.smart.indikator.map((r, i) => ({
                skor_total: i === 0 ? data.smart.skor_total : '',
                predikat: i === 0 ? data.smart.predikat : '',
                nama_indikator: r.nama_indikator,
                nilai: r.nilai,
                warna: r.warna
            }))
        ), 'Nilai_SMART');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.ikpa.indikator.map((r, i) => ({
                bulan: i === 0 ? data.ikpa.bulan : '',
                skor_total: i === 0 ? data.ikpa.skor_total : '',
                nama_indikator: r.nama_indikator,
                nilai: r.nilai
            }))
        ), 'Nilai_IKPA');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.pagu_realisasi_tahunan.map((r) => ({
                tahun: r.tahun,
                pagu_miliar: r.pagu_miliar,
                realisasi_miliar: r.realisasi_miliar
            }))
        ), 'Pagu_Realisasi_Tahunan');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.penyerapan_bulanan.map((r) => ({
                bulan_ke: r.bulan_ke,
                nama_bulan: r.nama_bulan,
                rencana_awal_triliun: r.rencana_awal_triliun,
                realisasi_triliun: r.realisasi_triliun,
                rencana_revisi_triliun: r.rencana_revisi_triliun
            }))
        ), 'Penyerapan_Bulanan');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet([{
            persentase: data.volume_ro.persentase,
            keterangan: data.volume_ro.keterangan
        }]), 'Volume_RO');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.komposisi_akun.map((r) => ({
                kode_akun: r.kode_akun,
                nama_akun: r.nama_akun,
                alokasi: r.alokasi,
                realisasi: r.realisasi,
                warna: r.warna
            }))
        ), 'Komposisi_Akun');

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(
            data.partisipasi_satker.map((r) => ({
                kode_satker: r.kode_satker,
                nama_satker: r.nama_satker,
                jan: r.jan, feb: r.feb, mar: r.mar, apr: r.apr,
                mei: r.mei, jun: r.jun, jul: r.jul, ags: r.ags,
                sep: r.sep, okt: r.okt, nov: r.nov, des: r.des
            }))
        ), 'Partisipasi_Satker');

        XLSX.writeFile(wb, 'Template_Dashboard_Kinerja.xlsx');
    }

    // ---------- Sheet Parsers ----------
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
                    tahun_aktif: pickField(r, ['tahun_aktif', 'tahun'], 2021)
                };
            }
            case 'smart': {
                const first = rows[0];
                const fallbackSmart = currentState?.data?.smart || { skor_total: 0, predikat: 'Baik' };
                return {
                    skor_total: pickField(first, ['skor_total', 'nilai_smart', 'skor'], fallbackSmart.skor_total),
                    predikat: pickField(first, ['predikat', 'kategori'], fallbackSmart.predikat),
                    indikator: rows.map((r) => ({
                        nama_indikator: pickField(r, ['nama_indikator', 'indikator', 'nama']),
                        nilai: pickField(r, ['nilai', 'skor', 'persentase'], 0),
                        warna: pickField(r, ['warna', 'color'], '')
                    })).filter((item) => String(item.nama_indikator).trim() !== '')
                };
            }
            case 'ikpa': {
                const first = rows[0];
                const fallbackIkpa = currentState?.data?.ikpa || { bulan: 'Desember', skor_total: 0 };
                return {
                    bulan: pickField(first, ['bulan', 'periode'], fallbackIkpa.bulan),
                    skor_total: pickField(first, ['skor_total', 'nilai_ikpa', 'skor'], fallbackIkpa.skor_total),
                    indikator: rows.map((r) => ({
                        nama_indikator: pickField(r, ['nama_indikator', 'indikator', 'nama']),
                        nilai: pickField(r, ['nilai', 'skor', 'persentase'], 0)
                    })).filter((item) => String(item.nama_indikator).trim() !== '')
                };
            }
            case 'pagu_realisasi_tahunan':
                return rows.map((r) => ({
                    tahun: pickField(r, ['tahun', 'tahun_anggaran']),
                    pagu_miliar: pickField(r, ['pagu_miliar', 'pagu_anggaran', 'pagu'], 0),
                    realisasi_miliar: pickField(r, ['realisasi_miliar', 'realisasi_anggaran', 'realisasi'], 0)
                })).filter((item) => item.tahun !== '');
            case 'penyerapan_bulanan':
                return rows.map((r, i) => ({
                    bulan_ke: pickField(r, ['bulan_ke', 'no', 'urutan'], i + 1),
                    nama_bulan: pickField(r, ['nama_bulan', 'bulan']),
                    rencana_awal_triliun: pickField(r, ['rencana_awal_triliun', 'rencana_awal', 'awal'], 0),
                    realisasi_triliun: pickField(r, ['realisasi_triliun', 'realisasi'], 0),
                    rencana_revisi_triliun: pickField(r, ['rencana_revisi_triliun', 'rencana_revisi', 'revisi'], 0)
                })).filter((item) => String(item.nama_bulan).trim() !== '');
            case 'volume_ro': {
                const r = rows[0];
                return {
                    persentase: pickField(r, ['persentase', 'volume_ro', 'nilai'], 0),
                    keterangan: pickField(r, ['keterangan', 'label'], 'Realisasi Volume RO / Target Volume RO')
                };
            }
            case 'komposisi_akun':
                return rows.map((r) => ({
                    kode_akun: pickField(r, ['kode_akun', 'kode']),
                    nama_akun: pickField(r, ['nama_akun', 'akun_2_digit', 'akun']),
                    alokasi: pickField(r, ['alokasi', 'alokasi_anggaran'], 0),
                    realisasi: pickField(r, ['realisasi', 'realisasi_anggaran'], 0),
                    warna: pickField(r, ['warna', 'color'], '')
                })).filter((item) => String(item.nama_akun).trim() !== '' || String(item.kode_akun).trim() !== '');
            case 'partisipasi_satker':
                return rows.map((r) => {
                    const out = {
                        kode_satker: pickField(r, ['kode_satker', 'kode_satuan_kerja', 'kode']),
                        nama_satker: pickField(r, ['nama_satker', 'satuan_kerja', 'nama'])
                    };
                    MONTH_KEYS.forEach((m) => {
                        out[m] = pickField(r, [m], 0);
                    });
                    return out;
                }).filter((item) => String(item.kode_satker).trim() !== '');
            default:
                return null;
        }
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

    function renderExcelTablePreview(sheetsData) {
        const tabsEl = document.getElementById('excelPreviewTabs');
        const contentEl = document.getElementById('excelPreviewTabContent');
        if (!tabsEl || !contentEl) return;

        tabsEl.innerHTML = '';
        contentEl.innerHTML = '';

        sheetsData.forEach((sheet, idx) => {
            const tabId = `xls-prev-${idx}`;
            const activeClass = idx === 0 ? 'active' : '';
            const showClass = idx === 0 ? 'show active' : '';

            tabsEl.insertAdjacentHTML('beforeend', `
                <li class="nav-item" role="presentation">
                    <button class="nav-link py-1 px-2 small ${activeClass}" data-bs-toggle="pill"
                            data-bs-target="#${tabId}" type="button">
                        ${escapeAttr(sheet.sheetName)} (${sheet.rows.length})
                    </button>
                </li>
            `);

            const cols = sheet.rows.length > 0 ? Object.keys(sheet.rows[0]) : [];
            const headerHtml = cols.map((c) => `<th>${escapeAttr(c)}</th>`).join('');
            const bodyHtml = sheet.rows.map((r) => `
                <tr>${cols.map((c) => `<td>${escapeAttr(r[c])}</td>`).join('')}</tr>
            `).join('');

            contentEl.insertAdjacentHTML('beforeend', `
                <div class="tab-pane fade ${showClass}" id="${tabId}" role="tabpanel">
                    <div class="table-responsive" style="max-height: 240px;">
                        <table class="table table-sm table-bordered table-striped mb-0 small bg-white">
                            <thead class="table-light"><tr>${headerHtml}</tr></thead>
                            <tbody>${bodyHtml || '<tr><td class="text-muted">Sheet kosong</td></tr>'}</tbody>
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

        if (!file) {
            parsedImportPayload = null;
            btnImport.disabled = true;
            previewBox.classList.add('d-none');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (evt) {
            try {
                const wb = XLSX.read(new Uint8Array(evt.target.result), { type: 'array' });
                const targetMode = document.getElementById('singleSheetTarget').value;
                const payload = {};
                const summaryLines = [];
                const previewSheets = [];

                if (targetMode !== 'auto') {
                    const firstSheetName = wb.SheetNames[0];
                    const firstSheet = wb.Sheets[firstSheetName];
                    const rawRows = XLSX.utils.sheet_to_json(firstSheet, { defval: '' });
                    const parsed = parseSectionRows(targetMode, rawRows);
                    if (parsed) {
                        payload[targetMode] = parsed;
                        summaryLines.push(`<strong>${escapeAttr(firstSheetName)}</strong> &rarr; <code>${targetMode}</code> (${rawRows.length} baris)`);
                        previewSheets.push({ sheetName: firstSheetName, rows: rawRows });
                    }
                } else {
                    wb.SheetNames.forEach((sheetName) => {
                        const sec = mapSheetNameToSection(sheetName);
                        if (!sec) return;
                        const rawRows = XLSX.utils.sheet_to_json(wb.Sheets[sheetName], { defval: '' });
                        const parsed = parseSectionRows(sec, rawRows);
                        if (parsed) {
                            payload[sec] = parsed;
                            summaryLines.push(`<strong>${escapeAttr(sheetName)}</strong> &rarr; <code>${sec}</code> (${rawRows.length} baris)`);
                            previewSheets.push({ sheetName, rows: rawRows });
                        }
                    });
                }

                if (summaryLines.length === 0) {
                    throw new Error('Nama sheet tidak dikenali. Gunakan Template Excel atau pilih "Target Bagian" secara manual.');
                }

                parsedImportPayload = payload;
                previewList.innerHTML = summaryLines.map((line) => `<li>${line}</li>`).join('');
                renderExcelTablePreview(previewSheets);
                previewBox.classList.remove('d-none');
                btnImport.disabled = false;
            } catch (err) {
                parsedImportPayload = null;
                btnImport.disabled = true;
                previewBox.classList.add('d-none');
                showStatus('danger', `Gagal membaca file Excel: ${err.message}`);
            }
        };
        reader.readAsArrayBuffer(file);
    }

    // ---------- Manual Form Collectors ----------
    function getManageTargetParams() {
        return {
            kode: document.getElementById('manageSatkerSelect')?.value || '',
            tahun: Number(document.getElementById('manageTahunInput')?.value) || 2021,
            bulan: document.getElementById('manageBulanSelect')?.value || 'Desember'
        };
    }

    async function saveSectionHandler(section, collectFn) {
        try {
            const payload = collectFn();
            const satkerId = currentState?.meta?.satker?.id || 1;
            const target = getManageTargetParams();
            const res = await postSave({
                action: 'save_section',
                section,
                satker_id: satkerId,
                tahun: target.tahun,
                data: payload
            });
            showStatus('success', res.message);
            const nextKode = section === 'satker' ? payload.kode_satker : target.kode;
            await loadCurrentData(nextKode, target.tahun, target.bulan);
        } catch (err) {
            showStatus('danger', err.message);
        }
    }

    function bindEvents() {
        const manageSel = document.getElementById('manageSatkerSelect');
        const manageTahun = document.getElementById('manageTahunInput');
        const manageBulan = document.getElementById('manageBulanSelect');

        if (manageSel) {
            manageSel.addEventListener('change', () => loadCurrentData(manageSel.value));
        }
        if (manageTahun) {
            manageTahun.addEventListener('change', () => {
                const t = getManageTargetParams();
                loadCurrentData(t.kode, t.tahun, t.bulan);
            });
        }
        if (manageBulan) {
            manageBulan.addEventListener('change', () => {
                const t = getManageTargetParams();
                loadCurrentData(t.kode, t.tahun, t.bulan);
            });
        }

        const modalEl = document.getElementById('newSatkerModal');
        const newSatkerModal = modalEl && typeof bootstrap !== 'undefined' ? new bootstrap.Modal(modalEl) : null;
        const btnOpenNewSatker = document.getElementById('btnOpenNewSatker');
        if (btnOpenNewSatker && newSatkerModal) {
            btnOpenNewSatker.addEventListener('click', () => newSatkerModal.show());
        }

        const formCreateSatker = document.getElementById('formCreateSatker');
        if (formCreateSatker && newSatkerModal) {
            formCreateSatker.addEventListener('submit', async (e) => {
                e.preventDefault();
                try {
                    const res = await postSave({
                        action: 'create_satker',
                        data: {
                            kode_satker: document.getElementById('newSatkerKode').value,
                            nama_satker: document.getElementById('newSatkerNama').value,
                            kementerian: document.getElementById('newSatkerKemen').value,
                            tahun_aktif: Number(document.getElementById('newSatkerTahun').value)
                        }
                    });
                    newSatkerModal.hide();
                    formCreateSatker.reset();
                    showStatus('success', res.message);
                    await loadCurrentData(res.kode_satker);
                } catch (err) {
                    showStatus('danger', err.message);
                }
            });
        }

        const btnDeleteSatker = document.getElementById('btnDeleteSatker');
        if (btnDeleteSatker) {
            btnDeleteSatker.addEventListener('click', async () => {
                const kode = document.getElementById('manageSatkerSelect')?.value || '';
                if (!kode) return;
                if (!confirm(`Yakin ingin menghapus Satker "${kode}" beserta seluruh datanya?`)) return;
                try {
                    const satkerId = currentState?.meta?.satker?.id || 0;
                    const res = await postSave({ action: 'delete_satker', satker_id: satkerId, data: {} });
                    showStatus('success', res.message);
                    await loadCurrentData();
                } catch (err) {
                    showStatus('danger', err.message);
                }
            });
        }

        // Delete row delegation
        document.addEventListener('click', (e) => {
            const delBtn = e.target.closest('.js-del-row');
            if (delBtn) {
                delBtn.closest('tr').remove();
            }
        });

        // Add row buttons
        document.getElementById('btnAddSmartRow').addEventListener('click', () => addSmartRow());
        document.getElementById('btnAddIkpaRow').addEventListener('click', () => addIkpaRow());
        document.getElementById('btnAddPaguRow').addEventListener('click', () => addPaguRow());
        document.getElementById('btnAddKomposisiRow').addEventListener('click', () => addKomposisiRow());
        document.getElementById('btnAddPartisipasiRow').addEventListener('click', () => addPartisipasiRow());

        // Excel template & upload
        document.getElementById('btnDownloadTemplate').addEventListener('click', exportTemplateExcel);

        const fileInput = document.getElementById('excelFileInput');
        const dropzone = document.getElementById('excelDropzone');
        const fileLabel = document.getElementById('excelFileLabel');
        let selectedExcelFile = null;

        function selectExcelFile(file) {
            if (!file) return;
            selectedExcelFile = file;
            if (fileLabel) {
                fileLabel.innerHTML = `<span class="badge bg-success"><i class="bi bi-file-earmark-check me-1"></i>${escapeAttr(file.name)}</span> (${Math.max(1, Math.round(file.size / 1024))} KB)`;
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
                if (dropped) selectExcelFile(dropped);
            });
        }

        fileInput.addEventListener('change', (e) => selectExcelFile(e.target.files[0]));
        document.getElementById('singleSheetTarget').addEventListener('change', () => {
            if (selectedExcelFile) handleWorkbookUpload(selectedExcelFile);
        });

        document.getElementById('btnImportExcel').addEventListener('click', async () => {
            if (!parsedImportPayload) return;
            try {
                const satkerId = currentState?.meta?.satker?.id || 1;
                const target = getManageTargetParams();
                const res = await postSave({
                    action: 'import_all',
                    satker_id: satkerId,
                    tahun: target.tahun,
                    data: parsedImportPayload
                });
                showStatus('success', res.message);
                await loadCurrentData(target.kode, target.tahun, target.bulan);
            } catch (err) {
                showStatus('danger', `Gagal mengimpor ke database: ${err.message}`);
            }
        });

        // Save manual sections
        document.getElementById('btnSaveSatker').addEventListener('click', () => saveSectionHandler('satker', () => ({
            kode_satker: document.getElementById('inpKodeSatker').value,
            nama_satker: document.getElementById('inpNamaSatker').value,
            kementerian: document.getElementById('inpKementerian').value,
            tahun_aktif: Number(document.getElementById('inpTahunAktif').value)
        })));

        document.getElementById('btnSaveVolumeRo').addEventListener('click', () => saveSectionHandler('volume_ro', () => ({
            persentase: document.getElementById('inpVolumeRoPct').value,
            keterangan: document.getElementById('inpVolumeRoKet').value
        })));

        document.getElementById('btnSaveSmart').addEventListener('click', () => saveSectionHandler('smart', () => ({
            skor_total: document.getElementById('inpSmartTotal').value,
            predikat: document.getElementById('inpSmartPredikat').value,
            indikator: Array.from(document.querySelectorAll('#editTableSmart tbody tr')).map((tr) => ({
                nama_indikator: tr.querySelector('.js-nama').value,
                nilai: tr.querySelector('.js-nilai').value,
                warna: tr.querySelector('.js-warna').value
            }))
        })));

        document.getElementById('btnSaveIkpa').addEventListener('click', () => saveSectionHandler('ikpa', () => ({
            bulan: document.getElementById('inpIkpaBulan').value,
            skor_total: document.getElementById('inpIkpaTotal').value,
            indikator: Array.from(document.querySelectorAll('#editTableIkpa tbody tr')).map((tr) => ({
                nama_indikator: tr.querySelector('.js-nama').value,
                nilai: tr.querySelector('.js-nilai').value
            }))
        })));

        document.getElementById('btnSavePagu').addEventListener('click', () => saveSectionHandler('pagu_realisasi_tahunan', () =>
            Array.from(document.querySelectorAll('#editTablePagu tbody tr')).map((tr) => ({
                tahun: tr.querySelector('.js-tahun').value,
                pagu_miliar: tr.querySelector('.js-pagu').value,
                realisasi_miliar: tr.querySelector('.js-realisasi').value
            }))
        ));

        document.getElementById('btnSavePenyerapan').addEventListener('click', () => saveSectionHandler('penyerapan_bulanan', () =>
            Array.from(document.querySelectorAll('#editTablePenyerapan tbody tr')).map((tr) => ({
                bulan_ke: tr.querySelector('.js-bulan-ke').textContent.trim(),
                nama_bulan: tr.querySelector('.js-nama-bulan').value,
                rencana_awal_triliun: tr.querySelector('.js-awal').value,
                realisasi_triliun: tr.querySelector('.js-real').value,
                rencana_revisi_triliun: tr.querySelector('.js-revisi').value
            }))
        ));

        document.getElementById('btnSaveKomposisi').addEventListener('click', () => saveSectionHandler('komposisi_akun', () =>
            Array.from(document.querySelectorAll('#editTableKomposisi tbody tr')).map((tr) => ({
                kode_akun: tr.querySelector('.js-kode').value,
                nama_akun: tr.querySelector('.js-nama').value,
                alokasi: tr.querySelector('.js-alokasi').value,
                realisasi: tr.querySelector('.js-realisasi').value,
                warna: tr.querySelector('.js-warna').value
            }))
        ));

        document.getElementById('btnSavePartisipasi').addEventListener('click', () => saveSectionHandler('partisipasi_satker', () =>
            Array.from(document.querySelectorAll('#editTablePartisipasi tbody tr')).map((tr) => {
                const row = {
                    kode_satker: tr.querySelector('.js-kode').value,
                    nama_satker: tr.querySelector('.js-nama').value
                };
                MONTH_KEYS.forEach((m) => {
                    row[m] = tr.querySelector(`.js-month-${m}`).checked ? 1 : 0;
                });
                return row;
            })
        ));
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();
        loadCurrentData();
    });
})();
