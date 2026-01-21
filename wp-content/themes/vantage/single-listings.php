<?php
/**
 * The Template for displaying all single posts.
 *
 * @package vantage
 * @since vantage 1.0
 * @license GPL 2.0
 */

get_header(); ?>

<div id="primary" class="content-area">
  <div class="fbc fbc-page">
    <!-- Breadcrumb wrapper -->
    <div class="fbc-wrap">
      <!-- Ordered list-->
      <ol class="fbc-items" itemscope="" itemtype="https://schema.org/BreadcrumbList">
        <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"> <span itemprop="name">
          <!-- Home Link -->
          <a itemprop="item" href="http://newearthprogramming.com/rightfit"> <i class="fa fa-home" aria-hidden="true"></i> Home </a> </span>
          <meta itemprop="position" content="1">
          <!-- Meta Position-->
        </li>
        /
        <li itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"><a itemprop="item" page-parent="147" href="http://newearthprogramming.com/rightfit/wheelchair-users/" title="Wheelchair Users"><span itemprop="name">Wheelchair Users</span></a>
          <meta itemprop="position" content="2">
        </li>
        /
        <li class="active post-page" itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem"><a itemprop="item" href="http://newearthprogramming.com/rightfit/listings/" title="Property Listings"><span itemprop="name" title="Property Listings">Property Listings</span></a>
          <meta itemprop="position" content="3">
        </li>
      </ol>
      <div class="clearfix"></div>
    </div>
  </div>


  <div id="content" class="site-content" role="main">
    <?php if(get_field('general_description')) { ?>

      <?php wp_enqueue_style( 'kin', get_template_directory_uri() . '/0_kin.css', array(), rand(111,9999) ,'all'); ?>
      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />


      <div class="row id">
       <h3> Property Listing ID: <?php if(get_field('override_id')) { ?><?php the_field('override_id')?><?php } else { ?><?php echo the_id(); ?><?php } ?></h3>
      </div>

      <div class="row title">
        <h2><?php if (get_field('active')=='0' || get_field('active')== false) { echo '<strong>FILLED: </strong>'; } ?><?php the_title(); ?></h2>
      </div>

      <div class="row photos">



        <div style="--swiper-navigation-color: #fff; --swiper-pagination-color: #fff" class="swiper mySwiper2">
          <div class="swiper-wrapper">
            <?php
            $images = get_field('photo_gallery');
            if( $images ): ?>
                    <?php foreach( $images as $image ): ?>
                        <div class="swiper-slide">
                            <div class="image" style="background:center center / contain url(<?php echo esc_url($image['full_image_url']); ?>) no-repeat"></div>
                        </div>
                    <?php endforeach; ?>

            <?php endif; ?>

          </div>
          <div class="swiper-button-next"></div>
          <div class="swiper-button-prev"></div>
        </div>
        <div thumbsSlider="" class="swiper mySwiper">
          <div class="swiper-wrapper">
            <?php
            $images = get_field('photo_gallery');
            if( $images ): ?>
                    <?php foreach( $images as $image ): ?>
                        <div class="swiper-slide">
                            <div class="image" style="background:center center / contain url(<?php echo esc_url($image['thumbnail_image_url']); ?>) no-repeat"></div>
                        </div>
                    <?php endforeach; ?>

            <?php endif; ?>

          </div>
        </div>

        <!-- Swiper JS -->
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

        <!-- Initialize Swiper -->
        <script>
          var swiper = new Swiper(".mySwiper", {
            loop: true,
            spaceBetween: 10,
            slidesPerView: 5,
            freeMode: true,
            watchSlidesProgress: true,

          });
          var swiper2 = new Swiper(".mySwiper2", {
            loop: true,
            spaceBetween: 10,
            navigation: {
              nextEl: ".swiper-button-next",
              prevEl: ".swiper-button-prev",
            },
            thumbs: {
              swiper: swiper,
            },
            autoplay: {
              delay: 1500,
              disableOnInteraction: false,
            },
            speed:1000
          });
        </script>
      </div>

      <?php if(get_field('general_description')) { ?>
      <div class="row">
        <h2>General Description</h2>
        <p><?php the_field('general_description')?></p>
      </div>
      <?php } ?>

      <?php if(get_field('eligibility')) { ?>
      <div class="row">
        <h2>Eligibility</h2>
        <p><?php the_field('eligibility')?></p>
      </div>
      <?php } ?>

      <?php if(get_field('rent_new')) { ?>
      <div class="row">
        <h2>Rent</h2>
        <p><?php the_field('rent_new')?></p>
      </div>
      <?php } ?>

      <?php if(get_field('neighbourhood_amenities')) { ?>
      <div class="row">
        <h2>Neighbourhood Amenities</h2>
        <p><?php the_field('neighbourhood_amenities')?></p>
      </div>
      <?php } ?>

      <?php if(get_field('suite_details')) { ?>
      <div class="row">
        <h2>Suite Details</h2>
        <p><?php the_field('suite_details')?></p>
      </div>
      <?php } ?>

      <?php if(get_field('how_to_apply')) { ?>
      <div class="row">
        <h2>How To Apply</h2>
        <p><?php the_field('how_to_apply')?></p>
      </div>
      <?php } ?>



      <?php
      if( have_rows('custom_fields') ):
        while ( have_rows('custom_fields') ) : the_row(); ?>
        <div class="row">
          <h2><?php the_sub_field('title'); ?></h2>
          <p><?php the_sub_field('writeup')?></p>
        </div>


        <?php endwhile;
      else :
      endif;
      ?>









    <?php } else { ?>
      <?php while ( have_posts() ) : the_post(); ?>
      <?php
        if ( has_post_format( array( 'gallery', 'video', 'image' ) ) ) {
          get_template_part( 'content', get_post_format() );
        } else {
          get_template_part( 'content', 'listings' );
        }
      ?>
      <?php endwhile; // end of the loop. ?>

      <?php } ?>
  </div>
  <!-- #content .site-content -->
</div>
<!-- #primary .content-area -->



<div id="propertyright" class="widget-area" role="complementary">
  <?php do_action( 'before_sidebar' ); ?>
  <?php dynamic_sidebar( 'property-listings' ); ?>
  <?php do_action( 'after_sidebar' ); ?>
</div>
<!-- #secondary .widget-area -->
<?php get_footer(); ?>
