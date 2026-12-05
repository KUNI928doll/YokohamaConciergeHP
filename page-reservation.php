<?php

/**
 * Template Name: ご予約
 */
get_header();
?>
<?php get_template_part('template-parts/inner-nav'); ?>

<main id="main-content">
    <section class="sub-hero sub-hero--reservation">
        <div class="sub-hero__decoration">
            <img loading="lazy" src="<?php echo esc_url(get_template_directory_uri()); ?>/images/sub-hero__decoration.png" alt="" aria-hidden="true" width="1730" height="92">
        </div>
        <div class="sub-hero__inner inner">
            <h1 class="sub-hero__title">ご予約フォーム</h1>
            <p class="sub-hero__lead">観光ガイドから各種予約代行、トランクお預かりまで、必要な項目をご入力ください。担当者が内容を確認のうえ、折り返しご連絡いたします。
            </p>
        </div>
    </section>

    <nav class="breadcrumb" aria-label="Breadcrumb">
        <ul class="breadcrumb__list">
            <li class="breadcrumb__item"><a href="<?php echo esc_url(home_url('/')); ?>">ホーム</a></li>
            <li class="breadcrumb__item">ご予約</li>
        </ul>
    </nav>

    <?php
    // このページで言語ごとに出し分ける文の、言語のキー（ja / en / zh / ko）
    $yc_page_lang = strtolower(substr(isset($GLOBALS['TRP_LANGUAGE']) ? $GLOBALS['TRP_LANGUAGE'] : 'ja', 0, 2));
    if (!in_array($yc_page_lang, array('ja', 'en', 'zh', 'ko'), true)) {
        $yc_page_lang = 'ja';
    }
    ?>

    <?php
    // Stripe の支払いが終わった・キャンセルしたあとに、このページへ戻ってきたときのお知らせ（言語ごとの文。TranslatePress には訳させない）
    // 戻り先は functions.php の success_url（?reservation=success&session_id=…）と cancel_url（?reservation=cancelled）
    $yc_reservation_status = isset($_GET['reservation']) ? sanitize_key(wp_unslash($_GET['reservation'])) : '';
    $yc_has_session        = !empty($_GET['session_id']);
    $yc_notice_type        = '';
    if ($yc_reservation_status === 'success' && $yc_has_session) {
        $yc_notice_type = 'success';
    } elseif ($yc_reservation_status === 'cancelled') {
        $yc_notice_type = 'cancelled';
    }

    if ($yc_notice_type) :
        $yc_notice_lang  = strtolower(substr(isset($GLOBALS['TRP_LANGUAGE']) ? $GLOBALS['TRP_LANGUAGE'] : 'ja', 0, 2));
        $yc_notice_texts = array(
            'success' => array(
                'ja' => 'お支払いありがとうございました。ご予約の受付メールをお送りしましたので、ご確認ください。',
                'en' => 'Thank you for your payment. We have sent you a reservation confirmation email. Please check your inbox.',
                'zh' => '感謝您完成付款。我們已寄出預約受理通知信，請查收。',
                'ko' => '결제해 주셔서 감사합니다. 예약 접수 메일을 보내드렸으니 확인해 주세요.',
            ),
            'cancelled' => array(
                'ja' => 'お支払いはキャンセルされました。もう一度ご予約される場合は、予約フォームからお手続きください。',
                'en' => 'Your payment has been canceled. If you would like to make a reservation again, please use the reservation form below.',
                'zh' => '付款已取消。如需重新預約，請透過下方的預約表單辦理。',
                'ko' => '결제가 취소되었습니다. 다시 예약하시려면 아래 예약 양식에서 진행해 주세요.',
            ),
        );
        $yc_notice_text = isset($yc_notice_texts[$yc_notice_type][$yc_notice_lang])
            ? $yc_notice_texts[$yc_notice_type][$yc_notice_lang]
            : $yc_notice_texts[$yc_notice_type]['ja'];
    ?>
        <div class="reservation-notice reservation-notice--<?php echo esc_attr($yc_notice_type); ?>" role="status" data-no-translation>
            <p class="reservation-notice__text"><?php echo esc_html($yc_notice_text); ?></p>
        </div>
    <?php endif; ?>

    <section class="reservation">
        <div class="reservation__inner inner">
            <div class="reservation__head">
                <p class="reservation__text">下記フォームに必要情報をご入力ください<span
                        class="reservation-form__required reservation-form__required--inline">必須</span>の項目は必ずご入力ください。
                </p>
                <ul class="reservation__list">
                    <li>代表者さまの情報を先にご入力ください。</li>
                    <li>複数サービスを同時にご依頼いただけます。不要な項目は空欄のままで構いません。</li>
                    <li>同伴者がいる場合は、お名前・性別・連絡先をご記入ください。</li>
                </ul>
            </div>
            <div class="reservation__price">
  <h2 class="reservation__price-title">ハマナビサービス 価格表</h2>

  <!-- 観光ガイドサービス -->
  <div class="reservation__price-block">
    <h3 class="reservation__price-subtitle">観光ガイドサービス</h3>
    <table class="reservation__price-table">
      <thead>
        <tr>
          <th>内容</th>
          <th>料金（税込）</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>半日／音声ガイド</td>
          <td data-no-translation><?php echo yokohama_concierge_price(12000); ?></td>
        </tr>
        <tr>
          <td>半日／通訳ガイド付</td>
          <td data-no-translation><?php echo yokohama_concierge_price(20000); ?></td>
        </tr>
        <tr>
          <td>1日／音声ガイド</td>
          <td data-no-translation><?php echo yokohama_concierge_price(22000); ?></td>
        </tr>
        <tr>
          <td>1日／通訳ガイド付</td>
          <td data-no-translation><?php echo yokohama_concierge_price(30000); ?></td>
        </tr>
      </tbody>
    </table>
    <p class="reservation__price-note">※ 8名1組までの料金です。内容詳細は観光ガイドサービスページをご参照ください。</p>
    <p class="reservation__price-note">※ 各施設の入場料金がある施設については、各施設で実費精算でお願いします。（ハマナビ料金には含まれておりません）</p>
    <p class="reservation__price-note">※ ご利用日の前日・当日のご予約は、別途1,000円（税込）を申し受けます。</p>
  </div>

  <!-- 予約代行サービス -->
  <div class="reservation__price-block">
    <h3 class="reservation__price-subtitle">予約代行サービス</h3>
    <table class="reservation__price-table">
      <thead>
        <tr>
          <th>内容</th>
          <th>料金（税込）</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>ホテル予約</td>
          <td data-no-translation><?php echo yokohama_concierge_price(2200); ?></td>
        </tr>
        <tr>
          <td>飲食店舗・アトラクション予約</td>
          <td data-no-translation><?php echo yokohama_concierge_price(2200); ?></td>
        </tr>
      </tbody>
    </table>
    <p class="reservation__price-note">
      ※ 予約代行以外のお支払いは、現地事業者への実費精算となります。
    </p>
    <p class="reservation__price-note">※ ご利用日の前日・当日のご予約は、別途1,000円（税込）を申し受けます。</p>
  </div>

  <!-- トランクお預かりサービス -->
  <div class="reservation__price-block">
    <h3 class="reservation__price-subtitle">トランクお預かりサービス</h3>
    <table class="reservation__price-table">
      <thead>
        <tr>
          <th>内容</th>
          <th>料金（税込）</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>トランクお預かり（1個／1日）</td>
          <td data-no-translation><?php echo yokohama_concierge_price(1800); ?></td>
        </tr>
      </tbody>
    </table>
    <p class="reservation__price-note">
      ※ トランクサイズは <strong>1m × 1m 以内</strong> に限ります。<br>
      ※ 最終請求金額はカード会社のレートにより変動する場合があります。
    </p>
  </div>
