<?php
/**
 * Construction Index page (/kenya-construction-cost-index/): the Kenya Construction Cost Index.
 * Used automatically for the page whose URL slug is "kenya-construction-cost-index" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead, with the company
 * figures (#ci-head-stats) between its paragraphs and its buttons), then the index's own sections, "About Crest Cost Consultants"
 * (#kb-about, the Knowledge Base page's design), "Planning a Construction Project?" (#ci-plan, the Our Story booking panel, with the
 * company figures (#ci-plan-stats) above it), "Resources" (#crest-resources: the home page's "Blogs & Resources" cards, without the
 * Construction Index one), "Partnerships, Recognitions & Collaborations" (#crest-proof, as on the other pages) and the booking pop-up.
 * Three "Results at a Glance" groups, each followed by the call to action card (crest_results() and crest_cta() in functions.php), sit
 * after "Projects with the greatest...", after "How the index works" and after "Resources", each card followed by a Paper section.
 *
 * THE INDEX'S FIGURES: everything the research fills in is set in $crest_index below. Every section shows now; nothing in square
 * brackets ever shows on the page. Until a value is entered, a tidy stand-in shows in its place: "—" for a figure, a small "Coming soon"
 * label for words, and a "Coming soon" panel where a chart, the leaderboard's entries, the list of projects or the scoreboards will go.
 * A sentence that is made of the research's own details (e.g. "The data points to ... of projects or categories with ...") shows once
 * those details are entered. The index's sections take turns on White and Paper in the order they show; the results groups, the cards,
 * "Resources" and "Partnerships..." (on Paper) have their own colours.
 *
 * A chart ('chart' in a section) is either a picture uploaded to the Media Library or an interactive chart from a charting service
 * (Datawrapper, Flourish, Google Looker Studio): array( 'image' => 'picture address', 'alt' => 'what it shows', 'caption' => '' ),
 * or array( 'embed' => 'the chart's embed address', 'title' => 'what it shows', 'height' => 520, 'caption' => '' ).
 * A text with several paragraphs: leave a blank line between them.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_index = array(

	// The figures under the page header: label => figure, e.g. 'Projects analysed' => '146'. '' shows "—".
	'figures'  => array(
		'Projects analysed'             => '',
		'Counties or locations covered' => '',
		'Project categories assessed'   => '',
	),
	// The key verified finding beside them: array( '68%', 'the finding in words' ).
	'key'      => array( '', '' ),

	// EXPLORE THE FINDINGS: the line explaining the chart, e.g. 'Every point represents a project. ...', and the chart itself.
	'explore'  => array(
		'intro' => '',
		'chart' => array(),
	),

	// THE FULL LEADERBOARD: "Explore all [all], ranked by [by]." e.g. '47 counties' and 'budget variance'.
	// 'columns' are the table's headings after Rank (the first is County, Project or Category); 'rows' one per entry, in rank order,
	// with the same number of values as 'columns' (the second value is the project type, used by the "Project Type" filter), e.g.
	// array( 'Kiambu', 'Residential', '82', '+4%', 'KES 48,500', 'Completed' ),
	// 'details' completes "Ranking criteria, scoring method and data coverage: ...".
	'board'    => array(
		'all'     => '',
		'by'      => '',
		'columns' => array( 'Project', 'Project Type', 'Overall Score', 'Budget Variance', 'Cost per m²', 'Completion Status' ),
		'rows'    => array(),
		'details' => '',
	),

	// WHAT WE FOUND: each finding array( 'heading', 'statistic or comparison', 'explanation' ). The headings are the five key findings;
	// fill in each one's statistic and explanation.
	'findings' => array(
		array( 'Where cost control is strongest', '', '' ),
		array( 'Where project budgets face the greatest pressure', '', '' ),
		array( 'The cost of late decisions', '', '' ),
		array( 'Where projects are improving', '', '' ),
		array( 'The gap between budgets and actual costs', '', '' ),
	),

	// "[count] projects with the greatest [greatest]" ('cost pressure', 'budget variance' or 'improvement') and
	// "The following [count] projects or categories recorded the most significant results against [indicator]."
	// 'items': array( 'Project, county or category', 'verified statistic and explanation' ).
	'top'      => array(
		'count'     => '',
		'greatest'  => 'cost pressure',
		'indicator' => '',
		'items'     => array(),
		'chart'     => array(),
	),

	// COUNTY AND PROJECT-CATEGORY SCOREBOARDS: array( 'county, region or category', 'score or indicator', 'number of projects', 'key finding' ).
	'scores'   => array(),

	// WHERE THE GREATEST COST-CONTROL OPPORTUNITIES MAY LIE: "The data points to [share] of projects or categories with [issue]."
	// 'text': what the evidence shows, what remains uncertain and where investigation could uncover opportunities.
	'opps'     => array(
		'share' => '',
		'issue' => '',
		'text'  => '',
	),

	// AN ADDITIONAL INSIGHT (procurement, material prices, variations or project delivery): its heading, words and chart.
	'insight'  => array(
		'title' => '',
		'text'  => '',
		'chart' => array(),
	),

	// HOW THE INDEX WORKS: "The [name] draws on [sources] covering [period]. We assessed [count] [what] across [coverage]."
	// 'weights': indicator => array( 'weight in %', 'what it is and how it is measured' ); add a line for any further indicator.
	// 'data': the data sources, one per line, e.g. 'Organisation, dataset or document, reporting period'.
	// 'caveats': "The findings should be interpreted in light of [1], [2], [3] and [4]." 'more': any further limitations.
	// 'credits': completes "Sources: ..." (sources, publication dates, dataset links and licensing details).
	'method'   => array(
		'name'     => 'index',
		'sources'  => '',
		'period'   => '',
		'count'    => '',
		'what'     => '',
		'coverage' => '',
		'weights'  => array(
			'Budget performance'                   => array( '', '' ),
			'Cost estimate reliability'            => array( '', '' ),
			'Procurement and rate competitiveness' => array( '', '' ),
			'Variation and change control'         => array( '', '' ),
			'Project delivery and final cost'      => array( '', '' ),
		),
		'data'     => array(),
		'caveats'  => array( 'data coverage', 'sample size', 'reporting period', 'missing or inconsistent information' ),
		'more'     => '',
		'credits'  => '',
	),
);

/* ---------- helpers for this page ---------- */
$ci_e = function ( $text ) {   // escaped, with each hyphenated word or range (2024-2026, 5%–10%) kept whole at the end of a line
	return preg_replace( '/(?<![\w-])[\p{L}\p{N}.,%]+(?:[-–][\p{L}\p{N}.,%]+)+/u', '<span class="ci-nb">$0</span>', esc_html( (string) $text ) );
};
$ci_paras = function ( $text, $class = '' ) use ( $ci_e ) {
	$out = '';
	foreach ( preg_split( '/\n\s*\n/', trim( (string) $text ) ) as $p ) {
		if ( '' !== trim( $p ) ) {
			$out .= '<p' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . '>' . $ci_e( trim( $p ) ) . '</p>';
		}
	}
	return $out;
};
$ci_chart = function ( $c ) use ( $ci_e ) {
	if ( empty( $c['image'] ) && empty( $c['embed'] ) ) {
		return '';
	}
	$out = '<figure class="ci-chart">';
	if ( ! empty( $c['embed'] ) ) {
		$out .= '<iframe src="' . esc_url( $c['embed'] ) . '" title="' . esc_attr( isset( $c['title'] ) ? $c['title'] : 'Chart' ) . '" height="' . (int) ( ! empty( $c['height'] ) ? $c['height'] : 520 ) . '" loading="lazy" allowfullscreen></iframe>';
	} else {
		$out .= '<img src="' . esc_url( $c['image'] ) . '" alt="' . esc_attr( isset( $c['alt'] ) ? $c['alt'] : '' ) . '" loading="lazy" decoding="async">';
	}
	if ( ! empty( $c['caption'] ) ) {
		$out .= '<figcaption>' . $ci_e( $c['caption'] ) . '</figcaption>';
	}
	return $out . '</figure>';
};
$ci_tbc     = '<span class="ci-tbc">Coming soon</span>';   // the stand-in for words not yet entered
$ci_pending = function ( $label, $icon ) use ( $ci_tbc ) {     // the stand-in panel for a chart, a list or the scoreboards
	$icons = array(
		'chart' => '<path d="M4 20h16"/><path d="M7 16.5v-5M12 16.5V7M17 16.5v-8"/>',
		'list'  => '<path d="M9.5 6.5H20M9.5 12H20M9.5 17.5H20"/><path d="M4.5 6.5h.01M4.5 12h.01M4.5 17.5h.01"/>',
		'board' => '<rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/>',
		'idea'  => '<path d="M9 18h6M10 21h4"/><path d="M12 3a6 6 0 0 0-3.6 10.8c.6.5 1.1 1.3 1.1 2.2h5c0-.9.5-1.7 1.1-2.2A6 6 0 0 0 12 3z"/>',
	);
	return '<div class="ci-pending"><span class="ci-pending__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false">' . $icons[ $icon ] . '</svg></span><p class="ci-pending__name">' . esc_html( $label ) . '</p>' . $ci_tbc . '</div>';
};
$ci_n    = 0;
$ci_tone = function () use ( &$ci_n ) {   // the sections take turns on White and Paper, in the order they show
	$ci_n++;
	return $ci_n % 2 ? 'white' : 'paper';
};

