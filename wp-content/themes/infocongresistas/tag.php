<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
<?php $taxonomy = get_queried_object(); ?>
<div class="content-view">
  <div class="container">
    <?php
      $link = esc_url(home_url('/'));
      require 'includes/return-share.php';
    ?>
    <div class="head-taxonomy">
      <h2 class="title-view">Congresistas <?php echo lcfirst($taxonomy->name);  ?></h2>
      <?php
        $text = $taxonomy->count." congresistas";
        if($taxonomy->count == 1) {
          $text = $taxonomy->count." congresista";
        }
      ?>
      <script>
        var total_posts = <?php echo wp_count_posts()->publish; ?>,
            taxonomy_posts = <?php echo $taxonomy->count; ?>
      </script>
      <div class="count-posts  text-color6" style="font-size: 14px"><?php echo $text; ?></div>
    </div>
    <div class="card card-pt0 card-chart" style="margin-bottom: 26px">
      <div class="title-card flex align-item-center" style="margin: 0 -26px 12px; padding: 0 28px">Datos clave</div>
      <div id="chart">
        <div class="more-data">
          <div class="flex align-item-center" style="height: 16px;">
            <div class="bullet" style="background: #A1D5F6"></div> No
          </div>
          <div class="flex align-item-center" style="height: 16px; margin-top: 10px">
            <div class="bullet" style="background: #F8CD62"></div> Si
          </div>
        </div>
      </div>
      <div style="padding-top: 25px"><?php echo $taxonomy->count; ?> de los <?php echo wp_count_posts()->publish; ?> congresistas tienen experiencia previa en el parlamento; este valor considera aquellos y aquellas que tuvieron más de un cargo congresal en su trayectoria.</div>
    </div>
    <div class="review-posts">
      <div class="content-posts-tax card card-pt0">
        <div class="title-card flex align-item-center" style="margin-bottom: 12px">Listado de Congresistas</div>
        <div class="flex flex-wrap">
          <?php
            $the_query = new WP_Query( array(
              'order' => 'DESC',
              'posts_per_page' => -1,
              'post_type' => 'post',
              'tax_query' => array(
                  array (
                      'taxonomy' => 'post_tag',
                      'field' => 'slug',
                      'terms' => $taxonomy->slug,
                  )
              ),
          ) );
          ?>
          <?php if ($the_query->have_posts()): ?>
            <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
              <article>
                <a href="<?php the_permalink(); ?>"  class="block relative overflowh" title="<?php echo the_title();  ?>">
                  <div class="photo-user relative">
                    <?php
                      $image = get_the_post_thumbnail_url( $post->ID, 'single-congresista');
                    ?>
                    <div class="photo-user-in">
                      <div class="frame-photo">
                        <img src="<?php echo $image; ?>" alt="<?php the_title(); ?>" width="80" class="block img-center">
                      </div>
                    </div>
                  </div>
                  <div class="text-congresista">
                    <h2><?php echo the_title();  ?></h2>
                    <?php 
                      $terms = get_the_terms($post->ID, 'partido-politico');
                      $taxonomy_color = get_field('color_del_partido', $terms[0]);
                    ?>
                    <div class="tag-partido" style="background-color: <?php echo $taxonomy_color; ?>"><?php echo $terms[0]->name; ?></div>
                    <?php if($taxonomy->term_id == 34): ?>
                      <div class="">
                        <?php
                          if($taxonomy->term_id == 34) {
                            echo "sentencia civil";
                          }
                        ?>
                        <?php
                          $tags = get_the_tags();
                          printobj($tags);
                        ?>
                        <div class="tag-partido"></div>
                      </div>
                    <?php endif; ?>
                  </div>
                </a>
              </article>
            <?php endwhile; ?>
          <?php endif; ?>
          <?php wp_reset_postdata(); ?>

        </div>

      </div>
    </div>
    <div style="height: 80px">&nbsp;</div> 
  </div>
</div>
<?php get_footer(); ?>