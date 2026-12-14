<?php
/**
 * Infrastructure page (/infrastructure/).
 * Used automatically for the page whose URL slug is "infrastructure" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare, Hospitality, Education and
 * Energy pages (the page shares their styles: every .crest-contractors rule in style.css covers .crest-infrastructure too): the home
 * page's hero with this page's own headline, line and nine points, then "Companies We Have Worked With", the key figures and
 * "Accreditations, memberships & recognitions", and the booking pop-up. The lists in functions.php (crest_hero_images(),
 * crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo or figure changed there changes
 * here too. Then, word for word from "Infrastructure.docx" (11 December 2026):
 * "Quantity Survey Firm for Large Civil Projects in Kenya Where One Variation Can Move the Budget by Millions" (#crest-abroad: the photo
 * beside the first three paragraphs, the round button opens the other four), "...Who Understand Why Infrastructure Projects Overrun"
 * (#crest-wrong: the problem as two halves, the four mechanisms on Deep, the closing paragraphs beside a photo), "Quantity Survey
 * Services for Infrastructure and Civil Projects in Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page),
 * "See What Our Clients Say..." (#crest-say: the five quotes), the free review (#crest-consult: all eight points showing; who it is for
 * and how it works behind "Show More"), "Why Infrastructure Owners Can Rely on..." (#if-why: five paragraphs in the Our Story page's
 * reading column), "What Makes Crest Cost Consultants Different?" (#crest-edge: all six rows showing, then the closing line), the seven
 * views with photos (#crest-fit, photos in crest_infrastructure_fit_images()), the quotes again (#crest-say-again), the comparison
 * (#crest-compare: two options showing, the other six behind the round button), "...Who Know What Your Win Looks Like on Handover Day"
 * (#crest-win), the founder (#crest-founder: the later paragraphs behind "Show More", the "Learn More About Us" button), the Cost
 * Certainty Guarantee in the Contractors page's form (#crest-guarantee: the saving and its seven sources on the Deep panel, "Why
 * Starting Early Matters" centred under it) and its promises (#crest-sides: the unconditional and conditional promises, "If Things
 * Still Go Wrong", "Guaranteed Accountability..." ending in the four short lines), the FAQ (#crest-faq: sixteen questions),
 * "Resources for Infrastructure and Large Civil Projects" (#crest-resources: all nine cards, in the Word file's words) and "Undertaking
 * an Infrastructure or Large Civil Project?..." (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at six places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the problem section (group 1, the card), after the first quotes (group 3, the line),
 * after the numbered rows (group 2, the card), after the second quotes (group 4, the card) and after the promises (group 5, the line);
 * the spot after "...Your Win Looks Like on Handover Day" gets the call to action alone, as the Teal Dark band.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/infrastructure).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Infrastructure page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Infrastructure Projects in Kenya';
$crest_seo_desc  = 'Protect your infrastructure budget with quantity surveyors in Kenya. Check ground costs, variations and claims. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for infrastructure projects in kenya, quantity survey firm for large civil projects in kenya, construction project managers for infrastructure projects in kenya, quantity surveyors for civil projects in kenya, quantity surveyors for infrastructure builds in kenya';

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
      "@id": "https://crestcostconsultants.com/infrastructure#webpage",
      "url": "https://crestcostconsultants.com/infrastructure",
      "name": "Quantity Surveyors for Infrastructure Projects in Kenya",
      "headline": "Quantity Surveyors for Infrastructure Projects in Kenya",
      "description": "Protect your infrastructure budget with quantity surveyors in Kenya. Check ground costs, variations and claims. Book a FREE cost review.",
      "datePublished": "2026-12-11",
      "dateModified": "2026-12-11",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/infrastructure#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/infrastructure#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/infrastructure#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/infrastructure#service"
      },
      "keywords": [
        "quantity surveyors for infrastructure projects in Kenya",
        "quantity survey firm for large civil projects in Kenya",
        "construction project managers for infrastructure projects in Kenya",
        "quantity surveyors for civil projects in Kenya",
        "quantity surveyors for infrastructure builds in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/infrastructure#service",
      "name": "Quantity Surveying and Project Management for Infrastructure Projects in Kenya",
      "serviceType": [
        "Quantity surveying for infrastructure projects",
        "Construction project management for infrastructure projects"
      ],
      "description": "Protect your infrastructure budget with quantity surveyors in Kenya. Check ground costs, variations and claims. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/infrastructure",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/infrastructure#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/infrastructure#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-infrastructure-projects-in-kenya-working-with-a-client-from-plans-to-completed-highway.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-infrastructure-projects-in-kenya-working-with-a-client-from-plans-to-completed-highway.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/infrastructure#breadcrumb",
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
          "name": "Infrastructure",
          "item": "https://crestcostconsultants.com/infrastructure"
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
<main id="content" class="crest-page crest-infrastructure">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Infrastructure</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Projects</span></span> <span class="w"><span style="--i:5">in</span></span> <span class="w"><span style="--i:6">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Reliable quantity surveyors for infrastructure projects in Kenya who check what your project should cost against what you are charged. We price earthworks, structures and plant against the real ground, and keep a cost trail your board and lenders can follow.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A capex range tested against ground conditions before you commit</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Black cotton soil and earthworks costed from the geotechnical report</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Rate build-ups for materials, labour and plant checked against current prices</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Local steel and cement movements tracked against your contract’s escalation terms</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Every variation order priced before it is built</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Interim payment certificates (IPCs) checked against measured work.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Extension-of-time and claims assessed against the contract before you pay</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your contractor, on your side</span></li>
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
       2. QUANTITY SURVEY FIRM FOR LARGE CIVIL PROJECTS IN KENYA WHERE ONE VARIATION CAN MOVE THE BUDGET BY MILLIONS
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_infrastructure_image() in
       functions.php), the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Large Civil Projects in Kenya <span>Where One Variation Can Move the Budget by Millions</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_infrastructure_image() ); ?>" alt="An infrastructure project in Kenya, from the plans to the finished asset" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you own, fund or manage an infrastructure or large civil project in Kenya, having the right quantity survey firm for large civil projects in Kenya on your side matters, whether you’re pricing the build, mid-way through it or waiting on a final account. Here’s why.</p>
          <p>We have worked on projects worth more than KES 10.34 billion, including government work. Our experience spans the contractor’s side, pricing work, running sites and preparing valuations and final accounts. We know how a variation is built and a claim is read, because we have prepared both.</p>
          <p>You already know how this feels. The board approved the budget. The lender has set the milestones. The bill of quantities (BOQ, the itemised list of work and materials) looked sound. Then the ground is black cotton soil. A variation order (VO, a priced change to the work) arrives for earthworks the BOQ never anticipated. Steel and cement move. The main contractor stalls, and an interim payment certificate (IPC) is contested, so the lender freezes the next release.</p>
          <div class="wh-more" id="ab-more">
            <p>Or the problem started earlier. The estimate was shallow, and nobody tested it against the ground.</p>
            <p>Nobody tells you how often that moment comes round. Each time, you decide on a number you can’t fully check, while the board waits and the programme slips.</p>
            <p>You are not alone, and it isn’t because you missed something obvious. A shallow BOQ hides ground risk until the machines are on site. Our Lead QS knows how a ground claim is argued and how an escalation clause is read. That’s also why he knows when one doesn’t hold, and he tells you before you pay.</p>
            <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built for exactly this moment. It exists for the owner who needs the cost of a civil project to stand up to a board, a lender and an audit, from first budget to final account, with someone on their side who speaks both site and finance.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR INFRASTRUCTURE PROJECTS IN KENYA WHO UNDERSTAND WHY INFRASTRUCTURE PROJECTS OVERRUN
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_infrastructure_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Infrastructure Projects in Kenya <span>Who Understand Why Infrastructure Projects Overrun</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with construction project managers for infrastructure projects in Kenya before. Perhaps you received a professional-looking bill of quantities (BOQ, the itemised list of work and materials) and a budget that seemed sound. Then the final cost didn’t match. Or your civil project was priced like a building, with little attention to the ground.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a costing process built on templates, not on your site.</p>
        <p>A template can miss black cotton soil until the machines are digging. It can ignore steel and cement moving after the contract is signed. It can leave escalation terms untested. And when variation orders (priced changes to the work) sit on scattered paperwork, nobody can explain where the money went.</p>
        <p>The cost goes beyond the overrun. A contested interim payment certificate (IPC) can freeze a lender’s release, and a stalled site invites claims.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages); "Crest Cost
         Consultants" links to the Our Story page (the Word file's comment) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At <a href="https://crestcostconsultants.com/our-story/" style="color:#fff !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we know your project is not a file, a template or a line on a spreadsheet.</span> We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Cost Check:</strong> We test rate build-ups for materials, labour and plant, compare quotations and challenge any price that doesn’t reflect the market.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Ground-Specific Cost Blueprint:</strong> We start from your design, geotechnical report and site, with earthworks and foundations priced against the real ground.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Line Cost Trail:</strong> We track variation orders, claims, quantities and IPCs against the approved budget, and test escalation clauses against actual movements.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We bring site experience to the numbers, and no saving touches required function, quality or structural design.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_infrastructure_close_image() ); ?>" alt="Construction project managers in Kenya reviewing civil works plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>We have worked on projects worth more than KES 10.34 billion, including government work. We connect the numbers to what happens on site.</p>
          <p class="wr-last"><strong>The difference is simple:</strong> we don’t just calculate what your project might cost. We test the assumptions, track the changes and challenge the costs that deserve it.</p>
          <p>So you can decide with a clear head, explain every shilling and keep funding flowing to the finish.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the problem section. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR INFRASTRUCTURE AND CIVIL PROJECTS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Infrastructure and Civil Projects in Kenya</span></h2>
        <p class="pm-sub">Every stage of an infrastructure project is a cost decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS and project management services</a> help you make each one with the ground priced in.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Infrastructure Project Feasibility Study Services</h4>
            <p>Before investing in a major infrastructure development, we assess its financial and commercial viability. We prepare preliminary cost plans, construction budgets and cash-flow forecasts, considering site conditions, project scope, materials, utilities and delivery requirements. You understand the likely capital investment, funding needs and financial risks before committing resources.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Infrastructure Project Scope and Requirements Planning</h4>
            <p>We translate project objectives into a clearly defined scope covering roads, bridges, drainage, water supply, sewerage, earthworks and associated infrastructure. We establish project boundaries, specifications, quantities, performance requirements and contractual responsibilities, helping ensure that designers, contractors and stakeholders work towards the same deliverables before procurement and construction begin.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Infrastructure Construction Planning and Budgeting Services</h4>
            <p>We prepare detailed Bills of Quantities and cost plans for roads, highways, bridges, dams, drainage systems, water networks, sewerage and other civil engineering works. We assess materials, labour, plant, equipment and construction methods, and review tender estimates for omissions, incorrect quantities and unrealistic rates. You get an independently assessed project budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Infrastructure Project Risk Assessment and Management</h4>
            <p>We identify risks that could affect infrastructure project costs, quality and completion, including ground conditions, land access, wayleaves, material price changes, weather, utility diversions, approvals and construction logistics. We assess their financial and programme impact and recommend mitigation measures and contingency allowances before they become costly problems.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Infrastructure Contractor Selection and Tender Management</h4>
            <p>We manage competitive tenders and evaluate contractor submissions against approved designs, specifications, Bills of Quantities and project requirements. We assess experience, technical capacity, equipment, proposed methods, programme and pricing, identifying exclusions, unrealistic rates and contractual risks. We support negotiations to help you appoint capable contractors offering value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Infrastructure Construction Project Management</h4>
            <p>We coordinate engineers, consultants, contractors, subcontractors, suppliers and project stakeholders to deliver infrastructure within agreed cost, quality and programme objectives. We oversee construction activities, follow up approvals, manage project interfaces and monitor progress across civil and structural works. You maintain control over project delivery while we coordinate the teams responsible for implementation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Infrastructure Construction Monitoring and Progress Reporting</h4>
            <p>We monitor construction against approved drawings, specifications and programmes, covering earthworks, foundations, roads, bridges, drainage, utilities and other civil works. We document progress, workmanship concerns, delays and outstanding actions through regular site inspections and written reports. You get independent visibility over construction activities and the progress of your investment.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Infrastructure Project Cost Control and Budget Management</h4>
            <p>We track project expenditure, contractual commitments and forecast final costs against the approved budget. We assess contractor payment applications against measured work and contract requirements, and review variations, claims and additional costs before approval. You maintain control over capital expenditure and receive reliable cost information for financial and project decisions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Infrastructure Project Scheduling and Resource Management</h4>
            <p>We develop and monitor construction programmes covering earthworks, material deliveries, plant and equipment, specialist subcontractors and critical construction activities. We track milestones, resource requirements and work sequences, identifying delays before they affect completion. You gain better control over project timelines, resource allocation and the coordination of large-scale civil works.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Infrastructure Project Risk, Issue and Change Management</h4>
            <p>We assess design changes, unforeseen site conditions and proposed variations for their impact on quantities, costs, contracts and completion dates. We document changes before approval, helping prevent unauthorised work and unexpected claims. We also investigate delays, disputes and cost overruns by reviewing project records, measurements and contractual obligations, recommending corrective action.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Infrastructure Project Stakeholder Management and Communication</h4>
            <p>We coordinate communication between project owners, engineers, contractors, utility providers, government agencies, landowners and other stakeholders. We establish reporting routines, organise meetings, follow up technical queries and approvals, and document decisions and responsibilities. This keeps project participants aligned and helps resolve coordination issues before they disrupt construction.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Infrastructure Project Completion, Inspection and Handover Services</h4>
            <p>We coordinate project inspections, snagging and handover activities with contractors and technical specialists. We track outstanding works, defects, testing records and completion requirements across roads, bridges, drainage systems, water networks and other infrastructure. You receive a clear record of outstanding items and a structured transition from construction to operation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Completion, Inspection and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Infrastructure Project Completion and Contract Closure</h4>
            <p>We review contractual completion requirements, verify outstanding works, assess contractor claims and variations, and support final account settlement. We also track completion certificates, retention, warranties and defects liability obligations in line with the contract. You close the project with a clear record of delivered works, payments and outstanding contractual commitments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Infrastructure Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile the final account, checking the contract sum, measured quantities, approved variations, additional works, contractor payments and outstanding amounts. We compare actual expenditure with the approved budget and explain significant differences, providing cost breakdowns by work package or infrastructure component. You receive reliable financial records for management reporting, audits and future investment planning.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Infrastructure Project Post-Project Review and Lessons Learned</h4>
            <p>We compare the original budget, construction programme and scope with the completed project, explaining cost differences, delays and delivery challenges. We document lessons and establish useful benchmarks, including costs per kilometre, infrastructure component or unit of work where data allows. Use these insights to improve feasibility studies, budgeting and procurement for future infrastructure developments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Infrastructure Project Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, technical specifications, Bills of Quantities, completion certificates, inspection and test records, operation and maintenance manuals, warranties, contracts and payment records into a structured handover file. You retain accessible documentation to support infrastructure operations, maintenance, audits, asset management and future rehabilitation or expansion.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Infrastructure Project Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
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
       treatment, after the quotes. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       6. QUANTITY SURVEYORS SERVING INFRASTRUCTURE AND CIVIL PROJECT OWNERS ACROSS KENYA
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors Serving Infrastructure and Civil Project Owners <span>Across Kenya</span></h2>
        <p class="cs-sub">Know your real build cost, cost per kilometre and completion date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your road, bridge, water scheme, drainage or port facility stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a corridor, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per kilometre and per unit of capacity, split between earthworks, structures and utilities, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when toll, tariff or levy income starts to carry the project.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your scheme.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, phasing and completion date.</p></li>
          <li><p class="dc-name">A 12-point infrastructure cost-control checklist</p><p>to take to every meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have land or a corridor and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. Based abroad? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><div class="dc-how__text"><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live.</p><p>If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, engineer or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY INFRASTRUCTURE OWNERS CAN RELY ON OUR QUANTITY SURVEY SERVICES IN KENYA
       The Our Story page's reading column (.os-sec, on White): the title centred, the five paragraphs in a readable column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="if-why" aria-labelledby="if-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="if-why-title">Why Infrastructure Owners Can Rely on <span>Our Quantity Survey Services in Kenya</span></h2>
      <div class="os-copy">
        <p>A quantity surveyor can see the numbers and miss what is behind them. An engineer can see the design and miss what it costs. A project manager can see the programme and miss what changes do to the budget. A contractor knows how to build, but shouldn’t be the one checking what you pay.</p>
        <p>You answer to a board, lenders and auditors for all of it, and nobody else holds the whole picture.</p>
        <p>Crest Cost Consultants brings these views together through our Lead QS, whose experience covers contractor-side work, quantity surveying firm practice, site management and live delivery. From feasibility to final account, we understand how each decision affects the budget.</p>
        <p>An infrastructure project is a chain. The ground sets the earthworks and foundations. These set the bill of quantities (BOQ, the itemised list of work and materials). The BOQ sets the budget. Steel and cement prices move it. Each interim payment certificate (IPC) decides what your lender releases next. The programme sets when the asset earns. Every change lands on the final account, and every link ends in your capital.</p>
        <p>We treat your project as capital being turned into an asset that has to be delivered. We keep that conversion under scrutiny.</p>
      </div>
    </div>
  </section>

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
              <p>By the time a contractor is on site, the big decisions are made. We join at feasibility, design and procurement, while you can still change scope and test rates. Our experience is that average savings are about 7% when we start early.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Ground-to-Cost Reality</h3>
            <div class="eg-body">
              <p>A number can look sound on paper and fail in the ground. We test whether the figure holds against the geotechnical report, black cotton soil included.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>A variation order (VO) is a priced change to the agreed work. We treat each one as a commercial question. Why has it arisen? Was it in scope? Is the quantity right? Is the rate fair? Does the ground report support it? You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Line Accuracy Standard</h3>
            <div class="eg-body">
              <p>Overruns often start with a shallow BOQ. We build rates from materials, labour and plant, and test escalation terms against actual steel and cement movements. Your decisions rest on numbers that were taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Owner-Side Commercial Shield</h3>
            <div class="eg-body">
              <p>We independently assess quantities, rates, IPCs, claims and variations, so you have a second professional view before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The One-Ledger Control Chain</h3>
            <div class="eg-body">
              <p>Designer, contractor, lender and board each hold a part. We connect the budget, BOQ, procurement, payments, changes and final account. We report in budget, committed, forecast and variance, and check that certified work matches what your lender is asked to release.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We would rather tell you an uncomfortable number today than let you find an expensive one later. If your budget can’t buy the project you’ve designed, you hear it in the first meeting.</p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after the
       numbered rows. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       9. LOOKING FOR AUDIT-READY CONSTRUCTION PROJECT MANAGERS IN KENYA WHO UNDERSTAND YOUR PROJECT AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): seven views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_infrastructure_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_infrastructure_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Audit-Ready Construction Project Managers in Kenya <span>Who Understand Your Project and Protect Your Capital?</span></h2>
        <p class="wk-sub">We don’t try to be the right quantity surveyor for everybody. Here are some of the infrastructure <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Private and PPP Infrastructure Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['ppp'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Capital is committed before the first excavation, and a shallow BOQ turns into variations once the ground is opened. We build a capex range lenders can test against the geotechnical report, and track every change, so your numbers hold before financial close and after it.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Mixed-Use Node and Estate Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['nodes'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Roads, drainage and services sit under the buildings that earn. We price them against the real ground before your buyers or bank ask, and keep variations to what is necessary.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">County and Public-Sector Project Teams</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['county'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your figures face an audit, and a contested IPC stalls the site. We keep one cost trail from approved budget to final account, so you can explain every change.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Lenders and Funds</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['lenders'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You release funds against certified work. We check that certified work matches what has been built, before you release.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Already Mid-Build</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A variation is waiting for approval, a claim has landed or an IPC is contested. We review what is on your desk, say what can be challenged and set up a cost trail to the final account. The saving is smaller than at the start, and the earlier we join, the more we keep.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Contractors on Civil Projects</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your quantities, claims and final account must stand up to scrutiny. On any one project we act for the owner or <a href="https://crestcostconsultants.com/contractors/" style="color:#000 !important;text-decoration:underline !important;">the contractor</a>, never both.</p>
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

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the second
       quotes. -->
  <?php crest_results( 4, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       11. CHOOSING QUANTITY SURVEYORS FOR AN INFRASTRUCTURE OR CIVIL PROJECT IN KENYA? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button). Two options show until the button opens
       the other six (data-show on the table; script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Quantity Surveyors for an Infrastructure or Civil Project in Kenya? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">The question is not whether you can deliver an infrastructure project without an independent quantity surveyor. It is what you are exposing yourself to when you do.</p>
      </div>
      <div class="cp-table" id="cp-table" data-show="2">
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
              <th scope="row">Manage the budget in-house</th>
              <td data-label="What you gain">Full involvement and no QS fee</td>
              <td data-label="What remains exposed">You carry costing, quantities, payments, variations and claims on top of your day job</td>
            </tr>
            <tr>
              <th scope="row">Let the main contractor handle the numbers</th>
              <td data-label="What you gain">One party, one number</td>
              <td data-label="What remains exposed">The party pricing and building is not your independent check</td>
            </tr>
            <tr>
              <th scope="row">Rely on the engineer’s estimate</th>
              <td data-label="What you gain">Deep knowledge of the design and the ground</td>
              <td data-label="What remains exposed">Their focus is design. Quantities, rates, variations and claims need a separate commercial check</td>
            </tr>
            <tr>
              <th scope="row">Accept a design-and-build or lump-sum price</th>
              <td data-label="What you gain">A quick route to a start date</td>
              <td data-label="What remains exposed">A single number hides what is inside it, and ground risk can be left out</td>
            </tr>
            <tr>
              <th scope="row">Hire a QS who prices civil works like a building</th>
              <td data-label="What you gain">A familiar process</td>
              <td data-label="What remains exposed">Black cotton soil, earthworks and plant can be missed, and the gap shows once the machines are digging</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Help once the project is in difficulty</td>
              <td data-label="What remains exposed">Design, packages and escalation terms may already be frozen</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">Price alone doesn’t guarantee accuracy, independence or technical understanding</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A capex range tested against the ground, rates built from materials, labour and plant, variation orders priced before they are built, and interim payment certificates checked against measured work</td>
              <td data-label="What remains exposed">A fee, and a willingness to involve us before the design is frozen</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision is not always the biggest package. <span>Sometimes it is approving a number nobody on your side has measured.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       12. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE ON HANDOVER DAY
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_infrastructure_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers in Kenya Who Know What Your Win Looks Like <span>on Handover Day</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>The difference we aim for is the relief of finally knowing where your project stands financially.</p>
          <p>You no longer wonder whether the project is running you.</p>
          <p>You know what you budgeted, what is committed and what has changed, and why. You know what the contractor has built and which claims deserve a question.</p>
          <p>Even while you answer to a board, a lender or an auditor, someone independent watches the commercial side.</p>
          <p>When the asset is handed over, you look back knowing the decisions made sense, every shilling is accounted for and the figures held up when your lender and auditors asked.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_infrastructure_win_image() ); ?>" alt="A construction project manager in Kenya and a client inspecting a completed civil project" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after "...Your Win Looks
       Like on Handover Day". -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       13. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR PROJECT MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors in Kenya <span>Who Know What Your Project Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Crest Cost Consultants was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard of quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. Construction pulled him in, and quantity surveying let him be part of every stage of a building without designing or engineering it.</p>
          <p>His team has since spanned contractor-side quantity surveying, <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">running live sites and projects worth more than KES 10.34 billion</a>, including government work.</p>
          <div class="wh-more" id="fd-more">
          <p>One project shaped him. A fuel station build had stalled. He asked to be sent, and he was the only person from his team on the ground. A two-month job took five, and it was uncomfortable. He came out understanding a project from the first drawing to the last connection.</p>
          <p>In traditional firms he also saw what needed to change: outdated tools, templated estimates, layers of bureaucracy and clients handled like files. At Crest, a client speaks to the person doing the work. We treat every project as unique, put accuracy and financial integrity first and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through work on school facilities and community infrastructure.</p>
          <p class="fd-close">Behind every infrastructure project is capital someone has to answer for, a lender’s trust and communities waiting for what it delivers. We help turn that into an asset that is delivered and can be accounted for.</p>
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
       14. QUANTITY SURVEYORS FOR INFRASTRUCTURE PROJECTS IN KENYA WHO GUARANTEE THEIR WORK
       The Contractors page's Cost Certainty Guarantee (#crest-guarantee, its styles): on Paper, the shield seal, the title centred, the line
       under it, the question in bold, then the two paragraphs; "7%-10% Average Saving on Project Cost" on a Deep panel with the seven
       sources in two columns; then "Why Starting Early Matters" as the closing, centred.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors for Infrastructure Projects in Kenya <span>Who Guarantee Their Work</span></h2>
        <p class="gt-intro">Our Cost Certainty Guarantee: every shilling measured, certified and accounted for, from tender to final account.</p>
        <p class="gt-lead">What if every shilling on your road, dam or pipeline were measured, verified and ready for the auditor before anyone asked?</p>
        <p>Infrastructure money moves slowly and gets examined late. KeNHA incurred KES 8.2 billion in penalties on delayed payments in one year, and its disputes pushed contingent liabilities to KES 31.7 billion. The government has since mobilised KES 139 billion to clear road contractors’ bills, but for claims that are measured, independently verified and certified.</p>
        <p>That’s the standard behind the Crest Cost Consultants Cost Certainty Guarantee. It comes from working with 50+ clients, including KES 4 billion in government projects, not from promises that sound good on paper.</p>
      </div>
      <!-- the saving: a Deep panel, the heading and line across the top, the seven sources in two columns -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">7%-10% Average Saving on Project Cost</h3>
          <p><strong>Start with us early, and we guarantee to use every cost-control tool within our scope to help you reach an average saving of 7%-10%.</strong> Here’s where it comes from:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates against today’s prices. Construction input prices rose 5.73% in the second quarter of 2026, driven by fuel, transport and materials.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting quantities (earthworks, haulage, structures) before they’re committed</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing subcontract and supply quotes instead of taking the first</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Cutting scope the design doesn’t need, never at the cost of structure or performance</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing every variation and instruction before it reaches the budget</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Reviewing claims for time, cost and price adjustment for what’s payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Tracking certified, paid and pending amounts each month against the approved budget</span></li>
        </ul>
      </div>
      <!-- why starting early matters: centred under its own heading -->
      <div class="gt-close">
        <h3 class="gt-close__head">Why Starting Early Matters</h3>
        <p>Once the contractor is mobilised and problems show, much of the saving is gone. In our experience, owners who bring in cost control at that point can already be <strong>20%-25%</strong> into avoidable spending. You can’t guarantee cost certainty after the money is committed.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. OUR UNCONDITIONAL PROMISE, OUR CONDITIONAL PROMISE, IF THINGS STILL GO WRONG, GUARANTEED ACCOUNTABILITY
       The Contractors page's promises (#crest-sides, its styles and "Read more" buttons): the two promises one under the other, the later
       lines of each opening with its round button; "If Things Still Go Wrong" as a centred heading over its paragraph; "Guaranteed
       Accountability..." on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise</h3>
          <div class="gs-body">
            <p>Things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">You’ll know where the money is:</strong> certified, paid, pending and interest accruing.</li>
              <li><strong class="gs-lede">You’ll hear about every change,</strong> whether a variation, a design change or a site instruction, with its cost and time effect.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li><strong class="gs-lede">You’ll get records an auditor, lender or arbitrator can follow:</strong> measured, dated and signed.</li>
                <li><strong class="gs-lede">You’ll hear the truth, even when it’s inconvenient.</strong> If the budget is unrealistic, we’ll say so. If a rate doesn’t add up, we’ll challenge it. We’ll never recommend a saving that weakens structure or performance.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Project Dispute-Free</h3>
          <div class="gs-body">
            <p><strong class="gs-lede">We’ll do our part. A dispute-free project also needs yours.</strong> On infrastructure, disputes often start with variations, late payments and land compensation.</p>
            <ul class="gs-ifs">
              <li><strong class="gs-lede">Employers:</strong> hand over the site, settle land compensation and wayleaves, pay certified amounts on time and decide within agreed times.</li>
              <li><strong class="gs-lede">Contractors:</strong> keep records, give notices on time, follow the contract procedure and write down every instruction.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When both sides do, Crest Cost Consultants actively manages the cost side to reduce what leads to disputes. We spot problems early, document every decision, assess claims fairly and keep the financial position visible. Preventing a dispute is far better than winning one later.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">If Things Still Go Wrong</h3>
        <p>Designs change. Ground conditions surprise. Land disputes halt sites. Payments run late. We’ll never promise your project won’t get more expensive. We promise you’ll understand why. If a genuine dispute arises despite proper management, we’ll aim for a fair, documented and amicable settlement before it escalates. Our work is also backed by Professional Indemnity Insurance.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">Guaranteed Accountability, Not a Promise That Nothing Changes</h3>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, then the call to action in the quieter line treatment,
       after the promises. -->
  <?php crest_results( 5, 'deep', 'h3' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR INFRASTRUCTURE PROJECTS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the sixteen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Our Quantity Survey Services for Infrastructure Projects in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do on an infrastructure project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the money side of the contract. Crest Cost Consultants prepares and checks the Bill of Quantities, compares quotes, measures work done, verifies certificates, assesses variations and claims, administers and manages contracts and keeps records an auditor, lender or arbitrator can follow.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How are road, water and power projects costed?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>Many are priced from a Bill of Quantities and re-measured as built, so quantities decide the final cost. Ground conditions, haulage distance, fuel and material prices move the rate. We test both before you award or sign.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When should I involve a quantity surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>A quantity surveyor (QS) should be involved as early as possible in an infrastructure project, ideally before the design is frozen and before the tender goes out, when project scopes, preliminary cost estimates, and rates can still be shaped and aligned with the available budget. . You can still bring us in mid-contract, but some savings will most likely have already gone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">How can I tell whether a payment certificate is right?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Compare it with the work actually measured and the rates in the contract. This matters more than ever, because the government’s KES 139 billion programme to clear road contractors’ bills covers only claims that are measured, verified and certified. We measure, check the rates and tell you what’s payable before you sign or submit.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What is a variation, and how do I stop it eating the budget?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A variation is a change to the work. For each one we ask whether it was in the original scope, whether it’s needed, whether the quantity and rate are right, and whose cost it is. You stop treating every new cost as unavoidable.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">How do rising prices affect my contract?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Construction input prices rose 5.73% in the second quarter of 2026, driven by fuel, transport and materials. Whether you carry that depends on your contract. A fixed price absorbs it, and a price-adjustment clause shares it. We check which applies and what the index movement means for you.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can you reduce costs without hurting safety or performance?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We challenge rates, correct quantities, compare quotes and look for cheaper ways to get the same performance. Clients who start with us early save <strong>7%-10%</strong> on average. We never recommend a saving that weakens structure or performance.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">Who is responsible for structural safety?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>It’s shared between the designer, the engineer, the contractor and the owner. A quantity surveyor doesn’t certify structure. What Crest Cost Consultants does is make sure the paperwork shows what was designed, measured, inspected and paid for.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Why do infrastructure projects stall, and can a stalled one restart?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Common causes are late payment, exhausted funding, land or access problems and contractor failure. KeNHA told its auditors it sometimes uses up partner funding before projects are finished. A project restarts once everyone agrees what’s built, certified and owed. We establish that position from the records.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">What if land compensation or site access holds up the work?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Delay on site still costs money. In one 2024 dam project, a stoppage over unpaid land compensation had the contractor billing about KES 8.2 million a day. Record the date site access was due, the date it was given and the cost of standing time, and give notice as the contract requires. We build that into a claim.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">I’m a contractor and a certified amount hasn’t been paid. What can I do?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Put your records in order: valuation dates, certification dates, payment dates and the contract’s payment terms. Check whether it provides for interest on late payment. We prepare the record so your position is clear. Legal action goes through an advocate.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">Can you prepare claims for time and cost?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Yes. We review the contract and your site records, then build the claim on what they support. If a claim won’t stand, we’ll tell you before you submit, not after the other side finds the gap.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">What is the Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>When you involve Crest Cost Consultants from the start, we use every cost-control tool within our scope to help you reach an average 7%-10% saving. You’ll always know where your money is going, and we’ll tell you the truth even when it’s inconvenient. A dispute-free project also needs the employer to hand over the site, settle land compensation and pay certified amounts on time, and the contractor to keep records and give notices on time. We can’t promise nothing will cost more. We promise you’ll understand why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>Check registration with the Board of Registration of Architects and Quantity Surveyors of Kenya, a current practising licence and professional indemnity insurance. Ask how they’d keep records an auditor could follow, and how they handle variations and claims.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for an infrastructure project, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>The cost depends on the project's scale, engineering complexity, geographical scope, infrastructure requirements and duration. Whether you are developing roads, bridges, highways, drainage systems, public utilities or major civil engineering infrastructure, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, procurement advice, contract administration and cost control. This includes assessing earthworks, road construction, bridges, drainage, utility networks and associated civil engineering works.</p>
            <p>Project management covers implementation planning, consultant and contractor coordination, procurement, programme monitoring, risk management, quality oversight and delivery against agreed timelines.</p>
            <p>What we’ve seen work best is when investors view these professional services as an investment in protecting capital expenditure and reducing the risk of cost overruns, procurement complications, delays and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the project scope, review the available documentation and establish the required services. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your infrastructure development.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q16" aria-controls="fq-a16" aria-expanded="false"><span class="fq-num">16.</span><span class="fq-text">How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a16" role="region" aria-labelledby="fq-q16"><div class="fq-in">
            <p>Book a free project viability consultation with Crest Cost Consultants. Come to our office at Royal Offices, 4th Floor, Room 49, Mogotio, meet on site or join by video. Bring your contract, Bill of Quantities, latest certificate and payment history. It’s free within Nairobi. For projects elsewhere, we’ll explain any costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. RESOURCES FOR INFRASTRUCTURE AND LARGE CIVIL PROJECTS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources for <span>Infrastructure and Large Civil Projects</span></h2>
        <p class="rs-sub">From roads and bridges to water infrastructure and major public works, <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">our resources provide practical knowledge, industry insights and useful tools</a> to help you navigate project complexities, manage costs and deliver lasting infrastructure.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Keep abreast of developments in Kenya's infrastructure and civil construction sectors, including public investment programmes, regulatory changes, construction cost movements and emerging technologies. We examine how these developments affect tendering, procurement, project costs and delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating civil engineering works, preparing infrastructure tenders, measuring quantities, managing subcontractors and administering construction contracts. Our guides address the commercial and delivery challenges involved in roads, bridges, drainage systems, water infrastructure and other large-scale civil engineering projects.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work through indicative construction costs, material quantities, labour requirements and project estimates. Whether you are pricing earthworks, concrete structures, roadworks, drainage or other civil engineering packages, our calculators provide useful starting figures for tender preparation and resource planning.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of quantity surveying, civil engineering measurement and construction contract administration. Understand Bills of Quantities, measurement methods, valuations, variations, dayworks, claims, interim payments and final accounts, helping you manage the commercial requirements of large civil works.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Track movements in the cost of construction materials, labour, plant, fuel and other key inputs in Kenya. Use dated cost information to assess supplier quotations, review tender rates and understand how market changes could affect earthworks, pavement construction, concrete works and other infrastructure packages.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting a major infrastructure tender or committing resources to extensive civil works, have your pricing independently examined. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify measurement errors, omitted work, questionable rates and potential cost exposures.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about quantity surveying and commercial management for infrastructure projects. Learn about tender pricing, measurement of civil works, interim valuations, variations, extension-of-time claims, cost control and final accounts.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team committed to accuracy, integrity and better project outcomes. Explore opportunities to develop your professional capabilities and contribute to infrastructure projects where sound commercial judgement, technical understanding and coordinated delivery matter.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Strengthen your professional knowledge through learning resources covering civil engineering measurement, cost planning, procurement, contract administration and project management. Our CPD resources support quantity surveyors, engineers, contractors and other professionals involved in infrastructure delivery.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. UNDERTAKING AN INFRASTRUCTURE OR LARGE CIVIL PROJECT? GET A CLEAR PICTURE OF YOUR PROJECT COSTS. WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Undertaking an Infrastructure or Large Civil Project? Get a Clear Picture of Your Project Costs. <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Large infrastructure and civil engineering projects in Kenya require significant financial resources, extensive planning and careful coordination of construction activities, contractors and specialised resources. With multiple work packages, complex site conditions and demanding delivery schedules, even small cost estimation errors or procurement oversights can have substantial financial consequences. Poor cost planning, inadequate tender assessments and uncontrolled variations can quickly lead to budget overruns, delayed completion and reduced project value.</p>
          <p>At Crest Cost Consultants, we work with infrastructure developers, government agencies, contractors, investors and project owners to establish reliable cost baselines and safeguard project budgets throughout the construction process. From roads, highways and bridges to water supply systems, drainage networks, dams, sewerage infrastructure and other major civil engineering works, we provide independent cost consultancy and integrated project management support to keep your investment under control.</p>
          <p>We apply rigorous cost assessments, competitive tender analysis, contract administration, procurement oversight and ongoing site-based cost monitoring to keep expenditure accountable. By scrutinising contractor valuations, assessing variations, tracking project costs and identifying emerging risks, we help prevent avoidable expenditure, strengthen financial control and maintain alignment between project budgets, technical requirements and delivery milestones.</p>
          <p class="ak-key">Keep your infrastructure investment financially accountable and your project moving towards successful completion. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss your project requirements.</p>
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
