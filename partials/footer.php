<?php
/**
 * 公共底部
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}
?>
</main>

<footer class="mb-footer">
    <div class="mb-container mb-footer__inner">
        <div class="mb-footer__brand">
            <p class="mb-footer__title"><?php echo mb_e(mb_site_name()); ?></p>
            <p class="mb-footer__desc"><?php echo mb_e(mb_site_desc()); ?></p>
            <div class="mb-footer__social">
                <?php foreach (mb_socials() as $social) : ?>
                    <a href="<?php echo mb_e($social['url']); ?>" title="<?php echo mb_e($social['name']); ?>" target="_blank" rel="noopener">
                        <?php echo mb_icon($social['icon']); ?>
                    </a>
                <?php endforeach; ?>
                <a href="<?php $this->options->feedUrl(); ?>" title="RSS 订阅"><?php echo mb_icon('rss'); ?></a>
            </div>
        </div>

        <div class="mb-footer__col">
            <p class="mb-footer__label">页面</p>
            <?php mb_nav($this, false); ?>
        </div>

        <div class="mb-footer__col">
            <p class="mb-footer__label">分类</p>
            <div class="mb-footer__cats"><?php mb_categories($this); ?></div>
        </div>
    </div>

    <div class="mb-container mb-footer__bottom">
        <p>
            © <?php echo date('Y'); ?> <a href="<?php $this->options->siteUrl(); ?>"><?php echo mb_e(mb_site_name()); ?></a>
            · 由 <a href="https://typecho.org" target="_blank" rel="noopener">Typecho</a> 驱动
            · 主题 <a href="https://github.com/kiklh/joe" target="_blank" rel="noopener">墨白 Mobai</a>
        </p>
        <p class="mb-footer__meta">
            <?php if ($icp = mb_opt('icp', '')) : ?>
                <a href="https://beian.miit.gov.cn/" target="_blank" rel="noopener nofollow"><?php echo mb_e($icp); ?></a>
            <?php endif; ?>
            <?php if ($extra = mb_opt('footerText', '')) : ?>
                <span><?php echo $extra; ?></span>
            <?php endif; ?>
        </p>
    </div>
</footer>

<button class="mb-totop" type="button" data-mb-top aria-label="回到顶部"><?php echo mb_icon('arrow-up'); ?></button>

<script src="<?php echo mb_asset('assets/js/theme.js'); ?>?v=<?php echo MB_VERSION; ?>" defer></script>
<?php if (mb_on('codeHighlight')) : ?>
    <script src="<?php echo mb_asset('assets/js/highlight.js'); ?>?v=<?php echo MB_VERSION; ?>" defer></script>
<?php endif; ?>
<?php if ($customCss = mb_opt('customCss', '')) : ?>
    <style><?php echo $customCss; ?></style>
<?php endif; ?>
<?php if ($customFoot = mb_opt('customFoot', '')) : ?>
    <?php echo $customFoot; ?>
<?php endif; ?>
</body>
</html>
