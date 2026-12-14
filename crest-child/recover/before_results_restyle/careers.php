<?php
/**
 * Careers page (/careers/).
 * Used automatically for the page whose URL slug is "careers" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name, its
 * line, the paragraph (with its link to the home page) and the company logos (#cr-logos); no buttons, as the application form sits just
 * below), then this page's own sections, and the booking pop-up: "We're Currently Hiring for the Following Roles" (#cr-roles: the open
 * roles beside the application form), "What to Know Before Applying" (#cr-know: cards), "Grow With a Practice That Invests in Your
 * Future" (#cr-grow, with its link to Sectors), "What Our Team Members Say" (#crest-say), "Resources" (#crest-resources: the home page's
 * "Blogs & Resources" cards, without the Careers one) and "Partnerships, Recognitions & Collaborations" (#crest-proof). Three "Results
 * at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit after the roles,
 * after "Grow With..." and after "Resources", each card followed by a Paper section.
 * STAND-INS TO REPLACE: the roles (crest_careers_roles() in functions.php); in "What to Know Before Applying" the location, working
 * hours, medical insurance and mental wellness lines; and the team members' quotes (see that section).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Careers page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveying & Project Management Careers in Kenya';
$crest_seo_desc  = 'Explore quantity surveying careers in Kenya. Discover opportunities to grow, develop your skills and contribute to impactful construction projects.';
$crest_seo_keys  = 'quantity surveying careers in Kenya, project management careers in Kenya, quantity surveying jobs in Kenya, project management jobs in Kenya, construction careers in Kenya';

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
      "@id": "https://crestcostconsultants.com/careers/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/careers/",
            "name": "Careers"
          }
        }
      ]
    },
    {
      "@type": "WebPage",
      "@id": "https://crestcostconsultants.com/careers/#webpage",
      "url": "https://crestcostconsultants.com/careers/",
      "name": "Careers",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-KE",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/careers/#breadcrumb"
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
<main id="content" class="crest-page crest-careers">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and
       centred ("Careers" in Teal Dark), its line in bold under it, the paragraph (with its link to the home page), then the company logos
       (#cr-logos, as in "Partnerships, Recognitions & Collaborations"). No buttons: the application form sits just below (9 December 2026).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Surveying &amp; Project Management <span>Careers</span></h1>
      <p class="ph-lead">Build Your Career. Help Shape the Future of Construction.</p>
      <div class="ph-text">
        <p>At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we’re building a technology-driven practice focused on cost clarity, accuracy and better project delivery. This is where we publish career opportunities across quantity surveying, project management and related construction disciplines. Explore our open positions, understand the requirements and apply to grow with us as we serve Kenya and expand our reach.</p>
      </div>
      <div class="pf-strip" id="cr-logos">
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WE'RE CURRENTLY HIRING FOR THE FOLLOWING ROLES
       On White: the title on two lines ("Following Roles" in Teal Dark); then, side by side on desktop, the open roles as a numbered list
       (each with an "Apply" link that picks the role in the form and goes to it) and the application form on a soft Paper card: the role,
       name, email, phone, location, years of experience, the CV upload and a message, then the Lime button. Tablets and phones: the list,
       then the form.
       The roles come from crest_careers_roles() in functions.php: edit them there and both the list and the form's choices change.
       The form is emailed, with the CV attached, to CREST_EMAIL by crest_careers_form_send() in functions.php; after sending, the visitor
       comes back here with a note (sent, a field missing, a CV that is the wrong type or too large, or an error).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cr-roles" aria-labelledby="cr-roles-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cr-roles-title">We’re Currently Hiring for the <span>Following Roles</span></h2>
      </div>
      <div class="cr-row">
        <ol class="cr-jobs">
          <?php $crest_n = 0; foreach ( crest_careers_roles() as $crest_role ) : $crest_n++; ?>
            <li class="cr-job">
              <span class="cr-job__num" aria-hidden="true"><?php echo esc_html( str_pad( $crest_n, 2, '0', STR_PAD_LEFT ) ); ?></span>
              <h3 class="cr-job__title"><?php echo esc_html( $crest_role ); ?></h3>
              <a class="cr-job__apply" href="#cr-apply" data-role="<?php echo esc_attr( $crest_role ); ?>">Apply<span class="cr-sr"> for <?php echo esc_html( $crest_role ); ?></span><svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M3 8h9M8.5 4.5 12 8l-3.5 3.5"/></svg></a>
            </li>
          <?php endforeach; ?>
        </ol>

        <?php $crest_a = isset( $_GET['crest_apply'] ) ? sanitize_key( wp_unslash( $_GET['crest_apply'] ) ) : ''; ?>
        <form class="cr-form" id="cr-apply" method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-labelledby="cr-apply-title">
          <input type="hidden" name="action" value="crest_careers_form">
          <input type="hidden" name="crest_page" value="<?php echo esc_url( get_permalink() ); ?>">
          <h3 class="cr-form__title" id="cr-apply-title">Apply for a Role</h3>
          <?php if ( 'sent' === $crest_a ) : ?>
            <p class="cr-form__note cr-form__note--ok" role="status">Thank you. Your application has been sent, and we will be in touch.</p>
          <?php elseif ( 'missing' === $crest_a ) : ?>
            <p class="cr-form__note cr-form__note--bad" role="alert">Please fill in every required field and attach your CV.</p>
          <?php elseif ( 'file' === $crest_a ) : ?>
            <p class="cr-form__note cr-form__note--bad" role="alert">Please attach your CV as a PDF or Word file of up to <?php echo esc_html( CREST_CV_MAX_MB ); ?> MB.</p>
          <?php elseif ( 'error' === $crest_a ) : ?>
            <p class="cr-form__note cr-form__note--bad" role="alert">Your application could not be sent. Please email it to <?php echo esc_html( antispambot( CREST_EMAIL ) ); ?>.</p>
          <?php endif; ?>
          <div class="cr-form__grid">
            <p class="cr-field cr-field--wide"><label for="cr-role">Role<span class="cr-req" aria-hidden="true">*</span></label>
              <select id="cr-role" name="crest_a_role" required>
                <option value="">Choose a role</option>
                <?php foreach ( crest_careers_roles() as $crest_role ) : ?>
                  <option value="<?php echo esc_attr( $crest_role ); ?>"><?php echo esc_html( $crest_role ); ?></option>
                <?php endforeach; ?>
              </select></p>
            <p class="cr-field"><label for="cr-name">Full Name<span class="cr-req" aria-hidden="true">*</span></label><input id="cr-name" type="text" name="crest_a_name" autocomplete="name" placeholder="Your full name" maxlength="200" required></p>
            <p class="cr-field"><label for="cr-email">Email<span class="cr-req" aria-hidden="true">*</span></label><input id="cr-email" type="email" name="crest_a_email" autocomplete="email" placeholder="you@example.com" maxlength="100" required></p>
            <p class="cr-field"><label for="cr-phone">Phone<span class="cr-req" aria-hidden="true">*</span></label><input id="cr-phone" type="tel" name="crest_a_phone" autocomplete="tel" placeholder="+254 7XX XXX XXX" maxlength="30" required></p>
            <p class="cr-field"><label for="cr-location">Your Location<span class="cr-req" aria-hidden="true">*</span></label><input id="cr-location" type="text" name="crest_a_location" autocomplete="address-level2" placeholder="Town or city" maxlength="120" required></p>
            <p class="cr-field cr-field--wide"><label for="cr-years">Years of Experience<span class="cr-req" aria-hidden="true">*</span></label>
              <select id="cr-years" name="crest_a_years" required>
                <option value="">Choose</option>
                <?php foreach ( crest_careers_years() as $crest_y ) : ?>
                  <option value="<?php echo esc_attr( $crest_y ); ?>"><?php echo esc_html( $crest_y ); ?></option>
                <?php endforeach; ?>
              </select></p>
            <p class="cr-field cr-field--wide"><label for="cr-cv">Your CV<span class="cr-req" aria-hidden="true">*</span></label><input id="cr-cv" type="file" name="crest_a_cv" accept=".pdf,.doc,.docx" data-max-files="1" data-max-mb="<?php echo esc_attr( CREST_CV_MAX_MB ); ?>" aria-describedby="cr-cv-help" required><span class="cr-help" id="cr-cv-help">PDF or Word, up to <?php echo esc_html( CREST_CV_MAX_MB ); ?> MB.</span></p>
            <p class="cr-field cr-field--wide"><label for="cr-more">Tell Us More</label><textarea id="cr-more" name="crest_a_message" rows="4" maxlength="3000" placeholder="Your experience, your current role and why you would like to join us"></textarea></p>
          </div>
          <p class="cr-trap" aria-hidden="true"><label for="cr-website">Website</label><input id="cr-website" type="text" name="crest_website" tabindex="-1" autocomplete="off"></p>
          <button class="cr-form__btn" type="submit">Submit Application</button>
        </form>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the roles, before "What to Know Before Applying". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT TO KNOW BEFORE APPLYING
       On Paper: the title on one line ("Before Applying" in Teal Dark), then the seven points as white cards, four then three, each with
       a small line icon, its name in bold and its detail (the Our Story consultation cards' design).
       STAND-INS TO REPLACE: the Location, Working hours, Medical insurance and Mental wellness details.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cr-know" aria-labelledby="cr-know-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="cr-know-title">What to Know <span>Before Applying</span></h2>
      </div>
      <ul class="oc-list">
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p><strong class="oc-name">Location:</strong> Nairobi, with project sites across Kenya.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p><strong class="oc-name">Working hours:</strong> Monday to Friday, with site visits as each project requires.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3"/><path d="M10 8.3V5h4v3.3"/></svg></span><p><strong class="oc-name">On-site requirements:</strong> Some roles may require working in specific project locations or relocating.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="2.5" y="6" width="19" height="12" rx="2"/><circle cx="12" cy="12" r="2.5"/><path d="M6 9.5v5M18 9.5v5"/></svg></span><p><strong class="oc-name">Remuneration:</strong> Competitive salary based on experience and role.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 17l6-6 4 4 8-8"/><path d="M15 7h6v6"/></svg></span><p><strong class="oc-name">Performance bonuses:</strong> Available for eligible roles, subject to agreed performance criteria.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l7 3v5c0 4.6-3 8.4-7 10-4-1.6-7-5.4-7-10V6z"/><path d="M12 8.5v6M9 11.5h6"/></svg></span><p><strong class="oc-name">Medical insurance:</strong> Cover details shared with shortlisted candidates.</p></li>
        <li class="oc-item"><span class="oc-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 20s-7.5-4.6-7.5-10A4.3 4.3 0 0 1 12 7.4 4.3 4.3 0 0 1 19.5 10c0 5.4-7.5 10-7.5 10z"/></svg></span><p><strong class="oc-name">Mental wellness:</strong> Support details shared with shortlisted candidates.</p></li>
      </ul>
    </div>
  </section>

  <!-- ==================================================================
       GROW WITH A PRACTICE THAT INVESTS IN YOUR FUTURE
       On White: the title on two lines (the second in Teal Dark), the paragraph in a readable column (justified on desktop, with its link
       to Sectors), then the closing line centred under a short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cr-grow" aria-labelledby="cr-grow-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cr-grow-title">Grow With a Practice <span>That Invests in Your Future</span></h2>
      </div>
      <div class="os-copy">
        <p>As we grow, we aim to create opportunities for professional development, increased responsibility and career progression. You’ll have opportunities to develop your expertise, explore technology-enabled approaches to construction and contribute to <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> where accuracy, accountability and practical problem-solving matter.</p>
      </div>
      <p class="oc-close">Check this page for new openings and apply when a role matches your qualifications and ambitions.</p>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card, after "Grow With...", before "What Our Team
       Members Say". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHAT OUR TEAM MEMBERS SAY
       The same design as the client quotes on the home and Our Story pages (it shares their styles and slider, #crest-say): on Paper,
       the title on one line ("Team Members Say" in Teal Dark). Until the quotes come in, a short line says they will follow; the quote
       slider (one quote at a time on a Deep panel, who said it under each) waits in a comment below, ready to use.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Our <span>Team Members Say</span></h2>
      </div>
      <p class="cr-soon">Our team members’ stories will be shared here soon.</p>
      <!-- When the quotes are ready, delete the line above and use the slider below (one figure per quote; two or more slide).
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The team member's words.”</p></blockquote><figcaption>Name, Role</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“The team member's words.”</p></blockquote><figcaption>Name, Role</figcaption></figure>
        </div>
      </div>
      -->
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after "What Our Team Members Say", without the Careers card (this is the Careers page). On White here (the
       quotes above are on Paper), the cards on Paper.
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
        <div class="rs-item">
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M9 18h6M10 21h4M12 3a6 6 0 0 0-3.6 10.8c.6.5 1 1.2 1.1 2V16h5v-.2c.1-.8.5-1.5 1.1-2A6 6 0 0 0 12 3z"/></svg></span>
          <h3 class="rs-name">Knowledge Base</h3>
          <p>Quick answers to the questions clients ask us most: what a Bill of Quantities is, how a valuation works, what a variation means and when to call a QS. Search the term and get the answer in a few lines.</p>
          <?php crest_resource_more( 'knowledge', 'Knowledge Base' ); ?>
        </div>
        <!-- DRAFT wording for the four resources below: change any line -->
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
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M2 9l10-5 10 5-10 5z"/><path d="M6 11v5c2.5 2 9.5 2 12 0v-5M22 9v5"/></svg></span>
          <h3 class="rs-name">Continuous Professional Development (CPD)</h3>
          <p>Short sessions and notes for quantity surveyors, engineers and other built-environment professionals on measurement, cost control and contract practice.</p>
          <?php crest_resource_more( 'cpd', 'Continuous Professional Development (CPD)' ); ?>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card, after "Resources", before "Partnerships...". -->
  <?php crest_results( 3, 'paper' ); ?>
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
