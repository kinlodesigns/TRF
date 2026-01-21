<?php
/**
 * Loop Name: Rental Listings Large
 */
?>
<div class="listings-large-wrapper">

	<?php $vars = vantage_get_query_variables(); ?>

	<div class="large-carousel">
		<?php while( have_posts() ) : the_post(); ?>
			<div class="listing-entry">
				<div class="box" <?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'listings-large' );?> style="background-image:url(<?php echo $image[0]; ?>);" <?php endif; ?>>
				
				<div class="infos">
					<h4><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h4>
					<div class="txt"><?php content('16'); ?></div>
					<div class="btns"><a href="<?php the_permalink(); ?>">Read More</a></div>
				</div>
					
				</div>
			</div>
		<?php endwhile; ?>
	</div>
</div>
