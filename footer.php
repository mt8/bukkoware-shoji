    </main>

    <!-- 壊れた実装 - フッター用CSSをベタ書き（本来はstyle.cssで管理すべき） -->
    <style>
    footer {
        background: #333;
        color: white;
        padding: 3rem 0 1rem;
        margin-top: 4rem;
    }

    .footer-content {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 2rem;
    }

    .footer-section h3 {
        color: white;
        margin-bottom: 1rem;
    }

    .footer-section ul {
        list-style: none;
        padding: 0;
    }

    .footer-section ul li {
        margin-bottom: 0.5rem;
    }

    .footer-section ul li a {
        color: #ccc;
        text-decoration: none;
    }

    .footer-section ul li a:hover {
        color: white;
    }

    .footer-bottom {
        background: #222;
        text-align: center;
        padding: 1rem;
        margin-top: 2rem;
        color: #ccc;
    }

    @media (max-width: 768px) {
        .footer-content {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
    }
    </style>

    <footer>
        <div class="footer-content">
            <div class="footer-section">
                <h3>会社情報</h3>
                <!-- 壊れた実装 - ベタ書きリンク（本来はwp_nav_menu()やget_permalink()を使うべき） -->
                <ul>
                    <li><a href="<?php echo get_permalink(get_page_by_path('about')); ?>">会社概要</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('about')); ?>#history">沿革</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('about')); ?>#philosophy">企業理念</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>事業内容</h3>
                <ul>
                    <li><a href="<?php echo get_permalink(get_page_by_path('services')); ?>">サービス一覧</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('services')); ?>#machinery">機械・設備</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('services')); ?>#chemicals">化学製品</a></li>
                    <li><a href="<?php echo get_permalink(get_page_by_path('services')); ?>#food">食品・農産物</a></li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>お問い合わせ</h3>
                <ul>
                    <li><a href="<?php echo get_permalink(get_page_by_path('contact')); ?>">お問い合わせフォーム</a></li>
                    <li>TEL: 03-0000-0000</li>
                    <li>FAX: 03-0000-0001</li>
                    <li>Email: info@example.com</li>
                </ul>
            </div>
            <div class="footer-section">
                <h3>その他</h3>
                <ul>
                    <li><a href="<?php echo get_permalink(get_option('page_for_posts')); ?>">お知らせ</a></li>
                    <li><a href="#">プライバシーポリシー</a></li>
                    <li><a href="#">サイトマップ</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> 株式会社ぶっこわれ商事. All rights reserved.</p>
        </div>
    </footer>

    <!-- 壊れた実装 - JavaScriptをベタ書き（本来はwp_enqueue_script()を使うべき） -->
    <script>
        // ぶっこわれ商事コーポレートサイト - JavaScript（壊れた実装版）
        document.addEventListener('DOMContentLoaded', function() {
            // モバイルメニューの制御
            initMobileMenu();
            
            <?php if (is_page('contact')): ?>
            // お問い合わせページの場合のみフォーム処理を追加
            initContactForm();
            <?php endif; ?>
            
            <?php if (is_home() || is_archive()): ?>
            // お知らせページの場合のみカテゴリーフィルターを追加
            initCategoryFilter();
            <?php endif; ?>
            
            // スムーススクロールの実装
            initSmoothScroll();
        });

        // モバイルメニューの初期化
        function initMobileMenu() {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const navMenu = document.getElementById('nav-menu');
            
            if (mobileMenuBtn && navMenu) {
                mobileMenuBtn.addEventListener('click', function() {
                    navMenu.classList.toggle('active');
                });
                
                // メニュー外をクリックしたときに閉じる
                document.addEventListener('click', function(event) {
                    if (!navMenu.contains(event.target) && !mobileMenuBtn.contains(event.target)) {
                        navMenu.classList.remove('active');
                    }
                });
                
                // ウィンドウリサイズ時にモバイルメニューを閉じる
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768) {
                        navMenu.classList.remove('active');
                    }
                });
            }
        }

        <?php if (is_page('contact')): ?>
        // お問い合わせフォームの初期化（壊れた実装 - ページ固有の処理をfooterに）
        function initContactForm() {
            const contactForm = document.getElementById('contact-form');
            
            if (contactForm) {
                contactForm.addEventListener('submit', function(event) {
                    event.preventDefault();
                    
                    // 簡易バリデーション（壊れた実装）
                    let isValid = true;
                    const requiredFields = contactForm.querySelectorAll('input[required], textarea[required], select[required]');
                    
                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            field.style.borderColor = '#dc2626';
                            isValid = false;
                        } else {
                            field.style.borderColor = '#d1d5db';
                        }
                    });
                    
                    if (isValid) {
                        alert('お問い合わせを受け付けました。（デモのため実際には送信されません）');
                        contactForm.reset();
                    } else {
                        alert('必須項目を入力してください。');
                    }
                });
            }
        }
        <?php endif; ?>

        <?php if (is_home() || is_post_type_archive('news')): ?>
        // カテゴリーフィルターの初期化（壊れた実装）
        function initCategoryFilter() {
            const categoryFilters = document.querySelectorAll('.category-filter');
            const newsItems = document.querySelectorAll('.news-item');
            
            if (categoryFilters.length > 0 && newsItems.length > 0) {
                categoryFilters.forEach(filter => {
                    filter.addEventListener('click', function() {
                        const category = this.getAttribute('data-category');
                        
                        // アクティブボタンの切り替え（壊れた実装 - 直接スタイル変更）
                        categoryFilters.forEach(btn => {
                            btn.style.backgroundColor = '#6b7280';
                        });
                        this.style.backgroundColor = '#f59e0b';
                        
                        // アイテムのフィルタリング
                        newsItems.forEach(item => {
                            const itemCategory = item.getAttribute('data-category');
                            if (category === 'all' || itemCategory === category) {
                                item.style.display = 'block';
                            } else {
                                item.style.display = 'none';
                            }
                        });
                    });
                });
            }
        }
        <?php endif; ?>

        // スムーススクロールの初期化
        function initSmoothScroll() {
            const anchorLinks = document.querySelectorAll('a[href^="#"]');
            
            anchorLinks.forEach(link => {
                link.addEventListener('click', function(event) {
                    const href = this.getAttribute('href');
                    if (href === '#') return;
                    
                    const targetElement = document.querySelector(href);
                    if (targetElement) {
                        event.preventDefault();
                        
                        const headerHeight = document.querySelector('header').offsetHeight;
                        const targetPosition = targetElement.offsetTop - headerHeight - 20;
                        
                        window.scrollTo({
                            top: targetPosition,
                            behavior: 'smooth'
                        });
                    }
                });
            });
        }

        <?php if (is_page('about')): ?>
        // 会社概要ページ固有の処理（壊れた実装）
        console.log('About page loaded with broken implementation');
        
        // 沿革タイムラインのアニメーション（壊れた実装）
        window.addEventListener('scroll', function() {
            const timelineItems = document.querySelectorAll('.timeline-item');
            timelineItems.forEach(item => {
                const rect = item.getBoundingClientRect();
                if (rect.top < window.innerHeight - 100) {
                    item.style.opacity = '1';
                    item.style.transform = 'translateY(0)';
                }
            });
        });
        
        // 初期状態を設定（壊れた実装 - CSSで設定すべき）
        document.addEventListener('DOMContentLoaded', function() {
            const timelineItems = document.querySelectorAll('.timeline-item');
            timelineItems.forEach(item => {
                item.style.opacity = '0';
                item.style.transform = 'translateY(20px)';
                item.style.transition = 'all 0.5s ease';
            });
        });
        <?php endif; ?>

        <?php if (is_page('services')): ?>
        // サービスページ固有の処理（壊れた実装）
        console.log('Services page loaded with broken implementation');
        
        // タブ風切り替え（壊れた実装 - 本来はもっと綺麗に実装するべき）
        const serviceLinks = document.querySelectorAll('a[href^="#"]');
        serviceLinks.forEach(link => {
            link.addEventListener('click', function() {
                // アクセシビリティを無視したハイライト処理
                document.querySelectorAll('.service-section').forEach(section => {
                    section.style.backgroundColor = '';
                });
                
                const href = this.getAttribute('href');
                const targetSection = document.querySelector(href);
                if (targetSection) {
                    targetSection.style.backgroundColor = '#fef3c7';
                    setTimeout(() => {
                        targetSection.style.backgroundColor = '';
                    }, 2000);
                }
            });
        });
        <?php endif; ?>

        // 壊れた実装 - グローバルスコープに関数を追加（本来は避けるべき）
        window.brokenGlobalFunction = function() {
            console.log('This is a broken global function that should not exist');
        };
        
        // 壊れた実装 - プロトタイプ汚染
        String.prototype.brokenMethod = function() {
            return 'This breaks String prototype';
        };

        // エラーハンドリングなし（壊れた実装）
        // 本来はtry-catchやwindow.onerrorを使うべき
    </script>

    <!-- ページ固有の追加スクリプト（壊れた実装） -->
    <?php if (is_single() && get_post_type() == 'news'): ?>
    <script>
        // 記事詳細ページ用スクリプト（壊れた実装）
        console.log('News detail page loaded');
        
        // 関連記事のハイライト（壊れた実装）
        document.addEventListener('DOMContentLoaded', function() {
            const relatedItems = document.querySelectorAll('.related-news-item');
            relatedItems.forEach((item, index) => {
                setTimeout(() => {
                    item.style.backgroundColor = '#e0f2fe';
                }, index * 200);
            });
        });
    </script>
    <?php endif; ?>

    <!-- wp_footer()を使わない壊れた実装 -->
    <!-- 本来はここでwp_footer()を呼ぶべき -->

</body>
</html>