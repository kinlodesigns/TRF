<?php
/**
 * Template Name: Release  */


get_header(); ?>

<?php wp_enqueue_style( 'people', get_template_directory_uri() . '/0_release.css', array(), rand(111,9999) ,'all'); ?>
<div class="full-container">
    <div id="release_form">
        <h1>Online Photo/Video Release </h1>
    <?php echo do_shortcode('[gravityform id="1" title="false" description="false" ajax="true"]'); ?>
    </div>
</div>


<?php get_footer(); ?>
