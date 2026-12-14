<?php
/**
 * Knowledge Base page (/knowledge-base/).
 * Used automatically for the page whose URL slug is "knowledge-base" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name, its
 * line, the two paragraphs (with links to the home page and the Resources page), the company logos (#kb-logos) and two buttons, the first
 * opening the booking pop-up), then this page's own sections, and the booking pop-up: the twelve topics and their questions (#kb-topics,
 * an index beside them), "What Our Clients Say" (#crest-say), "About Crest Cost Consultants" (#kb-about, with links to Case Studies,
 * Sectors and Services, and an "About Us" button under the mission), "Resources" (#crest-resources: the home page's "Blogs & Resources"
 * cards, without the Knowledge Base one) and "Partnerships, Recognitions & Collaborations" (#crest-proof). Three "Results at a Glance"
 * groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit after the topics, after
 * "About..." and after "Resources", each card followed by a Paper section.
 *
 * THE TOPICS AND QUESTIONS are listed in $crest_kb below. To link a question to its article once it is published, write it as
 * array( 'The question', 'https://crestcostconsultants.com/the-article/' ); a question without a link shows as plain text.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_kb = array(
	'feasibility' => array(
		'name'  => 'Project Feasibility & Cost Planning',
		'icon'  => 'clip',
		'items' => array(
			'How Do You Know If Your Construction Project Is Financially Viable?',
			'How Much Money Do You Really Need to Build in Kenya?',
			'What Should You Consider Before Buying Land for a Construction Project?',
			'How to Develop a Realistic Construction Budget',
			'What Is the Difference Between a Preliminary Estimate and a Detailed Cost Plan?',
			'How Much Contingency Should You Include in Your Construction Budget?',
			'What Happens During a Project Feasibility Review?',
			'How Do You Estimate the Long-Term Financial Returns of a Property?',
			'When Should You Appoint a Quantity Surveyor?',
			'Seven Costly Mistakes to Avoid Before Construction Begins',
		),
	),
	'boq' => array(
		'name'  => 'Bills of Quantities & Construction Cost Estimates',
		'icon'  => 'doc',
		'items' => array(
			'What Is a Bill of Quantities, and Why Do You Need One?',
			'How Does a Quantity Surveyor Calculate Construction Costs?',
			'How Accurate Are Online Construction Cost Estimates?',
			'What Information Does a Quantity Surveyor Need to Prepare a BoQ?',
			'Why Do Two Quantity Surveyors Sometimes Produce Different Estimates?',
			'How Do You Identify Missing Items in a Bill of Quantities?',
			'What Causes Construction Estimates to Differ From Final Costs?',
			'How Often Should You Update Your Construction Cost Plan?',
			'How Do Material Specifications Affect Your Construction Budget?',
			'Can You Review an Existing BoQ Before Appointing a Contractor?',
		),
	),
	'value' => array(
		'name'  => 'Value Engineering & Cost Optimisation',
		'icon'  => 'sliders',
		'items' => array(
			'How Can You Reduce Construction Costs Without Compromising Quality?',
			'What Is Value Engineering in Construction?',
			'When Should You Consider Alternative Building Materials?',
			'Which Design Decisions Have the Biggest Impact on Construction Costs?',
			'How Do You Identify Unnecessary Scope in a Building Project?',
			'Is the Cheapest Building Material Always the Most Economical?',
			'How Can You Compare Alternative Designs Financially?',
			'How Can Sustainable Building Choices Reduce Long-Term Costs?',
		),
	),
	'procurement' => array(
		'name'  => 'Procurement & Contractor Selection',
		'icon'  => 'hat',
		'items' => array(
			'How Do You Choose the Right Construction Contractor in Kenya?',
			'How Should You Compare Contractor Quotations?',
			'Why Is the Lowest Construction Tender Not Always the Best Choice?',
			'What Should You Check Before Signing a Construction Contract?',
			'What Is Competitive Tendering, and How Does It Protect Your Budget?',
			'How Do You Identify Unrealistically Low or Inflated Contractor Rates?',
			'What Should Be Included in a Contractor\'s Quotation?',
			'When Should You Appoint Subcontractors?',
			'How Can a Quantity Surveyor Help You Negotiate Contractor Rates?',
		),
	),
	'pm' => array(
		'name'  => 'Project Management & Construction Delivery',
		'icon'  => 'calendar',
		'items' => array(
			'What Does a Construction Project Manager Actually Do?',
			'What Is the Difference Between a Quantity Surveyor and a Project Manager?',
			'When Should You Hire a Construction Project Manager?',
			'How Do You Develop a Realistic Construction Programme?',
			'How Long Does It Take to Build a House or Commercial Building in Kenya?',
			'What Causes Construction Projects to Fall Behind Schedule?',
			'How Do You Coordinate Architects, Engineers, Contractors and Quantity Surveyors?',
			'How Can You Manage a Construction Project While Living Abroad?',
			'What Reports Should You Receive From Your Project Management Team?',
			'How Do You Keep a Construction Project on Schedule?',
		),
	),
	'cost' => array(
		'name'  => 'Cost Control & Budget Monitoring',
		'icon'  => 'chart',
		'items' => array(
			'How Do You Keep Construction Spending Within Budget?',
			'What Is Cost-to-Complete Forecasting?',
			'How Can You Track Every Shilling Spent on Your Project?',
			'Why Do Construction Budgets Increase During Building?',
			'How Do You Monitor Committed Costs Before Payments Are Made?',
			'How Can You Identify Cost Overruns Early?',
			'What Is the Difference Between Project Budget, Actual Cost and Forecast Final Cost?',
			'How Do You Calculate the Financial Impact of Construction Delays?',
			'How Can Remote Project Owners Verify Progress and Expenditure?',
		),
	),
	'claims' => array(
		'name'  => 'Variations, Claims & Construction Disputes',
		'icon'  => 'scale',
		'items' => array(
			'What Is a Construction Variation, and Who Should Approve It?',
			'How Do Uncontrolled Variations Increase Project Costs?',
			'What Should You Do When a Contractor Requests Additional Payment?',
			'How Do You Assess a Contractor\'s Payment Claim?',
			'What Is the Difference Between a Variation and a Contractor\'s Claim?',
			'How Are Construction Delays and Extension-of-Time Claims Assessed?',
			'What Records Should You Keep to Protect Yourself During a Construction Dispute?',
			'How Can Quantity Surveyors Help Resolve Construction Disagreements?',
			'When Should You Consider Independent Commercial or Dispute Support?',
		),
	),
	'audit' => array(
		'name'  => 'Forensic Cost Audits & Final Accounts',
		'icon'  => 'search',
		'items' => array(
			'What Is a Forensic Construction Cost Audit?',
			'When Should You Commission a Construction Cost Audit?',
			'How Do You Investigate Unexplained Construction Expenditure?',
			'How Can You Check Whether Payments Match Work Completed?',
			'What Documents Are Needed for a Construction Cost Audit?',
			'How Do You Reconcile the Original BoQ With the Final Project Cost?',
			'What Is a Construction Final Account?',
			'How Can You Identify Errors, Omissions or Questionable Charges in Project Records?',
		),
	),
	'team' => array(
		'name'  => 'Professional Teams, Regulations & Safety',
		'icon'  => 'shield',
		'items' => array(
			'Which Professionals Do You Need for a Construction Project in Kenya?',
			'When Should You Appoint an Architect, Engineer, Quantity Surveyor and Project Manager?',
			'How Do You Check Whether a Quantity Surveyor Is Qualified to Practise?',
			'What Approvals Should You Consider Before Starting Construction in Kenya?',
			'How Do You Keep Construction Cost Savings From Compromising Structural Safety?',
			'Who Is Responsible for Ensuring Construction Follows the Approved Design?',
			'Why Is Coordination Between Consultants Important for Project Success?',
		),
	),
	'invest' => array(
		'name'  => 'Construction Investment & Financial Returns',
		'icon'  => 'trend',
		'items' => array(
			'How Do You Calculate the Return on a Construction Investment?',
			'How Long Could It Take for a Rental Property to Pay Back Its Construction Cost?',
			'Which Costs Should Property Investors Consider Beyond Construction?',
			'How Do Construction Delays Affect Investment Returns?',
			'How Can Cost Planning Improve the Financial Viability of an Apartment Development?',
			'How Do You Assess Whether a Commercial Building Is Worth Developing?',
			'How Should You Budget for Maintenance and Operating Costs After Completion?',
		),
	),
	'green' => array(
		'name'  => 'Sustainable Construction & Environmental Impact',
		'icon'  => 'leaf',
		'items' => array(
			'How Can You Reduce the Carbon Footprint of a Construction Project?',
			'What Is Embodied Carbon in Building Materials?',
			'How Can Material Selection Influence Construction Cost and Environmental Impact?',
			'Is Sustainable Construction More Expensive?',
			'How Can Value Engineering Support Greener Construction?',
			'How Do You Balance Upfront Construction Costs With Long-Term Energy Efficiency?',
			'How Can Construction Teams Reduce Material Waste?',
			'What Should Developers Consider When Planning Environmentally Responsible Buildings?',
		),
	),
	'tech' => array(
		'name'  => 'Technology, AI & the Future of Construction',
		'icon'  => 'chip',
		'items' => array(
			'How Is Artificial Intelligence Changing Quantity Surveying?',
			'Can AI Prepare a Reliable Bill of Quantities?',
			'How Can Construction Technology Improve Cost Accuracy?',
			'How Do You Use AI in Quantity Surveying Without Losing Professional Judgement?',
			'How Can Digital Tools Improve Construction Cost Reporting?',
			'How Can Remote Monitoring Improve Project Visibility for Diaspora Investors?',
			'What Should Construction Firms Consider Before Adopting New Technology?',
			'How Can Quantity Surveyors Use Data to Make Better Project Decisions?',
		),
	),
);

/* Line icons for the topics (24 x 24). */
$crest_kb_icons = array(
	'clip' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M8.5 12.5l2.2 2.2 4.8-4.8"/>',
	'doc' => '<path d="M6 3h9l4 4v14H6z"/><path d="M15 3v4h4M9 11h7M9 14.5h7M9 18h4"/>',
	'sliders' => '<path d="M4 7h10M18 7h2M4 17h4M12 17h8"/><circle cx="16" cy="7" r="2"/><circle cx="10" cy="17" r="2"/>',
	'hat' => '<path d="M3 18.5h18M5 18.5v-3a7 7 0 0 1 14 0v3M10 8.8V5.5h4v3.3"/>',
	'calendar' => '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4M8 14h3"/>',
	'chart' => '<path d="M4 20V4M4 20h16"/><path d="M7.5 15l3.5-4 3 2.5 5-6"/>',
	'scale' => '<path d="M12 4v16M7 20h10M5 7h14"/><path d="M5 7l-2.5 6a2.5 2.5 0 0 0 5 0zM19 7l-2.5 6a2.5 2.5 0 0 0 5 0z"/>',
	'search' => '<circle cx="10.5" cy="10.5" r="6"/><path d="M15 15l5.5 5.5"/>',
	'shield' => '<path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><path d="M9 12l2 2 4-4"/>',
	'trend' => '<path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/>',
	'leaf' => '<path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/>',
	'chip' => '<rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/>',
);

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Knowledge Base page (from the meta and schema page supplied on 9 December 2026; the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Survey Knowledge Hub in Kenya | Crest Cost';
$crest_seo_desc  = 'Get answers & finer details to your construction questions. Discover insights on quantity surveying & construction project management in Kenya.';
$crest_seo_keys  = 'Quantity Survey Knowledge Hub, Quantity surveying information and resources, Construction project management in Kenya, Construction cost management, Construction knowledge hub in Kenya, Construction industry insights in Kenya';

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
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/knowledge-base/#breadcrumb",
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
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@id": "https://crestcostconsultants.com/knowledge-base/",
            "name": "Knowledge Base"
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
<main id="content" class="crest-page crest-knowledge-base">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the title large and centred
       ("Knowledge Hub in Kenya" in Teal Dark), its line in bold Teal Dark under it, the two paragraphs (with links to the home page and
       the Resources page), the company logos (#kb-logos, as in "Partnerships, Recognitions & Collaborations"), then the two buttons (the
       first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Survey <span>Knowledge Hub in Kenya</span></h1>
      <p class="ph-lead">Your Expert Guide to Smarter Construction Decisions</p>
      <div class="ph-text">
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> provides clear, practical answers to help you make confident construction and investment decisions. Whether you’re exploring project costs, comparing contractor quotations, managing a budget or navigating construction challenges, this is your <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resource for reliable construction guidance</a>.</p>
        <p>Explore insights, explanations and practical guides covering quantity surveying, project management, cost control, procurement, contracts and project delivery, helping you understand your options, avoid costly mistakes and make every shilling count.</p>
      </div>
      <div class="pf-strip" id="kb-logos">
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
       THE TOPICS
       On White: on desktop, an index of the twelve topics on the left (it stays in view and lights the topic on screen); on the right,
       each topic on a soft Paper card: its line icon on a Deep square and its name, then its questions in two columns, a small Teal mark
       before each, fine lines between them (one column on smaller screens). Tablets and phones: the index as small tags above the topics.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="kb-topics" aria-label="Knowledge Base topics">
    <div class="os-wrap">
      <div class="kb-layout">
        <nav class="kb-nav" aria-label="Topics">
          <ol>
            <?php $crest_n = 0; foreach ( $crest_kb as $crest_key => $crest_topic ) : $crest_n++; ?>
              <li><a href="#kb-<?php echo esc_attr( $crest_key ); ?>"><span class="kb-nav__n" aria-hidden="true"><?php echo esc_html( str_pad( $crest_n, 2, '0', STR_PAD_LEFT ) ); ?></span><span class="kb-nav__name"><?php echo esc_html( $crest_topic['name'] ); ?></span></a></li>
            <?php endforeach; ?>
          </ol>
        </nav>
        <div class="kb-groups">
          <?php foreach ( $crest_kb as $crest_key => $crest_topic ) : ?>
            <div class="kb-group" id="kb-<?php echo esc_attr( $crest_key ); ?>">
              <div class="kb-group__head">
                <span class="kb-group__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><?php echo $crest_kb_icons[ $crest_topic['icon'] ]; // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup above ?></svg></span>
                <h2 class="kb-group__name"><?php echo esc_html( $crest_topic['name'] ); ?></h2>
              </div>
              <ul class="kb-qs">
                <?php foreach ( $crest_topic['items'] as $crest_item ) : ?>
                  <?php if ( is_array( $crest_item ) && ! empty( $crest_item[1] ) ) : ?>
                    <li><a class="kb-q" href="<?php echo esc_url( $crest_item[1] ); ?>"><?php echo esc_html( $crest_item[0] ); ?></a></li>
                  <?php else : ?>
                    <li><span class="kb-q"><?php echo esc_html( is_array( $crest_item ) ? $crest_item[0] : $crest_item ); ?></span></li>
                  <?php endif; ?>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the topics, before "What Our Clients Say". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the other pages (it shares their styles and slider, #crest-say), on Paper: the title on one
       line ("Clients Say" in Teal Dark), then one quote at a time on a Deep panel, who said it under the second.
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
    </div>
  </section>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS
       On White: the title on one line ("Crest Cost Consultants" in Teal Dark), "Built Around Your Challenges..." as a bold line under it,
       the two paragraphs in a readable column (justified on desktop); then "Technology That Multiplies Expertise" and "Construction with
       a Wider Purpose" side by side on soft Paper panels, a line icon on a Deep square above each heading (one under the other on tablets
       and phones); then the mission centred under a short Teal bar, with the "About Us" button under it. The paragraphs link to Case
       Studies, Sectors and Services.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
        <p class="oc-lead">Built Around Your Challenges. Driven by Cost Clarity.</p>
      </div>
      <div class="os-copy kb-copy">
        <p>Crest Cost Consultants was created to address the everyday frustrations of <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">construction clients and professionals</a>: inaccurate estimates, unexplained expenditure, poor accountability and disputes that drain time and money. We shaped our approach by interviewing clients and listening to people across the construction ecosystem, both industry insiders and those commissioning <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">projects across various sectors</a>, to understand what they actually need from quantity surveying and project management.</p>
        <p>Drawing on experience across projects worth over KES 10.34 billion, we built our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">services around accuracy, savings, transparency and peace of mind</a>. When engaged from the start and agreed conditions are met, our Cost Certainty Guarantee targets 7–10% project-cost savings. We commit to accurate, carefully checked cost advice and clear financial reporting so you can follow expenditure and understand where your money goes. Our dispute-prevention commitment is different: it depends on collaboration and relevant project participants following agreed procedures and recommendations.</p>
      </div>
      <div class="kb-pair">
        <article class="kb-panel">
          <span class="kb-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="7" y="7" width="10" height="10" rx="1.5"/><path d="M10 3v4M14 3v4M10 17v4M14 17v4M3 10h4M3 14h4M17 10h4M17 14h4"/></svg></span>
          <h3 class="kb-panel__head">Technology That Multiplies Expertise</h3>
          <p>We recognise that AI and technology are reshaping construction. Having worked alongside traditional quantity surveying practices, we understand both the value of established professional methods and the pressure to modernise. We use technology to strengthen expertise, not replace it. Accurate measurement, verification, sound judgement, quality and safety remain the foundations; AI and digital tools help us work more efficiently without pretending those fundamentals can be automated away.</p>
        </article>
        <article class="kb-panel">
          <span class="kb-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 19c0-8 5-13 15-14-1 10-6 15-14 15"/><path d="M5 19l7-7"/></svg></span>
          <h3 class="kb-panel__head">Construction with a Wider Purpose</h3>
          <p>Construction affects far more than project budgets. From raw-material extraction and embodied carbon to energy use, waste and the communities surrounding each development, its impact lasts for generations. We aim to raise awareness among industry professionals and the wider public, encourage greener materials and cleaner-energy solutions where appropriate, and support responsible cost planning, corporate social responsibility and mentorship.</p>
        </article>
      </div>
      <p class="oc-close">Our mission is to make construction more accurate, accountable and understandable, and to help the industry create lasting value for clients, communities and the environment.</p>
      <div class="ph-actions">
        <a class="ph-btn" href="https://crestcostconsultants.com/about-us/">About Us</a>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card, after "About Crest Cost Consultants", before
       "Resources". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after the second call to action card, without the Knowledge Base card (this is the Knowledge Base page). On Paper
       (its own look), the cards on White.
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

  <!-- Results at a Glance: Construction Phase Control, then the call to action card, after "Resources", before "Partnerships...". -->
  <?php crest_results( 3, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       PARTNERSHIPS, RECOGNITIONS & COLLABORATIONS: the company logos, the key figures and the accreditations, as on the home page
       (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), under this page's own title.
       On Paper: the call to action card above it is followed by Paper, which runs on under the card to the measuring rule along its top.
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
