<?php
/**
 * Guides & Ebooks page (/guides/).
 * Used automatically for the page whose URL slug is "guides" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the title, its line in
 * bold, the two paragraphs, the company logos (#ge-logos) and two buttons, the first opening the booking pop-up), then "Quantity Surveying
 * and Project Management Guides & eBooks" (#ge-guides; the guides carousel goes under its line, once it is built), "What Our Clients Say"
 * (#crest-say, with the accreditations (#ge-accred) between its closing line and its buttons), "About Us" (#ge-about), "Locations We Serve"
 * (#cu-locations, the Contact Us page's design), "Book Your Free, No-Obligation Project Feasibility Review" (#ge-review, with the key
 * figures (#ge-figures) above its booking panel), "Resources" (#crest-resources: the home page's "Blogs & Resources" cards, without the
 * Guides and eBooks one), "Partnerships, Recognitions & Collaborations" (#crest-proof), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * after the guides, after "About Us" and after "Resources", each card followed by a Paper section.
 *
 * THE GUIDES: listed below, one per line, in the order they show. Each is array( 'title', 'words', 'PDF address', 'cover image address' ):
 * upload the PDF (and, if you have one, a cover image) to the Media Library and paste their addresses. Leave the cover '' for the plain
 * Deep cover with the document icon. Until a guide is listed, the section shows the line saying the guides will follow.
 * For example:
 * array( 'Guide title', 'One or two sentences on what it covers.', 'https://crestcostconsultants.com/wp-content/uploads/2026/12/guide.pdf', '' ),
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Guides & Ebooks page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveying Guides in Kenya | Crest Cost Consultants';
$crest_seo_desc  = 'Explore practical quantity surveying and construction guides in Kenya, with expert advice on costs, budgeting and project management.';
$crest_seo_keys  = 'Quantity surveying guides in Kenya, Construction project management guides, Construction cost management guides, Quantity surveying guides and resources, Construction planning guides in Kenya';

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
      "@id": "https://crestcostconsultants.com/guides/#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png",
      "caption": "A quantity surveyor in Kenya walking a client through their project cost.",
      "inLanguage": "en-KE"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/guides/#breadcrumb",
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
          "name": "Guides"
        }
      ]
    },
    {
      "@type": "CollectionPage",
      "@id": "https://crestcostconsultants.com/guides/#webpage",
      "url": "https://crestcostconsultants.com/guides/",
      "name": "Quantity Surveying Guides in Kenya | Crest Cost Consultants",
      "headline": "Explore Our Free Quantity Surveying and Project Management Guides",
      "description": "Explore practical quantity surveying and construction guides in Kenya, with expert advice on costs, budgeting and project management.",
      "datePublished": "2026-12-01",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/guides/#primaryimage"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/guides/#primaryimage"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/guides/#breadcrumb"
      },
      "keywords": [
        "Quantity surveying guides in Kenya",
        "Construction project management guides",
        "Construction cost management guides",
        "Quantity surveying guides and resources",
        "Construction planning guides in Kenya"
      ],
      "inLanguage": "en-KE",
      "potentialAction": [
        {
          "@type": "ReadAction",
          "target": [
            "https://crestcostconsultants.com/guides/"
          ]
        }
      ]
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

$crest_guides = array(
);

get_header();
?>
<main id="content" class="crest-page crest-guides-ebooks">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the long title large and
       centred ("E-books" in Teal Dark), its line in bold Teal Dark under it, the two paragraphs, the company logos (#ge-logos, as on the
       Case Studies and Blogs & News pages), then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Surveying Guides in Kenya: <span>E-books</span></h1>
      <p class="ph-lead">Clear, practical advice to help your project move forward.</p>
      <div class="ph-text">
        <p>At Crest Cost Consultants, we believe in empowering everyone across the construction and infrastructure ecosystem with the right knowledge, <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources and tools</a>, not pressure. That’s why we’ve created easy-to-follow PDF guides to help you understand your options and make confident, informed decisions.</p>
        <p>Whether you want to estimate your project costs, identify potential savings, assemble the right professional team, understand applicable regulations, avoid costly mistakes, plan your construction timeline or estimate when your investment could begin generating returns, our guides offer practical insights drawn from experience across <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">various sector projects</a> worth over KES 10.34 billion. Get the clarity you need to plan better, manage risks and move your project forward with confidence.</p>
      </div>
      <div class="pf-strip" id="ge-logos">
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEYING AND PROJECT MANAGEMENT GUIDES & EBOOKS
       On White: the title on two lines and its line; then the guides (listed at the top of this file) as cards, three to a row (two on
       tablets, one on phones): the cover (the guide's own image, or a Deep cover with a document icon), the title, the words and a Lime
       "Download PDF" button. Until a guide is listed, a short line saying the guides will follow. The guides carousel is to come under
       the line (a note marks the spot).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="ge-guides" aria-labelledby="ge-guides-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="ge-guides-title">Quantity Surveying and Project Management <span>Guides &amp; eBooks</span></h2>
        <p class="os-sub">Download your free guide today and take the first step towards greater clarity, accuracy, confidence and peace of mind for your construction project.</p>
      </div>
      <!-- THE GUIDES CAROUSEL goes here, under the line above, once it is built: a carousel of the guides (the cards below list them for
           now). For later. -->
      <?php if ( $crest_guides ) : ?>
        <ul class="ge-grid">
          <?php foreach ( $crest_guides as $crest_guide ) : ?>
            <li class="ge-card">
              <div class="ge-cover<?php echo empty( $crest_guide[3] ) ? ' ge-cover--plain' : ''; ?>">
                <?php if ( ! empty( $crest_guide[3] ) ) : ?>
                  <img src="<?php echo esc_url( $crest_guide[3] ); ?>" alt="" loading="lazy" decoding="async">
                <?php else : ?>
                  <span class="ge-cover__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4M9 11h7M9 14.5h7M9 18h4"/></svg></span>
                  <span class="ge-cover__tag" aria-hidden="true">PDF</span>
                <?php endif; ?>
              </div>
              <div class="ge-body">
                <h3 class="ge-name"><?php echo esc_html( $crest_guide[0] ); ?></h3>
                <?php if ( ! empty( $crest_guide[1] ) ) : ?><p><?php echo esc_html( $crest_guide[1] ); ?></p><?php endif; ?>
                <p class="ge-foot"><a class="ge-btn" href="<?php echo esc_url( $crest_guide[2] ); ?>" download><span class="ge-btn__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 4v11M7 10.5l5 5 5-5M5 19.5h14"/></svg></span>Download PDF<span class="ge-sr"> <?php echo esc_html( $crest_guide[0] ); ?></span></a></p>
              </div>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="ge-soon">Our guides will be available to download here soon.</p>
      <?php endif; ?>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the guides, before "What Our Clients Say". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the Our Story page (#crest-say), on Paper: the title on one line, one quote at a time on a
       Deep panel, who said it under the second; the note on case studies, then the closing line, the accreditations (#ge-accred, where the Areas We Serve page has its figures)
       and the page header's two buttons.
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
      <div class="pf-strip" id="ge-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       ABOUT US
       On White: the title on one line ("Us" in Teal Dark), then the three paragraphs in a readable column (justified on desktop).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="ge-about" aria-labelledby="ge-about-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ge-about-title">About <span>Us</span></h2>
      <div class="os-copy">
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> is a quantity surveying and project management consultancy focused on cost accuracy, savings, accountability and peace of mind. Our team's experience spans residential, industrial, commercial and data-centre projects, including work associated with Absa Bank Kenya PLC and KeRRA. Our Cost Certainty Guarantee targets 7–10% project-cost savings when we are involved from the start.</p>
        <p>We continually research market changes and listen to client needs to improve <a href="https://crestcostconsultants.com/services/" style="color:#000 !important;text-decoration:underline !important;">our services</a>. As a future-focused, AI-driven practice, we embrace technology without compromising measurement fundamentals, professional judgement or verification.</p>
        <p>Beyond project costs, we champion responsible construction, seeking to reduce waste and carbon impacts from material sourcing to delivery. Through environmental awareness, corporate social responsibility and industry mentorship, we aim to build lasting value for clients, communities and the planet.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "About Us", before the locations. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       LOCATIONS WE SERVE
       The Contact Us page's design (#cu-locations), on Paper: the title, "Your Construction Interests in Kenya, Wherever You Are" as a bold
       line under it; the two paragraphs beside a Deep panel (a Lime pin, "Kenya" large, the towns and the countries named in the paragraphs
       as tags). One column on tablets and phones.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cu-locations" aria-labelledby="cu-locations-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="cu-locations-title">Locations <span>We Serve</span></h2>
        <p class="oc-lead">Your Construction Interests in Kenya, Wherever You Are</p>
      </div>
      <div class="cu-loc">
        <div class="os-copy">
          <p>Crest Cost Consultants supports Kenyans, <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">diaspora Kenyans</a>, foreign investors, companies, chamas, investment groups and institutions with construction and infrastructure interests across Kenya. Whether your project is in Nairobi, Mombasa, Kisumu, Nakuru, Eldoret, Thika, Nyeri, Meru, Machakos, Naivasha or elsewhere in the country, we help you access quantity surveying and project management support on the ground.</p>
          <p>Whether you’re coordinating from the USA, UAE, UK or anywhere else, distance need not leave you without professional guidance. Arrange a virtual consultation or visit our office at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi. Site visits outside Nairobi can be coordinated by agreement.</p>
        </div>
        <div class="cu-map" aria-hidden="true">
          <span class="cu-map__pin"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
          <span class="cu-map__home">Kenya</span>
          <ul class="cu-map__tags"><li>Nairobi</li><li>Mombasa</li><li>Kisumu</li><li>Nakuru</li><li>Eldoret</li><li>Thika</li><li>Nyeri</li><li>Meru</li><li>Machakos</li><li>Naivasha</li></ul>
          <ul class="cu-map__tags"><li>USA</li><li>UAE</li><li>UK</li><li class="cu-map__more">anywhere else</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       BOOK YOUR FREE, NO-OBLIGATION PROJECT FEASIBILITY REVIEW (WORTH KES 60,000)
       On White: the title on two lines, "Know What Your Project Will Cost Before You Commit." as a bold line under it, the three paragraphs
       in a readable column, the key figures (#ge-figures, the Case Studies page's Deep panel), then the Our Story page's Deep panel with
       the closing line over the Lime button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="ge-review" aria-labelledby="ge-review-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="ge-review-title">Book Your Free, <b class="ge-nb">No-Obligation</b> Project Feasibility Review <span>(Worth KES 60,000)</span></h2>
        <p class="oc-lead">Know What Your Project Will Cost Before You Commit.</p>
      </div>
      <div class="os-copy">
        <p>Have a conversation with <a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> and gain a clearer understanding of your construction project before committing your money. In this 1.5–2-hour consultation, we explore your plans, budget, funding, intended outcome and the decisions that could shape your project's success.</p>
        <p>We help you understand the likely construction costs, the professional team you need and when to appoint each member, potential risks, opportunities for savings and the long-term financial implications of your investment. Our goal is to help you make informed decisions, avoid costly oversights and establish a realistic way forward.</p>
        <p>The review is free for projects in Nairobi, with no obligation to hire us afterwards.</p>
      </div>
      <div class="pf-strip" id="ge-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <p class="ge-tag">Reach out today and take the first step towards greater cost clarity, confidence and peace of mind.</p>
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after the free review, without the Guides and eBooks card (this is the guides page). On Paper here (its own
       look), the cards on White, as the review above is on White.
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
       after "Resources", before "Partnerships, Recognitions & Collaborations". On White, as "Resources" is on Paper. -->
  <?php crest_results( 3, 'white' ); ?>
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
