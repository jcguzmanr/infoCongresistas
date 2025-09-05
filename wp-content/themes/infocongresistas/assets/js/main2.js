import $ from "jquery";
import Swiper, { Mousewheel, Navigation } from "swiper";
Swiper.use([Mousewheel, Navigation]);

var swiper = new Swiper(".mySwiper", {
  slidesPerView: "auto",
  spaceBetween: 5,
  // pagination: {
  //   el: ".swiper-pagination",
  //   clickable: true,
  // },
  loop: false,
  freeMode: true,
  mousewheel: {
    releaseOnEdges: true,
  },
  navigation: {
    nextEl: ".sbn-tag1",
    prevEl: ".sbp-tag1",
    disabledClass: "sb-tag1-disabled",
  },
});

var $items_tags = $(".mySwiper2").find(".item-btn"),
  total_width = 0;

$items_tags.each(function (index, element) {
  total_width += $(element).width();
});

$(".mySwiper2")
  .find(".ssw-dyn1")
  .width(Math.round(total_width / 2) + Math.round(total_width / 10));

$(".mySwiper2")
  .find(".ssw-dyn2")
  .width(Math.round(total_width / 2) + Math.round(total_width / 10));
// console.log(Math.round(total_width / 2));

var swiper2 = new Swiper(".mySwiper2", {
  slidesPerView: "auto",
  // spaceBetween: 30,
  // pagination: {
  //   el: ".swiper-pagination",
  //   clickable: true,
  // },
  loop: false,
  freeMode: true,
  mousewheel: {
    releaseOnEdges: true,
  },
  navigation: {
    nextEl: ".sbn-tag2 ",
    prevEl: ".sbp-tag2 ",
    disabledClass: "sb-tag2-disabled",
  },
});

// PARTIDO
var width_partido = 200;
var items_partido = $(".item-partido").length;
var middle_partido = items_partido / 2;
var width_swiper_partido = 0;

if (items_partido % 2 == 0) {
  width_swiper_partido = middle_partido * width_partido;
} else {
  middle_partido = Math.ceil(middle_partido);
  width_swiper_partido = middle_partido * width_partido;
  // console.log("es impar");
}
// console.log(width_swiper_partido);

$(".ssw3-dyn1").width(width_swiper_partido);
$(".ssw3-dyn2").width(width_swiper_partido);

var swiper3 = new Swiper(".mySwiper3", {
  slidesPerView: "auto",
  loop: false,
  freeMode: true,
  mousewheel: {
    releaseOnEdges: true,
  },
  navigation: {
    nextEl: ".sbn-partido",
    prevEl: ".sbp-partido",
    disabledClass: "sb-partido-disabled",
  },
});

// PARTIDO 2

var swiper4 = new Swiper(".mySwiper4", {
  loop: false,
  mousewheel: {
    releaseOnEdges: true,
  },
  navigation: {
    nextEl: ".sbn-partido-in",
    prevEl: ".sbp-partido-in",
    disabledClass: "sb-partidoin-disabled",
  },
});
