<div class="content-view">

  <div class="relative intro-page-home bg-type5" style="z-index: 5">
    <div class="container">
      <div class="flex justify-center logo-bullets relative">
        <div class="relative">
          <img src="<?php echo bloginfo('template_directory'); ?>/assets/images/infocongresistasc.svg" alt="Infocongresistas" width="427">
          <a href="<?php echo get_category_link(2); ?>" class="lb-congr">Congresistas</a>
        </div>
      </div>
      <?php /* ?>
      <div class="intro-home text-center">
        <?php
          $titulo = get_field('texto_1');
          $subtitulo = get_field('texto_2');
        ?>
        <h2 class="text-color1 arialmt"><?php echo $titulo; ?></h2>
        <h3 class="text-color2"><?php //echo $subtitulo; ?></h3>
        <?php */ ?>

        <?php
          /*
        ?>
        <div class="text-color2 intro-subtitle">
          <?php
            if( have_rows('subtitulo_intro', 2) ):
              while( have_rows('subtitulo_intro') ) : the_row();
          ?>
            <?php echo get_sub_field("texto_1"); ?>
              <div class="words rotate">
                <?php
                if( have_rows('lista', 2) ):
                  while( have_rows('lista') ) : the_row();
                ?>
                  <span><?php echo get_sub_field("item"); ?></span>
                <?php
                  endwhile;
                endif;
              ?>
              </div>
            <div><?php echo get_sub_field("texto_2"); ?></div>
          <?php
              endwhile;
            endif;
          ?>
        </div>
        

        
      </div>
      <?php
          */
          ?>
    </div>
    <div class="content-search">
      <div class="content-sticky bg-type5" data-margin-top="77" data-sticky-class="sticky">
        <div class="container">
          <div class="content-search-in">
            <div class="wrap-input-search relative">
              <?php
                /*
              ?>
              <form id="id="searchform" method="GET" role="Buscar" action="https://localhost/freelance/jc/infocongresistas/">
              <input type="text" class="search-posts" id="search-posts" placeholder="<?php echo $placeholder; ?>">
              </form>
              <?php
                */
              ?>
              <?php get_search_form(); ?>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="intro-subtitle text-center text-color4">
      <div class="container">
      Recopilamos información de fuentes verificadas para <br>
      ayudarte a conocer a los congresistas del bicentenario <br>
      ¡Explora e infórmate!
      </div>
    </div>
  </div>
  
  <div class="content-main">
    <div class="container">
      <div class="container-home">
        
        <div style="display: none">
        <?php
            $the_query = new WP_Query(array(
              'posts_per_page' => -1,
              'post_type' => 'post'
            ));
            if ( $the_query->have_posts() ):
              while ( $the_query->have_posts() ) :
                $the_query->the_post();

                $terms = get_the_terms($post->ID, 'partido-politico');
                $color_partido = get_field('color_del_partido', $terms[0]);
          ?>
            <?php
            echo $color_partido;
              printobj($terms[0]);
            ?>
            <h1><?php the_title(); ?></h1>
          <?php
              endwhile;
            endif;
            wp_reset_postdata();
          ?>
        </div>

        <div style="display: none">
        <?php
          $terms = get_terms( array(
            'taxonomy' => 'partido-politico',
            'hide_empty' => false,
          ));
          foreach($terms as $term):
            $color_partido = get_field('color_del_partido', $term);
            $logo_partido = get_field('logo_del_partido', $term);
        ?>
            
          <?php
              endforeach
          ?>
        </div>

          <div>
            <?php
              $args = array(
                'posts_per_page' => 4,
                'meta_key' => 'post_views',
                'orderby' => 'meta_value_num',
                'order' => 'DESC'
            );
            
            $popular_posts = new WP_Query( $args );
            while ( $popular_posts->have_posts() ) : $popular_posts->the_post();
            $post_views = get_post_views(get_the_ID());
            ?>
              <?php
                /*
              ?>
                <h2><?php the_title();?></h2>
                <div><?php
                  echo $post_views;
                ?></div>
                <?php
                  */
                ?>
            <?php
            endwhile;
            ?>
          </div>
          
        <div class="explore-congresista">
          <?php
            $tags = get_tags(array('hide_empty' => false, 'order' => 'DESC', 'orderby'=>'term_id'));
            // printobj($tags);
          ?>
          <h2 class="title-main">Lo que debes saber</h2>
          <p class="text-color6">Búsquedas rápidas: explora el perfil de cada miembro del congreso a partir de sus datos más relevantes</p>
          <div class="content-tags relative" style="margin-top: 31px">
            <div class="swiper-container swiper-tags">
              <div class="swiper-wrapper">
                <div class="swiper-slide ssw-dyn1">
                  <div class="ssw-dyn2" style="display: flex !important; flex-wrap: wrap; justify-content: space-between;">
                    <?php
                      foreach($tags as $tag): 
                        $parametro = get_field('parametros_de_la_busqueda', $tag);
                    ?>
                    <a href="<?php echo get_category_link(2).$parametro; ?>" class="item-tag <?php echo $tag->slug; ?> shadow1 hover_yellow"><span><?php echo $tag->name ?></span></a>
                    <?php
                      endforeach;
                    ?>
                    <a href="<?php echo get_category_link(2); ?>" class="item-tag shadow1 hover_yellow category-congresistas"><span>Todos los congresistas</span></a>
                  </div>
                </div>
              </div>
            </div>
            <?php
              /*
            ?>
            <div class="swiper-button sbn-tag2 swiper-button-next" style="right: -33px;">
              <img src="<?php echo bloginfo('template_directory'); ?>/assets/images/arrow-next2.svg" alt="Siguiente">
            </div>
            <div class="swiper-button sbp-tag2 swiper-button-prev" style="left: -33px;">
            <img src="<?php echo bloginfo('template_directory'); ?>/assets/images/arrow-prev2.svg" alt="Anterior">
            </div>
            <?php
              */
            ?>
          </div>
        </div>
        
        <div class="partidos-politicos">
          <h2 class="title-main">¿Qué agrupaciones políticas integran el Congreso?</h2>
          <p class="text-color6">El parlamento está compuesto por 10 organizaciones políticas. Conoce aquí a las y los congresistas que integran cada una de ellas</p>
          <div class="list-partidos">
            <div style="position: relative">
              <div class="swiper-container mySwiper3">
                <div class="swiper-wrapper">
                  <div class="swiper-slide ssw3-dyn1">
                    <div class="ssw3-dyn2" style="overflow: hidden">
                    <?php
                      $terms = get_terms( array(
                        'taxonomy' => 'partido-politico',
                        'hide_empty' => false,
                        'orderby' => 'count',
                        'order' => 'DESC'
                      ));
                      foreach($terms as $term):
                        $color_partido = get_field('color_del_partido', $term);
                        $logo_partido = get_field('logo_del_partido', $term);
                    ?>
                    <div class="partido-item">
                      <a href="<?php echo get_term_link($term); ?>" class="relative shadow2" title="<?php echo $term->name; ?>">
                        <div>
                          <div class="flex logo-count-congr align-item-center">
                            <div style="flex: 0 0 36px"><img src="<?php echo $logo_partido['sizes']['thumb-partido']; ?>" srcset="<?php echo $logo_partido['sizes']['large']; ?> 2x, <?php echo $logo_partido['sizes']['large']; ?> 3x" alt="<?php echo $term->name; ?>" width="36"></div>
                            <div class="congresistas"><?php echo $term->name; ?></div>
                          </div>
                        </div>
                        <div class="name-partido flex align-item-center">
                          <h3><?php echo $term->count; ?> congresistas</h3>
                          
                        </div>
                      </a>
                    </div>
                    <?php
                      endforeach;
                    ?>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="top-box list-top-congresistas">
          <h2 class="title-main">Ranking de búsquedas</h2>
          <p class="text-color6">Revisa los perfiles congresales más buscados en el portal esta semana</p>
          <div class="flex space-between flex-wrap grid-congresistas-top">
            <?php
              $args = array(
                'posts_per_page' => 4,
                'meta_key' => 'post_views',
                'orderby' => 'meta_value_num',
                'order' => 'DESC'
              );
              
              $popular_posts = new WP_Query($args);
              if ($popular_posts->have_posts()):
                while ($popular_posts->have_posts()):
                  $popular_posts->the_post();

                  $term = get_the_terms($post->ID, 'partido-politico');
                  $color_partido = get_field('color_del_partido', $term[0]);
                  // printobj($term[0]);
            ?>
              <a href="<?php the_permalink(); ?>" title="<?php the_title(); ?>" class="flex shadow1 hover_yellow">
                <div class="photo-user relative">
                  <?php
                    $image = get_the_post_thumbnail_url( $post->ID, 'single-congresista');
                  ?>
                  <div class="photo-user-in">
                    <div class="frame-photo">
                      <img src="<?php echo $image; ?>" alt="<?php the_title(); ?>" width="35" class="block img-center">
                    </div>
                  </div>
                </div>
                <div class="">
                  <h2><?php the_title(); ?></h2>
                  <div class="tag-partido" style="background-color: <?php echo $color_partido; ?>"><?php echo $term[0]->name;  ?></div>
                </div>
              </a>
            <?php
                endwhile;
              endif;
              wp_reset_postdata();
            ?>
          </div>
        </div>
        
        <div class="congresistas-buscados">
          <h2 class="title-main">Multimedia y recursos útiles</h2>
          <p class="text-color6">Entiende mejor el funcionamiento del Congreso con estos videos. También podrás revisar el informe especial desarrollado por Transparencia.</p>
          <div class="flex who-top space-between" >
          <?php
            if( have_rows('informe_especial', 2) ):
              while( have_rows('informe_especial', 2) ) : the_row();
          ?>
          <?php
            // printobj(get_sub_field('imagen'));
            $image = get_sub_field('imagen');
          ?>
          
            <a href="<?php echo get_sub_field('link'); ?>" target="_blank" class="who-box wt-col shadow1" style="background-image:url(<?php echo $image; ?>);">
              <img src="<?php echo get_sub_field('logo'); ?>" alt="Transparencia" class="logo" width="42">
              <?php
                // printobj(get_sub_field('imagen'));
              ?>
              <span class="inlineb feature"><?php echo get_sub_field('tag'); ?></span>
              <h3><?php echo get_sub_field('titulo'); ?></h3>
              <div class="desc-informe"><?php echo get_sub_field('texto'); ?></div>
            </a>
          
            <div class="list-videos wt-col">
              <div class="item-video flex">
                <a href="https://www.youtube.com/watch?v=LXzWoX_YcfQ" class="mark-video shadow1" target="_blank" style="background-image:url(<?php echo bloginfo('template_directory'); ?>/assets/images/congreso-de-la-republica.png);"></a>
                <div class="info-video">
                  <h3><a href="https://www.youtube.com/watch?v=LXzWoX_YcfQ" target="_blank" class="underline">Congreso de la República</a></h3>
                  Conoce acerca de las funciones, requisitos y prohibiciones de los representantes ante el parlamento
                </div>
              </div>
              <?php
                /*
              ?>
              <div class="item-video flex">
                <a href="#" class="mark-video shadow1" target="_blank"></a>
                <div class="info-video">
                  <h3><a href="#"  class="underline" target="_blank">Titulo del video</a></h3>
                  Descripción del video de máximo 2 líneas
                </div>
              </div>
              <?php
                */
              ?>
            </div>
         

          
          <?php
              endwhile;
            endif;
          ?>
          </div>
        </div>
        <div class="text-center text-datos text-color2">
          Infocongresistas.pe recopila datos recopilados de fuentes públicas: Hojas de <br>vida de declaradas ante el JNE, datos de INFOGOB y ONPE e investigación propia. 
        </div>
      </div>
    </div>
  </div>
</div>
<?php
  // $the_query = new WP_Query( array(
  //   'posts_per_page' => -1,
  //   'post_type' => 'post',
  // ));
  // if ($the_query->have_posts()):
  //   while ($the_query->have_posts()):
  //     $the_query->the_post();
  //     update_post_meta( $post->ID, 'post_views', '0' );
  //   endwhile;
  // endif;
  // wp_reset_postdata();
?>