$ci          = $crest_index;
$ci_rows     = $ci['board']['rows'];
$ci_findings = array_filter( $ci['findings'], function ( $f ) { return ! empty( $f[0] ); } );
$ci_weights  = $ci['method']['weights'];
$ci_types    = array();
foreach ( $ci_rows as $ci_row ) {
	if ( isset( $ci_row[1] ) && '' !== $ci_row[1] ) {
		$ci_types[ $ci_row[1] ] = true;
	}
}
$ci_top_chart = $ci_chart( $ci['top']['chart'] );

/* =====================================================================
   SEO: title, meta description, keywords and schema for the Construction Index page (from the meta and schema page supplied on 9 December 2026) (the same way as the home page, front.php).
   Must stay above get_header() so these run before <head> is printed.
   ===================================================================== */
$crest_seo_title = 'Kenya Construction Cost Index | Crest Cost Consultants';
$crest_seo_desc  = "Explore Kenya's construction cost index for insights into building costs, materials, labour and market trends.";
$crest_seo_keys  = 'Construction cost index in Kenya, Kenya construction cost index, Building cost index in Kenya, Construction material prices in Kenya, Construction labour rates in Kenya';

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
      "@type": "CollectionPage",
      "@id": "https://crestcostconsultants.com/kenya-construction-cost-index#webpage",
      "url": "https://crestcostconsultants.com/kenya-construction-cost-index",
      "name": "Kenya Construction Cost Index | Crest Cost Consultants",
      "headline": "Kenya Construction Cost and Project Readiness Index",
      "description": "Explore Kenya's construction cost index for insights into building costs, materials, labour and market trends.",
      "datePublished": "2026-12-01",
      "dateModified": "2026-12-03",
      "inLanguage": "en-KE",
      "isPartOf": {
        "@id": "https://crestcostconsultants.com/#website"
      },
      "publisher": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "breadcrumb": {
        "@id": "https://crestcostconsultants.com/kenya-construction-cost-index#breadcrumb"
      },
      "primaryImageOfPage": {
        "@id": "https://crestcostconsultants.com/kenya-construction-cost-index#primaryimage"
      },
      "about": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "keywords": [
        "Construction cost index in Kenya",
        "Kenya construction cost index",
        "Building cost index in Kenya",
        "Construction material prices in Kenya",
        "Construction labour rates in Kenya"
      ]
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/kenya-construction-cost-index#primaryimage",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png",
      "caption": "A construction project manager and client on a construction site in Kenya"
    },
    {
      "@type": "BreadcrumbList",
      "@id": "https://crestcostconsultants.com/kenya-construction-cost-index#breadcrumb",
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
          "name": "Kenya Construction Cost Index",
          "item": "https://crestcostconsultants.com/kenya-construction-cost-index"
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
      "inLanguage": "en-KE"
    },
    {
      "@type": "Organization",
      "@id": "https://crestcostconsultants.com/#organization",
      "name": "Crest Cost Consultants",
      "url": "https://crestcostconsultants.com/",
      "email": "info@crestcostconsultants.com",
      "telephone": "+254700903141",
      "logo": {
        "@id": "https://crestcostconsultants.com/#logo"
      },
      "location": {
        "@id": "https://crestcostconsultants.com/#place"
      }
    },
    {
      "@type": "LocalBusiness",
      "@id": "https://crestcostconsultants.com/#place",
      "name": "Crest Cost Consultants",
      "url": "https://crestcostconsultants.com/",
      "telephone": "+254700903141",
      "email": "info@crestcostconsultants.com",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "Royal Offices, 4th Floor, Room 49, Mogotio Road",
        "addressLocality": "Nairobi",
        "addressCountry": "KE"
      },
      "parentOrganization": {
        "@id": "https://crestcostconsultants.com/#organization"
      },
      "image": {
        "@id": "https://crestcostconsultants.com/#logo"
      }
    },
    {
      "@type": "ImageObject",
      "@id": "https://crestcostconsultants.com/#logo",
      "url": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "contentUrl": "https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-deep.png",
      "caption": "Crest Cost Consultants logo"
    }
  ]
}
</script>
CREST_SCHEMA;
	echo "\n";
}, 5 );

