<?php
/**
 * Developers page (/developers/).
 * Used automatically for the page whose URL slug is "developers" (see crest_child_page_files() in functions.php).
 *
 * The first sections are copies of the home page's (front.php), as on the Diaspora page: the hero, then "Companies We Have Worked With",
 * the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. They share the home page's styles and scripts,
 * and the same lists in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()),
 * so a logo or figure changed there changes here too. The hero's headline, line and points are this page's own.
 * Then "Reputable Project Managers in Kenya for Developers", "Quantity Surveyors in Kenya Who Know Why Developments Stall" and
 * "Project Management Services in Kenya for Property Developers" (in the design of the Diaspora page's #crest-abroad, #crest-wrong
 * and #crest-pm), then the client quotes (#crest-say), the free consultation (#crest-consult), the numbered rows (#crest-edge)
 * and the views with photos (#crest-fit), the quotes again (#crest-say-again), the comparison (#crest-compare) and "Finish with
 * Their Margin Intact" (#crest-win), the founder (#crest-founder), the guarantee (#crest-guarantee) and the promises
 * (#crest-sides) and the questions developers ask (#crest-faq), as on the Diaspora page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Developers page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors in Kenya for Developers | Crest Cost';
$crest_seo_desc  = 'Protect your development returns with quantity surveying and project management for developers in Kenya. Book your free project feasibility review.';
$crest_seo_keys  = 'Quantity surveyors in Kenya for developers, Quantity surveyors for property developers in Kenya, Construction project managers for developers in Kenya, Construction project management in Kenya, Construction cost management for developers, Quantity surveying services for property developers, Construction cost planning for developers';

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
      "@id": "https://crestcostconsultants.com/developers/#webpage",
      "url": "https://crestcostconsultants.com/developers/",
      "name": "Quantity Surveyors in Kenya for Developers | Crest Cost",
      "headline": "Quantity Surveyors in Kenya for Property Developers",
      "description": "Protect your development returns with quantity surveying and project management for developers in Kenya. Book your free project feasibility review.",
      "datePublished": "2026-11-30",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/developers/#property-development-quantity-surveying-service"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/developers/#primaryimage"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/developers/#primaryimage"
      },
      "thumbnailUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/developers/#breadcrumb"
      },
      "inLanguage": "en-KE",
      "audience": {
        "@type": "BusinessAudience",
        "audienceType": "Property developers, co-developers, financiers and project teams"
      },
      "potentialAction": [
        {
          "@type": "ReadAction",
          "target": [
            "https://crestcostconsultants.com/developers/"
          ]
        }
      ]
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/developers/#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png",
      "width": 1000,
      "height": 500,
      "caption": "Property development journey from a bare plot to a completed apartment development",
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/developers/#breadcrumb",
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
          "name": "Developers",
          "item": "https://crestcostconsultants.com/developers/"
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
          "@id": "https://crestcostconsultants.com/developers/#webpage"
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
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management practice. The team supports property developers with feasibility and cost planning, project management, bills of quantities and cost estimation, value engineering, tender and procurement, construction project management, contract administration, final accounts, forensic audit and dispute support.",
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
      "@id": "https://crestcostconsultants.com/developers/#property-development-quantity-surveying-service",
      "name": "Quantity Surveying and Construction Project Management for Property Developers",
      "description": "Quantity surveying and construction project management support for property developers, co-developers, financiers and project teams in Kenya. The services described on this page include feasibility and cost planning, project management, bills of quantities and cost estimation, value engineering, tender and procurement, construction project management, contract administration and final accounts, and forensic audit and dispute support.",
      "serviceType": [
        "Feasibility and cost planning",
        "Project management",
        "Bills of Quantities and cost estimation",
        "Value engineering",
        "Tender and procurement management",
        "Construction project management",
        "Contract administration and final accounts",
        "Forensic audit and dispute support"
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
        "audienceType": "Property developers, co-developers, financiers and project teams"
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
<main id="content" class="crest-page crest-developers">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">in</span></span> <span class="w"><span style="--i:3">Kenya</span></span> <span class="w"><span style="--i:4" class="ch-key">for</span></span></span> <span class="ln"><span class="w"><span style="--i:5">Developers</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Quantity surveyors in Kenya for developers, co-developers, financiers and project teams. We’re all about cost clarity, numbers that make sense, and a development you know is feasible before you commit to a contractor.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average saving on project cost when we start early.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know whether it works before you commit capital.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No variation and no payment certificate goes unchecked.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A team that has run sites, not just priced them.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A Bill of Quantities with no gaps.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed accountability.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Savings that never touch the structure.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">One firm from feasibility to final account.</span></li>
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

        <!-- the arrow from "Developers" to the form (wide screens; script.js draws its path) -->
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
       2. REPUTABLE PROJECT MANAGERS IN KENYA FOR DEVELOPERS (the photo on the left, the paragraphs on the right; the first shows, the rest open with the round button)
       The same design as "Reputable Project Managers for Kenyans Building from Abroad" on the Diaspora page (it shares its styles, #crest-abroad):
       the title centred, the opening line under it; a photo beside the first paragraphs (crest_developers_image() in functions.php),
       then the rest in one readable column.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Reputable Construction Project Managers <span>for Property Developers in Kenya</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_developers_image() ); ?>" alt="A property developer and a quantity surveyor, before and after the construction of modern apartments" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re developing apartments, mixed-use property, student housing or any income-producing building in Kenya, and need <strong>construction project managers for property developers in Kenya</strong> who bring project management and quantity surveying together, this is the most important message you’ll read before committing your next shilling. Whether you’re about to inject more capital or are already deep into a build, what you discover here could make a significant difference to your project's cost, progress and returns.</p>
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than KES 10.34 billion, spanning residential, commercial, industrial, government and infrastructure work. A large share of that sits in development projects, where the money is committed in stages, the margins are tight and the cost of a mistake lands on the owner. That is the work we know best, and it is the work this page is about.</p>
          <div class="wh-more" id="ab-more">
            <p>You already know how a development really feels. The land is bought. The bank has released the first tranche. Buyers have paid their deposits and are asking for updates. Then month-end arrives, the contractor’s certificate lands on your desk, and you sign it without being sure it is right, because the site stops if you don’t.</p>
            <p>Nobody tells you how often that moment comes round. Each time, you are making a call on a number you can’t fully check, with a lender on one side and buyers on the other. And you’re doing it while running everything else: sales, approvals, financing and the contractor himself.</p>
            <p>You are not alone in that, and you haven’t missed something obvious. We’ve watched developers go through it, and we have also stood on the other side. The Crest Cost Consultants team has worked for contractors, managed live sites and put the valuations together himself. We know how a rate gets padded, how a variation gets presented and how a claim gets built. That is why we also know when one doesn’t hold up.</p>
            <p>Crest Cost Consultants was built for exactly this moment. It exists for the developer who needs someone independent in the room when the money is committed, spent and claimed, someone whose only job is to make sure the numbers hold from the first budget to the final account.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEYORS IN KENYA WHO KNOW WHY DEVELOPMENTS STALL
       The same design as "Quantity Surveyors for Kenyans Building from Abroad Who Understand How Projects Back Home Go Wrong" on the
       Diaspora page (it shares its styles, #crest-wrong): the title on Paper; the problem as two halves of the page; the four checks on
       Deep, two by two; then a photo beside the closing paragraphs (crest_developers_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Surveyors in Kenya <span>Who Know Why Developments Stall</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have hired a quantity surveyor before. The BQ looked professional and the budget seemed reasonable, but then the contractor’s certificates arrived and the numbers stopped matching. Or the consultant went quiet and came back with an invoice.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That isn’t bad luck. It’s what happens when costing follows a template instead of your project. Rates from last year don’t fit this year’s material prices and interest costs. A generic estimate misses your design and your location. Variations agreed on site and scribbled on scattered paper can’t be tracked against your budget, so nobody can say where the money went. In a development, you find out when the bank asks.</p>
      </div>
    </div>

    <!-- the four checks (the same names and icons as on the home and Diaspora pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">Crest Cost Consultants treats your development as neither a file nor a spreadsheet.</span> We built it around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every rate against today’s prices and competing quotes, so an outdated number never reaches your lender.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual drawings, finishes and site, so your budget fits the building you’re making.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record each variation and check each certificate against your original plan, so you can explain every shilling to a bank or a buyer.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> The team at Crest Cost Consultants has collectively worked on the contractor’s side and run sites. We use that to judge whether a number makes sense on a real site, and we never recommend a saving that weakens a structural requirement.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_developers_close_image() ); ?>" alt="A property developer’s journey from a bare plot to a finished commercial building" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Clients tell us what they value: honest advice, accurate numbers and knowing where they stand financially. That comes from <strong>50+ clients</strong> and projects worth more than <strong>KES 10.34 billion</strong>, much of it in development work.</p>
          <p class="wr-last">We don’t just calculate what your development might cost. We question the assumptions, track every change and challenge the costs that deserve it, so the project you finish is the one you planned.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Diaspora-matched Results at a Glance: Cost & Value: Feasibility to Tender. -->
  <?php crest_results( 1, 'white' ); ?>

  <!-- First Get A Free Cost Review & Custom Quote card; use the shared CTA component so its layout is styled consistently here. -->
  <?php crest_cta( 'card', 'mailto:info@crestcostconsultants.com' ); ?>

  <!-- ==================================================================
       4. PROJECT MANAGEMENT SERVICES IN KENYA FOR PROPERTY DEVELOPERS
       The same design as "Project Management Services for Kenyans Building from Abroad" on the Diaspora page (it shares its styles, #crest-pm):
       each stage's name on a Deep panel that stays in view, its services as numbered cards beside it; each card ends with its outcome line.
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services in Kenya <span>for Property Developers</span></h2>
        <p class="pm-sub">Every stage of your development is a cost decision. Crest Cost Consultants <a href="https://crestcostconsultants.com/services" style="color: #000; text-decoration: underline;">quantity survey services in Kenya</a> help you make each one with the numbers in front of you.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project Feasibility and Cost Planning</h4>
            <p>We assess your development concept, proposed building, site conditions and estimated construction costs to establish whether the project is financially viable. We develop cost plans, identify potential cost risks and assess whether the proposed development can be delivered within your available funding and budget.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Bills of Quantities and Cost Estimations</h4>
            <p>We prepare detailed Bills of Quantities and cost estimates to establish the likely construction cost before appointing a contractor. We measure proposed works, assess quantities and apply appropriate rates to help you evaluate tender prices, compare contractor quotations and make informed development decisions.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Value Engineering and Cost Optimization</h4>
            <p>We examine your proposed design, specifications, construction methods and material selections to identify opportunities to reduce development costs without compromising functionality, quality, safety or long-term value. This helps you achieve better value from your construction budget while protecting the development's market appeal.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Procurement and Tender Management</h4>
            <p>We prepare tender documentation, coordinate contractor selection and evaluate commercial submissions. We compare bids, examine rates, qualifications and exclusions, and assess proposed construction methodologies to help you appoint suitable contractors and suppliers within your development budget and programme.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project Budgeting and Cash Flow Forecasting</h4>
            <p>We develop project budgets and forecast construction expenditure across the development programme. We help you anticipate payment requirements, plan funding drawdowns and assess when capital will be needed at different stages of construction. This gives you better visibility of future cash requirements and helps align project spending with available financing and expected development income.</p>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Construction project management</h4>
            <p>Once the contractor is on site, we manage the development on your behalf. We agree the programme and milestones, coordinate the architect, engineer and contractor, track progress against both the programme and the budget, handle instructions and variations, and report to you regularly. Problems surface early, while they are still cheap to fix. You have one accountable person running the build, so your time goes to sales, funding and the next project.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project monitoring and progress reporting</h4>
            <p>Our team inspects the site at the key stages, including foundations, reinforcement, materials and workmanship, and sends you a written progress and cost report with photos you can read on your phone. You see what is happening across every block or phase without being on site each day, and you have a record you can share with your bank and investors.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project cost control and budget management</h4>
            <p>Every month we compare what has been spent and committed against the approved budget, and we forecast the final cost. We tie payments to construction milestones, then check each Interim Payment Certificate (IPC), the contractor's request for payment, against the work actually completed before you release anything. Variations are recorded against the original budget. You pay for work that has been done, and you can see where each shilling went.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project scheduling and resource management</h4>
            <p>We build the programme with the contractor: the order of work, the lead times on long-delivery items, and the labour and plant needed each month. We track it every week and flag slippage early, because every month of delay costs interest on your facility and pushes back handover to buyers. You know whether the build will finish when you told your lender and your buyers.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project risk, issue and change management</h4>
            <p>Things change on every development: a design revision, a late delivery, a variation order (a written change to the contract). We log each risk, issue and change request, price it, and get your written approval before the work goes ahead. You decide on changes with the cost in front of you.</p>
            <p>Sometimes a development is already in trouble when we are called: costs have jumped, a contractor has gone quiet, a claim has arrived, or work has stalled with buyers waiting. We examine the records, quantities, rates and contract to establish what happened, what was paid for, what is owed and what you can challenge. You get an independent position when the numbers have stopped making sense.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Stakeholder management and communication</h4>
            <p>The architect, engineer, contractor, bank, investors and buyers all need information, and they often get different versions. We set meeting routines, one reporting format and clear channels, with decisions confirmed in writing. Everyone works from the same facts, and you are not the go-between.</p>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project closeout and handover services</h4>
            <p>A block can look finished while the sign-off is still open. We support completion, snagging and the defects liability period, the months when the contractor must put right faults that appear, so defects are recorded and fixed before you hand units to buyers or tenants. You hand over with a clear record of what was found and what was fixed.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project completion and contract closure</h4>
            <p>A project is not closed when the units are handed over. We confirm the work matches the contract, record the practical completion certificate, release or hold retention as the contract requires, and settle any outstanding claims. You finish without loose ends that turn into disputes later.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project financial reconciliation and final reporting</h4>
            <p>A development can look finished while the money is still unsettled. We reconcile the final account, the agreed total the contractor is owed, so every variation is accounted for, then give you a final report comparing the approved budget, what was paid and what the project cost. The project closes with the numbers agreed, and you hold what your bank and investors will ask for.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Post-project review and lessons learned</h4>
            <p>When the project closes, we compare the final cost and programme with the plan, explain the differences and record what worked and what did not. You get the lessons in writing, so the next project starts with a sharper budget and a firmer case to investors.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project documentation and records management</h4>
            <p>We collect and organise the drawings, as-built drawings, certificates, variation records, payment records and warranties into one file. When you sell units, refinance or face a dispute, the evidence is on hand. You can find any document in minutes.</p>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. WHAT DEVELOPERS SAY ABOUT WORKING WITH A QUANTITY SURVEYOR IN KENYA
       The same design as the client quotes on the home and Diaspora pages (it shares their styles and slider, #crest-say): one quote at a
       time, large, on a Deep panel; script.js adds the arrows and dots and moves on every few seconds.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Developers Say About Working <span>with a Quantity Surveyor in Kenya</span></h2>
        <p class="rv-sub">Calm, clear and in control: clients on what Crest Cost Consultants did for their project.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I was able to do the math. I was able to understand the financial side of the project, so my focus shifted to finding people willing to invest.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       6. FREE QUANTITY SURVEY CONSULTATION FOR DEVELOPERS IN KENYA
       The same design as "Talk to Us from Wherever You Live" on the Diaspora page (it shares its styles, #crest-consult): the title and
       where the office is; one white card with the offer, who you'll be speaking to, what you'll leave with (a ticked list), why before
       the contractor and who the call is for; then how it works in two columns of plain paragraphs, the call and WhatsApp in the Teal
       Dark panel across the foot.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">FREE Quantity Survey Consultation <span>for Developers in Kenya</span></h2>
        <p class="cs-sub">Crest Cost Consultants is based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi with parking available for clients visiting the office. Our premises are also friendly to people with disabilities. For clients who prefer not to travel, consultations can also be conducted virtually.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time, we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your project stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a plot, holding drawings, comparing tenders, selling off-plan or already on site, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Your call is led by QS Stephen Mwangi, Lead QS and founder of Crest Cost Consultants, in person at our Nairobi office or by video. He has worked on projects worth KES 10.34 billion, across residential, commercial, industrial and government work, and data centres delivered from start to finish. You are not handed to a junior. The person who reads your numbers is the person who signs them.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range for your project, per square metre (or per megawatt), with rates and assumptions written down.</p><p>It is a range before the design is final, and the bill of quantities (BOQ) gives the exact figure later. A block budgeted at KES [X] per sqm when the finish you’ve promised buyers needs closer to KES [Y] is a margin problem found before launch, not after.</p></li>
          <li><p class="dc-name">A cash-flow read.</p><p>Month by month: equity, bank drawdowns and buyer deposits, when your funding is tightest and when sales income starts to carry the project.</p></li>
          <li><p class="dc-name">Where you are on the map of a build.</p><p>The six stages, and which savings are still open before the design freezes.</p></li>
          <li><p class="dc-name">The cost leaks.</p><p>The three expensive mistakes made before the first brick, and the five little-known places cost leaks on a development, from pricing to final account, with the two that matter most for yours.</p></li>
          <li><p class="dc-name">A spot check of one contractor price list, certificate or variation.</p><p>Bring one. We compare a sample of lines with current Nairobi rates and tell you what looks high before you pay.</p></li>
          <li><p class="dc-name">A value engineering shortlist.</p><p>Two or three elements worth questioning before the design is frozen, with the same function and look at lower cost. We never trade structure for savings.</p></li>
          <li><p class="dc-name">A procurement recommendation.</p><p>Traditional or design-and-build, open or closed tender, matched to your funding and programme.</p></li>
          <li><p class="dc-name">A one-page summary and a [12]-point developer cost-control checklist, to take to every contractor and lender meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, and who the call is for -->
      <div class="dc-fit">
        <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
        <p class="dc-for">This call is for you if you have land and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. It is not for you if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
      </div>

      <!-- how it works, read down one column; the call panel stays in view beside it -->
      <div class="dc-more">
        <div class="dc-how">
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p>You don’t need to be ready or have everything in order. Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. <a href="https://crestcostconsultants.com/diaspora-hub/" style="color: #000 !important; text-decoration: underline !important; text-decoration-thickness: 1px; text-underline-offset: 3px;">Based abroad</a>? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video, so we walk the site together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
          <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p>Not the only one deciding? Add the name and role of the other person on the form (a co-director, financier, architect or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
        </div>
        <div class="cs-talk">
          <p>Want to talk before you submit?</p>
          <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903141</a> or chat with us now on <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       7. QUANTITY SURVEYORS WHO PROTECT PROPERTY DEVELOPERS IN KENYA FROM THE COST NOBODY SEES COMING
       The same design as "What Makes Us Different..." on the Diaspora page (it shares its styles, #crest-edge): a Deep band, the title
       centred, the three opening paragraphs in a readable column, the six points as numbered rows, then the closing statement, centred.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Quantity Surveyors Who Protect Property Developers in Kenya <span>from the Cost Nobody Sees Coming</span></h2>
        <p class="eg-sub">Crest Cost Consultants keeps your whole commercial picture in one pair of hands, from feasibility to final account.</p>
      </div>
      <div class="eg-intro">
        <p>On a development, everyone sees a slice. The architect sees the drawings. The contractor sees the work. Your project manager sees the programme. Almost nobody sees what the changes are doing to your budget, and that gap is where margin disappears.</p>
        <p>Crest Cost Consultants fills it. Our team has worked on the contractor’s side, run live sites and priced the work, so we know how a rate gets padded and how a claim gets built. We also know that construction is a chain: the drawings set the quantities, the quantities set the tender, the tender sets the budget, the budget sets your financing, and every link ends in your pocket.</p>
        <p>That’s why we don’t treat your development as a document to be completed. We treat it as your capital becoming a building, and we watch that conversion closely.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Early Cost Control: 7%-10% Average Saving</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, most big cost decisions are already made. Crest Cost Consultants joins at feasibility, design and tender, while you can still question scope, compare options and test rates. Clients who start with us early save 7%-10% on average.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Site Judgement</h3>
            <div class="eg-body">
              <p>A number can look right on paper and make no sense on a Kenyan site. We check both, so you get someone who tells you whether the sums hold in the real world.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Variation Questioned</h3>
            <div class="eg-body">
              <p>Variations quietly turn a viable project into one nobody recognises financially. We ask why it arose, whether it was in the original scope, whether the quantity and rate are right and whose cost it really is. You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Overruns start as small errors nobody caught. We check, recheck and interrogate before anything reaches you, so every decision rests on numbers that were taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">A Second Opinion Before You Pay</h3>
            <div class="eg-body">
              <p>When the contractor interprets what you owe, you need another professional’s view. We independently assess quantities, rates, certificates and claims before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">One Firm from Feasibility to Final Account</h3>
            <div class="eg-body">
              <p>Feasibility, cost planning, tendering, cost control, contract administration and claims sit with Crest Cost Consultants. You stop asking five people what one decision means for the whole project.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We would rather tell you an uncomfortable truth today than let you find an expensive one in six months, when the bank and your buyers are asking questions. That’s what independent quantity surveying means: making the real cost of construction visible, not making the process look smooth.</p>
    </div>
  </section>

  <!-- ==================================================================
       8. QUANTITY SURVEYORS IN KENYA FOR DEVELOPERS WHO CAN'T AFFORD A COST SURPRISE
       The same design as "Looking for a Project Manager in Kenya..." on the Diaspora page (it shares its styles and scroll motion, #crest-fit):
       five views read down the page, each title centred above a photo with its words on a Paper panel overlapping it, sides alternating.
       The photos are set in crest_developers_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_developers_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Quantity Surveyors for Property Developers in Kenya <span>Who Can’t Afford a Cost Surprise</span></h2>
        <p class="wk-sub">Crest Cost Consultants isn’t the right quantity surveyor for everyone. Here are some <a href="https://crestcostconsultants.com/sectors" style="color: #000 !important; text-decoration: underline !important;">project stages and sectors</a> where we do our best work for developers.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You’re about to buy land or commit capital</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['land'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have a site, a concept and a financing plan, but no one has yet tested the numbers. Crest Cost Consultants tells you whether the development works, what funding it needs and when the return starts, before the money is locked in.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re mid-build, with a bank and off-plan buyers watching</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The first tranche is out, deposits are in and every month-end brings a certificate to sign. You need someone independent checking each one, so you pay for what was built and can show your lender and buyers where the money went.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re a joint-venture developer, or you’re raising investors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['jv'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have the idea, and your partners want proof. We help you build numbers you can defend in front of financiers, and we keep watching them once the contractor starts, so phase two doesn’t surprise anyone.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your build is drifting</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['drift'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Costs have jumped, a contractor’s claim has landed, or the final account won’t settle. It isn’t too late. We go through the records, quantities, rates and contract, and tell you what happened and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Developers who want accurate numbers over comfortable guesses, honest advice over reassurance and long-term value over the lowest fee. They follow the agreed contract and deal with problems while they’re still small. Whether it’s your first block or your fifth, that’s the standard Crest Cost Consultants is built around.</p>
            <p>We’re not the firm for anyone who wants a quick, unchecked estimate, or who wants a quantity surveyor to punish a contractor. We’ll be fair to everyone on your project, and that’s how disputes stay out of it.</p>
            <?php crest_fit_more( 'best', 'Who we work best with', 'Explore Our Case Studies' ); ?>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Diaspora-matched Results at a Glance: Procurement & Contractor Selection. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>

  <!-- Diaspora-matched second Get A Free Cost Review & Custom Quote card. -->
  <?php crest_cta( 'card', 'mailto:info@crestcostconsultants.com' ); ?>

  <!-- ==================================================================
       9. WHAT DEVELOPERS SAY ABOUT WORKING WITH OUR PROJECT MANAGERS IN KENYA
       The client quotes a second time, as on the home and Diaspora pages (#crest-say-again): the same design as section 5, on Paper.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">What Developers Say About Working <span>with Our Project Managers in Kenya</span></h2>
        <p class="rv-sub">Calm, clear and in control: clients on what Crest Cost Consultants did for their project.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I was able to do the math. I was able to understand the financial side of the project, so my focus shifted to finding people willing to invest.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       10. CANDID QUANTITY SURVEYORS IN KENYA: COMPARE YOUR OPTIONS BEFORE YOU COMMIT DEVELOPMENT CAPITAL
       The same design as the comparison on the home and Diaspora pages (it shares its styles and "Read more" button, #crest-compare).
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Candid Quantity Surveyors for Property Developers in Kenya: Compare Your Options Before You Commit Development Capital</h2>
        <p class="cp-sub">See what each choice protects on your development, and what it leaves exposed.</p>
        <p class="cp-sub">The question isn’t whether you can build a development without a quantity surveyor. Plenty of people do. It’s what you’re exposed to when the bank, your buyers and your co-investors are all waiting on the same numbers.</p>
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
              <th scope="row">Run the numbers in-house</th>
              <td data-label="What you gain">Full control and no separate QS fee</td>
              <td data-label="What stays exposed">You carry the costing, tendering, certificates, variations and claims on top of sales, approvals and financing</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What stays exposed">The person pricing and building the project is also the one telling you what you owe, so nobody is checking them</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s estimate or a project manager’s report</th>
              <td data-label="What you gain">Familiar faces and no extra appointment</td>
              <td data-label="What stays exposed">An early estimate isn’t a tested budget, and a programme report doesn’t show what changes are doing to your cost</td>
            </tr>
            <tr>
              <th scope="row">Call a QS only after problems start</th>
              <td data-label="What you gain">Help once the trouble is obvious</td>
              <td data-label="What stays exposed">Design, tender and savings decisions are mostly locked in, and money already certified is hard to recover</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest QS, or one who isn’t registered</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy, independence or thoroughness, and an unregistered QS may not be able to stand behind the work if things go wrong</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A tested budget before you commit, independent checks on rates, variations and certificates, and cost control through to the final account</td>
              <td data-label="What stays exposed">It takes a deliberate decision before you spend, and you have to involve us early to get the full benefit</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">On a development, a missed cost doesn’t stay small. It lands on your lender’s desk, in your buyers’ inbox and in your next raise. The most expensive decision isn’t always the biggest bill. <span>Sometimes it’s choosing not to have anyone checking the bill.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       11. PROJECT MANAGERS IN KENYA WHO HELP DEVELOPERS FINISH WITH THEIR MARGIN INTACT
       The same design as "Project Managers in Kenya Who Help You Finish the House You Planned..." on the Diaspora page (#crest-win):
       the opening paragraph and the lead-in across the top; only the points beside the photo (crest_developers_win_image() in
       functions.php); then the closing statement, centred.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers for Property Developers in Kenya Who Help You Finish with Your Margin Intact</h2>
      <p class="wn-sub"><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> gives you what developers rarely get mid-build: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. They stop wondering whether the project is running them or whether they’re still in control.</p>
          <p class="wn-lead">On a development, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you budgeted, what you’ve committed, what has changed and why.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell what the contractor has delivered against what you’ve been billed for.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know which costs to challenge before you sign the next certificate.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can answer your lender, your buyers and your co-investors with numbers you’ve checked, while you get on with sales, approvals and financing.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_developers_win_image() ); ?>" alt="A vacant plot before, and the finished development after" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">When the block is handed over, you can look back knowing the decisions made sense, every shilling was accounted for and the money went where it was meant to. You can raise the next project without having spent this one wondering what was happening behind the scenes.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       12. SEASONED QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT A DEVELOPMENT MEANS TO YOU
       The same design as the founder section on the home and Diaspora pages (it shares its styles and "Learn more about us" button,
       #crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs opening with the button,
       the closing line large in Teal Dark.
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Seasoned Quantity Surveyors in Kenya Who Know <span>What a Development Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder of Crest Cost Consultants, and the client who showed him what a Bill of Quantities can do.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi first heard about quantity surveying through a family member. What gave it purpose was a client who needed a Bill of Quantities to secure a bank loan for a commercial building. The client followed his advice, got the loan, built the project and came back to say thank you. That’s when Stephen saw what the work could make possible: turning someone’s vision into a building that stands.</p>
          <p>Since then he has worked as a quantity surveyor for contractors, managed live sites and handled projects worth more than KES 10.34 billion, with work for Equity Bank, Absa, Co-operative Bank and Rubis. But what drives <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> isn’t the client list. It’s what he learned on those sites: behind every development is someone’s hard-earned money, borrowed capital, buyers’ deposits and reputation.</p>
          <div class="wh-more" id="fd-more">
          <p>He also saw what developers put up with in traditional practices: outdated tools, copy-and-paste estimates, slow bureaucracy and a consultant who disappears until the invoice. So <a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> works differently. We treat every development as its own, put accuracy and financial integrity first, and are building towards a more transparent, technology-led way to track cost and progress.</p>
          <p>That belief goes beyond our client work. We’ve supported community projects, including an access road and perimeter upgrade for an estate in Ruaka.</p>
          <p class="fd-close">We’re not just helping people put up buildings. We’re helping them turn years of hard work into something real, lasting and worth passing on.</p>
          </div>
        </div>
        <button class="wh-toggle fd-toggle" type="button" aria-expanded="false" aria-controls="fd-more" data-more="Learn more about us" data-less="Show less" hidden><span class="fd-toggle__label">Learn more about us</span><i aria-hidden="true"></i></button>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. QUANTITY SURVEYORS IN KENYA WHO GUARANTEE THEIR WORK TO DEVELOPERS
       The same design as the Cost Certainty Guarantee on the home and Diaspora pages (it shares its styles, #crest-guarantee): on Paper, the
       shield seal, the title, the question in bold and the paragraph; "Savings of 7%-10% on Your Development Cost" on a Deep panel with
       the nine ways in two columns; then the closing paragraph.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya <span>Who Guarantee Their Work to Developers</span></h2>
        <p class="gt-lead">What if someone were hunting for every avoidable cost on your development before it reached your lender, your buyers or your margin?</p>
        <p>That’s the thinking behind the Crest Cost Consultants Cost Certainty Guarantee. It comes from working with 50+ clients, not from promises that sound good on paper.</p>
      </div>
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">Savings of 7%-10% on Your Development Cost</h3>
          <p>Start with us early, and we guarantee to use every cost-control tool within our scope to help you reach an average saving of <strong>7%-10%</strong>.</p>
          <p>That number isn’t pulled from thin air. It comes from:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging inflated rates against current market prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors and subcontractors</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotes instead of accepting the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting wrong quantities before you commit to them</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Cutting scope you don’t need before it’s built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding cheaper ways to get the same function, never at the cost of structure</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing every variation before it hits your budget</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking claims for what’s genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend against your approved budget as the work goes on</span></li>
        </ul>
      </div>
      <div class="gt-close">
        <p>The earlier we join, the more we can change. Once the contractor is on site and problems surface, much of the saving is gone. In our experience, owners who bring in cost control at that point can already be 20%-25% into avoidable spending. You can’t guarantee cost certainty after the money is committed.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       14. OUR UNCONDITIONAL PROMISE, OUR CONDITIONAL PROMISE, IF THINGS STILL GO WRONG, GUARANTEED ACCOUNTABILITY
       The same design as the promises on the Diaspora page (it shares its styles and "Read more" buttons, #crest-sides): the two promises
       one under the other, the same amount of each showing before its round button; "If Things Still Go Wrong" as a centred heading over
       its paragraph; "Guaranteed Accountability..." on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise</h3>
          <div class="gs-body">
            <p>Things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li>You’ll know where the money is going, and we’ll account for it as the project develops.</li>
              <li>You’ll hear about every cost change, why it happened and what it does to the total.</li>
              <li>You’ll get clear updates on what’s happening on site and where the project stands financially, in a form you can pass to your lender or buyers.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <p><strong class="gs-lede">You’ll hear the truth, even when it’s inconvenient.</strong> If your budget is unrealistic, we’ll say so. If a contractor’s price doesn’t add up, we’ll challenge it. We’ll never recommend a saving that weakens a structural requirement.</p>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Development Dispute-Free</h3>
          <div class="gs-body">
            <p class="gs-point">We’ll do our part. A dispute-free project also needs yours.</p>
            <p>That means:</p>
            <ul class="gs-ifs">
              <li>Paying the contractor when payment is properly due. A late certificate can stall a site and start an argument.</li>
              <li>Giving us the information and decisions we ask for, on time.</li>
              <li>Following the agreed contract steps and our advice. That includes not agreeing changes with the contractor on site without telling us first.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When you do, Crest Cost Consultants actively manages the cost side of your project to reduce what leads to disputes. We spot problems early, document every decision, assess claims fairly and keep the financial position visible. Preventing a dispute is far better than winning one later.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <!-- Diaspora-matched Results at a Glance: Construction Phase Control. -->
      <?php crest_results( 3, 'paper' ); ?>

      <!-- Diaspora-matched third Get A Free Cost Review & Custom Quote card. -->
      <?php crest_cta( 'line', 'mailto:info@crestcostconsultants.com' ); ?>

      <div class="gs-wrong">
        <h3 class="gs-h">If Things Still Go Wrong</h3>
        <p class="gs-point">What we promise, and what stands behind it.</p>
        <p>Designs change. Sites throw up surprises. Contractors make claims. We’ll never promise your development won’t get more expensive. We promise you’ll understand why. If a genuine dispute arises despite proper contract management and compliance, we’ll aim for a fair, documented and amicable settlement before it escalates. Our work is also backed by Professional Indemnity Insurance, so there’s protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">Guaranteed Accountability, Not a Promise That Nothing Changes</h3>
        <p>It’s a promise that nothing changes in your money without you knowing why.</p>
        <p>Start early, and we work to save you 7%-10%.</p>
        <p>Stay with us, and you’ll know where every shilling is going.</p>
        <p>Meet your contract obligations and follow our advice, and we’ll do our part to keep the project dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. QUANTITY SURVEYOR IN KENYA: FAQS FOR PROPERTY DEVELOPERS
       The same design as the FAQ on the home and Diaspora pages (it shares its styles and script, #crest-faq): the title centred,
       then the fifteen questions, each in its own box that opens to show its answer (the first starts open).
       Without script.js every answer simply shows. On Paper, as the section above is on White.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Quantity Surveyor in Kenya: <span>FAQs for Property Developers</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do on a development project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the money side of the build. Crest Cost Consultants prepares the budget and Bill of Quantities, compares contractor quotes, checks variations and certificates, and tracks spend against your plan. When the bank and buyers ask where the money is, you have an answer you’ve checked.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">When should a developer hire a quantity surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>Actually it should be at the conception stage where the design team made up of the Client, the architect, Engineers, QS and the financiers if any come together to hear the clients brief and budget and discuss on the design parameters within the budget. Before the design is frozen and before a contractor is appointed. That’s when scope, materials and rates can still be questioned. You can still bring us in mid-build, but some savings will already have gone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">How do I know whether my development is financially viable?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>You test the cost, the funding and the timing of the return (ROI) before you commit the land, the loan or the deposits. Crest Cost Consultants prepares a preliminary budget and cost plan against your design, location and finish level, and tells you straight whether it works. Most developers ask this first, and it’s the question we’re best placed to answer.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">Is a Bill of Quantities really necessary for an apartment block or mixed-use project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Nothing stops you building without one, but you’ll have no fair way to compare tenders, and no baseline to judge variations and certificates against. Stalled projects and disputes often trace back to a missing or incomplete BQ. A gap you find at tender costs little, and one you find at final account costs a lot.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">How do I stop contractor variations from eating my margin?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>Treat every variation as a question. Was it in the original scope? Is it needed? Is the quantity right? Is the rate fair? Whose cost is it? Crest Cost Consultants asks all five before a variation reaches your budget, so you stop treating every new cost as inevitable.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">How can I tell whether a payment certificate is fair?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Compare it with the work actually done and the rates in the contract. Many developers pay because the site would stop otherwise. We measure the work, check the rates and tell you what’s payable before you release funds.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">Can you help me avoid construction cost overruns?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>We can reduce the causes. Overruns usually start with old rates, missed quantities and unchallenged extras. We test the budget before you start and compare spend against it as the work goes on, so a problem shows up while it’s small. We can’t promise costs never move, only that you’ll know why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">Can you reduce my costs without hurting quality or safety?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Yes. We challenge rates, correct quantities, compare quotes and look for cheaper ways to get the same result. Clients who start with us early save 7%-10% on average. We never recommend a saving that weakens a structural requirement.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">Who is responsible for structural safety on my project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>It’s shared between the structural engineer, the contractor, the consultants and you. A quantity surveyor doesn’t certify structure. What Crest Cost Consultants does is put cost control and records around the project, so what’s built matches what was approved and no saving ever comes from removing a requirement.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">My project is already on site and costs are drifting. Is it too late?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>No, but the earlier we join, the more we can change. In our experience, owners who bring in cost control after the contractor is appointed can already be 20%-25% into avoidable spending. We’ll review what’s been built and paid, tell you honestly what can still be saved and control what’s left.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="true"><span class="fq-num">11.</span><span class="fq-text">What if a contractor submits a claim I think is wrong?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>We review it against the contract and the work done, and tell you what’s genuinely payable and what can be challenged. If the final account won’t settle, we examine the records, quantities and rates to establish an independent position. We aim for a fair, documented settlement before things escalate, and legal action goes through an advocate.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="true"><span class="fq-num">12.</span><span class="fq-text">What is the Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>When you involve Crest Cost Consultants from the start, we use every cost-control tool within our scope to help you reach an average 7%-10% saving. You’ll always know where your money is going, and we’ll tell you the truth even when it’s inconvenient. A dispute-free project also needs you to pay what’s properly due, give decisions on time and follow the agreed contract steps. We can’t promise nothing will cost more. We promise you’ll understand why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="true"><span class="fq-num">13.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>Check registration with the Board of Registration of Architects and Quantity Surveyors of Kenya, a valid practising licence and professional indemnity insurance. Ask how they verify quantities and rates, how they report costs and how they handle variations and claims. Ask us for ours; we expect you to.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="true"><span class="fq-num">14.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a development, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on the development's scale, complexity, investment value, duration and level of professional involvement required. Whether you are developing residential apartments, commercial buildings, mixed-use developments, gated communities, shopping centres or large property portfolios, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers feasibility assessments, development cost planning, Bills of Quantities, tender documentation, contractor procurement, valuations, contract administration and cost control. Project management covers project planning, consultant and contractor coordination, procurement management, programme monitoring, risk management, quality oversight and overall project delivery.</p>
            <p>We encourage property developers to view these professional services as an investment in protecting development capital, maintaining profitability and ensuring projects remain commercially viable. Effective oversight helps reduce exposure to inaccurate estimates, uncontrolled variations, procurement complications, construction delays and stalled developments.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the development objectives, review the available designs and documentation, and establish the scope and level of involvement required. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your development and how we can help protect your investment from feasibility through completion.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="true"><span class="fq-num">15.</span><span class="fq-text">How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>Book a free Project Feasibility Consultation with Crest Cost Consultants. Come to our office at Royal Offices, 4th Floor, Room 49, Mogotio, or meet by video. In 1.5 to 2 hours, we go through what you’re building, where, how it’s funded and how far you’ve got, then tell you whether it makes financial sense. It’s free within Nairobi. For Kiambu, Machakos or elsewhere, we’ll explain any costs before you agree to anything.</p>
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

  <!-- Homepage section copied verbatim: Planning a Project or Need Cost Clarity? -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Project or Need Cost Clarity? <span>Our Project Managers Can Help</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>In Kenya, many projects overrun before the first wall is built. It happens because the budget was set on a figure nobody tested, the bill of quantities missed something, or the contractor was chosen on the lowest price.</p>
          <p>We focus on the small details that matter most. Whether you are building a home, developing property or running a major project, we make sure the numbers are right from the very start.</p>
          <p>That saves you from expensive mistakes, stress and the problems that come with handling a project’s money without a professional on your side.</p>
          <p class="ak-key">Through thorough cost checks and close oversight on site, we protect your money and your project. <a href="https://crestcostconsultants.com/contact-us/" style="color: #000; text-decoration: underline;">Contact us</a> to discuss how we can help with your project.</p>
        </div>
        <!-- the same card as the hero's: the offer, its four points and the company logos, then the form -->
        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ca2-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form( 'ask2' ); ?>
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
