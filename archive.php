<?php
/**
 * 归档页：分类 / 标签 / 作者 / 日期 / 搜索
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$this->need('partials/header.php');
?>
<section class="mb-archive-head">
    <div class="mb-container">
        <?php mb_breadcrumb($this); ?>
        <h1 class="mb-archive-head__title">
            <?php
            $this->archiveTitle(array(
                'category' => '分类 %s',
                'search'   => '搜索「%s」',
                'tag'      => '标签 %s',
                'author'   => '%s 的文章',
                'date'     => '%s 的文章',
            ), '', '');
            ?>
        </h1>
        <p class="mb-archive-head__meta">
            共 <b><?php echo (int) $this->getTotal(); ?></b> 篇
            <?php if ($this->is('search')) : ?>
                · 按发布时间倒序
            <?php endif; ?>
        </p>
    </div>
</section>

<div class="mb-container mb-layout">
    <div class="mb-content">
        <div class="mb-list">
            <?php if ($this->have()) : ?>
                <?php while ($this->next()) : ?>
                    <?php $this->need('partials/card.php'); ?>
                <?php endwhile; ?>
            <?php else : ?>
                <div class="mb-empty">
                    <p class="mb-empty__title">没有找到相关内容</p>
                    <p><?php echo $this->is('search') ? '换个关键词试试，或者从下面的搜索框重新开始。' : '这个归档下暂时还没有文章。'; ?></p>
                    <?php mb_search_form($this, 'mb-search mb-search--inline'); ?>
                </div>
            <?php endif; ?>
        </div>

        <?php mb_pagination($this); ?>
    </div>

    <?php $this->need('partials/sidebar.php'); ?>
</div>

<?php $this->need('partials/footer.php'); ?>
