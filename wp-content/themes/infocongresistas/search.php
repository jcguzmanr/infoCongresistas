<?php
/**
 * @package WordPress
 * @subpackage HTML5-Reset-WordPress-Theme
 * @since HTML5 Reset 2.0
 */
 get_header(); ?>
 <div class="content-view">
	 <div class="container">
	 <?php if (have_posts()) : ?>
		<h2><?php _e('Search Results','html5reset'); ?></h2>
		<div class="review-posts">
			<div class="content-posts-tax flex flex-wrap">
				<?php while (have_posts()) : the_post(); ?>
					<article>
						<?php
							$terms = get_the_terms($post->ID, 'partido-politico');
						?>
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
								<?php $taxonomy_color = get_field('color_del_partido', $taxonomy); ?>
								<div class="partido inlineb" style="background-color: <?php echo $taxonomy_color; ?>"><?php echo $taxonomy->name; ?></div>
							</div>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
		</div>
	<?php else : ?>
		<h2><?php _e('Nothing Found','html5reset'); ?></h2>
	<?php endif; ?>
	 </div>
 </div>
<?php get_footer(); ?>
