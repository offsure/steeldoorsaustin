<?php
/**
 * Local SEO for service areas and neighborhoods:
 * priority-area config, titles/descriptions, structured data,
 * internal links, alias redirects, and the Circle C page.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SDA_PHONE_DISPLAY', '(512) 773-4192' );
define( 'SDA_PHONE_E164', '+15127734192' );

require_once __DIR__ . '/area-content.php';

/**
 * Priority markets, in display order. Keyed by post slug.
 *  - label:  anchor text used in sitewide links (the name people search for)
 *  - alias:  alternate name shown next to the post title in H1 / <title>
 *  - nearby: slugs of adjacent service areas, closest first
 */
function sda_priority_areas() {
    return array(
        'austin' => array(
            'label'  => 'Austin',
            'nearby' => array( 'west-lake-hills', 'bee-cave', 'lakeway', 'dripping-springs', 'rollingwood', 'cedar-park' ),
        ),
        'lakeway' => array(
            'label'  => 'Lakeway',
            'nearby' => array( 'bee-cave', 'west-lake-hills', 'austin', 'dripping-springs', 'cedar-park', 'leander' ),
        ),
        'dripping-springs' => array(
            'label'  => 'Dripping Springs',
            'nearby' => array( 'bee-cave', 'austin', 'lakeway', 'west-lake-hills', 'kyle', 'buda' ),
        ),
        'bee-cave' => array(
            'label'  => 'Bee Cave',
            'nearby' => array( 'lakeway', 'west-lake-hills', 'dripping-springs', 'austin', 'rollingwood' ),
        ),
        'west-lake-hills' => array(
            'label'  => 'Westlake',
            'alias'  => 'Westlake',
            'nearby' => array( 'rollingwood', 'austin', 'bee-cave', 'lakeway', 'dripping-springs' ),
        ),
        'circle-c' => array(
            'label' => 'Circle C',
        ),
    );
}

/**
 * Old or commonly typed paths → the slug of the page that should answer them.
 */
function sda_area_aliases() {
    return array(
        'service-areas/westlake'       => 'west-lake-hills',
        'service-areas/westlake-hills' => 'west-lake-hills',
        'service-areas/circle-c'       => 'circle-c',
        'service-areas/circle-c-ranch' => 'circle-c',
        'neighborhoods/circle-c-ranch' => 'circle-c',
    );
}

/**
 * Posts for the priority areas, in config order.
 */
function sda_get_priority_area_posts() {
    static $posts = null;
    if ( null !== $posts ) {
        return $posts;
    }

    $slugs = array_keys( sda_priority_areas() );
    $posts = get_posts( array(
        'post_type'        => array( 'service_area', 'neighborhood' ),
        'post_name__in'    => $slugs,
        'orderby'          => 'post_name__in',
        'posts_per_page'   => count( $slugs ),
        'suppress_filters' => false,
    ) );

    return $posts;
}

/**
 * Place name for headings: "West Lake Hills (Westlake)".
 */
function sda_area_display_name( $post = null ) {
    $post = get_post( $post );
    if ( ! $post ) {
        return '';
    }
    $areas = sda_priority_areas();
    $name  = $post->post_title;
    if ( ! empty( $areas[ $post->post_name ]['alias'] ) ) {
        $name .= ' (' . $areas[ $post->post_name ]['alias'] . ')';
    }
    return $name;
}

/**
 * Parent city of a neighborhood, or null.
 */
function sda_neighborhood_parent( $post ) {
    if ( ! function_exists( 'get_field' ) ) {
        return null;
    }
    $parent_id = get_field( 'parent_area', $post->ID );
    if ( is_array( $parent_id ) ) {
        $parent_id = reset( $parent_id );
    }
    if ( is_object( $parent_id ) ) {
        $parent_id = $parent_id->ID;
    }
    $parent = $parent_id ? get_post( (int) $parent_id ) : null;
    return ( $parent && 'service_area' === $parent->post_type ) ? $parent : null;
}

/**
 * "Lakeway, TX" / "Circle C, Austin, TX"
 */
function sda_area_location_string( $post ) {
    $place = sda_area_display_name( $post );
    if ( 'neighborhood' === $post->post_type ) {
        $parent = sda_neighborhood_parent( $post );
        if ( $parent ) {
            $place .= ', ' . $parent->post_title;
        }
    }
    return $place . ', TX';
}

/* -------------------------------------------------------------------------
 * <title> and meta description (Yoast). A value typed into the Yoast box on
 * the post always wins.
 * ---------------------------------------------------------------------- */

