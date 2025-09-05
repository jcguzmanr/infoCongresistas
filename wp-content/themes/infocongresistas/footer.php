<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
?>
<footer id="footer" class="source-org vcard copyright" role="contentinfo">
  <?php
      /*
    ?>
  <small>&copy;<?php echo date("Y");
echo " ";
bloginfo('name'); ?></small>
  <?php
  */
?>
<?php
  if( have_rows('Footer', 116) ):
    while( have_rows('Footer', 116) ) : the_row();
      $texto_foot_1 = get_sub_field('texto_1');
      $texto_foot_2 = get_sub_field('texto_2');
    endwhile;
  endif;
?>
<?php
  $images = array();
  if( have_rows('contenido_general_header_y_footer', 116) ):
    while( have_rows('contenido_general_header_y_footer', 116) ) : the_row();
      $texto_1 = get_sub_field('texto_1');
      $texto_2 = get_sub_field('texto_2');
      if( have_rows('imagenes', 116) ):
        while( have_rows('imagenes', 116) ) : the_row();
          array_push($images, array('name' => get_sub_field('titulo'), 'image' => get_sub_field('imagen_1')));
        endwhile;
      endif;
    endwhile;
  endif;
?>
  <div class="footer-in">
    <div class="gradient-footer">
      <div class="container">
        <div class="content-footer flex space-between flex-wrap">
          <div class="col-footer cf2">
            <h3 class="text-color1"><?php echo $texto_foot_1; ?></h3>
            <?php wp_nav_menu(array('menu' => 'Menu Footer'));?>
          </div>
          <div class="col-footer cf3">
            <h3 class="text-color1"><?php echo $texto_foot_2; ?></h3>
            <ul class="footer-socials">
              <?php
                if( have_rows('Footer', 116) ):
                  while( have_rows('Footer', 116) ) : the_row();
                    if( have_rows('redes_sociales', 116) ):
                      while( have_rows('redes_sociales', 116) ) : the_row();
              ?>
                      <li>

                        <a href="<?php echo get_sub_field('link'); ?>" target="_blank" title="<?php echo get_sub_field('nombre'); ?>">
                          <img src="<?php echo get_sub_field('icon'); ?>" alt="<?php echo get_sub_field('nombre'); ?>">
                          <?php echo get_sub_field('nombre'); ?>
                        </a>
                      </li>
              <?php
                      endwhile;
                    endif;
                  endwhile;
                endif;
              ?>
            </ul>
          </div>
          <div class="flex-break"></div>
          <div class="col-footer cf1">
            <div class="logo-by">
              <?php
                // if( have_rows('Footer', 116) ):
                //   while( have_rows('Footer', 116) ) : the_row();
                //     $logo_url = get_sub_field('logo');
                //   endwhile;
                // endif;

                // if( have_rows('Header2', 116) ):
                //   while( have_rows('Header2', 116) ) : the_row();
                //     $logo = get_sub_field('logo');
                //   endwhile;
                // endif;
                // echo printobj($logo);
                if( have_rows('Header2', 116) ):
                  while( have_rows('Header2', 116) ) : the_row();
                    $logo = get_sub_field('logo');
                  endwhile;
                endif;
              ?>
              <a href="<?php echo esc_url(home_url('/')); ?>" title="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" rel="home" class="inlineb">
                <img src="<?php echo $logo['sizes']['logo_footer']; ?>" srcset="<?php echo $logo['sizes']['large']; ?> 2x, <?php echo $logo['sizes']['large']; ?> 3x" alt="<?php echo esc_attr(get_bloginfo('name', 'display')); ?>" width="193" class="img-reset">
              </a>
              <div class="by-foot flex align-item-center">
                <span class="text-color1" style="margin-right: 16px"><?php echo $texto_2; ?></span>
                <a href="https://transparencia.org.pe/" target="_blank"><img src="<?php echo $images[0]['image']; ?>" alt="<?php echo $images[0]['name']; ?>" width="68" class="block"></a>
              </div>
            </div>
            
          </div>
        </div>
      </div>
    </div>
    <div class="foot-iri">
      <div class="support-foot flex justify-center text-color5 align-item-center">
        <span style="margin-right: 16px"><?php echo $texto_1; ?></span>
        <a href="https://www.iri.org" target="_blank" title="IRI - International Republican Institute">
        <?php
          /*
        ?>
          <img src="<?php echo $images[1]['image']; ?>" alt="<?php echo $images[1]['name']; ?>" width="76">
          <?php
            */
          ?>
          <img src="<?php echo bloginfo('template_directory'); ?>/assets/images/iri.png" srcset="<?php echo bloginfo('template_directory'); ?>/assets/images/iri@2x.png 2x, <?php echo bloginfo('template_directory'); ?>/assets/images/iri@2x.png 3x" alt="<?php echo $images[1]['name']; ?>" width="76">
        </a>
      </div>
    </div>
  </div>
</footer>

</div>

<?php wp_footer();?>


<!-- jQuery is called via the WordPress-friendly way via functions.php -->

<!-- this is where we put our custom functions -->
<script>
  var list_data = [];
  <?php
    $the_query = new WP_Query(array(
      'posts_per_page' => -1,
      'post_type' => 'post'
    ));
    if ( $the_query->have_posts() ):
      while ( $the_query->have_posts() ) :
        $the_query->the_post();

        $terms = get_the_terms($post->ID, 'partido-politico');
        $taxonomy_color = get_field('color_del_partido', $terms[0]);
        $image = get_the_post_thumbnail_url( $post->ID, 'search-congresista');
  ?>
    list_data.push({
      "title" : "<?php the_title(); ?>",
      "permalink" : "<?php the_permalink(); ?>",
      "taxonomy" : "<?php echo $terms[0]->name; ?>",
      "color_taxonomy" : "<?php echo $taxonomy_color; ?>",
      "thumbnail": "<?php echo $image; ?>",
      "type": "post"
    })
  <?php
      endwhile;
    endif;
    wp_reset_postdata();
  ?>

  <?php
    $terms = get_terms( array(
      'taxonomy' => 'partido-politico',
      'hide_empty' => false,
    ));
    foreach($terms as $term):
      $color_partido = get_field('color_del_partido', $term);
      $logo_partido = get_field('logo_del_partido', $term);
      $logo_url = $logo_partido['sizes']['thumb-partido']
      
  ?>
    list_data.push({
      "title" : "<?php echo $term->name; ?>",
      "permalink" : "<?php echo get_term_link($term); ?>",
      "taxonomy" : "",
      "color_taxonomy" : "",
      "thumbnail": "<?php echo $logo_url; ?>",
      "type": "taxonomy"
    })
  <?php endforeach; ?>
</script>
<script src="<?php bloginfo('template_directory');?>/assets/js/production/bundle.js?v=<?php echo time(); ?>"></script>


</body>

</html>