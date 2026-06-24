<?php
/**
 * Rawdah Express — SEO & Schema Markup
 * @package Rawdah_Express
 */

if ( ! defined( 'ABSPATH' ) ) exit;

/* ========================================
   HEAD META TAGS
   ======================================== */
add_action('wp_head', 'rawdah_seo_meta', 1);

function rawdah_seo_meta() {
    $title = is_singular() ? get_the_title() . ' | Rawdah Express' : get_bloginfo('name') . ' — Umrah Elevated';
    $desc  = 'Premium Umrah packages for North American Muslims. Boutique, personalized, and spiritually enriching Umrah journeys with 5-star accommodations. West Palm Beach, FL.';
    $url   = home_url( $_SERVER['REQUEST_URI'] ?? '/' );
    $img   = get_template_directory_uri() . '/images/og-default.jpg';

    if ( is_singular('umrah_package') ) {
        $meta  = rawdah_get_package_meta( get_the_ID() );
        $title = get_the_title() . ' | Umrah Package | Rawdah Express';
        $start = $meta['start_date'] ? gmdate('M j, Y', strtotime($meta['start_date'])) : '';
        $price = $meta['price_quad'] ? '$' . number_format((float)$meta['price_quad']) : '';
        $desc  = sprintf(
            'Book the %s Umrah package with Rawdah Express.%s%s Boutique service, 5-star hotels, guided rituals.',
            get_the_title(),
            $start ? " Departing {$start}." : '',
            $price ? " Starting from {$price}." : ''
        );
        if ( has_post_thumbnail() ) {
            $img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
        }
    } elseif ( is_singular() ) {
        $excerpt = get_the_excerpt();
        if ( $excerpt ) $desc = wp_strip_all_tags($excerpt);
        if ( has_post_thumbnail() ) {
            $img = get_the_post_thumbnail_url( get_the_ID(), 'large' );
        }
    }

    $desc = esc_attr( wp_trim_words( $desc, 30 ) );
    ?>
<!-- Rawdah Express SEO -->
<meta name="description" content="<?php echo $desc; ?>">
<meta name="robots" content="index, follow, max-image-preview:large">
<link rel="canonical" href="<?php echo esc_url($url); ?>">

<!-- Open Graph -->
<meta property="og:type" content="<?php echo is_singular('umrah_package') ? 'product' : 'website'; ?>">
<meta property="og:title" content="<?php echo esc_attr($title); ?>">
<meta property="og:description" content="<?php echo $desc; ?>">
<meta property="og:url" content="<?php echo esc_url($url); ?>">
<meta property="og:image" content="<?php echo esc_url($img); ?>">
<meta property="og:site_name" content="Rawdah Express">
<meta property="og:locale" content="en_US">

<!-- Twitter Card -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo esc_attr($title); ?>">
<meta name="twitter:description" content="<?php echo $desc; ?>">
<meta name="twitter:image" content="<?php echo esc_url($img); ?>">
<?php
}

/* ========================================
   SCHEMA MARKUP
   ======================================== */
add_action('wp_footer', 'rawdah_schema_markup');

