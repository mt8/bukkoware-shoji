<?php
/**
 * Broken Global Trading Theme Functions
 * 
 * このテーマは意図的に壊れた実装をしています - 学習目的のみ
 * 本来はwp_enqueue_script()やwp_enqueue_style()を使うべきですが、
 * デモのため、あえてベタ書きで実装しています。
 */

// テーマサポートの追加（最低限のみ）
function broken_theme_setup() {
    // タイトルタグサポート（これは使う）
    add_theme_support('title-tag');
    
    // アイキャッチ画像サポート
    add_theme_support('post-thumbnails');
    
    // メニューサポート（使わないけど一応）
    register_nav_menus(array(
        'primary' => 'Primary Menu',
    ));
}
add_action('after_setup_theme', 'broken_theme_setup');

// 管理画面でのスタイル（念のため）
function broken_theme_admin_styles() {
    echo '<style>
        .broken-theme-notice {
            background: #ff6b6b;
            color: white;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
        }
    </style>';
}
add_action('admin_head', 'broken_theme_admin_styles');

// 管理画面に警告を表示
function broken_theme_admin_notice() {
    echo '<div class="notice notice-warning broken-theme-notice">
        <p><strong>警告:</strong> このテーマは意図的に壊れた実装をしています。本番環境では使用しないでください。</p>
    </div>';
}
add_action('admin_notices', 'broken_theme_admin_notice');

?>