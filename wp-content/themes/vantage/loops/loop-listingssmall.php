<?php
/**
 * Loop Name: Rental Listings Small New
 */
?>

<div class="listings-small-wrapper">
  <?php $vars = vantage_get_query_variables(); ?>
  <div class="small-carousel">
    <?php while( have_posts() ) : the_post(); ?>
    <div class="listing-entry">
      <div class="pic">
        <?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'listings-small' );?>
        <a href="<?php the_permalink(); ?>"><img src="<?php echo $image[0]; ?>" class="image" alt="<?php the_title();?>" /></a>
        <?php endif; ?>
      </div>
      <div class="infos">
        <h4><a href="<?php the_permalink(); ?>">
          <?php the_title();?>
          </a></h4>
        <div class="txt">
          <?php content('13'); ?>
        </div>
        <div class="btns"><a href="<?php the_permalink(); ?>">Read More</a></div>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
</div>
