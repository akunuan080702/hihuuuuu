/**
 * Theme & Sidebar Manager (Light / Midnight Dark / True AMOLED Black)
 */
(function () {
    'use strict';

    const STORAGE_KEY = 'smart_dashboard_theme';
    const VALID_THEMES = ['light', 'dark', 'amoled'];

    function getCurrentTheme() {
        const attr = document.documentElement.getAttribute('data-theme');
        return VALID_THEMES.includes(attr) ? attr : 'light';
    }

    function updateSwitcherUI(theme) {
        document.querySelectorAll('.theme-pill-btn[data-theme-value]').forEach((btn) => {
            const isActive = btn.getAttribute('data-theme-value') === theme;
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });
    }

    function applyTheme(theme) {
        const safeTheme = VALID_THEMES.includes(theme) ? theme : 'light';
        document.documentElement.setAttribute('data-theme', safeTheme);
        try {
            localStorage.setItem(STORAGE_KEY, safeTheme);
        } catch (_e) {
            // ignore storage errors
        }
        updateSwitcherUI(safeTheme);
        window.dispatchEvent(new CustomEvent('smart-theme-changed', { detail: { theme: safeTheme } }));
    }

    // Apply saved theme immediately to avoid flash
    let initialTheme = 'light';
    try {
        const saved = localStorage.getItem(STORAGE_KEY);
        if (VALID_THEMES.includes(saved)) {
            initialTheme = saved;
        }
    } catch (_e) {
        initialTheme = 'light';
    }
    document.documentElement.setAttribute('data-theme', initialTheme);

    document.addEventListener('DOMContentLoaded', () => {
        updateSwitcherUI(getCurrentTheme());

        document.querySelectorAll('.theme-pill-btn[data-theme-value]').forEach((btn) => {
            btn.addEventListener('click', () => {
                applyTheme(btn.getAttribute('data-theme-value'));
            });
        });

        const btnSidebar = document.getElementById('btnSidebarToggle');
        if (btnSidebar) {
            btnSidebar.addEventListener('click', () => {
                const expanded = document.body.classList.toggle('sidebar-expanded');
                btnSidebar.setAttribute('aria-expanded', expanded ? 'true' : 'false');
            });
        }

        const backdrop = document.getElementById('sidebarBackdrop');
        if (backdrop) {
            backdrop.addEventListener('click', () => {
                document.body.classList.remove('sidebar-expanded');
                if (btnSidebar) btnSidebar.setAttribute('aria-expanded', 'false');
            });
        }

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.body.classList.contains('sidebar-expanded')) {
                document.body.classList.remove('sidebar-expanded');
                if (btnSidebar) btnSidebar.setAttribute('aria-expanded', 'false');
            }
        });

        // Interactive click ripple & bounce animations across all views
        const RIPPLE_SELECTOR = [
            '.sidebar-nav-link',
            '.sidebar-brand',
            '.kpi-strip-card',
            '.btn-excel-luxury',
            '.btn-primary-luxury',
            '.btn',
            '.user-menu-btn',
            '.dropdown-item',
            '.theme-pill-btn',
            '.btn-sidebar-toggle',
            '.nav-tabs-luxury .nav-link',
            '.page-link',
            '.btn-scroll-top',
            '.excel-dropzone'
        ].join(', ');

        const LOGO_SELECTOR = '.sidebar-emblem-circle, .hero-logo-box, .login-logo, .brand-icon';

        function spawnRipple(target, clientX, clientY) {
            const rect = target.getBoundingClientRect();
            const size = Math.max(rect.width, rect.height);
            const ripple = document.createElement('span');
            ripple.className = 'click-ripple';
            ripple.style.width = `${size}px`;
            ripple.style.height = `${size}px`;
            ripple.style.left = `${(clientX || (rect.left + rect.width / 2)) - rect.left - size / 2}px`;
            ripple.style.top = `${(clientY || (rect.top + rect.height / 2)) - rect.top - size / 2}px`;
            target.appendChild(ripple);
            window.setTimeout(() => ripple.remove(), 550);
        }

        function triggerBounce(el, className, durationMs) {
            el.classList.remove(className);
            void el.offsetWidth; // restart CSS animation cleanly
            el.classList.add(className);
            window.setTimeout(() => el.classList.remove(className), durationMs);
        }

        document.addEventListener('pointerdown', (e) => {
            const logoEl = e.target.closest(LOGO_SELECTOR);
            if (logoEl) {
                triggerBounce(logoEl, 'is-logo-popping', 550);
            }

            const rippleTarget = e.target.closest(RIPPLE_SELECTOR);
            if (rippleTarget && !rippleTarget.disabled) {
                spawnRipple(rippleTarget, e.clientX, e.clientY);
                triggerBounce(rippleTarget, 'is-click-bouncing', 340);
            }
        });

        // Smooth mini-transition & close sidebar drawer when navigating between separate pages
        document.addEventListener('click', (e) => {
            if (e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.button !== 0) {
                return;
            }
            const link = e.target.closest('a.sidebar-nav-link, a.sidebar-brand, a.btn-excel-luxury, a.btn-primary-luxury, a.page-nav-link, .kpi-strip-card');
            if (!link) return;
            const anchor = link.tagName === 'A' ? link : link.closest('a');
            if (!anchor) return;

            const href = anchor.getAttribute('href') || '';
            if (!href || href.startsWith('#') || anchor.getAttribute('target') === '_blank') {
                return;
            }

            e.preventDefault();
            document.body.classList.remove('sidebar-expanded');
            document.body.classList.add('page-leaving');
            window.setTimeout(() => {
                window.location.href = anchor.href;
            }, 170);
        });

        // Back button (floating dock)
        document.querySelectorAll('.js-page-back').forEach((btnBack) => {
            btnBack.addEventListener('click', () => {
                document.body.classList.add('page-leaving');
                window.setTimeout(() => {
                    const homeFallback = document.querySelector('meta[name="dashboard-home-url"]')?.getAttribute('content') || 'index.php';
                    const hasSameOriginReferrer = document.referrer
                        && document.referrer.startsWith(window.location.origin)
                        && document.referrer !== window.location.href;
                    if (hasSameOriginReferrer && window.history.length > 1) {
                        window.history.back();
                    } else {
                        window.location.href = homeFallback;
                    }
                }, 150);
            });
        });

        // Live Clock in Hero Banner
        const clockEl = document.getElementById('liveClockPill');
        if (clockEl) {
            const updateClock = () => {
                const now = new Date();
                const datePart = now.toLocaleDateString('id-ID', {
                    weekday: 'short', day: '2-digit', month: 'short', year: 'numeric'
                });
                const timePart = now.toLocaleTimeString('id-ID', {
                    hour: '2-digit', minute: '2-digit', second: '2-digit'
                });
                clockEl.textContent = `${datePart} · ${timePart} WIB`;
            };
            updateClock();
            window.setInterval(updateClock, 1000);
        }

        // Scroll-to-Top & Top Scroll Progress Bar
        const btnTop = document.getElementById('btnScrollTop');
        const scrollBar = document.getElementById('scrollProgressBar');
        const syncScroll = () => {
            if (btnTop) btnTop.classList.toggle('is-visible', window.scrollY > 240);
            if (scrollBar) {
                const max = document.documentElement.scrollHeight - window.innerHeight;
                const pct = max > 0 ? Math.min(100, Math.max(0, (window.scrollY / max) * 100)) : 0;
                scrollBar.style.width = `${pct.toFixed(1)}%`;
            }
        };
        window.addEventListener('scroll', syncScroll, { passive: true });
        syncScroll();

        if (btnTop) {
            btnTop.addEventListener('click', () => {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            });
        }

        // Fullscreen Mode Toggle
        const btnFull = document.getElementById('btnToggleFullscreen');
        if (btnFull) {
            const updateFsIcon = () => {
                const isFs = Boolean(document.fullscreenElement);
                btnFull.innerHTML = isFs
                    ? '<i class="bi bi-fullscreen-exit me-2 text-info"></i>Keluar Layar Penuh'
                    : '<i class="bi bi-arrows-fullscreen me-2 text-info"></i>Mode Layar Penuh';
                btnFull.title = isFs ? 'Keluar Layar Penuh' : 'Mode Layar Penuh';
            };
            btnFull.addEventListener('click', () => {
                if (!document.fullscreenElement) {
                    document.documentElement.requestFullscreen?.().catch(() => {});
                } else {
                    document.exitFullscreen?.().catch(() => {});
                }
            });
            document.addEventListener('fullscreenchange', updateFsIcon);
        }

        // Quick Command Search (Ctrl+K)
        const quickModalEl = document.getElementById('quickNavModal');
        const btnQuick = document.getElementById('btnQuickNav');
        const quickInput = document.getElementById('quickNavInput');
        if (quickModalEl && typeof bootstrap !== 'undefined') {
            const quickModal = new bootstrap.Modal(quickModalEl);
            if (btnQuick) {
                btnQuick.addEventListener('click', () => quickModal.show());
            }
            document.addEventListener('keydown', (e) => {
                if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
                    e.preventDefault();
                    quickModal.show();
                }
            });
            quickModalEl.addEventListener('shown.bs.modal', () => {
                if (quickInput) {
                    quickInput.value = '';
                    quickInput.dispatchEvent(new Event('input'));
                    quickInput.focus();
                }
            });
            if (quickInput) {
                quickInput.addEventListener('input', () => {
                    const q = quickInput.value.trim().toLowerCase();
                    document.querySelectorAll('#quickNavList .quick-nav-item').forEach((item) => {
                        const hay = item.getAttribute('data-q') || '';
                        item.style.display = (q === '' || hay.includes(q)) ? 'flex' : 'none';
                    });
                });
            }
        }

        // Keep session active while dashboard tab stays open
        const pingUrl = document.querySelector('meta[name="session-ping-url"]')?.getAttribute('content');
        if (pingUrl) {
            window.setInterval(() => {
                fetch(pingUrl, { credentials: 'same-origin' }).catch(() => {});
            }, 10 * 60 * 1000);
        }
    });

    function showToast(type, message) {
        const container = document.getElementById('smartToastContainer');
        if (!container) return;

        const icons = {
            success: 'bi-check-circle-fill text-success',
            info: 'bi-info-circle-fill text-primary',
            warning: 'bi-exclamation-triangle-fill text-warning',
            danger: 'bi-x-circle-fill text-danger'
        };
        const safeType = icons[type] ? type : 'info';

        const toast = document.createElement('div');
        toast.className = `smart-toast smart-toast-${safeType}`;
        const icon = document.createElement('i');
        icon.className = `bi ${icons[safeType]} fs-6`;
        const text = document.createElement('span');
        text.textContent = message;
        toast.appendChild(icon);
        toast.appendChild(text);
        container.appendChild(toast);

        window.setTimeout(() => {
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(12px)';
            toast.style.transition = 'all 0.2s ease';
            window.setTimeout(() => toast.remove(), 220);
        }, 3200);
    }

    window.SmartToast = { show: showToast };

    window.SmartTheme = {
        get: getCurrentTheme,
        apply: applyTheme
    };
})();
