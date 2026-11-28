<?php
/**
 * 模板辅助函数
 *
 * 所有函数都以 mb_ 开头，集中处理输出转义、摘要、目录、图标等重复逻辑，
 * 模板文件里只保留结构，方便二次开发时替换样式而不动逻辑。
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 读取主题设置，未设置或为空时返回默认值
 *
 * @param string $name
 * @param mixed  $default
 * @return mixed
 */
function mb_opt($name, $default = null)
{
    $options = Helper::options();
    $value = isset($options->{$name}) ? $options->{$name} : null;

    if ($value === null || $value === '') {
        return $default;
    }

    return $value;
}

/**
 * 开关型设置，1 为开启
 *
 * @param string $name
 * @param string $default
 * @return bool
 */
function mb_on($name, $default = '1')
{
    $value = mb_opt($name, $default);

    return in_array((string) $value, array('1', 'on', 'yes', 'true'), true);
}

/**
 * HTML 转义
 *
 * @param mixed $value
 * @return string
 */
function mb_e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * 颜色值白名单，避免把用户输入直接写进 style 造成注入
 *
 * @param string $color
 * @param string $default
 * @return string
 */
function mb_color($color, $default = '#1f6f68')
{
    $color = trim((string) $color);

    if (preg_match('/^#([0-9a-fA-F]{3}|[0-9a-fA-F]{6})$/', $color)) {
        return $color;
    }

    if (preg_match('/^rgba?\(\s*\d{1,3}\s*,\s*\d{1,3}\s*,\s*\d{1,3}/', $color)) {
        return $color;
    }

    return $default;
}

/**
 * 根据主题设置生成 CSS 变量，直接内联在 <head> 中
 *
 * @return string
 */
function mb_theme_css()
{
    $accent = mb_color(mb_opt('accentColor', '#1f6f68'));
    $radius = (int) mb_opt('radius', '14');
    $width  = (int) mb_opt('contentWidth', '1180');
    $font   = (int) mb_opt('fontSize', '17');

    $radius = max(0, min(28, $radius));
    $width  = max(960, min(1600, $width));
    $font   = max(15, min(19, $font));

    $serif = mb_opt('headingFont', 'sans') === 'serif'
        ? '"Noto Serif SC", "Source Han Serif SC", "Songti SC", "STSong", Georgia, serif'
        : 'inherit';

    return ':root{'
        . '--mb-accent:' . $accent . ';'
        . '--mb-radius:' . $radius . 'px;'
        . '--mb-container:' . $width . 'px;'
        . '--mb-font-size:' . $font . 'px;'
        . '--mb-heading-font:' . $serif . ';'
        . '}';
}

/**
 * 默认配色模式：auto / light / dark
 *
 * @return string
 */
function mb_color_mode()
{
    $mode = mb_opt('colorMode', 'auto');

    return in_array($mode, array('light', 'dark'), true) ? $mode : 'auto';
}

/**
 * 拼接主题静态资源地址，兼容不同版本 themeUrl 结尾斜杠的差异
 *
 * @param string $path
 * @return string
 */
function mb_asset($path = '')
{
    $base = rtrim((string) Helper::options()->themeUrl, '/');

    // 只取路径部分，避免站点地址填的是 http 而页面跑在 https 时被浏览器当成混合内容拦掉
    $parsed = parse_url($base);
    if (!empty($parsed['path'])) {
        $base = rtrim($parsed['path'], '/');
    }

    return $path === '' ? $base : $base . '/' . ltrim((string) $path, '/');
}

/**
 * 站点标题
 *
 * @return string
 */
function mb_site_name()
{
    return mb_opt('siteName', Helper::options()->title);
}

/**
 * 站点描述，优先使用主题设置里的副标题
 *
 * @return string
 */
function mb_site_desc()
{
    return mb_opt('siteDesc', Helper::options()->description);
}

/**
 * 文章封面地址：自定义字段 > 正文首图 > 空
 *
 * @param mixed $archive
 * @return string
 */
function mb_cover($archive)
{
    $cover = '';
    if (isset($archive->fields) && isset($archive->fields->cover)) {
        $cover = trim((string) $archive->fields->cover);
    }

    if ($cover !== '') {
        return $cover;
    }

    if (preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', (string) $archive->content, $match)) {
        return $match[1];
    }

    return '';
}

