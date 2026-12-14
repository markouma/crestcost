<?php
/**
 * Fit-outs page (/fit-outs/).
 * Used automatically for the page whose URL slug is "fit-outs" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare, Hospitality, Education,
 * Energy and Infrastructure pages (the page shares their styles: every .crest-contractors rule in style.css covers .crest-fit-outs too):
 * the home page's hero with this page's own headline, line and eight points, then "Companies We Have Worked With", the key figures and
 * "Accreditations, memberships & recognitions", and the booking pop-up. The lists in functions.php (crest_hero_images(),
 * crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo or figure changed there changes
 * here too. Then, word for word from "Fitouts & Refurbishments.docx" (11 December 2026):
 * "Quantity Survey Firm for Refurbishments in Kenya Where a Late Opening Costs You Rent and Clients" (#crest-abroad: the photo beside the
 * first three paragraphs, the round button opens the other five), "...Who Know Why Refurbishments Overrun" (#crest-wrong: the problem as
 * two halves, the four checks on Deep, the closing paragraphs beside a photo), "Quantity Survey Services for Fit-Outs and
 * Refurbishments in Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients Say..."
 * (#crest-say: the five quotes), the free review (#crest-consult: all eight points showing; who it is for and how it works behind "Show
 * More"), "Quantity Surveyors in Kenya Who Watch Your Fit-Out Money from Lease to Last Coat" (#fo-why: five paragraphs in the Our Story
 * page's reading column, then its six headed points as the numbered rows of #crest-edge, which the Word file gives no heading of their
 * own, and the closing line), the eight views with photos (#crest-fit, photos in crest_fit_outs_fit_images()), the quotes again
 * (#crest-say-again), "Settled-Mind Quantity Surveyors in Kenya Who Help You Open on Plan" (#crest-win: the Housing page's form, the five
 * lines as ticks beside the photo), the founder (#crest-founder: the later paragraphs behind "Show More", the "Learn More About Us"
 * button), the Move-In-Ready Guarantee in the Energy page's form (#crest-guarantee: the ten ways on the Deep panel) and its two sides
 * (#crest-sides: the unconditional and conditional commitments, "And What If Things Still Go Wrong?", "What You Are Really Getting"
 * ending in the four short lines), the FAQ (#crest-faq: eleven questions), "Resources for Fit-Out and Refurbishment Projects"
 * (#crest-resources: all nine cards, in the Word file's words) and "Planning a Fit-Out or Refurbishment Project?..." (#crest-ask: the
 * words beside the booking form, as on the home page). There is no comparison table on this page: the Word file has none.
 * The Word file asks for "Stats and CTAs" at six places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the problem section (group 1, the card), after the first quotes (group 3, the line),
 * after the numbered rows (group 2, the card), after the second quotes (group 4, the card) and after the FAQ (group 5, the line); the
 * spot after "...Who Help You Open on Plan" gets the call to action alone, as the Teal Dark band.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/fit-outs).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Fit-outs page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Fit-Outs in Kenya | Crest Cost';
$crest_seo_desc  = 'Protect your fit-out budget with quantity surveyors in Kenya. Cut waste, check contractor quotes and open on time. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for fit-outs in kenya, quantity survey firm for refurbishments in kenya, construction project managers for fit-out projects in kenya, quantity surveyors for office fit-outs in kenya, quantity surveyors for refurbishments in kenya';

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
      "@id": "https://crestcostconsultants.com/fit-outs#webpage",
      "url": "https://crestcostconsultants.com/fit-outs",
      "name": "Quantity Surveyors for Fit-Outs in Kenya | Crest Cost",
      "headline": "Quantity Surveyors for Fit-Outs in Kenya",
      "description": "Protect your fit-out budget with quantity surveyors in Kenya. Cut waste, check contractor quotes and open on time. Book a FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/fit-outs#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/fit-outs#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/fit-outs#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/fit-outs#service"
      },
      "keywords": [
        "quantity surveyors for fit-outs in Kenya",
        "quantity survey firm for refurbishments in Kenya",
        "construction project managers for fit-out projects in Kenya",
        "quantity surveyors for office fit-outs in Kenya",
        "quantity surveyors for refurbishments in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/fit-outs#service",
      "name": "Quantity Surveying and Project Management for Fit-Outs and Refurbishments in Kenya",
      "serviceType": [
        "Quantity surveying for fit-out projects",
        "Quantity surveying for refurbishment projects",
        "Construction project management for fit-out and refurbishment projects"
      ],
      "description": "Protect your fit-out budget with quantity surveyors in Kenya. Cut waste, check contractor quotes and open on time. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/fit-outs",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/fit-outs#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/fit-outs#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-fit-outs-in-kenya-working-with-a-client-from-an-office-refurbishment-plan-to-completion.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-fit-outs-in-kenya-working-with-a-client-from-an-office-refurbishment-plan-to-completion.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/fit-outs#breadcrumb",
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
          "name": "Fit-Outs & Refurbishments",
          "item": "https://crestcostconsultants.com/fit-outs"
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
<main id="content" class="crest-page crest-fit-outs">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Fit-Outs</span></span></span> <span class="ln"><span class="w"><span style="--i:4">in</span></span> <span class="w"><span style="--i:5">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Lean, exact quantity surveyors for fit-outs in Kenya. We check your contractor’s list against what your space really needs, so you spend on what shows and skip what doesn’t.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>7%-10% average saving</strong> when we start early</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>The real cost</strong> before you sign the lease or the contractor</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>The contractor’s list checked</strong> against what your space needs</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>Spend where clients look:</strong> reuse, repaint, reconfigure</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>What’s behind the walls allowed for,</strong> with no savings on structure, wiring or fire exits</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>Your opening date protected</strong></span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>Quotes checked against today’s prices,</strong> and you pay for finished work only</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt"><strong>Guaranteed accountability</strong></span></li>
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
       2. QUANTITY SURVEY FIRM FOR REFURBISHMENTS IN KENYA WHERE A LATE OPENING COSTS YOU RENT AND CLIENTS
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_fit_outs_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other five.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Refurbishments in Kenya <span>Where a Late Opening Costs You Rent and Clients</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_fit_outs_image() ); ?>" alt="A fit-out in Kenya, from the empty space to the finished interior" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re fitting out or refurbishing an office, shop, restaurant, clinic or rented space in Kenya, choosing the right Quantity Survey Firm for Refurbishments in Kenya can make all the difference, whether you’re pricing the work, mid-way through it or counting days to opening. Here’s why.</p>
          <p>Our team has worked on a bank headquarters remodel,bank branches changeover, an Airline office, a high end presidential office, indoor play park, and a hospital branch where the finish had to be right and the date couldn’t move. We have experience on the contractor’s side, where our team spent years estimating, pricing complex tenders, and managing live site operations.</p>
          <p>Having operated extensively inside both contractor organizations and professional QS consultancies, we understand pricing from the inside out, from line-by-line market rate builds to high-level cost planning, ensuring every quotation and claim is rigorously audited.</p>
          <div class="wh-more" id="ab-more">
            <p>You already know how this feels. The lease is signed and the rent is running. You asked for quotes and got three prices, far apart. You can’t tell which line is padded, because you’re not in construction, and the people who could tell you are the ones who want the job. You wanted the look that tells clients who you are, and the figure went past what you have.</p>
            <p>Then the walls open. Old wiring. A leaking pipe. “While we’re at it.” Each is a variation (a change to the agreed work) you approve, because the job stops if you don’t. Every week unfinished is rent on a space you can’t use and clients you can’t see.</p>
            <p>Or the problem started earlier. The quote was one lump sum with no bill of quantities (BoQ, the itemised list of work and materials), so nobody could say what was in the price and what wasn’t.</p>
            <p><strong>You are not alone, and it isn’t because you’re careless.</strong> You trained for your own profession, and nobody taught you to tell a fair price from a padded one. Our team knows how a list is priced and how an extra gets presented, and we tell you when one doesn’t hold, before you pay it. We also look for the cheaper way to get the same look. In one office, repainting the existing partitions instead of adding glass kept the job inside budget.</p>
            <p><strong>Crest Cost Consultants was built for exactly this moment.</strong> It exists for the owner who needs a fit-out to land on budget and on date, with someone who speaks both the site and the money.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR FIT-OUT PROJECTS IN KENYA KENYA WHO KNOW WHY REFURBISHMENTS OVERRUN
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four checks on Deep,
       two by two; the closing paragraphs beside a photo (crest_fit_outs_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Fit-Out Projects in Kenya Kenya <span>Who Know Why Refurbishments Overrun</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have engaged construction project managers for fit-out projects in Kenya before, or simply relied on a contractor. The quote looked fair, then the walls opened and the extras began. Or you got one lump sum with no breakdown and couldn’t tell what was in it. Or you paid for a firm’s name and found your small job was an afterthought.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That’s what happens when a fit-out is priced from a template. A figure per square metre can’t see your wiring, your air-conditioning or your plumbing, and guides warn that existing electrical, cooling and plumbing may need upgrading before the interior work starts. Prices also move fast. Paints rose 8.43% and electrical fittings 6.27% in one quarter this year, so a quote from March isn’t a price for June. And when extras are agreed on site and written nowhere, nobody can say what the space was supposed to cost.</p>
        <p>The damage goes beyond the budget. Each week unfinished is rent on a space you can’t use and clients you can’t see. Cutting the wrong corner, in wiring, fire exits or anything structural, puts people at risk.</p>
      </div>
    </div>

    <!-- the four checks (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages); "Crest Cost
         Consultants" links to the home page (the Word file's comment) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead"><a href="https://crestcostconsultants.com/" style="color:#fff !important;text-decoration:underline !important;">Crest Cost Consultants</a> doesn’t treat your space as a file or a template.</span> We built our approach around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every line against today’s prices and compare quotes, so you don’t pay for a padded one.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual space, finishes and building rules, including the landlord’s working hours, access and deposits, so the budget fits the job.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We log every extra against the original plan and check each payment against the work done, so you can say where the money went.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> Our lead QS has priced work and run sites, so he knows what a job takes. We look for the cheaper way to the same look, and no saving ever comes from structure, wiring or fire exits.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_fit_outs_close_image() ); ?>" alt="A quantity surveyor in Kenya checking a fit-out contractor’s list on site" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>That’s what clients tell us they value: honest advice, accurate numbers and knowing where they stand. As one put it: <em>“I really wanted to know where every coin is going and how I’m spending it.”</em></p>
          <p>We don’t just work out what your fit-out might cost. <strong>We question the list, track every change and challenge what doesn’t add up</strong>, so the space opens on budget and on date.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the problem section. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR FIT-OUTS AND REFURBISHMENTS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Fit-Outs and Refurbishments in Kenya</span></h2>
        <p class="pm-sub">Every stage of a fit-out is a moment money leaves your account. <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants services</a> help you check each one.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Fit-Out and Refurbishment Feasibility Studies</h4>
            <p>We assess whether your proposed fit-out or refurbishment is financially viable. We prepare preliminary budgets and cash-flow forecasts, helping you understand the likely costs before committing funds.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Fit-Out and Refurbishment Feasibility Studies</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project Scope and Requirements Planning</h4>
            <p>We define the work required, including layouts, finishes, fittings, materials and building services. Everyone understands what is included, what is excluded and what the project must deliver.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Fit-Out and Refurbishment Planning and Budgeting</h4>
            <p>We prepare detailed Bills of Quantities (BOQs) and cost plans for materials, labour and installations. We also review contractor quotations to identify missing items, incorrect quantities and inflated rates.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Fit-Out and Refurbishment Planning and Budgeting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project Risk Assessment and Management</h4>
            <p>We identify risks such as hidden defects, material price changes, structural issues, access restrictions and approval delays. We recommend practical measures to prevent unexpected costs and disruptions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor Selection and Tender Management</h4>
            <p>We obtain and compare contractor quotations, assess experience and capabilities, and identify pricing gaps. We help you select reliable contractors offering value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Fit-Out and Refurbishment Project Management</h4>
            <p>We coordinate contractors, consultants and suppliers, overseeing the work against agreed budgets, timelines and specifications. You have professionals managing the project on your behalf.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Fit-Out and Refurbishment Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Project Monitoring and Progress Reporting</h4>
            <p>We inspect work at key stages, check workmanship and track progress against approved plans. You receive regular reports and photos showing completed work, delays and outstanding issues.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Project Cost Control and Budget Management</h4>
            <p>We track expenditure against your approved budget, verify contractor payment claims and assess additional costs before approval. You know where your money is going and can prevent unnecessary spending.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Project Scheduling and Resource Management</h4>
            <p>We prepare and monitor construction programmes, coordinating labour, materials and deliveries. We identify delays early and help keep the project on schedule.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Project Risk, Issue and Change Management</h4>
            <p>We assess proposed changes and unexpected site issues for their cost and time implications. We document variations before approval, helping prevent budget overruns and disputes.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Stakeholder Management and Communication</h4>
            <p>We coordinate communication between you, contractors, consultants, suppliers and property managers. We track decisions and responsibilities to keep everyone working towards the same goals.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Project Completion, Snagging and Handover</h4>
            <p>We inspect completed works, identify defects and unfinished items, and follow up on corrections. You receive a clear record of outstanding issues before accepting the space.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion, Snagging and Handover</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Project Completion and Contract Closure</h4>
            <p>We verify completed work, review contractor claims and variations, and support final account settlement. You close the contract with outstanding obligations and payments accounted for.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile contractor payments, variations and additional costs against the approved budget. You receive a clear report showing what the fit-out or refurbishment actually cost.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Post-Project Review and Lessons Learned</h4>
            <p>We compare actual costs and timelines against the original plan, explaining any differences. The findings help you budget more accurately for future fit-outs and refurbishments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Project Documentation and Records Management</h4>
            <p>We organise drawings, as-built plans, warranties, certificates, manuals and payment records. You have the documents needed for maintenance, future renovations and property management.</p>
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
       6. SHARP-EYED FREE QUANTITY SURVEYOR COST REVIEW IN KENYA FOR FIT-OUTS AND REFURBISHMENTS
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Sharp-Eyed Free Quantity Surveyor Cost Review in Kenya <span>for Fit-Outs and Refurbishments</span></h2>
        <p class="cs-sub">Know your real fit-out cost, cost per square metre and reopening date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your office fit-out, retail unit, restaurant, hotel refurbishment or building upgrade stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a space, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per square metre, split between strip-out, services and finishes, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when trading or rent starts again.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your space.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, lease dates and reopening date.</p></li>
          <li><p class="dc-name">A 12-point fit-out cost-control checklist</p><p>to take to every meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have a space and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it; "Based abroad" links to the Diaspora Hub page
             (the Word file's comment) -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">Based abroad</a>? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a facilities manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a landlord, co-director, financier or facilities manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. QUANTITY SURVEYORS IN KENYA WHO WATCH YOUR FIT-OUT MONEY FROM LEASE TO LAST COAT
       The Our Story page's reading column (.os-sec, on White): the title centred, the five paragraphs in a readable column; "Crest Cost
       Consultants" in the first links to the Our Story page (the Word file's comment).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="fo-why" aria-labelledby="fo-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="fo-why-title">Quantity Surveyors in Kenya Who Watch Your Fit-Out Money <span>from Lease to Last Coat</span></h2>
      <div class="os-copy">
        <p><strong><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> keeps the full cost of your fit-out in one pair of hands.</strong></p>
        <p>On a fit-out, everyone sees a slice. The designer sees the look. The contractor sees the work. The landlord sees the rules. Almost nobody’s job is to watch what each change does to your budget and your opening date, and that gap is where money disappears.</p>
        <p>A contractor knows how to build, but he’s also the one pricing the work and telling you what you owe. Nobody is checking him.</p>
        <p>Crest Cost Consultants fills the gap. We have priced work and run sites on the contractor’s side, so we know how a list gets padded and how an extra gets presented. We also know a fit-out is a chain: the lease sets the deadline, the design sets the list, the list sets the quote, the extras set the final bill, and the opening date sets when clients walk in. Every link ends in your pocket.</p>
        <p>So we don’t treat your fit-out as a job to be completed. We treat it as your money becoming a space that works for you, and we watch that closely.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       8. THE SIX HEADED POINTS THAT FOLLOW (Early Cost Control... to One Firm from First Quote to Final Bill)
       The Contractors page's design (#crest-edge): a Deep band, the six points as numbered rows, all showing, then the closing line. The
       Word file gives these points no heading of their own (they follow the paragraphs above), so the band has no title.
       ================================================================== -->
  <section id="crest-edge" aria-label="Six ways we keep your fit-out money in sight">
    <div class="eg-wrap">
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Early Cost Control: 7%-10% Average Saving</h3>
            <div class="eg-body">
              <p>Most critical financial decisions are made before a contractor ever steps on site, from selecting the space to defining the build scope. Crest Cost Consultants integrates into your project at the very inception stage, joining the initial round-table discussion alongside the Architect, Project Manager, and Engineers as you deliver your brief. By establishing clear preliminary cost thresholds from day one, we set firm financial guardrails that guide the design team, preventing costly redesigns and budget overruns down the line. Clients who involve us at the brief stage save an average of 7%–10%, whereas owners who call us after work has started have often already committed 20%–25% in unnecessary expenses.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Space Judgement</h3>
            <div class="eg-body">
              <p>A list can look fair and make no sense in your actual space. Old wiring, old pipes and the landlord’s working hours change the real cost. We check the list against the space you’re really in.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Extra Questioned</h3>
            <div class="eg-body">
              <p>“While we’re at it.” “We found a leak.” Most people pay, because the job stops if they don’t. We ask six questions first. Why has this come up? Was it in the original price? Do you need it? Is the quantity right? Is the rate fair? Whose cost is it? You stop treating every new cost as unavoidable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Overruns start as small errors nobody caught: a short quantity, a brand swapped on the list, a rate from last quarter. We check before it reaches you.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">A Second Opinion Before You Pay</h3>
            <div class="eg-body">
              <p>We check each payment request against the work done, so money leaves your account for finished work, and you can see where it went.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">One Firm from First Quote to Final Bill</h3>
            <div class="eg-body">
              <p>The designer, the fundi and the landlord each see a slice. We hold the full cost picture, so you stop asking three people what one decision means for the whole job.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We’d rather tell you today that your budget is too low or a quote is padded than let you find out with the rent running. Independent quantity surveying means making the real cost visible, not making the process look smooth.</p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after the
       numbered rows. -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       9. CONSTRUCTION PROJECT MANAGERS IN KENYA FOR FIT-OUTS WHERE EVERY SHILLING HAS TO SHOW
       The Contractors page's design (#crest-fit, its styles and scroll motion): eight views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_fit_outs_fit_images() in
       functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_fit_outs_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Construction Project Managers in Kenya for Fit-Outs <span>Where Every Shilling Has to Show</span></h2>
        <p class="wk-sub">Crest Cost Consultants isn’t the right quantity surveyor for every job. Here are some of the <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> we help most, so you can tell in a minute whether we fit yours.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You’re about to sign a lease</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['lease'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The rent looks fair, but the space needs work, and nobody has priced it. We cost the fit-out before you commit, so a cheap rent on a space that needs a costly fix doesn’t catch you out.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re holding a lump-sum quote you can’t judge</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['lumpsum'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>One figure, no breakdown. We go through it for missing items, wrong quantities and padded rates, and compare it with what the space needs.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The walls are open and the extras are arriving</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['extras'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Old wiring. A leaking pipe. “While we’re at it.” We check each extra against the original price and each payment against the work done, so you pay for progress, not pressure.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re opening on a date</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['opening'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A restaurant, clinic, salon or shop has a day clients are told to come. We catch the variations and delays that push it back.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re a landlord upgrading older space</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['landlord'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Older buildings still face high vacancy and stiff competition for tenants. We cost the upgrade against what it can earn, so the work you pay for is the work that fills the space.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your fit-out has already gone wrong</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['wrong'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Costs have jumped or the work has stalled. It isn’t too late. We go through the records, quantities, prices and contract, and tell you what you’ve paid for and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The clients we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>They want accurate numbers over comfortable guesses, honest advice over reassurance and long-term value over the lowest fee. They pay against finished work, decide on evidence and deal with problems while they’re small. That’s the standard Crest Cost Consultants is built around.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we’re not for</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['notfor'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We’re not the right firm for a very small job, where our fee could be close to what we’d save you. We’ll say so on the first call and point you to someone who can help. We’re also not for anyone who wants a quick, unchecked estimate, or a quantity surveyor to punish a contractor.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       10. SEE WHAT OUR CLIENTS SAY ABOUT OUR QUANTITY SURVEY SERVICES (again)
       The second set of quotes (the Diaspora page's #crest-say-again: the shared styles and slider), on Paper, who said it under each.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">See What Our Clients Say <span>About Our Quantity Survey Services</span></h2>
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
       11. SETTLED-MIND QUANTITY SURVEYORS IN KENYA WHO HELP YOU OPEN ON PLAN
       The Housing page's form of the home page's design (#crest-win): the title centred and its line, the quote and "On a fit-out, that
       looks like this:" in the reading column, the five lines as ticks beside the photo (crest_fit_outs_win_image() in functions.php), the
       closing paragraph under them.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Settled-Mind Quantity Surveyors in Kenya <span>Who Help You Open on Plan</span></h2>
      <p class="wn-sub">Crest Cost Consultants gives you what most fit-out owners never have mid-job: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. As one put it: <em>“Peace of mind. He was very honest and I appreciated it.”</em></p>
          <p class="wn-lead">On a fit-out, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what the job will cost before you commit.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what’s been spent, what’s been done and what’s left.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell a fair payment request from a pressured one.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what each extra costs before you say yes.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can get on with running your business without wondering what’s happening on site.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_fit_outs_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client in a finished fit-out on opening day" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">On opening day, you walk in knowing the decisions made sense, every shilling is accounted for and the space looks the way you wanted. You get there without weeks of wondering what was happening behind the scenes.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after "...Who Help You
       Open on Plan". -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO TREATS YOUR FIT-OUT BUDGET AS HARD-EARNED MONEY
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors in Kenya <span>Who Treats Your Fit-Out Budget as Hard-Earned Money</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Meet the founder of Crest Cost Consultants</p>
        <div class="fd-copy">
          <p>Stephen Mwangi first heard about quantity surveying in high school, through his brother. School fees ruled out his first plan, aviation, and construction pulled him in. He started practising in 2018, while still at campus, working for a contractor.</p>
          <p>The work that gave the profession its weight was fitted-out space. He worked on a high-stakes remodel at Equity’s Upper Hill headquarters, where the workmanship had to be top notch. During COVID, he ran both the QS work and the site management for Absa’s Rongai branch, part of the Barclays-to-Absa changeover, on his own.</p>
          <p>What drives his team is accountability. When you work for someone else, the responsibility stops above you. When it’s your own firm, it stops with you. And behind every fit-out is someone’s hard-earned money, whether it’s a first office, a first clinic or a restaurant that has to open on a date.</p>
          <div class="wh-more" id="fd-more">
          <p>He also saw what clients put up with in traditional practices: copy-and-paste estimates, slow responses and a consultant who disappears until the invoice. So Crest Cost Consultants is a lean team, where anyone we employ reports directly to the lead QS. We treat every job as its own, put accuracy and honesty first and would rather tell you an uncomfortable truth today than a comfortable one that costs you later. We’re also building towards a more transparent, technology-led way to track cost and progress.</p>
          <p>That belief goes beyond our client work. We’ve supported community projects, including an access road and perimeter upgrade for an estate in Ruaka.</p>
          <p class="fd-close">We’re not just helping people fit out spaces. We’re helping them turn years of hard work into a place that works for them.</p>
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
       13. QUANTITY SURVEYORS FOR FIT-OUTS IN KENYA WHO STAND BEHIND THEIR WORK
       The Energy page's form of the Contractors page's guarantee (#crest-guarantee, its styles): on Paper, the shield seal, the title
       centred, the question in bold, then the two paragraphs ("50+ clients and projects worth more than KES 10.34 billion" links to the
       Case Studies page, the Word file's comment); "What the Guarantee Means" on a Deep panel with the ten ways in two columns and the line
       on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors for Fit-Outs in Kenya <span>Who Stand Behind Their Work</span></h2>
        <p class="gt-lead">What if you could start your fit-out knowing that someone is looking for every avoidable cost before it reaches your board or your landlord?</p>
        <p>That is the thinking behind our Move-In-Ready Guarantee.</p>
        <p>It comes from our Lead QS’s experience on <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">50+ clients and projects worth more than KES 10.34 billion</a>, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the ten ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on project cost.</p>
          <p>It comes from the ways we find and remove avoidable cost on a fit-out or refurbishment:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing rates for partitions, ceilings, joinery, glass and imported finishes against current prices</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors, subcontractors and fundis where there is room</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotations line by line, not accepting the first price or a lump sum</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Measuring Cat A and Cat B works, first-fix and second-fix mechanical, electrical and plumbing (MEP) services properly, and correcting wrong quantities early</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Keeping long-lead and imported items on their own line, with lead times flagged</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting scope that doesn’t justify its cost, before it is built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding other ways to get the same look, never touching fire, life-safety or structural requirements</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every variation before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing claims, including delay claims linked to landlord approvals and restricted working hours, against the contract</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing spend with the approved budget and your landlord’s fit-out allowance as work progresses</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is appointed and orders are placed, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that can already be 20–25% into avoidable extra spend.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       14. THE GUARANTEE HAS TWO SIDES
       The Energy page's form of the Contractors page's promises (#crest-sides, its styles and "Read more" buttons): the title centred, the
       two commitments one under the other, the later lines of each opening with its round button; "And What If Things Still Go Wrong?" as
       a centred heading over its paragraphs; "What You Are Really Getting" on a Deep panel ending in the four short lines in bright Teal.
       ================================================================== -->
  <section id="crest-sides" aria-labelledby="crest-sides-title">
    <div class="gs-wrap">
      <h2 class="gs-title" id="crest-sides-title">The Guarantee <span>Has Two Sides</span></h2>
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Commitment</h3>
          <div class="gs-body">
            <ul class="gs-ifs">
              <li>You will know where your money is going, as the project develops.</li>
              <li>We report in budget, committed, forecast and variance, so you have one set of numbers for your board.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>If the cost changes, you will know why and see what it does to the total.</li>
                <li>You get clear updates on site progress and the financial position.</li>
                <li>We tell you the truth from the first meeting. If your budget can’t buy the look you want, we say so. If a price doesn’t make sense, we challenge it. If a saving would compromise fire, life-safety or structural requirements, we won’t recommend it.</li>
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
            <p class="gs-point">We will do our part to help keep your project dispute-free, but a fit-out involves more than our actions alone.</p>
            <p>That also depends on you honouring your side of the contract: paying when properly due, giving design and finish decisions on time, fixing the specification before it is procured, obtaining landlord approvals, approving work within the agreed period and following the agreed procedures and our advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we manage the cost and contract side actively. We identify problems early, record decisions, assess claims objectively, price every variation and keep the position visible. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>Fit-outs are complex. Layouts change. Landlord requirements and night-only working hours shift the programme. Imported prices and lead times move. Contractors make claims. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a project won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and amicable settlement before it grows. Our work is also backed by professional indemnity insurance, an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Move-In-Ready Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start early, and we will work to save you about 7%. Stay with us through the works, and every line of the cost has an owner. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect the Budget.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR REFURBISHMENTS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the eleven questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Our Quantity Survey Services for Refurbishments in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do During a Property Refurbishment, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor manages the financial side of your refurbishment. We assess the scope of work, measure quantities, prepare or review Bills of Quantities, assess contractor quotations, monitor expenditure, evaluate variations, administer and manage contracts and review payment claims.</p>
            <p>Refurbishment can be particularly difficult to price because you are working with an existing building. What looks like a simple renovation can uncover additional work once walls, floors, ceilings, services or finishes are opened up.</p>
            <p>Our job is to help you understand <strong>what the work should cost, what actually needs to be done and whether you are being charged fairly</strong>, before unnecessary costs begin eating into your budget.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Refurbish a Property in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>There is no single refurbishment rate that applies to every property.</p>
            <p>The cost depends on the property's size, location, existing condition, intended use, quality of finishes, extent of alterations, mechanical and electrical requirements, structural work and the condition of existing services.</p>
            <p>A cost-per-square-metre figure can provide an initial indication, but it cannot tell you what your particular property will require.</p>
            <p>At Crest Cost Consultants, we assess the <strong>actual scope and condition of the refurbishment</strong> to establish a more realistic budget and identify the areas most likely to affect your final cost.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for a Refurbishment?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p><strong>Before you start demolition, appoint a contractor or commit your refurbishment budget.</strong></p>
            <p>For a refurbishment project, the ideal time to hire a Quantity Surveyor (QS) is at the very inception stage, the exact moment you begin defining your operational brief alongside your Architect, Project Manager, and Engineers. Because refurbishments carry high exposure to unforeseen structural conditions, demolition complications, and complex MEP retrofits, having a QS at the initial table establishes crucial preliminary budget thresholds that keep the design team focused on financial realities, preventing frustrating and expensive design revisions as concepts move from High-Level Design (HLD) to detailed execution plans. By establishing an itemized Bill of Quantities (BoQ) and setting tight financial guardrails before you freeze designs, sign a lease, or commit to contractor quotes, an early-engaged QS protects your contingency, strips out non-transparent lump sums, and secures average cost savings of 7%–10% compared to the 20%–25% premiums typically suffered when cost management is introduced mid-construction.</p>
            <p>Early involvement allows us to assess the proposed scope, establish a realistic budget, identify unnecessary expenditure and help you understand where the biggest cost risks are likely to sit.</p>
            <p>This is particularly important when an existing property has unknown defects or outdated services.</p>
            <p>You can still engage us after work has started, but by then you may already have committed money to a scope that was never properly costed, or accepted variations that could have been challenged earlier.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can Crest Cost Help Me Avoid Being Overcharged During a Refurbishment?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes, we independently assess quantities, scrutinise contractor rates, compare quotations, review payment claims and question costs that do not appear justified by the work being carried out.</p>
            <p>We also assess variations when additional work is discovered or requested.</p>
            <p>The objective is not to reject every additional cost. Some refurbishment discoveries are genuine and unavoidable. <strong>The question is whether the additional cost is necessary, properly measured, reasonably priced and supported by the work involved.</strong></p>
            <p>That gives you a stronger basis for deciding what to pay rather than simply accepting the contractor's figure.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">Do I Really Need a Bill of Quantities for a Property Refurbishment?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>For many substantial refurbishments, a properly prepared or reviewed Bill of Quantities can make a significant difference.</p>
            <p>It breaks the refurbishment into measurable items so contractors can price the same scope, making quotations easier to compare and giving you a cost baseline against which expenditure and variations can be assessed.</p>
            <p>This becomes particularly valuable when different contractors give you very different prices.</p>
            <p>Without adequate cost documentation, it can be difficult to tell whether you are comparing like-for-like quotations, or whether a low initial price simply leaves room for expensive additions later.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Help Me Manage a Property Refurbishment While I Am Living Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes, we understand the difficulty of refurbishing a property in Kenya when you cannot be physically present to inspect the work, question costs or approve every decision.</p>
            <p>Our quantity surveying and project oversight services can help you monitor expenditure, review payment requests, assess variations, track progress against the agreed scope and understand changes affecting your budget.</p>
            <p>You should not have to rely entirely on photographs, WhatsApp updates or the contractor's word to understand where your money is going.</p>
            <p>Our role is to provide <strong>independent eyes on the financial side of the refurbishment</strong>, so you have a clearer picture of what is happening on the ground and what you are paying for.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Reduce My Refurbishment Costs Without Compromising Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes, we look for savings by challenging unreasonable rates, correcting quantity errors, comparing competitive quotations, identifying unnecessary work and controlling variations.</p>
            <p>Where appropriate, we can also explore value engineering, finding alternative ways to achieve the required function, appearance or performance at a lower cost.</p>
            <p>But refurbishment savings should not mean simply choosing the cheapest material or removing work that the property genuinely needs.</p>
            <p><strong>We look for waste before we look for quality.</strong></p>
            <p>Structural requirements, safety, essential services and the intended performance of the refurbished property should not be compromised simply to make the initial budget look smaller.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">What Is the Crest Cost Cost Certainty Guarantee for Refurbishment Projects?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Our <strong>Cost Certainty Guarantee</strong> is built around early cost control, financial transparency and accountability.</p>
            <p>Where Crest Cost is involved from the beginning and the agreed conditions are met, we target <strong>7–10% savings in project cost</strong> through measures such as reviewing rates, correcting quantities, comparing competitive quotations, identifying unnecessary expenditure, value engineering and controlling variations.</p>
            <p>The actual opportunity depends on the condition of the property, the original scope, contractor pricing and the costs available to challenge.</p>
            <p>We also commit to something equally important: <strong>you should understand why your refurbishment budget changes.</strong></p>
            <p>If previously unknown defects, design changes or additional requirements arise, we will help establish what has changed, why it is required and whether the associated cost is reasonable.</p>
            <p>The goal is not to pretend refurbishment will never change. It is to prevent unexplained costs from quietly becoming your problem.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy for My Refurbishment?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Start by checking that the quantity surveyor is properly registered with BORAQS, licensed to practise and has experience relevant to the type and scale of refurbishment you are undertaking.</p>
            <p>Then ask how they will establish the scope, verify quantities, assess contractor rates, monitor expenditure and deal with variations.</p>
            <p>For refurbishment, practical experience matters too. You want someone who understands that the condition of an existing property can change the commercial picture once work begins.</p>
            <p>At Crest Cost, we believe trust should be supported by <strong>professional standards, accurate measurement, transparent reporting and clear accountability</strong>, not promises alone.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a fit-out or refurbishment project, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on the size of the space, existing building conditions, scope of alterations, specifications and duration. Whether you are fitting out new office space, refurbishing a commercial building, upgrading a hotel, renovating retail premises or modernising an existing property, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers condition assessments, cost planning, Bills of Quantities, tender documentation, contractor procurement, valuations and cost control. This includes assessing finishes, partitions, ceilings, flooring, mechanical and electrical upgrades, plumbing, lighting and other building modifications.</p>
            <p>Project management covers implementation planning, contractor and consultant coordination, procurement, programme monitoring, quality oversight, risk management and delivery. Particular attention is given to working around existing building conditions, managing unforeseen works and minimising disruption to ongoing operations.</p>
            <p>We encourage property owners, developers and businesses to view these professional services as an investment in protecting their budgets and avoiding unnecessary expenditure, costly variations, delays and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the project scope, inspect or review the available documentation and establish the required services. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your fit-out or refurbishment project.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">How Do I Get Started With a Property Refurbishment?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Start by understanding <strong>what the property actually needs and what the refurbishment is likely to cost</strong> before committing your money.</p>
            <p>Our free Project Feasibility Consultation for projects within Nairobi gives us time to understand the property, what you want to change, its intended use, your budget and the outcome you are trying to achieve.</p>
            <p>We can discuss the likely scope of work, major cost drivers, professionals you may need, potential refurbishment risks and the next steps worth taking.</p>
            <p>You do not need to have everything figured out.</p>
            <p>If you have drawings, photographs, an existing contractor quotation, previous cost estimate or proposed scope of work, bring them. If all you have is a property and an idea of what you want to change, <strong>we can start there.</strong></p>
            <p>Visit us at <strong>Royal Offices, 4th Floor, Room 49, Mogotio Road</strong>, Westlands, Nairobi or arrange a virtual consultation, or contact us about a meeting outside Nairobi.</p>
            <p><strong>Before you start changing the property, understand what the changes could cost.</strong></p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Assurance & Protection, then the call to action in the quieter line treatment,
       after the FAQ. -->
  <?php crest_results( 5, 'deep', 'h3' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       16. RESOURCES FOR FIT-OUT AND REFURBISHMENT PROJECTS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words (its card names and link labels), as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources for <span>Fit-Out and Refurbishment Projects</span></h2>
        <p class="rs-sub">Whether transforming commercial premises, upgrading occupied buildings or adapting existing facilities for new uses, <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">our resources provide practical guidance</a>, industry insights and useful tools to help you manage costs, coordinate works and achieve the intended result without unnecessary expenditure.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and News</h3>
          <p>Stay informed on developments affecting fit-out and refurbishment projects in Kenya. Explore updates on construction costs, material prices, workplace and retail trends, building regulations and industry developments, with insights into how they affect project budgets, procurement and delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and News', 'Explore Blog and News' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on budgeting, measuring and pricing fit-out and refurbishment works. Learn about interior finishes, partitions, ceilings, flooring, mechanical and electrical upgrades, refurbishment contracts, procurement and managing work in existing buildings.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore Guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Use practical tools to estimate project costs, material quantities and key construction requirements. Support early budgeting for flooring, ceilings, partitions, painting, finishes and other common fit-out and refurbishment works.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore Calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Build your understanding of quantity surveying, cost management and contract administration for fit-out and refurbishment projects. Find explanations of bills of quantities, measurements, valuations, variations, provisional sums, claims and final accounts.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base', 'Visit the Knowledge Base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction Index</h3>
          <p>Follow construction material, labour and related cost movements that influence fit-out and refurbishment budgets. Use relevant market information to assess supplier quotations, compare rates and understand the cost implications of different specifications and finishes.</p>
          <?php crest_resource_more( 'index', 'Construction Index', 'View the Construction Index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project Cost Review</h3>
          <p>Have your refurbishment or fit-out estimates, bills of quantities and contractor quotations independently reviewed. We examine quantities, rates, specifications, omissions and potential cost exposures to help you understand what the proposed works should cost before committing your budget.</p>
          <?php crest_resource_more( 'review', 'Project Cost Review', 'Request a Project Cost Review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about fit-out and refurbishment costs, contractor quotations, existing building conditions, variations, material specifications, project timelines, interim payments and final accounts.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Browse FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Discover opportunities to contribute to work that demands accuracy, integrity, sound commercial judgement and practical understanding of construction and project delivery.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore Careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Access learning opportunities that support professional growth in cost planning, measurement, procurement, contract administration, project management and the commercial challenges of refurbishment and fit-out works.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)', 'Explore CPD' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       17. PLANNING A FIT-OUT OR REFURBISHMENT PROJECT? MAKE EVERY SHILLING COUNT. WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Fit-Out or Refurbishment Project? Make Every Shilling Count. <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Fit-out and refurbishment projects require careful financial planning, particularly when working within existing buildings, operational premises or spaces with specific functional and aesthetic requirements. Unforeseen site conditions, changes to existing services, material selections and poorly coordinated works can quickly push costs beyond the original budget. Without proper cost assessment and expenditure monitoring, what begins as a straightforward upgrade can become an expensive and disruptive undertaking.</p>
          <p>At Crest Cost Consultants, we support property owners, developers, businesses and facility managers in assessing project costs, setting realistic budgets and maintaining financial control throughout the works. Whether you are fitting out office space, renovating a hotel, upgrading a retail outlet, refurbishing commercial premises or modernising an existing facility, we provide the cost consultancy and project management support needed to achieve the intended outcome without losing sight of your budget.</p>
          <p>Our approach combines detailed cost assessments, measured schedules of work, contractor tender evaluations, procurement oversight and continuous cost monitoring. We pay close attention to existing building conditions, proposed alterations, material specifications and contractor variations, helping you anticipate additional costs, avoid unnecessary expenditure and coordinate works with minimal disruption to ongoing operations.</p>
          <p class="ak-key">Get your refurbishment or fit-out right without losing control of the budget. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss how we can help deliver your project with greater cost certainty.</p>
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