get_header();
?>
<main id="content" class="crest-page crest-construction-index">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the title large and centred
       ("Index" in Teal Dark), the two opening paragraphs, the company figures (#ci-head-stats: the Deep panel of four, as in
       "Partnerships..."), then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title" id="crest-pagehead-title">Kenya Construction Cost <span>Index</span></h1>
      <div class="ph-text">
        <p>The Kenya Construction Cost Index brings together related indexes tracking construction costs and project performance across Kenya, covering cost movements, budget accuracy, cost escalation, procurement efficiency, variations and project completion.</p>
        <p>These insights provide a <a href="https://crestcostconsultants.com/resources/" style="color:#000 !important;text-decoration:underline !important;">valuable resource</a> for contractors, developers, investors, the media and other interested stakeholders to benchmark costs, understand market trends and make <span class="ci-nb">better-informed</span> decisions.</p>
      </div>
      <div class="pf-strip" id="ci-head-stats">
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

  <!-- ==================================================================
       THE FIGURES: on a Deep panel, each figure large in Lime over its label ("—" until entered); the key verified finding on Lime beside
       them. Four across on desktop, two on tablets and phones.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-figures" aria-label="The index in figures">
    <div class="os-wrap">
      <dl class="ci-figs">
        <?php foreach ( $ci['figures'] as $ci_label => $ci_fig ) : ?>
          <div class="ci-fig"><dd><?php echo '' !== $ci_fig ? $ci_e( $ci_fig ) : '—'; ?></dd><dt><?php echo $ci_e( $ci_label ); ?></dt></div>
        <?php endforeach; ?>
        <div class="ci-fig ci-fig--key"><dd><?php echo '' !== $ci['key'][0] ? $ci_e( $ci['key'][0] ) : '—'; ?></dd><dt><?php echo '' !== $ci['key'][1] ? $ci_e( $ci['key'][1] ) : 'Key finding coming soon'; ?></dt></div>
      </dl>
    </div>
  </section>

  <!-- ==================================================================
       EXPLORE THE FINDINGS: the title, the line explaining the chart, the chart (whole; until it is added, a "Coming soon" panel), then
       the search: it fills in the leaderboard's search below and moves down to it (shown only with script.js, which does the searching).
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-explore" aria-labelledby="ci-explore-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="ci-explore-title">Explore <span>the findings</span></h2>
        <?php if ( '' !== $ci['explore']['intro'] ) : ?><p class="os-sub"><?php echo $ci_e( $ci['explore']['intro'] ); ?></p><?php endif; ?>
      </div>
      <?php echo $ci_chart( $ci['explore']['chart'] ) ?: $ci_pending( 'Interactive chart', 'chart' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <form class="ci-find" role="search" action="#ci-board" hidden>
        <label class="ci-find__line" for="ci-find">Search by location, project type or cost indicator to explore the findings.</label>
        <span class="ci-find__row"><input id="ci-find" type="search" placeholder="Search project, county or category" autocomplete="off"><button type="submit">Search</button></span>
      </form>
    </div>
  </section>

  <!-- ==================================================================
       THE FULL LEADERBOARD: the title and its line; the search and the "Project Type" filter; the table, each heading sorting by its
       column (script.js); then the note on the ranking. Until the entries are added, one row says "Coming soon".
       Tablets and phones: each entry as its own block, the headings beside the values.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-board" aria-labelledby="ci-board-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="ci-board-title">The full <span>leaderboard</span></h2>
        <p class="os-sub"><?php if ( '' !== $ci['board']['all'] && '' !== $ci['board']['by'] ) : ?>Explore all <?php echo $ci_e( $ci['board']['all'] ); ?>, ranked by <?php echo $ci_e( $ci['board']['by'] ); ?>. <?php endif; ?>Sort by individual indicators or filter the results to compare projects with similar characteristics.</p>
      </div>
      <div class="ci-tools" hidden>
        <p class="ci-tool ci-tool--q"><label for="ci-q">Search</label><input id="ci-q" type="search" placeholder="Search project, county or category" autocomplete="off"></p>
        <?php if ( count( $ci_types ) > 1 ) : ?>
          <p class="ci-tool"><label for="ci-type"><?php echo $ci_e( $ci['board']['columns'][1] ); ?></label><select id="ci-type"><option value="">All</option><?php foreach ( array_keys( $ci_types ) as $ci_t ) : ?><option value="<?php echo esc_attr( $ci_t ); ?>"><?php echo esc_html( $ci_t ); ?></option><?php endforeach; ?></select></p>
        <?php endif; ?>
      </div>
      <div class="ci-table">
        <table>
          <thead><tr><th scope="col">Rank</th><?php foreach ( $ci['board']['columns'] as $ci_col ) : ?><th scope="col"><?php echo esc_html( $ci_col ); ?></th><?php endforeach; ?></tr></thead>
          <tbody>
            <?php foreach ( $ci_rows as $ci_i => $ci_row ) : ?>
              <tr data-type="<?php echo esc_attr( isset( $ci_row[1] ) ? $ci_row[1] : '' ); ?>"><td class="ci-rank" data-label="Rank"><?php echo (int) $ci_i + 1; ?></td><?php foreach ( $ci['board']['columns'] as $ci_c => $ci_col ) : ?><<?php echo 0 === $ci_c ? 'th scope="row"' : 'td'; ?> data-label="<?php echo esc_attr( $ci_col ); ?>"><?php echo esc_html( isset( $ci_row[ $ci_c ] ) ? $ci_row[ $ci_c ] : '' ); ?></<?php echo 0 === $ci_c ? 'th' : 'td'; ?>><?php endforeach; ?></tr>
            <?php endforeach; ?>
            <?php if ( ! $ci_rows ) : ?>
              <tr class="ci-pending-row"><td class="ci-pending-cell" colspan="<?php echo count( $ci['board']['columns'] ) + 1; ?>"><?php echo $ci_tbc; // phpcs:ignore WordPress.Security.EscapeOutput ?></td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <p class="ci-empty" hidden>No results match your search.</p>
      <p class="ci-small">Ranking criteria, scoring method and data coverage: <?php echo '' !== $ci['board']['details'] ? $ci_e( $ci['board']['details'] ) : $ci_tbc; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
    </div>
  </section>

  <!-- ==================================================================
       WHAT WE FOUND: each finding as a white card (Paper when the section is White): its number and statistic on the left ("Coming soon"
       until entered), its heading and explanation on the right. One column on phones.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-found" aria-labelledby="ci-found-title">
    <div class="os-wrap">
      <h2 class="os-title" id="ci-found-title">What we <span>found</span></h2>
      <ol class="ci-finds">
        <?php foreach ( array_values( $ci_findings ) as $ci_i => $ci_f ) : ?>
          <li class="ci-find-card">
            <div class="ci-find-card__fig"><span class="ci-find-card__n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $ci_i + 1 ) ); ?></span><?php if ( ! empty( $ci_f[1] ) ) : ?><p class="ci-find-card__stat"><?php echo $ci_e( $ci_f[1] ); ?></p><?php else : ?><p class="ci-find-card__soon"><?php echo $ci_tbc; // phpcs:ignore WordPress.Security.EscapeOutput ?></p><?php endif; ?></div>
            <div class="ci-find-card__body"><h3><?php echo $ci_e( $ci_f[0] ); ?></h3><?php echo $ci_paras( isset( $ci_f[2] ) ? $ci_f[2] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>

  <!-- ==================================================================
       THE PROJECTS WITH THE GREATEST ...: the title and its line, the projects numbered on a card, then the chart (whole). Until they are
       added, a "Coming soon" panel.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-top" aria-labelledby="ci-top-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="ci-top-title"><?php echo '' !== $ci['top']['count'] ? $ci_e( $ci['top']['count'] ) . ' projects' : 'Projects'; ?> with the greatest <span><?php echo $ci_e( $ci['top']['greatest'] ); ?></span></h2>
        <?php if ( '' !== $ci['top']['indicator'] ) : ?><p class="os-sub">The following <?php echo '' !== $ci['top']['count'] ? $ci_e( $ci['top']['count'] ) . ' ' : ''; ?>projects or categories recorded the most significant results against <?php echo $ci_e( $ci['top']['indicator'] ); ?>.</p><?php endif; ?>
      </div>
      <?php if ( $ci['top']['items'] ) : ?>
        <ol class="ci-list">
          <?php foreach ( $ci['top']['items'] as $ci_item ) : ?>
            <li><strong><?php echo $ci_e( $ci_item[0] ); ?>:</strong> <?php echo esc_html( isset( $ci_item[1] ) ? $ci_item[1] : '' ); ?></li>
          <?php endforeach; ?>
        </ol>
      <?php endif; ?>
      <?php echo $ci_top_chart; // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <?php echo ! $ci['top']['items'] && ! $ci_top_chart ? $ci_pending( 'Project results', 'list' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
  </section>

  <!-- Results at a Glance: Cost & Value: Feasibility to Tender, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Projects with the greatest...", before the scoreboards. On Paper, as the section above is on White; the card is followed by Paper. -->
  <?php crest_results( 1, 'paper' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       COUNTY AND PROJECT-CATEGORY SCOREBOARDS: the title and its line, then a card for each: the name small and uppercase, the score
       large in Teal Dark, the number of projects and the key finding. Three to a row (two on tablets, one on phones).
       Until they are added, a "Coming soon" panel.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-scores" aria-labelledby="ci-scores-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="ci-scores-title">County and <span><span class="ci-nb">project-category</span> scoreboards</span></h2>
        <p class="os-sub">Compare performance across locations and project types to understand where results differ and where further investigation may be useful.</p>
      </div>
      <?php if ( $ci['scores'] ) : ?>
        <ul class="ci-scores">
          <?php foreach ( $ci['scores'] as $ci_s ) : ?>
            <li class="ci-score">
              <h3 class="ci-score__name"><?php echo $ci_e( $ci_s[0] ); ?></h3>
              <?php if ( ! empty( $ci_s[1] ) ) : ?><p class="ci-score__fig"><?php echo $ci_e( $ci_s[1] ); ?></p><?php endif; ?>
              <p class="ci-score__meta"><?php echo ! empty( $ci_s[2] ) ? $ci_e( $ci_s[2] ) . ' projects assessed' : ''; ?><?php echo ! empty( $ci_s[2] ) && ! empty( $ci_s[3] ) ? ' · ' : ''; ?><?php echo ! empty( $ci_s[3] ) ? $ci_e( $ci_s[3] ) : ''; ?></p>
            </li>
          <?php endforeach; ?>
        </ul>
      <?php else : ?>
        <?php echo $ci_pending( 'Scoreboards', 'board' ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <?php endif; ?>
    </div>
  </section>

  <!-- ==================================================================
       WHERE THE GREATEST COST-CONTROL OPPORTUNITIES MAY LIE: a Deep band; the paragraphs in a readable column (once their details are
       entered), then "For a client, the practical question..." as the statement under a short Lime bar.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="ci-opps" aria-labelledby="ci-opps-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="ci-opps-title">Where the greatest <span><span class="ci-nb">cost-control</span> opportunities may lie</span></h2>
      <?php if ( ( '' !== $ci['opps']['share'] && '' !== $ci['opps']['issue'] ) || '' !== trim( $ci['opps']['text'] ) ) : ?>
        <div class="os-copy">
          <?php if ( '' !== $ci['opps']['share'] && '' !== $ci['opps']['issue'] ) : ?><p>The data points to <?php echo $ci_e( $ci['opps']['share'] ); ?> of projects or categories with <?php echo $ci_e( $ci['opps']['issue'] ); ?>. Yet the figures alone do not explain every underlying cause.</p><?php endif; ?>
          <?php echo $ci_paras( $ci['opps']['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        </div>
      <?php endif; ?>
      <p class="ci-statement">For a client, the practical question is not simply whether a project appears expensive. It is whether the quantities, specifications, rates, scope, procurement decisions and payment claims can be justified against the project's actual requirements.</p>
    </div>
  </section>

  <!-- ==================================================================
       AN ADDITIONAL INSIGHT: its own title ("Additional insight" until one is entered), the words in a readable column, then the chart
       (whole). Until they are added, a "Coming soon" panel.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-insight" aria-labelledby="ci-insight-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ci-insight-title"><?php echo '' !== $ci['insight']['title'] ? $ci_e( $ci['insight']['title'] ) : 'Additional <span>insight</span>'; ?></h2>
      <?php if ( '' !== trim( $ci['insight']['text'] ) ) : ?><div class="os-copy"><?php echo $ci_paras( $ci['insight']['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div><?php endif; ?>
      <?php echo $ci_chart( $ci['insight']['chart'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <?php echo '' === trim( $ci['insight']['text'] ) && ! $ci_chart( $ci['insight']['chart'] ) ? $ci_pending( 'Insight and supporting chart', 'idea' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
  </section>

  <!-- ==================================================================
       WHAT THIS MEANS FOR CONSTRUCTION CLIENTS: the title, the paragraph and the lead-in; the four stages as cards with a line icon in a
       Deep square, four to a row (two on tablets, one on phones); then the closing paragraph centred under a short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-means" aria-labelledby="ci-means-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="ci-means-title">What this means for <span>construction clients</span></h2>
        <p class="os-sub">These findings offer a starting point for understanding the financial pressures affecting construction projects in Kenya. They can help clients ask more informed questions before committing funds, appointing contractors or approving changes during construction.</p>
      </div>
      <p class="ci-leadin">Depending on the project, the practical implications may include:</p>
      <ul class="ci-stages">
        <li class="ci-stage"><span class="ci-stage__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M4 20h16"/><path d="M6 20V9l6-4 6 4v11"/><path d="M10 20v-5h4v5"/></svg></span><p><strong>Before construction:</strong> Test the project's financial feasibility, develop a realistic cost plan and identify scope gaps before major commitments.</p></li>
        <li class="ci-stage"><span class="ci-stage__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M7 3h7l4 4v14H7z"/><path d="M14 3v4h4"/><path d="M10 12h5M10 15.5h5M10 19h3"/></svg></span><p><strong>During procurement:</strong> Compare contractor quotations on a <span class="ci-nb">like-for-like</span> basis and scrutinise quantities, rates, specifications and exclusions.</p></li>
        <li class="ci-stage"><span class="ci-stage__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><path d="M3 20h18"/><path d="M5 16l4-5 4 3 6-8"/><path d="M15 6h4v4"/></svg></span><p><strong>During construction:</strong> Track expenditure, assess payment claims and variations, and identify emerging budget pressures early.</p></li>
        <li class="ci-stage"><span class="ci-stage__ico" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><circle cx="12" cy="12" r="8.5"/><path d="M8 12.5l2.6 2.6L16 9.6"/></svg></span><p><strong>At completion:</strong> Reconcile the original budget, approved changes, payments and final account to understand the project's financial outcome.</p></li>
      </ul>
      <p class="ci-close">The right response depends on the project. An <span class="ci-nb">industry-level</span> benchmark is useful for context, but it cannot replace a <span class="ci-nb">project-specific</span> assessment of design, location, specifications, quantities and current market conditions.</p>
    </div>
  </section>

  <!-- ==================================================================
       HOW THE INDEX WORKS: the opening paragraph (once its details are entered); the weighted indicators as rows, each weight large in
       Teal Dark ("—" until entered) beside its name and definition; the data sources; "Limitations and important caveats" under its own
       heading; then the sources and credit in small print.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-method" aria-labelledby="ci-method-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ci-method-title">How the <span>index works</span></h2>
      <div class="os-copy">
        <?php if ( '' !== $ci['method']['sources'] ) : ?><p>The <?php echo $ci_e( $ci['method']['name'] ); ?> draws on <?php echo $ci_e( $ci['method']['sources'] ); ?> covering <?php echo $ci_e( $ci['method']['period'] ); ?>. We assessed <?php echo $ci_e( $ci['method']['count'] ); ?> <?php echo $ci_e( $ci['method']['what'] ); ?> across <?php echo $ci_e( $ci['method']['coverage'] ); ?>.</p><?php endif; ?>
        <p>Each project or category was assessed against <?php echo count( $ci_weights ); ?> indicators, weighted as follows:</p>
      </div>
      <ul class="ci-weights">
        <?php foreach ( $ci_weights as $ci_name => $ci_w ) : ?>
          <?php $ci_pct = '' !== $ci_w[0] ? rtrim( $ci_w[0], '%' ) . '%' : ''; ?>
          <li><p class="ci-weights__fig<?php echo '' === $ci_pct ? ' ci-weights__fig--soon' : ''; ?>"><?php echo '' !== $ci_pct ? esc_html( $ci_pct ) : '—'; ?></p><div><h3><?php if ( '' !== $ci_pct ) : ?><span class="ci-sr"><?php echo esc_html( $ci_pct ); ?> — </span><?php endif; ?><?php echo $ci_e( $ci_name ); ?></h3><?php echo $ci_paras( $ci_w[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></li>
        <?php endforeach; ?>
      </ul>
      <h3 class="ci-h">Data sources</h3>
      <?php if ( $ci['method']['data'] ) : ?>
        <ul class="ci-data">
          <?php foreach ( $ci['method']['data'] as $ci_src ) : ?><li><?php echo $ci_e( $ci_src ); ?></li><?php endforeach; ?>
        </ul>
      <?php else : ?>
        <p class="ci-data-soon"><?php echo $ci_tbc; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
      <?php endif; ?>
      <h3 class="ci-h">Limitations and important caveats</h3>
      <div class="os-copy">
        <?php if ( '' !== $ci['method']['caveats'][0] ) : ?><p>The findings should be interpreted in light of <?php echo $ci_e( $ci['method']['caveats'][0] ); ?>, <?php echo $ci_e( $ci['method']['caveats'][1] ); ?>, <?php echo $ci_e( $ci['method']['caveats'][2] ); ?> and <?php echo $ci_e( $ci['method']['caveats'][3] ); ?>.</p><?php endif; ?>
        <p>Construction costs vary with project location, design, specifications, site conditions, procurement arrangements, contract terms and the date at which prices are assessed. <span class="ci-nb">Cost-per-square-metre</span> comparisons may therefore be misleading when projects differ materially in scope or quality.</p>
        <?php echo $ci_paras( $ci['method']['more'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <p>Where the data does not support a firm conclusion, we identify that limitation rather than treating an estimate or assumption as an established fact.</p>
      </div>
      <div class="ci-credits">
        <p>Sources: <?php echo '' !== $ci['method']['credits'] ? $ci_e( $ci['method']['credits'] ) : $ci_tbc; // phpcs:ignore WordPress.Security.EscapeOutput ?></p>
        <p>Analysis: Crest Cost Consultants.</p>
      </div>
    </div>
  </section>

  <!-- Results at a Glance: Procurement & Contractor Selection, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "How the index works", before "About Crest Cost Consultants". On Deep, as the section above is on White; the card is followed by Paper. -->
  <?php crest_results( 2, 'deep' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS: the Knowledge Base page's design (#kb-about): the title, three paragraphs in a readable column (with
       links to the home page, Sectors, Services and Case Studies), then "We believe construction decisions..." as the closing line under a
       short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
      </div>
      <div class="os-copy kb-copy">
        <p>At <a href="https://crestcostconsultants.com/" style="color:#000 !important;text-decoration:underline !important;">Crest Cost Consultants</a>, we help clients understand what their <a href="https://crestcostconsultants.com/sectors" style="color:#000 !important;text-decoration:underline !important;">construction sectors and projects</a> should cost, scrutinise what they are being charged and account for expenditure from early planning to final account.</p>
        <p>Our <a href="https://crestcostconsultants.com/services" style="color:#000 !important;text-decoration:underline !important;">quantity surveying and project management services</a> and approach connects cost planning with the realities of procurement and construction. We assess quantities, review rates and quotations, monitor variations, evaluate payment claims and help clients understand the financial implications of project decisions.</p>
        <p>Our team's <a href="https://crestcostconsultants.com/case-studies/" style="color:#000 !important;text-decoration:underline !important;">experience spans projects valued at more than KES 10.34 billion</a>, across residential, commercial, government projects, data centers, office fitouts, among others.</p>
      </div>
      <p class="oc-close">We believe construction decisions should be based on clear numbers, <span class="ci-nb">project-specific</span> evidence and professional judgement—not generic estimates or unexplained charges.</p>
    </div>
  </section>

  <!-- ==================================================================
       PLANNING A CONSTRUCTION PROJECT?: the title, "Before committing your money..." as a bold line under it, the paragraph, the company
       figures (#ci-plan-stats: the Deep panel of four, as in "Partnerships..."), then the Our Story page's Deep panel: the Lime button (it
       opens the booking pop-up), the phone number and email address, and the line on the review in small print.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-plan" aria-labelledby="ci-plan-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="ci-plan-title">Planning a Construction <span>Project?</span></h2>
        <p class="oc-lead">Before committing your money, understand the financial realities of what you intend to build.</p>
      </div>
      <div class="os-copy">
        <p>Our Project Feasibility Review helps you examine your proposed project, budget, funding, objectives, likely construction costs and potential risks before major commitments are made.</p>
      </div>
      <div class="pf-strip" id="ci-plan-stats">
        <dl class="pf-stats">
          <?php foreach ( crest_proof_stats() as $label => $figure ) : ?>
            <div class="pf-stat"><dd><?php echo esc_html( $figure ); ?></dd><dt><?php echo esc_html( $label ); ?></dt></div>
          <?php endforeach; ?>
        </dl>
      </div>
      <div class="oc-book">
        <a class="oc-btn" href="#crest-form">Book Your Free Project Feasibility Review</a>
        <p class="ci-contact">
          <?php if ( CREST_PHONE ) : ?><a href="tel:<?php echo esc_attr( preg_replace( '/[^0-9+]/', '', CREST_PHONE ) ); ?>"><?php echo crest_icon( 'phone', 'ci-contact__ico' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( CREST_PHONE ); ?></span></a><?php endif; ?>
          <?php if ( CREST_EMAIL ) : ?><a href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><?php echo crest_icon( 'mail', 'ci-contact__ico' ); // phpcs:ignore WordPress.Security.EscapeOutput ?><span><?php echo esc_html( antispambot( CREST_EMAIL ) ); ?></span></a><?php endif; ?>
        </p>
        <p class="ci-plan__note">The review is free for projects in Nairobi, carries no obligation to engage our services and typically takes <span class="ci-nb">1.5–2</span> hours. Projects outside Nairobi can be discussed by arrangement.</p>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       RESOURCES: the home page's "Blogs & Resources" cards (they share its styles and its "Explore" links, crest_resource_links() in
       functions.php), after "Planning a Construction Project?", without the Construction Index card (this is the index's page). On Paper
       here (its own look), the cards on White, as the section above is on White.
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

  <!-- Results at a Glance: Construction Phase Control, then the call to action card (crest_results() and crest_cta() in functions.php),
       after "Resources", before "Partnerships, Recognitions & Collaborations". On White, as "Resources" is on Paper. -->
  <?php crest_results( 3, 'white' ); ?>
  <?php crest_cta( 'card' ); ?>

  <!-- ==================================================================
       PARTNERSHIPS, RECOGNITIONS & COLLABORATIONS: the company logos, the key figures and the accreditations, as on the home page
       (lists in functions.php: crest_reviewed_companies(), crest_proof_stats(), crest_accreditation_logos()), under this page's own title.
       On Paper: the call to action card above it is followed by Paper, which runs on under the card to the measuring rule along its top.
       ================================================================== -->
  <section id="crest-proof" class="ci-proof--paper" aria-labelledby="crest-proof-title">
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
