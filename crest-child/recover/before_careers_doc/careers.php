<?php
/**
 * Careers page (/careers/).
 * Used automatically for the page whose URL slug is "careers" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name, its
 * line, the paragraph and two buttons, the first opening the booking pop-up), then this page's own sections, and the booking pop-up:
 * "We're Currently Hiring for the Following Roles" (#cr-roles: the open roles beside the application form), "What to Know Before
 * Applying" (#cr-know: cards), "Grow With a Practice That Invests in Your Future" (#cr-grow), "What Our Team Members Say" (#crest-say)
 * and "Partnerships, Recognitions & Collaborations" (#crest-proof).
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
       centred ("Careers" in Teal Dark), its line in bold under it, the paragraph, then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Surveying and Project Management <span>Careers</span></h1>
      <p class="ph-lead">Build Your Career. Help Shape the Future of Construction.</p>
      <div class="ph-text">
        <p>At Crest Cost Consultants, we’re building a technology-driven practice focused on cost clarity, accuracy and better project delivery. This is where we publish career opportunities across quantity surveying, project management and related construction disciplines. Explore our open positions, understand the requirements and apply to grow with us as we serve Kenya and expand our reach.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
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
       On White: the title on two lines (the second in Teal Dark), the paragraph in a readable column (justified on desktop), then the
       closing line centred under a short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cr-grow" aria-labelledby="cr-grow-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cr-grow-title">Grow With a Practice <span>That Invests in Your Future</span></h2>
      </div>
      <div class="os-copy">
        <p>As we grow, we aim to create opportunities for professional development, increased responsibility and career progression. You’ll have opportunities to develop your expertise, explore technology-enabled approaches to construction and contribute to projects where accuracy, accountability and practical problem-solving matter.</p>
      </div>
      <p class="oc-close">Check this page for new openings and apply when a role matches your qualifications and ambitions.</p>
    </div>
  </section>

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
