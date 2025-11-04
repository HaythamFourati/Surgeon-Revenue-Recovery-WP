<?php

// Global contact information
define('COMPANY_PHONE', '(443) 852-1000');
define('COMPANY_EMAIL', 'info@localvocalmarketing.com');
define('COMPANY_PHONE_LINK', '+14438521000'); // For tel: links

function boilerplate_load_assets() {
  wp_enqueue_script('ourmainjs', get_theme_file_uri('/build/index.js'), array('wp-element', 'react-jsx-runtime'), '1.0', true);
  wp_enqueue_style('ourmaincss', get_theme_file_uri('/build/index.css'));
}

add_action('wp_enqueue_scripts', 'boilerplate_load_assets');

function boilerplate_add_support() {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  add_theme_support('menus');
  
  // Register navigation menus
  register_nav_menus(array(
    'primary' => 'Primary Navigation',
    'footer' => 'Footer Navigation'
  ));
}

add_action('after_setup_theme', 'boilerplate_add_support');

// Add SEO meta tags for front page
function surgeon_revenue_seo_meta() {
  if (is_front_page()) {
    echo '<meta name="description" content="Surgeon Revenue Recovery helps out-of-network surgeons reclaim thousands in unpaid and underpaid insurance claims. Expert ERISA appeals, arbitration, and claim recovery services.">' . "\n";
    echo '<meta name="keywords" content="surgeon revenue recovery, out-of-network surgeon claims, medical claim recovery for surgeons, ERISA claim recovery, arbitration for surgeons, recover denied medical claims, surgical reimbursement help">' . "\n";
    echo '<meta property="og:title" content="Recover the Revenue You\'ve Already Earned | Surgeon Revenue Recovery">' . "\n";
    echo '<meta property="og:description" content="We help out-of-network surgeons reclaim thousands in unpaid and underpaid claims — without adding staff, chasing insurers, or fighting bureaucracy.">' . "\n";
    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:url" content="' . home_url() . '">' . "\n";
  }
}

add_action('wp_head', 'surgeon_revenue_seo_meta');

// Add structured data for LocalBusiness
function surgeon_revenue_structured_data() {
  if (is_front_page()) {
    $schema = array(
      '@context' => 'https://schema.org',
      '@type' => 'ProfessionalService',
      'name' => 'Surgeon Revenue Recovery',
      'description' => 'Expert revenue recovery services for out-of-network surgeons. We specialize in ERISA appeals, arbitration, and complex payer disputes to recover unpaid and underpaid claims.',
      'url' => home_url(),
      'telephone' => COMPANY_PHONE_LINK,
      'email' => COMPANY_EMAIL,
      'serviceType' => array(
        'Medical Claim Recovery',
        'ERISA Appeals',
        'Insurance Arbitration',
        'Revenue Recovery',
        'Underpayment Appeals'
      ),
      'areaServed' => 'United States',
      'hasOfferCatalog' => array(
        '@type' => 'OfferCatalog',
        'name' => 'Revenue Recovery Services',
        'itemListElement' => array(
          array(
            '@type' => 'Offer',
            'itemOffered' => array(
              '@type' => 'Service',
              'name' => 'Out-of-Network Claim Recovery',
              'description' => 'Complex payer dispute handling for maximum recovery'
            )
          ),
          array(
            '@type' => 'Offer',
            'itemOffered' => array(
              '@type' => 'Service',
              'name' => 'ERISA Claim Support',
              'description' => 'Federal ERISA protections and expert legal advocacy'
            )
          ),
          array(
            '@type' => 'Offer',
            'itemOffered' => array(
              '@type' => 'Service',
              'name' => 'Surprise Billing & Arbitration',
              'description' => 'No Surprises Act arbitration representation'
            )
          )
        )
      )
    );
    
    echo '<script type="application/ld+json">' . json_encode($schema, JSON_UNESCAPED_SLASHES) . '</script>' . "\n";
  }
}

add_action('wp_head', 'surgeon_revenue_structured_data');