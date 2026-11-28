<?php
/**
 * 文章归档
 *
 * 按年份倒序罗列全部文章，适合放在导航里做一个「归档」入口。
 *
 * @package custom
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');
$mbArchives = mb_archives();
$mbTotal = 0;
foreach ($mbArchives as $group) {
    $mbTotal += count($group);
}
?>
<div class="mb-container mb-page">
    <header class="mb-page-head">
        <p class="mb-page-head__eyebrow">ARCHIVE</p>
        <h1 class="mb-page-head__title"><?php $this->title(); ?></h1>
        <p class="mb-page-head__desc">自 <?php echo $mbArchives ? mb_e(array_key_last($mbArchives)) : date('Y'); ?> 年起，共 <?php echo (int) $mbTotal; ?> 篇。</p>
    </header>

    <?php if ($mbArchives) : ?>
        <div class="mb-archive">
            <?php foreach ($mbArchives as $year => $posts) : ?>
                <section class="mb-archive__year">
                    <h2 class="mb-archive__label">
                        <span><?php echo mb_e($year); ?></span>
                        <i><?php echo count($posts); ?> 篇</i>
                    </h2>
                    <ol class="mb-archive__list">
                        <?php foreach ($posts as $post) : ?>
                            <li>
                                <time datetime="<?php echo mb_e($year . '-' . $post['date']); ?>"><?php echo mb_e($post['date']); ?></time>
                                <a href="<?php echo mb_e($post['url']); ?>"><?php echo mb_e($post['title']); ?></a>
                            </li>
                        <?php endforeach; ?>
                    </ol>
                </section>
            <?php endforeach; ?>
        </div>
    <?php else : ?>
        <div class="mb-empty">
            <p class="mb-empty__title">还没有文章</p>
            <p>发布第一篇之后，这里会自动生成时间线。</p>
        </div>
    <?php endif; ?>
</div>

<?php $this->need('partials/footer.php'); ?>
