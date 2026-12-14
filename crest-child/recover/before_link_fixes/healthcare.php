<?php
/**
 * Healthcare page (/healthcare/).
 * Used automatically for the page whose URL slug is "healthcare" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial and Housing pages (the page shares their styles: every
 * .crest-contractors rule in style.css covers .crest-healthcare too): the home page's hero with this page's own headline, line and nine
 * points, then "Companies We Have Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up.
 * The lists in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared,
 * so a logo or figure changed there changes here too. Then, word for word from "Healthcare.docx" (11 December 2026):
 * "Quantity Survey Firm for Healthcare Facilities in Kenya Which Can't Afford a Building That Can't Open" (#crest-abroad: the photo beside
 * the first three paragraphs, the round button opens the other five), "...Who Know Why Hospital and Clinic Builds Miss Their Numbers"
 * (#crest-wrong: the problem as two halves; the four checks and the closing paragraphs behind the Lime "Show More" button, as on the
 * Residential page), "Quantity Survey Services for Healthcare Facilities in Kenya" (#crest-pm: the sixteen services by stage, each linking
 * to its own page), "See What Our Clients Say..." (#crest-say), the free review (#crest-consult: all eight points showing; who it is for and
 * how it works behind "Show More"), "Why Healthcare Facility Owners Can Rely on..." (#hc-why: six paragraphs in the Our Story page's
 * reading column), "What Makes Crest Cost Consultants Different?" (#crest-edge: rows 04-06 and the closing behind "Show More"), the seven
 * views with photos (#crest-fit, photos in crest_healthcare_fit_images()), the quotes again (#crest-say-again), the comparison
 * (#crest-compare: three options showing, the other five behind the round button), "...Who Know What Your Win Looks Like When the Doors
 * Open" (#crest-win), the founder (#crest-founder: the later paragraphs behind "Show More", the "Learn More About Us" button), the guarantee
 * (#crest-guarantee) and its two sides (#crest-sides), the FAQ (#crest-faq), "Resources to Help You Deliver Healthcare Facilities with
 * Confidence" (#crest-resources: all nine cards, in the Word file's words) and "Planning a Healthcare Facility & Need Clarity on
 * Construction Costs?" (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at seven places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the four checks (group 1, the card), after the first quotes (group 3, the line), after
 * "Why Healthcare Facility Owners..." (group 2, the card), after the views (group 4, the card) and after the founder (group 5, the line);
 * the two spots left, after the comparison and after the FAQ, get the call to action alone (the Teal Dark band, then the card).
 * The fourth check, "The Construction Reality Check.", has no words of its own in the Word file (its place holds a note to the writer), so
 * only its name shows until the words are supplied.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/healthcare).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Healthcare page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Healthcare Facilities in Kenya | Crest';
$crest_seo_desc  = 'Protect your facility budget with healthcare quantity surveyors in Kenya. Price services, equipment and compliance. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for healthcare facilities in Kenya, quantity survey firm for healthcare facilities in Kenya, construction project managers for healthcare facilities in Kenya, quantity surveyors for hospital builds in kenya, quantity surveyors for hospital owners in kenya';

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
      "@id": "https://crestcostconsultants.com/healthcare#webpage",
      "url": "https://crestcostconsultants.com/healthcare",
      "name": "Quantity Surveyors for Healthcare Facilities in Kenya | Crest",
      "headline": "Quantity Surveyors for Healthcare Facilities in Kenya",
      "description": "Protect your facility budget with healthcare quantity surveyors in Kenya. Price services, equipment and compliance. Book a FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/healthcare#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/healthcare#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/healthcare#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/healthcare#service"
      },
      "keywords": [
        "quantity surveyors for healthcare facilities in Kenya",
        "quantity survey firm for healthcare facilities in Kenya",
        "construction project managers for healthcare facilities in Kenya",
        "quantity surveyors for hospital builds in Kenya",
        "quantity surveyors for hospital owners in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/healthcare#service",
      "name": "Quantity Surveying and Project Management for Healthcare Facilities in Kenya",
      "serviceType": [
        "Quantity surveying for healthcare facilities",
        "Construction project management for healthcare facilities"
      ],
      "description": "Protect your facility budget with healthcare quantity surveyors in Kenya. Price services, equipment and compliance. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/healthcare",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/healthcare#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/healthcare#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-healthcare-facilities-in-Kenya-working-with-a-client-from-project-start-to-finish.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-healthcare-facilities-in-Kenya-working-with-a-client-from-project-start-to-finish.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/healthcare#breadcrumb",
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
          "name": "Healthcare Facilities",
          "item": "https://crestcostconsultants.com/healthcare"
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
<main id="content" class="crest-page crest-healthcare">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Healthcare</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Facilities</span></span> <span class="w"><span style="--i:5">in</span></span> <span class="w"><span style="--i:6">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Compliant quantity surveyors for healthcare facilities in Kenya. We price your clinic or hospital before you build, checks every quote and payment, and tells you the truth about what the building, the services and the equipment will really cost.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average saving when we start early.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">The real cost, with equipment in the picture.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Uninterrupted live video feed of construction progress.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">The services behind the walls, priced properly.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A budget that includes what the regulator will check.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">The opening date is protected.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Quotes checked line by line.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Savings that never touch the structure, fire protection or infection.</span></li>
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
       2. QUANTITY SURVEY FIRM FOR HEALTHCARE FACILITIES IN KENYA WHICH CAN'T AFFORD A BUILDING THAT CAN'T OPEN
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_healthcare_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other five.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Healthcare Facilities in Kenya <span>Which Can’t Afford a Building That Can’t Open</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_healthcare_image() ); ?>" alt="A healthcare facility project in Kenya, from the plans to the opened building" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re building or expanding a hospital, clinic, maternity home or day-surgery centre in Kenya, a <strong>quantity survey firm for healthcare facilities in Kenya</strong> helps you keep project costs under control, whether you’re a doctor, investor, faith-based provider, NGO or county preparing to raise funds or already mid-build. Here’s why.</p>
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than <strong>KES 10.34 billion</strong>, across residential, commercial, industrial, government and infrastructure work. Our team brings experience across all aspects of construction, from pricing and procurement to site management and project delivery. This gives us a well-rounded understanding of every stage of the building process.</p>
          <p>He priced work and ran sites, and he works in mechanical, electrical, plumbing and fire protection, the services behind the walls, including oxygen plants and healthcare clients.</p>
          <div class="wh-more" id="ab-more">
            <p>You already know why you’re building. Kenya has about 12 hospital beds for every 10,000 people, against the World Health Organization’s benchmark of 25. Demand isn’t your problem. The build is.</p>
            <p>You raised the money for the building. Then the services quote arrived: medical gas, theatre air, backup power, fire protection. Then the equipment, which was never in the construction figure. Fitting out a 30 to 50 bed hospital can cost from KES 20 million to over KES 100 million. Then the regulator’s list: space, waste, pharmacy storage. Each number came from a different person, after you’d already committed. Meanwhile, staff are hired, patients are asking and every month the doors stay shut and earn nothing. In June, 819 county facilities were found operating without valid licences, locking them out of Social Health Authority funding.</p>
            <p>You also carry something heavier than a bad budget. The people inside a hospital can’t walk away from a building that fails. Kenya recorded 87 building collapses in five years, and investigators keep naming poor workmanship, substandard materials and missing supervision. Each of those starts as a decision about money.</p>
            <p><strong>You are not alone in that, and you haven’t missed something obvious.</strong> You trained to treat patients, not to read a Bill of Quantities, and nobody told you a hospital has three budgets, not one. Our lead QS knows how a services package gets priced, where it gets padded and when a claim doesn’t hold.</p>
            <p><strong>Crest Cost Consultants was built for exactly this moment.</strong> It exists for the owner who needs someone independent in the room when the budget is set, spent and claimed, so the facility you finish is one you can license, staff and open.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR HEALTHCARE FACILITIES IN KENYA WHO KNOW WHY HOSPITAL AND CLINIC BUILDS MISS THEIR NUMBERS
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; then, as the Word file asks,
       the four checks on Deep and the closing paragraphs beside a photo (crest_healthcare_close_image() in functions.php) are folded away
       until the Lime "Show More" button opens them (the Residential page's fold; script.js). Without script.js they simply show.
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Healthcare Facilities in Kenya <span>Who Know Why Hospital and Clinic Builds Miss Their Numbers</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have worked with a quantity surveyor before, or engaged construction project managers for healthcare facilities in Kenya. The Bill of Quantities looked professional and the budget seemed sound. Then the medical gas, theatre air and backup power came in above the allowance, and the equipment turned out to be a separate budget altogether. Or you paid for a firm’s name and found your hospital was priced like any other building.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That’s what happens when costing follows a template instead of the facility. A clinic isn’t a house, and a theatre block isn’t a ward. Published guides put hospital construction at roughly KES 55,000 to KES 95,000 per square metre and say equipment is extra, up to KES 100 million or more for a 30 to 50 bed hospital. Prices also don’t hold still.</p>
        <p>Official figures show construction input costs eased 0.5% in the first quarter of 2026, then jumped 5.73% in the second, with cement up almost 7%, paints up more than 8% and electrical fittings up more than 6%. A hospital is heavy on both. And when a clinical team changes the layout mid-build and nobody tracks what it costs, nobody can say where the money went.</p>
        <p>The damage goes beyond the budget. A facility can end up with a bill nobody planned for, a design that fails the regulator’s inspection or a building that opens months late. And in a hospital, the people inside can’t easily leave a building that fails. Investigators keep naming the same causes in Kenya’s collapses: poor workmanship, substandard materials and missing supervision.</p>
      </div>
    </div>

    <!-- the four checks and the closing paragraphs: folded away until the "Show More" button opens them -->
    <div class="wh-more" id="wr-more-b">
      <!-- the four checks (the same icons as on the home, Diaspora, Developers, Contractors, Commercial Buildings, Residential, Industrial and Housing pages) -->
      <div class="wr-mechs">
        <div class="wr-wrap">
          <p class="wr-mechs__intro"><span class="wr-mechs__lead"><a href="https://crestcostconsultants.com/" style="color:#fff !important;text-decoration:underline !important;">Crest Cost Consultants</a> doesn’t treat your facility as a file or a template.</span> We built our approach around four checks:</p>
          <ul class="wr-mechs__list">
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every rate for the building, the services and the equipment against what things cost now, so an out-of-date number never reaches your investors, your bank or your tender.</p></li>
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual facility level, departments and services, including the space, waste and pharmacy requirements the regulator will inspect, so the budget fits the hospital you’re making.</p></li>
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record every variation, clinical layout changes included, against the original plan, and check each payment against the work done, so you can explain every shilling.</p></li>
            <!-- the Word file holds a note to the writer where this check's words should be; its name alone shows until they are supplied -->
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong></p></li>
          </ul>
        </div>
      </div>

      <!-- the closing paragraphs, a photo beside them -->
      <div class="wr-close">
        <div class="wr-wrap wr-close__row">
          <figure class="wr-photo"><img src="<?php echo esc_url( crest_healthcare_close_image() ); ?>" alt="A Kenyan quantity surveyor and a healthcare facility client reviewing plans on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
          <div class="wr-close__copy">
            <p>That’s what clients tell us they value: honest advice, accurate numbers and knowing where they stand. It comes from 50+ clients and projects worth more than <strong>KES 10.34 billion</strong>.</p>
            <p class="wr-last">We don’t just work out what your facility might cost. <b>We question the assumptions, track every change and challenge the costs that deserve it</b>, so the building you finish is one you can license, staff and open.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="wr-wrap wr-toggle-wrap">
      <button class="wh-toggle lime-toggle" type="button" aria-expanded="false" aria-controls="wr-more-b" data-more="Show More" data-less="Show less" hidden><span class="lime-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four checks, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR HEALTHCARE FACILITIES IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Healthcare Facilities in Kenya</span></h2>
        <p class="pm-sub">Every stage of building a health facility has a cost decision, and the expensive ones hide in the services. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS services</a> help you make each one with the whole facility priced.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Healthcare Project Feasibility Study Services</h4>
            <p>Before investing in a new hospital, clinic, laboratory or facility upgrade, we assess whether the project is financially viable. We review the proposed scope, site, service needs and budget, then prepare a preliminary cost plan and cash-flow forecast. You understand the likely investment, key cost drivers and risks before committing capital.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Healthcare Facility Scope and Requirements Planning</h4>
            <p>We translate clinical and operational needs into a clear project brief covering departments, patient and staff flow, waiting areas, accessibility, finishes, building services and equipment requirements. We define what is included, excluded and who is responsible for each component, ensuring designers, contractors and suppliers work towards the same requirements.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Facility Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Healthcare Construction Planning and Budgeting Services</h4>
            <p>We prepare detailed Bills of Quantities and cost plans for clinical spaces, structural works, finishes, HVAC, electrical systems, plumbing, fire protection and specialist services. We identify medical equipment and specialist installations separately, and review quotations for omissions, incorrect quantities and unrealistic rates. You get an independently assessed project budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Healthcare Project Risk Assessment and Management</h4>
            <p>We identify risks that could affect project cost, completion or service delivery, including approvals, site conditions, utility capacity, power backup, medical gases, ventilation, infection-control requirements, specialist equipment and long-lead items. We assess their impact and recommend practical mitigation measures and contingency allowances before they become costly problems.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Healthcare Contractor Selection and Tender Management</h4>
            <p>We manage competitive tenders and compare bids against the same drawings, specifications and healthcare requirements. We assess contractor experience, capacity, proposed methods, programme and pricing, flagging exclusions, omissions and unrealistic rates. We support negotiations so you appoint teams with relevant healthcare construction experience and value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Healthcare Construction Project Management</h4>
            <p>We coordinate designers, healthcare representatives, contractors, suppliers and specialist installers to deliver your facility against agreed cost, time and quality objectives. We track decisions, approvals, interfaces and construction progress. For projects in operating facilities, we help plan phased works and access to minimise disruption to patients, staff and essential services.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Healthcare Construction Monitoring and Progress Reporting</h4>
            <p>We monitor site works against approved drawings, specifications and the programme, including clinical areas, finishes, building services and specialist installations. We document progress, workmanship concerns, delays and outstanding actions through clear reports and dated photographs. You have an independent view of project delivery and issues requiring attention.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Healthcare Project Cost Control and Budget Management</h4>
            <p>We track expenditure, contract commitments and forecast final costs against your approved budget. We assess payment applications against measured work and contract requirements, and review variations, design changes and equipment-related costs before approval. You maintain control of capital spending and make informed decisions using reliable project cost information.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Healthcare Project Scheduling and Resource Management</h4>
            <p>We develop and monitor a programme covering construction, specialist services, equipment procurement, installation, inspections and commissioning. We track critical milestones and long-lead items, coordinating phased works or shutdowns where a facility must remain operational. You identify emerging delays early and plan for a more orderly transition into service.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Healthcare Project Risk, Issue and Change Management</h4>
            <p>We assess changes to layouts, clinical requirements, finishes, services and equipment for their impact on cost, programme and contractual obligations. We document issues and variations before approval, helping prevent unauthorised work and unexpected claims. We also investigate project overruns and delays through reviews of contracts, records and expenditure.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Healthcare Stakeholder Management and Communication</h4>
            <p>We coordinate communication between owners, clinical and facilities teams, designers, contractors, equipment suppliers and relevant authorities. We establish reporting routines, organise meetings, follow up on technical queries and approvals, and document decisions and responsibilities. This keeps the project team aligned around clinical, operational and delivery requirements.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Healthcare Facility Completion, Testing and Handover Services</h4>
            <p>We coordinate snagging, outstanding works, inspections and handover activities with contractors and technical specialists. We track defects and incomplete items, and follow up on testing, commissioning and training records for building systems and specialist equipment. You receive a clear record of outstanding actions and a structured transition towards facility operation.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Facility Completion, Testing and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Healthcare Project Completion and Contract Closure</h4>
            <p>We review completion requirements, verify outstanding works, assess contractor claims and variations, and support final account settlement. We track completion documents, retention, warranties and defects obligations in line with the contract. You close out the project with a clear account of what has been delivered, paid for and remains outstanding.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Healthcare Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile the final account, checking the contract sum, approved variations, additional works, payments and outstanding amounts. We compare actual expenditure with the approved budget and explain significant differences, with cost breakdowns by department or work package where useful. You receive a reliable financial record for management, audits and future capital planning.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Healthcare Project Post-Project Review and Lessons Learned</h4>
            <p>We compare the original budget, programme and scope with the completed project, explaining cost differences, delays and delivery challenges. We document lessons and develop useful cost benchmarks by area or building component where data allows. Use the findings to improve budgeting, procurement and planning for future facilities, expansions or upgrades.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Project Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Healthcare Facility Documentation and Records Management</h4>
            <p>We organise approved and as-built drawings, specifications, certificates, inspection and commissioning records, equipment schedules, operation and maintenance manuals, warranties, contracts and payment records into a structured handover file. You retain accessible documentation to support facility operations, maintenance, audits, upgrades, asset management and future expansion.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Healthcare Facility Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEY SERVICE IN KENYA
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep
       panel, who said it under each.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Our Clients Say <span>About Our Quantity Survey Service in Kenya</span></h2>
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
       6. QUANTITY SURVEYORS FOR HEALTHCARE FACILITY OWNERS ACROSS KENYA
       The Contractors page's design (#crest-consult): the title and the line under it; the offer on Deep beside who you'll be speaking to;
       what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is for,
       how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Quantity Surveyors for Healthcare Facility Owners <span>Across Kenya</span></h2>
        <p class="cs-sub">Our office is based at <strong>Royal Offices, 4th Floor, Room 49, Mogotio</strong>, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your hospital, clinic, diagnostic centre or specialist unit stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a site, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per square metre, split between building, medical services and equipment, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when patient revenue starts.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your facility.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure or patient safety.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, equipment lead times and opening date.</p></li>
          <li><p class="dc-name">A 12-point healthcare cost-control checklist</p><p>to take to every meeting.</p></li>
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
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a facility manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a co-director, financier, medical director or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY HEALTHCARE FACILITY OWNERS CAN RELY ON OUR QUANTITY SURVEY SERVICES IN KENYA
       The Our Story page's reading column (.os-sec, on White): the title centred, the six paragraphs in a readable column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="hc-why" aria-labelledby="hc-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="hc-why-title">Why Healthcare Facility Owners Can Rely on <span>Our Quantity Survey Services in Kenya</span></h2>
      <div class="os-copy">
        <p>We understand that a quantity surveyor can see the numbers and miss what is happening behind them. An architect can see the layout and miss what a change does to the budget. An engineer can see the systems and miss what they cost. A contractor knows how to build, but is not the right person to independently check what the owner is paying.</p>
        <p>You are the one who has to answer to your partners, your board and your bank for all of it, and nobody else is holding the whole picture.</p>
        <p>Crest Cost Consultants brings this breadth of expertise through our Lead QS, whose experience spans contractor-side quantity surveying, professional consultancy practice, site management and the delivery of live projects. His expertise covers mechanical, electrical, plumbing and fire services (MEPF), which account for a significant share of the costs in technically demanding developments.</p>
        <p>Equally, we have strong experience in civil engineering and builder’s works, giving us a well-rounded understanding of every major aspect of construction. From feasibility studies and cost planning to procurement, construction oversight and final accounts, we understand how decisions at each stage influence project costs, quality and overall delivery.</p>
        <p>That matters because a health facility is a chain. The clinical brief sets the design. The design sets the specialist services and equipment. The services and equipment set the budget. The budget sets what your bank will release, and when. The programme sets the date a wing can open. The opening date sets when it starts to earn. Every change lands on the final account. And every link ends in your capital.</p>
        <p>That is why we don’t treat your project as a document to be completed. We treat it as capital being converted into a facility that has to open, and we keep that conversion under scrutiny. The result is one joined-up service, from feasibility to the final account.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after
       "Why Healthcare Facility Owners Can Rely on...". -->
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
              <p>By the time a contractor is on site, the biggest decisions have been made: the layout, the services, the phasing, the equipment. We get involved at feasibility, budgeting, design and procurement, while there is still room to challenge scope, compare options and test rates. In our Lead QS’s experience, the average saving is about 7% when we are involved from the start. You change the facility while changing it is still cheap.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Clinical-Brief-to-Site Reality</h3>
            <div class="eg-body">
              <p>A number can look sound on paper and make no sense once you see what happens on site. We combine cost expertise with practical construction experience, so you are not getting a consultant who only calculates. You are getting someone who tests whether the figure holds against the clinical brief, the installation and the programme.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p>A variation is a change to the agreed work, and it comes with a price. Left unchallenged, variations can turn an approved budget into a figure nobody recognises. We treat each one as a commercial question. Why has it arisen? Was it in the original scope or the specification? Is it necessary? Are the quantities and equipment right? Is the rate reasonable? Is the owner actually responsible? Can the amount come down? You stop treating every new cost as inevitable.</p>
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
              <p>A hospital is not an office block, and the large surprises hide in the services. We measure medical gas, theatre and isolation-room air systems, radiation shielding and the MEPF around them properly, and we test any provisional sum (an allowance for work not yet designed) that is carrying more than it should. We review, calculate, question and check before anything reaches you. Your decisions rest on numbers that were taken seriously.</p>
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
              <p>The architect, engineers, contractor and equipment suppliers each handle a part, and nobody holds the full commercial picture. We connect feasibility, cost planning, the bill of quantities (BOQ), procurement, project management, cost control, contract administration, claims and final accounts. Building works and medical equipment sit on separate lines, and certified work is matched to what your bank is asked to release. You don’t have to ask five people what one decision means for the whole project.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">Furthermore, we would rather tell you an uncomfortable number today than let you find an expensive one six months from now. If your budget can’t buy the facility you have briefed, you hear it in the first meeting. We scrutinise rates, question unnecessary variations, verify quantities, check the budget against actual spend and assess claims against the contract.</p>
      <p class="eg-closing">Independent quantity surveying is about making the financial reality of a health facility visible, not about making the process look smooth. We question the numbers, control the cost and protect the capital that makes the facility possible.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND YOUR HEALTHCARE FACILITY AND PROTECT YOUR CAPITAL?
       The Contractors page's design (#crest-fit, its styles and scroll motion): seven views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_healthcare_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_healthcare_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Understand Your Healthcare Facility and Protect Your Capital?</span></h2>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">healthcare projects &amp; sectors</a> our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Doctor-Investor Syndicates</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['syndicates'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You know medicine better than anyone, and you are putting your own capital and your partners’ into a building. The risk is a budget that treated your facility like an ordinary commercial block and missed the specialist services, with partners and a bank waiting on the numbers. We build your capital range from the clinical brief, measure the services properly and track every change against the approved budget, so you can answer your partners before they ask.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Hospital Groups and Institutional Boards</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['boards'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A board needs a defensible number, funding that matches the phases and reports it can read without fear. Your lender needs certified work that matches what has actually been built. We compare contractor, specialist and equipment quotations line by line, report in finance terms and keep a record behind every change, so a movement in the budget can be explained at the next meeting.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Day-Surgery, Diagnostic and Specialist Centres</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['centres'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A lean, specialised centre lives or dies on its services: theatres, imaging, renal or cancer units, each with its own air, gas and shielding requirements. The clinical brief is precise and the budget has little room. We price the facility from that brief, with specialist services measured and not carried as a lump sum, and we keep variations to what is necessary, so the centre opens ahead of competing facilities.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Expanding Beyond Nairobi</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['beyond'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Building a new unit in Nakuru, Eldoret, Kisumu, Machakos or Kiambu means a site you can’t watch every day, local approvals and suppliers you don’t yet know. We give you an independent cost position on each phase, check payment requests against the work done and keep your cost trail in one place, wherever the site is.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Owners Already Mid-Build</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Sometimes the project is already moving when you realise nobody is checking the money. A package arrived as a lump sum, a variation is waiting for approval or your bank is being asked to release a tranche. We review what is on your desk, tell you what can reasonably be challenged and set up a cost trail from here to the final account. The saving is smaller than at the start, and the earlier we join, the more of it we can keep.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Contractors and Specialists on Health Projects</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['contractors'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Delivering a hospital package takes more than good engineering. The quantities, the claims and the final account must also stand up to scrutiny. We bring commercial expertise, shaped by site experience, to help you manage them. On any one project we act for the owner or for the <a href="https://crestcostconsultants.com/contractors/" style="color:#000 !important;text-decoration:underline !important;">contractor</a>, never both.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Clients We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with owners who value accuracy over guesswork, honest advice over convenient assurances and whole-life value over the lowest first fee. They follow the agreed contract, give clinical and design decisions on time and deal with problems before they become expensive. Whether you are building your first specialist centre or managing a group of facilities, you want one accountable party who speaks both construction and finance, with a relationship built on plain words, accountability and financial integrity. That is the standard Crest Cost Consultants is built around.</p>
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
       11. CHOOSING QUANTITY SURVEYORS FOR A HEALTHCARE FACILITY IN KENYA? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button): three options show until the button opens
       the other five (script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Quantity Surveyors for a Healthcare Facility in Kenya? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">From what we’ve seen, the question is not whether you can build a health facility without an independent quantity surveyor. It is what you are exposing yourself to when you do.</p>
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
              <th scope="row">Manage the budget yourself, around your clinical work</th>
              <td data-label="What you gain">Full personal involvement and no separate QS fee</td>
              <td data-label="What remains exposed">You carry responsibility for costing, quantities, procurement, payments, variations and claims, on top of running a practice or a board</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What remains exposed">The person pricing and building the facility is not your independent commercial check</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s or engineers’ estimate</th>
              <td data-label="What you gain">Deep knowledge of the design and the systems</td>
              <td data-label="What remains exposed">Their focus is the design. Quantities, rates, variations and claims need a separate commercial check</td>
            </tr>
            <tr>
              <th scope="row">Accept a turnkey package or the equipment supplier’s quote</th>
              <td data-label="What you gain">One party, one number, a fast route to a start date</td>
              <td data-label="What remains exposed">A single number hides what is inside it, and building works and equipment can blur together</td>
            </tr>
            <tr>
              <th scope="row">Hire a QS who prices a hospital like an office block</th>
              <td data-label="What you gain">A familiar process and an estimate that looks complete</td>
              <td data-label="What remains exposed">Medical gas, theatre and isolation-room air systems, radiation shielding and the services around them can be missed, and the gap shows up halfway through the build</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Professional help once the project is already in difficulty</td>
              <td data-label="What remains exposed">The layout, services and packages may already be frozen, so a lot of the money can’t be recovered</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS available</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">A low price doesn’t guarantee accuracy, independence or an understanding of technical facilities</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A capital range tied to your clinical brief, specialist services measured, packages compared line by line, variations and claims assessed before you pay, and certified work that matches what your bank is asked to release</td>
              <td data-label="What remains exposed">A fee, and a willingness to involve us before the design is frozen and to follow the agreed contract</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision on a health facility is not always the biggest package. <span>Sometimes it is approving a number that nobody on your side has measured.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison.
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE WHEN THE DOORS OPEN
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_healthcare_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors in Kenya Who Know What Your Win Looks Like <span>When the Doors Open</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>The difference we aim for is the relief of finally understanding where a health facility project stands financially.</p>
          <p>You no longer wonder whether the project is running you, or whether you are still in control.</p>
          <p>You know what you budgeted, what is committed and what has changed, and why. You know what each package contains, what has actually been built and installed, and which costs deserve a question.</p>
          <p>Even while you are in theatre, seeing patients, chairing a board or answering to partners, someone independent is watching the commercial side of the project.</p>
          <p>And when the facility opens, you look back knowing the decisions made sense, every shilling is accounted for and the figures held up when your partners and your bank asked for them, without having spent the whole build wondering what was happening behind your back.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_healthcare_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting a completed facility" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT YOUR HEALTHCARE FACILITY MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Your Healthcare Facility Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead"><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard about quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. Construction pulled him in, and quantity surveying let him be part of every stage of a building without having to design or engineer it.</p>
          <p>His team’s experience spans contractor-side quantity surveying, managing live construction sites and <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">working on projects valued at more than KES 10.34 billion</a>. This includes data centres delivered from inception to completion, as well as others he has been involved in pricing and costing. His team is equally well experienced in civil engineering and builder’s works, giving him a strong understanding of the full construction process. Alongside this broad construction expertise, their specialist focus includes mechanical, electrical, plumbing and fire services, which account for a significant proportion of technical facility costs and are often where the most expensive surprises in hospital projects arise.</p>
          <div class="wh-more" id="fd-more">
          <p>One project shaped him. A fuel station build had stalled. He asked to be sent, and he was the only person from his team on the ground. A job meant to take two months took five, and it was uncomfortable. He came out understanding a technical project from the first drawing to the last connection.</p>
          <p>Working in traditional firms, he also saw what needed to change: outdated tools, templated estimates, layers of bureaucracy and clients handled like files. At Crest Cost Consultants, a client speaks to the person doing the work. We treat every facility as unique, put accuracy and financial integrity first and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through work on school facilities and community infrastructure.</p>
          <p class="fd-close">Because behind every health facility is a clinician’s savings, partners who trusted them and patients who will one day depend on the building. We are not just helping people put up walls. We are helping them turn years of training and hard work into a facility that opens, runs and can be accounted for.</p>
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
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR WORK ON HEALTHCARE PROJECTS
       The Contractors page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the question in bold, then the two
       paragraphs; "What the Guarantee Means" on a Deep panel with the nine ways in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind Their Work <span>on Healthcare Projects</span></h2>
        <p class="gt-lead">What if you could start building knowing that someone is looking for every avoidable cost before it reaches your partners, your board or your bank?</p>
        <p>That is the thinking behind our Cost-Certainity Guarantee.</p>
        <p>It comes from our Lead QS’s experience on 50+ clients and projects worth more than KES 10.34 billion, including data centres and plant work, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the nine ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start of your project, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on project cost.</p>
          <p>It isn’t a number pulled from thin air. It comes from the ways we find and remove avoidable cost on a health facility:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates for materials, equipment and services against current market prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors, specialists and suppliers where there is room to</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing contractor, specialist and equipment quotations line by line, not accepting the first price or an unbroken lump sum</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring the specialist services properly (medical gas, theatre and isolation-room air systems, radiation shielding and the mechanical, electrical, plumbing and fire services around them) and correcting wrong quantities before they become commitments</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting scope that doesn’t justify its cost, before it is built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding other ways to get the same clinical function, never at the expense of infection control, medical gas, shielding or the structural design</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing claims, including delay, currency and equipment lead-time claims, for what is genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with the approved budget as construction progresses, and checking that certified work matches what your bank is being asked to release</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is appointed and equipment is ordered, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that point can already be 20–25% into avoidable extra spend</p>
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
              <li>We will report in finance terms: budget, committed, forecast and variance, with building works and medical equipment on separate lines, so you can take one set of numbers to your partners, your board and your bank.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>If the cost changes because of a variation, a specification or clinical-brief change, additional work or something unforeseen, you will know why and see what it does to the total.</li>
                <li>You will get clear updates on what is happening on site and where the project stands financially.</li>
                <li>We will tell you the truth from the first meeting, even when it is inconvenient. If your budget can’t buy the facility you have briefed, we say so. If a package price doesn’t make sense, we challenge it. If a saving would compromise infection control, medical gas, shielding or structural design, we won’t recommend it.</li>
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
            <p class="gs-point">We will do our part to help keep your project dispute-free, but a health facility involves more than our actions alone.</p>
            <p>A dispute-free project also depends on you honouring your side of the contract: paying when payment is properly due, giving clinical, design and equipment decisions on time, fixing the specification before it is procured, approving work within the agreed period and following the agreed procedures and our professional advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we commit to managing the cost and contract side actively. We identify problems early, record decisions, assess claims objectively, price every variation and keep the financial position visible. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>Health facilities are complex. Clinical briefs change. Site conditions emerge. Imported equipment prices and lead times move. Contractors make claims. Owners and partners change their minds. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a project won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and amicable settlement before it grows. Our work is also backed by professional indemnity insurance, which is an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Fully-Costed Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start with us early, and we will work to save you about 7%. Stay with us through the build, and every line of the cost will have an owner. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect the Capital.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT QUANTITY SURVEYING FOR HEALTHCARE FACILITIES IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the fifteen questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Quantity Surveying for Healthcare Facilities in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do on a Hospital or Healthcare Project, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor (QS) looks after the commercial side of your project. We build capital ranges, prepare and review bills of quantities (BOQs), compare contractor, specialist and equipment quotations, track spend against the approved budget, assess variations and review payment certificates and claims.</p>
            <p>Our job is to tell you what the facility should cost, question what you are charged and give you one set of numbers you can take to your partners, your board and your bank.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Hospital, Clinic or Specialist Centre in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>It depends on the clinical brief, the number of beds and theatres, the specialist services, the site, the finish and the equipment. A generic rate per square metre gives a rough idea, but it won’t reflect your facility, because medical gas, theatre and isolation-room air systems and radiation shielding can change the cost sharply.</p>
            <p>We assess your clinical brief and give you a capital range, with the assumptions written down and what would move it. Building works and medical equipment sit on separate lines, so you can see the full capital needed before you commit partners’ money.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for a Healthcare Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>The best time to engage a Quantity Surveyor (QS) for a healthcare project is at the earliest planning stage, as soon as the facility's requirements and scope are being established. Before architectural designs are finalised or construction tenders are issued, the QS should work alongside the Client, Architect, Project Manager and Engineers to establish a sound financial framework for the development.</p>
            <p>Using the project brief, the QS prepares preliminary cost estimates, forecasts operational expenditure (OPEX) and assesses the anticipated Return on Investment (ROI).</p>
            <p>These financial assessments guide the design team as initial concepts are developed into detailed construction specifications, ensuring that the hospital, clinic or healthcare facility meets its functional and technical requirements without exceeding the available budget. This is particularly important where specialist <a href="https://crestcostconsultants.com/areas-we-serve/" style="color:#000 !important;text-decoration:underline !important;">areas</a> such as operating theatres, intensive care units, laboratories, medical gas systems and diagnostic imaging facilities introduce significant construction and installation costs.</p>
            <p>Early involvement allows us to establish whether the project is financially viable, identify areas where the scope can be refined while changes are still affordable, and provide lenders with credible figures for assessment. A QS can still be brought in during construction, but many opportunities to prevent cost overruns and secure savings may already have been missed.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by My Contractor or Equipment Supplier?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We check quantities, test rates against current market prices, compare quotations line by line, assess payment certificates and question costs that don’t appear justified.</p>
            <p>We also assess every variation against the contract and the work involved. You pay on measured work and the agreed terms, not on anyone’s word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BOQ), and Why Does It Matter So Much on a Hospital?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a detailed, line-by-line financial blueprint of your construction project. Prepared by a professional Quantity Surveyor, it breaks down every item of work, material, labor, and plant required, from substructure civil works to complex MEPF installations, into standardized, measured quantities.</p>
            <p>By converting architectural and engineering drawings into an itemized tender document, a BoQ ensures that competing contractors price the exact same scope of work on a level playing field. This eliminates non-transparent lump sums, protects you from hidden cost overruns, and serves as the baseline for controlling project costs from initial bidding through to final account settlement.</p>
            <p>In a hospital, it matters because the large surprises sit in the specialist services. If medical gas, theatre and isolation-room air systems or radiation shielding were not measured, you find out halfway through the build, when work has to stop. A priced BOQ gives you a cost baseline to measure variations and payments against.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Price the Specialist Services in a Health Facility?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>We measure and price them from your engineers’ and specialists’ specifications. That includes the mechanical, electrical, plumbing and fire protection (MEPF) services and the specialist systems around them, such as medical gas, theatre and isolation-room air systems and radiation shielding. Our Lead QS’s work has focused on technical facilities where these services carry a large share of the cost.</p>
            <p>We check for omissions and short quantities and compare specialist and supplier prices line by line, so you aren’t carrying an unbroken package price. The design and the specification stay with your engineers and specialists.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Work Alongside My Architect, Engineers and Equipment Suppliers?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We don’t replace them. The architect and engineers look after the design, the equipment supplier looks after the equipment and we look after the commercial side. We bring them together so a design or clinical-brief change shows up as a cost, and a cost question gets a technical answer.</p>
            <p>Clinical, structural and systems design stay with the right professionals. We don’t certify them.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">What About Imported Medical Equipment and Currency Changes?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Imported equipment brings lead times and exchange-rate exposure that can move the budget after the order is placed. We keep equipment on its own line, flag long lead items early and advise how to package the work so one delay doesn’t hold up the whole facility.</p>
            <p>We assess any claim linked to currency or delivery against the contract, so you pay for what the contract supports.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">Can You Help Me Reduce Costs Without Compromising Clinical Function?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Yes. We look for savings by questioning rates, correcting quantity errors, comparing competitive quotations, pricing every variation before it is built and identifying scope that doesn’t justify its cost.</p>
            <p>Where it fits, we suggest value engineering, which means another way to get the same function at a lower cost. Infection control, medical gas, radiation shielding and structural requirements are never traded away. Anything that touches them goes back to your engineers and specialists.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">Can You Report in a Form My Partners, Board and Bank Can Use?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Yes. We report in finance terms: budget, committed, forecast and variance, with a record behind every change. We also check that certified work matches what has actually been built, which is what your bank looks at before it releases a tranche.</p>
            <p>The aim is one set of numbers that holds up with your partners, your board and your lender, from the first budget to the final account.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">What Is the Fully-Costed Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>It is our commitment to early cost control, honest numbers and accountability.</p>
            <p>When you bring us in from the start and the agreed conditions are met, we work towards an average saving of about 7% on project cost, through rate checks, competitive procurement, quantity checks, value engineering and variation control. The saving depends on your project and on what there is to challenge, so we don’t promise a figure.</p>
            <p>What we do promise is that you will know where your capital is going, understand why any cost changes and have unjustified charges questioned, not passed through.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Ask for their registration with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and check it with the Board. Ask for experience on projects like yours, how they verify quantities and rates, how they report costs and how they handle variations and claims. For a health facility, also ask who has measured mechanical and specialist services before, and whether they can give you a reference from your own sector.</p>
            <p>An unregistered QS can’t stand in court as the QS on your project if things go wrong. Our Lead QS, Stephen Mwangi, is registered with BORAQS, and our firm’s registration is under way. We believe trust should come from standards you can check, not from promises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q13" aria-controls="fq-a13" aria-expanded="false"><span class="fq-num">13.</span><span class="fq-text">How Much Does a Quantity Surveyor Cost in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a13" role="region" aria-labelledby="fq-q13"><div class="fq-in">
            <p>Fees follow the statutory scale of fees, or a fixed fee agreed in advance and paid in milestones as the work is done. The right figure depends on the size and complexity of your facility, so we confirm it after the first conversation, before you commit to anything.</p>
            <p>For a large capital project, the fee is a small share of the cost of an unchecked mistake. If your project is below what we can take on, we say so and point you to a professional who can help.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q14" aria-controls="fq-a14" aria-expanded="false"><span class="fq-num">14.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a healthcare project, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a14" role="region" aria-labelledby="fq-q14"><div class="fq-in">
            <p>The cost of developing a healthcare facility depends on its intended services, bed capacity, architectural design, specialised medical equipment, finishes, building services, site conditions and location. A medical clinic, diagnostic centre, general hospital, specialist hospital and large healthcare complex can have significantly different cost profiles. Published construction rates may offer general guidance, but they change with market conditions, material prices, labour costs and project specifications.</p>
            <p>We believe the underlying cost principles remain the same, regardless of how the market changes: understanding the clinical requirements, accurately measuring quantities, assessing technical specifications, evaluating specialised building services and accounting for site-specific infrastructure.</p>
            <p>For healthcare developers and investors, the important consideration is not simply the headline construction cost per square metre, but the actual cost of delivering a facility that meets its intended clinical and operational requirements. This includes consultation rooms, operating theatres, intensive care units, diagnostic laboratories, imaging facilities, specialised HVAC systems, medical gas installations and supporting infrastructure.</p>
            <p>We apply these principles to your actual designs and healthcare requirements to establish realistic construction costs, identify potential cost exposures and support informed investment decisions rather than relying on generic industry averages.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q15" aria-controls="fq-a15" aria-expanded="false"><span class="fq-num">15.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a15" role="region" aria-labelledby="fq-q15"><div class="fq-in">
            <p>Start with our free project viability call for projects within Nairobi.</p>
            <p>We take time to understand what you want to build, where, your budget, how you are funding it, the date you want to open and the outcome your partners or board expect. Then we talk through likely costs, the professionals you will need and the next steps.</p>
            <p>You don’t need to have everything figured out. Bring a clinical brief, drawings, a rough budget, a quotation or a claim if you have one. If you are still at the feasibility stage, we can start there. We can meet at our office or by video, and for projects outside Nairobi we explain any travel costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. The five "Results at a
       Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES TO HELP YOU DELIVER HEALTHCARE FACILITIES WITH CONFIDENCE
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources to Help You Deliver Healthcare Facilities <span>with Confidence</span></h2>
        <p class="rs-sub">Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources provide practical guidance</a>, industry insights and useful tools to help you manage these complexities, protect your project margins and deliver facilities that meet the needs of healthcare providers and the people who depend on them.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Keep up with developments affecting healthcare construction in Kenya, including building requirements, construction cost trends, healthcare technologies and specialised building systems. We explore how these developments influence project pricing, procurement, construction methods and delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on estimating healthcare projects, preparing tenders, managing specialist subcontractors, coordinating procurement and controlling construction costs. Our guides help you navigate the commercial and project management demands of delivering facilities with complex mechanical, electrical, plumbing and specialised healthcare installations.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Work through indicative construction budgets, material quantities, labour requirements and project cost estimates. Whether you are pricing a hospital, clinic, laboratory or specialist healthcare facility, our calculators provide useful starting figures to support tender preparation, resource planning and cost assessments.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>Find clear explanations of quantity surveying, construction measurement and contract administration. Understand Bills of Quantities, valuations, variations, provisional sums, interim payments and final accounts, helping you manage the commercial details and contractual responsibilities involved in complex healthcare projects.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Follow changes in construction input costs across Kenya, including materials, labour and plant. Use dated cost information to assess supplier quotations, review tender rates and understand how changing market prices could affect specialised installations and overall healthcare project budgets.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before submitting a healthcare facility tender or committing to specialised equipment and installations, make sure your figures account for the full scope of work. We review estimates, Bills of Quantities, tender submissions and cost breakdowns to identify omissions, pricing discrepancies, overlooked work packages and potential cost exposures.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about quantity surveying and commercial management for healthcare construction. Learn about tender pricing, specialist work packages, contractor valuations, interim payments, variation claims, cost control and final accounts, and understand how professional support can strengthen project delivery.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team committed to accuracy, integrity and better construction outcomes. Explore opportunities to develop your professional capabilities and contribute to projects where careful cost management, technical coordination and responsible delivery make a meaningful difference.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Strengthen your professional knowledge through learning resources covering measurement, cost planning, procurement, contract administration and project management. Our CPD resources support quantity surveyors, engineers, contractors and other built-environment professionals involved in delivering technically demanding healthcare facilities.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING A HEALTHCARE FACILITY & NEED CLARITY ON CONSTRUCTION COSTS? WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Healthcare Facility &amp; Need Clarity on Construction Costs? <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Developing a healthcare facility in Kenya involves significant capital investment, complex building requirements and the need to balance construction costs with stringent quality, safety and operational standards. Yet, many healthcare projects face budget overruns, construction delays and unexpected expenditure because initial cost estimates were not properly assessed, critical building or specialist service requirements were overlooked, or contractors were selected based solely on the lowest tender.</p>
          <p>At Crest Cost Consultants, we help healthcare developers, hospital owners, medical institutions and investors establish realistic project budgets and maintain control over costs from the earliest planning stages. Whether you are developing a hospital, specialist medical centre, diagnostic facility, outpatient clinic, laboratory or expanding an existing healthcare facility, we provide the professional cost consultancy and project management support needed to protect your investment.</p>
          <p>Through detailed cost planning, thorough tender evaluations, procurement management and continuous cost monitoring on site, we help identify financial risks early, assess the cost implications of specialist building requirements, minimise unnecessary expenditure and keep your project aligned with its budget, quality standards and operational requirements.</p>
          <p class="ak-key">Protect your investment and deliver a healthcare facility that meets its intended purpose with greater financial confidence. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can support your healthcare project.</p>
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
