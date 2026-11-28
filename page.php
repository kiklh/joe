<?php
/**
 * 独立页面
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');
?>
<div class="mb-container mb-layout mb-layout--single">
    <div class="mb-content">
        <?php mb_breadcrumb($this); ?>

        <article class="mb-post mb-page">
            <header class="mb-post__head">
                <h1 class="mb-post__title"><?php $this->title(); ?></h1>
                <div class="mb-post__meta">
                    <time datetime="<?php $this->date('c'); ?>">发布于 <?php $this->date('Y 年 n 月 j 日'); ?></time>
                    <?php if ($this->commentsNum > 0) : ?>
                        <span class="mb-post__dot" aria-hidden="true">·</span>
                        <a href="#comments"><?php $this->commentsNum('评论', '1 条评论', '%d 条评论'); ?></a>
                    <?php endif; ?>
                </div>
            </header>

            <div class="mb-prose" data-mb-prose>
                <?php $this->content(); ?>
            </div>
        </article>

        <?php $this->need('comments.php'); ?>
    </div>
</div>

<?php $this->need('partials/footer.php'); ?>