</div>


            <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post" class="reservation-form" novalidate>
                <div id="reservationI18n" style="display: none;">
                    <span data-key="requiredMessage">必須項目を入力してください。</span>
                    <span data-key="requiredListTitle">未入力項目:</span>
                </div>
                <?php wp_nonce_field('reservation_form', 'reservation_nonce'); ?>
                <input type="hidden" name="action" value="submit_reservation">

                <!-- スパム対策：ハニーポット（画面に表示されない。人が入力することはない） -->
                <div class="reservation-form__honeypot" aria-hidden="true">
                    <label for="reservation-url">ウェブサイト</label>
                    <input type="text" id="reservation-url" name="reservation_url" tabindex="-1" autocomplete="off">
                </div>
                <!-- スパム対策：フォーム表示時刻（JS で現在時刻に更新する） -->
                <input type="hidden" id="reservation-form-ts" name="form_ts" value="<?php echo esc_attr(time()); ?>">

                <div class="reservation-form__section">
                    <h3 class="reservation-form__legend">基本入力項目（代表者）</h3>
                    <p class="reservation-form__description">代表者さまの基本情報をご入力ください。ご入力内容をもとに、担当者がお電話またはメールでご連絡いたします。
                    </p>
                    <div class="reservation-form__grid">
                        <div class="reservation-form__field">
                            <label for="reservation-name" class="reservation-form__label">お名前<span
                                    class="reservation-form__required">必須</span></label>
                            <input type="text" id="reservation-name" name="name" class="reservation-form__input" autocomplete="name"
                                placeholder="例）横浜 太郎" required>
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-gender" class="reservation-form__label">性別</label>
                            <select id="reservation-gender" name="gender" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="male">男性</option>
                                <option value="female">女性</option>
                                <option value="other">その他</option>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-nationality" class="reservation-form__label">国籍</label>
                            <input type="text" id="reservation-nationality" name="nationality"
                                class="reservation-form__input" placeholder="例）Japan">
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-address" class="reservation-form__label">住所</label>
                            <input type="text" id="reservation-address" name="address"
                                class="reservation-form__input" placeholder="例）神奈川県横浜市中区〜">
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-passport" class="reservation-form__label">パスポート番号</label>
                            <input type="text" id="reservation-passport" name="passport"
                                class="reservation-form__input" placeholder="例）TR1234567">
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-stay" class="reservation-form__label">滞在先（他宿泊先）</label>
                            <input type="text" id="reservation-stay" name="stay" class="reservation-form__input"
                                placeholder="例）〇〇ホテル 1001号室">
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-phone" class="reservation-form__label">電話番号（携帯番号）<span
                                    class="reservation-form__required">必須</span></label>
                            <input type="tel" id="reservation-phone" name="phone" class="reservation-form__input" autocomplete="tel"
                                placeholder="例）+81-90-1234-5678" required>
                        </div>
                        <div class="reservation-form__field">
                            <label for="reservation-email" class="reservation-form__label">連絡先アドレス（メールアドレス）<span
                                    class="reservation-form__required">必須</span></label>
                            <input type="email" id="reservation-email" name="email" class="reservation-form__input" autocomplete="email"
                                placeholder="info@example.com" required>
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="reservation-companion" class="reservation-form__label">同伴者情報</label>
                        <textarea id="reservation-companion" name="companion" class="reservation-form__textarea"
                            rows="4" placeholder="例）山田 花子／女性／+81-80-0000-0000／hanako@example.com"></textarea>
                        <p class="reservation-form__note">同伴者がいる場合は、お名前・性別・連絡先（携帯番号 / メールアドレス）をご入力ください。</p>
                    </div>
                </div>

                <div class="reservation-form__section">
                    <div class="reservation-form__section-head">
                        <h3 class="reservation-form__legend">観光ガイドサービス</h3>
                        <button type="button" class="reservation-form__section-clear-btn" data-section="guide" title="このセクションをクリア">
                            <i class="fas fa-eraser" aria-hidden="true"></i> クリア
                        </button>
                    </div>
                    <p class="reservation-form__description">専任ガイドがご案内します。ご希望のコースとエリア、訪れたいスポットをご指定ください。</p>
                    <div class="reservation-form__grid">
                        <div class="reservation-form__field">
                            <label for="guide-course" class="reservation-form__label">ご希望コース</label>
                            <select id="guide-course" name="guideCourse" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="half_audio">半日コース(音声ガイドのみ)</option>
                                <option value="half_interpreter">半日コース(通訳付き)</option>
                                <option value="full_audio">1日コース(音声ガイドのみ)</option>
                                <option value="full_interpreter">1日コース(通訳付き)</option>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="guide-date" class="reservation-form__label">予約日</label>
                            <input type="date" id="guide-date" name="guideDate" class="reservation-form__input">
                        </div>
                        <div class="reservation-form__field">
                            <label for="guide-area" class="reservation-form__label">ご希望エリア</label>
                            <select id="guide-area" name="guideArea" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="motomachi">元町・山手</option>
                                <option value="yamashita">山下公園・中華街</option>
                                <option value="nihonodori">日本大通り</option>
                                <option value="bashamichi">馬車道</option>
                                <option value="kannai">関内</option>
                                <option value="minatomirai">みなとみらい</option>
                                <option value="sakuragicho">桜木町</option>
                            </select>
                        </div>
                    </div>
                <div class="reservation-form__field reservation-form__field--full">
                    <p class="reservation-form__label">人数</p>
                    <div class="reservation-form__inline-grid reservation-form__inline-grid--simple">
                        <label for="guide-adults" class="reservation-form__inline-field">
                            <span>大人</span>
                            <input type="number" id="guide-adults" name="guideAdults"
                                class="reservation-form__input" min="0" value="0">
                        </label>
                        <label for="guide-children" class="reservation-form__inline-field">
                            <span>子供</span>
                            <input type="number" id="guide-children" name="guideChildren"
                                class="reservation-form__input" min="0" value="0">
                        </label>
                    </div>
                </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="guide-spots" class="reservation-form__label">ご希望スポット場所</label>
                        <textarea id="guide-spots" name="guideSpots" class="reservation-form__textarea" rows="4"
                            placeholder="訪問したい施設や体験したい内容をご記入ください"></textarea>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="guide-notes" class="reservation-form__label">その他ご要望事項</label>
                        <textarea id="guide-notes" name="guideNotes" class="reservation-form__textarea" rows="4"
                            placeholder="通訳の有無、特別対応などございましたらご入力ください
