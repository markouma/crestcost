<?php
/**
 * Energy page (/energy/).
 * Used automatically for the page whose URL slug is "energy" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare, Hospitality and Education
 * pages (the page shares their styles: every .crest-contractors rule in style.css covers .crest-energy too): the home page's hero with
 * this page's own headline, line and nine points, then "Companies We Have Worked With", the key figures and "Accreditations, memberships
 * & recognitions", and the booking pop-up. The lists in functions.php (crest_hero_images(), crest_reviewed_companies(),
 * crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo or figure changed there changes here too. Then, word for word
 * from "Energy.docx" (11 December 2026):
 * "Quantity Survey Firm for Power Projects in Kenya Where a Missed Commissioning Date Costs Millions" (#crest-abroad: the photo beside
 * the first three paragraphs, the round button opens the other four), "...Who Understand Why Energy Projects Overrun" (#crest-wrong: the
 * problem as two halves, the four mechanisms on Deep, the closing paragraphs beside a photo), "Quantity Survey Services in Kenya for
 * Energy and Power Projects" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients Say..."
 * (#crest-say: the two quotes and the line on case studies to follow), the free review (#crest-consult: all eight points showing; who it
 * is for and how it works behind "Show More"), "Why Energy and Power Project Owners Rely on..." (#en-why: five paragraphs in the Our
 * Story page's reading column), "What Makes Crest Cost Consultants Different?" (#crest-edge: all six rows showing, then the closing
 * line), the seven views with photos (#crest-fit, photos in crest_energy_fit_images()), the quotes again (#crest-say-again), the
 * comparison (#crest-compare: four options showing, the other four behind the round button), "...Who Know What Your Win Looks Like on
 * Commissioning Day" (#crest-win), the founder (#crest-founder: the later paragraphs behind "Show More", the "Learn More About Us"
 * button), the Audit-Ready Guarantee (#crest-guarantee) and its two sides (#crest-sides), the FAQ (#crest-faq), "Resources for Energy
 * and Power Projects" (#crest-resources: all nine cards, in the Word file's words) and "Planning an Energy & Power Project and Need
 * Clarity on Construction Costs?" (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at eight places, not the same places as on the other sector pages: the five "Results at a
 * Glance" groups and the call to action (crest_results() and crest_cta() in functions.php) sit after the opening section (group 1, the
 * card), after the services (group 3, the line), after the numbered rows (group 2, the card), after the views (group 4, the card) and
 * after the founder (group 5, the line); the three spots left, after the free review, after the comparison and after the FAQ, get the
 * call to action alone (the Teal Dark band twice, then the card).
 * One bracketed note in the Word file (" [Lead QS estimate, source and date needed]", under the guarantee's ten ways) is left off the
 * page as an editor's note, not copy.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/energy).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Energy page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Energy Projects in Kenya | Crest';
$crest_seo_desc  = 'Protect your project budget with quantity surveyors for energy projects in Kenya. Price plant, grid & EPC costs. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for energy projects in kenya, quantity survey firm for power projects in kenya, construction project managers for energy projects in kenya, quantity surveyors for energy builds in kenya, quantity surveyors for power builds in kenya';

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
      "@id": "https://crestcostconsultants.com/energy#webpage",
      "url": "https://crestcostconsultants.com/energy",
      "name": "Quantity Surveyors for Energy Projects in Kenya | Crest",
      "headline": "Quantity Surveyors for Energy Projects in Kenya",
      "description": "Protect your project budget with quantity surveyors for energy projects in Kenya. Price plant, grid & EPC costs. Book a FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/energy#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/energy#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/energy#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/energy#service"
      },
      "keywords": [
        "quantity surveyors for energy projects in Kenya",
        "quantity survey firm for power projects in Kenya",
        "construction project managers for energy projects in Kenya",
        "quantity surveyors for energy builds in Kenya",
        "quantity surveyors for power builds in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/energy#service",
      "name": "Quantity Surveying and Project Management for Energy Projects in Kenya",
      "serviceType": [
        "Quantity surveying for energy projects",
        "Construction project management for energy projects"
      ],
      "description": "Protect your project budget with quantity surveyors for energy projects in Kenya. Price plant, grid & EPC costs. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/energy",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/energy#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/energy#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-energy-projects-in-kenya-working-with-a-client-from-start-to-finish.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-energy-projects-in-kenya-working-with-a-client-from-start-to-finish.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/energy#breadcrumb",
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
          "name": "Energy",
          "item": "https://crestcostconsultants.com/energy"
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
<main id="content" class="crest-page crest-energy">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Energy</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Projects</span></span> <span class="w"><span style="--i:5">in</span></span> <span class="w"><span style="--i:6">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Proven quantity surveyors for energy projects in Kenya who check what your project should cost against what you are charged. We price the plant, grid and electro-mechanical packages properly, and keep a cost trail your lenders and auditors can follow.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A capex range lenders can test, before financial close</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Long-lead imported equipment priced separately, with currency exposure tracked</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Substations, transmission, steamfield and plant packages measured</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Extension-of-time and escalation claims assessed against the contract before you pay</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Certified work matched to what your lender is asked to release</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Reports in budget, committed, forecast and variance</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">One cost trail from approved budget to final account that stands up to audit</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your EPC contractor, on your side</span></li>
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
       2. QUANTITY SURVEY FIRM FOR POWER PROJECTS IN KENYA WHERE A MISSED COMMISSIONING DATE COSTS MILLIONS
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_energy_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Power Projects in Kenya <span>Where a Missed Commissioning Date Costs Millions</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_energy_image() ); ?>" alt="An energy project in Kenya, from the plans to the commissioned plant" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you own, develop or run a power, grid or energy-storage project in Kenya, finding the right quantity survey firm for power projects in Kenya matters whether you’re pricing the build, mid-way through it or approaching commissioning. Here’s why.</p>
          <p>We have worked on projects worth more than KES 10.34 billion, including power plants, substations and data centres, where electrical and mechanical packages carry the cost. Our team has experience across all aspects of construction covering you from concept to actualization.</p>
          <p>You already know how this feels. Financing is arranged and the commissioning date sits in a contract. Then the figures move. A long-lead import costs more after the shilling shifts. The EPC contractor claims an extension of time (EOT, extra time to finish). A variation arrives for scope you believed was included. Your lender holds a drawdown (a loan release), and a late commissioning date means penalties and debt service.</p>
          <div class="wh-more" id="ab-more">
            <p>Or the problem started earlier. The bill of quantities (BOQ, the itemised list of work and materials) treated a substation like an office block, and the gap only showed once the equipment was on order.</p>
            <p>Nobody tells you how often that moment comes round. Each claim and change means explaining a figure to a board, a lender or an auditor that you can’t fully check, while the date gets closer.</p>
            <p>You are not alone, and it isn’t because you lack technical grasp. Engineering, procurement, construction and cost sit in different hands, and nobody holds the whole picture. Our Lead QS knows how an EOT claim is built, how a package is priced up and how a variation is argued. That’s also why he knows when one doesn’t hold, and he tells you before it reaches your board.</p>
            <p><strong><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a></strong> was built for exactly this moment. It exists for the owner who needs the cost of an energy project to stand up to lenders, a board and an audit, from first budget to final account, with someone who speaks both engineering and finance.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the opening section. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR ENERGY PROJECTS IN KENYA WHO UNDERSTAND WHY ENERGY PROJECTS OVERRUN
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_energy_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Energy Projects in Kenya <span>Who Understand Why Energy Projects Overrun</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with construction project managers for energy projects in Kenya before. Perhaps you received a professional-looking bill of quantities (BOQ, the itemised list of work and materials) and a budget that seemed sound. Then the final cost didn’t match. Or your power project was treated like a commercial building, with little attention to the packages that carry the cost.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a costing process built on templates, not on your project.</p>
        <p>A template can miss the electro-mechanical equipment, the grid connection and the specialist packages. It can ignore long-lead imports and currency moves until the order is placed. And when variations and extension-of-time (EOT) claims sit on scattered paperwork, nobody can explain them to a lender or an auditor.</p>
        <p>The cost goes beyond the overrun. A late commissioning date means penalties and debt service, and a contested certificate can freeze a drawdown (a loan release).</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, we know your project is not a file, a template or a line on a spreadsheet.</span> We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Cost Check:</strong> We test rates, compare package quotations line by line and challenge any price that doesn’t reflect the market, including imported equipment.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Plant-Specific Cost Blueprint:</strong> We start from your design, specification and site, with electro-mechanical and grid packages measured, not carried as lump sums.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Line Cost Trail:</strong> We track variations, EOT and escalation claims, quantities and payments against the approved budget, in budget, committed, forecast and variance.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We bring site experience to the numbers, and no saving touches the required function, quality or structural design.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_energy_close_image() ); ?>" alt="Construction project managers in Kenya reviewing power plant plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Our Lead QS has <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">worked on projects worth more than KES 10.34 billion</a>, including power plants, substations and data centres. We connect the numbers to what happens on site.</p>
          <p class="wr-last"><strong>The difference is simple:</strong> we don’t just calculate what your project might cost. We test the assumptions, track the changes and challenge the costs that deserve it.</p>
          <p>So you can decide with a clear head, explain every shilling and commission on the date your finance depends on.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES IN KENYA FOR ENERGY AND POWER PROJECTS
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services in Kenya <span>for Energy and Power Projects</span></h2>
        <p class="pm-sub">Every stage of an energy project is a cost decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS and construction project management services</a> help you make each one with the whole project priced.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Energy and Power Project Feasibility Study Services</h4>
            <p>Before investing in a power generation, transmission, distribution or renewable energy project, we assess its financial viability. We prepare preliminary budgets, cost plans and cash-flow forecasts, considering site conditions, infrastructure, equipment and connection requirements. You understand the likely capital investment, funding needs and key cost risks before committing resources.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Energy and Power Project Scope and Requirements Planning</h4>
            <p>We translate your energy generation, transmission, distribution or storage requirements into a clear project scope covering civil works, electrical infrastructure, substations, grid connections, equipment and supporting facilities. We define project boundaries, technical specifications and contractual responsibilities, ensuring consultants, contractors and suppliers work towards the same requirements.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Energy and Power Project Planning and Budgeting Services</h4>
            <p>We prepare detailed Bills of Quantities and cost plans for power plants, solar installations, substations, transmission lines, distribution networks and supporting infrastructure. We account for specialist equipment, imported components, installation and logistics, and review quotations for omissions, incorrect quantities and unrealistic rates. You get an independently assessed project budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Energy and Power Project Risk Assessment and Management</h4>
            <p>We identify risks affecting project costs, quality and completion, including land access, site conditions, approvals, grid connection, imported equipment, exchange rates, utility availability and construction logistics. We assess their financial and programme impact and recommend mitigation measures and contingency allowances, helping you manage exposures before they become costly problems.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Energy and Power Contractor Selection and Tender Management</h4>
            <p>We manage competitive tenders and evaluate contractor and supplier bids against project specifications, scope and delivery requirements. We assess relevant experience, technical capacity, pricing, construction methods and programme commitments, identifying exclusions, unrealistic rates and contractual risks. We support negotiations to help you appoint capable contractors offering value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Energy and Power Construction Project Management</h4>
            <p>We coordinate engineers, consultants, EPC contractors, subcontractors, equipment suppliers and other stakeholders to deliver energy infrastructure within agreed cost, quality and programme objectives. We oversee project activities, follow up approvals, manage interfaces and monitor progress across civil, electrical and mechanical works. You maintain control over project delivery while focusing on your wider investment objectives.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Energy and Power Construction Monitoring and Progress Reporting</h4>
            <p>We monitor construction against approved drawings, specifications and programmes, covering civil works, foundations, substations, electrical installations, transmission infrastructure and equipment installation. We document progress, workmanship concerns, delays and outstanding actions through regular reports and dated photographs, giving you independent visibility over project delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Energy and Power Project Cost Control and Budget Management</h4>
            <p>We track project expenditure, contractual commitments, procurement costs and forecast final costs against your approved budget. We verify contractor payment applications against completed works and contractual terms, and assess variations, claims and additional costs before approval. You maintain visibility over capital expenditure and make informed financial decisions throughout delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Energy and Power Project Scheduling and Resource Management</h4>
            <p>We develop and monitor programmes covering civil works, equipment procurement, imported components, installations, grid connections, inspections and commissioning. We track critical milestones, specialist resources and long-lead items, identifying delays before they affect completion. You have better control over project timelines and the coordination of interconnected construction activities.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Energy and Power Project Risk, Issue and Change Management</h4>
            <p>We assess proposed changes to designs, equipment, specifications and construction methods for their impact on costs, contracts and completion dates. We document variations before approval, helping prevent unauthorised works and unexpected claims. We also investigate delays and cost overruns by reviewing project records, contracts and expenditure, recommending corrective action.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Energy and Power Project Stakeholder Management and Communication</h4>
            <p>We coordinate communication between project owners, engineers, contractors, equipment manufacturers, suppliers, utilities, regulators and other stakeholders. We establish reporting routines, organise meetings, follow up technical queries and approvals, and document decisions and responsibilities. This keeps project participants aligned and helps resolve coordination issues before they delay delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Energy and Power Project Completion, Testing and Handover Services</h4>
            <p>We coordinate completion activities, inspections, snagging and handover with contractors and technical specialists. We track outstanding works, equipment installation records, testing, commissioning and performance documentation. You receive a clear record of unresolved items and handover requirements, supporting a structured transition from construction to operation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Completion, Testing and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Energy and Power Project Completion and Contract Closure</h4>
            <p>We review contractual completion requirements, verify outstanding works, assess contractor claims and variations, and support final account settlement. We also track completion certificates, retention, warranties and defects obligations in line with the contract. You close the project with a clear record of delivered works, payments and outstanding contractual commitments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Energy and Power Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile the final account, reviewing the contract sum, approved variations, additional works, contractor payments and outstanding amounts. We compare actual expenditure with the approved capital budget and explain significant differences, with cost breakdowns by infrastructure or work package. You receive a reliable financial record for management reporting, audits and future investment planning.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Energy and Power Project Post-Project Review and Lessons Learned</h4>
            <p>We compare the original budget, procurement strategy and construction programme with the completed project, explaining cost differences, delays and delivery challenges. We document lessons and establish useful benchmarks by facility, installed capacity or infrastructure component where data allows. Use these insights to improve budgeting, procurement and planning for future energy developments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Energy and Power Project Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, technical specifications, equipment schedules, completion certificates, inspection and commissioning records, operation and maintenance manuals, warranties, contracts and payment records into a structured handover file. You retain accessible project documentation to support operations, maintenance, audits, asset management and future infrastructure upgrades.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Energy and Power Project Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Construction Phase Control, then the call to action in the quieter line
       treatment, after the services. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       5. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEY SERVICES
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep
       panel, who said it under each; the line on case studies to follow, small and soft, under the panel (the Hospitality page's).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Our Clients Say <span>About Our Quantity Survey Services</span></h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
      <p class="rv-note">Our clients’ words, from projects of different sizes. Energy case studies to follow.</p>
    </div>
  </section>

  <!-- ==================================================================
       6. QUANTITY SURVEYORS SERVING ENERGY AND POWER PROJECT OWNERS ACROSS KENYA
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors Serving Energy and Power Project Owners <span>Across Kenya</span></h2>
        <p class="cs-sub">Know your real build cost, cost per megawatt and commissioning date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your solar plant, wind farm, battery storage, substation or mini-grid stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a site, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per megawatt and per square metre, split between civil works, equipment and grid connection, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when power sales start to carry the project.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your plant.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, equipment lead times and commissioning date.</p></li>
          <li><p class="dc-name">A 12-point energy cost-control checklist</p><p>to take to every meeting.</p></li>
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
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><div class="dc-how__text"><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live.</p><p>If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, EPC partner or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the free review. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       7. WHY ENERGY AND POWER PROJECT OWNERS RELY ON OUR CONSTRUCTION PROJECT MANAGEMENT SERVICES IN KENYA
       The Our Story page's reading column (.os-sec, on White): the title centred, the five paragraphs in a readable column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="en-why" aria-labelledby="en-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="en-why-title">Why Energy and Power Project Owners Rely on <span>Our Construction Project Management Services in Kenya</span></h2>
      <div class="os-copy">
        <p>A typical quantity surveyor can see the numbers and miss what is behind them. An engineer can see the design and miss what it costs. A typical project manager can see the programme and miss what changes do to the budget. An EPC contractor knows how to build, but shouldn’t be the one checking what you pay.</p>
        <p>You answer to lenders, a board and auditors for all of it, and nobody else holds the whole picture.</p>
        <p><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> brings these views together through our Lead QS, whose experience spans contractor-side work, quantity surveying firm practice, site management, and live delivery. He brings equal depth of expertise to core Civil and Builder's works as he does to the high-value electrical and mechanical packages that carry the primary cost of power plants and substations . From feasibility to final account, we understand how each decision affects the budget.</p>
        <p>An energy project is a chain. The design sets the equipment. The equipment sets the packages. The packages set the capex. The capex sets the financing, and the financing sets what your lender releases, and when. The programme sets the commissioning date. Late commissioning means penalties and debt service. Every change lands on the final account, and every link ends in your capital.</p>
        <p>We treat your project as capital being turned into a plant that has to commission. We keep that conversion under scrutiny.</p>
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
              <p>By the time a contractor is on site, the big decisions are made: capacity, equipment, packaging, phasing. We join at feasibility, design and procurement, while you can still change scope and test rates. Our Lead QS’s experience is that average savings are about 7% when we start early.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Spec-to-Site Reality</h3>
            <div class="eg-body">
              <p>A number can look sound on paper and fail on site. We test whether the figure holds against the equipment, the grid connection and the programme.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>A variation is a priced change to the agreed work. We treat each one as a commercial question. Why has it arisen? Was it in scope? Is the quantity right? Is the rate fair? Does the contract support the extension-of-time claim that came with it? You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Line Accuracy Standard</h3>
            <div class="eg-body">
              <p>Overruns often start with something left out. We measure electro-mechanical, civil and grid packages properly, and keep long-lead imports on their own line with currency exposure shown. Your decisions rest on numbers that were taken seriously.</p>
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
              <p>Engineering, procurement, construction and cost sit in different hands. We connect the budget, the bill of quantities (BOQ, the itemised list of work and materials), procurement, payments, changes and final account. We report in budget, committed, forecast and variance, and match certified work to what your lender is asked to release. Your board and auditors get one set of numbers.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We would rather tell you an uncomfortable number today than let you find an expensive one later. If your budget can’t buy the plant you’ve specified, you hear it in the first meeting.</p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after the
       numbered rows. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND YOUR ENERGY PROJECT AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): seven views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_energy_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_energy_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Understand Your Energy Project and Protect Your Capital?</span></h2>
        <p class="wk-sub">We don’t try to be the right quantity surveyor for everybody. Here are some of the <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">energy sectors and projects</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Independent Power Producers and Private Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['ipp'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Capital is committed before the first megawatt is sold, and a missed commissioning date means penalties and debt service. We build a capex range lenders can test, measure the electro-mechanical and grid packages and track every variation, so your numbers hold up before financial close and after it.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Utilities and Public-Sector Project Teams</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['utilities'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your figures face audit, and an inflated variation can mean a summons. We keep one cost trail from approved budget to final account, so you can explain every change.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Solar, Wind and Geothermal Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['renewables'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Different technology, same exposure: specialist packages and long-lead imports that move after the order. We price each package from the specification and keep imported equipment on its own line, with currency exposure shown.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Battery Storage, Substation and Grid Projects</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['storage'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Specialist electrical packages carry most of the cost. We compare quotations line by line and flag lead times early.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Already Mid-Build</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A package arrived as a lump sum, a claim is waiting for a response or your lender is asked to release a tranche. We review what is on your desk, say what can be challenged and set up a cost trail to the final account. The saving is smaller than at the start, and the earlier we join, the more we keep.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">EPC and Specialist Contractors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['epc'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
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
       10. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEY SERVICES (again)
       The second set of quotes (the Diaspora page's #crest-say-again: the shared styles and slider), on Paper, who said it under each;
       the line on case studies to follow under the panel.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">See What Our Clients Say <span>About Our Quantity Survey Services</span></h2>
        <p class="rv-sub">The value is easier to understand when you hear it from someone who has had to make the decisions.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
      <p class="rv-note">Our clients’ words, from projects of different sizes. Energy case studies to follow.</p>
    </div>
  </section>

  <!-- ==================================================================
       11. CHOOSING CONSTRUCTION PROJECT MANAGERS IN KENYA FOR AN ENERGY OR POWER PROJECT? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button). Four options show until the button opens
       the other four (data-show on the table; script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Construction Project Managers in Kenya for an Energy or Power Project? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">The question is not whether you can build an energy project without an independent quantity surveyor. It is what you are exposing yourself to when you do.</p>
      </div>
      <div class="cp-table" id="cp-table" data-show="4">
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
              <th scope="row">Let the EPC contractor handle the numbers</th>
              <td data-label="What you gain">One party, one number</td>
              <td data-label="What remains exposed">The party pricing and building is not your independent check</td>
            </tr>
            <tr>
              <th scope="row">Rely on the engineer’s estimate</th>
              <td data-label="What you gain">Deep knowledge of the design</td>
              <td data-label="What remains exposed">Their focus is design. Quantities, rates, variations and claims need a separate commercial check</td>
            </tr>
            <tr>
              <th scope="row">Accept a turnkey or equipment-supplier price</th>
              <td data-label="What you gain">A quick route to a start date</td>
              <td data-label="What remains exposed">A single number hides what is inside it, and packages can be left out</td>
            </tr>
            <tr>
              <th scope="row">Hire a QS who prices a substation like an office block</th>
              <td data-label="What you gain">A familiar process</td>
              <td data-label="What remains exposed">Electro-mechanical, grid and specialist packages can be missed, and the gap shows once equipment is ordered</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Help once the project is in difficulty</td>
              <td data-label="What remains exposed">Equipment, packaging and phasing may already be frozen</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">Price alone doesn’t guarantee accuracy, independence or technical understanding</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A capex range lenders can test, packages measured, quotations compared line by line, variations and extension-of-time claims assessed before you pay, and one cost trail to the final account</td>
              <td data-label="What remains exposed">A fee, and a willingness to involve us before the design is frozen</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision is not always the biggest package. <span>Sometimes it is approving a number nobody on your side has measured.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE ON COMMISSIONING DAY
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_energy_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors in Kenya Who Know What Your Win Looks Like <span>on Commissioning Day</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>The difference we aim for is the relief of finally knowing where your project stands financially.</p>
          <p>You no longer wonder whether the project is running you.</p>
          <p>You know what you budgeted, what is committed and what has changed, and why. You know what each package contains, what has been built and which claims deserve a question.</p>
          <p>Even while you answer to a board, a lender or a parent company, someone independent watches the commercial side.</p>
          <p>When the plant commissions, you look back knowing the decisions made sense, every shilling is accounted for and the figures held up when your lender and auditors asked.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_energy_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting a commissioned plant" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT YOUR PROJECT MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Your Project Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Crest Cost Consultants was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard of quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. Construction pulled him in, and quantity surveying let him be part of every stage of a building without designing or engineering it.</p>
          <p>His work has since spanned contractor-side quantity surveying, running live sites and projects worth more than KES 10.34 billion. That includes data centres delivered from start to finish. His niche is the electrical and mechanical packages that carry the cost of power plants, substations and similar facilities.</p>
          <div class="wh-more" id="fd-more">
          <p>One project shaped him. A fuel station build had stalled. He asked to be sent, and he was the only person from his team on the ground. A two-month job took five, and it was uncomfortable. He came out understanding a technical project from the first drawing to the last connection.</p>
          <p>In traditional firms he also saw what needed to change: outdated tools, templated estimates, layers of bureaucracy and clients handled like files. At Crest, a client speaks to the person doing the work. We treat every project as unique, put accuracy and financial integrity first and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through work on school facilities and community infrastructure.</p>
          <p class="fd-close">Behind every energy project is capital someone has to answer for, a lender’s trust and a commissioning date. We help turn that into a plant that runs and can be accounted for.</p>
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
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR WORK ON ENERGY AND POWER PROJECTS
       The Contractors page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the question in bold, then the two
       paragraphs; "What the Guarantee Means" on a Deep panel with the ten ways in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind Their Work <span>on Energy and Power Projects</span></h2>
        <p class="gt-lead">What if you could start building knowing that someone is looking for every avoidable cost before it reaches your lender, your board or an auditor?</p>
        <p>That is the thinking behind our Audit-Ready Guarantee.</p>
        <p>It comes from our Lead QS’s experience on 50+ clients and projects worth more than KES 10.34 billion, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the ten ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on project cost.</p>
          <p>It comes from the ways we find and remove avoidable cost on an energy project:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates for materials, equipment and services against current prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with EPC contractors, specialists and suppliers where there is room</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotations line by line, not accepting the first price or a lump sum</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring electro-mechanical, civil and grid packages properly, and correcting wrong quantities early</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Keeping long-lead imported equipment on its own line, with currency exposure shown</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting scope that doesn’t justify its cost, before it is built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding other ways to get the same function, never touching required capacity, reliability or structural design</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing extension-of-time, escalation and currency claims against the contract</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with the approved budget as work progresses, and checking that certified work matches what your lender is asked to release</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is appointed and equipment is ordered, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that can already be 20–25% into avoidable extra spend.</p>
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
              <li>We report in budget, committed, forecast and variance, so you have one set of numbers for your lender, board and auditors.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>If the cost changes, you will know why and see what it does to the total.</li>
                <li>You get clear updates on site progress and the financial position.</li>
                <li>We tell you the truth from the first meeting. If your budget can’t buy the plant you’ve specified, we say so. If a price doesn’t make sense, we challenge it. If a saving would compromise capacity, reliability or structural design, we won’t recommend it.</li>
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
            <p class="gs-point">We will do our part to help keep your project dispute-free, but an energy project involves more than our actions alone.</p>
            <p>That also depends on you honouring your side of the contract: paying when properly due, giving design and specification decisions on time, fixing the specification before it is procured, approving work within the agreed period and following the agreed procedures and our advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we manage the cost and contract side actively. We identify problems early, record decisions, assess claims objectively, price every variation and keep the position visible. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>Energy projects are complex. Designs change. Ground conditions emerge. Equipment prices and exchange rates move. Contractors make claims. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a project won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and amicable settlement before it grows. Our work is also backed by professional indemnity insurance, an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Audit-Ready Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start early, and we will work to save you about 7%. Stay with us through the build, and every line of the cost has an owner. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect the Capital.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT QUANTITY SURVEYING FOR ENERGY AND POWER PROJECTS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the fourteen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Quantity Surveying for Energy and Power Projects in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do on an Energy Project, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor (QS) looks after the commercial side of your project. We build capex ranges, prepare and review bills of quantities (BOQs), compare EPC, contractor and equipment quotations, track spend against the approved budget, assess variations and review payment certificates and claims and administer and manage the contracts.</p>
            <p>Our job is to tell you what the project should cost, handle rigorous contract administration and management, challenge every line item you are charged, and deliver one fully audited set of numbers for your lender, board, and directors.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Power Plant, Substation or Storage Facility in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>It depends on capacity, technology, site conditions, grid connection, equipment and phasing. Capital expenditure (capex) is the money you commit to build. A generic rate won’t reflect your project, because electro-mechanical equipment, specialist packages and imported items change the cost sharply.</p>
            <p>We assess your design and give you a range, with the assumptions written down and what would move it, before financial close. Where it applies, we work from cost per megawatt.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for an Energy Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Ideally, you should engage a Quantity Surveyor (QS) at the very inception stage of your project, the moment the brief is formed. Before any designs are frozen or packages go to market, the QS should sit at the round-table discussion alongside the Client, Architect, Project Manager, and Engineers to establish a solid financial foundation from day one.</p>
            <p>Based on your operational brief, the QS prepares an early budgetary estimate, projects operational expenditure (OPEX) budgets, and models the project's expected Return on Investment (ROI).</p>
            <p>These vital financial parameters establish clear guardrails that actively guide the design team as they transition from High-Level Design (HLD) concepts to detailed Low-Level Design (LLD) specifications, ensuring your project is designed to budget and engineered for profitability rather than requiring costly redesigns down the line.</p>
            <p>That is when we can test whether the project makes financial sense, challenge scope while changing it is cheap and give your lenders a figure they can test. You can still bring us in mid-build, but some of the saving will already be gone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by My EPC Contractor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We check quantities, test rates against current prices, compare package and contractor quotations line by line, assess payment certificates and question costs that don’t appear justified.</p>
            <p>We also assess every variation against the contract and the work involved, and test extension-of-time and escalation claims for what the contract supports. You pay on measured work and the agreed terms, not on anyone’s word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BOQ), and Why Does It Matter on an Energy Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a detailed, line-by-line financial blueprint of your construction project. Prepared by a professional Quantity Surveyor, it breaks down every item of work, material, labor, and plant required, from substructure civil works to complex MEPF installations, into standardized, measured quantities.</p>
            <p>On an energy project, the surprises sit in the electro-mechanical, grid and specialist packages. If they weren’t measured, you find out once the equipment is on order. A priced BOQ gives you a baseline to measure variations and payments against.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Price Electro-Mechanical and Grid Packages?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>We measure and price them from your engineers’ specification, and check for omissions and short quantities. We compare specialist and supplier prices line by line, so you aren’t carrying an unbroken package price. Our Lead QS’s work has focused on technical facilities where electrical and mechanical packages carry a large share of the cost, including power plants and substations.</p>
            <p>Design and specification stay with your engineers.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">What About Imported Equipment and Currency Changes?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Long-lead imports bring lead times and exchange-rate exposure that can move the budget after the order is placed. We keep imported equipment on its own line, show the currency exposure and flag lead times early.</p>
            <p>We test any currency or escalation claim against the contract, so you pay for what it supports.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">Can You Work Alongside My Engineers and Project Manager?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Yes. We don’t replace them. Engineers look after the design, the project manager looks after the programme and we look after the commercial side. We bring the three together, so a design or programme change shows up as a cost, and a cost question gets a technical answer.</p>
            <p>Design and plant safety stay with your engineers. We don’t certify them.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Can You Help Me Reduce Costs Without Compromising Capacity or Reliability?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Yes. We look for savings by questioning rates, correcting quantity errors, comparing quotations, pricing every variation before it is built and identifying scope that doesn’t justify its cost.</p>
            <p>Where it fits, we suggest value engineering, which means another way to get the same function at a lower cost. Required capacity, reliability and structural design are never traded away.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">Can You Report in a Form My Lender, Board and Auditors Can Use?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Yes. We report in budget, committed, forecast and variance, with a record behind every change. We also check that certified work matches what has been built, which is what a lender looks at before releasing a drawdown (a loan release).</p>
            <p>The aim is one cost trail, from approved budget to final account, that stands up to audit.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">What Is the Audit-Ready Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>It is our commitment to early cost control, honest numbers and accountability.</p>
            <p>When you bring us in from the start and the agreed conditions are met, we work towards an average saving of about 7% on project cost, through rate checks, competitive procurement, quantity checks, value engineering and variation control. The saving depends on your project, so we don’t promise a figure.</p>
            <p>We do promise that you will know where your capital is going, understand why any cost changes and have unjustified charges questioned.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Ask for their registration with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and check it with the Board. Ask for experience on projects like yours, how they verify quantities and rates and how they handle variations and claims. For an energy project, also ask who has measured electrical and mechanical packages before, and whether they can give a reference from your sector.</p>
            <p>An unregistered QS can’t stand in court as the QS on your project if things go wrong. Our Lead QS, Stephen Mwangi, is registered with BORAQS, and our firm’s registration is under way. We believe trust should come from standards you can check, not from promises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for an energy project, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>The cost depends on the project's scale, technology, infrastructure requirements, technical complexity and duration. Whether you are developing a power generation plant, geothermal facility, hydroelectric scheme, thermal power station or major energy infrastructure, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, procurement advice, contract administration and cost control. This includes assessing generation equipment, turbines, electrical installations, substations, fuel systems and associated civil works.</p>
            <p>Project management covers implementation planning, consultant and contractor coordination, procurement, programme monitoring, risk management, quality oversight and commissioning.</p>
            <p>We encourage energy developers and investors to view these professional services as an investment in protecting capital expenditure and reducing the risk of cost overruns, procurement delays and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the project scope, review the available documentation and establish the required services. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your energy development.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>Start with our free project viability call for projects within Nairobi.</p>
            <p>We cover what you want to build, where, your budget, how you are funding it and your commissioning date. Then we talk through likely costs and the next steps.</p>
            <p>You don’t need everything figured out. Bring a design brief, drawings, a rough budget, a package quotation or a claim if you have one. Visit us at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi, or meet by video. For projects outside Nairobi, we explain any travel costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. The five "Results at a
       Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES FOR ENERGY AND POWER PROJECTS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources for <span>Energy and Power Projects</span></h2>
        <p class="rs-sub">Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources offer practical guidance</a>, industry insights and useful tools to help you manage technical complexities, control costs and deliver infrastructure that performs reliably.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Stay informed about developments in Kenya's energy and power sector, including infrastructure investments, regulatory changes, equipment costs and emerging technologies. We examine how these developments affect project pricing, procurement, construction methods and delivery, helping you anticipate changes that could affect your contracts.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating energy projects, preparing tenders, pricing specialist work packages, managing subcontractors and administering construction contracts. Our guides address the commercial and delivery considerations involved in power generation facilities, substations, transmission and distribution networks, and renewable energy installations.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work through indicative project costs, material quantities, labour requirements and other construction estimates. Whether you are pricing civil works, electrical installations, substations or renewable energy infrastructure, our calculators provide useful starting figures for tender preparation, resource planning and cost assessments.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of quantity surveying, construction measurement and contract administration. Understand Bills of Quantities, valuations, variations, provisional sums, dayworks, interim payments and final accounts, helping you manage the commercial and contractual requirements of technically complex energy projects.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Follow movements in the cost of construction materials, labour and plant in Kenya. Use dated cost information to assess supplier quotations, review tender rates and understand how changing input prices could affect civil works, electrical installations, equipment foundations and other energy infrastructure packages.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting a major energy project tender or committing to expensive equipment and specialist installations, have your pricing independently examined. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify omissions, underpriced work packages, questionable rates and potential cost exposures.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about quantity surveying and commercial management for energy projects. Learn about tender pricing, specialist package procurement, contractor valuations, interim payments, variation claims, cost control and final accounts, and understand how professional support can strengthen project delivery.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team committed to accuracy, integrity and better project outcomes. Explore opportunities to develop your professional capabilities and contribute to infrastructure projects where commercial judgement, technical understanding and coordinated delivery matter.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Develop your professional knowledge through learning resources covering measurement, cost planning, procurement, contract administration and project management. Our CPD resources support quantity surveyors, engineers, contractors and other built-environment professionals working across energy and power infrastructure.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING AN ENERGY & POWER PROJECT AND NEED CLARITY ON CONSTRUCTION COSTS? WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning an Energy &amp; Power Project and Need Clarity on Construction Costs? <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Energy and power projects in Kenya involve substantial capital investment, technically complex infrastructure, significant procurement requirements and the challenge of delivering reliable assets within tight budgets and project timelines. Yet, many projects experience budget overruns, construction delays and unexpected expenses because initial cost estimates were not properly assessed, critical infrastructure requirements were overlooked, equipment and installation costs were underestimated, or contractors were selected based solely on the lowest tender.</p>
          <p>At Crest Cost Consultants, we help energy developers, independent power producers, utilities, investors and project owners establish realistic project budgets and maintain control over costs from the earliest planning stages. Whether you are developing a solar power plant, wind farm, hydropower facility, geothermal project, power generation plant, transmission line or electricity distribution infrastructure, we provide the professional cost consultancy and project management support needed to protect your investment.</p>
          <p>Through detailed cost planning, thorough tender evaluations, procurement management and continuous cost monitoring on site, we help identify financial and commercial risks early, assess the cost implications of technical requirements, manage contractor costs and variations, minimise unnecessary expenditure and keep your project aligned with its budget, technical specifications and delivery objectives.</p>
          <p class="ak-key">Protect your investment and deliver energy infrastructure with greater cost certainty and commercial confidence. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your energy and power project.</p>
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
