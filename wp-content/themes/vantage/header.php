<?php

/**

 * The Header for our theme.

 *

 * Displays all of the <head> section and everything up till <div id="main">

 *

 * @package vantage

 * @since vantage 1.0

 * @license GPL 2.0

 */

?><!DOCTYPE html>

<html <?php language_attributes(); ?>>

<head>
	<link rel="preload" fetchpriority="high" as="image" href="https://therightfitbc.org/wp-content/themes/vantage/images/main-bannerpic.webp" type="image/webp">
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta http-equiv="X-UA-Compatible" content="IE=10" />
	<link rel="profile" href="http://gmpg.org/xfn/11" />
	<link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>" />
	<?php wp_head(); ?>

	<!-- preload images -->

<!-- Global site tag (gtag.js) - Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=UA-222815864-1"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'UA-222815864-1');




</script>
</head>


<body <?php body_class(); ?>>
<?php if ( function_exists( 'wp_body_open' ) ) {
	wp_body_open();
} ?>

<?php do_action( 'vantage_before_page_wrapper' ) ?>
<div id="page-wrapper">
	<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'vantage' ); ?></a>
	<?php do_action( 'vantage_before_masthead' ); ?>
	<?php if ( ! siteorigin_page_setting( 'hide_masthead', false ) ) : ?>
		<?php get_template_part( 'parts/masthead', apply_filters( 'vantage_masthead_type', siteorigin_setting( 'layout_masthead' ) ) ); ?>
	<?php endif; ?>
	<?php do_action( 'vantage_after_masthead' ); ?>
	<?php vantage_render_slider(); ?>
	<?php do_action( 'vantage_before_main_container' ); ?>



	<?php if ( is_front_page() ) : ?>
	<?php elseif ( is_archive() ) : ?>
		<div class="inner-miantitle hidlistin" style=" background-image:url(http://newearthprogramming.com/rightfit/wp-content/uploads/2021/03/NewsBannerOption1.jpg);">
			<div class="full-container"><h1><?php printf( __( '%s', 'vantage' ), '<span>' . single_cat_title( '', false ) . '</span>' ); ?></h1></div>
		</div>
		<div class="inner-miantitle listinghd" style=" background-image:url(http://newearthprogramming.com/rightfit/wp-content/uploads/2021/03/WheelchairUserBanner.jpg); display:none;">
			<div class="full-container"><h1><span>Property Listings</span></h1></div>
		</div>
	<?php elseif ( is_single() ) : ?>
		<div class="inner-miantitle listyntype" <?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'innerhead-pic' );?> style=" background-image:url(<?php echo $image[0]; ?>);"<?php else: ?><?php endif; ?>>
				<div class="full-container"><h1>Property Listings</h1></div>
			</div>
		<div class="inner-miantitle postype" style="display:none; background-image:url(https://therightfitbc.org/wp-content/uploads/2021/10/IG_PauloBalcony1-1600x400.jpg);">
				<div class="full-container"><h1>Blog</h1></div>
			</div>
	<?php else: ?>

			<div class="inner-miantitle 111" <?php if (has_post_thumbnail( $post->ID ) ) : $image = wp_get_attachment_image_src( get_post_thumbnail_id(get_the_ID()), 'innerhead-pic' );?> style=" background-image:url(<?php echo $image[0]; ?>);"<?php else: ?><?php endif; ?>>
				<div class="full-container"><h1><?php the_title();?></h1></div>
			</div>

	<?php endif; ?>


	<div id="main" class="site-main">
		<div class="full-container">
			<?php do_action( 'vantage_main_top' ); ?>

