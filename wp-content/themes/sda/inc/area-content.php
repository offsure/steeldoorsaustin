<?php
/**
 * Page copy for the priority areas: tagline, body, featured products, FAQs.
 * Keyed by post slug. Body and tagline are written to the post once by
 * sda_apply_area_content(); products and FAQs are read by the template.
 */

if ( ! defined( 'ABSPATH' ) ) { exit; }

define( 'SDA_AREA_CONTENT_VERSION', '2' );

/**
 * Products shown on area pages that don't list their own.
 */
function sda_default_area_products() {
    return array(
        'steel-pivot-doors',
        'steel-double-doors',
        'wrought-iron-entry-doors',
        'steel-french-doors',
        'steel-sliding-doors',
        'steel-casement-windows',
    );
}

/**
 * FAQs shown on area pages that don't list their own. %s is the place name.
 */
function sda_default_area_faqs( $place ) {
    return array(
        array(
            'q' => sprintf( 'Do you install steel doors in %s?', $place ),
            'a' => sprintf( 'Yes. We measure, build and install in %s. Every quote starts with a visit to measure the opening, and there is no charge for the quote.', $place ),
        ),
        array(
            'q' => 'How long does a custom steel door take?',
            'a' => 'Most projects take 8 to 12 weeks from approved shop drawings to installation. Oversized doors, custom glass and special finishes can add a few weeks.',
        ),
        array(
            'q' => 'How much does a steel door cost?',
            'a' => 'It depends on size, glass and hardware. A single entry door costs less than a pivot door or a multi-panel patio system. We give you a written price after measuring, so the number you see is the number for your opening.',
        ),
    );
}

