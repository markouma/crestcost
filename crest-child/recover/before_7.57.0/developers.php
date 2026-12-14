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
 * and #crest-pm).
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
