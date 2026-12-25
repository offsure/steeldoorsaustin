<?php
/**
 * Shared layout for service area and neighborhood pages.
 *
 * Order follows what someone searching "steel doors in {place}" needs:
 * confirmation we work there, a way to call or ask for a quote, what we
 * build, local detail, answers to the usual questions, then other areas.
 */

$post_obj   = get_post();
$is_nbh     = ( 'neighborhood' === $post_obj->post_type );
$parent     = $is_nbh ? sda_neighborhood_parent( $post_obj ) : null;
$place      = sda_area_display_name( $post_obj );
$short      = get_the_title();
$location   = sda_area_location_string( $post_obj );
$tagline    = get_field( $is_nbh ? 'nbh_tagline' : 'area_tagline' );
$zip_codes  = $is_nbh ? '' : get_field( 'area_zip_codes' );
$extras     = sda_area_page_extras( $post_obj );
$tel_href   = 'tel:' . SDA_PHONE_E164;
$archive    = get_post_type_archive_link( 'service_area' );

$hero_img = get_the_post_thumbnail_url( $post_obj, 'full' );
if ( ! $hero_img && $parent ) {
    $hero_img = get_the_post_thumbnail_url( $parent, 'full' );
}
?>

<!-- Hero -->
<section class="area-hero text-white"<?php if ( $hero_img ) : ?> style="background-image: url('<?php echo esc_url( $hero_img ); ?>');"<?php endif; ?>>
  <div class="container area-hero__inner">
    <nav aria-label="breadcrumb" class="product-hero__breadcrumb mb-3">
      <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
        <li class="breadcrumb-item"><a href="<?php echo esc_url( $archive ); ?>">Service Areas</a></li>
        <?php if ( $parent ) : ?>
          <li class="breadcrumb-item"><a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( $parent->post_title ); ?></a></li>
        <?php endif; ?>
        <li class="breadcrumb-item active" aria-current="page"><?php echo esc_html( $short ); ?></li>
      </ol>
    </nav>

    <h1 class="area-hero__title">Steel Doors &amp; Windows in <?php echo esc_html( $location ); ?></h1>
    <?php if ( $tagline ) : ?>
      <p class="area-hero__subtitle"><?php echo esc_html( $tagline ); ?></p>
    <?php endif; ?>

    <div class="area-hero__actions">
      <a href="#quote" class="btn btn-danger btn-lg">Get a Free Quote</a>
      <a href="<?php echo esc_attr( $tel_href ); ?>" class="btn btn-outline-light btn-lg">Call <?php echo esc_html( SDA_PHONE_DISPLAY ); ?></a>
    </div>
  </div>
</section>

<!-- Key facts -->
<section class="area-facts">
  <div class="container">
    <ul class="area-facts__list list-unstyled mb-0">
      <li><strong>Free quote</strong><span>after an on-site measure</span></li>
      <li><strong>Made to order</strong><span>built for your opening</span></li>
      <li><strong>Built for Texas heat</strong><span>thermally broken frames, low-E glass</span></li>
      <li><strong>Measured &amp; installed</strong><span>in <?php echo esc_html( $short ); ?>, start to finish</span></li>
    </ul>
  </div>
</section>

<!-- Content + quote form -->
<section class="area-main py-5">
  <div class="container">
    <div class="row g-5">

      <div class="col-lg-7">
        <div class="area-body"><?php the_content(); ?></div>

        <?php if ( $zip_codes ) : ?>
          <p class="area-zips"><strong><?php echo esc_html( $short ); ?> ZIP codes we cover:</strong> <?php echo esc_html( $zip_codes ); ?></p>
        <?php endif; ?>

        <?php if ( $parent ) : ?>
          <p class="area-zips">
            <?php echo esc_html( $short ); ?> is part of our <a href="<?php echo esc_url( get_permalink( $parent ) ); ?>"><?php echo esc_html( $parent->post_title ); ?> service area</a>.
          </p>
        <?php endif; ?>
      </div>

      <aside class="col-lg-5">
        <div class="area-quote" id="quote">
          <h2 class="area-quote__title">Get a quote in <?php echo esc_html( $short ); ?></h2>
          <p class="area-quote__lead">Tell us what you have in mind. We'll call to arrange a measure at your home.</p>
          <?php echo do_shortcode( '[contact-form-7 id="4b12459" title="Contact form 1"]' ); ?>
          <p class="area-quote__call mb-0">Prefer to talk? <a href="<?php echo esc_attr( $tel_href ); ?>"><?php echo esc_html( SDA_PHONE_DISPLAY ); ?></a></p>
        </div>
      </aside>

    </div>
  </div>