Please enter any special requests in English if possible."></textarea>
                    </div>
                </div>

                <div class="reservation-form__section">
                    <div class="reservation-form__section-head">
                        <h3 class="reservation-form__legend">ホテル（宿泊先）予約代行サービス</h3>
                        <button type="button" class="reservation-form__section-clear-btn" data-section="hotel" title="このセクションをクリア">
                            <i class="fas fa-eraser" aria-hidden="true"></i> クリア
                        </button>
                    </div>
                    <p class="reservation-form__description">ご希望の宿泊条件を入力ください。空室状況を確認のうえ、手配可否をご連絡します。</p>
                    <div class="reservation-form__grid">
                        <div class="reservation-form__field">
                            <label for="hotel-date" class="reservation-form__label">予約日</label>
                            <input type="date" id="hotel-date" name="hotelDate"
                                class="reservation-form__input">
                        </div>
                        <div class="reservation-form__field">
                            <label for="hotel-area" class="reservation-form__label">エリア選択</label>
                            <select id="hotel-area" name="area" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="motomachi">元町・山手</option>
                                <option value="yamashita">山下公園・中華街</option>
                                <option value="nihonodori">日本大通り</option>
                                <option value="bashamichi">馬車道</option>
                                <option value="kannai">関内</option>
                                <option value="minatomirai">みなとみらい</option>
                                <option value="sakuragicho">桜木町</option>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="hotel-budget" class="reservation-form__label">ご希望金額</label>
                            <select id="hotel-budget" name="price_rank" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="6000" data-no-translation><?php echo yokohama_concierge_price(6000, 'upto'); ?></option>
                                <option value="12000" data-no-translation><?php echo yokohama_concierge_price(12000, 'upto'); ?></option>
                                <option value="20000" data-no-translation><?php echo yokohama_concierge_price(20000, 'upto'); ?></option>
                                <option value="30000" data-no-translation><?php echo yokohama_concierge_price(30000, 'upto'); ?></option>
                                <option value="30000plus" data-no-translation><?php echo yokohama_concierge_price(30000, 'from'); ?></option>
                                <option value="50000plus" data-no-translation><?php echo yokohama_concierge_price(50000, 'from'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <p class="reservation-form__label">人数</p>
                        <div class="reservation-form__inline-grid reservation-form__inline-grid--simple">
                            <label for="hotel-adults" class="reservation-form__inline-field">
                                <span>大人</span>
                                <input type="number" id="hotel-adults" name="hotelAdults"
                                    class="reservation-form__input" min="0" value="0">
                            </label>
                            <label for="hotel-children" class="reservation-form__inline-field">
                                <span>子供</span>
                                <input type="number" id="hotel-children" name="hotelChildren"
                                    class="reservation-form__input" min="0" value="0">
                            </label>
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="hotel-request" class="reservation-form__label">その他ご希望事項</label>
                        <textarea id="hotel-request" name="hotelRequest" class="reservation-form__textarea" rows="4"
                            placeholder="部屋タイプ、ベッド数、送迎希望など
Please enter any special requests in English if possible."></textarea>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <p class="reservation-form__label">ハマナビからの提案</p>
                        <p class="reservation-form__proposal-description">
                            以下は、お客さまのご希望条件に基づき選定した候補です。内容をご確認のうえ、「予約代行を依頼する」場合のみ、下記ボタンを押してください。本提案には、条件に合う場合、ハマナビサービス提携事業者（特典のご案内が可能な場合を含む）を優先的に含めることがあります。
                            ＊発注（決済）が行われない場合、本提案は自動的に（キャンセル）となります。
                        </p>
                        <div class="reservation-form__shop-selector">
                            <button type="button" class="btn btn--outline btn--sm" id="selectHotelBtn">
                                <i class="fas fa-hotel" aria-hidden="true"></i> ホテル・飲食店から選ぶ
                            </button>
                        </div>
                        <div class="reservation-form__proposal-grid">
                            <div class="reservation-form__proposal-item">
                                <div class="reservation-form__proposal-label">
                                    <label for="hotel-proposal-1">提案</label>
                                    <button type="button" class="reservation-form__clear-btn" data-target="hotel-proposal-1" title="クリア" aria-label="ホテルの提案をクリア">
                                        <i class="fas fa-times-circle" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <textarea id="hotel-proposal-1" name="hotelProposal1" class="reservation-form__textarea"
                                    rows="4" placeholder="ホテルを選択するか、直接入力してください" readonly></textarea>
                                <input type="hidden" id="hotel-proposal-1-id" name="hotelProposal1Id">
                                <input type="hidden" id="hotel-shop-address" name="hotelShopAddress">
                                <input type="hidden" id="hotel-shop-phone" name="hotelShopPhone">
                            </div>
                        </div>
                        <div class="reservation-form__proposal-actions">
                            <button type="button" class="btn btn--orange btn--sm make-action-btn" data-section="hotel" data-status="approve">この内容で予約する</button>
                            <p class="reservation-form__action-note">下記HP入力内容を確認するボタンを押して、カード情報の入力後、予約入力項目完了となります。</p>
                        </div>
                    </div>
                </div>

                <div class="reservation-form__section">
                    <div class="reservation-form__section-head">
                        <h3 class="reservation-form__legend">飲食店舗・アトラクション予約代行サービス</h3>
                        <button type="button" class="reservation-form__section-clear-btn" data-section="dining" title="このセクションをクリア">
                            <i class="fas fa-eraser" aria-hidden="true"></i> クリア
                        </button>
                    </div>
                    <p class="reservation-form__description">ご希望の日時・人数・ご予算をお知らせください。条件に合う店舗・施設をご提案します。</p>
                    <?php
                    // 予約代行の料金の注記（言語ごとの文。TranslatePress には訳させない）
                    $yc_dining_fee_notes = array(
                        'ja' => '予約代行料金：1件 2,200円（税込）。当日・前日のご依頼は +1,000円です。クーポンをお使いの場合も、予約代行料金はかかります。',
                        'en' => 'Booking service fee: ¥2,200 per booking (tax incl.). Same-day or previous-day requests: +¥1,000. The fee also applies when using a coupon.',
                        'zh' => '預約代辦費：每件2,200日圓（含稅）。當天或前一天的委託需另加1,000日圓。使用優惠券時，仍需支付預約代辦費。',
                        'ko' => '예약 대행 요금: 1건 2,200엔(세금 포함). 당일·전날 의뢰는 +1,000엔입니다. 쿠폰을 사용하시는 경우에도 예약 대행 요금이 발생합니다.',
                    );
                    ?>
                    <p class="reservation-form__fee-note" data-no-translation><?php echo esc_html($yc_dining_fee_notes[$yc_page_lang]); ?></p>
                    <div class="reservation-form__grid">
                        <div class="reservation-form__field">
                            <label for="dining-date" class="reservation-form__label">予約日</label>
                            <input type="date" id="dining-date" name="diningDate"
                                class="reservation-form__input">
                        </div>
                        <div class="reservation-form__field">
                            <label for="dining-time" class="reservation-form__label">予約時間</label>
                            <select id="dining-time" name="diningTime" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <?php
                                for ($h = 0; $h < 24; $h++) {
                                    foreach (['00', '30'] as $m) {
                                        $val = sprintf('%02d:%s', $h, $m);
                                        echo '<option value="' . esc_attr($val) . '">' . esc_html($val) . "</option>\n";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="dining-area" class="reservation-form__label">エリア選択</label>
                            <select id="dining-area" name="area" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="motomachi">元町・山手</option>
                                <option value="yamashita">山下公園・中華街</option>
                                <option value="nihonodori">日本大通り</option>
                                <option value="bashamichi">馬車道</option>
                                <option value="kannai">関内</option>
                                <option value="minatomirai">みなとみらい</option>
                                <option value="sakuragicho">桜木町</option>
                                <option value="other_yokohama">横浜市内その他</option>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="dining-cuisine" class="reservation-form__label">料理・アトラクションジャンル</label>
                            <select id="dining-cuisine" name="cuisine" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="washoku">和食</option>
                                <option value="sushi">お寿司</option>
                                <option value="tempura">天ぷら</option>
                                <option value="soba_udon">そばうどん</option>
                                <option value="chinese">中華</option>
                                <option value="indian">インド料理</option>
                                <option value="french">フレンチ</option>
                                <option value="italian">イタリアン</option>
                                <option value="spanish">スペイン</option>
                                <option value="grill">グリル</option>
                                <option value="yakiniku">焼肉</option>
                                <option value="steak">ステーキ</option>
                                <option value="vege">ベジタリアン</option>
                                <option value="cafe">カフェ</option>
                                <option value="other">その他（ご要望欄へ）</option>
                                <option value="attraction">アトラクション（入場・観覧）</option>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="dining-budget" class="reservation-form__label">ご希望金額</label>
                            <select id="dining-budget" name="price_rank" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <option value="2000" data-no-translation><?php echo yokohama_concierge_price(2000, 'upto'); ?></option>
                                <option value="3000" data-no-translation><?php echo yokohama_concierge_price(3000, 'upto'); ?></option>
                                <option value="6000" data-no-translation><?php echo yokohama_concierge_price(6000, 'upto'); ?></option>
                                <option value="12000" data-no-translation><?php echo yokohama_concierge_price(12000, 'upto'); ?></option>
                                <option value="20000" data-no-translation><?php echo yokohama_concierge_price(20000, 'upto'); ?></option>
                                <option value="30000" data-no-translation><?php echo yokohama_concierge_price(30000, 'upto'); ?></option>
                                <option value="30000plus" data-no-translation><?php echo yokohama_concierge_price(30000, 'from'); ?></option>
                                <option value="50000plus" data-no-translation><?php echo yokohama_concierge_price(50000, 'from'); ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <p class="reservation-form__label">人数</p>
                        <div class="reservation-form__inline-grid reservation-form__inline-grid--simple">
                            <label for="dining-adults" class="reservation-form__inline-field">
                                <span>大人</span>
                                <input type="number" id="dining-adults" name="diningAdults"
                                    class="reservation-form__input" min="0" value="0">
                            </label>
                            <label for="dining-children" class="reservation-form__inline-field">
                                <span>子供</span>
                                <input type="number" id="dining-children" name="diningChildren"
                                    class="reservation-form__input" min="0" value="0">
                            </label>
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="dining-request" class="reservation-form__label">その他ご希望事項</label>
                        <textarea id="dining-request" name="diningRequest" class="reservation-form__textarea"
                            rows="4" placeholder="アレルギーや記念日利用、アトラクションのご希望（施設名・チケットの種類・時間など）がございましたらご入力ください
Please enter any special requests (allergies, celebrations, or attraction details such as name, ticket type and time) in English if possible."></textarea>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <p class="reservation-form__label">ハマナビからの提案</p>
                        <p class="reservation-form__proposal-description">
                            以下は、お客さまのご希望条件に基づき選定した候補です。内容をご確認のうえ、「予約代行を依頼する」場合のみ、下記ボタンを押してください。本提案には、条件に合う場合、ハマナビサービス提携事業者（特典のご案内が可能な場合を含む）を優先的に含めることがあります。
                            ＊発注（決済）が行われない場合、本提案は自動的に（キャンセル）となります。
                        </p>
                        <div class="reservation-form__shop-selector">
                            <button type="button" class="btn btn--outline btn--sm" id="selectRestaurantBtn">
                                <i class="fas fa-utensils" aria-hidden="true"></i> 店舗・施設から選ぶ
                            </button>
                        </div>
                        <div class="reservation-form__proposal-grid">
                            <div class="reservation-form__proposal-item">
                                <div class="reservation-form__proposal-label">
                                    <label for="dining-proposal-1">提案</label>
                                    <button type="button" class="reservation-form__clear-btn" data-target="dining-proposal-1" title="クリア" aria-label="飲食店の提案をクリア">
                                        <i class="fas fa-times-circle" aria-hidden="true"></i>
                                    </button>
                                </div>
                                <textarea id="dining-proposal-1" name="diningProposal1"
                                    class="reservation-form__textarea" rows="4" placeholder="レストラン・アトラクションを選択するか、直接入力してください" readonly></textarea>
                                <input type="hidden" id="dining-proposal-1-id" name="diningProposal1Id">
                                <input type="hidden" id="dining-shop-address" name="diningShopAddress">
                                <input type="hidden" id="dining-shop-phone" name="diningShopPhone">
                            </div>
                        </div>
                        <div class="reservation-form__proposal-actions">
                            <button type="button" class="btn btn--orange btn--sm make-action-btn" data-section="dining" data-status="approve">この内容で予約する</button>
                            <p class="reservation-form__action-note">下記HP入力内容を確認するボタンを押して、カード情報の入力後、予約入力項目完了となります。</p>
                        </div>
                    </div>
                </div>

                <div class="reservation-form__section">
                    <div class="reservation-form__section-head">
                        <h3 class="reservation-form__legend">トランクお預かりサービス</h3>
                    </div>
                    <?php
                    // トランクお預かりは受付を休止中（2026-12-05 依頼主より）。
                    // 入力欄は隠して disabled にし、送信・見積もり・Stripe の支払いに入らないようにする。
                    // 再開するときは、この休止の文を元の説明文に戻し、下の hidden と disabled を外す
                    $yc_luggage_suspended = array(
                        'ja' => array('誠に申し訳ございませんが、トランクお預かりサービスは現在休止しております。', 'お荷物は駅のコインロッカーをご利用ください。ロッカーの場所は、画面右下のチャットでご案内いたします。'),
                        'en' => array('We sincerely apologize, but our luggage storage service is currently suspended.', 'Please use the coin lockers at the station. Our chat (bottom right of the screen) can guide you to the nearest lockers.'),
                        'zh' => array('非常抱歉，行李寄放服務目前暫停中。', '敬請利用車站的投幣式置物櫃。點選畫面右下方的聊天服務，即可為您介紹置物櫃位置。'),
                        'ko' => array('대단히 죄송하지만, 짐 보관 서비스는 현재 중단 중입니다.', '역의 코인 로커를 이용해 주시기 바랍니다. 화면 오른쪽 아래의 채팅에서 로커 위치를 안내해 드립니다.'),
                    );
                    ?>
                    <div class="reservation-form__suspended" data-no-translation>
                        <?php foreach ($yc_luggage_suspended[$yc_page_lang] as $yc_line) : ?>
                            <p class="reservation-form__suspended-text"><?php echo esc_html($yc_line); ?></p>
                        <?php endforeach; ?>
                    </div>
                    <div class="reservation-form__luggage-fields" hidden>
                    <div class="reservation-form__grid">
                        <div class="reservation-form__field">
                            <label for="luggage-date" class="reservation-form__label">予約日</label>
                            <input type="date" id="luggage-date" disabled name="luggageDate"
                                class="reservation-form__input">
                        </div>
                        <div class="reservation-form__field">
                            <label for="luggage-time" class="reservation-form__label">お預かり時間</label>
                            <select id="luggage-time" disabled name="luggageTime" class="reservation-form__select">
                                <option value="" disabled selected>選択してください</option>
                                <?php
                                for ($h = 0; $h < 24; $h++) {
                                    foreach (['00', '30'] as $m) {
                                        $val = sprintf('%02d:%s', $h, $m);
                                        echo '<option value="' . esc_attr($val) . '">' . esc_html($val) . "</option>\n";
                                    }
                                }
                                ?>
                            </select>
                        </div>
                        <div class="reservation-form__field">
                            <label for="luggage-count" class="reservation-form__label">予約個数</label>
                            <input type="number" id="luggage-count" name="luggageCount"
                                disabled class="reservation-form__input" min="0" placeholder="例）2">
                        </div>
                    </div>
                    <div class="reservation-form__field reservation-form__field--full">
                        <label for="luggage-notes" class="reservation-form__label">その他ご希望事項</label>
                        <textarea id="luggage-notes" disabled name="luggageNotes" class="reservation-form__textarea" rows="4"
                            placeholder="サイズや受け渡し希望時間など
Please enter any special requests in English if possible."></textarea>
                    </div>
                    </div><!-- /.reservation-form__luggage-fields -->
                </div>

                <div class="reservation-form__notice">
                    <div class="reservation-form__notice-block">
                        <h4 class="reservation-form__notice-title">お支払い方法について</h4>
                        <p class="reservation-form__notice-text">
                            ご予約手配が必要な場合、後日、ハマナビサービスより
                            <strong>安全なオンライン決済ページ（Stripe）</strong> をご案内いたします。
                            当フォームでは、クレジットカード番号・セキュリティコード等の情報は取得いたしません。
                            カード情報は Stripe により暗号化され、安全に処理されます。
                        </p>
                    </div>

                    <div class="reservation-form__notice-block">
                        <h4 class="reservation-form__notice-title">送信後の流れについて</h4>
                        <p class="reservation-form__notice-text">
                            ご依頼内容を確認後、担当者よりメールまたはお電話にてご連絡いたします。
                            予約手配が必要なサービスについては、内容確定後に
                            <strong>オンライン決済ページ（Stripe）</strong> をご案内いたします。
                            決済完了後に正式な予約確定となります。
                        </p>
                    </div>
                </div>


                <div class="reservation-form__actions">
                    <button type="button" id="confirmBtn" class="btn btn--blue btn--md">入力内容を確認する</button>
                </div>
            </form>
        </div>
    </section>

    <!-- 確認画面モーダル -->
    <div id="confirmModal" class="reservation-confirm" style="display: none;">
        <div class="reservation-confirm__overlay"></div>
        <div class="reservation-confirm__content">
            <h2 class="reservation-confirm__title">予約内容の確認</h2>
            <p class="reservation-confirm__lead">以下の内容でよろしければ「この内容で予約代行を依頼する」ボタンを押してStripe決済画面に進んでください。<br>※決済完了後に正式な予約依頼となります。</p>

            <div id="confirmContent" class="reservation-confirm__body">
                <!-- JavaScriptで動的に生成 -->
            </div>

            <div class="reservation-confirm__actions">
                <button type="button" class="btn btn--outline btn--md reservation-confirm__back">戻る</button>
                <button type="button" class="btn btn--orange btn--md reservation-confirm__stripe" id="stripePaymentBtn">
                    <i class="fas fa-credit-card" aria-hidden="true"></i> この内容で予約代行を依頼する
                </button>
            </div>
        </div>
    </div>

    <!-- 送信完了モーダル -->
    <div id="reservationModal" class="reservation-modal" style="display: none;">
        <div class="reservation-modal__overlay"></div>
        <div class="reservation-modal__content">
            <div class="reservation-modal__icon">
                <svg width="80" height="80" viewBox="0 0 80 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <circle cx="40" cy="40" r="38" stroke="#4CAF50" stroke-width="4" fill="none" />
                    <path d="M25 40L35 50L55 30" stroke="#4CAF50" stroke-width="4" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </div>
            <h2 class="reservation-modal__title">ご予約を承りました</h2>
            <p class="reservation-modal__message">
                この度はYOKOHAMA Conciergeをご利用いただき、誠にありがとうございます。<br>
                ご入力いただいた内容を確認後、すぐに担当者からご連絡させていただきます。<br><br>
                ご登録のメールアドレス宛に受付完了メールをお送りしておりますので、ご確認ください。
            </p>
            <button type="button" class="btn btn--blue btn--md reservation-modal__close">閉じる</button>
        </div>
    </div>

    <!-- 2回未承認時メッセージ（システム側で表示制御） -->
    <div class="reservation-rejection-message" style="display: none;">
        <p class="reservation-rejection-message__text">大変申し訳ございませんが、<br>これ以上このサイトではご提案できません。</p>
    </div>

    <!-- お店選択モーダル -->
    <div id="shopSelectModal" class="shop-select-modal" style="display: none;">
        <div class="shop-select-modal__overlay"></div>
        <div class="shop-select-modal__content">
            <div class="shop-select-modal__header">
                <h3 class="shop-select-modal__title" id="shopModalTitle">お店を選択</h3>
                <button type="button" class="shop-select-modal__close-btn" aria-label="閉じる">
                    <i class="fas fa-times" aria-hidden="true"></i>
                </button>
            </div>
            <div class="shop-select-modal__search">
                <label for="shopSearch" class="sr-only">お店を検索</label>
                <input type="search" id="shopSearch" class="shop-select-modal__search-input" placeholder="お店を検索..." aria-label="お店を検索">
            </div>
            <div class="shop-select-modal__body" id="shopList">
                <!-- JavaScriptで動的に生成 -->
            </div>
        </div>
    </div>
</main>






<?php get_footer(); ?>