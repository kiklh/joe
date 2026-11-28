<?php
/**
 * 侧边栏
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$modules = array_filter(array_map('trim', explode(',', (string) mb_opt('sidebarModules', 'recent,tags,comments'))));
$authorName = mb_opt('authorName', '');
$authorAvatar = mb_opt('authorAvatar', mb_asset('assets/img/avatar.svg'));
$authorBio = mb_opt('authorBio', mb_site_desc());
?>
<aside class="mb-sidebar" aria-label="侧边栏">
    <?php if (mb_on('showAuthor')) : ?>
        <section class="mb-widget mb-author">
            <div class="mb-author__top">
                <img class="mb-author__avatar" src="<?php echo mb_e($authorAvatar); ?>" alt="<?php echo mb_e($authorName !== '' ? $authorName : mb_site_name()); ?>" loading="lazy" width="64" height="64">
                <div>
                    <p class="mb-author__name"><?php echo mb_e($authorName !== '' ? $authorName : mb_site_name()); ?></p>
                    <p class="mb-author__role"><?php echo mb_e(mb_opt('siteSlogan', '写作者')); ?></p>
                </div>
            </div>
            <?php if ($authorBio !== '') : ?>
                <p class="mb-author__bio"><?php echo mb_e($authorBio); ?></p>
            <?php endif; ?>
            <?php $socials = mb_socials(); ?>
            <?php if (!empty($socials)) : ?>
                <div class="mb-author__links">
                    <?php foreach ($socials as $social) : ?>
                        <a href="<?php echo mb_e($social['url']); ?>" target="_blank" rel="noopener">
                            <?php echo mb_icon($social['icon']); ?><span><?php echo mb_e($social['name']); ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (in_array('recent', $modules, true)) : ?>
        <section class="mb-widget">
            <h2 class="mb-widget__title"><?php echo mb_icon('pencil'); ?>最新文章</h2>
            <?php $this->widget('Widget_Contents_Post_Recent', 'pageSize=5')->to($recent); ?>
            <?php if ($recent->have()) : ?>
                <ol class="mb-recent">
                    <?php while ($recent->next()) : ?>
                        <li>
                            <a href="<?php $recent->permalink(); ?>"><?php $recent->title(); ?></a>
                            <time datetime="<?php $recent->date('c'); ?>"><?php $recent->date('m-d'); ?></time>
                        </li>
                    <?php endwhile; ?>
                </ol>
            <?php else : ?>
                <p class="mb-widget__empty">还没有文章。</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (in_array('comments', $modules, true)) : ?>
        <section class="mb-widget">
            <h2 class="mb-widget__title"><?php echo mb_icon('comment'); ?>最新回复</h2>
            <?php $this->widget('Widget_Comments_Recent', 'pageSize=5&ignoreAuthor=true')->to($comments); ?>
            <?php if ($comments->have()) : ?>
                <ul class="mb-replies">
                    <?php while ($comments->next()) : ?>
                        <li>
                            <img class="avatar" src="<?php echo mb_e(mb_avatar($comments->mail, 28)); ?>" alt="" width="28" height="28" loading="lazy">
                            <div>
                                <a class="mb-replies__author" href="<?php $comments->permalink(); ?>"><?php $comments->author(); ?></a>
                                <a class="mb-replies__text" href="<?php $comments->permalink(); ?>"><?php $comments->excerpt(36, '…'); ?></a>
                            </div>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else : ?>
                <p class="mb-widget__empty">还没有评论，来说两句？</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (in_array('tags', $modules, true)) : ?>
        <section class="mb-widget">
            <h2 class="mb-widget__title"><?php echo mb_icon('hash'); ?>标签云</h2>
            <?php $this->widget('Widget_Metas_Tag_Cloud', array('sort' => 'count', 'ignoreZeroCount' => true, 'desc' => true, 'limit' => 24))->to($tags); ?>
            <?php if ($tags->have()) : ?>
                <div class="mb-chips">
                    <?php while ($tags->next()) : ?>
                        <a class="mb-chip" href="<?php $tags->permalink(); ?>"><?php $tags->name(); ?><i><?php echo (int) $tags->count; ?></i></a>
                    <?php endwhile; ?>
                </div>
            <?php else : ?>
                <p class="mb-widget__empty">还没有标签。</p>
            <?php endif; ?>
        </section>
    <?php endif; ?>

    <?php if (in_array('categories', $modules, true)) : ?>
        <section class="mb-widget">
            <h2 class="mb-widget__title"><?php echo mb_icon('folder'); ?>分类</h2>
            <div class="mb-chips"><?php mb_categories($this); ?></div>
        </section>
    <?php endif; ?>

    <?php if ($custom = mb_opt('sidebarCustom', '')) : ?>
        <section class="mb-widget mb-widget--html">
            <?php echo $custom; ?>
        </section>
    <?php endif; ?>
</aside>