function sda_is_area_singular() {
    return is_singular( array( 'service_area', 'neighborhood' ) );
}

function sda_area_seo_title( $title ) {
    if ( ! sda_is_area_singular() ) {
        return $title;
    }
    $post = get_queried_object();
    if ( get_post_meta( $post->ID, '_yoast_wpseo_title', true ) ) {
        return $title;
    }
    return 'Steel Doors & Windows in ' . sda_area_location_string( $post ) . ' | ' . get_bloginfo( 'name' );
}
add_filter( 'wpseo_title', 'sda_area_seo_title' );
add_filter( 'wpseo_opengraph_title', 'sda_area_seo_title' );

function sda_area_seo_description( $desc ) {
    if ( ! sda_is_area_singular() ) {
        return $desc;
    }
    $post = get_queried_object();
    if ( get_post_meta( $post->ID, '_yoast_wpseo_metadesc', true ) ) {
        return $desc;
    }
    return sprintf(
        'Custom steel doors and windows in %1$s — measured, fabricated and installed by %2$s. Call %3$s for a free quote.',
        sda_area_location_string( $post ),
        get_bloginfo( 'name' ),
        SDA_PHONE_DISPLAY
    );
}
add_filter( 'wpseo_metadesc', 'sda_area_seo_description' );
add_filter( 'wpseo_opengraph_desc', 'sda_area_seo_description' );

/**
 * Without Yoast, still give area pages a specific <title>.
 */
function sda_area_document_title( $parts ) {
    if ( defined( 'WPSEO_VERSION' ) || ! sda_is_area_singular() ) {
        return $parts;
    }
    $parts['title'] = 'Steel Doors & Windows in ' . sda_area_location_string( get_queried_object() );
    return $parts;
}
add_filter( 'document_title_parts', 'sda_area_document_title' );

/* -------------------------------------------------------------------------
 * Structured data: one Service per area page, tied to the place it covers.
 * ---------------------------------------------------------------------- */

function sda_area_schema() {
    if ( ! sda_is_area_singular() ) {
        return;
    }
    $post = get_queried_object();

    if ( 'neighborhood' === $post->post_type ) {
        $area   = array( '@type' => 'Place', 'name' => $post->post_title );
        $parent = sda_neighborhood_parent( $post );
        if ( $parent ) {
            $area['containedInPlace'] = array(
                '@type' => 'City',
                'name'  => $parent->post_title . ', TX',
            );
        }
    } else {
        $area = array(
            '@type'            => 'City',
            'name'             => $post->post_title . ', TX',
            'containedInPlace' => array( '@type' => 'State', 'name' => 'Texas' ),
        );
        $areas = sda_priority_areas();
        if ( ! empty( $areas[ $post->post_name ]['alias'] ) ) {
            $area['alternateName'] = $areas[ $post->post_name ]['alias'];
        }
    }

    $schema = array(
        '@context'    => 'https://schema.org',
        '@type'       => 'Service',
        'name'        => 'Steel Doors & Windows in ' . sda_area_location_string( $post ),
        'serviceType' => 'Custom steel door and window fabrication and installation',
        'url'         => get_permalink( $post ),
        'areaServed'  => $area,
        'provider'    => array(
            '@type'     => 'Organization',
            'name'      => get_bloginfo( 'name' ),
            'url'       => home_url( '/' ),
            'telephone' => SDA_PHONE_E164,
        ),
    );

    echo "\n" . '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n";
}
add_action( 'wp_head', 'sda_area_schema', 30 );

/* -------------------------------------------------------------------------
 * Internal links
 * ---------------------------------------------------------------------- */

/**
 * Sitewide footer row linking the priority areas with the names people search.
 */
function sda_footer_area_links() {
    $posts = sda_get_priority_area_posts();
    if ( empty( $posts ) ) {
        return;
    }
    $areas = sda_priority_areas();
    $links = array();
    foreach ( $posts as $post ) {
        $links[] = sprintf(
            '<a href="%s">%s</a>',
            esc_url( get_permalink( $post ) ),
            esc_html( $areas[ $post->post_name ]['label'] )
        );
    }
    $links[] = sprintf(
        '<a href="%s">All service areas</a>',
        esc_url( get_post_type_archive_link( 'service_area' ) )
    );

    echo '<nav class="footer-areas" aria-label="Service areas">'
        . '<span class="footer-areas__label">Steel doors &amp; windows in</span> '
        . implode( ' <span aria-hidden="true">·</span> ', $links )
        . '</nav>';
}

