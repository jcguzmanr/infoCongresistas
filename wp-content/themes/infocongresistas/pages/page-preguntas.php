<div class="content-view">
  <div class="container">
    <div class="return-share flex space-between">
      <a href="#" class="return-view text-color5 underline style-btn-return-back">Regresar</a>
    </div>
    <h2 class="title-view"><?php the_title(); ?></h2>
    <div class="content-page">
      <div class="content-page-in">
        <div class="content-editor">
          <div class="content-preguntas">
            <?php 
              if( have_rows('preguntas_frecuentes') ):
                while( have_rows('preguntas_frecuentes') ) : the_row();
            ?>
            <div class="item-pregunta">
              <h2 class="title-pregunta text-color5"><?php echo get_sub_field("titulo"); ?></h2>
              <div class="text-pregunta">
                <div class="text-pregunta-in">
                  <?php echo get_sub_field("texto"); ?>
                </div>
              </div>
            </div>
            <?php
                endwhile;
              endif;
            ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

