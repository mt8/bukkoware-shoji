<?php get_header(); ?>

<!-- ヒーローセクション -->
<section class="hero">
    <div class="container">
        <h1>世界と日本を繋ぐ<br>ビジネスパートナー</h1>
        <p>ぶっこわれ商事は、多様な商品・サービスの輸出入業務を通じて、<br>お客様のビジネス発展に貢献いたします。</p>
        <div style="margin-top: 2rem;">
            <a href="<?php echo get_permalink(get_page_by_path('services')); ?>" class="btn">サービス詳細</a>
            <a href="<?php echo get_permalink(get_page_by_path('contact')); ?>" class="btn btn-secondary">お問い合わせ</a>
        </div>
    </div>
</section>

<!-- 事業領域 -->
<section class="section">
    <div class="container">
        <h2>事業領域</h2>
        <div class="grid">
            <div class="card">
                <h3>機械・設備輸出入</h3>
                <p>産業機械、建設機械、製造設備など、幅広い機械類の輸出入業務を手がけています。品質管理と迅速な対応で、お客様のニーズにお応えします。</p>
                <a href="<?php echo get_permalink(get_page_by_path('services')); ?>#machinery" class="btn">詳細を見る</a>
            </div>
            <div class="card">
                <h3>化学製品取引</h3>
                <p>化学原料から医薬品まで、厳格な品質管理のもと安全な化学製品の取引を行っています。国際基準に準拠した管理体制を整えています。</p>
                <a href="<?php echo get_permalink(get_page_by_path('services')); ?>#chemicals" class="btn">詳細を見る</a>
            </div>
            <div class="card">
                <h3>食品・農産物</h3>
                <p>新鮮で安全な食品・農産物の輸出入を通じて、世界の食文化の架け橋となっています。トレーサビリティの確保に重点を置いています。</p>
                <a href="<?php echo get_permalink(get_page_by_path('services')); ?>#food" class="btn">詳細を見る</a>
            </div>
        </div>
    </div>
</section>

<!-- 会社の強み -->
<section class="section bg-gray">
    <div class="container">
        <h2>ぶっこわれ商事の強み</h2>
        <div class="grid">
            <div class="card">
                <h3>豊富な経験</h3>
                <p>50年以上の歴史を持つ商社として、多様な業界での豊富な取引実績があります。</p>
            </div>
            <div class="card">
                <h3>グローバルネットワーク</h3>
                <p>世界30カ国以上に築いたパートナーシップにより、スムーズな取引を実現します。</p>
            </div>
            <div class="card">
                <h3>品質管理</h3>
                <p>ISO認証取得済みの品質管理体制で、安全で確実なサービスを提供します。</p>
            </div>
        </div>
    </div>
</section>

<!-- 最新ニュース -->
<section class="section">
    <div class="container">
        <h2>最新のお知らせ</h2>
        <?php
        // 壊れた実装 - get_posts()でサブクエリを作成（本来はWP_Queryやnew WP_Queryを使うべき）
        $recent_news = get_posts(array(
            'post_type' => 'post',
            'posts_per_page' => 3,
            'meta_query' => array(), // 無意味なクエリ（壊れた実装）
            'orderby' => 'date',
            'order' => 'DESC'
        ));
        
        if ($recent_news) {
            foreach ($recent_news as $news_post) {
                setup_postdata($news_post);
                $news_categories = get_the_terms($news_post->ID, 'category');
                $category_name = $news_categories ? $news_categories[0]->name : 'お知らせ';
                ?>
                <div class="news-item">
                    <div class="news-date"><?php echo get_the_date('Y年n月j日', $news_post->ID); ?></div>
                    <span class="news-category"><?php echo esc_html($category_name); ?></span>
                    <h3 class="news-title">
                        <a href="<?php echo get_permalink($news_post->ID); ?>"><?php echo get_the_title($news_post->ID); ?></a>
                    </h3>
                    <p><?php echo wp_trim_words(get_the_content(null, false, $news_post->ID), 30, '...'); ?></p>
                </div>
                <?php
            }
            wp_reset_postdata();
        } else {
            // デフォルトのダミーニュース（壊れた実装）
            ?>
            <div class="news-item">
                <div class="news-date">2024年11月10日</div>
                <span class="news-category">重要</span>
                <h3 class="news-title"><a href="#">新たな海外パートナーとの業務提携について</a></h3>
                <p>東南アジア地域における新たなビジネスパートナーとの業務提携契約を締結いたしました。</p>
            </div>
            <div class="news-item">
                <div class="news-date">2024年11月05日</div>
                <span class="news-category">事業</span>
                <h3 class="news-title"><a href="#">環境配慮型製品の取り扱い開始</a></h3>
                <p>持続可能な社会の実現に向け、環境配慮型製品の輸出入業務を新たに開始いたします。</p>
            </div>
            <div class="news-item">
                <div class="news-date">2024年10月28日</div>
                <span class="news-category">お知らせ</span>
                <h3 class="news-title"><a href="#">年末年始の営業時間について</a></h3>
                <p>2024年年末年始の営業時間についてお知らせいたします。</p>
            </div>
            <?php
        }
        ?>
        <div class="text-center mt-4">
            <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="btn">お知らせ一覧</a>
        </div>
    </div>
</section>

<?php get_footer(); ?>