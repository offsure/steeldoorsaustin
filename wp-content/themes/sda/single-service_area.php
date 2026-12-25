<?php
/**
 * Single template for Service Areas. Layout lives in template-parts/area-page.php.
 */
get_header();

while ( have_posts() ) :
    the_post();
    get_template_part( 'template-parts/area-page' );
endwhile;

get_footer();
