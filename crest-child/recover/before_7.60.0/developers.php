<?php
/**
 * Developers page (/developers/).
 * Used automatically for the page whose URL slug is "developers" (see crest_child_page_files() in functions.php).
 *
 * The first sections are copies of the home page's (front.php), as on the Diaspora page: the hero, then "Companies We Have Worked With",
 * the key figures and "Accreditations, memberships & recognitions", and the booking pop-up. They share the home page's styles and scripts,
 * and the same lists in functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()),
 * so a logo or figure changed there changes here too. The hero's headline, line and points are this page's own.
 * Then "Reputable Project Managers in Kenya for Developers", "Quantity Surveyors in Kenya Who Know Why Developments Stall" and
 * "Project Management Services in Kenya for Property Developers" (in the design of the Diaspora page's #crest-abroad, #crest-wrong
 * and #crest-pm), then the client quotes (#crest-say), the free consultation (#crest-consult), the numbered rows (#crest-edge)
 * and the views with photos (#crest-fit), the quotes again (#crest-say-again), the comparison (#crest-compare) and "Finish with
 * Their Margin Intact" (#crest-win), as on the Diaspora page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hero_images = crest_hero_images();
?>
<main id="content" class="crest-page crest-developers">

  <!-- ==================================================================
       1. HERO (as on the home page, with this page's own headline, line and points)
       ================================================================== -->
  <section id="crest-hero" aria-labelledby="crest-hero-title">

    <!-- Background slider: photos listed in crest_hero_images() in functions.php -->
    <div class="ch-slides" aria-hidden="true">
  <?php foreach ( $hero_images as $i => $url ) : ?>
      <?php if ( 0 === $i ) : ?>
      <div class="ch-slide is-on" style="background-image:url('<?php echo esc_url( $url ); ?>')"></div>
      <?php else : ?>
      <div class="ch-slide" data-bg="<?php echo esc_url( $url ); ?>"></div><!-- loaded by script.js once the page has loaded -->
      <?php endif; ?>
  <?php endforeach; ?>
    </div>

    <div class="ch-wrap">
      <!-- the eyebrow, with a row of client logos and the client count beside it (crest_proof_faces() in functions.php) -->
      <div class="ch-top">
        <?php crest_proof_faces(); ?>
        <p class="ch-eyebrow">Free Project Cost Review. <em>Limited Slots</em></p>
      </div>

      <div class="ch-grid">
        <div class="ch-left">
          <div class="ch-head">
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">in</span></span> <span class="w"><span style="--i:3">Kenya</span></span> <span class="w"><span style="--i:4">for</span></span></span> <span class="ln"><span class="w"><span style="--i:5">Property</span></span> <span class="w"><span style="--i:6" class="ch-key">Developers</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Quantity surveyors for property developers, co-developers, financiers and project teams. We’re all about cost clarity, numbers that make sense, and a development you know is feasible before you commit to a contractor.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average saving on project cost when we start early.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Know whether it works before you commit capital.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No variation and no payment certificate goes unchecked.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A team that has run sites, not just priced them.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A Bill of Quantities with no gaps.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Guaranteed accountability.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Savings that never touch the structure.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">One firm from feasibility to final account.</span></li>
          </ul>

          <div class="ch-cta-row">
            <a class="ch-cta" href="#crest-form">Book Free Project Cost Review</a>
            <a class="ch-cta2" href="#consultation">Hire Us</a>
          </div>
        </div>

        <div class="ch-side">
          <div class="ch-offer">
            <h2 class="ch-offer__title" id="ch-offer-title">Get A Free Cost Review &amp; Custom Quote</h2>
            <ul class="ch-offer__points">
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">No-obligation to hire us</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Discover Potential Savings</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Friendly Expert Support</span></li>
              <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Personalised Quotation</span></li>
            </ul>
            <?php crest_reviewed_logos(); ?>
          </div>
          <?php crest_hero_form(); ?>
        </div>

        <!-- the arrow from "Developers" to the form (wide screens; script.js draws its path) -->
        <svg class="ch-arrow" aria-hidden="true" focusable="false"><path class="ch-arrow__line" d=""/><path class="ch-arrow__head" d=""/></svg>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       COMPANY LOGOS AND KEY FIGURES (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos())
       ================================================================== -->
  <section id="crest-proof" aria-label="Companies we have worked with and key figures">
    <!-- measuring-rule strip directly under the hero -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <div data-reveal>
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>

      <dl class="pf-stats" data-reveal>
        <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
          <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
        <?php endforeach; ?>
      </dl>

      <div data-reveal>
        <h2 class="pf-head">Accreditations, memberships &amp; recognitions</h2>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       2. REPUTABLE PROJECT MANAGERS IN KENYA FOR DEVELOPERS
       The same design as "Reputable Project Managers for Kenyans Building from Abroad" on the Diaspora page (it shares its styles, #crest-abroad):
       the title centred, the opening line under it; a photo beside the first paragraphs (crest_developers_image() in functions.php),
       then the rest in one readable column.
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Reputable Project Managers in Kenya <span>for Developers</span></h2>
      <p class="ab-lead">If you’re developing apartments, mixed-use property, student housing or any income-producing building in Kenya, and you’re about to commit more capital or you’re already deep in a build, this is for you.</p>

      <div class="ab-story">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_developers_image() ); ?>" alt="A property developer and a quantity surveyor, before and after the construction of modern apartments" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>Crest Cost Consultants has worked with 50+ clients on projects worth more than KES 10.34 billion, spanning residential, commercial, industrial, government and infrastructure work. A large share of that sits in development projects, where the money is committed in stages, the margins are tight and the cost of a mistake lands on the owner. That is the work we know best, and it is the work this page is about.</p>
          <p>You already know how a development really feels. The land is bought. The bank has released the first tranche. Buyers have paid their deposits and are asking for updates. Then month-end arrives, the contractor’s certificate lands on your desk, and you sign it without being sure it is right, because the site stops if you don’t.</p>
          <p>Nobody tells you how often that moment comes round. Each time, you are making a call on a number you can’t fully check, with a lender on one side and buyers on the other. And you’re doing it while running everything else: sales, approvals, financing and the contractor himself.</p>
        </div>
      </div>

      <div class="ab-body ab-body--after">
        <p>You are not alone in that, and you haven’t missed something obvious. We’ve watched developers go through it, and we have also stood on the other side. The Crest Cost Consultants team has worked for contractors, managed live sites and put the valuations together himself. We know how a rate gets padded, how a variation gets presented and how a claim gets built. That is why we also know when one doesn’t hold up.</p>
        <p>Crest Cost Consultants was built for exactly this moment. It exists for the developer who needs someone independent in the room when the money is committed, spent and claimed, someone whose only job is to make sure the numbers hold from the first budget to the final account.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEYORS IN KENYA WHO KNOW WHY DEVELOPMENTS STALL
       The same design as "Quantity Surveyors for Kenyans Building from Abroad Who Understand How Projects Back Home Go Wrong" on the
       Diaspora page (it shares its styles, #crest-wrong): the title on Paper; the problem as two halves of the page; the four checks on
       Deep, two by two; then a photo beside the closing paragraphs (crest_developers_close_image() in functions.php).
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Surveyors in Kenya <span>Who Know Why Developments Stall</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may have hired a quantity surveyor before. The BQ looked professional and the budget seemed reasonable, but then the contractor’s certificates arrived and the numbers stopped matching. Or the consultant went quiet and came back with an invoice.</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>That isn’t bad luck. It’s what happens when costing follows a template instead of your project. Rates from last year don’t fit this year’s material prices and interest costs. A generic estimate misses your design and your location. Variations agreed on site and scribbled on scattered paper can’t be tracked against your budget, so nobody can say where the money went. In a development, you find out when the bank asks.</p>
      </div>
    </div>

    <!-- the four checks (the same names and icons as on the home and Diaspora pages) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">Crest Cost Consultants treats your development as neither a file nor a spreadsheet.</span> We built it around four checks:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We test every rate against today’s prices and competing quotes, so an outdated number never reaches your lender.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual drawings, finishes and site, so your budget fits the building you’re making.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record each variation and check each certificate against your original plan, so you can explain every shilling to a bank or a buyer.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> The team at Crest Cost Consultants has collectively worked on the contractor’s side and run sites. We use that to judge whether a number makes sense on a real site, and we never recommend a saving that weakens a structural requirement.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_developers_close_image() ); ?>" alt="A property developer’s journey from a bare plot to a finished commercial building" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>Clients tell us what they value: honest advice, accurate numbers and knowing where they stand financially. That comes from <strong>50+ clients</strong> and projects worth more than <strong>KES 10.34 billion</strong>, much of it in development work.</p>
          <p class="wr-last">We don’t just calculate what your development might cost. We question the assumptions, track every change and challenge the costs that deserve it, so the project you finish is the one you planned.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       4. PROJECT MANAGEMENT SERVICES IN KENYA FOR PROPERTY DEVELOPERS
       The same design as "Project Management Services for Kenyans Building from Abroad" on the Diaspora page (it shares its styles, #crest-pm):
       each stage's name on a Deep panel that stays in view, its services as numbered cards beside it; each card ends with its outcome line.
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Project Management Services in Kenya <span>for Property Developers</span></h2>
        <p class="pm-sub">Every stage of your development is a cost decision. Crest Cost Consultants helps you make each one with the numbers in front of you.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before Construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Feasibility &amp; Cost Planning</h4>
              <p>Before you commit the land, the loan or the deposits, Crest Cost Consultants shows you what the development should cost, how much funding it needs and when the return starts.</p>
              <p class="pm-out">You know it works before it starts costing you money.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project Management</h4>
              <p>We coordinate project planning, scope definition, professional inputs, programmes, resources and key decisions to ensure the development progresses in line with your commercial objectives, budget and delivery expectations.</p>
              <p class="pm-out">Keep every aspect of the development aligned from inception.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Bills of Quantities &amp; Cost Estimation</h4>
              <p>We prepare or review your Bill of Quantities and hunt for omissions, wrong quantities and padded rates.</p>
              <p class="pm-out">You never take a number to the bank that hasn’t been tested.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Value Engineering</h4>
              <p>We find cheaper ways to get the same function and finish, and cut scope that doesn’t earn its cost. Structural requirements are never touched.</p>
              <p class="pm-out">You protect the unit margin without changing the building buyers expect.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Tender &amp; Procurement</h4>
              <p>We run competitive tenders, compare contractor and subcontractor quotes line by line and negotiate rates.</p>
              <p class="pm-out">You choose who builds on evidence, not on the first price.</p>
            </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During Construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Construction Project Management</h4>
              <p>We coordinate construction activities, contractors and subcontractors, monitor progress against project schedules, manage resources and address delivery challenges to keep the works aligned with the approved scope, budget, timelines and commercial objectives.</p>
              <p class="pm-out">Keep construction coordinated, on schedule and under control.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Contract Administration &amp; Final Accounts</h4>
              <p>We check every certificate against the work done, assess each variation and claim, and manage the final account through to the end.</p>
              <p class="pm-out">You pay for what was built, and the project closes with the numbers reconciled.</p>
            </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After Construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Forensic Audit &amp; Dispute Support</h4>
              <p>If costs have jumped, a claim has landed or the final account won’t settle, we go through the records, quantities, rates and contract.</p>
              <p class="pm-out">You get an independent position when the numbers have stopped making sense.</p>
            </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. WHAT DEVELOPERS SAY ABOUT WORKING WITH A QUANTITY SURVEYOR IN KENYA
       The same design as the client quotes on the home and Diaspora pages (it shares their styles and slider, #crest-say): one quote at a
       time, large, on a Deep panel; script.js adds the arrows and dots and moves on every few seconds.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Developers Say About Working <span>with a Quantity Surveyor in Kenya</span></h2>
        <p class="rv-sub">Calm, clear and in control: clients on what Crest Cost Consultants did for their project.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I was able to do the math. I was able to understand the financial side of the project, so my focus shifted to finding people willing to invest.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       6. FREE QUANTITY SURVEY CONSULTATION FOR DEVELOPERS IN KENYA
       The same design as "Talk to Us from Wherever You Live" on the Diaspora page (it shares its styles, #crest-consult): the title and
       where the office is; one white card with the offer, who you'll be speaking to, what you'll leave with (a ticked list), why before
       the contractor and who the call is for; then how it works in two columns of plain paragraphs, the call and WhatsApp in the Teal
       Dark panel across the foot.
       ================================================================== -->
  <section id="crest-consult" aria-labelledby="crest-consult-title">
    <div class="cs-wrap">
      <div class="cs-head" data-reveal>
        <h2 class="cs-title" id="crest-consult-title">FREE Quantity Survey Consultation <span>for Developers in Kenya</span></h2>
        <p class="cs-sub">Crest Cost Consultants is based at Royal Offices, 4th Floor, Room 49, Mogotio Road, Westlands, Nairobi with parking available for clients visiting the office. Our premises are also friendly to people with disabilities. For clients who prefer not to travel, consultations can also be conducted virtually.</p>
      </div>

      <div class="cs-card" data-reveal>
        <p class="cs-offer">For a limited time, we’re offering a free, no-obligation project viability call, worth KES 60,000, so you know where your project stands before you sign with a contractor or release a lender’s drawdown. Whether you’re appraising a plot, holding drawings, comparing tenders, selling off-plan or already on site, the call starts from where you are.</p>
        <div class="cs-who">
          <h3 class="cs-who__head">Who you’ll be speaking to</h3>
          <p class="cs-offer">Your call is led by QS Stephen Mwangi, Lead QS and founder of Crest Cost Consultants, in person at our Nairobi office or by video. He has worked on projects worth KES 10.34 billion, across residential, commercial, industrial and government work, and data centres delivered from start to finish. You are not handed to a junior. The person who reads your numbers is the person who signs them.</p>
        </div>
        <div class="cs-covers">
          <p class="cs-covers__lead"><span class="cs-covers__note">A quantity surveyor (QS) checks what a project should cost against what you are being charged, from first sketch to final account.</span> In one call you will leave with:</p>
          <ul class="cs-list">
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A budgetary range for your project, per square metre (or per megawatt), with rates and assumptions written down.</strong> It is a range before the design is final, and the bill of quantities (BOQ) gives the exact figure later. A block budgeted at KES [X] per sqm when the finish you’ve promised buyers needs closer to KES [Y] is a margin problem found before launch, not after.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A cash-flow read.</strong> Month by month: equity, bank drawdowns and buyer deposits, when your funding is tightest and when sales income starts to carry the project.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">Where you are on the map of a build.</strong> The six stages, and which savings are still open before the design freezes.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">The cost leaks.</strong> The three expensive mistakes made before the first brick, and the five little-known places cost leaks on a development, from pricing to final account, with the two that matter most for yours.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A spot check of one contractor price list, certificate or variation.</strong> Bring one. We compare a sample of lines with current Nairobi rates and tell you what looks high before you pay.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A value engineering shortlist.</strong> Two or three elements worth questioning before the design is frozen, with the same function and look at lower cost. We never trade structure for savings.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A procurement recommendation.</strong> Traditional or design-and-build, open or closed tender, matched to your funding and programme.</span></li>
            <li><span class="cs-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span><strong class="cs-lede">A one-page summary and a [12]-point developer cost-control checklist, to take to every contractor and lender meeting.</strong></span></li>
          </ul>
        </div>
        <div class="cs-after">
          <p class="cs-why"><strong>Why before the contractor:</strong> the biggest savings sit before the design is frozen. Brought in later, the same project loses most of them.</p>
          <p class="cs-offer">This call is for you if you have land and a brief, funding in place or in progress, and either designs not yet frozen or no contractor signed. It is not for you if you want a stamp on someone else’s numbers or a way to punish a contractor. We also don’t certify structural safety.</p>
        </div>
      </div>

      <div class="cs-how">
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 4V3h6v1M9 13l2 2 4-4"/></svg></span><p>You don’t need to be ready or have everything in order. Tell us briefly about your project and choose how you’d like to meet: at our office, by video, or on site. Bring drawings or a brief, the location, your funding structure and, if you have one, a contractor price list or certificate. Based abroad? Video works from anywhere. Just mention your location on the form, and we’ll set the time around your time zone.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4M16 3v4"/></svg></span><p>Upon submitting the form, you will get confirmation that we’ve received your request. We’ll then take 2 business days to prepare, so your 90-minute call is about your project, not generic advice, and we’ll hold it in the format you picked.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span><p>Site inspections are free within Nairobi, where we can usually arrange them at short notice. If you have a site manager or project lead you trust, mention them on the form. We’ll agree a time with them to meet at the plot, and you join by video, so we walk the site together and you can ask questions live. If you don’t have anyone on site, we’ll inspect it ourselves, send you photos and a short written note, and talk you through what we found. Outside Nairobi, you cover travel and accommodation, agreed with you upfront, or we meet by video.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 3l8 3v6c0 4.5-3.4 8.2-8 9-4.6-.8-8-4.5-8-9V6z"/><path d="M9 12l2 2 4-4"/></svg></span><p>We send a proposal only if we are a fit, and if we are not, we say so.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg></span><p>The form takes about 3.5 minutes. It only asks for what we need to understand how we can best help you, so have the key details handy and it’ll go quickly. You’ll get everything in plain language, and you’re free to take it elsewhere. No pressure, no obligation to hire us, and your details stay confidential and are used only for this call.</p></div>
        <div class="cs-how__item"><span class="cs-how__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.6-3.6 3.2-6 6.5-6s5.9 2.4 6.5 6M16 4.6a3.5 3.5 0 0 1 0 6.8M18 14.3c1.9.9 3.2 2.9 3.5 5.7"/></svg></span><p>Not the only one deciding? Add the name and role of the other person on the form (a co-director, financier, architect or project manager). We’ll arrange for them to join, so the advice covers everyone involved.</p></div>
        <div class="cs-talk cs-talk--wide">
          <p>Want to talk before you submit?</p>
          <p class="cs-talk__line">Call <a class="cs-link" href="tel:+254700903141">+254 700 903141</a> or chat with us now on <a class="cs-link" href="https://wa.me/254700903141" target="_blank" rel="noopener">WhatsApp</a>.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       7. PROJECT MANAGERS IN KENYA WHO PROTECT DEVELOPERS FROM THE COST NOBODY SEES COMING
       The same design as "What Makes Us Different..." on the Diaspora page (it shares its styles, #crest-edge): a Deep band, the title
       centred, the three opening paragraphs in a readable column, the six points as numbered rows, then the closing statement, centred.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Project Managers in Kenya Who Protect Developers <span>from the Cost Nobody Sees Coming</span></h2>
        <p class="eg-sub">Crest Cost Consultants keeps your whole commercial picture in one pair of hands, from feasibility to final account.</p>
      </div>
      <div class="eg-intro">
        <p>On a development, everyone sees a slice. The architect sees the drawings. The contractor sees the work. Your project manager sees the programme. Almost nobody sees what the changes are doing to your budget, and that gap is where margin disappears.</p>
        <p>Crest Cost Consultants fills it. Our team has worked on the contractor’s side, run live sites and priced the work, so we know how a rate gets padded and how a claim gets built. We also know that construction is a chain: the drawings set the quantities, the quantities set the tender, the tender sets the budget, the budget sets your financing, and every link ends in your pocket.</p>
        <p>That’s why we don’t treat your development as a document to be completed. We treat it as your capital becoming a building, and we watch that conversion closely.</p>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Early Cost Control: 7%-10% Average Saving</h3>
            <div class="eg-body">
              <p>By the time a contractor is on site, most big cost decisions are already made. Crest Cost Consultants joins at feasibility, design and tender, while you can still question scope, compare options and test rates. Clients who start with us early save 7%-10% on average.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Real-Site Judgement</h3>
            <div class="eg-body">
              <p>A number can look right on paper and make no sense on a Kenyan site. We check both, so you get someone who tells you whether the sums hold in the real world.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">Every Variation Questioned</h3>
            <div class="eg-body">
              <p>Variations quietly turn a viable project into one nobody recognises financially. We ask why it arose, whether it was in the original scope, whether the quantity and rate are right and whose cost it really is. You stop treating every new cost as inevitable.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">Every-Coin Accuracy</h3>
            <div class="eg-body">
              <p>Overruns start as small errors nobody caught. We check, recheck and interrogate before anything reaches you, so every decision rests on numbers that were taken seriously.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">A Second Opinion Before You Pay</h3>
            <div class="eg-body">
              <p>When the contractor interprets what you owe, you need another professional’s view. We independently assess quantities, rates, certificates and claims before money leaves your account.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">One Firm from Feasibility to Final Account</h3>
            <div class="eg-body">
              <p>Feasibility, cost planning, tendering, cost control, contract administration and claims sit with Crest Cost Consultants. You stop asking five people what one decision means for the whole project.</p>
            </div>
          </li>
      </ol>
      <p class="eg-closing">We would rather tell you an uncomfortable truth today than let you find an expensive one in six months, when the bank and your buyers are asking questions. That’s what independent quantity surveying means: making the real cost of construction visible, not making the process look smooth.</p>
    </div>
  </section>

  <!-- ==================================================================
       8. QUANTITY SURVEYORS IN KENYA FOR DEVELOPERS WHO CAN'T AFFORD A COST SURPRISE
       The same design as "Looking for a Project Manager in Kenya..." on the Diaspora page (it shares its styles and scroll motion, #crest-fit):
       five views read down the page, each title centred above a photo with its words on a Paper panel overlapping it, sides alternating.
       The photos are set in crest_developers_fit_images() in functions.php.
       ================================================================== -->
  <section id="crest-fit" aria-labelledby="crest-fit-title">
    <?php $fit = crest_developers_fit_images(); ?>
    <div class="wk-wrap">
      <div class="wk-head">
        <h2 class="wk-title" id="crest-fit-title">Quantity Surveyors in Kenya for Developers <span>Who Can’t Afford a Cost Surprise</span></h2>
        <p class="wk-sub">Crest Cost Consultants isn’t the right quantity surveyor for everyone. Here’s where we do our best work for developers.</p>
      </div>
      <div class="wk-list">
        <div class="wk-item">
          <h3 class="wk-name">You’re about to buy land or commit capital</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['land'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have a site, a concept and a financing plan, but no one has yet tested the numbers. Crest Cost Consultants tells you whether the development works, what funding it needs and when the return starts, before the money is locked in.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re mid-build, with a bank and off-plan buyers watching</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['midbuild'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>The first tranche is out, deposits are in and every month-end brings a certificate to sign. You need someone independent checking each one, so you pay for what was built and can show your lender and buyers where the money went.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">You’re a joint-venture developer, or you’re raising investors</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['jv'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>You have the idea, and your partners want proof. We help you build numbers you can defend in front of financiers, and we keep watching them once the contractor starts, so phase two doesn’t surprise anyone.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Your build is drifting</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['drift'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Costs have jumped, a contractor’s claim has landed, or the final account won’t settle. It isn’t too late. We go through the records, quantities, rates and contract, and tell you what happened and what you can challenge.</p>
          </div>
        </div>
        <div class="wk-item">
          <h3 class="wk-name">Who we work best with</h3>
          <figure class="wk-img"><img src="<?php echo esc_url( $fit['best'] ); ?>" alt="" loading="lazy" decoding="async"></figure>
          <div class="wk-copy">
            <p>Developers who want accurate numbers over comfortable guesses, honest advice over reassurance and long-term value over the lowest fee. They follow the agreed contract and deal with problems while they’re still small. Whether it’s your first block or your fifth, that’s the standard Crest Cost Consultants is built around.</p>
            <p>We’re not the firm for anyone who wants a quick, unchecked estimate, or who wants a quantity surveyor to punish a contractor. We’ll be fair to everyone on your project, and that’s how disputes stay out of it.</p>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       9. WHAT DEVELOPERS SAY ABOUT WORKING WITH OUR PROJECT MANAGERS IN KENYA
       The client quotes a second time, as on the home and Diaspora pages (#crest-say-again): the same design as section 5, on Paper.
       ================================================================== -->
  <section id="crest-say-again" aria-labelledby="crest-say-again-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-again-title">What Developers Say About Working <span>with Our Project Managers in Kenya</span></h2>
        <p class="rv-sub">Calm, clear and in control: clients on what Crest Cost Consultants did for their project.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“I was able to do the math. I was able to understand the financial side of the project, so my focus shifted to finding people willing to invest.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“What made me realise it was working was that it made sense. Once something makes sense, you don’t have many questions.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       10. CANDID QUANTITY SURVEYORS IN KENYA: COMPARE YOUR OPTIONS BEFORE YOU COMMIT DEVELOPMENT CAPITAL
       The same design as the comparison on the home and Diaspora pages (it shares its styles and "Read more" button, #crest-compare).
       ================================================================== -->
  <section id="crest-compare" aria-labelledby="crest-compare-title">
    <div class="cp-wrap">
      <div class="cp-head">
        <h2 class="cp-title" id="crest-compare-title">Candid Quantity Surveyors in Kenya: Compare Your Options <span>Before You Commit Development Capital</span></h2>
        <p class="cp-sub">See what each choice protects on your development, and what it leaves exposed.</p>
        <p class="cp-sub">The question isn’t whether you can build a development without a quantity surveyor. Plenty of people do. It’s what you’re exposed to when the bank, your buyers and your co-investors are all waiting on the same numbers.</p>
      </div>
      <div class="cp-table" id="cp-table">
        <table>
          <thead>
            <tr>
              <th scope="col">Option</th>
              <th scope="col">What you gain</th>
              <th scope="col">What stays exposed</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <th scope="row">Run the numbers in-house</th>
              <td data-label="What you gain">Full control and no separate QS fee</td>
              <td data-label="What stays exposed">You carry the costing, tendering, certificates, variations and claims on top of sales, approvals and financing</td>
            </tr>
            <tr>
              <th scope="row">Let the contractor handle the numbers</th>
              <td data-label="What you gain">Simplicity and one person to deal with</td>
              <td data-label="What stays exposed">The person pricing and building the project is also the one telling you what you owe, so nobody is checking them</td>
            </tr>
            <tr>
              <th scope="row">Rely on the architect’s estimate or a project manager’s report</th>
              <td data-label="What you gain">Familiar faces and no extra appointment</td>
              <td data-label="What stays exposed">An early estimate isn’t a tested budget, and a programme report doesn’t show what changes are doing to your cost</td>
            </tr>
            <tr>
              <th scope="row">Call a QS only after problems start</th>
              <td data-label="What you gain">Help once the trouble is obvious</td>
              <td data-label="What stays exposed">Design, tender and savings decisions are mostly locked in, and money already certified is hard to recover</td>
            </tr>
            <tr>
              <th scope="row">Pick the cheapest QS, or one who isn’t registered</th>
              <td data-label="What you gain">A lower fee up front</td>
              <td data-label="What stays exposed">A low fee doesn’t buy accuracy, independence or thoroughness, and an unregistered QS may not be able to stand behind the work if things go wrong</td>
            </tr>
            <tr>
              <th scope="row">Bring in Crest Cost Consultants from the start</th>
              <td data-label="What you gain">A tested budget before you commit, independent checks on rates, variations and certificates, and cost control through to the final account</td>
              <td data-label="What stays exposed">It takes a deliberate decision before you spend, and you have to involve us early to get the full benefit</td>
            </tr>
          </tbody>
        </table>
      </div>
      <button class="wh-toggle" type="button" aria-expanded="false" aria-controls="cp-table" title="Read more" hidden><span class="wh-sr">Read more</span><i aria-hidden="true"></i></button>
      <p class="cp-close">On a development, a missed cost doesn’t stay small. It lands on your lender’s desk, in your buyers’ inbox and in your next raise. The most expensive decision isn’t always the biggest bill. <span>Sometimes it’s choosing not to have anyone checking the bill.</span></p>
    </div>
  </section>

  <!-- ==================================================================
       11. PROJECT MANAGERS IN KENYA WHO HELP DEVELOPERS FINISH WITH THEIR MARGIN INTACT
       The same design as "Project Managers in Kenya Who Help You Finish the House You Planned..." on the Diaspora page (#crest-win):
       the opening paragraph and the lead-in across the top; only the points beside the photo (crest_developers_win_image() in
       functions.php); then the closing statement, centred.
       ================================================================== -->
  <section id="crest-win" aria-labelledby="crest-win-title">
    <div class="wn-wrap">
      <h2 class="wn-title" id="crest-win-title">Project Managers in Kenya Who Help Developers <span>Finish with Their Margin Intact</span></h2>
      <p class="wn-sub">Crest Cost Consultants gives you what developers rarely get mid-build: certainty about where the money stands.</p>
      <div class="wn-copy wn-intro">
          <p>Our clients describe the difference as peace of mind. They stop wondering whether the project is running them or whether they’re still in control.</p>
          <p class="wn-lead">On a development, that looks like this:</p>
      </div>
      <div class="wn-row">
        <div class="wn-copy">
          <ul class="wn-list">
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know what you budgeted, what you’ve committed, what has changed and why.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can tell what the contractor has delivered against what you’ve been billed for.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You know which costs to challenge before you sign the next certificate.</span></li>
            <li><span class="wn-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span>You can answer your lender, your buyers and your co-investors with numbers you’ve checked, while you get on with sales, approvals and financing.</span></li>
          </ul>
        </div>
        <figure class="wn-photo"><img src="<?php echo esc_url( crest_developers_win_image() ); ?>" alt="A vacant plot before, and the finished development after" loading="lazy" decoding="async"></figure>
      </div>
      <div class="wn-copy wn-outro">
          <p class="wn-last">When the block is handed over, you can look back knowing the decisions made sense, every shilling was accounted for and the money went where it was meant to. You can raise the next project without having spent this one wondering what was happening behind the scenes.</p>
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
