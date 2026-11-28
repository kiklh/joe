<?php
/**
 * 评论区
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
ob_start();
$this->respondId();
$mbRespondId = trim(ob_get_clean());
?>
<section class="mb-comments" id="comments">
    <?php $this->comments()->to($comments); ?>

    <div class="mb-comments__head">
        <h2 class="mb-section__title">
            <?php echo mb_icon('comment'); ?>
            <?php $this->commentsNum('评论', '1 条评论', '%d 条评论'); ?>
        </h2>
        <?php if ($this->allow('comment')) : ?>
            <a class="mb-comments__jump" href="#<?php echo mb_e($mbRespondId); ?>">写下你的想法</a>
        <?php endif; ?>
    </div>

    <?php if ($comments->have()) : ?>
        <ol class="mb-comment-list">
            <?php $comments->listComments(); ?>
        </ol>
        <div class="mb-pagination mb-pagination--comments">
            <?php $comments->pageNav('上一页', '下一页', 1, '…', array(
                'wrapTag'      => 'nav',
                'wrapClass'    => 'mb-pagination__inner',
                'itemTag'      => '',
                'textTag'      => 'span',
                'currentClass' => 'is-current',
            )); ?>
        </div>
    <?php else : ?>
        <p class="mb-comments__empty">还没有评论，沙发等你来坐。</p>
    <?php endif; ?>

    <?php if ($this->allow('comment')) : ?>
        <div id="<?php echo mb_e($mbRespondId); ?>" class="mb-respond">
            <h3 class="mb-respond__title">
                发表评论
                <span class="mb-respond__cancel"><?php $comments->cancelReply('取消回复'); ?></span>
            </h3>

            <form method="post" action="<?php $this->commentUrl(); ?>" id="comment-form" class="mb-form" role="form">
                <?php if ($this->user->hasLogin()) : ?>
                    <p class="mb-form__login">
                        已登录：<a href="<?php $this->options->profileUrl(); ?>"><?php $this->user->screenName(); ?></a>
                        <a href="<?php $this->options->logoutUrl(); ?>" title="退出">退出 &raquo;</a>
                    </p>
                <?php else : ?>
                    <div class="mb-form__row">
                        <p class="mb-field">
                            <label for="author">称呼 <em>*</em></label>
                            <input type="text" name="author" id="author" value="<?php $this->remember('author'); ?>" required>
                        </p>
                        <p class="mb-field">
                            <label for="mail">邮箱<?php if ($this->options->commentsRequireMail) : ?> <em>*</em><?php endif; ?></label>
                            <input type="email" name="mail" id="mail" value="<?php $this->remember('mail'); ?>"<?php if ($this->options->commentsRequireMail) : ?> required<?php endif; ?>>
                        </p>
                        <p class="mb-field">
                            <label for="url">网站<?php if ($this->options->commentsRequireUrl) : ?> <em>*</em><?php endif; ?></label>
                            <input type="url" name="url" id="url" placeholder="https://" value="<?php $this->remember('url'); ?>"<?php if ($this->options->commentsRequireUrl) : ?> required<?php endif; ?>>
                        </p>
                    </div>
                <?php endif; ?>

                <p class="mb-field">
                    <label for="textarea" class="sr-only">评论内容</label>
                    <textarea name="text" id="textarea" rows="6" placeholder="说点什么…（支持 Markdown）" required><?php $this->remember('text'); ?></textarea>
                </p>

                <div class="mb-form__foot">
                    <p class="mb-form__tip">邮箱不会被公开。带 * 的为必填项。</p>
                    <button type="submit" class="mb-btn">提交评论</button>
                </div>
            </form>
        </div>
    <?php else : ?>
        <p class="mb-comments__closed">评论已关闭。</p>
    <?php endif; ?>
</section>
