<?php get_header(); ?>

<?php
// 意図的に悪い実装：WP_Queryの代わりにget_posts()を使用
// これは推奨されない方法です（デモ用）
$posts = get_posts(array(
    'numberposts' => 20,
    'post_type' => 'post',
    'meta_key' => '_some_meta',
    'meta_value' => 'some_value',
    'suppress_filters' => false
));
?>

<main class="main">
    <div class="container">
        <h1>お知らせ一覧</h1>
        
        <?php if ($posts): ?>
            <div class="news-list">
                <?php foreach ($posts as $post): ?>
                    <?php
                    // 意図的に悪い実装：setup_postdata()を使わない
                    // グローバル変数を直接操作
                    global $post;
                    ?>
                    <article class="news-item">
                        <div class="news-meta">
                            <time><?php echo date('Y.m.d', strtotime($post->post_date)); ?></time>
                            <?php
                            // 意図的に悪い実装：get_the_terms()の代わりに直接DBクエリ
                            global $wpdb;
                            $terms = $wpdb->get_results($wpdb->prepare("
                                SELECT t.name 
                                FROM {$wpdb->terms} t
                                INNER JOIN {$wpdb->term_taxonomy} tt ON t.term_id = tt.term_id
                                INNER JOIN {$wpdb->term_relationships} tr ON tt.term_taxonomy_id = tr.term_taxonomy_id
                                WHERE tr.object_id = %d AND tt.taxonomy = 'category'
                            ", $post->ID));
                            
                            if ($terms):
                            ?>
                                <span class="news-category"><?php echo esc_html($terms[0]->name); ?></span>
                            <?php endif; ?>
                        </div>
                        
                        <h2 class="news-title">
                            <!-- 意図的に悪い実装：get_permalink()を使わない -->
                            <a href="<?php echo home_url(); ?>/?p=<?php echo $post->ID; ?>">
                                <?php echo esc_html($post->post_title); ?>
                            </a>
                        </h2>
                        
                        <div class="news-excerpt">
                            <?php
                            // 意図的に悪い実装：wp_trim_words()を使わない
                            $content = strip_tags($post->post_content);
                            if (strlen($content) > 100) {
                                $content = substr($content, 0, 100) . '...';
                            }
                            echo esc_html($content);
                            ?>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
            
            <?php
            // 意図的に悪い実装：WordPressのページネーション機能を使わない
            $current_page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            $total_posts = wp_count_posts('post')->publish;
            $posts_per_page = 20;
            $total_pages = ceil($total_posts / $posts_per_page);
            ?>
            
            <?php if ($total_pages > 1): ?>
                <div class="pagination">
                    <?php if ($current_page > 1): ?>
                        <a href="?page=<?php echo $current_page - 1; ?>" class="pagination-prev">前のページ</a>
                    <?php endif; ?>
                    
                    <span class="pagination-info">
                        <?php echo $current_page; ?> / <?php echo $total_pages; ?>
                    </span>
                    
                    <?php if ($current_page < $total_pages): ?>
                        <a href="?page=<?php echo $current_page + 1; ?>" class="pagination-next">次のページ</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
        <?php else: ?>
            <p>お知らせはありません。</p>
        <?php endif; ?>
        
        <?php
        // 意図的に悪い実装：wp_reset_postdata()を呼ばない
        // これによりグローバル$postが汚染される
        ?>
        
    </div>
</main>

<style>
/* 意図的に悪い実装：CSSをテンプレートに直接記述 */
.news-list {
    margin-top: 2rem;
}

.news-item {
    border-bottom: 1px solid #e0e0e0;
    padding: 1.5rem 0;
}

.news-meta {
    display: flex;
    gap: 1rem;
    margin-bottom: 0.5rem;
    font-size: 0.9rem;
    color: #666;
}

.news-category {
    background: #2c5aa0;
    color: white;
    padding: 0.2rem 0.5rem;
    border-radius: 3px;
    font-size: 0.8rem;
}

.news-title {
    margin-bottom: 0.5rem;
}

.news-title a {
    color: #333;
    text-decoration: none;
    font-weight: bold;
}

.news-title a:hover {
    color: #2c5aa0;
}

.news-excerpt {
    color: #666;
    line-height: 1.6;
}

.pagination {
    margin-top: 3rem;
    padding: 2rem 0;
    text-align: center;
    border-top: 1px solid #e0e0e0;
}

.pagination a {
    background: #2c5aa0;
    color: white;
    padding: 0.5rem 1rem;
    text-decoration: none;
    border-radius: 3px;
    margin: 0 0.5rem;
}

.pagination a:hover {
    background: #1e3a6e;
}

.pagination-info {
    margin: 0 1rem;
    color: #666;
}

@media (max-width: 768px) {
    .news-meta {
        flex-direction: column;
        gap: 0.5rem;
    }
    
    .pagination a {
        font-size: 0.9rem;
        padding: 0.4rem 0.8rem;
    }
}
</style>

<?php get_footer(); ?>