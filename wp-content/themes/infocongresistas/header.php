<?php
if(is_search()) {
wp_redirect(esc_url(home_url('/')));
}
?>
<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
?>
<!doctype html>

<!--[if lt IE 7 ]> <html class="ie ie6 ie-lt10 ie-lt9 ie-lt8 ie-lt7 no-js" <?php language_attributes();?>> <![endif]-->
<!--[if IE 7 ]>    <html class="ie ie7 ie-lt10 ie-lt9 ie-lt8 no-js" <?php language_attributes();?>> <![endif]-->
<!--[if IE 8 ]>    <html class="ie ie8 ie-lt10 ie-lt9 no-js" <?php language_attributes();?>> <![endif]-->
<!--[if IE 9 ]>    <html class="ie ie9 ie-lt10 no-js" <?php language_attributes();?>> <![endif]-->
<!--[if gt IE 9]><!-->
<html class="no-js" <?php language_attributes();?>>
<!--<![endif]-->
<!-- the "no-js" class is for Modernizr. -->

<head id="<?php echo of_get_option('meta_headid'); ?>" data-template-set="html5-reset-wordpress-theme">

  <meta charset="<?php bloginfo('charset');?>">

  <!-- Always force latest IE rendering engine (even in intranet) -->
  <!--[if IE ]>
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<![endif]-->

  <?php
if (is_search()) {
    //echo '<meta name="robots" content="noindex, nofollow" />';
}

?>

  
  

  <!--Google will often use this as its description of your page/site. Make it good.-->
  
  <meta name="viewport" content="width=device-width, initial-scale=1.0 minimal-ui" />

  <?php
if (true == of_get_option('meta_author')) {
    // echo '<meta name="author" content="' . of_get_option("meta_author") . '" />';
}

if (true == of_get_option('meta_google')) {
    // echo '<meta name="google-site-verification" content="' . of_get_option("meta_google") . '" />';
}

?>

  <meta name="Copyright"
    content="Copyright &copy; <?php bloginfo('name');?> <?php echo date('Y'); ?>. All Rights Reserved.">

  <?php
/*
j.mp/mobileviewport & davidbcalhoun.com/2010/viewport-metatag
- device-width : Occupy full width of the screen in its current orientation
- initial-scale = 1.0 retains dimensions instead of zooming out if page height > device height
- maximum-scale = 1.0 retains dimensions instead of zooming in if page width < device width
- minimal-ui = iOS devices have minimal browser ui by default
 */
if (true == of_get_option('meta_viewport')) {
    // echo '<meta name="viewport" content="' . of_get_option("meta_viewport") . ' minimal-ui" />';
}

/*
The is the icon for iOS Web Clip.
- size: 57x57 for older iPhones, 72x72 for iPads, 114x114 for iPhone4 retina display (IMHO, just go ahead and use the biggest one)
- To prevent iOS from applying its styles to the icon name it thusly: apple-touch-icon-precomposed.png
- Transparency is not recommended (iOS will put a black BG behind the icon) -->';
 */
if (true == of_get_option('head_apple_touch_icon')) {
    // echo '<link rel="apple-touch-icon" href="' . of_get_option("head_apple_touch_icon") . '">';
}

?>

  <!-- concatenate and minify for production -->
  <link rel="stylesheet" href="<?php echo get_template_directory_uri(); ?>/reset.css" />
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>" />

  <?php
    /*
  ?>
  <script src="<?php echo get_template_directory_uri(); ?>/_/js/prefixfree.min.js"></script>
  <script src="<?php echo get_template_directory_uri(); ?>/_/js/modernizr-2.8.0.dev.js"></script>
  <?php
    */
  ?>

  <!-- Application-specific meta tags -->
  <?php
// Windows 8
if (true == of_get_option('meta_app_win_name')) {
    // echo '<meta name="application-name" content="' . of_get_option("meta_app_win_name") . '" /> ';
    // echo '<meta name="msapplication-TileColor" content="' . of_get_option("meta_app_win_color") . '" /> ';
    // echo '<meta name="msapplication-TileImage" content="' . of_get_option("meta_app_win_image") . '" />';
}

// Twitter
if (true == of_get_option('meta_app_twt_card')) {
    // echo '<meta name="twitter:card" content="' . of_get_option("meta_app_twt_card") . '" />';
    // echo '<meta name="twitter:site" content="' . of_get_option("meta_app_twt_site") . '" />';
    // echo '<meta name="twitter:title" content="' . of_get_option("meta_app_twt_title") . '">';
    // echo '<meta name="twitter:description" content="' . of_get_option("meta_app_twt_description") . '" />';
    // echo '<meta name="twitter:url" content="' . of_get_option("meta_app_twt_url") . '" />';
}

