<?php
/**
 * Education page (/education/).
 * Used automatically for the page whose URL slug is "education" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare and Hospitality pages (the
 * page shares their styles: every .crest-contractors rule in style.css covers .crest-education too): the home page's hero with this
 * page's own headline, line and nine points, then "Companies We Have Worked With", the key figures and "Accreditations, memberships &
 * recognitions", and the booking pop-up. The lists in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(),
 * crest_accreditation_logos()) are shared, so a logo or figure changed there changes here too. Then, word for word from "Education.docx"
 * (11 December 2026):
 * "Quantity Survey Firm for Education Institutions in Kenya Where the Fee Cycle Decides the Budget" (#crest-abroad: the photo beside the
 * first three paragraphs, the round button opens the other four), "...Who Understand Why School Projects Overrun" (#crest-wrong: the
 * problem as two halves, the four mechanisms on Deep, the closing paragraphs beside a photo), "Quantity Survey Services in Kenya for
 * Schools, Colleges and Universities" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients
 * Say..." (#crest-say), the free review (#crest-consult: all eight points showing; who it is for and how it works behind "Show More"),
 * "Why School and College Owners Can Rely on..." (#ed-why: five paragraphs in the Our Story page's reading column), "What Makes Crest Cost
 * Consultants Different?" (#crest-edge: all six rows showing, then the closing line), the eight views with photos (#crest-fit, photos in
 * crest_education_fit_images()), the quotes again (#crest-say-again), the comparison (#crest-compare: three options showing, the other
 * five behind the round button), "...Who Know What Your Win Looks Like on Opening Day" (#crest-win), the founder (#crest-founder: the
 * later paragraphs behind "Show More", the "Learn More About Us" button), the Term-Ready Guarantee (#crest-guarantee) and its two sides
 * (#crest-sides), the FAQ (#crest-faq), "Resources to Help You Deliver Education Projects Successfully" (#crest-resources: all nine cards,
 * in the Word file's words) and "Planning an Education Facility & Need Clarity on Construction Costs?" (#crest-ask: the words beside the
 * booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at seven places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the four mechanisms (group 1, the card), after the first quotes (group 3, the line), after
 * "Why School and College Owners..." (group 2, the card), after the views (group 4, the card) and after the founder (group 5, the line);
 * the two spots left, after the comparison and after the FAQ, get the call to action alone (the Teal Dark band, then the card).
 * Two bracketed notes in the Word file ("[Lead QS estimate, source and date needed]", in the first numbered row and under the guarantee's
 * ten ways) are left off the page as editor's notes, not copy.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/education).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Education page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Education Institutions in Kenya |Crest';
$crest_seo_desc  = 'Protect your school budget with quantity surveyors for education institutions in Kenya. Align costs with fee cycles. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for education institutions in Kenya, quantity survey firm for education institutions in Kenya, construction project managers for education institutions in Kenya, quantity surveyors for education projects in kenya, quantity surveyors for school builds in kenya';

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
      "@id": "https://crestcostconsultants.com/education#webpage",
      "url": "https://crestcostconsultants.com/education",
      "name": "Quantity Surveyors for Education Institutions in Kenya | Crest",
      "headline": "Quantity Surveyors Education Institutions in Kenya",
      "description": "Protect your school budget with quantity surveyors for education institutions in Kenya. Align costs with fee cycles. Book a FREE cost review.",
      "datePublished": "2026-12-10",
      "dateModified": "2026-12-10",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/education#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/education#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/education#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/education#service"
      },
      "keywords": [
        "quantity surveyors for education institutions in Kenya",
        "quantity survey firm for education institutions in Kenya",
        "construction project managers for education institutions in Kenya",
        "quantity surveyors for education projects in Kenya",
        "quantity surveyors for school builds in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/education#service",
      "name": "Quantity Surveying and Project Management for Education Institutions in Kenya",
      "serviceType": [
        "Quantity surveying for education institutions",
        "Construction project management for education institutions"
      ],
      "description": "Protect your school budget with quantity surveyors for education institutions in Kenya. Align costs with fee cycles. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/education",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/education#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/education#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-education-institutions-in-Kenya-helping-a-client-throughout-the-project.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-education-institutions-in-Kenya-helping-a-client-throughout-the-project.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/education#breadcrumb",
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
          "name": "Education",
          "item": "https://crestcostconsultants.com/education"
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
<main id="content" class="crest-page crest-education">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2" class="ch-key">Education</span></span> <span class="w"><span style="--i:3" class="ch-key">Institutions</span></span></span> <span class="ln"><span class="w"><span style="--i:4">in</span></span> <span class="w"><span style="--i:5">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Quantity surveyors for education institutions in Kenya who check what your school project should cost against what you are charged. We price labs, boarding and foundations properly, and keep spending in step with your termly fees.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A capex range before you borrow, set against what your fees can carry</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Payments planned around termly fee collection, not fixed monthly cycles</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Black cotton soil costed from the soil report, so foundation surprises show up early</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Labs, ICT rooms and boarding blocks measured with their services</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Every variation priced before it is built</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Retention and defects liability tracked through to handover</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your contractor and site supervisors, on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Reports your board or trustees can read</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Your Lead QS on your project, not a junior sent to site</span></li>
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
       2. QUANTITY SURVEY FIRM FOR EDUCATION INSTITUTIONS IN KENYA WHERE THE FEE CYCLE DECIDES THE BUDGET
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_education_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Education Institutions in Kenya <span>Where the Fee Cycle Decides the Budget</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_education_image() ); ?>" alt="A school building project in Kenya, from the plans to the finished block" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you own, run or govern a school, college or university in Kenya, and you’re pricing a new block, mid-way through one or waiting on a final account, you need a reliable quantity survey firm for education institutions in Kenya. Here’s why.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion. We have experience across all aspects of construction covering you from ideation to actualization.</p>
          <p>You already know how this feels. The board approved the block. The loan is signed. Fees come in three times a year, and the repayment falls due every month. The bill of quantities (BOQ, the itemised list of work and materials) looked complete. Then the foundation hits black cotton soil, a variation arrives, and the final account drifts well above the estimate. The slab is half poured and the cash is thin.</p>
          <div class="wh-more" id="ab-more">
            <p>Or the problem started earlier. Nobody tested the BOQ, and the labs and ICT rooms were never priced with their services.</p>
            <p>Nobody tells you how often that moment comes round. Each time, you decide on a number you can’t check, while parents and trustees ask when the block opens.</p>
            <p>You are not alone, and it isn’t because you missed something obvious. A school director runs education, not a building site. Our Lead QS knows how a variation is argued and how a payment is built up. That’s also why he knows when one doesn’t hold, and he tells you before you pay.</p>
            <p>Crest Cost Consultants was built for exactly this moment. It exists for the owner who needs the cost of a school project to stand up to trustees, parents and a lender, from first budget to final account, with someone on their side who speaks both site and finance.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR EDUCATION INSTITUTIONS IN KENYA WHO UNDERSTAND WHY SCHOOL PROJECTS OVERRUN
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_education_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Education Institutions in Kenya <span>Who Understand Why School Projects Overrun</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have hired construction project managers for education institutions in Kenya before. Perhaps you received a professional-looking bill of quantities (BOQ, the itemised list of work and materials) and a budget that seemed sound. Then the final account came in well above it. Or your project became another file, with little attention to the details that mattered.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a costing process built on templates, not on your school.</p>
        <p>A template can miss the labs, ICT rooms and boarding blocks, and the services inside them. It can ignore black cotton soil until the foundation is dug. It can plan payments monthly when your fees arrive termly. And when changes sit on scattered paperwork, nobody can say where the money went.</p>
        <p>The cost goes beyond the overrun. A block can stall half-built, the loan repayment still falls due, and parents and trustees ask when it opens.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, we know your project is not a file, a template or a line on a spreadsheet.</span> We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Cost Check:</strong> We test rates, compare quotations and challenge any price that doesn’t reflect the market.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The School-Specific Cost Blueprint:</strong> We start from your design, soil report, specification and fee calendar, with labs, ICT and boarding services priced.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail:</strong> We track variations, quantities and payments against the original budget, and time payment certificates to your fee collection.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We bring site experience to the numbers, and no saving touches structure, safety systems or required quality.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_education_close_image() ); ?>" alt="Construction project managers in Kenya reviewing school building plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Our Lead QS has worked on projects worth more than KES 10.34 billion. We connect the numbers to what happens on site.</p>
          <p class="wr-last"><strong>The difference is simple:</strong> we don’t just calculate what your project might cost. We test the assumptions, track the changes and challenge the costs that deserve it.</p>
          <p>So you can decide with a clear head, account for every shilling and open the block your school is waiting for.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four mechanisms, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES IN KENYA FOR SCHOOLS, COLLEGES AND UNIVERSITIES
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services in Kenya <span>for Schools, Colleges and Universities</span></h2>
        <p class="pm-sub">Every stage of a school build is a cost decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS and project management services</a> help you make each one with the whole project priced.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Education Project Feasibility Study Services</h4>
            <p>Before investing in a new school, university, college or campus expansion, we assess whether your project is financially viable. We prepare preliminary construction budgets, cost plans and cash-flow forecasts, considering student capacity, site conditions, infrastructure and facility requirements. You understand the likely investment and financial commitments before committing funds.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Education Facility Scope and Requirements Planning</h4>
            <p>We translate your institution's learning and operational needs into a clear project brief covering classrooms, lecture halls, laboratories, libraries, administration blocks, hostels, sanitation and recreational facilities. We define the scope, specifications and responsibilities for each component, ensuring designers, contractors and suppliers work towards the same requirements before construction begins.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Facility Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Education Construction Planning and Budgeting Services</h4>
            <p>We prepare detailed Bills of Quantities and cost plans for classrooms, laboratories, lecture theatres, libraries, hostels, sports facilities, building services and external works. We account for specialist fittings, laboratory installations and ICT infrastructure, and review quotations for omissions, incorrect quantities and inflated rates. You get an independently assessed budget for your education development.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Education Project Risk Assessment and Management</h4>
            <p>We identify risks that could affect project costs, quality or completion, including site conditions, drainage, material price changes, utility capacity, approvals, construction safety, specialist equipment and academic calendar deadlines. We assess their financial and programme impact and recommend practical mitigation measures and contingency allowances before they become costly problems.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Education Contractor Selection and Tender Management</h4>
            <p>We manage competitive tenders and compare contractor quotations against the approved drawings, scope and specifications. We assess experience, capacity, proposed methods, programme and pricing, identifying exclusions, incomplete items and unrealistic rates. We support negotiations so your institution appoints competent contractors who offer value for money and reliable delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Education Construction Project Management</h4>
            <p>We coordinate architects, engineers, contractors, suppliers and institutional representatives to deliver your education facility within agreed cost, quality and time objectives. We oversee the programme, follow up approvals and manage project interfaces. For operational campuses, we help plan phased construction around academic calendars, protecting students, staff and ongoing learning activities.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Education Construction Monitoring and Progress Reporting</h4>
            <p>We inspect construction works against approved drawings, specifications and the programme, covering classrooms, laboratories, lecture halls, hostels, services and external facilities. We document progress, workmanship concerns, delays and outstanding actions through written reports and dated photographs. Your institution maintains visibility over construction without having to supervise every site activity.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Education Project Cost Control and Budget Management</h4>
            <p>We track project expenditure, contractual commitments and forecast final costs against your approved budget. We verify contractor payment claims against completed work and assess variations, design changes and additional costs before approval. Your institution maintains control over construction spending and can account for how allocated infrastructure funds are being used.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Education Project Scheduling and Resource Management</h4>
            <p>We develop and monitor construction programmes around key milestones, academic calendars, material deliveries, specialist installations and labour requirements. We track progress, identify potential delays and follow up on activities that could affect completion. This helps your institution plan construction, phased handovers and facility readiness ahead of enrolment periods and the start of academic terms.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Education Project Risk, Issue and Change Management</h4>
            <p>We assess changes to classroom layouts, facility requirements, specifications and equipment for their impact on costs and completion dates. We document variations before approval, helping prevent unauthorised work and unexpected claims. We also investigate construction delays and budget overruns by reviewing contracts, project records and expenditure, then recommend corrective action.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Education Stakeholder Management and Communication</h4>
            <p>We coordinate communication between institution management, boards, architects, engineers, contractors, suppliers and other project stakeholders. We establish reporting routines, organise meetings, follow up technical queries and approvals, and document decisions and responsibilities. Everyone stays informed and aligned with the institution's educational, operational and infrastructure requirements.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Education Facility Completion, Testing and Handover Services</h4>
            <p>We coordinate snagging, outstanding works, inspections, testing and commissioning with contractors and technical specialists. We track defects in classrooms, laboratories, hostels, building services and other facilities, and follow up outstanding handover documents. Your institution gets a clear record of unresolved issues and a structured transition towards occupation and use.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Facility Completion, Testing and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Education Project Completion and Contract Closure</h4>
            <p>We review completion requirements, verify outstanding works, assess contractor claims and variations, and support final account settlement. We also track completion certificates, retention, warranties and defects obligations in line with the contract. Your institution closes the project with a clear record of delivered works, payments and outstanding contractual commitments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Education Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile the final account, checking the contract sum, approved variations, additional works, payments and outstanding amounts. We compare actual expenditure with the approved budget and explain significant differences, with cost breakdowns by facility or work package where useful. You receive a reliable financial record for management, board reporting, audits and future infrastructure planning.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Education Project Post-Project Review and Lessons Learned</h4>
            <p>We compare the original project budget, programme and scope with the completed facility, explaining cost differences, delays and delivery challenges. We document lessons and establish useful cost benchmarks by building, classroom, student capacity or building component where data allows. Use these insights to improve budgeting and planning for future campuses, facilities and expansions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Project Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Education Facility Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, specifications, completion certificates, inspection and commissioning records, equipment schedules, operation and maintenance manuals, warranties, contracts and payment records into a structured handover file. Your institution retains accessible documentation to support facility maintenance, audits, renovations, asset management and future campus expansion.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Education Facility Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEY SERVICES
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep
       panel, who said it under each.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Our Clients Say <span>About Our Quantity Survey Services</span></h2>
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
       6. QUANTITY SURVEYORS SERVING SCHOOL, COLLEGE AND UNIVERSITY OWNERS ACROSS KENYA
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors Serving School, College and University Owners <span>Across Kenya</span></h2>
        <p class="cs-sub">Know your real build cost, cost per student place and opening date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your school, college, university campus, nursery or student hostel stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a site, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Our lead QS is involved in every review. We are a lean team, so each call gets personalized attention, and we use technology to multiply the accuracy of the numbers. You are never handed to a junior.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row, all showing -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range</p><p>per student place and per square metre, split between building, services and fit-out (labs, classrooms, furniture), with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when fee income starts to carry the project.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your institution.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, phasing and the start of your next term or academic year.</p></li>
          <li><p class="dc-name">A 12-point education cost-control checklist</p><p>to take to every meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the "Show More" button -->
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
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><div class="dc-how__text"><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a school administrator or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live.</p><p>If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a proprietor, board member, bursar or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
          </div>
          <div class="cs-talk">
            <p>Want to talk before you submit?</p>
            <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903 141</a>, or chat with us now on <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
          </div>
        </div>
      </div>
      <button class="wh-toggle dc-toggle" type="button" aria-expanded="false" aria-controls="dc-more-rest" data-more="Show More" data-less="Show less" hidden><span class="dc-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       7. WHY SCHOOL AND COLLEGE OWNERS CAN RELY ON OUR QUANTITY SURVEY SERVICES IN KENYA
       The Our Story page's reading column (.os-sec, on White): the title centred, the five paragraphs in a readable column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="ed-why" aria-labelledby="ed-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ed-why-title">Why School and College Owners Can Rely on <span>Our Quantity Survey Services in Kenya</span></h2>
      <div class="os-copy">
        <p>From what we’ve seen, an architect can see the design and miss what it costs. A contractor knows how to build, but shouldn’t be the one checking what you pay.</p>
        <p>You answer to trustees, parents and a lender for all of it, and nobody else holds the whole picture.</p>
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> brings these views together through our Lead QS, whose experience covers contractor-side work, quantity surveying, site management and live delivery. From feasibility to final account, we understand how each decision affects the budget.</p>
        <p>A school project is a chain. The brief sets the design. The design and soil set the cost. The cost sets the loan. The loan sets the repayments, and your termly fees have to carry them. The programme sets the opening date. Every change lands on the final account, and every link ends in your school’s capital.</p>
        <p>We treat your project as capital being turned into a facility that has to open. We keep that conversion under scrutiny.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after
       "Why School and College Owners Can Rely on...". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. WHAT MAKES CREST COST CONSULTANTS DIFFERENT?
       The Contractors page's design (#crest-edge): a Deep band, the title centred and its line, the six points as numbered rows, all
       showing (the Word file asks for no fold here), then the closing line.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Makes Crest Cost Consultants <span>Different?</span></h2>
        <p class="eg-sub">We don’t wait for the expensive problem to become obvious.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Before-Design-Freeze Advantage</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, the big decisions are made. We join at feasibility, design and procurement, while you can still change scope and test rates. Our Lead QS’s experience is that average savings are about 7% when we start early.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Fee-Calendar Reality</h3>
            <div class="eg-body">
              <p>A number can look sound on paper and fail against your cash flow. We test whether the figure holds against your termly fees, the soil and the programme.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>A variation is a priced change to the agreed work. We treat each one as a commercial question. Why has it arisen? Was it in scope? Is the quantity right? Is the rate fair? You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Line Accuracy Standard</h3>
            <div class="eg-body">
              <p>Overruns often start with something left out. We measure labs, ICT rooms and boarding blocks with their services, and cost foundations from the soil report. Your decisions rest on numbers that were taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Owner-Side Commercial Shield</h3>
            <div class="eg-body">
              <p>We independently assess quantities, rates, payment certificates, claims and variations, so you have a second professional view before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The One-Ledger Control Chain</h3>
            <div class="eg-body">
              <p>Designer, contractor, supervisor and lender each hold a part. We connect the budget, BOQ, procurement, payments, changes, retention and final account. You get reports your trustees can read.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We would rather tell you an uncomfortable number today than let you find an expensive one later. If your fees can’t carry the project you’ve briefed, you hear it in the first meeting.</p>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND YOUR SCHOOL AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): eight views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_education_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_education_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Understand Your School and Protect Your Capital?</span></h2>
        <p class="wk-sub">We don’t try to be the right quantity surveyor for everybody. Here are some of the education <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Private School Owners and Directors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['private'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You run a school, not a building site, and the loan repayment falls due monthly while fees arrive termly. We build your budget from the brief and the soil report, plan payments around your fee calendar and track every change, so a half-built block never sits through the holidays.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Trusts and Boards of Trustees</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['trusts'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You answer to parents, sponsors and a lender, and you need to read the numbers without fear. We give you one set of figures: budget, committed, forecast and variance, with a record behind every change.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Colleges and Universities</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['colleges'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Estates teams and procurement committees need packages compared fairly and funding matched to phases. We compare quotations line by line and keep a cost trail from first budget to final account.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Schools Adding Labs, ICT Rooms and Boarding</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['labs'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>New learning spaces bring services that are easy to leave out of a bill of quantities (BOQ, the itemised list of work and materials). We measure labs, ICT rooms and boarding blocks with their services, so the gap doesn’t appear halfway through.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Schools Building on Black Cotton Soil</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['soil'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Expansive soil can move foundation costs sharply. We cost foundations from your soil report, so the surprise shows up before the contract is signed.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Already Mid-Build</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A variation is waiting for approval, a claim has landed or a final account has drifted well above the estimate. We review what is on your desk, say what can be challenged and set up a cost trail to the end. The saving is smaller than at the start, and the earlier we join, the more we keep.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Contractors on School Projects</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your quantities, claims and final account must stand up to scrutiny. On any one project we act for the owner or the <a href="https://crestcostconsultants.com/contractors/" style="color:#000 !important;text-decoration:underline !important;">contractor</a>, never both.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Clients We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with owners who value accuracy over guesswork, honest advice over comfortable assurances and long-term value over the lowest first fee. They follow the agreed contract, give design decisions on time and deal with problems before they get expensive. That is the standard Crest Cost Consultants is built around.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the views. -->
  <?php crest_results( 4, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEYING SERVICES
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
       11. CHOOSING CONSTRUCTION PROJECT MANAGERS IN KENYA FOR A SCHOOL, COLLEGE OR UNIVERSITY? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button): three options show until the button opens
       the other five (script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Construction Project Managers in Kenya for a School, College or University? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">The question is not whether you can build a school project without an independent quantity surveyor. It is what you are exposing yourself to when you do.</p>
      </div>
      <div class="cp-table" id="cp-table">
        <table>
          <thead>
            <tr>
              <th scope="col">Option</th>
              <th scope="col">What you gain</th>
              <th scope="col">What remains exposed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Manage the project yourself, alongside running the school</th>
              <td data-label="What you gain">Full involvement and no QS fee</td>
              <td data-label="What remains exposed">You carry costing, quantities, payments, variations and claims on top of academics and parents</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">One person to deal with</td>
              <td data-label="What remains exposed">The person pricing and building is not your independent check</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s estimate</th>
              <td data-label="What you gain">Strong knowledge of the design</td>
              <td data-label="What remains exposed">Their focus is design. Quantities, rates and claims need a separate commercial check</td>
            </tr>
            <tr>
              <th scope="row">Use a site supervisor or clerk of works</th>
              <td data-label="What you gain">Someone on site daily</td>
              <td data-label="What remains exposed">Supervising work is not the same as checking cost. Uncertified supervisors can also delay work</td>
            </tr>
            <tr>
              <th scope="row">Pace payments monthly</th>
              <td data-label="What you gain">Simple cash planning</td>
              <td data-label="What remains exposed">Your fees arrive termly, so the cash runs thin in the holidays while repayments still fall due</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Help once the project is in difficulty</td>
              <td data-label="What remains exposed">Design, soil decisions and packages may already be frozen</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">Price alone doesn’t guarantee accuracy, independence or technical understanding</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A budget set against your fee calendar, foundations costed from the soil report, labs and boarding measured with their services, variations priced before they are built, and a record trustees can read</td>
              <td data-label="What remains exposed">A fee, and a willingness to involve us before the design is frozen</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision is not always the biggest package. <span>Sometimes it is approving a number nobody on your side has measured.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison.
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE ON OPENING DAY
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_education_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors in Kenya Who Know What Your Win Looks Like <span>on Opening Day</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>The difference we aim for is the relief of finally knowing where your project stands financially.</p>
          <p>You no longer wonder whether the project is running you.</p>
          <p>You know what you budgeted, what is committed and what has changed, and why. You know what the contractor has built and which costs deserve a question.</p>
          <p>Even while you run a school, chair a board or answer to parents, someone independent watches the commercial side.</p>
          <p>When the block opens, you look back knowing the decisions made sense, every shilling is accounted for and the figures held up when trustees and your lender asked.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_education_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting a completed school block" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT YOUR SCHOOL MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Your School Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead"><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard of quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. He knows what school fees mean to a family, and that is part of why education projects matter to him.</p>
          <p>His work has since spanned contractor-side quantity surveying, running live sites and projects worth more than KES 10.34 billion, including data centres delivered from start to finish.</p>
          <p>One project shaped him. A fuel station build had stalled. He asked to be sent, and he was the only person from his team on the ground. A two-month job took five, and it was uncomfortable. He came out understanding a project from the first drawing to the last connection.</p>
          <div class="wh-more" id="fd-more">
          <p>In traditional firms he also saw what needed to change: outdated tools, templated estimates, layers of bureaucracy and clients handled like files. At Crest Cost Consultants, a client speaks to the person doing the work. We treat every project as unique, put accuracy and financial integrity first and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through support for school facilities and community infrastructure.</p>
          <p class="fd-close">Behind every school is a founder’s savings, a loan, parents’ fees and students who will learn in the building. We help turn that into a facility that opens and can be accounted for.</p>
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

  <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, then the call to action in the quieter line treatment,
       after the founder. -->
  <?php crest_results( 5, 'deep', 'h3' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR WORK ON EDUCATION INSTITUTION PROJECTS
       The Contractors page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the question in bold, then the two
       paragraphs; "What the Guarantee Means" on a Deep panel with the ten ways in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind Their Work <span>on Education Institution Projects</span></h2>
        <p class="gt-lead">What if you could start building knowing that someone is looking for every avoidable cost before it reaches your trustees and your lender?</p>
        <p>That is the thinking behind our Term-Ready Guarantee.</p>
        <p>It comes from our Lead QS’s experience on <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">50+ clients and projects worth more than KES 10.34 billion</a>, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the ten ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on project cost.</p>
          <p>It comes from the ways we find and remove avoidable cost on a school build:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates for materials and services against current prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors and specialists where there is room</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotations line by line, not accepting the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring labs, ICT rooms and boarding blocks with their services, and correcting wrong quantities early</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Costing foundations from your soil report, black cotton soil included</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting scope that doesn’t justify its cost, before it is built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding other ways to give the same learning space, never touching structure or safety systems</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing claims, including “unforeseen ground” claims, against the contract and the soil report</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with the approved budget as work progresses, and timing payment certificates to your termly fee collection</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is appointed, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that can already be 20–25% into avoidable extra spend.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. THE GUARANTEE HAS TWO SIDES: OUR UNCONDITIONAL COMMITMENT, OUR CONDITIONAL COMMITMENT, AND WHAT IF THINGS STILL GO WRONG?,
       WHAT YOU ARE REALLY GETTING
       The home page's promises (#crest-sides, its styles and "Read more" buttons): the title, the two commitments one under the other, the
       later lines of each opening with its round button; "And What If Things Still Go Wrong?" as a centred heading over its paragraphs;
       "What You Are Really Getting" on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-labelledby="crest-sides-title">
    <div class="gs-wrap">
      <h2 class="gs-title" id="crest-sides-title">The Guarantee <span>Has Two Sides</span></h2>
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Commitment</h3>
          <div class="gs-body">
            <ul class="gs-ifs">
              <li>You will know where your capital is going, as the project develops.</li>
              <li>We report in budget, committed, forecast and variance, so you have one set of numbers for your trustees and lender.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>If the cost changes, you will know why and see what it does to the total.</li>
                <li>You get clear updates on site progress and the financial position.</li>
                <li>We tell you the truth from the first meeting. If your fees can’t carry the project you’ve briefed, we say so. If a price doesn’t make sense, we challenge it. If a saving would compromise structure or safety systems, we won’t recommend it.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent increases. <b>No</b> pretending everything is fine when it isn’t.</p>
              <p>That commitment is unconditional.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Commitment</h3>
          <div class="gs-body">
            <p class="gs-point">We will do our part to help keep your project dispute-free, but a school build involves more than our actions alone.</p>
            <p>That also depends on you honouring your side of the contract: paying when properly due, giving design and specification decisions on time, approving work within the agreed period and following the agreed procedures and our advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we manage the cost and contract side actively. We identify problems early, record decisions, assess claims objectively, price every variation and keep the position visible. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>School builds are complex. Designs change. Ground conditions emerge. Prices move. Contractors make claims. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a project won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and amicable settlement before it grows. Our work is also backed by professional indemnity insurance, an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Term-Ready Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start early, and we will work to save you about 7%. Stay with us through the build, and every line of the cost has an owner. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect the Capital.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT QUANTITY SURVEY FOR SCHOOLS, COLLEGES AND UNIVERSITIES IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the fifteen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Quantity Survey for Schools, Colleges and Universities in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do on a School Project, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor (QS) looks after the commercial side of your project. We build capex ranges, prepare and review bills of quantities (BOQs), compare quotations, track spend against the budget, assess variations and review payment certificates and claims.</p>
            <p>Our job is to tell you what the project should cost, question what you are charged and give you one set of numbers for your trustees and lender.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Classroom Block, Lab or Boarding House in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>It depends on the brief, the size, the specification, the soil and the services. Capital expenditure (capex) is the money you commit to build. A generic rate per square metre gives a rough idea, but it won’t reflect a lab with its services or a block on black cotton soil.</p>
            <p>We assess your brief and soil report and give you a range, with the assumptions written down and what would move it, before you borrow.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for a School Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>The best time to bring a Quantity Surveyor (QS) onto an education project is right at the planning stage, as soon as the project requirements are being defined. Before designs are approved or construction tenders are issued, the QS should be part of the initial consultations with the Client, Architect, Project Manager and Engineers to ensure that cost considerations shape the project from the outset.</p>
            <p>Using the project brief, the QS develops an initial cost estimate, forecasts future operational expenditure (OPEX) and assesses the anticipated Return on Investment (ROI).</p>
            <p>These financial projections provide a framework within which the design team can develop its concepts into detailed technical specifications, ensuring that the proposed facilities remain within the available budget and deliver value over their useful life without unnecessary redesign costs.</p>
            <p>This early involvement allows us to assess the project's financial viability, identify areas where the scope can be adjusted before changes become expensive, and provide lenders with reliable figures for evaluation. Although a QS can join the project during construction, many opportunities to control costs and achieve savings may already have passed.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by My Contractor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We check quantities, test rates against current prices, compare quotations line by line, assess payment certificates and question costs that don’t appear justified.</p>
            <p>We also assess every variation and “unforeseen ground” claim against the contract and the soil report. You pay on measured work, not on anyone’s word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BOQ), and Why Does It Matter on a School Build?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a comprehensive cost schedule that sets out everything required to complete your construction project. Prepared by a qualified Quantity Surveyor, it itemises the various works, materials, labour and equipment involved, from foundation works and structural elements to specialised educational facilities and building services, all expressed in clearly measured and standardised quantities.</p>
            <p>In education projects, unexpected costs often arise from specialised areas such as science laboratories, ICT infrastructure, kitchen facilities and other technical installations. When these requirements are not properly measured and costed upfront, the financial implications may only become apparent after procurement has begun. A fully priced BoQ provides a reliable cost benchmark against which payment claims, scope changes and variations can be assessed and controlled.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Plan Payments Around Termly Fees?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. Loan repayments fall monthly, while fees arrive termly. We plan the build and time payment certificates so cash isn’t thin in the holidays, and we tell you in the first meeting if your fees can’t carry the project.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Cost Black Cotton Soil and Foundations?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>We cost foundations from your soil report and your engineer’s design, so the expense of raft foundations or heavy filling shows up before the contract is signed. We test any “unforeseen ground” claim against that report.</p>
            <p>The foundation design stays with your engineer.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">Can You Price Labs, ICT Rooms and Boarding Blocks?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>We measure and price them from the design team’s specification, including the services inside them, and check for omissions and short quantities. We compare specialist and supplier prices line by line, so you aren’t carrying an unbroken package price.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Can You Help Me Reduce Costs Without Compromising Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Yes. We look for savings by questioning rates, correcting quantity errors, comparing quotations, pricing every variation before it is built and identifying scope that doesn’t justify its cost.</p>
            <p>Where it fits, we suggest value engineering, which means another way to get the same result at a lower cost. We never touch structural requirements or safety systems.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">Can You Report in a Form My Trustees and Lender Can Use?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Yes. We report in budget, committed, forecast and variance, with a record behind every change. We also track retention and the defects liability period (the months after handover when the contractor must fix faults) through to the end.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">What Is the Term-Ready Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>It is our commitment to early cost control, honest numbers and accountability.</p>
            <p>When you bring us in from the start and the agreed conditions are met, we work towards an average saving of about 7% on project cost, through rate checks, competitive procurement, quantity checks, value engineering and variation control. The saving depends on your project, so we don’t promise a figure.</p>
            <p>We do promise that you will know where your capital is going, understand why any cost changes and have unjustified charges questioned.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Ask for their registration with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and check it with the Board. Ask for experience on projects like yours, how they verify quantities and rates and how they handle variations and claims. For a school project, also ask who has measured labs and boarding blocks before, and whether they can give a reference from your sector.</p>
            <p>An unregistered QS can’t stand in court as the QS on your project if things go wrong. Our Lead QS, Stephen Mwangi, is registered with BORAQS, and our firm’s registration is under way. We believe trust should come from standards you can check, not from promises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">How Much Does a Quantity Surveyor Cost in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>Fees follow the statutory scale of fees, or a fixed fee agreed in advance and paid in milestones as the work is done. The right figure depends on the size and complexity of your project, so we confirm it after the first conversation, before you commit to anything.</p>
            <p>For a large build, the fee is a small share of the cost of an unchecked mistake. If your project is below what we can take on, we say so and point you to someone who can help.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for an education project, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>The cost of developing an educational facility depends on its intended use, student capacity, architectural design, specialised facilities, finishes, building services, site conditions and location. A primary school, secondary school, university campus, TVET institution and specialised training centre can have significantly different cost profiles. Published construction rates may offer general guidance, but they change with market conditions, material prices, labour costs and project specifications.</p>
            <p>We believe the underlying cost principles remain the same, regardless of how the market changes: understanding the educational requirements, accurately measuring quantities, assessing specifications, evaluating building services and accounting for site-specific infrastructure.</p>
            <p>For education developers and institutions, the important consideration is not simply the headline construction cost per square metre, but the actual cost of delivering a functional facility that supports teaching, learning and institutional operations. This includes classrooms, lecture theatres, laboratories, libraries, workshops, student accommodation, sanitation facilities, sports amenities and supporting infrastructure.</p>
            <p>We apply these principles to your actual designs and institutional requirements to establish realistic construction costs, identify potential cost exposures and support informed investment decisions rather than relying on generic industry averages.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>Start with our free project viability call for projects within Nairobi.</p>
            <p>We cover what you want to build, where, your budget, how you are funding it and your fee calendar. Then we talk through likely costs and the next steps.</p>
            <p>You don’t need everything figured out. Bring a brief, drawings, a soil report, a rough budget or a quotation if you have them. We can meet at our office or by video, and for projects outside Nairobi we explain any travel costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. The five "Results at a
       Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES TO HELP YOU DELIVER EDUCATION PROJECTS SUCCESSFULLY
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources to Help You Deliver Education Projects <span>Successfully</span></h2>
        <p class="rs-sub">Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources bring together proven guidance</a>, industry knowledge and useful tools to help you navigate construction challenges, manage project costs and deliver learning environments built to serve generations.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Stay informed about developments affecting education construction in Kenya, including building regulations, material prices, construction technologies and industry trends. We explore how these developments influence tender pricing, procurement, construction methods and project delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating education projects, preparing tenders, managing subcontractors, planning procurement and administering construction contracts. Our guides help you navigate the demands of delivering schools, universities, colleges and specialist learning facilities while keeping costs, quality and completion dates in view.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Estimate construction costs, material quantities, labour requirements and other project expenses. Whether you are pricing classrooms, laboratories, lecture halls, libraries, workshops or student accommodation, our calculators provide useful starting figures for tender preparation, resource planning and cost assessments.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of quantity surveying, construction measurement and contract administration. Understand Bills of Quantities, valuations, variations, provisional sums, interim payments and final accounts, helping you manage the commercial and contractual details that influence project costs and profitability.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Track movements in construction material, labour and plant costs in Kenya. Use dated cost information to assess supplier quotations, review tender rates and understand how changing input prices could affect building works, specialist installations and overall education project costs.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting an education facility tender or committing resources to construction, make sure your pricing accounts for the full scope of work. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify omissions, underpriced work packages, questionable rates and potential cost exposures.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about quantity surveying and commercial management for education projects. Learn about tender preparation, contractor valuations, interim payments, variations, cost control and final accounts, and understand how professional support can help you deliver facilities within agreed budgets and timelines.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team that values accuracy, integrity and better construction outcomes. Explore opportunities to develop your professional skills and contribute to projects where careful cost management, attention to detail and coordinated delivery help create lasting educational infrastructure.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Strengthen your professional knowledge through learning resources covering measurement, estimating, procurement, cost control, contract administration and project management. Our CPD resources support quantity surveyors, engineers, contractors and other built-environment professionals involved in delivering education facilities.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING AN EDUCATION FACILITY & NEED CLARITY ON CONSTRUCTION COSTS? WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning an Education Facility &amp; Need Clarity on Construction Costs? <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Developing an education facility in Kenya involves substantial capital investment, carefully managed construction budgets and the challenge of creating safe, functional learning environments that meet the needs of students, educators and the wider institution. Yet, many education projects experience budget overruns, construction delays and unexpected expenses because initial cost estimates were not properly assessed, essential facilities and infrastructure were overlooked, or contractors were selected based solely on the lowest tender.</p>
          <p>At Crest Cost Consultants, we help education institutions, school owners, developers and investors establish realistic project budgets and maintain control over costs from the earliest planning stages. Whether you are developing a school, university, college, technical training institution, student accommodation or expanding an existing educational campus, we provide the professional cost consultancy and project management support needed to protect your investment.</p>
          <p>Through detailed cost planning, thorough tender evaluations, procurement management and continuous cost monitoring on site, we help identify financial risks early, assess the cost implications of specialist learning facilities and infrastructure, minimise unnecessary expenditure and ensure your development remains aligned with its budget, quality standards and educational objectives.</p>
          <p class="ak-key">Protect your investment and create learning environments that deliver lasting value. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your education project.</p>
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
