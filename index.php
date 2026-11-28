<?php
/**
 * 墨白 Mobai
 *
 * 为长文阅读而生的 Typecho 双栏主题：留白、克制、无外部依赖。
 * 启用后即可运行，所有布局与配色都可以在「控制台 - 外观 - 设置外观」中调整。
 *
 * @package Mobai
 * @author kiklh
 * @version 1.0.0
 * @link https://github.com/kiklh/joe
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');

$mbFeatured = mb_featured_post(mb_opt('stickyCid', '0'));
?>

<?php if (mb_on('heroEnable')) : ?>
    <section class="mb-hero"<?php if ($heroImage = mb_opt('heroImage', '')) : ?> style="--mb-hero-image:url('<?php echo mb_e($heroImage); ?>')"<?php endif; ?>>
        <div class="mb-hero__grain" aria-hidden="true"></div>
        <div class="mb-hero__deco" aria-hidden="true">
            <svg viewBox="0 0 420 420" fill="none" aria-hidden="true">
                <circle cx="210" cy="210" r="196" stroke="currentColor" stroke-opacity=".16"/>
                <circle cx="210" cy="210" r="150" stroke="currentColor" stroke-opacity=".12" stroke-dasharray="2 7"/>
                <circle cx="210" cy="210" r="96" stroke="currentColor" stroke-opacity=".18"/>
                <circle cx="210" cy="114" r="6" fill="currentColor" fill-opacity=".55"/>
                <path d="M210 14v52M210 354v52M14 210h52M354 210h52" stroke="currentColor" stroke-opacity=".2" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="mb-container mb-hero__inner">
            <p class="mb-hero__eyebrow">
                <span class="mb-hero__dot" aria-hidden="true"></span>
                <?php echo date('Y'); ?> · <?php echo mb_e(mb_opt('siteSlogan', 'MOBAI')); ?>
            </p>
            <h1 class="mb-hero__title"><?php echo mb_e(mb_opt('heroTitle', mb_site_name())); ?></h1>
            <?php if ($heroDesc = mb_opt('heroDesc', mb_site_desc())) : ?>
                <p class="mb-hero__desc"><?php echo mb_e($heroDesc); ?></p>
            <?php endif; ?>
            <div class="mb-hero__stats">
                <?php $this->widget('Widget_Stat')->to($stat); ?>
                <span><b><?php echo number_format((int) $stat->publishedPostsNum); ?></b> 篇文章</span>
                <span class="mb-hero__sep" aria-hidden="true"></span>
                <span><b><?php echo number_format((int) $stat->publishedCommentsNum); ?></b> 条评论</span>
            </div>
        </div>
    </section>
<?php endif; ?>

<div class="mb-container mb-layout">
    <div class="mb-content">
        <?php if ($mbFeatured) : ?>
            <article class="mb-featured">
                <?php if ($mbFeatured['cover'] !== '') : ?>
                    <a class="mb-featured__cover" href="<?php echo mb_e($mbFeatured['url']); ?>" tabindex="-1" aria-hidden="true">
                        <img src="<?php echo mb_e($mbFeatured['cover']); ?>" alt="<?php echo mb_e($mbFeatured['title']); ?>" loading="eager" decoding="async">
                    </a>
                <?php endif; ?>
                <div class="mb-featured__body">
                    <span class="mb-featured__tag"><?php echo mb_icon('hash'); ?>置顶</span>
                    <h2 class="mb-featured__title">
                        <a href="<?php echo mb_e($mbFeatured['url']); ?>"><?php echo mb_e($mbFeatured['title']); ?></a>
                    </h2>
                    <p class="mb-featured__excerpt"><?php echo mb_e($mbFeatured['excerpt']); ?></p>
                    <div class="mb-meta">
                        <time datetime="<?php echo mb_e($mbFeatured['date']); ?>"><?php echo mb_e($mbFeatured['date']); ?></time>
                        <span class="mb-meta__item"><?php echo mb_icon('clock'); ?><?php echo (int) $mbFeatured['reading']; ?> 分钟</span>
                    </div>
                </div>
            </article>
        <?php endif; ?>

        <section class="mb-section">
            <div class="mb-section__head">
                <h2 class="mb-section__title">最新文章</h2>
                <a class="mb-section__more" href="<?php $this->options->feedUrl(); ?>">
                    <?php echo mb_icon('rss'); ?>订阅
                </a>
            </div>

            <div class="mb-list">
                <?php if ($this->have()) : ?>
                    <?php while ($this->next()) : ?>
                        <?php if ($mbFeatured && (int) $this->cid === (int) $mbFeatured['cid']) : ?>
                            <?php continue; ?>
                        <?php endif; ?>
                        <?php $this->need('partials/card.php'); ?>
                    <?php endwhile; ?>
                <?php else : ?>
                    <div class="mb-empty">
                        <p class="mb-empty__title">这里还很安静</p>
                        <p>还没有发布任何文章，去后台写第一篇吧。</p>
                        <a class="mb-btn" href="<?php Helper::options()->adminUrl('write-post.php'); ?>">写文章</a>
                    </div>
                <?php endif; ?>
            </div>

            <?php mb_pagination($this); ?>
        </section>
    </div>

    <?php $this->need('partials/sidebar.php'); ?>
</div>

<?php $this->need('partials/footer.php'); ?>
