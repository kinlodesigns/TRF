<?php
/**
 * Template part for displaying single posts.
 *
 * @package vantage
 * @since vantage 1.0
 * @license GPL 2.0
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'post' ); ?>>

	<div class="entry-main">

		<div class="left-section">
			<div class="heads">
				<div class="left"><h2><?php if (get_field('active')=='0' || get_field('active')== false) { echo '<strong>FILLED: </strong>'; } ?><?php the_title();?>	</h2></div>
				<div class="right">

					<span>Rent:</span>
					<strong>$<?php the_field('rent'); ?>/</strong>month

				</div>
			</div>

			<?php if( get_field('gallery_code') ): ?>
				<div class="gallery-arear"><?php the_field('gallery_code'); ?></div>
			<?php endif; ?>

			<div class="property-infos">
				<?php if( get_field('property_description') ): ?>
				<h3>PROPERTY LISTINGS</h3>
				<div class="texta"><?php the_field('property_description'); ?></div>
				<?php endif; ?>

				<h3>General description</h3>
				<div class="textb"><?php the_content(); ?></div>

			</div>

			<?php if( get_field('property_video') ): ?>
			<div class="property-video"><div class="embed-container"><?php the_field('property_video'); ?></div></div>
			<?php endif; ?>

		</div>

	</div>

</article><!-- #post-<?php the_ID(); ?> -->
