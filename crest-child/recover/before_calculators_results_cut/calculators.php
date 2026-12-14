<?php
/**
 * Calculators page (/calculators/).
 * Used automatically for the page whose URL slug is "calculators" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the title, its line in
 * bold, the two paragraphs, the company logos (#calc-logos) and two buttons, the first opening the booking pop-up), then "Quantity Surveying
 * and Project Management Tools & Calculators in Kenya" (#calc-tools: the three stages, each on a Deep panel beside its calculators), "Get an
 * Initial View..." (#calc-advice, with the accreditations (#calc-accred) on its booking panel), "What Our Clients Say" (#crest-say), "About
 * Crest Cost Consultants" (#kb-about, the Knowledge Base page's design), "Free, No-Obligation Project Feasibility Review" (#calc-review,
 * with the key figures (#calc-figures) above its booking panel), "Resources" (#crest-resources: the home page's "Blogs & Resources" cards,
 * without the Calculators one), "Partnerships, Recognitions & Collaborations" (#crest-proof), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * after the calculators, after "What Our Clients Say" and after "Resources", each card followed by a Paper section.
 *
 * THE CALCULATORS: listed below, stage by stage. Each is array( its page's URL slug, its name, its question, its words ); its "Explore"
 * link goes to home_url( '/{slug}/' ). Those pages show "not found" until each one is made in WordPress. A stage with 'html' => true has
 * a link in its line (the During-Construction one, to the Resources page), so that line is printed as written.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_calcs = array(
	'pre' => array(
		'name'  => '1. Pre-Construction Calculators',
		'line'  => 'Before committing your money, understand the likely costs, financial viability, professional requirements and decisions that could shape your project\'s success.',
		'items' => array(
			array( 'project-feasibility-calculator-in-kenya', 'Project Feasibility Calculator', 'Does your project make financial sense?',
				'Explore the relationship between your estimated construction costs, available budget, expected income and potential returns. Get an initial view of whether your plans appear financially viable and what you may need to investigate before committing. It helps you ask better questions early, when changes are generally easier to make.' ),
			array( 'construction-cost-estimator-in-kenya', 'Construction Cost Estimator', 'What could your project cost to build?',
				'Get an initial cost indication based on your project type, approximate size and selected specifications. Use it to test your budget against your ambitions before detailed designs and contractor quotations are available. Actual costs depend on factors such as location, site conditions, design and material choices, so treat the result as a starting point, not a final estimate.' ),
			array( 'professional-team-fees-calculator-in-kenya', 'Project Team Fees Calculator', 'Who do you need, when should they come in, and what might they cost?',
				'Explore the professional roles your project may require, from architects and engineers to quantity surveyors and project managers. Understand how consultancy fees contribute to your overall budget and why appointing the right professionals at the appropriate stage can help prevent coordination gaps, expensive redesigns and avoidable delays.' ),
			array( 'construction-timeline-calculator-in-kenya', 'Construction Timeline Estimator', 'How long might it take to complete your project?',
				'Develop an initial view of your likely construction timeline based on your project type, scale and complexity. Use it to begin planning financing, procurement and key decisions around your intended completion date. Actual programmes depend on design readiness, approvals, contractor capacity, material availability, site conditions and other project-specific factors.' ),
			array( 'construction-buffer-calculator-in-kenya', 'Contingency and Budget Buffer Calculator', 'How much should you set aside for the unexpected?',
				'Explore how a contingency allowance could affect your total project budget. This helps you prepare for unforeseen conditions, price changes and other uncertainties rather than relying on the most optimistic estimate. The appropriate allowance depends on the project\'s maturity, complexity and risk profile; a tailored risk assessment provides a stronger basis for setting it.' ),
		),
	),
	'during' => array(
		'name'  => '2. During-Construction Calculators',
		'line'  => 'Once work begins, the focus shifts from what you planned to what is actually happening. These <a href="https://crestcostconsultants.com/resources/" style="color:#fff !important;text-decoration:underline !important;">tools &amp; resources</a> help you understand expenditure, changes, progress, claims and the financial implications of decisions on site.',
		'html'  => true,   // the line holds a link, so it is printed as written
		'items' => array(
			array( 'project-variation-cost-calculator-in-kenya', 'Variation Cost Impact Calculator', 'What will a change add to your project cost?',
				'Estimate how proposed additions, omissions or specification changes could affect your budget. See the impact of a proposed change against your original project allowance before making a decision. This helps you assess the financial implications before approving additional work. The result does not establish whether a variation is contractually justified or correctly priced.' ),
			array( 'project-cost-to-complete-calculator-in-kenya', 'Cost-to-Complete Calculator', 'How much more money will you need to finish?',
				'Compare your approved budget and expenditure to date with your remaining estimated costs and outstanding commitments. Get an indicative view of the additional funding your project may require to reach completion. This can help you identify potential shortfalls early, before they disrupt procurement, payments or progress on site.' ),
			array( 'construction-progress-calculator-in-kenya', 'Construction Progress and Payment Calculator', 'Does the value of work completed align with what you are paying?',
				'Compare the reported value of completed work against the amount claimed or proposed for payment. Use the results to identify differences that may need further investigation before releasing funds. Actual payment decisions should be based on verified measurements, contract terms, appropriate certification and supporting records.' ),
			array( 'construction-delay-cost-calculator-in-kenya', 'Construction Delay Cost Calculator', 'What could a delay mean for your budget?',
				'Explore the potential financial effect of a delayed completion date using estimated daily or monthly project-related costs. Depending on the project, these may include extended preliminaries, financing costs or lost rental income. The result helps you understand why delays matter financially, although actual costs and contractual entitlement require project-specific assessment.' ),
			array( 'dispute-and-construction-claim-calculator-in-kenya', 'Dispute and Construction Claim Calculator', 'Understand the financial stakes before a disagreement escalates.',
				'Estimate the value of disputed variations, payment claims, alleged overpayments or other contested construction costs. Compare the amounts claimed against the figures you believe are justified to understand the financial gap at stake. This provides a starting point for deciding whether further review, negotiation or professional dispute support may be necessary. The calculator does not determine contractual entitlement or establish liability.' ),
		),
	),
	'post' => array(
		'name'  => '3. Post-Construction Calculators',
		'line'  => 'Completion is not the end of the financial story. These tools help you review what the project ultimately costs, investigate unexplained differences and understand the financial performance of the asset you have created.',
		'items' => array(
			array( 'project-final-cost-variance-calculator-in-kenya', 'Final Cost Variance Calculator', 'How did your final cost compare with your original budget?',
				'Enter your initial budget and final project cost to understand the size and percentage of the difference. This gives you a simple way to review how closely the project followed its financial plan. A deeper review of variations, claims, omissions and other cost movements can help explain why the difference occurred and what to improve next time.' ),
			array( 'project-forensic-cost-audit-calculator-in-kenya', 'Forensic Cost Audit Calculator', 'Find out where your project\'s numbers may not add up.',
				'Compare your original budget, Bills of Quantities, payment certificates, approved variations and recorded expenditure to identify potential discrepancies. The calculator helps you organise the figures and spot differences worth investigating, whether your project is ongoing or complete. A professional forensic audit examines the supporting records, measurements and contractual terms to investigate discrepancies; the calculator itself does not establish their cause or determine liability.' ),
			array( 'project-investment-return-calculator-in-kenya', 'Investment Return and Payback Calculator', 'When could your investment start paying you back?',
				'Explore how your initial investment compares with expected income and ongoing costs to estimate potential returns and a simple payback period. This can help property investors assess financial expectations after completion. Actual performance depends on occupancy, rental income, operating expenses, financing, taxes, market conditions and other factors that a preliminary calculation cannot fully capture.' ),
		),
	),
);

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Calculators page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Survey and Project Management Tools & Calculators';
$crest_seo_desc  = 'Free construction cost calculators in Kenya. Pick the tool for your stage, get a budget range before you spend a shilling, then book a free review.';
$crest_seo_keys  = 'project management tools and calculators in Kenya, Quantity surveying tools and calculators in Kenya, Quantity surveying calculators in Kenya, Free construction calculators in Kenya, Construction project feasibility calculators in Kenya';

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
      "@type": "CollectionPage",
      "@id": "https://crestcostconsultants.com/calculators/#webpage",
      "url": "https://crestcostconsultants.com/calculators/",
      "name": "Calculators",
      "description": "A collection of 13 construction and project calculators from Crest Cost Consultants, covering project feasibility, construction cost, professional team fees, programme and timeline, construction buffers, variations, cost to complete, progress, delay costs, claims and disputes, final cost variance, forensic cost audits, and project investment returns.",
      "inLanguage": "en-KE",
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
        "@id": "https://crestcostconsultants.com/calculators/#calculator-list"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/calculators/#breadcrumb"
      }
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/calculators/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/calculators/#webpage",
            "name": "Calculators"
          }
        }
      ]
    },
    {
      "@type": "ItemList",
      "@id": "https://crestcostconsultants.com/calculators/#calculator-list",
      "name": "Crest Cost Consultants Construction and Project Calculators",
      "description": "A collection of 13 construction and project calculators from Crest Cost Consultants, covering project feasibility, construction cost, professional team fees, programme and timeline, construction buffers, variations, cost to complete, progress, delay costs, claims and disputes, final cost variance, forensic cost audits, and project investment returns.",
      "itemListOrder": "https://schema.org/ItemListOrderAscending",
      "numberOfItems": 13,
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "item": {
            "@id": "https://crestcostconsultants.com/project-feasibility-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 2,
          "item": {
            "@id": "https://crestcostconsultants.com/construction-cost-estimator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@id": "https://crestcostconsultants.com/professional-team-fees-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 4,
          "item": {
            "@id": "https://crestcostconsultants.com/construction-timeline-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 5,
          "item": {
            "@id": "https://crestcostconsultants.com/construction-buffer-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 6,
          "item": {
            "@id": "https://crestcostconsultants.com/project-variation-cost-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 7,
          "item": {
            "@id": "https://crestcostconsultants.com/project-cost-to-complete-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 8,
          "item": {
            "@id": "https://crestcostconsultants.com/construction-progress-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 9,
          "item": {
            "@id": "https://crestcostconsultants.com/construction-delay-cost-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 10,
          "item": {
            "@id": "https://crestcostconsultants.com/dispute-and-construction-claim-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 11,
          "item": {
            "@id": "https://crestcostconsultants.com/project-final-cost-variance-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 12,
          "item": {
            "@id": "https://crestcostconsultants.com/project-forensic-cost-audit-calculator-in-kenya/#webpage"
          }
        },
        {
          "@type": "ListItem",
          "position": 13,
          "item": {
            "@id": "https://crestcostconsultants.com/project-investment-return-calculator-in-kenya/#webpage"
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-feasibility-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-feasibility-calculator-in-kenya/",
      "name": "Project Feasibility Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/construction-cost-estimator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/construction-cost-estimator-in-kenya/",
      "name": "Construction Cost Estimator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/professional-team-fees-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/professional-team-fees-calculator-in-kenya/",
      "name": "Professional Team Fees Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/construction-timeline-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/construction-timeline-calculator-in-kenya/",
      "name": "Construction Timeline Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/construction-buffer-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/construction-buffer-calculator-in-kenya/",
      "name": "Construction Buffer Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-variation-cost-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-variation-cost-calculator-in-kenya/",
      "name": "Project Variation Cost Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-cost-to-complete-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-cost-to-complete-calculator-in-kenya/",
      "name": "Project Cost to Complete Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/construction-progress-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/construction-progress-calculator-in-kenya/",
      "name": "Construction Progress Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/construction-delay-cost-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/construction-delay-cost-calculator-in-kenya/",
      "name": "Construction Delay Cost Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/dispute-and-construction-claim-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/dispute-and-construction-claim-calculator-in-kenya/",
      "name": "Dispute and Construction Claim Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-final-cost-variance-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-final-cost-variance-calculator-in-kenya/",
      "name": "Project Final Cost Variance Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-forensic-cost-audit-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-forensic-cost-audit-calculator-in-kenya/",
      "name": "Project Forensic Cost Audit Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      }
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/project-investment-return-calculator-in-kenya/#webpage",
      "url": "https://crestcostconsultants.com/project-investment-return-calculator-in-kenya/",
      "name": "Project Investment Return Calculator in Kenya",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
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
<main id="content" class="crest-page crest-calculators">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the long title large and
       centred ("Tools & Calculators in Kenya" in Teal Dark), its line in bold Teal Dark under it, the two paragraphs, the company logos
       (#calc-logos, as on the Guides & eBooks page), then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Explore Our Free Quantity Surveying and Project Management <span>Tools &amp; Calculators in Kenya</span></h1>
      <p class="ph-lead">Understand Your Financial Options Before You Commit.</p>
      <div class="ph-text">
        <p>Our free tools and calculators help you explore your financial options, estimate what your project could cost and understand what your money might deliver. Drawn from <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">our experience across projects worth over KES 10.34 billion</a>, they give you a practical starting point as you work towards your financial goals and consider the right professionals for your project.</p>
        <p>These tools provide indicative insights, not a tailored assessment. Every <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sector and project</a> has unique requirements, and our experienced team can help you interpret the numbers in light of your design, location, specifications, site conditions and objectives.</p>
      </div>
      <div class="pf-strip" id="calc-logos">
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
       QUANTITY SURVEYING AND PROJECT MANAGEMENT TOOLS & CALCULATORS IN KENYA
       On White, laid out like the Services section on the home page: the title and its line; then each stage, its name and line on a
       Deep panel (it stays in view beside its calculators on desktop; the During-Construction line links to the Resources page), its
       calculators as soft Paper cards, two to a row (a stage with an odd number opens with one wide card): the name, the question in Teal
       Dark, the words, then "Explore" (the resource cards' link) at the foot. Tablets: the stage panel above its calculators; phones: one
       card under another.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="calc-tools" aria-labelledby="calc-tools-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="calc-tools-title">Quantity Surveying and Project Management <span>Tools &amp; Calculators in Kenya</span></h2>
        <p class="os-sub">Choose a calculator based on where you are in your project journey. From testing feasibility before you invest to monitoring expenditure, investigating discrepancies and assessing returns, explore the numbers that matter at each stage.</p>
      </div>
      <?php foreach ( $crest_calcs as $crest_key => $crest_stage ) : ?>
        <div class="calc-phase" id="calc-<?php echo esc_attr( $crest_key ); ?>">
          <div class="calc-phase__head">
            <h3 class="calc-phase__name"><?php echo preg_replace( '/^(\d+\.\s+\S+-\S+)/u', '<span class="calc-nb">$1</span>', esc_html( $crest_stage['name'] ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above; the number and the hyphenated word kept whole ?></h3>
            <p class="calc-phase__line"><?php echo ! empty( $crest_stage['html'] ) ? $crest_stage['line'] : esc_html( $crest_stage['line'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- a line marked 'html' is fixed markup written in this file ?></p>
          </div>
          <div class="calc-cards">
            <?php foreach ( $crest_stage['items'] as $crest_calc ) : ?>
              <article class="calc-card">
                <h4 class="calc-card__name"><?php echo esc_html( $crest_calc[1] ); ?></h4>
                <p class="calc-card__q"><?php echo esc_html( $crest_calc[2] ); ?></p>
                <p class="calc-card__text"><?php echo esc_html( $crest_calc[3] ); ?></p>
                <p class="rs-foot"><a class="rs-more" href="<?php echo esc_url( home_url( '/' . $crest_calc[0] . '/' ) ); ?>">Explore<span class="rs-sr"> <?php echo esc_html( $crest_calc[1] ); ?></span><span class="rs-more__go" aria-hidden="true"><?php echo crest_icon( 'arrow', 'rs-more__arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup ?></span></a></p>
              </article>
            <?php endforeach; ?>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the calculators, before "Get an Initial View...". On Paper, as the calculators are on White. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       GET AN INITIAL VIEW. THEN GET ADVICE TAILORED TO YOUR PROJECT.
       On Paper: the title on two lines, the two paragraphs in a readable column, then the Our Story page's Deep panel with its line, the
       accreditations (#calc-accred, three tiles to a row on the panel) and the Lime button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="calc-advice" aria-labelledby="calc-advice-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="calc-advice-title">Get an Initial View. <span>Then Get Advice Tailored to Your Project.</span></h2>
      <div class="os-copy">
        <p>Our calculators draw on experience spanning projects worth over KES 10.34 billion to help you explore financial options and understand the numbers. They provide indicative insights, not a substitute for a project-specific assessment.</p>
        <p>Every project has its own design, site conditions, specifications, contractual obligations and financial objectives. Our experienced team can help you interpret the results, test your assumptions and develop a more tailored cost and delivery strategy.</p>
      </div>
      <div class="oc-book">
        <p class="calc-tag">Need a clearer picture of your project's financial reality? Book your free, <span class="calc-nb">no-obligation</span> Project Feasibility Review, valued at KES 60,000.</p>
        <div class="pf-strip" id="calc-accred">
          <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
          <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
        </div>
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the Our Story page (#crest-say), on White: the title on one line, one quote at a time on a
       Deep panel, who said it under the second; then the closing line on its own (no note on case studies and no buttons here).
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
      <div class="os-ask">
        <p>You don’t have time to chase the budget and the programme, and you shouldn’t need to. Tell us what you’re building, and we’ll tell you where we’d start.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "What Our Clients Say", before "About Crest Cost Consultants". On Deep, as the quotes are on White. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS
       The Knowledge Base page's design (#kb-about), on Paper here: the title on one line, "Built for Cost Clarity..." as a bold line
       under it, the three paragraphs in a readable column; "Technology That Multiplies Expertise" and "Construction with a Greater
       Responsibility" side by side on white panels (one under the other on tablets and phones); then the purpose under a short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
        <p class="oc-lead">Built for Cost Clarity, Accuracy and Accountability</p>
      </div>
      <div class="os-copy kb-copy">
        <p><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was established to address the everyday challenges facing construction clients and industry professionals: inaccurate estimates, unexplained expenditure, avoidable disputes and a lack of transparency. We believe every shilling should have a clear explanation, every cost should be scrutinised and every client deserves the confidence to understand what is happening to their project.</p>
        <p>Our approach is informed by continuous market research and listening to what property owners, developers, contractors, investors and institutions need from quantity surveying and project management. With experience spanning projects worth over KES 10.34 billion, we understand how early decisions shape financial outcomes. Our Cost Certainty Guarantee targets 7–10% savings when we are involved from the start and agreed conditions are met. From our experience, late involvement can mean that opportunities to avoid substantial expenditure have already been lost, sometimes representing 20–25% of potential savings.</p>
        <p>Accuracy, transparency and accountability are the standards we bring to every engagement. We also offer a conditional dispute-prevention commitment, subject to clients and relevant project participants following agreed recommendations and controls.</p>
      </div>
      <div class="kb-pair">
        <article class="kb-panel">
          <span class="kb-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/></svg></span>
          <h3 class="kb-panel__head">Technology That Multiplies Expertise</h3>
          <p>We embrace AI and technology as tools to amplify professional expertise, not replace it. Technology must strengthen the fundamentals of quantity surveying and project management, including accurate measurement, verification, professional judgement, quality and safety.</p>
        </article>
        <article class="kb-panel">
          <span class="kb-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/></svg></span>
          <h3 class="kb-panel__head">Construction with a Greater Responsibility</h3>
          <p>We are building a future-focused practice that raises awareness of construction’s wider impact, from raw-material extraction and embodied carbon to waste, energy use and environmental degradation. Through responsible cost planning, greener alternatives, partnerships, corporate social responsibility and industry mentorship, we aim to help clients and professionals make decisions that protect their investments while creating lasting value for communities and the planet.</p>
        </article>
      </div>
      <p class="oc-close">Our purpose is to make construction more understandable, financially accountable and responsible, for the people building today and the generations who will inherit tomorrow’s built environment.</p>
    </div>
  </section>

  <!-- ==================================================================
       FREE, NO-OBLIGATION PROJECT FEASIBILITY REVIEW (WORTH KES 60,000)
       On White: the title on two lines, "Know What Your Project Will Cost Before You Commit." as a bold line under it, the two paragraphs
       in a readable column, the key figures (#calc-figures, the Case Studies page's Deep panel), then the Our Story page's Deep panel with
       the Lime button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="calc-review" aria-labelledby="calc-review-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="calc-review-title">Free, <b class="calc-nb">No-Obligation</b> Project Feasibility Review <span>(Worth KES 60,000)</span></h2>
        <p class="oc-lead">Know What Your Project Will Cost Before You Commit.</p>
      </div>
      <div class="os-copy">
        <p>Before investing your money, take 1.5–2 hours to understand your project's financial realities. At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we assess what you intend to build, your budget, funding, objectives and expected returns. We discuss likely construction costs, the professional team you need and when to appoint them, potential risks and opportunities for savings. Our goal is to help you identify costly oversights early and make informed decisions before major commitments become difficult to reverse.</p>
        <p>The review is free for projects in Nairobi, with no obligation to hire us. Start with clarity, protect your investment and plan your next steps confidently.</p>
      </div>
      <div class="pf-strip" id="calc-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after the free review, without the Calculators card (this is the calculators page). On Paper here (its own look),
       the cards on White, as the review above is on White.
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
