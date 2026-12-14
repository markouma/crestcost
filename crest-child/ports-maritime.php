<?php
/**
 * Ports & Maritime page (/ports-maritime/).
 * Used automatically for the page whose URL slug is "ports-maritime" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare, Hospitality, Education,
 * Energy, Infrastructure, Fit-outs and Religious Institutions pages (the page shares their styles: every .crest-contractors rule in
 * style.css covers .crest-ports-maritime too): the home page's hero with this page's own headline, line and nine points, then "Companies
 * We Have Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. The lists in
 * functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a
 * logo or figure changed there changes here too. Then, word for word from "Ports & Maritime.docx" (11 December 2026), laid out as the
 * Religious Institutions page:
 * "Quantity Survey Firm for Maritime Projects in Kenya Where a Late Berth Costs Money" (#crest-abroad: the photo beside the first
 * three paragraphs, the round button opens the other six), "Interface-Aware Construction Project Managers for Ports in Kenya Under
 * Board and Lender Scrutiny" (#crest-wrong: the problem as two halves, the four mechanisms on Deep, the closing paragraphs beside a
 * photo), "Quantity Surveying Services for Ports and Maritime Projects in Kenya" (#crest-pm: the sixteen services by stage, each
 * linking to its own page), "See What Our Clients Say..." (#crest-say: the five quotes), the free review (#crest-consult: all eight
 * points showing; why before the contractor, who it is for and how it works behind "Show More"), "Why Port and Maritime Owners Can
 * Rely on Crest Cost Consultants" (#po-why: its line and five paragraphs in the Our Story page's reading column), "What Else Makes
 * Crest Cost Consultants Different?" (#crest-edge: its two lines, then the seven headed points as numbered rows, all showing), the
 * eight views with photos (#crest-fit, photos in crest_ports_maritime_fit_images()), the quotes again (#crest-say-again), the
 * comparison (#crest-compare: three options showing, the other two behind the round button, as the Word file's comments ask), "...Stay
 * Financially Accountable" (#crest-win: the five paragraphs beside a photo), the founder (#crest-founder: the later paragraphs behind
 * "Show More", the "Learn More About Us" button), the Cost Certainty & Commercial Assurance Commitment (#crest-guarantee: the eight
 * measures on the Deep panel) and its two commitments (#crest-sides: financial transparency and commercial control, "What If the
 * Project Still Changes?", "What You Are Really Getting"), the FAQ (#crest-faq: eleven questions), "QS Resources for Ports and Maritime
 * Projects" (#crest-resources: all nine cards, in the Word file's words) and "Developing Port or Maritime Infrastructure?..."
 * (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at six places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the problem section (group 1, the card), after the first quotes (group 3, the line),
 * after "Why Port and Maritime Owners Can Rely on..." (group 2, the card), after the eight views (group 4, the card) and after the two
 * commitments (group 5, the line); the spot after the comparison gets the call to action alone, as the Teal Dark band.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/ports-maritime).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Ports & Maritime page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Reliable Quantity Surveyors for Ports in Kenya | Crest';
$crest_seo_desc  = 'Protect your project budget with quantity surveyors for ports in Kenya. Control marine costs and claims. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for ports in kenya, quantity survey firm for maritime projects in kenya, construction project managers for ports in kenya, quantity surveyors for marine projects in kenya, quantity surveyors for port projects in kenya';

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
      "@id": "https://crestcostconsultants.com/ports-maritime#webpage",
      "url": "https://crestcostconsultants.com/ports-maritime",
      "name": "Reliable Quantity Surveyors for Ports in Kenya | Crest",
      "headline": "Quantity Surveyors for Ports in Kenya",
      "description": "Protect your project budget with quantity surveyors for ports in Kenya. Control marine costs and claims. Book a FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/ports-maritime#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/ports-maritime#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/ports-maritime#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/ports-maritime#service"
      },
      "keywords": [
        "quantity surveyors for ports in Kenya",
        "quantity survey firm for maritime projects in Kenya",
        "construction project managers for ports in Kenya",
        "quantity surveyors for marine projects in Kenya",
        "quantity surveyors for port projects in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/ports-maritime#service",
      "name": "Quantity Surveying and Project Management for Ports and Maritime Projects in Kenya",
      "serviceType": [
        "Quantity surveying for port projects",
        "Quantity surveying for maritime projects",
        "Construction project management for port and maritime projects"
      ],
      "description": "Protect your project budget with quantity surveyors for ports in Kenya. Control marine costs and claims. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/ports-maritime",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/ports-maritime#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/ports-maritime#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-ports-in-Kenya-working-with-a-client-on-a-port-project-from-plan-to-operation.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-ports-in-Kenya-working-with-a-client-on-a-port-project-from-plan-to-operation.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/ports-maritime#breadcrumb",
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
          "name": "Ports & Maritime",
          "item": "https://crestcostconsultants.com/ports-maritime"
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
<main id="content" class="crest-page crest-ports-maritime">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Ports</span></span> <span class="w"><span style="--i:4">in</span></span> <span class="w"><span style="--i:5">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Reliable quantity surveyors for port in Kenya, including terminal operators, jetty and marina owners, financiers and marine engineers. We’re all about cost clarity, numbers that make sense, and a facility you know is feasible before you commit to a contractor.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Review your capex before you commit it</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Marine, civil and equipment packages priced from the specification</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Interfaces between packages costed, so nobody is left holding the gap</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Downtime and phasing costs shown for works beside live operations</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Variations and claims assessed against the contract before you pay</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Currency and escalation exposure shown on imported equipment</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your contractor, on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Reports your board, lender and auditors can follow</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Led by a registered QS, accountable by name</span></li>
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
       2. QUANTITY SURVEY FIRM FOR MARITIME PROJECTS IN KENYA WHERE A LATE BERTH COSTS MONEY
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_ports_maritime_image() in
       functions.php), the first three paragraphs on the right; the round button opens the other six.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Maritime Projects in Kenya <span>Where a Late Berth Costs Money</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_ports_maritime_image() ); ?>" alt="A port project in Kenya, from the drawings to the finished berth" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you lead, fund or manage a port, terminal, jetty, fishing port or maritime-logistics project in Kenya, having the right quantity survey firm for maritime projects in Kenya on your side matters, whether you’re planning, pricing or already building. Here’s why.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion and has taken part in preliminary consultations across various Construction projects. We have experience on the contractor’s side, where we spent years estimating, pricing complex tenders, and managing live site operations. Having operated extensively inside both contractor organizations and professional QS consultancies, we understands pricing from the inside out, from line-by-line market rate builds to high-level cost planning, ensuring every quotation and claim is rigorously audited</p>
          <p>You already know how this feels.</p>
          <div class="wh-more" id="ab-more">
            <p>The budget is approved. The lender has set its milestones. Then the figures move. A marine works variation arrives. Imported equipment costs more after the shilling shifts. One contractor priced the quay, another the equipment, and nobody priced the interface between them. Works beside a live berth bring downtime nobody costed.</p>
            <p>Or the problem started earlier. The early estimate left out the packages that carry the risk.</p>
            <p>Now someone has to explain the gap to a board, a lender or an auditor.</p>
            <p>That is where independent cost control matters.</p>
            <p>It isn’t because you lack engineering depth. Marine engineers, operators, contractors and financiers each see one part. We keep the financial picture clear across all of them. We complement your marine engineers and never replace them.</p>
            <p>We question quantities, test rates, assess variations and claims, and track spend against the approved budget.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. INTERFACE-AWARE CONSTRUCTION PROJECT MANAGERS FOR PORTS IN KENYA UNDER BOARD AND LENDER SCRUTINY
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_ports_maritime_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Interface-Aware Construction Project Managers for Ports in Kenya <span>Under Board and Lender Scrutiny</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with construction project managers for ports in Kenya, received a professional-looking bill of quantities (BOQ, the itemised list of work and materials), approved a budget or appointed a contractor, only to watch costs climb past plan. Or you hired consultants whose reports never accounted for the realities of marine works.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the danger of costing a port project like any other building.</p>
        <p>An estimate built on rates from when the project was conceived can fall short once dredging, quay and equipment prices are tested. A template can miss the interface between packages, where one contractor’s scope ends and another’s begins. Works beside a live berth can bring downtime nobody priced. And when variations and claims sit on scattered paperwork, nobody can show where the money went.</p>
        <p>When the money runs short and the berth is unfinished, the questions reach your board, your lender and your auditors. Leadership must explain why the funds are depleted and what it will take to finish.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, we provide independent, transparent cost control for projects entrusted to your organisation.</span> Your project has its own design, site, operating constraints and budget. Its cost plan should reflect them, not generic assumptions. We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Cost Check:</strong> We test rates for marine, civil and equipment works, compare quotations line by line and challenge any price that doesn’t reflect the market.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Marine-Specific Cost Blueprint:</strong> We start from your design, ground and marine conditions, specification and operating constraints, with interfaces and downtime priced.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Line Cost Trail:</strong> We track variations, claims, quantities and payments against the approved budget, and show currency exposure on imported equipment, so every change has a record your lender and auditors can follow.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We bring site experience to the numbers, and no saving touches required function, quality or structural and marine design.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_ports_maritime_close_image() ); ?>" alt="A quantity surveyor in Kenya reviewing a port project’s costs with its owner" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Our approach rests on what matters: honest advice, accurate numbers, financial transparency and accountability for the capital entrusted to you.</p>
          <p>Our Lead QS has worked on projects worth more than KES 10.34 billion, including government work and data centres, and has taken part in preliminary consultations across ports and maritime work. We connect the numbers to what happens on site.</p>
          <p>We do more than prepare a BOQ. We test the costs, track the changes and challenge what deserves it.</p>
          <p>So your leadership can account for where the money went, decide with clearer numbers and open a facility that serves trade for decades.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the problem section. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEYING SERVICES FOR PORTS AND MARITIME PROJECTS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Surveying Services <span>for Ports and Maritime Projects in Kenya</span></h2>
        <p class="pm-sub">Every stage of a port project is a cost decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS and project management services</a> help you make each one with the whole project priced.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Ports and Maritime Project Feasibility Studies</h4>
            <p>We assess the financial viability of proposed port developments, terminal expansions, jetties and marine infrastructure projects. We prepare preliminary construction budgets and cash-flow forecasts, helping you understand the investment required before committing capital.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Ports and Maritime Project Feasibility Studies</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project Scope and Requirements Planning</h4>
            <p>We define project requirements for berths, quays, jetties, breakwaters, dredging, cargo terminals, warehouses and supporting infrastructure. We clarify specifications, project boundaries and responsibilities so all parties understand what needs to be delivered.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Ports and Maritime Project Planning and Budgeting</h4>
            <p>We prepare detailed Bills of Quantities (BOQs) and cost plans for marine structures, dredging, port infrastructure, civil works and associated facilities. We also review contractor quotations to identify missing items, incorrect quantities and inflated rates.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Ports and Maritime Project Planning and Budgeting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project Risk Assessment and Management</h4>
            <p>We identify risks such as seabed conditions, coastal erosion, weather, tides, dredging requirements, material price changes, environmental approvals and marine construction logistics. We assess their cost and programme implications and recommend practical mitigation measures.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor Selection and Tender Management</h4>
            <p>We evaluate contractor and supplier bids against project specifications, scope and delivery requirements. We assess relevant marine construction experience, technical capacity, equipment, pricing and proposed timelines, helping you appoint capable contractors offering value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Ports and Maritime Construction Project Management</h4>
            <p>We coordinate engineers, marine contractors, consultants, suppliers and other stakeholders to deliver projects within agreed budgets, timelines and specifications. We oversee construction activities and manage project interfaces while helping minimise disruption to port and terminal operations.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Ports and Maritime Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Project Monitoring and Progress Reporting</h4>
            <p>We monitor construction against approved drawings, specifications and programmes, covering marine structures, dredging, quay walls, breakwaters, terminals and supporting facilities. We inspect completed works and report on progress, workmanship, delays and outstanding issues.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Project Cost Control and Budget Management</h4>
            <p>We track expenditure against the approved budget, verify contractor payment claims and assess variations and additional costs before approval. You maintain control over project spending and understand where your infrastructure investment is going.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Project Scheduling and Resource Management</h4>
            <p>We prepare and monitor construction programmes, coordinating marine equipment, dredging activities, material deliveries, specialist contractors and labour. We identify delays early and help keep critical construction activities on schedule.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Project Risk, Issue and Change Management</h4>
            <p>We assess design changes, unforeseen marine conditions and additional works for their cost and time implications. We document variations before approval, helping prevent unnecessary expenditure, contractual disputes and unexpected contractor claims.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Stakeholder Management and Communication</h4>
            <p>We coordinate communication between port authorities, terminal operators, engineers, contractors, shipping stakeholders, suppliers and regulators. We track decisions, approvals and responsibilities, helping keep everyone aligned throughout project delivery.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Project Completion, Inspection and Handover</h4>
            <p>We coordinate snagging, inspections, testing and handover activities for completed marine structures and port facilities. We track defects, outstanding works and required documentation, ensuring a clear record before the facility is accepted for operation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion, Inspection and Handover</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Project Completion and Contract Closure</h4>
            <p>We verify completed works, review contractor claims and variations, and support final account settlement. We also track completion certificates, retention, warranties and defects obligations, ensuring contractual commitments are properly accounted for.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile contractor payments, measured quantities, approved variations and additional costs against the project budget. You receive a clear final cost report showing actual expenditure and significant differences for management reporting and audits.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Post-Project Review and Lessons Learned</h4>
            <p>We compare actual project costs and completion timelines against the original plan, explaining significant differences. We establish useful cost benchmarks by infrastructure component or unit of work, helping improve future port developments and expansion projects.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Project Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, technical specifications, completion certificates, inspection records, operation and maintenance manuals, warranties, contracts and payment records. You retain accessible documentation for port operations, maintenance, audits and future upgrades.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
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
       6. CONSTRUCTION PROJECT MANAGERS FOR PORTS, TERMINALS AND MARITIME PROJECTS IN KENYA
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Construction Project Managers for Ports, Terminals and Maritime Projects <span>in Kenya</span></h2>
        <p class="cs-sub">Know your real build cost, cost per metre of quay and commissioning date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your terminal, jetty, quay, container yard or marina stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a site, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per metre of quay and per square metre, split between marine works, civil works and equipment, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when berthing, handling and storage fees start to carry the project.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your facility.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, equipment lead times and commissioning date.</p></li>
          <li><p class="dc-name">A 12-point ports and maritime cost-control checklist</p><p>to take to every meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have a site or shoreline and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it; "Based abroad" links to the Diaspora Hub page
             (the Word file's comment) -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">Based abroad</a>? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, marine engineer or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY PORT AND MARITIME OWNERS CAN RELY ON CREST COST CONSULTANTS
       The Our Story page's reading column (.os-sec, on White): the title centred with the Word file's line under it, the five paragraphs
       in a readable column; "Crest Cost Consultants" in the second links to the home page (the Word file's comment).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="po-why" aria-labelledby="po-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="po-why-title">Why Port and Maritime Owners Can Rely on <span>Crest Cost Consultants</span></h2>
      <p class="os-sub">Integrated Construction Expertise. Accountable Stewardship of Capital.</p>
      <div class="os-copy">
        <p>A quantity surveyor may understand the numbers but miss what is happening on site. A marine engineer may master the design without seeing what a change does to the budget. A contractor may understand the work but should not be the only person verifying what you pay.</p>
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> brings these perspectives together. Our team combines contractor-side work, quantity surveying, site management and live delivery, and has taken part in preliminary consultations across ports and maritime work. He connects financial decisions with construction realities.</p>
        <p>For ports and maritime projects, this matters because every decision affects more than the structure. The design sets the marine and equipment packages. The packages set the tender prices. The tender prices set the budget and what your lender releases. Progress sets payments. Changes land on the final account, and ultimately on how far your capital goes.</p>
        <p>We do not treat your project as another document to complete. We treat it as capital being turned into a facility that must operate and earn.</p>
        <p>From feasibility and cost planning to procurement, construction oversight and final accounts, we help your leadership decide with clearer numbers, stay accountable to its board and lender, and protect the value of its capital.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after "Why
       Port and Maritime Owners Can Rely on...". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. WHAT ELSE MAKES CREST COST CONSULTANTS DIFFERENT?
       The Contractors page's design (#crest-edge): a Deep band, the title centred and the Word file's two lines under it, the seven points
       as numbered rows, all showing (the Word file asks for no fold here), each opening with its line in the Word file's italics.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Else Makes Crest Cost Consultants <span>Different?</span></h2>
        <p class="eg-sub"><b>Proactive Cost Control for Port and Maritime Projects Across Kenya</b></p>
        <p class="eg-sub">We do not wait for the budget to run short before questioning the numbers.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Early-Cost Advantage</h3>
            <div class="eg-body">
              <p><em>Early planning that protects capital.</em></p>
              <p>By the time a contractor is on site, many cost decisions are made. We get involved during feasibility, design and procurement, while there is still room to challenge scope, compare options and test rates.</p>
              <p>In our experience, early involvement delivers average project-cost savings of about 7%.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Cost-to-Site Reality Check</h3>
            <div class="eg-body">
              <p><em>Construction insight beyond the numbers.</em></p>
              <p>A budget can look sound on paper and fail against marine conditions. We combine quantity surveying with site experience to test whether the numbers hold on the ground.</p>
              <p>You get cost advice informed by how construction works.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p><em>Rigorous scrutiny of every additional cost.</em></p>
              <p>Variations steadily drain the funds meant to finish your project. We examine why each change arose, whether it is necessary, whether quantities and rates are fair, and who is contractually responsible.</p>
              <p>You get a sound basis for challenging unjustified costs before approving payment.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Line Accuracy Standard</h3>
            <div class="eg-body">
              <p><em>Checks that strengthen financial accountability.</em></p>
              <p>Small errors accumulate into large costs. We review quantities, calculations, rates and cost records before presenting our work, including interfaces between packages.</p>
              <p>Your leadership gets figures that have been carefully checked, not numbers to accept on trust.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Owner-Side Commercial Shield</h3>
            <div class="eg-body">
              <p><em>Independent oversight of your organisation’s money.</em></p>
              <p>Your contractor shouldn’t be the only source of information about what work costs, what has changed and what should be paid. We independently assess quantities, payment claims, rates, variations and contractual claims.</p>
              <p>Your board and lender gain another professional view before funds are released.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The One-Ledger Control Chain</h3>
            <div class="eg-body">
              <p><em>Joined-up commercial oversight from planning to completion.</em></p>
              <p>When different professionals handle different stages, the financial picture fragments. We connect feasibility, cost planning, bills of quantities (BOQs, the itemised list of work and materials), procurement, project management, cost control, contract administration and final accounts.</p>
              <p>Your leadership sees how each decision affects the whole project.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Honest Advice, Even When the Truth Is Uncomfortable</h3>
            <div class="eg-body">
              <p>We would rather identify an expensive problem today than let it go unchallenged until the funds run short.</p>
              <p>That means scrutinising rates, questioning unnecessary variations, verifying quantities, comparing spend with budget and assessing claims against the contract.</p>
              <p>We make your project’s financial reality visible, so your organisation can account for every shilling and protect the capital entrusted to it.</p>
            </div>
          </li>
      </ol>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND PORTS AND MARITIME PROJECTS AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): the title centred with the Word file's line under it, eight
       views read down the page, each title centred above a photo with its words on a Paper panel overlapping it, sides alternating;
       "Contractors" in the fifth title links to the Contractors page (the Word file's comment). The photos are set in
       crest_ports_maritime_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_ports_maritime_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya Who Understand Ports and Maritime Projects <span>and Protect Your Capital?</span></h2>
        <p class="wk-sub"><b>Independent Cost Control for Port Authorities, Terminal Operators, Investors and Marine Contractors Entrusted With Public and Private Capital</b></p>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the port and maritime organisations, <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors</a> and project leaders we work best with.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Port Authorities &amp; Terminal Operators</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['authorities'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Expanding or refurbishing a port requires more than completing the structure. You need to know what the project costs, how each phase is funded and whether works beside live berths will bring downtime. Through cost planning, independent verification and scrutiny of contractor rates, variations and claims, we help protect the capital and keep spending aligned with your operating priorities.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">PPP Developers, Concessionaires &amp; Investors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['ppp'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Before you approach lenders or partners, you need a clear understanding of whether the project makes financial sense. We help you assess the cost baseline, the funding required and the financial effect of key decisions, so your numbers hold up in front of those who must back them.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Fishing Ports, Jetties &amp; Maritime-Logistics Developers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['fishing'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Smaller facilities carry the same pressure with thinner margins. We test budgets and quotations before you commit funds, and keep variations to what is necessary.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Port-Adjacent Industrial Investors &amp; Operators</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['adjacent'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Warehousing, processing and logistics next to a port move to the port’s timetable. We help you assess costs, challenge unnecessary spend and keep commercial oversight as work progresses, so your investment stays aligned with the operation it serves.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Marine &amp; Civil <a href="https://crestcostconsultants.com/contractors/" style="color:#000 !important;text-decoration:underline !important;">Contractors</a></h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Delivering marine works means the commercial side must stand up to scrutiny. Accurate quantities, properly assessed claims and well-managed final accounts matter to your margins. On any one project we act for the owner or the contractor, never both.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Consultants &amp; Transaction Advisers</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['consultants'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>When you are leading a design team or a concession bid, you need cost evidence you can put in front of a client. We provide independent cost input that sits alongside your engineering and financial work.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Facing Overruns or Disputes</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['overruns'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>When costs have escalated, work has stalled or a claim is disputed, your leadership must understand the financial position before committing more funds. We examine the records, quantities, rates and contractual claims to establish what happened and what can reasonably be challenged.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Organisations We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with owners and project leaders who take their responsibilities seriously and value accuracy over guesswork, transparent reporting over vague assurances and long-term value over the lowest first fee. They want capital managed responsibly and decisions that stand up to scrutiny.</p>
            <p>Whether you are planning a new berth, expanding an existing facility or trying to complete a stalled project, we believe in honest advice, proper contractual processes and accountability for every shilling.</p>
            <p>That is the standard Crest Cost Consultants runs on.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the eight
       views. -->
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
       11. CHOOSING QUANTITY SURVEYORS FOR PORT & MARITIME PROJECTS IN KENYA? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button). Three options show until the button
       opens the other two (data-show on the table; script.js), as the Word file's comments ask; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Quantity Surveyors for Port &amp; Maritime Projects in Kenya? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">The question is not whether you can deliver a port or marine project without independent cost oversight. It is <strong>how much commercial risk you are prepared to carry when the costs, scope and contractual obligations are not fully under control.</strong></p>
      </div>
      <div class="cp-table" id="cp-table" data-show="3">
        <table>
          <thead>
            <tr>
              <th scope="col">Your Option</th>
              <th scope="col">What You Gain</th>
              <th scope="col">What Remains Exposed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Manage costs internally</th>
              <td data-label="What You Gain">Direct control and no separate QS consultancy fee.</td>
              <td data-label="What Remains Exposed">Your team must reconcile estimates, quantities, procurement, package interfaces, payments, variations and claims—often alongside its other responsibilities.</td>
            </tr>
            <tr>
              <th scope="row">Rely on the EPC contractor's commercial team</th>
              <td data-label="What You Gain">One delivery team coordinating pricing and execution.</td>
              <td data-label="What Remains Exposed">You may lack an independent assessment of whether costs, variations and payment claims are reasonable.</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS after costs escalate</th>
              <td data-label="What You Gain">Specialist support when claims, overruns or disputes emerge.</td>
              <td data-label="What Remains Exposed">Scope gaps may already have become variations, procurement decisions may be difficult to reverse, and commercial evidence may be missing.</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest available QS</th>
              <td data-label="What You Gain">A lower initial consultancy fee.</td>
              <td data-label="What Remains Exposed">Price alone does not establish the infrastructure experience, technical coordination, commercial rigour or documentation your project requires.</td>
            </tr>
            <tr>
              <th scope="row">Engage Crest Cost early</th>
              <td data-label="What You Gain">Independent cost planning, tender scrutiny, commercial risk reviews, contract administration &amp; management and ongoing cost control, with specialist engineering partners where required.</td>
              <td data-label="What Remains Exposed">Requires defined responsibilities, access to project information and involvement before key commercial decisions are locked in.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive project decision is not always the one with the highest price tag. <span>Sometimes it is committing capital without independently testing the costs, exposing scope gaps and tracking changes before they become expensive claims.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO HELP PORT & MARITIME PROJECTS STAY FINANCIALLY ACCOUNTABLE
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo (crest_ports_maritime_win_image()
       in functions.php); "Crest Cost Consultants" in the first links to the Our Story page (the Word file's comment).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers in Kenya Who Help Port &amp; Maritime Projects <span>Stay Financially Accountable</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>At <strong><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a></strong>, we understand the relief of knowing where your project's finances stand, what your capital is committed to and what could change before it becomes expensive.</p>
          <p>You need more than a progress report. You need to know the forecast final cost, outstanding commitments, approved and pending variations, and whether the project remains aligned with its budget.</p>
          <p>We help owners, investors and project teams scrutinise costs, assess contractor claims, track commercial changes and maintain records that stand up to board, lender and audit scrutiny.</p>
          <p>From berth construction and port rehabilitation to maritime logistics facilities, we focus on connecting financial decisions with construction realities, without losing sight of operational requirements and commercial objectives.</p>
          <p class="wn-last">The goal is an asset that fulfils its intended purpose, with costs understood, changes accounted for and commercial decisions backed by evidence.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_ports_maritime_win_image() ); ?>" alt="A quantity surveyor in Kenya and a port owner inspecting a completed facility" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND WHAT YOUR INFRASTRUCTURE INVESTMENT MUST DELIVER
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors in Kenya Who Understand <span>What Your Infrastructure Investment Must Deliver</span></h2>
      <div class="fd-body">
        <p class="fd-lead">At <strong>Crest Cost Consultants</strong>, we understand that infrastructure is more than concrete, steel and equipment. It represents capital committed to capacity, operations and future returns.</p>
        <div class="fd-copy">
          <p>Our founder, <strong>Stephen Mwangi</strong>, developed an interest in quantity surveying through a close family member. His purpose deepened when a client used a BoQ he prepared to secure financing for a commercial building. The client secured the loan, completed the project and returned to thank him. That experience showed him how sound cost advice can turn an investment into reality.</p>
          <div class="wh-more" id="fd-more">
          <p>Since then, his experience has spanned contractor-side QS practice, quantity surveying firm practice, site management and projects worth more than <strong>KES 10.34 billion</strong>, including work involving Equity Bank Kenya, Absa PLC, Co-operative Bank of Kenya and Rubis Energy Kenya.</p>
          <p>That practical experience shapes our approach to maritime projects, where gaps between civil works, utilities, equipment and operational requirements can become costly if discovered too late.</p>
          <p>We focus on <strong>independent cost planning, tender scrutiny, variation control and commercial oversight</strong>, working alongside relevant engineering specialists where required.</p>
          <p class="fd-close">We help turn capital commitments into infrastructure whose costs, changes and commercial decisions can stand up to scrutiny.</p>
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
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR COMMERCIAL COMMITMENT
       The Contractors page's Cost Certainty Guarantee (#crest-guarantee, its styles): on Paper, the shield seal, the title centred, "The
       Cost Certainty & Commercial Assurance Commitment" under it, the question in bold, then the line on experience ("50+ clients and
       projects worth more than KES 10.34 billion" links to the Case Studies page, the Word file's comment); "What the Commitment Means"
       on a Deep panel with the eight measures in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind <span>Their Commercial Commitment</span></h2>
        <p class="gt-intro">The Cost Certainty &amp; Commercial Assurance Commitment</p>
        <p class="gt-lead">What if you could commit capital to a port or maritime project knowing someone was independently testing the numbers, exposing cost risks and challenging unjustified expenditure before it became your problem?</p>
        <p>That is the thinking behind our <strong>Cost Certainty &amp; Commercial Assurance Commitment</strong>, built on experience across <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;"><strong>50+ clients and projects worth more than KES 10.34 billion</strong></a>.</p>
      </div>
      <!-- what the commitment means: a Deep panel, the heading and line across the top, the eight measures in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Commitment Means</h3>
          <p>We apply appropriate cost-control measures to help you understand and manage your project's commercial risks, including:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing cost estimates, assumptions and exclusions.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking quantities, rates and tender completeness.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing contractor bids on a consistent basis.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Identifying gaps between civil works, utilities, equipment and other packages.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Reviewing contingency and potential cost exposure.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing variations and contractor claims.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Forecasting final cost, not simply reporting expenditure to date.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Maintaining records that support board, lender and audit scrutiny.</span></li>
        </ul>
        <p class="gt-after">Early involvement gives you more opportunity to influence scope, procurement and cost decisions before commitments become difficult to reverse.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. OUR COMMITMENT TO FINANCIAL TRANSPARENCY, OUR COMMITMENT TO COMMERCIAL CONTROL, WHAT IF THE PROJECT STILL CHANGES?, WHAT YOU ARE
       REALLY GETTING
       The Contractors page's promises (#crest-sides, its styles and "Read more" buttons): the two commitments one under the other, the later
       lines of each opening with its round button; "What If the Project Still Changes?" as a centred heading over its paragraphs; "What You
       Are Really Getting" on a Deep panel. The Word file gives these no heading of their own, so the section has no title.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our commitments to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Commitment to Financial Transparency</h3>
          <div class="gs-body">
            <p class="gs-point">You will understand where your capital is going.</p>
            <p>We will explain the basis of cost estimates, identify key assumptions and exclusions, track commitments and assess the financial impact of changes.</p>
            <div class="wh-more" id="gs-more-u">
              <p>If an estimate is incomplete, a tender excludes essential work or a claim lacks adequate support, we will raise it.</p>
              <p class="gs-strong"><b>No unexplained numbers. No unquestioned variations. No avoidable surprises left unexamined.</b></p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Commitment to Commercial Control</h3>
          <div class="gs-body">
            <p class="gs-point">We actively work to minimise avoidable cost escalation and disputes.</p>
            <p>That requires timely information, decisions and approvals from your team, alongside compliance with contractual procedures.</p>
            <div class="wh-more" id="gs-more-c">
              <p>We will document changes, assess claims objectively, monitor cost-to-complete and identify emerging risks early enough for informed decisions.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">What If the Project Still Changes?</h3>
        <p>Port and maritime projects can face changing scope, uncertain site conditions, package-interface gaps, procurement delays and operational constraints. No quantity surveyor can guarantee that every cost or deadline will remain unchanged.</p>
        <p>Our commitment is to <strong>make the financial consequences visible, assess what is justified and help you respond before exposure grows.</strong></p>
        <p>Where disputes arise, we support evidence-based commercial assessments and fair, documented resolution. Our professional work is also backed by <strong>Professional Indemnity Insurance</strong>, providing an additional layer of protection.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>This commitment is not a promise that nothing will change. It is a commitment to <strong>independent cost scrutiny, disciplined change control and defensible commercial decisions</strong>.</p>
        <p>You gain clearer visibility of project costs, stronger evidence for procurement and payment decisions, and a commercial record you can explain to your board, lenders, investors or contracting partners.</p>
        <p><strong>See the Cost. Test the Scope. Control Change. Protect the Capital.</strong></p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, then the call to action in the quieter line treatment,
       after the two commitments. -->
  <?php crest_results( 5, 'deep', 'h3' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS
       The Contractors page's FAQ (#crest-faq, the shared styles): the eleven questions in one list, the first open; the eighth answer's
       measures as the Contact Us page's list (ul.fq-points).
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions</h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do, and Why Does Our Port or Maritime Project Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor manages the financial/ commercial side and the contract side of construction. We prepare Bills of Quantities (BoQs), assess tenders, verify rates and quantities, monitor expenditure, review payment claims, administer and manage contracts and scrutinise variations.</p>
            <p>For ports, marine infrastructure and port-adjacent developments, these responsibilities are especially important because complex engineering requirements, specialised materials, procurement demands and changing site conditions can expose projects to significant cost overruns.</p>
            <p><strong>We help you protect project capital, challenge unjustified costs and account for every shilling from initial planning to final account.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Port or Maritime Facility in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>The cost depends on the facility's purpose, scale, location, design, engineering requirements, ground and marine conditions, materials, equipment and construction methodology.</p>
            <p>A port warehouse, cargo-handling facility, logistics yard, jetty, quay wall and other marine infrastructure each have different cost drivers. Generic cost-per-square-metre estimates may overlook specialised marine works, equipment requirements, site constraints and supporting infrastructure.</p>
            <p>We assess your proposed development, available designs and project requirements to establish a realistic cost plan before you commit significant capital.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should We Hire a Quantity Surveyor for a Port or Maritime Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p><strong>Before finalising the design, committing major capital or appointing a contractor.</strong></p>
            <p>The most appropriate time to hire a Quantity Surveyor (QS) is at the very inception stage of your project, the moment the operational brief is defined. Before any designs are drawn or frozen, the QS should join the initial round-table discussion alongside the Client, Architect, Project Manager, and Engineers to establish an early Capital Expenditure (CAPEX) estimate, model Operational Expenditure (OPEX) budgets, and project expected Return on Investment (ROI). Setting these clear financial guardrails at the start guides the design team seamlessly from High-Level Design (HLD) concepts down to detailed Low-Level Design (LLD) specifications, ensuring your project is engineered to budget and eliminating the need for costly redesigns, inflated contractor bids, or budget overruns during construction.</p>
            <p>Early involvement allows us to establish cost benchmarks, assess design choices, identify potential cost risks, evaluate procurement options and align the budget with the project's commercial and operational objectives.</p>
            <p>This is particularly important for technically complex projects, where late design changes, specialised procurement and unforeseen site conditions can have substantial financial consequences.</p>
            <p>Engaging a quantity surveyor after contracts have been awarded may limit opportunities to prevent avoidable costs before they become contractual commitments.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can Crest Cost Help Prevent Contractor Overcharging on Port and Maritime Projects?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We independently assess quantities, rates, tender submissions, payment claims and variations against the contract, measured work and applicable project requirements.</p>
            <p>Where projects involve multiple contractors, specialist subcontractors, imported materials or complex engineering packages, independent commercial scrutiny helps identify discrepancies, unsupported claims and costs that require further justification.</p>
            <p><strong>We give your project team a clearer basis for approving payments, challenging unjustified charges and maintaining financial accountability.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">Does Our Port or Maritime Project Really Need a Bill of Quantities?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) provides a structured breakdown of measured work items and quantities that contractors can price against a defined scope.</p>
            <p>For suitable construction and civil engineering packages, it supports tender comparisons, cost planning, payment assessments and variation control. It also provides a reference point for understanding how the contract sum is distributed across different work items.</p>
            <p>However, some specialist marine, engineering and equipment packages may require other pricing structures, such as schedules of rates, activity schedules or appropriately defined lump-sum arrangements.</p>
            <p>We help establish suitable cost documentation for your procurement approach, making it easier to compare commercial offers, identify omissions and assess additional charges.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Help Us Oversee Project Costs When Our Team Is Based Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. Our quantity surveying and commercial oversight services can support developers, investors, operators and project owners who cannot regularly attend site or supervise every financial decision in person.</p>
            <p>We review payment requests, assess variations, monitor expenditure against the approved budget and report on cost developments in accordance with the agreed scope of services.</p>
            <p>For projects involving several contractors or specialist packages, we can help consolidate cost information to give your team a clearer view of financial commitments and emerging risks.</p>
            <p><strong>You gain independent financial oversight and more transparent cost reporting, even when you cannot be physically present at the project site.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Reduce Port and Maritime Construction Costs Without Compromising Safety or Engineering Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We examine costs for unnecessary scope, quantity discrepancies, unreasonable rates, procurement alternatives and value-engineering opportunities.</p>
            <p>Depending on the project, we may also assess material specifications, construction methods, packaging of work and commercial arrangements to identify opportunities for better value.</p>
            <p>Marine and port infrastructure must withstand demanding operating environments. Cost reductions must therefore account for applicable engineering standards, structural integrity, durability, safety requirements and intended operational performance.</p>
            <p><strong>We pursue genuine savings without compromising structural safety, essential quality, regulatory requirements or the facility's intended purpose.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">What Is the Crest Cost Consultants Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Our <strong>Cost Certainty Guarantee</strong> centres on early cost control, commercial transparency and financial accountability throughout the project lifecycle.</p>
            <p>When engaged early enough and provided with the necessary information, site access and authority under the agreed scope, we target <strong>7–10% savings in project cost</strong> through measures such as:</p>
            <ul class="fq-points">
              <li>Identifying and challenging overpriced BoQ items.</li>
              <li>Reviewing and negotiating contractor rates.</li>
              <li>Obtaining and evaluating competitive quotations.</li>
              <li>Correcting quantity discrepancies.</li>
              <li>Assessing unnecessary scope and value-engineering options.</li>
              <li>Monitoring variations and scrutinising contractor claims.</li>
            </ul>
            <p>On port and maritime projects, the available opportunities depend on the contract structure, technical specifications, procurement strategy, project stage and market conditions.</p>
            <p>Actual savings will vary by project and depend on the opportunities identified and implemented. Our approach is to explain cost movements, document the basis of our assessments and keep your team informed of expenditure and emerging financial risks.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">How Do We Know a Quantity Surveyor Is Qualified and Trustworthy for a Port or Maritime Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Verify the quantity surveyor's professional registration with the BORAQS, practising status and relevant experience. Ask how they assess quantities, verify rates, evaluate contractor claims, manage variations and report cost performance.</p>
            <p>For complex port, maritime and industrial developments, it is also important to understand the team's experience with civil engineering works, specialist procurement, contract administration and coordination with engineering and project management professionals.</p>
            <p>At Crest Cost Consultants, we believe trust must be supported by professional standards, independent judgement, accurate measurement, transparent reporting and clear accountability.</p>
            <p>We focus on helping project owners understand what they are paying for, why costs are changing and which commercial decisions require closer scrutiny.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a ports and maritime project, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>The cost depends on the project's scale, marine engineering complexity, geographical location, infrastructure requirements and duration. Whether you are developing a commercial port, shipping terminal, container handling facility, dry port, inland water transport facility or maritime infrastructure, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, procurement advice, contract administration and cost control. This includes assessing berths, quay walls, dredging, breakwaters, marine structures, cargo-handling equipment, storage facilities and associated civil and electrical infrastructure.</p>
            <p>Project management covers implementation planning, consultant and contractor coordination, procurement, programme monitoring, risk management, quality oversight and delivery against agreed timelines, with particular attention to coordinating complex marine and onshore construction activities.</p>
            <p>We encourage port developers, maritime operators and infrastructure investors to view these professional services as an investment in protecting capital expenditure and reducing the risk of cost overruns, procurement complications, delays and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the project scope, review the available documentation and establish the required services. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your ports and maritime development.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">How Do We Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Start with our <strong>free Project Feasibility Consultation for projects within Nairobi</strong>.</p>
            <p>We discuss your proposed port, maritime or port-adjacent development, its location, intended operations, available funding, project stage, procurement approach and anticipated costs. We then consider the appropriate next steps for establishing a realistic budget and controlling project expenditure.</p>
            <p>Bring your concept plans, engineering drawings, preliminary budget, feasibility study or existing BoQ if available. If the project is still at concept stage, that is enough to begin the conversation.</p>
            <p>Visit us at <strong>Royal Offices, 4th Floor, Room 49, Mogotio</strong>, arrange a virtual consultation or contact us to discuss meetings and project visits outside Nairobi.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. QS RESOURCES FOR PORTS AND MARITIME PROJECTS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words (its card names and link labels), as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">QS Resources for <span>Ports and Maritime Projects</span></h2>
        <p class="rs-sub">Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources provide practical guidance</a>, industry insights and useful tools to help you assess project costs, manage commercial risks and support effective delivery.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and News</h3>
          <p>Keep up with developments affecting ports and maritime infrastructure in Kenya and the wider region. Explore updates on port investment, infrastructure programmes, marine construction, shipping and logistics, procurement, regulations and construction cost movements, with insights into their implications for project budgets and delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and News', 'Explore Blog and News' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on cost planning, measurement, procurement and contract management for port and maritime developments. Explore topics covering marine civil works, dredging, quay walls, jetties, breakwaters, terminals, cargo-handling facilities and supporting infrastructure.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore Guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Use practical tools to estimate construction costs, material quantities and key project requirements. Support early budgeting for concrete and steel structures, earthworks, dredging-related quantities, pavement, drainage and other infrastructure packages.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore Calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Build your understanding of quantity surveying, commercial management and contract administration for complex infrastructure projects. Find explanations of bills of quantities, measurement, valuations, variations, provisional sums, claims, payment applications and final accounts.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base', 'Visit the Knowledge Base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction Index</h3>
          <p>Monitor construction material, labour, plant, fuel and equipment cost movements that can affect port and maritime project budgets. Use relevant market information to assess supplier quotations, benchmark rates and understand cost changes across marine works and supporting infrastructure packages.</p>
          <?php crest_resource_more( 'index', 'Construction Index', 'View the Construction Index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project Cost Review</h3>
          <p>Have project estimates, bills of quantities, tender submissions and contractor quotations independently reviewed. We examine quantities, rates, specifications, package allowances, omissions and potential cost exposures to help you understand whether proposed costs are properly supported before major commitments are made.</p>
          <?php crest_resource_more( 'review', 'Project Cost Review', 'Request a Project Cost Review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about marine construction costs, dredging quantities, tender evaluation, specialist subcontractors, equipment procurement, interim payments, variations, claims, cost-to-complete assessments and final accounts.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Browse FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Explore opportunities to contribute to technically demanding infrastructure projects that require accuracy, integrity, commercial judgement and an understanding of complex construction and project delivery.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore Careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Access learning opportunities that support professional development in infrastructure measurement, cost planning, procurement, contract administration, project management and the commercial control of complex engineering works.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)', 'Explore CPD' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. DEVELOPING PORT OR MARITIME INFRASTRUCTURE? GET CLARITY ON PROJECT COSTS. WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Developing Port or Maritime Infrastructure? Get Clarity on Project Costs. <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Port and maritime projects involve substantial capital investment, specialised construction works and complex contractor interfaces. From dredging and marine structures to cargo terminals and logistics facilities, inadequate cost planning, underestimated quantities and poorly coordinated work packages can lead to budget overruns, contractual disputes and costly delays.</p>
          <p>At Crest Cost Consultants, we help port authorities, terminal operators, maritime investors, infrastructure developers and marine contractors establish realistic project budgets and maintain commercial control. Whether you are developing a new port, expanding a terminal, rehabilitating existing berths, constructing a shipyard or investing in maritime logistics facilities, we provide independent cost consultancy and project management support to protect your investment.</p>
          <p>Through detailed cost planning, bills of quantities, tender evaluations, procurement oversight and ongoing site cost monitoring, we help identify financial risks, assess contractor claims and variations, track costs against project budgets and maintain control over expenditure and delivery programmes.</p>
          <p class="ak-key">Protect your maritime investment with stronger cost control and commercial accountability. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your project.</p>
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