/**
 * 去掉标签与多余空白，得到纯文本
 *
 * @param string $html
 * @return string
 */
function mb_plain($html)
{
    $html = preg_replace('/<(script|style|pre|code)[^>]*>.*?<\/\1>/is', ' ', (string) $html);
    $html = preg_replace('/<(br|\/p|\/div|\/h[1-6]|\/li|\/blockquote|\/tr|\/td)>/i', ' ', (string) $html);
    $text = strip_tags((string) $html);
    $text = html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $text = preg_replace('/[\s\x{00a0}]+/u', ' ', $text);

    return trim($text);
}

/**
 * 文章摘要：自定义字段 > 正文纯文本截断
 *
 * @param mixed $archive
 * @param int   $length
 * @return string
 */
function mb_excerpt($archive, $length = 120)
{
    $custom = '';
    if (isset($archive->fields) && isset($archive->fields->excerpt)) {
        $custom = trim((string) $archive->fields->excerpt);
    }

    if ($custom !== '') {
        return mb_cut($custom, $length);
    }

    return mb_cut(mb_plain(isset($archive->content) ? $archive->content : ''), $length);
}

/**
 * 按字符截断文本
 *
 * @param string $text
 * @param int    $length
 * @return string
 */
function mb_cut($text, $length = 120)
{
    $text = trim((string) $text);
    $length = max(1, (int) $length);

    if (mb_strlen($text, 'UTF-8') <= $length) {
        return $text;
    }

    return rtrim(mb_substr($text, 0, $length, 'UTF-8')) . '…';
}

/**
 * 正文字数（中文按字计，英文按词计）
 *
 * @param string $content
 * @return int
 */
function mb_word_count($content)
{
    $text = mb_plain($content);
    $cjk  = preg_match_all('/[\x{4e00}-\x{9fa5}]/u', $text, $match);
    $latin = preg_match_all('/[a-zA-Z0-9_]+/', preg_replace('/[\x{4e00}-\x{9fa5}]/u', ' ', $text), $words);

    return (int) $cjk + (int) $latin;
}

/**
 * 预计阅读时长（分钟）
 *
 * @param string $content
 * @return int
 */
function mb_reading_time($content)
{
    $count = mb_word_count($content);

    return max(1, (int) ceil($count / 350));
}

/**
 * 给正文标题加锚点，并返回目录数据
 *
 * @param string $content
 * @return array [html, toc[]]
 */
function mb_toc($content)
{
    $toc = array();
    $index = 0;

    $html = preg_replace_callback(
        '/<h([2-3])([^>]*)>(.*?)<\/h\1>/is',
        function ($match) use (&$toc, &$index) {
            $level  = (int) $match[1];
            $attrs  = $match[2];
            $inner  = $match[3];
            $text   = trim(strip_tags($inner));

            if ($text === '') {
                return $match[0];
            }

            if (preg_match('/id=[\'"]([^\'"]+)[\'"]/i', $attrs, $found)) {
                $id = $found[1];
            } else {
                $index++;
                $id = 'heading-' . $index;
                $attrs .= ' id="' . $id . '"';
            }

            $toc[] = array('level' => $level, 'id' => $id, 'text' => $text);

            return '<h' . $level . $attrs . '>'
                . '<a class="mb-anchor" href="#' . mb_e($id) . '" aria-hidden="true" tabindex="-1">#</a>'
                . $inner
                . '</h' . $level . '>';
        },
        (string) $content
    );

    return array($html, $toc);
}

/**
 * 输出目录
 *
 * @param array $toc
 * @return void
 */
function mb_toc_html(array $toc)
{
    if (count($toc) < 2) {
        return;
    }
    ?>
    <details class="mb-toc" open>
        <summary class="mb-toc__head">
            <span><?php echo mb_icon('list'); ?> 本文目录</span>
            <em><?php echo count($toc); ?> 节</em>
        </summary>
        <nav class="mb-toc__body" aria-label="文章目录">
            <ol>
                <?php foreach ($toc as $item) : ?>
                    <li class="mb-toc__item is-level-<?php echo (int) $item['level']; ?>">
                        <a href="#<?php echo mb_e($item['id']); ?>"><?php echo mb_e($item['text']); ?></a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </details>
    <?php
}

