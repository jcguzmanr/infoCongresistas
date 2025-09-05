<?php
	$placeholder = get_field('texto_buscador', 2);
?>

	<div>
		<?php /* ?>
		<label for="s" class="screen-reader-text"><?php _e('Search for:','html5reset'); ?></label>
		<?php */ ?>

		<input type="text" id="input-search" value="" placeholder="<?php echo $placeholder; ?>" />
		
		<?php /* ?>
		<input type="submit" value="<?php _e('Search','html5reset'); ?>" id="searchsubmit" />
		<?php */ ?>
	</div>
