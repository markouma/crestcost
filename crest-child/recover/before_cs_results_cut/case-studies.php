<?php
/**
 * Case Studies page (/case-studies/).
 * Used automatically for the page whose URL slug is "case-studies" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story and About Us pages: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's
 * name, the paragraph, the company logos (#cs-logos) and two buttons, the first opening the booking pop-up), then the four opening
 * paragraphs (#cs-intro); the case studies themselves go after them, once they are written (a carousel as on WS Law's case studies page).
 * Then "Ready to Understand Your Project Costs?..." (#aw-contact, as on the Areas We Serve page, with the key figures (#cs-figures) above
 * its booking panel), "Case Studies | What Our Clients Think" (#crest-say, as on Our Story, with no buttons under it), "Locations Served
 * by Crest Cost Consultants in Kenya and Abroad" (#cs-locations), "Blogs & Resources" (#crest-resources, the home page's cards) and
 * "Partnerships, Recognitions & Collaborations" (#crest-proof, as on Our Story), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * before "Ready to Understand Your Project Costs?", before the locations and before "Partnerships, Recognitions & Collaborations", as on
 * the About Us and Areas We Serve pages.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Case Studies page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveying Case Studies in Kenya | Crest Cost';
$crest_seo_desc  = 'Explore quantity surveying and project management case studies in Kenya. See how we manage construction costs, reduce risks & deliver better project outcomes.';
$crest_seo_keys  = 'Quantity surveying case studies in Kenya, Project management case studies in Kenya, Construction cost management case studies in Kenya, Quantity surveying projects in Kenya, Project management in construction, Construction cost planning and management';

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
      "@id": "https://crestcostconsultants.com/case-studies/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/case-studies/",
            "name": "Case Studies"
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
<main id="content" class="crest-page crest-case-studies">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story and About Us pages and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name
       centred ("Case Studies in Kenya" in Teal Dark), the paragraph, the company logos (the logos only from "Partnerships, Recognitions &
       Collaborations", crest_reviewed_companies() in functions.php, as on Areas We Serve), then the two buttons (the first opens the
       booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Surveying <span>Case Studies in Kenya</span></h1>
      <div class="ph-text">
        <p>See how <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> applies quantity surveying and project management to construction <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a>, helping clients assess costs, identify savings, manage risks and make informed decisions from feasibility to completion.</p>
      </div>
      <div class="pf-strip" id="cs-logos">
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
       THE OPENING PARAGRAPHS
       On White: the four paragraphs in a readable column (justified on desktop), the first a little larger, in Deep, as the lead.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cs-intro" aria-label="About our case studies">
    <div class="os-wrap os-wrap--read">
      <div class="os-copy">
        <p class="cs-lead">Our construction project case studies show how <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> helps clients make informed decisions, control costs and protect their investments through quantity surveying and project management.</p>
        <p>These case studies explore the challenges we address, from cost planning and value engineering to tender evaluation, project coordination and final accounts, demonstrating how we connect financial decisions with the realities of construction.</p>
        <p>We understand that construction projects involve significant financial commitments, complex decisions and risks that can affect both budgets and delivery. We also know the value of getting the numbers right before problems become expensive.</p>
        <p>Through these examples, we aim to demonstrate our practical experience, commitment to accuracy and focus on identifying savings without compromising quality, security or safety. Each case offers insight into how we help clients manage costs, assess risks and work towards better project outcomes.</p>
      </div>
    </div>
  </section>

  <!-- THE CASE STUDIES go here, after the opening paragraphs, once they are written: a carousel of case studies as on WS Law's case
       studies page (wslaw.co.ke), under the heading "Actual Case Studies" in the Word file. For later. -->

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the opening paragraphs (and the case studies, once they are written), before "Ready to Understand Your Project Costs?". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       READY TO UNDERSTAND YOUR PROJECT COSTS? BOOK A FREE, NO-OBLIGATION FEASIBILITY CONSULTATION (WORTH KES 60, 000)
       The same design as "Contact Crest Cost Consultants Today" on the Areas We Serve and About Us pages (it shares its styles,
       #aw-contact): the title on two lines (the second in Teal Dark) and its two lines; the four ways to reach us as link cards (call,
       WhatsApp, email, the office in Google Maps; white cards here, as the section is on Paper); then the key figures only from
       "Partnerships, Recognitions & Collaborations" (#cs-figures, crest_proof_stats() in functions.php) on their Deep panel; then the Deep
       panel with the Lime button (it opens the booking pop-up). The phone number, email address and office map come from functions.php.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="aw-contact" aria-labelledby="aw-contact-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="aw-contact-title">Ready to Understand Your Project Costs? <span>Book a Free, No-Obligation Feasibility Consultation(Worth KES 60, 000)</span></h2>
        <p class="os-sub">Before committing your <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">resources</a>, find out what your project is likely to cost, how long it may take, which professionals you need and where you could save without compromising quality, security or safety.</p>
        <p class="os-sub"><a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact us</a> by booking a free, no-obligation Project Feasibility Consultation for Nairobi projects, either virtually or at our office. Let’s assess your project and identify practical next steps.</p>
      </div>
      <div class="aw-ways">
        <a class="aw-way" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg></span><span class="aw-way__name">Call Us</span><span class="aw-way__val"><span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', CREST_PHONE ) ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/></svg></span><span class="aw-way__name">Chat With Us</span><span class="aw-way__val">WhatsApp <span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="aw-way__name">Email Us</span><span class="aw-way__val"><?php echo str_replace( '@', '@<wbr>', esc_html( CREST_EMAIL ) ); ?></span></a>
        <a class="aw-way" href="<?php echo esc_url( CREST_MAP_URL ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span class="aw-way__name">Visit Our Office</span><span class="aw-way__val">Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi.</span><span class="aw-way__note">Parking is available. Site visits for projects outside Nairobi can be arranged as required.</span></a>
      </div>
      <div class="pf-strip" id="cs-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book Your Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       CASE STUDIES | WHAT OUR CLIENTS THINK
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred. No buttons under it: the contact section above has the call to action.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">Case Studies<span class="cs-pipe"> | </span><span>What Our Clients Think</span></h2>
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

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the quotes, before the locations. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       LOCATIONS SERVED BY CREST COST CONSULTANTS IN KENYA AND ABROAD
       On Paper: the title on two lines (the second in Teal Dark) and its line; the three areas as white cards side by side (one under
       another on tablets and phones), each with a line icon on a Deep square, its name and its words; then "Wherever you are based..."
       centred as the closing statement, a short Teal bar above it.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cs-locations" aria-labelledby="cs-locations-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cs-locations-title">Locations Served by Crest Cost Consultants <span>in Kenya and Abroad</span></h2>
        <p class="os-sub"><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> supports property developers, architectural practices, investors, institutions, government, NGOs and Kenyans in the diaspora with <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and project management services for projects across Kenya</a>.</p>
      </div>
      <div class="cs-places">
        <article class="cs-place">
          <span class="cs-place__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
          <h3 class="cs-place__name">Within Kenya</h3>
          <p>Based in Nairobi, we support construction projects nationwide, from residential developments to commercial, institutional, educational, industrial, hospitality, healthcare and complex infrastructure projects. Site visits and travel arrangements are coordinated according to each project's location and requirements.</p>
        </article>
        <article class="cs-place">
          <span class="cs-place__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 15.5 13.5 11V5.5a1.5 1.5 0 0 0-3 0V11L3 15.5v2l7.5-2.5v4L8.5 20.5V22l3.5-1 3.5 1v-1.5L13.5 19v-4l7.5 2.5z"/></svg></span>
          <h3 class="cs-place__name">Serving Kenyans in the Diaspora</h3>
          <p><a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">Building back home while living abroad</a> requires reliable cost information and visibility over project progress. We help diaspora clients understand construction costs, assess expenditure, track changes and make informed decisions without having to be on site every day.</p>
        </article>
        <article class="cs-place">
          <span class="cs-place__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.6 3.8 5.6 3.8 9s-1.3 6.4-3.8 9c-2.5-2.6-3.8-5.6-3.8-9S9.5 5.6 12 3z"/></svg></span>
          <h3 class="cs-place__name">Supporting International Investors</h3>
          <p>For international clients investing in construction in Kenya, we provide local quantity surveying and project management support to help assess budgets, scrutinise costs and monitor project delivery.</p>
        </article>
      </div>
      <p class="cs-close">Wherever you are based, our focus remains the same: know what your project should cost, identify potential savings and keep your investment accountable.</p>
    </div>
  </section>

  <!-- ==================================================================
       BLOGS & RESOURCES: the home page's resource cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), under this page's title. On Paper.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Blogs &amp; <span>Resources</span></h2>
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
       after "Blogs & Resources", before "Partnerships, Recognitions & Collaborations". -->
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