/**
 * 输出文章元信息
 *
 * @param mixed  $archive
 * @param string $context card | single
 * @return void
 */
function mb_post_meta($archive, $context = 'card')
{
    $categories = $archive->categories;
    ?>
    <div class="mb-meta">
        <?php if (!empty($categories)) : ?>
            <a class="mb-meta__item mb-meta__cat" href="<?php echo mb_e($categories[0]['permalink']); ?>">
                <?php echo mb_e($categories[0]['name']); ?>
            </a>
        <?php endif; ?>
        <time class="mb-meta__item" datetime="<?php $archive->date('c'); ?>"><?php $archive->date('Y-m-d'); ?></time>
        <span class="mb-meta__item"><?php echo mb_icon('clock'); ?><?php echo mb_reading_time($archive->content); ?> 分钟</span>
        <?php if ($context === 'single') : ?>
            <span class="mb-meta__item"><?php echo mb_icon('pencil'); ?><?php echo number_format(mb_word_count($archive->content)); ?> 字</span>
        <?php endif; ?>
        <a class="mb-meta__item" href="<?php $archive->permalink(); ?>#comments">
            <?php echo mb_icon('comment'); ?><?php echo (int) $archive->commentsNum; ?>
        </a>
    </div>
    <?php
}

/**
 * 面包屑
 *
 * @param mixed $archive
 * @return void
 */
function mb_breadcrumb($archive)
{
    $home = Helper::options()->siteUrl;
    ?>
    <nav class="mb-crumb" aria-label="面包屑导航">
        <a href="<?php echo mb_e($home); ?>">首页</a>
        <?php if ($archive->is('post') || $archive->is('page')) : ?>
            <?php if ($archive->is('post') && !empty($archive->categories)) : ?>
                <span aria-hidden="true">/</span>
                <a href="<?php echo mb_e($archive->categories[0]['permalink']); ?>"><?php echo mb_e($archive->categories[0]['name']); ?></a>
            <?php endif; ?>
            <span aria-hidden="true">/</span>
            <span class="is-current"><?php $archive->title(); ?></span>
        <?php elseif ($archive->is('category')) : ?>
            <span aria-hidden="true">/</span>
            <span class="is-current"><?php $archive->archiveTitle('', ''); ?></span>
        <?php elseif ($archive->is('tag')) : ?>
            <span aria-hidden="true">/</span>
            <span class="is-current">标签：<?php $archive->archiveTitle('', ''); ?></span>
        <?php elseif ($archive->is('search')) : ?>
            <span aria-hidden="true">/</span>
            <span class="is-current">搜索</span>
        <?php endif; ?>
    </nav>
    <?php
}

/**
 * 分页
 *
 * @param mixed $archive
 * @return void
 */
function mb_pagination($archive)
{
    $archive->pageNav('上一页', '下一页', 2, '…', array(
        'wrapTag'      => 'nav',
        'wrapClass'    => 'mb-pagination',
        'itemTag'      => '',
        'textTag'      => 'span',
        'currentClass' => 'is-current',
        'prevClass'    => 'is-prev',
        'nextClass'    => 'is-next',
    ));
}

/**
 * 头像地址
 *
 * @param string $mail
 * @param int    $size
 * @return string
 */
function mb_avatar($mail, $size = 80)
{
    $mail = strtolower(trim((string) $mail));
    $hash = md5($mail !== '' ? $mail : 'mobai@example.com');
    $source = mb_opt('avatarSource', 'cravatar');

    if ($source === 'gravatar') {
        return 'https://gravatar.com/avatar/' . $hash . '?s=' . (int) $size . '&d=mp';
    }

    if ($source === 'custom' && mb_opt('avatarMirror', '')) {
        $mirror = rtrim(mb_opt('avatarMirror', ''), '/');
        return $mirror . '/' . $hash . '?s=' . (int) $size . '&d=mp';
    }

    return 'https://cravatar.cn/avatar/' . $hash . '?s=' . (int) $size . '&d=mp';
}

/**
 * 社交链接：每行「名称|链接|图标」，图标可省略
 *
 * @return array
 */
