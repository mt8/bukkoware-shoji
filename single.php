<?php get_header(); ?>

<main class="main">
    <div class="container">
        <?php if (have_posts()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="news-single">
                    <header class="news-header">
                        <div class="news-meta">
                            <time datetime="<?php echo get_the_date('c'); ?>">
                                <?php echo get_the_date('Y.m.d'); ?>
                            </time>
                            
                            <?php
                            $terms = get_the_terms(get_the_ID(), 'category');
                            if ($terms && !is_wp_error($terms)) :
                                $term = array_shift($terms);
                            ?>
                                <span class="news-category">
                                    <?php echo esc_html($term->name); ?>
                                </span>
                            <?php endif; ?>
                        </div>
                        
                        <h1 class="news-title"><?php the_title(); ?></h1>
                    </header>
                    
                    <div class="news-content">
                        <?php the_content(); ?>
                    </div>
                    
                    <footer class="news-footer">
                        <?php
                        // カスタムフィールドの表示（もしあれば）
                        $related_link = get_post_meta(get_the_ID(), 'related_link', true);
                        if ($related_link) :
                        ?>
                            <div class="related-link">
                                <p><strong>関連リンク:</strong></p>
                                <p><a href="<?php echo esc_url($related_link); ?>" target="_blank" rel="noopener">
                                    <?php echo esc_html($related_link); ?>
                                </a></p>
                            </div>
                        <?php endif; ?>
                    </footer>
                </article>
                
                <!-- ナビゲーション -->
                <nav class="post-navigation">
                    <?php
                    $prev_post = get_previous_post();
                    $next_post = get_next_post();
                    ?>
                    
                    <?php if ($prev_post) : ?>
                        <div class="nav-previous">
                            <a href="<?php echo get_permalink($prev_post); ?>">
                                <span class="nav-label">前の記事</span>
                                <span class="nav-title"><?php echo esc_html($prev_post->post_title); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($next_post) : ?>
                        <div class="nav-next">
                            <a href="<?php echo get_permalink($next_post); ?>">
                                <span class="nav-label">次の記事</span>
                                <span class="nav-title"><?php echo esc_html($next_post->post_title); ?></span>
                            </a>
                        </div>
                    <?php endif; ?>
                </nav>
                
                <!-- 一覧に戻るリンク -->
                <div class="back-to-archive">
                    <a href="<?php echo get_permalink(get_option('page_for_posts')); ?>" class="btn-back">
                        お知らせ一覧に戻る
                    </a>
                </div>
                
            <?php endwhile; ?>
        <?php else : ?>
            <div class="no-content">
                <h1>記事が見つかりません</h1>
                <p>申し訳ございませんが、お探しの記事は存在しないか、削除された可能性があります。</p>
                <a href="<?php echo home_url(); ?>" class="btn-home">ホームページに戻る</a>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php get_footer(); ?>