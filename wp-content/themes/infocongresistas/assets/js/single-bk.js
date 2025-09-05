import $ from "jquery";
import Swiper from "swiper";

$('.icon-share').on('click', function() {
  $('.list-share-popup').toggleClass('open');
});

$('.return-view').on('click', function() {
  window.history.back();
});

// $('.lsp-item a').on('click', function(e) {
//   $('.list-share-popup').toggleClass('open');
//   e.preventDefault();
// })

/* active link desktop */
var top = 0;
$('.nav_link_desktop').on('click', function(e) {
  e.preventDefault();
  var target = $(this).attr("href");
  $('html, body').stop().animate({
      scrollTop: $(target).offset().top - 85
  }, 600, function() {
      // location.hash = target;
  });
  return false;
});

$(window).on('scroll', function() {
  var scrollDistance = $(window).scrollTop();
  // Assign active class to nav links while scolling
  $('.block-resume').each(function(i) {
      if ($(this).position().top <= scrollDistance + 150) {
        $('.nav-sticky-resume-desktop a.active').removeClass('active');
        $('.nav-sticky-resume-desktop a').eq(i).addClass('active');
      }
  });
})
/* end active link desktop */

// Swiper Nav
var width_nav = 0;

$('#nav-resume').find('.item-nav-resume').each(function() {
  width_nav = Math.ceil($(this).outerWidth());
  $(this).parent().width(width_nav);
});

var swiper_nav = new Swiper("#nav-resume", {
  slidesPerView: "auto",
  loop: false,
  freeMode: true,
  mousewheel: {
    releaseOnEdges: true,
  }
});

/* active link mobile */
var top = 0;
$('.nav_link_mobile').on('click', function(e) {
  e.preventDefault();
  var target = $(this).attr("href");
  $('html, body').stop().animate({
      scrollTop: $(target).offset().top - 130
  }, 600, function() {
      // location.hash = target;
  });
  return false;
});

$(window).on('scroll', function() {
  var scrollDistance = $(window).scrollTop();
  // Assign active class to nav links while scolling
  $('.block-resume').each(function(i) {
      if ($(this).position().top <= scrollDistance + 175) {
        $('.nav-sticky-resume-mobile a.active').removeClass('active');
        $('.nav-sticky-resume-mobile a').eq(i).addClass('active');
        // swiper_nav.slideTo(i, 0, false)
      }
  });
  // console.log(scrollDistance);
  if(scrollDistance < $('.full-nav-mobile-resume').offset().top-77) {
    $('.nav-sticky-resume-mobile a.active').removeClass('active');
  }
})
/* end active link mobile */ 