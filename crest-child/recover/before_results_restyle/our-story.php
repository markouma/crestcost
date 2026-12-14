<?php
/**
 * Our Story page (/our-story/).
 * Used automatically for the page whose URL slug is "our-story" (see crest_child_page_files() in functions.php).
 *
 * It opens with a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name, its paragraphs, the company logos
 * and two buttons), then "Professional Credentials & Continuing Development", "Where We Began", "Our Growth" (the key figures and two
 * buttons after it), "New Partnerships" and "What Drives Us" (#os-...), "What Our Clients Say" (the quotes, #crest-say, with a "Results
 * at a Glance" group before its buttons), "What We Do" (the services by stage) and "Why We Stand Out", the free consultation
 * (two more "Results at a Glance" groups, each with the call to action card, come before "What Drives Us" and the consultation)
 * (#os-consult, the accreditations above its booking panel), "Quantity Survey Resources, Knowledge and Insights" (#crest-resources),
 * "Partnerships, Recognitions & Collaborations" (copies of the home page's company logos, key figures and accreditations,
 * #crest-proof), and the booking pop-up. They share the home page's styles and scripts, and the same lists in functions.php
 * (crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), so a logo or figure changed there changes here too.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Our Story page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Our Story | Quantity Surveying in Kenya | Crest Cost';
$crest_seo_desc  = 'Discover our story. Learn how our expertise in quantity surveying & project management helps clients make informed construction decisions.';
$crest_seo_keys  = 'Our story, Quantity surveying consultants in Kenya, Construction project management in Kenya, Quantity surveying and project management firm, Construction cost consultants in Kenya';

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
      "@id": "https://crestcostconsultants.com/our-story/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/about-us/",
            "name": "About Us"
          }
        },
        {
          "@type": "ListItem",
          "position": 3,
          "item": {
            "@id": "https://crestcostconsultants.com/our-story/",
            "name": "Our Story"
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
<main id="content" class="crest-page crest-our-story">

  <!-- ==================================================================
       PAGE HEADER, as on WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and centred ("Our" in Deep,
       "Story" in Teal Dark), the three paragraphs centred, the company logos (the logos only from "Partnerships, Recognitions &
       Collaborations", crest_reviewed_companies() in functions.php), then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title" id="crest-pagehead-title">Our <span>Story</span></h1>
      <div class="ph-text">
        <p>Crest Cost Consultants was built on a simple belief: every shilling invested in construction should make sense.</p>
        <p>We bring quantity surveying, project management and practical construction experience together to help clients make informed decisions, control costs and protect their investments. From testing a project’s feasibility to tracking expenditure on site, we combine careful analysis with an understanding of how construction actually works.</p>
        <p>Our approach is grounded in financial integrity, uncompromising accuracy and cost control that never sacrifices quality or safety. We help turn complex construction decisions into clear, costed choices, so you can build with greater confidence.</p>
      </div>
      <div class="pf-strip" id="os-logos">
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
       PROFESSIONAL CREDENTIALS & CONTINUING DEVELOPMENT
       On White: the title centred on two lines (the second in Teal Dark) under the small label, then the two paragraphs in a readable
       column. The accreditation logos follow in the section after it.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="os-credentials" aria-labelledby="os-credentials-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="os-credentials-title">Professional Credentials <span>&amp; Continuing Development</span></h2>
      <div class="os-copy">
        <p>Our founder, Stephen Mwangi, is registered with BORAQS and a member of IQSK. He is also working towards RICS membership and PMP certification, strengthening his professional development in quantity surveying and project management.</p>
        <p>These commitments reflect our focus on accurate cost advice, sound commercial management and coordinated project delivery, helping clients protect their investments and make informed decisions from feasibility to completion.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHERE WE BEGAN
       On Paper: the title, its first sentence as the line under it; then the photo (whole, staying in view on desktop) beside the story,
       read down a Teal line with a dot at each step; "That experience showed him..." as the turn in the story, in Teal Dark.
       The photo is set in crest_our_story_images() in functions.php.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-began" aria-labelledby="os-began-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-began-title">Where <span>We Began</span></h2>
        <p class="os-sub">Crest Cost Consultants grew from a simple belief: construction money deserves careful scrutiny.</p>
      </div>
      <div class="ob-row">
        <figure class="ob-photo"><img src="<?php echo esc_url( crest_our_story_images()['began'] ); ?>" alt="A Kenyan quantity surveyor and a commercial building client reviewing plans on site" loading="lazy" decoding="async"></figure>
        <ol class="ob-steps">
          <li><p>Around 2018, founder Stephen Mwangi began practising quantity surveying, inspired in part by a close family member. One early assignment involved preparing a Bill of Quantities for a client seeking bank financing to build commercial premises. The client secured the funding, completed the project and later returned to thank him.</p></li>
          <li class="ob-turn"><p>That experience showed him what accurate cost advice could make possible.</p></li>
          <li><p>His subsequent work took him across contractor-side quantity surveying, the Equity Bank of Kenya headquarters project in Upper Hill, site management and quantity surveying at Absa Bank Kenya PLC Rongai branch, and a stalled Rubis Energy Kenya petrol-station project where he spent months dealing with construction realities firsthand.</p></li>
          <li><p>These experiences shaped the thinking behind Crest Cost Consultants: combine financial integrity, uncompromising accuracy and practical construction experience to help clients protect their investments.</p></li>
          <li><p>Today, we bring quantity surveying and project management together to help clients understand what their <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">projects in the various sectors</a> should cost, control expenditure and make informed decisions from feasibility to final account.</p></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       OUR GROWTH
       A Deep band: the title centred (its second word in Teal), the three paragraphs in a readable column, the measuring scale along its foot.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="os-growth" aria-labelledby="os-growth-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="os-growth-title">Our <span>Growth</span></h2>
      <div class="os-copy">
        <p>At Crest Cost Consultants, growth means taking on greater responsibility for protecting our clients’ investments. From quantity surveying to project management, we continue to build the practical experience and professional relationships needed to support projects from feasibility to final account.</p>
        <p>Our work spans commercial, institutional and infrastructure environments, with experience across projects worth more than KES 10.34 billion. While based in Nairobi, we support projects across Kenya, including <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#fff !important;text-decoration:underline !important;">clients building from abroad</a>.</p>
        <p>As we grow, our focus remains unchanged: financial integrity, uncompromising accuracy and cost control that never compromises quality or safety. Every project strengthens our commitment to helping clients make informed decisions and ensuring their money makes sense.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE KEY FIGURES AND TWO BUTTONS, after "Our Growth": the figures only from "Partnerships, Recognitions & Collaborations"
       (crest_proof_stats() in functions.php), the Deep panel on White, then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <div class="pf-strip" id="os-figures">
    <div class="pf-wrap">
      <dl class="pf-stats">
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </div>

  <!-- ==================================================================
       NEW PARTNERSHIPS
       On White: the title, its first paragraph as the line under it; the other four paragraphs in two columns with a fine line between
       them (one column on tablets and phones).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="os-partners" aria-labelledby="os-partners-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-partners-title">New <span>Partnerships</span></h2>
        <p class="os-sub">Crest Cost Consultants is built on financial integrity, uncompromising accuracy and better construction outcomes. As we continue serving Kenya, we are strengthening our professional credentials, industry relationships and capacity for long-term growth.</p>
      </div>
      <div class="os-copy os-cols">
        <p>Our founder, Stephen Mwangi, is registered with BORAQS and a member of the Institute of Quantity Surveyors of Kenya (IQSK). He is working towards RICS membership and PMP certification, while exploring further training in construction arbitration. These efforts reflect our commitment to stronger professional standards, commercial oversight and project delivery.</p>
        <p>Our ambition extends beyond Kenya. We are building <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> into a recognised quantity surveying and project management brand, grounded in the local market and ready for wider international reach.</p>
        <p>To support this vision, we are partnering with Joshua Musyimi on digital marketing and online infrastructure. Together, we aim to strengthen our visibility, attract qualified enquiries and build a more consistent path from discovery to lasting client relationships.</p>
        <p>Our focus is simple: <a href="https://crestcostconsultants.com/areas-we-serve/" style="color:#000 !important;text-decoration:underline !important;">serve Kenya well</a>, earn trust through our work, and build the foundations for sustainable international growth.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "New Partnerships", before "What Drives Us". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT DRIVES US
       On Paper: the title; then "Our goal is simple..." as a large statement on a Deep panel (staying in view on desktop) beside the
       three paragraphs, read down the page with a line icon beside each and fine lines between them. Tablets and phones: the three
       paragraphs, then the statement.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-drives" aria-labelledby="os-drives-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-drives-title">What <span>Drives Us</span></h2>
      </div>
      <div class="od-row">
        <div class="od-three">
          <div class="od-item"><span class="od-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>At Crest Cost Consultants, growth means earning trust through accurate cost advice, financial integrity and better project outcomes.</p></div>
          <div class="od-item"><span class="od-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Our roots are in Kenya, where we help clients protect construction investments through quantity surveying and project management. Every project strengthens our commitment to keeping costs accountable, decisions informed and quality uncompromised.</p></div>
          <div class="od-item"><span class="od-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg></span><p>Our ambition is to build a respected brand that serves increasingly complex projects and eventually reaches international markets. We are investing in professional development, industry relationships and digital infrastructure to support that growth.</p></div>
        </div>
        <p class="od-goal">Our goal is simple: serve Kenya diligently, earn trust through our work, and build a lasting reputation beyond our borders.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred; then "Results at a Glance: Cost & Value: Feasibility to Tender" (crest_results() in functions.php)
       and the two buttons under it (the first opens the booking pop-up).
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
      <?php crest_results( 1, 'white', 'h3' ); ?>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHAT WE DO
       On Paper: the title and its line; then the three stages (before, during and after construction), each stage's name centred over
       its services. The services as white cards, two to a row (one on phones; a stage's odd last card centred), each with a line icon on a
       Deep square, its number and name, its words, then "Learn more" to that service's own page. The words are in $os_stages below.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-services" aria-labelledby="os-services-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-services-title">What <span>We Do</span></h2>
        <p class="os-sub">Explore our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and construction project management services</a>, designed to help you understand costs, identify savings and deliver your project with greater control.</p>
      </div>
      <?php
      $os_svc_url = function ( $slug ) { $page = get_page_by_path( $slug ); return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' ); }; // each service's own page
      // the services by stage: name, its page's slug, its icon (the inside of a 24 x 24 line drawing), its words
      $os_stages = array(
        'Before Construction' => array(
          array( 'name' => 'Project Feasibility and Cost Planning', 'slug' => 'project-feasibility-study-in-kenya', 'icon' => '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h8"/>',
                 'text' => 'We test requirements, drawings, site conditions, construction methods and cost implications, so you know whether a project is commercially viable before resources are committed. We set realistic estimates, name the risks and assess what it takes to deliver the work profitably.' ),
          array( 'name' => 'Bills of Quantities and Cost Estimations', 'slug' => 'project-planning-and-budgeting-in-kenya', 'icon' => '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/>',
                 'text' => 'We prepare and review bills of quantities (BOQs, the itemised list of work and materials), measure the works and build detailed estimates for accurate tender pricing. We catch omissions, check quantities and set realistic rates for labour, materials, plant and subcontracted work, so nothing is underpriced or overlooked.' ),
          array( 'name' => 'Value Engineering and Cost Optimisation', 'slug' => 'project-scope-planning-in-kenya', 'icon' => '<path d="M3 7l6 6 4-4 8 8"/><path d="M21 11v6h-6"/>',
                 'text' => 'We weigh alternative methods, materials, specifications and approaches to improve efficiency and cut cost without compromising quality, function or contractual obligations. The project\'s commercial viability stays protected.' ),
          array( 'name' => 'Procurement and Tender Management', 'slug' => 'contractor-selection-and-tender-management-in-kenya', 'icon' => '<path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6M9 21h6"/>',
                 'text' => 'We support tender preparation, pricing reviews and procurement planning. We assess tender requirements, coordinate supplier and subcontractor quotations, compare prices, review commercial terms and time purchases to the project\'s needs, to secure competitive rates.' ),
        ),
        'During Construction' => array(
          array( 'name' => 'Construction Project Management', 'slug' => 'construction-project-management-in-kenya', 'icon' => '<rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 2v4M16 2v4M7 13h6M7 16h9"/>',
                 'text' => 'We work alongside your team to coordinate construction activities, consultants, subcontractors and suppliers. We organise the programme, monitor site operations, follow up open instructions and resolve coordination problems, keeping delivery aligned with the contract and its milestones.' ),
          array( 'name' => 'Project Monitoring and Progress Reporting', 'slug' => 'project-monitoring-and-progress-reporting-in-kenya', 'icon' => '<path d="M4 8h3l2-3h6l2 3h3v11H4z"/><circle cx="12" cy="13" r="3.5"/>',
                 'text' => 'We monitor progress, inspect completed work and record materials, workmanship and site activity at agreed stages. Written reports with photographs show what is done, what remains and how the programme is tracking, so you can update clients, support payment applications and answer queries.' ),
          array( 'name' => 'Project Cost Control and Budget Management', 'slug' => 'project-cost-control-in-kenya', 'icon' => '<ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/>',
                 'text' => 'We track spend against tender allowances and the approved budget, follow labour, material, plant and subcontractor costs and forecast the final cost. We measure completed work, prepare and substantiate interim payment applications, review certified amounts, track what is outstanding and capture the cost of variations (priced changes to the work) and extra work. You see costs, revenue, entitlements and margins clearly.' ),
          array( 'name' => 'Project Scheduling and Resource Management', 'slug' => 'project-scheduling-and-resource-management-in-kenya', 'icon' => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/>',
                 'text' => 'We develop and monitor the programme, accounting for sequencing, labour, plant, material procurement and subcontractor activity. We track milestones, spot delays early and assess their knock-on effect, so resources are planned, downtime falls and completion commitments are met.' ),
          array( 'name' => 'Project Risk, Issue and Change Management', 'slug' => 'project-risk-and-change-management-in-kenya', 'icon' => '<path d="M20 11a8 8 0 0 0-14.6-4.5L4 8M4 4v4h4M4 13a8 8 0 0 0 14.6 4.5L20 16M20 20v-4h-4"/>',
                 'text' => 'We identify risks, record site issues and assess the cost and time effect of design changes, variations, late instructions and unforeseen conditions. We keep the notices, correspondence, measurements and records that substantiate additional work and protect the contractual position. Where overruns, late payments, disputed claims or stalled work already exist, we examine the contract and records to establish the commercial position, entitlements and liabilities.' ),
          array( 'name' => 'Stakeholder Management and Communication', 'slug' => 'project-stakeholder-management-in-kenya', 'icon' => '<circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0"/><circle cx="17" cy="9" r="2.5"/><path d="M16 14.2A5 5 0 0 1 21 19"/>',
                 'text' => 'We coordinate communication between your team, the employer, consultants, subcontractors and suppliers. We set clear reporting lines, track open instructions and approvals, record meeting decisions and follow up on matters that could affect the works, so important decisions and contractual communications are on record.' ),
        ),
        'After Construction' => array(
          array( 'name' => 'Project Closeout and Handover Services', 'slug' => 'project-closeout-and-handover-in-kenya', 'icon' => '<circle cx="8" cy="15" r="4"/><path d="M11 12l9-9M16 7l3 3M14 9l2 2"/>',
                 'text' => 'We coordinate closeout, including snagging, outstanding works, defect inspections and rectification records. During the defects liability period, we track reported defects, document the corrective work and keep a record of obligations still open, supporting an organised handover to the employer.' ),
          array( 'name' => 'Project Completion and Contract Closure', 'slug' => 'project-completion-and-contract-closure-in-kenya', 'icon' => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/>',
                 'text' => 'We establish whether the contract\'s completion requirements are met and identify open matters that could delay closure, such as completion certificates, unresolved instructions, claims, retention (money held back until defects are fixed) and deductions. We support the documentation and commercial processes needed to bring the contract to an orderly close.' ),
          array( 'name' => 'Project Financial Reconciliation and Final Reporting', 'slug' => 'project-financial-reconciliation-in-kenya', 'icon' => '<path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0zM18 7l-3 7a3 3 0 0 0 6 0z"/>',
                 'text' => 'We prepare and reconcile the final account, reviewing the original contract sum, measured work, variations, provisional sums, dayworks, claims, payments, deductions and retention. We identify gaps between amounts claimed, certified and paid, and organise the records that substantiate what is still due. You receive a clear statement of the final contract value, payments received and amounts remaining.' ),
          array( 'name' => 'Post-Project Review and Lessons Learned', 'slug' => 'post-project-review-in-kenya', 'icon' => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M8 10.5h5"/>',
                 'text' => 'We compare tender allowances and estimates against actual spend, final quantities, resource use and programme performance. We show where costs differed, which activities affected profitability and where procurement, pricing, resource allocation and planning can improve, strengthening future tenders and operations.' ),
          array( 'name' => 'Project Documentation and Records Management', 'slug' => 'project-documentation-and-records-in-kenya', 'icon' => '<path d="M3 6a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M3 10h18"/>',
                 'text' => 'We organise and maintain the essential records: drawings and revisions, as-built drawings, site diaries, instructions, requests for information (RFIs), measurement sheets, delivery notes, payment applications and certificates, variation records, claims correspondence and warranties. A well-kept record makes it easier to substantiate payments, support claims, reconcile final accounts, answer contractual queries and find what you need.' ),
        ),
      );
      ?>
      <?php foreach ( $os_stages as $os_stage => $os_cards ) : ?>
      <div class="au-stage">
        <h3 class="au-stage__name"><?php echo esc_html( $os_stage ); ?></h3>
        <div class="os-svcs">
          <?php foreach ( $os_cards as $os_n => $os_card ) : ?>
          <article class="os-svc">
            <span class="os-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><?php echo $os_card['icon']; // phpcs:ignore WordPress.Security.EscapeOutput -- a fixed drawing ?></svg></span>
            <h4 class="os-svc__name"><span class="os-svc__n"><?php echo (int) $os_n + 1; ?>.</span> <?php echo esc_html( $os_card['name'] ); ?></h4>
            <p><?php echo esc_html( $os_card['text'] ); ?></p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $os_svc_url( $os_card['slug'] ) ); ?>">Learn more<span class="pm-sr"> about <?php echo esc_html( $os_card['name'] ); ?></span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <?php endforeach; ?>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </section>

  <!-- ==================================================================
       WHY WE STAND OUT
       On White: the title and its paragraph; then "Clients value us for:" on a Deep panel with the seven points in two columns,
       a Teal tick beside each, their opening words in white (one column on tablets and phones).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="os-standout" aria-labelledby="os-standout-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="os-standout-title">Why We <span>Stand Out</span></h2>
        <p class="os-sub">With <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">experience across projects worth more than KES 10.34 billion</a>, Crest Cost Consultants combines quantity surveying, project management and practical construction experience to help clients protect their investments and get more value from every shilling.</p>
      </div>
      <div class="os-value">
        <h3 class="os-value__head">Clients value us for:</h3>
        <ul class="os-value__list">
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Guaranteed 7–10% Savings:</strong> When engaged from the start, without compromising quality, security or safety.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Transparent Fees &amp; Clear Scope:</strong> Know what our services cover and what they cost.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Proactive Risk Management:</strong> Identify cost and programme risks before they escalate.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Clear, Consistent Updates:</strong> Understand expenditure, progress and decisions requiring attention.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Independent Cost Control:</strong> Challenge questionable rates, quantities, payments and variations.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Practical Construction Experience:</strong> Commercial insight grounded in real site conditions.</p></li>
          <li><span class="os-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.4l3 3 6-6.4"/></svg></span><p><strong>Professional Development:</strong> BORAQS registration, IQSK membership, and ongoing development towards RICS membership and PMP certification.</p></li>
        </ul>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Why We Stand Out", before the free consultation. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       GET A FREE, NO-OBLIGATION CONSULTATION (WORTH KES 60, 000)
       On Paper: the title on two lines (the second in Teal Dark); "More Than Feasibility. A Smarter Way to Build." as a bold line under it,
       then the opening paragraph; "With Crest Cost Consultants, you'll gain clarity on:" over the seven points as white cards, four then
       three, each with a small line icon; the closing paragraph centred; "Accreditations, memberships & recognitions" (the
       accreditations only from "Partnerships, Recognitions & Collaborations", crest_accreditation_logos() in functions.php); then a Deep
       panel with the Lime button (it opens the booking pop-up) and its line under it.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-consult" aria-labelledby="os-consult-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="os-consult-title">Get a FREE, No-Obligation Consultation <span>(Worth KES 60, 000)</span></h2>
        <p class="oc-lead">More Than Feasibility. A Smarter Way to Build.</p>
        <p class="os-sub">A project feasibility consultation should do more than tell you whether you can build. It should help you understand what your project will cost, how long it will take, and how to get more value from every shilling.</p>
      </div>
      <div class="oc-clarity">
        <h3 class="oc-clarity__head">With Crest Cost Consultants, you’ll gain clarity on:</h3>
        <ul class="oc-list">
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg></span><p><strong class="oc-name">Your Project Cost:</strong> What you’re likely to spend, including professional fees and construction costs.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M19 5 5 19"/><circle cx="7" cy="7" r="2.5"/><circle cx="17" cy="17" r="2.5"/></svg></span><p><strong class="oc-name">Potential Savings:</strong> Opportunities to save 7–10% when we’re involved from the start, without compromising quality, security or safety.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p><strong class="oc-name">Your Project Timeline:</strong> How long delivery is likely to take and what could delay it.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p><strong class="oc-name">The Right Team:</strong> Which professionals you need, what each does and when to bring them in.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1-4L16 5l3 3L8 19z"/><path d="M14 7l3 3"/></svg></span><p><strong class="oc-name">Your Design Decisions:</strong> Where alternatives could reduce costs while preserving essential quality and performance.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/></svg></span><p><strong class="oc-name">Your Financial Risks:</strong> Potential overruns, underbudgeting and unexpected expenses before they become costly problems.</p></li>
          <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 21V4M5 4h11l-2 4 2 4H5"/></svg></span><p><strong class="oc-name">Your Next Steps:</strong> A clearer path from feasibility and design to procurement, construction and completion.</p></li>
        </ul>
      </div>
      <p class="oc-close">You leave with a clearer financial picture, better-informed decisions and a practical direction for moving forward, not simply a figure on a page.</p>
      <div class="pf-strip" id="os-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, where you could save and what it will take to deliver it.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEY RESOURCES, KNOWLEDGE AND INSIGHTS
       The same design as the resources on the home page (it shares their styles, #crest-resources): on White here (the cards on Paper),
       the title on two lines (the second in Teal Dark) and its paragraph; the nine resources as cards, three to a row, each with a line
       icon, its name, its words and its link at the foot (the addresses are in crest_resource_links() in functions.php).
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Quantity Survey Resources, <span>Knowledge and Insights</span></h2>
        <p class="rs-sub">Our work is grounded in the belief that accurate information and sound professional knowledge lead to better construction decisions. We share <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">practical resources, industry insights and professional guidance</a> to make quantity surveying more accessible, encourage informed project decisions and contribute to better practices across Kenya's built environment.</p>
      </div>
      <div class="rs-grid">
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span>
          <h3 class="rs-name">Blog and news</h3>
          <p>Explore our perspectives on construction, quantity surveying and project management. We examine industry developments, changing practices and issues affecting the built environment, sharing insights that encourage more informed thinking about how projects are planned and delivered.</p>
          <?php crest_resource_more( 'blog', 'Blog and news', 'Explore blog and news' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 6.5C10 5 7 4.5 3.5 5v13c3.5-.5 6.5 0 8.5 1.5 2-1.5 5-2 8.5-1.5V5C17 4.5 14 5 12 6.5zM12 6.5v13"/></svg></span>
          <h3 class="rs-name">Guides and eBooks</h3>
          <p>Our guides bring together practical knowledge on construction costs, project planning, procurement, contracts and project delivery. They reflect our commitment to making professional knowledge useful and accessible to people involved in construction.</p>
          <?php crest_resource_more( 'guides', 'Guides and eBooks', 'Explore guides and eBooks' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8v3H8zM8.5 14h.01M12 14h.01M15.5 14h.01M8.5 17.5h.01M12 17.5h.01M15.5 17.5h.01"/></svg></span>
          <h3 class="rs-name">Calculators</h3>
          <p>Explore practical tools for working through construction estimates, quantities, material requirements and other project calculations. They help make complex figures easier to work with and provide a useful starting point for informed project planning.</p>
          <?php crest_resource_more( 'calculators', 'Calculators', 'Explore calculators' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge base</h3>
          <p>We believe professional knowledge should be understandable, not hidden behind technical language. Our knowledge base explains quantity surveying concepts, construction terminology and project management processes, making essential information easier to find and apply.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge base', 'Explore knowledge base' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span>
          <h3 class="rs-name">Construction index</h3>
          <p>Construction costs are influenced by changing market conditions. Our construction index provides reference information on material, labour and plant costs in Kenya, helping readers understand cost movements and the wider economic factors affecting construction.</p>
          <?php crest_resource_more( 'index', 'Construction index', 'Explore construction index' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="12" height="16" rx="1.5"/><path d="M7 7h6M7 11h4"/><circle cx="16.5" cy="16.5" r="3.5"/><path d="M19 19l2.5 2.5"/></svg></span>
          <h3 class="rs-name">Project cost review</h3>
          <p>Accuracy starts with questioning the figures. Our project cost review provides an independent assessment of estimates, cost plans, Bills of Quantities and tender submissions, examining the quantities, rates and assumptions behind the numbers.</p>
          <?php crest_resource_more( 'review', 'Project cost review', 'Explore project cost review' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 5h16v11H9l-5 4z"/><path d="M10 9a2 2 0 1 1 2.6 1.9c-.4.2-.6.5-.6.9v.3"/><path d="M12 14.2h.01"/></svg></span>
          <h3 class="rs-name">FAQs</h3>
          <p>Learn more about quantity surveying, project management, our professional approach and how we work with clients. Our answers address common questions about engaging professional support and managing the cost and delivery aspects of construction projects.</p>
          <?php crest_resource_more( 'faqs', 'FAQs', 'Explore FAQs' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Our commitment to professional standards begins with the people who do the work. Explore opportunities to join Crest Cost, contribute to meaningful projects and develop your capabilities within a team that values accuracy, integrity and continuous learning.</p>
          <?php crest_resource_more( 'careers', 'Careers', 'Explore careers' ); ?>
        </div>
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous professional development (CPD)</h3>
          <p>We value continuous learning and the development of professional knowledge across the built environment. Our CPD resources cover quantity surveying, measurement, cost management, procurement and project delivery, supporting professionals who want to strengthen their practice.</p>
          <?php crest_resource_more( 'cpd', 'Continuous professional development (CPD)', 'Explore continuous professional development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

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
