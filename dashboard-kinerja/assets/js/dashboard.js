/**
 * Dashboard Monitoring Anggaran dan Kinerja
 * Fetches JSON from api/dashboard.php and renders theme-aware ApexCharts + DataTables
 */
(function () {
    'use strict';

    const chartInstances = {};
    const dtInstances = {};
    let cachedPayload = null;

    const ID_LOCALE = {
        info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ entri',
        infoEmpty: 'Menampilkan 0 sampai 0 dari 0 entri',
        emptyTable: 'Tidak ada data tersedia',
        zeroRecords: 'Tidak ada data yang cocok',
        paginate: {
            previous: 'Sebelumnya',
            next: 'Selanjutnya'
        }
    };

    /**
     * Return theme-aware colors for ApexCharts.
     */
    function getChartPalette() {
        const theme = window.SmartTheme ? window.SmartTheme.get() : 'light';
        if (theme === 'amoled') {
            return {
                mode: 'dark',
                textPrimary: '#ffffff',
                textSecondary: '#d4d4d8',
                textMuted: '#8b949e',
                gridBorder: 'rgba(255, 255, 255, 0.08)',
                axisBorder: 'rgba(255, 255, 255, 0.16)',
                surface: '#07080b',
                gaugeTrack: '#111622',
                ikpaBar: '#22d3ee',
                paguBar: '#22d3ee',
                realBar: '#fb7185'
            };
        }
        if (theme === 'dark') {
            return {
                mode: 'dark',
                textPrimary: '#f8fafc',
                textSecondary: '#cbd5e1',
                textMuted: '#94a3b8',
                gridBorder: 'rgba(148, 163, 184, 0.12)',
                axisBorder: '#334155',
                surface: '#111827',
                gaugeTrack: '#1e293b',
                ikpaBar: '#38bdf8',
                paguBar: '#60a5fa',
                realBar: '#f87171'
            };
        }
        return {
            mode: 'light',
            textPrimary: '#0f172a',
            textSecondary: '#475569',
            textMuted: '#64748b',
            gridBorder: '#edf2f7',
            axisBorder: '#cbd5e1',
            surface: '#ffffff',
            gaugeTrack: '#e2e8f0',
            ikpaBar: '#60a5fa',
            paguBar: '#60a5fa',
            realBar: '#ef4444'
        };
    }

    /**
     * Format integer/float with Indonesian thousand separator (dot).
     */
    function formatRibuan(value) {
        return Number(value || 0).toLocaleString('id-ID');
    }

    /**
     * Escape HTML special characters before inserting strings into DOM.
     */
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function setText(id, value) {
        const el = document.getElementById(id);
        if (el) el.textContent = value;
    }

    /**
     * Smooth numeric count-up animation for KPI strip and score metrics.
     */
    function animateMetricValue(id, target, opts = {}) {
        const el = document.getElementById(id);
        if (!el) return;

        const endVal = Number(target || 0);
        const decimals = Number.isInteger(opts.decimals) ? opts.decimals : 2;
        const useComma = opts.comma !== false;
        const suffix = opts.suffix || '';
        const formatVal = (v) => {
            const str = decimals > 0 ? v.toFixed(decimals) : String(Math.round(v));
            return (useComma ? str.replace('.', ',') : str) + suffix;
        };

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            el.textContent = formatVal(endVal);
            return;
        }

        const startVal = Number.isFinite(Number(el.dataset.metricVal)) ? Number(el.dataset.metricVal) : 0;
        el.dataset.metricVal = String(endVal);

        if (el._rafId) cancelAnimationFrame(el._rafId);
        const duration = 520;
        const startTime = performance.now();

        const step = (now) => {
            const t = Math.min(1, (now - startTime) / duration);
            const eased = 1 - Math.pow(1 - t, 3);
            const curr = startVal + (endVal - startVal) * eased;
            el.textContent = formatVal(t >= 1 ? endVal : curr);
            if (t < 1) {
                el._rafId = requestAnimationFrame(step);
            } else {
                el._rafId = null;
            }
        };
        el._rafId = requestAnimationFrame(step);
    }

    /**
     * Destroy existing ApexCharts instance and render with unified theme defaults.
     */
    function mountChart(key, selector, options) {
        const el = document.querySelector(selector);
        if (!el) return null;

        if (chartInstances[key]) {
            chartInstances[key].destroy();
        }

        const palette = getChartPalette();
        const reduceMotion = Boolean(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches);
        const mergedOptions = {
            ...options,
            chart: {
                background: 'transparent',
                fontFamily: 'inherit',
                animations: {
                    enabled: !reduceMotion,
                    easing: 'easeinout',
                    speed: 620,
                    animateGradually: { enabled: true, delay: 90 },
                    dynamicAnimation: { enabled: true, speed: 360 }
                },
                ...(options.chart || {})
            },
            theme: {
                mode: palette.mode
            }
        };

        const chart = new ApexCharts(el, mergedOptions);
        chart.render();
        chartInstances[key] = chart;
        return chart;
    }

    /**
     * Populate the top KPI summary strip.
     */
    function renderSummaryStrip(meta, data) {
        const totalPagu = data.komposisi_akun.reduce((sum, r) => sum + Number(r.alokasi || 0), 0);
        const totalRealisasi = data.komposisi_akun.reduce((sum, r) => sum + Number(r.realisasi || 0), 0);
        const pctSerapNum = totalPagu > 0 ? (totalRealisasi / totalPagu) * 100 : 0;

        const paguM = (totalPagu / 1e9).toFixed(2).replace('.', ',');
        const realM = (totalRealisasi / 1e9).toFixed(2).replace('.', ',');
        const sisaM = (Math.max(0, totalPagu - totalRealisasi) / 1e9).toFixed(2).replace('.', ',');

        setText('metaKodeSatker', meta.satker.kode_satker);
        setText('metaTahunAktif', meta.tahun);
        document.querySelectorAll('.js-exec-tahun').forEach((el) => {
            el.textContent = String(meta.tahun);
        });
        setText('printMetaSatker', `${meta.satker.kode_satker} - ${meta.satker.nama_satker}`);
        setText('printMetaTahun', String(meta.tahun));
        setText('printMetaBulan', String(data.ikpa?.bulan || meta.bulan || 'Desember'));

        animateMetricValue('stripSmartVal', Number(data.smart.skor_total || 0), { decimals: 2, comma: false });
        setText('stripSmartSub', `Predikat: ${data.smart.predikat || '-'}`);

        animateMetricValue('stripIkpaVal', Number(data.ikpa.skor_total || 0), { decimals: 2, comma: false });
        setText('stripIkpaSub', `Periode: ${data.ikpa.bulan || 'Desember'}`);

        animateMetricValue('stripRealisasiVal', pctSerapNum, { decimals: 2, comma: true, suffix: ' %' });
        setText('stripRealisasiSub', `Rp ${realM} M / ${paguM} M (Sisa ${sisaM} M)`);

        const roRaw = Number(data.volume_ro.persentase || 0);
        animateMetricValue('stripVolumeRoVal', roRaw, { decimals: 2, comma: true, suffix: ' %' });

        const setBar = (id, pct) => {
            const bar = document.getElementById(id);
            if (bar) bar.style.width = `${Math.max(0, Math.min(100, pct))}%`;
        };
        setBar('barSmart', Number(data.smart.skor_total || 0));
        setBar('barIkpa', Number(data.ikpa.skor_total || 0));
        setBar('barRealisasi', totalPagu > 0 ? (totalRealisasi / totalPagu) * 100 : 0);
        setBar('barVolumeRo', roRaw);
    }

    function renderExecutiveInsights(meta, data) {
        const insightEl = document.getElementById('executiveInsightList');
        const belanjaEl = document.getElementById('overviewBelanjaList');
        const badgeEl = document.getElementById('insightTahunBadge');
        if (badgeEl) badgeEl.textContent = `TA ${meta.tahun}`;

        if (insightEl) {
            const smartInds = (data.smart?.indikator || []).slice().sort((a, b) => Number(b.nilai) - Number(a.nilai));
            const topSmart = smartInds[0];
            const lowSmart = smartInds[smartInds.length - 1];
            const ikpaSkor = Number(data.ikpa?.skor_total || 0);
            const totalAlokasi = Number(data.komposisi_total?.alokasi || 0);
            const totalReal = Number(data.komposisi_total?.realisasi || 0);
            const serapPct = Number(data.komposisi_total?.persentase || 0);
            const sisaM = (Math.max(0, totalAlokasi - totalReal) / 1e9).toFixed(2).replace('.', ',');

            if (smartInds.length === 0 && totalAlokasi === 0) {
                insightEl.innerHTML = `<div class="insight-item-card"><i class="bi bi-info-circle text-warning fs-5"></i><div class="small">Belum ada insight kinerja untuk <strong>${escapeHtml(meta.satker.nama_satker)}</strong> Tahun <strong>${escapeHtml(meta.tahun)}</strong>.</div></div>`;
            } else {
                const items = [];
                if (topSmart) {
                    items.push(`<div class="insight-item-card"><span class="insight-icon bg-success-subtle text-success"><i class="bi bi-trophy-fill"></i></span><div class="small flex-grow-1"><div class="fw-bold">Indikator SMART Tertinggi</div><div class="text-muted">${escapeHtml(topSmart.nama_indikator)} mencapai <strong class="text-success">${Number(topSmart.nilai).toFixed(2)}</strong> (${escapeHtml(data.smart.predikat || '-')}).</div></div></div>`);
                }
                if (lowSmart && smartInds.length > 1) {
                    items.push(`<div class="insight-item-card"><span class="insight-icon bg-warning-subtle text-warning"><i class="bi bi-exclamation-diamond-fill"></i></span><div class="small flex-grow-1"><div class="fw-bold">Prioritas Peningkatan</div><div class="text-muted">Komponen <strong>${escapeHtml(lowSmart.nama_indikator)}</strong> berada di skor <strong>${Number(lowSmart.nilai).toFixed(2)}</strong> &mdash; peluang optimalisasi kinerja.</div></div></div>`);
                }
                items.push(`<div class="insight-item-card"><span class="insight-icon bg-primary-subtle text-primary"><i class="bi bi-cash-coin"></i></span><div class="small flex-grow-1"><div class="fw-bold">Serapan Anggaran &amp; IKPA (${escapeHtml(data.ikpa?.bulan || 'Desember')})</div><div class="text-muted">Realisasi <strong>${serapPct.toFixed(2).replace('.', ',')}%</strong> (sisa pagu <strong>Rp ${sisaM} M</strong>) &bull; Skor IKPA <strong>${ikpaSkor.toFixed(2)}</strong>.</div></div></div>`);
                insightEl.innerHTML = items.join('');
            }
        }

        if (belanjaEl) {
            const rows = (data.komposisi_akun || []);
            if (rows.length === 0) {
                belanjaEl.innerHTML = '<div class="text-muted small">Belum ada rincian komposisi belanja pada tahun ini.</div>';
            } else {
                const palette = ['#2563eb', '#10b981', '#f59e0b', '#8b5cf6', '#06b6d4'];
                belanjaEl.innerHTML = rows.map((r, i) => {
                    const pct = r.persentase !== null && r.persentase !== undefined ? Number(r.persentase) : 0;
                    const clr = r.warna || palette[i % palette.length];
                    const alokM = (Number(r.alokasi || 0) / 1e9).toFixed(2).replace('.', ',');
                    const realM = (Number(r.realisasi || 0) / 1e9).toFixed(2).replace('.', ',');
                    return `<div>
                        <div class="d-flex justify-content-between align-items-center small mb-1">
                            <span class="fw-semibold">${escapeHtml(r.nama_akun)}</span>
                            <span class="text-muted">Rp ${realM}M / ${alokM}M (<strong style="color:var(--text-main);">${pct.toFixed(1)}%</strong>)</span>
                        </div>
                        <div class="kpi-progress" style="height:8px;">
                            <div class="kpi-progress-bar" style="width:${Math.max(0, Math.min(100, pct))}%; background:${escapeHtml(clr)};"></div>
                        </div>
                    </div>`;
                }).join('');
            }
        }
    }

    function renderPerbandinganOpd(meta, data) {
        const tbody = document.querySelector('#tablePerbandinganOpd tbody');
        const badge = document.getElementById('rankingTahunBadge');
        if (badge) badge.textContent = `TA ${meta.tahun} (${meta.bulan})`;
        if (!tbody) return;

        const list = data.perbandingan_satker || [];
        if (list.length === 0) {
            tbody.innerHTML = '<tr><td colspan="7" class="text-center text-muted py-3">Belum ada data perbandingan satker.</td></tr>';
            return;
        }

        tbody.innerHTML = list.map((r, idx) => {
            const isCurr = String(r.kode_satker) === String(meta.satker.kode_satker);
            const paguM = (Number(r.pagu || 0) / 1e9).toFixed(2).replace('.', ',');
            const realM = (Number(r.realisasi || 0) / 1e9).toFixed(2).replace('.', ',');
            const rankBadge = idx === 0
                ? '<span class="badge bg-warning text-dark"><i class="bi bi-trophy-fill me-1"></i>#1</span>'
                : `<span class="badge bg-secondary-subtle text-secondary">#${idx + 1}</span>`;
            const activeBadge = isCurr ? ' <span class="badge bg-primary-subtle text-primary ms-1">Aktif</span>' : '';
            return `<tr class="${isCurr ? 'table-active' : ''}" style="cursor:pointer;" data-switch-kode="${escapeHtml(r.kode_satker)}" title="Klik untuk melihat detail satker ini">
                <td class="text-center">${rankBadge}</td>
                <td class="fw-semibold"><code>${escapeHtml(r.kode_satker)}</code> &mdash; ${escapeHtml(r.nama_satker)}${activeBadge}</td>
                <td class="text-end fw-bold text-primary">${Number(r.smart || 0).toFixed(2)}</td>
                <td class="text-end fw-bold text-info">${Number(r.ikpa || 0).toFixed(2)}</td>
                <td class="text-end">${Number(r.volume_ro || 0).toFixed(2)}%</td>
                <td class="text-end">Rp ${realM}M / ${paguM}M</td>
                <td class="text-end fw-semibold">${Number(r.persen_serap || 0).toFixed(2)}%</td>
            </tr>`;
        }).join('');

        tbody.querySelectorAll('tr[data-switch-kode]').forEach((tr) => {
            tr.addEventListener('click', () => {
                const kode = tr.getAttribute('data-switch-kode');
                if (kode) loadDashboard({ kode_satker: kode });
            });
        });
    }

    function renderEarlyWarning(meta, data) {
        const box = document.getElementById('earlyWarningBox');
        if (!box) return;

        const alerts = [];
        (data.smart?.indikator || []).forEach((item) => {
            const val = Number(item.nilai || 0);
            if (val < 80) {
                alerts.push({
                    sumber: 'SMART',
                    nama: item.nama_indikator,
                    nilai: val,
                    level: val < 60 ? 'danger' : 'warning',
                    saran: val < 60
                        ? 'Perlu percepatan realisasi & penyesuaian rencana pelaksanaan anggaran.'
                        : 'Pantau konsistensi bulanan agar kembali mencapai kategori Baik (>80).',
                });
            }
        });
        (data.ikpa?.indikator || []).forEach((item) => {
            const val = Number(item.nilai || 0);
            if (val < 80) {
                alerts.push({
                    sumber: 'IKPA',
                    nama: item.nama_indikator,
                    nilai: val,
                    level: val < 60 ? 'danger' : 'warning',
                    saran: val < 60
                        ? 'Indikator kritis — lakukan evaluasi penyampaian SPM/Renkas & penyerapan.'
                        : 'Tingkatkan kepatuhan pelaporan agar nilai IKPA mendekati 100.',
                });
            }
        });

        if (alerts.length === 0) {
            box.innerHTML = `<div class="insight-item-card"><span class="insight-icon bg-success-subtle text-success"><i class="bi bi-shield-check"></i></span><div class="small"><div class="fw-bold text-success">Semua Indikator Optimal (&ge; 80)</div><div class="text-muted">Tidak ditemukan indikator SMART maupun IKPA di bawah ambang batas 80 untuk ${escapeHtml(meta.satker.nama_satker)} (${escapeHtml(meta.tahun)}).</div></div></div>`;
            return;
        }

        alerts.sort((a, b) => a.nilai - b.nilai);
        box.innerHTML = alerts.map((a) => `
            <div class="insight-item-card">
                <span class="insight-icon bg-${a.level}-subtle text-${a.level}">
                    <i class="bi ${a.level === 'danger' ? 'bi-exclamation-octagon-fill' : 'bi-exclamation-triangle-fill'}"></i>
                </span>
                <div class="small flex-grow-1">
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <span class="fw-bold">[${escapeHtml(a.sumber)}] ${escapeHtml(a.nama)}</span>
                        <span class="badge bg-${a.level} rounded-pill">${a.nilai.toFixed(2)}</span>
                    </div>
                    <div class="text-muted mt-1">${escapeHtml(a.saran)}</div>
                </div>
            </div>
        `).join('');
    }

    /**
     * Render Nilai SMART bar chart.
     */
    function renderSmartChart(smart) {
        animateMetricValue('smartScore', Number(smart.skor_total || 0), { decimals: 2, comma: false });
        setText('smartRating', smart.predikat || '-');
        if (!document.querySelector('#chartSmart')) return;

        const palette = getChartPalette();

        const categories = smart.indikator.map((item) => item.nama_indikator);
        const values = smart.indikator.map((item) => Number(item.nilai));
        const colors = smart.indikator.map((item) => item.warna || '#7cb5ec');

        mountChart('smart', '#chartSmart', {
            chart: {
                type: 'bar',
                height: 245,
                toolbar: { show: false }
            },
            series: [{
                name: 'Nilai',
                data: values
            }],
            colors: colors,
            plotOptions: {
                bar: {
                    distributed: true,
                    borderRadius: 4,
                    columnWidth: '56%',
                    dataLabels: { position: 'top' }
                }
            },
            dataLabels: {
                enabled: true,
                offsetY: -18,
                style: {
                    fontSize: '11px',
                    fontWeight: 700,
                    colors: [palette.textPrimary]
                },
                formatter: (val) => Number(val)
            },
            xaxis: {
                categories: categories,
                labels: { show: false },
                axisBorder: { color: palette.axisBorder },
                axisTicks: { show: false }
            },
            yaxis: {
                min: 0,
                max: 125,
                tickAmount: 5,
                labels: {
                    style: { colors: palette.textMuted, fontSize: '11px' },
                    formatter: (val) => Math.round(val)
                }
            },
            grid: {
                borderColor: palette.gridBorder,
                padding: { top: 14 }
            },
            legend: {
                show: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '11.5px',
                labels: { colors: palette.textSecondary },
                markers: { radius: 12, width: 10, height: 10 },
                itemMargin: { horizontal: 8, vertical: 2 }
            },
            tooltip: {
                y: { formatter: (val) => `${Number(val).toFixed(2)}` }
            }
        });
    }

    /**
     * Render Nilai IKPA bar chart.
     */
    function renderIkpaChart(ikpa) {
        setText('ikpaMonthLabel', ikpa.bulan || 'Desember');
        animateMetricValue('ikpaScore', Number(ikpa.skor_total || 0), { decimals: 2, comma: false });
        if (!document.querySelector('#chartIkpa')) return;

        const palette = getChartPalette();

        const categories = ikpa.indikator.map((item) => item.nama_indikator);
        const values = ikpa.indikator.map((item) => Number(item.nilai));

        mountChart('ikpa', '#chartIkpa', {
            chart: {
                type: 'bar',
                height: 270,
                toolbar: { show: false }
            },
            series: [{
                name: 'Prosentase Pencapaian Kinerja',
                data: values
            }],
            colors: [palette.ikpaBar],
            plotOptions: {
                bar: {
                    borderRadius: 3,
                    columnWidth: '48%',
                    dataLabels: { position: 'top' }
                }
            },
            dataLabels: {
                enabled: true,
                offsetY: -18,
                style: {
                    fontSize: '10px',
                    fontWeight: 700,
                    colors: [palette.textPrimary]
                },
                formatter: (val) => Number(val)
            },
            xaxis: {
                categories: categories,
                labels: {
                    rotate: -45,
                    rotateAlways: true,
                    trim: false,
                    hideOverlappingLabels: false,
                    style: { fontSize: '10px', colors: palette.textSecondary }
                },
                axisBorder: { color: palette.axisBorder }
            },
            yaxis: {
                min: 0,
                max: 150,
                tickAmount: 3,
                labels: {
                    style: { colors: palette.textMuted, fontSize: '11px' },
                    formatter: (val) => Math.round(val)
                }
            },
            grid: {
                borderColor: palette.gridBorder,
                padding: { top: 14 }
            },
            legend: {
                show: true,
                showForSingleSeries: true,
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '11.5px',
                labels: { colors: palette.textSecondary },
                markers: { radius: 12, width: 10, height: 10 }
            },
            tooltip: {
                y: { formatter: (val) => `${Number(val).toFixed(2)}` }
            }
        });
    }

    /**
     * Render Pagu dan Realisasi Anggaran grouped bar chart.
     */
    function renderPaguRealisasiChart(rows) {
        if (rows.length > 0) {
            const firstYear = rows[0].tahun;
            const lastYear = rows[rows.length - 1].tahun;
            setText('paguSubtitle', `Tahun Anggaran ${firstYear} s.d. ${lastYear}`);
        }
        if (!document.querySelector('#chartPaguRealisasi')) return;
        const palette = getChartPalette();

        const years = rows.map((r) => String(r.tahun));
        const pagu = rows.map((r) => Number(r.pagu_miliar));
        const realisasi = rows.map((r) => Number(r.realisasi_miliar));
        const maxVal = Math.max(125, ...pagu, ...realisasi);
        const yMax = maxVal <= 125 ? 125 : Math.ceil(maxVal / 25) * 25;

        mountChart('pagu', '#chartPaguRealisasi', {
            chart: {
                type: 'bar',
                height: 265,
                toolbar: { show: false }
            },
            series: [
                { name: 'Pagu Anggaran', data: pagu },
                { name: 'Realisasi Anggaran', data: realisasi }
            ],
            colors: [palette.paguBar, palette.realBar],
            plotOptions: {
                bar: {
                    borderRadius: 3,
                    columnWidth: '64%'
                }
            },
            dataLabels: { enabled: false },
            xaxis: {
                categories: years,
                labels: {
                    style: { fontSize: '11px', colors: palette.textSecondary }
                },
                axisBorder: { color: palette.axisBorder }
            },
            yaxis: {
                min: 0,
                max: yMax,
                tickAmount: 5,
                labels: {
                    style: { fontSize: '10.5px', colors: palette.textMuted },
                    formatter: (val) => `${Math.round(val)} Miliar`
                }
            },
            grid: { borderColor: palette.gridBorder },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '11.5px',
                labels: { colors: palette.textSecondary },
                markers: { radius: 12, width: 10, height: 10 }
            },
            tooltip: {
                y: { formatter: (val) => `Rp ${Number(val).toFixed(2)} Miliar` }
            }
        });
    }

    /**
     * Render Penyerapan Anggaran multi-line chart.
     */
    function renderPenyerapanChart(rows, tahun) {
        setText('penyerapanSubtitle', `Tahun Anggaran: ${tahun}`);
        if (!document.querySelector('#chartPenyerapan')) return;
        const palette = getChartPalette();

        const months = rows.map((r) => r.nama_bulan);
        const awal = rows.map((r) => Number(r.rencana_awal_triliun));
        const realisasi = rows.map((r) => Number(r.realisasi_triliun));
        const revisi = rows.map((r) => Number(r.rencana_revisi_triliun));
        const maxTriliun = Math.max(0.1, ...awal, ...realisasi, ...revisi);
        const yMax = maxTriliun <= 0.1 ? 0.1 : Math.ceil(maxTriliun * 40) / 40;

        mountChart('penyerapan', '#chartPenyerapan', {
            chart: {
                type: 'line',
                height: 265,
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            series: [
                { name: 'Rencana Penarikan Anggaran (Awal)', data: awal },
                { name: 'Realisasi Anggaran', data: realisasi },
                { name: 'Rencana Penarikan Anggaran (Revisi)', data: revisi }
            ],
            colors: ['#60a5fa', '#ef4444', '#22c55e'],
            stroke: { width: 2.5, curve: 'straight' },
            markers: {
                size: 4,
                hover: { size: 6 }
            },
            xaxis: {
                categories: months,
                labels: {
                    rotate: -45,
                    rotateAlways: true,
                    style: { fontSize: '10px', colors: palette.textSecondary }
                },
                axisBorder: { color: palette.axisBorder }
            },
            yaxis: {
                min: 0,
                max: yMax,
                tickAmount: 4,
                labels: {
                    style: { fontSize: '10.5px', colors: palette.textMuted },
                    formatter: (val) => `${Number(Number(val).toFixed(4)).toString()} Miliar`
                }
            },
            grid: { borderColor: palette.gridBorder },
            legend: {
                position: 'top',
                horizontalAlign: 'left',
                fontSize: '11px',
                labels: { colors: palette.textSecondary },
                markers: { radius: 12, width: 9, height: 9 },
                itemMargin: { horizontal: 8, vertical: 2 }
            },
            tooltip: {
                y: { formatter: (val) => `${Number(val).toFixed(4)} Miliar` }
            }
        });
    }

    /**
     * Render Persentase Volume RO speedometer/gauge using ApexCharts radialBar.
     */
    function renderVolumeRoGauge(volumeRo) {
        const palette = getChartPalette();
        const rawValue = Number(volumeRo.persentase || 0);
        const maxScale = 200;
        const normalizedPct = Math.max(0, Math.min(100, (rawValue / maxScale) * 100));
        const displayValue = rawValue.toFixed(2).replace('.', ',');

        mountChart('volumeRo', '#chartVolumeRo', {
            chart: {
                type: 'radialBar',
                height: 275,
                sparkline: { enabled: false }
            },
            series: [normalizedPct],
            labels: ['Realisasi Volume RO / Target Volume RO'],
            colors: ['#22c55e'],
            plotOptions: {
                radialBar: {
                    startAngle: -135,
                    endAngle: 135,
                    hollow: {
                        size: '64%',
                        background: palette.surface
                    },
                    track: {
                        background: palette.gaugeTrack,
                        strokeWidth: '100%'
                    },
                    dataLabels: {
                        name: {
                            show: true,
                            offsetY: -32,
                            color: palette.textMuted,
                            fontSize: '10.5px',
                            fontWeight: 600
                        },
                        value: {
                            show: true,
                            offsetY: 52,
                            color: palette.textPrimary,
                            fontSize: '21px',
                            fontWeight: 800,
                            formatter: () => `${displayValue} %`
                        }
                    }
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    type: 'horizontal',
                    shadeIntensity: 0.25,
                    colorStops: [
                        { offset: 0, color: '#22c55e', opacity: 1 },
                        { offset: 45, color: '#eab308', opacity: 1 },
                        { offset: 75, color: '#f97316', opacity: 1 },
                        { offset: 100, color: '#ef4444', opacity: 1 }
                    ]
                }
            },
            stroke: {
                lineCap: 'round'
            },
            tooltip: {
                enabled: true,
                y: {
                    formatter: () => `${displayValue}% (Skala 0 - 200)`
                }
            }
        });

        const wrapper = document.querySelector('.gauge-wrapper');
        if (wrapper) {
            const oldOverlay = wrapper.querySelector('.gauge-needle-overlay');
            if (oldOverlay) oldOverlay.remove();

            const clampedVal = Math.max(0, Math.min(maxScale, rawValue));
            const angleDeg = -135 + (clampedVal / maxScale) * 270;

            wrapper.insertAdjacentHTML('beforeend', `
                <div class="gauge-needle-overlay" style="position:absolute; inset:0; pointer-events:none; display:flex; align-items:center; justify-content:center;">
                    <svg viewBox="0 0 220 220" width="220" height="220" style="overflow:visible; margin-top:-6px;">
                        <g transform="rotate(${angleDeg} 110 110)">
                            <polygon points="107,110 113,110 110,44" fill="${palette.textPrimary}" opacity="0.92"/>
                        </g>
                        <circle cx="110" cy="110" r="7" fill="${palette.textPrimary}" stroke="${palette.surface}" stroke-width="2.5"/>
                    </svg>
                </div>
            `);

            if (!wrapper.querySelector('.gauge-scale-legend')) {
                wrapper.insertAdjacentHTML('beforeend', `
                    <div class="gauge-scale-legend d-flex justify-content-between px-4 small text-muted fw-semibold" style="margin-top: -18px;">
                        <span>0</span>
                        <span>100</span>
                        <span>200</span>
                    </div>
                `);
            }
        }
    }

    /**
     * Shared helper to render Komposisi Alokasi / Realisasi Pie Chart.
     */
    function renderCompositionPieChart(key, selector, rows, portionField, amountField) {
        const palette = getChartPalette();
        const labels = rows.map((r) => r.nama_akun);
        const series = rows.map((r) => Number(r[amountField]));
        const colors = rows.map((r) => r.warna || '#60a5fa');

        mountChart(key, selector, {
            chart: {
                type: 'pie',
                height: 270
            },
            series: series,
            labels: labels,
            colors: colors,
            stroke: {
                colors: [palette.surface],
                width: 2
            },
            dataLabels: {
                enabled: true,
                style: {
                    fontSize: '11px',
                    fontWeight: 600,
                    colors: ['#ffffff']
                },
                dropShadow: { enabled: true, top: 1, left: 1, blur: 2, opacity: 0.45 },
                formatter: function (_val, opts) {
                    const row = rows[opts.seriesIndex];
                    const pct = Number(row[portionField]).toFixed(1).replace('.', ',');
                    return `${pct} %`;
                }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '11.5px',
                labels: { colors: palette.textSecondary },
                formatter: function (seriesName, opts) {
                    const row = rows[opts.seriesIndex];
                    const pct = Number(row[portionField]).toFixed(1).replace('.', ',');
                    return `${seriesName}: <strong>${pct} %</strong>`;
                }
            },
            tooltip: {
                y: {
                    formatter: (val) => `Rp ${formatRibuan(val)}`
                }
            }
        });
    }

    /**
     * Render DataTable: Komposisi Alokasi dan Realisasi Anggaran.
     */
    function renderKomposisiTable(rows, total) {
        const tableEl = document.querySelector('#tableKomposisi');
        if (!tableEl) return;

        if (dtInstances.komposisi) {
            dtInstances.komposisi.destroy();
        }

        const tbody = tableEl.querySelector('tbody');
        tbody.innerHTML = rows.map((row) => {
            const pctText = row.persentase === null
                ? '0.00 %'
                : `${Number(row.persentase).toFixed(2)} %`;
            return `
                <tr>
                    <td>${escapeHtml(row.nama_akun)}</td>
                    <td class="text-end">${formatRibuan(row.alokasi)}</td>
                    <td class="text-end">${formatRibuan(row.realisasi)}</td>
                    <td class="text-end">${pctText}</td>
                </tr>
            `;
        }).join('');

        if (total) {
            setText('kompTotalAlokasi', formatRibuan(total.alokasi));
            setText('kompTotalRealisasi', formatRibuan(total.realisasi));
            setText('kompTotalPersentase', `${Number(total.persentase || 0).toFixed(2)} %`);
        }

        dtInstances.komposisi = $('#tableKomposisi').DataTable({
            searching: false,
            lengthChange: false,
            pageLength: 10,
            ordering: true,
            order: [],
            language: ID_LOCALE
        });
    }

    /**
     * Render DataTable: Partisipasi Satuan Kerja.
     */
    function renderPartisipasiTable(rows, filterMode = 'all') {
        const monthKeys = ['jan', 'feb', 'mar', 'apr', 'mei', 'jun', 'jul', 'ags', 'sep', 'okt', 'nov', 'des'];
        const allRows = Array.isArray(rows) ? rows : [];

        // Update KPI summary cards on partisipasi.php from full dataset
        const totalSatker = allRows.length;
        const desemberCount = allRows.filter((r) => Number(r.des) === 1).length;
        const totalChecks = allRows.reduce(
            (sum, r) => sum + monthKeys.reduce((s, m) => s + (Number(r[m]) === 1 ? 1 : 0), 0),
            0
        );
        const avgComplianceNum = totalSatker > 0
            ? (totalChecks / (totalSatker * 12)) * 100
            : 0;

        animateMetricValue('partTotalSatker', totalSatker, { decimals: 0, comma: false });
        animateMetricValue('partDesemberCount', desemberCount, { decimals: 0, comma: false });
        animateMetricValue('partAvgCompliance', avgComplianceNum, { decimals: 1, comma: true, suffix: ' %' });

        const filteredRows = filterMode === 'desember'
            ? allRows.filter((r) => Number(r.des) === 1)
            : allRows;

        setText(
            'partFilterBadge',
            filterMode === 'desember'
                ? `Menampilkan: Lapor Desember (${filteredRows.length})`
                : `Menampilkan: Semua Unit (${filteredRows.length})`
        );

        const tableEl = document.querySelector('#tablePartisipasi');
        if (!tableEl) return;

        if (dtInstances.partisipasi) {
            dtInstances.partisipasi.destroy();
        }

        const tbody = tableEl.querySelector('tbody');
        tbody.innerHTML = filteredRows.map((row, idx) => {
            let reportedCount = 0;
            const monthCells = monthKeys.map((m) => {
                const active = Number(row[m]) === 1;
                if (active) reportedCount++;
                return active
                    ? '<td class="text-center"><span class="status-check" title="Sudah melapor"><i class="bi bi-check-lg"></i></span></td>'
                    : '<td class="text-center"><span class="status-pending" title="Belum melapor"><i class="bi bi-dash"></i></span></td>';
            }).join('');

            const badgeColor = reportedCount === 12 ? 'bg-success' : 'bg-warning text-dark';

            return `
                <tr>
                    <td class="text-center">${idx + 1}</td>
                    <td><span class="badge-satker">${escapeHtml(row.kode_satker)}</span></td>
                    <td><span class="badge-satker">${escapeHtml(row.nama_satker)}</span></td>
                    ${monthCells}
                    <td class="text-center"><span class="badge ${badgeColor}">${reportedCount}/12</span></td>
                </tr>
            `;
        }).join('');

        dtInstances.partisipasi = $('#tablePartisipasi').DataTable({
            searching: true,
            lengthChange: false,
            pageLength: 10,
            ordering: true,
            order: [],
            language: {
                ...ID_LOCALE,
                search: 'Cari:',
                searchPlaceholder: 'Cari Unit INFRASWIL...'
            }
        });
    }

    function openComplianceModal() {
        const rows = cachedPayload?.data?.partisipasi_satker || [];
        const modalEl = document.getElementById('complianceModal');
        if (!modalEl || typeof bootstrap === 'undefined') return;

        const monthLabels = [
            ['jan', 'Jan'], ['feb', 'Feb'], ['mar', 'Mar'], ['apr', 'Apr'],
            ['mei', 'Mei'], ['jun', 'Jun'], ['jul', 'Jul'], ['ags', 'Ags'],
            ['sep', 'Sep'], ['okt', 'Okt'], ['nov', 'Nov'], ['des', 'Des']
        ];

        const tbody = modalEl.querySelector('#tableComplianceModal tbody');
        tbody.innerHTML = rows.map((row) => {
            const missing = [];
            let count = 0;
            monthLabels.forEach(([key, label]) => {
                if (Number(row[key]) === 1) {
                    count++;
                } else {
                    missing.push(label);
                }
            });
            const pct = ((count / 12) * 100).toFixed(1).replace('.', ',');
            const missingText = missing.length === 0
                ? '<span class="badge bg-success">Lengkap 12 Bulan</span>'
                : `<span class="text-warning fw-semibold">${escapeHtml(missing.join(', '))}</span>`;

            return `
                <tr>
                    <td><span class="badge-satker">${escapeHtml(row.kode_satker)}</span></td>
                    <td>${escapeHtml(row.nama_satker)}</td>
                    <td class="text-center fw-semibold">${count}/12</td>
                    <td class="text-center">${pct} %</td>
                    <td>${missingText}</td>
                </tr>
            `;
        }).join('');

        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }

    /**
     * Render score status badge for SMART & IKPA detail tables.
     */
    function scoreBadgeHtml(score) {
        const n = Number(score || 0);
        if (n >= 90) return '<span class="badge bg-success">Sangat Baik</span>';
        if (n >= 75) return '<span class="badge bg-primary">Baik</span>';
        if (n >= 50) return '<span class="badge bg-warning text-dark">Cukup</span>';
        return '<span class="badge bg-danger">Perlu Perhatian</span>';
    }

    /**
     * Render Detail Tables on smart-ikpa.php.
     */
    function renderSmartIkpaDetailTables(smart, ikpa) {
        const smartTbody = document.querySelector('#tableSmartDetail tbody');
        if (smartTbody) {
            smartTbody.innerHTML = smart.indikator.map((r, i) => `
                <tr>
                    <td class="text-center">${i + 1}</td>
                    <td>${escapeHtml(r.nama_indikator)}</td>
                    <td class="text-end fw-semibold">${Number(r.nilai).toFixed(2)}</td>
                    <td class="text-center">${scoreBadgeHtml(r.nilai)}</td>
                </tr>
            `).join('');
        }

        const ikpaTbody = document.querySelector('#tableIkpaDetail tbody');
        if (ikpaTbody) {
            ikpaTbody.innerHTML = ikpa.indikator.map((r, i) => `
                <tr>
                    <td class="text-center">${i + 1}</td>
                    <td>${escapeHtml(r.nama_indikator)}</td>
                    <td class="text-end fw-semibold">${Number(r.nilai).toFixed(2)}</td>
                    <td class="text-center">${scoreBadgeHtml(r.nilai)}</td>
                </tr>
            `).join('');
        }
    }

    /**
     * Render Detail Tables on anggaran.php.
     */
    function renderAnggaranDetailTables(paguRows, penyerapanRows) {
        const paguTbody = document.querySelector('#tablePaguDetail tbody');
        if (paguTbody) {
            paguTbody.innerHTML = paguRows.map((r) => {
                const pagu = Number(r.pagu_miliar || 0);
                const real = Number(r.realisasi_miliar || 0);
                const pct = pagu > 0 ? ((real / pagu) * 100).toFixed(2) : '0.00';
                return `
                    <tr>
                        <td class="text-center fw-semibold">${escapeHtml(r.tahun)}</td>
                        <td class="text-end">${pagu.toFixed(2)}</td>
                        <td class="text-end">${real.toFixed(2)}</td>
                        <td class="text-end">${pct} %</td>
                    </tr>
                `;
            }).join('');
        }

        const penyTbody = document.querySelector('#tablePenyerapanDetail tbody');
        if (penyTbody) {
            penyTbody.innerHTML = penyerapanRows.map((r) => `
                <tr>
                    <td class="text-center">${escapeHtml(r.bulan_ke)}</td>
                    <td>${escapeHtml(r.nama_bulan)}</td>
                    <td class="text-end">${Number(r.rencana_awal_triliun).toFixed(4)}</td>
                    <td class="text-end fw-semibold">${Number(r.realisasi_triliun).toFixed(4)}</td>
                    <td class="text-end">${Number(r.rencana_revisi_triliun).toFixed(4)}</td>
                </tr>
            `).join('');
        }
    }

    /**
     * Render all charts from cached payload (used on initial load & theme switch).
     */
    function renderAllCharts(json) {
        const { meta, data } = json;
        renderSmartChart(data.smart);
        renderIkpaChart(data.ikpa);
        renderPaguRealisasiChart(data.pagu_realisasi_tahunan);
        renderPenyerapanChart(data.penyerapan_bulanan, meta.tahun);
        renderVolumeRoGauge(data.volume_ro);
        renderCompositionPieChart('pieAlokasi', '#chartPieAlokasi', data.komposisi_akun, 'porsi_alokasi', 'alokasi');
        renderCompositionPieChart('pieRealisasi', '#chartPieRealisasi', data.komposisi_akun, 'porsi_realisasi', 'realisasi');
    }

    /**
     * Show API error alert on dashboard.
     */
    function showApiError(message) {
        const alertBox = document.getElementById('apiAlert');
        alertBox.textContent = message;
        alertBox.classList.remove('d-none');
    }

    /**
     * Populate filter dropdowns from API metadata.
     */
    function populateFilters(meta) {
        const selSatker = document.getElementById('filterSatker');
        const selTahun = document.getElementById('filterTahun');
        const selBulan = document.getElementById('filterBulan');

        if (selSatker && Array.isArray(meta.available_satker)) {
            selSatker.innerHTML = meta.available_satker.map((s) => {
                const selected = String(s.kode_satker) === String(meta.satker.kode_satker) ? 'selected' : '';
                return `<option value="${escapeHtml(s.kode_satker)}" ${selected}>${escapeHtml(s.kode_satker)} - ${escapeHtml(s.nama_satker)}</option>`;
            }).join('');
        }

        if (selTahun && Array.isArray(meta.available_years)) {
            selTahun.innerHTML = meta.available_years.map((y) => {
                const selected = Number(y) === Number(meta.tahun) ? 'selected' : '';
                return `<option value="${escapeHtml(y)}" ${selected}>${escapeHtml(y)}</option>`;
            }).join('');
        }

        if (selBulan && Array.isArray(meta.available_months)) {
            selBulan.innerHTML = meta.available_months.map((b) => {
                const selected = String(b) === String(meta.bulan) ? 'selected' : '';
                return `<option value="${escapeHtml(b)}" ${selected}>${escapeHtml(b)}</option>`;
            }).join('');
        }
    }

    const FILTER_STORAGE_KEY = 'smart_filter_state';

    function saveFilterState(meta) {
        try {
            sessionStorage.setItem(FILTER_STORAGE_KEY, JSON.stringify({
                kode_satker: meta.satker.kode_satker,
                tahun: meta.tahun,
                bulan: meta.bulan
            }));
        } catch (_e) {
            // ignore storage errors
        }
    }

    function loadSavedFilterState() {
        try {
            const raw = sessionStorage.getItem(FILTER_STORAGE_KEY);
            return raw ? JSON.parse(raw) : {};
        } catch (_e) {
            return {};
        }
    }

    function updateEmptyNotice(meta, data) {
        const notice = document.getElementById('emptyDataNotice');
        if (!notice) return;

        const isEmpty = (data.smart?.indikator?.length || 0) === 0
            && (data.ikpa?.indikator?.length || 0) === 0
            && (data.komposisi_akun?.length || 0) === 0;

        if (isEmpty) {
            const firstSatker = (meta.available_satker || [])[0];
            const switchBtn = firstSatker && String(firstSatker.kode_satker) !== String(meta.satker.kode_satker)
                ? `<button type="button" id="btnSwitchDefaultSatker" class="btn btn-sm btn-primary ms-2 py-0 px-2" data-kode="${escapeHtml(firstSatker.kode_satker)}"><i class="bi bi-arrow-repeat me-1"></i>Tampilkan ${escapeHtml(firstSatker.nama_satker)}</button>`
                : '';
            const excelHref = `kelola-crud?satker_id=${encodeURIComponent(meta.satker.id || 1)}&tahun=${encodeURIComponent(meta.tahun || 2025)}`;
            notice.innerHTML = `<div class="d-flex align-items-center justify-content-between flex-wrap gap-2"><span><i class="bi bi-info-circle-fill me-1"></i>Data kinerja &amp; anggaran untuk <strong>${escapeHtml(meta.satker.nama_satker)}</strong> (${escapeHtml(meta.satker.kode_satker)}) Tahun <strong>${escapeHtml(meta.tahun)}</strong> belum diisi.</span><div>${switchBtn}<a href="${excelHref}" class="btn btn-sm btn-success ms-2 py-0 px-2"><i class="bi bi-file-earmark-excel-fill me-1"></i>Input / Import Excel</a></div></div>`;
            notice.classList.remove('d-none');

            const btnSwitch = document.getElementById('btnSwitchDefaultSatker');
            if (btnSwitch) {
                btnSwitch.addEventListener('click', () => {
                    loadDashboard({ kode_satker: btnSwitch.getAttribute('data-kode') || '' });
                });
            }
            if (window.SmartToast) {
                window.SmartToast.show('warning', `Data untuk "${meta.satker.nama_satker}" belum diisi. Pilih Satker 351701 di filter atau upload Excel.`);
            }
        } else {
            notice.classList.add('d-none');
        }
    }

    function exportCurrentDashboardExcel() {
        if (!cachedPayload || typeof XLSX === 'undefined') {
            if (window.SmartToast) window.SmartToast.show('warning', 'Data atau library Excel belum siap.');
            return;
        }
        const { meta, data } = cachedPayload;
        const wb = XLSX.utils.book_new();

        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.smart.indikator), 'Nilai_SMART');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.ikpa.indikator), 'Nilai_IKPA');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.pagu_realisasi_tahunan), 'Pagu_Tahunan');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.penyerapan_bulanan), 'Penyerapan_Bulanan');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.komposisi_akun), 'Komposisi_Akun');
        XLSX.utils.book_append_sheet(wb, XLSX.utils.json_to_sheet(data.partisipasi_satker), 'Partisipasi_Satker');

        const safeKode = String(meta.satker.kode_satker || 'Satker').replace(/[^\w\-]/g, '');
        const fileName = `Laporan_BAPPERIDA_${safeKode}_${meta.tahun}.xlsx`;
        XLSX.writeFile(wb, fileName);
        if (window.SmartToast) window.SmartToast.show('success', `Berhasil mengunduh ${fileName}`);
    }

    /**
     * Fetch dashboard payload from PHP API and populate all widgets.
     */
    let lastDataHash = '';
    async function loadDashboard(params = {}, options = {}) {
        const silent = Boolean(options.silent);
        const alertBox = document.getElementById('apiAlert');
        if (alertBox && !silent) alertBox.classList.add('d-none');
        if (!silent) document.body.classList.add('is-loading-data');

        const query = new URLSearchParams();
        if (params.kode_satker) query.set('kode_satker', params.kode_satker);
        if (params.tahun) query.set('tahun', params.tahun);
        if (params.bulan) query.set('bulan', params.bulan);
        const baseApiUrl = document.querySelector('meta[name="api-dashboard-url"]')?.getAttribute('content') || 'api/dashboard';
        const url = `${baseApiUrl}${query.toString() ? `?${query.toString()}` : ''}`;

        try {
            const response = await fetch(url, {
                headers: { Accept: 'application/json' },
                cache: 'no-store'
            });
            const json = await response.json();

            if (!response.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat data dashboard.');
            }

            const nextHash = JSON.stringify(json.data);
            if (silent && nextHash === lastDataHash) {
                return;
            }
            lastDataHash = nextHash;

            cachedPayload = json;
            const { meta, data } = json;
            const satker = meta.satker;

            saveFilterState(meta);
            setText('topbarInstitution', `${satker.nama_satker} ${satker.kementerian}`);
            setText('pageSatkerTitle', satker.nama_satker);

            updateEmptyNotice(meta, data);
            populateFilters(meta);
            renderSummaryStrip(meta, data);
            renderExecutiveInsights(meta, data);
            renderPerbandinganOpd(meta, data);
            renderEarlyWarning(meta, data);
            renderAllCharts(json);
            renderKomposisiTable(data.komposisi_akun, data.komposisi_total);
            renderPartisipasiTable(data.partisipasi_satker);
            renderSmartIkpaDetailTables(data.smart, data.ikpa);
            renderAnggaranDetailTables(data.pagu_realisasi_tahunan, data.penyerapan_bulanan);
        } catch (err) {
            if (!silent) showApiError(`Terjadi kesalahan saat memuat data: ${err.message}`);
        } finally {
            if (!silent) document.body.classList.remove('is-loading-data');
        }
    }

    function getFilterValues() {
        return {
            kode_satker: document.getElementById('filterSatker')?.value || '',
            tahun: document.getElementById('filterTahun')?.value || '',
            bulan: document.getElementById('filterBulan')?.value || ''
        };
    }

    /**
     * Bind UI controls (Filters, Print, Logout placeholder & theme re-render).
     */
    function initUiEvents() {
        const selSatker = document.getElementById('filterSatker');
        const selTahun = document.getElementById('filterTahun');
        const selBulan = document.getElementById('filterBulan');

        if (selSatker) {
            selSatker.addEventListener('change', () => {
                loadDashboard({ kode_satker: selSatker.value });
            });
        }
        if (selTahun) {
            selTahun.addEventListener('change', () => {
                loadDashboard(getFilterValues());
            });
        }
        if (selBulan) {
            selBulan.addEventListener('change', () => {
                loadDashboard(getFilterValues());
            });
        }

        const btnRefresh = document.getElementById('btnRefreshDash');
        if (btnRefresh) {
            btnRefresh.addEventListener('click', async () => {
                await loadDashboard(getFilterValues());
                if (window.SmartToast) window.SmartToast.show('info', 'Data dashboard berhasil diperbarui.');
            });
        }

        const btnExportExcel = document.getElementById('btnExportPageExcel');
        if (btnExportExcel) {
            btnExportExcel.addEventListener('click', exportCurrentDashboardExcel);
        }

        const btnPrint = document.getElementById('btnPrintDash');
        if (btnPrint) {
            btnPrint.addEventListener('click', () => window.print());
        }

        document.querySelectorAll('.js-part-card').forEach((card) => {
            const handleCardAction = () => {
                const act = card.getAttribute('data-part-action');
                const rows = cachedPayload?.data?.partisipasi_satker || [];
                document.querySelectorAll('.js-part-card').forEach((c) => c.classList.remove('is-active-filter'));
                card.classList.add('is-active-filter');

                if (act === 'all') {
                    renderPartisipasiTable(rows, 'all');
                    document.getElementById('tablePartisipasi')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (window.SmartToast) window.SmartToast.show('info', 'Menampilkan seluruh Satuan Kerja.');
                } else if (act === 'desember') {
                    renderPartisipasiTable(rows, 'desember');
                    document.getElementById('tablePartisipasi')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    if (window.SmartToast) window.SmartToast.show('success', 'Menampilkan Satker yang sudah melapor Desember.');
                } else if (act === 'compliance') {
                    openComplianceModal();
                }
            };
            card.addEventListener('click', handleCardAction);
            card.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    handleCardAction();
                }
            });
        });

        window.addEventListener('smart-theme-changed', () => {
            if (cachedPayload) {
                renderAllCharts(cachedPayload);
            }
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        initUiEvents();
        const urlSatker = new URLSearchParams(window.location.search).get('satker');
        const initialParams = urlSatker ? { kode_satker: urlSatker } : loadSavedFilterState();
        loadDashboard(initialParams);

        // Silent real-time E-Monev sync every 20s only when DB payload actually changes
        setInterval(() => {
            if (!document.hidden && !document.body.classList.contains('is-loading-data')) {
                loadDashboard(getFilterValues(), { silent: true });
            }
        }, 20000);
    });
})();
