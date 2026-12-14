<?php
/**
 * Areas We Serve page (/areas-we-serve/).
 * Used automatically for the page whose URL slug is "areas-we-serve" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name,
 * the paragraph, the company logos and two buttons, the first opening the booking pop-up), then "Do You Need Quantity Surveyors and
 * Project Managers in Kenya?" (#aw-need), "What Our Clients Say" (the quotes, #crest-say, as on the Our Story page, with the key figures
 * and two buttons after its closing line), the locations (#aw-locations), the diaspora and foreign investors (#aw-abroad), "Contact Crest
 * Cost Consultants Today" (#aw-contact, the accreditations above its booking panel), "Why Choose Crest Cost Consultants..." (the numbered
 * rows, #crest-edge, rows 05-07 behind "Show More"), "Ready to Understand Your Project Costs?" (#aw-ready), "Resources & Blogs"
 * (the home page's resource cards, #crest-resources) and "Partnerships, Recognitions & Collaborations" (the home page's logos,
 * figures and accreditations, #crest-proof, as on Our Story), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * before the quotes, before the diaspora and foreign investors, and before "Resources & Blogs", as on the About Us page.
 * The header's title is "Areas We Serve | Quantity Surveyors and Project Managers in Kenya": the first part large, the second on its own
 * line under it, smaller, in Teal Dark (the " | " between them is kept for search engines and screen readers, not shown).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Areas We Serve page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Survey Firm in Kenya — Areas We Serve | Crest Cost';
$crest_seo_desc  = 'Explore areas we serve in our quantity survey firm in Kenya. We serve individuals & organizations home & abroad. See if we serve your area.';
$crest_seo_keys  = 'quantity survey firm in kenya, quantity surveyors and project managers in kenya, quantity survey & project management services in kenya';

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
      "@id": "https://crestcostconsultants.com/areas-we-serve/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/areas-we-serve/",
            "name": "Areas We Serve"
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
<main id="content" class="crest-page crest-areas-we-serve">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and
       centred ("Areas We" in Deep, "Serve" in Teal Dark) with "Quantity Surveyors and Project Managers in Kenya" under it, smaller, in
       Teal Dark; the paragraph; the company logos (the logos only from "Partnerships, Recognitions & Collaborations",
       crest_reviewed_companies() in functions.php); then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--sub" id="crest-pagehead-title">Areas We <span>Serve</span><span class="ph-pipe"> | </span><small class="ph-sub">Quantity Surveyors and Project Managers in Kenya</small></h1>
      <div class="ph-text">
        <p><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> supports property developers, architectural practices, engineering firms, investors, institutions, government, NGOs, and Kenyans in the diaspora with quantity surveying and project management for construction projects across Kenya. Whether you’re nearby or building from abroad, we help you understand your costs, identify potential savings and keep your project on track.</p>
      </div>
      <div class="pf-strip" id="aw-logos">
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
       DO YOU NEED QUANTITY SURVEYORS AND PROJECT MANAGERS IN KENYA?
       On White: the title centred on two lines (the second in Teal Dark); the photo (whole) beside the four paragraphs. No booking
       panel under them: the page header's buttons sit just above.
       The photo is set in crest_areas_page_images() in functions.php.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-need" aria-labelledby="aw-need-title">
    <div class="os-wrap">
      <h2 class="os-title os-title--two" id="aw-need-title">Do You Need Quantity Surveyors <span>and Project Managers in Kenya?</span></h2>
      <div class="aw-row">
        <figure class="aw-photo"><img src="<?php echo esc_url( crest_areas_page_images()['need'] ); ?>" alt="Two construction project managers in Kenya on site, reviewing blueprints" loading="lazy" decoding="async"></figure>
        <div class="os-copy">
          <p>We understand how much is at stake when you invest in construction. You need reliable professionals who protect your budget, identify savings and help keep your project on track.</p>
          <p>Based in Nairobi, Crest Cost Consultants supports construction projects across Kenya, working with property developers, investors, architectural practices, institutions and <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">Kenyans building from abroad</a>.</p>
          <p>Through quantity surveying and project management, we help you understand project costs, manage timelines, identify risks and find savings without compromising quality, security or safety.</p>
          <p>Whether you're in Kenya or overseeing your project from overseas, we keep you informed through clear cost reporting and agreed communication. Virtual consultations are available, while office meetings and site visits can be arranged according to your project's needs.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Do You Need Quantity Surveyors and Project Managers in Kenya?", before the quotes. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the closing line centred;
       then the key figures only from "Partnerships, Recognitions & Collaborations" (crest_proof_stats() in functions.php) on their Deep
       panel; then the two buttons (the first opens the booking pop-up).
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
      <div class="pf-strip" id="aw-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       LOCATIONS SERVED BY CREST COST CONSULTANTS IN KENYA AND ABROAD
       On White, like WS Law's "Locations Served": the title centred on two lines, the two opening paragraphs; the four towns as cards,
       four to a row (two on tablets, one on phones), each with a map pin; Nairobi, where the office is, on Deep. Then the line on
       other counties, centred under a dashed line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-locations" aria-labelledby="aw-locations-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="aw-locations-title">Locations Served by Crest Cost Consultants <span>in Kenya and Abroad</span></h2>
        <p class="os-sub">Whether you're building in Kenya, investing from overseas or managing a development from another country, <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> helps you understand project costs, identify potential savings and keep delivery on track.</p>
        <p class="os-sub">We serve Kenyan property developers, architectural practices, institutions, Kenyans in the diaspora and foreign investors undertaking construction projects in Kenya.</p>
      </div>
      <div class="aw-places">
        <article class="aw-place aw-place--home"><span class="aw-place__pin" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><h3 class="aw-place__name">Nairobi</h3><p>Our office is at Royal Offices, 4th Floor, Room 49, Mogotio Road. We support residential, commercial, industrial and institutional projects, with in-person and virtual consultations available.</p></article>
        <article class="aw-place"><span class="aw-place__pin" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><h3 class="aw-place__name">Mombasa</h3><p>We support construction projects along the coast with cost planning, tender evaluation, project management, contract administration &amp; management and commercial oversight tailored to each project's requirements.</p></article>
        <article class="aw-place"><span class="aw-place__pin" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><h3 class="aw-place__name">Nakuru</h3><p>We help property developers, businesses and investors in Nakuru and the wider Rift Valley establish realistic budgets, assess contractor quotations and manage construction costs.</p></article>
        <article class="aw-place"><span class="aw-place__pin" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><h3 class="aw-place__name">Kisumu</h3><p>We support <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> in Kisumu and western Kenya with cost estimates, expenditure monitoring, project coordination and practical advice on controlling costs.</p></article>
      </div>
      <p class="aw-more"><span class="aw-more__pin" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>We also serve projects in other counties across Kenya, with site visits arranged according to the project's needs.</p>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the locations, before the diaspora and foreign investors. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       SERVING KENYANS IN THE DIASPORA, SUPPORTING FOREIGN INVESTORS IN KENYA, WHEREVER YOU ARE
       On Paper: the two audiences as white panels side by side (one under the other on tablets and phones), each with a line icon,
       its heading and its two paragraphs; then "Wherever You Are, Know Where Your Money Goes" on a Deep panel with its paragraph
       (no button: the next section's panel has one).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="aw-abroad" aria-label="Kenyans in the diaspora and foreign investors">
    <div class="os-wrap">
      <div class="aw-pair">
        <div class="aw-panel">
          <span class="aw-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M10.5 13.5 3 11l1.5-1.5 8 .5 4-4c.8-.8 2.2-.8 3 0s.8 2.2 0 3l-4 4 .5 8L14.5 22 12 14.5"/><path d="M6 17l-2 .5.5-2 2-1"/></svg></span>
          <h2 class="aw-panel__head">Serving Kenyans in the Diaspora</h2>
          <p>Building back home while living abroad presents a distinct challenge: you need clear information about costs, payments, progress and changes without being physically present on site.</p>
          <p>We provide remote consultations, cost reviews and agreed project reporting to help you assess expenditure, question unexpected costs and make informed decisions from wherever you live.</p>
        </div>
        <div class="aw-panel">
          <span class="aw-panel__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="4" y="3" width="11" height="18" rx="1.5"/><path d="M15 9h4a1 1 0 0 1 1 1v11M8 7h3M8 11h3M8 15h3M3 21h18"/></svg></span>
          <h2 class="aw-panel__head">Supporting Foreign Investors in Kenya</h2>
          <p>Investing in Kenyan property or developing commercial, industrial or institutional facilities requires a clear understanding of local construction costs and project delivery.</p>
          <p>We provide quantity surveying and project management support to help foreign investors assess budgets, compare contractor bids, monitor expenditure and track progress throughout the project.</p>
        </div>
      </div>
      <div class="oc-book aw-where">
        <h2 class="aw-where__head">Wherever You Are, Know Where Your Money Goes</h2>
        <p class="aw-where__text">Whether you're a Kenyan building a family home abroad from your current location, a diaspora investor developing rental property back home, or an international investor entering the Kenyan market, we help you make informed decisions and protect your construction investment.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       CONTACT CREST COST CONSULTANTS TODAY
       On White: the title and its paragraph; the four ways to reach us as cards, each one a link (call, WhatsApp, email, the office in
       Google Maps), with a line icon on a Deep square; then "Accreditations, memberships & recognitions" (the accreditations only
       from "Partnerships, Recognitions & Collaborations", crest_accreditation_logos() in functions.php); then the Deep panel with the
       Lime button (it opens the booking pop-up).
       The phone number, email address and office map come from functions.php (CREST_PHONE, CREST_EMAIL, CREST_MAP_URL).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-contact" aria-labelledby="aw-contact-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="aw-contact-title">Contact Crest Cost Consultants <span>Today</span></h2>
        <p class="os-sub">Ready to understand your project costs and where you could save? Book a Project Feasibility Consultation by phone, WhatsApp, email or an in-person office visit. Once you <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">contact us</a>, we’ll help you assess your budget, timeline, required project team and potential savings without compromising quality or safety.</p>
      </div>
      <div class="aw-ways">
        <a class="aw-way" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg></span><span class="aw-way__name">Call Us</span><span class="aw-way__val"><span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', CREST_PHONE ) ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/></svg></span><span class="aw-way__name">Chat With Us</span><span class="aw-way__val">WhatsApp <span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="aw-way__name">Email Us</span><span class="aw-way__val"><?php echo str_replace( '@', '@<wbr>', esc_html( CREST_EMAIL ) ); ?></span></a>
        <a class="aw-way" href="<?php echo esc_url( CREST_MAP_URL ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span class="aw-way__name">Visit Our Office</span><span class="aw-way__val">Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi.</span><span class="aw-way__note">Parking is available. Virtual consultations can also be arranged.</span></a>
      </div>
      <div class="pf-strip" id="aw-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHY CHOOSE CREST COST CONSULTANTS FOR YOUR CONSTRUCTION PROJECT?
       The numbered rows on Deep, as on the Diaspora and Developers pages (it shares their styles, #crest-edge): the title centred on two
       lines (the second in Teal), the opening paragraph and "Here is what you can expect..." in a readable column, then the seven points
       as numbered rows, 05-07 folded away behind the Lime "Show More" button (as on the Contractors page; script.js).
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Why Choose Crest Cost Consultants <span>for Your Construction Project?</span></h2>
      </div>
      <div class="eg-intro">
        <p>We combine quantity surveying, project management and practical construction experience to help you protect your investment. With experience across <a href="https://crestcostconsultants.com/case-studies/" style="color:#fff !important;text-decoration:underline !important;">projects worth more than KES 10.34 billion</a>, we bring cost scrutiny and delivery oversight together to help you make informed decisions.</p>
        <p class="eg-lead">Here is what you can expect when you work with us:</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Transparent Fees and Clear Scope</h3>
            <div class="eg-body">
              <p>We define our fees, deliverables and responsibilities upfront, so you know what our appointment covers and can plan accordingly.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Guaranteed Cost Savings</h3>
            <div class="eg-body">
              <p>We guarantee 7–10% project cost savings when engaged from the start, without compromising quality, security or safety. We identify unnecessary costs, challenge questionable rates and compare alternatives while there is still room to influence decisions.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Proactive Risk Management</h3>
            <div class="eg-body">
              <p>We identify cost, procurement and programme risks early, helping you address problems before they become expensive overruns or delays.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Clear, Personal Communication</h3>
            <div class="eg-body">
              <p>We keep you informed about expenditure, progress, variations and decisions requiring your attention, with clear reporting throughout the agreed engagement.</p>
            </div>
          </li>
      </ol>
      <!-- rows 05-07: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="5">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">Professional Credentials and Development</h3>
            <div class="eg-body">
              <p>Our founder, Stephen Mwangi, is registered with BORAQS and a member of IQSK. He is working towards RICS membership and PMP certification, reflecting our commitment to professional growth and stronger project delivery.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">Practical Construction Experience</h3>
            <div class="eg-body">
              <p>Our experience spans quantity surveying, contractor-side work, site management, valuations and contract administration. We understand how decisions made on paper affect actual construction costs and timelines.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Support from Feasibility to Final Account</h3>
            <div class="eg-body">
              <p>We can support your project from initial cost planning through procurement, construction and commercial closeout, helping you track expenditure and understand where your money goes.</p>
            </div>
          </li>
      </ol>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       READY TO UNDERSTAND YOUR PROJECT COSTS?
       On White, centred: the title, the two paragraphs, the Lime button (it opens the booking pop-up) and its line under it.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-ready" aria-labelledby="aw-ready-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="aw-ready-title">Ready to Understand <span>Your Project Costs?</span></h2>
        <p class="os-sub">Before committing significant capital, find out what your project is likely to cost, how long it may take, which professionals you need and where savings may be possible.</p>
        <p class="os-sub">Our Project Feasibility Consultation helps you establish a clearer financial picture and practical next steps for your project.</p>
      </div>
      <div class="aw-ready__book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost—and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Ready to Understand Your Project Costs?", before "Resources & Blogs". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       RESOURCES & BLOGS: the home page's resource cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), under this page's title. On Paper.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources &amp; <span>Blogs</span></h2>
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
