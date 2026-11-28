<?php
/**
 * 公共头部
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$mbMode = mb_color_mode();
$mbSiteName = mb_site_name();
$mbDesc = mb_site_desc();
$mbLogo = mb_opt('logo', '');
$mbFavicon = mb_opt('favicon', mb_asset('assets/img/favicon.svg'));
?>
<!DOCTYPE html>
<html lang="zh-CN" data-mode="<?php echo $mbMode; ?>">
<head>
    <meta charset="<?php $this->options->charset(); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <title><?php
        if ($this->is('post') || $this->is('page')) {
            $this->title();
            echo ' · ' . mb_e($mbSiteName);
        } elseif ($this->is('index')) {
            echo mb_e($mbSiteName);
            if (($slogan = mb_opt('siteSlogan', '')) !== '') {
                echo ' · ' . mb_e($slogan);
            }
        } else {
            $this->archiveTitle(array(
                'category' => '分类 %s',
                'search'   => '搜索 %s',
                'tag'      => '标签 %s',
                'author'   => '%s 的文章',
                'date'     => '%s 的文章',
            ), '', ' · ');
            echo mb_e($mbSiteName);
        }
    ?></title>
    <?php if ($this->is('post') || $this->is('page')) : ?>
        <meta name="description" content="<?php echo mb_e(mb_excerpt($this, 150)); ?>">
    <?php elseif ($mbDesc !== '') : ?>
        <meta name="description" content="<?php echo mb_e($mbDesc); ?>">
    <?php endif; ?>
    <?php if ($this->is('post') && !empty($this->tags)) : ?>
        <meta name="keywords" content="<?php echo mb_e(implode(',', array_map(function ($tag) {
            return $tag['name'];
        }, $this->tags))); ?>">
    <?php endif; ?>
    <link rel="icon" href="<?php echo mb_e($mbFavicon); ?>" type="image/svg+xml">
    <link rel="alternate" type="application/rss+xml" title="<?php echo mb_e($mbSiteName); ?> » Feed" href="<?php $this->options->feedUrl(); ?>">
    <link rel="stylesheet" href="<?php echo mb_asset('assets/css/theme.css'); ?>?v=<?php echo MB_VERSION; ?>">
    <style id="mb-tokens"><?php echo mb_theme_css(); ?></style>
    <script>
        (function () {
            var root = document.documentElement;
            var saved = null;
            try { saved = localStorage.getItem('mb-color-mode'); } catch (e) {}
            var mode = saved === 'dark' || saved === 'light'
                ? saved
                : (root.getAttribute('data-mode') === 'auto'
                    ? (window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
                    : root.getAttribute('data-mode'));
            root.setAttribute('data-theme', mode === 'dark' ? 'dark' : 'light');
        })();
    </script>
    <?php $this->header('description=&keywords='); ?>
    <?php mb_seo($this); ?>
    <?php if ($customHead = mb_opt('customHead', '')) : ?>
        <?php echo $customHead; ?>
    <?php endif; ?>
    <?php if ($analytics = mb_opt('analytics', '')) : ?>
        <?php echo $analytics; ?>
    <?php endif; ?>
</head>
<body class="mb-body<?php echo $this->is('post') || $this->is('page') ? ' is-single' : ''; ?>">
<a class="mb-skip" href="#main">跳到正文</a>

<?php if (mb_on('showProgress') && ($this->is('post') || $this->is('page'))) : ?>
    <div class="mb-progress" aria-hidden="true"><span data-mb-progress></span></div>
<?php endif; ?>

<header class="mb-header">
    <div class="mb-container mb-header__inner">
        <button class="mb-iconbtn mb-only-mobile" type="button" data-mb-menu aria-label="打开菜单" aria-expanded="false">
            <?php echo mb_icon('menu'); ?>
        </button>

        <a class="mb-brand" href="<?php $this->options->siteUrl(); ?>" rel="home">
            <?php if ($mbLogo !== '') : ?>
                <img src="<?php echo mb_e($mbLogo); ?>" alt="<?php echo mb_e($mbSiteName); ?>">
            <?php else : ?>
                <span class="mb-brand__mark" aria-hidden="true">墨</span>
                <span class="mb-brand__text">
                    <strong><?php echo mb_e($mbSiteName); ?></strong>
                    <em><?php echo mb_e(mb_opt('siteSlogan', 'MOBAI')); ?></em>
                </span>
            <?php endif; ?>
        </a>

        <nav class="mb-nav mb-only-desktop" aria-label="主导航">
            <?php mb_nav($this); ?>
        </nav>

        <div class="mb-actions">
            <button class="mb-iconbtn" type="button" data-mb-search aria-label="搜索">
                <?php echo mb_icon('search'); ?>
            </button>
            <button class="mb-iconbtn mb-theme-toggle" type="button" data-mb-theme aria-label="切换深浅配色">
                <span class="mb-theme-toggle__sun"><?php echo mb_icon('sun'); ?></span>
                <span class="mb-theme-toggle__moon"><?php echo mb_icon('moon'); ?></span>
            </button>
        </div>
    </div>
</header>

<aside class="mb-drawer" id="mb-drawer" aria-hidden="true" aria-label="移动端菜单">
    <div class="mb-drawer__head">
        <span><?php echo mb_e($mbSiteName); ?></span>
        <button class="mb-iconbtn" type="button" data-mb-close aria-label="关闭菜单"><?php echo mb_icon('close'); ?></button>
    </div>
    <div class="mb-drawer__search"><?php mb_search_form($this, 'mb-search mb-search--drawer'); ?></div>
    <nav class="mb-drawer__nav" aria-label="页面导航">
        <?php mb_nav($this); ?>
    </nav>
    <div class="mb-drawer__cats">
        <p class="mb-drawer__label">分类</p>
        <div class="mb-chips"><?php mb_categories($this); ?></div>
    </div>
    <div class="mb-drawer__foot">
        <?php foreach (mb_socials() as $social) : ?>
            <a href="<?php echo mb_e($social['url']); ?>" target="_blank" rel="noopener">
                <?php echo mb_icon($social['icon']); ?><span><?php echo mb_e($social['name']); ?></span>
            </a>
        <?php endforeach; ?>
    </div>
</aside>
<div class="mb-mask" data-mb-close hidden></div>

<dialog class="mb-dialog" id="mb-search-dialog" aria-label="搜索">
    <form class="mb-dialog__form" method="post" action="<?php $this->options->siteUrl(); ?>" role="search">
        <div class="mb-dialog__field">
            <?php echo mb_icon('search'); ?>
            <input type="text" name="s" placeholder="输入关键词，回车搜索" autocomplete="off" aria-label="搜索关键词">
            <button class="mb-iconbtn" type="button" data-mb-close aria-label="关闭"><?php echo mb_icon('close'); ?></button>
        </div>
    </form>
    <?php
    $mbTags = $this->widget('Widget_Metas_Tag_Cloud', array('sort' => 'count', 'ignoreZeroCount' => true, 'desc' => true, 'limit' => 12));
    if ($mbTags->have()) :
    ?>
        <div class="mb-dialog__tags">
            <p>热门标签</p>
            <div class="mb-chips">
                <?php while ($mbTags->next()) : ?>
                    <a class="mb-chip" href="<?php $mbTags->permalink(); ?>"><?php $mbTags->name(); ?></a>
                <?php endwhile; ?>
            </div>
        </div>
    <?php endif; ?>
</dialog>

<main class="mb-main" id="main">
