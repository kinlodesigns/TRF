<?php
/**
 * Loop Name: Main Listing Loop
 */
?>
  <?php wp_enqueue_style( 'kin', get_template_directory_uri() . '/0_kin.css', array(), rand(111,9999) ,'all'); ?>
<div class="main-loop-lists">

	<?php $vars = vantage_get_query_variables(); ?>

	<div class="loop-list">
		<?php
		query_posts( array(
			'posts_per_page' => -1,
			'post_type'      => 'listings',
			'post_status'    => array( 'publish' ),
			'meta_query' => array(
				array(
				  'key'     => 'active',    // your ACF field name
				  'value'   => '1',         // ACF stores true as "1"
				  'compare' => '=',
				),
			  ),
		) );
		?>
		<?php while( have_posts() ) : the_post(); ?>
			<div class="listing-entry">

				<div class="box">
					<div class="post-img">
						<?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'listing-thumbnail' );?>
						<a href="<?php the_permalink(); ?>"><img src="<?php echo $image[0]; ?>" class="image" alt="<?php the_title();?>" /></a>
						<?php endif; ?>
					</div>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h3>
				</div>
			</div>
		<?php endwhile; ?>


		<?php
		query_posts( array(
		  'posts_per_page' => -1,
		  'post_type'      => 'listings',
		  'meta_query'     => array(
			'relation' => 'OR',
			// active = 0
			array(
			  'key'     => 'active',
			  'value'   => '0',
			  'compare' => '=',
			),
			// active is NULL / doesn't exist
			array(
			  'key'     => 'active',
			  'compare' => 'NOT EXISTS',
			),
		  ),
		) );
		?>
		<?php while( have_posts() ) : the_post(); ?>
			<div class="listing-entry filled">

				<div class="box">
					<div class="post-img">
						<div class="filled-bug"><div>Filled</div></div>
						<?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'listing-thumbnail' );?>
						<a href="<?php the_permalink(); ?>"><img src="<?php echo $image[0]; ?>" class="image" alt="<?php the_title();?>" /></a>
						<?php endif; ?>
					</div>
					<h3><a href="<?php the_permalink(); ?>"><?php the_title();?></a></h3>
				</div>
			</div>
		<?php endwhile; ?>


	</div>
</div>
