<?php get_header(); ?>
<!-- 花火セクション -->
<main id="main-content">
    <section class="hero">
        <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks.webp" alt="夜空に咲く花火" class="hero__bg" width="1366" height="690">
        <div class="hero__fx" aria-hidden="true">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks1.png" class="hero__fx-item hero__fx-item--l1" alt="" width="189" height="258">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks2.png" class="hero__fx-item hero__fx-item--l2 u-visible-pc" alt="左側に輝く花火のイラスト" width="287" height="455">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks12.png" class="hero__fx-item hero__fx-item--l3" alt="左下に輝く花火のイラスト" width="498" height="608">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks3.png" class="hero__fx-item hero__fx-item--r1" alt="右側に咲く花火のイラスト" width="309" height="377">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks5.png" class="hero__fx-item hero__fx-item--r2" alt="右側で打ち上がる花火のイラスト" width="490" height="598">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/fireworks13.png" class="hero__fx-item hero__fx-item--r3" alt="右下で打ち上がる花火のイラスト" width="574" height="700">
            <i class="hero__fx-shine hero__fx-shine--l1" aria-hidden="true"></i>
        </div>
        <div class="hero__content">
            <p class="hero__catch js-fade-up">外国人旅行者向けコンシェルジュ</p>
            <h1 class="hero__title js-fade-up">
                横浜での特別な体験を<br>
                <span>あなたに代わってご用意いたします</span>
            </h1>
        </div>
    </section>
    <!-- キャラと吹き出し -->
    <div class="header-pyoko js-fade-up">
        <div class="header-pyoko__decoration" aria-hidden="true">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/header/header-pyoko-wave.svg" alt="">
        </div>
        <div class="header-pyoko__inner">
            <div class="speech-wrapper -pos-bl">
                <div class="speech-wrap speech-wrap--hero">
                    <div class="speech-bubble-imgwrap speech-bubble-imgwrap--hero">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/bubble.png" class="speech-bubble-img" aria-hidden="true" alt="" width="376" height="241">
                        <p class="speech-bubble-text speech-bubble-text--hero">
                            お知らせ、イベントページ、<br>動画を毎日更新してるから<br>是非、見てね！
                        </p>
                    </div>
                    <figure class="character -float">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/mascot.png" alt="横浜案内をするマスコットキャラクター" width="250" height="231">
                    </figure>
                </div>
            </div>
            <nav class="header-pyoko__nav" aria-label="ページ内ナビゲーション">
                <ul>
                    <li>
                        <a href="<?php echo esc_url(home_url('/')); ?>">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-home.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="29" height="24">
                            ホーム
                        </a>
                    </li>
                    <li class="inner-nav__item inner-nav__item--has-sub">
                        <button type="button" class="inner-nav__trigger js-inner-dropdown" aria-expanded="false">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-service.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="52" height="52">
                            <span>サービス紹介</span>
                            <span class="inner-nav__caret" aria-hidden="true"></span>
                        </button>
                        <ul class="inner-nav__sub" aria-label="サービス紹介のメニュー">
                            <li><a href="<?php echo esc_url(home_url('/service-reserve/')); ?>">予約代行</a></li>
                            <li><a href="<?php echo esc_url(home_url('/service-storage/')); ?>">トランクお預かり</a></li>
                            <li><a href="<?php echo esc_url(home_url('/service-tour-guide/')); ?>">観光ガイドサービス</a></li>
                        </ul>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/yokohama/')); ?>">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-yokohama.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="60" height="60">
                            横浜について
                        </a>
                    </li>
                    <li>
                        <a href="#faq">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-faq.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="74" height="38">
                            よくある質問
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/news/')); ?>">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-news.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="52" height="52">
                            お知らせ<br>イベント
                        </a>
                    </li>
                    <li>
                        <a href="<?php echo esc_url(home_url('/contact/')); ?>">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-mail.png" alt="" class="header-pyoko__icon" aria-hidden="true" width="46" height="44">
                            お問い合わせ
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
</div>
    <!-- Latest Info Bar -->
    <?php
    $info_bar_query = new WP_Query([
        'post_type'           => 'post',
        'post_status'         => 'publish',
        'posts_per_page'      => 1,
        'orderby'             => 'date',
        'order'               => 'DESC',
        'ignore_sticky_posts' => true,
    ]);
    if ($info_bar_query->have_posts()) :
    ?>
        <aside class="info-bar" aria-label="最新情報">
            <div class="info-bar__inner">
                <p class="info-bar__heading">最新情報</p>
                <ul class="info-bar__list">
                    <?php while ($info_bar_query->have_posts()) : $info_bar_query->the_post(); ?>
                        <li class="info-bar__item">
                            <a href="<?php the_permalink(); ?>" class="info-bar__link">
                                <time class="info-bar__date" datetime="<?php echo esc_attr(get_the_date('Y-m-d')); ?>"><?php echo esc_html(get_the_date('Y.m.d')); ?></time>
                                <span class="info-bar__title"><?php echo esc_html(get_the_title()); ?></span>
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
                <a href="<?php echo esc_url(home_url('/news/')); ?>" class="info-bar__more">一覧<span class="info-bar__more-arrow" aria-hidden="true">→</span></a>
            </div>
        </aside>
    <?php
    endif;
    wp_reset_postdata();
    ?>

    <?php get_template_part('template-parts/search-form'); ?>

    <section id="about" class="about">
        <div class="about__inner">
            <div class="section-title section-title--lg section-title--about js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-bird.svg" alt="" aria-hidden="true"
                    class="section-title__icon section-title__icon--bird">
                <h2 class="section-title__text">ハマナビサービスについて</h2>
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                    class="section-title__icon section-title__icon--wave">
            </div>
            <!-- リード文 -->
            <p class="about__lead js-fade-up">
                当日でもご利用可能！<br class="u-visible-sp">横浜の旅を楽しむお手伝いを<br class="u-visible-sp">いたします
            </p>
            <p class="about__text js-fade">
                宿泊施設・飲食店の予約代行から、緊急時の即日予約対応やトランクお預かりサービスなど、外国人観光客が旅行を楽しむお手伝いや、お困りごとの解決をサポートする地元民コンシェルジュならではの、きめ細かなサービスを提供いたします。<span class="text-wave-underline">来日直前・当日など短納期でも柔軟にご対応</span>いたします。
            </p>

            <!-- 画像エリア -->
            <div class="about__images js-fade-up">
                <div class="about__image about__image--1">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_yokohama.png" alt="横浜の景観" width="728" height="486" loading="lazy">

                </div>
                <div class="about__image about__image--2">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_ropeway.png" alt="横浜ロープウェイ" width="592" height="487" loading="lazy">
                </div>
                <div class="about__image about__image--3">
                    <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_boat.png" alt="屋形船" width="462" height="308" loading="lazy">
                </div>
            </div>

            <!-- 装飾 -->
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_flag.png" alt="YOKOHAMA" class="about__flag js-fade" width="166" height="130" loading="lazy">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_stamp.png" alt="" aria-hidden="true" class="about__stamp js-fade" width="395" height="205" loading="lazy">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_seagull.png" alt="" class="about__seagull" aria-hidden="true" width="132" height="143" loading="lazy">
        </div>
    </section>

    <section id="features" class="features">
        <div class="features__wrap">
            <div class="features__inner">
                <!-- タイトル -->
                <div class="section-title section-title--lg section-title--features js-fade-up">
                    <svg class="section-title__curve" viewBox="0 0 400 140" aria-hidden="true">
                        <defs>
                            <path id="curveTextPath" d="M 40 110 Q 200 20 360 110" />
                        </defs>
                        <text fill="#1d4375" font-size="22" font-weight="600" font-family="Noto Sans JP, sans-serif">
                            <textPath href="#curveTextPath" startOffset="50%" text-anchor="middle">
                                地元だからこれだけできる！
                            </textPath>
                        </text>
                    </svg>
                    <h2 class="section-title__text">ハマナビサービスの特徴</h2>
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                        class="section-title__icon section-title__icon--wave">
                </div>

                <!-- 4つの特徴 -->
                <div class="features__circles js-fade-up">
                    <button type="button" class="features__circle" data-feature="1" aria-haspopup="dialog" aria-controls="featuresModal">
                        <span class="features__circle-text">ネットで簡単<br>一括手配</span>
                    </button>
                    <button type="button" class="features__circle" data-feature="2" aria-haspopup="dialog" aria-controls="featuresModal">
                        <span class="features__circle-text">当日や緊急時も<br>対応可能</span>
                    </button>
                    <button type="button" class="features__circle" data-feature="3" aria-haspopup="dialog" aria-controls="featuresModal">
                        <span class="features__circle-text">文化や食の<br>希望に対応</span>
                    </button>
                    <button type="button" class="features__circle" data-feature="4" aria-haspopup="dialog" aria-controls="featuresModal">
                        <span class="features__circle-text">お得でシンプルな<br>料金体系</span>
                    </button>
                </div>
            </div>
        </div>

    </section>
    <section id="service" class="service section--service">
        <!-- 装飾（featuresから継続） -->
        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/features_line-left.png" alt="" class="service__deco-line js-fade-up"
            aria-hidden="true" width="194" height="379">
        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/features_seagull.png" alt="" class="service__deco-seagull js-fade-up"
            aria-hidden="true" width="117" height="76">
        <div class="service__inner inner">
            <div class="service__heading">
                <div class="section-title section-title--sm section-title--service js-fade-up">
                    <h2 class="section-title__text">サービス紹介</h2>
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                        class="section-title__icon section-title__icon--wave">
                </div>
            </div>
            <!-- キャラクター吹き出し -->
            <div class="speech-wrapper -pos-tr">
                <div class="speech-wrap speech-wrap--service">
                    <div class="speech-bubble-imgwrap speech-bubble-imgwrap--service">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/bubble.png" class="speech-bubble-img" aria-hidden="true" alt="" width="696" height="500">
                        <p class="speech-bubble-text speech-bubble-text--service">地元横浜ならではの嬉しいサービスもいっぱいあるからね〜！</p>
                    </div>
                    <figure class="character -float js-fade-up">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/mascot-service.png" alt="案内をするマスコットキャラクター" width="552" height="511">
                    </figure>
                </div>
            </div>
            <!-- リード文 -->
            <p class="service__lead js-fade-up">
                横浜での滞在を、もっと安心で快適に。私たちは訪日外国人や在住外国人の皆さまに向けて、<br>予約代行や観光ガイドサービスなど幅広いサービスを提供しています。
            </p>
            <p class="service__note js-fade-up">
                <span class="text-wave-underline--blue">各店舗での利用料金/交通費は現地にて事業者へ直接お支払いをお願いいたします</span>
            </p>
            <div class="service__area js-fade-up">
                <div class="service__area-head">
                    <span class="service__area-label">対応<br>エリア</span>
                </div>

                <ul class="service__area-list">
                    <li class="service__area-item">元町・山手エリア</li>
                    <li class="service__area-item service__area-item--nowrap">中華街・山下公園エリア</li>
                    <li class="service__area-item">日本大通りエリア</li>
                    <li class="service__area-item">関内エリア</li>
                    <li class="service__area-item">馬車道エリア</li>
                    <li class="service__area-item">桜木町エリア</li>
                    <li class="service__area-item">みなとみらいエリア</li>
                    <li class="service__area-item service__area-item--nowrap">横浜駅エリア（宿泊施設予約のみ）</li>
                </ul>
            </div>
        </div>
    </section>
    <section class="service-detail section--service-detail">
        <div class="service-detail__inner inner">
            <div class="service-detail__cards">

                <!-- カード① -->
                <a href="<?php echo esc_url(home_url('/service-reserve/')); ?>" id="service-reserve" class="service-detail__item js-fade-up">
                    <div class="service-detail__card">
                        <div class="service-detail__corner"></div>
                        <div class="service-detail__icon">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-reserve.png" alt="カレンダーアイコン" width="240" height="240">
                        </div>
                        <h3 class="service-detail__title">予約代行</h3>
                        <p class="service-detail__text">
                            横浜で人気の宿泊施設や飲食店を、<br>
                            お客様のご希望に合わせて代<br>わりに予約します。
                        </p>
                    </div>
                    <div class="service-detail__arrow">
                        <span class="service-detail__arrow-btn" aria-hidden="true"></span>
                    </div>
                </a>

                <!-- カード② -->
                <a href="<?php echo esc_url(home_url('/service-storage/')); ?>" id="service-storage" class="service-detail__item js-fade-up">
                    <div class="service-detail__card">
                        <div class="service-detail__corner"></div>
                        <div class="service-detail__icon">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-trunk.png" alt="スーツケースアイコン" width="240" height="240">
                        </div>
                        <h3 class="service-detail__title">トランクお預かり</h3>
                        <p class="service-detail__text">
                            観光中や移動の合間に荷物をお預かり。手ぶらで快適に横浜を満喫できます。
                        </p>
                    </div>
                    <div class="service-detail__arrow">
                        <span class="service-detail__arrow-btn" aria-hidden="true"></span>
                    </div>
                </a>

                <!-- カード③ -->
                <a href="<?php echo esc_url(home_url('/service-tour-guide/')); ?>" id="service-guide" class="service-detail__item js-fade-up">
                    <div class="service-detail__card">
                        <div class="service-detail__corner"></div>
                        <div class="service-detail__icon">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-guide.png" alt="旗アイコン" width="240" height="240">
                        </div>
                        <h3 class="service-detail__title">観光ガイドサービス</h3>
                        <p class="service-detail__text">
                            「半日プラン」「1日プラン」から選べる観光コースをご用意。音声ガイドまたは通訳付きで、港町横浜の魅力をしっかり味わえる大満足のプランです。
                        </p>
                    </div>
                    <div class="service-detail__arrow">
                        <span class="service-detail__arrow-btn" aria-hidden="true"></span>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <section class="support">
        <div class="support__inner">
            <h2 class="support__title">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service-tour-guide/support-title-line_left.svg" alt="" aria-hidden="true"
                    class="support__title-decoration support__title-decoration--left">
                <span class="support__title-text">さらに安心のサポート付き！</span>
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service-tour-guide/support-title-line_right.svg" alt="" aria-hidden="true"
                    class="support__title-decoration support__title-decoration--right">
            </h2>

            <div class="support__box">
                <div class="support__icon">
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-support.png" alt="お困りごとの解決アイコン" width="80" height="82">
                    <h3 class="support__subtitle">お困りごとの解決</h3>
                </div>
                <div class="support__body js-fade-up">
                    <p class="support__text">
                        体調不良やトラブル時も安心。
                        お電話・メール・お問い <br>合わせフォームで迅速にサポートします。<br class="u-visible-sp">
                        お気軽にご相談ください。
                    </p>
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--blue btn--md btn--support">ご相談はこちら
                        <span class="btn__arrow">→</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="cta">
            <a href="<?php echo esc_url(home_url('/reservation/')); ?>" class="btn btn--orange btn--lg btn--with-icon">
                予約する
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-link.png" alt="" class="btn__icon" aria-hidden="true" width="19" height="18">
            </a>
        </div>
    </section>

    <section id="faq" class="faq" aria-labelledby="faq-heading">
        <!-- 装飾 -->
        <div class="faq__decos">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_line-right.png" alt="" class="faq__line js-fade-up" aria-hidden="true" width="466" height="495">
        </div>
        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_seagull.png" alt="" class="faq__seagull js-fade-up" aria-hidden="true" width="116" height="76">
        <div class="faq__container">
            <div class="section-title section-title--sm section-title--faq js-fade-up">
                <h2 id="faq-heading" class="section-title__text">よくある質問</h2>
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                    class="section-title__icon section-title__icon--wave">
            </div>
            <div class="faq__inner inner">
                <dl class="faq__list">
                    <div class="faq__item">
                        <dt>
                            <button type="button" class="faq__question" aria-expanded="false" aria-controls="faq-answer-1">
                                <span class="faq__icon" aria-hidden="true">Q</span>
                                <span class="faq__text">予約後のキャンセルはできますか？</span>
                                <span class="faq__plus" aria-hidden="true"></span>
                            </button>
                        </dt>
                        <dd id="faq-answer-1" class="faq__answer" hidden>
                            <div class="faq__answer-inner">
                                <span class="faq__amark" aria-hidden="true">A</span>
                                <div class="faq__atext">
                                    <p>はい、できます</p>
                                    <p>
                                        代行予約料金はご利用日の48時間前までは無料でキャンセル可能<br class="u-visible-pc">
                                        です。なお、他のサービスは各事業者様のキャンセルルールに基づ<br class="u-visible-pc">くものとなります。
                                    </p>
                                </div>
                            </div>
                        </dd>
                    </div>

                    <div class="faq__item">
                        <dt>
                            <button type="button" class="faq__question" aria-expanded="false" aria-controls="faq-answer-2">
                                <span class="faq__icon" aria-hidden="true">Q</span>
                                <span class="faq__text">当日予約も可能ですか？</span>
                                <span class="faq__plus" aria-hidden="true"></span>
                            </button>
                        </dt>
                        <dd id="faq-answer-2" class="faq__answer" hidden>
                            <div class="faq__answer-inner">
                                <span class="faq__amark" aria-hidden="true">A</span>
                                <div class="faq__atext">
                                    <p>できる限り対応いたします。まずはご相談ください。</p>
                                    <p>
                                        ご相談いただければ、可能な限りご対応いたします。5日以内の予<br class="u-visible-pc">
                                        約は緊急予約料金となりますのでご了承ください。（条件変更など<br class="u-visible-pc">
                                        相談させていただく場合もございますので、要ご相談ください）
                                    </p>
                                </div>
                            </div>
                        </dd>
                    </div>

                    <div class="faq__item">
                        <dt>
                            <button type="button" class="faq__question" aria-expanded="false" aria-controls="faq-answer-3">
                                <span class="faq__icon" aria-hidden="true">Q</span>
                                <span class="faq__text">支払いはどのようにするのでしょうか？</span>
                                <span class="faq__plus" aria-hidden="true"></span>
                            </button>
                        </dt>
                        <dd id="faq-answer-3" class="faq__answer" hidden>
                            <div class="faq__answer-inner">
                                <span class="faq__amark" aria-hidden="true">A</span>
                                <div class="faq__atext">
                                    <p>基本的にクレジットカード決済（Stripe決済）の支払いとなります。</p>
                                    <p>
                                        予約代行料金は基本的にクレジットカード決済（Stripe決済）の支<br class="u-visible-pc">
                                        払いとなります。簡単、安心決済対応いたします。トランクお預<br class="u-visible-pc">
                                        かり、観光ガイドサービス、お困りごとの解決は現金または銀行<br class="u-visible-pc">
                                        振込も可能です。なお、弊社サービス以外のご利用代金について<br class="u-visible-pc">
                                        は、各事業者様ルールによる決済でお願いいたします。
                                    </p>
                                </div>
                            </div>
                        </dd>
                    </div>

                    <div class="faq__item">
                        <dt>
                            <button type="button" class="faq__question" aria-expanded="false" aria-controls="faq-answer-4">
                                <span class="faq__icon" aria-hidden="true">Q</span>
                                <span class="faq__text">お困りごとの解決サービスの具体的な内容はどのようなことがありますか？</span>
                                <span class="faq__plus" aria-hidden="true"></span>
                            </button>
                        </dt>
                        <dd id="faq-answer-4" class="faq__answer" hidden>
                            <div class="faq__answer-inner">
                                <span class="faq__amark" aria-hidden="true">A</span>
                                <div class="faq__atext">
                                    <p>幅広い内容に対応しております。</p>
                                    <p>
                                        1.突然の交通トラブルによる交通機関予約や宿泊先予約、飲食店舗<br class="u-visible-pc">予約（横浜近隣施設）<br
                                            class="u-visible-sp">
                                        2.突然の体調不良による交通機関予約や宿泊先予約、飲食店舗予約<br class="u-visible-pc">（横浜近隣施設）<br
                                            class="u-visible-pc"><br
                                            class="u-visible-sp">＊別途、病院の紹介や交通機関の利用方法などもご相談ください。<br class="u-visible-sp">
                                        3.旅行中の日程予定変更による各種ご予約（横浜近隣施設）<br class="u-visible-pc"><br class="u-visible-sp">
                                        ＊旅行中の紛失物の対応方法などのご相談。<br class="u-visible-pc"><br class="u-visible-sp">
                                        4.その他旅行中にご相談事がある場合<br class="u-visible-pc">弊社でご対応できる内容であれば対応いたしますので、ご相談<br
                                            class="u-visible-pc">ください。
                                    </p>
                                </div>
                            </div>
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="faq-decorations">
            <div class="faq__character js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_character.png" alt="ハマナビサービスの案内キャラクター">
            </div>
            <div class="faq__cloud js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_cloud.png" alt="雲のイラスト">
            </div>
        </div>
    </section>

    <div class="faq__actions js-fade-up">
        <div class="faq__actions-inner">
            <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--blue btn--lg">
                お問い合わせ・ご相談窓口
                <span class="btn__arrow">→</span>
            </a>

            <a href="<?php echo esc_url(home_url('/reservation/')); ?>" class="btn btn--orange btn--lg">
                予約する
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-link.png" alt="" class="btn__icon" aria-hidden="true" width="19" height="18">
            </a>
        </div>
    </div>



    <section class="about-yokohama">
        <div class="about-yokohama__inner inner">
            <div class="about-yokohama__decorations">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_line-left.png" alt="左の軌跡" class="about-yokohama__line-left js-fade-up"
                    aria-hidden="true">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama_seagull.png" alt="左のカモメ"
                    class="about-yokohama__seagull-bottom js-fade-up" aria-hidden="true">
            </div>
            <div class="about-yokohama__wave js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama__wave-line.png" alt="装飾の波線">
            </div>
            <!-- 画像たち -->
            <div class="about-yokohama__photos">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama_photo1.png" alt="赤レンガ倉庫"
                    class="photo--1 js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama_photo2.png" alt="山下公園" class="photo--2 js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama_photo3.png" alt="中華街" class="photo--3 js-fade-up">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-camera.png" alt="カメラアイコン" class="photo__camera">
            </div>
            <div class="about-yokohama__content">
                <div class="section-title section-title--sm js-fade-up">
                    <h2 class="section-title__text">横浜について</h2>
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                        class="section-title__icon section-title__icon--wave">
                </div>
                <div class="about-yokohama__lead js-fade-up">
                    <h3 class="about-yokohama__heading">
                        歴史ある港町 横浜には <br>
                        たくさんの見どころがあります
                    </h3>
                    <p class="about-yokohama__text">
                        横浜は、開港の歴史とモダンな街並みが調和する港町。<br class="u-visible-pc">
                        年齢問わず楽しむことができるので、家族旅行やクルーズ観光にもぴったりです。
                    </p>
                </div>

                <!-- 検索フォーム -->
                <form action="<?php echo esc_url(home_url('/')); ?>" method="get" class="about-yokohama__search js-fade-up" role="search">
                    <label for="about-site-search" class="sr-only">サイト内検索</label>
                    <input type="search" id="about-site-search" name="s" class="about-yokohama__input" placeholder="サイト内検索" aria-label="サイト内検索">
                    <button type="submit" class="about-yokohama__search-btn" aria-label="検索を実行">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/icon-search.png" alt="" aria-hidden="true" width="50" height="51">
                    </button>
                    <div class="about-yokohama__filters">
                        <a href="<?php echo esc_url(home_url('/yokohama/')); ?>" class="about-yokohama__filter">MAPで探す</a>
                    </div>
                </form>
            </div>
        </div>
        <div class="about-yokohama__section">
            <!-- 左カラム：キャラ -->
            <div class="about-yokohama__column about-yokohama__character">
                <div class="about-yokohama__speech">
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/atout-yokohama_bubble.png" alt="吹き出し背景">
                    <p class="about-yokohama__speech-text">美味しいグルメもたくさんあるよ！</p>
                </div>
                <img loading="lazy" class="about-yokohama__character-img js-fade-up"
                    src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/about-yokohama_character.png" alt="ハマナビサービスの案内キャラクター">
            </div>
            <!-- 右カラム：エリア一覧 -->
            <div class="about-yokohama__column about-yokohama__areas-wrapper">
                <ul class="about-yokohama__areas js-fade-up">
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-motomachi')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-motomachi.png" alt="元町"
                                class="about-yokohama__area-icon">元町・山手エリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-chinatown')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-chukagai.png" alt="中華街"
                                class="about-yokohama__area-icon">中華街・山下公園エリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-nihondori')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-nihondori.png" alt="日本大通り"
                                class="about-yokohama__area-icon">日本大通りエリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-bashamichi')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-bashamichi.png" alt="馬車道"
                                class="about-yokohama__area-icon">馬車道エリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-sakuragicho')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-sakuragicho.png" alt="桜木町"
                                class="about-yokohama__area-icon">桜木町エリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-kannai')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-kannai.png" alt="関内"
                                class="about-yokohama__area-icon">関内エリア</a></li>
                    <li><a href="<?php echo esc_url(home_url('/yokohama/#map-minatomirai')); ?>"><img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/icon-minatomirai.png" alt="みなとみらい"
                                class="about-yokohama__area-icon">みなとみらいエリア</a></li>
                </ul>
                <!-- MAPボタン -->
                <div class="about-yokohama__map js-fade-up">
                    <a href="<?php echo esc_url(home_url('/yokohama/')); ?>" class="btn btn--blue btn--md btn--with-arrow">
                        <span>MAPで見る</span>
                        <span class="btn__arrow">→</span>
                    </a>
                </div>
            </div>
        </div>
        <div class="about-yokohama__foods">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/food1.png" alt="横浜中華街の点心料理" class="about-yokohama__food js-fade-up">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/food2.png" alt="港町横浜の洋食プレート" class="about-yokohama__food js-fade-up">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about-yokohama/food3.png" alt="横浜名物の海鮮料理" class="about-yokohama__food js-fade-up">
        </div>
    </section>
    <section class="news" id="news">
        <div class="news__decos">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_line-right.png" alt="" class="news__line js-fade-up" aria-hidden="true">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/faq/faq_seagull.png" alt="" class="news__seagull js-fade-up" aria-hidden="true">
        </div>
        <div class="news__bg">
            <!-- 装飾画像：右上 -->
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/news/news_flag.png" alt="" aria-hidden="true" class="news__decoration news__decoration--top-right">
            <!-- 装飾画像：左下 -->
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/news/news_signboard.png" alt="" aria-hidden="true" class="news__decoration news__decoration--bottom-left">

            <div class="news__inner inner">
                <div class="section-title section-title--sm section-title--news js-fade-up">
                    <h2 class="section-title__text">お知らせ・イベント</h2>
                    <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true"
                        class="section-title__icon section-title__icon--wave">
                </div>
                <div class="news__filter" role="radiogroup" aria-label="お知らせの種類で絞り込む">
                    <label><input type="radio" name="news-filter" value="all" checked> 全て</label>
                    <label><input type="radio" name="news-filter" value="notice"> お知らせ</label>
                    <label><input type="radio" name="news-filter" value="event"> イベント</label>
                </div>

                <!-- スライダー -->
                <div class="news__slider js-news-slider">
                    <?php
                    $args = [
                        'post_type' => 'post',
                        'post_status' => 'publish',
                        'posts_per_page' => 10, // スライダー用に多めに取得
                        'orderby' => 'date',
                        'order' => 'DESC'
                    ];

                    $query = new WP_Query($args);

                    if ($query->have_posts()) :
                        while ($query->have_posts()) : $query->the_post();
                            // カテゴリーを取得（お知らせorイベント）
                            $categories = get_the_category();
                            $category_slug = !empty($categories) ? $categories[0]->slug : 'notice';
                            $category_name = !empty($categories) ? $categories[0]->name : 'お知らせ';
                    ?>
                            <article class="news__card" data-category="<?php echo esc_attr($category_slug); ?>">
                                <a href="<?php the_permalink(); ?>" class="news__card-link">
                                    <div class="news__card-img">
                                        <?php if (has_post_thumbnail()) : ?>
                                            <?php the_post_thumbnail('medium', ['alt' => get_the_title()]); ?>
                                        <?php else : ?>
                                            <!-- no-image placeholder removed -->
                                        <?php endif; ?>
                                        <span class="news__card-label news__card-label--<?php echo esc_attr($category_slug); ?>">
                                            <?php echo esc_html($category_name); ?>
                                        </span>
                                    </div>
                                    <div class="news__card-body">
                                        <p class="news__card-date"><?php echo get_the_date('Y.m.d'); ?></p>
                                        <h3 class="news__card-title"><?php the_title(); ?></h3>
                                    </div>
                                </a>
                            </article>
                    <?php
                        endwhile;
                        wp_reset_postdata();
                    endif;
                    ?>
                </div>

                <!-- ドットと矢印を横並びにするコンテナ -->
                <div class="news__dots-wrapper"></div>

                <div class="news__btn-wrapper">
                    <a href="<?php echo esc_url(home_url('/news/')); ?>" class="news__btn">お知らせ・イベント一覧へ</a>
                </div>
            </div>
        </div>
    </section>
    <section class="contact contact--bottom" id="contact">
        <div class="contact__decos">
            <div class="speech-bubble-imgwrap speech-bubble-imgwrap--contact">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/bubble.png" class="speech-bubble-img" aria-hidden="true" alt="">
                <p class="speech-bubble-text speech-bubble-text--contact">
                    ハマナビサービスで<br>横浜を楽しんでいってね！
                </p>
            </div>
            <figure class="character character--contact">
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/contact/bird.png" alt="ハマナビくん">
            </figure>
        </div>
        <div class="contact__inner">
            <h2 class="section-title section-title--sm section-title--contact">
                <span class="section-title__text">お問い合わせ</span>
                <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/about/about_title-wave.svg" alt="" aria-hidden="true" class="section-title__icon section-title__icon--wave">
            </h2>

            <div class="contact__box">
                <ul class="contact__list">
                    <li class="contact__item contact__item--tel">
                        <a href="tel:+81456812737" class="contact__tel">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/header_phoneicon.png" alt="" aria-hidden="true">
                            <span>045-681-2737</span>
                        </a>
                    </li>

                    <li class="contact__item contact__item--mobile">
                        <a href="tel:+817015263845" class="contact__tel">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/header_mobileicon.png" alt="" aria-hidden="true">
                            <span>070-1526-3845</span>
                        </a>
                    </li>
                    <li class="contact__item contact__item--time">対応時間：10:00〜18:00／不定休</li>
                    <li class="contact__item contact__item--mail">
                        <a href="mailto:info@hamanavi-s.jp" class="contact__mail">
                            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/header_mailicon.png" alt="" aria-hidden="true">
                            <span>info@hamanavi-s.jp</span>
                        </a>
                    </li>
                </ul>

                <div class="contact__btns">
                    <a href="<?php echo esc_url(home_url('/contact/')); ?>" class="btn btn--blue btn--md">お問い合わせ・ご相談窓口<span class="btn__arrow">→</span></a>

                    <a href="<?php echo esc_url(home_url('/reservation/')); ?>" class="btn btn--orange btn--md">予約する
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/service/icon-link.png" alt="" class="btn__icon" aria-hidden="true" width="19" height="18"></a>
                </div>
            </div>
        </div>
    </section>

    <section class="influencer">
        <div class="influencer__inner">
            <div class="influencer__header">
                <a href="https://www.instagram.com/yokohama_concierge/" target="_blank" rel="noopener noreferrer">
                    <picture>
                        <source media="(max-width: 768px)" srcset="<?php echo esc_url(get_template_directory_uri()); ?>/images/influencer/influencer-header-sp.png">
                        <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/influencer/influencer-header.png"
                            alt="マイクロインフルエンサー募集！ハマナビサービスでは、Instagram・TikTok・YouTubeなどで情報を発信してくださるマイクロインフルエンサーを募集しています。詳しくはInstagramへ">
                    </picture>
                </a>
            </div>

            <!-- 動画セクション -->
            <div class="influencer__video">
                <video class="influencer__video-player" controls preload="none" poster="<?php echo esc_url(get_template_directory_uri()); ?>/videos/influencer-poster.jpg">
                    <source src="<?php echo esc_url(get_template_directory_uri()); ?>/videos/influencer-video.mp4" type="video/mp4">
                    お使いのブラウザは動画タグをサポートしていません。
                </video>
            </div>

            <div class="influencer__cards">
                <div class="influencer-card-wrapper">
                    <a href="https://www.welcome.city.yokohama.jp/hottopics/bayside-blue/" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">有名スポットに1本で移動できる連接バス</p>
                        <h3 class="influencer-card__title">BAYSIDE BLUE</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://www.welcome.city.yokohama.jp/hottopics/bayside-blue/" target="_blank" rel="noopener noreferrer">
                            横浜観光情報公式サイト
                        </a>
                    </span>
                </div>

                <div class="influencer-card-wrapper">
                    <a href="https://www.city.yokohama.lg.jp/kotsu/bus/norikata/akaikutsu.html" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">横浜赤レンガ倉庫や中華街など、人気スポットを巡る</p>
                        <h3 class="influencer-card__title">周遊バス「あかいくつ」</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://www.city.yokohama.lg.jp/kotsu/bus/norikata/akaikutsu.html" target="_blank" rel="noopener noreferrer">
                            横浜市交通局公式サイト
                        </a>
                    </span>
                </div>

                <div class="influencer-card-wrapper">
                    <a href="https://luup.sc/" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">横浜駅周辺及び元町中華街・関内周辺の</p>
                        <h3 class="influencer-card__title">電動キックボード</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://luup.sc/" target="_blank" rel="noopener noreferrer">
                            LUUP公式サイト
                        </a>
                    </span>
                </div>
                <div class="influencer-card-wrapper">
                    <a href="https://yokohama-air-cabin.jp/" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">日本初！世界最先端の都市型循環式ロープウェイ</p>
                        <h3 class="influencer-card__title">YOKOHAMA AIR CABIN</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://yokohama-air-cabin.jp/" target="_blank" rel="noopener noreferrer">
                            YOKOHAMA AIR CABIN公式サイト
                        </a>
                    </span>
                </div>

                <div class="influencer-card-wrapper">
                    <a href="https://go.goinc.jp/" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">インバウンド顧客対応</p>
                        <h3 class="influencer-card__title">タクシーアプリ</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://go.goinc.jp/" target="_blank" rel="noopener noreferrer">
                            GO株式会社
                        </a>
                    </span>
                </div>
                <div class="influencer-card-wrapper">
                    <a href="https://docomo-cycle.jp/yokohama/" class="influencer-card" target="_blank" rel="noopener noreferrer">
                        <p class="influencer-card__desc">横浜のコミュニティサイクル</p>
                        <h3 class="influencer-card__title">バイクシェアサービス</h3>
                    </a>
                    <span class="influencer-card__link">
                        <a href="https://docomo-cycle.jp/yokohama/" target="_blank" rel="noopener noreferrer">
                            baybike公式サイト
                        </a>
                    </span>
                </div>
            </div>
            <p class="influencer__note">
                本ホームページ上のイラスト画像はあくまでもイメージ画像で、実際とは多少異なる箇所もございますので、ご了承くださいませ。
            </p>
        </div>
    </section>

    <!-- ポップアップモーダル -->
    <div class="features-modal" id="featuresModal" role="dialog" aria-modal="true" aria-label="ハマナビサービスの特徴">
        <div class="features-modal__overlay"></div>
        <div class="features-modal__content" data-feature="1">
            <div class="features-modal__label-wrapper">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_bubble.png" alt="" class="features-modal__label-bg" aria-hidden="true" width="553" height="408">
                <span class="features-modal__label-text">ラクラク！</span>
            </div>

            <!-- 前へボタン -->
            <button type="button" class="features-modal__prev" aria-label="前へ">
                <span>&lt;</span>
            </button>

            <!-- 次へボタン -->
            <button type="button" class="features-modal__next" aria-label="次へ">
                <span>&gt;</span>
            </button>

            <div class="features-modal__body">
                <h3 class="features-modal__title">ネットで<br>簡単一括手配</h3>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_path.png" alt="" class="features-modal__image" aria-hidden="true" width="133" height="16">
                <p class="features-modal__text">宿泊施設も飲食店もワンストップでスムーズに予約。
                    ネットに出ていない施設や特別プランも代行可能です。</p>
            </div>

            <button type="button" class="features-modal__close" aria-label="閉じる">× CLOSE</button>
        </div>

        <div class="features-modal__content" data-feature="2">
            <div class="features-modal__label-wrapper">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_bubble.png" alt="" class="features-modal__label-bg" aria-hidden="true" width="553" height="408">
                <span class="features-modal__label-text">スピーディー！</span>
            </div>

            <!-- 前へボタン -->
            <button type="button" class="features-modal__prev" aria-label="前へ">
                <span>&lt;</span>
            </button>

            <!-- 次へボタン -->
            <button type="button" class="features-modal__next" aria-label="次へ">
                <span>&gt;</span>
            </button>

            <div class="features-modal__body">
                <h3 class="features-modal__title">当日や緊急時も対応可能</h3>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_path.png" alt="" class="features-modal__image" aria-hidden="true" width="133" height="16">
                <p class="features-modal__text">旅行中に予定を変更せざるを得ないことや急な体調不良や各種トラブルなど想定外の出来事が発生しても大丈夫！
                    おもてなし精神の横浜ロコが対応させていただきますのでお気軽にご相談ください。</p>
            </div>

            <button type="button" class="features-modal__close" aria-label="閉じる">× CLOSE</button>
        </div>

        <div class="features-modal__content" data-feature="3">
            <div class="features-modal__label-wrapper">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_bubble.png" alt="" class="features-modal__label-bg" aria-hidden="true" width="553" height="408">
                <span class="features-modal__label-text">安心！</span>
            </div>

            <!-- 前へボタン -->
            <button type="button" class="features-modal__prev" aria-label="前へ">
                <span>&lt;</span>
            </button>

            <!-- 次へボタン -->
            <button type="button" class="features-modal__next" aria-label="次へ">
                <span>&gt;</span>
            </button>

            <div class="features-modal__body">
                <h3 class="features-modal__title">文化や食の希望に対応</h3>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_path.png" alt="" class="features-modal__image" aria-hidden="true" width="133" height="16">
                <p class="features-modal__text">食文化の違いや、ハラル、ヴィーガンアレルギーなどのご要望にも柔軟に対応いたします。</p>
            </div>

            <button type="button" class="features-modal__close" aria-label="閉じる">× CLOSE</button>
        </div>

        <div class="features-modal__content" data-feature="4">
            <div class="features-modal__label-wrapper">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_bubble.png" alt="" class="features-modal__label-bg" aria-hidden="true" width="553" height="408">
                <span class="features-modal__label-text">わかりやすい！</span>
            </div>

            <!-- 前へボタン -->
            <button type="button" class="features-modal__prev" aria-label="前へ">
                <span>&lt;</span>
            </button>

            <!-- 次へボタン -->
            <button type="button" class="features-modal__next" aria-label="次へ">
                <span>&gt;</span>
            </button>

            <div class="features-modal__body">
                <h3 class="features-modal__title">お得でシンプルな料金体系</h3>
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/images/features/feature_path.png" alt="" class="features-modal__image" aria-hidden="true" width="133" height="16">
                <p class="features-modal__text">他より安くお得な価格設定をしています。料金は見積り後の変動はなし！
                    各代行手数料はわかりやすい固定価格です。</p>
            </div>

            <button type="button" class="features-modal__close" aria-label="閉じる">× CLOSE</button>
        </div>
    </div>

</main>
<!-- フッター -->
<?php get_footer(); ?>