// Facebook
if (true == of_get_option('meta_app_fb_title')) {
    // echo '<meta property="og:title" content="' . of_get_option("meta_app_fb_title") . '" />';
    // echo '<meta property="og:description" content="' . of_get_option("meta_app_fb_description") . '" />';
    // echo '<meta property="og:url" content="' . of_get_option("meta_app_fb_url") . '" />';
    // echo '<meta property="og:image" content="' . of_get_option("meta_app_fb_image") . '" />';
}
?>
  <?php if(is_single()): // interna ?>
    <meta property="og:title" content="<?php the_title(); ?>" />
    
    <meta property="og:description" content="ℹ️ Mira el perfil de <?php the_title(); ?>: <?php the_permalink(); ?> #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
    <meta name="description" content="ℹ️ Mira el perfil de <?php the_title(); ?>: <?php the_permalink(); ?> #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
    <meta property="og:url" content="<?php the_permalink(); ?>" />
  <?php elseif(is_home()): // home ?>
    <meta property="og:title" content="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" />
    <meta property="og:description" content="ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria de los 130 Congresistas de la República https://bit.ly/infoCongresistas #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
    <meta name="description" content="ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria de los 130 Congresistas de la República https://bit.ly/infoCongresistas #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
    <meta property="og:url" content="<?php echo esc_url(home_url('/')); ?>" />
    <?php else: // otras vistas ?>
      <meta property="og:title" content="<?php the_title(); ?>" />
      <meta property="og:description" content="ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria de los 130 Congresistas de la República https://bit.ly/infoCongresistas #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
      <meta name="description" content="ℹ️ infoCongresistas: Conoce la trayectoria profesional, política y parlamentaria de los 130 Congresistas de la República https://bit.ly/infoCongresistas #PerfilCongreso2021 #InfoCongresistas 🇵🇪" />
      <meta property="og:url" content="<?php the_permalink(); ?>" />
    <?php endif; ?>
    <meta property="og:image" content="<?php echo bloginfo('template_directory'); ?>/assets/images/metatag2.jpg" />

    <title><?php wp_title('|', true, 'right');?></title>
    

  <link rel="apple-touch-icon" sizes="180x180" href="<?php echo bloginfo('template_directory'); ?>/assets/images/apple-touch-icon.png">
  <link rel="icon" type="image/png" sizes="32x32" href="<?php echo bloginfo('template_directory'); ?>/assets/images/favicon-32x32.png">
  <link rel="icon" type="image/png" sizes="16x16" href="<?php echo bloginfo('template_directory'); ?>/assets/images/favicon-16x16.png">
  <link rel="manifest" href="<?php echo bloginfo('template_directory'); ?>/assets/images/site.webmanifest">
  <link rel="mask-icon" href="<?php echo bloginfo('template_directory'); ?>/assets/images/safari-pinned-tab.svg" color="#5bbad5">
  <meta name="msapplication-TileColor" content="#2b5797"> <meta name="theme-color" content="#ffffff">
    
  <?php
    /*
  ?>
  <link rel="icon" type="image/png" href="<?php echo bloginfo('template_directory'); ?>/assets/images/favicon.png" />
  <?php
    */
  ?>

  <link rel="profile" href="http://gmpg.org/xfn/11" />
  <link rel="pingback" href="<?php bloginfo('pingback_url');?>" />

  <link rel="stylesheet" href="<?php echo bloginfo('template_directory'); ?>/assets/css/plugins/swiper.css">
  <link rel="stylesheet"
    href="<?php echo bloginfo('template_directory'); ?>/assets/css/main.css?v=<?php echo time(); ?>"/>
  <link rel="stylesheet"
    href="<?php echo bloginfo('template_directory'); ?>/assets/css/responsive.css?v=<?php echo time(); ?>"/>
    <link rel="stylesheet"
    href="<?php echo bloginfo('template_directory'); ?>/assets/css/dark-theme.css?v=<?php echo time(); ?>"/>
  <?php wp_head();?>

  <style>
  .mySwiper .swiper-slide {

    text-align: center;
    font-size: 18px;
    background: #fff;

    /* Center slide text vertically */
    display: -webkit-box;
    display: -ms-flexbox;
    display: -webkit-flex;
    display: flex;
    -webkit-box-pack: center;
    -ms-flex-pack: center;
    -webkit-justify-content: center;
    justify-content: center;
    -webkit-box-align: center;
    -ms-flex-align: center;
    -webkit-align-items: center;
    align-items: center;
    width: auto;
    /* flex-shrink: initial; */
  }

  .mySwiper .swiper-slide {}

  .swiper-button {
    transition: all .3s ease;
    opacity: 1 !important;
    visibility: visible !important;
  }

  .swiper-button.sb-tag1-disabled,
  .swiper-button.sb-tag2-disabled,
  .swiper-button.sb-partido-disabled,
  .swiper-button.sb-partidoin-disabled {
    /* opacity: 0 !important;
    visibility: hidden !important; */
  }

  /* PARTIDO */
  .item-partido {
    width: 200px;
    height: 200px;
    background: grey;
    float: left;
  }

  .bullet-congresista {
    padding: 3%;
    border: 1px solid black;
    border-radius: 50%;
  }

  .mySwiper4 .row-bullet {
    display: flex;
    justify-content: space-around;
    margin-top: 1%
  }

  .mySwiper4 .row-bullet.first-child {
    margin-top: 0
  }
  </style>
  <script>
    var home_url = "<?php echo esc_url(home_url('/')); ?>",
        contact_url = "<?php echo get_page_link(123); ?>";
  </script>
  <?php
    if( have_rows('contenido_general_header_y_footer', 116) ):
      while( have_rows('contenido_general_header_y_footer', 116) ) : the_row();
  ?>
    <?php
      echo get_sub_field('analytics');
    ?>
  <?php
      endwhile;
    endif;
  ?>
  <?php
    /*
  ?>
  <meta name="robots" content="noindex, noimageindex, nofollow, nosnippet">
  <?php
    */
  ?>
