<?php
/**
 * About Us page (/about-us/).
 * Used automatically for the page whose URL slug is "about-us" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name,
 * the paragraph and two buttons, the first opening the booking pop-up), then "Quantity Surveyors and Project Managers in Kenya, Supporting
 * Your Projects from Concept to Completion" (#au-concept), the quotes (#crest-say, as on the Our Story page), "Quantity Surveying and
 * Project Management Across Kenya" (#au-across), "What Types of Construction Projects Does Crest Cost Support?" (#au-services: the nine
 * services as cards), "How to Choose Reliable Quantity Surveyors and Project Managers in Kenya" (#crest-edge, the numbered rows),
 * "Contact Crest Cost Consultants Today" (#aw-contact, as on the Areas We Serve page), "Our Quantity Surveying and Project Management
 * Team in Kenya" (#au-team), the founder and his credentials (#au-founder), "How Crest Cost Helps You Protect Your Project Budget"
 * (#au-budget), "Partnerships, Recognitions & Collaborations" (#crest-proof, as on Our Story), "Where We Began" (#os-began, as on Our
 * Story), "Where We're Going" (#au-going), and the booking pop-up.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="crest-page crest-about-us">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and
       centred ("& Project Management Firm" in Teal Dark), the paragraph, then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">About Kenya’s Top Quantity Survey <span>&amp; Project Management Firm</span></h1>
      <div class="ph-text">
        <p>Discover how Crest Cost Consultants can help you establish your project’s true cost, identify savings without compromising quality or safety, and plan its successful delivery.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="#consultation">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       QUANTITY SURVEYORS AND PROJECT MANAGERS IN KENYA, SUPPORTING YOUR PROJECTS FROM CONCEPT TO COMPLETION
       On White: the title on two lines (the second in Teal Dark); the photo (whole, staying in view on desktop; crest_about_images() in
       functions.php) beside the seven paragraphs, "You don't have to manage these pressures..." picked out as the turning point in the
       heading font with a Teal bar; then a Deep panel with the Lime button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-concept" aria-labelledby="au-concept-title">
    <div class="os-wrap">
      <h2 class="os-title os-title--two" id="au-concept-title">Quantity Surveyors and Project Managers in Kenya, <span>Supporting Your Projects from Concept to Completion</span></h2>
      <div class="au-row">
        <figure class="au-photo"><img src="<?php echo esc_url( crest_about_images()['concept'] ); ?>" alt="A construction project manager in Kenya explaining a plot blueprint to a client" loading="lazy" decoding="async"></figure>
        <div class="os-copy">
          <p>At Crest Cost Consultants, we understand how much is riding on a construction project. Months of planning, significant financial commitments and ambitious designs all depend on decisions that must make sense both on paper and on site.</p>
          <p>Whether your architectural practice serves developers, businesses, institutions or Kenyans investing back home, keeping the design, budget and programme aligned is rarely straightforward. Unclear estimates, changing specifications, inconsistent contractor quotations and unexpected costs can put pressure on both the project and your relationship with the client.</p>
          <p>And when cost decisions arrive too late, the options narrow. Redesign becomes more disruptive, savings become harder to identify, and delays can add further expense. Without clear records, explaining what changed and why becomes another challenge.</p>
          <p class="au-turn">You don't have to manage these pressures without dependable commercial support.</p>
          <p>At Crest Cost Consultants, we bring quantity surveying and project management together to help you test costs early, identify opportunities for savings without compromising quality or safety, coordinate project activities and keep expenditure and progress visible throughout delivery.</p>
          <p>Our team brings practical experience across projects worth more than KES 10.34 billion, spanning quantity surveying, contracting, site management, valuations and contract administration. We understand both the decisions made during design and the realities encountered during construction.</p>
          <p>From feasibility and cost planning to tendering, construction and final account, we help you make informed decisions, manage risks and understand where your money goes.</p>
        </div>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save without compromising quality or safety.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       SEE WHAT CLIENTS SAYS ABOUT QUANTITY SURVEY & PROJECT MANAGEMENT SERVICES IN KENYA
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred, with the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">See What Clients Says About <span>Quantity Survey &amp; Project Management Services in Kenya</span></h2>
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

  <!-- ==================================================================
       QUANTITY SURVEYING AND PROJECT MANAGEMENT ACROSS KENYA
       On White: the title on two lines (the second in Teal Dark); the two paragraphs in a readable column; then a Deep panel with the Lime
       button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-across" aria-labelledby="au-across-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="au-across-title">Quantity Surveying and Project Management <span>Across Kenya</span></h2>
      <div class="os-copy">
        <p>Whether you're building in Kenya or investing from abroad, Crest Cost Consultants helps you understand your project's costs, identify potential savings and keep delivery on track.</p>
        <p>From Nairobi to projects nationwide, we support developers, architectural practices, businesses and Kenyans in the diaspora with cost planning, project management and construction oversight. Virtual consultations are available, with site visits arranged according to project needs.</p>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHAT TYPES OF CONSTRUCTION PROJECTS DOES CREST COST SUPPORT?
       On Paper: the title on two lines (the second in Teal Dark) and the two lines under it; the nine services as white cards, three to a
       row (two on tablets, one on phones), each with a line icon on a Deep square beside its name, the opening paragraph in Deep, the second
       paragraph, then its five points under a fine line, a Teal tick beside each.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-services" aria-labelledby="au-services-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-services-title">What Types of Construction Projects <span>Does Crest Cost Support?</span></h2>
        <p class="os-sub">Crest Cost Consultants provides quantity surveying and project management for developers, architectural practices, engineering firms, businesses, government, NGOs, and institutions.</p>
        <p class="os-sub">We support projects from feasibility and cost planning to tendering, construction oversight and final accounts. Our services help control costs, identify savings without compromising quality or safety, manage programme risks and keep project expenditure accountable.</p>
      </div>
      <div class="au-svcs">
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8 11h2M12 11h2M16 11h0M8 15h2M12 15h2M8 18h8"/></svg></span><h3 class="au-svc__name">Project Feasibility &amp; Cost Planning</h3></div>
          <p class="au-svc__lead">Before committing your money, understand what your project is likely to cost and whether your budget supports your vision.</p>
          <p>We assess project costs early, identify major cost drivers and help you make informed decisions before design commitments become expensive to change.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Project feasibility and preliminary cost estimates</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Design-stage cost planning and updates</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Budget assessment and cost-risk identification</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Construction cost projections and assumptions</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Cost planning for phased developments</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg></span><h3 class="au-svc__name">Bills of Quantities &amp; Cost Estimates</h3></div>
          <p class="au-svc__lead">A reliable budget starts with properly measured work and realistic pricing. Missing items, unclear specifications and outdated rates can leave you facing unexpected costs when contractors submit their bids.</p>
          <p>We translate project information into clear, measurable cost documents that support budgeting, tendering and cost control.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Bills of Quantities (BOQs/BQs)</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Construction cost estimates</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Pre-tender estimates</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Measurement and quantity checks</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Cost assumptions, inclusions and exclusions</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0zM18 7l-3 7a3 3 0 0 0 6 0z"/></svg></span><h3 class="au-svc__name">Value Engineering &amp; Cost Optimisation</h3></div>
          <p class="au-svc__lead">Reducing construction costs should never mean compromising structural safety, security, quality or essential performance.</p>
          <p>We assess design and specification alternatives to identify unnecessary expenditure and better-value solutions while protecting what matters to your project.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Costed design and specification alternatives</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Material and construction-method comparisons</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Identification of unnecessary costs</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Value engineering and cost optimisation</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Quality, durability and performance considerations</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 6h16v12H4z"/><path d="m4 7 8 6 8-6M9 21h6"/></svg></span><h3 class="au-svc__name">Tender Preparation &amp; Procurement</h3></div>
          <p class="au-svc__lead">Contractor prices are difficult to compare when bidders price different scopes or leave important work out. Choosing the lowest figure without understanding these differences can expose your project to additional costs.</p>
          <p>We help prepare clear tender documentation and assess bids so you can make informed procurement decisions.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Tender documentation and BOQ preparation</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Contractor bid evaluation and comparison</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Review of exclusions and qualifications</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Identification of provisional sums and pricing gaps</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Procurement advice and recommendations</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 2v4M16 2v4M7 13h6M7 16h9"/></svg></span><h3 class="au-svc__name">Project Management &amp; Construction Oversight</h3></div>
          <p class="au-svc__lead">A project needs more than a budget. Activities, people, decisions and deadlines must work together to keep delivery moving.</p>
          <p>We help coordinate project activities, monitor progress and identify risks that could affect cost, quality or completion.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Project planning and programme monitoring</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Consultant and contractor coordination</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Progress reporting and site oversight</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Risk and issue tracking</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Decision and action monitoring</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><ellipse cx="12" cy="6" rx="7" ry="3"/><path d="M5 6v6c0 1.7 3.1 3 7 3s7-1.3 7-3V6M5 12v6c0 1.7 3.1 3 7 3s7-1.3 7-3v-6"/></svg></span><h3 class="au-svc__name">Cost &amp; Commercial Management</h3></div>
          <p class="au-svc__lead">Without consistent cost reporting, it becomes difficult to know what has been spent, what remains committed and where the final project cost is heading.</p>
          <p>We provide commercial oversight to help you track expenditure, assess changes and maintain visibility from construction through completion.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Budget and expenditure tracking</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Cost-to-complete forecasts</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Variation and commitment registers</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Cost reporting and budget updates</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Final-account monitoring</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><h3 class="au-svc__name">Contract Administration, Valuations &amp; Variations</h3></div>
          <p class="au-svc__lead">Payment claims and variations can affect your budget long before the final account is agreed. Each needs to be assessed against the work undertaken, contractual requirements and approved changes.</p>
          <p>We provide quantity surveying and commercial support to help keep payments and changes properly evaluated and documented.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Interim valuations and payment assessments</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Variation pricing and evaluation</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Review of supporting cost information</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Change and approval records</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Final-account preparation and review</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5M8 10.5h5"/></svg></span><h3 class="au-svc__name">Construction Cost Audits &amp; Forensic Reviews</h3></div>
          <p class="au-svc__lead">When project expenditure differs from expectations, you need to understand where the money went and why. Unexplained costs, questionable rates and undocumented changes can make accountability difficult.</p>
          <p>We examine available project and cost records to identify discrepancies, assess expenditure and clarify the issues requiring attention.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>BOQ and estimate reviews</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Contractor quotation and payment reviews</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Variation and expenditure analysis</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Budget-to-actual cost comparisons</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Documented findings and recommendations</span></li>
          </ul>
        </article>
        <article class="au-svc">
          <div class="au-svc__top"><span class="au-svc__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3 2 20h20z"/><path d="M12 10v4M12 17h.01"/></svg></span><h3 class="au-svc__name">Claims Assessment &amp; Construction Dispute Support</h3></div>
          <p class="au-svc__lead">Construction disagreements often involve disputed measurements, valuations, variations, delays or final accounts. Clear commercial records help establish what was claimed, what can be substantiated and where differences remain.</p>
          <p>We provide quantity surveying and cost-related analysis to support informed negotiations and dispute-resolution processes.</p>
          <ul class="au-svc__list">
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Assessment of disputed costs and quantities</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Review of variations and payment claims</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Final-account dispute analysis</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Examination of supporting project records</span></li>
            <li><span class="au-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span><span>Commercial evidence and cost reporting</span></li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       HOW TO CHOOSE RELIABLE QUANTITY SURVEYORS AND PROJECT MANAGERS IN KENYA
       The numbered rows on Deep, as on the Diaspora, Developers and Areas We Serve pages (it shares their styles, #crest-edge): the title
       centred on two lines (the second in Teal), the opening paragraph in a readable column, the eight points as numbered rows; then the
       booking panel (the Our Story page's, here outlined on the Deep band) with the Lime button (it opens the booking pop-up) and its line.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">How to Choose Reliable Quantity Surveyors <span>and Project Managers in Kenya</span></h2>
      </div>
      <div class="eg-intro">
        <p>Choosing the right team can protect your investment from unnecessary costs, poor coordination and budget overruns. At Crest Cost Consultants, we combine quantity surveying and project management to help you control costs without compromising quality, security or safety.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Honest Project Assessments</h3>
            <div class="eg-body">
              <p>We assess your budget, design and project risks early, helping you understand the likely cost and where savings are possible.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Guaranteed Cost Savings</h3>
            <div class="eg-body">
              <p>We guarantee 7–10% project cost savings when engaged from the start, without compromising quality, security or safety. In our experience, projects where we become involved only after the contractor is on site commonly overspend by at least 25%.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Clear and Transparent Fees</h3>
            <div class="eg-body">
              <p>We define our scope, deliverables and fees upfront, helping you budget for professional services and avoid unexpected costs.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Consistent Communication</h3>
            <div class="eg-body">
              <p>We keep you informed about expenditure, progress, programme risks and decisions that could affect your budget.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">Experience You Can Examine</h3>
            <div class="eg-body">
              <p>Our team has worked on projects worth more than KES 10.34 billion, across quantity surveying, contracting, site management, project management and contract administration.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">Practical, Client-Focused Advice</h3>
            <div class="eg-body">
              <p>We identify unnecessary costs, challenge questionable rates and compare alternatives without compromising essential quality, safety or performance.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Integrated Cost and Project Management</h3>
            <div class="eg-body">
              <p>We bring budgets, programmes, coordination and progress into one picture, helping you manage the project from feasibility to final account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">08</span>
            <h3 class="eg-name">Support from Feasibility to Final Account</h3>
            <div class="eg-body">
              <p>We help you understand what your project will cost, where you could save and how to keep expenditure under control as work progresses.</p>
            </div>
          </li>
      </ol>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       CONTACT CREST COST CONSULTANTS TODAY
       The same design as "Contact Crest Cost Consultants Today" on the Areas We Serve page (it shares its styles, #aw-contact): on White, the
       title and its two lines; the four ways to reach us as link cards (call, WhatsApp, email, the office in Google Maps); then the Deep
       panel with the Lime button (it opens the booking pop-up). The phone number, email address and office map come from functions.php
       (CREST_PHONE, CREST_EMAIL, CREST_MAP_URL).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="aw-contact" aria-labelledby="aw-contact-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="aw-contact-title">Contact Crest Cost Consultants <span>Today</span></h2>
        <p class="os-sub">Book a Project Feasibility Consultation to find out how much your project will cost and where you could save without compromising quality or safety. Nairobi consultations are free and carry no obligation.</p>
        <p class="os-sub">Call us, chat with us on WhatsApp, send us an email or visit our Nairobi office to discuss your project.</p>
      </div>
      <div class="aw-ways">
        <a class="aw-way" href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M5 3h4l2 5-2.5 1.5a11 11 0 0 0 6 6L16 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 5a2 2 0 0 1 2-2z"/></svg></span><span class="aw-way__name">Call Us</span><span class="aw-way__val"><span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', CREST_PHONE ) ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20l1.3-3.9A8 8 0 1 1 8 19z"/><path d="M9 10h.01M12 10h.01M15 10h.01"/></svg></span><span class="aw-way__name">Chat With Us</span><span class="aw-way__val">WhatsApp <span class="aw-nw"><?php echo esc_html( CREST_PHONE ); ?></span></span></a>
        <a class="aw-way" href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></span><span class="aw-way__name">Email Us</span><span class="aw-way__val"><?php echo str_replace( '@', '@<wbr>', esc_html( CREST_EMAIL ) ); ?></span></a>
        <a class="aw-way" href="<?php echo esc_url( CREST_MAP_URL ); ?>" target="_blank" rel="noopener"><span class="aw-way__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><span class="aw-way__name">Visit Our Office</span><span class="aw-way__val">Royal Offices, 4th Floor, Room 49, Mogotio</span><span class="aw-way__note">Parking is available. Virtual consultations can also be arranged.</span></a>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       OUR QUANTITY SURVEYING AND PROJECT MANAGEMENT TEAM IN KENYA
       On Paper: the title on two lines (the second in Teal Dark) and the opening line under it; the four paragraphs beside the team photo
       (whole, on the right; crest_about_images() in functions.php); then the Deep booking panel. Tablets and phones: the photo first.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-team" aria-labelledby="au-team-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-team-title">Our Quantity Surveying and Project Management <span>Team in Kenya</span></h2>
        <p class="os-sub">Choosing the right construction consultants can make a significant difference to your project's cost, quality and delivery.</p>
      </div>
      <div class="au-team">
        <div class="os-copy">
          <p>At Crest Cost Consultants, we combine quantity surveying, contracting and site-management experience to help you make informed decisions, control expenditure and identify savings without compromising quality, security or safety.</p>
          <p>Our team has worked on projects worth more than KES 10.34 billion, bringing practical insight into construction costs, valuations, contract administration and project delivery.</p>
          <p>We keep you informed through clear cost reports, progress updates and documented decisions, so you understand where your money goes, what needs attention and how changes affect your budget and programme.</p>
          <p>From feasibility to final account, we work alongside you to protect your investment and keep your project commercially grounded.</p>
        </div>
        <figure class="au-photo"><img src="<?php echo esc_url( crest_about_images()['team'] ); ?>" alt="A group of quantity surveyors in Kenya collaborating on a building design" loading="lazy" decoding="async"></figure>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
        <p>Find out how much your project will cost, and where you could save.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       STEPHEN MWANGI | FOUNDER & LEAD QUANTITY SURVEYOR
       On White: the name, then "Founder & Lead Quantity Surveyor" on its own line in Teal Dark (the " | " between them is kept for search
       engines and screen readers, not shown); the opening paragraph under it. "Professional Credentials & Continuing Development" as a
       heading over five cards, three then two (centred): each with its logo on a white tile (the accreditation logos in
       crest_accreditation_logos() in functions.php; the scales of justice for arbitration), its name and its words. The credentials still being worked
       towards have a dashed outline, as on the home page's accreditations. Then the closing paragraph, centred, a short Teal bar above it.
       The RICS and PMP links are set in CREST_RICS_URL and CREST_PMP_URL in functions.php.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="au-founder" aria-labelledby="au-founder-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="au-founder-title">Stephen Mwangi<span class="au-pipe"> | </span><span>Founder &amp; Lead Quantity Surveyor</span></h2>
        <p class="os-sub">Stephen Mwangi founded Crest Cost Consultants to bring greater financial integrity and accuracy to construction. He holds a Bachelor’s degree in Quantity Surveying, graduating with Second Class Upper honours, and combines professional training with practical experience in quantity surveying, cost management, project management and site management.</p>
      </div>
      <h3 class="au-cred__head">Professional Credentials &amp; Continuing Development</h3>
      <div class="au-creds">
        <article class="au-cred">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['BORAQS'] ); ?>" alt="BORAQS" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">BORAQS Registration</h4>
          <p>Stephen is registered with the Board of Registration of Architects and Quantity Surveyors (BORAQS), Kenya’s statutory regulator for the profession. This establishes his professional standing in Kenya’s quantity surveying sector.</p>
        </article>
        <article class="au-cred">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['IQSK'] ); ?>" alt="IQSK" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">IQSK Membership</h4>
          <p>As a member of the Institute of Quantity Surveyors of Kenya (IQSK), he maintains a connection to the country’s professional quantity surveying community.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['RICS'] ); ?>" alt="RICS" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">Working Towards RICS Membership</h4>
          <p>The Royal Institution of Chartered Surveyors (RICS) sets internationally recognised professional standards. Its assessment framework covers technical competence and professional conduct, strengthening the standards Stephen is working towards in cost planning, procurement and commercial management. <a href="<?php echo esc_url( CREST_RICS_URL ); ?>" target="_blank" rel="noopener">Learn about RICS membership</a>.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><img src="<?php echo esc_url( crest_accreditation_logos()['PMP'] ); ?>" alt="PMP" loading="lazy" decoding="async"></div>
          <h4 class="au-cred__name">Working Towards PMP Certification</h4>
          <p>The Project Management Professional (PMP) certification from the Project Management Institute (PMI) assesses project leadership, including the management of people, processes and priorities. This complements Crest Cost’s integrated approach to cost control and project delivery. <a href="<?php echo esc_url( CREST_PMP_URL ); ?>" target="_blank" rel="noopener">Learn about PMP certification</a>.</p>
        </article>
        <article class="au-cred au-cred--wip">
          <div class="au-cred__logo"><span class="au-cred__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3v18M5 21h14M6 7h12M6 7l-3 7a3 3 0 0 0 6 0zM18 7l-3 7a3 3 0 0 0 6 0z"/></svg></span></div>
          <h4 class="au-cred__name">Working on Training in Arbitration</h4>
          <p>Stephen also intends to pursue arbitration training or certification to deepen his understanding of construction disputes involving valuations, variations, claims and final accounts.</p>
        </article>
      </div>
      <p class="au-cred__close">These professional-development goals reflect a consistent ambition: to combine accurate cost advice, practical construction knowledge and stronger project management to help clients make better-informed decisions and protect their investments.</p>
    </div>
  </section>

  <!-- ==================================================================
       HOW CREST COST HELPS YOU PROTECT YOUR PROJECT BUDGET
       On Paper: the title on two lines (the second in Teal Dark); the paragraphs in a readable column, the guarantee on a Deep panel
       between them, its figure in Lime.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="au-budget" aria-labelledby="au-budget-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="au-budget-title">How Crest Cost Helps You <span>Protect Your Project Budget</span></h2>
      <div class="os-copy">
        <p>At Crest Cost Consultants, we combine quantity surveying and project management to help architectural practices keep costs, design and programme aligned from feasibility to final account.</p>
        <p>Early involvement matters. Once design decisions are fixed or construction begins, opportunities to avoid unnecessary costs become harder to capture. We help you test costs early, compare alternatives and identify risks before they become expensive changes.</p>
        <p class="au-guarantee">We guarantee <strong>7–10% project cost savings</strong> when engaged from the start, without compromising quality, security or safety.</p>
        <p>We also believe in clear professional fees, defined deliverables and transparent cost reporting, so you know what our services cover and where your project stands.</p>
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

  <!-- ==================================================================
       WHERE WE BEGAN
       The same design as "Where We Began" on the Our Story page (it shares its styles, #os-began): on Paper, the title, its first sentence
       as the line under it; then the photo (whole, staying in view on desktop; crest_our_story_images() in functions.php) beside the
       story, read down a Teal line with a dot at each step; "That experience showed him..." as the turn in the story, in Teal Dark.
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
          <li><p>His subsequent work took him across contractor-side quantity surveying, the Equity Bank headquarters project in Upper Hill, site management and quantity surveying at Absa Bank Kenya PLC Rongai branch, and a stalled Rubis Energy Kenya petrol-station project where he spent months dealing with construction realities firsthand.</p></li>
          <li><p>These experiences shaped the thinking behind Crest Cost Consultants: combine financial integrity, uncompromising accuracy and practical construction experience to help clients protect their investments.</p></li>
          <li><p>Today, we bring quantity surveying and project management together to help clients understand what their projects should cost, control expenditure and make informed decisions from feasibility to final account.</p></li>
        </ol>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHERE WE'RE GOING
       A Deep band, as "Our Growth" on the Our Story page: the title centred ("We're Going" in Teal), the paragraph in a readable column,
       the measuring scale along its foot.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="au-going" aria-labelledby="au-going-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="au-going-title">Where <span>We’re Going</span></h2>
      <div class="os-copy">
        <p>We’re building a technology-driven, AI-focused practice that makes quantity surveying and project management more accurate, efficient and insightful, without compromising the professional principles and human judgement that protect our clients. We’re also working towards more environmentally conscious cost planning, considering construction’s wider footprint, from raw-material extraction and embodied carbon to resource use and forest loss, and exploring greener alternatives where practical. Beyond individual projects, we aim to lead through shared knowledge, mentorship and community, nurturing the next generation of construction professionals to think beyond profits and consider their responsibility to people, communities and the planet.</p>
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
