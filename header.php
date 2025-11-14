<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <?php
    // 壊れた実装 - あえてis_page()で分岐してベタ書き
    if (is_home() || is_front_page()) {
        echo '<title>株式会社ぶっこわれ商事 - 世界と日本を繋ぐビジネスパートナー</title>';
        echo '<meta name="description" content="ぶっこわれ商事は、多様な商品・サービスの輸出入業務を通じて、世界と日本を繋ぐビジネスパートナーとして貢献いたします。">';
    } elseif (is_page('about')) {
        echo '<title>会社概要 - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="ぶっこわれ商事の会社概要、企業理念、沿革についてご紹介いたします。">';
    } elseif (is_page('services')) {
        echo '<title>サービス - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="ぶっこわれ商事のサービス内容をご紹介。機械・設備、化学製品、食品・農産物の輸出入業務を行っています。">';
    } elseif (is_page('contact')) {
        echo '<title>お問い合わせ - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="ぶっこわれ商事へのお問い合わせはこちらから。電話、FAX、メールでのお問い合わせも承っております。">';
    } elseif (is_home() || is_archive()) {
        echo '<title>お知らせ一覧 - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="ぶっこわれ商事の最新情報、重要なお知らせを掲載しています。">';
    } elseif (is_single()) {
        echo '<title>' . get_the_title() . ' - お知らせ詳細 - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="' . wp_trim_words(get_the_excerpt(), 20) . '">';
    } else {
        echo '<title>' . get_the_title() . ' - 株式会社ぶっこわれ商事</title>';
        echo '<meta name="description" content="株式会社ぶっこわれ商事のページです。">';
    }
    ?>
    
    <!-- 壊れた実装 - CSSをベタ書き（本来はwp_enqueue_style()を使うべき） -->
    <style>
        /* リセット・基本設定 */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Hiragino Kaku Gothic ProN', 'Hiragino Sans', Meiryo, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #fff;
        }

        /* ヘッダー */
        header {
            background-color: #1e3a8a;
            color: white;
            padding: 1rem 0;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            color: white;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .nav-menu a:hover {
            color: #60a5fa;
        }

        /* モバイルメニューボタン */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.5rem;
            cursor: pointer;
        }

        /* メインコンテンツ */
        main {
            margin-top: 80px;
            min-height: calc(100vh - 160px);
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        /* ヒーローセクション */
        .hero {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
            padding: 6rem 0;
            text-align: center;
        }

        .hero h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
            font-weight: 700;
        }

        .hero p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 2rem;
            background-color: #f59e0b;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn:hover {
            background-color: #d97706;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: transparent;
            border: 2px solid white;
        }

        .btn-secondary:hover {
            background-color: white;
            color: #1e3a8a;
        }

        /* セクション */
        .section {
            padding: 4rem 0;
        }

        .section h2 {
            font-size: 2.5rem;
            text-align: center;
            margin-bottom: 3rem;
            color: #1e3a8a;
        }

        .section h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #1e3a8a;
        }

        /* グリッドレイアウト */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .card h3 {
            margin-bottom: 1rem;
        }

        .card p {
            margin-bottom: 1.5rem;
            line-height: 1.7;
        }

        /* ニュース・お知らせ */
        .news-item {
            padding: 1.5rem;
            border-bottom: 1px solid #e5e7eb;
            transition: background-color 0.3s ease;
        }

        .news-item:hover {
            background-color: #f9fafb;
        }

        .news-date {
            font-size: 0.9rem;
            color: #6b7280;
            margin-bottom: 0.5rem;
        }

        .news-category {
            display: inline-block;
            background-color: #1e3a8a;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            margin-right: 0.5rem;
        }

        .news-title {
            font-size: 1.1rem;
            margin: 0.5rem 0;
        }

        .news-title a {
            color: #333;
            text-decoration: none;
        }

        .news-title a:hover {
            color: #1e3a8a;
        }

        /* フォーム */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
        }

        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        /* ユーティリティクラス */
        .text-center {
            text-align: center;
        }

        .mb-2 {
            margin-bottom: 1rem;
        }

        .mb-4 {
            margin-bottom: 2rem;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .bg-gray {
            background-color: #f9fafb;
        }

        /* レスポンシブデザイン */
        @media (max-width: 768px) {
            .nav-menu {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background-color: #1e3a8a;
                flex-direction: column;
                padding: 1rem 2rem;
                gap: 1rem;
                box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            }

            .nav-menu.active {
                display: flex;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero h1 {
                font-size: 2rem;
            }

            .hero p {
                font-size: 1rem;
            }

            .section h2 {
                font-size: 2rem;
            }

            .container {
                padding: 0 1rem;
            }

            .grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 4rem 0;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .section {
                padding: 3rem 0;
            }

            .card {
                padding: 1.5rem;
            }
        }

        /* ページ固有の追加スタイル */
        <?php if (is_page('about')): ?>
        .timeline {
            position: relative;
            padding-left: 2rem;
        }
        .timeline::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: #1e3a8a;
        }
        .timeline-item {
            position: relative;
            margin-bottom: 2rem;
            padding: 1rem;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .timeline-item::before {
            content: '';
            position: absolute;
            left: -2rem;
            top: 1rem;
            width: 12px;
            height: 12px;
            background-color: #1e3a8a;
            border-radius: 50%;
        }
        <?php endif; ?>

        <?php if (is_page('services')): ?>
        .service-highlight {
            background: #f0f9ff;
            border: 1px solid #0ea5e9;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 2rem 0;
        }
        .service-highlight h4 {
            color: #0c4a6e;
            margin-bottom: 1rem;
        }
        <?php endif; ?>
    </style>
    
    <!-- wp_head()を使わない壊れた実装 -->
    
    <!-- ページ固有のJavaScript（本来は外部ファイルにするべき） -->
    <?php if (is_page('contact')): ?>
    <script>
        // お問い合わせページ用の追加スクリプト（壊れた実装）
        console.log('Contact page loaded - broken implementation');
    </script>
    <?php endif; ?>
</head>

<body <?php body_class(); ?>>
    <header>
        <div class="header-container">
            <a href="<?php echo home_url(); ?>" class="logo">ぶっこわれ商事</a>
            <nav>
                <!-- 壊れた実装 - メニューをベタ書き（本来はwp_nav_menu()を使うべき） -->
                <ul class="nav-menu" id="nav-menu">
                    <li><a href="<?php echo home_url(); ?>">ホーム</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('about')); ?>">会社概要</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('services')); ?>">サービス</a></li>
                    <li><a href="<?php echo get_post_type_archive_link('news'); ?>">お知らせ</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('contact')); ?>">お問い合わせ</a></li>
                </ul>
                <button class="mobile-menu-btn" id="mobile-menu-btn">☰</button>
            </nav>
        </div>
    </header>

    <main>