<?php
/**
 * 评论渲染回调
 *
 * Typecho 会调用主题里的 threadedComments() 输出每条评论，
 * 这里只负责结构，样式全部交给 CSS。
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * @param mixed $comments 当前评论
 * @param mixed $options  评论配置
 * @return void
 */
function threadedComments($comments, $options)
{
    $isOwner = $comments->authorId && $comments->ownerId && $comments->authorId == $comments->ownerId;
    $classes = array('mb-comment');

    if ($isOwner) {
        $classes[] = 'is-owner';
    }

    if ((int) $comments->levels > 0) {
        $classes[] = 'is-child';
    }
    ?>
    <li id="<?php $comments->theId(); ?>" class="<?php echo implode(' ', $classes); ?>">
        <article class="mb-comment__inner">
            <div class="mb-comment__avatar">
                <img class="avatar" src="<?php echo mb_e(mb_avatar($comments->mail, 52)); ?>" alt="<?php echo mb_e($comments->author); ?>" width="52" height="52" loading="lazy">
            </div>
            <div class="mb-comment__main">
                <header class="mb-comment__head">
                    <span class="mb-comment__name"><?php $comments->author(); ?></span>
                    <?php if ($isOwner) : ?>
                        <span class="mb-comment__badge">博主</span>
                    <?php endif; ?>
                    <time class="mb-comment__time" datetime="<?php $comments->date('c'); ?>"><?php $comments->date('Y-m-d H:i'); ?></time>
                </header>
                <div class="mb-comment__content"><?php $comments->content(); ?></div>
                <footer class="mb-comment__actions"><?php $comments->reply('回复'); ?></footer>
            </div>
        </article>
        <?php if ($comments->children) : ?>
            <ol class="mb-comment__children"><?php $comments->threadedComments($options); ?></ol>
        <?php endif; ?>
    </li>
    <?php
}