function mb_socials()
{
    $raw = trim((string) mb_opt('socialLinks', ''));
    $items = array();

    if ($raw === '') {
        return $items;
    }

    foreach (preg_split('/\r\n|\r|\n/', $raw) as $line) {
        $line = trim($line);
        if ($line === '' || strpos($line, '|') === false) {
            continue;
        }

        $parts = array_map('trim', explode('|', $line));
        $items[] = array(
            'name' => $parts[0],
            'url'  => isset($parts[1]) ? $parts[1] : '#',
            'icon' => isset($parts[2]) && $parts[2] !== '' ? $parts[2] : 'link',
        );
    }

    return $items;
}

/**
 * 输出导航页面列表（含层级的一级页面）
 *
 * @param mixed $archive
 * @param bool  $withHome
 * @return void
 */
function mb_nav($archive, $withHome = true)
{
    if ($withHome) {
        echo '<a class="mb-nav__link' . ($archive->is('index') ? ' is-active' : '') . '" href="'
            . mb_e(Helper::options()->siteUrl) . '">首页</a>';
    }

    $archive->widget('Widget_Contents_Page_List')->to($list);

    while ($list->next()) {
        $active = $archive->is('page', $list->slug) ? ' is-active' : '';
        echo '<a class="mb-nav__link' . $active . '" href="' . mb_e($list->permalink) . '">' . mb_e($list->title) . '</a>';
    }
}

/**
 * 输出分类导航
 *
 * @param mixed $archive
 * @return void
 */
function mb_categories($archive)
{
    $archive->widget('Widget_Metas_Category_List')->to($list);
    while ($list->next()) {
        $active = $archive->is('category', $list->slug) ? ' is-active' : '';
        echo '<a class="mb-chip' . $active . '" href="' . mb_e($list->permalink) . '">' . mb_e($list->name)
            . '<i>' . (int) $list->count . '</i></a>';
    }
}

/**
 * 相关文章：同分类、早于当前文章
 *
 * @param mixed $archive
 * @param int   $limit
 * @return array
 */
function mb_related_posts($archive, $limit = 3)
{
    $limit = max(1, (int) $limit);
    $categories = $archive->categories;
    $result = array();

    if (empty($categories)) {
        return $result;
    }

    try {
        $db = Typecho_Db::get();
        $rows = $db->fetchAll(
            $db->select('table.contents.cid', 'table.contents.title', 'table.contents.slug', 'table.contents.created', 'table.contents.type')
                ->from('table.contents')
                ->join('table.relationships', 'table.contents.cid = table.relationships.cid')
                ->where('table.relationships.mid = ?', $categories[0]['mid'])
                ->where('table.contents.cid <> ?', $archive->cid)
                ->where('table.contents.type = ?', 'post')
                ->where('table.contents.status = ?', 'publish')
                ->where('table.contents.created < ?', $archive->created)
                ->group('table.contents.cid')
                ->order('table.contents.created', Typecho_Db::SORT_DESC)
                ->limit($limit)
        );

        foreach ($rows as $row) {
            $result[] = array(
                'title' => $row['title'],
                'url'   => Typecho_Router::url('post', $row, Helper::options()->index),
                'date'  => date('Y-m-d', $row['created']),
            );
        }
    } catch (Exception $e) {
        return array();
    }

    return $result;
}

/**
 * 文章页 SEO 输出（Open Graph + JSON-LD）
 *
 * @param mixed $archive
 * @return void
 */
