<?php
/**
 * 文章卡片（列表循环内使用）
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

$mbCoverOn = mb_on('cardCover');
$mbCover = $mbCoverOn ? mb_cover($this) : '';
$mbLen = (int) mb_opt('excerptLen', '110');
?>
<article class="mb-card<?php echo $mbCover !== '' ? ' has-cover' : ''; ?>">
    <div class="mb-card__body">
        <div class="mb-card__text">
            <h2 class="mb-card__title">
                <a href="<?php $this->permalink(); ?>"><?php $this->title(); ?></a>
            </h2>
            <p class="mb-card__excerpt"><?php echo mb_e(mb_excerpt($this, $mbLen)); ?></p>
            <?php mb_post_meta($this); ?>
        </div>
        <?php if ($mbCover !== '') : ?>
            <?php mb_cover_html($this); ?>
        <?php endif; ?>
    </div>
</article>
