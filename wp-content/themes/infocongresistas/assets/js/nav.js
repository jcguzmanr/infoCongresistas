import $ from "jquery";

(function() {
  var $window = $(window);
  
  $('#nav-icon2').on('click', function() {
    $(this).parents('header').toggleClass('open'); 
    
    if($window.scrollTop() > 0) {
      $('.content-nav').addClass('bg-deg2');
    }
  });

})();
