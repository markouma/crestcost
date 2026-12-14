<?php
/**
 * Blogs & News page (/blog/).
 * Used automatically for the page whose URL slug is "blog" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead: the title, the
 * paragraph, the company logos (#bn-logos) and two buttons, the first opening the booking pop-up), then "What Our Clients Say"
 * (#crest-say, with no buttons under it; the blog carousel goes before it, once it is built), "About Crest Cost Consultants" (#kb-about,
 * the Knowledge Base page's design), "Locations We Serve" (#cu-locations, the Contact Us page's design), "Free, No-Obligation Project
 * Feasibility Review" (#bn-review, with the key figures (#bn-figures) above its booking panel), "Partnerships, Recognitions &
 * Collaborations" (#crest-proof), and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * after the quotes, after the locations and after the review, as on the Case Studies page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="crest-page crest-blogs-news">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the long title large and
       centred ("Our Blogs & News" in Teal Dark), the paragraph, the company logos (#bn-logos, as on the Case Studies page), then the two
       buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Quantity Survey Insights in Kenya: <span>Our Blogs &amp; News</span></h1>
      <div class="ph-text">
        <p>Explore practical insights on construction costs, project planning, procurement and delivery. <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">Our resources</a> break down industry developments and real project challenges to help you identify risks, understand your options and make informed decisions that protect your investment.</p>
      </div>
      <div class="pf-strip" id="bn-logos">
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- THE BLOG CAROUSEL goes here, before "What Our Clients Say", once it is built: a carousel of the blog posts, like the case studies
       carousel planned for the Case Studies page. For later. -->

  <!-- ==================================================================
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the Our Story page (#crest-say), on White: the title on one line, one quote at a time on a
       Deep panel, who said it under the second; the note on case studies, then the closing line (no buttons under it: the page header has them).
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
      <p class="os-note">Venue case studies to follow.</p>
      <div class="os-ask">
        <p>You don’t have time to chase the budget and the programme, and you shouldn’t need to. Tell us what you’re building, and we’ll tell you where we’d start.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the quotes, before "About Crest Cost Consultants". -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS
       The Knowledge Base page's design (#kb-about), on Paper: the title, "Cost Clarity. Uncompromising Accuracy. Construction with a Greater
       Purpose." as a bold line under it, the four paragraphs in a readable column, then the vision as the closing line under a short Teal rule.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
        <p class="oc-lead">Cost Clarity. Uncompromising Accuracy. Construction with a Greater Purpose.</p>
      </div>
      <div class="os-copy kb-copy">
        <p>We are a quantity surveying and project management consultancy helping clients make informed decisions, protect their investments and account for every shilling. With experience spanning <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> worth over KES 10.34 billion, we combine practical construction knowledge, meticulous cost scrutiny and independent commercial oversight to deliver greater clarity and accountability.</p>
        <p>Our Cost Certainty Guarantee targets <span class="bn-nb">7–10%</span> savings when we are engaged from the start and agreed conditions are met. We continually research market changes and listen to clients because they need more than estimates: they need accuracy, peace of mind and clear financial accountability.</p>
        <p>We are building a <span class="bn-nb">technology-driven</span>, <span class="bn-nb">AI-focused</span> practice that embraces efficiency without compromising the measurement principles, verification and professional judgement that ensure reliable results.</p>
        <p><a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a> also believes construction must look beyond profits. From <span class="bn-nb">raw-material</span> extraction to embodied carbon, waste and energy use, we champion environmentally conscious cost planning without compromising essential quality or safety. Through <span class="bn-nb">sustainable-construction</span> partnerships, corporate social responsibility, <span class="bn-nb">knowledge-sharing</span> and mentorship, we aim to nurture future professionals and help the industry serve communities better.</p>
      </div>
      <p class="oc-close">Our vision is simple: financially sound projects, accountable decisions and a built environment that benefits people and the planet.</p>
    </div>
  </section>

  <!-- ==================================================================
       LOCATIONS WE SERVE
       The Contact Us page's design (#cu-locations), on White: the title, "Your Construction Interests in Kenya, Supported on the Ground" as
       a bold line under it; the paragraph beside a Deep panel (a Lime pin, "Kenya" large, then the clients and the places named in the
       paragraph as tags). One column on tablets and phones.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="cu-locations" aria-labelledby="cu-locations-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="cu-locations-title">Locations <span>We Serve</span></h2>
        <p class="oc-lead">Your Construction Interests in Kenya, Supported on the Ground</p>
      </div>
      <div class="cu-loc">
        <div class="os-copy">
          <p>Whether you’re based in Kenya or abroad, we help protect your construction and infrastructure investments on the ground. We work with local property owners, <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">Kenyans in the diaspora</a>, foreign investors, companies, chamas, investment groups and institutions with projects across Kenya. Whether you’re coordinating from the USA, UAE or elsewhere, our <a href="https://crestcostconsultants.com/services/" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and project management services</a> help you understand the costs, monitor progress and make informed decisions about your project, wherever you are.</p>
        </div>
        <div class="cu-map" aria-hidden="true">
          <span class="cu-map__pin"><svg viewBox="0 0 24 24" focusable="false"><path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
          <span class="cu-map__home">Kenya</span>
          <ul class="cu-map__tags"><li>Local property owners</li><li>Kenyans in the diaspora</li><li>Foreign investors</li><li>Companies</li><li>Chamas</li><li>Investment groups</li><li>Institutions</li></ul>
          <ul class="cu-map__tags"><li>USA</li><li>UAE</li><li class="cu-map__more">elsewhere</li></ul>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the locations, before the free review. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FREE, NO-OBLIGATION PROJECT FEASIBILITY REVIEW (WORTH KES 60,000)
       On Paper: the title on two lines, "Know What Your Project Will Cost Before You Commit Your Money." as a bold line under it, the two
       paragraphs in a readable column; the seven mistakes numbered 01-07 on a White card; the two short parts under their own headings;
       the key figures (#bn-figures, the Case Studies page's Deep panel) and then the Our Story page's Deep panel with the closing line
       over the Lime button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="bn-review" aria-labelledby="bn-review-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="bn-review-title">Free, <b class="bn-nb">No-Obligation</b> Project Feasibility Review <span>(Worth KES 60,000)</span></h2>
        <p class="oc-lead">Know What Your Project Will Cost Before You Commit Your Money.</p>
      </div>
      <div class="os-copy">
        <p>A construction project is about more than the cost of putting up a building. It is about whether the investment makes financial sense, what it will take to complete, the professionals you need and when each should come on board, the <span class="bn-nb">long-term</span> financial implications, and where you could save without compromising quality or safety.</p>
        <p>At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, our Cost Certainty Guarantee targets <span class="bn-nb">7–10%</span> savings in project cost when we are involved from the start and the agreed conditions are met. In our experience, <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">construction clients</a> who bring us in only after construction is underway may have already missed opportunities to avoid cost overruns, with potential avoidable cost exposure of around <span class="bn-nb">20–25%.</span> The earlier you get clarity, the more opportunities you have to influence the outcome.</p>
      </div>
      <h3 class="bn-h">Seven Costly Mistakes Worth Catching Early</h3>
      <ol class="bn-mistakes">
          <li><strong>Underestimating the true cost</strong>&nbsp;— starting with a budget that cannot deliver what you envision.</li>
          <li><strong>Using outdated rates</strong>&nbsp;— making financial decisions based on prices that no longer reflect market conditions.</li>
          <li><strong>Appointing professionals too late</strong>&nbsp;— missing opportunities to influence design, cost and coordination.</li>
          <li><strong>Accepting the cheapest quotation</strong>&nbsp;— overlooking omissions, unrealistic rates and future extra charges.</li>
          <li><strong>Cutting costs in the wrong places</strong>&nbsp;— compromising essential quality or safety instead of finding genuine value.</li>
          <li><strong>Allowing variations to go unchecked</strong>&nbsp;— watching small changes quietly push your budget higher.</li>
          <li><strong>Ignoring <span class="bn-nb">long-term</span> financial viability</strong>&nbsp;— focusing on construction costs without considering the asset’s future purpose, operating costs or investment returns.</li>
      </ol>
      <h3 class="bn-h">What You’ll Gain From Your Review</h3>
      <div class="os-copy">
        <p>We help you develop a clearer picture of likely project costs, the assumptions behind your budget, the professional team you need, when to appoint each member, the risks that deserve attention and the opportunities to improve value. You leave with a better basis for deciding what to build, how to approach delivery and what to do next.</p>
      </div>
      <h3 class="bn-h">Start With Clarity, Not a Commitment</h3>
      <div class="os-copy">
        <p>Book your free, <span class="bn-nb">no-obligation</span> Project Feasibility Review, valued at KES 60,000. We set aside approximately <span class="bn-nb">1.5–2</span> hours to understand your project, funding, priorities and intended outcome, then discuss the financial realities and decisions ahead.</p>
      </div>
      <div class="pf-strip" id="bn-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <p class="bn-tag">Book Your Free Project Feasibility Review — and find out what your project could cost, where you could save and what to consider before committing your money.</p>
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the review, before "Partnerships, Recognitions & Collaborations". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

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
