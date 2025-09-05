import $ from "jquery";
import Sticky from "sticky-js";

import './autocomplete.js'

var sticky_search = new Sticky(".content-sticky");

var $window = $(window),
    $body = $('body');

$window.on('scroll', function() {
  
  if($body.hasClass('home')) {
    if($(window).scrollTop() > 0) {

      // $body.find('#header').addClass('scroll-header scroll-shadow bg-deg1');
      $body.find('#header').addClass('scroll-header scroll-shadow');
    } else {
      // $body.find('#header').removeClass('scroll-header scroll-shadow bg-deg1');
      $body.find('#header').removeClass('scroll-header scroll-shadow');
    }
  } else { // single
    if($(window).scrollTop() > 0) {
      // $body.find('#header').addClass('scroll-header scroll-shadow bg-deg1');
      $body.find('#header').addClass('scroll-header scroll-shadow');
    } else {
      // $body.find('#header').removeClass('scroll-header bg-deg1');
      $body.find('#header').removeClass('scroll-header scroll-shadow');
    }
  }
  
  
  if($body.hasClass('home')) {
    if($(".content-sticky").hasClass('sticky')) {
      if($body.hasClass('home')) {
        $body.find('#header').removeClass('scroll-shadow scroll-shadowh');
      }
      // $(".content-sticky").addClass('bg-deg2 scroll-shadow2');
      $(".content-sticky").addClass('scroll-shadow2');
    } else {
      // $(".content-sticky").removeClass('bg-deg2 scroll-shadow2');
      $(".content-sticky").removeClass('scroll-shadow2');
    }
  } else {

  }
})


