<?php
/**
 * Contractors page (/contractors/).
 * Used automatically for the page whose URL slug is "contractors" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Developers page: the home page's hero, then "Companies We Have Worked With", the key figures and
 * "Accreditations, memberships & recognitions", and the booking pop-up. They share the home page's styles and scripts, and the same lists
 * in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), so a logo or figure
 * changed there changes here too. The hero's headline, line and points are this page's own. Then, in the designs of the Developers page
 * (the page shares its styles): "Construction Project Managers for Contractors in Kenya Whose Margin Depends on the Numbers" (#crest-abroad), "Quantity
 * Surveyors in Kenya Who Know Where Contractors Lose Margin" (#crest-wrong), "Project Management Services in Kenya for Contractors"
 * (#crest-pm) and the quotes (#crest-say), with the closing line and buttons under them as on the Our Story page; the free consultation
 * (#crest-consult), the numbered rows (#crest-edge), the views with photos (#crest-fit), the
 * comparison (#crest-compare), "...Finish with Their Margin Intact" (#crest-win), the founder (#crest-founder), the guarantee
 * (#crest-guarantee) and the promises (#crest-sides).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Contractors page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors in Kenya for Contractors | Crest Cost';
$crest_seo_desc  = 'Protect your profit margins with quantity surveying and project management for contractors in Kenya. Click to book your free project feasibility review.';
$crest_seo_keys  = 'Quantity surveyors in Kenya for contractors, Quantity surveyors for contractors in Kenya, Construction project managers for contractors in Kenya, Construction project management in Kenya, Construction cost management for contractors';

$crest_title_cb = function () use ( $crest_seo_title ) {
	return $crest_seo_title;
};
$crest_desc_cb = function () use ( $crest_seo_desc ) {
	return $crest_seo_desc;
};

// Title: WordPress core, Yoast SEO and Rank Math.
add_filter( 'pre_get_document_title', $crest_title_cb, 99 );
add_filter( 'wpseo_title', $crest_title_cb, 99 );
add_filter( 'rank_math/frontend/title', $crest_title_cb, 99 );

remove_action( 'wp_head', 'hello_elementor_add_description_meta_tag' ); // no second description from the Hello Elementor parent theme
// Description: replaces the Yoast / Rank Math one if either plugin is active.
add_filter( 'wpseo_metadesc', $crest_desc_cb, 99 );
add_filter( 'rank_math/frontend/description', $crest_desc_cb, 99 );

add_action( 'wp_head', function () use ( $crest_seo_desc, $crest_seo_keys ) {
	// Yoast and Rank Math print their own description tag (filtered above).
	if ( ! defined( 'WPSEO_VERSION' ) && ! class_exists( 'RankMath' ) ) {
		echo '<meta name="description" content="' . esc_attr( $crest_seo_desc ) . '">' . "\n";
	}
	echo '<meta name="keywords" content="' . esc_attr( $crest_seo_keys ) . '">' . "\n";
	echo <<<'CREST_SCHEMA'
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/contractors/#webpage",
      "url": "https://crestcostconsultants.com/contractors/",
      "name": "Quantity Surveyors in Kenya for Contractors | Crest Cost",
      "headline": "Quantity Surveyors in Kenya for Contractors",
      "description": "Protect your profit margins with quantity surveying and project management for contractors in Kenya. Click to book your free project feasibility review.",
      "datePublished": "2026-11-30",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/contractors/#contractor-quantity-surveying-service"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/contractors/#primaryimage"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/contractors/#primaryimage"
      },
      "thumbnailUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/contractors/#breadcrumb"
      },
      "inLanguage": "en-KE",
      "audience": {
        "@type": "BusinessAudience",
        "audienceType": "Building contractors, subcontractors, site agents and finance managers"
      },
      "potentialAction": [
        {
          "@type": "ReadAction",
          "target": [
            "https://crestcostconsultants.com/contractors/"
          ]
        }
      ]
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/contractors/#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png",
      "caption": "A contractor’s journey through a construction project, from site to completion",
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/contractors/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "Home",
          "item": "https://crestcostconsultants.com/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "Sectors",
          "item": "https://crestcostconsultants.com/sectors/"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Contractors",
          "item": "https://crestcostconsultants.com/contractors/"
        }
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://crestcostconsultants.com/#website",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-KE",
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/contractors/#webpage"
        }
      ]
    },
    {
      "@type": [
        "LocalBusiness",
        "Organization"
      ],
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "url": "https://crestcostconsultants.com/",
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management practice. The team supports contractors, subcontractors and construction businesses with tender pricing and Bills of Quantities review, supplier and subcontractor quotation reviews, project management, measurement and valuations, variation and instruction records, time and cost claims, final accounts and dispute support.",
      "email": "info@crestcostconsultants.com",
      "telephone": "+254700903141",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands",
        "addressLocality": "Nairobi",
        "addressRegion": "Nairobi County",
        "postalCode": "00800",
        "addressCountry": "KE"
      },
      "location": {
        "@id": "https://crestcostconsultants.com/#place"
      },
      "sameAs": [
        "https://www.linkedin.com/company/crest-cost-consultants/",
        "https://www.facebook.com/share/18xDeksu2c/",
        "https://www.instagram.com/crestcostconsultants/",
        "https://youtube.com/@crestcostconsultants",
        "https://x.com/crestcost",
        "https://www.tiktok.com/@crestcostconsultants"
      ],
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      }
    },
    {
      "@type": "Place",
      "@id": "https://crestcostconsultants.com/#place",
      "geo": {
        "@type": "GeoCoordinates",
        "latitude": -1.266532,
        "longitude": 36.807053
      },
      "hasMap": "https://www.google.com/maps/place/Royal+Offices,+4th+Floor+Mogotio+Rd,+Nairobi/@-1.266532,36.807053,17z/data=!4m6!3m5!1s0x182f173c31ec96e3:0xbdb9e6c674bf39a2!8m2!3d-1.266532!4d36.807053",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands",
        "addressLocality": "Nairobi",
        "addressRegion": "Nairobi County",
        "postalCode": "00800",
        "addressCountry": "KE"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants official logo"
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/contractors/#contractor-quantity-surveying-service",
      "name": "Quantity Surveying and Construction Project Management for Contractors",
      "description": "Quantity surveying and construction project management support for building contractors, subcontractors, site agents and finance managers in Kenya. The work described on this page includes tender pricing and Bills of Quantities review, subcontractor and supplier quotation review, project management, construction project management, measurement and valuations, variation and instruction records, time and cost claims, final accounts and dispute support.",
      "serviceType": [
        "Tender pricing and Bills of Quantities review",
        "Subcontractor and supplier quotation review",
        "Project management",
        "Construction project management",
        "Measurement and valuations",
        "Variation and instruction records",
        "Time and cost claims",
        "Final accounts and dispute support"
      ],
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "audience": {
        "@type": "BusinessAudience",
        "audienceType": "Building contractors, subcontractors, site agents and finance managers"
      }
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();

$hero_images = crest_hero_images();
?>
<main id="content" class="crest-page crest-contractors">

  <!-- ==================================================================
       1. HERO (as on the home page, with this page's own headline, line and points)
       ================================================================== -->
  <section id="crest-hero" aria-labelledby="crest-hero-title">

    <!-- Background slider: photos listed in crest_hero_images() in functions.php -->
    <div class="ch-slides" aria-hidden="true">
  <?php foreach ( $hero_images as $i => $url ) : ?>
      <?php if ( 0 === $i ) : ?>
      <div class="ch-slide is-on" style="background-image:url('<?php echo esc_url( $url ); ?>')"></div>
      <?php else : ?>
      <div class="ch-slide" data-bg="<?php echo esc_url( $url ); ?>"></div><!-- loaded by script.js once the page has loaded -->
      <?php endif; ?>
  <?php endforeach; ?>
    </div>

    <div class="ch-wrap">
      <!-- the eyebrow, with a row of client logos and the client count beside it (crest_proof_faces() in functions.php) -->
      <div class="ch-top">
        <?php crest_proof_faces(); ?>
        <p class="ch-eyebrow">Free Project Cost Review. <em>Limited Slots</em></p>
      </div>

      <div class="ch-grid">
        <div class="ch-left">
          <div class="ch-head">
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">in</span></span> <span class="w"><span style="--i:3">Kenya</span></span> <span class="w"><span style="--i:4">for</span></span></span> <span class="ln"><span class="w"><span style="--i:5" class="ch-key">Contractors</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Reliable quantity surveyors in Kenya for contractors, subcontractors, site agents and finance managers: cost clarity, numbers that make sense, and a job you know is profitable and feasible before you tender or sign.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Tenders priced on quantities you can trust.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Every item of work measured and valued.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Claims that stand up.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Final accounts that close.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A quantity surveyor who has stood on your side of the contract</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Records ready for a dispute.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed accountability &amp; accuracy.</span></li>
          </ul>

          <div class="ch-cta-row">
            <a class="ch-cta" href="#crest-form">Book Free Project Cost Review</a>
            <a class="ch-cta2" href="mailto:info@crestcostconsultants.com">Hire Us</a>
          </div>
        </div>

        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ch-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form(); ?>
        </div>

        <!-- the arrow from "Contractors" to the form (wide screens; script.js draws its path) -->
        <svg class="ch-arrow" aria-hidden="true" focusable="false"><path class="ch-arrow__line" d=""/><path class="ch-arrow__head" d=""/></svg>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       COMPANY LOGOS AND KEY FIGURES (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos())
       ================================================================== -->
  <section id="crest-proof" aria-label="Companies we have worked with and key figures">
    <!-- measuring-rule strip directly under the hero -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <div data-reveal>
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>

      <dl class="pf-stats" data-reveal>
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>

      <div data-reveal>
        <h2 class="pf-head">Accreditations, memberships &amp; recognitions</h2>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       2. PROJECT MANAGERS IN KENYA FOR CONTRACTORS WHOSE MARGIN DEPENDS ON THE NUMBERS
       The same design as "Reputable Project Managers in Kenya for Developers" on the Developers page (it shares its styles, #crest-abroad):
       the title centred; the photo on the left (crest_contractors_image() in functions.php), the first three paragraphs on the right;
       the round button opens the other five.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Construction Project Managers for Contractors in Kenya <span>Whose Margin Depends on the Numbers</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_contractors_image() ); ?>" alt="A contractor’s journey through a construction project, from site to completion" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>Crest Cost Consultants exists for the moment the valuation comes back lower than the work you built.</p>
          <p>If you’re a contractor or construction business looking for construction project managers for contractors in Kenya who combine project management with expert quantity surveying, this is the most important message you’ll read before committing your time, resources or money to your next contract.</p>
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than KES 10.34 billion, spanning residential, commercial, industrial, government and infrastructure work. Our lead QS began his career on the contractor’s side of the contract. He priced work, ran sites and put together valuations and final accounts. We know your side because we’ve stood on it.</p>
          <div class="wh-more" id="ab-more">
            <p>You already know how this feels. You priced the job carefully. You mobilised, paid wages and suppliers, and the work is moving. Then the valuation arrives, and it’s lower than what you built. An instruction was given on site and never written down. A variation you did to keep the job moving is now “in the original scope”. Retention is held, the final account drags, and you’re financing the client’s project from your own cash flow.</p>
            <p>Or the problem starts earlier. The quantity you priced in the tender turns out to be short, and the difference comes straight out of your margin.</p>
            <p>Nobody tells you how often that moment comes round. Each time, you’re arguing numbers with someone who has the paperwork, while crews and suppliers wait to be paid.</p>
            <p>You are not alone in that, and it isn’t because you’re bad at paperwork. The Crest Cost Consultants team knows how a valuation gets built down, how a variation gets disputed and how a claim gets read. That’s also why he knows when a claim doesn’t hold, and he’ll tell you before the client does.</p>
            <p>Crest Cost Consultants was built for exactly this moment. It exists for the contractor who needs the commercial side of the job to stand up to scrutiny from tender to final account, with someone who speaks both the site and the contract.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEYORS IN KENYA WHO KNOW WHERE CONTRACTORS LOSE MARGIN
       The same design as "Quantity Surveyors in Kenya Who Know Why Developments Stall" on the Developers page (it shares its styles,
       #crest-wrong): the title and its line on Paper; the problem as two halves of the page; the four checks on Deep, two by two; then a
       photo beside the closing paragraphs (crest_contractors_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Survey Firm for Contractors in Kenya <span>Which Knows Where Lose Margin</span></h2>
      <p class="wr-sub">Four checks from Crest Cost Consultants that protect the margin you priced, from tender to final account.</p>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with a quantity surveyor before. The Bill of Quantities looked professional, but a quantity was short and the difference came out of your margin. Or the QS sat on the client’s side of the table and reduced your valuation without looking closely at what you built. Or you got a template, with no one asking what your site and your crews actually face.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That’s the problem with costing that follows a template instead of the job. Rates from last year don’t match this year’s material and labour prices. Instructions given on site, never written down, turn into “work in the original scope”. And when variations live on scattered paper, nobody can show what was instructed, what was done and what’s owed. The question every contractor eventually asks is the one that matters: am I actually in business on this job?</p>
      </div>
    </div>

    <!-- the four checks (the same names and icons as on the home, Diaspora and Developers pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">Crest Cost Consultants doesn’t treat your contract as a file or a template.</span> We built our approach around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test your tender rates against today’s supplier, labour and subcontractor prices, so the margin you price is the one you keep.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We measure from the actual drawings and specification, so omitted items surface before you submit, not after you’ve committed.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record instructions, variations and measurements as the work goes on, so valuations capture everything you built and the final account has a paper trail behind it.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> Our team has priced work and run sites on the contractor’s side. We use that to judge what a claim can honestly bear, and we only put forward what the contract and your records support.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_contractors_close_image() ); ?>" alt="Three construction project managers in Kenya on site, reviewing building plans" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Clients tell us what they value: honest advice, accurate numbers and knowing where they stand financially. That comes from <a href="https://crestcostconsultants.com/case-studies/" style="color: #000; text-decoration: underline;"><strong>50+ clients</strong> and projects worth more than <strong>KES 10.34 billion</strong></a>, including government and data-centre work.</p>
          <p class="wr-last">We don’t just calculate what your job might cost. We check the assumptions, document the changes and back the claims that deserve to be made, so the margin you priced reaches your bank account.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, placed after the opening cost-risk section as on Developers. -->
  <?php crest_results( 1, 'white' ); ?>

  <!-- First Get A Free Cost Review & Custom Quote card, matching the Developers page. -->
  <?php crest_cta( 'card', 'mailto:info@crestcostconsultants.com' ); ?>

  <!-- ==================================================================
       4. PROJECT MANAGEMENT SERVICES IN KENYA FOR CONTRACTORS
       The same design as "Project Management Services in Kenya for Property Developers" on the Developers page (it shares its styles,
       #crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside it (a stage with an odd number
       opens with one wide card); each card ends with a "Learn more" link to that service's own page, as on the Diaspora page.
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Services Offered By Quantity Surveyors <span>in Kenya for Contractors</span></h2>
        <p class="pm-sub">Every stage of a contract is a margin decision. Our tested <a href="https://crestcostconsultants.com/services" style="color:#000; text-decoration:underline;">quantity survey services in Kenya</a> help you protect each one, from tender to final payment.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project Feasibility and Cost Planning</h4>
            <p>We assess project requirements, drawings, site conditions, construction methods and cost implications to help you determine whether a project is commercially viable before committing resources. We also help establish realistic cost estimates, identify potential risks and assess the resources required to deliver the work profitably.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-feasibility-study-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-feasibility-study-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project Feasibility and Cost Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Bills of Quantities and Cost Estimations</h4>
            <p>We prepare and review Bills of Quantities, measure construction works and develop detailed cost estimates to support accurate tender pricing. We help identify omissions, assess quantities and establish realistic rates for labour, materials, plant and subcontracted works, reducing the risk of underpricing or overlooking costs.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-planning-and-budgeting-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-planning-and-budgeting-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Bills of Quantities and Cost Estimations</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Value Engineering and Cost Optimization</h4>
            <p>We assess alternative construction methods, materials, specifications and project approaches to identify opportunities to improve efficiency and reduce costs without compromising required quality, functionality or contractual obligations. This helps you manage construction costs while protecting the commercial viability of the project.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-scope-planning-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-scope-planning-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Value Engineering and Cost Optimization</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Procurement and Tender Management</h4>
            <p>We support tender preparation, pricing reviews and procurement planning. We help assess tender requirements, coordinate supplier and subcontractor quotations, compare prices, review commercial terms and plan procurement activities to secure competitive rates and align purchases with project requirements and timelines.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'contractor-selection-and-tender-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/contractor-selection-and-tender-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Procurement and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Construction project management</h4>
            <p>We work alongside your team to coordinate construction activities, consultants, subcontractors and suppliers. We help organise the work programme, monitor site operations, follow up on outstanding instructions and resolve coordination challenges that could disrupt delivery. Our support helps you maintain better control of day-to-day project activities while keeping the work aligned with contractual requirements and agreed milestones.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'construction-project-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/construction-project-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Construction project management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Project monitoring and progress reporting</h4>
            <p>We monitor construction progress, inspect completed work and document materials, workmanship and site activities at agreed stages. Our written reports, supported by photographs, give you an accurate record of what has been completed, what remains outstanding and how the project is progressing against the programme. This information helps you update your client, substantiate payment applications and address queries about project performance.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-monitoring-and-progress-reporting-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-monitoring-and-progress-reporting-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project monitoring and progress reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Project cost control and budget management</h4>
            <p>We monitor project expenditure against your tender allowances and approved budget, track labour, materials, plant and subcontractor costs, and forecast the likely final cost. We also help measure completed work and prepare and substantiate Interim Payment Applications, review certified amounts and track outstanding payments. Variations and additional work are monitored to ensure their financial implications are captured. You maintain a clearer picture of project costs, revenue, outstanding entitlements and profit margins.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-cost-control-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-cost-control-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project cost control and budget management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Project scheduling and resource management</h4>
            <p>We help develop and monitor the construction programme, taking account of work sequencing, labour requirements, plant availability, material procurement and subcontractor activities. We track progress against planned milestones, identify potential delays and assess their effect on subsequent activities. This helps you plan resources more effectively, reduce avoidable downtime and make timely decisions to keep work progressing and meet your contractual completion commitments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-scheduling-and-resource-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-scheduling-and-resource-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project scheduling and resource management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Project risk, issue and change management</h4>
            <p>We help identify project risks, document site issues and assess the cost and time implications of design changes, variations, late instructions and unforeseen conditions. We also help maintain the notices, correspondence, measurements and supporting records required to substantiate additional work and protect your contractual position. Where a project is already experiencing cost overruns, delayed payments, disputed claims or stalled work, we examine the contract and project records to establish the commercial position and identify outstanding entitlements and liabilities.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-risk-and-change-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-risk-and-change-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project risk, issue and change management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Stakeholder management and communication</h4>
            <p>We help coordinate communication between your team, the employer, consultants, subcontractors and suppliers. We establish clear reporting arrangements, track outstanding instructions and approvals, document meeting decisions and follow up on matters that could affect construction activities. This helps reduce misunderstandings, improve coordination and ensure that important project decisions and contractual communications are properly recorded.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-stakeholder-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-stakeholder-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Stakeholder management and communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Project closeout and handover services</h4>
            <p>We help coordinate the closeout process, including snagging, outstanding works, defect inspections and rectification records. During the defects liability period, we help track reported defects, document the corrective work undertaken and maintain records of outstanding obligations. This gives you a clear account of the works completed and supports an organised handover to the employer.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-closeout-and-handover-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-closeout-and-handover-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project closeout and handover services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Project completion and contract closure</h4>
            <p>We help establish whether the contractual requirements for completion have been met and identify outstanding matters that could delay contract closure. These may include completion certificates, unresolved instructions, outstanding claims, retention, contractual deductions and other obligations. We support the documentation and commercial processes needed to resolve these matters and bring your contract to an orderly close.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-completion-and-contract-closure-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-completion-and-contract-closure-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project completion and contract closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Project financial reconciliation and final reporting</h4>
            <p>We help prepare and reconcile your final account by reviewing the original contract sum, measured work, variations, provisional sums, dayworks, claims, payments, deductions and retention. We identify differences between amounts claimed, certified and paid, and organise the supporting records needed to substantiate outstanding amounts. You receive a clear account of the final contract value, payments received and amounts remaining due.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-financial-reconciliation-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-financial-reconciliation-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project financial reconciliation and final reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Post-project review and lessons learned</h4>
            <p>We compare your original tender allowances and cost estimates against actual project expenditure, final quantities, resource use and programme performance. We identify where costs differed from estimates, which activities affected profitability and where improvements could be made in procurement, pricing, resource allocation and project planning. These findings provide practical information to strengthen your future tenders and construction operations.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'post-project-review-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/post-project-review-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Post-project review and lessons learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Project documentation and records management</h4>
            <p>We help organise and maintain essential project records, including drawings, revisions, as-built drawings, site diaries, instructions, RFIs, measurement sheets, delivery notes, payment applications, payment certificates, variation records, claims correspondence and warranties. A well-maintained project record makes it easier to substantiate payments, support claims, reconcile final accounts, respond to contractual queries and retrieve important information when needed.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-documentation-and-records-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-documentation-and-records-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project documentation and records management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. SELF-DRIVEN QUANTITY SURVEYOR IN KENYA: WHAT PEOPLE WHO HANDED OVER THE COMMERCIAL SIDE SAY
       The same design as the client quotes on the Developers page (it shares their styles and slider, #crest-say): the title and its line,
       then one quote at a time on a Deep panel, who said it under the last; then the closing line centred, as on the Our Story page.
       The Construction Phase Control figures and the Get A Free Cost Review & Custom Quote card follow it.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">Construction Project Managers in Kenya: <span>What People Who Handed Over the Commercial Side Say</span></h2>
        <p class="rv-sub">For a contractor, the commercial side of a job is where margin is won or lost. These are the words of people who handed it over.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I used to send him work and I didn’t even have to chase him. He was very self-driven.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He kept his composure and he represented me well. He also did a very good job.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“When I’m overwhelmed, I call him to help.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He’s very disciplined, he’s flexible and open-minded.”</p></blockquote><figcaption>Owner of a quantity surveying firm, who employed Crest Cost Consultants’ lead QS early in his career</figcaption></figure>
        </div>
      </div>
      <div class="os-ask">
        <p>You don’t have time to supervise your quantity surveyor, and you shouldn’t need to. Tell us what you’re pricing, building or waiting to be paid for, and we’ll tell you where we’d start.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, right under the closing line of the quotes ("You don't have time to supervise your
       quantity surveyor..."), with the Get A Free Cost Review & Custom Quote card after it in place of that line's own buttons. -->
  <?php crest_results( 3, 'paper' ); ?>

  <!-- Get A Free Cost Review & Custom Quote, in the quieter line treatment as on Developers. -->
  <?php crest_cta( 'line', 'mailto:info@crestcostconsultants.com' ); ?>

  <!-- ==================================================================
       6. FREE QUANTITY SURVEYOR CONSULTATION IN KENYA FOR CONTRACTORS: AT OUR OFFICE OR ON YOUR SITE
       The same design as "FREE Quantity Survey Consultation for Developers in Kenya" on the Developers page (it shares its styles,
       #crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking to; what the call leaves you
       with as eight numbered points on a White panel; why before you submit or sign, and who the call is for; then how it works, read down
       one column, beside the call panel.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Free Project Cost Consultation in Kenya for Contractors: <span>At Our Office or on Your Site</span></h2>
        <p class="cs-sub">Direct, practical and free: 90 minutes to 2 hours with the lead quantity surveyor at Crest Cost Consultants, before the next valuation, claim or final account.</p>
        <p class="cs-sub">Meet at our office at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi with parking for visitors. The premises are also friendly for people with disabilities. For a live project, the second meeting is often on site anyway.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time, we’re offering a free, no-obligation cost and margin call, worth KES 60, 000 so you know where your job stands before you submit a tender, sign a subcontract or raise your next certificate. Whether you’re pricing a tender, just awarded, mid-project with variations piling up, or heading into the final account, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Your call is led by QS Stephen Mwangi, Lead QS and founder of Crest Cost Consultants, in person at our Nairobi office or by video. He has worked on projects worth KES 10.34 billion, across residential, commercial, industrial and government work, and data centres delivered from start to finish. You are not handed to a junior. The person who reads your numbers is the person who signs them.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what is being paid, from first sketch to final account. For a contractor, that means protecting your margin from tender to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A rate and margin check for your job.</p><p>Your tender or live rates are measured against current Nairobi rates, with assumptions written down. A tender is a price before the quantities are remeasured, so the check shows where it could hold and where it could slip. A job won at KES [X] per sqm when the work as drawn needs closer to KES [Y] is a margin problem found at tender, not at month four.</p></li>
          <li><p class="dc-name">A cash-flow read.</p><p>Month by month: when you are most out of pocket, how late certificates, retention and supplier credit affect you, and when payment actually reaches you.</p></li>
          <li><p class="dc-name">Where you are on the map of a build.</p><p>The six stages, and which money is still recoverable at yours.</p></li>
          <li><p class="dc-name">The margin leaks.</p><p>The three expensive mistakes made at tender, and the five little-known places contractors lose money from pricing to final account, with the two that matter most for yours.</p></li>
          <li><p class="dc-name">A spot check of one document.</p><p>Bring a tender price, interim certificate, variation or subcontractor account. We compare a sample of lines with current Nairobi rates and tell you what is underpriced, unclaimed or likely to be challenged before you submit it.</p></li>
          <li><p class="dc-name">A savings and recovery shortlist.</p><p>Two or three alternatives you can propose to the client with the same function and look at lower cost, and the variations or claims worth recording now. We never trade structure for savings.</p></li>
          <li><p class="dc-name">A buying and subcontracting recommendation.</p><p>Supply-only or supply-and-fix, subcontract or direct labour, and when to order, matched to your cash flow and programme.</p></li>
          <li><p class="dc-name">A one-page summary and a [12]-point contractor margin-control checklist, to use on every site and in every client meeting.</p></li>
        </ol>
      </div>

      <!-- why before you submit or sign, and who the call is for -->
      <div class="dc-fit">
        <p class="cs-why"><strong>Why before you submit or sign:</strong> most of a job’s margin is decided at tender, and a rate that is too low stays low after award. Variations and claims also tend to have notice deadlines in the contract, so waiting can cost you the money.</p>
        <p class="dc-for">This call is for you if you are a contractor pricing a tender, newly awarded, or running a job where variations, certificates or the final account are still open. It is not for you if you want a claim padded, or a stamp on numbers we haven’t checked. We also don’t certify structural safety.</p>
      </div>

      <!-- how it works, read down one column; the call panel stays in view beside it -->
      <div class="dc-more">
        <div class="dc-how">
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p>You don’t need to be ready or have everything in order. Tell us briefly about your job and choose how you’d like to meet: at our office, by video, or on site. Bring the tender documents or BOQ, the contract sum and programme, and, if you have one, a certificate, variation or subcontractor account. Working outside Nairobi? Video works from anywhere. Just mention your location on the form, and we’ll set a time that suits you.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><div class="dc-how__text"><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site agent or foreman you trust, mention them on the form. We’ll agree a time with them to meet on site, and you join by video if you can’t be there, so we walk the work together and you can ask questions live.</p><p>If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p>Not the only one deciding? Add the name and role of the other person on the form (a co-director, finance manager, site agent or quantity surveyor). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
        </div>
        <div class="cs-talk">
          <p>Want to talk before you submit?</p>
          <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903141</a> or chat with us now on <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       7. PROJECT MANAGERS IN KENYA WHO UNDERSTAND THE CONTRACTOR'S SIDE OF THE CONTRACT
       The same design as "Project Managers in Kenya Who Protect Developers..." on the Developers page (it shares its styles, #crest-edge):
       a Deep band, the title centred and its line, the three opening paragraphs in a readable column, the six points as numbered rows
       (04-06 opening with the Lime "Show More" button), then the closing statement, centred.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Project Managers in Kenya Who Understand <span>the Contractor’s Side of the Contract</span></h2>
        <p class="eg-sub">Crest Cost Consultants keeps your whole commercial picture in one pair of hands, from tender to final account.</p>
      </div>
      <div class="eg-intro">
        <p>On a contract, everyone sees a slice. The client’s QS sees the numbers and can miss what the site is actually doing. The project manager sees the programme and can miss what the changes are doing to your cost. The client sees the building and rarely sees your cash flow. Almost nobody is watching your margin, and that’s where it disappears.</p>
        <p>Crest Cost Consultants fills that gap. Our team has worked on the contractor’s side, priced work and run live sites, so we read a valuation the way you do. We also know that a contract is a chain: the drawings set the quantities, the quantities set your tender price, your tender price sets your margin, the certificates set your cash flow, and the final account decides whether you made money. Every link ends in your bank account.</p>
        <p>That’s why we don’t treat your contract as a document to be completed. We treat it as your crews, materials and cash turning into certified payments, and we watch that conversion closely.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Tenders Checked Before You Submit</h3>
            <div class="eg-body">
              <p>By the time you’ve signed, the margin is mostly decided. We check your quantities and rates at the tender stage, while a missing item or an out-of-date rate can still be fixed. You find the gap before it comes out of your profit.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Site Judgement</h3>
            <div class="eg-body">
              <p>A number can look right on paper and make no sense on a site. Our team members have run sites themselves, so we check whether the sums match what your crews actually face. You get someone who understands why a job took the time it did.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Instruction Recorded</h3>
            <div class="eg-body">
              <p>Work done on a verbal instruction is the hardest to get paid for. We log site instructions, changes and extra work as they happen, so a variation is never dismissed as “in the original scope” with nothing to answer it.</p>
            </div>
          </li>
      </ol>
      <!-- rows 04-06 and the closing statement: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="4">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Margin leaks through small errors nobody caught: a short quantity, a rate from last year, a valuation that missed a stage. We check, recheck and interrogate before anything goes to the client, so the figures you argue from have been taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">A Second Opinion Before You Sign Off</h3>
            <div class="eg-body">
              <p>When the client’s side interprets what’s payable and what’s changed, you need an independent view. We assess quantities, valuations, claims and the final account before you accept a deduction or sign a settlement.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">One Firm from Tender to Final Account</h3>
            <div class="eg-body">
              <p>Tender checking, measurement, valuations, variations, claims and the final account sit with Crest Cost Consultants. You stop piecing the commercial picture together from five people’s notes.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We’d rather tell you a claim won’t stand today than let you find out when the client’s QS does. That also means telling you when a quantity is short or your records have a gap. Independent quantity surveying means making the real numbers of a contract visible, so the margin you priced is the margin you bank.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, just above the contractor-fit section. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>

  <!-- Second Get A Free Cost Review & Custom Quote card, matching the Developers page. -->
  <?php crest_cta( 'card', 'mailto:info@crestcostconsultants.com' ); ?>

  <!-- ==================================================================
       8. QUANTITY SURVEYORS IN KENYA FOR CONTRACTORS WHOSE MARGIN IS ON THE LINE
       The same design as "Quantity Surveyors in Kenya for Developers Who Can't Afford a Cost Surprise" on the Developers page (it shares its
       styles and scroll motion, #crest-fit): seven views read down the page, each title centred above a photo with its words on a Paper
       panel overlapping it, sides alternating. The photos are set in crest_contractors_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_contractors_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Quantity Surveyors in Kenya for Contractors <span>Whose Margin Is on the Line</span></h2>
        <p class="wk-sub">Crest Cost Consultants isn’t the right quantity surveyor for every contractor. Here are the <a href="https://crestcostconsultants.com/sectors" style="color:#000;text-decoration:underline;">sectors and projects</a> where we do our best work, so you can tell in a minute whether we fit your job.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You’re pricing a tender</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['tender'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The quantities came from the client, the deadline is close and a short item comes straight out of your profit. A 1% error on a KES 50 million contract is KES 500,000. Crest Cost Consultants checks your quantities and rates before you submit, so you find the gap while it’s still cheap to fix.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re mid-contract and the valuations don’t match the site</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midcontract'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The certificate values less than you built. An instruction was given on site and never written down. You need someone to measure what’s there, tie it to the instructions behind it and rebuild the valuation, while your crews and suppliers wait to be paid.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You build for government and payment is slow</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['government'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Reports show 176 affordable-housing projects stalled while contractors waited for payment, and one roads agency incurred KES 8.2 billion in penalties on late payments. Some contracts give you as little as 28 days to give notice of a claim. We track your notice dates and payment history, so delay doesn’t quietly cost you the claim.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your final account won’t close</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['final'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The building is handed over, but retention is held, items are re-measured and the conversation drags on. We go through your records, measurements and contract, and set out a position you can negotiate from, before you give in out of fatigue.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re a specialist or subcontractor</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['specialist'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Mechanical, electrical, plumbing and fire protection (MEPFP) work gets priced inside someone else’s package, and your scope disappears into it. We measure and value your package separately and show what’s yours.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The contractors we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>They keep records, price honestly and want claims that hold up. They’d rather hear “this one won’t stand” from us than from the client’s QS, and they follow the agreed contract steps so problems get fixed while they’re small. Whether it’s your first big contract or your fifteenth, that’s the standard <a href="https://crestcostconsultants.com/" style="color: #000000; text-decoration: underline;">Crest Cost Consultants</a> is built around.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we’re not for</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['not'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We won’t build a claim the contract doesn’t support, or pad a valuation. If that’s the help you want, we’re the wrong firm, and good clients prefer it that way. If we already act for the owner on your project, we’ll tell you before you share anything.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       10. QUANTITY SURVEYOR OPTIONS IN KENYA FOR CONTRACTORS: COMPARE BEFORE YOU SIGN THE NEXT CONTRACT
       The same design as the comparison on the Developers page (it shares its styles and "Read more" button, #crest-compare).
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Quantity Surveyor Options in Kenya for Contractors: <span>Compare Before You Sign the Next Contract</span></h2>
        <p class="cp-sub">See what each way of handling the commercial side protects, and what it leaves exposed.</p>
        <p class="cp-sub">The question isn’t whether you can run a contract without a quantity surveyor. Most contractors do. It’s what you’re exposed to when the valuation, the variation and the final account are all argued by someone else’s paperwork.</p>
      </div>
      <div class="cp-table" id="cp-table">
        <table>
          <thead>
            <tr>
              <th scope="col">Option</th>
              <th scope="col">What you gain</th>
              <th scope="col">What stays exposed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Do it yourself: site agent or office staff measure and claim</th>
              <td data-label="What you gain">No extra fee, and you know the site better than anyone</td>
              <td data-label="What stays exposed">Measurement, valuations and claims land on top of running the job, and notice deadlines slip because the site always comes first</td>
            </tr>
            <tr>
              <th scope="row">Rely on the client’s QS to measure fairly</th>
              <td data-label="What you gain">No extra cost and one process</td>
              <td data-label="What stays exposed">Their job is to protect the client’s budget, so nobody on the other side is checking whether your valuation captured everything</td>
            </tr>
            <tr>
              <th scope="row">Employ a full-time QS</th>
              <td data-label="What you gain">Always available and knows your business</td>
              <td data-label="What stays exposed">A salary through quiet months, one person’s blind spots, and no independent second check on a large claim or final account</td>
            </tr>
            <tr>
              <th scope="row">Call a QS only after a dispute starts</th>
              <td data-label="What you gain">Help when the trouble is obvious</td>
              <td data-label="What stays exposed">Your records are already thin, notice windows (as short as 28 days under FIDIC-style conditions) may have passed, and the claim is rebuilt from memory and WhatsApp messages</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest QS, or one who isn’t registered</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy or a claim that holds, and an unregistered QS can’t stand in a court of law as the QS on your contract</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from tender stage</th>
              <td data-label="What you gain">Your tender checked before you submit, instructions recorded as they happen, valuations measured against the site and claims built on the contract and your records</td>
              <td data-label="What stays exposed">It takes a deliberate decision before you sign, and we’ll sometimes tell you a claim won’t stand</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">A 1% quantity error on a KES 50 million contract is KES 500,000 out of your margin, and it’s the cheapest mistake to catch before you submit. The most expensive item on a contract isn’t always the biggest. <span>Sometimes it’s the instruction nobody wrote down.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       11. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO HELP CONTRACTORS FINISH WITH THEIR MARGIN INTACT
       The same design as "...Who Help You Finish with Your Margin Intact" on the Developers page (it shares its styles, #crest-win):
       the opening line and the lead-in across the top; the points beside the photo (crest_contractors_win_image() in functions.php);
       then the closing statement.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers in Kenya Who Help Contractors Finish with Their Margin Intact</h2>
      <p class="wn-sub">Crest Cost Consultants gives you what contractors rarely have mid-job: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. They stop wondering whether the job is running them or whether they’re still in control.</p>
          <p class="wn-lead">On a contract, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you priced, what you’ve built, what’s been valued, what’s been certified, what’s been paid and what’s being held.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Every site instruction is on paper before the work is done, so nobody can call it “in the original scope” later.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can see where a valuation fell short of the site and why, while there’s still time to correct it.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can run three sites at once without the commercial side sitting in your head at night.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_contractors_win_image() ); ?>" alt="An industrial plot before construction, and the finished building after" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">When the job closes, you can look back knowing every instruction was recorded, every variation was priced and the final account was settled on evidence, not on who gave up first.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       12. QUANTITY SURVEYOR IN KENYA WHO STARTED ON THE CONTRACTOR'S SIDE
       The same design as the founder section on the Diaspora page (it shares its styles, #crest-founder): a faint photo behind the white,
       one wide reading column, the later paragraphs opening with the "Show More" button, the closing line large in Teal Dark; the
       "Learn More About Us" link to the About Us page under the paragraphs.
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyor in Kenya <span>Who Started on the Contractor’s Side</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder of Crest Cost Consultants, who has priced the work, run the site and waited for the valuation.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi first heard about quantity surveying in high school, through his brother. School fees ruled out his first plan, aviation, and construction pulled him in. He began practising in 2018 while still at campus, working for a contractor.</p>
          <p>That’s where the profession got its depth. He worked on a high-stakes office remodel at Equity’s Upper Hill headquarters, where the workmanship had to be top notch. During COVID he ran both the QS work and the site for Absa’s Rongai branch, part of the Barclays-to-Absa changeover, on his own. Then a petrol station project at Mai Mahiu stalled, and he asked to be sent. He wasn’t sure he could fix it. It was meant to take two months and took about five, with everyone else in the Nairobi office and him alone on the ground. He came out understanding a petrol station from start to finish. In his words, it baptised him with fire.</p>
          <div class="wh-more" id="fd-more">
          <p>That experience is why he runs <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> the way he does. He saw how a valuation gets built down, how a variation gets disputed and how a claim gets read. He also learned what accountability means when the buck stops with you. Behind every contract are crews who need paying, suppliers who need paying and a business riding on the margin.</p>
          <p>He also saw what contractors put up with in traditional practices: outdated tools, copy-and-paste estimates, slow bureaucracy and a consultant who’s hard to reach. So Crest Cost Consultants is a lean team. Anyone we employ reports directly to the lead QS. We treat every contract as its own, put accuracy and financial integrity first and are building towards a more transparent, technology-led way to track cost and progress. The firm has now worked with 50+ clients on projects worth more than KES 10.34 billion.</p>
          <p>That belief goes beyond the job. We’ve supported community projects, including an access road and perimeter upgrade for an estate in Ruaka.</p>
          <p class="fd-close">We’re not just helping people put up buildings. We’re helping the people who build them get paid for the work they did.</p>
          </div>
          <a class="fd-about-cta" href="https://crestcostconsultants.com/about-us/">
            <span>Learn More About Us</span>
            <span class="fd-about-cta__go" aria-hidden="true">
              <svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </span>
          </a>
        </div>
        <button class="wh-toggle fd-toggle" type="button" aria-expanded="false" aria-controls="fd-more" data-more="Show More" data-less="Show less" hidden><span class="fd-toggle__label">Show More</span><i aria-hidden="true"></i></button>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. PROJECT MANAGERS IN KENYA WHO GUARANTEE THEIR WORK TO CONTRACTORS
       The same design as the Cost Certainty Guarantee on the Diaspora and Developers pages (it shares its styles, #crest-guarantee): on Paper,
       the shield seal, the title centred, the line under it, the question in bold, then the paragraph; "How We Work to Protect Your
       Margin" on a Deep panel with the six ways in two columns and the line on what small errors cost under them; then "Why Starting
       Early Matters" as the closing, centred.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Project Managers in Kenya <span>Who Guarantee Their Work to Contractors</span></h2>
        <p class="gt-intro">Our Cost Certainty Guarantee: we hunt for what’s owed on your contract, and nothing changes in your valuation, claim or final account without you knowing why.</p>
        <p class="gt-lead">What if you could start a contract knowing someone was checking, every month, that everything you built was measured, valued and on paper?</p>
        <p>That’s the thinking behind the Crest Cost Consultants Cost Certainty Guarantee. It comes from working with 50+ clients, and from a lead QS who has stood on the contractor’s side of the contract.</p>
      </div>
      <!-- how we protect your margin: a Deep panel, the heading and paragraph across the top, the six ways in two columns, then what small errors cost -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">How We Work to Protect Your Margin</h3>
          <p>Involve us from tender stage, and we use every appropriate tool within our scope to help you recover what you’re owed. Here’s what that means in practice:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking your quantities and rates against the drawings and today’s prices before you submit</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing subcontractor and supplier quotes line by line</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring the work on site against what the valuation says</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation and instruction as it happens</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Building extension-of-time and cost claims on the contract and your records</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Preparing the final account and chasing retention release</span></li>
        </ul>
        <p class="gt-after">Small errors cost real money. Wrong quantities are often worth 0.5% to 1% of a contract each. On a KES 50 million contract, a single 1% slip is KES 500,000 off your margin.</p>
      </div>
      <!-- why starting early matters: centred under its own heading -->
      <div class="gt-close">
        <h3 class="gt-close__head">Why Starting Early Matters</h3>
        <p>By the time a dispute starts, the records are thin. Some contracts give as little as 28 days to give notice of a claim, and the clock runs whether or not anyone is watching it. Bring us in at tender stage and the paper trail builds as the work does. Bring us in after the account has stalled, and we rebuild from memory and WhatsApp messages. We can still help, but you’ll have less to work with.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       14. OUR UNCONDITIONAL PROMISE, OUR CONDITIONAL PROMISE, IF THINGS STILL GO WRONG, GUARANTEED ACCOUNTABILITY
       The same design as the promises on the Diaspora and Developers pages (it shares its styles and "Read more" buttons, #crest-sides):
       the two promises one under the other, the later lines of each opening with its round button; "If Things Still Go Wrong" as a centred
       heading over its paragraph; "Guaranteed Accountability..." on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise to You</h3>
          <div class="gs-body">
            <p>Things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li>You’ll know where your money is, from what’s built to what’s valued, certified, paid and held, as the contract develops.</li>
              <li>You’ll hear about every change, why it happened and what it does to your position.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <p><strong class="gs-lede">You’ll hear the truth, even when it’s inconvenient.</strong> If a quantity is short, if your records have a gap or if a claim won’t stand, we’ll tell you before the client’s QS does.</p>
              <p>We won’t build a claim the contract doesn’t support, or pad a valuation. A claim that falls apart costs you credibility on the next one.</p>
              <p>If we already act for the owner on your project, we’ll tell you before you share anything.</p>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent gaps. <b>No</b> pretending a weak claim is strong.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Contract Dispute-Free</h3>
          <div class="gs-body">
            <p class="gs-point">We’ll do our part. A dispute-free contract also needs yours.</p>
            <p>That means:</p>
            <ul class="gs-ifs">
              <li>Keeping site records, such as instructions, daywork sheets, delivery notes and photos.</li>
              <li>Giving notices within the time the contract allows, and telling us the day an instruction arrives, not at the end of the job.</li>
              <li>Following the agreed contract steps, and not agreeing changes on site without them being written down.</li>
              <li>Giving us the documents and decisions we ask for, on time.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When you do, Crest Cost Consultants actively manages the commercial side of your contract to reduce what leads to disputes. We spot problems early, document every decision, assess claims fairly and keep your financial position visible. Preventing a dispute is far better than winning one later.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">If Things Still Go Wrong</h3>
        <p class="gs-point">What we promise, and what stands behind it.</p>
        <p>Designs change. Sites throw up surprises. Clients dispute valuations. We’ll never promise a claim will be paid. We promise you’ll understand why, and that it was built properly. If a genuine dispute arises despite proper contract management, we’ll aim for a fair, documented and amicable settlement before it escalates. Our work is also backed by Professional Indemnity Insurance, so there’s protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">Guaranteed Accountability, Not a Promise That Nothing Changes</h3>
        <p>It’s a promise that nothing changes in your money without you knowing why.</p>
        <p>Start at tender stage, and we work to protect the margin you priced.</p>
        <p>Stay with us, and you’ll know where every shilling of your contract stands.</p>
        <p>Keep your records and follow the contract, and we’ll do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Quantity.</span> <span>Record the Instruction.</span> <span>Prove the Claim.</span> <span>Protect the Margin.</span></p>
      </div>
    </div>
  </section>

  <!-- Contractors FAQ section: uses the established Property Developers FAQ layout and shared fq-* styling. -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About Our <span>Quantity Survey Services for Contractors in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do for a contractor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the commercial side of your contract. Crest Cost Consultants checks your tender quantities and rates, measures work done, prepares valuations, records variations and instructions, builds claims and closes the final account. You keep running the site, and the numbers get the same attention.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">Can you check my tender before I submit?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>Yes. We measure from the drawings, test your quantities and rates against today’s prices and compare subcontractor and supplier quotes. Short quantities are the quietest way to lose margin, and wrong quantities are often worth 0.5% to 1% of a contract each. On a KES 50 million contract, a single 1% slip is KES 500,000 off your profit. Finding it before you submit costs very little, and finding it after you’ve signed costs a lot.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">The client already has a quantity surveyor. Do I still need one?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>The client’s QS protects the client’s budget, and that’s their job. Nobody on that side is checking whether your valuation captured everything you built. We’re the second pair of eyes on your side of the table.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">How much does it cost, and is it worth it?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>After the free consultation, we send a written proposal with the scope and the fee, and payments are made in stages. That way you know the cost before you commit. Whether it’s worth it depends on your contract, so we’ll tell you on the call whether we think we’d recover more than we cost, and if we don’t, we’ll say so.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">How do I make sure I’m paid for everything I’ve built?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>Measure the work against the site each month, tie it to the instructions behind it and compare it to the certificate. When the valuation falls short, you want to see why, and whether it’s a measurement gap, a missing instruction or a deduction. Crest Cost Consultants does that monthly, so the gap shows up while it can still be corrected.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">What should I do when the client gives an instruction on site?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Write it down the same day: the date, who gave it, what changed, where, and any effect on time or cost. Then confirm it to them in writing, by email or WhatsApp. Work done on a verbal instruction is the hardest to get paid for, because the client’s side can call it “in the original scope”. We help you set up a simple log and price each instruction as it happens.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">How do I know whether something is a valid variation?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>We compare it with the contract, the drawings and the Bill of Quantities. Was it already in the original scope? Was it instructed by someone with authority? Has the quantity and rate been priced fairly? A variation that passes those tests is much harder to dispute, and one that doesn’t is better to find out about before you build it.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">How long do I have to give notice of a claim?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>It depends on your contract. Some give as little as 28 days under FIDIC-style conditions, and the clock runs from the event, not from when you notice it. Check your contract for the exact wording, and give notice early. If you’re unsure, bring us the contract and we’ll tell you which windows are still open.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Can you help me claim for extension of time and delay costs?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Yes. We review your contract and site records to establish what caused the delay, whether it falls on you or the client and what it cost. We then build the claim on that evidence. If the records don’t support it, we’ll tell you before you submit, not after the client’s side finds the gap.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">The client’s quantity surveyor cut my valuation. What now?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Ask for their measurements and the basis for each deduction, then compare them to yours. We re-measure the disputed items against the site and the contract, and set out what’s owed and why. Often the gap comes down to a few items, and the evidence settles it.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">The client is paying late. What can I do?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Check your contract for interest on late payment and any right to suspend. Your records need to show when each valuation was submitted, certified and paid. We put those numbers and dates in order. Legal action goes through an advocate, and an accurate payment history is the first thing they’ll need.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">I build for the government and payment drags on. Is there anything I can do?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>We can’t make the payment arrive, but we can protect the claim while you wait. Reports show 176 affordable-housing projects stalled as contractors awaited payment, and one roads agency incurred KES 8.2 billion in penalties on late payments. We track your notice dates, certificates and payment history, so delay doesn’t quietly cost you the claim.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">My final account won’t close and retention is being held. Where do I start?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>Pull together the contract, every valuation and certificate, your instruction log and the latest measurements. We go through them, reconcile what’s been measured, valued and paid and set out a position you can negotiate from. That’s better than giving in because the conversation dragged on.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">Will you ever act for the owner on my project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>If we already act for the owner on your project, we’ll tell you before you share anything. We won’t act for both sides of the same contract.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">Will you support every claim I want to make?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>No. We build claims on what the contract and your records support, and we’ll tell you honestly when one won’t stand. It protects your credibility on the claims that should be paid.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q16" aria-controls="fq-a16" aria-expanded="false"><span class="fq-num">16.</span><span class="fq-text">Who is responsible for structural safety on my site?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a16" role="region" aria-labelledby="fq-q16"><div class="fq-in">
            <p>It’s shared between the structural engineer, the contractor, the consultants and the client. A quantity surveyor doesn’t certify structure. What Crest Cost Consultants does is make sure the paperwork shows what was designed, instructed, inspected and paid for. Under the National Building Code 2024, professional bodies say every member of the development team is accountable, and after a collapse, the contractor is in the room.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q17" aria-controls="fq-a17" aria-expanded="false"><span class="fq-num">17.</span><span class="fq-text">What is the Cost Certainty Guarantee for contractors?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a17" role="region" aria-labelledby="fq-q17"><div class="fq-in">
            <p>We use every tool within our scope to help you recover what you’re owed. You’ll always know where your contract stands, and we’ll tell you the truth even when it’s inconvenient. We can’t promise a claim will be paid, only that it will be built properly. A dispute-free contract also needs you to keep site records, give notices on time and follow the agreed contract steps. The 7%-10% average saving we quote on owner projects doesn’t apply here, because it comes from challenging contractor rates.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q18" aria-controls="fq-a18" aria-expanded="false"><span class="fq-num">18.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a18" role="region" aria-labelledby="fq-q18"><div class="fq-in">
            <p>Check registration with the Board of Registration of Architects and Quantity Surveyors of Kenya, a valid practising licence and professional indemnity insurance. Ask how they verify quantities, record instructions and handle claims. Ask us for ours; we expect you to.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q19" aria-controls="fq-a19" aria-expanded="false"><span class="fq-num">19.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a contracting job, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a19" role="region" aria-labelledby="fq-q19"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on the size of your contracts, project complexity, duration and level of professional involvement required. Whether you are undertaking building works, civil engineering, infrastructure, commercial developments or specialised construction projects, each contract presents distinct commercial and delivery challenges.</p>
            <p>Quantity surveying covers tender pricing, Bills of Quantities, cost planning, procurement advice, subcontractor valuation, interim payment applications, variation assessments, claims preparation and cost control. Project management covers programme planning, site coordination, resource management, subcontractor supervision, progress monitoring, risk management and overall contract delivery.</p>
            <p>We encourage contractors to view these professional services as an investment in protecting contract profitability, cash flow and delivery commitments. Proper oversight helps reduce exposure to underpriced tenders, inaccurate quantities, uncontrolled expenditure, delayed payments, uncosted variations and contractual disputes.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the contract requirements, review the available documentation and establish the scope and level of involvement required. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your contracts and how we can help protect your commercial interests from tender stage through completion.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q20" aria-controls="fq-a20" aria-expanded="false"><span class="fq-num">20.</span><span class="fq-text">How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a20" role="region" aria-labelledby="fq-q20"><div class="fq-in">
            <p>Book a free consultation with Crest Cost Consultants. Come to our office at Royal Offices, 4th Floor, Room 49, Mogotio, or meet on your site. Bring your tender or Bill of Quantities, your latest valuation and any instruction you’ve received, even if it’s only a WhatsApp message. It’s free within Nairobi. For anywhere else, we’ll explain any costs before you agree to anytime.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Homepage section copied verbatim: Quantity Surveying in Kenya: Resources. -->
<section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Quantity Surveying in Kenya: <span>Resources</span></h2>
        <p class="rs-sub">Know what your project should cost before you commit to it. Plain-English tools and advice from our quantity surveyors and project managers, so you can ask the right questions of your contractor, your architect and your budget.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and News</h3>
          <p>Read the latest from our QS team: construction cost trends, new building rules and what they mean for your budget. We explain them in plain language, with the source and the date.</p>
          <?php crest_resource_more( 'blog', 'Blog and News' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Step-by-step roadmaps for building a home, running a development, fitting out an office or managing a contractor. Each one tells you what to check, what to ask and what to put in writing before you pay.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work out a rough budget, a cash-flow plan or your likely cost per square metre in minutes. They give you a starting range, not a quote, so you can decide whether a project is worth taking further.</p>
          <?php crest_resource_more( 'calculators', 'Calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Quick answers to the questions clients ask us most: what a Bill of Quantities is, how a valuation works, what a variation means and when to call a QS. Search the term and get the answer in a few lines.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base' ); ?>
        </div>
        <!-- DRAFT wording for the five resources below: change any line -->
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction Index</h3>
          <p>Follow how material, labour and plant prices are moving in Kenya, so you can see how today&rsquo;s costs compare with the rates in your budget or Bill of Quantities.</p>
          <?php crest_resource_more( 'index', 'Construction Index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project Cost Review</h3>
          <p>Send us your budget, BoQ or contractor&rsquo;s quotation. We will tell you where the numbers hold up, where they do not, and what to ask before you commit.</p>
          <?php crest_resource_more( 'review', 'Project Cost Review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Straight answers to what people ask before hiring a quantity surveyor: what it costs, when to bring one in and how we work alongside your architect and contractor.</p>
          <?php crest_resource_more( 'faqs', 'FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team that puts accuracy and honesty first. We look for quantity surveyors, project managers and graduates who want to learn the work properly, on real projects.</p>
          <?php crest_resource_more( 'careers', 'Careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Short sessions and notes for quantity surveyors, engineers and other built-environment professionals on measurement, cost control and contract practice.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

</main>

  <!-- ==================================================================
       THE BOOKING POP-UP: every "Book Free Project Cost Review" button opens it (script.js). It holds the same card as the hero:
       the offer, its four points, the company logos and the form. Without script.js the buttons simply go to the hero form.
       ================================================================== -->
  <div class="pp-pop" id="crest-pop" role="dialog" aria-modal="true" aria-labelledby="pp-offer-title" aria-hidden="true" hidden>
    <div class="pp-panel">
      <button class="pp-close" type="button" aria-label="Close" title="Close"><span aria-hidden="true"></span></button>
      <div class="ch-side">
        <div class="ch-offer">
          <h2 class="ch-offer__title" id="pp-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
          <ul class="ch-offer__points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
          </ul>
          <?php crest_reviewed_logos(); ?>
        </div>
        <?php crest_hero_form( 'pop' ); ?>
      </div>
    </div>
  </div>
<?php
get_footer();