function mb_seo($archive)
{
    $site = mb_site_name();
    $desc = trim((string) mb_opt('siteDesc', Helper::options()->description));

    if ($archive->is('post') || $archive->is('page')) {
        $title = $archive->title;
        $desc  = mb_excerpt($archive, 150);
        $url   = $archive->permalink;
        $type  = 'article';
    } elseif ($archive->is('index')) {
        $title = $site;
        $url   = Helper::options()->siteUrl;
        $type  = 'website';
    } else {
        ob_start();
        $archive->archiveTitle(array(
            'category' => '分类 %s',
            'search'   => '搜索 %s',
            'tag'      => '标签 %s',
            'author'   => '%s 的文章',
            'date'     => '%s 的文章',
        ), '', '');
        $title = trim(strip_tags((string) ob_get_clean())) . ' - ' . $site;
        $url   = $archive->request->getRequestUrl();
        $type  = 'website';
    }

    $cover = ($archive->is('post') || $archive->is('page')) ? mb_cover($archive) : mb_opt('defaultCover', '');
    ?>
    <meta property="og:type" content="<?php echo $type; ?>">
    <meta property="og:title" content="<?php echo mb_e($title); ?>">
    <meta property="og:description" content="<?php echo mb_e($desc); ?>">
    <meta property="og:url" content="<?php echo mb_e($url); ?>">
    <meta property="og:site_name" content="<?php echo mb_e($site); ?>">
    <meta name="twitter:card" content="<?php echo $cover ? 'summary_large_image' : 'summary'; ?>">
    <?php if ($cover) : ?>
        <meta property="og:image" content="<?php echo mb_e($cover); ?>">
    <?php endif; ?>
    <?php if ($archive->is('post')) : ?>
        <?php
        $published = new Typecho_Date((int) $archive->created);
        $json = array(
            '@context'         => 'https://schema.org',
            '@type'            => 'BlogPosting',
            'headline'         => $archive->title,
            'description'      => $desc,
            'datePublished'    => $published->format('c'),
            'dateModified'     => $published->format('c'),
            'mainEntityOfPage' => $archive->permalink,
            'author'           => array('@type' => 'Person', 'name' => $archive->author->screenName),
            'publisher'        => array('@type' => 'Organization', 'name' => $site),
        );
        ?>
        <script type="application/ld+json"><?php echo json_encode($json, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
    <?php endif; ?>
    <?php
}

/**
 * 搜索表单
 *
 * @param mixed  $archive
 * @param string $class
 * @return void
 */
function mb_search_form($archive, $class = 'mb-search')
{
    $keyword = '';
    if ($archive->is('search')) {
        $keyword = $archive->request->get('s');
    }
    ?>
    <form class="<?php echo mb_e($class); ?>" method="post" action="<?php echo mb_e(Helper::options()->siteUrl); ?>" role="search">
        <label class="sr-only" for="mb-search-input">搜索文章</label>
        <input id="mb-search-input" type="text" name="s" value="<?php echo mb_e($keyword); ?>" placeholder="搜索文章、标签…" autocomplete="off">
        <button type="submit" aria-label="搜索"><?php echo mb_icon('search'); ?></button>
    </form>
    <?php
}

/**
 * 内联 SVG 图标
 *
 * @param string $name
 * @param string $class
 * @return string
 */
function mb_icon($name, $class = 'mb-icon')
{
    $line = 'fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"';
    $icons = array(
        'menu'     => '<path ' . $line . ' d="M4 7h16M4 12h16M4 17h10"/>',
        'close'    => '<path ' . $line . ' d="M6 6l12 12M18 6L6 18"/>',
        'search'   => '<circle ' . $line . ' cx="11" cy="11" r="7"/><path ' . $line . ' d="M20 20l-3.5-3.5"/>',
        'sun'      => '<circle ' . $line . ' cx="12" cy="12" r="4"/><path ' . $line . ' d="M12 2v2M12 20v2M2 12h2M20 12h2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/>',
        'moon'     => '<path ' . $line . ' d="M20 14.5A8.5 8.5 0 0 1 9.5 4a8.5 8.5 0 1 0 10.5 10.5z"/>',
        'arrow-up' => '<path ' . $line . ' d="M12 19V5M5 12l7-7 7 7"/>',
        'right'    => '<path ' . $line . ' d="M9 5l7 7-7 7"/>',
        'left'     => '<path ' . $line . ' d="M15 5l-7 7 7 7"/>',
        'clock'    => '<circle ' . $line . ' cx="12" cy="12" r="9"/><path ' . $line . ' d="M12 7v5l3 2"/>',
        'calendar' => '<rect ' . $line . ' x="3" y="5" width="18" height="16" rx="2"/><path ' . $line . ' d="M8 3v4M16 3v4M3 11h18"/>',
        'folder'   => '<path ' . $line . ' d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
        'tag'      => '<path ' . $line . ' d="M20 13l-7 7-9-9V4h7z"/><circle ' . $line . ' cx="8.5" cy="8.5" r="1.2"/>',
        'comment'  => '<path ' . $line . ' d="M21 12a8 8 0 0 1-8 8H8l-4 3v-6a8 8 0 1 1 17-5z"/>',
        'pencil'   => '<path ' . $line . ' d="M4 20h4l10-10-4-4L4 16z"/><path ' . $line . ' d="M14 6l4 4"/>',
        'list'     => '<path ' . $line . ' d="M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
        'rss'      => '<path ' . $line . ' d="M5 19a1 1 0 1 0 0-2 1 1 0 0 0 0 2z"/><path ' . $line . ' d="M5 12a7 7 0 0 1 7 7M5 5a14 14 0 0 1 14 14"/>',
        'link'     => '<path ' . $line . ' d="M10 13a5 5 0 0 0 7 0l2-2a5 5 0 0 0-7-7l-1 1"/><path ' . $line . ' d="M14 11a5 5 0 0 0-7 0l-2 2a5 5 0 0 0 7 7l1-1"/>',
        'copy'     => '<rect ' . $line . ' x="9" y="9" width="12" height="12" rx="2"/><path ' . $line . ' d="M5 15V5a2 2 0 0 1 2-2h8"/>',
        'check'    => '<path ' . $line . ' d="M4 12l5 5L20 6"/>',
        'mail'     => '<rect ' . $line . ' x="3" y="5" width="18" height="14" rx="2"/><path ' . $line . ' d="M3 7l9 6 9-6"/>',
        'globe'    => '<circle ' . $line . ' cx="12" cy="12" r="9"/><path ' . $line . ' d="M3 12h18M12 3c2.5 2.6 2.5 15.4 0 18M12 3c-2.5 2.6-2.5 15.4 0 18"/>',
        'home'     => '<path ' . $line . ' d="M4 11l8-7 8 7v9a1 1 0 0 1-1 1h-5v-6H10v6H5a1 1 0 0 1-1-1z"/>',
        'hash'     => '<path ' . $line . ' d="M5 9h14M5 15h14M10 4l-2 16M16 4l-2 16"/>',
        'github'   => '<path fill="currentColor" stroke="none" d="M12 2C6.48 2 2 6.58 2 12.25c0 4.53 2.87 8.37 6.84 9.73.5.1.68-.22.68-.48 0-.24-.01-1.04-.01-1.89-2.78.62-3.37-1.22-3.37-1.22-.45-1.18-1.11-1.49-1.11-1.49-.91-.63.07-.62.07-.62 1 .07 1.53 1.06 1.53 1.06.89 1.56 2.34 1.11 2.91.85.09-.66.35-1.11.63-1.37-2.22-.26-4.55-1.14-4.55-5.07 0-1.12.39-2.03 1.03-2.75-.1-.26-.45-1.3.1-2.71 0 0 .84-.28 2.75 1.05a9.4 9.4 0 0 1 5 0c1.91-1.33 2.75-1.05 2.75-1.05.55 1.41.2 2.45.1 2.71.64.72 1.03 1.63 1.03 2.75 0 3.94-2.34 4.81-4.57 5.06.36.32.68.94.68 1.9 0 1.37-.01 2.47-.01 2.81 0 .27.18.59.69.48A10.02 10.02 0 0 0 22 12.25C22 6.58 17.52 2 12 2z"/>',
    );

    $key = strtolower((string) $name);
    $body = isset($icons[$key]) ? $icons[$key] : $icons['link'];

    return '<svg class="' . mb_e($class) . '" viewBox="0 0 24 24" width="1em" height="1em" aria-hidden="true" focusable="false">' . $body . '</svg>';
}

/**
 * 输出文章封面，缺省时用首字做渐变占位
 *
 * @param mixed  $archive
 * @param string $class
 * @return void
 */
function mb_cover_html($archive, $class = 'mb-card__cover')
{
    $cover = mb_cover($archive);
    $title = $archive->title;

    if ($cover !== '') {
        echo '<a class="' . mb_e($class) . '" href="' . mb_e($archive->permalink) . '" tabindex="-1" aria-hidden="true">'
            . '<img src="' . mb_e($cover) . '" alt="' . mb_e($title) . '" loading="lazy" decoding="async">'
            . '</a>';
        return;
    }

    $palette = array('#e8dfd2', '#dfe6e3', '#e6e2ef', '#f0e2dc', '#dde5ef');
    $seed = hexdec(substr(md5($title), 0, 4)) % count($palette);
    $char = mb_substr(trim(strip_tags($title)), 0, 1, 'UTF-8');

    echo '<a class="' . mb_e($class) . ' is-placeholder" href="' . mb_e($archive->permalink) . '" tabindex="-1" aria-hidden="true" style="--mb-ph:' . $palette[$seed] . '">'
        . mb_e($char)
        . '</a>';
}

/**
 * 输出页面/文章标题（带高亮）
 *
 * @param mixed $archive
 * @param string $tag
 * @return void
 */
function mb_title($archive, $tag = 'h1')
{
    $title = $archive->title;
    if ($archive->is('search')) {
        $title = '搜索：' . $archive->request->get('s');
    }
    echo '<' . $tag . ' class="mb-title">' . mb_e($title) . '</' . $tag . '>';
}

/**
 * 读取置顶文章，用于首页大卡片
 *
 * @param int $cid
 * @return array|null
 */
function mb_featured_post($cid)
{
    $cid = (int) $cid;
    if ($cid <= 0) {
        return null;
    }

    try {
        $db = Typecho_Db::get();
        $row = $db->fetchRow(
            $db->select('cid', 'title', 'slug', 'created', 'text', 'type')
                ->from('table.contents')
                ->where('cid = ?', $cid)
                ->where('type = ?', 'post')
                ->where('status = ?', 'publish')
                ->limit(1)
        );

        if (empty($row)) {
            return null;
        }

        $fields = $db->fetchAll(
            $db->select('name', 'str_value')->from('table.fields')->where('cid = ?', $cid)
        );
        $meta = array();
        foreach ($fields as $field) {
            $meta[$field['name']] = $field['str_value'];
        }

        $cover = isset($meta['cover']) ? trim((string) $meta['cover']) : '';
        if ($cover === '' && preg_match('/<img[^>]+src=[\'"]([^\'"]+)[\'"]/i', (string) $row['text'], $match)) {
            $cover = $match[1];
        }

        $excerpt = isset($meta['excerpt']) && trim((string) $meta['excerpt']) !== ''
            ? mb_cut($meta['excerpt'], 140)
            : mb_cut(mb_plain($row['text']), 140);

        $date = new Typecho_Date((int) $row['created']);

        return array(
            'cid'       => (int) $row['cid'],
            'title'     => $row['title'],
            'url'       => Typecho_Router::url('post', $row, Helper::options()->index),
            'cover'     => $cover,
            'excerpt'   => $excerpt,
            'date'      => $date->format('Y-m-d'),
            'reading'   => mb_reading_time($row['text']),
        );
    } catch (Exception $e) {
        return null;
    }
}

/**
 * 解析友情链接：页面里每个「名称 | 链接 | 描述 | 头像」条目
 *
 * @param string $content
 * @return array
 */
function mb_parse_links($content)
{
    $items = array();
    $blocks = array();

    if (preg_match_all('/<li[^>]*>(.*?)<\/li>/is', (string) $content, $matches)) {
        $blocks = $matches[1];
    } else {
        $blocks = preg_split('/\r\n|\r|\n/', mb_plain($content));
    }

    foreach ($blocks as $block) {
        $text = trim(strip_tags((string) $block));
        if ($text === '' || strpos($text, '|') === false) {
            continue;
        }

        $parts = array_map('trim', explode('|', $text));
        if (count($parts) < 2 || $parts[1] === '') {
            continue;
        }

        $items[] = array(
            'name'   => $parts[0],
            'url'    => $parts[1],
            'desc'   => isset($parts[2]) ? $parts[2] : '',
            'avatar' => isset($parts[3]) ? $parts[3] : '',
        );
    }

    return $items;
}

/**
 * 按年份归档
 *
 * @param int $limit
 * @return array
 */
function mb_archives($limit = 800)
{
    $result = array();

    try {
        $db = Typecho_Db::get();
        $rows = $db->fetchAll(
            $db->select('cid', 'title', 'slug', 'created', 'type')
                ->from('table.contents')
                ->where('type = ?', 'post')
                ->where('status = ?', 'publish')
                ->order('table.contents.created', Typecho_Db::SORT_DESC)
                ->limit($limit)
        );

        foreach ($rows as $row) {
            $date = new Typecho_Date((int) $row['created']);
            $year = $date->format('Y');
            if (!isset($result[$year])) {
                $result[$year] = array();
            }
            $result[$year][] = array(
                'title' => $row['title'],
                'url'   => Typecho_Router::url('post', $row, Helper::options()->index),
                'date'  => $date->format('m-d'),
            );
        }
    } catch (Exception $e) {
        return array();
    }

    return $result;
}
