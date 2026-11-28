/**
 * 墨白 Mobai · 后台设置面板增强
 *
 * 只做三件事：
 * 1. 给设置项插入分组标题，让二十多项设置不再是一根长条；
 * 2. 顶部导航可跳转到分组；
 * 3. 主题色增加取色器，底部悬浮保存按钮。
 */
(function () {
    'use strict';

    var GROUPS = [
        { key: 'basic', title: '基础信息', desc: '站点名称、Logo、备案号与统计代码' },
        { key: 'appearance', title: '外观风格', desc: '强调色、深浅配色、圆角与字号' },
        { key: 'home', title: '首页', desc: '头图、置顶文章与列表形态' },
        { key: 'post', title: '文章页', desc: '目录、进度条、代码高亮与版权' },
        { key: 'sidebar', title: '侧栏', desc: '博主名片、模块开关与社交链接' },
        { key: 'advanced', title: '高级', desc: '头像源、自定义 CSS 与注入代码' }
    ];

    var MAP = {
        siteName: 'basic', siteDesc: 'basic', siteSlogan: 'basic', logo: 'basic', favicon: 'basic',
        icp: 'basic', footerText: 'basic', analytics: 'basic',
        accentColor: 'appearance', colorMode: 'appearance', headingFont: 'appearance',
        radius: 'appearance', contentWidth: 'appearance', fontSize: 'appearance',
        heroEnable: 'home', heroTitle: 'home', heroDesc: 'home', heroImage: 'home',
        stickyCid: 'home', cardCover: 'home', excerptLen: 'home',
        showToc: 'post', showProgress: 'post', codeHighlight: 'post', lightbox: 'post',
        copyright: 'post', relatedCount: 'post',
        showAuthor: 'sidebar', authorName: 'sidebar', authorAvatar: 'sidebar', authorBio: 'sidebar',
        socialLinks: 'sidebar', sidebarModules: 'sidebar', sidebarCustom: 'sidebar',
        avatarSource: 'advanced', avatarMirror: 'advanced', customCss: 'advanced',
        customHead: 'advanced', customFoot: 'advanced'
    };

    function ready(fn) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fn);
        } else {
            fn();
        }
    }

    ready(function () {
        var form = document.querySelector('form[action*="options-theme"]') || document.querySelector('.typecho-page-main form');
        if (!form) return;

        var options = Array.prototype.slice.call(form.querySelectorAll('ul[id^="typecho-option-item-"]'));
        if (!options.length) return;

        var anchors = {};
        var lastKey = null;

        GROUPS.forEach(function (group) {
            var first = null;

            options.forEach(function (item) {
                var input = item.querySelector('[name]');
                if (!input) return;
                if (MAP[input.name] !== group.key) return;
                if (!first) first = item;
            });

            if (!first) return;

            var heading = document.createElement('div');
            heading.className = 'mb-group';
            heading.id = 'mb-group-' + group.key;
            heading.innerHTML = '<span>' + group.title + '</span><small>' + group.desc + '</small>';
            first.parentNode.insertBefore(heading, first);
            anchors[group.key] = heading;
        });

        /* 顶部导航跳转 */
        var nav = document.querySelector('[data-mb-nav]');
        if (nav) {
            var buttons = Array.prototype.slice.call(nav.querySelectorAll('button'));
            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    var key = button.getAttribute('data-target');
                    buttons.forEach(function (item) {
                        item.classList.toggle('is-active', item === button);
                    });
                    var target = anchors[key];
                    if (target) {
                        var top = target.getBoundingClientRect().top + window.scrollY - 60;
                        window.scrollTo({ top: top, behavior: 'smooth' });
                    }
                });
            });

            /* 滚动时同步高亮 */
            if ('IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function (entries) {
                    entries.forEach(function (entry) {
                        if (!entry.isIntersecting) return;
                        var key = entry.target.id.replace('mb-group-', '');
                        buttons.forEach(function (item) {
                            item.classList.toggle('is-active', item.getAttribute('data-target') === key);
                        });
                    });
                }, { rootMargin: '-80px 0px -70% 0px' });

                Object.keys(anchors).forEach(function (key) {
                    observer.observe(anchors[key]);
                });
            }
        }

        /* 主题色取色器 */
        var colorInput = form.querySelector('[name="accentColor"]');
        if (colorInput && !colorInput.hasAttribute('data-mb-color')) {
            var picker = document.createElement('input');
            picker.type = 'color';
            picker.className = 'mb-color-picker';
            picker.value = /^#[0-9a-f]{6}$/i.test(colorInput.value) ? colorInput.value : '#1f6f68';
            picker.setAttribute('aria-label', '选择主题色');
            colorInput.setAttribute('data-mb-color', '1');
            colorInput.parentNode.insertBefore(picker, colorInput.nextSibling);

            picker.addEventListener('input', function () {
                colorInput.value = picker.value;
            });
            colorInput.addEventListener('input', function () {
                if (/^#[0-9a-f]{6}$/i.test(colorInput.value)) {
                    picker.value = colorInput.value;
                }
            });
        }

        /* 悬浮保存条 */
        var submit = form.querySelector('button[type="submit"], input[type="submit"]');
        if (submit) {
            var bar = document.createElement('div');
            bar.className = 'mb-savebar';
            bar.innerHTML = '<span>修改后记得保存</span><button type="button" class="btn primary">保存设置</button>';
            document.body.appendChild(bar);
            bar.querySelector('button').addEventListener('click', function () {
                if (typeof form.requestSubmit === 'function') {
                    form.requestSubmit(submit);
                } else {
                    submit.click();
                }
            });
            window.addEventListener('scroll', function () {
                bar.classList.toggle('is-visible', window.scrollY > 260);
            }, { passive: true });
        }
    });
})();
