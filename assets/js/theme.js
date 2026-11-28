/**
 * 墨白 Mobai · 前端交互
 * 原生 JS，无任何依赖。所有功能都做了能力检测，缺失时静默降级。
 */
(function () {
    'use strict';

    var root = document.documentElement;
    var body = document.body;

    /* ---------- 配色切换 ---------- */
    function currentTheme() {
        return root.getAttribute('data-theme') === 'dark' ? 'dark' : 'light';
    }

    function applyTheme(theme) {
        root.setAttribute('data-theme', theme);
        try {
            localStorage.setItem('mb-color-mode', theme);
        } catch (e) { /* 隐私模式下忽略 */ }
        document.dispatchEvent(new CustomEvent('mb:themechange', { detail: theme }));
    }

    var toggle = document.querySelector('[data-mb-theme]');
    if (toggle) {
        toggle.setAttribute('aria-pressed', currentTheme() === 'dark' ? 'true' : 'false');
        toggle.addEventListener('click', function () {
            var next = currentTheme() === 'dark' ? 'light' : 'dark';
            applyTheme(next);
            toggle.setAttribute('aria-pressed', next === 'dark' ? 'true' : 'false');
        });
    }

    /* 系统配色变化时，未手动选择过的访客跟随系统 */
    if (window.matchMedia) {
        var scheme = window.matchMedia('(prefers-color-scheme: dark)');
        var onChange = function (event) {
            var saved = null;
            try {
                saved = localStorage.getItem('mb-color-mode');
            } catch (e) { /* ignore */ }
            if (!saved) {
                root.setAttribute('data-theme', event.matches ? 'dark' : 'light');
            }
        };
        if (scheme.addEventListener) {
            scheme.addEventListener('change', onChange);
        }
    }

    /* ---------- 移动端抽屉 ---------- */
    var drawer = document.querySelector('.mb-drawer');
    var mask = document.querySelector('.mb-mask');
    var menuBtn = document.querySelector('[data-mb-menu]');

    function openDrawer() {
        if (!drawer) return;
        drawer.classList.add('is-open');
        drawer.setAttribute('aria-hidden', 'false');
        if (mask) {
            mask.hidden = false;
            requestAnimationFrame(function () {
                mask.classList.add('is-open');
            });
        }
        body.style.overflow = 'hidden';
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'true');
    }

    function closeDrawer() {
        if (!drawer) return;
        drawer.classList.remove('is-open');
        drawer.setAttribute('aria-hidden', 'true');
        if (mask) {
            mask.classList.remove('is-open');
            setTimeout(function () {
                mask.hidden = true;
            }, 220);
        }
        body.style.overflow = '';
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
    }

    if (menuBtn) {
        menuBtn.addEventListener('click', openDrawer);
    }

    document.querySelectorAll('[data-mb-close]').forEach(function (el) {
        el.addEventListener('click', function () {
            if (el.closest('.mb-dialog')) {
                var dialog = el.closest('.mb-dialog');
                if (typeof dialog.close === 'function') dialog.close();
                return;
            }
            closeDrawer();
        });
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDrawer();
        }
    });

    /* ---------- 搜索弹层 ---------- */
    var searchDialog = document.getElementById('mb-search-dialog');
    var searchBtn = document.querySelector('[data-mb-search]');

    if (searchBtn && searchDialog) {
        searchBtn.addEventListener('click', function () {
            if (typeof searchDialog.showModal === 'function') {
                searchDialog.showModal();
            } else {
                searchDialog.setAttribute('open', 'open');
                searchDialog.classList.add('is-fallback');
            }
            var input = searchDialog.querySelector('input[name="s"]');
            if (input) {
                setTimeout(function () {
                    input.focus();
                }, 30);
            }
        });

        searchDialog.addEventListener('click', function (event) {
            if (event.target === searchDialog) {
                if (typeof searchDialog.close === 'function') {
                    searchDialog.close();
                } else {
                    searchDialog.removeAttribute('open');
                }
            }
        });
    }

    /* ---------- 阅读进度 ---------- */
    var progress = document.querySelector('[data-mb-progress]');
    if (progress) {
        var updateProgress = function () {
            var height = document.documentElement.scrollHeight - window.innerHeight;
            var ratio = height > 0 ? (window.scrollY / height) * 100 : 0;
            progress.style.width = Math.min(100, Math.max(0, ratio)) + '%';
        };
        updateProgress();
        window.addEventListener('scroll', updateProgress, { passive: true });
        window.addEventListener('resize', updateProgress);
    }

    /* ---------- 回到顶部 ---------- */
    var toTop = document.querySelector('[data-mb-top]');
    if (toTop) {
        var checkScroll = function () {
            toTop.classList.toggle('is-visible', window.scrollY > 640);
        };
        checkScroll();
        window.addEventListener('scroll', checkScroll, { passive: true });
        toTop.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ---------- 复制链接 ---------- */
    document.querySelectorAll('[data-mb-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy-text') || window.location.href;
            var label = btn.querySelector('span');
            var done = function () {
                if (label) {
                    var origin = label.textContent;
                    label.textContent = '已复制';
                    btn.classList.add('is-done');
                    setTimeout(function () {
                        label.textContent = origin;
                        btn.classList.remove('is-done');
                    }, 1800);
                }
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(done, function () {});
            } else {
                var area = document.createElement('textarea');
                area.value = text;
                area.style.position = 'fixed';
                area.style.opacity = '0';
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy');
                    done();
                } catch (e) { /* ignore */ }
                document.body.removeChild(area);
            }
        });
    });

    /* ---------- 目录滚动高亮 ---------- */
    var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.mb-toc__item a'));
    var prose = document.querySelector('[data-mb-prose]');
    if (tocLinks.length && prose) {
        var headings = tocLinks.map(function (link) {
            var id = decodeURIComponent(link.getAttribute('href').slice(1));
            return document.getElementById(id);
        }).filter(Boolean);

        if ('IntersectionObserver' in window && headings.length) {
            var visible = new Set();
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        visible.add(entry.target.id);
                    } else {
                        visible.delete(entry.target.id);
                    }
                });
                var activeId = null;
                headings.forEach(function (heading) {
                    if (!activeId && visible.has(heading.id)) {
                        activeId = heading.id;
                    }
                });
                if (!activeId && headings.length) {
                    var offset = window.scrollY + 120;
                    headings.forEach(function (heading) {
                        if (heading.offsetTop <= offset) activeId = heading.id;
                    });
                }
                tocLinks.forEach(function (link) {
                    var isCurrent = link.getAttribute('href') === '#' + activeId;
                    link.parentNode.classList.toggle('is-current', isCurrent);
                });
            }, { rootMargin: '-96px 0px -70% 0px', threshold: 0 });

            headings.forEach(function (heading) {
                observer.observe(heading);
            });
        }

        var tocBox = document.querySelector('.mb-toc');
        if (tocBox && window.matchMedia('(max-width: 760px)').matches) {
            tocBox.removeAttribute('open');
        }
    }

    /* ---------- 图片灯箱 ---------- */
    var supportsDialog = typeof HTMLDialogElement === 'function' && !!HTMLDialogElement.prototype.showModal;
    if (prose && supportsDialog && body.classList.contains('is-single')) {
        var lightbox = document.createElement('dialog');
        lightbox.className = 'mb-lightbox';
        lightbox.innerHTML = '<button class="mb-lightbox__close" type="button" aria-label="关闭">&times;</button><img alt="">';
        document.body.appendChild(lightbox);

        var lightImg = lightbox.querySelector('img');
        var closeBtn = lightbox.querySelector('.mb-lightbox__close');
        var closeLightbox = function () {
            lightbox.close();
        };

        prose.querySelectorAll('img').forEach(function (img) {
            img.style.cursor = 'zoom-in';
            img.addEventListener('click', function () {
                if (img.closest('a')) return;
                lightImg.src = img.currentSrc || img.src;
                lightImg.alt = img.alt || '';
                lightbox.showModal();
            });
        });

        closeBtn.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', function (event) {
            if (event.target === lightbox) closeLightbox();
        });
    }

    /* ---------- 宽表格横向滚动 ---------- */
    if (prose) {
        prose.querySelectorAll('table').forEach(function (table) {
            if (table.parentNode.classList.contains('mb-table-wrap')) return;
            var wrap = document.createElement('div');
            wrap.className = 'mb-table-wrap';
            table.parentNode.insertBefore(wrap, table);
            wrap.appendChild(table);
        });
    }

    /* ---------- 代码块：语言标记与复制 ---------- */
    document.querySelectorAll('[data-mb-prose] pre').forEach(function (pre) {
        var code = pre.querySelector('code');
        if (!code) return;

        var lang = '';
        var match = (code.className || '').match(/(?:language|lang)-([a-z0-9+#]+)/i);
        if (match) {
            lang = match[1].toLowerCase();
            pre.setAttribute('data-lang', lang);
        } else {
            pre.removeAttribute('data-lang');
        }

        var btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'mb-copy-code';
        btn.textContent = '复制';
        btn.addEventListener('click', function () {
            var text = code.innerText;
            var finish = function () {
                btn.textContent = '已复制';
                btn.classList.add('is-done');
                setTimeout(function () {
                    btn.textContent = '复制';
                    btn.classList.remove('is-done');
                }, 1600);
            };
            if (navigator.clipboard && navigator.clipboard.writeText) {
                navigator.clipboard.writeText(text).then(finish, function () {});
            } else {
                var area = document.createElement('textarea');
                area.value = text;
                document.body.appendChild(area);
                area.select();
                try {
                    document.execCommand('copy');
                    finish();
                } catch (e) { /* ignore */ }
                document.body.removeChild(area);
            }
        });
        pre.appendChild(btn);
    });

    /* ---------- 站内锚点平滑滚动（补偿吸顶头部） ---------- */
    document.addEventListener('click', function (event) {
        var link = event.target.closest('a[href^="#"]');
        if (!link) return;
        var id = link.getAttribute('href');
        if (!id || id === '#' || id.length < 2) return;
        var target = document.getElementById(decodeURIComponent(id.slice(1)));
        if (!target) return;
        event.preventDefault();
        var top = target.getBoundingClientRect().top + window.scrollY - 88;
        window.scrollTo({ top: top, behavior: 'smooth' });
        if (history.replaceState) {
            history.replaceState(null, '', id);
        }
    });
})();
