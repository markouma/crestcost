<?php
/**
 * CPD page (/cpd/): Continuous Professional Development.
 * Used automatically for the page whose URL slug is "cpd" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the small label,
 * the page's name, the paragraph, the three points and the one button), then the two opening paragraphs (#cpd-intro), "Why book a
 * session" (#cpd-why), the two flagship sessions (#cpd-sessions), "Other topics we can cover" (#cpd-topics), "How it works" (#cpd-how),
 * "Arrange a CPD session for your team" (#cpd-arrange), and the booking pop-up.
 * Both "Enquire about a CPD session" buttons open the Contact Us page's message form.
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
       name large and centred ("Quantity Survey and Project Management Firms" in Teal Dark), the paragraph, the three points in Teal Dark,
       then the one button (the Contact Us page's message form).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <p class="cpd-eye">CPD for the built environment</p>
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">AI &amp; Technology CPD for <span>Quantity Survey and Project Management Firms</span></h1>
      <div class="ph-text">
        <p>Practical, tailored CPD sessions on AI-enabled quantity surveying, cost accuracy, digital workflows and emerging construction demands. Delivered by practitioners who understand the commercial realities of construction, helping your team use technology effectively without compromising professional judgement, measurement accuracy or client interests.</p>
      </div>
      <p class="cpd-meta"><span class="cpd-nb">In person or online</span> · <span class="cpd-nb">Tailored to your team</span> · <span class="cpd-nb">Paid CPD</span></p>
      <div class="ph-actions">
        <a class="ph-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE OPENING PARAGRAPHS
       On White: a readable column, the first a little larger, in Deep, as the lead (justified on desktop, set left on phones and tablets).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cpd-intro" aria-label="About our CPD">
    <div class="os-wrap os-wrap--read">
      <div class="os-copy">
        <p class="cpd-lead">Crest Cost Consultants provides continuing professional development (CPD) for quantity surveying practices seeking to keep pace with technological change and strengthen their professional capabilities. Our tailored sessions explore practical applications of AI and digital technology in quantity surveying, helping established firms modernise their workflows and emerging quantity surveyors build the practical skills to establish themselves in the profession.</p>
        <p>Drawing on our experience across projects worth more than KES 10.34 billion, we connect technology with the realities of construction, from cost accuracy and government tendering to data centres and sustainable construction. Our focus is on helping quantity surveyors work more efficiently, verify information and exercise sound professional judgement. As technology makes it easier to generate construction estimates and reports, the ability to interrogate the numbers, identify errors and provide accountable professional advice becomes an increasingly important differentiator.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHY BOOK A SESSION
       On Paper: the small label "Why book a session" over the title, then the six reasons as white cards, three to a row (two on
       tablets, one on phones): a line icon on a Deep square beside each name.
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

  <!-- ==================================================================
       OTHER TOPICS WE CAN COVER
       On Paper: the small label over the title, the paragraph, then the ten topics numbered 01-10 on a white card, two to a row (one on
       phones and small tablets), each topic's name in the heading font.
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
    </div>
  </section>

  <!-- ==================================================================
       HOW IT WORKS
       On White: the small label over the title, the four steps down a Teal line (the FAQs page's process design), "The result" on a
       Deep panel, then the closing line centred under a short Teal bar.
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
            <div class="pw-body"><p>We agree on the learning objectives, topics, format and fee to suit your team's needs, existing capabilities and the projects you work on.</p></div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">3</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="cpd-sr">3. </span>We deliver practical CPD</h3>
            <div class="pw-body"><p>Our practitioners lead a focused session connecting AI and technology with real quantity surveying challenges, using practical examples, applied techniques and time for questions and discussion.</p></div>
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
      <p class="oc-close">Our CPD is paid and tailored to your practice. Contact Crest Cost Consultants to discuss your team's development needs and arrange a session.</p>
    </div>
  </section>

  <!-- ==================================================================
       ARRANGE A CPD SESSION FOR YOUR TEAM
       On Paper: the title and its paragraph, then the Our Story page's Deep panel with its line over the Lime button (the Contact Us
       page's message form).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="cpd-arrange" aria-labelledby="cpd-arrange-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="cpd-arrange-title">Arrange a CPD session <span>for your team</span></h2>
        <p class="os-sub">Tell us about your practice, your team's development needs and the topics you'd like to explore. We'll work with you to shape a paid CPD session around your projects, workflows and professional priorities, with a focus on practical learning you can apply in your work.</p>
      </div>
      <div class="oc-book">
        <p class="cpd-tag">Tailored to your team. Available in person or online.</p>
        <a class="oc-btn" href="<?php echo esc_url( home_url( '/contact-us/#cu-form' ) ); ?>">Enquire about a CPD session</a>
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
