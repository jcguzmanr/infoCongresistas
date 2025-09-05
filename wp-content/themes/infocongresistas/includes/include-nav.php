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
<div class="content-nav bg-type5">
  <div class="container">
    <nav id="nav" class="nav" role="navigation">
      <?php wp_nav_menu(array('menu' => 'Menu Header'));?>
    </nav>
    <?php
      /*
    ?>
    <div class="text-center by-support">
      <div class="inlineb">
        <div class="by">
          <?php
            // printobj($images[0]['name']);
          ?>
          <div class="text-color1"><?php echo $texto_2; ?></div>
          <img src="<?php echo $images[0]['image']; ?>" alt="<?php echo $images[0]['name']; ?>" width="68">
        </div>
        <div class="support flex align-item-center">
          <span class="inlineb text-color4" style="margin-right: 8px"><?php echo $texto_1 ?></span>
          <span class="inlineb"><img src="<?php echo $images[1]['image']; ?>" alt="<?php echo $images[1]['name']; ?>" width="50"></span>
        </div>
      </div>
    </div>
    <?php
      */
    ?>
  </div>
</div>

