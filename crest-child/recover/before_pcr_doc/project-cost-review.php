<?php
/**
 * Project Cost Review page (/project-cost-review/).
 * Used automatically for the page whose URL slug is "project-cost-review" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead), then this page's own
 * sections, and the booking pop-up. In order: "The Results of Our Project Feasibility Review" (#pr-results), "How Does the Free Review
 * Work" (#pr-how, the six steps), "Who Our Free Review is For" (#pr-who), "Industries We Have and Can Do Reviews for" (#pr-sectors),
 * "Our Reviews Get Results" (#pr-wins), "What's Included in the Review" (#crest-edge, the numbered rows), "What Our Latest Review
 * Requesters Have to Say" (#crest-say), "Not sure you're ready?" (#pr-ready), "Who Are We?" (#pr-about), the FAQs (#crest-faq) and
 * "We're Recognized By" (#crest-proof). Five sections end with a "Lever / Headline statement" table (.pr-levers).
 * TO CONFIRM: the notes marked "CONFIRM" in this file were bracketed notes in the page's text; they are kept out of view until confirmed.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main id="content" class="crest-page crest-project-cost-review">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the title large and centred
       ("Project Feasibility Review" in Teal Dark), the two paragraphs, "Worth KSh 60,000. Yours for free." on a Lime pill, the four
       promises with a tick each, then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Get a Free, <b class="pr-nb">No-Obligation</b> <span>Project Feasibility Review</span> for Your Project</h1>
      <div class="ph-text">
        <p>Before you commit your money to construction, understand what your project will cost, whether the numbers make sense, and where you could save. Our Project Feasibility Review helps property developers, investors, homeowners and businesses assess their plans before costly decisions become difficult to reverse.</p>
        <p>It’s your first step towards targeting 7–10% savings on project costs without compromising quality, functionality or safety.</p>
      </div>
      <p class="pr-worth">Worth KSh 60,000. Yours for free.</p>
      <ul class="pr-ticks">
        <li><span class="pr-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.5l3 3 6-6.5"/></svg></span>Real professionals. Real conversations.</li>
        <li><span class="pr-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.5l3 3 6-6.5"/></svg></span>Clarity on your project scope and costs within 2 hours.</li>
        <li><span class="pr-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.5l3 3 6-6.5"/></svg></span>Understand the financial potential of your project.</li>
        <li><span class="pr-tick" aria-hidden="true"><svg viewBox="0 0 16 16" focusable="false"><path d="M3.5 8.5l3 3 6-6.5"/></svg></span>Discover opportunities before you commit.</li>
      </ul>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       THE RESULTS OF OUR PROJECT FEASIBILITY REVIEW
       On White: the title on two lines ("Project Feasibility Review" in Teal Dark), its line, then the table of levers and headline
       statements (.pr-levers: a Deep header row; each lever in bold beside its statement; on phones, each lever above its statement).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="pr-results" aria-labelledby="pr-results-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="pr-results-title">The Results of Our <span>Project Feasibility Review</span></h2>
        <p class="os-sub">These are just a handful of the results our clients have achieved from our review.</p>
      </div>
      <div class="pr-levers">
        <table>
          <thead><tr><th scope="col">Lever</th><th scope="col">Headline statement</th></tr></thead>
          <tbody>
            <tr><th scope="row">Overall project cost</th><td>7% saved in project costs when Crest Cost Consultants is engaged from the start</td></tr>
            <tr><th scope="row">Timing of engagement</th><td>75% of our projects start before design freeze</td></tr>
            <tr><th scope="row">Feasibility and preliminary budget</th><td>Final account within 5%–10% of the preliminary budget (for approved baseline scope prior to major client variations)</td></tr>
            <tr><th scope="row">Cost planning</th><td>Tender prices within 5%–8% of the pre-tender cost plan</td></tr>
            <tr><th scope="row">Value engineering</th><td>6%–10% of CAPEX saved through technical value engineering, preserving core function and compliance</td></tr>
            <tr><th scope="row">Removing unnecessary scope</th><td>4%–7% of redundant or over-specified scope eliminated prior to tender</td></tr>
            <tr><th scope="row">Specification control</th><td>20%–30% reduction in procurement lead times by substituting eligible imported specs with vetted local or regional alternatives</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       HOW DOES THE FREE REVIEW WORK
       On Paper: the title on two lines, the four opening paragraphs in a readable column (the lead-in questions in bold), then the six
       steps down a Teal line, each number in a Deep circle (the FAQs page's process design), then the table of levers.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="pr-how" aria-labelledby="pr-how-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="pr-how-title">How Does the <span>Free Review Work</span></h2>
      </div>
      <div class="os-copy pr-intro">
        <p>Crest Cost Consultants is testing this service with a small number of project owners, so the free review is available for a limited time. There is no fee, no obligation to hire us afterwards and no pressure either way.</p>
        <!-- CONFIRM: "available for a limited time [add closing date or number of places]": add the closing date or the number of places. -->
        <p>It takes about 3.5 minutes to start. The request form is short, and you do not need to have everything in order before you submit it. Whether you have only an idea and a plot, a set of drawings or a contractor already on site, you will get advice that fits your stage.</p>
        <p><strong>Based abroad? That is not a problem.</strong> Tell us where you are in the form. The conversation is arranged around your time zone, so you can join from the UK, the US, the Gulf or anywhere else without losing sleep.</p>
        <p><strong>Not the only decision-maker? Bring them in.</strong> Many projects involve a partner, a sibling, a co-investor, a board or a lender who has to approve the plan. We recommend you include that in the form, and, if they please, can join the review. Each person tends to raise a different question, and it is quicker to answer them all in one conversation than to relay them one by one.</p>
      </div>
      <ol class="pw-steps">
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">1</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 1:</span> Tell us about your project</h3>
            <div class="pw-body">
              <p>When you request your free project feasibility review, Crest Cost Consultants will ask you a handful of questions about your project and your goals. Questions cover what you have done so far, such as whether you have a plot, a design or an architect, and which stage you are at, from an idea on paper to a contractor already on site. You will also be asked what you intend to do with the project, whether that is to live in it, rent it out, sell it or raise funding, along with where it will be built and what budget you have in mind.</p>
              <p>The more detail you give, the more useful your review will be. Share everything you know, including rough figures, sketches or drawings. If you do not know an answer, tell us. Our team explains every term in plain language and works with what you have.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">2</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 2:</span> Your numbers are reviewed</h3>
            <div class="pw-body">
              <p>Cost comes first: what your project is likely to cost at current Nairobi rates, as a budgetary estimate (a cost range, not a final price). Next comes feasibility, which means whether the project works on your budget, your timeline and your funding. After that, the review looks at return on investment, which means when and how your money comes back if you are building to rent or sell. If the numbers do not work, the review says so and shows you what could change, such as scope, finish level or phasing.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">3</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 3:</span> The Lead QS signs off</h3>
            <div class="pw-body">
              <p>A member of our team prepares your review. Because Crest Cost Consultants is a lean team, nothing goes out without the founder’s eye on it. Stephen Mwangi, our Lead QS and founder, is still hands-on with every project. He checks each figure, adds anything the first pass missed and has the final say before the review reaches you.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">4</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 4:</span> Meet in the way that suits you</h3>
            <div class="pw-body">
              <p>You can meet us at our office or online, whichever is easier, and the details are arranged with you after you submit your form. A site visit in Nairobi is arranged at no charge. For projects outside Nairobi, the trip is arranged with you, and you cover the travel and accommodation costs. If you cannot travel, the review can be done from your documents and a virtual meeting.</p>
              <!-- CONFIRM: "a virtual meeting [confirm]": confirm the review can be done from documents and a virtual meeting. -->
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">5</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 5:</span> You receive your review</h3>
            <div class="pw-body">
              <p>Your findings are prepared, and you leave with a written summary with your cost range, feasibility findings and recommended next steps.</p>
              <!-- CONFIRM: "you leave with [confirm format, for example a written summary with your cost range, feasibility findings and recommended next steps, within X working days]": confirm the format and add the number of working days. -->
              <p>The review is completely free of charge. You pay nothing for our time or expertise at this stage.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">6</span>
          <div class="pw-copy">
            <h3 class="pw-name"><span class="pr-step">Step 6:</span> You decide what happens next</h3>
            <div class="pw-body">
              <p>If we think we are a good fit, a fee proposal follows. You are under no obligation to accept it, and there is no pressure either way. You can take your review and walk away, or take it to your architect, bank or investors.</p>
              <p>If your project is not ready, or your budget cannot meet the work, the review says so and points you to what to do next. A referral to a professional who can work within your means is also possible.</p>
              <p>Should you decide to go ahead, we sign an engagement contract and then help you carry out the recommendations: cost planning, cost control, contract management and project management.</p>
              <p>If you choose not to hire us but found the review useful, an honest review of your experience would be much appreciated.</p>
            </div>
          </div>
        </li>
      </ol>
      <div class="pr-levers">
        <table>
          <thead><tr><th scope="col">Lever</th><th scope="col">Headline statement</th></tr></thead>
          <tbody>
            <tr><th scope="row">Procurement route</th><td>Contractor appointed 3–4 weeks faster (cutting tender cycles by 25%–35%) through fit-for-purpose procurement structuring</td></tr>
            <tr><th scope="row">Rate review of contractor BOQs</th><td>8%–12% of tendered items flagged as overpriced, front-loaded, or mispriced during line-by-line rate audits</td></tr>
            <tr><th scope="row">Rate negotiation</th><td>6%–10% negotiated off contractors’ initial tender submissions while preserving full technical specification</td></tr>
            <tr><th scope="row">Competitive quotes</th><td>4–6 vetted bids evaluated per tender, exposing a 20%–35% pricing spread between the lowest and highest submissions</td></tr>
            <tr><th scope="row">Contractor capacity check</th><td>40%–50% of prospective bidders filtered out during financial, plant, and track-record due diligence before tender award</td></tr>
            <tr><th scope="row">Contract protections</th><td>100% of advance payments backed by verified bank guarantees, alongside mandatory performance security and retention controls</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHO OUR FREE REVIEW IS FOR
       On White: the title on two lines, then the ten kinds of client as cards (each its name over its paragraph), two to a row, one on
       phones; then "Who it is not for" on a Deep panel; then the table of levers.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="pr-who" aria-labelledby="pr-who-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="pr-who-title">Who Our <span>Free Review is For</span></h2>
      </div>
      <div class="pr-cards">
        <article class="pr-card"><h3>Private property developers</h3><p>Crest Cost Consultants has worked with developers of apartments, mixed-use blocks and student housing who needed to know what a project would cost before committing funds. We help them set a realistic budget, test it against current Nairobi rates and keep variations, the changes agreed with a contractor after the contract is signed, under control. The aim is a final account that explains where every shilling went.</p></article>
        <article class="pr-card"><h3>Industrial, logistics and <span class="pr-nb">data-centre</span> owners and operators</h3><p>We have worked with owners, finance leads and heads of projects who answer to a board or a parent company and need a warehouse, plant or data-centre budget they can defend. Our Lead QS has delivered several data centres end to end and priced more as Bills of Quantities (BOQs, the priced lists of work). We give these clients cost figures in finance language, with the source and date on every rate.</p></article>
        <article class="pr-card"><h3>Diaspora homebuilders and investors</h3><p>We have worked with Kenyans abroad who are building a home or rental property and cannot be on site. The review gives them an independent budget range before they choose a contractor. If they go on to appoint us, they get checked payment certificates and regular site reports, so they do not have to rely only on a relative or the contractor.</p></article>
        <article class="pr-card"><h3>Premium residential owners and high-net-worth clients</h3><p>We have helped owners of mansions and large bungalows find out what their brief will really cost before design choices lock in the budget. Our review compares what the project needs against what a contractor’s list asks you to pay, so you avoid buying what you do not need.</p></article>
        <article class="pr-card"><h3>First-time property investors and joint-venture founders</h3><p>We have worked with first-time investors and founders who had a project idea and needed the numbers to approach investors or lenders. The review turns the idea into a costed picture, shows who else the project needs on the team and tells you how much funding to raise.</p></article>
        <article class="pr-card"><h3>Business owners fitting out or renovating an office</h3><p>We have helped small and medium-sized firms turn a rented space into a working office on a tight budget. We check what the fundi’s list says against what is actually needed, so you spend on what the space requires. Our clients have kept to the budget we set at the start.</p></article>
        <article class="pr-card"><h3>Corporate real estate and facilities directors</h3><p>We have supported corporate real estate and facilities teams on Grade A office fit-outs and refurbishments, where landlord rules, night-only working hours and imported materials put the budget at risk. We give these clients cost certainty on local and imported items and a clear record of every change.</p></article>
        <article class="pr-card"><h3>Architects, engineers and project teams</h3><p>We work alongside design teams on behalf of their clients. Bringing a QS in at design stage lets the architect and engineer test options against the budget before the design is frozen. Crest Cost Consultants controls cost and contract. Structural design and safety remain with your engineers.</p></article>
        <article class="pr-card"><h3>Contractors who need their pricing checked</h3><p>We have helped contractors cost a Bill of Quantities and judge whether a project makes a profit before they tender. Crest Cost Consultants never acts for both sides of the same project, so a contractor review is separate from any owner-side work we do.</p></article>
        <article class="pr-card"><h3>Investors, co-investors and lenders</h3><p>We have helped project owners prepare an independent cost plan to show to a bank, a chama or a co-investor. The review gives those parties a budget they can check, with every figure labelled as a budgetary estimate, BOQ, certified payment or final account.</p></article>
      </div>
      <div class="pr-not">
        <h3>Who it is not for</h3>
        <p>Crest Cost Consultants is not the right fit for anyone who wants shortcuts or unverified estimates, or who wants a QS to punish a contractor. We also work on Nairobi reviews at no charge. For projects elsewhere, you cover our travel and accommodation, or we meet at an office or online.</p>
        <!-- CONFIRM: "or we meet at an office or online [confirm virtual option]": confirm the virtual option. -->
      </div>
      <div class="pr-levers">
        <table>
          <thead><tr><th scope="col">Lever</th><th scope="col">Headline statement</th></tr></thead>
          <tbody>
            <tr><th scope="row">Variation control</th><td>Non-client variations held to 3%–5% of the contract sum, with 95%+ valued and approved before work proceeds on site</td></tr>
            <tr><th scope="row">Remeasurement of quantities</th><td>0.5%–1% saved by verifying actual executed quantities and auditing provisional sums against site records</td></tr>
            <tr><th scope="row">Certificate accuracy</th><td>3%–5% of overstated or unverified interim claim values corrected on payment certificates before funds are released</td></tr>
            <tr><th scope="row">Claims assessment</th><td>25%–40% cut from unsubstantiated contractor variation, disruption, and prolongation claims on average</td></tr>
            <tr><th scope="row">Cash-flow forecasting</th><td>Drawdown schedules and monthly cost reports maintained within 5%–8% of actual certified expenditure</td></tr>
            <tr><th scope="row">Contingency</th><td>50%–70% of allocated construction contingency preserved and returned unspent at final account settlement</td></tr>
            <tr><th scope="row">Site presence and reporting</th><td>2–4 commercial site audits per month (tailored to programme pace), with formal cost and valuation reports delivered within 3 working days</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       INDUSTRIES WE HAVE AND CAN DO REVIEWS FOR
       On Paper: the title on two lines, the three paragraphs in a readable column, then the sectors as white pills, then the table.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="pr-sectors" aria-labelledby="pr-sectors-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="pr-sectors-title">Industries We Have and Can Do <span>Reviews for</span></h2>
      </div>
      <div class="os-copy pr-intro">
        <p>Crest Cost Consultants has completed 100+ free project feasibility reviews for new and established developers, owners and contractors across a range of project types. Many of these clients have gone on to work with us for several projects.</p>
        <p>We have helped several dozen residential clients agree on a realistic budget before they appointed a contractor. Dozens of developers have taken their projects from an idea to a costed plan they could show to investors and banks. Our cost control work has helped 50+ commercial and industrial clients keep variations, the changes agreed with a contractor after the contract is signed, within the approved contract sum, with a final account that explains where each shilling went.</p>
        <!-- CONFIRM: "[several dozen] residential clients" and "[Dozens of] developers": confirm these figures. -->
        <p>We take pride in the range of projects we have helped deliver through consultation and our services: cost planning, cost control, contract management and project management. The sectors we have most commonly worked with include:</p>
      </div>
      <ul class="pr-chips">
        <li>Residential (mansions, bungalows, apartments)</li>
        <li>Commercial offices and fit-outs</li>
        <li>Banking and financial institutions</li>
        <li>Data centres</li>
        <li>Industrial and manufacturing</li>
        <li>Energy and power (substations, power generation, oxygen plants)</li>
        <li>Fuel retail</li>
        <li>Telecommunications</li>
        <li>Healthcare</li>
        <li>Government and public infrastructure</li>
        <li>Agriculture</li>
        <li class="pr-chip--more">And much more</li>
      </ul>
      <div class="pr-levers">
        <table>
          <thead><tr><th scope="col">Lever</th><th scope="col">Headline statement</th></tr></thead>
          <tbody>
            <tr><th scope="row">Final account</th><td>Final account agreed within 60–90 days of practical completion (contingent on timely contractor claim/record submission and client sign-off)</td></tr>
            <tr><th scope="row">Disputes</th><td>95%+ of managed projects resolved and closed without escalation to formal arbitration or court litigation</td></tr>
            <tr><th scope="row">Retention and defects liability</th><td>90%+ of retention released on schedule following structured defects tracking and sign-off, with minimal unresolved snag disputes</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       OUR REVIEWS GET RESULTS
       On White: the title on one line, the paragraph, then the five results as cards (the result large in Teal Dark over its story),
       three then two on desktop; then the table.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="pr-wins" aria-labelledby="pr-wins-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="pr-wins-title">Our Reviews <span>Get Results</span></h2>
        <p class="os-sub">We continually hear how our free project feasibility reviews have helped owners and developers take their projects to the next stage with a clear budget. For many clients, the savings and cost control that followed let them secure funding, bring in investors or start a second phase. They can also move on to our core services: cost planning, cost control, contract management and project management.</p>
      </div>
      <div class="pr-results">
        <article class="pr-win"><h3 class="pr-win__fig">7% saved in project costs</h3><p>A private client building a holiday home brought Crest Cost Consultants in at the design stage, before drawings were frozen, on a KES 25M development. By appointing a quantity surveyor (QS) ahead of the contractor, our early cost planning, value engineering, and scope optimization saved KES 1.75M, bringing the final account in 7% below the initial budget.</p></article>
        <!-- CONFIRM: "[7]% saved in project costs": confirm the figure. -->
        <article class="pr-win"><h3 class="pr-win__fig">Variations held to 3.5% of the contract sum</h3><p>A world class data center development stayed within 3.5% of the approved contract sum over 18 months on site, with the variance driven strictly by client-directed technical variations. Acting on our pre-construction cost controls, every client modification across civil and high-density MEPF packages was priced, approved, and logged prior to execution, ensuring complete audit traceability in the final account.</p></article>
        <article class="pr-win"><h3 class="pr-win__fig">8% cut from a contractor’s first price</h3><p>A private developer received a priced Bill of Quantities (BOQ) that appeared inflated against prevailing market rates. Our line-by-line audit flagged 48 rates above current Nairobi benchmarks across civil and specialist packages. Following structured commercial negotiation, the contractor’s initial tender of KES 360M was agreed at KES 331.2M, delivering an immediate saving of KES 28.8M.</p></article>
        <article class="pr-win"><h3 class="pr-win__fig">Final account within 6% of the preliminary budget</h3><p>A diaspora investor building in Nairobi commissioned an early feasibility cost estimate before selecting a contractor. The benchmark range gave the client clear commercial guardrails during tender negotiations, and with every interim payment certificate audited prior to release, the final account landed within 6% of the preliminary estimate.</p></article>
        <article class="pr-win"><h3 class="pr-win__fig">KES 10M project delivered, with no dispute</h3><p>A private homeowner building a residential bungalow engaged Crest Cost Consultants from inception and secured bank financing on the strength of our independent cost plan and Bill of Quantities. With every stage valuation audited and variations agreed upfront, the project closed smoothly on budget without arbitration or litigation, leading the client to retain Crest for their next development.</p></article>
      </div>
      <div class="pr-levers">
        <table>
          <thead><tr><th scope="col">Lever</th><th scope="col">Headline statement</th></tr></thead>
          <tbody>
            <tr><th scope="row">Overrun avoided</th><td>85%–90% of managed projects complete within the approved budget (adjusted for authorized client scope changes), compared against typical industry overruns of 10%–20%</td></tr>
            <tr><th scope="row">Price escalation</th><td>6%–10% of material escalation exposure mitigated through early local/regional sourcing and clear fluctuation and valuation clauses</td></tr>
            <tr><th scope="row">Registered QS</th><td>100% of engagements led or overseen by a BORAQS-registered Quantity Surveyor under Cap 525 standards</td></tr>
            <tr><th scope="row">Protection if something fails</th><td>Backed by Professional Indemnity insurance alongside strict commercial audit and contract administration controls</td></tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHAT'S INCLUDED IN THE REVIEW
       The numbered rows on Deep, as on the Diaspora, Developers, About Us and FAQs pages (it shares their styles, #crest-edge): the title
       centred on two lines (the second in Teal), then the thirteen points as numbered rows, each with its name and its paragraphs; the
       lists inside with a Teal dash before each point, the first words of each point in bold.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">What’s Included <span>in the Review</span></h2>
      </div>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h3 class="eg-name">Know What Your Project Should Really Cost</h3>
            <div class="eg-body">
              <p>A guess-based budget can leave you millions short before you break ground. We assess what your project is likely to cost and tell you when your numbers don’t add up. A five-bedroom house in Karen is nowhere near KES 20 million. It’s closer to KES 50 million. For data centres, we use cost per megawatt. You leave with a realistic range.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h3 class="eg-name">Plan How Much Money You’ll Need, and When</h3>
            <div class="eg-body">
              <p>Knowing the total is half the picture. We map your funding needs against the construction programme, month by month, showing how much you’ll need at each stage, when to raise, borrow or send it and, for income-generating projects, when returns may begin. You plan your cash flow with confidence and avoid costly stops from running short.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h3 class="eg-name">See Where You Are on the Map of a Build, and What You Can Still Change</h3>
            <div class="eg-body">
              <p>A build has six stages, from project initiation to handover, plus the final account. We show you which stage you are in and which decisions are still open. Most savings are available before the design is frozen. After that, they are gone.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h3 class="eg-name">See How Tax Touches Your Project</h3>
            <div class="eg-body">
              <p>Tax reaches your budget in more places than most owners expect. We show where VAT, withholding tax and statutory levies fall in your costs, whether each quote includes them or leaves them out, and how to split the cost so your accountant has what they need. We don’t give tax advice. We give you the numbers, and we tell you when to bring in a tax adviser.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h3 class="eg-name">Find Savings Before Costly Decisions Lock In</h3>
            <div class="eg-body">
              <p>The biggest savings come before your design is final. We challenge unrealistic rates and reconsider decisions that push your budget up, before drawings are approved and contracts signed. When we’re involved from the start, our target is to save you 7–10% of project cost without compromising quality, function or safety.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h3 class="eg-name">Avoid 3 Expensive Mistakes Before Building</h3>
            <div class="eg-body">
              <p>Three mistakes can undermine a project before it starts.</p>
              <ul class="pr-points">
                <li><strong>Building without a quantity surveyor.</strong> It’s like going shopping with no budget. You find out what it cost when you reach the till.</li>
                <li><strong>Hiring one who isn’t properly registered.</strong> Few quantity surveyors in Kenya are registered with the Board. If things go wrong, an unregistered one can’t stand in court as the QS on your project.</li>
                <li><strong>Calling one after problems surface.</strong> When we join before the contractor, savings average about 7%. When we’re called in after problems start, owners have often already spent 20% to 25% extra.</li>
              </ul>
              <!-- CONFIRM: "[Lead QS estimates, source and date needed.]": add the source and date for the 7% and 20% to 25% figures. -->
              <p>We explain what to check, when to involve a QS and how early cost planning protects your money while the chance to prevent costs still exists.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h3 class="eg-name">Spot 7 Contractor Tactics That Inflate Costs</h3>
            <div class="eg-body">
              <p>A low quote isn’t always a cheaper project. Honest contractors don’t set out to do these, and even honest sites drift into some by accident. A second pair of eyes protects both sides. We walk you through seven tactics, the warning signs and how independent checks keep spending accountable:</p>
              <ul class="pr-points">
                <li><strong>Low bid, high variation.</strong> The lowest price leaves items out, then returns for “extras” that were always part of the job.</li>
                <li><strong>Front-loaded rates.</strong> Early items like site setup and foundations are priced high, so you’re exposed if work slows or stops.</li>
                <li><strong>Padded provisional sums.</strong> A round figure for work “to be decided”, then spent in full.</li>
                <li><strong>Inflated percentage-complete.</strong> A certificate says the slab is 70% done when it’s 40%.</li>
                <li><strong>The material swap.</strong> The specification names one grade or supplier and the site gets another, while you pay the specified price.</li>
                <li><strong>Delay claims that weren’t yours.</strong> Extra time and money claimed for hold-ups that trace back to the contractor.</li>
                <li><strong>Marked-up dayworks and subcontractors.</strong> Hourly rates inflated, or a subcontractor’s price passed through with a margin and no competing quote.</li>
              </ul>
              <p>Small errors add up. Wrong quantities alone are often worth 0.5% to 1% of a contract each. We’ll also show you how a project quoted at KES 30 million can finish at KES 40 million, and how to find where the 10 million went (illustrative).</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">08</span>
            <h3 class="eg-name">Make Sure Your Money Buys a Safe, Quality Build</h3>
            <div class="eg-body">
              <p>A building can look finished and still fall short of the design, specifications or safety standards. We don’t certify structural safety. That’s the structural engineer’s job. We check that your money pays for the work specified. Under the National Building Code 2024, every member of the development team is accountable, so we go through six essential checks:</p>
              <ul class="pr-points">
                <li>An approved structural design and a soil report before you pour.</li>
                <li>Current licences, matched to the job.</li>
                <li><strong>Grades written into the bill of quantities.</strong> Steel, concrete mix and blocks are specified and priced, so a cheaper grade shows up as a visible change, not a quiet saving. Test results are kept.</li>
                <li><strong>An inspection before every pour and every payment.</strong> Foundations, reinforcement and formwork are checked before the next stage is paid for.</li>
                <li>A licensed professional on site, all the time.</li>
                <li><strong>Named responsibility.</strong> We make sure who signs what is on paper.</li>
              </ul>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">09</span>
            <h3 class="eg-name">Know the Team Your Project Needs</h3>
            <div class="eg-body">
              <p>Not every project needs the same team. A family home may need an architect, a structural engineer and a quantity surveyor. A 40-unit block adds mechanical, electrical and plumbing design, a project manager and a ground investigation. A data centre, hospital or plant adds specialists for power, cooling, medical gas or fire. We tell you which professionals your project needs, the order to hire them in and what each should deliver. You pay for the right team, no more and no less.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">10</span>
            <h3 class="eg-name">Pitching to Investors or a Bank? Get a Playbook</h3>
            <div class="eg-body">
              <p>Financiers test the same things first: the cost range and its basis, the funding by stage, when returns begin and which risks you’ve priced. You get a short playbook built from investor pitches we have supported, with the questions to expect and the numbers that answer them. You walk in with figures that hold up under questioning.</p>
              <!-- CONFIRM: "built from [number] investor pitches we have supported [to confirm]": add the number of investor pitches. -->
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">11</span>
            <h3 class="eg-name">Know What It Will Cost to Run, Not Just to Build</h3>
            <div class="eg-body">
              <p>The build is one bill. Maintenance, utilities, replacement and security are the next. We show how today’s specification choices change what the building costs to run, so you can compare capex (the cost to build) and opex (the cost to run) before the design freezes.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">12</span>
            <h3 class="eg-name">Get Advice Tailored to Your Project and Goals</h3>
            <div class="eg-body">
              <p>A family home, an income-generating development, a commercial building and a data centre each need different thinking. We look at your plans, budget, intended use and stage, and you get guidance for your project, not someone else’s.</p>
              <ul class="pr-points">
                <li><strong>First-time builder:</strong> your budget range, the order to hire in and what you can still change.</li>
                <li><strong>Property developer:</strong> whether it works, how much funding it needs and when the return starts, before the bank or your buyers ask.</li>
                <li><strong>Investor or joint-venture partner:</strong> the numbers to pitch with, and what financiers will test first.</li>
                <li><strong>Commercial or business owner:</strong> what your premises should cost, so construction doesn’t eat the capital your business needs.</li>
                <li><strong>Industrial or technical owner:</strong> mechanical, electrical, plumbing and fire protection (MEPFP) often carry a large share of the cost of data centres, oxygen plants, power plants and substations. We price them.</li>
                <li><strong>Kenyan building from abroad:</strong> a video session, and a plan to pay in stages against work actually done.</li>
                <li><strong>Contractor:</strong> your quantities, claims and final account, checked before anyone else challenges them. On any one project we act for the owner or the contractor, never both.</li>
              </ul>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">13</span>
            <h3 class="eg-name">Leave with a Clear Action Plan and a 13-Point Checklist</h3>
            <div class="eg-body">
              <p>You won’t leave with more questions than answers. You get a one-page summary of key findings and the Crest Cost Consultants 13-Point Pre-Build Check, a checklist to take to contractor meetings so you can scrutinise costs and spot issues before committing. We clarify where your project stands and which decisions to make first.</p>
            </div>
          </li>
      </ol>
    </div>
  </section>

  <!-- ==================================================================
       WHAT OUR LATEST REVIEW REQUESTERS HAVE TO SAY
       The same design as the client quotes on the other pages (it shares their styles and slider, #crest-say): the title on two lines,
       then one quote at a time on a Deep panel, who said it under the second.
       CONFIRM: these are the site's two client quotes, in place until quotes from review requesters are added.
       ================================================================== -->
  <section id="crest-say" aria-labelledby="crest-say-title">
    <div class="rv-wrap">
      <div class="rv-head" data-reveal>
        <h2 class="rv-title" id="crest-say-title">What Our Latest Review Requesters <span>Have to Say</span></h2>
      </div>
      <div class="rv-stage" data-reveal>
        <div class="rv-track">
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“He calmed my mind. It made me see the project from the view of an expert.”</p></blockquote></figure>
          <figure class="rv-card"><svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg><blockquote><p>“Peace of mind. He was very honest and I appreciated it.”</p></blockquote><figcaption>Property investor, Nairobi</figcaption></figure>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       NOT SURE YOU'RE READY?
       On Paper: the title on one line, the three paragraphs in a readable column, then the Our Story page's Deep panel with the Lime
       button (it opens the booking pop-up).
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="pr-ready" aria-labelledby="pr-ready-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="pr-ready-title">Not sure <span>you’re ready?</span></h2>
      </div>
      <div class="os-copy">
        <p>You don't need finished drawings, a detailed budget or a contractor's quote to get started. Bring whatever you have; a plot, a rough idea, preliminary drawings, a budget or a proposal you're considering.</p>
        <p>We'll help you understand the likely costs, key decisions and next steps before committing your money. We'll explain technical terms in plain language, answer your questions honestly and offer practical guidance without pressure or any obligation to hire us. If your project falls outside our scope, we'll let you know and point you towards a suitable professional.</p>
        <p>Meet us at our office or arrange a video consultation. The Project Feasibility Review is free for projects within Nairobi. Building elsewhere in Kenya? We'll explain any applicable travel costs upfront, before you commit.</p>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book Free Project Cost Review</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHO ARE WE?
       On White: the title on one line, then the three paragraphs in a readable column (justified on desktop).
       ================================================================== -->
  <section class="os-sec os-sec--white" id="pr-about" aria-labelledby="pr-about-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="pr-about-title">Who <span>Are We?</span></h2>
      </div>
      <div class="os-copy">
        <p>Crest Cost Consultants exists for clarity, which is what we’ve seen clients really want: numbers they understand and trust. We are a lean team by design, so decisions are quick and you speak to the people working on your project, never a manager relaying messages.</p>
        <p>We are building AI and technology into our work as tools that multiply accuracy, not replace it. Additionally, we watch where construction is heading: smarter tools and cleaner, greener energy choices that can no longer be ignored.</p>
        <p>So where it makes sense, and without compromising quality, we help clients weigh those options and educate the market. We give back through community projects and train young architects and other professionals for a changing industry.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       FAQS
       The same design as the FAQ on the home, Contact Us and FAQs pages (it shares its styles and script, #crest-faq), on Paper: the title,
       then the ten questions, each in its own box that opens to show its answer (the first starts open). Without script.js every answer
       simply shows.
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title"><span>FAQs</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">Why is the review free, and do I have to hire Crest afterwards?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>No. The review is a working conversation of 1.5 to 2 hours in which we learn what you want to build, where, how it is funded and what you need it to achieve. It is free for projects in Nairobi. We do it so you can see how we think before you decide anything. After the review, we send a fee proposal only if we agree we are a good fit, and you owe nothing until you sign an engagement contract. You can take the review and walk away.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">Is Crest Cost Consultants a legitimate firm, and who will I be speaking to?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>You will speak to Stephen Mwangi, Lead QS and founder. He is registered with the Board of Registration of Architects and Quantity Surveyors of Kenya (BORAQS) and is a member of the Institute of Quantity Surveyors of Kenya (IQSK). He holds a Bachelor of Quantity Survey (second class upper) and has worked on more than 50 projects and clients across residential, commercial and industrial work, including data centres. We are working towards BORAQS registration for the firm. We carry professional indemnity insurance. Also, we only share client names only with consent.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">Why do I need a quantity surveyor if my contractor can already price the job?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>A contractor is running a business, so it is normal for their price to include a margin you cannot see. A quantity surveyor (QS) works for you. We compare each rate on a contractor’s list against current Nairobi rates before you pay, query items that sit outside the market range and negotiate rates on your behalf. The review shows you what this looks like on your own project before you commit to anything.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">What will I leave with, and is it a quote or a Bill of Quantities?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>You leave with a budgetary estimate, which is a cost range based on your brief or drawings. It is not a Bill of Quantities (BOQ), the line-by-line priced list of everything to be built. The BOQ comes later and gives the exact cost. The review helps you see whether the project is financially viable and what to prepare before the next stage. Clients have used it to explain the numbers to investors and architects. It does not cover structural safety, approvals or legal advice. We control cost and contract, and your engineers and architects remain responsible for structural design.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">How accurate is the review, and how will I know I can trust it?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A review is a range, not a final price, because the exact cost depends on the design and the BOQ. We label every figure as a budgetary estimate, BOQ, certified payment or final account, and we use current rates. Accuracy is the thing we guard most closely, because the biggest risk in our work is an error or omission in the numbers. Our approach is to spend most of the process checking figures and to show our working. If your numbers don’t match ours or your contractor’s, we walk you through why.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">Will a person or an AI tool do the review?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>A person. Your review is led by the Lead QS. We use software to speed up calculations, and a qualified, human, QS checks every figure before you see it.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">Can I do the review if I don’t have drawings, or if my contractor has already started?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes to both. Without drawings, we work from your brief, such as the building type, size, location and finish level. If drawings exist, we measure the floor areas and apply rates for your area. If a contractor is already on site, you have missed the cheapest moment to bring us in, because early involvement gives us the most room to influence cost. We can still check rates, valuations and claims, so a review is worth having. If you are not sure which stage you are at, tell us in the booking form and we will work it out with you.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">How long does it take, what should I prepare, and what if I get stuck?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Plan for 1.5 to 2 hours or less. We will ask what you intend to build, where, how it is funded, why you are building it, who it is for and whether you have a contractor in mind. You do not need to prepare documents. If you have drawings or a plot location, bring them. If you don’t know an answer, say so, because we define every term in plain language and work with what you have. For projects outside Nairobi, you can meet us at our office or online, or we can visit the site, in which case we coordinate on how to cater for any travel and accommodation.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">What happens to my details and project documents?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>We use your details to prepare and follow up on your review, and for nothing else. We do not share your plot details, plans or finances with contractors, banks or other parties without your consent. We handle personal data in line with the Data Protection Act, 2019.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">What if the review shows my budget is too low or the project isn’t viable?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>We will tell you in the first meeting. If a budget cannot buy the building you have in mind, we say so and show what could change, such as scope, finish level or phasing. If the project is viable but our fees are beyond your budget, we will refer you to a professional who can work within it. We also turn down clients who want shortcuts or unverified estimates, or who want to use us to punish a contractor. Our job is to be fair to everyone on the project.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WE'RE RECOGNIZED BY: the company logos, the key figures and the accreditations, as on the home page (lists in functions.php:
       crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), under this page's own title.
       ================================================================== -->
  <section id="crest-proof" aria-labelledby="crest-proof-title">
    <!-- the measuring-rule strip along its top -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <h2 class="pf-title" id="crest-proof-title">We’re <span>Recognized By</span></h2>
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
