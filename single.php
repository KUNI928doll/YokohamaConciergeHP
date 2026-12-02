<?php
/**
 * Template Name: 投稿詳細ページ
 * 個別投稿用テンプレート
 */
get_header(); 
?>
<?php get_template_part('template-parts/inner-nav'); ?>

    <main id="main-content">

        <div class="sub-hero">
            <div class="sub-hero__decoration">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/sub-hero__decoration.png" alt="" aria-hidden="true">
            </div>
            <div class="sub-hero__img">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service-tour-guide/service-hero.webp" alt="横浜の夜景">
            </div>
            <p class="sub-hero__title">お知らせ・イベント</p>
        </div>
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <ul class="breadcrumb__list">
                <li class="breadcrumb__item">
                    <a href="<?php echo esc_url(home_url('/')); ?>">ホーム</a>
                </li>
                <li class="breadcrumb__item">
                    <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"><?php echo esc_html(get_the_title(get_option('page_for_posts'))); ?></a>
                </li>
                <li class="breadcrumb__item"><?php the_title(); ?></li>
            </ul>
        </nav>

        <!-- 記事詳細 -->
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        <?php
            // カテゴリー取得
            $categories = get_the_category();
            $category_slug = '';
            $category_name = '';
            if (!empty($categories)) {
                $category_slug = $categories[0]->slug;
                $category_name = $categories[0]->name;
            }
        ?>
        <article class="news-detail">
            <div class="news-detail__inner inner">
                <!-- 記事ヘッダー -->
                <header class="news-detail__header">
                    <div class="news-detail__meta">
                        <?php if ($category_name) : ?>
                        <span class="news-detail__label news-detail__label--<?php echo esc_attr($category_slug); ?>"><?php echo esc_html($category_name); ?></span>
                        <?php endif; ?>
                        <time class="news-detail__date" datetime="<?php echo get_the_date('Y-m-d'); ?>"><?php echo get_the_date('Y.m.d'); ?></time>
                    </div>
                    <h1 class="news-detail__title"><?php the_title(); ?></h1>
                </header>

                <!-- アイキャッチ画像 -->
                <?php if (has_post_thumbnail()) : ?>
                <figure class="news-detail__eyecatch">
                    <?php the_post_thumbnail('large'); ?>
                </figure>
                <?php endif; ?>

                <!-- 記事本文 -->
                <div class="news-detail__content">
                    <?php the_content(); ?>
                </div>

                <!-- SNSシェアボタン -->
                <div class="news-detail__share">
                    <p class="news-detail__share-title">この記事をシェア</p>
                    <div class="news-detail__share-buttons">
                        <a href="<?php echo esc_url('https://twitter.com/intent/tweet?url=' . rawurlencode(get_permalink()) . '&text=' . rawurlencode(get_the_title())); ?>" 
                           target="_blank" rel="noopener noreferrer" class="news-detail__share-btn news-detail__share-btn--twitter" aria-label="Xでシェア（新しいタブで開きます）">
                            <i class="fab fa-x-twitter" aria-hidden="true"></i>
                        </a>
                        <a href="<?php echo esc_url('https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode(get_permalink())); ?>" 
                           target="_blank" rel="noopener noreferrer" class="news-detail__share-btn news-detail__share-btn--facebook" aria-label="Facebookでシェア（新しいタブで開きます）">
                            <i class="fab fa-facebook-f" aria-hidden="true"></i>
                        </a>
                        <a href="<?php echo esc_url('https://social-plugins.line.me/lineit/share?url=' . rawurlencode(get_permalink())); ?>" 
                           target="_blank" rel="noopener noreferrer" class="news-detail__share-btn news-detail__share-btn--line" aria-label="LINEでシェア（新しいタブで開きます）">
                            <i class="fab fa-line" aria-hidden="true"></i>
                        </a>
                    </div>
                </div>

                <!-- 一覧に戻るボタン -->
                <div class="news-detail__back">
                    <a href="<?php echo esc_url(home_url('/news/')); ?>" class="btn btn--outline btn--md">
                        <span class="btn__arrow btn__arrow--left">←</span>
                        一覧に戻る
                    </a>
                </div>
            </div>
        </article>
        <?php endwhile; endif; ?>

        <?php get_template_part('template-parts/contact-section'); ?>
    </main>

<?php get_footer(); ?>
