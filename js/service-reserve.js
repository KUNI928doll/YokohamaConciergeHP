"use strict";

jQuery(function ($) {
  $(".js-slider").slick({
    autoplay: false,
    dots: false,
    arrows: true,
    // 半分だけ見えるスライドが左右に出て、文が切れて見えていたので、まるごと見せる枚数にする
    slidesToShow: 3,
    slidesToScroll: 1,
    prevArrow: '<button class="slide-arrow prev-arrow"></button>',
    nextArrow: '<button class="slide-arrow next-arrow"></button>',
    responsive:[
      {
        breakpoint: 1201, // 1200px以下
        settings: {
          slidesToShow: 2
        }
      },
      {
        breakpoint: 1000, // 768px以下（タブレット）
        settings: {
          slidesToShow: 1, // 1枚見せ
          dots: true         // ドットを表示
        }
      }
    ]
  });
});

