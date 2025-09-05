import $ from "jquery";
import Swiper, { Mousewheel, Navigation } from "swiper";
Swiper.use([Mousewheel, Navigation]);


import './home.js'
import './nav.js'
import './stickys.js'
import './single.js'
import './charts.js'
import './svg.js'

var swiper = new Swiper(".mySwiper", {
  slidesPerView: "auto",
  spaceBetween: 5,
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

var $items_tags = $(".swiper-tags").find(".item-tag"),
  total_width = 0;

$items_tags.each(function (index, element) {
  total_width += $(element).width();
});

// $(".swiper-tags")
//   .find(".ssw-dyn1")
//   .width(810);

// $(".swiper-tags")
//   .find(".ssw-dyn2")
//   .width(810);

// var swiper2 = new Swiper(".swiper-tags", {
//   slidesPerView: "auto",
//   loop: false,
//   freeMode: true,
//   mousewheel: {
//     releaseOnEdges: true,
//   },
//   navigation: {
//     nextEl: ".sbn-tag2 ",
//     prevEl: ".sbp-tag2 ",
//     disabledClass: "sb-tag2-disabled",
//   },
// });

// PARTIDO
// var width_partido = 208;
// var items_partido = $(".partido-item").length;
// var middle_partido = items_partido / 2;
// var width_swiper_partido = 0;

// if (items_partido % 2 == 0) {
//   width_swiper_partido = middle_partido * width_partido;
// } else {
//   middle_partido = Math.ceil(middle_partido);
//   width_swiper_partido = middle_partido * width_partido;
// }

// $(".ssw3-dyn1").width(width_swiper_partido);
// $(".ssw3-dyn2").width(width_swiper_partido);

// var swiper3 = new Swiper(".mySwiper3", {
//   slidesPerView: "auto",
//   loop: false,
//   freeMode: true,
//   mousewheel: {
//     releaseOnEdges: true,
//   },
//   navigation: {
//     nextEl: ".sbn-partido",
//     prevEl: ".sbp-partido",
//     disabledClass: "sb-partido-disabled",
//   },
// });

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

$('.return-view').on('click', function(e) {
  e.preventDefault();
  if(document.referrer == home_url) {
    location.href = home_url;
  } else if(document.referrer != ""){
    history.back();
  } else {
    location.href = home_url;
  }
});

$('.share-post').on('click', function(e) {
  e.preventDefault();

  var url = $(this).attr('href'),
      title = $(this).attr('title');

  popupwindow(url, title);
});

function popupwindow(url, title) {
  var w = 650,
      h = 500,
      left = (screen.width/2)-(w/2),
      top = (screen.height/2)-(h/2);

  return window.open(url, title, 'toolbar=no, location=no, directories=no, status=no, menubar=no, scrollbars=no, resizable=no, copyhistory=no, width='+w+', height='+h+', top='+top+', left='+left);
}

// Page preguntas frecuentes
$('.title-pregunta').on('click', function() {
  $(this).toggleClass('open');
  $(this).parent().find('.text-pregunta').slideToggle(350);
});

// Filter
  var arr_class = [],
      string_class = "",
      count_array = 0,
      count = 0,
      parameters = "",
      baseUrl = new URL(window.location.href),
      url = new URL(window.location.href),
      filtros = [],
      count_visible = 0;

  var $congresistas = $('.content-posts-tax').find('article'),
      $all_congr = $('#all-congr'),
      $found = $('.found'),
      $filter = $('.filter'),
      $fiter_select = $('.filter-select'),
      $filters_trayectoria = $('.filters-trayectoria'),
      $filters_transparencia = $('.filters-transparencia'),
      $filters_elecciones = $('.filters-elecciones'),
      $fiter_input = $('.filter-input'),
      $text_selects = $('.text-selects'),
      $opts_selected = $('#opts-selected');

    
  $('.filter').on('change', function() {
   
    $('#message-congr').hide();
    string_class = "";

    if($(this).val() == "") {
      url.searchParams.delete($(this).data('key'));
    }

    string_class = checkValues();
    
    $congresistas.hide();
    $congresistas.filter(string_class).show();
    // console.log(url.searchParams.toString());
    if(url.searchParams.toString() != "" &&  $congresistas.filter(string_class).length == 0) {
      $('#message-congr').fadeIn(200);
      
    } else {
      $('#message-congr').hide();
    }

    // ($(this).hasClass('filter-select')) ? textSelects() : textInputs();

    if(string_class == "") {
      $congresistas.show();
    }

    countVisible();
    fillOptions();
    createTextBase();
  });

  function textSelects() {
    var string_selecteds = "",
        count = 0;

    if($('#filter-partido').val() != "") {
      $fiter_select.each(function() {
        if($(this).val() != "") {
          count++;
          string_selecteds += $(this).data('text')+$(this).children("option:selected").text()+", "
        }
      });
    } else if($('#filter-partido').val() == "" && $('#filter-region').val() != "") {
      
      var tb = "son de la ";
      $fiter_select.each(function() {
        if($(this).val() != "") {
          count++;
          string_selecteds += $(this).data('text')+$(this).children("option:selected").text()+", "
        }
      });
      string_selecteds = tb+string_selecteds;
 
    } else if($('#filter-partido').val() == "" && $('#filter-region').val() == "" && $('#filter-genero').val() != "") {

      var text_genero = "";
    
      if($('#filter-genero').val() == "Hombre") {
        if(count_visible > 1) {
          text_genero = "son Hombres";
        } else {
          text_genero = "es Hombre";
        }
      } else if($('#filter-genero').val() == "Mujer") {
        if(count_visible > 1) {
          text_genero = "son Mujeres";
        } else {
          text_genero = "es Mujer";
        }
      }
    
      string_selecteds += text_genero+", "
      if($('#filter-edad').val() != "") {
        string_selecteds += $('#filter-edad').data('text')+$('#filter-edad').children("option:selected").text()+", ";
      }
      count = 1;
    
 
    } else if($('#filter-partido').val() == "" && $('#filter-region').val() == "" && $('#filter-genero').val() == "" && $('#filter-edad').val() != "") {
      string_selecteds += $('#filter-edad').data('text')+$('#filter-edad').children("option:selected").text()+", ";
      count = 1;
    }

    var trayectoria = inputsTrayectoria(string_selecteds);
    if(trayectoria[0] == 0){
      string_selecteds = string_selecteds;
    } else {
      string_selecteds = inputsTrayectoria(string_selecteds)[1];
      count = 1;
    }

    var transparencia = inputsTransparencia(string_selecteds);
    if(transparencia[0] == 0){
      string_selecteds = string_selecteds;
    } else {
      string_selecteds = inputsTransparencia(string_selecteds)[1];
      count = 1;
    }

    var elecciones = inputsElecciones(string_selecteds);
    if(elecciones[0] == 0){
      string_selecteds = string_selecteds;
    } else {
      string_selecteds = inputsElecciones(string_selecteds)[1];
      count = 1;
    } 
        
    string_selecteds = string_selecteds.slice(0, -2);
    $text_selects.html(string_selecteds);
    return count;
  }

  function inputsTrayectoria(string) {
    var arr = [],
        tb = "",
        newstring = "",
        count = 0;

    $filters_trayectoria.each(function() {
      if($(this).val() != "") {
        tb += $(this).data('text')+", ";
        count++;
      }
    });

    if(count == 0) {
      newstring = string;
      arr.push(count, newstring);
    } else {
      newstring = string+" tienen "+tb;
      arr.push(count, newstring);
    }

    return arr;
  }

  function inputsTransparencia(string) {
    var arr = [],
        tb = "",
        newstring = "",
        count = 0;

    $filters_transparencia.each(function() {
      if($(this).val() != "") {
        tb += $(this).data('text')+", ";
        count++;
      }
    });

    if(count == 0) {
      newstring = string;
      arr.push(count, newstring);
    } else {
      newstring = string+" tienen "+tb;
      arr.push(count, newstring);
    }

    return arr;
  }

  function inputsElecciones(string) {
    var arr = [],
        tb = "",
        newstring = "",
        count = 0;

    $filters_elecciones.each(function() {
      if($(this).val() != "") {
        tb += $(this).data('text')+", ";
        count++;
      }
    });

    if(count == 0) {
      newstring = string;
      arr.push(count, newstring);
    } else {
      newstring = string+" "+tb;
      arr.push(count, newstring);
    }

    return arr;
  }
  
  function createTextBase() {
    var count_select = textSelects();
    
    if(count_select <= 0) {
      $('.text-base').html("");
    } else {
      $('.text-base').html(`${count_visible} de los 130 congresistas `);
    }
  }

  function countVisible() {
    count_visible = 0;
    var text = "";

    $congresistas.each(function() {
      if($(this).is(":visible")) {
        count_visible++;
      }
    });

    if(count_visible == 1) {
      text = `${count_visible} congresista`;
    } else {
      text = `${count_visible} congresistas`;
    }

    $('.count-bar').html(count_visible);

    $found.html(text);
  }

  function fillOptions() {
    filtros = [];

    $filter.each(function() {
      if($(this).val() != "") {
        if($(this).prop('tagName') == "SELECT") {
          filtros.push($(this).children("option:selected").text())
        } else {
          filtros.push($(this).data('label'))
        }
      }
    })
    buildOptions(filtros);
  }

  var swiperOptions = new Swiper(".swiper-options", {
    slidesPerView: "auto",
    spaceBetween: 5,
    navigation: {
      nextEl: ".sbn-opt",
      prevEl: ".sbp-opt",
      disabledClass: "sb-opt-disabled",
    },
  });

  function buildOptions(arr) {
    var items = "";

    swiperOptions.removeAllSlides();

    if(arr.length > 1) {
      $('.sb-opt-disabled').show();
    } else {
      $('.sb-opt-disabled').hide();
    }

    arr.forEach(element => {
      swiperOptions.appendSlide([
        `<div class="swiper-slide"><div class="tag-partido">${element}</div></div>`
      ])
    });

  }

  function checkValues() {
    window.history.replaceState(null, null, "");
    $('.filter').each(function() {
      if( $(this).val() != "") {
        createParameters($(this).data('key'), $(this).val());
        string_class += "."+$(this).val();
      }
     
    })
    count = 0;
    window.history.replaceState(null, null, url);

    return string_class;
  }

  
  function createParameters(key, value) {    
    url.searchParams.set(key, value);
  }

  $('.switch').on('click', function() {
    var $this = $(this),
        tag = "";

    tag = ($this.find('input').val() == "") ? $(this).data('tag') : "";

    $(this).toggleClass('active');
    $(this).find('input').val(tag).trigger('change');
    
  })

  var arr_keys = [];
  $('.borrar-filtros').on('click', function() {
    for(var key of url.searchParams.keys()) {
      arr_keys.push(key)
    }
    
    arr_keys.forEach(function(key) {
      url.searchParams.delete(key);
    })

    url.searchParams.delete('region');
    $('.filter').val("");
    $('.switch').removeClass('active');
    $('input.filter').trigger('change');
    $congresistas.show();

    fillOptions();
  });

$(window).on('load', function() {
  var string_class = "";
  string_class = checkValues();

  if(string_class == "") {
    $('#spin').hide();
    $('#all-congr').fadeIn(200);
    countVisible();
  } else {
    $congresistas.hide();
    $('#spin').hide();
    $('.content-posts-tax').find('article').filter(string_class).show();
    
    if($congresistas.filter(string_class).length == 0) {
      $('#message-congr').fadeIn(200);
    }
    $('#all-congr').fadeIn(200);
    countVisible();
    fillOptions();
  }

  createTextBase();
});

$('.title-opt-adv').on('click', function() {
  $(this).parent().find('.oa-filters').slideToggle(350);
});

/*  Scrolltop animate */
$('.top-site').on('click', function() {
  $('html, body').stop().animate({
    scrollTop: 0
  }, 800);
});

$(window).on('scroll', function() {
  if($(window).scrollTop() > 100){
    $('.top-site').addClass('active');
  } else {
    $('.top-site').removeClass('active');
  }
})
/*  End Scrolltop animate */

var $bar_top_filter = $('.bar-top-filter-results'),
    $body = $('body');

if($('body').hasClass('category-2') || $('body').hasClass('tax-partido-politico')) {
  $(window).on('scroll', function() {
    var scrollDistance = $(window).scrollTop();

    if($(window).scrollTop() > 150){
      $body.addClass('view-filter');
    } else {
      $body.removeClass('view-filter');
    }

    $('.section-scrolling').each(function(i) {
      if ($(this).position().top <= scrollDistance) {
        $('.nav-fil-res.active').removeClass('active');
        $('.nav-fil-res').eq(i).addClass('active');
      }
    });
  });

  $('.nav-fil-res').on('click', function(e) {
    e.preventDefault();
    var section = $(this).data('section');

    $('html, body').stop().animate({
      scrollTop: $(section).offset().top - 170
    }, 600);
  });
}