</head>

<body <?php body_class();?>>

  <!-- not needed? up to you: http://camendesign.com/code/developpeurs_sans_frontieres -->
  <div id="wrapper">
    <?php
      if( have_rows('Header2', 116) ):
        while( have_rows('Header2', 116) ) : the_row();
          $logo = get_sub_field('logo');
        endwhile;
      endif;
    ?>
    <header id="header" role="banner" class="bg-type5">
      <div class="header-in">
        <div class="container relative">
          <h1 class="relative">
            <?php /* ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home"><?php bloginfo('name');?></a>
         
            <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home" class="inlineb">
              <img src="<?php echo $logo_url; ?>" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" width="221" class="img-reset">
            </a>
            <?php */ ?>
            
            <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home" class="inlineb">
              <img src="<?php echo $logo['sizes']['logo']; ?>" srcset="<?php echo $logo['sizes']['large']; ?> 2x, <?php echo $logo['sizes']['large']; ?> 3x" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" width="137" class="img-reset">
              <a href="https://transparencia.org.pe/" target="_blank" class="transparencia" title="Transparencia"><img src="<?php echo bloginfo('template_directory'); ?>/assets/images/transparencia-iii.png" srcset="<?php echo bloginfo('template_directory'); ?>/assets/images/transparencia-iii@2x.png 2x, <?php echo bloginfo('template_directory'); ?>/assets/images/transparencia-iii@2x.png 3x" width="131" alt="Transparencia" ></a>
            </a>
          </h1>
          <div id="nav-icon2" class="">
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
            <span></span>
          </div>
          <?php /* ?><div class="description"><?php bloginfo('description');?></div><?php */ ?>
          <?php get_template_part( 'includes/include', 'nav' ); ?>
        </div>
      </div>
    </header>
    <?php
      if(is_home()):
    ?>
    <div class="content-svg" style="position:relative; z-index:12">
      <div class="container relative">
        <svg id="exam" xmlns="http://www.w3.org/2000/svg" width="449.47" height="584.029" viewBox="0 0 449.47 584.029">
          <path id="Trazado_133" data-name="Trazado 133" d="M1176.4,404.211a131.771,131.771,0,0,0,5.708-26.975c0-11.069-.922-21.215-5.534-31.362-13.836-31.361-42.43-53.5-73.792-65.49-26.75-10.146-56.266-1.845-77.481,17.526-10.146,9.224-16.6,20.293-18.448,33.206a35.613,35.613,0,0,0,2.767,19.37c9.224,20.293,34.129,28.594,54.421,22.138,27.672-9.224,45.2-35.973,47.965-64.568,1.845-15.681-.922-31.361-6.457-46.12-11.991-31.361-42.43-49.809-75.636-54.421-47.042-6.457-92.24-7.379-139.282-18.448-.922,0-2.767-1.845-3.69-1.845a207.86,207.86,0,0,1-56.266-21.215l-2.767-2.767c-17.526-9.224-30.439-22.138-43.353-36.9-18.448-23.982-32.284-48.887-38.741-78.4,0-.922-1.845-2.767-1.845-3.69-6.457-27.672-9.224-55.344-6.885-82.987l23.163-140.247" transform="translate(-734.45 179.278)" fill="none" stroke="#fff" stroke-miterlimit="10" stroke-width="3.631"/>
        </svg>
      </div>

    </div>
    <?php
      endif;
    ?>