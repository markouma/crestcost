<?php
/**
 * FAQs page (/faqs/).
 * Used automatically for the page whose URL slug is "faqs" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: a page header in the style of WS Law's inner pages (#crest-pagehead: the page's name, the
 * paragraph, the company logos (#fq-logos) and two buttons, the first opening the booking pop-up), then this page's own sections, and the
 * booking pop-up: "Frequently Asked Questions About Quantity Surveying in Kenya" (#crest-faq, the home page's FAQ, with links to the
 * home page and the Diaspora Hub), "Frequently Asked Questions About Project Management in Kenya" (#crest-faq-pm, the same design, with a
 * link to Services, its Deep panel and the accreditations (#fq-accred) under it), "Why Choose Crest Cost Consultants?" with "What Makes
 * Crest Cost Different?" (#crest-edge, the numbered rows, 05-10 behind "Show More"), "How the Process Works" (#fq-process, numbered steps
 * down a Teal line, 4-9 behind "Show More"), "Partnerships, Recognitions & Collaborations" (#crest-proof, its paragraph linking to About
 * Us and Case Studies), "What Our Clients Say" (#crest-say, with the company figures (#fq-figures) before its buttons), "Start with a
 * Free, No-Obligation Project Feasibility Consultation" (#os-consult, with a link to Sectors) and "Resources" (#crest-resources, without
 * the FAQs card). Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in
 * functions.php), sit after the first questions, after "How the Process Works" and after "What Our Clients Say", each card followed by
 * a Paper section.
 * The "Project Cost Calculator" buttons go to the Calculators link in crest_resource_links() (functions.php), once it is set.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* =====================================================================
   SEO: title, meta description, keywords and schema for the FAQs page (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Quantity Surveying FAQs in Kenya | Crest Cost Consultants';
$crest_seo_desc  = 'Answers to common questions about quantity surveying & construction project management in Kenya. Speak to our team for further guidance.';
$crest_seo_keys  = 'Quantity surveying FAQs in Kenya, Construction FAQs in Kenya, Quantity surveying questions and answers, Construction cost management FAQs, Project management FAQs';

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
      "@type": "FAQPage",
      "@id": "https://crestcostconsultants.com/faqs/#webpage",
      "url": "https://crestcostconsultants.com/faqs/",
      "name": "Quantity Surveying FAQs in Kenya | Crest Cost Consultants",
      "headline": "Project Management and Quantity Surveying in Kenya: Frequently Asked Questions",
      "description": "Answers to common questions about quantity surveying, construction costs and project management in Kenya. Still have questions? Speak to our team for expert guidance.",
      "datePublished": "2026-12-02",
      "dateModified": "2026-12-03",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-GB",
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/faqs/#breadcrumb"
      },
      "mainEntity": [
        {
          "@type": "Question",
          "name": "What Does a Quantity Surveyor Do, and Why Do I Need One?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A quantity surveyor manages the financial and contractual aspects of construction. This includes estimating costs, preparing Bills of Quantities (BoQs), evaluating contractor quotations, monitoring expenditure, assessing variations, contract administration & management and reviewing payment claims. We help you understand what your project should cost, identify unjustified charges and maintain a clear record of where your money goes, from early planning to the final account."
          }
        },
        {
          "@type": "Question",
          "name": "How Much Does It Cost to Build a House or Commercial Building in Kenya?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "There is no single figure that accurately covers every project. Costs depend on location, size, design, specifications, site conditions, materials and intended use. A general cost-per-square-metre estimate can provide an initial indication, but it may not account for your project's specific requirements. At Crest Cost Consultants, we assess your project details to develop a more realistic budget and help you identify potential savings before you make major financial commitments."
          }
        },
        {
          "@type": "Question",
          "name": "When Should I Hire a Quantity Surveyor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ideally, engage a quantity surveyor during the early planning and design stages, before finalising your design or appointing a contractor. Early involvement allows you to test whether your budget matches your ambitions, compare design options, identify cost risks and plan procurement. You can still engage a quantity surveyor once construction has started, but some opportunities to prevent avoidable expenditure may already have passed."
          }
        },
        {
          "@type": "Question",
          "name": "Can a Quantity Surveyor Help Me Avoid Being Overcharged by a Contractor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. A quantity surveyor can independently assess quantities, scrutinise rates, compare quotations, review payment claims and evaluate variations against the contract and work completed. A quotation that appears cheaper may exclude essential work, while an additional charge may not be justified. We help you examine the details before making payment decisions, so you have a clearer basis for questioning costs and holding the project financially accountable."
          }
        },
        {
          "@type": "Question",
          "name": "What Is a Bill of Quantities (BoQ), and Do I Need One?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A Bill of Quantities (BoQ) is a formal, line-by-line financial blueprint prepared by a Quantity Surveyor that breaks down a construction or engineering project into a fully measured, itemized schedule of all required materials, labor, plant, and specialist services, spanning Civil, Builder’s works, and MEPF systems. By translating architectural and engineering drawings into standardized, measured units (m2, m3, m, or nr), a BoQ establishes a uniform baseline that forces competing contractors to bid on the exact same scope of work, eliminating unverified lump-sum risks and providing project owners, corporate boards, and lenders with an audited foundation for tender evaluation, monthly progress valuations, and variation management. It helps you compare quotations on a more consistent basis, establish a cost baseline and manage changes during construction. Without adequate cost documentation, it can be harder to determine whether bids are comparable or whether additional charges are reasonable. The appropriate documentation depends on the project's size, complexity and procurement approach. We help you establish the level of cost information your project needs."
          }
        },
        {
          "@type": "Question",
          "name": "Can a Quantity Surveyor Help Me Manage a Construction Project While I Am Abroad?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. If you are part of the Kenyan diaspora or investing in a project you cannot visit regularly, independent cost oversight can help you stay informed about expenditure and decisions on the ground. We can assess payment requests, review variations, track budget changes and provide cost information within the agreed scope of our appointment. This gives you a clearer picture of how project progress relates to the money being spent, even when you cannot be physically present."
          }
        },
        {
          "@type": "Question",
          "name": "Can I Reduce Construction Costs Without Compromising Quality or Safety?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Cost savings can come from correcting quantity errors, challenging unreasonable rates, comparing competitive quotations, controlling variations and identifying unnecessary expenditure. We also consider value engineering: exploring alternative materials, specifications or methods that achieve the required performance at a lower cost. The aim is not simply to choose the cheapest option. It is to obtain better value while preserving essential quality, functionality and structural safety."
          }
        },
        {
          "@type": "Question",
          "name": "What Is the Crest Cost Consultants Cost Certainty Guarantee?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Our Cost Certainty Guarantee is designed to improve cost control through early planning, independent scrutiny, transparent reporting and disciplined variation management. When we are engaged from the beginning and the agreed conditions are met, our guarantee targets 7–10% savings in project cost through measures such as rate reviews, competitive procurement, quantity checks and value engineering. The applicable terms should be confirmed as part of our engagement. We also focus on explaining expenditure, flagging cost risks early and challenging charges that lack adequate justification, helping you make informed decisions throughout the project."
          }
        },
        {
          "@type": "Question",
          "name": "How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Check the professional's registration with the relevant regulatory body, valid practising status and experience with projects similar to yours. Ask for a clear scope of work, fee structure and explanation of how quantities, rates, payment claims and variations will be reviewed and reported. Trust should rest on professional standards, transparent communication and accountability, not promises alone. At Crest Cost Consultants, our approach is to make the numbers understandable, explain significant changes and give you a clear basis for financial decisions."
          }
        },
        {
          "@type": "Question",
          "name": "How Do I Get Started With Crest Cost Consultants?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Start with our free, no-obligation Project Feasibility Review for projects within Nairobi. We discuss what you want to build, the location, your budget, funding arrangements and intended outcome. We then help you consider likely costs, key risks, the professionals your project may need and the next decisions to make. Bring your drawings or preliminary budget if you have them; if you are still at the idea stage, we can start there. You can arrange a virtual consultation or visit us at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi. For projects outside Nairobi, site visits and travel arrangements can be discussed in advance. Ready to make your project costs clearer? Book your Project Feasibility Consultation and take the next step with better-informed decisions."
          }
        },
        {
          "@type": "Question",
          "name": "What Does a Construction Project Manager Do?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A construction project manager coordinates the people, activities, resources and decisions needed to deliver a project. Depending on the agreed scope, this may include planning the programme, coordinating consultants and contractors, monitoring progress, managing risks, overseeing procurement and reporting to the client. At Crest Cost Consultants, we recognise that cost, time, quality and coordination are interconnected. Our approach helps you understand how decisions in one area can affect the entire project, so problems can be identified and addressed before they become more expensive or disruptive."
          }
        },
        {
          "@type": "Question",
          "name": "When Should I Hire a Project Manager for My Construction Project?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Ideally, involve a project manager during the early planning stages, before major design, procurement or construction commitments are made. Early involvement helps establish clear responsibilities, realistic timelines, coordination procedures and decision-making processes. Bringing someone in only after delays, disputes or budget problems have developed can limit the available options for correcting them. The earlier the project is organised properly, the easier it is to manage expectations and maintain control over delivery."
          }
        },
        {
          "@type": "Question",
          "name": "What Is the Difference Between a Project Manager and a Quantity Surveyor?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A project manager focuses on coordinating the overall delivery of a project, including its programme, resources, stakeholders, risks and progress. A quantity surveyor focuses primarily on its financial and contractual aspects, including cost planning, Bills of Quantities, tender evaluation, valuations, variations and final accounts. The roles complement each other. A scheduling decision can affect labour, preliminaries and financing costs, while a cost-saving proposal can affect the programme or required specifications. At Crest Cost Consultants, we understand the value of connecting project coordination with cost control, helping clients see the wider implications of decisions rather than managing each concern in isolation."
          }
        },
        {
          "@type": "Question",
          "name": "How Can a Project Manager Help Prevent Construction Delays?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "A project manager can establish a realistic programme, identify critical activities, coordinate contractors and consultants, track progress and address emerging risks. Delays may result from late design information, procurement problems, unavailable materials, slow approvals, poor coordination or unforeseen site conditions. Regular monitoring helps identify these issues early enough to consider corrective action. No project manager can eliminate every unforeseen event, but disciplined planning, clear communication and timely decisions can reduce avoidable delays and help limit their financial consequences."
          }
        },
        {
          "@type": "Question",
          "name": "Can a Project Manager Help Me Control My Construction Budget?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes. Effective project management helps control expenditure by coordinating decisions, monitoring progress against the plan, managing changes and identifying risks that could affect cost. However, project coordination alone may not provide the detailed financial scrutiny needed to assess quantities, rates, valuations and contractor claims. This is where quantity surveying adds value. We bring these considerations together so that decisions about time, scope, procurement and delivery are evaluated alongside their financial implications."
          }
        },
        {
          "@type": "Question",
          "name": "How Do I Know Whether My Contractor Is Doing the Work Properly and on Time?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Clear contractual requirements, an agreed programme, documented progress reviews and appropriate quality checks are essential. A project manager can monitor progress against planned milestones, coordinate inspections with the relevant professionals, record issues and follow up on corrective actions. Payment assessments and technical inspections should be undertaken by the professionals appointed and authorised for those responsibilities. At Crest Cost Consultants, we believe project updates should help you understand what has actually been completed, what remains outstanding and which issues require a decision, not simply provide reassuring reports."
          }
        },
        {
          "@type": "Question",
          "name": "What Should I Do When My Construction Project Encounters Unexpected Problems?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The first step is to understand the problem, its cause and its likely effect on cost, time, quality and the agreed scope. Depending on the circumstances, the response may involve revising the programme, reviewing alternative solutions, coordinating technical advice, assessing a proposed variation or agreeing on a recovery plan. Decisions should be documented, and contractual notification and approval requirements should be followed. We help clients assess the practical and financial implications of changes so they can make informed decisions instead of reacting to each new problem without understanding its wider impact."
          }
        },
        {
          "@type": "Question",
          "name": "Can I Manage a Construction Project in Kenya While Living Abroad?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Yes, although effective remote management requires clear reporting, reliable documentation, defined responsibilities and trusted professionals on the ground. Your appointed team should provide agreed updates on progress, expenditure, outstanding decisions, risks and changes. Photographs and virtual meetings can help, but they should be supported by appropriate records and verification. For diaspora clients, our project oversight and cost management services can help connect what is happening on site with the financial commitments being made, giving you a clearer picture of your project without requiring constant physical presence."
          }
        },
        {
          "@type": "Question",
          "name": "How Much Does Construction Project Management Cost in Kenya?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "The fee depends on the project's size, complexity, duration, location, procurement method and the responsibilities assigned to the project manager. The fee structure may be based on an agreed fixed amount, a percentage of project cost, time-based charges or another arrangement suited to the scope. Before appointing a project manager, clarify exactly what is included, how often progress will be reported, who will coordinate consultants and contractors, and how additional work will be charged. We recommend defining the required services and likely project demands before comparing fees. The lowest fee is not necessarily the best value if important coordination, reporting or oversight responsibilities are left uncovered."
          }
        },
        {
          "@type": "Question",
          "name": "How Do I Get Started With Crest Cost's Project Management Services?",
          "acceptedAnswer": {
            "@type": "Answer",
            "text": "Start with our free, no-obligation Project Feasibility Review for projects within Nairobi. We discuss your project objectives, location, budget, expected timeline and current stage of development. We then help you consider the likely costs, delivery risks, professional team requirements and key decisions to address before moving forward. If you already have drawings, a budget or a contractor's quotation, we can discuss how these inform your next steps. If you are still at the idea stage, we can start there. Arrange a virtual consultation or visit us at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi. For projects outside Nairobi, site visits and travel arrangements can be discussed in advance. Ready to bring greater clarity to your project's cost, timeline and delivery? Book a Project Feasibility Consultation and start with a clearer plan."
          }
        }
      ]
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/faqs/#breadcrumb",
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
          "name": "FAQs",
          "item": "https://crestcostconsultants.com/faqs/"
        }
      ]
    },
    {
      "@type": "WebSite",
      "@id": "https://crestcostconsultants.com/#website",
      "url": "https://crestcostconsultants.com/",
      "name": "Crest Cost Consultants",
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "inLanguage": "en-GB"
    },
    {
      "@type": "Organization",
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "url": "https://crestcostconsultants.com/",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants"
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();
?>
<main id="content" class="crest-page crest-faqs">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the page's name large and
       centred ("Frequently Asked Questions" in Teal Dark), the paragraph, the company logos (#fq-logos, as in "Partnerships, Recognitions
       & Collaborations"), then the two buttons (the first opens the booking pop-up, the second goes to the Project Cost Calculator).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Project Management and Quantity Surveying in Kenya: <span>Frequently Asked Questions</span></h1>
      <div class="ph-text">
        <p>Get clear answers to common questions about planning, coordinating and delivering construction projects in Kenya. From managing contractors and timelines to controlling costs, coordinating professionals and handling unexpected changes, understand what effective project management involves. Still need guidance on your project? Book a free, no-obligation Project Feasibility Review for projects in Nairobi to understand likely costs, key risks and what to consider before committing your money.</p>
      </div>
      <div class="pf-strip" id="fq-logos">
        <h2 class="pf-head">Companies We Have Worked With</h2>
        <?php crest_proof_logos( crest_reviewed_companies() ); ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="<?php echo esc_url( crest_calculator_url() ); ?>">Project Cost Calculator</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       FREQUENTLY ASKED QUESTIONS ABOUT QUANTITY SURVEYING IN KENYA
       The same design as the FAQ on the home, Contact Us and Developers pages (it shares its styles and script, #crest-faq): on White,
       the title on two lines (the second in Teal Dark), then the ten questions, each in its own box that opens to show its answer (the
       first starts open). The answers link to the home page (question 2) and the Diaspora Hub (question 6). Without script.js every
       answer simply shows. (Its Deep panel went on 9 December 2026: the page header has the buttons.)
       ================================================================== -->
  <section id="crest-faq" aria-labelledby="crest-faq-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-title">Frequently Asked Questions About <span>Quantity Surveying in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q1" aria-controls="fq-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Quantity Surveyor Do, and Why Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a1" role="region" aria-labelledby="fq-q1"><div class="fq-in">
            <p>A quantity surveyor manages the financial and contractual aspects of construction. This includes estimating costs, preparing Bills of Quantities (BoQs), evaluating contractor quotations, monitoring expenditure, assessing variations, contract administration &amp; management and reviewing payment claims.</p>
            <p>We help you understand what your project should cost, identify unjustified charges and maintain a clear record of where your money goes, from early planning to the final account.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q2" aria-controls="fq-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">How Much Does It Cost to Build a House or Commercial Building in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a2" role="region" aria-labelledby="fq-q2"><div class="fq-in">
            <p>There is no single figure that accurately covers every project. Costs depend on location, size, design, specifications, site conditions, materials and intended use.</p>
            <p>A general cost-per-square-metre estimate can provide an initial indication, but it may not account for your project's specific requirements. At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we assess your project details to develop a more realistic budget and help you identify potential savings before you make major financial commitments.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q3" aria-controls="fq-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">When Should I Hire a Quantity Surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a3" role="region" aria-labelledby="fq-q3"><div class="fq-in">
            <p>Ideally, engage a quantity surveyor during the early planning and design stages, before finalising your design or appointing a contractor.</p>
            <p>Early involvement allows you to test whether your budget matches your ambitions, compare design options, identify cost risks and plan procurement. You can still engage a quantity surveyor once construction has started, but some opportunities to prevent avoidable expenditure may already have passed.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q4" aria-controls="fq-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">Can a Quantity Surveyor Help Me Avoid Being Overcharged by a Contractor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a4" role="region" aria-labelledby="fq-q4"><div class="fq-in">
            <p>Yes. A quantity surveyor can independently assess quantities, scrutinise rates, compare quotations, review payment claims and evaluate variations against the contract and work completed.</p>
            <p>A quotation that appears cheaper may exclude essential work, while an additional charge may not be justified. We help you examine the details before making payment decisions, so you have a clearer basis for questioning costs and holding the project financially accountable.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q5" aria-controls="fq-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">What Is a Bill of Quantities (BoQ), and Do I Need One?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a5" role="region" aria-labelledby="fq-q5"><div class="fq-in">
            <p>A Bill of Quantities (BoQ) is a formal, line-by-line financial blueprint prepared by a Quantity Surveyor that breaks down a construction or engineering project into a fully measured, itemized schedule of all required materials, labor, plant, and specialist services, spanning Civil, Builder’s works, and MEPF systems. By translating architectural and engineering drawings into standardized, measured units (m2, m3, m, or nr), a BoQ establishes a uniform baseline that forces competing contractors to bid on the exact same scope of work, eliminating unverified lump-sum risks and providing project owners, corporate boards, and lenders with an audited foundation for tender evaluation, monthly progress valuations, and variation management.</p>
            <p>It helps you compare quotations on a more consistent basis, establish a cost baseline and manage changes during construction. Without adequate cost documentation, it can be harder to determine whether bids are comparable or whether additional charges are reasonable.</p>
            <p>The appropriate documentation depends on the project's size, complexity and procurement approach. We help you establish the level of cost information your project needs.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q6" aria-controls="fq-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">Can a Quantity Surveyor Help Me Manage a Construction Project While I Am Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a6" role="region" aria-labelledby="fq-q6"><div class="fq-in">
            <p>Yes. If you are part of the <a href="https://crestcostconsultants.com/diaspora-hub/" style="color:#000 !important;text-decoration:underline !important;">Kenyan diaspora or investing in a project you cannot visit regularly</a>, independent cost oversight can help you stay informed about expenditure and decisions on the ground.</p>
            <p>We can assess payment requests, review variations, track budget changes and provide cost information within the agreed scope of our appointment. This gives you a clearer picture of how project progress relates to the money being spent, even when you cannot be physically present.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q7" aria-controls="fq-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">Can I Reduce Construction Costs Without Compromising Quality or Safety?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a7" role="region" aria-labelledby="fq-q7"><div class="fq-in">
            <p>Yes. Cost savings can come from correcting quantity errors, challenging unreasonable rates, comparing competitive quotations, controlling variations and identifying unnecessary expenditure.</p>
            <p>We also consider value engineering: exploring alternative materials, specifications or methods that achieve the required performance at a lower cost. The aim is not simply to choose the cheapest option. It is to obtain better value while preserving essential quality, functionality and structural safety.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q8" aria-controls="fq-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">What Is the Crest Cost Consultants Cost Certainty Guarantee?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a8" role="region" aria-labelledby="fq-q8"><div class="fq-in">
            <p>Our Cost Certainty Guarantee is designed to improve cost control through early planning, independent scrutiny, transparent reporting and disciplined variation management.</p>
            <p>When we are engaged from the beginning and the agreed conditions are met, our guarantee targets 7–10% savings in project cost through measures such as rate reviews, competitive procurement, quantity checks and value engineering. The applicable terms should be confirmed as part of our engagement.</p>
            <p>We also focus on explaining expenditure, flagging cost risks early and challenging charges that lack adequate justification, helping you make informed decisions throughout the project.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q9" aria-controls="fq-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">How Do I Know If a Quantity Surveyor Is Qualified and Trustworthy?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a9" role="region" aria-labelledby="fq-q9"><div class="fq-in">
            <p>Check the professional's registration with the relevant regulatory body, valid practising status and experience with projects similar to yours. Ask for a clear scope of work, fee structure and explanation of how quantities, rates, payment claims and variations will be reviewed and reported.</p>
            <p>Trust should rest on professional standards, transparent communication and accountability, not promises alone. At Crest Cost Consultants, our approach is to make the numbers understandable, explain significant changes and give you a clear basis for financial decisions.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-q10" aria-controls="fq-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">How Do I Get Started With Crest Cost Consultants?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-a10" role="region" aria-labelledby="fq-q10"><div class="fq-in">
            <p>Start with our free, no-obligation Project Feasibility Review for projects within Nairobi. We discuss what you want to build, the location, your budget, funding arrangements and intended outcome.</p>
            <p>We then help you consider likely costs, key risks, the professionals your project may need and the next decisions to make. Bring your drawings or preliminary budget if you have them; if you are still at the idea stage, we can start there.</p>
            <p>You can arrange a virtual consultation or visit us at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi. For projects outside Nairobi, site visits and travel arrangements can be discussed in advance.</p>
          </div></div>
        </div>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after the first questions, before the project management questions. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       FREQUENTLY ASKED QUESTIONS ABOUT PROJECT MANAGEMENT IN KENYA
       The same design as the questions above (#crest-faq-pm shares their styles and script), on Paper: the title on two lines, the ten
       questions (question 8 links to Services), then the Deep panel with its closing line and the two buttons, and the accreditations
       (#fq-accred: the tiles from "Partnerships, Recognitions & Collaborations") under it.
       ================================================================== -->
  <section id="crest-faq-pm" aria-labelledby="crest-faq-pm-title">
    <div class="fq-wrap">
      <h2 class="fq-title" id="crest-faq-pm-title">Frequently Asked Questions About <span>Project Management in Kenya</span></h2>
      <div class="fq-list">
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q1" aria-controls="fq-pm-a1" aria-expanded="true"><span class="fq-num">1.</span><span class="fq-text">What Does a Construction Project Manager Do?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a1" role="region" aria-labelledby="fq-pm-q1"><div class="fq-in">
            <p>A construction project manager coordinates the people, activities, resources and decisions needed to deliver a project. Depending on the agreed scope, this may include planning the programme, coordinating consultants and contractors, monitoring progress, managing risks, overseeing procurement and reporting to the client.</p>
            <p>At Crest Cost Consultants, we recognise that cost, time, quality and coordination are interconnected. Our approach helps you understand how decisions in one area can affect the entire project, so problems can be identified and addressed before they become more expensive or disruptive.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q2" aria-controls="fq-pm-a2" aria-expanded="true"><span class="fq-num">2.</span><span class="fq-text">When Should I Hire a Project Manager for My Construction Project?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a2" role="region" aria-labelledby="fq-pm-q2"><div class="fq-in">
            <p>Ideally, involve a project manager during the early planning stages, before major design, procurement or construction commitments are made.</p>
            <p>Early involvement helps establish clear responsibilities, realistic timelines, coordination procedures and decision-making processes. Bringing someone in only after delays, disputes or budget problems have developed can limit the available options for correcting them.</p>
            <p>The earlier the project is organised properly, the easier it is to manage expectations and maintain control over delivery.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q3" aria-controls="fq-pm-a3" aria-expanded="true"><span class="fq-num">3.</span><span class="fq-text">What Is the Difference Between a Project Manager and a Quantity Surveyor?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a3" role="region" aria-labelledby="fq-pm-q3"><div class="fq-in">
            <p>A project manager focuses on coordinating the overall delivery of a project, including its programme, resources, stakeholders, risks and progress. A quantity surveyor focuses primarily on its financial and contractual aspects, including cost planning, Bills of Quantities, tender evaluation, valuations, variations and final accounts.</p>
            <p>The roles complement each other. A scheduling decision can affect labour, preliminaries and financing costs, while a cost-saving proposal can affect the programme or required specifications.</p>
            <p>At Crest Cost Consultants, we understand the value of connecting project coordination with cost control, helping clients see the wider implications of decisions rather than managing each concern in isolation.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q4" aria-controls="fq-pm-a4" aria-expanded="true"><span class="fq-num">4.</span><span class="fq-text">How Can a Project Manager Help Prevent Construction Delays?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a4" role="region" aria-labelledby="fq-pm-q4"><div class="fq-in">
            <p>A project manager can establish a realistic programme, identify critical activities, coordinate contractors and consultants, track progress and address emerging risks.</p>
            <p>Delays may result from late design information, procurement problems, unavailable materials, slow approvals, poor coordination or unforeseen site conditions. Regular monitoring helps identify these issues early enough to consider corrective action.</p>
            <p>No project manager can eliminate every unforeseen event, but disciplined planning, clear communication and timely decisions can reduce avoidable delays and help limit their financial consequences.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q5" aria-controls="fq-pm-a5" aria-expanded="true"><span class="fq-num">5.</span><span class="fq-text">Can a Project Manager Help Me Control My Construction Budget?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a5" role="region" aria-labelledby="fq-pm-q5"><div class="fq-in">
            <p>Yes. Effective project management helps control expenditure by coordinating decisions, monitoring progress against the plan, managing changes and identifying risks that could affect cost.</p>
            <p>However, project coordination alone may not provide the detailed financial scrutiny needed to assess quantities, rates, valuations and contractor claims. This is where quantity surveying adds value.</p>
            <p>We bring these considerations together so that decisions about time, scope, procurement and delivery are evaluated alongside their financial implications.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q6" aria-controls="fq-pm-a6" aria-expanded="true"><span class="fq-num">6.</span><span class="fq-text">How Do I Know Whether My Contractor Is Doing the Work Properly and on Time?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a6" role="region" aria-labelledby="fq-pm-q6"><div class="fq-in">
            <p>Clear contractual requirements, an agreed programme, documented progress reviews and appropriate quality checks are essential.</p>
            <p>A project manager can monitor progress against planned milestones, coordinate inspections with the relevant professionals, record issues and follow up on corrective actions. Payment assessments and technical inspections should be undertaken by the professionals appointed and authorised for those responsibilities.</p>
            <p>At Crest Cost Consultants, we believe project updates should help you understand what has actually been completed, what remains outstanding and which issues require a decision, not simply provide reassuring reports.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q7" aria-controls="fq-pm-a7" aria-expanded="true"><span class="fq-num">7.</span><span class="fq-text">What Should I Do When My Construction Project Encounters Unexpected Problems?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a7" role="region" aria-labelledby="fq-pm-q7"><div class="fq-in">
            <p>The first step is to understand the problem, its cause and its likely effect on cost, time, quality and the agreed scope.</p>
            <p>Depending on the circumstances, the response may involve revising the programme, reviewing alternative solutions, coordinating technical advice, assessing a proposed variation or agreeing on a recovery plan. Decisions should be documented, and contractual notification and approval requirements should be followed.</p>
            <p>We help clients assess the practical and financial implications of changes so they can make informed decisions instead of reacting to each new problem without understanding its wider impact.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q8" aria-controls="fq-pm-a8" aria-expanded="true"><span class="fq-num">8.</span><span class="fq-text">Can I Manage a Construction Project in Kenya While Living Abroad?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a8" role="region" aria-labelledby="fq-pm-q8"><div class="fq-in">
            <p>Yes, although effective remote management requires clear reporting, reliable documentation, defined responsibilities and trusted professionals on the ground.</p>
            <p>Your appointed team should provide agreed updates on progress, expenditure, outstanding decisions, risks and changes. Photographs and virtual meetings can help, but they should be supported by appropriate records and verification.</p>
            <p>For diaspora clients, <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">our project oversight and cost management services</a> can help connect what is happening on site with the financial commitments being made, giving you a clearer picture of your project without requiring constant physical presence.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q9" aria-controls="fq-pm-a9" aria-expanded="true"><span class="fq-num">9.</span><span class="fq-text">How Much Does Construction Project Management Cost in Kenya?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a9" role="region" aria-labelledby="fq-pm-q9"><div class="fq-in">
            <p>The fee depends on the project's size, complexity, duration, location, procurement method and the responsibilities assigned to the project manager. The fee structure may be based on an agreed fixed amount, a percentage of project cost, time-based charges or another arrangement suited to the scope.</p>
            <p>Before appointing a project manager, clarify exactly what is included, how often progress will be reported, who will coordinate consultants and contractors, and how additional work will be charged.</p>
            <p>We recommend defining the required services and likely project demands before comparing fees. The lowest fee is not necessarily the best value if important coordination, reporting or oversight responsibilities are left uncovered.</p>
          </div></div>
        </div>
        <div class="fq-item">
          <h3 class="fq-q"><button type="button" id="fq-pm-q10" aria-controls="fq-pm-a10" aria-expanded="true"><span class="fq-num">10.</span><span class="fq-text">How Do I Get Started With Crest Cost's Project Management Services?</span><span class="fq-ico" aria-hidden="true"></span></button></h3>
          <div class="fq-a" id="fq-pm-a10" role="region" aria-labelledby="fq-pm-q10"><div class="fq-in">
            <p>Start with our free, no-obligation Project Feasibility Review for projects within Nairobi. We discuss your project objectives, location, budget, expected timeline and current stage of development.</p>
            <p>We then help you consider the likely costs, delivery risks, professional team requirements and key decisions to address before moving forward. If you already have drawings, a budget or a contractor's quotation, we can discuss how these inform your next steps. If you are still at the idea stage, we can start there.</p>
            <p>Arrange a virtual consultation or visit us at Royal Offices, 4th Floor, Room 49, Mogotio Road, Nairobi. For projects outside Nairobi, site visits and travel arrangements can be discussed in advance.</p>
          </div></div>
        </div>
      </div>
      <div class="oc-book fq-ready">
        <p class="fq-ready__line">Ready to bring greater clarity to your project's cost, timeline and delivery? Book a Project Feasibility Consultation and start with a clearer plan.</p>
        <div class="fq-ready__actions">
          <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
          <a class="oc-btn oc-btn--line" href="<?php echo esc_url( crest_calculator_url() ); ?>">Project Cost Calculator</a>
        </div>
      </div>
      <div class="pf-strip" id="fq-accred">
        <h3 class="pf-head">Accreditations, memberships &amp; recognitions</h3>
        <?php crest_proof_logos( crest_accreditation_logos(), 4, crest_accreditation_in_progress() ); ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHY CHOOSE CREST COST CONSULTANTS? / WHAT MAKES CREST COST DIFFERENT?
       The numbered rows on Deep, as on the Diaspora, Developers and About Us pages (it shares their styles, #crest-edge): the title centred
       on two lines (the second in Teal), the two opening paragraphs in a readable column, "What Makes Crest Cost Different?" centred over
       the ten points as numbered rows, each with its name, its short line in Teal and its paragraph; rows 05-10 folded away until the
       Lime "Show More" button opens them (script.js, as on the About Us page); without script.js every row shows.
       ================================================================== -->
  <section id="crest-edge" aria-labelledby="crest-edge-title">
    <div class="eg-wrap">
      <div class="eg-head">
        <h2 class="eg-title" id="crest-edge-title">Why Choose <span>Crest Cost Consultants?</span></h2>
      </div>
      <div class="eg-intro">
        <p>Whether you’re planning your first home, developing commercial property, investing from abroad, comparing contractors or trying to regain control of a project already underway, you need more than a Bill of Quantities. You need to know what your project should cost, where your money is going, what could go wrong and how to make better decisions.</p>
        <p>Our Crest Cost Consultants Cost Certainty Guarantee brings together early cost planning, independent scrutiny, transparent reporting and practical project oversight to help you protect your investment and achieve the outcome you want from your quantity surveyor.</p>
      </div>
      <h3 class="eg-subhead">What Makes Crest Cost Different?</h3>
      <ol class="eg-list">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">01</span>
            <h4 class="eg-name">We Guarantee the Outcome You Really Want</h4>
            <div class="eg-body">
              <p class="eg-tag">Your project. Your priorities. Clear financial direction.</p>
              <p>We begin by understanding what you want to achieve, your budget and the challenges you need to avoid. We then focus our work on helping you make informed decisions, control expenditure and get the value you expect from your project.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">02</span>
            <h4 class="eg-name">Our 7–10% <span class="fq-nb">Cost-Saving</span> Guarantee</h4>
            <div class="eg-body">
              <p class="eg-tag">Keep more of your budget working for you.</p>
              <p>When we’re involved from the start and the agreed conditions are met, we guarantee a target saving of 7–10% in project cost. Through rate reviews, competitive procurement, quantity checks, value engineering and variation control, we look for avoidable expenditure without compromising essential quality or structural safety.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">03</span>
            <h4 class="eg-name">Project-Specific Costing, Not Generic Estimates</h4>
            <div class="eg-body">
              <p class="eg-tag">Your project deserves numbers that reflect its reality.</p>
              <p>We assess your actual design, specifications, location, site conditions and intended use rather than relying on generic templates. Our aim is to establish a realistic cost basis that reflects what you intend to build and the conditions under which it will be delivered.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">04</span>
            <h4 class="eg-name">Current-Market Cost Scrutiny</h4>
            <div class="eg-body">
              <p class="eg-tag">Question the numbers before they become expensive mistakes.</p>
              <p>We scrutinise rates, compare quotations and challenge pricing that lacks reasonable justification. By checking assumptions and identifying gaps before commitments are made, we help you avoid budgeting against outdated rates or accepting a low quotation that later grows through omissions and variations.</p>
            </div>
          </li>
      </ol>
      <!-- rows 05-10: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="eg-more">
      <ol class="eg-list" start="5">
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">05</span>
            <h4 class="eg-name">Every Shilling Accounted For</h4>
            <div class="eg-body">
              <p class="eg-tag">Know where the money goes and why.</p>
              <p>We review quantities, payment claims, variations and expenditure against the agreed cost plan and contractual requirements. You gain a clearer record of financial decisions, changes and commitments, making it easier to question unjustified charges and understand how your budget is changing.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">06</span>
            <h4 class="eg-name">Cost Control Connected to Construction Reality</h4>
            <div class="eg-body">
              <p class="eg-tag">Better financial decisions, informed by what happens on site.</p>
              <p>Cost, programme, procurement and site coordination affect one another. By connecting quantity surveying with project management and practical construction experience, we help identify issues early, assess their financial implications and coordinate decisions before avoidable problems grow.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">07</span>
            <h4 class="eg-name">Savings Without Compromising What Matters</h4>
            <div class="eg-body">
              <p class="eg-tag">Lower unnecessary costs, not essential standards.</p>
              <p>We look for value through better pricing, accurate quantities, competitive procurement and appropriate alternatives. We do not treat the cheapest option as automatically the best. Required quality, functionality, structural safety and responsible construction remain central to our approach.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">08</span>
            <h4 class="eg-name">Technology-Driven, Grounded in Professional Principles</h4>
            <div class="eg-body">
              <p class="eg-tag">Greater efficiency without losing accuracy or judgement.</p>
              <p>We embrace technology and AI to improve how information is analysed, costs are assessed and decisions are supported. We remain grounded in the measurement principles, professional judgement and verification that quantity surveying demands, so efficiency does not come at the expense of reliability.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">09</span>
            <h4 class="eg-name">Experience Across Projects Worth Over KES 10.34 Billion</h4>
            <div class="eg-body">
              <p class="eg-tag">A broader view of the decisions that shape project outcomes.</p>
              <p>Our collective experience spans industrial,  commercial, residential, government, private and other specialised projects. That breadth helps us recognise how cost, procurement, coordination and delivery challenges can intersect, and why the details behind the numbers matter.</p>
            </div>
          </li>
          <li class="eg-row">
            <span class="eg-num" aria-hidden="true">10</span>
            <h4 class="eg-name">Clear Advice, Early Warnings and Accountable Decisions</h4>
            <div class="eg-body">
              <p class="eg-tag">Understand the risk before you commit more money.</p>
              <p>We aim to identify concerns early, explain their financial implications and give you practical options to consider. Rather than simply reporting figures, we help you understand what they mean, which decisions require attention and where further scrutiny may protect your investment.</p>
            </div>
          </li>
      </ol>
      </div>
      <button class="wh-toggle eg-toggle" type="button" aria-expanded="false" aria-controls="eg-more" data-more="Show More" data-less="Show less" hidden><span class="eg-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- ==================================================================
       HOW THE PROCESS WORKS
       On White: the title ("Process Works" in Teal Dark), then the nine steps read down a Teal line, each with its number in a Deep
       circle, its name, its short line in Teal Dark and its paragraphs; steps 4-9 folded away until the Lime "Show More" button opens
       them (script.js, the numbered rows' button); without script.js every step shows.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="fq-process" aria-labelledby="fq-process-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="fq-process-title">How the <span>Process Works</span></h2>
      </div>
      <ol class="pw-steps">
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">1</span>
          <div class="pw-copy">
            <h3 class="pw-name">Book Your Free, <span class="fq-nb">No-Obligation</span> Project Feasibility Review</h3>
            <p class="pw-tag">Start with clarity, not a commitment.</p>
            <div class="pw-body">
              <p>We set aside approximately 1.5–2 hours to understand what you intend to build, where the project is located, how it will be funded, its purpose, your intended users or customers, and your preferred approach to appointing a contractor.</p>
              <p>You can bring drawings, an initial budget or a contractor’s quotation, but you don’t need to have everything figured out. We use the conversation to understand your priorities, discuss the likely cost and delivery considerations, and identify the professional support your project may need.</p>
              <p>The consultation is free for projects in Nairobi and carries no obligation to appoint us. Our aim is to give you useful clarity upfront so you can decide your next step with better information.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">2</span>
          <div class="pw-copy">
            <h3 class="pw-name">Establish Feasibility and Define the Project</h3>
            <p class="pw-tag">Know what you’re committing to before the major spending begins.</p>
            <div class="pw-body">
              <p>We examine your objectives, budget, site context, funding arrangements and intended outcome to help establish whether the project makes financial sense. We identify key assumptions and risks that need attention before you commit further capital.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">3</span>
          <div class="pw-copy">
            <h3 class="pw-name">Assemble the Right Professional Team</h3>
            <p class="pw-tag">Bring the right expertise at the right time.</p>
            <div class="pw-body">
              <p>We help you understand the roles your project may require, including architects, engineers, quantity surveyors, project managers and specialist consultants. We consider when each professional should be involved and how their responsibilities need to connect to avoid gaps, conflicting decisions and unnecessary costs.</p>
            </div>
          </div>
        </li>
      </ol>
      <!-- steps 4-9: folded away until the "Show More" button opens them (script.js); without script.js they simply show -->
      <div class="wh-more" id="fq-more">
      <ol class="pw-steps" start="4">
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">4</span>
          <div class="pw-copy">
            <h3 class="pw-name">Develop the Design and Test the Costs</h3>
            <p class="pw-tag">Make the design work with your budget.</p>
            <div class="pw-body">
              <p>As the design develops, we assess its cost implications and compare the emerging requirements against your financial limits. Where necessary, we explore alternative specifications, materials or methods that may offer better value without undermining the intended function, appearance or safety.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">5</span>
          <div class="pw-copy">
            <h3 class="pw-name">Prepare the Detailed Cost Plan and Bill of Quantities</h3>
            <p class="pw-tag">Turn the design into a cost that can be examined.</p>
            <div class="pw-body">
              <p>We measure and quantify the specified work, develop the relevant cost documentation and identify important assumptions, exclusions and areas that need clarification. This creates a clearer basis for pricing, procurement and subsequent cost control.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">6</span>
          <div class="pw-copy">
            <h3 class="pw-name">Tender, Compare Offers and Appoint the Contractor</h3>
            <p class="pw-tag">Choose on a sound commercial basis, not price alone.</p>
            <div class="pw-body">
              <p>Where competitive tendering is appropriate, we help obtain and evaluate contractor quotations, compare their scope and rates, identify omissions and query unusual pricing. We support a more informed appointment process and help clarify the commercial terms before the work begins.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">7</span>
          <div class="pw-copy">
            <h3 class="pw-name">Prepare for Construction</h3>
            <p class="pw-tag">Agree on how the project will be controlled before work starts.</p>
            <div class="pw-body">
              <p>The team establishes the programme, responsibilities, reporting arrangements, procurement priorities and procedures for approving changes. We help establish the cost baseline and clarify how progress, payments, risks and variations will be monitored throughout delivery.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">8</span>
          <div class="pw-copy">
            <h3 class="pw-name">Manage Construction, Progress and Costs</h3>
            <p class="pw-tag">Keep the budget connected to what is happening on site.</p>
            <div class="pw-body">
              <p>During construction, we help coordinate the project team, monitor progress against the programme, review expenditure and assess payment claims and proposed variations. We maintain records of changes and their financial implications so you can understand how the expected final cost is evolving.</p>
              <p>We also support appropriate quality checks, inspections and change control with the relevant project professionals, helping ensure that cost-saving decisions do not bypass approved design requirements.</p>
            </div>
          </div>
        </li>
        <li class="pw-step">
          <span class="pw-num" aria-hidden="true">9</span>
          <div class="pw-copy">
            <h3 class="pw-name">Complete the Project and Reconcile the Final Account</h3>
            <p class="pw-tag">Finish with a clear record of what was delivered and what it cost.</p>
            <div class="pw-body">
              <p>As the work approaches completion, the team addresses outstanding items, coordinates the required handover documentation and follows up on remaining contractual obligations. We then support the reconciliation of measured work, payments, approved variations and other relevant claims to establish the final account.</p>
              <p>The aim is to close the project with a clearer record of expenditure, outstanding matters and how the final cost compares with the original budget.</p>
            </div>
          </div>
        </li>
      </ol>
      </div>
      <button class="wh-toggle fq-toggle" type="button" aria-expanded="false" aria-controls="fq-more" data-more="Show More" data-less="Show less" hidden><span class="fq-toggle__label">Show More</span><i aria-hidden="true"></i></button>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card, after "How the Process Works", before
       "Partnerships...". -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       PARTNERSHIPS, RECOGNITIONS & COLLABORATIONS: the company logos, the key figures and the accreditations, as on the home page
       (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), under this page's own title
       and its paragraph (with links to About Us and Case Studies). On Paper: the call to action card above it is followed by Paper,
       which runs on under the card to the measuring rule along its top.
       ================================================================== -->
  <section id="crest-proof" aria-labelledby="crest-proof-title">
    <!-- the measuring-rule strip along its top -->
    <div class="pf-rule" aria-hidden="true"></div>

    <div class="pf-wrap">
      <h2 class="pf-title" id="crest-proof-title">Partnerships, Recognitions <span>&amp; Collaborations</span></h2>
      <p class="pf-sub">At <a href="https://crestcostconsultants.com/about-us/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we help clients across Kenya regain control of construction costs by scrutinising quantities, contractor rates, payment claims and variations to identify avoidable expenditure and practical savings. Through our Cost Certainty Guarantee, we target 7–10% savings when engaged from the start and agreed conditions are met, drawing on practical construction experience, work associated with reputable organisations in Kenya and <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">experience spanning projects worth over KES 10.34 billion</a>. By combining quantity surveying, cost control and project management, we help you protect your investment and get better value from every shilling.</p>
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
       WHAT OUR CLIENTS SAY
       The same design as the client quotes on the home, Diaspora and Developers pages (it shares their styles and slider, #crest-say):
       the title, then one quote at a time on a Deep panel (who said it under the second). Under the panel, the note on case studies;
       then the closing line centred, the company figures (#fq-figures: the Deep panel of four, as on the Areas We Serve page) and the two
       buttons (the first opens the booking pop-up).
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
      <div class="pf-strip" id="fq-figures">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="mailto:info@crestcostconsultants.com">Hire Us</a>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Construction Phase Control, then the call to action card, after "What Our Clients Say", before "Start with a
       Free...". -->
  <?php crest_results( 3, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       START WITH A FREE, NO-OBLIGATION PROJECT FEASIBILITY CONSULTATION
       On Paper: the title on two lines (the second in Teal Dark), the paragraph in a readable column, then the Our Story page's Deep
       panel with the Lime button (it opens the booking pop-up). The paragraph links to Sectors.
       ================================================================== -->
  <section class="os-sec os-sec--paper" id="os-consult" aria-labelledby="os-consult-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="os-consult-title">Start with a Free, No-Obligation <span>Project Feasibility Consultation</span></h2>
      </div>
      <div class="os-copy">
        <p>You’ve already taken an important first step by seeking clarity about your construction project. We’re here to understand your plans, answer your questions and help you see the financial way forward, without pressure or obligation. Drawing on experience spanning <a href="https://crestcostconsultants.com/sectors/" style="color:#000 !important;text-decoration:underline !important;">sectors and projects</a> worth over KES 10.34 billion, we’ll help you understand what your project could cost, where you may save and how to protect your investment. Let’s turn uncertainty into a clearer plan for your project.</p>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book a Project Feasibility Consultation</a>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's resource cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), under this page's title and its line, without the FAQs card (this is the FAQs page). On White, the cards on Paper.
       ================================================================== -->
  <section id="crest-resources" aria-labelledby="crest-resources-title">
    <div class="rs-wrap">
      <div class="rs-head">
        <h2 class="rs-title" id="crest-resources-title">Resources</h2>
        <p class="rs-sub">Explore our latest construction insights, practical guides and expert analysis to help you understand project costs, manage risks and make confident, informed decisions at every stage of your construction journey.</p>
      </div>
      <!-- A THUMBNAIL SNIPPET comes here, after the line, once it is ready (9 December 2026). For later. -->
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
