<?php
/**
 * 404 页面
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');
?>
<div class="mb-container mb-404">
    <p class="mb-404__code" aria-hidden="true">404</p>
    <h1 class="mb-404__title">这一页走丢了</h1>
    <p class="mb-404__desc">你要找的内容可能已被移动、删除，或者从来没有存在过。</p>

    <div class="mb-404__search"><?php mb_search_form($this, 'mb-search mb-search--inline'); ?></div>

    <div class="mb-404__links">
        <a class="mb-btn" href="<?php $this->options->siteUrl(); ?>"><?php echo mb_icon('home'); ?>回到首页</a>
    </div>

    <div class="mb-404__recent">
        <p class="mb-404__label">或者看看这些</p>
        <?php $this->widget('Widget_Contents_Post_Recent', 'pageSize=5')->to($recent); ?>
        <ol class="mb-recent">
            <?php while ($recent->next()) : ?>
                <li>
                    <a href="<?php $recent->permalink(); ?>"><?php $recent->title(); ?></a>
                    <time datetime="<?php $recent->date('c'); ?>"><?php $recent->date('m-d'); ?></time>
                </li>
            <?php endwhile; ?>
        </ol>
    </div>
</div>

<?php $this->need('partials/footer.php'); ?>
