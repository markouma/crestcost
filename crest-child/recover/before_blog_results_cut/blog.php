<?php
/**
 * Blogs & News page (/blog/).
 * Used automatically for the page whose URL slug is "blog" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the title, the
 * paragraph, the company logos (#bn-logos) and two buttons, the first opening the booking pop-up), then "What Our Clients Say"
 * (#crest-say, with no buttons under it; the blog carousel goes before it, once it is built), "About Crest Cost Consultants" (#kb-about,
 * the Knowledge Base page's design), "Locations We Serve" (#cu-locations, the Contact Us page's design), "Free, No-Obligation Project
 * Feasibility Review" (#bn-review, with the key figures (#bn-figures) above its booking panel), "Resources" (#crest-resources: the
 * home page's "Blogs & Resources" cards, without the Blog and News one), "Partnerships, Recognitions & Collaborations"
 * (#crest-proof), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * after the quotes, after the locations and after "Resources", as on the Case Studies page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Blogs & News page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Survey Insights in Kenya | Our Blog | Crest Cost';
$crest_seo_desc  = 'Get quantity survey insights, construction project management tips & advice from the team at Crest Cost. Stay informed and inspired.';
$crest_seo_keys  = 'Quantity survey insights in Kenya, Quantity surveying tips in Kenya, Construction project management tips, Construction cost management advice, Construction industry insights in Kenya';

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
      "description": "Crest Cost Consultants is a Kenya-based quantity surveying and construction project management practice. We help property developers, homeowners, investors, businesses, contractors and organisations plan, procure, manage and control construction costs, programmes, contracts and project delivery.",
      "email": "info@crestcostconsultants.com",
      "telephone": "+254700903141",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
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
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants official logo",
      "inLanguage": "en-KE"
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/blog#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png",
      "caption": "A vacant development plot compared with a completed development project.",
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/blog#breadcrumb",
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
          "name": "Resources",
          "item": "https://crestcostconsultants.com/resources/"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "Blog",
          "item": "https://crestcostconsultants.com/blog"
        }
      ]
    },
    {
      "@type": "CollectionPage",
      "@id": "https://crestcostconsultants.com/blog#webpage",
      "url": "https://crestcostconsultants.com/blog",
      "name": "Quantity Survey Insights in Kenya | Our Blog | Crest Cost",
      "headline": "Quantity Surveying and Project Management Blogs & News",
      "description": "Get quantity survey insights, construction project management tips & advice from the team at Crest Cost. Stay informed and inspired.",
      "datePublished": "2026-12-01",
      "dateModified": "2026-12-04",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/blog#primaryimage"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/blog#primaryimage"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/blog#breadcrumb"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/blog#blog"
      },
      "inLanguage": "en-KE",
      "potentialAction": [
        {
          "@type": "ReadAction",
          "target": [
            "https://crestcostconsultants.com/blog"
          ]
        }
      ]
    },
    {
      "@type": "Blog",
      "@id": "https://crestcostconsultants.com/blog#blog",
      "url": "https://crestcostconsultants.com/blog",
      "name": "Crest Cost Consultants Blog",
      "description": "Quantity surveying insights, construction project management tips and practical advice from Crest Cost Consultants.",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-KE",
      "mainEntityOfPage": {
        "@id": "https://crestcostconsultants.com/blog#webpage"
      }
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();
?>
<main id="content" class="crest-page crest-blogs-news">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the long title large and
       centred ("Our Blogs & News" in Teal Dark), the paragraph, the company logos (#bn-logos, as on the Case Studies page), then the two
       buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Survey Insights in Kenya: <span>Our Blogs &amp; News</span></h1>
      <div class="ph-text">
        <p>Explore practical insights on construction costs, project planning, procurement and delivery. <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">Our resources</a> break down industry developments and real project challenges to help you identify risks, understand your options and make informed decisions that protect your investment.</p>
      </div>
      <div class="pf-strip" id="bn-logos">
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- THE BLOG CAROUSEL goes here, before "What Our Clients Say", once it is built: a carousel of the blog posts, like the case studies
       carousel planned for the Case Studies page. For later. -->

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the Our Story page (#crest-say), on White: the title on one line, one quote at a time on a
       Deep panel, who said it under the second; the note on case studies, then the closing line (no buttons under it: the page header has them).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Our <span>Clients Say</span></h2>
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
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the quotes, before "About Crest Cost Consultants". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS
       The Knowledge Base page's design (#kb-about), on Paper: the title, "Cost Clarity. Uncompromising Accuracy. Construction with a Greater
       Purpose." as a bold line under it, the four paragraphs in a readable column, then the vision as the closing line under a short Teal rule.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
        <p class="oc-lead">Cost Clarity. Uncompromising Accuracy. Construction with a Greater Purpose.</p>
      </div>
      <div class="os-copy kb-copy">
        <p>We are a quantity surveying and project management consultancy helping clients make informed decisions, protect their investments and account for every shilling. With experience spanning <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> worth over KES 10.34 billion, we combine practical construction knowledge, meticulous cost scrutiny and independent commercial oversight to deliver greater clarity and accountability.</p>
        <p>Our Cost Certainty Guarantee targets <span class="bn-nb">7–10%</span> savings when we are engaged from the start and agreed conditions are met. We continually research market changes and listen to clients because they need more than estimates: they need accuracy, peace of mind and clear financial accountability.</p>
        <p>We are building a <span class="bn-nb">technology-driven</span>, <span class="bn-nb">AI-focused</span> practice that embraces efficiency without compromising the measurement principles, verification and professional judgement that ensure reliable results.</p>
        <p><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> also believes construction must look beyond profits. From <span class="bn-nb">raw-material</span> extraction to embodied carbon, waste and energy use, we champion environmentally conscious cost planning without compromising essential quality or safety. Through <span class="bn-nb">sustainable-construction</span> partnerships, corporate social responsibility, <span class="bn-nb">knowledge-sharing</span> and mentorship, we aim to nurture future professionals and help the industry serve communities better.</p>
      </div>
      <p class="oc-close">Our vision is simple: financially sound projects, accountable decisions and a built environment that benefits people and the planet.</p>
    </div>
  </section>

  <!-- ==================================================================
       LOCATIONS WE SERVE
       The Contact Us page's design (#cu-locations), on White: the title, "Your Construction Interests in Kenya, Supported on the Ground" as
       a bold line under it; the paragraph beside a Deep panel (a Lime pin, "Kenya" large, then the clients and the places named in the
       paragraph as tags). One column on tablets and phones.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cu-locations" aria-labelledby="cu-locations-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="cu-locations-title">Locations <span>We Serve</span></h2>
        <p class="oc-lead">Your Construction Interests in Kenya, Supported on the Ground</p>
      </div>
      <div class="cu-loc">
        <div class="os-copy">
          <p>Whether you’re based in Kenya or abroad, we help protect your construction and infrastructure investments on the ground. We work with local property owners, <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">Kenyans in the diaspora</a>, foreign investors, companies, chamas, investment groups and institutions with projects across Kenya. Whether you’re coordinating from the USA, UAE or elsewhere, our <a href="https://crestcostconsultants.com/services/" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and project management services</a> help you understand the costs, monitor progress and make informed decisions about your project, wherever you are.</p>
        </div>
        <div class="cu-map" aria-hidden="true">
          <span class="cu-map__pin"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
          <span class="cu-map__home">Kenya</span>
          <ul class="cu-map__tags"><li>Local property owners</li><li>Kenyans in the diaspora</li><li>Foreign investors</li><li>Companies</li><li>Chamas</li><li>Investment groups</li><li>Institutions</li></ul>
          <ul class="cu-map__tags"><li>USA</li><li>UAE</li><li class="cu-map__more">elsewhere</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the locations, before the free review. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FREE, NO-OBLIGATION PROJECT FEASIBILITY REVIEW (WORTH KES 60,000)
       On Paper: the title on two lines, "Know What Your Project Will Cost Before You Commit Your Money." as a bold line under it, the two
       paragraphs in a readable column; the seven mistakes numbered 01-07 on a White card; the two short parts under their own headings;
       the key figures (#bn-figures, the Case Studies page's Deep panel) and then the Our Story page's Deep panel with the closing line
       over the Lime button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="bn-review" aria-labelledby="bn-review-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="bn-review-title">Free, <b class="bn-nb">No-Obligation</b> Project Feasibility Review <span>(Worth KES 60,000)</span></h2>
        <p class="oc-lead">Know What Your Project Will Cost Before You Commit Your Money.</p>
      </div>
      <div class="os-copy">
        <p>A construction project is about more than the cost of putting up a building. It is about whether the investment makes financial sense, what it will take to complete, the professionals you need and when each should come on board, the <span class="bn-nb">long-term</span> financial implications, and where you could save without compromising quality or safety.</p>
        <p>At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, our Cost Certainty Guarantee targets <span class="bn-nb">7–10%</span> savings in project cost when we are involved from the start and the agreed conditions are met. In our experience, <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">construction clients</a> who bring us in only after construction is underway may have already missed opportunities to avoid cost overruns, with potential avoidable cost exposure of around <span class="bn-nb">20–25%.</span> The earlier you get clarity, the more opportunities you have to influence the outcome.</p>
      </div>
      <h3 class="bn-h">Seven Costly Mistakes Worth Catching Early</h3>
      <ol class="bn-mistakes">
          <li><strong>Underestimating the true cost</strong>&nbsp;— starting with a budget that cannot deliver what you envision.</li>
          <li><strong>Using outdated rates</strong>&nbsp;— making financial decisions based on prices that no longer reflect market conditions.</li>
          <li><strong>Appointing professionals too late</strong>&nbsp;— missing opportunities to influence design, cost and coordination.</li>
          <li><strong>Accepting the cheapest quotation</strong>&nbsp;— overlooking omissions, unrealistic rates and future extra charges.</li>
          <li><strong>Cutting costs in the wrong places</strong>&nbsp;— compromising essential quality or safety instead of finding genuine value.</li>
          <li><strong>Allowing variations to go unchecked</strong>&nbsp;— watching small changes quietly push your budget higher.</li>
          <li><strong>Ignoring <span class="bn-nb">long-term</span> financial viability</strong>&nbsp;— focusing on construction costs without considering the asset’s future purpose, operating costs or investment returns.</li>
      </ol>
      <h3 class="bn-h">What You’ll Gain From Your Review</h3>
      <div class="os-copy">
        <p>We help you develop a clearer picture of likely project costs, the assumptions behind your budget, the professional team you need, when to appoint each member, the risks that deserve attention and the opportunities to improve value. You leave with a better basis for deciding what to build, how to approach delivery and what to do next.</p>
      </div>
      <h3 class="bn-h">Start With Clarity, Not a Commitment</h3>
      <div class="os-copy">
        <p>Book your free, <span class="bn-nb">no-obligation</span> Project Feasibility Review, valued at KES 60,000. We set aside approximately <span class="bn-nb">1.5–2</span> hours to understand your project, funding, priorities and intended outcome, then discuss the financial realities and decisions ahead.</p>
      </div>
      <div class="pf-strip" id="bn-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <p class="bn-tag">Book Your Free Project Feasibility Review — and find out what your project could cost, where you could save and what to consider before committing your money.</p>
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after the free review, without the Blog and News card (this is the blog page). On White here, the cards
       on Paper.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources</h2>
      </div>
      <div class="rs-grid">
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

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Resources", before "Partnerships, Recognitions & Collaborations". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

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
