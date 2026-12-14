<?php
/**
 * Industrial page (/industrial/).
 * Used automatically for the page whose URL slug is "industrial" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings and Residential pages (the page shares their styles: every .crest-contractors
 * rule in style.css covers .crest-industrial too): the home page's hero with this page's own headline, line and nine points, then
 * "Companies We Have Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. The lists in
 * functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo
 * or figure changed there changes here too. Then, word for word from "Industrial.docx" (9 December 2026):
 * "Quantity Survey Firm for Industrial Projects in Kenya Where Capex Has to Be Defended" (#crest-abroad: the photo beside the first three
 * paragraphs, the round button opens the other four), "...Who Understand Why Projects Overrun" (#crest-wrong: the problem as two halves,
 * the four mechanisms on Deep, the closing paragraphs beside a photo), "Quantity Survey Services for Industrial & Technical Projects in
 * Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients Say..." (#crest-say), the free
 * review (#crest-consult: points 07-08, who it is for and how it works behind "Show More"), "Why People With Industrial and Technical
 * Projects in Kenya Can Rely on..." (#in-why: five paragraphs in the Our Story page's reading column), "What Makes Crest Cost Consultants
 * Different?" (#crest-edge: rows 04-06 and the closing behind "Show More"), the eight views with photos (#crest-fit, photos in
 * crest_industrial_fit_images()), the quotes again (#crest-say-again), the comparison (#crest-compare: three options showing, the rest
 * behind the round button), "...Who Know What Your Win Looks Like When the Board Asks" (#crest-win), the founder (#crest-founder: the later
 * paragraphs behind "Show More"), the Every-Line Guarantee (#crest-guarantee) and its two sides (#crest-sides), the FAQ (#crest-faq),
 * "Resources to Help You Deliver Industrial Projects with Greater Control" (#crest-resources: all nine cards, in the Word file's words) and
 * "Planning an Industrial Development & Need Clarity on Construction Costs?" (#crest-ask: the words beside the booking form, as on the
 * home page).
 * The Word file asks for "Stats and CTAs" at seven places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the four mechanisms (group 1, the card), after the first quotes (group 3, the line), after
 * "Why People With Industrial..." (group 2, the card), after the views (group 4, the card) and after the founder (group 5, the line); the
 * two spots left, after the comparison and after the FAQ, get the call to action alone (the Teal Dark band, then the card).
 * Two bracketed notes in the Word file's guarantee ("[Lead QS estimate, month and year]" and "[Lead QS estimate, source and date needed]")
 * are left off the page as editor's notes, not copy.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 9 December 2026 (which names the page https://crestcostconsultants.com/industrial).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Industrial page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Industrial Projects in Kenya | Crest';
$crest_seo_desc  = 'Protect your industrial CAPEX from costly overruns with proven quantity surveyors in Kenya. Get audit-ready cost control. Book a FREE review.';
$crest_seo_keys  = 'quantity surveyors for industrial projects in Kenya, quantity survey firm for industrial projects in Kenya, construction project managers for industrial projects in Kenya, quantity surveyors for industrial builds in kenya, quantity surveyors for industrial project owners in kenya';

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
      "@id": "https://crestcostconsultants.com/industrial#webpage",
      "url": "https://crestcostconsultants.com/industrial",
      "name": "Quantity Surveyors for Industrial Projects in Kenya | Crest",
      "headline": "Reliable Quantity Surveyors for Industrial Projects in Kenya",
      "description": "Protect your industrial CAPEX from costly overruns with proven quantity surveyors in Kenya. Get audit-ready cost control. Book a FREE review.",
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
        "@id": "https://crestcostconsultants.com/industrial#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/industrial#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/industrial#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/industrial#service"
      },
      "keywords": [
        "quantity surveyors for industrial projects in Kenya",
        "quantity survey firm for industrial projects in Kenya",
        "construction project managers for industrial projects in Kenya",
        "quantity surveyors for industrial builds in Kenya",
        "quantity surveyors for industrial project owners in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/industrial#service",
      "name": "Quantity Surveying and Project Management for Industrial Projects in Kenya",
      "serviceType": [
        "Quantity surveying for industrial projects",
        "Construction project management for industrial projects"
      ],
      "description": "Protect your industrial CAPEX from costly overruns with proven quantity surveyors in Kenya. Get audit-ready cost control. Book a FREE review.",
      "url": "https://crestcostconsultants.com/industrial",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/industrial#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/industrial#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-industrial-projects-in-Kenya-walking-a-client-through-their-project.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-industrial-projects-in-Kenya-walking-a-client-through-their-project.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/industrial#breadcrumb",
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
          "name": "Industrial",
          "item": "https://crestcostconsultants.com/industrial"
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
<main id="content" class="crest-page crest-industrial">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Reliable</span></span> <span class="w"><span style="--i:1">Quantity</span></span> <span class="w"><span style="--i:2">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:3">for</span></span> <span class="w"><span style="--i:4" class="ch-key">Industrial</span></span></span> <span class="ln"><span class="w"><span style="--i:5" class="ch-key">Projects</span></span> <span class="w"><span style="--i:6">in</span></span> <span class="w"><span style="--i:7">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Proven quantity surveyors for industrial projects in Kenya, from factories, warehouses, logistics parks, data centres and other industrial plants. We price the civil &amp; builder’s works, mechanical, electrical, plumbing and fire services properly, hold the cost to the capex you approved and keep a trail you can show your board.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Defensible pre-commitment capex per m² or data-centre megawatt</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Civil, builder's, MEP, fire: measured and priced, not lumped</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Budgets phased to match delivery and commissioning dates</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your contractor, firmly on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Contractor and package quotations compared line by line</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Variations, time-extension and escalation claims checked before payment</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Audit-ready project cost trail</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Finance-friendly project reports</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Proven expertise in data centres, oxygen and power plants.</span></li>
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
       2. QUANTITY SURVEY FIRM FOR INDUSTRIAL PROJECTS IN KENYA WHERE CAPEX HAS TO BE DEFENDED
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_industrial_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Industrial Projects in Kenya <span>Where Capex Has to Be Defended</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_industrial_image() ); ?>" alt="An industrial project in Kenya, from the plans to the commissioned plant" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you own or run a factory, warehouse, logistics park, data centre or plant in Kenya, and you’re pricing a build, mid-way through one or approaching commissioning, a quantity survey firm for industrial projects in Kenya is exactly what you need on your side. Here’s why.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion, including two data centres from start to finish, and has priced others on paper. Our work has covered oxygen plants and substations. Most of our team members have handled this kind of work both as consultants to the client and as in-house QSs for the client. They understand the full cost of such projects, and how to plan for both CAPEX (the money to build) and OPEX (the money to run).</p>
          <p>You already know how this feels. The board approved the capital expenditure (capex). The money is committed, and the commissioning date is tied to a commercial promise: a customer contract, a production start, a lease. The mechanical, electrical, plumbing and fire protection (MEPF) package arrived as a lump sum you couldn’t break down. Then a design change comes through. The contractor claims an extension of time. An escalation claim follows on steel, cable or equipment. The date slips, the number moves, and someone above you wants to know why.</p>
          <div class="wh-more" id="ab-more">
            <p>Or the problem starts earlier. The services were priced without measured quantities, something was left out, and the gap only shows once the equipment is on order.</p>
            <p>Nobody tells you how often that moment comes round. Each package, each claim and each change means explaining a figure to people above you that you can’t fully check, while the commissioning date gets closer.</p>
            <p>You are not alone in that, and it isn’t because you lack the technical grasp. Engineering, procurement, the construction programme and cost are handled by different people, and nobody holds the whole commercial picture. Our Lead QS knows how a services package gets priced up, how an escalation claim is built and how an extension of time is argued. That is also why he knows when a claim doesn’t hold, and he’ll tell you before it reaches your board.</p>
            <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built for exactly this moment. It exists for the owner who needs the cost of a technically demanding project to stand up to a board, a parent company and an audit, from the first budget to the final account, with someone who speaks both engineering and finance.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR INDUSTRIAL PROJECTS IN KENYA WHO UNDERSTAND WHY PROJECTS OVERRUN
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_industrial_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Industrial Projects in Kenya <span>Who Understand Why Projects Overrun</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have engaged construction project managers for industrial projects in Kenya on a project like this before. Perhaps you received a professional-looking bill of quantities (BOQ, the itemised list of work and materials), a budget that looked sound or an estimate that did not match what the plant eventually cost. Or the mechanical, electrical, plumbing and fire protection (MEPF) package came as a single lump sum that nobody could break down, or the cost report was written in a form your finance team couldn’t use.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a costing process that treats an industrial project like any other building.</p>
        <p>A budget built on rates from the year the project was conceived, for equipment and materials bought two years later, can leave you planning against prices that no longer exist. A template can overlook your capacity, your phasing, your site and the specification of the equipment you actually need. And when changes are recorded on scattered paperwork instead of tracked against the approved budget, nobody can explain to the board where the money went or why the date moved.</p>
        <p>The consequences go beyond cost. Poor coordination between engineering, procurement and the construction programme, inadequate oversight and cost-cutting that ignores technical requirements can lead to defects, delays, disputes and a commissioning date that no longer supports your commercial commitment.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors, Commercial Buildings and Residential pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, we understand that your project is not a template, a lump sum or a line on a spreadsheet.</span> That is why we have built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Cost Check:</strong> We scrutinise rates for materials, equipment and services, compare package and contractor quotations line by line and challenge any price that doesn’t reflect current market conditions.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Plant-Specific Cost Blueprint:</strong> We start from your actual design, specification, capacity, phasing and site, with Civil &amp; Builder’s works and MEPF measured and priced, instead of generic assumptions.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Budget-to-Final-Account Trail:</strong> We track variations, quantities and payments against the approved budget and report in finance terms: budget, committed, forecast and variance. Every change has a record.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Site-and-Services Reality Check:</strong> We bring contractor-side and site experience to the numbers, and we make sure no saving compromises the required function, quality or structural design.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_industrial_close_image() ); ?>" alt="Construction project managers in Kenya reviewing industrial building plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Our approach is built on what Crest stands for: honest advice, accurate numbers, protection from unnecessary spend and a clear financial picture for the owner.</p>
          <p>Our Lead QS has worked on projects worth more than KES 10.34 billion, including data centres from start to finish and substation work, so we understand the importance of connecting the numbers to what happens on site.</p>
          <p class="wr-last"><strong>The difference is simple:</strong> we don’t only calculate what your project might cost. We test the assumptions, track every change and challenge the costs that deserve questioning.</p>
          <p>So you can make decisions with greater clarity, explain where the money went and deliver a facility that does what the capital was approved to achieve.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four mechanisms, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR INDUSTRIAL & TECHNICAL PROJECTS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Industrial &amp; Technical Projects in Kenya</span></h2>
        <p class="pm-sub">Every stage of an industrial build is a capital decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS services</a> help you make each one with a number you can defend.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Industrial Project Feasibility Study Services</h4>
            <p>We assess whether your proposed industrial facility, plant expansion or upgrade is financially viable. We prepare preliminary construction budgets, cost plans and cash-flow forecasts, considering site conditions, infrastructure, utilities, equipment and other project requirements. You understand the likely investment, funding needs and key risks before committing capital.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Industrial Project Scope and Requirements Planning</h4>
            <p>We turn your production, processing, storage or distribution needs into a clear project scope covering building specifications, equipment layouts, floor loading, utilities and supporting infrastructure. We define the boundaries between building works, services, specialist installations and owner-supplied equipment, so responsibilities and deliverables are clear before procurement and construction.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Industrial Construction Planning and Budgeting Services</h4>
            <p>We prepare detailed Bills of Quantities and cost plans for civil, structural, flooring, building services, fire protection, external works and specialist requirements. We assess plant, machinery and imported equipment separately, including delivery and installation costs, and review quotations for omissions, incorrect quantities and unrealistic rates. You get an independently assessed capital budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Industrial Project Risk Assessment and Management</h4>
            <p>We identify risks that could affect industrial project cost, quality or completion, including ground conditions, utility capacity, approvals, imported equipment, exchange rates, long-lead items and construction logistics. We assess their financial and programme impact and recommend mitigation measures and suitable contingencies, helping you address exposures before they become costly problems.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Industrial Contractor Selection and Tender Management</h4>
            <p>We manage competitive tenders and compare contractor and supplier bids against the project scope, specifications and requirements. We assess industrial experience, capacity, construction methods, programme, subcontractors and pricing, identifying exclusions, unrealistic rates and contractual risks. We support negotiations so you appoint teams based on capability, value and delivery commitments, not price alone.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Industrial Construction Project Management</h4>
            <p>We coordinate consultants, contractors, subcontractors, suppliers and specialist installers to deliver your industrial facility. We oversee the programme, follow up approvals and technical decisions, manage project interfaces and monitor cost, quality and time. For work in operating facilities, we also coordinate access, production schedules and shutdowns, helping you deliver while minimising disruption.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Industrial Construction Monitoring and Progress Reporting</h4>
            <p>We inspect critical works, including civil and structural elements, industrial floors, building services, installations and equipment foundations, against approved drawings and specifications. We track progress, workmanship, delays and corrective actions, then provide written reports with dated photographs. You get an independent view of site progress and outstanding issues.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Industrial Project Cost Control and Budget Management</h4>
            <p>We track project expenditure, contractual commitments and supplier costs against the approved budget, and forecast the final cost. We assess payment applications against measured work and contract terms, and evaluate variations, design changes and procurement adjustments before approval. You maintain visibility over capital expenditure and make decisions using reliable cost information.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Industrial Project Scheduling and Resource Management</h4>
            <p>We develop and monitor the programme for construction, equipment procurement, specialist installations and commissioning. We account for long-lead machinery, imported equipment, utility connections, specialist contractors, inspections and testing. We track milestones, identify delays and coordinate shutdowns or access restrictions where needed, helping keep the facility on course for operational use.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Industrial Project Risk, Issue and Change Management</h4>
            <p>We assess proposed changes to layouts, equipment and technical designs for their effect on cost, procurement, contracts and completion dates. We document issues and variations before approval, helping prevent unauthorised work and unexpected claims. We can also investigate delays and overruns by reviewing contracts, project records and expenditure, then recommend corrective action.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Industrial Project Stakeholder Management and Communication</h4>
            <p>We coordinate communication between owners, operations teams, consultants, contractors, equipment manufacturers, suppliers and utility providers. We establish reporting routines, organise meetings, follow up technical queries and approvals, and document decisions and responsibilities. This keeps stakeholders aligned and helps prevent conflicting instructions and delays.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Industrial Project Completion, Testing and Handover Services</h4>
            <p>We coordinate snagging, outstanding works, inspections, testing and commissioning with contractors and technical specialists. We track defects and incomplete installations and follow up handover records, including relevant equipment testing, commissioning and performance documents. You get a clear record of outstanding items and a more structured transition from construction to operations.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Completion, Testing and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Industrial Project Completion and Contract Closure</h4>
            <p>We review completion requirements, verify outstanding works, assess contractor claims and variations, and support final account settlement. We check contractual provisions for completion certification, retention, warranties, payments and defects obligations, and track required closeout records. You finish with a clear account of contractual performance and remaining commitments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Industrial Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile the final account, checking the contract sum, approved variations, additional works, payments and outstanding amounts. Our final cost report compares the approved capital budget with actual expenditure and explains significant differences, with breakdowns by building, infrastructure and installation where relevant. You have a reliable record for management, audit and future planning.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Industrial Project Post-Project Review and Lessons Learned</h4>
            <p>We compare the original budget, procurement strategy and programme with final expenditure and delivery, explaining variations, delays and other challenges. We document lessons and establish useful benchmarks, such as cost per square metre, infrastructure costs and, where data allows, cost against installed capacity. Use the findings to improve future budgeting and project delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Industrial Project Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, specifications, equipment schedules, certificates, inspection and test records, commissioning documents, manuals, warranties, supplier details, contracts and payment records into a structured handover file. You retain accessible records to support operations, maintenance, compliance, asset management, upgrades and future expansion.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Industrial Project Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEYING SERVICES
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title, then one quote at a time on a Deep panel, who
       said it under each.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Our Clients Say <span>About Our Quantity Surveying Services</span></h2>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Construction Phase Control, then the call to action in the quieter line
       treatment, after the first quotes, as on the Contractors page. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       6. QUANTITY SURVEYORS FOR INDUSTRIAL PROJECTS IN KENYA SERVING OWNERS ACROSS KENYA
       The Contractors page's design (#crest-consult): the title and the line under it; the offer on Deep beside who you'll be speaking to;
       what the call leaves you with as eight numbered points on a White panel; why before the contractor, and who the call is for; then how
       it works, read down one column, beside the call panel. Points 07-08 and everything after them are folded away until the Lime
       "Show More" button opens them (script.js); without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors for Industrial Projects in Kenya <span>Serving Owners Across Kenya</span></h2>
        <p class="cs-sub">Crest Cost Consultants is based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your factory, warehouse, cold store or logistics park stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a plot, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Our lead QS is involved in every review. We are a lean team, so each call gets personalized attention, and we use technology to multiply the accuracy of the numbers. You are never handed to a junior.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row; 07-08 behind the "Show More" button -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range</p><p>per square metre, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and income starts.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your project.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
        </ol>
        <div class="wh-more" id="dc-more-points">
          <ol class="dc-list" start="7">
            <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding and start-up date.</p></li>
            <li><p class="dc-name">A 12-point industrial cost-control checklist</p><p>to take to every meeting.</p></li>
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
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a plant manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video, so we walk the site together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, plant manager or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY PEOPLE WITH INDUSTRIAL AND TECHNICAL PROJECTS IN KENYA CAN RELY ON OUR QUANTITY SURVEYING SERVICES
       The Our Story page's reading column (.os-sec, on White): the title centred under the small label, the five paragraphs in a readable
       column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="in-why" aria-labelledby="in-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="in-why-title">Why People With Industrial and Technical Projects in Kenya <span>Can Rely on Our Quantity Surveying Services</span></h2>
      <div class="os-copy">
        <p>We understand that an engineer can see the design and miss what a specification change does to the budget. A project manager can see the programme and miss what the changes cost. The contractor knows how to build, but is not the right person to independently check what the owner is paying.</p>
        <p>You are the one who has to explain the whole picture, and nobody else is holding it.</p>
        <p>Crest Cost Consultants brings these views together. Our experience covers consulting QS work, in-house industrial developers QS work, contractor-side work, quantity surveying, site management and live delivery, including data centres and substations. From feasibility through cost planning, procurement, construction oversight and final accounts, we understand how each decision affects the budget and the outcome.</p>
        <p>That matters because an industrial project is a chain. The design basis sets the equipment specification. The specification sets the package. The package sets the capital expenditure (capex). The capex sets the approval and the financing. The programme sets the commissioning date. The commissioning date sets when the facility starts to earn. Every change lands on the final account. And every link ends in your capital.</p>
        <p>That is why we don’t treat your project as a document to be completed. We treat it as capital being converted into a productive asset, and we keep that conversion under scrutiny. The result is one joined-up service, from feasibility to the final account.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after
       "Why People With Industrial and Technical Projects...". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. WHAT MAKES CREST COST CONSULTANTS DIFFERENT?
       The Contractors page's design (#crest-edge): a Deep band, the title centred and its line, the six points as numbered rows (04-06 and
       the closing paragraphs opening with the Lime "Show More" button).
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Makes Crest Cost Consultants <span>Different?</span></h2>
        <p class="eg-sub">Simply put, we don’t wait for the expensive problem to become obvious.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Before-Design-Freeze Advantage</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, the biggest cost decisions have been made: capacity, specification, packaging, phasing. We get involved at feasibility, budgeting, design and procurement, while there is still room to challenge scope, compare options and test rates. In our Lead QS’s experience, the average saving is about 7% when we are involved from the start. You change the facility while changing it is still cheap.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Spec-to-Site Reality</h3>
            <div class="eg-body">
              <p>A number can look sound on paper and make no sense once you see what is happening on site. We combine cost expertise with practical construction experience, so you are not getting a consultant who only calculates. You are getting someone who tests whether the figure holds against the equipment, the installation and the programme.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>A variation is a change to the agreed work, and it comes with a price. Left unchallenged, variations can turn an approved budget into a figure nobody recognises. We treat each one as a commercial question. Why has it arisen? Was it in the original scope or the specification? Is it necessary? Are the quantities and equipment right? Is the rate reasonable? Is the owner actually responsible? If an extension of time or an escalation claim comes with it, does the contract support it? Can the amount come down? You stop treating every new cost as inevitable.</p>
            </div>
          </li>
      </ol>
      <!-- rows 04-06 and the closing paragraphs: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="4">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Line Accuracy Standard</h3>
            <div class="eg-body">
              <p>Industrial overruns often begin with a small omission nobody caught, such as a services item left out of a package. We measure both Civil &amp; Builder’s works and the services with the mechanical, electrical, plumbing and fire protection (MEPF) properly instead of leaving them as a lump sum. We review, calculate, question and check before anything reaches you. Your decisions rest on numbers that were taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Owner-Side Commercial Shield</h3>
            <div class="eg-body">
              <p>It is easy to end up relying on the contractor or the equipment supplier to say what should be paid, what has changed and why. We independently assess quantities, rates, payment certificates, claims and variations. You have another professional’s view before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The One-Ledger Control Chain</h3>
            <div class="eg-body">
              <p>Engineering, procurement, the programme and cost are handled by different people, and nobody holds the full commercial picture. We connect feasibility, cost planning, the bill of quantities (BOQ), procurement, project management, cost control, contract administration, claims and final accounts. We report in finance terms: budget, committed, forecast and variance. You don’t have to ask five people what one decision means for the whole project, and your board gets one set of numbers.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">Furthermore, we would rather tell you an uncomfortable number today than let you find an expensive one six months from now. If your budget can’t buy the facility you have specified, you hear it in the first meeting. We scrutinise rates, question unnecessary variations, verify quantities, check the budget against actual spend and assess claims against the contract.</p>
      <p class="eg-closing">Independent quantity surveying is about making the financial reality of a technical project visible, not about making the process look smooth. We question the numbers, control the cost and protect the capital that makes the facility possible.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR CONSTRUCTION PROJECT MANAGERS IN KENYA WHO UNDERSTAND YOUR FACILITY AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): eight views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_industrial_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_industrial_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Construction Project Managers in Kenya <span>Who Understand Your Facility and Protect Your Capital?</span></h2>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the industrial and technical <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors &amp; projects</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Manufacturers and Processors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['manufacturers'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Building or expanding a plant, whether an automotive assembly plant or gigafactory, a food and beverage processing plant or a pharmaceutical and fine chemical plant, means committing capital before the first machine is installed, with a production start that your customers are already counting on. The cost sits in the equipment, the services and the phasing, and it moves as the design settles. We build your capex range from capacity and specification, measure the civil &amp; builder’s works and the services properly and track every change against the approved budget, so you can explain any movement to your board before it is asked.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Warehouse and Logistics Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['logistics'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>An automated high-bay fulfilment centre, a cold storage and freezing depot, a cross-docking and courier hub or an intermodal freight and container terminal has to earn its keep from the first customer, which makes cost per square metre, funding by phase and the date revenue starts matter as much as the build. We test cost and funding against the yield the facility has to support, compare contractor and package quotations line by line and control variations as construction progresses, so the return you planned for is not eaten by the build.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Data Centre, Telecommunications and Broadcast Owners and Investors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['datacentre'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Data centres, telecommunication facilities and broadcast facilities are priced by capacity and specification, and most of the money sits in mechanical, electrical, plumbing and fire services, with less of the budget in the civil &amp; builder’s works. For data centres we work from cost per megawatt, with both the civil &amp; builder’s works and the services measured as quantities and not carried as a lump sum, and we phase the budget with the capacity you bring online. Financiers and boards will test your numbers hard, so we help you hold figures you can defend, with a cost trail behind every one.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Power Plant and Technical Facilities</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['power'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Power plants and substations (including renewable-energy and green hydrogen substations), oil refineries, oxygen plants and water and wastewater treatment plants are driven by specification, and the supplier and contractor often know more about the equipment than you do. We price the packages from the specification, compare quotations line by line and assess claims against the contract, keeping the cost position clear while engineering, procurement and construction move together.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">SEZ Operators and Tenants</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['sez'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>In a special economic zone, you are paying for speed and predictability. A late or inflated fit-out can cancel the advantage you came for. We help you fix a realistic budget and programme early, hold variations to what is necessary and keep the commercial position visible, so you can commit to a start date with confidence.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Already Mid-Build</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Sometimes the project is already moving when you realise nobody is checking the money. A package arrived as a lump sum, a variation is waiting for approval, or a claim has landed. We review what is already on your desk, tell you what can reasonably be challenged and set up a cost trail from here to the final account. The saving is smaller than at the start, and the earlier we join, the more of it we can keep.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Contractors and Specialists on Technical Projects</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Delivering a technical package takes more than good engineering. The quantities, the claims and the final account must also stand up to scrutiny. We bring commercial expertise, shaped by site experience, to help you manage them. On any one project we act for the owner or for the contractor, never both.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Clients We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with owners who value accuracy over guesswork, honest advice over convenient assurances and whole-life value over the lowest first fee. They follow the agreed contract, give decisions and information on time and deal with problems before they become expensive. Whether you are building your first plant or managing a portfolio of facilities, you want one accountable party who speaks both engineering and finance, with a relationship built on plain words, accountability and financial integrity. That is the standard Crest Cost Consultants is built around.</p>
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
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       11. CHOOSING QUANTITY SURVEYORS FOR AN INDUSTRIAL OR TECHNICAL PROJECT IN KENYA? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button): three options show until the button opens
       the other three (script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Quantity Surveyors for an Industrial or Technical Project in Kenya? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">From what we’ve seen, the question is not whether you can deliver a technical project without an independent quantity surveyor. It is what you are exposing yourself to when you do.</p>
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
              <th scope="row">Rely on the contractor’s or supplier’s package price</th>
              <td data-label="What you gain">One party, one number, a fast route to a start date</td>
              <td data-label="What remains exposed">The party pricing and delivering the package is not your independent check, and a lump sum hides what is in it and what was left out</td>
            </tr>
            <tr>
              <th scope="row">Rely on the engineer’s or project manager’s estimate</th>
              <td data-label="What you gain">Technical knowledge of the design and the programme</td>
              <td data-label="What remains exposed">Their focus is the design and the programme. Quantities, rates, variations and claims need a separate commercial check</td>
            </tr>
            <tr>
              <th scope="row">Use your in-house projects and finance team</th>
              <td data-label="What you gain">Knowledge of your business and its approval process</td>
              <td data-label="What remains exposed">Limited time, and few people on staff who measure mechanical, electrical, plumbing and fire services or read a claim against the contract</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Professional help once the project is already in difficulty</td>
              <td data-label="What remains exposed">Capacity, specification and packaging decisions may already be frozen, so a lot of the money can’t be recovered</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS available</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">A low price doesn’t guarantee accuracy, independence, technical understanding or thoroughness on a services-heavy project</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A capex range you can defend, civil &amp; builder’ works and services measured as quantities, packages compared line by line, variations and claims assessed before you pay, and one cost trail to the final account. You also get OPEX calculations and the ROI.</td>
              <td data-label="What remains exposed">A fee, and a willingness to involve us before the design is frozen and to follow the agreed contract</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision on a technical project is not always the biggest package. <span>Sometimes it is approving a number that nobody on your side has measured.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison.
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE WHEN THE BOARD ASKS
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_industrial_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors in Kenya Who Know What Your Win Looks Like <span>When the Board Asks</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>The difference we aim for is the relief of finally understanding where a technical project stands financially.</p>
          <p>You no longer wonder whether the project is running you, or whether you are still in control.</p>
          <p>You know what the board approved, what is committed, what is forecast and what has changed, and why. You can see what each package contains, what the contractor and suppliers have actually delivered and which claims deserve a challenge.</p>
          <p>Even while you are running operations, answering to a parent company or managing several sites, someone independent is watching the commercial side of the project.</p>
          <p>And when the facility is commissioned, you look back knowing the capital did what it was approved to do. Every change is on record, the figures held up to your board and your auditors, and you spent the build prepared for questions, not dreading them.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_industrial_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting a completed facility" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT EACH FACILITY MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment C17).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Each Facility Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead"><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard about quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. Construction pulled him in, and quantity surveying let him be part of every stage of a building without having to design or engineer it.</p>
          <p>Our work has since spanned contractor-side quantity surveying, running live sites and <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">projects worth more than KES 10.34 billion</a>. That includes data centres delivered from start to finish, and others priced on paper. Our core strength lies in his master-level command of Civil and Builder’s works, combined with an equally formidable expertise in Mechanical, Electrical, Plumbing, and Fire (MEPF) services. This rare dual mastery makes us exceptionally skilled at managing complex industrial developments, especially critical technical assets like data centres, oxygen plants, power plants, and substations, where MEPF infrastructure accounts for the vast majority of project costs and technical risk.</p>
          <div class="wh-more" id="fd-more">
          <p>One project shaped our founder. A fuel station build had stalled. He asked to be sent, and he was the only person from his team on the ground. A job meant to take two months took five, and it was uncomfortable. He came out understanding a technical facility from the first drawing to the last connection.</p>
          <p>Working in traditional firms, he also saw what needed to change: outdated tools, templated estimates, layers of bureaucracy and clients handled like files. At Crest Cost Consultants, a client speaks to the person doing the work. We treat every facility as unique, put accuracy and financial integrity first and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through work on school facilities and community infrastructure.</p>
          <p class="fd-close">Because behind every plant, warehouse or data centre is capital someone has to answer for, a commercial promise and a team depending on a start date. We are not just helping people put up facilities. We are helping them turn an approved budget into something that works, on time, and that they can account for.</p>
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
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR WORK ON INDUSTRIAL AND TECHNICAL PROJECTS
       The Contractors page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the question in bold, then the two
       paragraphs; "What the Guarantee Means" on a Deep panel with the nine ways in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind Their Work <span>on Industrial and Technical Projects</span></h2>
        <p class="gt-lead">What if you could start building knowing that someone is looking for every avoidable cost before it reaches your board?</p>
        <p>That is the thinking behind our Every-Line Guarantee.</p>
        <p>It comes from our Lead QS’s experience on 50+ clients and projects worth more than KES 10.34 billion, including data centres and plant work, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the nine ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start of your project, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on project cost.</p>
          <p>It isn’t a number pulled from thin air. It comes from the ways we find and remove avoidable cost on a technical project:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates for materials, equipment and services against current market prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors, specialists and suppliers where there is room to</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing package and contractor quotations line by line, not accepting the first price or an unbroken lump sum</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring mechanical, electrical, plumbing and fire services properly and correcting wrong quantities before they become commitments</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting scope that doesn’t justify its cost, before it is built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding other ways to get the same function, capacity and reliability, without touching the structural design</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing claims, including extension-of-time and escalation claims, for what is genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with the approved budget, and forecasting against it, as construction progresses</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is appointed and equipment is ordered, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that point can already be 20–25% into avoidable extra spend.</p>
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
            <p>There are things you should never have to negotiate with your quantity surveyor.</p>
            <ul class="gs-ifs">
              <li>You will know where your capital is going, as the project develops and not only at the start.</li>
              <li>We will report in finance terms: budget, committed, forecast and variance, so you can take one set of numbers to your board.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>If the cost changes because of a variation, a specification change, additional work or something unforeseen, you will know why and see what it does to the total.</li>
                <li>You will get clear updates on what is happening on site and where the project stands financially.</li>
                <li>We will tell you the truth from the first meeting, even when it is inconvenient. If your budget can’t buy the facility you have specified, we say so. If a package price doesn’t make sense, we challenge it. If a saving would compromise capacity, reliability or the structural design, we won’t recommend it.</li>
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
            <p class="gs-point">We will do our part to help keep your project dispute-free, but a technical project involves more than our actions alone.</p>
            <p>A dispute-free project also depends on you honouring your side of the contract: paying when payment is properly due, giving the design information and decisions on time, fixing the specification before it is procured, approving work within the agreed period and following the agreed procedures and our professional advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we commit to managing the cost and contract side actively. We identify problems early, record decisions, assess claims objectively, price every variation and keep the financial position visible. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>Technical projects are complex. Designs change. Site conditions emerge. Equipment prices and lead times move. Contractors make claims. Owners change their minds. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a project won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and amicable settlement before it grows. Our work is also backed by professional indemnity insurance, which is an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Every-Line Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start with us early, and we will work to save you about 7%. Stay with us through the build, and every line of the cost will have an owner. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect the Capital.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR INDUSTRIAL PROJECTS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the fourteen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About Our <span>Quantity Survey Services for Industrial Projects in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do on an Industrial or Technical Project, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor (QS) looks after the commercial side of your project. We build capex ranges, prepare and review bills of quantities (BOQs), compare contractor, specialist and equipment quotations, track spend against the approved budget, assess variations and review payment certificates and claims.</p>
            <p>Our job is to tell you what the project should cost, question what you are charged and give you one set of numbers you can defend to your board.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Warehouse, Factory or Data Centre in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>It depends on capacity, specification, site conditions, phasing and the equipment you need. A generic rate can give a first indication, but it won’t reflect your facility. Capital expenditure (capex) is the money you commit to build or expand, and it moves as the design settles.</p>
            <p>We work from cost per square metre for warehouses and plants, and from cost per megawatt for data centres. We assess your requirements and give you a range, with the assumptions written down and what would move it, before you commit capital.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for an Industrial Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Ideally, you should engage a Quantity Surveyor (QS) at the very inception stage of your project, the moment the brief is formed. Before any designs are frozen or packages go to market, the QS should sit at the round-table discussion alongside the Client, Architect, Project Manager, and Engineers to establish a solid financial foundation from day one. Based on your operational brief, the QS prepares an early budgetary estimate, projects operational expenditure (OPEX) budgets, and models the project's expected Return on Investment (ROI). These vital financial parameters establish clear guardrails that actively guide the design team as they transition from High-Level Design (HLD) concepts to detailed Low-Level Design (LLD) specifications, ensuring your project is designed to budget and engineered for profitability rather than requiring costly redesigns down the line</p>
            <p>That is when we can test whether the project makes financial sense, challenge scope and specification while changing them is still cheap and set a capex range your board can approve. You can still bring us in mid-build to check the packages, variations and claims already on your desk, but some of the savings will already be gone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by My Contractor or Supplier?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We check quantities, test rates against current market prices, compare package and contractor quotations line by line, assess payment certificates and question costs that don’t appear justified.</p>
            <p>We also assess every variation against the contract and the work involved, and we look at extension-of-time and escalation claims for what the contract actually supports. You pay on measured work and the agreed terms, not on anyone’s word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BOQ), and Why Do You Question a Lump-Sum Package Price?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A bill of quantities is a structured list of the measured work and materials in a project, which contractors price so every quotation is for the same job.</p>
            <p>A lump sum shows one number and hides what is inside it. It becomes hard to see what was left out, to compare quotations fairly or to judge whether a later charge is justified. A priced BOQ gives you a cost baseline to measure variations and payments against.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Price the Mechanical, Electrical, Plumbing and Fire Services?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. Mechanical, electrical, plumbing and fire protection (MEPF) often carry a large share of the cost of data centres, oxygen plants, power plants and substations. Our Lead QS’s work has focused on industrial and technical facilities of this kind.</p>
            <p>We measure the services from the specification, check for omissions and short quantities and compare supplier and contractor prices line by line, so you aren’t carrying an unbroken package price.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Work Alongside My Engineers and Project Manager?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We don’t replace them. Engineers look after the design, the project manager looks after the programme and we look after the commercial side. We bring the three together so a design or programme change shows up as a cost, and a cost question gets a technical answer.</p>
            <p>Structural systems and safety design stay with your engineers. We don’t certify them.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">Can You Help Me Reduce Costs Without Compromising Capacity or Reliability?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Yes. We look for savings by questioning rates, correcting quantity errors, comparing competitive quotations, pricing every variation before it is built and identifying scope that doesn’t justify its cost.</p>
            <p>Where it fits, we suggest value engineering, which means another way to get the same function at a lower cost. Required capacity, reliability and structural design are never traded away. A saving that removes anything the design requires doesn’t go ahead.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Can You Report in a Form My Board or Parent Company Can Use?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Yes. We report in finance terms: budget, committed, forecast and variance, with a record behind every change. The aim is one set of numbers that holds up to your board, your parent company and your auditors, from the first budget to the final account.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">What Is the Every-Line Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>It is our commitment to early cost control, honest numbers and accountability.</p>
            <p>When you bring us in from the start and the agreed conditions are met, we work towards an average saving of about 7% on project cost, through rate checks, competitive procurement, quantity checks, value engineering and variation control. The saving depends on your project and on what there is to challenge, so we don’t promise a figure.</p>
            <p>What we do promise is that you will know where your capital is going, understand why any cost changes and have unjustified charges questioned, not passed through.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Ask for their registration with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and check it with the Board. Ask for experience on projects like yours, how they verify quantities and rates, how they report costs and how they handle variations and claims. For a technical project, also ask who has measured mechanical and electrical packages before, and whether they can give you a reference from your own sector.</p>
            <p>An unregistered QS can’t stand in court as the QS on your project if things go wrong. Our Lead QS, Stephen Mwangi, is registered with BORAQS, and our firm’s registration is under way. We believe trust should come from standards you can check, not from promises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">How Much Does a Quantity Surveyor Cost in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Fees follow the scale set under CAP 525 of the Architects and Quantity Surveyors Act, or a fixed fee agreed in advance and paid in milestones as the work is done. The right figure depends on the size and complexity of your project, so we confirm it after the first conversation, before you commit to anything.</p>
            <p>For a large capital project, the fee is a small share of the cost of an unchecked mistake. If your project is below what we can take on, we say so and point you to a professional who can help.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">How much does it cost to build an industrial building in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>The cost of constructing an industrial building depends on its intended use, production requirements, structural design, machinery installations, finishes, building services, site conditions and location. A manufacturing plant, processing facility, industrial warehouse and logistics complex can have significantly different cost profiles. Published construction rates may offer general guidance, but they change with market conditions, material prices, labour costs and project specifications.</p>
            <p>We believe the underlying cost principles remain the same, regardless of how the market changes: understanding the intended industrial processes, accurately measuring quantities, assessing structural and engineering requirements, evaluating mechanical and electrical installations and accounting for site-specific infrastructure.</p>
            <p>For industrial developers, the important consideration is not simply the headline construction cost per square metre, but the actual cost of delivering a facility that supports its intended operations. This includes production areas, loading bays, storage facilities, specialised flooring, power infrastructure, ventilation, fire protection and supporting services.</p>
            <p>We apply these principles to your actual designs and operational requirements to establish realistic construction costs, identify potential cost exposures and support informed investment decisions rather than relying on generic industry averages.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>Start with our free project viability call for projects within Nairobi.</p>
            <p>We take time to understand what you want to build, where, your budget, how you are funding it, your commissioning date and the outcome your board expects. Then we talk through likely costs, the professionals you will need and the next steps.</p>
            <p>You don’t need to have everything figured out. Bring a design brief, drawings, a rough budget, a package quotation or a claim if you have one. If you are still at the feasibility stage, we can start there. We can meet at our office or by video, and for projects outside Nairobi we explain any travel costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. The five "Results at a Glance"
       groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES TO HELP YOU DELIVER INDUSTRIAL PROJECTS WITH GREATER CONTROL
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review, Commercial Buildings and Residential pages.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources to Help You Deliver Industrial Projects <span>with Greater Control</span></h2>
        <p class="rs-sub">Industrial projects leave little room for guesswork. Complex engineering requirements, specialised equipment, multiple contractors and tight delivery schedules can put considerable pressure on project costs and performance. Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources</a> provide practical knowledge, industry insights and tools to help you make informed decisions, manage project challenges and protect the commercial value of the work you undertake.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Keep up with developments affecting industrial construction in Kenya, including material prices, engineering requirements, procurement trends and industry regulations. We explain how these changes can affect project costs, tender pricing, specialist installations and delivery commitments.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating industrial projects, preparing tenders, managing specialist subcontractors, planning procurement and administering construction contracts. Our guides help you understand the commercial and operational considerations involved in delivering complex facilities, from initial pricing to final account.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work through indicative project costs, material quantities, labour requirements and other construction estimates. Whether you are pricing an industrial facility, planning a specialist installation or assessing resource requirements, our calculators provide useful starting figures to support your project planning.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find explanations of quantity surveying, construction measurement, procurement and contract administration concepts. Understand Bills of Quantities, valuations, variations, provisional sums, dayworks, claims and final accounts, helping you manage the commercial details that can affect project profitability.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Monitor movements in the cost of construction materials, labour and plant in Kenya. Use dated cost information to assess supplier quotations, review tender rates and understand the potential financial impact of changing input prices on your industrial projects.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting a major tender, committing to specialist procurement or accepting a contract price, make sure the figures have been properly examined. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify pricing gaps, incorrect assumptions, overlooked work packages and potential cost exposures.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Get answers to common questions about quantity surveying and commercial management for industrial projects. Find out about tender reviews, specialist package valuations, interim payments, variation claims, cost control and final accounts, and understand how professional support can strengthen your project delivery.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team committed to accuracy, integrity and better project delivery. Explore opportunities to develop your expertise and contribute to construction and industrial projects where careful measurement, commercial judgement and coordinated delivery matter.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Strengthen your professional knowledge through learning resources covering measurement, cost planning, procurement, contract administration and project management. Our CPD resources support professionals working in quantity surveying, engineering, construction and other areas of the built environment.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING AN INDUSTRIAL DEVELOPMENT & NEED CLARITY ON CONSTRUCTION COSTS? OUR TEAM IS HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning an Industrial Development &amp; Need Clarity on Construction Costs? <span>Our Team Is Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Industrial construction projects in Kenya involve significant financial commitments, technical requirements and complex construction demands. Yet, many projects experience budget overruns, costly delays and avoidable complications because initial cost estimates were not properly tested, bills of quantities overlooked critical requirements or contractors were selected based solely on the lowest tender.</p>
          <p>At Crest Cost Consultants, we help industrial property owners, manufacturers and developers establish realistic project budgets and maintain control over construction costs from the very beginning. Whether you are building a factory, warehouse, manufacturing plant, distribution centre or industrial park, we provide the professional cost consultancy and project management support needed to protect your investment.</p>
          <p>Through detailed cost planning, thorough tender evaluations, procurement oversight and continuous cost monitoring on site, we help you identify financial risks early, minimise unnecessary expenditure and keep your project aligned with its budget and objectives.</p>
          <p class="ak-key">Protect your capital investment and build with greater financial control. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your industrial development.</p>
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
