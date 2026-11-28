<?php
/**
 * 文章页
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');

$mbCover = mb_cover($this);
list($mbContent, $mbToc) = mb_toc($this->content);
$mbShowToc = mb_on('showToc') && (string) $this->fields->hideToc !== '1' && count($mbToc) >= 2;
$mbRelated = mb_related_posts($this, (int) mb_opt('relatedCount', '3'));
$mbCopyright = mb_opt('copyright', '');
?>
<div class="mb-container mb-layout">
    <div class="mb-content">
        <?php mb_breadcrumb($this); ?>

        <article class="mb-post" itemscope itemtype="https://schema.org/BlogPosting">
            <header class="mb-post__head">
                <div class="mb-post__cats">
                    <?php $categories = $this->categories; ?>
                    <?php foreach ($categories as $category) : ?>
                        <a href="<?php echo mb_e($category['permalink']); ?>"><?php echo mb_e($category['name']); ?></a>
                    <?php endforeach; ?>
                </div>
                <h1 class="mb-post__title" itemprop="headline"><?php $this->title(); ?></h1>

                <div class="mb-post__meta">
                    <a class="mb-post__author" href="<?php $this->author->permalink(); ?>" itemprop="author" itemscope itemtype="https://schema.org/Person">
                        <img src="<?php echo mb_e(mb_avatar($this->author->mail, 80)); ?>" alt="<?php echo mb_e($this->author->screenName); ?>" width="36" height="36" loading="lazy" itemprop="image">
                        <span itemprop="name"><?php $this->author(); ?></span>
                    </a>
                    <span class="mb-post__dot" aria-hidden="true">·</span>
                    <time datetime="<?php $this->date('c'); ?>" itemprop="datePublished"><?php $this->date('Y 年 n 月 j 日'); ?></time>
                    <span class="mb-post__dot" aria-hidden="true">·</span>
                    <span><?php echo mb_reading_time($this->content); ?> 分钟读完</span>
                    <span class="mb-post__dot mb-post__words" aria-hidden="true">·</span>
                    <span class="mb-post__words"><?php echo number_format(mb_word_count($this->content)); ?> 字</span>
                </div>
            </header>

            <?php if ($mbCover !== '') : ?>
                <figure class="mb-post__cover">
                    <img src="<?php echo mb_e($mbCover); ?>" alt="<?php echo mb_e($this->title); ?>" itemprop="image">
                </figure>
            <?php endif; ?>

            <?php if ($mbShowToc) : ?>
                <?php mb_toc_html($mbToc); ?>
            <?php endif; ?>

            <div class="mb-prose" data-mb-prose itemprop="articleBody">
                <?php echo $mbContent; ?>
            </div>

            <?php if (!empty($this->tags)) : ?>
                <div class="mb-post__tags">
                    <?php echo mb_icon('tag'); ?>
                    <?php foreach ($this->tags as $tag) : ?>
                        <a href="<?php echo mb_e($tag['permalink']); ?>"><?php echo mb_e($tag['name']); ?></a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <?php if (trim((string) $mbCopyright) !== '') : ?>
                <div class="mb-copyright">
                    <?php
                    echo str_replace(
                        array('{author}', '{url}', '{title}', '{site}'),
                        array(
                            mb_e($this->author->screenName),
                            mb_e($this->permalink),
                            mb_e($this->title),
                            mb_e(mb_site_name()),
                        ),
                        $mbCopyright
                    );
                    ?>
                </div>
            <?php endif; ?>

            <div class="mb-post__tools">
                <button class="mb-btn mb-btn--ghost" type="button" data-mb-copy data-copy-text="<?php echo mb_e($this->permalink); ?>">
                    <?php echo mb_icon('link'); ?><span>复制链接</span>
                </button>
                <a class="mb-btn mb-btn--ghost" href="#comments"><?php echo mb_icon('comment'); ?>参与讨论</a>
            </div>

            <nav class="mb-neighbors" aria-label="相邻文章">
                <div class="mb-neighbor">
                    <span class="mb-neighbor__label"><?php echo mb_icon('left'); ?>上一篇</span>
                    <?php $this->thePrev('%s', '<span class="mb-neighbor__empty">已经是第一篇了</span>'); ?>
                </div>
                <div class="mb-neighbor mb-neighbor--next">
                    <span class="mb-neighbor__label">下一篇<?php echo mb_icon('right'); ?></span>
                    <?php $this->theNext('%s', '<span class="mb-neighbor__empty">已经是最新一篇了</span>'); ?>
                </div>
            </nav>
        </article>

        <?php if (!empty($mbRelated)) : ?>
            <section class="mb-section mb-related">
                <div class="mb-section__head">
                    <h2 class="mb-section__title">相关文章</h2>
                </div>
                <div class="mb-related__grid">
                    <?php foreach ($mbRelated as $item) : ?>
                        <a class="mb-related__item" href="<?php echo mb_e($item['url']); ?>">
                            <span class="mb-related__date"><?php echo mb_e($item['date']); ?></span>
                            <span class="mb-related__title"><?php echo mb_e($item['title']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </section>
        <?php endif; ?>

        <?php $this->need('comments.php'); ?>
    </div>

    <?php $this->need('partials/sidebar.php'); ?>
</div>

<?php $this->need('partials/footer.php'); ?>
