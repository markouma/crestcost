<?php
/**
 * Housing page (/housing/).
 * Used automatically for the page whose URL slug is "housing" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential and Industrial pages (the page shares their styles: every
 * .crest-contractors rule in style.css covers .crest-housing too): the home page's hero with this page's own headline, line and nine
 * points, then "Companies We Have Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up.
 * The lists in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are
 * shared, so a logo or figure changed there changes here too. Then, word for word from "Housing.docx" (9 December 2026):
 * "Quantity Survey Firm for People Building a House in Kenya with Money They Can't Afford to Lose" (#crest-abroad: the photo beside the
 * first three paragraphs, the round button opens the other four), "...Who Know Why House Builds Go Over Budget" (#crest-wrong: the
 * problem as two halves, the four checks on Deep, the closing paragraphs beside a photo), "Quantity Survey Services for People Building
 * a House in Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients Say..." (#crest-say:
 * the five quotes), the free review (#crest-consult: point 08, who it is for and how it works behind "Show More"), "Construction
 * Project Managers in Kenya Who Watch Your House Money from Plot to Final Bill" (#ho-why: the Our Story page's reading column), "Quantity
 * Surveyors in Kenya Who Speak Up Before a House Build Gets Expensive" (#crest-edge: rows 04-06 and the closing behind "Show More"), the
 * eight views with photos (#crest-fit, photos in crest_housing_fit_images()), the quotes again (#crest-say-again), the comparison
 * (#crest-compare: three options showing, the other four behind the round button, as the Word file's comments ask), "...Who Help You
 * Finish the House You Planned" (#crest-win: the five lines as ticks beside a photo), the founder (#crest-founder: the later paragraphs
 * behind "Show More", the "Learn More About Us" button), the Cost Certainty Guarantee (#crest-guarantee: the nine ways and "Why Starting
 * Early Matters" on the Deep panel) and its promises (#crest-sides: the unconditional and conditional promises, "If Things Still Go
 * Wrong", "Guaranteed Accountability..." on the Deep panel ending in the four short lines), the FAQ (#crest-faq: seventeen questions),
 * "Resources to Help You Deliver Housing Projects Successfully" (#crest-resources: all nine cards, in the Word file's words) and
 * "Planning a Housing Development & Need Clarity on Construction Costs?" (#crest-ask: the words beside the booking form, as on the home
 * page).
 * The Word file asks for "Stats and CTAs" at six places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the four checks (group 1, the card), after the first quotes (group 3, the line), after
 * "...Who Watch Your House Money..." (group 2, the card), after the views (group 4, the card) and after the promises (group 5, the
 * line); the spot left, after the comparison, gets the call to action alone (the Teal Dark band).
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 9 December 2026 (which names the page https://crestcostconsultants.com/housing).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Housing page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for People Building a House in Kenya';
$crest_seo_desc  = 'Protect your building budget & own your dream home with peace of mind. Target 7–10% savings and pay only for work done. Book a FREE review.';
$crest_seo_keys  = 'quantity surveyors for people building a house in Kenya, quantity survey firm for anyone building a house in kenya, construction project managers for people building a house in Kenya, quantity surveyors for home builds in kenya, quantity surveyors for home owners in kenya';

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
      "@id": "https://crestcostconsultants.com/housing#webpage",
      "url": "https://crestcostconsultants.com/housing",
      "name": "Quantity Surveyors for People Building a House in Kenya",
      "headline": "Quantity Surveyors for People Building a House in Kenya",
      "description": "Protect your building budget & own your dream home with peace of mind. Target 7–10% savings and pay only for work done. Book a FREE review.",
      "datePublished": "2026-12-09",
      "dateModified": "2026-12-09",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/housing#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/housing#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/housing#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/housing#service"
      },
      "keywords": [
        "quantity surveyors for people building a house in Kenya",
        "quantity survey firm for anyone building a house in Kenya",
        "construction project managers for people building a house in Kenya",
        "quantity surveyors for home builds in Kenya",
        "quantity surveyors for home owners in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/housing#service",
      "name": "Quantity Surveying and Project Management for People Building a House in Kenya",
      "serviceType": [
        "Quantity surveying for residential home builds",
        "Construction project management for residential home builds"
      ],
      "description": "Protect your building budget & own your dream home with peace of mind. Target 7–10% savings and pay only for work done. Book a FREE review.",
      "url": "https://crestcostconsultants.com/housing",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/housing#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/housing#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-people-building-a-house-in-Kenya-walking-the-journey-with-a-client.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-people-building-a-house-in-Kenya-walking-the-journey-with-a-client.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/housing#breadcrumb",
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
          "name": "Housing",
          "item": "https://crestcostconsultants.com/housing"
        }
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://crestcostconsultants.com/#website",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-KE"
    },
    {
      "@type": "Organization",
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "url": "https://crestcostconsultants.com/",
      "email": "info@crestcostconsultants.com",
      "telephone": "+254700903141",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "location": {
        "@id": "https://crestcostconsultants.com/#place"
      }
    },
    {
      "@type": "LocalBusiness",
      "@id": "https://crestcostconsultants.com/#place",
      "name": "Crest Cost Consultants",
      "url": "https://crestcostconsultants.com/",
      "telephone": "+254700903141",
      "email": "info@crestcostconsultants.com",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio",
        "addressLocality": "Nairobi",
        "addressCountry": "KE"
      },
      "parentOrganization": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#logo"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants logo"
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();

$hero_images = crest_hero_images();

/* A service's own page (https://crestcostconsultants.com/{slug}/): its permalink once the page exists, its address until then. */
$crest_service_link = function ( $slug ) {
	$page = get_page_by_path( $slug );
	return esc_url( $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' ) );
};
?>
<main id="content" class="crest-page crest-housing">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3">People</span></span> <span class="w"><span style="--i:4" class="ch-key">Building</span></span></span> <span class="ln"><span class="w"><span style="--i:5" class="ch-key">a</span></span> <span class="w"><span style="--i:6" class="ch-key">House</span></span> <span class="w"><span style="--i:7">in</span></span> <span class="w"><span style="--i:8">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Accurate quantity surveyors for people building a house in Kenya. Honest, itemised and on your side: we price your house before you build, check every quote and payment, and tell you the truth about what it will cost.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average saving when we start early.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">The real cost before you buy a bag of cement.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Quotes checked line by line.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Uninterrupted live video project feed for your monitoring</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Pay for work done.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know who to hire, and in what order.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Cost control that protects the structure.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A fee you know upfront.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed accountability.</span></li>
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

        <!-- the arrow from "Kenya" to the form (wide screens; script.js draws its path) -->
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
       2. QUANTITY SURVEY FIRM FOR PEOPLE BUILDING A HOUSE IN KENYA WITH MONEY THEY CAN'T AFFORD TO LOSE
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_housing_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for People Building a House in Kenya <span>with Money They Can’t Afford to Lose</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_housing_image() ); ?>" alt="A house build in Kenya, from the plans to the finished home" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re about to build a house in Kenya, or you’re already building one to live in or rent out, finding the right quantity survey firm for people building a house in Kenya can make all the difference, whether you’re working with a contractor or a fundi. Here’s why.</p>
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than <strong>KES 10.34 billion</strong>. About 20 of those were residential, from bungalows to mansions, mostly in the KES 10 million to 30 million range. We’ve worked in professional QS firms and on the contractor’s side, learning construction from first principles. We understand both how projects should be priced and how costs are built up on the ground.</p>
          <p>You already know how this feels. You’ve saved for years. You bought the plot, paid the architect and got the drawings. Now three contractors give you three prices, and the gap between the highest and the lowest is millions. The only people who could tell you which is right are the ones who want the job. Then building starts, and every few weeks comes a request for money. The cement has run out. They hit rock. There’s an extra nobody mentioned. You pay, because the site stops if you don’t.</p>
          <div class="wh-more" id="ab-more">
            <p>You also know the stories. A half-finished shell. A fundi who vanished after the foundation. A bill that doubled. Kenya’s construction regulator counted <strong>87 building collapses in five years</strong>, with about 200 people killed, and the causes investigators keep naming are poor workmanship, substandard materials and missing supervision. Every one of those is a decision about money.</p>
            <p><strong>You are not alone in that, and you haven’t missed something obvious.</strong> Nobody teaches people to tell a fair price from a padded one. That’s a gap, not a failing. Many people skip a quantity surveyor to save the fee, then meet the overruns, disputes and stalled work that so often trace back to a missing Bill of Quantities.</p>
            <p>A quantity surveyor isn’t there to make your house cheap. We’re there to tell you what it should cost, check what you’re charged and make sure you get what you paid for.</p>
            <p><strong>Crest Cost Consultants was built for exactly this moment.</strong> It exists for the person building a house who needs someone independent in the room when the quote arrives, the money goes out and the work is signed off.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR PEOPLE BUILDING A HOUSE IN KENYA WHO KNOW WHY HOUSE BUILDS GO OVER BUDGET
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four checks on Deep,
       two by two; the closing paragraphs beside a photo (crest_housing_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for People Building a House in Kenya <span>Who Know Why House Builds Go Over Budget</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">As experienced construction project managers for people building a house in Kenya, we get it. You may already have a number. A fundi’s quote. A relative’s estimate. A figure from an online cost calculator, or a rough price from your architect. It sounded reasonable. But how would you know?</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That’s the problem with a number nobody has checked. Construction prices don’t hold still. Official figures show input costs eased by 0.5% in the first quarter of 2026, then jumped 5.73% in the second, with cement up almost 7%. A 50kg bag now runs from about KES 700 to KES 850 depending on brand and shop, so a quote from March isn’t a price for June. A generic per-square-metre figure also misses your finish, your plot and your design. And when extras are agreed on site and nobody writes them down, nobody can say what the house was supposed to cost, or why it cost more.</p>
        <p>The damage goes beyond the bill. A build can stall when the money runs out, or end up with walls and floors that cost more than they should. The causes investigators keep naming in building failures are poor workmanship, substandard materials and missing supervision, and each of them starts as a decision about money.</p>
      </div>
    </div>

    <!-- the four checks (the same icons as on the home, Diaspora, Developers, Contractors, Commercial Buildings, Residential and Industrial pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">Crest Cost Consultants doesn’t treat your house as a file or a spreadsheet.</span> We built our approach around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every rate against what cement, steel, labour and finishes cost now, and compare quotes line by line, so you don’t pay for a padded price.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual drawings, finish level and plot. Finish decides the cost far more than size does, so we show you where your house lands.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record every extra against the original plan and check each payment request against the work done, so you pay for what’s built and can see where each shilling went.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> Our lead QS has priced work and run sites, so we know where a builder pads a bill. We make sure the grades of steel and concrete you pay for are the ones in the walls, and no saving ever comes from the structure.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_housing_close_image() ); ?>" alt="A quantity surveyor in Kenya walking a client through the cost of their house" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>This is what clients tell us they value: honest advice, accurate numbers and peace of mind. It comes from 50+ clients, about 20 of them residential, and <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">projects worth more than <strong>KES 10.34 billion</strong>.</a></p>
          <p class="wr-last">We don’t just work out what your house might cost. <b>We question the quote, track every change and challenge what doesn’t add up</b>, so the house you finish is the one you planned and paid for.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four checks, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR PEOPLE BUILDING A HOUSE IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for People Building a House in Kenya</span></h2>
        <p class="pm-sub">Every stage of your build is a moment money leaves your account. <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultant services</a> help you check each one.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Residential Project Feasibility Study Services</h4>
            <p>Planning to build a home in Kenya? We assess whether your plans and budget are financially realistic. We review your proposed design, site conditions and requirements, prepare a preliminary construction budget and cash-flow forecast, and highlight potential risks. You understand what your money can realistically deliver before committing your savings.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Residential Building Scope and Requirements Planning</h4>
            <p>We turn your ideas and building plans into a clear scope covering room layouts, finishes, fittings, materials and services. We define what is included, excluded and the expected quality, ensuring your architect, contractor and suppliers understand exactly what you want. This reduces misunderstandings, costly changes and unexpected expenses during construction.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Residential Construction Planning and Budgeting Services</h4>
            <p>We prepare a detailed Bill of Quantities (BOQ) and construction budget using rates relevant to your location in Kenya. We account for materials, labour, finishes and building services, and review contractor quotations for missing items, incorrect quantities and inflated rates. You get a realistic picture of what building your home should cost before work begins.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Residential Construction Risk Assessment and Management</h4>
            <p>We identify factors that could increase your building costs or delay completion, including ground conditions, site access, drainage, weather, material price changes, approvals and unforeseen works. We assess their potential impact and recommend practical solutions and contingency allowances, helping you prepare for unexpected expenses before they affect your budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Residential Building Contractor Selection and Tender Management</h4>
            <p>We obtain and compare contractor quotations against the same drawings, scope and specifications. We assess pricing, experience, registration, capacity and proposed timelines, identifying missing items and suspiciously low rates. We also support negotiations, helping you select a competent contractor who offers value for money rather than simply choosing the cheapest quotation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Residential Construction Project Management</h4>
            <p>We coordinate your architect, engineers, contractor and suppliers, overseeing construction against the agreed budget, quality standards and programme. We follow up on decisions, approvals and site issues, helping keep everything organised and protecting your interests. You can focus on your work and family while experienced professionals oversee the construction of your home.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Residential Construction Monitoring and Progress Reporting</h4>
            <p>We inspect your site at key construction stages, checking completed work against approved drawings and specifications. We identify workmanship concerns, incomplete works and delays, then provide clear progress reports supported by dated photographs. You know what has been done, what needs attention and whether construction is progressing as planned without visiting the site every day.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Residential Construction Cost Control and Budget Management</h4>
            <p>We track construction expenditure against your approved budget and forecast the likely final cost. We verify contractor payment claims against work completed, review additional works and assess proposed changes before approval. You maintain control over your construction spending, avoid unnecessary payments and understand where every shilling is going.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Residential Construction Scheduling and Resource Management</h4>
            <p>We prepare and monitor a practical construction programme covering work stages, labour, material deliveries and completion milestones. We track progress, identify delays early and follow up on activities that could affect completion. You have a clearer idea of when each stage should finish and when you can realistically expect to move into your new home.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Residential Construction Risk, Issue and Change Management</h4>
            <p>We assess proposed changes to layouts, finishes and materials before work proceeds, explaining their impact on construction costs and completion time. We document approvals and help resolve site issues before they become expensive problems. Already experiencing delays or budget overruns? We review project records, quantities and payments to establish what went wrong and recommend corrective action.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Residential Construction Stakeholder Management and Communication</h4>
            <p>We coordinate communication between you, your architect, engineers, contractor and suppliers. We establish clear reporting routines, follow up on decisions and outstanding information, and document important instructions. Everyone understands their responsibilities, reducing misunderstandings, conflicting instructions and avoidable construction delays.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Residential Building Completion, Snagging and Handover Services</h4>
            <p>Before moving into your new home, we help identify defects, unfinished items and workmanship issues through a structured snagging process. We document outstanding issues, follow up with the contractor and monitor their resolution during the defects liability period. You have a clear record of what needs fixing and what has been completed before handover.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Completion, Snagging and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Residential Construction Completion and Contract Closure</h4>
            <p>We review the completed work against your building contract, assess outstanding claims and variations, and support final account settlement. We also help track completion documents, retention and defects obligations in line with your contract. You close your engagement with the contractor with a clear understanding of what has been delivered, what has been paid and what remains outstanding.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Residential Construction Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile your final construction account, checking the contract sum, approved changes, contractor payments and outstanding amounts. We compare actual expenditure with your original budget and explain significant cost differences. You receive a clear financial record of what your home cost to build, giving you accountability and useful information for future property decisions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Residential Construction Post-Project Review and Lessons Learned</h4>
            <p>We compare your home's final construction cost and completion timeline against the original plan, explaining significant differences and recording lessons learned. Where project information allows, we provide cost benchmarks per square metre and by building element. You gain useful insights for future extensions, renovations or other property investments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Residential Building Documentation and Records Management</h4>
            <p>We organise important project records, including approved and as-built drawings, certificates, warranties, manuals, specifications, contractor details and payment records. You receive an accessible record of your home's construction, making it easier to arrange maintenance, repairs, renovations, valuation or a future sale without searching through scattered documents.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEYING SERVICES
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep
       panel, who said it under each.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Our Clients Say <span>About Our Quantity Surveying Services</span></h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“When I am overwhelmed I call him to help.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Basically, they helped us manage our construction project from a cost point of view.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Construction Phase Control, then the call to action in the quieter line
       treatment, after the first quotes, as on the Contractors page. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       6. QUANTITY SURVEYORS WHO OFFER A FREE COST REVIEW FOR PEOPLE BUILDING A HOUSE IN KENYA
       The Contractors page's design (#crest-consult): the title and the line under it; the offer on Deep beside who you'll be speaking to;
       what the call leaves you with as eight numbered points on a White panel; why before the contractor, and who the call is for; then how
       it works, read down one column, beside the call panel. Point 08 and everything after it are folded away until the Lime "Show More"
       button opens them (script.js), as the Word file's comment asks; without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors Who Offer a Free Cost Review <span>for People Building a House in Kenya</span></h2>
        <p class="cs-sub">Crest Cost Consultants offices are based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your estate, apartment block or affordable housing scheme stands before you sign with a contractor, launch sales or release a lender’s drawdown. Whether you’re appraising land, holding drawings, comparing tenders, selling off-plan or already on site, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Our lead QS is involved in every review. We are a lean team, so each call gets personalized attention, and we use technology to multiply the accuracy of the numbers. You are never handed to a junior.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row; 08 behind the "Show More" button -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range</p><p>per unit and per square metre, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when sales income starts to carry the project.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your scheme.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding and sales plan.</p></li>
        </ol>
        <div class="wh-more" id="dc-more-points">
          <ol class="dc-list" start="8">
            <li><p class="dc-name">A 12-point housing cost-control checklist</p><p>to take to every meeting.</p></li>
          </ol>
        </div>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the same "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have land and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">Based abroad</a>? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video, so we walk the site together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, architect or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
          </div>
          <div class="cs-talk">
            <p>Want to talk before you submit?</p>
            <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903 141</a>, or chat with us now on <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
          </div>
        </div>
      </div>
      <button class="wh-toggle dc-toggle" type="button" aria-expanded="false" aria-controls="dc-more-points dc-more-rest" data-more="Show More" data-less="Show less" hidden><span class="dc-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       7. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO WATCH YOUR HOUSE MONEY FROM PLOT TO FINAL BILL
       The Our Story page's reading column (.os-sec, on White): the title centred under the small label, the line in bold, then the five
       paragraphs in a readable column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="ho-why" aria-labelledby="ho-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ho-why-title">Construction Project Managers in Kenya <span>Who Watch Your House Money from Plot to Final Bill</span></h2>
      <div class="os-copy">
        <p><strong>Crest Cost Consultants keeps the full cost of your build in one pair of hands.</strong></p>
        <p>On a house build, everyone sees a slice. The architect sees the drawings. The engineer sees the structure. The fundi or contractor sees the work. A relative or friend sees who comes and goes. Almost nobody’s job is to watch what each change does to your budget, and that gap is where money disappears.</p>
        <p>A builder knows how to build, but he’s also the one pricing the work and telling you what you owe. Nobody is checking him.</p>
        <p>Crest Cost Consultants fills the gap. Our team has people with experience in all aspects of construction. We follow your build from the first budget to the final bill, so we see how one decision affects every other.</p>
        <p>That matters because a house is a chain. The drawings set the quantities. The quantities set the quotes. The quotes set your budget. Your budget sets what you save, borrow and send. The builder’s pace sets how long you wait. Every extra sets the final bill. Every link ends in your pocket.</p>
        <p>So we don’t treat your house as a drawing to be completed. We treat it as your savings becoming a home, and we watch that conversion closely.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after
       "...Who Watch Your House Money from Plot to Final Bill". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. QUANTITY SURVEYORS IN KENYA WHO SPEAK UP BEFORE A HOUSE BUILD GETS EXPENSIVE
       The Contractors page's design (#crest-edge): a Deep band, the title centred and its two lines, the six ways as numbered rows (04-06
       and the closing paragraph opening with the Lime "Show More" button).
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Quantity Surveyors in Kenya <span>Who Speak Up Before a House Build Gets Expensive</span></h2>
        <p class="eg-sub"><strong>Six ways Crest Cost Consultants protects your house budget, starting before the first bag of cement.</strong></p>
        <p class="eg-sub">We don’t wait for the expensive problem to show itself.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Early Cost Control: 7%-10% Average Saving</h3>
            <div class="eg-body">
              <p>By the time a builder is on site, the big decisions are already made: size, layout, finish, who builds. Crest Cost Consultants joins at the budget, design and quote stage, while you can still question scope, compare options and test prices. Clients who start with us early save <strong>7%-10%</strong> on average. On a KES 20 million house, that’s KES 1.4 to 2 million. Owners who call after problems start have often already spent 20% to 25% extra.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Site Judgement</h3>
            <div class="eg-body">
              <p>A quote can look fair on paper and make no sense on your plot. Our team has people with prior experience in all aspects of construction, so you’re covered all round. You get someone who tells you whether the sums match what the work really takes.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Extra Questioned</h3>
            <div class="eg-body">
              <p>“Cement has run out.” “We hit rock.” “There’s an extra nobody mentioned.” Most people pay, because the site stops if they don’t. We ask six questions first. Why has this come up? Was it in the original price? Do you need it? Is the quantity right? Is the rate fair? Whose cost is it? You stop treating every new cost as unavoidable.</p>
            </div>
          </li>
      </ol>
      <!-- rows 04-06 and the closing paragraph: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="4">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Overruns start as small errors nobody caught. A 50kg bag of cement runs from about KES 700 to KES 850 depending on brand and shop, so a quote that just says “cement” can hide a lot. We check quantities, brands and rates before the numbers reach you.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">A Second Opinion Before You Pay</h3>
            <div class="eg-body">
              <p>The person building your house is also the one telling you what you owe. We check each payment request against the work done and the agreed price, so money leaves your account for finished work, and you can see where it went.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">One Firm from Budget to Final Bill</h3>
            <div class="eg-body">
              <p>Architect, engineer, fundi, a relative on site: each sees a slice. We hold the full cost picture from feasibility to the final account, so you stop asking four people what one decision means for the whole house.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We’d rather tell you today that your budget is too low, a quote is padded or a saving isn’t worth it than let you find out six months from now with the money gone. That includes telling you when the quote you like is the wrong one. Independent quantity surveying means making the real cost of building visible, not making the process look smooth.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       9. CONSTRUCTION PROJECT MANAGERS IN KENYA FOR PEOPLE BUILDING THE BIGGEST PURCHASE OF THEIR LIVES
       The Contractors page's design (#crest-fit, its styles and scroll motion): eight views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_housing_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_housing_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Construction Project Managers in Kenya <span>for People Building the Biggest Purchase of Their Lives</span></h2>
        <p class="wk-sub"><strong>Crest Cost Consultants isn’t the right quantity surveyor for every house. Here are some <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors which we help most</a>, so you can tell in a minute whether we fit yours.</strong></p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You own a plot and have no plan yet</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['plot'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have land, savings and an idea, but you don’t know who to hire first or what the house will cost. Everyone you ask gives a different number. We price the house before you spend, set out who to hire and in what order, and show you how much to save and when.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re holding a quote and can’t tell if it’s fair</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['quote'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A fundi, a contractor or an online calculator gave you a figure. It might be right, but how would you know? We go through it line by line for missing items, wrong quantities and padded rates, and tell you what to question before you sign.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re mid-build and the last payment request felt wrong</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The cement has run out. They hit rock. There’s an extra nobody mentioned. You paid, because the site stops if you don’t. We check each request against the work done and the price agreed, so you pay for progress, not pressure.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re building with a spouse or siblings</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['family'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Several people are paying, and everyone has a different idea of what’s been spent. We give you one set of numbers everyone can see, so money doesn’t become the argument.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re building to retire in or to rent out</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['retire'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your house has a job to do, and a build that runs over or drags on delays it. We plan the cost and watch it as the work goes on, so the house you finish fits the budget and the date your plan needs.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your build has already gone wrong</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['wrong'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Costs have jumped, work has stalled or the builder has gone quiet. It isn’t too late. We go through the records, quantities, prices and contract, and tell you what you’ve paid for, what’s owed and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The homeowners we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>They want accurate numbers over comfortable guesses, honest advice over reassurance and long-term value over the lowest fee. They pay against finished work, decide on evidence and deal with problems while they’re small. Most of our residential work has been on houses in the KES 10 million to KES 30 million range, from bungalows to mansions. That’s the standard Crest Cost Consultants is built around.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we’re not for</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['notfor'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We’re not the right firm for a very small or simple house, where our fee could be close to what we’d save you. We’ll say so on the first call and point you to someone who can help. We’re also not for anyone who wants a quick, unchecked estimate, or a quantity surveyor to punish a builder. We’ll be fair to everyone on your project, and that’s how disputes stay out of it.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the views. -->
  <?php crest_results( 4, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEYING SERVICES (again)
       The second set of quotes (the Diaspora page's #crest-say-again: the shared styles and slider), on Paper, who said it under each.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">See What Our Clients Say <span>About Our Quantity Surveying Services</span></h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“When I am overwhelmed I call him to help.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Basically, they helped us manage our construction project from a cost point of view.”</p></blockquote><figcaption>Client feedback</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       11. QUANTITY SURVEYOR OPTIONS IN KENYA FOR HOME BUILDERS: COMPARE BEFORE YOU PAY
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button): three options show until the button opens
       the other four (script.js), as the Word file's comments ask; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Quantity Surveyor Options in Kenya for Home Builders: <span>Compare Before You Pay</span></h2>
        <p class="cp-sub"><strong>See what each way of handling the money protects on your house, and what it leaves exposed.</strong></p>
        <p class="cp-sub">The question isn’t whether you can build a house without a quantity surveyor. Plenty of people do. It’s what you’re exposed to when you can’t tell a fair price from a padded one.</p>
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
              <th scope="row">Manage it yourself with a fundi</th>
              <td data-label="What you gain">Full control and no separate fee</td>
              <td data-label="What stays exposed">You carry the costing, quotes, payments and extras alone, with no way to tell a fair price from a padded one</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What stays exposed">The person pricing and building your house is also the one telling you what you owe, so nobody is checking them</td>
            </tr>
            <tr>
              <th scope="row">Copy a friend’s costs or use an online calculator</th>
              <td data-label="What you gain">A quick starting figure and real experience</td>
              <td data-label="What stays exposed">Their house had a different design, finish and year. Construction input prices rose 5.73% in one quarter this year, and published guides run from KES 48,750 to KES 122,860 per square metre</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s estimate</th>
              <td data-label="What you gain">Familiar face and no extra appointment</td>
              <td data-label="What stays exposed">An early estimate isn’t a tested budget, and the architect designs the house but isn’t there to check what you’re charged</td>
            </tr>
            <tr>
              <th scope="row">Call a quantity surveyor only after trouble starts</th>
              <td data-label="What you gain">Help once the problem is obvious</td>
              <td data-label="What stays exposed">Design and quote decisions are mostly locked in, and owners who call after problems begin have often already spent 20% to 25% extra</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest quantity surveyor</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy, independence or thoroughness, and one missed item can cost more than the fee saved</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A tested budget before you spend, quotes checked line by line, payments tied to finished work and cost control to the final bill</td>
              <td data-label="What stays exposed">It takes a deliberate decision before you spend, and on a very small or simple house our fee can be close to what we’d save you</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">A 1% quantity error on a KES 20 million house is KES 200,000, and it’s the cheapest mistake to catch before you build. The most expensive decision isn’t always the biggest bill. <span>Sometimes it’s choosing not to have anyone check it.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison.
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO HELP YOU FINISH THE HOUSE YOU PLANNED
       The Commercial Buildings page's design (#crest-win): the title and its line centred, the opening paragraphs, then the five lines as
       ticks beside the photo (crest_housing_win_image() in functions.php), and the closing paragraph under them.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers in Kenya <span>Who Help You Finish the House You Planned</span></h2>
      <p class="wn-sub">Crest Cost Consultants gives you what most home builders never have mid-build: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. As one put it: <em>“Peace of mind. He was very honest and I appreciated it.”</em></p>
          <p class="wn-lead">When you’re building a house, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what the house will cost before you pay a deposit.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you’ve paid, what’s been built and what’s left.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell a fair payment request from a pressured one.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what each extra costs before you say yes.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can get on with your job, your business or your family without wondering what’s happening on site.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_housing_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting their completed house" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">On handover day, you walk in knowing the decisions made sense, every shilling is accounted for and the house is yours, whether it’s the one you’ll live in or the one that will pay you rent. You get there without months of wondering what was happening behind the scenes.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. QUANTITY SURVEYORS IN KENYA WHO TREAT YOUR HOUSE MONEY AS YEARS OF HARD WORK
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment C16).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors in Kenya <span>Who Treat Your House Money as Years of Hard Work</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder of Crest Cost Consultants</p>
        <div class="fd-copy">
          <p>Stephen Mwangi first heard about quantity surveying in high school, through his brother. School fees ruled out his first plan, aviation, and construction pulled him in. He started practising in 2018, while still at campus, working for a contractor. He priced work and ran sites.</p>
          <p>Since then he has worked on about 20 residential projects, from bungalows to mansions, mostly between KES 10 million and KES 30 million. What drives him is accountability. When you work for someone else, the responsibility stops above you. When it’s your own firm, it stops with you. And behind every house is someone’s hard-earned money, often years of savings.</p>
          <div class="wh-more" id="fd-more">
          <p>He also saw what homeowners put up with in traditional practices: copy-and-paste estimates, slow responses and a consultant who disappears until the invoice. So <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> is a lean team, where anyone we employ reports directly to the lead QS. We treat every house as its own, put accuracy and honesty first and would rather tell you an uncomfortable truth today than a comfortable one that costs you later. We’re also building towards a more transparent, technology-led way to track cost and progress.</p>
          <p>That belief goes beyond our client work. We’ve supported community projects, including an access road and perimeter upgrade for an estate in Ruaka.</p>
          <p class="fd-close">We’re not just helping people put up buildings. We’re helping them turn years of hard work into a home worth passing on.</p>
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
       14. QUANTITY SURVEY FIRM IN KENYA WHICH GUARANTEES THEIR WORK ON YOUR HOUSE
       The Commercial Buildings page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the guarantee's line, the
       question in bold, then the paragraph; "Savings of 7%-10% on Your House Cost" on a Deep panel with the nine ways in two columns and
       "Why Starting Early Matters" under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Survey Firm in Kenya <span>Which Guarantees Their Work on Your House</span></h2>
        <p class="gt-intro">Our Cost Certainty Guarantee: we hunt for avoidable cost before it reaches your savings, and nothing in your budget changes without you knowing why.</p>
        <p class="gt-lead">What if someone were actively looking for every avoidable cost on your house before it became your problem?</p>
        <p>That’s the thinking behind the <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> Cost Certainty Guarantee. It comes from working with 50+ clients, about 20 of them residential, not from promises that sound good on paper.</p>
      </div>
      <!-- the savings: a Deep panel, the heading and paragraph across the top, the nine ways in two columns, then why starting early matters -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">Savings of 7%-10% on Your House Cost</h3>
          <p><strong>Start with us early, and we guarantee to use every cost-control tool within our scope to help you reach an average saving of 7%-10%.</strong> On a KES 20 million house, that’s KES 1.4 to 2 million. Here’s where it comes from:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging padded rates against today’s prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors and subcontractors</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotes instead of taking the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting wrong quantities before you pay for them</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Cutting what the house doesn’t need before it’s built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding cheaper ways to get the same function and finish, never at the cost of structure</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking every extra before it’s added to your bill</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Going through contractor claims for what’s genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing what you’ve spent with your approved budget as the work goes on</span></li>
        </ul>
        <!-- why starting early matters: the same heading treatment, under the nine ways -->
        <div class="gt-means gt-means--early">
          <h3 class="gt-sub">Why Starting Early Matters</h3>
          <p>The earlier we join, the more we can change. Once a builder is on site and problems show up, much of the saving is gone. In our experience, owners who bring in cost control at that point have often already spent <strong>20%-25%</strong> extra. Already building? Call us anyway, and we’ll tell you honestly what can still be saved.</p>
          <p>You can’t guarantee cost certainty after the money is committed. And on a very small or simple house, our fee can be close to what we’d save you. We’ll say so on the first call and point you to someone who can help.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. OUR UNCONDITIONAL PROMISE TO YOU, OUR CONDITIONAL PROMISE: HELPING KEEP YOUR BUILD DISPUTE-FREE, IF THINGS STILL GO WRONG,
       GUARANTEED ACCOUNTABILITY, NOT A PROMISE THAT NOTHING CHANGES
       The Commercial Buildings page's promises (#crest-sides, its styles and "Read more" buttons): the two promises one under the other,
       the later lines of each opening with its round button; "If Things Still Go Wrong" as a centred heading over its lines; "Guaranteed
       Accountability..." on a Deep panel with its three lines, ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise to You</h3>
          <div class="gs-body">
            <p class="gs-point">Things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">You’ll know where your money is going,</strong> as the house develops.</li>
              <li><strong class="gs-lede">You’ll hear about every change before you agree to it:</strong> why it came up, what it costs and what it does to your total.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li><strong class="gs-lede">You’ll get clear updates</strong> on what’s happening on site and where you stand financially.</li>
                <li><strong class="gs-lede">You’ll hear the truth, even when it’s inconvenient.</strong> If your budget is unrealistic, we’ll say so. If a quote is padded, we’ll challenge it. We’ll never recommend a saving that weakens a structural requirement.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Build Dispute-Free</h3>
          <div class="gs-body">
            <p class="gs-point">We’ll do our part. A dispute-free house also needs yours.</p>
            <p>That means:</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">Paying against finished, checked work,</strong> and paying what’s properly due when it’s due.</li>
              <li><strong class="gs-lede">Giving us the decisions and information we ask for, on time.</strong></li>
              <li><strong class="gs-lede">Following the agreed steps,</strong> including not agreeing extras with your builder on site without telling us first.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When you do, Crest Cost Consultants actively manages the cost side of your build to reduce what leads to disputes. We spot problems early, write down every decision, assess claims fairly and keep the money position visible. Preventing a dispute is far better than winning one later.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">If Things Still Go Wrong</h3>
        <p class="gs-point">What we promise, and what stands behind it.</p>
        <p>Designs change. Plots throw up surprises. Builders make claims. We’ll never promise your house won’t get more expensive. We promise you’ll understand why. If a genuine dispute arises despite proper management, we’ll aim for a fair, documented and amicable settlement before it escalates. Our work is also backed by Professional Indemnity Insurance, so there’s protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">Guaranteed Accountability, Not a Promise That Nothing Changes</h3>
        <p><strong>It’s a promise that nothing changes in your money without you knowing why.</strong></p>
        <ul class="gs-ifs">
          <li>Start early, and we work to save you 7%-10%.</li>
          <li>Stay with us, and you’ll know where every shilling is going.</li>
          <li>Pay against finished work and follow our advice, and we’ll do our part to keep the build dispute-free.</li>
        </ul>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
    <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, full width, then the call to action line, as on the Commercial Buildings page -->
    <?php crest_results( 5, 'deep', 'h3' ); ?>
    <div class="gs-wrap">
      <?php crest_cta( 'line' ); ?>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR PEOPLE BUILDING A HOUSE IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the seventeen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About Our <span>Quantity Survey Services for People Building a House in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do for someone building a house?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the money side of your build. Crest Cost Consultants works out what the house should cost, prepares the Bill of Quantities, checks quotes, tracks every extra and verifies payment requests. The job isn’t to make your house cheap. It’s to tell you what it should cost and make sure you get what you paid for.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">Do I need a quantity surveyor if I already have an architect and a fundi?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>An architect designs your house but isn’t there to check what you’re charged. A fundi or contractor knows how to build, but he’s also the one pricing the work and telling you what you owe. A quantity surveyor is the independent check on the money side.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">How much does it cost to build a house in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Published 2026 guides put it at roughly KES 48,750 to KES 122,860 per square metre depending on finish: a standard bungalow near the bottom, a mid-range maisonette around KES 53,800 to KES 60,000 and luxury builds above KES 100,000. Architect, engineer and QS fees add about 10% to 15%. Prices also move. Construction input prices rose 5.73% in one quarter this year, and steel is the material to watch. Treat these figures as direction only. We price your actual drawings so you know where you land.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">How much does a quantity surveyor cost, and is it worth it for a house?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Our fee follows the scale of fees under the Architects and Quantity Surveyors Act Cap 525, or an agreed fixed fee paid in stages. After the free consultation we send a written proposal, so you know the fee before you commit. Clients who start with us early save <strong>7%-10%</strong> on average, which is KES 1.4 to 2 million on a KES 20 million house. We can’t promise that in every house. On a very small or simple one, our fee can be close to what we’d save you, and we’ll say so.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">Do I need a Bill of Quantities to build a house?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>Nothing stops you building without one, but you’ll have no fair way to compare quotes or to judge whether an extra is justified. A Bill of Quantities lists every item of work and its quantity, so every builder prices the same house. Many people skip it to save the fee, and stalled builds and overruns are often traced to its absence. A gap found before building costs little, and one found at the final bill costs a lot.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Who do I hire first, and when should the quantity surveyor come in?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Start by finding out whether the budget works, then hire your architect to design the house while we test the cost as the design develops, and your engineer for the structure. The builder comes last, chosen through competing quotes.. Bring us in at the inception stage when giving your client’s brief and budget so as to have the designs done within the limits of the budgetary estimate so as to avoid revisions of drawings and time wastage.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">How do I know whether a fundi’s or contractor’s quote is fair?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Don’t judge it by the total. Ask whether it’s built from a Bill of Quantities or is one lump sum, how much is allowances for work “to be decided”, and who buys the materials and will show you receipts. We go through the quote line by line for missing items, wrong quantities and padded rates, and tell you what to question before you sign.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">How do I pay in stages without getting stuck?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Don’t pay everything up front. Tie each payment to a finished stage, such as foundation, slab, walls, roof or finishes, and check each request against what’s built before you release it. If you give a contractor an advance, a bank advance guarantee can protect that amount. We set up the schedule and check every request.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">My builder says the cement has run out and wants money today. How do I know whether that’s real?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>A shortage can be a real delay, a short quantity in the original price or a way of getting cash early. Ask for delivery notes and receipts, compare them with what the Bill of Quantities allowed and pay for materials delivered, not promised. A bag of cement costs roughly KES 700 to KES 850, so a request can be checked against a real price. For any extra, we ask whether it was in the original price, whether you need it, whether the quantity and rate are right and whose cost it is.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">Can you reduce my costs without hurting quality or safety?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Yes. We challenge rates, correct quantities, compare quotes and find cheaper ways to get the same function and finish. We never recommend a saving that weakens a structural requirement.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">Who is responsible for the safety of my house?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>It’s shared between the structural engineer, the contractor, the consultants and you. A quantity surveyor doesn’t certify structure. Kenya’s construction regulator counted 87 building collapses in five years and blames poor workmanship, substandard materials and missing supervision. What we do is make sure the grades of steel and concrete you pay for are the ones in the specification, and that each stage is inspected before it’s paid for.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">I’ve already started building and I’m worried. Is it too late?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>No, but the earlier we join, the more we can change. Owners who bring in cost control after the builder is on site have often already spent 20% to 25% extra. We’ll go through what’s built and what you’ve paid, tell you honestly what can still be saved and control what’s left.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">What if my builder stalls or disappears?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>We can go through the records, quantities, prices and contracts to establish what’s been built, what you’ve paid and what’s owed. That gives you an independent position to negotiate from. We’re not lawyers, so legal action goes through an advocate, but an accurate cost position is what they’ll need first.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">What is the Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>When you involve Crest Cost Consultants from the start, we use every cost-control tool within our scope to help you reach an average 7%-10% saving. You’ll always know where your money is going, and we’ll tell you the truth even when it’s inconvenient. A dispute-free build also needs you to pay against finished, checked work, give us decisions on time and follow the agreed steps. We can’t promise nothing will cost more. We promise you’ll understand why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>Check registration with the Board of Registration of Architects and Quantity Surveyors of Kenya and a current practising licence, and ask for professional indemnity insurance. Ask how they verify quantities and rates, how they report costs and how they handle extras. A good one answers plainly.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q16" aria-controls="fq-a16" aria-expanded="false"><span class="fq-num">16.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a housing project, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a16" role="region" aria-labelledby="fq-q16"><div class="fq-in">
            <p>The cost of developing a housing project depends on the type of development, number of units, architectural design, structural specifications, finishes, building services, site conditions and location. Affordable housing, apartment blocks, gated communities, student accommodation and large-scale residential estates can have significantly different cost profiles. Published construction rates may offer general guidance, but they change with market conditions, material prices, labour costs and project specifications.</p>
            <p>We believe the underlying cost principles remain the same, regardless of how the market changes: understanding the development concept, accurately measuring quantities, assessing specifications, evaluating building services and accounting for site-specific infrastructure requirements.</p>
            <p>For housing developers, the important consideration is not simply the headline construction cost per square metre, but the actual cost of delivering completed, marketable and financially viable housing units. This includes shared facilities, access roads, parking, drainage, utilities, landscaping and other supporting infrastructure.</p>
            <p>We apply these principles to your actual designs and development requirements to establish realistic construction costs, identify potential cost exposures and support informed investment decisions rather than relying on generic industry averages.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q17" aria-controls="fq-a17" aria-expanded="false"><span class="fq-num">17.</span><span class="fq-text">How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a17" role="region" aria-labelledby="fq-q17"><div class="fq-in">
            <p>Book a free project viability consultation with Crest Cost Consultants. Come to our office at Royal Offices, 4th Floor, Room 49, Mogotio, meet at your plot or join by video. Bring your drawings, any quote, your plot’s location and your latest payment request, or just an idea and a plot. In 90 minutes to 2 hours we tell you whether the house works financially and what to watch. It’s free within Nairobi. Elsewhere, we’ll explain any costs before you agree to anything. If your house is too small or simple for our fee to make sense, we’ll say so.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. RESOURCES TO HELP YOU DELIVER HOUSING PROJECTS SUCCESSFULLY
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review, Commercial Buildings, Residential and Industrial pages.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources to Help You Deliver Housing Projects <span>Successfully</span></h2>
        <p class="rs-sub">Delivering housing projects means balancing tight budgets, construction timelines, quality expectations and the needs of future homeowners. Whether you are building affordable housing, residential estates or multi-unit developments, our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources provide practical guidance, useful tools</a> and industry insights to help you manage costs, make informed decisions and deliver projects without losing sight of their commercial objectives.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Keep up with developments affecting housing construction in Kenya, including building regulations, material prices, construction technologies and industry trends. We explore what these changes mean for project costs, tendering, construction methods and the delivery of housing developments.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating housing projects, preparing tenders, managing contractors, planning procurement and controlling construction costs. Our guides help you navigate the challenges of delivering multiple housing units, from initial pricing and resource planning to completion and handover.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Estimate construction budgets, material quantities, labour requirements and other project costs. Whether you are pricing individual housing units or planning an entire residential development, our calculators provide useful starting figures to support your estimates, tender preparation and resource planning.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of quantity surveying, construction measurement and contract administration. Understand Bills of Quantities, valuations, variations, provisional sums, interim payments and final accounts, helping you manage the commercial details that influence construction costs and project profitability.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Track movements in the cost of building materials, labour and plant in Kenya. Use dated cost information to assess supplier quotations, review tender rates and understand how changing input prices could affect your housing project budget and delivery costs.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting a housing development tender, accepting a contract price or committing resources to construction, have the figures independently examined. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify omissions, questionable rates and potential cost overruns before they affect your project margins.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about quantity surveying and commercial management for housing projects. Learn about tender preparation, contractor valuations, interim payments, variations, cost control and final accounts, and understand how professional support can help you manage housing developments more effectively.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team that values accuracy, integrity and better construction outcomes. Explore opportunities to develop your professional skills and contribute to projects that help deliver quality housing while strengthening your understanding of construction costs and project management.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Strengthen your professional knowledge through learning resources covering measurement, estimating, cost management, procurement, contract administration and project delivery. Our CPD resources support quantity surveyors, engineers, contractors and other built-environment professionals involved in delivering housing projects.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING A HOUSING DEVELOPMENT & NEED CLARITY ON CONSTRUCTION COSTS? WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Housing Development &amp; Need Clarity on Construction Costs? <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Housing developments in Kenya involve substantial financial investments, tight construction budgets and the challenge of delivering quality homes at the right cost. Yet, many housing projects experience budget overruns, construction delays and unexpected expenses because initial cost estimates were not properly assessed, bills of quantities missed critical items or contractors were selected based solely on the lowest tender.</p>
          <p>At Crest Cost Consultants, we help housing developers, property investors and construction companies establish realistic project budgets and maintain control over costs from the earliest planning stages. Whether you are developing affordable housing units, apartment blocks, gated communities, residential estates or large-scale housing schemes, we provide the professional cost consultancy and project management support needed to protect your investment.</p>
          <p>Through detailed cost planning, thorough tender evaluations, procurement management and continuous cost monitoring on site, we help identify financial risks early, minimise unnecessary expenditure and ensure your development remains aligned with its budget, quality standards and delivery objectives.</p>
          <p class="ak-key">Protect your investment and deliver quality housing with greater financial confidence. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your housing development.</p>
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