function rawdah_schema_markup() {
    $schemas = array();

    /* --- Local Business / Travel Agency (site-wide) --- */
    $schemas[] = array(
        '@context'        => 'https://schema.org',
        '@type'           => array('TravelAgency','LocalBusiness'),
        '@id'             => home_url('/#organization'),
        'name'            => 'Rawdah Express, LLC',
        'alternateName'   => 'Rawdah Express',
        'description'     => 'Premium boutique Umrah travel service for North American Muslims.',
        'url'             => home_url('/'),
        'logo'            => get_template_directory_uri() . '/images/logo.png',
        'telephone'       => '+15617107979',
        'email'           => 'info@rawdahexpress.com',
        'address'         => array(
            '@type'           => 'PostalAddress',
            'streetAddress'   => '700 S Rosemary Ave, Suite 204 #2047',
            'addressLocality' => 'West Palm Beach',
            'addressRegion'   => 'FL',
            'postalCode'      => '33401',
            'addressCountry'  => 'US',
        ),
        'geo'             => array(
            '@type'     => 'GeoCoordinates',
            'latitude'  => '26.7153',
            'longitude' => '-80.0534',
        ),
        'areaServed'      => array(
            array('@type'=>'Country','name'=>'United States'),
            array('@type'=>'Country','name'=>'Canada'),
        ),
        'serviceType'     => 'Umrah Travel Packages',
        'priceRange'      => '$$$',
        'openingHours'    => array('Mo-Fr 09:00-18:00'),
        'sameAs'          => array(
            'https://rawdahexpress.com',
        ),
    );

    /* --- Package Product schema --- */
    if ( is_singular('umrah_package') ) {
        $meta  = rawdah_get_package_meta(get_the_ID());
        $price = $meta['price_quad'] ?: $meta['price_triple'] ?: $meta['price_double'];
        $start = $meta['start_date'];
        $end   = $meta['end_date'];

        if ( $price ) {
            $schemas[] = array(
                '@context'    => 'https://schema.org',
                '@type'       => 'Product',
                'name'        => get_the_title(),
                'description' => wp_strip_all_tags(get_the_excerpt() ?: get_the_content()),
                'brand'       => array('@type'=>'Brand','name'=>'Rawdah Express'),
                'image'       => has_post_thumbnail() ? get_the_post_thumbnail_url(get_the_ID(),'large') : '',
                'url'         => get_permalink(),
                'offers'      => array(
                    '@type'         => 'Offer',
                    'priceCurrency' => 'USD',
                    'price'         => number_format((float)$price, 2, '.', ''),
                    'availability'  => ($meta['package_status']==='open') ? 'https://schema.org/InStock' : 'https://schema.org/SoldOut',
                    'url'           => get_permalink(),
                    'seller'        => array('@type'=>'Organization','name'=>'Rawdah Express'),
                    'validFrom'     => gmdate('Y-m-d'),
                ),
            );

            if ( $start ) {
                $schemas[count($schemas)-1]['event'] = array(
                    '@type'     => 'Event',
                    'name'      => get_the_title(),
                    'startDate' => $start,
                    'endDate'   => $end ?: $start,
                    'location'  => array('@type'=>'Place','name'=>'Makkah and Madinah, Saudi Arabia'),
                    'organizer' => array('@type'=>'Organization','name'=>'Rawdah Express'),
                );
            }
        }
    }

    /* --- FAQ Schema --- */
    if ( is_page_template('page-faq.php') || is_front_page() ) {
        $faqs = array(
            array('Q'=>'What is included in your Umrah packages?','A'=>'Our all-inclusive packages include roundtrip airfare, 5-star hotel accommodations in Makkah and Madinah, breakfast, Saudi eVisa processing, guided Umrah rituals, Ziyarat tours, ground transportation, and 24/7 concierge support.'),
            array('Q'=>'How do I book an Umrah package?','A'=>'Browse our available packages, select your preferred dates, and complete our online booking form. Our team will contact you within 24-48 hours to finalize details and collect a deposit to secure your spot.'),
            array('Q'=>'What payment methods do you accept?','A'=>'We accept Zelle, Cash App, Venmo, and checks or money orders. We also offer installment plans depending on your booking timeline.'),
            array('Q'=>'Do you assist with Saudi eVisa processing?','A'=>'Yes, eVisa assistance is included in all our packages. Our team handles documentation and submission for a smooth application experience.'),
            array('Q'=>'What is your cancellation policy?','A'=>'Cancellation policies vary based on timing. Once visa processing has begun, refunds are generally not available. We strongly recommend purchasing travel insurance.'),
            array('Q'=>'Are packages suitable for families with children?','A'=>'Absolutely. Our packages are designed to be family-friendly with flexible room configurations and a carefully paced Sunnah-based itinerary comfortable for all ages.'),
        );

        $faqItems = array();
        foreach($faqs as $faq) {
            $faqItems[] = array(
                '@type'          => 'Question',
                'name'           => $faq['Q'],
                'acceptedAnswer' => array('@type'=>'Answer','text'=>$faq['A']),
            );
        }

        $schemas[] = array(
            '@context'   => 'https://schema.org',
            '@type'      => 'FAQPage',
            'mainEntity' => $faqItems,
        );
    }

    /* --- BreadcrumbList --- */
    if ( is_singular() && ! is_front_page() ) {
        $items = array(
            array('@type'=>'ListItem','position'=>1,'name'=>'Home','item'=>home_url('/')),
        );
        if ( is_singular('umrah_package') ) {
            $items[] = array('@type'=>'ListItem','position'=>2,'name'=>'Umrah Packages','item'=>home_url('/umrah-packages/'));
            $items[] = array('@type'=>'ListItem','position'=>3,'name'=>get_the_title(),'item'=>get_permalink());
        } else {
            $items[] = array('@type'=>'ListItem','position'=>2,'name'=>get_the_title(),'item'=>get_permalink());
        }

        $schemas[] = array(
            '@context'        => 'https://schema.org',
            '@type'           => 'BreadcrumbList',
            'itemListElement' => $items,
        );
    }

    /* Output */
    foreach ( $schemas as $schema ) {
        echo '<script type="application/ld+json">' . wp_json_encode($schema, JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE) . '</script>' . "\n";
    }
}
