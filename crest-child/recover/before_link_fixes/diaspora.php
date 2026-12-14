<?php
/**
 * Diaspora page (/diaspora/).
 * Used automatically for the page whose URL slug is "diaspora" (see crest_child_page_files() in functions.php).
 *
 * The first sections are copies of the home page's (front.php): the hero, then "Companies We Have Worked With", the key figures
 * and "Accreditations, memberships & recognitions". Then this page's own "Reputable Project Managers for Kenyans Building from Abroad"
 * and "Quantity Surveyors for Kenyans Building from Abroad Who Understand How Projects Back Home Go Wrong",
 * "Project Management Services for Kenyans Building from Abroad", "What Kenyans Say About Building With a QS on Their Side"
 * "Talk to Us from Wherever You Live" (in the design of the home page's consultation section, #crest-consult)
 * "Why Kenyans Abroad Can Trust Our Project Management Services" (in the design of the home page's #crest-trust)
 * "What Makes Us Different To Other Quantity Surveyors Who Serve Diaspora Clients" (numbered rows on a Deep band, #crest-edge)
 * "Looking for a Project Manager in Kenya Who Protects Your Money While You Build from Abroad?" (in the design of the home page's #crest-fit),
 * the client quotes again, and "Choosing a Quantity Surveyor in Kenya When You Live Abroad? Compare Your Options Before You Send Money"
 * (in the design of the home page's #crest-compare) and "Project Managers in Kenya Who Help You Finish the House You Planned, Without the
 * Sleepless Nights" (in the design of the home page's #crest-win) and "A Quantity Surveyor in Kenya Who Treats Your Money as What It Is:
 * Years of Hard Work" (in the design of the home page's founder section, #crest-founder) and "Project Managers in Kenya Who Guarantee
 * Their Work, Even When You Build from Abroad" (in the design of the home page's #crest-guarantee), and the two promises, "And If
 * Things Still Go Wrong?" and "What You're Really Getting" (in the design of the home page's "The Guarantee Has Two Sides", #crest-sides),
 * and the questions Kenyans abroad ask (in the design of the home page's FAQ, #crest-faq). They share the home page's styles and scripts, and the same lists in
 * functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()),
 * so a logo or figure changed there changes here too. The hero's headline, line and points are this page's own.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Diaspora page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Kenyans Building from the Diaspora | Crest';
$crest_seo_desc  = 'Protect your hard-earned money with proven quantity surveyors for Kenyan building from abroad. Click to book FREE project cost review.';
$crest_seo_keys  = 'Quantity surveyors for Kenyans building from the diaspora,Quantity surveyors for Kenyans in the diaspora, Quantity surveyors for diaspora construction in Kenya, Quantity surveyors for Kenyans building in Kenya from abroad, Project managers for Kenyans building from the diaspora, Construction project management for diaspora clients, Building a house in Kenya from abroad, Construction cost management for Kenyans abroad, Diaspora construction project management in Kenya, Construction supervision for Kenyans in the diaspora, Quantity surveying services for diaspora investors';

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
      "@id": "https://crestcostconsultants.com/diaspora/#webpage",
      "url": "https://crestcostconsultants.com/diaspora/",
      "name": "Quantity Surveyors for Kenyans Building from the Diaspora | Crest",
      "headline": "Quantity Surveyors for Kenyans Building from the Diaspora",
      "description": "Building in Kenya from the diaspora? Protect your hard-earned money with expert quantity surveying and project management. Control costs and book your free project feasibility review.",
      "datePublished": "2026-11-30",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/diaspora/#diaspora-quantity-surveying-service"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/diaspora/#primaryimage"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/diaspora/#primaryimage"
      },
      "thumbnailUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/diaspora/#breadcrumb"
      },
      "inLanguage": "en-KE",
      "audience": {
        "@type": "PeopleAudience",
        "audienceType": "Kenyans living abroad who are building or investing in property in Kenya, including homeowners, investors, family groups and relatives managing construction projects on their behalf."
      },
      "potentialAction": [
        {
          "@type": "ReadAction",
          "target": [
            "https://crestcostconsultants.com/diaspora/"
          ]
        }
      ]
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/diaspora/#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png",
      "width": 1000,
      "height": 500,
      "caption": "A client following a Kenyan construction project remotely through video calls",
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/diaspora/#breadcrumb",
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
          "name": "Diaspora",
          "item": "https://crestcostconsultants.com/diaspora/"
        }
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://crestcostconsultants.com/#website",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants",
      "alternateName": "Crest Cost",
      "inLanguage": "en-KE",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "copyrightHolder": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "copyrightYear": 2026,
      "hasPart": [
        {
          "@id": "https://crestcostconsultants.com/diaspora/#webpage"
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
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management practice. We help property developers, homeowners, investors, businesses, contractors and organisations plan, procure, manage and control construction costs, programmes, contracts and project delivery. Our services include project feasibility and cost planning, Bills of Quantities, value engineering, procurement and tender management, project management, cost control, contract administration, forensic audit and claims support, final accounts, deliverable acceptance and project documentation. We serve construction projects throughout Kenya, including projects for Kenyan clients based abroad and international clients with construction interests in Kenya.",
      "foundingDate": "2018-04-13",
      "telephone": "+254700903141",
      "email": "info@crestcostconsultants.com",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "slogan": "Know the Cost. Challenge the Cost. Control the Cost. Protect the Investment.",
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
      "@id": "https://crestcostconsultants.com/diaspora/#diaspora-quantity-surveying-service",
      "name": "Quantity Surveying and Construction Project Management for Kenyans Building from the Diaspora",
      "description": "Independent quantity surveying and construction project management support for Kenyans living abroad who are building or investing in property in Kenya. The service helps clients establish project feasibility and budgets, plan funding, coordinate the project team, prepare or review Bills of Quantities and quotations, assess value-engineering options, select contractors, manage construction, verify staged payments and payment certificates against completed work, receive site progress and cost reports, investigate stalled or over-budget projects, and manage handover, defects and final accounts.",
      "serviceType": [
        "Project feasibility, budgeting and funding plans",
        "Project team set-up and professional coordination",
        "Bills of Quantities and contractor quotation review",
        "Value engineering and cost optimisation",
        "Contractor selection and tender management",
        "Construction project management and programme control",
        "Staged payment planning and payment certificate verification",
        "Site progress reporting and construction-stage checks",
        "Rescue reviews and forensic cost audits for stalled or over-budget projects",
        "Handover, defects management and final accounts"
      ],
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "audience": {
        "@type": "PeopleAudience",
        "audienceType": "Kenyans living abroad who are building or investing in property in Kenya, including homeowners, investors, family groups and relatives managing builds on their behalf."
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
<main id="content" class="crest-page crest-diaspora">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3">Kenyans</span></span> <span class="w"><span style="--i:4">Building</span></span></span> <span class="ln"><span class="w"><span style="--i:5">from</span></span> <span class="w"><span style="--i:6">the</span></span> <span class="w"><span style="--i:7" class="ch-key">Diaspora</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Quantity surveyors for Kenyans building from the diaspora or investing back home, whether you’re a homeowner, investor, family group or the relative managing the build on your behalf. We’re all about cost clarity, numbers that make sense, and a project you know is feasible before you send the next transfer.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average project-cost saving</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Your real cost before you send a shilling.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A QS on your side, not the contractor’s.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Staged payments tied to progress.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Site updates you can trust.</span></li>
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
       COMPANY LOGOS, KEY FIGURES AND ACCREDITATIONS (as on the home page; lists in functions.php:
       crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos())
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
       2. REPUTABLE PROJECT MANAGERS FOR KENYANS BUILDING FROM ABROAD
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Reputable Construction Project Managers <span>for Kenyans Building from Abroad</span></h2>
      <p class="ab-lead">If you’re looking for <strong>construction project managers for Kenyans building from abroad</strong>, whether you’re planning to build or already building, this is the most important message you’ll read before sending your next transfer.</p>

      <!-- the photo beside the opening paragraphs (crest_diaspora_image() in functions.php), as tall as the words on desktop -->
      <div class="ab-story">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_diaspora_image() ); ?>" alt="A construction journey from idea to completion, followed from abroad" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>Here is what our experience taught us: the biggest construction mistakes are made before the first brick is laid, and the biggest losses happen where the owner can’t see.</p>
          <p>You probably know the stories. A relative who built for years and got a half-finished shell. A fundi who disappeared after the foundation. A developer who collected deposits and stopped answering. Money sent home has been pilfered, sometimes backed by site photos that were fake. You aren’t being paranoid. You’re being sensible.</p>
          <p>The trouble is that you’re thousands of miles away and the people you ask for reassurance are the same people being paid. A photograph shows that a wall exists. It doesn’t show whether it was built to the drawings, whether it cost what you were told, or whether the payment you’re about to send is for work that was actually done.</p>
        </div>
      </div>

      <!-- the questions: a Deep panel, two columns, a Teal question mark beside each -->
      <div class="ab-qs">
        <p class="ab-qs__lead">So the questions pile up, usually after your shift, on your phone:</p>
        <ul class="ab-qs__list">
            <li><span class="ab-q" aria-hidden="true">?</span><span>How much will this house really cost?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Who do I hire first?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Is this quotation fair, or has it been padded?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Is this variation necessary, or is someone adding to my bill?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Does this payment request match what’s been built?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>How do I pay in stages without exposing myself?</span></li>
        </ul>
      </div>

      <div class="ab-body">
        <p>Without someone independent on the ground, those questions stay unanswered while the costs keep growing. And construction rarely turns expensive through one big mistake. It happens quietly: an inflated rate nobody challenged, a quantity left out of the Bill of Quantities, an extra that was never needed, a claim paid without checking the contract. Each looks small. Together they can turn your dream home into a financial burden, and your trust into regret.</p>
      </div>

      <p class="ab-pivot">This is where Crest Cost Consultants comes in.</p>

      <div class="ab-body">
        <p>We’re quantity surveyors who work for you, not the contractor. Before you commit, we put a real number on your project in a priced Bill of Quantities. During construction, we check rates, variations and payment certificates against the work actually done, so each release of money is justified. Through to the final account, you always know what’s been built, what it cost and what you owe.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEYORS FOR KENYANS BUILDING FROM ABROAD WHO UNDERSTAND HOW PROJECTS BACK HOME GO WRONG
       The title on Paper; the problem as two halves of the page (as in "One Underlying Concern" on the home page): the opening words and the
       question on Paper, the two paragraphs on Teal Dark; the four mechanisms on Deep, four across; then a photo beside the closing paragraphs.
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Survey Firm for Kenyans Building from Abroad <span>Who Understand How Projects Back Home Go Wrong</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may already have a number. A quote from a fundi, an estimate from a relative, a contractor’s list of prices, or a figure from a developer’s brochure. It looked professional. It might even be right.</p>
        <p class="wr-ask">But from where you sit, how would you know?</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a number nobody has independently checked. A quote built on old rates for a house being built this year leaves you budgeting for a market that no longer exists. A generic estimate misses your actual design, your location and your finishes. And when changes are agreed over a phone call or a WhatsApp message instead of being tracked against the original budget, nobody can explain where the money went, least of all you, from another country.</p>
        <p>The cost of this goes beyond overruns. Cost-cutting that ignores technical requirements can leave you with defects, delays and disputes, and a house that isn’t safe to retire in or rent out.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same names and icons as on the home page) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, your project is not a file, a template or a line in a spreadsheet.</span> We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We check every rate and compare quotations against what things actually cost now, so a price that has been padded gets challenged before you transfer a shilling.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual drawings, finishes, location and budget, so you know your real cost before you start, not after you’ve committed funds.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record every variation against the original budget, verify quantities and check each payment request against the work completed. You release money for work that was done, and the trail shows you where it went.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> We have worked on sites ourselves. We use that to spot cost leaks and excuses, and to make sure no saving ever comes from removing a structural requirement or lowering the quality you specified.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them (crest_diaspora_close_image() in functions.php) -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_diaspora_close_image() ); ?>" alt="A quantity surveyor in Kenya walking a client through their project cost" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>This reflects what our clients tell us they value: honest advice, accurate numbers, protection from unnecessary spending and the peace of mind of understanding their project financially. As one client put it, <span class="wr-q">“he calmed my mind.”</span></p>
          <p>We’ve <a href="https://crestcostconsultants.com/case-studies/" style="color:#000000!important;text-decoration:underline;text-decoration-color:#000000;text-decoration-thickness:1.5px;text-underline-offset:3px;font-weight:700;">served 50+ clients</a>, including <strong>KES 300 million</strong> in residential projects, from bungalows to mansions. That’s the experience behind our <strong>7%-10% average project-cost saving</strong>, and behind our guarantee of accountability: we account for every coin, and we carry professional indemnity insurance.</p>
          <p class="wr-last"><strong>The difference is simple.</strong> We don’t just calculate what your house might cost. We check the assumptions, track the changes and challenge the costs that deserve to be questioned, so you can build from abroad and know where your money went.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Homepage Results at a Glance: Cost & Value: Feasibility to Tender, placed immediately before the first content CTA. -->
  <?php crest_results( 1, 'white' ); ?>

  <!-- Call to action: the same Teal Dark band used on the home page. -->
  <div id="crest-intro"><div class="in-wrap"><div class="in-cta" data-reveal>
          <div class="in-cta__copy">
            <h2 class="in-cta__title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="in-cta__points">
              <li><span class="in-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Free Consultation with a technical expert</span></li>
              <li><span class="in-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Early-stage estimate showing costs</span></li>
            </ul>
          </div>
          <div class="in-cta__actions">
            <a class="in-cta__btn" href="#crest-form">Book Free Project Cost Review</a>
            <a class="in-cta__btn in-cta__btn--ghost" href="mailto:info@crestcostconsultants.com">Hire Us</a>
          </div>
        </div></div></div>

  <!-- ==================================================================
       4. PROJECT MANAGEMENT SERVICES FOR KENYANS BUILDING FROM ABROAD
       Laid out like the Services section on the home page: each stage's name on a Deep panel that stays in view, its services as
       numbered cards beside it.
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
</div>
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Construction Project Management Services <span>for Kenyans Building from Abroad</span></h2>
        <p class="pm-sub">Every stage of your build is a moment when money leaves your account. <a href="https://crestcostconsultants.com/services" style="color:#000000!important;text-decoration:underline;text-decoration-color:#000000;text-decoration-thickness:1.5px;text-underline-offset:3px;">Our quantity survey services</a> in Kenya help you make sure each one is justified.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project feasibility study services</h4>
            <p>Before you buy materials or sign with anyone, we establish whether the project works financially. We prepare a preliminary budget and cost plan for your plot, your design and your finish level, and a cash-flow forecast showing how much you will need to send and when. You know the real capital requirement before the project starts costing you money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-feasibility-study-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-feasibility-study-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project feasibility study services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project scope and requirements planning</h4>
            <p>Most first-time builders don’t know where to begin, and costs drift when nobody has written down what the project is meant to include. We turn your brief into a clear scope: the rooms and areas, the finish level, the services, and what is in the budget and what is not. We also take you through the sequence of who to hire first (architect, engineer, QS, contractor) and what each one is responsible for, so no gaps open up between professionals. You start with a clear structure and aren’t piecing it together from advice on WhatsApp.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-scope-planning-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-scope-planning-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project scope and requirements planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project planning and budgeting services</h4>
            <p>We prepare a Bill of Quantities (BOQ) from your drawings, with rates checked against current market prices. If you already hold a quote from a contractor, a fundi or a developer, we check it for omissions, wrong quantities and padded rates. We then look for alternative materials, methods and details that deliver the same function and look at a lower cost, and we remove scope that doesn’t earn its price. Savings never come from weakening structural requirements. You never send money against a number that hasn’t been independently tested, and the finish you imagined stays.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-planning-and-budgeting-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-planning-and-budgeting-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project planning and budgeting services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project risk assessment and management</h4>
            <p>We identify the risks that could push a project over budget or behind programme: price rises, unclear drawings, ground and approvals, contractor capacity and payment delays. Each one is rated, given an allowance in the budget where that makes sense, and assigned to someone to watch. You see the exposure before you commit, not after the first overrun.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-risk-assessment-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-risk-assessment-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project risk assessment and management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor selection and tender management</h4>
            <p>We invite competitive quotations, compare them item by item, check each bidder’s registration and previous work, and negotiate rates on your behalf. We don’t accept the first number. You choose your contractor on evidence, not on a recommendation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'contractor-selection-and-tender-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/contractor-selection-and-tender-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Contractor selection and tender management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Construction project management</h4>
            <p>Once the contractor is on site, we manage the project on your behalf. We agree the programme and milestones, coordinate the architect, engineer and contractor, track progress against both the programme and the budget, handle instructions and variations, and report to you regularly. Problems surface early, while they are still cheap to fix. You have one accountable person running the build, wherever you are.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'construction-project-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/construction-project-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Construction project management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project monitoring and progress reporting</h4>
            <p>Our team inspects the site at the key stages, including foundations, reinforcement, materials and workmanship, and sends you a written progress and cost report with photos you can read on your phone. You see what is happening on site without flying home.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-monitoring-and-progress-reporting-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-monitoring-and-progress-reporting-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project monitoring and progress reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project cost control and budget management</h4>
            <p>Every month we compare what has been spent and committed against the approved budget, and we forecast the final cost. We set a payment schedule tied to construction milestones, then check every payment request against the work actually completed before you release anything. Variations are recorded against the original budget. You pay for work that has been done, and you can see where each shilling went.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-cost-control-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-cost-control-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project cost control and budget management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project scheduling and resource management</h4>
            <p>We build the programme with the contractor: the order of work, the lead times on long-delivery materials, and the labour and plant needed each month. We track it every week and flag slippage early, because delay costs money as well as time. You know whether the build will finish when you were told.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-scheduling-and-resource-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-scheduling-and-resource-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project scheduling and resource management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project risk, issue and change management</h4>
            <p>Things change on every build: a design revision, a late delivery, a new instruction. We log each risk, issue and change request, price it, and get your written approval before the work goes ahead. You decide on changes with the cost in front of you.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-risk-and-change-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-risk-and-change-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project risk, issue and change management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card pm-card--note">
            <p>Sometimes a project is already in trouble when we are called: costs have jumped, a contractor has gone quiet, a claim has arrived, or a developer has stopped delivering. We examine the records, quantities, rates and contract to establish what happened, what was paid for, what is owed and what you can challenge. You get an independent position when the numbers have stopped making sense.</p>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Stakeholder management and communication</h4>
            <p>The architect, engineer, contractor, bank and co-investors all need information, and they often get different versions. We set meeting routines, one reporting format and clear channels, with decisions confirmed in writing. Everyone works from the same facts, and you are not the go-between.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-stakeholder-management-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-stakeholder-management-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Stakeholder management and communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project closeout and handover services</h4>
            <p>A house can look finished while the sign-off is still open. We support completion, snagging and the defects period, so problems are recorded and put right by the contractor before you take the keys or let the property. The project closes with the house ready to occupy or let.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-closeout-and-handover-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-closeout-and-handover-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project closeout and handover services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project completion and contract closure</h4>
            <p>A project is not closed when the keys change hands. We confirm the work matches the contract, record the completion certificate, release or hold retention as the contract requires, and settle any outstanding claims. You finish without loose ends that turn into disputes later.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-completion-and-contract-closure-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-completion-and-contract-closure-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project completion and contract closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project financial reconciliation and final reporting</h4>
            <p>A house can look finished while the money is still unsettled. We reconcile the final account so every variation is accounted for, then give you a final report comparing the approved budget, what was paid and what the project cost. The project closes with the numbers agreed.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-financial-reconciliation-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-financial-reconciliation-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project financial reconciliation and final reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Post-project review and lessons learned</h4>
            <p>When the project closes, we compare the final cost and programme with the plan, explain the differences and record what worked and what did not. You get the lessons in writing, so your next budget is more accurate, whether you build again or manage a portfolio.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'post-project-review-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/post-project-review-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Post-project review and lessons learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project documentation and records management</h4>
            <p>We collect and organise the drawings, as-built drawings, certificates, variation records, payment records and warranties into one file. If you sell, let, refinance or face a dispute, the evidence is on hand. You can find any document in minutes.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php $crest_service_page = get_page_by_path( 'project-documentation-and-records-in-kenya' ); $crest_service_url = $crest_service_page ? get_permalink( $crest_service_page ) : home_url( '/project-documentation-and-records-in-kenya/' ); echo esc_url( $crest_service_url ); ?>">Learn more<span class="pm-sr"> about Project documentation and records management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>
    </div>
</div>
  </section>

  <!-- ==================================================================
       5. WHAT KENYANS SAY ABOUT BUILDING WITH A QS ON THEIR SIDE
       The same design as "See What Our Clients Say" on the home page: one quote at a time, large, on a Deep panel;
       script.js adds the arrows and dots and moves on every few seconds (without it, all the quotes show in a list).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Kenyans Say About Building <span>With a QS on Their Side</span></h2>
        <p class="rv-sub">Hear it from people who had money and a big project on the line.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Honestly, I would have been scammed.”</p></blockquote><figcaption>Client, on what would have happened without a quantity surveyor</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He will manage your costs so you are not exploited by fundis, you do not waste your coins, and you do not buy unnecessary things.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Client</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       6. TALK TO US FROM WHEREVER YOU LIVE
       The same design as the home page's "Free, No-obligation Quantity Survey Consultation" (it shares its styles, #crest-consult):
       the title and where the office is; one white card with why we offer the review, the offer and what the session covers;
       then how it works in two columns of plain paragraphs, the call and WhatsApp in the Teal Dark panel in the last place.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap" id="consultation">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Talk to Us <span>from Wherever You Live</span></h2>
        <p class="cs-sub">Crest Cost Consultants is based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi with parking available for clients visiting the office. For clients who prefer not to travel, consultations can also be conducted virtually. It’s also friendly to people with disabilities.</p>
      </div>

      <div class="cs-card" data-reveal>
        <p class="cs-offer">We understand that you’re not paranoid for no reason. Around 4 million Kenyans live and work abroad, and the stories are common enough to make the news: construction money pilfered, sometimes backed by fake site photos, and <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000;text-decoration:underline;">diaspora investors</a> losing millions to rogue developers. Some have pooled their own money to finish a project the developer abandoned. Banks are often unwilling to fund diaspora builds, so the distrust runs both ways.</p>
        <p class="cs-offer cs-offer--key">That is why for a limited time, we’re offering a free, no-obligation project feasibility review with a qualified Quantity Surveyor, so you know where you stand before you commit to a contractor. It is free, with no obligation to hire us, and worth KES 60,000.</p>
        <p class="cs-offer">Whether you’re still choosing a plot, holding drawings, comparing quotes or already on site, the session starts from where you are. The earlier we speak, the more savings are still open, but we’ll give you a straight position at any stage.</p>
        <div class="cs-covers">
          <p class="cs-covers__lead">In a nutshell, the session covers:</p>
          <ul class="cs-list">
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>What your project should cost. A realistic range in shillings, and a straight answer when a number is off. A five-bedroom house in Karen, for example, is closer to KES 50 million than KES 20 million.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>How much you’ll need, and when. Month by month: what to raise, borrow or send from abroad, and when the return starts.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Where you are on the map of a build. The six stages, and which savings are still open before the design freezes.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>The three expensive mistakes made before the first brick.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Seven contractor moves that quietly add to your bill, and how to spot each one.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>Six checks that tie your money to the work that was designed.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>A one-page summary and our 13-Point Pre-Build Check, to take to every contractor meeting.</span></li>
          </ul>
        </div>
      </div>

      <div class="cs-how">
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p>You don’t need to be ready or have everything in order. Tell us briefly about your project and choose how you’d like to meet: virtually, at our office, or on site. Based abroad? Virtual works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice, and you don’t need to be here for one. If you have someone on the ground you trust, such as a relative, a friend or your architect, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video call, so we walk the site together while you see what we see and ask your questions live.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 8.5A1.5 1.5 0 0 1 4.5 7h2.8l1.7-2.5h6l1.7 2.5h2.8A1.5 1.5 0 0 1 21 8.5V18a1.5 1.5 0 0 1-1.5 1.5h-15A1.5 1.5 0 0 1 3 18z"/><circle cx="12" cy="13" r="3.5"/></svg></span><p>If you don’t have anyone, that’s no problem either. We’ll inspect the site ourselves, send you photos and a short written note, and talk you through what we found on a call. For sites outside Nairobi, we’ll coordinate any expenses with you upfront, including travel and accommodation.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>You’ll get it in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this session.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p>Not the only one deciding? Add the name and role of the other person on the form (a spouse, business partner, co-investor or family member). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
        <div class="cs-talk">
          <p>Want to talk before you submit?</p>
          <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903141</a> or chat with us now <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       7. WHY KENYANS ABROAD CAN TRUST OUR PROJECT MANAGEMENT SERVICES
       The same design as the home page's "Why Clients Trust Our Construction Project Management Services in Kenya" (it shares its
       styles, #crest-trust): the title centred, then the four paragraphs as cards in two rows, each with the home page's icon and
       short heading.
       ================================================================== -->
  <section id="crest-trust" aria-labelledby="crest-trust-title">
    <div class="tr-wrap">
      <h2 class="tr-title" id="crest-trust-title">Why Kenyans Abroad Can Trust Our <span>Construction Project Management Services</span></h2>
      <div class="tr-cards">
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 5C6.5 5 2.3 9.3 1 12c1.3 2.7 5.5 7 11 7s9.7-4.3 11-7c-1.3-2.7-5.5-7-11-7zm0 11a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm0-6a2 2 0 1 0 0 4 2 2 0 0 0 0-4z"/></svg></span>
          <h3 class="tr-name">We See Behind the Numbers</h3>
          <p>Everyone on your project can see one part of it. The architect sees the drawings. The contractor sees the work. The relative on site sees the people coming and going. But almost nobody is watching what matters most to you: is the money you send being turned into the house you planned?</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 3h6a2 2 0 0 1 2 2v1h3a2 2 0 0 1 2 2v4H2V8a2 2 0 0 1 2-2h3V5a2 2 0 0 1 2-2zm0 3h6V5H9zM2 14h8v1.5h4V14h8v5a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2z"/></svg></span>
          <h3 class="tr-name">Practical, Hands-On Experience</h3>
          <p>Crest Cost Consultants fills that gap. Our team has worked for contractors, managed sites and handled live projects, so we know how a bill is built and where it gets padded. We follow your project from the first budget to the last payment, which means we can see how one decision affects every other.</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 7a5 5 0 0 1 4.6 3h-2.3A3 3 0 1 0 9 15h1v2H9A5 5 0 0 1 9 7zm6 0a5 5 0 0 1 0 10h-1v-2h1a3 3 0 1 0-2.3-5h-2.3A5 5 0 0 1 15 7zm-7 4h8v2H8z"/></svg></span>
          <h3 class="tr-name">Every Decision Is Connected</h3>
          <p>That matters because building is a chain. The drawings decide the quantities. The quantities decide the quotes. The quotes decide your budget. Your budget decides how much you send and when. The builder’s pace decides the cost of time. Changes along the way decide the final bill. Every link ends in the same place: your bank account.</p>
        </article>
        <article class="tr-card">
          <span class="tr-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 2 4 5v6c0 5 3.4 9.4 8 11 4.6-1.6 8-6 8-11V5zm-1.2 14.2-3.6-3.6 1.4-1.4 2.2 2.2 4.8-4.8 1.4 1.4z"/></svg></span>
          <h3 class="tr-name">Your Money Under Scrutiny</h3>
          <p>So we don’t treat your project as paperwork. We treat it as your savings becoming a home, and we keep an eye on that conversion every step of the way.</p>
        </article>
      </div>
    </div>
  </section>



  <!-- ==================================================================
       8. WHAT MAKES US DIFFERENT TO OTHER QUANTITY SURVEYORS WHO SERVE DIASPORA CLIENTS
       On a Deep band, so it reads apart from the cards above: the title centred; the six points as numbered rows (a large outlined
       number, the point's name, then its words), fine lines between them; the six questions as small chips; then the closing,
       its heading on the left and the paragraphs on the right.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Makes Us Different To Other Quantity Surveyors <span>Who Serve Diaspora Clients</span></h2>
        <p class="eg-sub">Crest Cost Consultants is different because we treat your project as if it was our own. We don’t wait for the expensive problem to show itself.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Early-Cost Advantage</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, most of the big cost decisions are already made. We come in earlier, at the budget, design and tender stage, while there is still room to question what is being built, compare options and test prices. Clients who start with us from the beginning save 7%-10% on average.</p>
              <p>If you are already building, call us anyway. We will tell you honestly what can still be saved.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Cost-to-Site Reality</h3>
            <div class="eg-body">
              <p>A price can look fair on paper and make no sense on a real site. We have seen both sides. So you don’t get a consultant who only does sums. You get one who tells you whether the sums match what really happens on a Kenyan building site.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>When the builder says “we need extra”, most owners pay. We ask:</p>
              <ul class="eg-asks">
                <li>Why did this come up?</li>
                <li>Was it already in the original price?</li>
                <li>Do you really need it?</li>
                <li>Is the quantity right?</li>
                <li>Is the rate fair?</li>
                <li>Is it your cost or theirs?</li>
              </ul>
              <p>You stop treating every new cost as unavoidable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Coin Accuracy Standard</h3>
            <div class="eg-body">
              <p>Big overruns usually start as small mistakes nobody caught. We check and recheck every figure before it reaches you, because you are making decisions from far away and can’t walk the site to spot an error.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Client-Side Commercial Shield</h3>
            <div class="eg-body">
              <p>When you live abroad, you can end up depending on the builder’s word on what has been done and what you owe. We check the quantities, prices, payment requests, claims and variations ourselves. A second, independent opinion reaches you before your money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The End-to-End Control Chain</h3>
            <div class="eg-body">
              <p>Different professionals look after different pieces, and nobody holds the money picture together. We connect the budget, the Bill of Quantities, the tender, cost control, contract management, claims and the final account. You don’t have to ask five people what one decision means for your whole project.</p>
            </div>
          </li>
      </ol>
      <div class="eg-close">
        <h3 class="eg-close__head">The truth, even when it is uncomfortable</h3>
        <div class="eg-close__copy">
          <p>We would rather tell you something hard today than let you find out six months from now, from another country, when it is too late to fix. That means we question the builder’s rates, challenge unnecessary extras, check quantities, compare your budget against what has actually been spent and review every claim against the contract.</p>
          <p>Independent quantity surveying means making the real cost of building visible, not making the process look smooth.</p>
          <p class="eg-end">We question the numbers, control the costs and protect the money that makes your house possible.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR A PROJECT MANAGER IN KENYA WHO PROTECTS YOUR MONEY WHILE YOU BUILD FROM ABROAD?
       The same design as the home page's "Looking for Quantity Surveyors in Kenya Who Understand Your Project..." (it shares its
       styles and scroll motion, #crest-fit): seven views read down the page, each with its title centred above a photo and its words
       on a Paper panel overlapping the photo, sides alternating. The photos are set in crest_diaspora_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_diaspora_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Protects Your Money While You Build from Abroad?</span></h2>
        <p class="wk-sub">We’re not the right quantity surveyor for everyone. Here are the diaspora <a href="#crest-fit" style="color:#000;text-decoration:underline;">projects and sectors</a> we do our best work on, so you can see in a minute whether <a href="https://crestcostconsultants.com/" style="color:#000;text-decoration:underline;">Crest Cost Consultants</a> fits yours.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You own a plot and have no plan yet</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['plot'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have land, an idea and savings, but you don’t know who to hire first or what the house will cost. Everyone you ask gives a different number. We tell you the real cost before you spend, set out who to hire and in what order, and show you how much to send and when.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re already building and can’t see the site</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['building'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A relative, a fundi or a contractor is running things, and you get photos and requests for money. A photo shows that a wall exists. It doesn’t show whether the work matches the drawings or whether the payment is fair. We check each request against the work done, so you pay for progress, not promises.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re building with family</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['family'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Maybe you and your spouse, or you and your siblings, are paying from different accounts in different countries. Everyone needs the same clear picture of the budget, what has been spent and what comes next. We give you one set of numbers to share, so money doesn’t become the argument.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re building a home to retire in or to rent out</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['home'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Your house has a job: a safe place to land, or income every month. A budget that runs over, or a build that drags on, delays that. We plan the cost and watch it as the work goes on, so the house you finish is the one you planned to afford.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your project has already gone wrong</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['wrong'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Costs have jumped, a contractor has gone quiet, a claim has arrived, or work has stopped. We go through the records, quantities, prices and contract to tell you what happened, what you’ve paid for and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The clients we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with people who want accurate numbers over comfortable guesses, honest advice over reassurance, and long-term value over the lowest fee. They follow the agreed contract, make decisions on evidence and deal with problems while they’re still small. If that’s you, you’ll get a professional who tells you the truth, accounts for every coin and has the financial integrity to say no when something isn’t right.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we’re not for</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['not'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We’re not the firm for anyone looking for a quick, unchecked estimate. We also won’t help anyone use a QS to punish a contractor. We’ll be fair to everyone on your project, and that’s how disputes stay out of it.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Homepage Results at a Glance: Procurement & Contractor Selection, immediately before the second content CTA. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>

  <!-- Homepage CTA card restored immediately BEFORE the second testimonials section. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10. WHAT KENYANS SAY ABOUT BUILDING WITH A QS ON THEIR SIDE (again, near the close of the page, as the home page shows
       its client quotes a second time): the same quotes and design as section 5, on Paper.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">What Kenyans Say About Building <span>With a QS on Their Side</span></h2>
        <p class="rv-sub">Hear it from people who had money and a big project on the line.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Honestly, I would have been scammed.”</p></blockquote><figcaption>Client, on what would have happened without a quantity surveyor</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He will manage your costs so you are not exploited by fundis, you do not waste your coins, and you do not buy unnecessary things.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Client</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       11. CHOOSING A QUANTITY SURVEYOR IN KENYA WHEN YOU LIVE ABROAD? COMPARE YOUR OPTIONS BEFORE YOU SEND MONEY
       The same design as the home page's "Choosing Project Managers in Kenya? Compare Your Options Before You Commit" (it shares its
       styles and its "Read more" button, #crest-compare): a comparison table, numbered options, a line between every row and column;
       phones: each option as its own block. Then the closing statement.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing a Quantity Surveyor in Kenya When You Live Abroad? <span>Compare Your Options Before You Send Money</span></h2>
        <p class="cp-sub">See what each choice protects, and what it leaves exposed.</p>
        <p class="cp-sub">The question isn’t whether you can build without a quantity surveyor. Plenty of people do. The question is what you’re exposed to when you’re thousands of miles from the site.</p>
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
              <th scope="row">Manage it yourself from abroad</th>
              <td data-label="What you gain">Full control and no separate QS fee</td>
              <td data-label="What stays exposed">You carry the costing, quotes, payments, extras and disputes yourself, on calls after your shift, with no way to walk the site</td>
            </tr>
            <tr>
              <th scope="row">Let a relative or friend watch the site</th>
              <td data-label="What you gain">Someone you trust is physically there, and it costs nothing</td>
              <td data-label="What stays exposed">Goodwill isn’t training. They can see that work is happening, but can’t tell whether the quantities, prices and payment requests are right, and it puts them in an awkward spot with the builder</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity, and one person to deal with</td>
              <td data-label="What stays exposed">The person pricing and building the house is also the one telling you what you owe. Nobody is checking them</td>
            </tr>
            <tr>
              <th scope="row">Call a QS only after trouble starts</th>
              <td data-label="What you gain">Help once the problem is obvious</td>
              <td data-label="What stays exposed">The design, tender and savings decisions that matter most are usually already locked in, and money already sent is hard to get back</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest QS, or one who isn’t registered</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy, independence or thoroughness. An unregistered QS may not be able to stand behind the work if things go wrong</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A priced budget before you commit, independent checks on quotes and payments, and cost control through to the final account</td>
              <td data-label="What stays exposed">It takes a deliberate decision before you spend, and you have to involve us from the beginning to get the full benefit</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision in a build isn’t always the biggest bill. <span>Sometimes it’s choosing not to have anyone check the bill, especially when you can’t check it yourself.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       12. PROJECT MANAGERS IN KENYA WHO HELP YOU FINISH THE HOUSE YOU PLANNED, WITHOUT THE SLEEPLESS NIGHTS
       The same design as the home page's "Quantity Surveyors in Kenya Who Know What Your Win Looks Like" (it shares its styles, #crest-win):
       the title centred; the opening paragraph and the lead-in across the top; only the five points (a ticked list) beside the photo
       (crest_diaspora_win_image() in functions.php); then the closing paragraph set off by a Teal rule.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Construction Project Managers in Kenya Who Help You <span>Finish the House You Planned Smoothly</span></h2>
      <p class="wn-sub">Know where your money stands and what it bought, from any country, at any hour.</p>
      <!-- the opening paragraph and the lead-in above; only the five points sit beside the photo; the closing paragraph below -->
      <div class="wn-copy wn-intro">
          <p>Our clients keep telling us the same thing: it’s peace of mind. They describe the relief of finally understanding where their project stands. One said it plainly: <span class="wn-q">“Peace of mind. He was very honest and I appreciated it.”</span></p>
          <p class="wn-lead">When you build from abroad, here’s what that relief looks like:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you budgeted, what you have committed to pay and what has changed, and you know why.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell what the contractor has actually built against what you’ve been billed for.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know which costs to question before you pay them.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can do all this between shifts, or after one, without waiting for a relative to ring or a contractor to explain.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can stop wondering whether the project is running you or you are running it.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_diaspora_win_image() ); ?>" alt="A client’s construction journey, from the start of the project to the finished house" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">And on the day it’s done, you can look at your house, whether it’s the one you’ll retire in or the one that will pay you rent, and know the decisions made sense, every shilling was accounted for, and the money went where you sent it to go.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. A QUANTITY SURVEYOR IN KENYA WHO TREATS YOUR MONEY AS WHAT IT IS: YEARS OF HARD WORK
       The same design as the home page's founder section, "Project Managers in Kenya Who Know What Each Project Means for You"
       (it shares its styles and its "Learn more about us" button, #crest-founder): a faint photo behind the white, the title centred,
       one wide reading column; the later paragraphs open with the button; the closing line large in Teal Dark.
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">A Quantity Survey Firm in Kenya Which Treats Your Money <span>as What It Is: Years of Hard Work</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder behind Crest Cost Consultants, and why your project is never just another file.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard about quantity surveying through a family member. What turned it into a purpose was one client: a man who needed a Bill of Quantities to get a bank loan for his building. He followed the advice, got the loan, built the project and came back to say thank you. That’s when Stephen understood what the work could do: take someone’s vision and make it real.</p>
          <p>He has since worked as a quantity surveyor for both QS consulting firms and contractors, run sites himself, and handled projects for clients such as Safaricom, Huawei, Equity Bank, Absa, Air France, Co-operative Bank, Rubis, KURA and other private clients. But what drives <a href="https://crestcostconsultants.com/our-story/" style="color:#000;text-decoration:underline;">Crest Cost Consultants</a> isn’t the client list. It’s something he learned on those sites: behind every building is someone’s hard-earned money.</p>
          <div class="wh-more" id="fd-more">
          <p>For a Kenyan living abroad, that’s literal. The money is earned in another country, often through long shifts, sacrifice and saving. It goes into a house you can’t walk through while it’s being built. We don’t forget that.</p>
          <p>Stephen also saw the other side of the profession: outdated tools, copy-and-paste estimates, slow processes and clients treated like numbers. So Crest Cost Consultants does it differently. We treat every project as its own, put accuracy and financial integrity first, and are building towards a more open, technology-led way to follow cost and progress, so that someday you can see more of your project from wherever you are.</p>
          <p>That belief goes beyond our client work. We’ve supported community projects, including upgrading school facilities and community access roads.</p>
          <p class="fd-close">Because we’re not only helping people put up buildings. We’re helping them turn years of work into something real, lasting and worth passing on.</p>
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
       14. PROJECT MANAGERS IN KENYA WHO GUARANTEE THEIR WORK, EVEN WHEN YOU BUILD FROM ABROAD
       The same design as the opening of the home page's "Cost Certainty Guarantee" section (it shares its styles, #crest-guarantee):
       on Paper, the shield seal, the title centred, the line under it, the question in bold, then the paragraph; "How We Work to Save You
       7%-10% on Your Build" on a Deep panel with the nine ways in two columns; then "Why Starting Early Matters When You Build from Abroad"
       as the closing, centred, its last line as the statement.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Construction Project Managers in Kenya Who Guarantee Their Work, <span>Even When You Build from Abroad</span></h2>
        <p class="gt-intro">Our Cost Certainty Guarantee: we hunt for avoidable costs before they become your problem, and nothing changes in your budget without you knowing why.</p>
        <p class="gt-lead">What if you could start building knowing someone is actively looking for every avoidable cost, even while you’re asleep in another time zone?</p>
        <p>That’s the thinking behind our Cost Certainty Guarantee. It comes from working with 50+ clients, not from promises that sound good on paper.</p>
      </div>
      <!-- how the 7%-10% is reached: a Deep panel, the heading and paragraphs across the top, the nine ways in two columns below -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">How We Work to Save You 7%-10% on Your Build</h3>
          <p>Start with us early, and we guarantee to use every cost-control tool within our scope to help you reach an average saving of <strong>7%-10%</strong>.</p>
          <p>That number isn’t pulled from thin air. Here’s where it comes from:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging inflated rates in the Bill of Quantities against today’s market prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating rates with contractors and subcontractors</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotes instead of accepting the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting wrong quantities before you pay for them</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Cutting scope you don’t need before it’s built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding cheaper ways to get the same function and finish, without touching quality or structure</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking every extra before it’s added to your bill</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Going through the contractor’s claims to see what’s really payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing what’s been spent with your approved budget as the work goes on</span></li>
        </ul>
      </div>
      <!-- why starting early matters: centred under its own heading, the last line as the statement -->
      <div class="gt-close">
        <h3 class="gt-close__head">Why Starting Early Matters When You Build from Abroad</h3>
        <p class="gt-close__lead">The earlier we join, the more we can change.</p>
        <p>Once a contractor is appointed and problems start showing, much of the saving is already gone. In our experience, owners who bring in cost control only after the contractor is on site can already be 20%-25% into spending that could have been avoided.</p>
        <p>At the plot-and-idea stage? You’re in the best position. Already building? Call us anyway, and we’ll tell you honestly what can still be saved.</p>
        <p class="gt-close__final">You can’t guarantee cost certainty after the money has been committed.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. OUR UNCONDITIONAL PROMISE, OUR CONDITIONAL PROMISE, AND IF THINGS STILL GO WRONG
       The same design as the home page's "The Guarantee Has Two Sides" (it shares its styles and "Read more" buttons, #crest-sides):
       on White, the two promises one under the other (the numbered name on the left, the words on the right, a line between; the later
       paragraphs open with the round button); "And What If Things Still Go Wrong?" as a centred heading over plain paragraphs;
       "What You're Really Getting" on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our promises to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Promise to You</h3>
          <div class="gs-body">
            <p>Things you should never have to negotiate with your quantity surveyor.</p>
            <p><strong class="gs-lede">You’ll know where your money is going.</strong> We account for the cost as the project develops. We don’t hand you a number at the start and disappear.</p>
              <p><strong class="gs-lede">You’ll hear about every change.</strong> If the cost moves because of an extra, a design change, additional work or something unforeseen, you’ll know why and see what it does to the total.</p>
              <p>You’ll get clear updates on what’s happening on the ground and where the money stands, so you’re not relying on a photo.</p>
            <div class="wh-more" id="gs-more-u">
              <p><strong class="gs-lede">You’ll hear the truth from day one, even when it’s unwelcome.</strong> If your budget is unrealistic, we’ll say so. If a contractor’s price doesn’t add up, we’ll challenge it. If a saving would weaken the structure or lower quality, we won’t recommend it just to make the number look better.</p>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Promise: Helping Keep Your Project Free of Disputes</h3>
          <div class="gs-body">
            <p class="gs-point">We’ll do our part. A dispute-free project also needs yours.</p>
            <p>When you live abroad, three things matter most:</p>
            <ul class="gs-ifs">
              <li>Pay the contractor on time when payment is properly due. A late transfer can stall the site and start a dispute. Allow for bank and transfer delays.</li>
              <li>Give us the decisions and information we ask for within the agreed time, even across time zones.</li>
              <li>Follow the agreed contract steps and our advice. Don’t agree to changes with the contractor by phone or WhatsApp without telling us first.</li>
            </ul>
            <div class="wh-more" id="gs-more-c">
              <p>When you do, we commit to actively managing the cost side of your project to reduce what leads to disputes. We spot problems early, write down every decision, assess claims fairly, handle extras properly and keep the money position visible.</p>
              <p class="gs-end">Preventing a dispute is far better than winning one, especially when you’d have to fight it from another country.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <!-- Homepage Results at a Glance: Construction Phase Control, immediately before the third content CTA. -->
      <?php crest_results( 3, 'paper' ); ?>
      <?php crest_cta( 'line' ); ?>
      <div class="gs-wrong">
        <h3 class="gs-h">And If Things Still Go Wrong?</h3>
        <p class="gs-point">What we promise, and what stands behind it.</p>
        <p>Building is complex. Designs change. Sites throw up surprises. Contractors make claims. We’ll never promise your project won’t get more expensive. We promise you’ll understand why.</p>
        <p>If a real dispute comes up despite proper contract management and compliance, we’ll aim for a fair, documented and friendly settlement before it escalates. And our work is backed by Professional Indemnity Insurance, so there’s protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You’re Really Getting</h3>
        <p>Not a promise that nothing will change. A promise that nothing changes in your money without you knowing why.</p>
        <p>Start early, and we work to save you 7%-10%.</p>
        <p>Stay with us, and you’ll know where every shilling is going.</p>
        <p>Follow your contract and our advice, and we’ll do our part to keep the project dispute-free.</p>
        <p>And if things go wrong, our risk doesn’t end with a promise.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Challenge the Cost.</span> <span>Control the Cost.</span> <span>Protect the Investment.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. QUANTITY SURVEYING IN KENYA: RESOURCES
       Exact copy of the home page resources section, including its wording,
       resource cards, icons and crest_resource_more() links.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Quantity Surveying in Kenya: <span>Resources</span></h2>
        <p class="rs-sub">Know what your project should cost before you commit to it. <a href="https://crestcostconsultants.com/resources/" style="color:#000;text-decoration:underline;">Plain-English resources</a> and advice from our quantity surveyors and project managers, so you can ask the right questions of your contractor, your architect and your budget.</p>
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

  <!-- ==================================================================
       17. FREQUENTLY ASKED QUESTIONS BY KENYANS ABROAD BEFORE HIRING A QUANTITY SURVEYOR IN KENYA
       The same design as the home page's "Frequently Asked Questions" (it shares its styles and script, #crest-faq): the title centred,
       then the sixteen questions, each in its own box that opens to show its answer (the first starts open).
       Without script.js every answer simply shows. On Paper here, as the section above is on White.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions By Kenyans Abroad <span>Before Hiring a Quantity Surveyor in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What does a quantity surveyor do for someone building in Kenya from abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor looks after the money side of your build. We work out what your house should cost, prepare the Bill of Quantities, compare contractor quotes, check payment requests and track every change against your budget. When you can’t be on site, we’re the independent person who checks that what you’re asked to pay matches the work done.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">Do I need a quantity surveyor if I already have a contractor, or a relative watching the site?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>A contractor knows how to build, but they’re also the one pricing the work and telling you what you owe, so nobody is checking them. A relative can tell you that work is happening, but may not know whether the quantities, prices or payment requests are right, and it can put them in an awkward spot with the builder. A QS gives you an independent check, and it takes that pressure off your family.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">How much does it cost to build a house in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>It depends on location, size, design, finishes and the site. Published 2026 guides put it at roughly KES 48,750 to KES 122,860 per square metre depending on the finish, with architect, engineers and QS fees adding around 10% to 15%. Treat that as a starting point only, because ranges vary a lot. We price your actual drawings, finishes and location, so you know your real figure before you commit.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">Who do I hire first when I’m building from abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Start by finding out whether the project makes financial sense and what budget you need. Then your architect and engineers design the house, with us testing the cost as the design develops. The contractor comes last, chosen through competitive quotes, not a recommendation. Our free consultation walks you through the order for your plot.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">Do I need a Bill of Quantities to build a house in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>Nothing stops you building without one, but you’ll have no way to compare quotes fairly or to tell whether an extra charge is justified. A Bill of Quantities lists every item of work and its quantity, so contractors price the same job and you have a baseline for the whole project. It is a lot easier to fix a figure before building than after.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">How much does a quantity surveyor cost in Kenya, and is it worth it?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Our fee follows the scale of fees set under the Architects and Quantity Surveyors Act (Cap 525), or we can agree a fixed fee paid in stages. After the free consultation we send a written proposal with the scope and the fee, so you know the cost before committing. As for value, clients who start with us early save 7%-10% on average. On a KES 20 million build, as an example, that’s up to KES 1.4 million. We can’t promise that on every project, but it shows why the fee is usually small next to the money at stake.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">How do I pay my contractor in stages without exposing myself?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Don’t pay everything up front. Tie each payment to a stage of completed work, and have each request checked against what’s built before you release it. If a contractor asks for an advance, a bank advance guarantee can protect that amount. We help set up the payment schedule and check every request against the work done.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">How can I tell whether a contractor’s payment request is fair?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Ask three things. Was this work in the original price? Has it actually been built, and to what quantity? Is the rate reasonable? Most owners pay because the site would stop otherwise, which is understandable but costly. We measure the completed work, check the rate and tell you what’s payable before you transfer.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">Can I trust the photos and videos from my site?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Photos show that something exists. They don’t show whether it matches the drawings, whether the quantity is right, or whether the payment asked for is fair. Use them alongside an independent check, not instead of one. We compare what’s reported against what’s been built and what you’ve been billed.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">How do I avoid cost overruns when I’m not there?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Overruns usually start small: an old rate, a missed quantity, an extra nobody questioned. Get the budget priced properly before you start, treat every variation as a question (was it in the original price? is it needed? is the rate fair?, and compare actual spending to the budget as you go. That’s the job we do.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="true"><span class="fq-num">11.</span><span class="fq-text">I’ve already started building and I’m worried. Is it too late?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>No, but the earlier we join, the more we can change. Once a contractor is on site, many of the savings are gone, and in our experience owners who bring in cost control at that point can already be 20%-25% into avoidable spending. We’ll go through what’s been built and paid, tell you honestly what can still be saved, and put controls on what’s left.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="true"><span class="fq-num">12.</span><span class="fq-text">What if my contractor or developer stalls or abandons the project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>We can audit the records, quantities, prices and contract to establish what’s been paid, what’s been built and what’s owed. That gives you an independent position, and if needed, a basis for negotiation or dispute resolution. We’re not lawyers, so legal action goes through an advocate, but an accurate cost position is what they’ll need first.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="true"><span class="fq-num">13.</span><span class="fq-text">What is the Cost Certainty Guarantee, and what do I need to do?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>When you involve us from the start, we use every cost-control tool within our scope to help you reach an average saving of 7%-10%, and we promise you’ll always know where your money is going and why anything changed. We’ll tell you the truth even when it’s inconvenient. A dispute-free project also needs you to pay what is properly due on time, give us decisions when we ask, and follow the agreed contract steps. We can’t promise nothing will cost more. We promise you’ll understand why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="true"><span class="fq-num">14.</span><span class="fq-text">How do I know a quantity surveyor is qualified and trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>Check that they’re registered with the Board of Registration of Architects and Quantity Surveyors of Kenya, hold a valid practising licence and carry professional indemnity insurance. Ask how they verify quantities and rates, how they report costs and how they handle variations. Ask us for ours; we expect you to.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="true"><span class="fq-num">15.</span><span class="fq-text">How much does it cost to hire a quantity surveyor to protect a home build from abroad, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on your project's size, complexity, duration and level of professional involvement required. Whether you are building a family home, developing rental apartments, investing in commercial property or undertaking a large-scale infrastructure development, each project has distinct requirements and cost considerations.</p>
            <p>For diaspora investors, the challenge often goes beyond construction costs. Managing contractors remotely, verifying work completed, monitoring expenditure and ensuring funds are used as intended can be difficult without reliable professional oversight.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, procurement advice, valuations and cost control. Project management covers project planning, contractor coordination, progress monitoring, quality oversight, risk management and overall delivery.</p>
            <p>We encourage diaspora investors to view these professional services as an investment in protecting their capital and maintaining visibility over their projects, even when they cannot be physically present. The cost of professional oversight is often relatively small compared with the financial exposure associated with inaccurate estimates, uncontrolled variations, poor workmanship, misuse of funds and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Professional fees are best discussed once we understand your investment objectives, review the available documentation and establish the scope and level of involvement required. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration of services.</p>
            <p>Whether you need a quantity surveyor, a project manager or an integrated professional team, we welcome a discussion about your Kenyan investment and how we can help protect it from planning through delivery.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q16" aria-controls="fq-a16" aria-expanded="true"><span class="fq-num">16.</span><span class="fq-text">I live in the US, UK or elsewhere. How do I get started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a16" role="region" aria-labelledby="fq-q16"><div class="fq-in">
            <p>Book a free Project Feasibility Consultation by video call. We set aside 1.5 to 2 hours to learn what you want to build, where, who it’s for and how you’ll fund it, then tell you whether it makes financial sense, what budget you’ll need and who to hire. Bring your drawings, any quotes or a rough budget if you have them, or just your idea and your plot. It’s free for projects within Nairobi. For other locations, we’ll explain any costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

</main>

  <!-- ==================================================================
       THE BOOKING POP-UP: every "Book Free Project Cost Review" button opens it (script.js), as on the home page.
       Without script.js the buttons simply go to the hero form.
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
