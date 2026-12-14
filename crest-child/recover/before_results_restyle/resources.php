<?php
/**
 * Resources page (/resources/).
 * Used automatically for the page whose URL slug is "resources" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story and Areas We Serve pages: a page header in the style of WS Law's inner pages (#crest-pagehead: the
 * page's name, the paragraph and two buttons, the first opening the booking pop-up), the logos from "Partnerships, Recognitions &
 * Collaborations" under it (#rs-logos: the company logos, then the accreditations), then "Free, No-Obligation, Project Feasibility
 * Review — Worth KES 60,000" (#rs-review: the offer, the seven cost exposures, what you leave with and the booking panel with its two
 * buttons), the nine resources as cards (#rs-hub, News & Blogs first across the full width), "Planning a Project or Need Clarity on
 * Costs? Speak to Our Team" (#crest-ask: the home page's closing section, the words beside the booking form) and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * before the review, before the resources and before "Planning a Project...", as on the About Us and Areas We Serve pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Resources page (the same way as the home page, front.php), from the
   meta and schema page supplied on 9 December 2026. Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveying Resources in Kenya | Crest Cost';
$crest_seo_desc  = 'Explore practical construction insights, cost management guidance, expert advice and tools to make informed project decisions in Kenya.';
$crest_seo_keys  = 'Quantity surveying resources in Kenya, Construction project management resources in Kenya, Construction cost management resources in Kenya, Construction industry insights in Kenya';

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
      "image": {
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
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/resources/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/resources/",
            "name": "Resources"
          }
        }
      ]
    },
    {
      "@type": "CollectionPage",
      "@id": "https://crestcostconsultants.com/resources/#webpage",
      "url": "https://crestcostconsultants.com/resources/",
      "name": "Quantity Surveying Resources in Kenya | Crest Cost",
      "headline": "Quantity Surveying Resources in Kenya",
      "description": "Explore quantity surveying and project management resources in Kenya. Access practical construction insights, cost management guidance, expert advice and tools to make informed project decisions.",
      "datePublished": "2026-12-02",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/resources/#resource-list"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/resources/#breadcrumb"
      },
      "inLanguage": "en-KE",
      "potentialAction": {
        "@type": "ReadAction",
        "target": [
          "https://crestcostconsultants.com/resources/"
        ]
      }
    },
    {
      "@type": "ItemList",
      "@id": "https://crestcostconsultants.com/resources/#resource-list",
      "name": "Crest Cost Consultants Resources",
      "description": "A collection of construction, quantity surveying and project management resources, guidance and tools.",
      "itemListOrder": "https://schema.org/ItemListOrderAscending",
      "numberOfItems": 9,
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/blogs-news/#webpage",
            "url": "https://crestcostconsultants.com/blogs-news/",
            "name": "Blogs & News",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Construction news and analysis explaining how government policies, market trends and wider developments can affect construction costs, investment decisions and project plans."
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/knowledge-base/#webpage",
            "url": "https://crestcostconsultants.com/knowledge-base/",
            "name": "Knowledge Base",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Practical answers for each stage of the construction journey, helping visitors understand their options, evaluate choices and move forward with greater clarity."
          }
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/guides-ebooks/#webpage",
            "url": "https://crestcostconsultants.com/guides-ebooks/",
            "name": "Guides & E-books",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Practical, actionable construction guides addressing common questions and decisions at different stages of a project."
          }
        },
        {
          "@type": "ListItem",
          "position": 4,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/faqs/#webpage",
            "url": "https://crestcostconsultants.com/faqs/",
            "name": "Frequently Asked Questions",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Answers to questions about quantity surveying, construction costs, contracts, project delivery, services and sectors."
          }
        },
        {
          "@type": "ListItem",
          "position": 5,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/calculators/#webpage",
            "url": "https://crestcostconsultants.com/calculators/",
            "name": "Tools & Calculators",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Practical tools and calculators that help visitors explore construction costs, budgets and financial options."
          }
        },
        {
          "@type": "ListItem",
          "position": 6,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/project-cost-review/#webpage",
            "url": "https://crestcostconsultants.com/project-cost-review/",
            "name": "Project Cost Review",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "A free, no-obligation project cost review to help visitors understand likely construction costs, test a budget and plan next steps."
          }
        },
        {
          "@type": "ListItem",
          "position": 7,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/careers/#webpage",
            "url": "https://crestcostconsultants.com/careers/",
            "name": "Careers",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Career opportunities and professional guidance across quantity surveying, project management and related disciplines."
          }
        },
        {
          "@type": "ListItem",
          "position": 8,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/kenya-construction-index/#webpage",
            "url": "https://crestcostconsultants.com/kenya-construction-index/",
            "name": "Kenya Construction Index",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "description": "Research and analysis of construction and project management developments across Kenyan sectors, including budgets, spending, progress and trends."
          }
        },
        {
          "@type": "ListItem",
          "position": 9,
          "item": {
            "@type": "WebPage",
            "@id": "https://crestcostconsultants.com/cpd/#webpage",
            "url": "https://crestcostconsultants.com/cpd/",
            "name": "Continuous Professional Development (CPD)",
            "isPartOf": {
              "@id": "https://crestcostconsultants.com/#website"
            },
            "inLanguage": "en-KE",
            "alternateName": "Built Environment Stewardship Circle",
            "description": "Professional development and knowledge-sharing for quantity surveyors, contractors and project managers, including technology, AI, mentoring and wider built-environment stewardship."
          }
        }
      ]
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();
?>
<main id="content" class="crest-page crest-resources-page">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story and Areas We Serve pages and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's
       name centred ("Quantity Surveying Resources in Kenya" in Deep, "& Construction Project Management" in Teal Dark), the paragraph,
       then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Surveying Resources in Kenya <span>&amp; Construction Project Management</span></h1>
      <div class="ph-text">
        <p>Explore practical resources from <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> to help you understand construction costs, plan projects, identify savings and make informed decisions from feasibility to completion.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE LOGOS FROM "PARTNERSHIPS, RECOGNITIONS & COLLABORATIONS": the company logos, then the accreditations, memberships and
       recognitions (crest_reviewed_companies() and crest_accreditation_logos() in functions.php; the figures are not here), on Paper
       under the page header's buttons, as the company logos under the About Us page header: the measuring-rule strip along its top,
       each small label, then the logos on white tiles.
       ================================================================== -->
  <section class="pf-strip" id="rs-logos" aria-label="Partnerships, Recognitions and Collaborations">
    <div class="pf-rule" aria-hidden="true"></div>
    <div class="pf-wrap">
      <div>
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
      <div>
        <h2 class="pf-head">Accreditations, memberships &amp; recognitions</h2>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the logos, before the review (the card has space under it, as the review is on White). -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FREE, NO-OBLIGATION, PROJECT FEASIBILITY REVIEW — WORTH KES 60,000
       On White: the title on two lines (the second in Teal Dark); "Know what your project will cost..." as a bold line under it; the two
       paragraphs in a readable column (the 7–10% in Teal Dark); "Seven Cost Exposures to Catch Early" on a Deep panel, the seven numbered
       01-07 in two columns, the last across both; "What You'll Leave With" centred under a short Teal bar; then a Deep panel with the
       Lime button (it opens the booking pop-up) and, beside it, the outlined "Learn More About the Review" button to the Project Cost
       Review page, and its line under them.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="rs-review" aria-labelledby="rs-review-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="rs-review-title">Free, <span class="rr-nw">No-Obligation,</span> Project Feasibility Review <span>— Worth KES 60,000</span></h2>
        <p class="oc-lead">Know what your project will cost, how long it will take, who you need, and where you could save.</p>
      </div>
      <div class="os-copy rr-copy">
        <p>More than checking whether you can build, we help you understand whether your project makes financial sense. We assess likely costs, delivery timelines, <a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">professional team</a> requirements, potential risks and opportunities to save, without compromising quality, security or safety.</p>
        <p>When we’re involved from the start, we guarantee <strong class="rr-key">7–10% project cost savings</strong>. For investors, that means protecting capital, improving cost control and making better-informed decisions about project viability and returns.</p>
      </div>
      <div class="rr-risks">
        <h3 class="rr-risks__head">Seven Cost Exposures to Catch Early</h3>
        <ol class="rr-list">
            <li><p><strong class="rr-name">Missing scope:</strong> Work omitted from the budget that later becomes an extra cost.</p></li>
            <li><p><strong class="rr-name">Misleading tender prices:</strong> Bids that appear cheaper but exclude essential work.</p></li>
            <li><p><strong class="rr-name">Uncertain allowances:</strong> Provisional sums hiding costs that are not yet defined.</p></li>
            <li><p><strong class="rr-name">Abnormally low bids:</strong> Prices that may lead to omissions or costly variations.</p></li>
            <li><p><strong class="rr-name">Unbalanced pricing:</strong> Payment structures that expose your cash flow.</p></li>
            <li><p><strong class="rr-name">Unverified payments:</strong> Certificates that don't match measured work on site.</p></li>
            <li><p><strong class="rr-name">Unapproved variations:</strong> Changes that add cost before they're assessed and approved.</p></li>
        </ol>
      </div>
      <div class="rr-leave">
        <h3 class="rr-leave__head">What You’ll Leave With</h3>
        <p>A realistic cost range, key assumptions, costed alternatives, a likely timeline, the right professional team and when to appoint each member, a prioritised risk list, and clear next steps.</p>
      </div>
      <div class="oc-book">
        <div class="rr-actions">
          <a class="oc-btn" href="#crest-form"><span>Book Your Free, <span class="rr-nw">No-Obligation</span> Project Feasibility Review</span></a>
          <a class="oc-btn oc-btn--line" href="https://crestcostconsultants.com/project-cost-review/">Learn More About the Review</a>
        </div>
        <p>Find out what your project will cost, where you could save and how to protect your investment.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the review, before the resources. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       THE RESOURCES, one card each: News & Blogs, Guides & E-books, Knowledge Base, Tools & Calculators, Frequently Asked Questions,
       Careers, Kenya Construction Index, Built Environment Stewardship Circle and Continuous Professional Development (CPD).
       On Paper: News & Blogs first, across the full width on a Deep card (its name and headline on the left, its two paragraphs on the
       right); the other eight as white cards, two to a row. Each card: a line icon and the resource's name as a small label, its
       headline, its words, and "Explore" at its foot (where each one goes is set in crest_resource_links() in functions.php).
       Each card has its own id (#rs-blog, #rs-guides, ...), so a link can go straight to it.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="rs-hub" aria-label="Our resources">
    <div class="os-wrap">
      <div class="rh-grid">
        <article class="rh-card rh-card--lead" id="rs-blog" aria-labelledby="rh-blog-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span><span class="rh-name" id="rh-blog-name">News &amp; Blogs</span></p>
            <h2 class="rh-head">Construction News That Means Something to Your Project</h2>
          </div>
          <div class="rh-body">
            <p>Construction news is only useful when you understand what it means for you. We unpack relevant stories, from government policies and market trends to global developments, and explain how they could affect your costs, investment decisions and project plans.</p>
            <p>We don’t just keep you informed. We help you see the implications, spot opportunities and make better-informed decisions about your next move.</p>
            <?php crest_resource_more( 'blog', 'News & Blogs' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-guides" aria-labelledby="rh-guides-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span><span class="rh-name" id="rh-guides-name">Guides &amp; E-books</span></p>
            <h2 class="rh-head">Clear Answers to Your Biggest Construction Questions</h2>
          </div>
          <div class="rh-body">
            <p>With so much conflicting advice, market noise and uncertainty, knowing what to do next can be difficult. We turn the questions, worries and concerns that matter most to you into practical, actionable guides, drawing on our experience with projects worth over KES 10.34 billion to help you make better-informed decisions at every stage of your project.</p>
            <?php crest_resource_more( 'guides', 'Guides & E-books' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-knowledge" aria-labelledby="rh-knowledge-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span><span class="rh-name" id="rh-knowledge-name">Knowledge Base</span></p>
            <h2 class="rh-head">Answers for Every Stage of Your Construction Journey</h2>
          </div>
          <div class="rh-body">
            <p>Whether you’re exploring an idea, comparing professionals and quotations, or ready to start building, our Knowledge Base brings together the answers you need at each stage. Find practical insights to understand your options, evaluate your choices and move forward with greater clarity and confidence.</p>
            <?php crest_resource_more( 'knowledge', 'Knowledge Base' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-calculators" aria-labelledby="rh-calculators-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span><span class="rh-name" id="rh-calculators-name">Tools &amp; Calculators</span></p>
            <h2 class="rh-head">Understand Your Project’s Financial Reality, On Your Own Terms</h2>
          </div>
          <div class="rh-body">
            <p>Get a clearer picture of your construction costs, budget and financial options from the comfort of your home or device. Our practical tools and calculators help you explore the numbers, research your options and make sense of your project’s financial realities across different <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors</a> and <a href="https://crestcostconsultants.com/services/" style="color:#000 !important;text-decoration:underline !important;">services</a>, before you need to speak to an expert.</p>
            <?php crest_resource_more( 'calculators', 'Tools & Calculators' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-faqs" aria-labelledby="rh-faqs-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span><span class="rh-name" id="rh-faqs-name">Frequently Asked Questions</span></p>
            <h2 class="rh-head">Clear Answers, Whatever Your Level of Knowledge</h2>
          </div>
          <div class="rh-body">
            <p>From your first questions about quantity surveying to more technical questions about costs, contracts and project delivery, our FAQs provide quick, practical answers across our services and sectors. Whether you’re just starting out, have some industry experience or are a seasoned professional, we help you find the clarity you need to make better-informed decisions.</p>
            <?php crest_resource_more( 'faqs', 'Frequently Asked Questions' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-careers" aria-labelledby="rh-careers-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span><span class="rh-name" id="rh-careers-name">Careers</span></p>
            <h2 class="rh-head">Build Your Career. Help Bring Clarity to Construction.</h2>
          </div>
          <div class="rh-body">
            <p>Explore career opportunities across quantity surveying, project management and related disciplines, alongside practical guidance to help you grow and succeed in the industry. We share openings at Crest Cost Consultants as we build our capacity to serve Kenya diligently and, ultimately, clients around the world, bringing greater cost clarity and understanding to local, <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">diaspora and international projects</a>.</p>
            <?php crest_resource_more( 'careers', 'Careers' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-index" aria-labelledby="rh-index-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span><span class="rh-name" id="rh-index-name">Kenya Construction Index</span></p>
            <h2 class="rh-head">The Numbers Behind Kenya’s Construction Industry, Explained</h2>
          </div>
          <div class="rh-body">
            <p>Track major construction and project management developments across Kenya’s sectors, from national government initiatives to county projects. We research the figures, analyse budgets, spending, progress and trends, then turn the data into practical insights that help you understand what is happening, why it matters and how it could inform your own project and investment decisions.</p>
            <?php crest_resource_more( 'index', 'Kenya Construction Index' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-circle" aria-labelledby="rh-circle-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="5.5" r="2.3"/><circle cx="5" cy="16.5" r="2.3"/><circle cx="19" cy="16.5" r="2.3"/><path d="M9.8 6.6A8 8 0 0 0 4.6 13.3M14.2 6.6a8 8 0 0 1 5.2 6.7M7.6 18.6a8 8 0 0 0 8.8 0"/></svg></span><span class="rh-name" id="rh-circle-name">Built Environment Stewardship Circle</span></p>
            <h2 class="rh-head">For Professionals Building Beyond the Bottom Line</h2>
          </div>
          <div class="rh-body">
            <p>A curated community bringing together experienced industry leaders, mid-career professionals and emerging talent to share knowledge, exchange insights and nurture the next generation through mentorship. Together, we explore corporate social responsibility, green energy, sustainable construction and how the built environment can address wider societal challenges. Our shared vision is to move construction beyond profits towards lasting value for people, communities and future generations.</p>
            <?php crest_resource_more( 'circle', 'Built Environment Stewardship Circle' ); ?>
          </div>
        </article>
        <article class="rh-card" id="rs-cpd" aria-labelledby="rh-cpd-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span><span class="rh-name" id="rh-cpd-name">Continuous Professional Development (CPD)</span></p>
            <h2 class="rh-head">Equip Your Team for the Future of Construction</h2>
          </div>
          <div class="rh-body">
            <p>We help companies develop quantity surveyors, contractors and project managers who can integrate AI and technology into their work without compromising measurement accuracy, professional principles or accountability. Drawing on our experience across cost management, construction and project delivery, we help teams recognise the gaps that arise when services operate in isolation, and how better coordination can protect clients, careers and the environment while improving project outcomes.</p>
            <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)' ); ?>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the resources, before "Planning a Project or Need Clarity on Costs?". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       PLANNING A PROJECT OR NEED CLARITY ON COSTS? SPEAK TO OUR TEAM
       The home page's closing section (it shares its styles, #crest-ask): on Paper, the title and its line centred, then the words on the
       left and, on the right, the booking form from the hero in a white card (the offer, its four points and the company logos above it).
       The last paragraph in the heading font, in Teal Dark, with its link to the Contact Us page.
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Planning a Project or Need Clarity on Costs? <span>Speak to Our Team</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Good project decisions begin with reliable information. Whether you are planning a new development, building a home or managing a construction project, understanding the costs, commitments and potential risks early can make a significant difference to the outcome.</p>
          <p>At Crest Cost, we help you assess the numbers, identify potential gaps and maintain control over project costs and delivery. Our quantity surveyors and project managers provide the professional support needed to make informed decisions at every stage.</p>
          <p class="ak-key">Let's discuss your project and how we can help you manage its costs and delivery with greater confidence. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> to get started.</p>
        </div>
        <!-- the same card as the hero's: the offer, its four points and the company logos, then the form -->
        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ca-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form( 'ask' ); ?>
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