</section>

<!-- Products for this area -->
<?php
$products = get_posts( array(
    'post_type'      => 'product',
    'post_name__in'  => $extras['products'],
    'orderby'        => 'post_name__in',
    'posts_per_page' => 6,
) );
if ( $products ) : ?>
  <section class="area-products py-5 bg-body-tertiary">
    <div class="container">
      <div class="text-center mb-4">
        <p class="section-eyebrow mb-1">What We Build</p>
        <h2 class="h3 mb-0">Popular in <?php echo esc_html( $short ); ?></h2>
      </div>
      <div class="row g-3">
        <?php foreach ( $products as $product ) : ?>
          <div class="col-lg-4 col-6">
            <a href="<?php echo esc_url( get_permalink( $product ) ); ?>" class="area-product">
              <span class="area-product__media">
                <?php if ( has_post_thumbnail( $product ) ) : ?>
                  <?php echo get_the_post_thumbnail( $product, 'medium_large', array( 'loading' => 'lazy', 'alt' => get_the_title( $product ) . ' in ' . $location ) ); ?>
                <?php endif; ?>
              </span>
              <span class="area-product__name"><?php echo esc_html( get_the_title( $product ) ); ?> <span aria-hidden="true">→</span></span>
            </a>
          </div>
        <?php endforeach; ?>
      </div>
      <div class="text-center mt-4">
        <a href="<?php echo esc_url( get_post_type_archive_link( 'product' ) ); ?>" class="btn btn-outline-dark rounded-pill">See All Doors &amp; Windows</a>
      </div>
    </div>
  </section>
<?php endif; ?>

<!-- Neighborhoods -->
<?php
$nbh_city = $parent ? $parent : ( $is_nbh ? null : $post_obj );
if ( $nbh_city ) :
    $neighborhoods = new WP_Query( array(
        'post_type'      => 'neighborhood',
        'posts_per_page' => -1,
        'post__not_in'   => array( $post_obj->ID ),
        'orderby'        => 'title',
        'order'          => 'ASC',
        'no_found_rows'  => true,
        'meta_query'     => array(
            array(
                'key'   => 'parent_area',
                'value' => $nbh_city->ID,
            ),
        ),
    ) );

    if ( $neighborhoods->have_posts() ) : ?>
      <section class="area-neighborhoods py-5">
        <div class="container">
          <div class="text-center mb-4">
            <p class="section-eyebrow mb-1"><?php echo $is_nbh ? 'Also in ' . esc_html( $nbh_city->post_title ) : 'Neighborhoods We Serve'; ?></p>
            <h2 class="h3 mb-0"><?php echo $is_nbh ? 'Nearby Neighborhoods' : esc_html( $short ) . ' Neighborhoods'; ?></h2>
          </div>

          <?php if ( $is_nbh ) : ?>
            <div class="row g-3 justify-content-center">
              <?php while ( $neighborhoods->have_posts() ) : $neighborhoods->the_post(); ?>
                <div class="col-lg-2 col-md-4 col-6">
                  <a href="<?php the_permalink(); ?>" class="related-area-chip">
                    <span class="related-area-chip__name"><?php the_title(); ?></span>
                    <span class="related-area-chip__arrow">→</span>
                  </a>
                </div>
              <?php endwhile; ?>
            </div>
          <?php else : ?>
            <div class="row g-3">
              <?php while ( $neighborhoods->have_posts() ) : $neighborhoods->the_post();
                $nbh_tagline = get_field( 'nbh_tagline' ); ?>
                <div class="col-lg-4 col-md-6">
                  <a href="<?php the_permalink(); ?>" class="nbh-card text-decoration-none text-reset">
                    <div class="nbh-card__inner">
                      <div class="nbh-card__title-row">
                        <h3 class="nbh-card__title mb-0"><?php the_title(); ?></h3>
                        <span class="nbh-card__arrow">→</span>
                      </div>
                      <?php if ( $nbh_tagline ) : ?>
                        <p class="nbh-card__tagline mb-0"><?php echo esc_html( wp_trim_words( $nbh_tagline, 22 ) ); ?></p>
                      <?php endif; ?>
                    </div>
                  </a>
                </div>
              <?php endwhile; ?>
            </div>
          <?php endif; ?>
        </div>
      </section>
    <?php endif;
    wp_reset_postdata();
