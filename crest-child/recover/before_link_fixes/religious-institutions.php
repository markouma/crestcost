<?php
/**
 * Religious Institutions page (/religious-institutions/).
 * Used automatically for the page whose URL slug is "religious-institutions" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Contractors, Commercial Buildings, Residential, Industrial, Housing, Healthcare, Hospitality, Education,
 * Energy, Infrastructure and Fit-outs pages (the page shares their styles: every .crest-contractors rule in style.css covers
 * .crest-religious-institutions too): the home page's hero with this page's own headline, line and eight points, then "Companies We Have Worked With",
 * the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. The lists in functions.php
 * (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()) are shared, so a logo or figure
 * changed there changes here too. Then, word for word from "Religion.docx" (11 December 2026), laid out as the Healthcare page:
 * "Quantity Survey Firm for Religious Institutions in Kenya Where Every Shilling Has a Purpose" (#crest-abroad: the photo beside the
 * first three paragraphs, the round button opens the other ten), "...Entrusted With Congregational and Donor Funds" (#crest-wrong: the
 * problem as two halves, the four mechanisms on Deep, the closing paragraphs beside a photo), "Dependable Quantity Survey Services for
 * Religious Institutions in Kenya" (#crest-pm: the sixteen services by stage, each linking to its own page), "See What Our Clients
 * Say..." (#crest-say: the five quotes), the free review (#crest-consult: all eight points showing; who it is for and how it works
 * behind "Show More"), "Why Religious Institutions Can Trust Crest Cost Consultants" (#rl-why: its line and five paragraphs in the Our
 * Story page's reading column), "What Else Makes Crest Cost Consultants Different?" (#crest-edge: its two lines, then the seven headed
 * points as numbered rows, all showing), the seven views with photos (#crest-fit, photos in crest_religious_institutions_fit_images()), the quotes
 * again (#crest-say-again), the comparison (#crest-compare: two options showing, the other three behind the round button, as the Word
 * file's comments ask), "...Build With Confidence" (#crest-win: the six paragraphs beside a photo), the founder (#crest-founder: the
 * later paragraphs behind "Show More", the "Learn More About Us" button), the Cost Certainty Guarantee (#crest-guarantee: the seven
 * measures on the Deep panel) and its two commitments (#crest-sides: the unconditional and conditional commitments, "What If Things
 * Still Go Wrong?", "What Your Institution Is Really Getting"), the FAQ (#crest-faq: eleven questions), "Resources for Religious
 * Institution Projects" (#crest-resources: all nine cards, in the Word file's words) and "Developing or Expanding a Religious
 * Facility?..." (#crest-ask: the words beside the booking form, as on the home page).
 * The Word file asks for "Stats and CTAs" at seven places, as on the Healthcare page: the five "Results at a Glance" groups and the call
 * to action (crest_results() and crest_cta() in functions.php) sit after the problem section (group 1, the card), after the first
 * quotes (group 3, the line), after "Why Religious Institutions Can Trust..." (group 2, the card), after the seven views (group 4, the
 * card) and after the founder (group 5, the line); the spots after the comparison and after the FAQ get the call to action alone, as
 * the Teal Dark band and as the card.
 * The page's title, meta description, keywords and schema are set below, above get_header(), from the meta and schema page supplied on
 * 11 December 2026 (which names the page https://crestcostconsultants.com/religious-institutions).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Religious Institutions page (the same way as the home page, front.php), from the
   meta and schema page supplied on 11 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveyors for Religious Institutions in Kenya';
$crest_seo_desc  = 'Protect your building budget with quantity surveyors for religious institutions in Kenya. Safeguard entrusted funds. Book a FREE cost review.';
$crest_seo_keys  = 'quantity surveyors for religious institutions in kenya, quantity survey firm for religious institutions in kenya, construction project managers for religious institutions in kenya, quantity surveyors for religious builds in kenya, quantity surveyors for faith-based builds in kenya';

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
      "@id": "https://crestcostconsultants.com/religious-institutions#webpage",
      "url": "https://crestcostconsultants.com/religious-institutions",
      "name": "Quantity Surveyors for Religious Institutions in Kenya",
      "headline": "Quantity Surveyors for Religious Institutions in Kenya",
      "description": "Protect your building budget with quantity surveyors for religious institutions in Kenya. Safeguard entrusted funds. Book a FREE cost review.",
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
        "@id": "https://crestcostconsultants.com/religious-institutions#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/religious-institutions#primaryimage"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/religious-institutions#service"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/religious-institutions#service"
      },
      "keywords": [
        "quantity surveyors for religious institutions in Kenya",
        "quantity survey firm for religious institutions in Kenya",
        "construction project managers for religious institutions in Kenya",
        "quantity surveyors for religious builds in Kenya",
        "quantity surveyors for faith-based builds in Kenya"
      ]
    },
    {
      "@type": "Service",
      "@id": "https://crestcostconsultants.com/religious-institutions#service",
      "name": "Quantity Surveying and Project Management for Religious Institutions in Kenya",
      "serviceType": [
        "Quantity surveying for religious institution projects",
        "Construction project management for religious institution projects"
      ],
      "description": "Protect your building budget with quantity surveyors for religious institutions in Kenya. Safeguard entrusted funds. Book a FREE cost review.",
      "url": "https://crestcostconsultants.com/religious-institutions",
      "provider": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "areaServed": {
        "@type": "Country",
        "name": "Kenya"
      },
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/religious-institutions#webpage"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/religious-institutions#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-religious-institutions-in-Kenya-working-with-a-client-from-blueprint-to-sanctuary-1.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/12/Photo-of-quantity-surveyors-for-religious-institutions-in-Kenya-working-with-a-client-from-blueprint-to-sanctuary-1.png"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/religious-institutions#breadcrumb",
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
          "name": "Religious Institutions",
          "item": "https://crestcostconsultants.com/religious-institutions"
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
<main id="content" class="crest-page crest-religious-institutions">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3" class="ch-key">Religious</span></span></span> <span class="ln"><span class="w"><span style="--i:4" class="ch-key">Institutions</span></span> <span class="w"><span style="--i:5">in</span></span> <span class="w"><span style="--i:6">Kenya</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Reliable quantity surveyors for religious institutions in Kenya; churches, mosques, temples, seminaries and the pastors, imams, elders and trustees who lead their building projects. We’re all about cost clarity, numbers that make sense, and a project you know is feasible before you commit to a contractor.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Protect 7–10% of project costs through disciplined cost control</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know your project cost before committing entrusted funds</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Independent financial oversight on your side</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Practical construction experience beyond the numbers</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Uncompromising accuracy and transparency</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Clear accountability for every shilling</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Safety-conscious oversight from project inception</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">End-to-end cost and commercial control</span></li>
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
       2. QUANTITY SURVEY FIRM FOR RELIGIOUS INSTITUTIONS IN KENYA WHERE EVERY SHILLING HAS A PURPOSE
       The Contractors page's design (#crest-abroad): the title centred; the photo on the left (crest_religious_institutions_image() in functions.php),
       the first three paragraphs on the right; the round button opens the other ten ("Crest Cost Consultants" in the twelfth links to the
       home page, the Word file's comment).
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Quantity Survey Firm for Religious Institutions in Kenya <span>Where Every Shilling Has a Purpose</span></h2>
      <div class="ab-story ab-story--more">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_religious_institutions_image() ); ?>" alt="A religious institution’s building project in Kenya, from the plans to the finished facility" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>If you lead, manage or oversee a church, mosque, ministry or faith-based institution in Kenya, finding the right quantity survey firm for religious institutions in Kenya matters when planning a new facility, expansion, refurbishment or major construction project. Here’s why.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion, across complex commercial, institutional and infrastructure environments. We have been involved in every facet of construction: pricing work, managing sites, preparing valuations, advising clients and administering contracts. We understand construction costs from the inside, which is how we protect you from the situations that put budgets and schedules at risk.</p>
          <p>You already know how this feels.</p>
          <div class="wh-more" id="ab-more">
            <p>The project begins with an approved budget. Then the figures start moving. A contractor submits a variation. Material prices change. Additional work is discovered. A payment certificate arrives higher than expected. Before long, a project that was supposed to serve the institution begins consuming funds that were meant for other priorities.</p>
            <p>Or the problem started earlier.</p>
            <p>The scope was not properly measured. The BOQ was incomplete. Several contractors priced different things. The lowest quotation looked attractive but left out work that later appeared as variations.</p>
            <p>And now someone has to explain the difference to the trustees, board, congregation, donors or members who entrusted those resources to the institution.</p>
            <p><strong>That is where independent cost control matters.</strong></p>
            <p>It is not because you lack faith, technical knowledge or capable people around you. Construction brings together architects, engineers, contractors, suppliers and administrators, each looking at a different part of the project.</p>
            <p>Our role is to keep the financial picture clear across all of them.</p>
            <p>We question quantities. Scrutinise rates. Assess variations. Review payment claims. Track expenditure against the approved budget. And when an additional cost is legitimate, we help you understand <strong>why it is necessary and what it should reasonably cost.</strong></p>
            <p><strong><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was built for institutions that want to build responsibly, account honestly and protect the resources entrusted to them.</strong></p>
            <p>From the first cost plan to the final account, we provide independent quantity surveying and commercial oversight so your leadership can make decisions with clearer numbers, and your project can serve the purpose it was funded to fulfil.</p>
          </div>
          <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="ab-more" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. CONSTRUCTION PROJECT MANAGERS FOR RELIGIOUS INSTITUTIONS IN KENYA ENTRUSTED WITH CONGREGATIONAL AND DONOR FUNDS
       The Contractors page's design (#crest-wrong): the title on Paper; the problem as two halves of the page; the four mechanisms on Deep,
       two by two; the closing paragraphs beside a photo (crest_religious_institutions_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Construction Project Managers for Religious Institutions in Kenya <span>Entrusted With Congregational and Donor Funds</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have received a professional-looking Bill of Quantities (BoQ), approved a construction budget or appointed a contractor while working with construction project managers for religious institutions in Kenya, only to watch costs rise beyond what your institution planned to spend. Or you may have engaged consultants who delivered reports without addressing the financial realities on site.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p><strong>This is the danger of costing projects without understanding their actual requirements or accounting for every change.</strong></p>
        <p>A sanctuary budgeted using outdated rates can fall short when construction begins. Designs that overlook budget limits can force expensive compromises. Incomplete quantities, inflated variation claims and poorly documented payments can drain building funds before the project is finished.</p>
        <p>And when the money runs short while the building remains incomplete, the questions reach the church board, trustees, donors and congregation. Leadership must explain why the funds are depleted and what it will take to finish the work.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same icons as on the home, Diaspora, Developers, Contractors and the other sector pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost, we provide independent, transparent cost control for projects entrusted to your institution.</span> Your building has a specific purpose, design and budget. Its cost plan should reflect those realities, not generic assumptions. Our approach rests on four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check:</strong> We scrutinise rates, compare quotations and challenge unreasonable pricing.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint:</strong> We assess your actual design, specifications, site conditions, intended use and available budget.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail:</strong> We track expenditure, payments and variations against the approved budget, creating clearer records for financial reporting and review.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check:</strong> We apply practical construction experience to cost assessment and scrutinise proposed savings without compromising required quality, functionality or structural safety.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_religious_institutions_close_image() ); ?>" alt="A quantity surveyor in Kenya reviewing a church building project’s costs with its committee" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Our approach is grounded in what matters: honest advice, accurate numbers, financial transparency and accountability for the resources entrusted to your institution.</p>
          <p>With experience spanning projects worth more than <strong>KES 10.34 billion</strong> across commercial, residential, government and data-centre work, we understand how financial decisions connect to construction realities.</p>
          <p>We do more than prepare a BoQ. We scrutinise the costs, track changes and challenge expenses that deserve to be questioned.</p>
          <p class="wr-last"><b>So your leadership can account for where the money goes, make informed decisions and focus on completing a facility that serves its community for generations.</b></p>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Cost & Value: Feasibility to Tender, then the call to action card
       (crest_results() and crest_cta() in functions.php), after the problem section. -->
  <?php crest_results( 1, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       4. DEPENDABLE QUANTITY SURVEY SERVICES FOR RELIGIOUS INSTITUTIONS IN KENYA
       The Contractors page's design (#crest-pm): each stage's name on a Deep panel that stays in view, its services as numbered cards beside
       it (a stage with an odd number opens with one wide card); each card ends with a "Learn more" link to that service's own page
       (crest_services_menu() in functions.php lists the same pages).
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Dependable Quantity Survey Services <span>for Religious Institutions in Kenya</span></h2>
        <p class="pm-sub">Every stage of construction has a cost decision. Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">QS services</a> help you make the right one.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Religious Institution Project Feasibility Studies</h4>
            <p>We assess whether your proposed church, mosque, temple or community facility is financially viable. We prepare preliminary construction budgets and cash-flow forecasts, helping you understand the investment required before committing institutional funds.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-feasibility-study-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Religious Institution Project Feasibility Studies</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project Scope and Requirements Planning</h4>
            <p>We define your institution's building requirements, including worship spaces, halls, offices, classrooms, accommodation and community facilities. We clarify specifications, project boundaries and responsibilities so everyone understands what needs to be delivered.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scope-planning-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scope and Requirements Planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Religious Institution Construction Planning and Budgeting</h4>
            <p>We prepare detailed Bills of Quantities (BOQs) and cost plans for materials, labour, finishes and building services. We also review contractor quotations to identify missing items, incorrect quantities and inflated rates, helping you establish a realistic construction budget.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-planning-and-budgeting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Religious Institution Construction Planning and Budgeting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project Risk Assessment and Management</h4>
            <p>We identify risks such as site conditions, material price changes, approval delays, funding constraints and unforeseen construction works. We recommend practical measures and contingency allowances to protect your institution's resources.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-assessment-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk Assessment and Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor Selection and Tender Management</h4>
            <p>We obtain and compare contractor quotations, assess experience and capacity, and identify pricing gaps and exclusions. We help your institution appoint reliable contractors offering quality workmanship and value for money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'contractor-selection-and-tender-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Contractor Selection and Tender Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Religious Institution Construction Project Management</h4>
            <p>We coordinate contractors, consultants and suppliers, overseeing construction against agreed budgets, timelines and specifications. We help keep your project organised and accountable while your institution continues serving its congregation and community.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'construction-project-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Religious Institution Construction Project Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Project Monitoring and Progress Reporting</h4>
            <p>We inspect construction at key stages, check workmanship and monitor progress against approved plans. You receive regular reports and site photographs showing completed works, delays and issues requiring attention.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-monitoring-and-progress-reporting-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Monitoring and Progress Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Project Cost Control and Budget Management</h4>
            <p>We track expenditure against the approved budget, verify contractor payment claims and assess additional costs before approval. Your institution maintains financial accountability and knows how its construction funds are being spent.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-cost-control-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Cost Control and Budget Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Project Scheduling and Resource Management</h4>
            <p>We prepare and monitor construction programmes, coordinating labour, materials and deliveries. We identify delays early and help keep construction activities on schedule and within available resources.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-scheduling-and-resource-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Scheduling and Resource Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Project Risk, Issue and Change Management</h4>
            <p>We assess design changes, additional works and unexpected site issues for their cost and time implications. We document variations before approval, helping prevent unnecessary expenditure and contractor disputes.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-risk-and-change-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Risk, Issue and Change Management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">11<span class="pm-sr">.</span></span> Stakeholder Management and Communication</h4>
            <p>We coordinate communication between institutional leaders, committees, consultants, contractors and suppliers. We document decisions, clarify responsibilities and keep stakeholders informed throughout construction.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-stakeholder-management-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Stakeholder Management and Communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">12<span class="pm-sr">.</span></span> Project Completion, Snagging and Handover</h4>
            <p>We inspect completed works, identify defects and unfinished items, and follow up on corrections. Your institution receives a clear record of outstanding issues before accepting and occupying the facility.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-closeout-and-handover-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion, Snagging and Handover</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">13<span class="pm-sr">.</span></span> Project Completion and Contract Closure</h4>
            <p>We verify completed work, review contractor claims and variations, and support final account settlement. Your institution closes the construction contract with outstanding obligations and payments accounted for.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-completion-and-contract-closure-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Completion and Contract Closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">14<span class="pm-sr">.</span></span> Project Financial Reconciliation and Final Reporting</h4>
            <p>We reconcile contractor payments, variations and additional costs against the approved budget. You receive a clear report showing the actual project cost and how institutional funds were utilised.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'project-financial-reconciliation-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Project Financial Reconciliation and Final Reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">15<span class="pm-sr">.</span></span> Post-Project Review and Lessons Learned</h4>
            <p>We compare actual construction costs and timelines against the original plan, explaining significant differences. The findings help your institution budget more accurately for future developments, renovations and expansions.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo $crest_service_link( 'post-project-review-in-kenya' ); ?>">Learn more<span class="pm-sr"> about Post-Project Review and Lessons Learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>

          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">16<span class="pm-sr">.</span></span> Project Documentation and Records Management</h4>
            <p>We organise drawings, as-built plans, completion certificates, warranties, manuals, contracts and payment records. Your institution retains accessible documents for maintenance, audits, future renovations and property management.</p>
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
       6. VALUABLE CONSTRUCTION PROJECT MANAGERS FOR CHURCHES, MOSQUES & FAITH-BASED INSTITUTIONS IN KENYA
       The Contractors page's design (#crest-consult): the title and the two lines under it; the offer on Deep beside who you'll be speaking
       to; what the call leaves you with as eight numbered points on a White panel (all showing); why before the contractor, who the call is
       for, how it works (read down one column, beside the call panel) folded away until the Lime "Show More" button opens them (script.js);
       without script.js they simply show.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">Valuable Construction Project Managers for Churches, Mosques &amp; Faith-Based Institutions <span>in Kenya</span></h2>
        <p class="cs-sub">Know your real build cost, cost per seat and dedication date before you commit to a contractor.</p>
        <p class="cs-sub">Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, with parking for visitors and access that works for people with disabilities.</p>
      </div>

      <!-- the offer on Deep, beside who you will be speaking to -->
      <div class="dc-intro">
        <p class="dc-offer">For a limited time we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your church, mosque, temple, seminary or parish hall stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a site, holding drawings, comparing tenders or already on site, the call starts from where you are.</p>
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
          <li><p class="dc-name">A budgetary range</p><p>per seat and per square metre, split between building, sound and furnishings, with the assumptions written down.</p></li>
          <li><p class="dc-name">A cash-flow read:</p><p>when funding is tightest and when pledges, offerings and donations arrive.</p></li>
          <li><p class="dc-name">Your place on the map of a build,</p><p>and which savings are still open.</p></li>
          <li><p class="dc-name">The cost leaks</p><p>that matter most for your project.</p></li>
          <li><p class="dc-name">A spot check</p><p>of one contractor price list, certificate or variation.</p></li>
          <li><p class="dc-name">A value engineering shortlist,</p><p>with no trade-off on structure.</p></li>
          <li><p class="dc-name">A procurement recommendation</p><p>matched to your funding, phasing and dedication date.</p></li>
          <li><p class="dc-name">A 12-point religious building cost-control checklist</p><p>to take to every meeting.</p></li>
        </ol>
      </div>

      <!-- why before the contractor, who the call is for, how it works and the call panel: behind the "Show More" button -->
      <div class="wh-more" id="dc-more-rest">
        <div class="dc-fit">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="dc-for"><strong>This call is for you</strong> if you have a site and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. <strong>It is not for you</strong> if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>

        <!-- how it works, read down one column; the call panel stays in view beside it; "Based abroad" links to the Diaspora Hub page
             (the Word file's comment) -->
        <div class="dc-more">
          <div class="dc-how">
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p><strong>You don’t need to be ready or have everything in order.</strong> Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">Based abroad</a>? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a building committee member or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the site, and you join by video, so we walk it together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
            <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong>Not the only one deciding?</strong> Add the name and role of the other person on the form (a pastor, imam, elder, trustee or building committee chair). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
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
       7. WHY RELIGIOUS INSTITUTIONS CAN TRUST CREST COST CONSULTANTS
       The Our Story page's reading column (.os-sec, on White): the title centred with the Word file's line under it, the five paragraphs
       in a readable column; "Crest Cost Consultants" in the second links to the Our Story page (the Word file's comment).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="rl-why" aria-labelledby="rl-why-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="rl-why-title">Why Religious Institutions Can Trust <span>Crest Cost Consultants</span></h2>
      <p class="os-sub">Integrated Construction Expertise. Accountable Stewardship of Building Funds.</p>
      <div class="os-copy">
        <p>A project manager may track progress without seeing how changes affect the budget. A contractor may understand the work but should not be the only person verifying what your institution pays for.</p>
        <p><strong><a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> brings these perspectives together.</strong> Our team combines practical experience in contractor-side work, quantity surveying, site management and live construction delivery to connect financial decisions with construction realities.</p>
        <p>For churches, mosques, ministries and faith-based institutions, this matters because every decision affects more than the building. Drawings determine quantities. Quantities shape tender prices. Tender prices influence the budget. Progress determines payments. Changes affect the final account, and ultimately, how far the funds entrusted to your institution will go.</p>
        <p>We do not treat your project as another document to complete. We treat it as <strong>resources entrusted to your institution, being converted into a facility that must serve its intended purpose.</strong></p>
        <p>From feasibility and cost planning to procurement, construction oversight and final accounts, we help your leadership make informed decisions, maintain financial accountability and protect the value of its building funds.</p>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Procurement & Contractor Selection, then the call to action card, after "Why
       Religious Institutions Can Trust...". -->
  <?php crest_results( 2, 'deep', 'h3' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       8. WHAT ELSE MAKES CREST COST CONSULTANTS DIFFERENT?
       The Contractors page's design (#crest-edge): a Deep band, the title centred and the Word file's two lines under it, the seven points
       as numbered rows, all showing (the Word file asks for no fold here), each opening with its bold line.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What Else Makes Crest Cost Consultants <span>Different?</span></h2>
        <p class="eg-sub"><b>Proactive Cost Control for Religious Institutions Across Kenya</b></p>
        <p class="eg-sub">We do not wait for building funds to run short before questioning the numbers.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">The Early-Cost Advantage</h3>
            <div class="eg-body">
              <p><strong>Early financial planning that protects building funds.</strong></p>
              <p>By the time a contractor is on site, many cost decisions have already been made. We get involved during feasibility, budgeting, design and procurement, while there is still room to challenge scope, compare options and test rates.</p>
              <p>Our experience is that early involvement delivers average project-cost savings of about <strong>7%</strong>.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">The Cost-to-Site Reality Check</h3>
            <div class="eg-body">
              <p><strong>Practical construction insight beyond the numbers.</strong></p>
              <p>A budget can look reasonable on paper but fail to reflect site realities. We combine quantity surveying with practical construction and site-management experience to assess whether the numbers make sense on the ground.</p>
              <p>You get cost advice informed by how construction actually works.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">The No-Unquestioned-Variation Approach</h3>
            <div class="eg-body">
              <p><strong>Rigorous scrutiny of every additional cost.</strong></p>
              <p>Variations can steadily deplete funds intended to complete your sanctuary, mosque or institutional facility. We examine why each change arose, whether it is necessary, whether quantities and rates are reasonable, and who is contractually responsible.</p>
              <p>Your institution gets a sound basis for challenging unjustified costs before approving payment.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">The Every-Coin Accuracy Standard</h3>
            <div class="eg-body">
              <p><strong>Thorough checks that strengthen financial accountability.</strong></p>
              <p>Small errors can accumulate into significant expenditure. We review quantities, calculations, rates and cost records before presenting our work.</p>
              <p>Your leadership gets figures that have been carefully checked, not numbers to accept on trust.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">The Client-Side Commercial Shield</h3>
            <div class="eg-body">
              <p><strong>Independent oversight of your institution's money.</strong></p>
              <p>Your contractor should not be the only source of information about what work costs, what has changed and what should be paid. We independently assess quantities, payment claims, rates, variations and contractual claims.</p>
              <p>Your trustees and finance committee gain another professional perspective before funds are released.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">The End-to-End Control Chain</h3>
            <div class="eg-body">
              <p><strong>Joined-up commercial oversight from planning to completion.</strong></p>
              <p>When different professionals handle different stages, the overall financial picture can become fragmented. We connect feasibility, cost planning, Bills of Quantities, procurement, project management, cost control, contract administration and final accounts.</p>
              <p>Your leadership gets a clearer view of how individual decisions affect the entire project.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Honest Advice, Even When the Truth Is Uncomfortable</h3>
            <div class="eg-body">
              <p>We would rather identify an expensive problem today than let it go unchallenged until the funds are depleted.</p>
              <p>That means scrutinising contractor rates, questioning unnecessary variations, verifying quantities, comparing expenditure against the budget and assessing claims against the contract.</p>
              <p><strong>We make your project's financial reality visible, helping your institution account for every shilling and protect the resources entrusted to it.</strong></p>
            </div>
          </li>
      </ol>
    </div>
  </section>

  <!-- ==================================================================
       9. LOOKING FOR QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND RELIGIOUS CONSTRUCTION AND PROTECT YOUR BUILDING FUNDS?
       The Contractors page's design (#crest-fit, its styles and scroll motion): the title centred with the Word file's line under it, seven
       views read down the page, each title centred above a photo with its words on a Paper panel overlapping it, sides alternating. The
       photos are set in crest_religious_institutions_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_religious_institutions_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Looking for Quantity Surveyors in Kenya Who Understand Religious Construction <span>and Protect Your Building Funds?</span></h2>
        <p class="wk-sub"><b>Independent Cost Control for Churches, Mosques, Ministries and Faith-Based Institutions Entrusted With Community Resources</b></p>
        <p class="wk-sub">At Crest Cost Consultants, we do not try to be the right quantity surveyor for everybody. Here are some of the religious <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors</a>, institutions and project leaders we work best with.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">Churches, Mosques &amp; Ministries</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['churches'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Building a sanctuary, mosque or worship facility requires more than completing the structure. Your institution needs to understand what it can afford, how much each phase will cost and whether the available funds can carry the project to completion. Through cost planning, independent verification and scrutiny of contractor rates and variations, we help protect building funds and keep expenditure aligned with your institution's priorities.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Dioceses, Denominations &amp; Religious Governing Bodies</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['dioceses'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Managing construction across congregations, branches or diocesan facilities requires consistent financial oversight and clear reporting. We help establish realistic budgets, assess quotations, track expenditure and document variations, giving trustees and governing bodies a clearer basis for approving payments and accounting for funds entrusted to them.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Religious Institutions Building in Phases</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['phases'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>When construction depends on harambees, donations, grants or periodic fundraising, poor cost planning can leave a facility unfinished when funds run short. We help assess the cost of the proposed project, identify funding requirements for each phase and establish what needs to be resolved before work proceeds. Your institution can make better-informed decisions about when to build, what to prioritise and how to plan towards completion.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Faith-Based Schools, Hospitals &amp; Community Facilities</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['schools'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Educational, healthcare and community projects can involve specialist requirements, regulatory considerations and competing demands on limited institutional budgets. We help assess project costs, compare procurement options and maintain commercial oversight as the work progresses, so financial decisions remain aligned with the facility's intended purpose and operational needs.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Trustees, Finance Committees &amp; Building Fund Administrators</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['trustees'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>When you are responsible for money contributed by members, donors or sponsors, you need more than a contractor's assurance that the figures are correct. We independently assess quantities, rates, payment claims and variations, helping you establish what the institution is being charged for and maintain clearer records for financial review and accountability.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Religious Institutions Facing Cost Overruns or Disputes</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['overruns'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>When costs have escalated, work has stalled or contractor claims are disputed, your leadership needs to understand the financial position before committing more funds. We examine available cost records, quantities, rates and contractual claims to establish what happened, what remains outstanding and what can reasonably be challenged.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">The Institutions We Work Best With</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>We work best with religious institutions and project leaders who take their responsibilities seriously and value accuracy over guesswork, transparent reporting over vague assurances, and long-term value over the lowest initial fee. They want building funds managed responsibly, professional advice they can trust and decisions that stand up to scrutiny.</p>
            <p>Whether you are planning a new sanctuary, expanding an existing facility or trying to complete a stalled project, we believe in honest advice, proper contractual processes and accountability for every shilling.</p>
            <p><strong>That is the standard Crest Cost Consultants is built around.</strong></p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): Results at a Glance, Final Account & Close-Out, then the call to action card, after the seven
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
       11. CHOOSING CONSTRUCTION PROJECT MANAGERS FOR RELIGIOUS INSTITUTIONS IN KENYA? COMPARE YOUR OPTIONS BEFORE YOU COMMIT
       The Contractors page's comparison (#crest-compare, its styles and round "Read more" button). Two options show until the button opens
       the other three (data-show on the table; script.js), as the Word file's comments ask; without script.js the whole table shows.
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Choosing Construction Project Managers for Religious Institutions in Kenya? <span>Compare Your Options Before You Commit</span></h2>
        <p class="cp-sub">The question is not whether your institution can build without a quantity surveyor. It is <strong>how much financial risk you are willing to carry with funds entrusted to your care.</strong></p>
      </div>
      <div class="cp-table" id="cp-table" data-show="2">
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
              <th scope="row">Manage the project yourselves</th>
              <td data-label="What You Gain">Direct control over decisions and no separate QS fee.</td>
              <td data-label="What Remains Exposed">Your leadership must handle costing, quantities, procurement, payments, variations and claims—often without independent cost verification.</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What You Gain">Simplicity and one main point of contact.</td>
              <td data-label="What Remains Exposed">The person pricing and executing the work is not your independent check on what the institution should pay.</td>
            </tr>
            <tr>
              <th scope="row">Bring in a QS after problems start</th>
              <td data-label="What You Gain">Professional input when costs escalate or disputes arise.</td>
              <td data-label="What Remains Exposed">Opportunities to improve the design, challenge tender prices and prevent avoidable costs may already have passed.</td>
            </tr>
            <tr>
              <th scope="row">Choose the cheapest QS available</th>
              <td data-label="What You Gain">A lower initial consultancy fee.</td>
              <td data-label="What Remains Exposed">Price alone does not establish professional competence, accuracy, independence or practical construction experience.</td>
            </tr>
            <tr>
              <th scope="row">Engage Crest Cost from the start</th>
              <td data-label="What You Gain">Early cost planning, independent procurement advice, ongoing cost control and commercial oversight.</td>
              <td data-label="What Remains Exposed">Requires deliberate professional involvement before and throughout construction.</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">The most expensive decision is not always the one with the highest price tag. <span>Sometimes it is built with no independent professional checking whether the money entrusted to your institution is being spent as it should be.</span></p>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action as the Teal Dark band (crest_cta() in functions.php), after the comparison. -->
  <?php crest_cta( 'band' ); ?>

  <!-- ==================================================================
       12. QUANTITY SURVEYORS WHO HELP RELIGIOUS INSTITUTIONS IN KENYA BUILD WITH CONFIDENCE
       The home page's design (#crest-win): the title centred, then the six paragraphs beside the photo (crest_religious_institutions_win_image() in
       functions.php); "contractor" in the third links to the Contractors page (the Word file's comment).
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Quantity Surveyors Who Help Religious Institutions in Kenya <span>Build With Confidence</span></h2>
      <div class="wn-row">
        <div class="wn-copy">
          <p>At <strong>Crest Cost Consultants</strong>, we understand that the difference is peace of mind, the relief of knowing where your institution stands financially and how its building funds are being used.</p>
          <p>Your trustees and leadership no longer have to wonder whether the project is running ahead of the budget or whether the money will be enough to finish.</p>
          <p>You know what was budgeted, what has been spent, what has changed and why. You have a clearer picture of what you are paying for, what the <a href="https://crestcostconsultants.com/contractors/" style="color:#000 !important;text-decoration:underline !important;">contractor</a> has delivered and which costs deserve to be questioned.</p>
          <p>Even when leaders are balancing pastoral duties, committee responsibilities, fundraising and other institutional priorities, independent professional oversight helps keep the project's financial position visible.</p>
          <p>And when the building is complete, the goal is to look back knowing that expenditure was accounted for, decisions were justified and the funds entrusted to your institution went towards the facility your community needed.</p>
          <p class="wn-last">That is what responsible construction should deliver: a completed facility, accountable expenditure and greater confidence in how every shilling was used.</p>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_religious_institutions_win_image() ); ?>" alt="A quantity surveyor in Kenya and a church leader inspecting a completed facility" loading="lazy" decoding="async"></figure>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       13. QUANTITY SURVEYORS IN KENYA WHO UNDERSTAND WHAT YOUR BUILDING MEANS TO YOUR COMMUNITY
       The Contractors page's founder section (#crest-founder): a faint photo behind the white, one wide reading column, the later paragraphs
       opening with the "Show More" button, the closing line large in Teal Dark; the "Learn More About Us" button to the About Us page under
       the paragraphs (the Word file's comment).
       ================================================================== -->
  <section id="crest-founder" aria-labelledby="crest-founder-title" style="--fd-bg:url('<?php echo esc_url( crest_founder_bg() ); ?>')">
    <div class="fd-wrap">
      <h2 class="fd-title" id="crest-founder-title">Quantity Surveyors in Kenya Who Understand <span>What Your Building Means to Your Community</span></h2>
      <div class="fd-body">
        <p class="fd-lead">Crest Cost Consultants was built on a simple belief: every building represents more than bricks and concrete. It carries someone's hard-earned money, vision, ambition or legacy.</p>
        <div class="fd-copy">
          <p>Our founder, <strong>Stephen Mwangi</strong>, developed an interest in quantity surveying through a close family member. His purpose deepened when a client used a BoQ he prepared to secure financing for a commercial building. The client built the project and returned to thank him. He saw how the right advice could turn a vision into reality.</p>
          <p>Since then, his experience has spanned contractor-side quantity surveying, site management and projects worth more than <strong>KES 10.34 billion</strong>, including work involving Equity Bank, Absa, Co-operative Bank and Rubis.</p>
          <div class="wh-more" id="fd-more">
          <p>Having worked in traditional quantity surveying environments, he saw the need for a more transparent, accurate and technology-driven approach—without outdated methods, templated estimates or unnecessary bureaucracy.</p>
          <p>At <strong>Crest Cost Consultants</strong>, we bring that approach to every project, helping religious institutions manage building funds responsibly and deliver facilities that serve their communities.</p>
          <p>Our commitment extends beyond construction through community initiatives supporting improved school facilities and local infrastructure.</p>
          <p class="fd-close">We don't just help build structures. We help communities turn their contributions, faith and vision into something lasting.</p>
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
       14. QUANTITY SURVEYORS IN KENYA WHO STAND BEHIND THEIR COMMITMENT
       The Contractors page's Cost Certainty Guarantee (#crest-guarantee, its styles): on Paper, the shield seal, the title centred, "The
       Cost Certainty Guarantee" under it, the question in bold, then the line on experience ("50+ clients and projects worth more than
       KES 10.34 billion" links to the Case Studies page, the Word file's comment); "What the Guarantee Means" on a Deep panel with the
       seven measures in two columns and the line on starting early under them.
       ================================================================== -->
  <section id="crest-guarantee" aria-labelledby="crest-guarantee-title">
    <div class="gt-wrap">
      <div class="gt-head">
        <span class="gt-seal" aria-hidden="true"><svg viewBox="0 0 48 56" focusable="false"><path d="M24 3 43 10v16c0 13-8.3 23-19 27C13.3 49 5 39 5 26V10z"/><path d="M15.5 28.5l6 6 11-12"/></svg></span>
        <h2 class="gt-title" id="crest-guarantee-title">Quantity Surveyors in Kenya Who Stand Behind <span>Their Commitment</span></h2>
        <p class="gt-intro">The Cost Certainty Guarantee</p>
        <p class="gt-lead">What if your institution could build knowing someone was actively looking for avoidable costs before they depleted its building funds?</p>
        <p>That is the thinking behind our <strong>Cost Certainty Guarantee</strong>, built on experience across <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;"><strong>50+ clients and projects worth more than KES 10.34 billion</strong></a>.</p>
      </div>
      <!-- what the guarantee means: a Deep panel, the heading and line across the top, the seven measures in two columns, then the line on starting early -->
      <div class="gt-row">
        <div class="gt-means">
          <h3 class="gt-sub">What the Guarantee Means</h3>
          <p>When engaged from the start, we commit to using appropriate cost-control measures to target <strong>7–10% savings in project cost</strong>, including:</p>
        </div>
        <ul class="gt-list">
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Challenging unreasonable BoQ rates.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Negotiating contractor and subcontractor prices.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Comparing competitive quotations.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Correcting quantity errors and unnecessary scope.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Applying value engineering without compromising safety or quality.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Assessing variations and contractor claims.</span></li>
          <li><span class="gt-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><span>Monitoring expenditure against the approved budget.</span></li>
        </ul>
        <p class="gt-after">Early involvement gives us more opportunities to protect funds. By the time cost problems emerge on site, some savings opportunities may already be lost.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       15. OUR UNCONDITIONAL COMMITMENT, OUR CONDITIONAL COMMITMENT, WHAT IF THINGS STILL GO WRONG?, WHAT YOUR INSTITUTION IS REALLY GETTING
       The Contractors page's promises (#crest-sides, its styles and "Read more" buttons): the two commitments one under the other, the later
       lines of each opening with its round button; "What If Things Still Go Wrong?" as a centred heading over its paragraphs; "What Your
       Institution Is Really Getting" on a Deep panel. The Word file gives these no heading of their own, so the section has no title.
       ================================================================== -->
  <section id="crest-sides" aria-label="Our commitments to you">
    <div class="gs-wrap">
      <div class="gs-sides">
        <div class="gs-side gs-side--u">
          <h3 class="gs-name"><span class="gs-num">1.</span> Our Unconditional Commitment</h3>
          <div class="gs-body">
            <p class="gs-point">You will know where your building funds are going.</p>
            <p>We will explain cost changes, justify legitimate additional expenditure, challenge unreasonable prices and keep your leadership informed.</p>
            <div class="wh-more" id="gs-more-u">
              <p>If the budget is unrealistic, we will say so. If a proposed saving compromises structural safety or essential quality, we will not recommend it.</p>
              <p class="gs-strong"><b>No</b> hidden numbers. <b>No</b> silent cost increases. <b>No</b> uncomfortable truths withheld.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-u" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
        <div class="gs-side gs-side--c">
          <h3 class="gs-name"><span class="gs-num">2.</span> Our Conditional Commitment</h3>
          <div class="gs-body">
            <p class="gs-point">We actively work to minimize disputes and protect your institution's funds.</p>
            <p>This requires both parties to fulfil their contractual obligations. Your institution must provide timely decisions and information, make properly due payments and follow agreed procedures.</p>
            <div class="wh-more" id="gs-more-c">
              <p>We will identify problems early, document decisions, assess claims objectively and manage variations carefully.</p>
            </div>
            <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="gs-more-c" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
          </div>
        </div>
      </div>
      <div class="gs-wrong">
        <h3 class="gs-h">What If Things Still Go Wrong?</h3>
        <p>Construction conditions can change. We cannot promise that costs will never increase or disputes will never arise. We commit to explaining changes, assessing their justification and pursuing fair, documented resolutions.</p>
        <p>Our professional work is also backed by <strong>Professional Indemnity Insurance</strong>, providing an additional layer of protection.</p>
      </div>
      <div class="gs-get">
        <h3 class="gs-h">What Your Institution Is Really Getting</h3>
        <p>The Cost Certainty Guarantee is not a promise that nothing will change. It is a commitment that <strong>cost changes should be explained, expenditure scrutinised and building funds accounted for.</strong></p>
        <p>Engage us early to pursue the available savings. Work with us throughout construction to maintain financial visibility and accountability. Honour your contractual obligations, and we will.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       16. FREQUENTLY ASKED QUESTIONS ABOUT OUR QUANTITY SURVEY SERVICES FOR RELIGIOUS ORGANIZATIONS IN KENYA
       The Contractors page's FAQ (#crest-faq, the shared styles): the eleven questions in one list, the first open.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Our Quantity Survey Services for Religious Organizations in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item is-open">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do, and Why Does Our Religious Institution Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor manages the financial side and the contracts side of construction. We prepare Bills of Quantities (BoQs), assess quotations, monitor expenditure, review payment claims and scrutinise variations.</p>
            <p><strong>We help your institution protect its building funds, challenge unjustified costs and account for every shilling.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="false"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a Church, Mosque or Religious Facility in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>The cost depends on the design, size, location, specifications, site conditions and intended use. Generic cost-per-square-metre estimates may not reflect your project's actual requirements.</p>
            <p>We assess your proposed facility to establish a more realistic budget before your institution commits its funds.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="false"><span class="fq-num">3.</span><span class="fq-text">When Should We Hire a Quantity Surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p><strong>Before finalising the design or appointing a contractor.</strong></p>
            <p>A client should engage a Quantity Surveyor (QS) as early as possible during the <strong>Inception and Feasibility Stage</strong>, well before finalizing architectural designs or launching major fundraising campaigns. Bringing a QS on board from the outset ensures that realistic financial estimates are established to match donor funds or institution budgets, preventing costly redesigns or mid-project shortfalls. Early involvement helps establish a realistic budget, identify unnecessary expenditure and plan funding before major commitments are made. Engaging a QS later may mean losing opportunities to prevent avoidable costs.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="false"><span class="fq-num">4.</span><span class="fq-text">Can Crest Cost Help Prevent Contractor Overcharging?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. We independently assess quantities, rates, quotations, payment claims and variations against the work undertaken and contractual requirements.</p>
            <p>Your leadership gets a clearer basis for approving payments and challenging unjustified costs.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="false"><span class="fq-num">5.</span><span class="fq-text">Does Our Church or Mosque Really Need a Bill of Quantities?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a detailed, line-by-line financial blueprint of your construction project. Prepared by a professional Quantity Surveyor, it breaks down every item of work, material, labor, and plant required, from substructure civil works to complex MEPF installations, into standardized, measured quantities.</p>
            <p>It helps your institution compare tenders, establish a cost baseline and assess payments and variations. Without adequate cost documentation, it becomes harder to identify omissions, compare quotations fairly or challenge additional charges.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="false"><span class="fq-num">6.</span><span class="fq-text">Can You Help Us Oversee a Project While We Are Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. Our quantity surveying and project oversight services help your institution monitor expenditure, review payment requests, assess variations and track costs against the agreed scope.</p>
            <p>You gain independent financial oversight and a clearer picture of how funds are being used, even when you cannot regularly visit the site.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="false"><span class="fq-num">7.</span><span class="fq-text">Can You Reduce Construction Costs Without Compromising Safety or Quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We identify unnecessary scope, correct quantity errors, challenge unreasonable rates, compare quotations and assess value-engineering options.</p>
            <p><strong>We pursue savings without compromising structural safety, essential quality or the facility's intended purpose.</strong></p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="false"><span class="fq-num">8.</span><span class="fq-text">What Is the Crest Cost Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Our <strong>Cost Certainty Guarantee</strong> centres on early cost control, financial transparency and accountability.</p>
            <p>When engaged from the beginning and agreed conditions are met, we target <strong>7–10% savings in project cost</strong> through rate reviews, competitive procurement, quantity checks, value engineering and variation control.</p>
            <p>Actual savings depend on the project and available opportunities. We also commit to explaining cost changes and keeping your leadership informed about expenditure.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="false"><span class="fq-num">9.</span><span class="fq-text">How Do We Know a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Verify their registration with BORAQS, practising status and relevant experience. Ask how they assess quantities, verify rates, report expenditure and review contractor claims.</p>
            <p>At Crest Cost Consultants, we believe trust must be supported by professional standards, accuracy, transparent reporting and clear accountability.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="false"><span class="fq-num">10.</span><span class="fq-text">How much does it cost to hire a quantity surveyor for a religious institution project, and what should I expect?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager depends on the project's size, design, complexity, funding arrangements and level of professional involvement required. Whether you are developing a church, mosque, temple, worship centre, faith-based institution or religious community facility, each project has distinct cost and delivery requirements.</p>
            <p>Quantity surveying covers feasibility assessments, cost planning, Bills of Quantities, tender documentation, contractor procurement, valuations and cost control. This includes assessing worship halls, auditoriums, seating, roofing structures, specialised finishes, sound systems, lighting, sanitation facilities and associated infrastructure.</p>
            <p>Project management covers implementation planning, consultant and contractor coordination, procurement, programme monitoring, quality oversight, risk management and overall project delivery.</p>
            <p>We encourage religious institutions, faith-based organisations and development committees to view these professional services as an investment in protecting funds, maintaining financial accountability and ensuring that contributions are translated into the intended facilities. Proper oversight helps reduce exposure to cost overruns, uncontrolled variations, procurement challenges and stalled projects.</p>
            <p>We do not apply a blanket consultancy fee. Fees are best discussed once we understand the project scope, review the available documentation and establish the required services. Depending on the assignment, fees may be fixed, percentage-based or determined by the agreed scope and duration.</p>
            <p>Whether you need a quantity surveyor, project manager or an integrated professional team, we welcome a discussion about your religious or faith-based development.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="false"><span class="fq-num">11.</span><span class="fq-text">How Do We Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Start with our <strong>free Project Feasibility Consultation for projects within Nairobi</strong>.</p>
            <p>We discuss your proposed facility, available funds, funding arrangements, likely costs and next steps. Bring your drawings, BoQ or preliminary budget if available. Even an early-stage idea is enough to begin the conversation.</p>
            <p>Visit us at <strong>Royal Offices, 4th Floor, Room 49, Mogotio</strong>, arrange a virtual consultation or contact us about meetings outside Nairobi.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Stats and CTAs (the Word file): the call to action card (crest_cta() in functions.php), after the FAQ. -->
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       17. RESOURCES FOR RELIGIOUS INSTITUTION PROJECTS
       The home page's "Blogs & Resources" cards (#crest-resources, its styles and "Explore" links, crest_resource_links() in functions.php),
       all nine, in the Word file's words (its card names and link labels), as on the Project Cost Review page.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources for <span>Religious Institution Projects</span></h2>
        <p class="rs-sub">Our <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources provide practical guidance, industry insights and useful tools</a> to help you plan expenditure, manage construction costs and deliver facilities that serve their communities for years to come.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and News</h3>
          <p>Stay informed on developments affecting religious institution projects in Kenya. Explore updates on construction costs, building regulations, procurement, material prices and industry developments, with insights into how these factors influence project budgets and delivery.</p>
          <?php crest_resource_more( 'blog', 'Blog and News', 'Explore Blog and News' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Access practical guidance on planning, budgeting and managing the construction or expansion of religious facilities. Explore topics covering churches, mosques, temples and other places of worship, including halls, administrative spaces, classrooms, accommodation and community facilities.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore Guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Use practical tools to estimate construction costs, material quantities and key project requirements. Support early budgeting for worship spaces, halls, roofing, flooring, finishes, sanitation facilities and other building components.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore Calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Build your understanding of quantity surveying, cost management and contract administration. Find explanations of bills of quantities, cost estimates, valuations, variations, procurement, contractor payments, claims and final accounts.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base', 'Visit the Knowledge Base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction Index</h3>
          <p>Follow construction material, labour and related cost movements that affect religious institution projects. Use market information to assess supplier quotations, compare contractor rates and understand how changing prices may affect your construction budget.</p>
          <?php crest_resource_more( 'index', 'Construction Index', 'View the Construction Index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project Cost Review</h3>
          <p>Have your project estimates, bills of quantities and contractor quotations independently reviewed. We examine quantities, rates, specifications, omissions and potential cost exposures to help trustees, committees and project sponsors understand the financial commitments before approving expenditure.</p>
          <?php crest_resource_more( 'review', 'Project Cost Review', 'Request a Project Cost Review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Find answers to common questions about construction budgets, fundraising and phased construction, contractor selection, tender evaluation, variations, interim payments, cost control and final accounts.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Browse FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Discover opportunities to contribute to projects that require accuracy, integrity, sound commercial judgement and a practical understanding of construction and project delivery.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore Careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Access learning opportunities that support professional growth in cost planning, measurement, procurement, contract administration and project management, including the commercial considerations involved in delivering community and institutional buildings.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)', 'Explore CPD' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       18. DEVELOPING OR EXPANDING A RELIGIOUS FACILITY? PLAN YOUR CONSTRUCTION COSTS WITH CONFIDENCE. WE'RE HERE TO HELP.
       The home page's closing section (#crest-ask, its styles, as on the Developers page): the words on the left, the booking form in the
       hero's card on the right.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Developing or Expanding a Religious Facility? Plan Your Construction Costs with Confidence. <span>We’re Here to Help.</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Building or expanding a religious institution is a significant undertaking, often involving substantial investment, community contributions and the responsibility of creating spaces that serve congregations for generations. From large worship spaces to supporting facilities, these developments require careful budgeting and coordination. Inadequate cost planning, overlooked construction requirements and poorly evaluated contractor proposals can place unnecessary pressure on available funds, resulting in budget shortfalls, stalled works and delayed completion.</p>
          <p>At Crest Cost Consultants, we work with religious organisations, church leadership, faith-based institutions, developers and project committees to establish sound project budgets and ensure funds are managed responsibly. Whether you are constructing a church, mosque, temple, religious complex, retreat centre, theological college or expanding an existing place of worship, we provide independent cost consultancy and project management support throughout the development process.</p>
          <p>We help translate project requirements into realistic cost plans, assess contractor tenders, oversee procurement, evaluate interim payment claims and monitor expenditure as construction progresses. By identifying potential cost pressures early, scrutinising variations and keeping project spending accountable, we help institutions make informed financial decisions, maximise available resources and maintain progress towards their intended building objectives.</p>
          <p class="ak-key">Make your institution's building investment go further while maintaining control over quality, costs and delivery. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to discuss your religious institution project.</p>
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
