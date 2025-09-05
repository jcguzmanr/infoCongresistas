import $ from "jquery";
import Swiper, { Mousewheel, Navigation } from "swiper";
Swiper.use([Mousewheel, Navigation]);
import inView from 'in-view';

$('.icon-share').on('click', function(e) {
  e.stopPropagation();
  $(this).parent().find('.list-share-popup').toggleClass('open');
});

$('body').on('click', function() {
  $('.list-share-popup').removeClass('open');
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
  },
  navigation: {
    nextEl: ".next-nav-single",
    prevEl: ".prev-nav-single"
  },
});

/* active link mobile */
var top = 0;
$('.nav_link_mobile').on('click', function(e) {
  e.preventDefault();
  var target = $(this).attr("href");
  $('html, body').stop().animate({
      scrollTop: $(target).offset().top - 146
  }, 600, function() {
      // location.hash = target;
  });
  return false;
});

$(window).on('scroll', function() {
  if($('body').hasClass('single')) {
    var scrollDistance = $(window).scrollTop();
    // Assign active class to nav links while scolling
    $('.block-resume').each(function(i) {
        if ($(this).position().top <= scrollDistance + 175) {
          // $('.nav-sticky-resume-mobile a.active').removeClass('active');
          // $('.nav-sticky-resume-mobile a').eq(i).addClass('active');
          // swiper_nav.slideTo(i, 0, false)
          
        }
    });
    // console.log(scrollDistance);
    if(scrollDistance < $('.full-nav-mobile-resume').offset().top-77) {
      // $('.nav-sticky-resume-mobile a.active').removeClass('active');
    }
  }
})

inView.threshold(0);
inView.offset({
  top: 400,
  bottom: 200
});

inView('.resume').on('enter', (el) => {
  // console.log(el);
  // console.log($(el).data('index'));
  swiper_nav.slideTo(parseInt($(el).data('index')), 600, false)
  $('.item-nav-resume').removeClass('active');
  $('.item-nav-resume').eq(parseInt($(el).data('index'))).addClass('active');
});

inView('.trayectoria').on('enter', (el) => {
  // console.log(el);
  // swiper_nav.slideTo(2, 600, false)
  // console.log($(el).data('index'));
  swiper_nav.slideTo(parseInt($(el).data('index')), 600, false);
  $('.item-nav-resume').removeClass('active');
  $('.item-nav-resume').eq(parseInt($(el).data('index'))).addClass('active');
});

inView('.comportamiento').on('enter', (el) => {
  // console.log(el);
  // swiper_nav.slideTo(2, 600, false)
  // console.log($(el).data('index'));
  swiper_nav.slideTo(parseInt($(el).data('index')), 600, false);
  $('.item-nav-resume').removeClass('active');
  $('.item-nav-resume').eq(parseInt($(el).data('index'))).addClass('active');
});

inView('.elecciones').on('enter', (el) => {
  // console.log(el);
  // swiper_nav.slideTo(2, 600, false)
  // console.log($(el).data('index'));
  swiper_nav.slideTo(parseInt($(el).data('index')), 600, false);
  $('.item-nav-resume').removeClass('active');
  $('.item-nav-resume').eq(parseInt($(el).data('index'))).addClass('active');
}).on('exit', (el) => {
  // console.log('sale elecciones')
})
    
/* end active link mobile */ 


// header
var $window = $(window),
    $body = $('body');

$window.on('scroll', function() {
  if($body.hasClass('single')) {
    if($window.width() <= 767) {
      if($(".content-nav-resume-mobile").hasClass('sticky')) {
        $body.find('#header').removeClass('scroll-shadow');
        $(".content-nav-resume-mobile").addClass('scroll-shadow2');
      } else {
        $(".content-nav-resume-mobile").removeClass('scroll-shadow2');
      }
    }
  
    if($window.width() > 767) {
      if($(window).scrollTop() > 225) {
        $body.find('#header').removeClass('scroll-shadow');
        // $('#bar-top-congresista').addClass('visible scroll-shadow2 bg-deg2');
        $('#bar-top-congresista').addClass('visible scroll-shadow2');
      } else {
        // $('#bar-top-congresista').removeClass('visible scroll-shadow2 bg-deg2');
        $('#bar-top-congresista').removeClass('visible scroll-shadow2');
      }
    }
  }
});

$('.goto').on('click', function() {
  var section = $(this).data('section');
  $('html, body').stop().animate({
      scrollTop: $(section).offset().top - 146
  }, 600, function() {
      // location.hash = target;
  });
});