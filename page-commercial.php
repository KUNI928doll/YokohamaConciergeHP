<?php
/**
 * Template Name: 特定商取引法
 */
get_header(); 
?>
<?php get_template_part('template-parts/inner-nav'); ?>
<nav class="breadcrumb" aria-label="Breadcrumb">
    <ul class="breadcrumb__list">
        <li class="breadcrumb__item">
            <a href="<?php echo esc_url(home_url('/')); ?>">ホーム</a>
        </li>
        <li class="breadcrumb__item"><?php echo esc_html(get_the_title()); ?></li>
    </ul>
</nav>
<main id="main-content" class="privacy-page">
    <div class="privacy-page__inner">
        <h1 class="privacy-page__title">特定商取引法に基づく表記</h1>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">サービス名</h2>
            <p class="privacy-page__text">YOKOHAMA Concierge</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">運営事業者名</h2>
            <p class="privacy-page__text">ハマナビサービス<br>（エコプリントコンサルティングサービス内）</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">運営責任者</h2>
            <p class="privacy-page__text">國崎 守男</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">所在地</h2>
            <p class="privacy-page__text">神奈川県横浜市中区山下町76-4-1301</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">電話番号</h2>
            <p class="privacy-page__text">045-681-2737 ／ 070-1526-3845</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">メールアドレス</h2>
            <p class="privacy-page__text"><a href="mailto:info@hamanavi-s.jp">info@hamanavi-s.jp</a></p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">提供するサービス内容</h2>
            <p class="privacy-page__text">当サービスは、以下の業務を提供しております。</p>
            <ul class="privacy-page__list">
                <li>宿泊施設・飲食店等の予約代行サービス</li>
                <li>観光ガイドサービス
                    <ul class="privacy-page__list--nested">
                        <li>音声ガイド（動画視聴型セルフガイド）</li>
                        <li>通訳ガイド付き観光案内（外部委託）</li>
                    </ul>
                </li>
                <li>トランクお預かりサービス</li>
            </ul>
            <p class="privacy-page__text privacy-page__note">※ 宿泊費、飲食代、体験費用、交通費、施設利用料等は含まれておりません。<br>※ 実際のサービス提供は、各事業者の条件に基づき行われます。</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">販売価格</h2>
            <p class="privacy-page__text">予約フォーム内のハマナビサービス価格表に、税込価格を表示しております。</p>
            <p class="privacy-page__text privacy-page__note">※ 当社の予約フォーム以外(提携する予約サイト等)でお申し込みの場合は、各サイトに表示された価格が適用されます。</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">商品代金以外に必要な費用</h2>
            <p class="privacy-page__text">現地で発生する飲食代、交通費、施設利用料、通信費等は、お客様のご負担となります。</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">お支払い方法</h2>
            <p class="privacy-page__text">クレジットカード決済（Stripe）</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">お支払い時期</h2>
            <p class="privacy-page__text">予約代行サービスおよび観光ガイドサービスは、予約確定時の事前決済となります。</p>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">キャンセル・返金について</h2>
            <ul class="privacy-page__list">
                <li>予約代行手数料は、予約手配の開始後は返金できません。</li>
                <li>観光ガイドサービスのキャンセル条件は、利用規約に基づきます。</li>
                <li>当社の都合（ガイドの手配ができない場合など）によりサービスを提供できない場合は、お支払いいただいた料金を全額返金いたします。</li>
                <li>天候等のやむを得ない事情による中止の場合の取り扱いは、利用規約に基づきます。</li>
            </ul>
        </section>

        <section class="privacy-page__section">
            <h2 class="privacy-page__heading">サービス提供時期</h2>
            <p class="privacy-page__text">予約確定後、各サービス提供日に実施いたします。</p>
        </section>
    </div>
</main>

<?php get_footer(); ?>