function sda_area_content() {
    $p = function ( $slug ) {
        return esc_url( home_url( '/products/' . $slug . '/' ) );
    };
    $phone = SDA_PHONE_DISPLAY;

    $areas = array();

    /* ------------------------------ Austin ------------------------------ */
    $areas['austin'] = array(
        'tagline'  => 'Custom steel doors and windows for Austin homes, from 1930s bungalows in Hyde Park to new builds in Bouldin and East Austin.',
        'products' => array( 'steel-single-doors', 'steel-pivot-doors', 'steel-french-doors', 'steel-interior-doors', 'steel-casement-windows', 'steel-sliding-doors' ),
        'body'     => <<<HTML
<p>Austin houses don't share a style, so we don't sell from a catalog. A 1935 bungalow in Hyde Park needs a slim entry door that looks like it has always been there. A new build off South Lamar wants a ten-foot pivot and a wall of glass facing the yard. Both are made to order in steel and measured from your actual opening.</p>
<h2>What Austin homeowners ask us for</h2>
<ul>
  <li><strong>Front doors:</strong> <a href="{$p('steel-single-doors')}">single</a> and <a href="{$p('steel-double-doors')}">double steel entry doors</a>, <a href="{$p('steel-pivot-doors')}">pivot doors</a>, and <a href="{$p('wrought-iron-entry-doors')}">wrought iron entries</a> for more traditional homes.</li>
  <li><strong>Back of the house:</strong> <a href="{$p('steel-french-doors')}">French</a>, <a href="{$p('steel-sliding-doors')}">sliding</a> and <a href="{$p('steel-bifold-doors')}">bifold doors</a> that open the living room to the yard.</li>
  <li><strong>Inside:</strong> <a href="{$p('steel-interior-doors')}">steel and glass doors</a> for home offices, pantries and wine rooms.</li>
  <li><strong>Windows:</strong> fixed and <a href="{$p('steel-casement-windows')}">casement steel windows</a>, including replacements for the original steel casements in mid-century houses.</li>
</ul>
<h2>Older homes and historic districts</h2>
<p>If your house is a City of Austin landmark or sits in a local historic district, changes you can see from the street usually need approval from the Historic Preservation Office before work starts. We draw the new door to the proportions of the original, including stile widths, glass pattern and sidelights, and give you the elevations and specifications the application asks for.</p>
<h2>Built for Austin heat</h2>
<p>A west-facing front door here takes four or five hours of direct sun on a summer afternoon. Our exterior frames are thermally broken, so the inside face doesn't turn into a radiator, and the standard glass is dual-pane, argon-filled low-E. On west and south walls we suggest a <a href="{$p('glass-options')}">solar low-E coating</a>, which takes a noticeable amount of heat out of the entry.</p>
<h2>How a project runs</h2>
<ol>
  <li>Call {$phone} or send the form. We'll talk through the opening, the style you have in mind and a rough budget.</li>
  <li>We measure on site and send a written quote.</li>
  <li>You approve shop drawings before any steel is cut.</li>
  <li>Fabrication takes 8 to 12 weeks for most projects, depending on size and finish.</li>
  <li>We install. Most single doors are in and working the same day.</li>
</ol>
<p>We work directly with homeowners, and with builders and architects on remodels and new construction.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'How much does a custom steel door cost in Austin?',
                'a' => 'It depends on size, glass and hardware. A single entry door costs less than a pivot door or a multi-panel patio system. We quote after measuring, so the price you get is for your opening and not a guess.',
            ),
            array(
                'q' => 'Do I need a permit to replace a front door in Austin?',
                'a' => 'Swapping a door for a new one in the same opening generally doesn\'t need a City of Austin building permit. Widening an opening or cutting a new one is structural work and does. Landmarks and homes in historic districts need approval for exterior changes either way. We\'ll tell you at the measure which applies to your house.',
            ),
            array(
                'q' => 'How long does it take from order to install?',
                'a' => 'Usually 8 to 12 weeks from approved shop drawings. Oversized doors, custom glass and special finishes can add a few weeks.',
            ),
            array(
                'q' => 'Do steel doors rust in Austin\'s humidity?',
                'a' => 'Not if they are finished properly. Ours get a zinc-rich primer and a powder-coat finish. Upkeep is a wipe-down and an occasional check of the hinges and hardware.',
            ),
        ),
    );

    /* ------------------------------ Lakeway ----------------------------- */
    $areas['lakeway'] = array(
        'tagline'  => 'Steel doors and windows for Lakeway homes, built for Lake Travis views, afternoon sun and hilltop wind.',
        'products' => array( 'steel-panoramic-doors', 'steel-sliding-doors', 'steel-pivot-doors', 'steel-double-doors', 'steel-curtain-windows', 'steel-french-doors' ),
        'body'     => <<<HTML
<p>Most Lakeway projects start with the view. The house looks at Lake Travis or out across the hills, and the wall facing it has a builder's patio door with heavy frames. Steel is strong enough that frames stay slim even on tall, wide panels, so more of that wall becomes glass.</p>
<h2>What we build in Lakeway</h2>
<ul>
  <li><a href="{$p('steel-panoramic-doors')}">Panoramic</a> and <a href="{$p('steel-sliding-doors')}">sliding door systems</a> that open a great room to the deck.</li>
  <li><a href="{$p('steel-pivot-doors')}">Pivot</a> and <a href="{$p('steel-double-doors')}">double entry doors</a> sized for tall Hill Country entries.</li>
  <li><a href="{$p('steel-curtain-windows')}">Steel window walls</a> and <a href="{$p('steel-fixed-windows')}">fixed windows</a> for two-story living rooms and stairwells.</li>
  <li><a href="{$p('steel-french-doors')}">French doors</a> to patios, pools and outdoor kitchens.</li>
</ul>
<h2>Old Lakeway and the newer communities</h2>
<p>Lakeway has two kinds of houses. The original sections around the golf courses and the marina were built from the 1960s into the 1980s, and those homes are being opened up: back walls replaced with glass, dated entries rebuilt, small windows made large. Then there are Rough Hollow, Serene Hills, Flintrock Falls and Lakeway Highlands, where the houses are newer and the usual request is to replace a builder's front door or patio slider with something that suits the home.</p>
<h2>Sun, wind and the lake</h2>
<p>Homes on the ridges get more wind than most of the Austin area, and west-facing glass takes the full afternoon sun. Our operable doors use <a href="{$p('door-locksets')}">multi-point locks</a> that pull the panel tight against a continuous gasket at several points, which is what keeps wind-driven rain out. Glass is dual-pane low-E as standard, with a solar low-E option for west elevations.</p>
<h2>HOA and city approval</h2>
<p>Most Lakeway neighborhoods have an architectural committee, and the City of Lakeway has its own permit rules for exterior work. Requirements vary from street to street, so check both before you order. We provide the elevation drawings, finish samples and glass specifications reviewers ask for.</p>
<h2>Getting started</h2>
<p>Call {$phone} or send the form on this page. We'll come out to measure, send a written quote, and draw everything for your approval before fabrication begins. Most projects take 8 to 12 weeks to build.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'Do you come out to Lakeway to measure?',
                'a' => 'Yes. We cover all of Lakeway, including ZIP codes 78734 and 78738. Every quote starts with an on-site measure, and there is no charge for the quote.',
            ),
            array(
                'q' => 'Can steel doors span a wide opening toward the lake?',
                'a' => 'Yes. Wide openings are built as multi-panel sliding or panoramic systems. The practical limit is set by your wall and the header above it, which we check at the measure. A new or wider opening may need an engineer to size the header.',
            ),
            array(
                'q' => 'Will my Lakeway HOA approve a black steel door?',
                'a' => 'Committees mostly care about color and style on the street side. We offer matte black, aged bronze and custom colors, so we can work within what your guidelines allow. Send us the guidelines and we\'ll prepare drawings that match them.',
            ),
            array(
                'q' => 'How do steel doors hold up to Lake Travis weather?',
                'a' => 'Frames are primed with a zinc-rich primer and powder coated, and operable panels seal against continuous gaskets with multi-point locks. Steel doesn\'t swell, shrink or warp the way wood does in sun and humidity.',
            ),
        ),
    );

    /* ------------------------------ Bee Cave ---------------------------- */
    $areas['bee-cave'] = array(
        'tagline'  => 'Steel and wrought iron doors for Bee Cave homes in Spanish Oaks, Falconhead, Lake Pointe and the Homestead.',
        'products' => array( 'wrought-iron-entry-doors', 'steel-double-doors', 'steel-pivot-doors', 'steel-french-doors', 'steel-accordion-doors', 'steel-wine-cellar-wine-room' ),
        'body'     => <<<HTML
<p>Bee Cave is limestone country. Most homes here are stone and stucco with metal or tile roofs, built in the last twenty-five years on generous lots. Steel and iron suit that architecture, and they solve a common local problem: a stained wood entry door that faces west tends to fade and move within a few years.</p>
<h2>Popular in Bee Cave</h2>
<ul>
  <li><a href="{$p('wrought-iron-entry-doors')}">Wrought iron double entry doors</a> for Tuscan and Hill Country elevations.</li>
  <li><a href="{$p('steel-pivot-doors')}">Steel pivot doors</a> for modern and transitional homes.</li>
  <li><a href="{$p('steel-french-doors')}">French</a>, <a href="{$p('steel-bifold-doors')}">bifold</a> and <a href="{$p('steel-accordion-doors')}">accordion doors</a> onto covered patios and outdoor kitchens.</li>
  <li><a href="{$p('steel-wine-cellar-wine-room')}">Wine room doors</a> and <a href="{$p('steel-interior-doors')}">interior steel and glass doors</a>.</li>
</ul>
<h2>Neighborhood by neighborhood</h2>
<p>Spanish Oaks and the other gated communities have design guidelines and an architectural review, so get your committee's submittal requirements before you settle on a finish. Falconhead and Lake Pointe homes mostly have standard-height builder entries, which makes a swap simple: we build to the existing opening and the stone stays where it is. In the Homestead and on acreage out Hamilton Pool Road, older houses on large lots are often being fully remodeled, and that's when a wider opening or a wall of steel windows becomes practical.</p>
<h2>Stone, sun and steel</h2>
<p>Exterior frames are <a href="{$p('energy-efficiency')}">thermally broken</a> and glazed with dual-pane low-E glass, so a dark door in full sun doesn't heat up the entry hall. Frames get a zinc-rich primer and a powder-coat finish. There's no yearly sanding and restaining, which anyone who has owned a west-facing wood door will appreciate.</p>
<h2>Getting started</h2>
<p>Call {$phone} or send the form on this page. We measure at your home, send a written quote, and draw the door for your approval before we build it. Fabrication takes 8 to 12 weeks for most projects.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'What is the difference between a wrought iron door and a steel door?',
                'a' => 'Both are steel underneath. "Wrought iron" usually means decorative scrollwork and heavier ornamental detail. "Steel door" usually means the slim, clean-lined modern look. The frame construction, glass and weather sealing are the same on both.',
            ),
            array(
                'q' => 'Can you replace my front door without disturbing the stone?',
                'a' => 'In most cases, yes. We build the new unit to your existing opening, so the surrounding stone and trim stay in place. We confirm this at the measure.',
            ),
            array(
                'q' => 'Do you work with Bee Cave HOAs?',
                'a' => 'Yes. Send us your community\'s design guidelines and we\'ll prepare the elevation drawing, finish and glass details the committee asks for.',
            ),
            array(
                'q' => 'How long does a custom door take?',
                'a' => 'Most projects take 8 to 12 weeks from approved shop drawings to installation. Decorative iron work and oversized doors can add a few weeks.',
            ),
        ),
    );

    /* -------------------------- Dripping Springs ------------------------ */
    $areas['dripping-springs'] = array(
        'tagline'  => 'Steel doors and windows for Dripping Springs homes, from Belterra and Headwaters to custom builds on acreage.',
        'products' => array( 'steel-pivot-doors', 'wrought-iron-entry-doors', 'steel-accordion-doors', 'steel-panoramic-doors', 'steel-casement-windows', 'steel-wine-cellar-wine-room' ),
        'body'     => <<<HTML
<p>Dripping Springs is where people build the house they actually want. Lots are bigger, ceilings are higher, and there's usually a porch or a pool the house is trying to open onto. That changes the conversation about doors. We aren't fitting a door to a standard opening so much as helping design the opening.</p>
<h2>What we build out here</h2>
<ul>
  <li><a href="{$p('steel-pivot-doors')}">Pivot entry doors</a> up to about ten feet tall.</li>
  <li><a href="{$p('wrought-iron-entry-doors')}">Wrought iron double doors</a> for ranch and Hill Country homes.</li>
  <li><a href="{$p('steel-accordion-doors')}">Accordion</a>, <a href="{$p('steel-bifold-doors')}">bifold</a> and <a href="{$p('steel-panoramic-doors')}">panoramic doors</a> that open the living room to the porch or pool.</li>
  <li><a href="{$p('steel-casement-windows')}">Steel windows</a> for modern farmhouses and barndominiums.</li>
  <li><a href="{$p('steel-wine-cellar-wine-room')}">Wine room doors</a>.</li>
</ul>
<h2>New builds and builder schedules</h2>
<p>Much of the work in Dripping Springs is new construction. If you're building, bring us in before framing is finished. Steel units are heavy and made to exact sizes, so rough openings, headers and slab recesses for flush thresholds need to be right the first time. We give your builder dimensioned shop drawings to frame from.</p>
<h2>Master-planned communities</h2>
<p>Belterra, Headwaters, Caliterra and Arrowhead Ranch each have design guidelines and a review committee. Read them before you pick a finish or a glass pattern for a street-facing door, and send them to us so the drawings match what the committee wants to see.</p>
<h2>Hill Country conditions</h2>
<p>A house on open acreage gets more sun, wind and dust than one on a tree-lined street in town. Frames are primed with a zinc-rich primer and powder coated, operable panels close against continuous gaskets, and exterior glass is <a href="{$p('glass-options')}">dual-pane low-E</a>.</p>
<h2>Getting started</h2>
<p>We travel to Dripping Springs, Driftwood and the US 290 corridor for measures. Call {$phone} or send the form on this page. If you're on a private road or behind a gate, tell us when you book.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'Do you serve homes outside the Dripping Springs city limits?',
                'a' => 'Yes. We work across the 78620 ZIP code and nearby Driftwood, including homes on acreage and private roads.',
            ),
            array(
                'q' => 'When should I order doors for a new build?',
                'a' => 'As soon as your plans are final. Fabrication takes 8 to 12 weeks, so ordering around the framing stage usually means the doors arrive when the house is ready for them.',
            ),
            array(
                'q' => 'How big can a steel door be?',
                'a' => 'A single pivot door can be about ten feet tall and five feet wide. Wider openings are built as multi-panel systems: sliding, bifold, accordion or panoramic.',
            ),
            array(
                'q' => 'Do steel windows work on a barndominium or metal building?',
                'a' => 'Yes. We need the wall section and framing details from your builder so the units are sized and anchored correctly.',
            ),
        ),
    );

    /* -------------------------- West Lake Hills ------------------------- */
    $areas['west-lake-hills'] = array(
        'tagline'  => 'Steel doors, windows and glass walls for Westlake homes in West Lake Hills, Rollingwood, Davenport Ranch and Rob Roy.',
        'products' => array( 'steel-pivot-doors', 'steel-curtain-windows', 'steel-panoramic-doors', 'steel-sliding-doors', 'steel-interior-doors', 'steel-fixed-windows' ),
        'body'     => <<<HTML
<p>People say Westlake and mean a few different places: the City of West Lake Hills itself, plus Rollingwood, Davenport Ranch, Rob Roy and Lost Creek along Bee Cave Road and Loop 360. We work in all of them. The houses have a lot in common: steep wooded lots, a view of downtown or the hills, and architecture that is meant to be looked at.</p>
<h2>What Westlake projects look like</h2>
<p>There are two kinds. The first is the 1970s or 1980s contemporary being brought up to date. These houses already have big openings, but the original aluminum sliders and wood-framed glass are worn out, and replacing them with steel changes how the house looks from the street and from the sofa. The second is the new build where the architect drew steel from the start.</p>
<ul>
  <li><a href="{$p('steel-pivot-doors')}">Tall pivot entry doors</a>, often with a matching sidelight.</li>
  <li><a href="{$p('steel-curtain-windows')}">Steel window walls</a> and <a href="{$p('steel-fixed-windows')}">fixed glass</a> on view-facing elevations.</li>
  <li><a href="{$p('steel-panoramic-doors')}">Panoramic</a> and <a href="{$p('steel-sliding-doors')}">sliding doors</a> to decks and pools.</li>
  <li><a href="{$p('steel-interior-doors')}">Interior steel and glass doors</a> for offices, pantries and wine rooms.</li>
</ul>
<h2>Working from an architect's drawings</h2>
<p>If you have an architect, we work from their set. Our shop drawings show every sightline, mullion and hardware location for approval before fabrication, and we coordinate with your builder and structural engineer on large openings.</p>
<h2>Permits in West Lake Hills and Rollingwood</h2>
<p>West Lake Hills and Rollingwood are separate cities with their own building departments, and both look closely at exterior work. Ask the city whether your project needs a permit before you order. We supply the drawings and product specifications for the application.</p>
<h2>Glass on a hillside</h2>
<p>Large glass on a west-facing slope needs the right coating. Standard exterior glass is dual-pane, argon-filled low-E in a <a href="{$p('energy-efficiency')}">thermally broken frame</a>, with a <a href="{$p('glass-options')}">solar low-E option</a> for the elevations that take afternoon sun.</p>
<h2>Getting started</h2>
<p>Call {$phone} or send the form on this page. We measure on site, quote in writing and draw everything for approval. Most projects take 8 to 12 weeks to build, longer for large custom packages.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'Is Westlake the same as West Lake Hills?',
                'a' => 'Not exactly. West Lake Hills is an incorporated city. "Westlake" is what most people call the wider area around it, including Rollingwood, Davenport Ranch, Rob Roy and Lost Creek, mostly in ZIP code 78746. We work throughout the area.',
            ),
            array(
                'q' => 'Can you build to my architect\'s specification?',
                'a' => 'Yes. We work from the architectural set and produce shop drawings for the architect to approve before anything is fabricated.',
            ),
            array(
                'q' => 'Can you replace old aluminum sliding doors with steel in the same opening?',
                'a' => 'Usually. We measure the existing opening and build the steel system to fit it. If you want the opening wider or taller, the header may need to be re-engineered.',
            ),
            array(
                'q' => 'How long does a Westlake project take?',
                'a' => 'A single door typically takes 8 to 12 weeks from approved drawings. Whole-house packages with window walls take longer and are scheduled with your builder.',
            ),
        ),
    );

    /* ------------------------------ Circle C ---------------------------- */
    $areas['circle-c'] = array(
        'tagline'  => 'Steel entry doors, patio doors and windows for Circle C Ranch homes in Southwest Austin.',
        'products' => array( 'steel-single-doors', 'steel-double-doors', 'steel-doors-with-side-windows', 'steel-french-doors', 'steel-sliding-doors', 'steel-interior-doors' ),
        'body'     => <<<HTML
<p>Circle C Ranch is one of the largest neighborhoods in Southwest Austin. It runs along Escarpment Boulevard and Slaughter Lane between MoPac and SH 45, next to the Lady Bird Johnson Wildflower Center. Most of it is in ZIP code 78739, with some sections in 78749.</p>
<p>Homes were built in phases from the late 1980s through the 2010s, so one street has original brick and limestone two-stories and the next has much newer construction in sections like Greyrock Ridge and Avaña. What makes sense for a steel door depends a lot on which part of Circle C you're in.</p>
<h2>What works on Circle C homes</h2>
<ul>
  <li><strong>Front door replacement:</strong> a <a href="{$p('steel-single-doors')}">single</a> or <a href="{$p('steel-double-doors')}">double steel entry door</a>, with or without <a href="{$p('steel-doors-with-side-windows')}">sidelights</a>, in place of the original wood or fiberglass door. We build to the existing opening so the brick stays untouched.</li>
  <li><strong>Patio doors:</strong> <a href="{$p('steel-french-doors')}">French doors</a> or a <a href="{$p('steel-sliding-doors')}">steel sliding system</a> in place of an aluminum slider.</li>
  <li><strong>Interior doors:</strong> <a href="{$p('steel-interior-doors')}">steel and glass doors</a> for a home office or pantry. They bring in light without a remodel.</li>
  <li><strong>Windows:</strong> <a href="{$p('steel-fixed-windows')}">fixed</a> and <a href="{$p('steel-casement-windows')}">casement steel windows</a> for stairwells, breakfast nooks and bathrooms.</li>
</ul>
<h2>HOA approval in Circle C</h2>
<p>Exterior changes go through the Circle C Homeowners Association's architectural review before work starts. A new front door or a different window pattern counts. Submit before you order. We give you the elevation drawing, finish and glass specification to include with the application.</p>
<h2>Afternoon sun</h2>
<p>West- and south-facing entries in Circle C take hard afternoon sun. Exterior frames are <a href="{$p('energy-efficiency')}">thermally broken</a> and standard glass is dual-pane low-E, with a solar low-E option for the most exposed walls.</p>
<h2>Getting started</h2>
<p>Call {$phone} or send the form on this page. We measure at your home, send a written quote, and you approve shop drawings before fabrication. Most doors take 8 to 12 weeks to build and a day to install.</p>
HTML,
        'faqs' => array(
            array(
                'q' => 'Does the Circle C HOA have to approve a new front door?',
                'a' => 'Exterior changes in Circle C go through the HOA\'s architectural review, and a change of front door style or color is an exterior change. Apply before you order. We provide the drawing and specifications for the application.',
            ),
            array(
                'q' => 'Can you replace my front door without touching the brick?',
                'a' => 'In most cases, yes. The new steel unit is built to your existing opening, so the surrounding brick or stone stays in place. We confirm at the measure.',
            ),
            array(
                'q' => 'Which ZIP codes do you cover around Circle C?',
                'a' => '78739 and 78749, along with the rest of Southwest Austin.',
            ),
            array(
                'q' => 'How long does it take?',
                'a' => 'Most single doors take 8 to 12 weeks from approved shop drawings and are installed in a day.',
            ),
        ),
    );

    return $areas;
}

