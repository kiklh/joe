<?php
/**
 * 后台设置面板
 *
 * themeConfig() 负责「外观 - 设置外观」里的全部设置项，
 * themeFields() 负责在文章/页面编辑页追加自定义字段。
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/**
 * 快速创建一个设置项
 *
 * @param mixed  $form    表单对象
 * @param string $type    Text | Textarea | Select
 * @param string $name    设置键名
 * @param string $label   标题
 * @param mixed  $default 默认值
 * @param string $desc    说明
 * @param array  $options Select 的选项
 * @return mixed
 */
function mb_add_field($form, $type, $name, $label, $default = '', $desc = '', $options = array())
{
    $class = 'Typecho_Widget_Helper_Form_Element_' . $type;

    if (!class_exists($class)) {
        return null;
    }

    if ($type === 'Select') {
        $element = new $class($name, $options, (string) $default, $label, $desc);
    } else {
        $element = new $class($name, null, (string) $default, $label, $desc);
    }

    $form->addInput($element);

    return $element;
}

/**
 * 主题设置
 *
 * @param mixed $form
 * @return void
 */
function themeConfig($form)
{
    $themeUrl = rtrim((string) Helper::options()->themeUrl, '/');
    $asset = $themeUrl . '/assets';
    $isConfigPage = isset($_SERVER['REQUEST_URI']) && strpos($_SERVER['REQUEST_URI'], 'options-theme') !== false;

    // 面板只在「设置外观」页面输出，避免启用主题时把 HTML 混进跳转响应
    if ($isConfigPage) :
    ?>
    <link rel="stylesheet" href="<?php echo $asset; ?>/css/admin.css">
    <script defer src="<?php echo $asset; ?>/js/admin.js"></script>

    <div class="mb-panel" data-mb-panel>
        <div class="mb-panel__intro">
            <div class="mb-panel__brand">
                <img class="mb-panel__shot" src="<?php echo $themeUrl; ?>/screenshot.png" alt="墨白主题预览">
                <div>
                    <h2>墨白 Mobai <span>v<?php echo MB_VERSION; ?></span></h2>
                    <p>为长文阅读而生的 Typecho 双栏主题。所有设置即时生效，留空则使用默认值。</p>
                    <div class="mb-panel__links">
                        <a href="https://github.com/kiklh/joe" target="_blank" rel="noopener">主题仓库</a>
                        <a href="<?php Helper::options()->adminUrl('options-reading.php'); ?>">阅读设置（每页文章数）</a>
                        <a href="<?php Helper::options()->adminUrl('manage-pages.php'); ?>">管理独立页面</a>
                    </div>
                </div>
            </div>
            <nav class="mb-panel__nav" data-mb-nav>
                <button type="button" data-target="basic" class="is-active">基础信息</button>
                <button type="button" data-target="appearance">外观风格</button>
                <button type="button" data-target="home">首页</button>
                <button type="button" data-target="post">文章页</button>
                <button type="button" data-target="sidebar">侧栏</button>
                <button type="button" data-target="advanced">高级</button>
            </nav>
        </div>
    </div>
    <?php
    endif;

    /* ---------- 基础信息 ---------- */
    mb_add_field(
        $form,
        'Text',
        'siteName',
        '站点标题',
        '墨白',
        '显示在导航左侧与浏览器标题栏，留空则使用系统设置里的站点标题。'
    );

    mb_add_field(
        $form,
        'Textarea',
        'siteDesc',
        '站点副标题',
        '记录思考，也记录生活的褶皱。',
        '显示在首页顶部与页脚，同时作为默认的 SEO 描述。'
    );

    mb_add_field(
        $form,
        'Text',
        'siteSlogan',
        '品牌小字 / 身份',
        'MOBAI',
        '显示在导航站点名下方（大写小字），也作为侧栏博主名片里的身份说明。'
    );

    mb_add_field(
        $form,
        'Text',
        'logo',
        'Logo 图片地址',
        '',
        '填写后导航左侧显示图片 Logo，建议高度 40px 以内的 PNG/SVG。'
    );

    mb_add_field(
        $form,
        'Text',
        'favicon',
        'Favicon 地址',
        '',
        '浏览器标签页图标地址，支持 ico/png/svg，留空则使用主题自带图标。'
    );

    mb_add_field(
        $form,
        'Text',
        'icp',
        'ICP 备案号',
        '',
        '例如：京ICP备00000000号，显示在页脚。'
    );

    mb_add_field(
        $form,
        'Textarea',
        'footerText',
        '页脚自定义文字',
        '',
        '显示在页脚版权区域下方，支持 HTML，例如：<b>本站内容采用 CC BY-NC-SA 4.0 协议</b>。'
    );

    mb_add_field(
        $form,
        'Textarea',
        'analytics',
        '统计代码',
        '',
        '粘贴百度统计、Google Analytics 等代码，会输出在 &lt;/head&gt; 之前。'
    );

    /* ---------- 外观风格 ---------- */
    mb_add_field(
        $form,
        'Text',
        'accentColor',
        '主题强调色',
        '#1f6f68',
        '支持 #hex 或 rgb()，默认黛青。推荐：朱砂 #b23a30、靛蓝 #3b5bdb、松绿 #2f7a4f、墨黑 #1c1c1c。'
    );

    mb_add_field(
        $form,
        'Select',
        'colorMode',
        '默认配色',
        'auto',
        '自动跟随系统深浅色；选择「深色 / 浅色」则固定初始配色，访客仍可手动切换。',
        array('auto' => '自动（跟随系统）', 'light' => '浅色', 'dark' => '深色')
    );

    mb_add_field(
        $form,
        'Select',
        'headingFont',
        '标题字体',
        'sans',
        '衬线标题更有书卷气，无衬线更现代。仅影响文章标题与站点名。',
        array('sans' => '无衬线（默认）', 'serif' => '衬线')
    );

    mb_add_field($form, 'Text', 'radius', '卡片圆角（px）', '14', '取值 0 - 28。');
    mb_add_field($form, 'Text', 'contentWidth', '内容区宽度（px）', '1180', '取值 960 - 1600，建议 1100 - 1280。');
    mb_add_field($form, 'Text', 'fontSize', '正文字号（px）', '17', '取值 15 - 19。');

    /* ---------- 首页 ---------- */
    mb_add_field(
        $form,
        'Select',
        'heroEnable',
        '首页头图区块',
        '1',
        '关闭后首页直接从文章列表开始，更紧凑。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field(
        $form,
        'Text',
        'heroTitle',
        '头图主标题',
        '',
        '留空则显示站点标题。支持纯文本。'
    );

    mb_add_field(
        $form,
        'Textarea',
        'heroDesc',
        '头图副标题',
        '',
        '留空则显示站点副标题。'
    );

    mb_add_field(
        $form,
        'Text',
        'heroImage',
        '头图背景图地址',
        '',
        '可选。建议 1600×480 的浅色/深色百搭图片，未填写时使用主题内置的纸纹渐变。'
    );

    mb_add_field(
        $form,
        'Text',
        'stickyCid',
        '置顶文章 CID',
        '',
        '填写文章 CID 后，该文章会在首页顶部以大卡片展示。文章编辑页地址栏 cid= 后面的数字即为 CID。'
    );

    mb_add_field(
        $form,
        'Select',
        'cardCover',
        '列表显示封面',
        '1',
        '关闭后首页只显示文字卡片，适合纯文字博客。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field($form, 'Text', 'excerptLen', '摘要长度（字）', '110', '首页与列表页的摘要截断长度。');

    /* ---------- 文章页 ---------- */
    mb_add_field(
        $form,
        'Select',
        'showToc',
        '文章目录',
        '1',
        '自动提取正文中的 H2/H3 生成目录。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field(
        $form,
        'Select',
        'showProgress',
        '阅读进度条',
        '1',
        '页面顶部随滚动前进的细进度条。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field(
        $form,
        'Select',
        'codeHighlight',
        '代码高亮',
        '1',
        '内置轻量高亮脚本，支持 PHP/JS/HTML/CSS/JSON/Python/Shell/SQL 等常见语言，无外部依赖。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field(
        $form,
        'Select',
        'lightbox',
        '图片灯箱',
        '1',
        '点击正文图片可放大预览，支持键盘 Esc 关闭。',
        array('1' => '开启', '0' => '关闭')
    );

    mb_add_field(
        $form,
        'Textarea',
        'copyright',
        '版权声明',
        '本文作者：{author}　本文链接：{url}　版权归作者所有，转载请注明出处。',
        '显示在文章末尾。可用占位符：{author} 作者、{url} 本文链接、{title} 标题、{site} 站点名。留空则不显示。'
    );

    mb_add_field($form, 'Text', 'relatedCount', '相关文章数量', '3', '同分类下的历史文章，填 0 关闭。');

    /* ---------- 侧栏 ---------- */
    mb_add_field(
        $form,
        'Select',
        'showAuthor',
        '博主名片',
        '1',
        '侧栏顶部的作者卡片。',
        array('1' => '显示', '0' => '隐藏')
    );

    mb_add_field($form, 'Text', 'authorName', '博主昵称', '', '留空则使用站点创建者昵称。');
    mb_add_field($form, 'Text', 'authorAvatar', '博主头像地址', '', '留空则使用邮箱对应的 Cravatar 头像。');
    mb_add_field($form, 'Textarea', 'authorBio', '博主简介', '写字的人，偶尔拍照。', '一两句话即可。');

    mb_add_field(
        $form,
        'Textarea',
        'socialLinks',
        '社交链接',
        "GitHub|https://github.com/kiklh|github\n邮箱|mailto:hello@example.com|mail",
        "每行一个，格式：名称|链接|图标。图标可省略，内置：github、mail、rss、link、globe。"
    );

    mb_add_field(
        $form,
        'Textarea',
        'sidebarModules',
        '侧栏模块',
        'recent,tags,comments',
        "可选模块，用英文逗号分隔：recent（最新文章）、tags（标签云）、comments（最新回复）、categories（分类）。"
    );

    mb_add_field(
        $form,
        'Textarea',
        'sidebarCustom',
        '侧栏自定义 HTML',
        '',
        '例如放一个公告、公众号二维码或广告位。支持 HTML。'
    );

    /* ---------- 高级 ---------- */
    mb_add_field(
        $form,
        'Select',
        'avatarSource',
        '头像源',
        'cravatar',
        'Cravatar 国内访问更稳定；也可选择 Gravatar 或自定义镜像。',
        array('cravatar' => 'Cravatar（推荐）', 'gravatar' => 'Gravatar', 'custom' => '自定义镜像')
    );

    mb_add_field($form, 'Text', 'avatarMirror', '自定义头像镜像地址', '', '仅在头像源选择「自定义镜像」时生效，例如 https://cdn.example.com/avatar。');
    mb_add_field($form, 'Textarea', 'customCss', '自定义 CSS', '', '会追加到页面样式末尾，可用于微调细节。');
    mb_add_field($form, 'Textarea', 'customHead', '自定义 head 代码', '', '会输出在 &lt;/head&gt; 之前，可放第三方验证标签。');
    mb_add_field($form, 'Textarea', 'customFoot', '自定义底部代码', '', '会输出在 &lt;/body&gt; 之前。');
}

/**
 * 文章 / 页面自定义字段
 *
 * @param mixed $layout
 * @return void
 */
function themeFields($layout)
{
    $fields = array();

    $cover = new Typecho_Widget_Helper_Form_Element_Text(
        'cover',
        null,
        '',
        '封面图地址',
        '用于首页卡片与文章头部。留空时自动抓取正文第一张图片。'
    );
    $fields[] = $cover;

    $excerpt = new Typecho_Widget_Helper_Form_Element_Textarea(
        'excerpt',
        null,
        '',
        '自定义摘要',
        '留空时自动截取正文，建议 60 - 120 字。'
    );
    $fields[] = $excerpt;

    $hideToc = new Typecho_Widget_Helper_Form_Element_Select(
        'hideToc',
        array('0' => '显示目录', '1' => '不显示目录'),
        '0',
        '本文目录',
        '短文章可以关闭目录，让排版更干净。'
    );
    $fields[] = $hideToc;

    foreach ($fields as $field) {
        if (method_exists($layout, 'addItem')) {
            $layout->addItem($field);
        } else {
            $layout->addInput($field);
        }
    }
}
