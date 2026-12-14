<?php
/**
 * Residential page (/residential/).
 * Used automatically for the page whose URL slug is "residential" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors and Commercial Buildings pages (the page shares their styles: every .crest-contractors rule in
 * style.css covers .crest-residential too): the home page's hero with this page's own headline, line and eight points, then "Companies
 * We Have Worked With", the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. The lists in
 * functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo
 * or figure changed there changes here too. Then, word for word from "Residential.docx" (9 December 2026):
 * "Quantity Survey Firm for Residential Home Builders in Kenya Who Can't Afford a Surprise" (#crest-abroad: the photo beside the first
 * three paragraphs, the round button opens the other four), "...Who Understand Why Home Builds Go Over Budget" (#crest-wrong: the four
 * mechanisms and the closing paragraphs behind "Show More"), "Quantity Survey Services for Residential Home Builders in Kenya" (#crest-pm:
 * the sixteen services by stage, each linking to its own page), "What Residential Homebuilders in Kenya Say..." (#crest-say), the free
 * review (#crest-consult: points 06-08, who it is for and how it works behind "Show More"), "Why Home Builders Trust Our Quantity Survey
 * Firm in Kenya" (#re-why: five paragraphs in the Our Story page's reading column), "What Makes Crest Cost Consultants Different for
 * Home Builders?" (#crest-edge: rows 05-06 and the closing behind "Show More"), the six views with photos (#crest-fit, photos in
 * crest_residential_fit_images(); the last three behind "Show More"), "What Our Clients Say About Our Construction Project Management
 * Services" (#crest-say-again), the comparison (#crest-compare: three options showing, the rest behind the round button), "...Who Know
 * What Your Win Looks Like" (#crest-win), the founder (#crest-founder: the later paragraphs behind "Show More"), the Every-Coin Guarantee
 * (#crest-guarantee) and its two sides (#crest-sides), the FAQ (#crest-faq), "Resources to Help You Build with Confidence"
 * (#crest-resources: all nine cards, in the Word file's words) and "Planning to Build Your Home or Need Clarity on Costs?" (#crest-ask:
 * the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at seven places: the five "Results at a Glance" groups and the call to action (crest_results()
 * and crest_cta() in functions.php) sit after the four mechanisms (group 1, the card), after the first quotes (group 3, the line), after
 * "Why Home Builders Trust..." (group 2, the card), after the views (group 4, the card) and after the founder (group 5, the line); the
 * two spots left, after the comparison and after the FAQ, get the call to action alone (the Teal Dark band, then the card).
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 9 December 2026 (which names the page https://crestcostconsultants.com/residential).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Residential page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Residential Home Builders in Kenya';
$crest_seo_desc  = 'Know what your home should cost before you build. Save 7-10% on cost without losing safety and quality, guaranteed. Book FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for residential home builders in Kenya, quantity survey firm for residential home builders in Kenya, construction project managers for residential home builders in Kenya, quantity surveyors for residential builds in kenya, quantity surveyors for residential building owners in kenya';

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
      "@id": "https://crestcostconsultants.com/residential#webpage",
      "url": "https://crestcostconsultants.com/residential",
      "name": "Quantity Surveyors for Residential Home Builders in Kenya",
      "headline": "Quantity Surveyors for Residential Home Builders in Kenya",
      "description": "Know what your home should cost before you build. Save 7-10% on cost without losing safety and quality, guaranteed. Book FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/residential#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/residential#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/residential#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/residential#service"
      },
      "keywords": [
        "quantity surveyors for residential home builders in Kenya",
        "quantity survey firm for residential home builders in Kenya",
        "construction project managers for residential home builders in Kenya",
        "quantity surveyors for residential builds in Kenya",
        "quantity surveyors for residential building owners in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/residential#service",
      "name": "Quantity Surveying and Project Management for Residential Home Builders in Kenya",
      "serviceType": [
        "Quantity surveying for residential buildings",
        "Construction project management for residential buildings"
      ],
      "description": "Know what your home should cost before you build. Save 7-10% on cost without losing safety and quality, guaranteed. Book FREE cost review.",
      "url": "https://crestcostconsultants.com/residential",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/residential#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/residential#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-residential-home-builders-in-kenya-explaining-a-project-to-a-client.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-showing-quantity-surveyors-for-residential-home-builders-in-kenya-explaining-a-project-to-a-client.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/residential#breadcrumb",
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
          "name": "Residential",
          "item": "https://crestcostconsultants.com/residential"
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
<main id="content" class="crest-page crest-residential">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Residential</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Home</span></span> <span class="w"><span style="--i:5" class="ch-key">Builders</span></span> <span class="w"><span style="--i:6">in</span></span> <span class="w"><span style="--i:7">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Reliable quantity surveyors for residential home builders in Kenya, whether it’s a first house, a family home or a rental. We work out what it should cost, check what you’re charged and show where every shilling goes.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know the real cost before you buy a bag of cement</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Raise the right amount, not too little and not too much</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent of your contractor, on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Fundi and contractor price lists checked against what’s needed</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Cheaper options with the same function and look considered</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Pay for work done, not work promised</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Every change priced before it is built</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Plain language, terms explained, and a free first conversation in Nairobi</span></li>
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
       2. QUANTITY SURVEY FIRM FOR RESIDENTIAL HOME BUILDERS IN KENYA WHO CAN'T AFFORD A SURPRISE
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_residential_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other four.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Residential Home Builders in Kenya <span>Who Can’t Afford a Surprise</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_residential_image() ); ?>" alt="A home builder’s journey in Kenya, from the plans to the finished house" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you’re building a home in Kenya, you need quantity surveyors for residential home builders in Kenya on your side, whether it’s your first house, a family home or a rental, and whether you’re pricing the plan, choosing a contractor or already mid-build. This is for you.</p>
          <p>Our team has worked with 50+ clients on projects worth more than KES 10.34 billion. Closer to home, that includes bungalows and mansions, most between KES 10 and 30 million. We have worked in both quantity surveying practice and on the contractor’s side, so we know how a price is built up before it reaches you.</p>
          <p>You already know how this feels. You’ve saved for years, or borrowed against it. The plot is yours and the Architect has drawn the house. You ask what it will cost, and you’re handed a list of items and a total in a language you only half follow. You nod, because you don’t want to look like you don’t know. The figure your whole plan stands on is one you can’t check.</p>
          <div class="wh-more" id="ab-more">
            <p>Then the building starts. Cement, steel, labour, each with a price you can’t test. A fundi says more is needed. A quantity was short. “It wasn’t in the original quote.” Every time, money has to come out, and you pay, because a half-built house is worse than an expensive one. Or you skipped the bill of quantities to save the fee, and the savings are going out in top-ups.</p>
            <p>Nobody tells you how often that moment comes round. Each time, you’re deciding on a number you can’t check, with your savings already committed and a friend who has a story about someone who lost money.</p>
            <p>You are not alone in that, and it isn’t because you’re careless. You were never meant to know what a floor of tiles should cost per square metre. Our Lead QS knows how a quantity comes up short, how an extra gets asked for and how a price gets padded. That’s also why he knows when one doesn’t hold up, and he tells you before you pay.</p>
            <p>Crest Cost Consultants was built for exactly this moment. It exists for the person building a home who needs someone on their side of the table, who tells you what the house should cost before you commit, checks every price and payment request, and explains every figure in plain words. If your budget can’t buy the house you’ve drawn, we say so in the first meeting.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR RESIDENTIAL HOME BUILDERS IN KENYA WHO UNDERSTAND WHY HOME BUILDS GO OVER BUDGET
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; then, folded away until the
       Lime "Show More" button opens them (script.js): the third paragraph of the problem, the four mechanisms on Deep, two by two, and
       the closing paragraphs beside a photo (crest_residential_close_image() in functions.php). Without script.js everything shows.
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Residential Home Builders in Kenya <span>Who Understand Why Home Builds Go Over Budget</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may never have hired a quantity surveyor or considered bringing in construction project managers for residential home builders in Kenya. Perhaps you asked a contractor how much the house would cost and were handed a figure on a quote. Perhaps a blog, or a neighbour who built a few years ago, gave you a rate per square metre. Or you have built before, and the house cost more than anyone said it would.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a number that was never built from your house.</p>
        <p>A rate borrowed from someone else’s build can leave you budgeting against prices that no longer exist. A rule of thumb ignores your plot, your finish and the rooms you actually asked for: the family room, the prayer room, the gym. And when changes are agreed over a phone call or a WhatsApp message instead of being recorded against the original budget, it becomes impossible to say where the money went.</p>
        <div class="wh-more" id="wr-more-a">
          <p>The consequences don’t stop at the bill. A budget that was too low can leave you with a half-built house while the loan keeps running. Poor oversight and savings that ignore what the structure needs lead to defects you find after you’ve moved in, and to arguments you didn’t plan for.</p>
        </div>
      </div>
    </div>

    <div class="wh-more" id="wr-more-b">
      <!-- the four mechanisms (the same names and icons as on the home, Diaspora, Developers and Contractors pages) -->
      <div class="wr-mechs">
        <div class="wr-wrap">
          <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, we know your house is not a rate per square metre, a template or a line on someone else’s quote.</span> That is why we built our approach around four mechanisms:</p>
          <ul class="wr-mechs__list">
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Rate Check:</strong> We price your house at today’s rates for your area and finish, test a fundi’s or contractor’s list against them and challenge any rate that is out of line.</p></li>
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The House-Specific Cost Blueprint:</strong> We start from your plot, your plan, your finish level and the rooms you want, not a rule of thumb, so you can raise the right amount of money.</p></li>
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail:</strong> We price every change before it is built, check each payment request against the work on site and keep one record from your first budget to the final bill.</p></li>
            <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We bring site experience to your list, so we know what a fundi’s quote should and shouldn’t include. Any saving we suggest keeps the same function and look, and never comes out of the structure.</p></li>
          </ul>
        </div>
      </div>

      <!-- the closing paragraphs, a photo beside them -->
      <div class="wr-close">
        <div class="wr-wrap wr-close__row">
          <figure class="wr-photo"><img src="<?php echo esc_url( crest_residential_close_image() ); ?>" alt="A quantity surveyor in Kenya walking a client through their project cost" width="1672" height="941" loading="lazy" decoding="async"></figure>
          <div class="wr-close__copy">
            <p>Our approach reflects what clients have told us they value: someone who explains it so it makes sense, honest numbers, not paying for things they didn’t need, and the peace of mind of knowing where the money went.</p>
            <p>Our team has <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">worked on projects worth more than KES 10.34 billion</a>, across residential, commercial, government and data-centre work. We started on the contractor’s side, pricing work and running sites, which is why the numbers we give you are tied to what happens on site.</p>
            <p class="wr-last"><strong>The difference is simple:</strong> we don’t just tell you what your house might cost. We test the assumptions, trace every change and question the costs that deserve questioning.</p>
            <p>So you can decide with a clear head, know where every shilling went and finish the home you set out to build.</p>
          </div>
        </div>
      </div>
    </div>
    <div class="wr-wrap wr-toggle-wrap">
      <button class="wh-toggle lime-toggle" type="button" aria-expanded="false" aria-controls="wr-more-a wr-more-b" data-more="Show More" data-less="Show less" hidden><span class="lime-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the four mechanisms, as on the Contractors page. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. QUANTITY SURVEY SERVICES FOR RESIDENTIAL HOME BUILDERS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Quantity Survey Services <span>for Residential Home Builders in Kenya</span></h2>
        <p class="pm-sub">Every stage of building a home is a money decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">qs and pm services</a> help you make each one with a number you can trust.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Residential Project Feasibility Study Services</h4>
            <p>Before committing your savings to building a home, find out whether your plans and budget add up. We assess the proposed project, prepare a preliminary construction budget and cost plan, and forecast how much money you will need at each stage of construction. We can also assess different building options to show what your available budget can realistically deliver. You make informed decisions about your home before spending money on construction.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Project Feasibility Study Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Residential Building Scope and Requirements Planning</h4>
            <p>A vague building brief can lead to expensive changes, disagreements with contractors and a finished home that does not match what you envisioned. We translate your ideas and requirements into a clear project scope, covering the layout, room sizes, specifications, finishes, fittings, fixtures and building services. We establish exactly what is included in the project, what is excluded and the quality of materials expected. Everyone works from the same requirements, and you know what you are paying for before construction begins.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Residential Construction Planning and Budgeting Services</h4>
            <p>Before construction starts, you should know what building your home is likely to cost, not rely on a contractor's rough estimate. We prepare a detailed Bill of Quantities (BOQ), a priced breakdown of the materials, labour and work required to build your home, using prevailing construction rates in your project location. We separately assess specialist finishes, fittings and imported materials where necessary. Already have a contractor's quotation? We review it for missing items, unrealistic quantities and inflated rates. You get an independently assessed construction budget and a clearer picture of what your money should deliver.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Planning and Budgeting Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Residential Construction Risk Assessment and Management</h4>
            <p>A construction budget can quickly get out of hand when risks are not identified early. We assess factors that could affect your home's cost, quality and completion, including ground conditions, site access, drainage, material price fluctuations, weather, approval requirements and unforeseen construction challenges. We identify potential problem areas, assess their financial implications and recommend appropriate contingency allowances and mitigation measures. You understand the risks before committing your money and have a plan for managing them.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Residential Building Contractor Selection and Tender Management</h4>
            <p>Choosing a contractor based on the lowest quotation can expose you to poor workmanship, incomplete work and unexpected costs. We help you obtain and evaluate competitive contractor quotations, comparing prices against the same scope of work, specifications and quality requirements. We assess each bidder's proposed rates, relevant experience, capacity, registration and previous work, and identify unrealistic pricing or omissions. We also support negotiations and contractor appointment. You make your selection based on value, competence and accountability, not just the cheapest price.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Residential Construction Project Management</h4>
            <p>Building your home should not mean spending every day chasing contractors, coordinating suppliers and resolving problems on site. We manage the construction process on your behalf, coordinating the contractor, architect, engineers, quantity surveyors and other project professionals. We oversee the agreed programme, follow up on project decisions and approvals, monitor progress and address issues that could affect cost, quality or completion. You have an accountable project management team looking after your interests while you focus on your family, work and other responsibilities.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Residential Construction Monitoring and Progress Reporting</h4>
            <p>How do you know whether your contractor has completed the work they are charging you for, especially when you cannot visit the site every day? We monitor construction progress through agreed site inspections, checking completed work against the drawings, specifications and construction programme. We provide written progress reports, supported by dated site photographs, highlighting work completed, workmanship concerns, delays and issues requiring your attention. You stay informed about what is happening on your site without having to supervise every construction activity yourself.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Residential Construction Cost Control and Budget Management</h4>
            <p>A home can cost considerably more than originally planned when payments, material purchases and design changes are not properly controlled. We track project expenditure against your approved construction budget, monitor financial commitments and forecast the likely final cost. Before you make payments, we assess the contractor's claims against work completed and the terms of the contract. We also evaluate variations, additional works and changes to specifications, showing you their financial implications before approval. You maintain control of your construction budget and know where every shilling is going.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Residential Construction Scheduling and Resource Management</h4>
            <p>Construction delays can increase labour costs, disrupt material deliveries and keep your money tied up in an unfinished home. We work with the contractor to establish a realistic construction programme, setting out the sequence of activities, labour requirements, material deliveries and key completion milestones. We monitor progress against the programme, identify delays and follow up on activities that could affect completion. You have a clearer picture of when each stage should be completed and when you can realistically expect to move into your home.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Residential Construction Risk, Issue and Change Management</h4>
            <p>Changing layouts, upgrading finishes and making last-minute decisions can significantly increase the cost of building your home. We assess proposed changes before they are implemented, establish their effect on quantities, costs and the construction programme, and document approvals. We also monitor emerging construction issues, helping resolve problems before they become expensive disputes or major delays. Already experiencing cost overruns or stalled construction? We can review the project records, quantities, expenditure and contract to establish what has happened and what needs to be addressed. You make decisions based on their actual impact rather than discovering the cost after the work is done.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Residential Construction Stakeholder Management and Communication</h4>
            <p>Your architect, structural engineer, contractor, suppliers and other professionals all have different responsibilities in delivering your home. We help coordinate communication, establish clear reporting arrangements and document important project decisions and instructions. We follow up on outstanding issues and ensure the relevant professionals have the information needed to keep the project moving. You spend less time mediating between contractors and consultants and have a clearer view of who is responsible for each aspect of your project.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Residential Building Completion, Snagging and Handover Services</h4>
            <p>Before moving into your new home, you need to know that the outstanding defects and incomplete works have been addressed. We support the completion and snagging process by identifying and documenting visible defects, unfinished items and work that requires correction. We follow up on outstanding items with the contractor and help monitor their resolution during the defects liability period. You receive a home that has been checked against the agreed requirements, with a clear record of outstanding issues and completed corrective works.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Completion, Snagging and Handover Services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Residential Construction Completion and Contract Closure</h4>
            <p>Finishing the physical construction is not the same as properly closing your building contract. We review the contractual completion requirements, verify outstanding obligations, assess claims and variations, and support the preparation and settlement of the final account. We also help establish the appropriate treatment of retention and outstanding payments in accordance with the contract. You conclude your engagement with the contractor with a clearer understanding of what has been completed, what is owed and whether any contractual obligations remain.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Residential Construction Financial Reconciliation and Final Reporting</h4>
            <p>How much did building your home actually cost, and how does that compare with your original budget? We reconcile the final construction account, checking payments, variations, additional works and outstanding amounts against the agreed contract. We prepare a final cost report comparing the original budget with actual expenditure and explaining significant differences. You have a reliable financial record of your construction project for your personal records, future property valuation, financing or any subsequent property decisions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Residential Construction Post-Project Review and Lessons Learned</h4>
            <p>Your home's final construction cost can provide valuable information for future building decisions. We compare the original budget, construction programme and specifications against the completed project, identifying the reasons for cost differences, delays and other challenges. We document lessons learned and establish useful cost benchmarks, including construction costs per square metre and costs by building element. You gain a clearer understanding of what your home cost to build and have better information for future construction, extensions or additional property investments.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Construction Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Residential Building Documentation and Records Management</h4>
            <p>Important construction documents should not get lost when the contractor leaves your site. We help collect, organise and compile the key records relating to your home, including approved drawings, as-built drawings, completion certificates, warranties, material specifications, operation and maintenance manuals and payment records. We organise these documents into an accessible project file so that you can retrieve them when arranging repairs, undertaking renovations, selling your property or dealing with future property-related requirements. You finish construction with an organised record of how your home was planned, built and paid for.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-documentation-and-records-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Residential Building Documentation and Records Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. WHAT RESIDENTIAL HOMEBUILDERS IN KENYA SAY ABOUT WORKING WITH US
       The Contractors page's quotes (#crest-say, the shared styles and slider): the title and its line, then one quote at a time on a Deep panel.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Residential Homebuilders in Kenya Say <span>About Working With Us</span></h2>
        <p class="rv-sub"><em>The value is easier to understand when you hear it from someone who has had to make the decisions.</em></p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money. There are things I would have bought that would have been unnecessary.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The exact budget he told me fitted to the last coin.”</p></blockquote></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Construction Phase Control, then the call to action in the quieter line
       treatment, after the first quotes, as on the Contractors page. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'line' ); ?>

  <!-- ==================================================================
       6. CONSTRUCTION PROJECT MANAGERS FOR PEOPLE BUILDING A HOME IN KENYA
       The Contractors page's design (#crest-consult): the title and the line under it; the offer on Deep beside who you'll be speaking to;
       what the call leaves you with as eight numbered points on a White panel; why before the contractor, and who the call is for; then how
       it works, read down one column, beside the call panel. Points 06-08 and everything after them are folded away until the Lime
       "Show More" button opens them (script.js); without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Construction Project Managers <span>for People Building a Home in Kenya</span></h2>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your house stands before you buy materials, sign with a contractor or send the next transfer. Whether you’re choosing a plot, holding drawings, comparing quotes or already on site, the call starts from where you are.</p>
        <div class="dc-who">
          <h3 class="dc-h"><span class="dc-h__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="8" r="4"/><path d="M4 21c.8-4.2 4-7 8-7s7.2 2.8 8 7"/></svg></span>Who you’ll be speaking to</h3>
          <p>Our lead QS is involved in every review. We are a lean team, so each call gets personalized attention, and we use technology to multiply the accuracy of the numbers. You are never handed to a junior.</p>
        </div>
      </div>

      <!-- what the call leaves you with: eight numbered points, two per row; 06-08 behind the "Show More" button -->
      <div class="dc-get">
        <p class="dc-note">A quantity surveyor (QS) checks what your house should cost against what you are being charged, from first sketch to final account.</p>
        <h3 class="dc-get__head">In one call you will leave with:</h3>
        <ol class="dc-list">
          <li><p class="dc-name">A budgetary range for your house,</p><p>per square metre, with rates and assumptions written down. It is a range before the design is final, and the bill of quantities (BOQ) gives the exact figure later. A five-bedroom house in Karen, for example, is closer to KES 50 million than KES 20 million, and finish level is usually the difference.</p></li>
          <li><p class="dc-name">A cash-flow read.</p><p>Month by month: what to save, borrow or send, whether it comes from your own funds, a SACCO, a mortgage or family abroad, and when you will be most stretched.</p></li>
          <li><p class="dc-name">Where you are on the map of a build.</p><p>The six stages, and which savings are still open before the design freezes.</p></li>
          <li><p class="dc-name">The cost leaks.</p><p>The three expensive mistakes made before the first brick, and the five little-known places cost leaks on a home build, from pricing to final account, with the two that matter most for yours.</p></li>
          <li><p class="dc-name">A spot check of one quote, BOQ or payment request.</p><p>Bring one from a contractor, fundi or developer. We compare a sample of lines with current Nairobi rates and tell you what looks high before you pay.</p></li>
        </ol>
        <div class="wh-more" id="dc-more-points">
          <ol class="dc-list" start="6">
            <li><p class="dc-name">A value engineering shortlist.</p><p>Two or three elements worth questioning before the design is frozen, often in finishes, roofing or fittings, with the same function and look at lower cost. We never trade structure for savings.</p></li>
            <li><p class="dc-name">A hiring recommendation.</p><p>Contractor, fundi or design-and-build, fixed price or measured, and who to hire first, matched to your budget and timeline.</p></li>
            <li><p class="dc-name">A one-page summary and a 12-point home-build cost-control checklist,</p><p>to take to every contractor meeting.</p></li>
          </ol>
        </div>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the same "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same house loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have land and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the plot location, how you plan to fund the build and, if you have one, a quote or payment request. Based abroad? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If someone you trust is on the ground, such as a relative, a friend or your architect, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video, so we walk the site together and you can ask questions live. If you don’t have anyone, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a spouse, family member, co-investor or the relative funding the build). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY HOME BUILDERS TRUST OUR QUANTITY SURVEY FIRM IN KENYA
       The Our Story page's reading column (.os-sec, on White): the title centred under the small label, the five paragraphs in a readable
       column.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="re-why" aria-labelledby="re-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="re-why-title">Why Home Builders Trust <span>Our Quantity Survey Firm in Kenya</span></h2>
      <div class="os-copy">
        <p>Everyone you hire to build your home sees one slice of it. The architect sees the drawings. The engineer sees the structure. The contractor sees the work. The fundi sees the next job. A project manager may watch the programme and miss what each change is doing to your budget. And a contractor, however good, is not the right person to check what you are paying him.</p>
        <p>You are the only one who pays for all of it, and the only one with nobody checking it for you.</p>
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> puts someone on your side of that table. Our Lead QS has consulted for private clients and priced work for contractors, run live sites, managed projects and prepared valuations and final accounts. From your first budget to the final bill, he knows how each decision on a home build lands on what you pay.</p>
        <p>That matters because a house is a chain. The plan decides the quantities. The quantities decide the quote. The quote decides the budget. The budget decides what you raise or borrow. The contractor decides the programme. The programme decides the cost. Every change decides the final bill. And each link ends in your savings or your loan.</p>
        <p>So we don’t treat your house as a document to be completed. We treat it as your money being turned into walls, a roof and a home, and we keep that conversion under scrutiny. The result is one joined-up service, from the first sketch to the last payment.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after
       "Why Home Builders Trust...". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. WHAT MAKES CREST COST CONSULTANTS DIFFERENT FOR HOME BUILDERS?
       The Contractors page's design (#crest-edge): a Deep band, the title centred and its line, the six points as numbered rows (05-06 and
       the closing paragraphs opening with the Lime "Show More" button).
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Makes Crest Cost Consultants Different <span>for Home Builders?</span></h2>
        <p class="eg-sub">Simply put, we don’t wait for the expensive problem to show itself.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Before-You-Build Advantage</h3>
            <div class="eg-body">
              <p>By the time a contractor breaks ground, the biggest money decisions have been made: the size of the house, the finishes, the plan. We join at the plot, the brief and the design, while you can still change a room, swap a finish or test a price. In our Lead QS’s experience, savings average about 7% when we start at the beginning. You spend where you’ll see it and live with it.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Plot-to-Price Reality</h3>
            <div class="eg-body">
              <p>A price can look sensible on paper and make no sense on your plot, in your area, at today’s rates for the finish you chose. We combine cost expertise with site experience. You aren’t getting a consultant who only calculates. You’re getting someone who checks whether the number holds on a real site.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Extra Approach</h3>
            <div class="eg-body">
              <p>Extras can turn a house you could afford into one you can’t. We treat every change as a question. Why has it come up? Was it in the original plan or quote? Is it needed? Is the quantity right? Is the price fair? Whose decision caused it? Can it come down? Each one is priced and agreed before it is built. You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Coin Accuracy Standard</h3>
            <div class="eg-body">
              <p>A short quantity or a missed item is small on day one and large by the time the roof goes on. We review, calculate, question and check before anything reaches you. You pay for decisions built on numbers that were taken seriously.</p>
            </div>
          </li>
      </ol>
      <!-- rows 05-06 and the closing paragraphs: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="5">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Your-Side Shield</h3>
            <div class="eg-body">
              <p>It’s easy to end up depending on the person building your house to tell you what should be paid, what has changed and why. We assess quantities, rates, payment requests, claims and changes independently of whoever is building. You have another professional’s view before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The One-Thread Control Chain</h3>
            <div class="eg-body">
              <p>The architect, engineer, contractor and bank each handle a part, and nobody holds the full money picture. We connect the budget, the list of quantities, the quotes, the payments, the changes and the final bill. You don’t have to ask five people what one decision means for your whole budget.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">Furthermore, we would rather tell you an uncomfortable truth today than let you find an expensive one six months from now. If your budget can’t buy the house you’ve drawn, you hear it in the first meeting. We test rates, question extras, verify quantities and check your budget against what you’ve actually spent.</p>
      <p class="eg-closing">Independent quantity surveying is about making the money side of your build visible, not about making it look smooth. We question the numbers, control the costs and protect the money that makes your home possible.</p>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND YOUR HOME AND PROTECT YOUR SAVINGS?
       The Contractors page's design (#crest-fit, its styles and scroll motion): six views read down the page, each title centred above a
       photo with its words on a Paper panel overlapping it, sides alternating. The photos are set in crest_residential_fit_images() in
       functions.php. The last three views are folded away until the Lime "Show More" button opens them (script.js); without script.js
       they simply show.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_residential_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya <span>Who Understand Your Home and Protect Your Savings?</span></h2>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the home <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sector</a> builds our best clients come from.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">First-Time Home Builders</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['first'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Building your first home means making the biggest money decision of your life with the least information. You are asked to trust a plan, a list of items and a total you cannot check. We tell you what the house should cost before you commit, explain every figure in plain words and test the price a contractor gives you against current rates, so you start building on a number you understand.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Family Homes and Mansions</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['family'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>A larger home is a long list of choices: the family room, the gym, the prayer room, the extra suites, the finishes. Each one moves the budget, and most are decided before anyone prices them. We cost your wish list against your plot and area, show you what each room adds and help you decide where the money does the most for you, so the house you draw is the house you can afford.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Homes Built to Rent</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['rent'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>If the house is meant to earn, the numbers have to work before the first wall goes up. You need to know what it will cost, how much you must raise or borrow and when the rent will begin to cover the loan. We help you test the project before you commit, and keep costs under control as it is built, so the rental income you planned for is not eaten by the build.</p>
          </div>
        </div>
      </div>
      <!-- the last three views: folded away until the "Show More" button opens them (script.js); their own list continues the alternation -->
      <div class="wh-more" id="wk-more">
        <div class="wk-list">
            <div class="wk-item">
              <h3 class="wk-name">Renovations and Extensions</h3>
              <figure class="wk-img"><img src="<?php echo esc_url( $fit['renovation'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
              <div class="wk-copy">
                <p>Existing buildings hide surprises, and fundis’ lists are often longer than the job needs. Whether you are converting a space, adding a floor or renovating for your business, we compare the list with what the work actually requires, challenge unnecessary items and give you a budget that holds. You spend on what you will use and see, and not on what you won’t.</p>
              </div>
            </div>
            <div class="wk-item">
              <h3 class="wk-name">Homes Built Through a Relative or Agent</h3>
              <figure class="wk-img"><img src="<?php echo esc_url( $fit['relative'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
              <div class="wk-copy">
                <p>Sometimes you cannot be on site every day, and the person managing the build is someone you trust and cannot easily question. We provide independent cost oversight, so you can see whether the work has been done, whether the payments requested match the progress and where the money has gone, without turning a family relationship into an audit.</p>
              </div>
            </div>
            <div class="wk-item">
              <h3 class="wk-name">The Clients We Work Best With</h3>
              <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
              <div class="wk-copy">
                <p>We work best with people who value accuracy over guesswork, honest advice over comfortable assurances and long-term value over the lowest first fee. They are willing to follow the agreed contract, make decisions on evidence and deal with a problem before it becomes expensive. Whether you are building a first home or a fifth, you want a professional relationship built on plain words, accountability and financial integrity. That is the standard Crest Cost Consultants is built around.</p>
              </div>
            </div>
        </div>
      </div>
      <button class="wh-toggle lime-toggle" type="button" aria-expanded="false" aria-controls="wk-more" data-more="Show More" data-less="Show less" hidden><span class="lime-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the views. -->
  <?php crest_results( 4, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       10. WHAT OUR CLIENTS SAY ABOUT OUR CONSTRUCTION PROJECT MANAGEMENT SERVICES
       The second set of quotes (the Diaspora page's #crest-say-again: the shared styles and slider), on Paper, who said it under each.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">What Our Clients Say About Our <span>Construction Project Management Services</span></h2>
        <p class="rv-sub"><em>The value is easier to understand when you hear it from someone who was spending their own money.</em></p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>First-time property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>First-time property investor, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“There are things I would have bought that would have been unnecessary. He saved me money.”</p></blockquote><figcaption>Business owner, office renovation, Nairobi</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The exact budget he gave me fit to the last coin.”</p></blockquote><figcaption>Business owner, office renovation, Nairobi</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       11. CHOOSING QUANTITY SURVEYORS IN KENYA FOR YOUR HOME? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button): three options show until the button opens
       the other four (script.js), as the Word file asks; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Quantity Surveyors in Kenya for Your Home? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">From what we’ve seen, the question is not whether you can build a home without a quantity surveyor. It is what you are exposing yourself to when you do.</p>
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
              <th scope="row">Ask a contractor how much it will cost</th>
              <td data-label="What you gain">Quick, simple, one person to deal with</td>
              <td data-label="What remains exposed">The person pricing the house is the person who will be paid for it, so nobody on your side checks the number</td>
            </tr>
            <tr>
              <th scope="row">Work from a fundi’s list or a rate per square metre</th>
              <td data-label="What you gain">No extra fee, and it feels like you are in control</td>
              <td data-label="What remains exposed">You are budgeting from someone else’s build. Items get left out, quantities come up short and prices can’t be tested</td>
            </tr>
            <tr>
              <th scope="row">Skip the bill of quantities to save the fee</th>
              <td data-label="What you gain">A smaller bill today</td>
              <td data-label="What remains exposed">Without a priced list, extras, disputes and half-built walls tend to follow</td>
            </tr>
            <tr>
              <th scope="row">Have a relative or friend watch the site</th>
              <td data-label="What you gain">Trust, and someone nearby</td>
              <td data-label="What remains exposed">They may not know what the work should cost, and questioning them is awkward</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS only after problems start</th>
              <td data-label="What you gain">Professional help once the house is already in difficulty</td>
              <td data-label="What remains exposed">The design is frozen and the main savings are gone, so a lot of the money can’t be recovered</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS you can find</th>
              <td data-label="What you gain">A lower first fee</td>
              <td data-label="What remains exposed">A low price doesn’t guarantee accuracy, registration or an understanding of how a house is built</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A budget before you commit, a tested list, checked payments and every change priced before it is built</td>
              <td data-label="What remains exposed">A fee, and a willingness to bring us in early and follow the agreed contract</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision in building a home is not always the biggest bill. <span>Sometimes it is paying a number nobody checked for you.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison.
       The five "Results at a Glance" groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS IN KENYA WHO KNOW WHAT YOUR WIN LOOKS LIKE
       The home page's design (#crest-win): the title centred, then the five paragraphs beside the photo
       (crest_residential_win_image() in functions.php).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors in Kenya <span>Who Know What Your Win Looks Like</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>When we ask clients what changed, they usually say peace of mind: the relief of finally knowing where their money stands.</p>
          <p>They no longer wonder whether the house is running them, or whether they are still in control.</p>
          <p>They know what they budgeted, what they have committed, what has changed and why. They know what they are paying for, what has actually been built and which costs deserve a question.</p>
          <p>Even while they hold down a job, run a business or live thousands of kilometres from the plot, someone independent is watching the money.</p>
          <p>And when the house is finished, they look back knowing the decisions made sense, every shilling is accounted for and the money went into the home they planned, without having spent the whole build wondering what was happening behind their back.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_residential_win_image() ); ?>" alt="A quantity surveyor in Kenya and a client inspecting their completed home" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. CONSTRUCTION PROJECT MANAGERS IN KENYA WHO KNOW WHAT YOUR HOME MEANS TO YOU
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs.
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Construction Project Managers in Kenya <span>Who Know What Your Home Means to You</span></h2>
      <div class="fd-body">
        <p class="fd-lead"><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built from what construction teaches you when you are close enough to see what a mistake costs.</p>
        <div class="fd-copy">
          <p>Stephen Mwangi, our founder, first heard about quantity surveying in high school, through his brother. He had planned to study aviation, but school fees made that hard. Construction pulled him in, and quantity surveying was a way to be part of every stage of a building, without designing or engineering it.</p>
          <p>Since then his work has spanned contractor-side quantity surveying, running live sites and projects worth more than KES 10.34 billion. One of those was a petrol station in Mai Mahiu that had stalled. He asked to be sent, and a two-month job took five. He was the only one on the ground, and he came out understanding that project end to end.</p>
          <div class="wh-more" id="fd-more">
          <p>He also saw what needed to change in traditional firms: outdated tools, templated estimates, layers of bureaucracy and clients treated like files. At <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, a client speaks to the person doing the work. We treat every house as unique, put accuracy and financial integrity first, and are building towards a more transparent, technology-driven way to manage cost.</p>
          <p>That belief goes beyond our projects, through work on school facilities and community roads.</p>
          <p class="fd-close">Because behind every home is someone’s savings, a loan, a family plan or a legacy. We are not just helping people put up walls. We are helping them turn years of hard work into somewhere to live, and something worth passing on.</p>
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
       14. QUANTITY SURVEYORS FOR RESIDENTIAL HOME BUILDERS IN KENYA WHO STAND BEHIND THEIR WORK
       The Contractors page's guarantee (#crest-guarantee): on Paper, the shield seal, the title centred, the question in bold, then the two
       paragraphs; "What the Guarantee Means" on a Deep panel with the nine ways in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors for Residential Home Builders in Kenya <span>Who Stand Behind Their Work</span></h2>
        <p class="gt-lead">What if you could start building knowing that someone is looking for every avoidable cost before it becomes your problem?</p>
        <p>That is the thinking behind our Every-Coin Guarantee.</p>
        <p>It comes from our Lead QS’s experience on 50+ clients and projects worth more than KES 10.34 billion, not from promises that merely sound good.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and paragraphs across the top, the nine ways in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When you bring us in at the start of your build, we guarantee that we will use every appropriate cost control within our scope to work towards an average saving of about 7% on your project cost.</p>
          <p>It isn’t a number pulled from thin air. It comes from the ways we find and remove avoidable cost on a house:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Testing the prices in your list against current rates for your area and finish</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating with contractors and tradespeople where there is room to</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing quotes line by line, not accepting the first price</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting short or wrong quantities before they become expensive commitments</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Spotting items you don’t need, before they’re built in</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Finding cheaper ways to get the same function and look, without touching the structure</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Pricing every change before it is built</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Checking claims for what is genuinely payable</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing what you have spent with your budget as the house goes up</span></li>
        </ul>
        <p class="gt-after">The earlier we join, the more we can influence the cost. Once a contractor is on site and problems have started, much of the saving has gone. In our Lead QS’s experience, owners who bring in cost control after that point can already be 20–25% into avoidable extra spend.</p>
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
              <li>You will know where your money is going, as the house develops and not only at the start.</li>
              <li>If the cost changes because of an extra, a design change, additional work or something unforeseen, you will know why and see what it does to the total.</li>
            </ul>
            <div class="wh-more" id="gs-more-u">
              <ul class="gs-ifs">
                <li>You will get clear updates on what is happening on site and where the budget stands.</li>
                <li>We will tell you the truth from the first meeting, even when it is inconvenient. If your budget can’t buy the house you’ve drawn, we say so. If a price doesn’t make sense, we challenge it. If a saving would compromise the structure, we won’t recommend it.</li>
              </ul>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent increases. <b>No</b> pretending everything is fine when it isn’t.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Commitment</h3>
          <div class="gs-body">
            <p class="gs-point">We will do our part to help keep your project dispute-free, but a house involves more than our actions alone.</p>
            <p>A dispute-free build also depends on you honouring your side of the contract: paying when payment is properly due, giving decisions and information on time, approving work within the agreed period and following the agreed procedures and our professional advice.</p>
            <div class="wh-more" id="gs-more-c">
              <p>Where you do, we commit to managing the cost and contract side actively. We identify problems early, record decisions, assess claims fairly, price every change and keep the money position in front of you. Preventing a dispute is better than winning one.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">And What If Things Still Go Wrong?</h3>
        <p>Building is complex. Plans change. The ground surprises people. Contractors make claims. Owners change their minds. Some things are outside anyone’s control.</p>
        <p class="gs-point">We will never promise a house won’t become more expensive. We promise you will understand why.</p>
        <p>If a genuine dispute arises despite proper contract management, we seek a fair, documented and friendly settlement before it grows. Our work is also backed by professional indemnity insurance, which is an extra layer of protection beyond our word.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What You Are Really Getting</h3>
        <p>The Every-Coin Guarantee is not a promise that nothing will change. It is a commitment that nothing changes financially without you knowing why.</p>
        <p>Start with us early, and we will work to save you about 7%. Stay with us through the build, and you will know where every shilling is going. Honour your contract and follow our advice, and we will do our part to keep it dispute-free.</p>
        <p class="gs-motto"><span>Know the Cost.</span> <span>Question the Cost.</span> <span>Control the Cost.</span> <span>Protect Your Home.</span></p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR HOME BUILDERS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the twelve questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About Our <span>Quantity Survey Services for Home Builders in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do, and Do I Need One to Build My Home?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor (QS) looks after the money side of your build. We work out what your house should cost, list everything it needs in a bill of quantities, compare contractor and fundi quotes, check payment requests and price every change before it is built. The quantity surveyor also administers and manages the contract between the client and the contractor.</p>
            <p>Our job is to tell you what the house should cost, question what you’re charged and show where every shilling went. If you have a contractor, a QS is the person on your side who checks his numbers.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a House in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>It depends on your plot, your area, the size and design, the finish and the materials. A rate per square metre from a neighbour or a website can give a rough idea, but it won’t reflect your house.</p>
            <p>The rooms you want change the answer too: a family room, a gym, a prayer room, extra suites. For example, a five-bedroom house in Karen is nowhere near KES 20 million. It sits closer to KES 50 million. We assess your plot, plan and finish to give you a realistic range before you commit any money.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor for My House?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>This should be at the inception stage where the client explains their brief to the consortium (The Architect, Engineers and the QS) so as to come up with a budgetary estimate to guide on the schematic drawings guided by the budgets framework from the very start as advised by the Quantity Surveyor.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by My Contractor or Fundi?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We check quantities, test rates against current prices for your area, compare quotes line by line and question costs that don’t appear justified. A fundi’s list is checked against what the job actually needs.</p>
            <p>We also look at every extra against the plan and the work involved. You pay on measured work and the agreed contract, not on someone’s word.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BOQ), and Do I Really Need One for My House?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A bill of quantities is a priced structured list of the work and materials your house needs, with quantities.The Consulting QS produces a priced BoQ for the client’s reference and submits a blank BoQ to a pool of contractors based on the mode of tendering for them to price and have it compared item by item against his/her priced BoQ.</p>
            <p>It gives you a cost baseline, a fair way to compare quotes and a record to measure extras and payments against. Some people skip it to save the fee. Without a priced list, it is much harder to tell whether a quote is fair or an extra is justified.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Help If a Relative or Friend Is Managing My Build?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. When someone you trust is running the site, it’s awkward to question the money. We act as an independent check, so you can see whether work has been done, whether payment requests match the progress and where your budget stands, without turning a family relationship into an audit.</p>
            <p>If you’re <a href="https://crestcostconsultants.com/diaspora-hub">living abroad,</a> the same approach works by video and written reports, and our <a href="https://crestcostconsultants.com/diaspora/">diaspora page</a> covers it in full.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Help Me Reduce My Building Costs Without Compromising Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We look for savings by questioning rates, correcting quantity errors, comparing quotes, pricing every change and spotting items you don’t need.</p>
            <p>Where it fits, we suggest value engineering, which means another way to get the same function and look at a lower cost. We never touch structural requirements. A QS doesn’t certify structure, that’s your structural engineer’s job. Ours is to make sure your money buys what was designed and that no saving removes anything the design requires.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">What Is the Every-Coin Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>It’s our commitment to early cost control, honest numbers and accountability.</p>
            <p>When you bring us in from the start and the agreed conditions are met, we work towards an average saving of about 7% on your project cost, through rate checks, competitive quotes, quantity checks, value engineering and pricing changes before they’re built. The saving depends on your project and on what there is to challenge, so we don’t promise a figure.</p>
            <p>What we do promise is that you will know where your money is going, understand why any cost changes and have unjustified charges questioned, not passed through.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Ask for their registration with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and check it with the Board. Ask what experience they have on projects like yours, how they verify quantities and rates, how they report costs and how they deal with changes and claims.</p>
            <p>An unregistered QS can’t stand in court as the QS on your project if things go wrong. Our Lead QS, Stephen Mwangi, is registered with BORAQS, and our firm’s registration is under way. We believe trust should come from standards you can check, not from promises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">How Much Does a Quantity Surveyor Cost in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Fees follow the scale set under CAP 525 of the Architects and Quantity Surveyors Act, or a fixed fee agreed in advance and paid in stages as the work is done. The right figure depends on your project, so we confirm it after the first conversation, before you commit to anything.</p>
            <p>For many people the fee is far smaller than the cost of an unchecked mistake. If your project is below what we can take on, we say so and point you to a professional who can help.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">How much does it cost to hire a quantity surveyor to build your home, and what can I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on your project's size, design, complexity, duration and level of professional involvement required. Whether you are building a family home, developing apartments, constructing a gated community or undertaking a large residential estate development, each project has distinct requirements and cost considerations.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, contractor procurement, valuations and cost control. Project management covers project planning, consultant and contractor coordination, progress monitoring, quality oversight, risk management and overall construction delivery.</p>
            <p>We encourage homeowners and residential developers to view these professional services as an investment in protecting their budgets and ensuring that construction progresses as planned. Professional oversight helps reduce exposure to inaccurate estimates, unnecessary variations, poor workmanship, contractor disputes and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand your project, review the available designs and documentation, and establish the scope and level of involvement required. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, a project manager or an integrated professional team, we welcome a discussion about your residential development and how we can help protect your investment.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q12" aria-controls="fq-a12" aria-expanded="false"><span class="fq-num">12.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a12" role="region" aria-labelledby="fq-q12"><div class="fq-in">
            <p>Start with our free Project Feasibility Consultation for projects within Nairobi.</p>
            <p>We take time to understand what you want to build, where, your budget, how you’re funding it and what you want from the house. Then we talk through likely costs, who else you will need on the team and what to do next.</p>
            <p>You don’t need to have everything figured out. Bring a plan, a rough budget, a fundi’s list or a quote if you have one. If you’re still at the idea and plot stage, we can start there. We can meet at our office or by video, and for projects outside Nairobi we explain any travel costs before you agree to anything.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. The five "Results at a Glance"
       groups are all placed elsewhere on the page, so this spot has the call to action alone. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES TO HELP YOU BUILD WITH CONFIDENCE
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words, as on the Project Cost Review and Commercial Buildings pages.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources to Help You <span>Build with Confidence</span></h2>
        <p class="rs-sub">When building a home, every decision matters, from the design and materials to the contractor you appoint and the money you spend. Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources</a> help you understand the process, avoid costly assumptions and make informed decisions at every stage, so your investment goes towards building the home you envision.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Stay informed about construction costs, building regulations, materials and developments in Kenya's housing sector. We explain what changing prices and industry developments mean for your building plans, helping you make decisions before they become expensive mistakes.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Building a home comes with many decisions, and knowing what to do at each stage can make all the difference. Our guides cover budgeting, choosing contractors, understanding construction documents, managing costs and overseeing the building process. Get practical guidance to help you protect your investment from the earliest plans to the final handover.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Get a clearer idea of what your home might cost before committing your savings. Explore indicative construction budgets, material quantities and other project estimates to help you assess affordability, plan expenditure and understand what your budget can realistically achieve.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>You should understand what you are paying for, even when construction terminology feels unfamiliar. Our knowledge base explains Bills of Quantities, valuations, variations, provisional sums, contractor payments and other important construction terms in plain language, helping you ask the right questions and make informed decisions.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Material, labour and plant prices can change, affecting how much it takes to build your home. Follow construction cost movements in Kenya to understand prevailing market conditions, assess proposed prices and avoid relying on outdated cost estimates when planning your budget.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Before handing over your savings, approving a contractor's quotation or committing to a construction budget, have the figures independently examined. We review estimates, Bills of Quantities, cost plans and tender submissions to identify missing items, questionable rates and potential cost exposures before they become expensive problems.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to questions that matter when building your home: How much should you budget? When should you hire a quantity surveyor? How do you evaluate a contractor's quotation? How are payments and variations handled? We help make the process easier to understand so you can approach your project with greater confidence.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Be part of a team helping people protect their investments and achieve better construction outcomes. Explore opportunities to grow your professional skills, contribute to meaningful projects and build a career grounded in accuracy, integrity and responsible project delivery.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>Better construction outcomes depend on professionals who keep learning and improving. Explore learning resources covering measurement, cost management, procurement, construction contracts and project delivery, supporting the development of knowledge and professional standards across the built environment.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. PLANNING TO BUILD YOUR HOME OR NEED CLARITY ON COSTS? OUR TEAM IS HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning to Build Your Home or Need Clarity on Costs? <span>Our Team Is Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Building your dream home in Kenya should not come with unexpected costs, budget overruns or construction headaches. Yet many homeowners face these challenges because their budgets were based on unverified estimates, their bills of quantities overlooked important items, or they chose contractors based solely on the lowest quotation.</p>
          <p>At Crest Cost Consultants, we help you get the numbers right before construction begins and keep your spending under control throughout the project. From checking your budget and reviewing bills of quantities to monitoring costs on site, we pay attention to the details that protect your investment.</p>
          <p>Whether you are building your family home, constructing a maisonette or developing residential property, we give you the professional cost guidance and oversight you need to make informed decisions, avoid costly mistakes and build with greater confidence.</p>
          <p class="ak-key">Protect your budget and build with peace of mind. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss your residential project.</p>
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
