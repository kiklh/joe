<?php
/**
 * 友情链接
 *
 * 在页面正文里每行写一个「名称 | 链接 | 描述 | 头像」，即可自动渲染成友链卡片；
 * 不写可用条目时，则直接显示页面正文。
 *
 * @package custom
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');
$mbLinks = mb_parse_links($this->content);
?>
<div class="mb-container mb-page">
    <header class="mb-page-head">
        <p class="mb-page-head__eyebrow">LINKS</p>
        <h1 class="mb-page-head__title"><?php $this->title(); ?></h1>
        <p class="mb-page-head__desc">
            <?php echo $mbLinks ? '共 ' . count($mbLinks) . ' 位朋友，按加入顺序排列。' : '一路同行的人。'; ?>
        </p>
    </header>

    <?php if ($mbLinks) : ?>
        <div class="mb-links">
            <?php foreach ($mbLinks as $link) : ?>
                <a class="mb-link-card" href="<?php echo mb_e($link['url']); ?>" target="_blank" rel="noopener nofollow">
                    <?php if ($link['avatar'] !== '') : ?>
                        <img class="mb-link-card__avatar" src="<?php echo mb_e($link['avatar']); ?>" alt="<?php echo mb_e($link['name']); ?>" loading="lazy" width="48" height="48">
                    <?php else : ?>
                        <span class="mb-link-card__avatar is-text" aria-hidden="true"><?php echo mb_e(mb_substr($link['name'], 0, 1, 'UTF-8')); ?></span>
                    <?php endif; ?>
                    <span class="mb-link-card__body">
                        <span class="mb-link-card__name"><?php echo mb_e($link['name']); ?><?php echo mb_icon('link'); ?></span>
                        <span class="mb-link-card__desc"><?php echo mb_e($link['desc'] !== '' ? $link['desc'] : parse_url($link['url'], PHP_URL_HOST)); ?></span>
                    </span>
                </a>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="mb-prose mb-page__prose">
            <?php $this->content(); ?>
        </div>
    <?php endif; ?>
</div>

<?php $this->need('partials/footer.php'); ?>
