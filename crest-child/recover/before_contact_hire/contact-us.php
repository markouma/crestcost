<?php
/**
 * Contact Us page (/contact-us/).
 * Used automatically for the page whose URL slug is "contact-us" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story, Areas We Serve and Resources pages: a page header in the style of WS Law's inner pages
 * (#crest-pagehead: the headline "Book Your FREE, No-Obligation Project Feasibility and Find Out What Your Project Will Cost", the paragraph, the button opening the booking
 * pop-up and the line on the offer under it), then "Ready to Determine Your Project Feasibility & Know How Much You Can Save?" (#cu-contact:
 * the four ways to reach us), "Send Us a Message" (#cu-message: the contact form), who we are and why to book early (#cu-about, ending with the booking panel), "Hear from Our Satisfied
 * Clients" (the quotes, #crest-say, as on the Our Story page), the founder (#cu-founder), the seven services (#cu-services, the Our Story
 * page's service cards), "Locations We Serve" (#cu-locations), "Know What Your Project Will Cost..." (#cu-cost), the FAQ (#crest-faq,
 * as on the home page), "Keep Up With the Latest Project Stories" (#cu-stories: the three latest blog posts), "Quantity Surveying in Kenya: Resources"
 * (#crest-resources, as on the Diaspora page), "Partnerships, Recognitions &
 * Collaborations" (#crest-proof, as on Our Story), and the booking pop-up.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Contact Us page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Contact a Quantity Surveyor in Kenya | Crest Cost Consultants';
$crest_seo_desc  = 'Contact us for quantity surveying and project management services in Kenya. Get FREE expert guidance on construction costs, budgeting & project planning.';
$crest_seo_keys  = 'Contact quantity surveyor in Kenya, Quantity surveying consultants in Kenya, Project management consultants in Kenya, Construction cost consultants in Kenya, Contact a project manager in Kenya';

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
        "contactType": "General enquiries, project feasibility bookings and consultations",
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
      "@id": "https://crestcostconsultants.com/contact-us/#breadcrumb",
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
            "@id": "https://crestcostconsultants.com/contact-us/",
            "name": "Contact Us"
          }
        }
      ]
    },
    {
      "@type": "ContactPage",
      "@id": "https://crestcostconsultants.com/contact-us/#webpage",
      "url": "https://crestcostconsultants.com/contact-us/",
      "name": "Contact a Quantity Surveyor in Kenya | Crest Cost Consultants",
      "headline": "Book Your Project Feasibility and Find Out What It Will Cost",
      "description": "Contact Crest Cost Consultants for quantity surveying and project management services in Kenya. Get expert guidance on construction costs, budgeting and project planning.",
      "datePublished": "2026-12-02",
      "dateModified": "2026-12-02",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "inLanguage": "en-KE",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/contact-us/#breadcrumb"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "mainEntity": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/#logo"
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
<main id="content" class="crest-page crest-contact-us">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story, Areas We Serve and Resources pages and WS Law's inner pages: on soft Paper with a faint Teal glow,
       the headline centred ("Find Out What Your Project Will Cost" in Teal Dark), the paragraph, the Lime button (it opens the booking pop-up),
       then the line on the offer, the weekly sessions and where they take place, small, under it.
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Book Your FREE, <span class="cu-nb">No-Obligation</span> Project Feasibility and <span>Find Out What Your Project Will Cost</span></h1>
      <div class="ph-text">
        <p>Bring your plot, plan or tender. In one session, our team tells you what the project is likely to cost, whether your budget can carry it and what to decide first. You are under no obligation to hire us.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book your project feasibility</a>
      </div>
      <p class="ph-note"><strong>Worth KES 60,000, free for you.</strong> We take only 5 sessions a week, so book early. At Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi, or virtually.</p>
    </div>
  </section>

  <!-- ==================================================================
       READY TO DETERMINE YOUR PROJECT FEASIBILITY & KNOW HOW MUCH YOU CAN SAVE?
       On White: the title on two lines (the second in Teal Dark), "Here's How to Contact Us" under it; then the four ways to reach us as
       link cards (call, WhatsApp, email, the office in Google Maps), as on the Areas We Serve page, three to a row (the fourth centred
       under them); two to a row on tablets, one on phones. The contact form follows in its own section (#cu-message).
       The phone number, email address and office map come from functions.php (CREST_PHONE, CREST_EMAIL, CREST_MAP_URL).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cu-contact" aria-labelledby="cu-contact-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cu-contact-title">Ready to Determine Your Project Feasibility &amp; <span>Know How Much You Can Save?</span></h2>
        <p class="cu-how">Here’s How to Contact Us</p>
      </div>
      <div class="aw-ways">
        <a class="aw-way" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg></span><span class="aw-way__name">Call Us</span><span class="aw-way__val"><span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', CREST_PHONE ) ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/></svg></span><span class="aw-way__name">Chat With Us</span><span class="aw-way__val">WhatsApp</span></a>
        <a class="aw-way" href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="aw-way__name">Email Us</span><span class="aw-way__val"><?php echo str_replace( '@', '@<wbr>', esc_html( CREST_EMAIL ) ); ?></span></a>
        <a class="aw-way" href="<?php echo esc_url( CREST_MAP_URL ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span class="aw-way__name">Visit Our Office</span><span class="aw-way__val">Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi</span></a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       SEND US A MESSAGE: the contact form, in its own section under the contact cards
       On Deep: the title on one line ("Message" in Teal); then the form on a white card: name, email and phone side by side, the message
       across, then the Lime button. Emailed to CREST_EMAIL by crest_contact_form_send() in functions.php; after sending, the visitor comes
       back here with a note (sent, a field missing, or an error). Phones and small tablets: the fields one under another.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="cu-message" aria-labelledby="cu-message-title">
    <div class="os-wrap">
      <h2 class="os-title" id="cu-message-title">Send Us a <span>Message</span></h2>
      <?php $crest_c = isset( $_GET['crest_contact'] ) ? sanitize_key( wp_unslash( $_GET['crest_contact'] ) ) : ''; ?>
      <form class="cu-form" id="cu-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" aria-labelledby="cu-message-title">
        <input type="hidden" name="action" value="crest_contact_form">
        <input type="hidden" name="crest_page" value="<?php echo esc_url( get_permalink() ); ?>">
        <?php if ( 'sent' === $crest_c ) : ?>
          <p class="cu-form__note cu-form__note--ok" role="status">Thank you. Your message has been sent, and we will be in touch shortly.</p>
        <?php elseif ( 'missing' === $crest_c ) : ?>
          <p class="cu-form__note cu-form__note--bad" role="alert">Please fill in your name, a valid email address and your message.</p>
        <?php elseif ( 'error' === $crest_c ) : ?>
          <p class="cu-form__note cu-form__note--bad" role="alert">Your message could not be sent. Please call us on <?php echo esc_html( CREST_PHONE ); ?> or email <?php echo esc_html( antispambot( CREST_EMAIL ) ); ?>.</p>
        <?php endif; ?>
        <div class="cu-form__grid">
          <p class="cu-field"><label for="cu-name">Full Name<span class="cu-req" aria-hidden="true">*</span></label><input id="cu-name" type="text" name="crest_c_name" autocomplete="name" placeholder="Your full name" maxlength="200" required></p>
          <p class="cu-field"><label for="cu-email">Email<span class="cu-req" aria-hidden="true">*</span></label><input id="cu-email" type="email" name="crest_c_email" autocomplete="email" placeholder="you@example.com" maxlength="100" required></p>
          <p class="cu-field"><label for="cu-phone">Phone (Optional)</label><input id="cu-phone" type="tel" name="crest_c_phone" autocomplete="tel" placeholder="+254 7XX XXX XXX" maxlength="30"></p>
          <p class="cu-field cu-field--wide"><label for="cu-message">Message<span class="cu-req" aria-hidden="true">*</span></label><textarea id="cu-message" name="crest_c_message" rows="5" maxlength="3000" placeholder="Tell us about your project or your question" required></textarea></p>
        </div>
        <p class="cu-trap" aria-hidden="true"><label for="cu-website">Website</label><input id="cu-website" type="text" name="crest_website" tabindex="-1" autocomplete="off"></p>
        <button class="cu-form__btn" type="submit">Send Message</button>
      </form>
    </div>
  </section>

  <!-- ==================================================================
       WHO WE ARE AND WHY BOOK EARLY
       On Paper: the first two paragraphs on a Deep panel (the first as a large statement, a Lime bar above it, the measuring scale along its
       foot), staying in view on desktop beside the other four paragraphs (justified on desktop; the saving figures in Teal Dark); then a
       Deep panel with the Lime button (it opens the booking pop-up) and the closing line under it.
       Tablets and phones: the panel, then the paragraphs.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cu-about" aria-label="Why book with Crest Cost Consultants">
    <div class="os-wrap">
      <div class="cu-row">
        <div class="cu-lead">
          <p class="cu-lead__big">We give you the cost control and project oversight to build with confidence, whether it’s a first home or a major development.</p>
          <p>A good outcome does more than finish a building. It frees you to focus on your life and your business, without the weight of a number you couldn’t check.</p>
        </div>
        <div class="os-copy">
          <p>Our founder, <strong class="cu-key">QS Stephen Mwangi</strong>, Lead QS, started on live sites. Our team has worked in quantity surveying firm practice and on the contractor’s side, on <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">projects worth more than KES 10.34 billion</a>.</p>
          <p>We cover the full life of a project: feasibility and cost planning, bills of quantities, value engineering, procurement, contract administration, final accounts, project coordination and forensic audit.</p>
          <p>Whether you need an honest budget before you buy a bag of cement, a second look at a contractor’s certificate or a final account that finally closes, we make sure every shilling is accounted for.</p>
          <p>Involve us at the start and the average saving is <strong class="cu-key">about 7%</strong>. Call us in after the contractor is on site, and what we see is you have often already spent <strong class="cu-key">20% to 25% extra</strong>. The earlier you book, the more you keep without affecting the building’s quality and safety.</p>
        </div>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book your project feasibility</a>
        <p>Find out how much your project will cost, and how much of it you can still keep. It’s honest, transparent and free of pressure.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       HEAR FROM OUR SATISFIED CLIENTS
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred, with the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">Hear from Our <span>Satisfied Clients</span></h2>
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
        <div class="ph-actions">
          <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
          <a class="ph-btn ph-btn--line" href="#consultation">Hire Us</a>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in
       functions.php), under "You don't have time to chase the budget...", before the founder. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FOUNDER WHO SEES YOUR PROJECT MORE THAN A PROFIT-MAKING JOB
       On Paper: the title on two lines (the second in Teal Dark); the first three paragraphs in a readable column (justified on desktop),
       the founder's name in Teal Dark; then "We lead with honesty and plain language..." centred as the closing statement, a short Teal
       bar above it, and the "Learn More About Us" button under it (the Diaspora and Contractors founder sections' button).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cu-founder" aria-labelledby="cu-founder-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="cu-founder-title">Founder Who Sees Your Project <span>More Than A Profit-Making Job</span></h2>
      <div class="os-copy">
        <p><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> was founded by <strong class="cu-key">QS Stephen Mwangi</strong>, Lead QS, a Technical University of Kenya graduate (Bachelor of Quantity Survey, Second Class Upper) who started practising on live sites in 2018 and is registered with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS). Our team brings that same site-first discipline to every construction <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">project &amp; sector</a>, across quantity surveying firm practice and the contractor’s side of the contract, on projects worth more than KES 10.34 billion.</p>
        <p>The founder’s interest in quantity surveying began young, through his brother. He had planned to study aviation, but school fees closed that door. Construction pulled him in instead, and quantity surveying let him be part of every stage of a building. A stalled project he took on alone taught him what accountability means when the buck stops with you.</p>
        <p>Working in traditional firms, he saw clients put up with outdated tools, templated estimates, layers of bureaucracy and a consultant who was hard to reach. That is why <a href="https://crestcostconsultants.com/our-story/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> exists, and why we keep a lean team where a client speaks to the people doing the work.</p>
      </div>
      <p class="cu-values">We lead with honesty and plain language. We say the uncomfortable number early, and we make sure every client understands where their money stands.</p>
      <a class="fd-about-cta" href="https://crestcostconsultants.com/about-us/">
        <span>Learn More About Us</span>
        <span class="fd-about-cta__go" aria-hidden="true">
          <svg viewBox="0 0 24 24" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </span>
      </a>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEY & PROJECT MANAGEMENT MATTERS WE CAN CAN HELP YOU WITH
       On White: the title on two lines (the second in Teal Dark) and its line; then the sixteen services by stage (before, during and after
       construction), dressed by the Diaspora page's service cards (#crest-pm): the stage's name on a Deep panel that stays in view beside
       its cards, the cards on Paper here, two to a row (a stage with an odd number opens with one wide card), each numbered and ending in
       a "Learn more" button to that service's own page. Tablets: the stage panel above its cards. Phones: one card under another.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cu-services" aria-labelledby="cu-services-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cu-services-title">Quantity Survey &amp; Project Management <span>Matters We Can Can Help You With</span></h2>
        <p class="os-sub">Browse our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">quantity survey services</a> below to see the different ways we can support your project, from the first budget to the final account.</p>
      </div>
      <?php $cu_svc_url = function ( $slug ) { $page = get_page_by_path( $slug ); return $page ? get_permalink( $page ) : home_url( '/' . $slug . '/' ); }; // each service's own page ?>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project feasibility study services</h4>
            <p>Before you buy materials or sign with anyone, we test whether the project works financially. We prepare a preliminary budget for your plot, design and finish level, a cost plan by element, and a cash-flow forecast showing how much you will need and when. You know the real capital requirement before the project starts costing you serious money.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-feasibility-study-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project feasibility study services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project scope and requirements planning</h4>
            <p>Costs drift when nobody has written down what the project includes. We turn your brief into a clear scope: the areas, the finish level, the services, and what is in the budget and what is not. We also set out who to hire first (architect, engineer, QS, contractor) and what each is responsible for, so no gaps open up between your professionals.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-scope-planning-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project scope and requirements planning</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project planning and budgeting services</h4>
            <p>We prepare a Bill of Quantities (BOQ) from your drawings, with rates checked against current market prices, and check any quote you already hold for omissions, missing items and padded rates. We also look for savings that keep the function and the finish. You never send money against a number that hasn’t been properly and independently tested.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-planning-and-budgeting-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project planning and budgeting services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project risk assessment and management</h4>
            <p>We identify what could push a project over budget or behind programme: price rises in materials, unclear drawings, approvals, contractor capacity and payment delays. Each risk is rated, given an allowance in the budget where that makes sense, and assigned to someone to watch. You see the exposure before you commit, not after the first overrun.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-risk-assessment-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project risk assessment and management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor selection and tender management</h4>
            <p>We invite competitive quotations, compare them item by item, check each bidder’s registration and previous work, and negotiate rates on your behalf. We don’t accept the first number, and we record in writing why each bidder was chosen or ruled out. You choose your contractor on the evidence, not on a recommendation from a friend or a relative.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'contractor-selection-and-tender-management-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Contractor selection and tender management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Construction project management</h4>
            <p>Once the contractor is on site, we manage the project on your behalf. We agree the programme and milestones, coordinate the architect, engineer and contractor, handle instructions and variations, and track progress against both the programme and the budget, reporting to you in writing. Problems surface early, while they are still cheap to fix.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'construction-project-management-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Construction project management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project monitoring and progress reporting</h4>
            <p>Our team inspects the site at the key stages, including foundations, reinforcement, materials and workmanship, and sends you a written progress and cost report after every visit, with clear, dated photos you can read on your phone. You see what is happening on site, and what it has cost so far and what is due next, without needing to be there.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-monitoring-and-progress-reporting-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project monitoring and progress reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project cost control and budget management</h4>
            <p>Each month we compare what has been spent and committed against the approved budget, and forecast the final cost. We check each payment request against the work completed before you release anything, and record every variation against the original budget. You pay for work that has been done and see where each shilling went in each certificate.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-cost-control-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project cost control and budget management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Project scheduling and resource management</h4>
            <p>We build the programme with the contractor: the order of work, the lead times on long-delivery items, and the labour and plant needed each month. We track it every week against real progress on site and flag slippage early, because delay costs money, not just time. You know whether the build will finish when you were told, and why if it won’t.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-scheduling-and-resource-management-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project scheduling and resource management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project risk, issue and change management</h4>
            <p>Things change on every build: a design revision, a late delivery, a new instruction. We log each risk, issue and change request, price it, and get your written approval before the work goes ahead. If a project is already stalled or over budget, we audit the records, quantities and contract to establish where you stand and what you can do next.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-risk-and-change-management-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project risk, issue and change management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Stakeholder management and communication</h4>
            <p>The architect, engineer, contractor, bank and co-investors often get different versions of events. We set meeting routines, one reporting format and clear channels for all parties, and we also confirm decisions in writing. Everyone works from the same facts, and you are not the go-between who has to carry messages and settle misunderstandings.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-stakeholder-management-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Stakeholder management and communication</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After construction</h3></div>
        <div class="pm-cards">
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Project closeout and handover services</h4>
            <p>A building can look finished while sign-off is still open. We support you through completion, snagging and the defects period, so faults are recorded and put right by the contractor before you take the keys or let the property. The project closes with a clear, dated record of exactly what was found, what was fixed and what remains outstanding.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-closeout-and-handover-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project closeout and handover services</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project completion and contract closure</h4>
            <p>A project is not closed when the keys change hands. We confirm the work matches the signed contract, record the completion certificate, release or hold retention money as the contract requires or allows, and settle any outstanding claims. You finish with every obligation on both sides accounted for, with no loose ends to become disputes later.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-completion-and-contract-closure-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project completion and contract closure</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Project financial reconciliation and final reporting</h4>
            <p>A building can look finished while the money is still unsettled. We reconcile the final account (the agreed total owed to the contractor), so every variation is accounted for, then give you a final report in writing setting the approved budget against what was paid and what the project actually cost. The project closes with the numbers agreed.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-financial-reconciliation-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project financial reconciliation and final reporting</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Post-project review and lessons learned</h4>
            <p>When the project closes, we compare the final cost and programme with the plan and the original budget, explain every difference and record what worked and what did not. You get the lessons in writing with the figures to back them, so your next budget is more realistic and accurate and your next contractor is chosen with more evidence in hand.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'post-project-review-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Post-project review and lessons learned</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
          <article class="pm-card">
            <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Project documentation and records management</h4>
            <p>We collect and organise the drawings, as-built drawings, certificates, variation records, payment records, warranties and handover documents into one file for you. If you sell, let, refinance or face a dispute, the evidence is on hand when you need it and nobody has to search old emails and phone messages. You can find any document in minutes.</p>
            <div class="pm-card__foot"><a class="pm-more" href="<?php echo esc_url( $cu_svc_url( 'project-documentation-and-records-in-kenya' ) ); ?>">Learn more<span class="pm-sr"> about Project documentation and records management</span><span class="pm-more__go" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 12h15M13 5l7 7-7 7"/></svg></span></a></div>
          </article>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in
       functions.php), after the services, before "Locations We Serve". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       LOCATIONS WE SERVE
       On Paper: the title on one line ("We Serve" in Teal Dark); the paragraph beside a Deep panel: a Lime map pin, Kenya, and the
       countries named in the paragraph as small tags around it (a picture of the paragraph, so screen readers skip it).
       Tablets and phones: the paragraph, then the panel.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cu-locations" aria-labelledby="cu-locations-title">
    <div class="os-wrap">
      <h2 class="os-title" id="cu-locations-title">Locations <span>We Serve</span></h2>
      <div class="cu-loc">
        <div class="os-copy">
          <p>Our team has helped owners <a href="https://crestcostconsultants.com/areas-we-serve/" style="color:#000 !important;text-decoration:underline !important;">across Kenya and overseas</a> understand what their projects cost and where their money is going. We serve Kenyans in the diaspora and international investors from the USA, the UK, the UAE, Canada, South Africa, Germany, France and beyond. Whether you are a foreign company or an <a href="https://crestcostconsultants.com/diaspora-hub" style="color:#000 !important;text-decoration:underline !important;">individual living abroad</a>, we are your eyes on the ground in Kenya. We measure the work on site, check every payment against it and report plainly, so you can manage your Kenyan project from anywhere.</p>
        </div>
        <div class="cu-map" aria-hidden="true">
          <span class="cu-map__pin"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
          <span class="cu-map__home">Kenya</span>
          <ul class="cu-map__tags"><li>USA</li><li>UK</li><li>UAE</li><li>Canada</li><li>South Africa</li><li>Germany</li><li>France</li><li class="cu-map__more">and beyond</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       KNOW WHAT YOUR PROJECT WILL COST. DISCOVER WHERE YOU CAN SAVE.
       On White: the title on two lines (the second sentence in Teal Dark); the three paragraphs in a readable column (justified on desktop);
       then a Deep panel with the Lime button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cu-cost" aria-labelledby="cu-cost-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="cu-cost-title">Know What Your Project Will Cost. <span>Discover Where You Can Save.</span></h2>
      <div class="os-copy">
        <p>Experience the confidence of knowing what your project will cost, what it will take to manage it well, and where you could save without compromising quality, safety or security. We bring quantity surveying and project management together to help you budget for construction, professional services and delivery from the outset.</p>
        <p>We assess the costs behind your design, identify budget risks and uncover opportunities to eliminate unnecessary expenditure, compare cost-effective alternatives and challenge questionable rates. Through project management, we coordinate activities, monitor progress, track programme risks and keep decisions moving towards completion, all while protecting the quality and integrity of your project.</p>
        <p>From feasibility and design to tendering, construction and final account, we help you understand where your money will go, what each stage will cost, where savings are possible and how changes may affect your overall budget and timeline.</p>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save without compromising quality or safety.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in
       functions.php), after "Know What Your Project Will Cost...", before the FAQ. -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FREQUENTLY ASKED QUESTIONS
       The same design as the FAQ on the home, Diaspora and Developers pages (it shares its styles and script, #crest-faq): the title on one
       line ("Questions" in Teal Dark), then the eleven questions, each in its own box that opens to show its answer (the first starts open);
       the short lists inside the answers with a Teal dash before each point. Then the Deep panel with the Lime button (it opens the booking
       pop-up) and its line. On Paper, as the section above is White. Without script.js every answer simply shows.
       The link to the BORAQS website is set in CREST_BORAQS_URL in functions.php.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked <span>Questions</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">How does Crest Cost Consultants support my construction project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>We bring quantity surveying and project management together to help you understand what your project will cost and what it will take to deliver it. From feasibility and cost planning to procurement, site coordination and final account, we monitor costs, programme risks and changes so you can make informed decisions before problems become expensive.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">What should I bring to my first project feasibility consultation?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>Bring whatever information you have available. This may include:</p>
            <ul class="fq-points">
              <li><strong>Project brief:</strong> What you intend to build, its purpose and approximate size.</li>
              <li><strong>Land details:</strong> Location, plot information and any site assessments.</li>
              <li><strong>Drawings:</strong> Concept designs, plans or architectural sketches, if available.</li>
              <li><strong>Budget:</strong> Your anticipated construction budget and financing arrangements.</li>
              <li><strong>Existing estimates:</strong> Contractor quotations, previous cost estimates or a bill of quantities, if available.</li>
              <li><strong>Programme:</strong> Your intended start date, completion target and any deadlines.</li>
            </ul>
            <p>You do not need a complete set of drawings to begin. We can help identify what information is needed next.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">How can I verify a quantity surveyor’s professional credentials?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>You can check a quantity surveyor’s registration and practising status through the Board of Registration of Architects and Quantity Surveyors (BORAQS). For projects requiring formal submissions, ensure the appointed professionals hold the appropriate current credentials.</p>
            <p>You can consult the <a href="<?php echo esc_url( CREST_BORAQS_URL ); ?>" target="_blank" rel="noopener">official BORAQS website</a>.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">What services does Crest Cost Consultants provide?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>We support projects through key stages, including:</p>
            <ul class="fq-points">
              <li><strong>Feasibility and cost planning:</strong> Establish likely costs before major commitments.</li>
              <li><strong>Bills of Quantities and estimates:</strong> Translate project information into measurable, costed work.</li>
              <li><strong>Value engineering:</strong> Identify savings and alternatives without compromising essential quality, safety or performance.</li>
              <li><strong>Tendering and procurement:</strong> Compare contractor bids and expose exclusions, qualifications and pricing gaps.</li>
              <li><strong>Project management:</strong> Coordinate activities, monitor progress and manage programme risks.</li>
              <li><strong>Cost and contract management:</strong> Assess valuations, track variations, forecast final costs and support final-account settlement.</li>
            </ul>
            <p>The scope depends on your project’s requirements and the services agreed at appointment.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">What does it cost to hire a quantity surveyor and project manager?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>The cost of engaging a quantity surveyor and project manager in Kenya varies considerably from one project to another. Projects differ in scale, technical requirements, duration, procurement arrangements and the level of professional involvement required. Whether you are undertaking a residential development, commercial building, infrastructure project or large-scale investment, the professional services required will depend on the specific demands of the assignment.</p>
            <p>Quantity surveying involves multiple cost-related responsibilities, including feasibility and cost planning, preparation of Bills of Quantities, tender documentation, procurement advice, contract administration, interim valuations and cost control. Project management adds another layer, covering project planning, consultant and contractor coordination, programme monitoring, risk management, quality oversight and delivery against agreed objectives. Bringing these functions together requires a clear understanding of the project's scope and the extent of responsibility expected from each professional.</p>
            <p>What we have seen work best is for clients to view professional quantity surveying and project management as an investment in protecting their project budgets, resources and delivery timelines. The consultancy fees are a relatively small proportion of the financial exposure that proper cost management and project oversight are intended to help mitigate, particularly when compared with the potential consequences of cost overruns, poor coordination, procurement complications and stalled projects.</p>
            <p>For this reason, we do not apply a blanket consultancy fee or assume that every project requires the same pricing structure. The professional fees are best discussed once we understand your project objectives, review the available documentation, establish the required services and determine the extent of our involvement. Depending on the assignment, an appropriate fee structure may be fixed, percentage-based or based on the agreed scope and duration of services.</p>
            <p>Whether you need a quantity surveyor, a project manager or an integrated professional team to oversee your development, we welcome a discussion about your project's requirements.</p>
            <p>Our team has worked on projects worth more than KES 10.34 billion. We use our practical understanding of costs and construction to help clients make better-informed decisions, protect their budgets and avoid preventable surprises.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">How long will my project take?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>It depends on the design, approvals, procurement route, construction requirements and site conditions. We help establish a realistic programme, identify dependencies and monitor progress against agreed milestones. When delays or changes arise, we assess their implications so decisions can be made with the cost and time consequences in view.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">Can Crest Cost Consultants support a project outside Nairobi?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. We can discuss projects across Kenya, including the information available, site requirements and coordination arrangements. Virtual consultations may be possible, with site visits and travel arrangements agreed according to the project’s location and needs.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">Should I focus on cutting costs or protecting quality?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>You should not have to choose between a sensible budget and a well-built project. Our approach is to identify unnecessary costs, compare alternatives and test specifications against the project’s requirements. We do not treat arbitrary cuts as savings if they compromise structural safety, security, durability or essential performance.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">How will I know what is happening during construction?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Through agreed reporting and coordination, we help you track progress, expenditure, variations, programme risks and decisions requiring attention. You should be able to understand what has been spent, what remains committed, what changes are anticipated and how these affect the forecast final cost.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">What happens if contractor prices exceed my budget?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>We examine the bids against a consistent scope, identifying exclusions, qualifications, provisional sums, abnormal rates and other differences that may explain the gap. Where appropriate, we assess costed alternatives and recommend what needs clarification or a decision. The objective is to understand the reasons for the difference before committing to a course of action.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q11" aria-controls="fq-a11" aria-expanded="true"><span class="fq-num">11.</span><span class="fq-text">When should I involve Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a11" role="region" aria-labelledby="fq-q11"><div class="fq-in">
            <p>Ideally, during feasibility or concept design, before major design decisions become expensive to reverse. Early involvement gives us more opportunity to test the budget, price alternatives and identify cost risks. We can also assist later with tender reviews, construction cost control and project management.</p>
          </div></div>
        </div>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save without compromising quality or safety.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       KEEP UP WITH THE LATEST PROJECT STORIES
       On White: the title on one line ("Project Stories" in Teal Dark), then the three latest posts from the site's blog as cards on Paper:
       the post's featured image (whole), its date, its title and a short excerpt, then "Read more". Until a post is published, the
       Resources page's News & Blogs card shows in their place.
       ================================================================== -->
  <?php $crest_stories = function_exists( 'get_posts' ) ? get_posts( array( 'numberposts' => 3, 'post_status' => 'publish', 'suppress_filters' => false ) ) : array(); ?>
  <section class="os-sec os-sec--white" id="cu-stories" aria-labelledby="cu-stories-title">
    <div class="os-wrap">
      <h2 class="os-title" id="cu-stories-title">Keep Up With the Latest <span>Project Stories</span></h2>
      <?php if ( $crest_stories ) : ?>
      <div class="cu-stories">
        <?php foreach ( $crest_stories as $crest_story ) : ?>
          <?php
          $crest_link  = get_permalink( $crest_story );
          $crest_title = get_the_title( $crest_story );
          $crest_img   = get_the_post_thumbnail_url( $crest_story, 'large' );
          ?>
          <article class="cu-story">
            <?php if ( $crest_img ) : ?>
              <a class="cu-story__img" href="<?php echo esc_url( $crest_link ); ?>" tabindex="-1" aria-hidden="true"><img src="<?php echo esc_url( $crest_img ); ?>" alt="" loading="lazy" decoding="async"></a>
            <?php endif; ?>
            <div class="cu-story__body">
              <p class="cu-story__date"><?php echo esc_html( get_the_date( '', $crest_story ) ); ?></p>
              <h3 class="cu-story__title"><a href="<?php echo esc_url( $crest_link ); ?>"><?php echo esc_html( wp_strip_all_tags( $crest_title ) ); ?></a></h3>
              <p class="cu-story__text"><?php echo esc_html( wp_trim_words( wp_strip_all_tags( get_the_excerpt( $crest_story ) ), 24, '…' ) ); ?></p>
              <p class="rs-foot"><a class="rs-more" href="<?php echo esc_url( $crest_link ); ?>">Read more<span class="rs-sr"> about <?php echo esc_html( wp_strip_all_tags( $crest_title ) ); ?></span><span class="rs-more__go" aria-hidden="true"><?php echo crest_icon( 'arrow', 'rs-more__arrow' ); ?></span></a></p>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
      <?php else : ?>
      <div class="rh-grid">
        <article class="rh-card rh-card--lead" aria-labelledby="cu-blog-name">
          <div class="rh-top">
            <p class="rh-label"><span class="rh-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="15" height="16" rx="1.5"/><path d="M18 8h3v10a2 2 0 0 1-2 2M7 8h7M7 12h7M7 16h4"/></svg></span><span class="rh-name" id="cu-blog-name">News &amp; Blogs</span></p>
            <h3 class="rh-head">Construction News That Means Something to Your Project</h3>
          </div>
          <div class="rh-body">
            <p>Construction news is only useful when you understand what it means for you. We unpack relevant stories, from government policies and market trends to global developments, and explain how they could affect your costs, investment decisions and project plans.</p>
            <p>We don’t just keep you informed. We help you see the implications, spot opportunities and make better-informed decisions about your next move.</p>
            <?php crest_resource_more( 'blog', 'News & Blogs' ); ?>
          </div>
        </article>
      </div>
      <?php endif; ?>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEYING IN KENYA: RESOURCES
       An exact copy of the Diaspora page's section (the home page's resources section): its wording, resource cards, icons and
       crest_resource_more() links. On Paper, as the stories above are on White.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Quantity Surveying in Kenya: <span>Resources</span></h2>
        <p class="rs-sub">Know what your project should cost before you commit to it. <a href="https://crestcostconsultants.com/resources/" style="color:#000;text-decoration:underline;">Plain-English resources</a> and advice from our quantity surveyors and project managers, so you can ask the right questions of your contractor, your architect and your budget.</p>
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
       On White, as the resources above are on Paper.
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
