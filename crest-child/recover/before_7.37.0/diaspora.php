<?php
/**
 * Diaspora page (/diaspora/).
 * Used automatically for the page whose URL slug is "diaspora" (see crest_child_page_files() in functions.php).
 *
 * The first sections are copies of the home page's (front.php): the hero, then "Companies We Have Worked With", the key figures
 * and "Accreditations, memberships & recognitions". Then this page's own "Reputable Project Managers for Kenyans Building from Abroad"
 * and "Quantity Surveyors for Kenyans Building from Abroad Who Understand How Projects Back Home Go Wrong",
 * "Project Management Services for Kenyans Building from Abroad" and "What Kenyans Say About Building With a QS on Their Side". They share the home page's styles and scripts, and the same lists in
 * functions.php (crest_hero_images(), crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()),
 * so a logo or figure changed there changes here too. The hero's headline, line and points are this page's own.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$hero_images = crest_hero_images();
?>
<main id="content" class="crest-page crest-diaspora">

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
            <h1 class="ch-title" id="crest-hero-title"><span class="ln"><span class="w"><span style="--i:0">Quantity</span></span> <span class="w"><span style="--i:1">Surveyors</span></span></span> <span class="ln"><span class="w"><span style="--i:2">for</span></span> <span class="w"><span style="--i:3">Kenyans</span></span> <span class="w"><span style="--i:4">Building</span></span></span> <span class="ln"><span class="w"><span style="--i:5">from</span></span> <span class="w"><span style="--i:6" class="ch-key">Abroad</span></span></span></h1>
          </div>

          <h2 class="ch-sub">Quantity surveyors for Kenyans abroad building or investing back home, whether you’re a homeowner, investor, family group or the relative managing the build on your behalf. We’re all about cost clarity, numbers that make sense, and a project you know is feasible before you send the next transfer.</h2>

          <ul class="ch-points">
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">7%-10% average project-cost saving</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Your real cost before you send a shilling.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">A QS on your side, not the contractor’s.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Staged payments tied to progress.</span></li>
            <li class="ch-pt"><span class="ch-tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span><span class="ch-txt">Site updates you can trust.</span></li>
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

        <!-- the arrow from "Kenya" to the form (wide screens; script.js draws its path) -->
        <svg class="ch-arrow" aria-hidden="true" focusable="false"><path class="ch-arrow__line" d=""/><path class="ch-arrow__head" d=""/></svg>
      </div>
    </div>

  </section>

  <!-- ==================================================================
       COMPANY LOGOS, KEY FIGURES AND ACCREDITATIONS (as on the home page; lists in functions.php:
       crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos())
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
       2. REPUTABLE PROJECT MANAGERS FOR KENYANS BUILDING FROM ABROAD
       ================================================================== -->
  <section id="crest-abroad" aria-labelledby="crest-abroad-title">
    <div class="ab-wrap">
      <h2 class="ab-title" id="crest-abroad-title">Reputable Project Managers <span>for Kenyans Building from Abroad</span></h2>
      <p class="ab-lead">If you’re planning to build, or already building, this is the most important message you’ll read before sending your next transfer.</p>

      <!-- the photo beside the opening paragraphs (crest_diaspora_image() in functions.php), as tall as the words on desktop -->
      <div class="ab-story">
        <figure class="ab-photo"><img src="<?php echo esc_url( crest_diaspora_image() ); ?>" alt="A construction journey from idea to completion, followed from abroad" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="ab-body">
          <p>Here is what our experience taught us: the biggest construction mistakes are made before the first brick is laid, and the biggest losses happen where the owner can’t see.</p>
          <p>You probably know the stories. A relative who built for years and got a half-finished shell. A fundi who disappeared after the foundation. A developer who collected deposits and stopped answering. Money sent home has been pilfered, sometimes backed by site photos that were fake. You aren’t being paranoid. You’re being sensible.</p>
          <p>The trouble is that you’re thousands of miles away and the people you ask for reassurance are the same people being paid. A photograph shows that a wall exists. It doesn’t show whether it was built to the drawings, whether it cost what you were told, or whether the payment you’re about to send is for work that was actually done.</p>
        </div>
      </div>

      <!-- the questions: a Deep panel, two columns, a Teal question mark beside each -->
      <div class="ab-qs">
        <p class="ab-qs__lead">So the questions pile up, usually after your shift, on your phone:</p>
        <ul class="ab-qs__list">
            <li><span class="ab-q" aria-hidden="true">?</span><span>How much will this house really cost?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Who do I hire first?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Is this quotation fair, or has it been padded?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Is this variation necessary, or is someone adding to my bill?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>Does this payment request match what’s been built?</span></li>
            <li><span class="ab-q" aria-hidden="true">?</span><span>How do I pay in stages without exposing myself?</span></li>
        </ul>
      </div>

      <div class="ab-body">
        <p>Without someone independent on the ground, those questions stay unanswered while the costs keep growing. And construction rarely turns expensive through one big mistake. It happens quietly: an inflated rate nobody challenged, a quantity left out of the Bill of Quantities, an extra that was never needed, a claim paid without checking the contract. Each looks small. Together they can turn your dream home into a financial burden, and your trust into regret.</p>
      </div>

      <p class="ab-pivot">This is where Crest Cost Consultants comes in.</p>

      <div class="ab-body">
        <p>We’re quantity surveyors who work for you, not the contractor. Before you commit, we put a real number on your project in a priced Bill of Quantities. During construction, we check rates, variations and payment certificates against the work actually done, so each release of money is justified. Through to the final account, you always know what’s been built, what it cost and what you owe.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       3. QUANTITY SURVEYORS FOR KENYANS BUILDING FROM ABROAD WHO UNDERSTAND HOW PROJECTS BACK HOME GO WRONG
       The title on Paper; the problem as two halves of the page (as in "One Underlying Concern" on the home page): the opening words and the
       question on Paper, the two paragraphs on Teal Dark; the four mechanisms on Deep, four across; then a photo beside the closing paragraphs.
       ================================================================== -->
  <section id="crest-wrong" aria-labelledby="crest-wrong-title">
    <div class="wr-head">
      <h2 class="wr-title" id="crest-wrong-title">Quantity Surveyors for Kenyans Building from Abroad <span>Who Understand How Projects Back Home Go Wrong</span></h2>
    </div>

    <div class="wr-halves">
      <div class="wr-half wr-half--number">
        <p class="wr-open">You may already have a number. A quote from a fundi, an estimate from a relative, a contractor’s list of prices, or a figure from a developer’s brochure. It looked professional. It might even be right.</p>
        <p class="wr-ask">But from where you sit, how would you know?</p>
      </div>
      <div class="wr-half wr-half--problem">
        <p>This is the problem with a number nobody has independently checked. A quote built on old rates for a house being built this year leaves you budgeting for a market that no longer exists. A generic estimate misses your actual design, your location and your finishes. And when changes are agreed over a phone call or a WhatsApp message instead of being tracked against the original budget, nobody can explain where the money went, least of all you, from another country.</p>
        <p>The cost of this goes beyond overruns. Cost-cutting that ignores technical requirements can leave you with defects, delays and disputes, and a house that isn’t safe to retire in or rent out.</p>
      </div>
    </div>

    <!-- the four mechanisms (the same names and icons as on the home page) -->
    <div class="wr-mechs">
      <div class="wr-wrap">
        <p class="wr-mechs__intro"><span class="wr-mechs__lead">At Crest Cost Consultants, your project is not a file, a template or a line in a spreadsheet.</span> We built our approach around four mechanisms:</p>
        <ul class="wr-mechs__list">
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polyline points="3,17 9,11 13,15 21,7"/><polyline points="15,7 21,7 21,13"/></svg></span><p><strong class="wr-mech__name">The Current-Market Cost Check.</strong> We check every rate and compare quotations against what things actually cost now, so a price that has been padded gets challenged before you transfer a shilling.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h6M9 3v18M13 13h5M13 17h3"/></svg></span><p><strong class="wr-mech__name">The Project-Specific Cost Blueprint.</strong> We price your actual drawings, finishes, location and budget, so you know your real cost before you start, not after you’ve committed funds.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="9" cy="9" r="6"/><path d="M15.5 9.3A6 6 0 1 1 9.3 15.5"/></svg></span><p><strong class="wr-mech__name">The Every-Coin Cost Trail.</strong> We record every variation against the original budget, verify quantities and check each payment request against the work completed. You release money for work that was done, and the trail shows you where it went.</p></li>
          <li class="wr-mech"><span class="wr-mech__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 18h18M5 18v-3a7 7 0 0 1 14 0v3M10 8V5h4v3"/></svg></span><p><strong class="wr-mech__name">The Construction Reality Check.</strong> We have worked on sites ourselves. We use that to spot cost leaks and excuses, and to make sure no saving ever comes from removing a structural requirement or lowering the quality you specified.</p></li>
        </ul>
      </div>
    </div>

    <!-- the closing paragraphs, a photo beside them (crest_diaspora_close_image() in functions.php) -->
    <div class="wr-close">
      <div class="wr-wrap wr-close__row">
        <figure class="wr-photo"><img src="<?php echo esc_url( crest_diaspora_close_image() ); ?>" alt="A quantity surveyor in Kenya walking a client through their project cost" width="1672" height="941" loading="lazy" decoding="async"></figure>
        <div class="wr-close__copy">
          <p>This reflects what our clients tell us they value: honest advice, accurate numbers, protection from unnecessary spending and the peace of mind of understanding their project financially. As one client put it, <span class="wr-q">“he calmed my mind.”</span></p>
          <p>We’ve served <strong>50+ clients</strong>, including <strong>KES 300 million</strong> in residential projects, from bungalows to mansions. That’s the experience behind our <strong>7%-10% average project-cost saving</strong>, and behind our guarantee of accountability: we account for every coin, and we carry professional indemnity insurance.</p>
          <p class="wr-last"><strong>The difference is simple.</strong> We don’t just calculate what your house might cost. We check the assumptions, track the changes and challenge the costs that deserve to be questioned, so you can build from abroad and know where your money went.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       4. PROJECT MANAGEMENT SERVICES FOR KENYANS BUILDING FROM ABROAD
       Laid out like the Services section on the home page: each stage's name on a Deep panel that stays in view, its services as
       numbered cards beside it.
       ================================================================== -->
  <section id="crest-pm" aria-labelledby="crest-pm-title">
    <div class="pm-wrap">
      <div class="pm-head">
        <h2 class="pm-title" id="crest-pm-title">Project Management Services <span>for Kenyans Building from Abroad</span></h2>
        <p class="pm-sub">Every stage of your build is a moment when money leaves your account. We help you make sure each one is justified.</p>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">Before construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">1<span class="pm-sr">.</span></span> Feasibility, Budget &amp; Funding Plan</h4>
              <p>Before you buy materials or sign with anyone, we establish whether the project works financially. We prepare a preliminary budget and cost plan for your plot, your design and your finish level, and a cash-flow forecast showing how much you will need to send and when. You know the real capital requirement before the project starts costing you money.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">2<span class="pm-sr">.</span></span> Project Team Set-up: Who to Hire First, and in What Order</h4>
              <p>Most first-time builders don’t know where to begin. We take you through the sequence (architect, engineer, QS, contractor) and what each one is responsible for, so no gaps open up between professionals. You start with a clear structure and aren’t piecing it together from advice on WhatsApp.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">3<span class="pm-sr">.</span></span> Bills of Quantities &amp; Quotation Review</h4>
              <p>We prepare a Bill of Quantities from your drawings, with rates checked against current market prices. If you already hold a quote from a contractor, a fundi or a developer, we check it for omissions, wrong quantities and padded rates. You never send money against a number that hasn’t been independently tested.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">4<span class="pm-sr">.</span></span> Value Engineering: Savings Without Losing the House You Planned</h4>
              <p>We look for alternative materials, methods and details that deliver the same function and look at a lower cost, and we remove scope that doesn’t earn its price. Savings never come from weakening structural requirements. You get better value, and the finish you imagined stays.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">5<span class="pm-sr">.</span></span> Contractor Selection &amp; Tender Management</h4>
              <p>We invite competitive quotations, compare them item by item, check each bidder’s registration and previous work, and negotiate rates on your behalf. We don’t accept the first number. You choose your contractor on evidence, not on a recommendation.</p>
            </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">During construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">6<span class="pm-sr">.</span></span> Project Management</h4>
              <p>Once the contractor is on site, we manage the project on your behalf. We agree the programme and milestones, coordinate the architect, engineer and contractor, track progress against both the programme and the budget, handle instructions and variations, and report to you regularly. Problems surface early, while they are still cheap to fix. You have one accountable person running the build, wherever you are.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">7<span class="pm-sr">.</span></span> Staged Payments &amp; Certificate Verification</h4>
              <p>We set a payment schedule tied to construction milestones, then check every payment request against the work actually completed before you release anything. Variations are recorded against the original budget. You pay for work that has been done, and you can see where each shilling went.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">8<span class="pm-sr">.</span></span> Site Progress Reports &amp; Quality Checks</h4>
              <p>Our team inspects the site at the key stages, including foundations, reinforcement, materials and workmanship, and sends you a written progress and cost report with photos you can read on your phone. You see what is happening on site without flying home.</p>
            </article>
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">9<span class="pm-sr">.</span></span> Rescue &amp; Forensic Audit for Stalled or Over-Budget Builds</h4>
              <p>Sometimes a project is already in trouble when we are called: costs have jumped, a contractor has gone quiet, a claim has arrived, or a developer has stopped delivering. We examine the records, quantities, rates and contract to establish what happened, what was paid for, what is owed and what you can challenge. You get an independent position when the numbers have stopped making sense.</p>
            </article>
        </div>
      </div>

      <div class="pm-phase">
        <div class="pm-phase__head"><h3 class="pm-phase__name">After construction</h3></div>
        <div class="pm-cards">
            <article class="pm-card">
              <h4 class="pm-name"><span class="pm-num">10<span class="pm-sr">.</span></span> Handover, Defects &amp; Final Account</h4>
              <p>A house can look finished while the money is still unsettled. We support completion, snagging and the defects period, then reconcile the final account so every variation is accounted for. The project closes with the numbers agreed and the house ready to occupy or let.</p>
            </article>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       5. WHAT KENYANS SAY ABOUT BUILDING WITH A QS ON THEIR SIDE
       The same design as "See What Our Clients Say" on the home page: one quote at a time, large, on a Deep panel;
       script.js adds the arrows and dots and moves on every few seconds (without it, all the quotes show in a list).
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Kenyans Say About Building <span>With a QS on Their Side</span></h2>
        <p class="rv-sub">Hear it from people who had money and a big project on the line.</p>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Honestly, I would have been scammed.”</p></blockquote><figcaption>Client, on what would have happened without a quantity surveyor</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He will manage your costs so you are not exploited by fundis, you do not waste your coins, and you do not buy unnecessary things.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He saved me money.”</p></blockquote><figcaption>Client</figcaption></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Client</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

</main>

  <!-- ==================================================================
       THE BOOKING POP-UP: every "Book Free Project Cost Review" button opens it (script.js), as on the home page.
       Without script.js the buttons simply go to the hero form.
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
