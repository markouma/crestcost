<?php
/**
 * About Us page (/about-us/).
 * Used automatically for the page whose URL slug is "about-us" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name,
 * the paragraph and two buttons, the first opening the booking pop-up), the company logos (#au-logos), then "Quantity Surveyors and
 * Construction Project Managers in Kenya, Supporting Your Projects from Concept to Completion" (#au-concept), the four figures (#au-figures),
 * the quotes (#crest-say, as on the Our Story page), "Quantity Surveying and Construction Project Management Across Kenya" (#au-across),
 * "What Types of Construction Projects Does Crest Cost Support?" (#au-services: the sixteen services as cards, by stage), "How to Choose
 * Reliable Quantity Surveyors and Project Managers in Kenya" (#crest-edge, the numbered rows, the accreditations),
 * "Contact Crest Cost Consultants Today" (#aw-contact, as on the Areas We Serve page), "Our Quantity Surveying and Project Management
 * Team in Kenya" (#au-team), the founder and his credentials (#au-founder), "How Crest Cost Helps You Protect Your Project Budget"
 * (the three "Results at a Glance" groups, each with the call to action card, come before the services, the team and the budget section)
 * (#au-budget), "Partnerships, Recognitions & Collaborations" (#crest-proof, as on Our Story), "Where We Began" (#os-began, as on Our
 * Story), "Where We're Going" (#au-going), "Resources" (#crest-resources: the home page's "Blogs & Resources" cards, all nine), and the booking pop-up.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the About Us page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Kenya\'s Top Quantity Survey & Project Management Firm |Crest';
$crest_seo_desc  = 'Crest Cost Consultants is Kenya\'s top quantity survey and project management firm. Learn more about the team that checks every shilling.';
$crest_seo_keys  = 'kenya\'s top quantity survey & project management firm, quantity surveyors and project managers in Kenya, quantity survey & project management services in kenya';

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
      "@type": [
        "LocalBusiness",
        "Organization"
      ],
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "url": "https://crestcostconsultants.com/",
      "ownershipFundingInfo": "Sole proprietorship",
      "foundingDate": "2018-04-13",
      "sameAs": [
        "https://www.linkedin.com/company/crest-cost-consultants/",
        "https://www.facebook.com/share/18xDeksu2c/",
        "https://www.instagram.com/crestcostconsultants/",
        "https://youtube.com/@crestcostconsultants",
        "https://x.com/crestcost",
        "https://www.tiktok.com/@crestcostconsultants"
      ],
      "email": "info@crestcostconsultants.com",
      "telephone": "+254700903141",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands",
        "addressLocality": "Nairobi",
        "addressRegion": "Nairobi County",
        "postalCode": "00800",
        "addressCountry": "KE"
      },
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "location": {
        "@id": "https://crestcostconsultants.com/#place"
      },
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management firm. The team supports property developers, project owners, investors, contractors, businesses and institutions with project feasibility, cost planning, procurement, project management, cost control, contract administration and construction cost oversight.",
      "openingHoursSpecification": [
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": [
            "Monday",
            "Tuesday",
            "Wednesday",
            "Thursday",
            "Friday"
          ],
          "opens": "08:00",
          "closes": "17:00"
        },
        {
          "@type": "OpeningHoursSpecification",
          "dayOfWeek": "Saturday",
          "opens": "08:00",
          "closes": "12:00"
        }
      ],
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "contactPoint": {
        "@type": "ContactPoint",
        "contactType": "Business enquiries and project consultations",
        "telephone": "+254700903141",
        "email": "info@crestcostconsultants.com",
        "availableLanguage": [
          "English",
          "Swahili",
          "French",
          "German",
          "Spanish",
          "Italian",
          "Portuguese",
          "Dutch",
          "Russian",
          "Hindi",
          "Chinese (Simplified)",
          "Arabic"
        ]
      },
      "founder": {
        "@id": "https://crestcostconsultants.com/#stephen-njoroge-mwangi"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/about-us#webpage"
      }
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
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/about-us/#breadcrumb",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@id": "https://crestcostconsultants.com/",
            "name": "Home"
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@id": "https://crestcostconsultants.com/about-us/",
            "name": "About Us"
          }
        }
      ]
    },
    {
      "@type": "AboutPage",
      "@id": "https://crestcostconsultants.com/about-us#webpage",
      "url": "https://crestcostconsultants.com/about-us/",
      "name": "Kenya's Top Quantity Survey & Project Management Firm |Crest",
      "description": "Crest Cost Consultants is Kenya's top quantity survey and project management firm. Learn more about the team that checks every shilling.",
      "datePublished": "2026-12-01",
      "dateModified": "2026-12-02",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "inLanguage": "en-KE",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/about-us/#breadcrumb"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "mentions": {
        "@id": "https://crestcostconsultants.com/#stephen-njoroge-mwangi"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants official logo",
      "inLanguage": "en-KE"
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();
?>
<main id="content" class="crest-page crest-about-us">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and
       centred ("& Project Management Firm" in Teal Dark), the paragraph, then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">About Kenya’s Top Quantity Survey <span>&amp; Project Management Firm</span></h1>
      <div class="ph-text">
        <p>Discover how Crest Cost Consultants can help you establish your project’s true cost, identify savings without compromising quality or safety, and plan its successful delivery.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE COMPANY LOGOS: the logos only from "Partnerships, Recognitions & Collaborations" (crest_reviewed_companies() in functions.php),
       on Paper under the page header, as under the home page's hero: the measuring-rule strip along its top, the small label, the logos.
       ================================================================== -->
  <section class="pf-strip" id="au-logos" aria-labelledby="au-logos-title">
    <div class="pf-rule" aria-hidden="true"></div>
    <div class="pf-wrap">
      <h2 class="pf-head" id="au-logos-title">Companies We Have Worked With</h2>
      <?php crest_proof_logos( crest_reviewed_companies() ); ?>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEYORS AND CONSTRUCTION PROJECT MANAGERS IN KENYA, SUPPORTING YOUR PROJECTS FROM CONCEPT TO COMPLETION
       On White: the title on two lines (the second in Teal Dark); the photo (whole, staying in view on desktop; crest_about_images() in
       functions.php) beside the seven paragraphs, "You don't have to manage these pressures..." picked out as the turning point in the
       heading font with a Teal bar; then a Deep panel with the Lime button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-concept" aria-labelledby="au-concept-title">
    <div class="os-wrap">
      <h2 class="os-title os-title--two" id="au-concept-title">Quantity Surveyors and Construction Project Managers in Kenya, <span>Supporting Your Projects from Concept to Completion</span></h2>
      <div class="au-row">
        <figure class="au-photo"><img src="<?php echo esc_url( crest_about_images()['concept'] ); ?>" alt="A construction project manager in Kenya explaining a plot blueprint to a client" loading="lazy" decoding="async"></figure>
        <div class="os-copy">
          <p>At Crest Cost Consultants, we understand how much is riding on a construction project. Months of planning, significant financial commitments and ambitious designs all depend on decisions that must make sense both on paper and on site.</p>
          <p>Whether your architectural practice serves developers, businesses, institutions or Kenyans investing back home, keeping the design, budget and programme aligned is rarely straightforward. Unclear estimates, changing specifications, inconsistent contractor quotations and unexpected costs can put pressure on both the project and your relationship with the client.</p>
          <p>And when cost decisions arrive too late, the options narrow. Redesign becomes more disruptive, savings become harder to identify, and delays can add further expense. Without clear records, explaining what changed and why becomes another challenge.</p>
          <p class="au-turn">You don't have to manage these pressures without dependable commercial support.</p>
          <p>At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we bring quantity surveying and project management together to help you test costs early, identify opportunities for savings without compromising quality or safety, coordinate project activities and keep expenditure and progress visible throughout delivery.</p>
          <p>Our team brings practical experience across <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">projects worth more than KES 10.34 billion</a>, spanning quantity surveying, contracting, site management, valuations and contract administration. We understand both the decisions made during design and the realities encountered during construction.</p>
          <p>From feasibility and cost planning to tendering, construction and final account, we help you make informed decisions, manage risks and understand where your money goes.</p>
        </div>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save without compromising quality or safety.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE FOUR FIGURES: the figures only from "Partnerships, Recognitions & Collaborations" (crest_proof_stats() in functions.php), the
       Deep panel on Paper, joined to the quotes below.
       ================================================================== -->
  <div class="pf-strip" id="au-figures">
    <div class="pf-wrap">
      <dl class="pf-stats">
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>
    </div>
  </div>

  <!-- ==================================================================
       SEE WHAT CLIENTS SAYS ABOUT QUANTITY SURVEY & CONSTRUCTION PROJECT MANAGEMENT SERVICES IN KENYA
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred, with the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Clients Says About <span>Quantity Survey &amp; Construction Project Management Services in Kenya</span></h2>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
      <p class="os-note">Venue case studies to follow.</p>
      <div class="os-ask">
        <p>You don’t have time to chase the budget and the programme, and you shouldn’t need to. Tell us what you’re building, and we’ll tell you where we’d start.</p>
        <div class="ph-actions">
          <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
          <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEYING AND CONSTRUCTION PROJECT MANAGEMENT ACROSS KENYA
       On White: the title on two lines (the second in Teal Dark); the two paragraphs in a readable column; then a Deep panel with the Lime
       button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-across" aria-labelledby="au-across-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="au-across-title">Quantity Surveying and Construction Project Management <span>Across Kenya</span></h2>
      <div class="os-copy">
        <p>Whether you're building in Kenya or investing from abroad, Crest Cost Consultants helps you understand your project's costs, identify potential savings and keep delivery on track.</p>
        <p><a href="https://crestcostconsultants.com/areas-we-serve/" style="color:#000 !important;text-decoration:underline !important;">From Nairobi to projects nationwide</a>, we support developers, architectural practices, businesses and <a href="https://crestcostconsultants.com/case/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">Kenyans in the diaspora with cost planning</a>, project management and construction oversight. Virtual consultations are available, with site visits arranged according to project needs.</p>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Quantity Surveying and Construction Project Management Across Kenya", before the services. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT TYPES OF CONSTRUCTION PROJECTS DOES CREST COST SUPPORT?
       On Paper: the title on two lines (the second in Teal Dark) and the two lines under it; then the three stages (before, during and after
       construction), each stage's name centred over its services. The sixteen services as white cards, three to a row with a short last row
       centred (two on tablets, one on phones), each with a line icon on a Deep square beside its name, the opening paragraph in Deep, the
       second paragraph, its five points under a fine line (a Teal tick beside each), then "Learn more" to that service's own page.
       The words are in $au_stages below; each card's page is found by its slug.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-services" aria-labelledby="au-services-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-services-title">What Types of Construction Projects <span>Does Crest Cost Support?</span></h2>
        <p class="os-sub">Crest Cost Consultants provides <a href="https://crestcostconsultants.com/services/" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and project management services</a> for developers, architectural practices, engineering firms, businesses, government, NGOs, and institutions.</p>
        <p class="os-sub">We support projects from feasibility and cost planning to tendering, construction oversight and final accounts. Our services help control costs, identify savings without compromising quality or safety, manage programme risks and keep project expenditure accountable.</p>
      </div>
      <?php
      $au_svc_url = function ( $slug ) { $page = get_page_by_path( $slug ); return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' ); }; // each service's own page
      // the services by stage: name, its page's slug, its icon (the inside of a 24 x 24 line drawing), the opening line, the paragraph, the five points
      $au_stages = array(
        'Before construction' => array(
          array(
            'name'   => 'Project Feasibility Study Services',
            'slug'   => 'project-feasibility-study-in-kenya',
            'icon'   => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h8"/>',
            'lead'   => 'Before you commit land, equity or a loan, find out whether the project works financially.',
            'text'   => 'We test your brief against realistic costs and funding, so you know the capital you will need, and when, before design decisions become expensive to change.',
            'points' => array( 'Feasibility assessment and preliminary budget', 'Capital requirement and cash-flow forecast', 'Cost plan by element of work', 'Funding and affordability checks', 'Key assumptions, risks and next steps' ),
          ),
          array(
            'name'   => 'Project Scope & Requirements Planning',
            'slug'   => 'project-scope-planning-in-kenya',
            'icon'   => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 10h6M9 14h6M9 18h4"/>',
            'lead'   => 'Costs drift when nobody has written down what the project is meant to include.',
            'text'   => 'We turn your brief into a clear scope and set out who to appoint first and what each professional is responsible for, so everyone prices and designs the same project.',
            'points' => array( 'Project brief and scope definition', 'Areas, finish level and services schedule', 'Inclusions, exclusions and budget limits', 'Appointment sequence for the design team and contractor', 'Roles and responsibilities of each professional' ),
          ),
          array(
            'name'   => 'Project Planning & Budgeting Services',
            'slug'   => 'project-planning-and-budgeting-in-kenya',
            'icon'   => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
            'lead'   => 'A reliable budget starts with properly measured work and rates that reflect today\'s market, not last year\'s.',
            'text'   => 'We prepare Bills of Quantities, check quotations you already hold and look for savings that keep the function and the finish, so you do not commit money against an untested number.',
            'points' => array( 'Bills of Quantities (BOQs) from your drawings', 'Rate checks against current market prices', 'Review of quotations for omissions and padded rates', 'Value-engineering options that protect function and finish', 'Budget with stated assumptions and allowances' ),
          ),
          array(
            'name'   => 'Project Risk Assessment & Management',
            'slug'   => 'project-risk-assessment-in-kenya',
            'icon'   => '<path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/>',
            'lead'   => 'Price rises, unclear drawings and payment delays can push a project over budget before work reaches the site.',
            'text'   => 'We identify the main risks early, rate them, build allowances into the budget where that makes sense and assign each one to someone to watch.',
            'points' => array( 'Risk identification and rating', 'Budget allowances and contingencies', 'Price-escalation and supply risks', 'Approvals, design and contractor-capacity risks', 'Risk register with named owners' ),
          ),
          array(
            'name'   => 'Contractor Selection & Tender Management',
            'slug'   => 'contractor-selection-and-tender-management-in-kenya',
            'icon'   => '<path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6M9 21h6"/>',
            'lead'   => 'Contractor prices are hard to compare when bidders price different scopes or leave important work out.',
            'text'   => 'We invite competitive quotations, compare them item by item, check each bidder’s registration and previous work, and negotiate rates on your behalf.',
            'points' => array( 'Tender documentation and invitations', 'Item-by-item bid comparison', 'Review of exclusions and qualifications', 'Checks on registration and previous work', 'Rate negotiation and written recommendation' ),
          ),
        ),
        'During construction' => array(
          array(
            'name'   => 'Construction Project Management',
            'slug'   => 'construction-project-management-in-kenya',
            'icon'   => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 2v4M16 2v4M7 13h6M7 16h9"/>',
            'lead'   => 'A project needs more than a budget. Programme, people, decisions and payments must work together.',
            'text'   => 'We manage the project on your behalf from the moment the contractor is on site, coordinating the team and reporting on progress against both the programme and the budget.',
            'points' => array( 'Programme and milestone agreement', 'Coordination of architect, engineer and contractor', 'Handling of instructions and variations', 'Regular written reporting', 'Early identification of problems' ),
          ),
          array(
            'name'   => 'Project Monitoring & Progress Reporting',
            'slug'   => 'project-monitoring-and-progress-reporting-in-kenya',
            'icon'   => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
            'lead'   => 'If you cannot be on site, you still need to see what has been built and what it has cost.',
            'text'   => 'We inspect the site at key stages and send written progress and cost reports with dated photos you can read on your phone.',
            'points' => array( 'Inspections of foundations, reinforcement, materials and workmanship', 'Written progress and cost reports', 'Dated site photographs', 'Progress compared with the programme', 'Cost to date and amounts due next' ),
          ),
          array(
            'name'   => 'Project Cost Control & Budget Management',
            'slug'   => 'project-cost-control-in-kenya',
            'icon'   => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>',
            'lead'   => 'Without consistent cost reporting, it is hard to know what has been spent, what is committed and where the final cost is heading.',
            'text'   => 'We compare spending with the approved budget each month, check payment requests against the work completed and record every variation against the original budget.',
            'points' => array( 'Monthly budget-to-actual tracking', 'Final-cost forecasts', 'Checks on payment requests against work done', 'Variation and commitment registers', 'Cost reports and budget updates' ),
          ),
          array(
            'name'   => 'Project Scheduling & Resource Management',
            'slug'   => 'project-scheduling-and-resource-management-in-kenya',
            'icon'   => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
            'lead'   => 'Delay costs money as well as time, and the first signs usually show in the programme.',
            'text'   => 'We build the programme with the contractor, plan labour, plant and long-delivery materials, and track progress every week so slippage is flagged early.',
            'points' => array( 'Construction programme and key milestones', 'Labour and plant requirements', 'Lead times for long-delivery materials', 'Weekly progress tracking', 'Slippage alerts and recovery options' ),
          ),
          array(
            'name'   => 'Project Risk, Issue & Change Management',
            'slug'   => 'project-risk-and-change-management-in-kenya',
            'icon'   => '<path d="M20 11a8 8 0 0 0-14.6-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16M20 20v-4h-4"/>',
            'lead'   => 'Things change on every build, and each change affects cost, time or both.',
            'text'   => 'We log risks, issues and change requests, price each one and obtain your written approval before the work goes ahead. Where a project is already stalled or over budget, we audit the records to establish where you stand.',
            'points' => array( 'Risk and issue logs', 'Change-request pricing and approval records', 'Design revision and instruction tracking', 'Review of records, quantities and contract on troubled projects', 'Findings and options for what to do next' ),
          ),
          array(
            'name'   => 'Stakeholder Management & Communication',
            'slug'   => 'project-stakeholder-management-in-kenya',
            'icon'   => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2A5 5 0 0 1 21 19"/>',
            'lead'   => 'When the architect, engineer, contractor and bank each hear a different version of events, decisions slow down.',
            'text'   => 'We set meeting routines and one reporting format, and confirm decisions in writing, so everyone works from the same facts.',
            'points' => array( 'Meeting schedule and minutes', 'Single reporting format for all parties', 'Written confirmation of decisions', 'Action and decision tracking', 'Clear communication channels for each party' ),
          ),
        ),
        'After construction' => array(
          array(
            'name'   => 'Project Closeout & Handover Services',
            'slug'   => 'project-closeout-and-handover-in-kenya',
            'icon'   => '<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3M14 9l2 2"/>',
            'lead'   => 'A building can look finished while sign-off is still open.',
            'text'   => 'We support completion, snagging and the defects period, so faults are recorded and put right by the contractor before you take the keys or let the property.',
            'points' => array( 'Completion inspections', 'Snagging lists with photographs', 'Defects period monitoring', 'Follow-up on rectification', 'Dated handover record' ),
          ),
          array(
            'name'   => 'Project Completion & Contract Closure',
            'slug'   => 'project-completion-and-contract-closure-in-kenya',
            'icon'   => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/>',
            'lead'   => 'A project is not closed when the keys change hands. Contract obligations stay open until each one is settled.',
            'text'   => 'We confirm the work matches the contract, record the completion certificate, manage retention and settle outstanding claims.',
            'points' => array( 'Completion certificate records', 'Retention release or holding', 'Settlement of outstanding claims', 'Confirmation of contractual obligations', 'Contract closure statement' ),
          ),
          array(
            'name'   => 'Project Financial Reconciliation & Final Reporting',
            'slug'   => 'project-financial-reconciliation-in-kenya',
            'icon'   => '<path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0zM18 7l-3 7a3 3 0 0 0 6 0z"/>',
            'lead'   => 'A building can look finished while the money is still unsettled.',
            'text'   => 'We reconcile the final account, the agreed total owed to the contractor, so every variation is accounted for, then report the approved budget against what was paid and what the project cost.',
            'points' => array( 'Final-account preparation and review', 'Variation reconciliation', 'Budget-to-final-cost comparison', 'Payments made and amounts outstanding', 'Written final report' ),
          ),
          array(
            'name'   => 'Post-Project Review & Lessons Learned',
            'slug'   => 'post-project-review-in-kenya',
            'icon'   => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M8 10.5h5"/>',
            'lead'   => 'Every project shows where the budget held and where it did not.',
            'text'   => 'We compare final cost and programme with the plan, explain the differences and record what worked and what did not, so the next budget starts from evidence.',
            'points' => array( 'Cost and programme comparison with the plan', 'Explanation of significant differences', 'Record of what worked and what did not', 'Recommendations for future projects', 'Figures kept for future budgets' ),
          ),
          array(
            'name'   => 'Project Documentation & Records Management',
            'slug'   => 'project-documentation-and-records-in-kenya',
            'icon'   => '<path d="M3 6a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 10h18"/>',
            'lead'   => 'When you sell, let, refinance or face a dispute, the evidence has to be on hand.',
            'text'   => 'We collect and organise project documents into one file, so nobody has to search old emails and phone messages.',
            'points' => array( 'Drawings and as-built drawings', 'Certificates and completion records', 'Variation and payment records', 'Warranties and handover documents', 'Single organised project file' ),
          ),
        ),
      );
      $au_tick = '<span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>';
      ?>
      <?php foreach ( $au_stages as $au_stage => $au_cards ) : ?>
      <div class="au-stage">
        <h3 class="au-stage__name"><?php echo esc_html( $au_stage ); ?></h3>
        <div class="au-svcs">
          <?php foreach ( $au_cards as $au_card ) : ?>
          <article class="au-svc">
            <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><?php echo $au_card['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- a fixed drawing ?></svg></span><h4 class="au-svc__name"><?php echo esc_html( $au_card['name'] ); ?></h4></div>
            <p class="au-svc__lead"><?php echo esc_html( $au_card['lead'] ); ?></p>
            <p><?php echo esc_html( $au_card['text'] ); ?></p>
            <ul class="au-svc__list">
              <?php foreach ( $au_card['points'] as $au_point ) : ?>
              <li><?php echo $au_tick; // phpcs:ignore WordPress.Security.EscapeOutput -- a fixed drawing ?><span><?php echo esc_html( $au_point ); ?></span></li>
              <?php endforeach; ?>
            </ul>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $au_svc_url( $au_card['slug'] ) ); ?>">Learn more<span class="pm-sr"> about <?php echo esc_html( $au_card['name'] ); ?></span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ==================================================================
       HOW TO CHOOSE RELIABLE QUANTITY SURVEYORS AND PROJECT MANAGERS IN KENYA
       The numbered rows on Deep, as on the Diaspora, Developers and Areas We Serve pages (it shares their styles, #crest-edge): the title
       centred on two lines (the second in Teal), the opening paragraph in a readable column, the eight points as numbered rows (rows 04-08
       folded away behind the Lime "Show More" button, as on the Contractors page; script.js); then "Accreditations, memberships &
       recognitions" (the accreditations only from "Partnerships, Recognitions & Collaborations", crest_accreditation_logos() in
       functions.php); then the booking panel (the Our Story page's, here outlined on the Deep band) with the Lime button (it opens the
       booking pop-up) and its line.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">How to Choose Reliable Quantity Surveyors <span>and Project Managers in Kenya</span></h2>
      </div>
      <div class="eg-intro">
        <p>Choosing the right team can protect your investment from unnecessary costs, poor coordination and budget overruns. At <a href="https://crestcostconsultants.com/our-story/" style="color:#fff !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we combine quantity surveying and project management to help you control costs without compromising quality, security or safety.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Honest Project Assessments</h3>
            <div class="eg-body">
              <p>We assess your budget, design and project risks early, helping you understand the likely cost and where savings are possible.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Guaranteed Cost Savings</h3>
            <div class="eg-body">
              <p>We guarantee 7–10% project cost savings when engaged from the start, without compromising quality, security or safety. In our experience, projects where we become involved only after the contractor is on site commonly overspend by at least 25%.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Clear and Transparent Fees</h3>
            <div class="eg-body">
              <p>We define our scope, deliverables and fees upfront, helping you budget for professional services and avoid unexpected costs.</p>
            </div>
          </li>
      </ol>
      <!-- rows 04-08: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="4">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Consistent Communication</h3>
            <div class="eg-body">
              <p>We keep you informed about expenditure, progress, programme risks and decisions that could affect your budget.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">Experience You Can Examine</h3>
            <div class="eg-body">
              <p>Our team has worked on projects worth more than KES 10.34 billion, across quantity surveying, contracting, site management, project management and contract administration.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">Practical, Client-Focused Advice</h3>
            <div class="eg-body">
              <p>We identify unnecessary costs, challenge questionable rates and compare alternatives without compromising essential quality, safety or performance.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Integrated Cost and Project Management</h3>
            <div class="eg-body">
              <p>We bring budgets, programmes, coordination and progress into one picture, helping you manage the project from feasibility to final account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">08</span>
            <h3 class="eg-name">Support from Feasibility to Final Account</h3>
            <div class="eg-body">
              <p>We help you understand what your project will cost, where you could save and how to keep expenditure under control as work progresses.</p>
            </div>
          </li>
      </ol>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
      <div class="pf-strip" id="au-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       CONTACT CREST COST CONSULTANTS TODAY
       The same design as "Contact Crest Cost Consultants Today" on the Areas We Serve page (it shares its styles, #aw-contact): on White, the
       title and its two lines; the four ways to reach us as link cards (call, WhatsApp, email, the office in Google Maps); then the Deep
       panel with the Lime button (it opens the booking pop-up). The phone number, email address and office map come from functions.php
       (CREST_PHONE, CREST_EMAIL, CREST_MAP_URL).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-contact" aria-labelledby="aw-contact-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="aw-contact-title">Contact Crest Cost Consultants <span>Today</span></h2>
        <p class="os-sub">Book a Project Feasibility Consultation to find out how much your project will cost and where you could save without compromising quality or safety. Nairobi consultations are free and carry no obligation.</p>
        <p class="os-sub">To <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">contact us</a>, you can call us, chat with us on WhatsApp, send us an email or visit our Nairobi office to discuss your project.</p>
      </div>
      <div class="aw-ways">
        <a class="aw-way" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg></span><span class="aw-way__name">Call Us</span><span class="aw-way__val"><span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', CREST_PHONE ) ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/></svg></span><span class="aw-way__name">Chat With Us</span><span class="aw-way__val">WhatsApp <span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="aw-way__name">Email Us</span><span class="aw-way__val"><?php echo str_replace( '@', '@<wbr>', esc_html( CREST_EMAIL ) ); ?></span></a>
        <a class="aw-way" href="<?php echo esc_url( CREST_MAP_URL ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span class="aw-way__name">Visit Our Office</span><span class="aw-way__val">Royal Offices, 4th Floor, Room 49, Mogotio</span><span class="aw-way__note">Parking is available. Virtual consultations can also be arranged.</span></a>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Contact Crest Cost Consultants Today", before the team. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       OUR QUANTITY SURVEYING AND PROJECT MANAGEMENT TEAM IN KENYA
       On Paper: the title on two lines (the second in Teal Dark) and the opening line under it; the four paragraphs beside the team photo
       (whole, on the right; crest_about_images() in functions.php); then the Deep booking panel. Tablets and phones: the photo first.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-team" aria-labelledby="au-team-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-team-title">Our Quantity Surveying and Project Management <span>Team in Kenya</span></h2>
        <p class="os-sub">Choosing the right construction consultants can make a significant difference to your project's cost, quality and delivery.</p>
      </div>
      <div class="au-team">
        <div class="os-copy">
          <p>At Crest Cost Consultants, we combine quantity surveying, contracting and site-management experience to help you make informed decisions, control expenditure and identify savings without compromising quality, security or safety.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion, bringing practical insight into construction costs, valuations, contract administration and project delivery.</p>
          <p>We keep you informed through clear cost reports, progress updates and documented decisions, so you understand where your money goes, what needs attention and how changes affect your budget and programme.</p>
          <p>From feasibility to final account, we work alongside you to protect your investment and keep your project commercially grounded.</p>
        </div>
        <figure class="au-photo"><img src="<?php echo esc_url( crest_about_images()['team'] ); ?>" alt="A group of quantity surveyors in Kenya collaborating on a building design" loading="lazy" decoding="async"></figure>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       STEPHEN MWANGI | FOUNDER & LEAD QUANTITY SURVEYOR
       On White: the name, then "Founder & Lead Quantity Surveyor" on its own line in Teal Dark (the " | " between them is kept for search
       engines and screen readers, not shown); the opening paragraph under it. "Professional Credentials & Continuing Development" as a
       heading over five cards, three then two (centred): each with its logo on a white tile (the accreditation logos in
       crest_accreditation_logos() in functions.php; the scales of justice for arbitration), its name and its words. The credentials still being worked
       towards have a dashed outline, as on the home page's accreditations. Then the closing paragraph, centred, a short Teal bar above it.
       The RICS and PMP links are set in CREST_RICS_URL and CREST_PMP_URL in functions.php.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-founder" aria-labelledby="au-founder-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-founder-title">Stephen Mwangi<span class="au-pipe"> | </span><span>Founder &amp; Lead Quantity Surveyor</span></h2>
        <p class="os-sub">Stephen Mwangi founded Crest Cost Consultants to bring greater financial integrity and accuracy to construction. He holds a Bachelor’s degree in Quantity Surveying, graduating with Second Class Upper honours, and combines professional training with practical experience in quantity surveying, cost management, project management and site management.</p>
      </div>
      <h3 class="au-cred__head">Professional Credentials &amp; Continuing Development</h3>
      <div class="au-creds">
        <article class="au-cred">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['BORAQS'] ); ?>" alt="BORAQS" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">BORAQS Registration</h4>
          <p>Stephen is registered with the Board of Registration of Architects and Quantity Surveyors (BORAQS), Kenya’s statutory regulator for the profession. This establishes his professional standing in <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">Kenya’s quantity surveying sector</a>.</p>
        </article>
        <article class="au-cred">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['IQSK'] ); ?>" alt="IQSK" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">IQSK Membership</h4>
          <p>As a member of the Institute of Quantity Surveyors of Kenya (IQSK), he maintains a connection to the country’s professional quantity surveying community.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['RICS'] ); ?>" alt="RICS" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">Working Towards RICS Membership</h4>
          <p>The Royal Institution of Chartered Surveyors (RICS) sets internationally recognised professional standards. Its assessment framework covers technical competence and professional conduct, strengthening the standards Stephen is working towards in cost planning, procurement and commercial management. <a href="<?php echo esc_url( CREST_RICS_URL ); ?>" target="_blank" rel="noopener">Learn about RICS membership</a>.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['PMP'] ); ?>" alt="PMP" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">Working Towards PMP Certification</h4>
          <p>The Project Management Professional (PMP) certification from the Project Management Institute (PMI) assesses project leadership, including the management of people, processes and priorities. This complements Crest Cost’s integrated approach to cost control and project delivery. <a href="<?php echo esc_url( CREST_PMP_URL ); ?>" target="_blank" rel="noopener">Learn about PMP certification</a>.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><span class="au-cred__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0zM18 7l-3 7a3 3 0 0 0 6 0z"/></svg></span></div>
          <h4 class="au-cred__name">Working on Training in Arbitration</h4>
          <p>Stephen also intends to pursue arbitration training or certification to deepen his understanding of construction disputes involving valuations, variations, claims and final accounts.</p>
        </article>
      </div>
      <p class="au-cred__close">These professional-development goals reflect a consistent ambition: to combine accurate cost advice, practical construction knowledge and stronger project management to help clients make better-informed decisions and protect their investments.</p>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the founder, before "How Crest Cost Helps You Protect Your Project Budget". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       HOW CREST COST HELPS YOU PROTECT YOUR PROJECT BUDGET
       On Paper: the title on two lines (the second in Teal Dark); the paragraphs in a readable column, the guarantee on a Deep panel
       between them, its figure in Lime.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-budget" aria-labelledby="au-budget-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="au-budget-title">How Crest Cost Helps You <span>Protect Your Project Budget</span></h2>
      <div class="os-copy">
        <p>At Crest Cost Consultants, we combine quantity surveying and project management to help architectural practices keep costs, design and programme aligned from feasibility to final account.</p>
        <p>Early involvement matters. Once design decisions are fixed or construction begins, opportunities to avoid unnecessary costs become harder to capture. We help you test costs early, compare alternatives and identify risks before they become expensive changes.</p>
        <p class="au-guarantee">We guarantee <strong>7–10% project cost savings</strong> when engaged from the start, without compromising quality, security or safety.</p>
        <p>We also believe in clear professional fees, defined deliverables and transparent cost reporting, so you know what our services cover and where your project stands.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       PARTNERSHIPS, RECOGNITIONS & COLLABORATIONS: the company logos, the key figures and the accreditations, as on the home page
       (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), under this page's own title.
       ================================================================== -->
  <section id="crest-proof" aria-labelledby="crest-proof-title">
    <!-- the measuring-rule strip along its top -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <h2 class="pf-title" id="crest-proof-title">Partnerships, Recognitions <span>&amp; Collaborations</span></h2>
      <div data-reveal>
        <h3 class="pf-head">Companies We Have Worked With</h3>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>

      <dl class="pf-stats" data-reveal>
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>

      <div data-reveal>
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHERE WE BEGAN
       The same design as "Where We Began" on the Our Story page (it shares its styles, #os-began): on Paper, the title, its first sentence
       as the line under it; then the photo (whole, staying in view on desktop; crest_our_story_images() in functions.php) beside the
       story, read down a Teal line with a dot at each step; "That experience showed him..." as the turn in the story, in Teal Dark.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-began" aria-labelledby="os-began-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-began-title">Where <span>We Began</span></h2>
        <p class="os-sub">Crest Cost Consultants grew from a simple belief: construction money deserves careful scrutiny.</p>
      </div>
      <div class="ob-row">
        <figure class="ob-photo"><img src="<?php echo esc_url( crest_our_story_images()['began'] ); ?>" alt="A Kenyan quantity surveyor and a commercial building client reviewing plans on site" loading="lazy" decoding="async"></figure>
        <ol class="ob-steps">
          <li><p>Around 2018, founder Stephen Mwangi began practising quantity surveying, inspired in part by a close family member. One early assignment involved preparing a Bill of Quantities for a client seeking bank financing to build commercial premises. The client secured the funding, completed the project and later returned to thank him.</p></li>
          <li class="ob-turn"><p>That experience showed him what accurate cost advice could make possible.</p></li>
          <li><p>His subsequent work took him across contractor-side quantity surveying, the Equity Bank headquarters project in Upper Hill, site management and quantity surveying at Absa Bank Kenya PLC Rongai branch, and a stalled Rubis Energy Kenya petrol-station project where he spent months dealing with construction realities firsthand.</p></li>
          <li><p>These experiences shaped the thinking behind Crest Cost Consultants: combine financial integrity, uncompromising accuracy and practical construction experience to help clients protect their investments.</p></li>
          <li><p>Today, we bring quantity surveying and project management together to help clients understand what their projects should cost, control expenditure and make informed decisions from feasibility to final account.</p></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHERE WE'RE GOING
       A Deep band, as "Our Growth" on the Our Story page: the title centred ("We're Going" in Teal), the paragraph in a readable column,
       the measuring scale along its foot.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="au-going" aria-labelledby="au-going-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="au-going-title">Where <span>We’re Going</span></h2>
      <div class="os-copy">
        <p>We’re building a technology-driven, AI-focused practice that makes quantity surveying and project management more accurate, efficient and insightful, without compromising the professional principles and human judgement that protect our clients. We’re also working towards more environmentally conscious cost planning, considering construction’s wider footprint, from raw-material extraction and embodied carbon to resource use and forest loss, and exploring greener alternatives where practical. Beyond individual projects, we aim to lead through shared knowledge, mentorship and community, nurturing the next generation of construction professionals to think beyond profits and consider their responsibility to people, communities and the planet.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), all nine of them, after "Where We're Going", closing the page: on Paper under the Deep band, the cards on White.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources</h2>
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
