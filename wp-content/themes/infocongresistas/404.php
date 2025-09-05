<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
<div class="content-view">
  <div class="container">
    <div class="text-center content-error">
      <h2 class="title-main">Error</h2>
      <div class="text-color6">La página que buscas no existe</div>
      <a href="<?php echo esc_url(home_url('/')); ?>" class="shadow1 style-btn1 hover_yellow" style="margin: 10px 0 0;">Volver al inicio</a>
    </div>
  </div>
</div>

<?php get_footer(); ?>