/**
 * Products and FAQs for the area page currently being rendered.
 */
function sda_area_page_extras( $post ) {
    $content = sda_area_content();
    $own     = isset( $content[ $post->post_name ] ) ? $content[ $post->post_name ] : array();

    return array(
        'products' => ! empty( $own['products'] ) ? $own['products'] : sda_default_area_products(),
        'faqs'     => ! empty( $own['faqs'] ) ? $own['faqs'] : sda_default_area_faqs( $post->post_title ),
    );
}

/**
 * Write tagline + body to the priority area posts, once per content version.
 * A page that someone has edited in wp-admin is left alone.
 */
function sda_apply_area_content() {
    if ( get_option( 'sda_area_content_version' ) === SDA_AREA_CONTENT_VERSION ) {
        return;
    }
    if ( ! function_exists( 'update_field' ) ) {
        return;
    }

    foreach ( sda_area_content() as $slug => $data ) {
        $posts = get_posts( array(
            'post_type'      => array( 'service_area', 'neighborhood' ),
            'name'           => $slug,
            'post_status'    => 'any',
            'posts_per_page' => 1,
        ) );
        if ( empty( $posts ) ) {
            continue;
        }
        $post = $posts[0];

        if ( $post->post_modified_gmt !== $post->post_date_gmt ) {
            continue; // Edited by hand since it was created.
        }

        wp_update_post( array(
            'ID'           => $post->ID,
            'post_content' => $data['body'],
        ) );

        $field = ( 'neighborhood' === $post->post_type ) ? 'nbh_tagline' : 'area_tagline';
        update_field( $field, $data['tagline'], $post->ID );
    }

    update_option( 'sda_area_content_version', SDA_AREA_CONTENT_VERSION );
}
add_action( 'admin_init', 'sda_apply_area_content', 28 );
