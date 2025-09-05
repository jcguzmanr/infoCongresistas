<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
<?php if (have_posts()) : ?>
<?php	while (have_posts()) : the_post();?>
  <?php if(is_page(2)) { ?>
    <?php get_template_part( 'pages/page', 'home' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(1186)) { ?>
    <?php get_template_part( 'pages/page', 'multimedia' ); ?>
  <?php wp_reset_query(); ?>
    <?php } elseif(is_page(118)) { ?>
    <?php get_template_part( 'pages/page', 'preguntas' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(3)) { ?>
    <?php get_template_part( 'pages/page', 'politicas' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(120)) { ?>
    <?php get_template_part( 'pages/page', 'terminos_servicios' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(123)) { ?>
    <?php get_template_part( 'pages/page', 'contacto' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(237)) { ?>
    <?php get_template_part( 'pages/page', 'test' ); ?>
    <?php wp_reset_query(); ?>
  <?php } elseif(is_page(586)) { ?>
    <?php get_template_part( 'template-parts/page', 'nose' ); ?>
    <?php wp_reset_query(); ?>
  <?php } else { ?>
  <div class="content-view">
    <div class="container">
      <div class="return-share flex space-between">
        <a href="#" class="return-view text-color5 underline style-btn-return-back">Regresar</a>
      </div>
      <h2 class="title-view"><?php the_title(); ?></h2>
    </div>
  </div>
  <?php } ?>
<?php endwhile; ?>
<?php	endif;?>
<?php get_footer(); ?>

<?php
	/*
?>
<?php if (have_posts()) : while (have_posts()) : the_post(); ?>

<article class="post" id="post-<?php the_ID(); ?>">

  <h2><?php the_title(); ?></h2>

  <?php posted_on(); ?>

  <div class="entry">

    <?php the_content(); ?>

    <?php wp_link_pages(array('before' => __('Pages: ','html5reset'), 'next_or_number' => 'number')); ?>

  </div>

  <?php edit_post_link(__('Edit this entry','html5reset'), '<p>', '</p>'); ?>

</article>

<?php comments_template(); ?>

<?php endwhile; endif; ?>

<?php get_sidebar(); ?>

<?php get_footer(); ?>
<?php
	*/
?>