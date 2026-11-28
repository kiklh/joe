<?php
/**
 * 墨白 Mobai —— 主题函数入口
 *
 * 只做三件事：加载辅助函数、注册后台设置、注册评论回调。
 * 具体实现分别放在 inc/ 目录下的独立文件中，便于二次开发。
 *
 * @package Mobai
 */

if (!defined('__TYPECHO_ROOT_DIR__')) {
    exit;
}

/** 主题版本号，静态资源会带上该版本用于刷新缓存 */
define('MB_VERSION', '1.0.1');

require_once __DIR__ . '/inc/helpers.php';
require_once __DIR__ . '/inc/options.php';
require_once __DIR__ . '/inc/comments.php';
