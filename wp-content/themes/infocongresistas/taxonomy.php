<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
<?php $taxonomy = get_queried_object(); ?>
<div class="bar-top-filter-results bg-type5">
  <div class="container">
    <div class="btfr-nav shadow1 flex align-item-center justify-center">
      <div class="nav-fil-res" data-section="#box-filters">Filtros</div>
      <div class="nav-fil-res relative" data-section="#boxs-congr">Resultados <span class="count-bar bg-type5"></span></div>
    </div>
  </div>
</div>
<div class="content-view">
  <div class="container">
    <?php
      $link = esc_url(home_url('/'));
      require 'includes/return-share.php';
    ?>
    <?php
      $logo_partido = get_field('logo_del_partido', $taxonomy);
      $image_url = $logo_partido['sizes']['thumb-partido'];
    ?>
    <div class="head-taxonomy flex align-item-center">
      <img src="<?php echo $image_url; ?>" width="36" alt="<?php echo $taxonomy->name;  ?>">
      <h2 class="title-view"><?php echo $taxonomy->name;  ?></h2>
      <!-- <div class="count-posts"><?php echo $taxonomy->count; ?> congresistas</div> -->
    </div>
    
    <div class="flex review-posts-filter space-between relative">
      <div class="wrap-sidebar-filter section-scrolling" id="box-filters">
        <div class="sidebar-filter card" style="margin-top: 0">
          <div class="title-card flex align-item-center relative">Filtros <button class="borrar-filtros shadow1">Borrar filtros</button></div>
          <div id="opts-selected"></div>
          <div class="list-filters">
            <div class="filters-select">
            
              <div class="item-filter filter-region">
                <h4 class="text-color5">Región</h4>
                <select class="filter-region filter" id="select-partido" data-key="region">
                  <option value="">Todos las regiones</option>
                  <?php
                    $field_region = get_field_object('field_60de9b752eebe');
                    $regions = $field_region['choices'];
                    foreach($regions as $region) :
                    $region_slug = str_replace(" ", "-", $region);
                  ?>
                  <option value="<?php echo $region_slug; ?>" <?php if($region_slug == $_GET['region']):?>selected<?php endif;?>><?php echo $region; ?></option>
                  <?php
                    endforeach;
                  ?>
                </select>
              </div>
              <div class="item-filter filter-genero">
                <h4 class="text-color5">Género</h4>
                <select class="filter-region filter" data-key="genero">
                  <option value="">Todos los géneros</option>
                  <option value="Hombre" <?php if("Hombre" == $_GET['genero']):?>selected<?php endif;?>>Hombre</option>
                  <option value="Mujer" <?php if("Mujer" == $_GET['genero']):?>selected<?php endif;?>>Mujer</option>
                </select>
              </div>  
              <div class="item-filter filter-edad">
                <h4 class="text-color5">Edad</h4>
                <select class="filter-edad filter" data-key="edad">
                  <option value="">Todas las edades</option>
                  <option value="e25-40" <?php if("e25-40" == $_GET['edad']):?>selected<?php endif;?>>25 a 40 años</option>
                  <option value="e41-56" <?php if("e41-56" == $_GET['edad']):?>selected<?php endif;?>>41 a 56 años</option>
                  <option value="e57-72" <?php if("e57-72" == $_GET['edad']):?>selected<?php endif;?>>57 a 72 años</option>
                  <option value="e73-mas" <?php if("e73-mas" == $_GET['edad']):?>selected<?php endif;?>>73 a más</option>
                </select>
              </div>  
            </div>
            
            <?php
              $exp_parlamantaria = get_tag(37);
              $exp_cargos_publicos = get_tag(36);
              $exp_cargos_partidarios = get_tag(39);
              $aportes_electorales = get_tag(35);
            ?>
            <div class="wrap-opciones-avanzadas">
              <div class="title-opt-general text-color5">Opcionales adicionales</div>
              <div>
                <div class="opciones-avanzadas">
                  <h4 class="text-color5 relative title-opt-adv">Trayectoria</h4>
                  <div class="oa-filters">

                    <div class="item-filter">
                      <h5>Con experiencia parlamentaria</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['experiencia1'] == $exp_parlamantaria->slug): ?>active<?php endif;?>" data-tag="<?php echo $exp_parlamantaria->slug; ?>">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text"  data-key="experiencia1" class="filter" value="<?php if($_GET['experiencia1'] == $exp_parlamantaria->slug): ?><?php echo $exp_parlamantaria->slug; ?><?php endif;?>" data-label="<?php echo $exp_parlamantaria->name; ?>">
                      </div>
                    </div>

                    <div class="item-filter">
                      <h5>Experiencia en cargos de elección popular</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['experiencia2'] == $exp_cargos_publicos->slug): ?>active<?php endif;?>" data-tag="<?php echo $exp_cargos_publicos->slug; ?>">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text"  data-key="experiencia2" class="filter" value="<?php if($_GET['experiencia2'] == $exp_cargos_publicos->slug): ?><?php echo $exp_cargos_publicos->slug; ?><?php endif;?>" data-label="<?php echo $exp_cargos_publicos->name; ?>">
                      </div>
                    </div>

                    <div class="item-filter">
                      <h5>Experiencia en cargos partidarios</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['experiencia3'] == $exp_cargos_partidarios->slug): ?>active<?php endif;?>" data-tag="<?php echo $exp_cargos_partidarios->slug; ?>">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text"  data-key="experiencia3" class="filter" value="<?php if($_GET['experiencia3'] == $exp_cargos_partidarios->slug): ?><?php echo $exp_cargos_partidarios->slug; ?><?php endif;?>" data-label="<?php echo $exp_cargos_partidarios->name; ?>">
                      </div>
                    </div>
                  </div>
                </div>

                <div class="opciones-avanzadas">
                  <h4 class="text-color5 relative title-opt-adv">Transparencia</h4>
                  <div class="oa-filters">
                    <div class="item-filter">
                      <h5>Sentencias civiles</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['sentenciac'] == "con-sentencias-civiles"): ?>active<?php endif;?>" data-tag="con-sentencias-civiles">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text" data-key="sentenciac" class="filter" value="<?php if($_GET['sentenciac'] == "con-sentencias-civiles"): ?>con-sentencias-civiles<?php endif;?>" data-label="Con sentencias civiles">
                      </div>
                    </div>

                    <div class="item-filter">
                      <h5>Sentencias penales</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['sentenciap'] == "con-sentencias-penales"): ?>active<?php endif;?>" data-tag="con-sentencias-penales">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text" data-key="sentenciap" class="filter" value="<?php if($_GET['sentenciap'] == "con-sentencias-penales"): ?>con-sentencias-penales<?php endif;?>" data-label="Con sentencias penales">
                      </div>
                    </div>

                    <div class="item-filter">
                      <h5>Con deudas en SUNAT</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['deudas'] == "con-deudas-en-la-sunat"): ?>active<?php endif;?>" data-tag="con-deudas-en-la-sunat">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet active"></div>
                        <input type="text" data-key="deudas" class="filter" value="<?php if($_GET['deudas'] == "con-deudas-en-la-sunat"): ?>con-deudas-en-la-sunat<?php endif;?>" data-label="Con deudas en la SUNAT">
                      </div>
                    </div>

                  </div>
                </div>

                <div class="opciones-avanzadas">
                  <h4 class="text-color5 relative title-opt-adv">Elecciones 2021</h4>
                  <div class="oa-filters">

                    <div class="item-filter">
                      <h5>Afiliado a su partido</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['afl'] == "afiliado-al-partido"): ?>active<?php endif;?>" data-tag="afiliado-al-partido">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text" data-key="afl" class="filter" value="<?php if($_GET['afl'] == "afiliado-al-partido"): ?>afiliado-al-partido<?php endif;?>" data-label="Afiliado al partido">
                      </div>
                    </div>

                    <div class="item-filter">
                      <h5>Con aportes electorales</h5>
                      <div class="switch relative flex space-between align-item-center <?php if($_GET['aportes'] == $aportes_electorales->slug): ?>active<?php endif;?>" data-tag="<?php echo $aportes_electorales->slug; ?>">
                        <div>NO</div>
                        <div>SI</div>
                        <div class="s-bullet"></div>
                        <input type="text"  data-key="aportes" class="filter" value="<?php if($_GET['aportes'] == $aportes_electorales->slug): ?><?php echo $aportes_electorales->slug; ?><?php endif;?>" data-label="Con aportes electorales">
                      </div>
                    </div>

                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="review-posts section-scrolling" id="boxs-congr">
        <div class="content-posts-tax card card-pt0">
          <div class="title-card flex align-item-center" style="margin-bottom: 12px">Resultados:&nbsp;<span id="found"></span></div>
          <div class="content-spin" id="spin">
            <div class="loader">Loading...</div>
          </div>
          <div class="message-congr flex justify-center align-item-center" id="message-congr" style="height: 50px; display: none">
            No se encontraron resultados.
          </div>
          <?php
            $the_query = new WP_Query( array(
              'order' => 'DESC',
              'orderby' => 'title',
              'posts_per_page' => -1,
              'post_type' => 'post',
              'tax_query' => array(
                array (
                  'taxonomy' => 'partido-politico',
                  'field' => 'slug',
                  'terms' => $taxonomy->slug,
                )
              ),
          ) );
          ?>
          <div class="flex flex-wrap" style="display:none" id="all-congr">
            <?php if ($the_query->have_posts()): ?>
              <?php while ( $the_query->have_posts() ) : $the_query->the_post(); ?>
                <?php
                  $tags_string = "";
                  $between_edad = "";
                  $cargos_partidarios = "";
                  $afiliado = "";
                  $text_aportes = "";

                  $region = str_replace(" ", "-", get_field('region'));
                  $term = get_the_terms($post->ID, 'partido-politico');
                  $tags = get_the_tags($post->ID);
                  $color_partido = get_field('color_del_partido', $term[0]);
                  $edad = calculaedad(get_field('fecha_de_nacimiento'));

                  $text_afiliado = (get_field("afiliado_al_partido_por_el_cual_postulo") == "SI") ? "afiliado-al-partido" : "";
                  $text_aportes = (get_field("aporte_electoral") > 0) ? $aportes_electorales->slug : "";
                  // $tags_string = implode(" ", wp_get_post_tags( get_the_ID(), array( 'fields' => 'slugs' ) ));
                  // $tags_string = join(' ', wp_list_pluck($tags, 'slug'));
                  if ($tags) {
                    foreach($tags as $tag) {
                      $tags_string .= $tag->slug . ' '; 
                    }
                  }

                  if($edad >= 25 && $edad <= 40) {
                    $between_edad = "e25-40";
                  } elseif($edad >= 41 && $edad <= 56) {
                    $between_edad = "e41-56";
                  } elseif($edad >= 57 && $edad <= 72) {  
                    $between_edad = "e57-72";
                  } elseif($edad >= 73) {  
                    $between_edad = "e73-mas";
                  }
                ?>
                <article class="<?php echo $between_edad; ?> <?php echo $region;  ?> <?php echo $term[0]->slug; ?> <?php echo get_field('sexo'); ?> <?php echo $tags_string; ?> <?php echo $text_afiliado; ?> <?php echo $text_aportes; ?>">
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
                      <div class="tag-partido congr"><?php echo get_field("region"); ?></div>
                    </div>
                  </a>
                </article>
              <?php endwhile; ?>
            <?php endif; ?>
            <?php wp_reset_postdata(); ?>
          </div>
        </div>
        <?php
          /*
        ?>
        <div class="count-posts-bottom text-center text-color6"><?php echo $taxonomy->count; ?> congresistas</div>
        <?php
          */
        ?>
      </div>
    </div>
    <div style="height: 80px">&nbsp;</div>
  </div>
</div>
<?php get_footer(); ?>