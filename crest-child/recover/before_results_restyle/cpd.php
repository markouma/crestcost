<?php
/**
 * CPD page (/cpd/): Continuous Professional Development.
 * Used automatically for the page whose URL slug is "cpd" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the small label,
 * the page's name, the paragraph, the three points, the company figures (#cpd-head-stats) and the one button), then the two opening
 * paragraphs (#cpd-intro, with links to the home page and Case Studies), "Why book a session" (#cpd-why, with the company figures
 * (#cpd-why-stats) and the button under its six reasons), the two flagship sessions (#cpd-sessions), "Other topics we can cover"
 * (#cpd-topics, with the accreditations (#cpd-accred) and the button under its ten topics), "How it works" (#cpd-how, with links to
 * Sectors, About Us and Contact Us), "Arrange a CPD session for your team" (#crest-ask: the home page's closing section, the words beside
 * the booking form), "Resources" (#crest-resources: the home page's "Blogs & Resources" cards, without the CPD one) and the booking
 * pop-up. Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php),
 * sit after the opening paragraphs, after the two sessions and after "Arrange...", each card followed by a Paper section.
 * Every "Enquire about a CPD session" button opens the Contact Us page's message form.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the CPD page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Construction Cost Management CPD for Architects & Developers';
$crest_seo_desc  = 'Free CPD sessions on construction cost planning, value engineering & cost control for architects and developers in Kenya. Book to attend in person or online.';
$crest_seo_keys  = 'Quantity surveying CPD in Kenya, Construction CPD for architects, CPD for property developers in Kenya, Construction cost management CPD, Quantity surveying training in Kenya, CPD courses for architects in Kenya, Construction cost planning, Value engineering in construction, Construction cost control training';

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
      "@id": "https://crestcostconsultants.com/cpd/#breadcrumb",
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
          "name": "CPD",
          "item": "https://crestcostconsultants.com/cpd/"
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
<main id="content" class="crest-page crest-cpd">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the small label, the page's
       name large and centred ("Architects & Developers" in Teal Dark), the paragraph, the three points in Teal Dark, the company figures
       (#cpd-head-stats: the home page's Deep panel of four, as in "Partnerships, Recognitions & Collaborations"), then the one button
       (the Contact Us page's message form).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <p class="cpd-eye">CPD for the built environment</p>
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Construction Cost Management CPD for <span>Architects &amp; Developers</span></h1>
      <div class="ph-text">
        <p>Practical, tailored CPD sessions on AI-enabled quantity surveying, cost accuracy, digital workflows and emerging construction demands. Delivered by practitioners who understand the commercial realities of construction, helping your team use technology effectively without compromising professional judgement, measurement accuracy or client interests.</p>
      </div>
      <p class="cpd-meta"><span class="cpd-nb">In person or online</span> · <span class="cpd-nb">Tailored to your team</span> · <span class="cpd-nb">Paid CPD</span></p>
      <div class="pf-strip" id="cpd-head-stats">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE OPENING PARAGRAPHS
       On White: a readable column, the first a little larger, in Deep, as the lead (justified on desktop, set left on phones and tablets), with
       links to the home page and Case Studies.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cpd-intro" aria-label="About our CPD">
    <div class="os-wrap os-wrap--read">
      <div class="os-copy">
        <p class="cpd-lead"><a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> provides continuing professional development (CPD) for quantity surveying practices seeking to keep pace with technological change and strengthen their professional capabilities. Our tailored sessions explore practical applications of AI and digital technology in quantity surveying, helping established firms modernise their workflows and emerging quantity surveyors build the practical skills to establish themselves in the profession.</p>
        <p>Drawing on our <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">experience across projects worth more than KES 10.34 billion</a>, we connect technology with the realities of construction, from cost accuracy and government tendering to data centres and sustainable construction. Our focus is on helping quantity surveyors work more efficiently, verify information and exercise sound professional judgement. As technology makes it easier to generate construction estimates and reports, the ability to interrogate the numbers, identify errors and provide accountable professional advice becomes an increasingly important differentiator.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the opening paragraphs, before "Why book a session". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       WHY BOOK A SESSION
       On Paper: the small label "Why book a session" over the title, then the six reasons as white cards, three to a row (two on
       tablets, one on phones): a line icon on a Deep square beside each name; then the company figures (#cpd-why-stats, the home page's
       Deep panel of four) and the "Enquire about a CPD session" button under the cards.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cpd-why" aria-labelledby="cpd-why-title">
    <div class="os-wrap">
      <div class="os-head">
        <p class="cpd-eye">Why book a session</p>
        <h2 class="os-title os-title--two cpd-noeye" id="cpd-why-title">Practical knowledge that strengthens <span>your professional edge</span></h2>
      </div>
      <div class="cpd-cards">
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 21h18M5 21V10l6-4v15M11 9h8v12M14.5 12.5h1.5M14.5 16h1.5M7.5 12.5h1M7.5 16h1"/></svg></span><h3 class="cpd-card__name">Grounded in real projects</h3></div>
          <p>Explore practical lessons from construction projects, including cost planning, tender evaluation, cost control and commercial accountability. We connect emerging technology to the decisions and challenges quantity surveyors face in practice.</p>
        </article>
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="9" r="5.5"/><path d="M8.6 13.4L7 21l5-2.6 5 2.6-1.6-7.6"/></svg></span><h3 class="cpd-card__name">Strengthen your professional standing</h3></div>
          <p>Develop the judgement and technology skills needed to remain relevant as the industry evolves. For established firms, this is an opportunity to modernise proven practices. For emerging quantity surveyors, it is a chance to build practical capabilities and demonstrate the value of their training.</p>
        </article>
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 7h10M18 7h2M4 17h4M12 17h8"/><circle cx="16" cy="7" r="2"/><circle cx="10" cy="17" r="2"/></svg></span><h3 class="cpd-card__name">Tailored to your practice</h3></div>
          <p>We shape each session around your team's experience, workflows, project types and development priorities, whether you are modernising an established practice or equipping early-career professionals for the demands of the industry.</p>
        </article>
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="12" rx="2"/><path d="M8 20h8M12 16v4"/></svg></span><h3 class="cpd-card__name">In person or online</h3></div>
          <p>A focused session at your offices or online, arranged to suit your team's schedule and learning needs.</p>
        </article>
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/></svg></span><h3 class="cpd-card__name">Practical tools and techniques</h3></div>
          <p>Explore AI-enabled workflows, cost-checking methods, tender analysis and digital tools that can improve efficiency. Learn how to verify outputs, identify inconsistencies and maintain the measurement accuracy and professional standards clients expect.</p>
        </article>
        <article class="cpd-card">
          <div class="cpd-card__top"><span class="cpd-card__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20.5l1.4-4.9A8 8 0 1 1 21 12zM8.5 11h7M8.5 14h4"/></svg></span><h3 class="cpd-card__name"><span class="cpd-nb">Practitioner-led</span> discussion</h3></div>
          <p>Bring your team's real questions and challenges. Discuss how to integrate technology responsibly, strengthen commercial oversight and distinguish reliable, professionally informed quantity surveying from outputs that have not been adequately checked.</p>
        </article>
      </div>
      <div class="pf-strip" id="cpd-why-stats">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       TWO FLAGSHIP SESSIONS, OR A BESPOKE SESSION FOR YOUR PRACTICE
       On White: the title and its two paragraphs, then the two sessions side by side (one under the other below 1000px): each with its
       name, title, line and details on Deep, then what's typically covered with a Teal tick beside each point, and who it's for on Paper.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cpd-sessions" aria-labelledby="cpd-sessions-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="cpd-sessions-title">Two flagship sessions, or a bespoke session <span>for your practice</span></h2>
        <p class="os-sub">Whether you're an established QS firm looking to catch up with technological change or an emerging quantity surveyor looking to build practical skills and establish your professional footing, our CPD is designed to meet your practice where it is.</p>
        <p class="os-sub">Our two flagship sessions explore how AI and technology can strengthen quantity surveying without replacing the technical knowledge, professional judgement and accountability that distinguish qualified practitioners. We can also combine topics or develop a bespoke programme around your team's experience, skills gaps and project requirements.</p>
      </div>
      <div class="cpd-sessions">
        <article class="cpd-session" aria-labelledby="cpd-s1">
          <div class="cpd-session__top">
            <p class="cpd-session__label">Session 1 · AI and digital quantity surveying</p>
            <h3 class="cpd-session__title" id="cpd-s1">Improving Cost Accuracy Without Losing Professional Judgement</h3>
            <p class="cpd-session__text">Learn how to integrate AI and digital tools into quantity surveying workflows, improve efficiency and verify outputs without compromising the accuracy and professional standards your clients depend on.</p>
            <p class="cpd-session__meta"><span class="cpd-nb">45–60 min</span> · <span class="cpd-nb">In person or online</span> · QS practices and built environment teams</p>
          </div>
          <div class="cpd-session__body">
            <h4 class="cpd-session__head">What's typically covered</h4>
            <ul class="cpd-ticks">
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Where AI and digital tools can improve quantity surveying workflows</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Checking AI-generated quantities, estimates and cost information</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Identifying omissions, inconsistent assumptions and unreliable outputs before they affect project decisions</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Using current market information to challenge rates and strengthen estimates</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Applying digital tools to Bills of Quantities, tender analysis and cost reporting</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Improving the tracking of variations, payment claims and project expenditure</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Understanding where automation falls short and where professional judgement is essential</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Integrating technology into established workflows without discarding proven QS practices</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Building practical digital capabilities that help emerging quantity surveyors bridge the gap between academic training and professional practice</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Demonstrating the value of qualified quantity surveyors through verified information, sound judgement and accountable advice</span></li>
            </ul>
            <p class="cpd-session__for"><strong>Who it's for:</strong> Established QS firms modernising their practices, graduate and early-career quantity surveyors developing practical capabilities, and experienced professionals seeking to strengthen their technology skills and competitive position.</p>
          </div>
        </article>
        <article class="cpd-session" aria-labelledby="cpd-s2">
          <div class="cpd-session__top">
            <p class="cpd-session__label">Session 2 · Commercial control and emerging construction demands</p>
            <h3 class="cpd-session__title" id="cpd-s2">Preparing Quantity Surveyors for More Complex Projects</h3>
            <p class="cpd-session__text">Strengthen your commercial judgement and prepare your practice for increasingly technical projects, demanding procurement processes and greater expectations around cost certainty and sustainability.</p>
            <p class="cpd-session__meta"><span class="cpd-nb">45–60 min</span> · <span class="cpd-nb">In person or online</span> · Commercial, institutional and specialist projects</p>
          </div>
          <div class="cpd-session__body">
            <h4 class="cpd-session__head">What's typically covered</h4>
            <ul class="cpd-ticks">
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Identifying cost risks early and improving the reliability of project budgets</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Evaluating contractor quotations, tender submissions and payment claims</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Understanding the commercial demands of government tendering and contract administration</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Managing variations and maintaining a clear record of project expenditure</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Cost planning and commercial considerations for data centres and other technically complex facilities</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Understanding how renewable energy and sustainability requirements affect construction costs and specifications</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Evaluating whole-life costs alongside initial capital expenditure</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Using technology to strengthen cost reporting, documentation and commercial oversight</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Applying practical lessons from major commercial, institutional and government-related projects</span></li>
              <li><span class="cpd-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.2 4.2L19 7"/></svg></span><span>Demonstrating the value of professional QS oversight when clients need more than generated figures—they need verified costs, reasoned advice and accountability</span></li>
            </ul>
            <p class="cpd-session__for"><strong>Who it's for:</strong> Quantity surveyors and QS firms working on commercial, government, institutional, infrastructure and technically specialised projects, including practices looking to expand their capabilities into emerging construction sectors.</p>
          </div>
        </article>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card, after the two sessions, before "Other topics
       we can cover". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       OTHER TOPICS WE CAN COVER
       On Paper: the small label over the title, the paragraph, then the ten topics numbered 01-10 on a white card, two to a row (one on
       phones and small tablets), each topic's name in the heading font; then the accreditations (#cpd-accred: the tiles from
       "Partnerships, Recognitions & Collaborations") and the "Enquire about a CPD session" button under the card.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cpd-topics" aria-labelledby="cpd-topics-title">
    <div class="os-wrap">
      <div class="os-head">
        <p class="cpd-eye">Other topics we can cover</p>
        <h2 class="os-title os-title--two cpd-noeye" id="cpd-topics-title">Build a CPD session around <span>your team's development needs</span></h2>
        <p class="os-sub">Every practice has different strengths and gaps. We can focus on a specific skill, combine several subjects or tailor a session to your current projects. The aim is to help established teams adapt, emerging practitioners build capability and qualified professionals keep their expertise relevant as the industry changes.</p>
      </div>
      <ol class="cpd-topics">
        <li><p><strong>AI in quantity surveying:</strong> Practical applications, limitations and professional oversight.</p></li>
        <li><p><strong>Measurement and Bills of Quantities:</strong> Improving consistency, checking quantities and identifying omissions.</p></li>
        <li><p><strong>Cost planning and estimating:</strong> Strengthening assumptions, rate verification and budget reliability.</p></li>
        <li><p><strong>Tendering and procurement:</strong> Evaluating submissions, comparing prices and identifying commercial risks.</p></li>
        <li><p><strong>Variations and cost control:</strong> Tracking changes, assessing claims and maintaining financial accountability.</p></li>
        <li><p><strong>Government projects and tender processes:</strong> Commercial considerations, documentation and cost management.</p></li>
        <li><p><strong>Data centres and specialist facilities:</strong> Understanding technically driven cost considerations and project complexity.</p></li>
        <li><p><strong>Sustainable construction and renewable energy:</strong> Evaluating capital costs, operational costs and environmental objectives.</p></li>
        <li><p><strong>Digital workflows and reporting:</strong> Integrating technology into cost analysis, documentation and decision-making.</p></li>
        <li><p><strong>Professional judgement and quality assurance:</strong> Maintaining reliable outputs as AI adoption grows, strengthening verification skills and reinforcing the value of competent, professionally informed quantity surveying.</p></li>
      </ol>
      <div class="pf-strip" id="cpd-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       HOW IT WORKS
       On White: the small label over the title, the four steps down a Teal line (the FAQs page's process design), "The result" on a
       Deep panel, then the closing line centred under a short Teal bar. The second and third steps link to Sectors and About Us, the
       closing line to Contact Us.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cpd-how" aria-labelledby="cpd-how-title">
    <div class="os-wrap">
      <div class="os-head">
        <p class="cpd-eye">How it works</p>
        <h2 class="os-title os-title--two cpd-noeye" id="cpd-how-title">CPD shaped around your practice <span>and its ambitions</span></h2>
      </div>
      <ol class="pw-steps">
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">1</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="cpd-sr">1. </span>Tell us about your team</h3>
            <div class="pw-body"><p>Share your team's experience, current workflows and development priorities, whether you're modernising an established practice or helping emerging quantity surveyors build practical, technology-enabled skills.</p></div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">2</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="cpd-sr">2. </span>We tailor the programme</h3>
            <div class="pw-body"><p>We agree on the learning objectives, topics, format and fee to suit your team's needs, existing capabilities and the <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> you work on.</p></div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">3</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="cpd-sr">3. </span>We deliver practical CPD</h3>
            <div class="pw-body"><p><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Our practitioners</a> lead a focused session connecting AI and technology with real quantity surveying challenges, using practical examples, applied techniques and time for questions and discussion.</p></div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">4</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="cpd-sr">4. </span>Put the learning into practice</h3>
            <div class="pw-body"><p>Your team receives agreed supporting materials to help apply the learning to its workflows, strengthen verification processes and build confidence in using technology responsibly.</p></div>
          </div>
        </li>
      </ol>
      <div class="cpd-result">
        <p><strong>The result:</strong> A more capable, technology-aware practice that combines efficiency with accuracy, professional judgement and commercial accountability. Established firms can modernise their approach, while emerging quantity surveyors can strengthen the practical capabilities that help distinguish professionally informed advice from unverified outputs.</p>
      </div>
      <p class="oc-close">Our CPD is paid and tailored to your practice. <a href="https://crestcostconsultants.com/contact-us/" style="color:#000 !important;text-decoration:underline !important;">Contact Crest Cost Consultants</a> to discuss your team's development needs and arrange a session.</p>
    </div>
  </section>

  <!-- ==================================================================
       ARRANGE A CPD SESSION FOR YOUR TEAM
       The home page's closing section (it shares its styles, #crest-ask): on Paper, the title centred, then the words on the left (the
       paragraph, "Tailored to your team..." as the key line in Teal Dark and the "Enquire about a CPD session" button) and, on the
       right, the booking form from the home page's hero in a white card (the offer, its four points and the company logos above it).
       ================================================================== -->
  <section id="crest-ask" aria-labelledby="crest-ask-title">
    <div class="ak-wrap">
      <h2 class="ak-title" id="crest-ask-title">Arrange a CPD session <span>for your team</span></h2>
      <div class="ak-row">
        <div class="ak-copy">
          <p>Tell us about your practice, your team's development needs and the topics you'd like to explore. We'll work with you to shape a paid CPD session around your projects, workflows and professional priorities, with a focus on practical learning you can apply in your work.</p>
          <p class="ak-key">Tailored to your team. Available in person or online.</p>
          <div class="ph-actions">
            <a class="ph-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
          </div>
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

  <!-- Results at a Glance: Construction Phase Control, then the call to action card, after "Arrange a CPD session for your team", before
       "Resources". -->
  <?php crest_results( 3, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after the third call to action card, without the CPD card (this is the CPD page). On Paper (its own look), the
       cards on White; the last section before the footer, as on the FAQs page.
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
          <span class="rs-ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M9 7V5a1 1 0 0 1 1-1h4a1 1 0 0 1 1 1v2M3 12.5h18"/></svg></span>
          <h3 class="rs-name">Careers</h3>
          <p>Join a team that puts accuracy and honesty first. We look for quantity surveyors, project managers and graduates who want to learn the work properly, on real projects.</p>
          <?php crest_resource_more( 'careers', 'Careers' ); ?>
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