endif;
?>

<!-- FAQ -->
<?php if ( ! empty( $extras['faqs'] ) ) :
    $faq_schema = array(
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array(),
    );
    ?>
  <section class="area-faq py-5 bg-body-tertiary" id="faq">
    <div class="container">
      <div class="text-center mb-4">
        <p class="section-eyebrow mb-1">Questions</p>
        <h2 class="h3 mb-0">Steel Doors in <?php echo esc_html( $short ); ?>: FAQ</h2>
      </div>
      <div class="accordion accordion-flush area-faq__list" id="areaFaq">
        <?php foreach ( $extras['faqs'] as $i => $faq ) :
            $faq_schema['mainEntity'][] = array(
                '@type'          => 'Question',
                'name'           => $faq['q'],
                'acceptedAnswer' => array( '@type' => 'Answer', 'text' => $faq['a'] ),
            );
            ?>
          <div class="accordion-item">
            <h3 class="accordion-header" id="area-q<?php echo (int) $i; ?>">
              <button class="accordion-button<?php echo $i ? ' collapsed' : ''; ?>" type="button" data-bs-toggle="collapse" data-bs-target="#area-a<?php echo (int) $i; ?>" aria-expanded="<?php echo $i ? 'false' : 'true'; ?>" aria-controls="area-a<?php echo (int) $i; ?>">
                <?php echo esc_html( $faq['q'] ); ?>
              </button>
            </h3>
            <div id="area-a<?php echo (int) $i; ?>" class="accordion-collapse collapse<?php echo $i ? '' : ' show'; ?>" aria-labelledby="area-q<?php echo (int) $i; ?>" data-bs-parent="#areaFaq">
              <div class="accordion-body"><?php echo esc_html( $faq['a'] ); ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>
  <script type="application/ld+json"><?php echo wp_json_encode( $faq_schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
<?php endif; ?>

<!-- Closing call to action -->
<section class="area-cta text-white text-center">
  <div class="container">
    <h2 class="h3 mb-2">Ready to price a steel door in <?php echo esc_html( $short ); ?>?</h2>
    <p class="mb-4">We'll measure your opening and send a written quote. No charge, no obligation.</p>
    <div class="area-hero__actions justify-content-center">
      <a href="#quote" class="btn btn-danger btn-lg">Get a Free Quote</a>
      <a href="<?php echo esc_attr( $tel_href ); ?>" class="btn btn-outline-light btn-lg">Call <?php echo esc_html( SDA_PHONE_DISPLAY ); ?></a>
    </div>
  </div>
</section>

<!-- Other service areas -->
<?php
$other_areas = $is_nbh ? null : sda_nearby_areas_query( $post_obj->ID );
if ( $other_areas && $other_areas->have_posts() ) : ?>
  <section class="related-areas py-5">
    <div class="container">
      <div class="text-center mb-4">
        <p class="section-eyebrow mb-1">Also Serving</p>
        <h2 class="h3 mb-0">Communities Near <?php echo esc_html( $short ); ?></h2>
      </div>
      <div class="row g-3 justify-content-center">
        <?php while ( $other_areas->have_posts() ) : $other_areas->the_post(); ?>
          <div class="col-lg-2 col-md-4 col-6">
            <a href="<?php the_permalink(); ?>" class="related-area-chip">
              <span class="related-area-chip__name"><?php the_title(); ?></span>
              <span class="related-area-chip__arrow">→</span>
            </a>
          </div>
        <?php endwhile; ?>
      </div>
      <div class="text-center mt-4">
        <a href="<?php echo esc_url( $archive ); ?>" class="btn btn-outline-dark rounded-pill">View All Service Areas</a>
      </div>
    </div>
  </section>
<?php endif;
wp_reset_postdata();
?>

<!-- Mobile action bar -->
<div class="area-mobile-bar d-lg-none">
  <a href="<?php echo esc_attr( $tel_href ); ?>" class="area-mobile-bar__call">Call Now</a>
  <a href="#quote" class="area-mobile-bar__quote">Free Quote</a>
</div>