/**
 * "Nearby Communities" for a service area: real neighbours first, then the
 * other priority areas, then the rest alphabetically. Same on every load.
 */
function sda_nearby_areas_query( $post_id, $limit = 6 ) {
    $post  = get_post( $post_id );
    $areas = sda_priority_areas();

    $slugs = isset( $areas[ $post->post_name ]['nearby'] ) ? $areas[ $post->post_name ]['nearby'] : array();
    $slugs = array_merge( $slugs, array_keys( $areas ) );
    $slugs = array_values( array_diff( array_unique( $slugs ), array( $post->post_name ) ) );

    $ids = get_posts( array(
        'post_type'      => 'service_area',
        'post_name__in'  => $slugs,
        'orderby'        => 'post_name__in',
        'posts_per_page' => $limit,
        'fields'         => 'ids',
    ) );

    if ( count( $ids ) < $limit ) {
        $ids = array_merge( $ids, get_posts( array(
            'post_type'      => 'service_area',
            'post__not_in'   => array_merge( $ids, array( $post->ID ) ),
            'orderby'        => 'title',
            'order'          => 'ASC',
            'posts_per_page' => $limit - count( $ids ),
            'fields'         => 'ids',
        ) ) );
    }

    return new WP_Query( array(
        'post_type'      => 'service_area',
        'post__in'       => $ids ? $ids : array( 0 ),
        'orderby'        => 'post__in',
        'posts_per_page' => $limit,
        'no_found_rows'  => true,
    ) );
}

/* -------------------------------------------------------------------------
 * Alias redirects. Runs before the theme's catch-all 404 → home redirect.
 * ---------------------------------------------------------------------- */

function sda_redirect_area_aliases() {
    if ( ! is_404() ) {
        return;
    }
    $home_path = (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH );
    $path      = (string) strtok( $_SERVER['REQUEST_URI'] ?? '', '?' );
    if ( '' !== $home_path && 0 === strpos( $path, $home_path ) ) {
        $path = substr( $path, strlen( $home_path ) );
    }
    $path = strtolower( trim( $path, '/' ) );

    $aliases = sda_area_aliases();
    if ( ! isset( $aliases[ $path ] ) ) {
        return;
    }

    $targets = get_posts( array(
        'post_type'      => array( 'service_area', 'neighborhood' ),
        'name'           => $aliases[ $path ],
        'posts_per_page' => 1,
    ) );
    if ( $targets ) {
        wp_safe_redirect( get_permalink( $targets[0] ), 301 );
        exit;
    }
}
add_action( 'template_redirect', 'sda_redirect_area_aliases', 1 );

/* -------------------------------------------------------------------------
 * Circle C: neighborhood page under Austin. Created once.
 * ---------------------------------------------------------------------- */

function sda_seed_circle_c() {
    if ( get_option( 'sda_circle_c_seeded' ) === '1' ) {
        return;
    }
    if ( ! function_exists( 'update_field' ) ) {
        return;
    }

    $austin = get_posts( array(
        'post_type'      => 'service_area',
        'name'           => 'austin',
        'posts_per_page' => 1,
    ) );
    if ( empty( $austin ) ) {
        return; // Austin not created yet; try again on the next admin load.
    }
    $austin = $austin[0];

    $existing = get_posts( array(
        'post_type'      => 'neighborhood',
        'name'           => 'circle-c',
        'post_status'    => 'any',
        'posts_per_page' => 1,
        'fields'         => 'ids',
    ) );

    if ( empty( $existing ) ) {
        $copy    = sda_area_content()['circle-c'];
        $post_id = wp_insert_post( array(
            'post_title'   => 'Circle C',
            'post_name'    => 'circle-c',
            'post_type'    => 'neighborhood',
            'post_status'  => 'publish',
            'post_content' => $copy['body'],
        ) );

        if ( $post_id && ! is_wp_error( $post_id ) ) {
            update_field( 'parent_area', $austin->ID, $post_id );
            update_field( 'nbh_tagline', $copy['tagline'], $post_id );
        }
    }

    // Make sure Austin's ZIP list covers Circle C.
    $zips = (string) get_field( 'area_zip_codes', $austin->ID );
    $list = array_filter( array_map( 'trim', explode( ',', $zips ) ) );
    $new  = array_diff( array( '78739', '78749' ), $list );
    if ( $new ) {
        update_field( 'area_zip_codes', implode( ', ', array_merge( $list, $new ) ), $austin->ID );
    }

    update_option( 'sda_circle_c_seeded', '1' );
}
add_action( 'admin_init', 'sda_seed_circle_c', 27 );
