<?php
/**
 * Commercial Buildings page (/commercial-buildings/).
 * Used automatically for the page whose URL slug is "commercial-buildings" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors page (the page shares its styles: every .crest-contractors rule in style.css covers
 * .crest-commercial-buildings too): the home page's hero with this page's own headline, line and nine points, then "Companies We Have
 * Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. The lists in functions.php
 * (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo or figure
 * changed there changes here too. Then, word for word from "Commercial Buildings.docx" (9 December 2026):
 * "Construction Project Managers for Commercial Buildings in Kenya" (#crest-abroad: the photo beside the first three paragraphs, the
 * round button opens the other four), "...Which Knows Why Commercial Builds Miss Their Numbers" (#crest-wrong: the four checks),
 * "Quantity Survey Services for Commercial Buildings in Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page),
 * "...Client Reviews" (#crest-say), the free review (#crest-consult: points 05-08, who it is for and how it works behind "Show More"),
 * "...Who Keep You Earning" (#crest-edge: rows 02-06 behind "Show More"), the eight views with photos (#crest-fit, photos in
 * crest_commercial_fit_images()), "...Business Owners Reviews" (#crest-say-again), the comparison (#crest-compare: two options showing,
 * the rest behind the round button), "...Which Helps Owners Open on Plan" (#crest-win), the founder (#crest-founder: the later paragraphs
 * behind "Show More", the "Learn More About Us" button), the guarantee (#crest-guarantee) and the promises (#crest-sides), the FAQ
 * (#crest-faq), "Resources for Better Construction Cost Decisions" (#crest-resources: all nine cards, in the Word file's words) and
 * "Planning a Commercial Development and Need Clarity on Costs?" (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at six places: the five "Results at a Glance" groups and the call to action (crest_results() and
 * crest_cta() in functions.php) sit after the four checks (group 1, the card), after the first reviews (group 3, the line), after the
 * numbered rows (group 2, the card), after the second reviews (group 4, the card) and after the promises (group 5, the line, as on the
 * home page); after "...Open on Plan" there is no sixth group, so the Teal Dark band alone.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 9 December 2026 (which names the page https://crestcostconsultants.com/commercial-buildings/).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Commercial Buildings page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Commercial Buildings in Kenya | Crest';
$crest_seo_desc  = 'Avoid overruns with quantity surveyors for commercial buildings in Kenya. Target 7–10% savings by engaging early. Book a FREE review.';
$crest_seo_keys  = 'quantity surveyors for commercial buildings in Kenya, construction project managers for commercial buildings in Kenya, quantity survey firm for commercial buildings in Kenya, quantity surveyors for commercial builds in kenya, quantity surveyors for commercial building owners in kenya';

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
      "@id": "https://crestcostconsultants.com/commercial-buildings/#webpage",
      "url": "https://crestcostconsultants.com/commercial-buildings/",
      "name": "Quantity Surveyors for Commercial Buildings in Kenya | Crest",
      "headline": "Quantity Surveyors for Commercial Buildings in Kenya",
      "description": "Avoid overruns with quantity surveyors for commercial buildings in Kenya. Target 7–10% savings by engaging early. Book a FREE review.",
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
        "@id": "https://crestcostconsultants.com/commercial-buildings/#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/commercial-buildings/#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/commercial-buildings/#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/commercial-buildings/#service"
      },
      "keywords": [
        "quantity surveyors for commercial buildings in Kenya",
        "construction project managers for commercial buildings in Kenya",
        "quantity survey firm for commercial buildings in Kenya",
        "quantity surveyors for commercial builds in Kenya",
        "quantity surveyors for commercial building owners in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/commercial-buildings/#service",
      "name": "Quantity Surveying and Project Management for Commercial Buildings in Kenya",
      "serviceType": [
        "Quantity surveying for commercial buildings",
        "Construction project management for commercial buildings"
      ],
      "description": "Avoid overruns with quantity surveyors for commercial buildings in Kenya. Target 7–10% savings by engaging early. Book a FREE review.",
      "url": "https://crestcostconsultants.com/commercial-buildings/",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/commercial-buildings/#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/commercial-buildings/#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-a-typical-client-journey-for-construction-of-a-commercial-building.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-a-typical-client-journey-for-construction-of-a-commercial-building.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/commercial-buildings/#breadcrumb",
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
          "name": "Commercial",
          "item": "https://crestcostconsultants.com/commercial-buildings/"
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
<main id="content" class="crest-page crest-commercial-buildings">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Commercial</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Buildings</span></span> <span class="w"><span style="--i:5">in</span></span> <span class="w"><span style="--i:6">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Tested quantity surveyors for commercial buildings in Kenya. Return-protecting cost control, so your offices, retail space or business premises open on budget and on time, and every shilling you spend works toward the return you built for.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average saving when we start early.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know the building pays before you commit.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">The opening date protected.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Uninterrupted real-time live feed to track progress.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Fit-out and landlord works costed separately.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No variation or payment certificate goes unchecked.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A QS team that has worked on bank premises.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Savings that never touch the structure.</span></li>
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
       2. CONSTRUCTION PROJECT MANAGERS FOR COMMERCIAL BUILDINGS IN KENYA
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_commercial_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Construction Project Managers <span>for Commercial Buildings in Kenya</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_commercial_image() ); ?>" alt="A commercial building project in Kenya, from the plans to the finished premises" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re looking for <strong>construction project managers for commercial buildings in Kenya with quantity survey experience</strong>, and you’re building offices, retail space, hospitality premises or a new home for your own business, whether you’re about to commit capital or are already mid-build, this is for you.</p>
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than <strong>KES 10.34 billion</strong>, across residential, commercial, industrial, government, NGOs and infrastructure work. Our team has worked on commercial premises where the stakes were high and the finish had to be right, including a bank headquarters remodel, airline office, high-end mixed use development and a bank branch rollout.</p>
          <p>You already know how a commercial build feels. The money in those walls isn’t working anywhere else. If you’re a landlord, it’s waiting on tenants. If you’re a business owner, it could have gone into stock, staff or a second branch. And the dates don’t move: a tenant’s move-in, a lease start, a launch.</p>
          <div class="wh-more" id="ab-more">
            <p>Then the message arrives. Handover has slipped a month. A tenant wants changes before signing, and it comes through as a “small extra”. A certificate is due on Friday, and you pay it without being sure it’s right, because the site stops if you don’t.</p>
            <p>The margins don’t forgive this. Nairobi’s Grade A office yields have sat near 8.5% for three years, about what Treasury bills pay. At that level, an overrun isn’t a sting. It decides whether the building was worth building. And you’re making those calls while running a portfolio or a business.</p>
            <p>That stretch of a project is more common than anyone admits, and it doesn’t mean you missed something. We’ve seen owners go through it, and we’ve stood on the contractor’s side too. Our team has priced work, run sites and put valuations together. He knows how a rate gets padded and how a variation gets dressed up, so he also knows when a claim doesn’t hold.</p>
            <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built for this stretch of the project. We exist for the commercial owner who needs someone independent in the room when money is committed, spent and claimed, so the building you finish still pays for itself.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEY FIRM FOR COMMERCIAL BUILDINGS IN KENYA WHICH KNOWS WHY COMMERCIAL BUILDS MISS THEIR NUMBERS
       The Contractors page's design (#crest-wrong): the title and its line on Paper; the problem as two halves of the page; the four checks
       on Deep, two by two; then a photo beside the closing paragraphs (crest_commercial_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Survey Firm for Commercial Buildings in Kenya <span>Which Knows Why Commercial Builds Miss Their Numbers</span></h2>
      <p class="wr-sub">Four checks from Crest Cost Consultants for owners whose building has to earn its keep.</p>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with a quantity surveyor before. The budget looked sound, then the mechanical and electrical services came in above what was allowed. Or a tenant’s requirements changed the finish halfway through. Or the cost per square metre you were quoted turned out to be for a building nothing like yours.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That is the danger of costing a project using generic templates. Material prices change, specifications differ, and yesterday’s rates cannot reliably predict tomorrow’s costs. A cost per gross square metre can also create a false sense of certainty, hiding the difference between the space you pay to build and the space you can actually rent or use.</p>
        <p>Worse still, when tenant changes and site instructions are agreed verbally or scattered across paperwork, their financial impact gets lost along the way. By the time your bank, partners or board ask where the money went, you may have a budget on paper but no clear trail of how it was spent.</p>
      </div>
    </div>

    <!-- the four checks (the same names and icons as on the home, Diaspora, Developers and Contractors pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">Crest Cost Consultants doesn’t treat your building as a file or a spreadsheet.</span> We built our approach around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every rate against today’s prices and competing quotes, so an out-of-date number never reaches your lender or your board.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual design, services, finishes and site, and show what each square metre you can rent or use costs you, so the budget fits the building you’re making.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record every variation, tenant changes included, against the original plan and check each certificate against the work done, so you can explain every shilling.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> Our team has worked on bank premises and run sites himself. We use that to judge whether a number makes sense on a real site, and we never recommend a saving that weakens a structural requirement.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_commercial_close_image() ); ?>" alt="A Kenyan quantity surveyor and a commercial building client reviewing plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Clients tell us what they value: honest advice, accurate numbers and knowing where they stand financially. That comes from 50+ clients and projects worth more than <strong>KES 10.34 billion</strong>, including commercial, residential, government and data-centre work.</p>
          <p class="wr-last">We don’t just calculate what your building might cost. <b>We question the assumptions, track every change and challenge the costs that deserve it</b>, so the building you open earns what you planned.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four checks, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR COMMERCIAL BUILDINGS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Commercial Buildings in Kenya</span></h2>
        <p class="pm-sub">Every stage of your build is a decision about what the building will earn. <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultant’s services</a> help you make each one with the numbers in front of you.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project feasibility study services</h4>
            <p>Before you commit to a new building, a purchase or a major refurbishment, we test whether the numbers work. We prepare a preliminary budget and cost plan for the scheme, and a cash-flow forecast showing what you will need and when. You compare building, refurbishing and leasing on figures, and your board or lender sees a budget you can defend.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project feasibility study services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project scope and requirements planning</h4>
            <p>Costs drift when the brief is vague. We turn your requirements into a written scope: the specification level, what the landlord provides (Category A, the basic base fit-out), what the tenant provides (Category B, the tenant’s own fit-out), and what the building’s rules allow. Everyone prices the same scheme, and you know who pays for what before work starts.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project scope and requirements planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project planning and budgeting services</h4>
            <p>We prepare a Bill of Quantities (BOQ), the priced list of every item of work, using current Nairobi rates, with imported items such as glass, porcelain and specialist finishes costed separately so exchange-rate movement is visible. If you already hold quotations, we check them for gaps and padded rates. You budget on figures that have been independently tested.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project planning and budgeting services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project risk assessment and management</h4>
            <p>We identify what could push a refurbishment or fit-out over budget or past a lease date: price and exchange-rate movement on imported items, long delivery times, landlord approvals, restricted working hours and unforeseen conditions in an existing building. Each risk is rated and given an allowance where that makes sense. You see the exposure before you commit.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project risk assessment and management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor selection and tender management</h4>
            <p>We invite competitive quotations, compare them item by item, check each bidder’s registration and previous work, and ask for experience in occupied or live buildings where that applies. We negotiate rates on your behalf and record why each bidder was chosen or ruled out. You appoint a contractor who can work within your building’s constraints.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Contractor selection and tender management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Construction project management</h4>
            <p>Once the contractor is on site, we manage the works on your behalf. We agree the programme against your lease or opening dates, coordinate the design team, contractor and property manager, handle landlord approvals and instructions, and report on progress and cost. You have one accountable person running the works while you keep running the business.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Construction project management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Project monitoring and progress reporting</h4>
            <p>Our team inspects the works at the key stages, including first-fix services, partitions, ceilings, finishes and workmanship, and sends you a written progress and cost report with dated photos you can read on your phone. You see what has been done, and what it has cost, without walking the site every week.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project monitoring and progress reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Project cost control and budget management</h4>
            <p>Each month we compare spending and commitments with the approved budget, and forecast the final cost. We check each payment request against the work completed before you release anything, and record every variation against the original budget, including any landlord or tenant allowance. You see where each shilling went, and your finance team has figures it can rely on.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project cost control and budget management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Project scheduling and resource management</h4>
            <p>We build the programme with the contractor, working backwards from the date you need the space: the order of work, long-delivery items, night-only or restricted working hours and the labour needed each month. We track it every week and flag slippage early. You know whether the space will be ready on the day your lease, tenant or launch date requires.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project scheduling and resource management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Project risk, issue and change management</h4>
            <p>Layouts, tenant requirements and designs change during works. We log each change, price it and get your written approval before the work goes ahead, so a late decision never becomes a surprise on the invoice. If a project is already stalled or over budget, we audit the records, quantities and contract to establish where you stand.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project risk, issue and change management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Stakeholder management and communication</h4>
            <p>The landlord, property manager, tenants, design team, contractor and your board often hear different versions of events. We set meeting routines, one reporting format and clear channels, and we confirm decisions in writing. Everyone works from the same facts, and you are not the go-between.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Stakeholder management and communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Project closeout and handover services</h4>
            <p>We support completion, snagging and the defects period, so faults in the finished space are recorded and put right by the contractor before tenants move in or you reopen floors. The space is handed over with a clear, dated record of what was found, what was fixed and what remains outstanding.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project closeout and handover services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Project completion and contract closure</h4>
            <p>A project is not closed when the space is occupied. We confirm the work matches the contract, record the completion certificate, release or hold retention as the contract requires, and settle outstanding claims. You finish with every obligation accounted for, and no loose ends to disturb your next lease or audit.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project completion and contract closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Project financial reconciliation and final reporting</h4>
            <p>We reconcile the final account, the agreed total owed to the contractor, so every variation is accounted for, then give you a written report setting the approved budget against what was paid and what the project cost. You hold figures ready for your board, your lender, your auditors or a valuation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project financial reconciliation and final reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Post-project review and lessons learned</h4>
            <p>We compare the final cost and programme with the plan, explain the differences and record what worked and what did not. You get cost per square metre by element and the lessons in writing, so the next floor, building or portfolio refurbishment starts with a more accurate budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Post-project review and lessons learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Project documentation and records management</h4>
            <p>We collect and organise the drawings, as-built drawings, certificates, operation and maintenance manuals, warranties and payment records into one file. When you hand over to facilities management, refinance, sell or face a dispute, the evidence is on hand, and any document can be found in minutes.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project documentation and records management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. BUDGET-HONEST QUANTITY SURVEYORS FOR COMMERCIAL BUILDINGS IN KENYA: CLIENT REVIEWS
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep
       panel, who said it under each.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">Budget-Honest Quantity Surveyors for Commercial Buildings in Kenya: <span>Client Reviews</span></h2>
        <p class="rv-sub">Owners who had capital on the line, in their own words.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I really wanted to know where every coin is going and how I’m spending it.”</p></blockquote><figcaption>Law firm owner, on fitting out her new office</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The exact budget he told me, it fit to the last coin.”</p></blockquote><figcaption>Law firm owner</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“There are things I would have bought that would have been unnecessary. He saved me money.”</p></blockquote><figcaption>Law firm owner</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote><figcaption>Client</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Construction Phase Control, then the call to action in the quieter line
       treatment, after the first reviews, as on the Contractors page. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       6. FREE QUANTITY SURVEYOR COST REVIEW IN KENYA FOR COMMERCIAL BUILDING OWNERS
       The Contractors page's design (#crest-consult): the title and the line under it; the offer on Deep beside who you'll be speaking to;
       what the call leaves you with as eight numbered points on a White panel; why before the contractor, and who the call is for; then how
       it works, read down one column, beside the call panel. Points 05-08 and everything after them are folded away until the Lime
       "Show More" button opens them (script.js); without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Free Quantity Surveyor Cost Review in Kenya <span>for Commercial Building Owners</span></h2>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time, we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your office, retail, mixed-use or warehouse project in Kenya stands before you sign with a contractor or release a lender’s drawdown. Whether you’re based in Kenya, <a href="https://crestcostconsultants.com/hub" style="color:#fff !important;text-decoration:underline !important;">diaspora</a> or a foreigner, and whether you’re appraising a plot, holding drawings, comparing tenders or already on site, the call starts from where you are and the stage your project has reached.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Our lead QS is involved in every review. We are a lean team, so each call gets personalized attention, and we use technology to multiply the accuracy of the numbers. You are never handed to a junior.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row; 05-08 behind the "Show More" button -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range for your building,</p><p>per square metre of gross and lettable area, split into core and shell, services and tenant fit-out, with rates and assumptions written down. It is a range before the design is final, and the bill of quantities (BOQ) gives the exact figure later. A block budgeted for core and shell when your anchor tenant’s fit-out is not allowed for is a yield problem found before launch, not after.</p></li>
          <li><p class="dc-name">A cash-flow read.</p><p>Month by month: equity, bank drawdowns and pre-let or off-plan deposits, when your funding is tightest and when rental or sales income starts to carry the project.</p></li>
          <li><p class="dc-name">Where you are on the map of a build.</p><p>The six stages, and which savings are still open before the design freezes.</p></li>
          <li><p class="dc-name">The cost leaks.</p><p>The three expensive mistakes made before the first brick, and the five little-known places cost leaks on a commercial development, from pricing to final account, with the two that matter most for yours.</p></li>
        </ol>
        <div class="wh-more" id="dc-more-points">
          <ol class="dc-list" start="5">
            <li><p class="dc-name">A spot check of one contractor price list, certificate or variation.</p><p>Bring one. We compare a sample of lines with current Nairobi rates and tell you what looks high before you pay.</p></li>
            <li><p class="dc-name">A value engineering shortlist.</p><p>Two or three elements worth questioning before the design is frozen, often in services, façade or finishes, with the same function and look at lower cost. We never trade structure for savings.</p></li>
            <li><p class="dc-name">A procurement recommendation.</p><p>Traditional or design-and-build, open or closed tender, phased or single package, matched to your funding, tenants and programme.</p></li>
            <li><p class="dc-name">A one-page summary and a 12-point commercial cost-control checklist,</p><p>to take to every contractor and lender meeting.</p></li>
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
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate.</p></div>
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
       7. CONSTRUCTION PROJECT MANAGERS FOR COMMERCIAL BUILDINGS IN KENYA WHO KEEP YOU EARNING
       The Contractors page's design (#crest-edge): a Deep band, the title centred and its line, the three opening paragraphs in a readable
       column, the six points as numbered rows (02-06 and the closing statement opening with the Lime "Show More" button).
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Construction Project Managers for Commercial Buildings in Kenya <span>Who Keep You Earning</span></h2>
        <p class="eg-sub">Crest Cost Consultants holds the whole commercial picture, from feasibility to final account, so the building opens on budget and on date.</p>
      </div>
      <div class="eg-intro">
        <p>On a commercial build, everyone sees a slice. The architect sees the design. The services engineer sees the plant. Your leasing agent sees what tenants want. The contractor sees the work. Almost nobody sees what each change does to the budget and the opening date, and that gap is where the return disappears.</p>
        <p>Crest Cost Consultants fills it. Our lead QS has worked both on a Client’s Consultant side and on the contractor’s side, priced work and run live sites, including bank premises and airline offices where the finish had to be right. We also know a commercial build is a chain: the design sets the quantities, the quantities set the tender, the tender sets your budget and your loan, delays set the opening date, and the opening date sets when rent or trading begins. Every link ends in your return.</p>
        <p>So we don’t treat your building as a document to be completed. We treat it as your capital becoming a rent-earning or business-serving asset, and we watch that conversion closely.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Early Cost Control: 7%-10% Average Saving</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, most big cost decisions are already made. Crest Cost Consultants joins at feasibility, design and tender, while you can still question scope and test rates. Clients who start with us early save <strong>7%-10%</strong> on average. In our experience, owners who bring in cost control after the contractor is appointed can already be 20% to 25% into avoidable spending. With Grade A office yields near 8.5%, about what Treasury bills pay, that margin is worth protecting.</p>
            </div>
          </li>
      </ol>
      <!-- rows 02-06 and the closing statement: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="2">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Site Judgement</h3>
            <div class="eg-body">
              <p>A number can look right on paper and make no sense once the services, façade and finishes meet a real site. We check both, so you get someone who tells you whether the sums hold in the real world.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Change Questioned, Tenant Changes Included</h3>
            <div class="eg-body">
              <p>Variations quietly turn a viable building into one nobody recognises financially. The late tenant request is the classic one: priced high, with no competing rate, because the contractor knows your deadline. We ask why it arose, whether it was in the original scope, whether the quantity and rate are right and whose cost it really is.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Overruns start as small errors nobody caught: a short quantity, a services allowance that was light, a rate from last year. We check, recheck and interrogate before anything reaches you, so every decision rests on numbers that were taken seriously.</p>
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
              <p>Feasibility, cost planning, tendering, cost control, contract administration and claims sit with Crest Cost Consultants. You stop asking five people what one decision means for the whole building.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We’d rather tell you an uncomfortable truth today than let you find an expensive one in six months, when a tenant is waiting and the bank is asking. That’s what independent quantity surveying means: making the real cost of construction visible, not making the process look smooth.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after the
       numbered rows, as on the Contractors page. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. QUANTITY SURVEY FIRM FOR COMMERCIAL BUILDING OWNERS IN KENYA WHOSE RETURN HAS NO ROOM FOR A SURPRISE
       The Contractors page's design (#crest-fit, its styles and scroll motion): eight views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_commercial_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_commercial_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Quantity Survey Firm for Commercial Building Owners in Kenya <span>Whose Return Has No Room for a Surprise</span></h2>
        <p class="wk-sub">Crest Cost Consultants isn’t the right quantity surveyor for every commercial project. Here are some <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">projects and sectors</a> where we do our best work, so you can tell in a minute whether we fit yours.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You’re building offices or retail space to let</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['let'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have the site, the finance and perhaps a tenant waiting. Nairobi’s Grade A office yields have sat near 8.5% for three years, close to what Treasury bills pay, so there’s little room for a mistake. Crest Cost Consultants tests the cost, funding and break-even before you commit, then keeps the budget honest until the final account.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re building premises for your own business</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['own'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>It’s a clinic, a showroom, a school block or a head office, and every shilling in the walls is a shilling not in stock, staff or a second branch. We show you what the building should cost and when it needs to open, so construction doesn’t eat the capital the business runs on.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re opening a hotel, restaurant or other hospitality space</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['hospitality'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The opening date is central to the business case, and every day of delayed handover means lost revenue during the season. We monitor variations, delayed decisions and claims that could push the completion date back, while carefully costing the fit-out to ensure the final finishes match what you budgeted for.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re fitting out or renovating a space</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['fitout'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You’ve leased or bought a building that isn’t ready, the budget is tight and everyone you ask has a different number. We compare what’s on the fundi’s list with what’s actually needed, so you buy only what the space requires and know where every coin is going.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re upgrading an older building to compete</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['upgrade'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Older office stock is still facing high vacancy and stiff competition for tenants, and a refurbishment has to win tenants back without overspending. We cost the upgrade against what it can realistically earn, so the work you pay for is the work that fills the building.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your build is drifting</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['drift'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A tenant has asked for changes, the handover has slipped or a certificate is due and you’re not sure it’s right. It isn’t too late. We go through the records, quantities, rates and contract, and tell you what has happened, what you’ve paid for and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The commercial clients we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>They want accurate numbers over comfortable guesses, honest advice over reassurance and long-term value over the lowest fee. They decide on evidence, follow the agreed contract and deal with problems while they’re still small. Whether it’s your first building or your fifth, that’s the standard Crest Cost Consultants is built around.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we’re not for</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['not'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We’re not the firm for anyone who wants a quick, unchecked estimate for a bank, or a quantity surveyor to punish a contractor. We’ll be fair to everyone on your project, and that’s how disputes stay out of it.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       9. QUANTITY SURVEYORS FOR COMMERCIAL BUILDINGS IN KENYA: BUSINESS OWNERS REVIEWS
       The same quotes again, as the Word file has them (the Diaspora page's second set, #crest-say-again: the shared styles and slider), on
       Paper after the views.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">Quantity Surveyors for Commercial Buildings in Kenya: <span>Business Owners Reviews</span></h2>
        <p class="rv-sub">Owners who had capital on the line, in their own words.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I really wanted to know where every coin is going and how I’m spending it.”</p></blockquote><figcaption>Law firm owner, on fitting out her new office</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The exact budget he told me, it fit to the last coin.”</p></blockquote><figcaption>Law firm owner</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“There are things I would have bought that would have been unnecessary. He saved me money.”</p></blockquote><figcaption>Law firm owner</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote><figcaption>Client</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the second
       reviews. On White, as the quotes above are on Paper. -->
  <?php crest_results( 4, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10. CONSTRUCTION PROJECT MANAGER OPTIONS FOR COMMERCIAL BUILDINGS IN KENYA: COMPARE BEFORE YOU COMMIT CAPITAL
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button). Two options show until the button opens
       the other five (data-show on the table; script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Construction Project Manager Options for Commercial Buildings in Kenya: <span>Compare Before You Commit Capital</span></h2>
        <p class="cp-sub">See what each route protects on a building that has to earn its keep, and what it leaves exposed.</p>
        <p class="cp-sub">The question isn’t whether you can build a commercial property without a quantity surveyor. Plenty of owners do. It’s what you’re exposed to when a rent roll, a loan and an opening date all depend on the same set of numbers.</p>
      </div>
      <div class="cp-table" id="cp-table" data-show="2">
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
              <th scope="row">Manage it in-house with your own team</th>
              <td data-label="What you gain">Full control and no separate QS fee</td>
              <td data-label="What stays exposed">Costing, tendering, certificates, variations and claims land on top of running a business or a portfolio, and tenants’ late changes get priced under deadline pressure</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What stays exposed">The person pricing and building the project is also the one telling you what you owe, so nobody is checking them</td>
            </tr>
            <tr>
              <th scope="row">Buy a design-and-build package at a single price</th>
              <td data-label="What you gain">One price, one party and a faster start</td>
              <td data-label="What stays exposed">The price covers what’s been designed so far, changes are priced by the party holding the contract, and nobody independent tells you whether the price was fair</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s or project manager’s estimate</th>
              <td data-label="What you gain">Familiar faces and no extra appointment</td>
              <td data-label="What stays exposed">An early estimate isn’t a tested budget, and a programme report doesn’t show what changes are doing to your cost</td>
            </tr>
            <tr>
              <th scope="row">Call a QS only after problems start</th>
              <td data-label="What you gain">Help once the trouble is obvious</td>
              <td data-label="What stays exposed">Design, tender and savings decisions are mostly locked in, and owners who call after problems begin have often already spent 20% to 25% extra</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest QS, or one who isn’t registered</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy or independence, and an unregistered QS can’t stand in a court of law as the QS on your project</td>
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
      <p class="cp-close">With Grade A office yields near 8.5%, about what Treasury bills pay, every KES 10 million of overrun needs roughly KES 850,000 a year in extra rent to earn the same return. The most expensive decision on a commercial build isn’t always the biggest bill. <span>Sometimes it’s choosing not to have anyone checking the bill.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       11. QUANTITY SURVEY FIRM FOR COMMERCIAL BUILDINGS IN KENYA WHICH HELPS OWNERS OPEN ON PLAN
       The Contractors page's design (#crest-win): the opening line and the lead-in across the top; the points beside the photo
       (crest_commercial_win_image() in functions.php); then the closing statement.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Survey Firm for Commercial Buildings in Kenya Which Helps Owners Open on Plan</h2>
      <p class="wn-sub">Crest Cost Consultants gives you what commercial owners rarely have mid-build: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. They stop wondering whether the project is running them or whether they’re still in control.</p>
          <p class="wn-lead">On a commercial building, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you budgeted, what you’ve committed, what has changed and why.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell what the contractor has delivered against what you’ve been billed for.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>A tenant’s late request arrives with a price and a date impact before you say yes.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can answer your bank, partners or board with numbers you’ve checked, while you run the business or the portfolio.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_commercial_win_image() ); ?>" alt="A vacant plot before construction, and the finished commercial development after" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">When the building opens, you can look back knowing the decisions made sense, every shilling was accounted for, and the building does the job you built it for. You can sign tenants or open your doors without having spent the project wondering what was happening behind the scenes.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after "...Open on Plan".
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS FOR COMMERCIAL BUILDINGS IN KENYA WHO HAVE WORKED ON BANK PREMISES
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs.
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors for Commercial Buildings in Kenya <span>Who Have Worked on Bank Premises</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder of Crest Cost Consultants, and the projects where the finish had to be right.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi first heard about quantity surveying in high school, through his brother. School fees ruled out his first plan, aviation, and construction pulled him in. He began practising in 2018 while still at campus, working for a contractor.</p>
          <p>The work that gave the profession its weight was commercial. He worked on a high-stakes remodel at Equity’s Upper Hill headquarters, where the stakes were high and the workmanship had to be top notch. During COVID, he ran both the QS work and the site for Absa’s Rongai branch, part of the Barclays-to-Absa changeover, on his own.</p>
          <p>That’s why he runs <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> the way he does. In a commercial building, the numbers matter, and so does what customers, tenants and staff see when they walk in. He also learned what accountability means when the buck stops with you. Behind every commercial building is capital that could have gone somewhere else, and a date someone is counting on.</p>
          <div class="wh-more" id="fd-more">
          <p>He saw what owners put up with in traditional practices: outdated tools, copy-and-paste estimates, slow bureaucracy and a consultant who disappears until the invoice. So Crest Cost Consultants is a lean team. Anyone we employ reports directly to the lead QS. We treat every building as its own, put accuracy and financial integrity first and are building towards a more transparent, technology-led way to track cost and progress. The firm has worked with <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">50+ clients on projects worth more than <strong>KES 10.34 billion</strong>.</a></p>
          <p>That belief goes beyond the job. We’ve supported community projects, including an access road and perimeter upgrade for an estate in Ruaka.</p>
          <p class="fd-close">We’re not just helping people put up buildings. We’re helping them turn capital into a building that earns its place.</p>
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
       13. QUANTITY SURVEYORS IN KENYA WHO GUARANTEE THEIR WORK ON COMMERCIAL BUILDINGS
       The Contractors page's Cost Certainty Guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the line under it,
       the question in bold, then the paragraph; "Savings of 7%-10%, and Why They Matter at a 8.5% Yield" on a Deep panel with the seven
       ways in two columns and the line on yields under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya <span>Who Guarantee Their Work on Commercial Buildings</span></h2>
        <p class="gt-intro">Our Cost Certainty Guarantee: we hunt for avoidable cost before it reaches your return, and nothing changes in your budget or opening date without you knowing why.</p>
        <p class="gt-lead">What if someone were hunting for every avoidable cost on your building before it reached your yield, your loan or your cash flow?</p>
        <p>That’s the thinking behind the Crest Cost Consultants Cost Certainty Guarantee. It comes from working with 50+ clients, not from promises that sound good on paper.</p>
      </div>
      <!-- the savings: a Deep panel, the heading and paragraph across the top, the seven ways in two columns, then the line on yields -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">Savings of 7%-10%, and Why They Matter at a 8.5% Yield</h3>
          <p><strong>Start with us early, and we guarantee to use every cost-control tool within our scope to help you reach an average saving of 7%-10%.</strong> We do it by:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging inflated rates against today’s prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing contractor and services-package quotes instead of taking the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting wrong quantities before you commit to them</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Cutting scope tenants and customers won’t notice or pay for, never at the cost of structure</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing every variation, tenant changes included, before it hits your budget</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking claims for what’s genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with your approved budget as the work goes on</span></li>
        </ul>
        <p class="gt-after">Nairobi’s Grade A office yields have sat near 8.5% for three years, close to what Treasury bills pay. In a market like that, the earlier we join, the more we can protect. Owners who bring in cost control after the contractor is on site can already be 20% to 25% into avoidable spending.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       14. OUR UNCONDITIONAL PROMISE, OUR CONDITIONAL PROMISE, IF THINGS STILL GO WRONG, KNOW THE COST...
       The Contractors page's promises (#crest-sides, its styles and "Read more" buttons): the two promises one under the other, the later
       lines of each opening with its round button; "If Things Still Go Wrong" as a centred heading over its paragraph; "Know the Cost.
       Challenge the Cost. Control the Cost. Protect the Investment." alone on the Deep panel. Then, as on the home page, the fifth
       "Results at a Glance" group (Assurance & Protection) across the band and the call to action line (the Word file's last "Stats and CTAs").
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise</h3>
          <div class="gs-body">
            <p>Things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">You’ll know where the money is going,</strong> as the project develops.</li>
              <li><strong class="gs-lede">You’ll hear about every change before you agree to it,</strong> including a tenant’s request, with its cost and what it does to the opening date.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li><strong class="gs-lede">You’ll get clear updates</strong> on what’s happening on site and where you stand financially, in a form you can pass to your bank, partners or board.</li>
                <li><strong class="gs-lede">You’ll hear the truth, even when it’s inconvenient.</strong> If your budget is unrealistic, we’ll say so. If a price doesn’t add up, we’ll challenge it. We’ll never recommend a saving that weakens a structural requirement.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Project Dispute-Free</h3>
          <div class="gs-body">
            <p class="gs-point">We’ll do our part. A dispute-free project also needs yours.</p>
            <p>On a commercial build, that means:</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">Paying the contractor when payment is properly due.</strong> A late certificate can stall a site and start a dispute .</li>
              <li><strong class="gs-lede">Agreeing the specification, and tenant requirements, by a set date.</strong> Late changes are where costs and delays pile up.</li>
              <li><strong class="gs-lede">Following the agreed contract steps.</strong> That includes not agreeing changes with the contractor on site, or through a tenant’s agent, without telling us first.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When you do, Crest Cost Consultants actively manages the cost side of your project to reduce what leads to disputes. We spot problems early, document every decision, assess claims fairly and keep the financial position visible.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">If Things Still Go Wrong</h3>
        <p>Designs change. Sites throw up surprises. Contractors make claims. We’ll never promise your building won’t get more expensive. We promise you’ll understand why. If a genuine dispute arises despite proper contract management, we’ll aim for a fair, documented and amicable settlement before it escalates. Our work is also backed by Professional Indemnity Insurance, so there’s protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
    <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, full width, then the call to action line, as on the home page -->
    <?php crest_results( 5, 'deep', 'h3' ); ?>
    <div class="gs-wrap">
      <?php crest_cta( 'line' ); ?>
    </div>
  </section>

  <!-- ==================================================================
       15. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR COMMERCIAL BUILDING OWNERS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the seventeen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About Our <span>Quantity Survey Services for Commercial Building Owners in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do on a commercial building project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the money side of the build. Crest Cost Consultants prepares the budget and Bill of Quantities, compares contractor quotes, checks variations and certificates, and tracks spend against your plan. When your bank, partners or board ask where the money went, you have an answer you’ve checked.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How do I know whether a commercial building will pay for itself?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>Test the cost, the funding and the timing of the return before you commit the land, the loan or the contractor. Nairobi’s Grade A office yields have sat near 8.5% for three years, close to what Treasury bills pay (8.7% to 9.1%). At that level, every KES 10 million of overrun needs about KES 850,000 a year in extra rent to earn the same return. We prepare a preliminary budget and cost plan against your design and tell you whether the numbers work. If you’re building for your own business, we test the same budget against what the business can afford.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">How much does it cost to build an office or retail building in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Construction costs vary depending on the design, building specifications, finishes, mechanical and electrical services, site conditions and location. Published construction rates can provide general guidance, but they change with market conditions, material prices, labour costs and project requirements. We therefore do not rely on headline rates alone.</p>
            <p>What remains constant are the underlying cost principles: understanding the design, accurately measuring the quantities, assessing specifications, accounting for building services and evaluating how efficiently the available space is used.</p>
            <p>For commercial developments, an important consideration is what each rentable or usable square metre actually costs once corridors, cores, plant rooms and other non-lettable spaces are accounted for. This is where proper quantity surveying makes a difference.</p>
            <p>We apply these principles to your actual design and project requirements to establish realistic construction costs, rather than relying on generic industry averages. The result is a cost assessment grounded in what you are actually building.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Do I need a quantity surveyor if I already have an architect and a project manager, and when should I bring one in?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>An architect designs and a project manager runs the programme. Neither one is usually checking whether the budget is right or whether each certificate matches the work done. The best time is before the design is frozen and before a contractor is appointed, when scope, materials and rates can still change. You can still bring us in mid-build, but some savings will already have gone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">Will my bank want a quantity surveyor involved?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>Many lenders ask for a Bill of Quantities and cost plan before they release funds, and some send their own surveyor to check each drawdown. Ask your lender what it requires. We prepare the cost plan so the numbers hold up when their surveyor checks them.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">How do I stop tenant changes from blowing the budget and the opening date?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Set a cut-off date for tenant requirements. Price every change before you approve it, with its effect on the opening date, and get a competing rate where you can, because a late change priced under deadline pressure is priced high. We price each request and tell you the cost and the date impact before you say yes. We can’t make the site go faster, since the programme sits with your project manager, but we show you which delays are costing you money and which are yours.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">How can I tell whether a payment certificate is fair?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Compare it with the work actually done and the rates in the contract. Many owners pay because the site would stop otherwise, which is understandable but costly. We measure the work, check the rates and tell you what’s payable before you release funds.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">Should I buy a design-and-build package at a single price?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>It can work, and some owners choose it for speed and one point of contact. The risks are that the price covers only what’s been designed so far, changes are priced by the party holding the contract, and nobody independent tells you whether the price was fair. If you go this way, have your quantity surveyor check the price and the contract before you sign.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">How do I avoid overruns on mechanical and electrical services?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Mechanical, electrical, plumbing and fire protection (MEPFP) often carry a large share of a commercial building’s cost, and they’re where a cheaper unit can replace a specified one without anyone noticing. We measure the services separately, check what’s delivered against what’s specified and make sure test results are on file before you pay. MEPFP-heavy builds are a niche for our lead QS.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">Can you reduce my costs without hurting quality or safety?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Yes. We challenge rates, correct quantities, compare quotes and look for cheaper ways to get the same function and look. Clients who start with us early save <strong>7%-10%</strong> on average. We cut what tenants and customers won’t notice or pay for, and we never recommend a saving that weakens a structural requirement.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">Who is responsible for structural safety on my building?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>It’s shared between the structural engineer, the contractor, the consultants and you. A quantity surveyor doesn’t certify structure. What Crest Cost Consultants does is put cost control and records around the project, so what’s built matches what was approved. For a building that will hold tenants, customers and visitors, that matters. Under the National Building Code 2024, professional bodies say every member of the development team is accountable.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">My build is already on site and the costs are drifting. Is it too late?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>No, but the earlier we join, the more we can change. In our experience, owners who bring in cost control after the contractor is appointed can already be <strong>20%-25%</strong> into avoidable spending. We’ll review what’s been built and paid, tell you honestly what can still be saved and control what’s left. If a claim has landed or the final account won’t settle, we go through the records, quantities, rates and contract to establish an independent position. Legal action goes through an advocate.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">I’m only fitting out or renovating an office. Is a quantity surveyor worth it?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>Often, yes, because that’s where lists get padded and where owners buy things they don’t need. We compare what’s on a contractor’s or fundi’s list with what the space actually requires, and we look for cheaper ways to get the same result. In one office fit-out we advised, repainting and reusing existing partitions instead of adding glass kept the job inside a budget that would otherwise have passed KES 1 million.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">What is the Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>When you involve Crest Cost Consultants from the start, we use every cost-control tool within our scope to help you reach an average 7%-10% saving. You’ll always know where your money is going, and we’ll tell you the truth even when it’s inconvenient. A dispute-free project also needs you to pay what’s properly due, agree the specification and tenant requirements on time and follow the agreed contract steps. We can’t promise nothing will cost more. We promise you’ll understand why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>Check registration with the Board of Registration of Architects and Quantity Surveyors of Kenya, a valid practising licence and professional indemnity insurance. Ask how they verify quantities and rates, how they report costs and how they handle variations and claims. Ask us for ours; we expect you to.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q16" aria-controls="fq-a16" aria-expanded="false"><span class="fq-num">16.</span><span class="fq-text">How much does it cost to build a commercial building in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a16" role="region" aria-labelledby="fq-q16"><div class="fq-in">
            <p>The cost of constructing a commercial building depends on its intended use, architectural design, structural requirements, finishes, building services, site conditions and location. An office development, shopping centre, mixed-use complex and commercial warehouse can have very different cost profiles. Published construction rates may offer general guidance, but they change with market conditions, material prices, labour costs and project specifications.</p>
            <p>We believe the underlying cost principles remain the same, regardless of how the market changes: accurately understanding the design, measuring quantities, assessing specifications, evaluating building services and accounting for site-specific requirements.</p>
            <p>For commercial developers, the important consideration is not simply the headline construction cost per square metre, but the actual cost of delivering usable, lettable and commercially viable space. This means accounting for circulation areas, cores, plant rooms, parking, shared facilities and other supporting infrastructure.</p>
            <p>We apply these principles to your actual design and project requirements to establish realistic construction costs, identify potential cost exposures and help you make informed investment decisions rather than relying on generic industry averages.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q17" aria-controls="fq-a17" aria-expanded="false"><span class="fq-num">17.</span><span class="fq-text">How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a17" role="region" aria-labelledby="fq-q17"><div class="fq-in">
            <p>Book a free project viability consultation with Crest Cost Consultants. Come to our office at Royal Offices, 4th Floor, Room 49, Mogotio, meet at your site or join by video. Bring your drawings, any tenant brief or letters of intent, a rough budget, a contractor quote or your loan term sheet. In 90 minutes to 2 hours, we tell you whether the building makes financial sense, what funding it needs and where it could lose money. It’s free within Nairobi. For anywhere else, we’ll explain any costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. RESOURCES FOR BETTER CONSTRUCTION COST DECISIONS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources for Better <span>Construction Cost Decisions</span></h2>
        <p class="rs-sub">Understanding whether a project is properly priced requires reliable information and the right tools. Explore <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">our resources for practical guidance on construction estimates</a>, Bills of Quantities, market rates, cost planning and project expenditure. They will help you understand the figures, identify what needs closer examination and make more informed decisions about your project costs.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Explore articles and updates on construction costs, estimating practices, quantity surveying and industry developments. We examine issues that affect project budgets, tender prices and construction expenditure, helping you understand the factors behind changing costs.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on preparing and reviewing cost estimates, understanding Bills of Quantities, evaluating tenders and managing construction budgets. Our guides help you understand the information behind project costs and the checks that matter before approving a budget or committing funds.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Use our calculators to work through preliminary construction budgets, quantities, material requirements and indicative costs. They provide useful reference figures for checking assumptions and exploring whether estimates and proposed expenditure are reasonable.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of cost-related quantity surveying terms and processes, including Bills of Quantities, cost estimates, valuations, variations, provisional sums, interim payments and final accounts. Understand what the figures represent and what to look for when reviewing project costs.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Refer to construction input cost information covering materials, labour and plant in Kenya. Follow market movements and use dated cost references to put estimates, tender rates and proposed construction expenditure into context.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Have an estimate, cost plan, Bill of Quantities or contractor's tender that needs closer examination? Our project cost review helps assess quantities, rates, assumptions, omissions and pricing discrepancies. Share your project information for an independent assessment of the figures and areas that may require clarification.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Get answers to common questions about project cost reviews, including what documents to submit, what our assessment covers, when to request a review and what happens after the findings are presented. Understand what to expect before engaging our team.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Learn about opportunities to join a team working across quantity surveying and project management. We value professionals and graduates who are committed to accurate measurement, sound cost advice, integrity and professional development.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Explore professional learning resources covering cost planning, estimating, measurement, valuation, procurement and cost control. Our CPD content supports the development of knowledge and practical skills in construction cost assessment and quantity surveying.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. PLANNING A COMMERCIAL DEVELOPMENT AND NEED CLARITY ON COSTS? OUR PROJECT MANAGEMENT IS AT YOUR SERVICE.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Commercial Development and Need Clarity on Costs? <span>Our Project Management Is At Your Service.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Commercial construction projects in Kenya can run over budget long before the building takes shape. It often starts with unrealistic cost estimates, incomplete bills of quantities, overlooked project requirements or contractors selected purely because they offer the lowest price.</p>
          <p>At Crest Cost Consultants, we help commercial property owners and developers get their project costs right from the outset. Whether you are developing an office block, shopping complex, warehouse, retail space or mixed-use property, we provide the professional cost advice and project oversight needed to keep your investment on track.</p>
          <p>We pay attention to the details that make a difference, from reviewing project budgets and checking bills of quantities to monitoring expenditure and contractor performance on site. This helps you avoid unnecessary costs, minimise financial risks and make informed decisions at every stage of construction.</p>
          <p class="ak-key">Protect your investment and keep your commercial development on course. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your project.</p>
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
