<?php
/**
 * Construction Index page (/kenya-construction-cost-index/): the Kenya Construction Cost & Project Readiness Index.
 * Used automatically for the page whose URL slug is "kenya-construction-cost-index" (see crest_child_page_files() in functions.php).
 *
 * The same template as the Our Story page: the page header in the style of WS Law's inner pages (#crest-pagehead), then the index's own
 * sections, "About Crest Cost Consultants" (#kb-about, the Knowledge Base page's design), "Planning a Construction Project?" (#ci-plan,
 * the Our Story booking panel) and the booking pop-up.
 *
 * THE INDEX'S FIGURES: everything the research fills in is set in $crest_index below. Nothing in square brackets ever shows on the page:
 * each section appears only once its own figures are entered, so the page can be filled in one part at a time.
 * Until the opening lines ('analysed' and 'across') are entered, the page header says the index will be published soon, and the page
 * shows only "What this means for construction clients", "About Crest Cost Consultants" and "Planning a Construction Project?".
 * The sections take turns on White and Paper in the order they show, so they always alternate, whichever are filled in.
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

	// The year after the title, e.g. '2026'.
	'year'     => '',

	// "We analysed [analysed] across [across] to assess how construction projects...", e.g. '146 bills of quantities' and '12 counties'.
	'analysed' => '',
	'across'   => '',

	// The figures under the page header: label => figure, e.g. 'Projects analysed' => '146'.
	'figures'  => array(
		'Projects analysed'             => '',
		'Counties or locations covered' => '',
		'Project categories assessed'   => '',
	),
	// The key verified finding beside them: array( '68%', 'the finding in words' ).
	'key'      => array( '', '' ),

	// EXPLORE THE FINDINGS: the line explaining the chart ("Every point represents a project...") and the chart itself.
	'explore'  => array(
		'intro' => '',
		'chart' => array(),
	),

	// THE FULL LEADERBOARD: "Explore all [all], ranked by [by]." e.g. '47 counties' and 'budget variance'.
	// 'columns' are the table's headings after Rank; 'rows' one per entry, in rank order, with the same number of values as 'columns'
	// (the second value is the project type, used by the "Project type" filter), e.g.
	// array( 'Kiambu', 'Residential', '82', '+4%', 'KES 48,500', 'Completed' ),
	// 'details' completes "Ranking criteria, scoring method and data coverage: ...".
	'board'    => array(
		'all'     => '',
		'by'      => '',
		'columns' => array( 'Project', 'Project Type', 'Overall Score', 'Budget Variance', 'Cost per m²', 'Completion Status' ),
		'rows'    => array(),
		'details' => '',
	),

	// WHAT WE FOUND: up to five findings, each array( 'heading', 'statistic or comparison', 'explanation' ), e.g. the five suggested:
	// where cost control is strongest; where project budgets face the greatest pressure; the cost of late decisions;
	// where projects are improving; the gap between budgets and actual costs.
	'findings' => array(),

	// "[count] projects with the greatest [greatest]" and "...the most significant results against [indicator]."
	// 'items': array( 'Project, county or category', 'verified statistic and explanation' ).
	'top'      => array(
		'count'     => '',
		'greatest'  => '',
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
	// 'caveats': "The findings should be interpreted in light of [1], [2], [3] and [4]." (data coverage, sample size, reporting period,
	// missing or inconsistent information). 'more': any further limitations. 'credits': completes "Sources: ...".
	'method'   => array(
		'name'     => 'index',
		'sources'  => '',
		'period'   => '',
		'count'    => '',
		'what'     => '',
		'coverage' => '',
		'weights'  => array(
			'Budget performance'                    => array( '', '' ),
			'Cost estimate reliability'             => array( '', '' ),
			'Procurement and rate competitiveness'  => array( '', '' ),
			'Variation and change control'          => array( '', '' ),
			'Project delivery and final cost'       => array( '', '' ),
		),
		'data'     => array(),
		'caveats'  => array( '', '', '', '' ),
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
$ci_n    = 0;
$ci_tone = function () use ( &$ci_n ) {   // the sections take turns on White and Paper, in the order they show
	$ci_n++;
	return $ci_n % 2 ? 'white' : 'paper';
};

$ci           = $crest_index;
$ci_live      = '' !== $ci['analysed'] && '' !== $ci['across'];
$ci_figures   = array_filter( $ci['figures'], 'strlen' );
$ci_rows      = $ci['board']['rows'];
$ci_findings  = array_filter( $ci['findings'], function ( $f ) { return ! empty( $f[0] ); } );
$ci_weights   = array_filter( $ci['method']['weights'], function ( $w ) { return '' !== $w[0]; } );
$ci_types     = array();
foreach ( $ci_rows as $ci_row ) {
	if ( isset( $ci_row[1] ) && '' !== $ci_row[1] ) {
		$ci_types[ $ci_row[1] ] = true;
	}
}

get_header();
?>
<main id="content" class="crest-page crest-construction-index">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page and WS Law's inner pages: on soft Paper with a faint Teal glow, the long title large and
       centred ("Readiness Index" and the year in Teal Dark), the two opening paragraphs (until they are filled in, a line saying the
       index will be published soon), then the two buttons (the first opens the booking pop-up).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <h1 class="ph-title ph-title--long" id="crest-pagehead-title">Kenya Construction Cost &amp; Project <span>Readiness Index<?php echo '' !== $ci['year'] ? ' ' . $ci_e( $ci['year'] ) : ''; ?></span></h1>
      <div class="ph-text">
        <?php if ( $ci_live ) : ?>
          <p>We analysed <?php echo $ci_e( $ci['analysed'] ); ?> across <?php echo $ci_e( $ci['across'] ); ?> to assess how construction projects in Kenya are performing against key cost and delivery indicators: budget accuracy, cost escalation, procurement efficiency, variation management and project completion.</p>
          <p>The findings reveal where construction costs are under control, where project budgets face the greatest pressure, and where early quantity surveying and project cost management could help clients make <span class="ci-nb">better-informed</span> decisions.</p>
        <?php else : ?>
          <p class="ci-soon">The first edition of the index will be published here soon.</p>
        <?php endif; ?>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="#crest-form">Book Free Project Cost Review</a>
        <a class="ph-btn ph-btn--line" href="#consultation">Hire Us</a>
      </div>
    </div>
  </section>

  <?php if ( $ci_live && ( $ci_figures || '' !== $ci['key'][0] ) ) : ?>
  <!-- ==================================================================
       THE FIGURES: on a Deep panel, each figure large in Lime over its label; the key verified finding on Lime beside them.
       Four across on desktop, two on tablets and phones.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-figures" aria-label="The index in figures">
    <div class="os-wrap">
      <dl class="ci-figs">
        <?php foreach ( $ci_figures as $ci_label => $ci_fig ) : ?>
          <div class="ci-fig"><dd><?php echo $ci_e( $ci_fig ); ?></dd><dt><?php echo $ci_e( $ci_label ); ?></dt></div>
        <?php endforeach; ?>
        <?php if ( '' !== $ci['key'][0] ) : ?>
          <div class="ci-fig ci-fig--key"><dd><?php echo $ci_e( $ci['key'][0] ); ?></dd><dt><?php echo $ci_e( $ci['key'][1] ); ?></dt></div>
        <?php endif; ?>
      </dl>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && ( $ci_chart( $ci['explore']['chart'] ) || $ci_rows ) ) : ?>
  <!-- ==================================================================
       EXPLORE THE FINDINGS: the title, the line explaining the chart, the chart (whole), then the search: it filters the leaderboard
       below and moves down to it (shown only with script.js, which does the searching).
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-explore" aria-labelledby="ci-explore-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="ci-explore-title">Explore <span>the findings</span></h2>
        <?php if ( '' !== $ci['explore']['intro'] ) : ?><p class="os-sub"><?php echo $ci_e( $ci['explore']['intro'] ); ?></p><?php endif; ?>
      </div>
      <?php echo $ci_chart( $ci['explore']['chart'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      <?php if ( $ci_rows ) : ?>
        <form class="ci-find" role="search" action="#ci-board" hidden>
          <label class="ci-find__line" for="ci-find">Search by location, project type or cost indicator to explore the findings.</label>
          <span class="ci-find__row"><input id="ci-find" type="search" placeholder="Search project, county or category" autocomplete="off"><button type="submit">Search</button></span>
        </form>
      <?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && $ci_rows ) : ?>
  <!-- ==================================================================
       THE FULL LEADERBOARD: the title and its line; the search and the "Project type" filter; the table, each heading sorting by its
       column (script.js); then the note on the ranking. Tablets and phones: each entry as its own block, the headings beside the values.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-board" aria-labelledby="ci-board-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="ci-board-title">The full <span>leaderboard</span></h2>
        <?php if ( '' !== $ci['board']['all'] && '' !== $ci['board']['by'] ) : ?>
          <p class="os-sub">Explore all <?php echo $ci_e( $ci['board']['all'] ); ?>, ranked by <?php echo $ci_e( $ci['board']['by'] ); ?>. Sort by individual indicators or filter the results to compare projects with similar characteristics.</p>
        <?php endif; ?>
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
          </tbody>
        </table>
      </div>
      <p class="ci-empty" hidden>No results match your search.</p>
      <?php if ( '' !== $ci['board']['details'] ) : ?><p class="ci-small">Ranking criteria, scoring method and data coverage: <?php echo $ci_e( $ci['board']['details'] ); ?></p><?php endif; ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && $ci_findings ) : ?>
  <!-- ==================================================================
       WHAT WE FOUND: each finding as a white card (Paper when the section is White): its number and statistic large on the left, its
       heading and explanation on the right. One column on phones.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-found" aria-labelledby="ci-found-title">
    <div class="os-wrap">
      <h2 class="os-title" id="ci-found-title">What we <span>found</span></h2>
      <ol class="ci-finds">
        <?php foreach ( array_values( $ci_findings ) as $ci_i => $ci_f ) : ?>
          <li class="ci-find-card">
            <div class="ci-find-card__fig"><span class="ci-find-card__n" aria-hidden="true"><?php echo esc_html( sprintf( '%02d', $ci_i + 1 ) ); ?></span><?php if ( ! empty( $ci_f[1] ) ) : ?><p class="ci-find-card__stat"><?php echo $ci_e( $ci_f[1] ); ?></p><?php endif; ?></div>
            <div class="ci-find-card__body"><h3><?php echo $ci_e( $ci_f[0] ); ?></h3><?php echo $ci_paras( isset( $ci_f[2] ) ? $ci_f[2] : '' ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
          </li>
        <?php endforeach; ?>
      </ol>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && $ci['top']['items'] && '' !== $ci['top']['count'] ) : ?>
  <!-- ==================================================================
       THE PROJECTS WITH THE GREATEST ...: the title and its line, the projects numbered on a card, then the chart (whole).
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-top" aria-labelledby="ci-top-title">
    <div class="os-wrap os-wrap--read">
      <div class="os-head">
        <h2 class="os-title" id="ci-top-title"><?php echo $ci_e( $ci['top']['count'] ); ?> projects with the greatest <span><?php echo $ci_e( $ci['top']['greatest'] ); ?></span></h2>
        <?php if ( '' !== $ci['top']['indicator'] ) : ?><p class="os-sub">The following <?php echo $ci_e( $ci['top']['count'] ); ?> projects or categories recorded the most significant results against <?php echo $ci_e( $ci['top']['indicator'] ); ?>.</p><?php endif; ?>
      </div>
      <ol class="ci-list">
        <?php foreach ( $ci['top']['items'] as $ci_item ) : ?>
          <li><strong><?php echo $ci_e( $ci_item[0] ); ?>:</strong> <?php echo esc_html( isset( $ci_item[1] ) ? $ci_item[1] : '' ); ?></li>
        <?php endforeach; ?>
      </ol>
      <?php echo $ci_chart( $ci['top']['chart'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && $ci['scores'] ) : ?>
  <!-- ==================================================================
       COUNTY AND PROJECT-CATEGORY SCOREBOARDS: the title and its line, then a card for each: the name small and uppercase, the score
       large in Teal Dark, the number of projects and the key finding. Three to a row (two on tablets, one on phones).
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-scores" aria-labelledby="ci-scores-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title os-title--two" id="ci-scores-title">County and <span><span class="ci-nb">project-category</span> scoreboards</span></h2>
        <p class="os-sub">Compare performance across locations and project types to understand where results differ and where further investigation may be useful.</p>
      </div>
      <ul class="ci-scores">
        <?php foreach ( $ci['scores'] as $ci_s ) : ?>
          <li class="ci-score">
            <h3 class="ci-score__name"><?php echo $ci_e( $ci_s[0] ); ?></h3>
            <?php if ( ! empty( $ci_s[1] ) ) : ?><p class="ci-score__fig"><?php echo $ci_e( $ci_s[1] ); ?></p><?php endif; ?>
            <p class="ci-score__meta"><?php echo ! empty( $ci_s[2] ) ? $ci_e( $ci_s[2] ) . ' projects assessed' : ''; ?><?php echo ! empty( $ci_s[2] ) && ! empty( $ci_s[3] ) ? ' · ' : ''; ?><?php echo ! empty( $ci_s[3] ) ? $ci_e( $ci_s[3] ) : ''; ?></p>
          </li>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && '' !== $ci['opps']['share'] && '' !== $ci['opps']['issue'] ) : ?>
  <!-- ==================================================================
       WHERE THE GREATEST COST-CONTROL OPPORTUNITIES MAY LIE: a Deep band; the paragraphs in a readable column, then "For a client, the
       practical question..." as the statement under a short Lime bar.
       ================================================================== -->
  <section class="os-sec os-sec--deep" id="ci-opps" aria-labelledby="ci-opps-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title os-title--two" id="ci-opps-title">Where the greatest <span><span class="ci-nb">cost-control</span> opportunities may lie</span></h2>
      <div class="os-copy">
        <p>The data points to <?php echo $ci_e( $ci['opps']['share'] ); ?> of projects or categories with <?php echo $ci_e( $ci['opps']['issue'] ); ?>. Yet the figures alone do not explain every underlying cause.</p>
        <?php echo $ci_paras( $ci['opps']['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
      </div>
      <p class="ci-statement">For a client, the practical question is not simply whether a project appears expensive. It is whether the quantities, specifications, rates, scope, procurement decisions and payment claims can be justified against the project's actual requirements.</p>
    </div>
  </section>
  <?php endif; ?>

  <?php if ( $ci_live && '' !== $ci['insight']['title'] ) : ?>
  <!-- ==================================================================
       AN ADDITIONAL INSIGHT: its own title, the words in a readable column, then the chart (whole).
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-insight" aria-labelledby="ci-insight-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ci-insight-title"><?php echo $ci_e( $ci['insight']['title'] ); ?></h2>
      <div class="os-copy"><?php echo $ci_paras( $ci['insight']['text'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div>
      <?php echo $ci_chart( $ci['insight']['chart'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
    </div>
  </section>
  <?php endif; ?>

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

  <?php if ( $ci_live && '' !== $ci['method']['sources'] ) : ?>
  <!-- ==================================================================
       HOW THE INDEX WORKS: the opening paragraph; the weighted indicators as rows, each weight large in Teal Dark beside its name and
       definition; the data sources; "Limitations and important caveats" under its own heading; then the sources and credit in small print.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="ci-method" aria-labelledby="ci-method-title">
    <div class="os-wrap os-wrap--read">
      <h2 class="os-title" id="ci-method-title">How the <span>index works</span></h2>
      <div class="os-copy">
        <p>The <?php echo $ci_e( $ci['method']['name'] ); ?> draws on <?php echo $ci_e( $ci['method']['sources'] ); ?> covering <?php echo $ci_e( $ci['method']['period'] ); ?>. We assessed <?php echo $ci_e( $ci['method']['count'] ); ?> <?php echo $ci_e( $ci['method']['what'] ); ?> across <?php echo $ci_e( $ci['method']['coverage'] ); ?>.</p>
        <?php if ( $ci_weights ) : ?><p>Each project or category was assessed against <?php echo count( $ci_weights ); ?> indicators, weighted as follows:</p><?php endif; ?>
      </div>
      <?php if ( $ci_weights ) : ?>
        <ul class="ci-weights">
          <?php foreach ( $ci_weights as $ci_name => $ci_w ) : ?>
            <li><p class="ci-weights__fig"><?php echo esc_html( rtrim( $ci_w[0], '%' ) ); ?>%</p><div><h3><span class="ci-sr"><?php echo esc_html( rtrim( $ci_w[0], '%' ) ); ?>% — </span><?php echo $ci_e( $ci_name ); ?></h3><?php echo $ci_paras( $ci_w[1] ); // phpcs:ignore WordPress.Security.EscapeOutput ?></div></li>
          <?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <?php if ( $ci['method']['data'] ) : ?>
        <h3 class="ci-h">Data sources</h3>
        <ul class="ci-data">
          <?php foreach ( $ci['method']['data'] as $ci_src ) : ?><li><?php echo $ci_e( $ci_src ); ?></li><?php endforeach; ?>
        </ul>
      <?php endif; ?>
      <h3 class="ci-h">Limitations and important caveats</h3>
      <div class="os-copy">
        <?php if ( '' !== $ci['method']['caveats'][0] ) : ?><p>The findings should be interpreted in light of <?php echo $ci_e( $ci['method']['caveats'][0] ); ?>, <?php echo $ci_e( $ci['method']['caveats'][1] ); ?>, <?php echo $ci_e( $ci['method']['caveats'][2] ); ?> and <?php echo $ci_e( $ci['method']['caveats'][3] ); ?>.</p><?php endif; ?>
        <p>Construction costs vary with project location, design, specifications, site conditions, procurement arrangements, contract terms and the date at which prices are assessed. <span class="ci-nb">Cost-per-square-metre</span> comparisons may therefore be misleading when projects differ materially in scope or quality.</p>
        <?php echo $ci_paras( $ci['method']['more'] ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
        <p>Where the data does not support a firm conclusion, we identify that limitation rather than treating an estimate or assumption as an established fact.</p>
      </div>
      <div class="ci-credits">
        <?php if ( '' !== $ci['method']['credits'] ) : ?><p>Sources: <?php echo $ci_e( $ci['method']['credits'] ); ?></p><?php endif; ?>
        <p>Analysis: Crest Cost Consultants.</p>
      </div>
    </div>
  </section>
  <?php endif; ?>

  <!-- ==================================================================
       ABOUT CREST COST CONSULTANTS: the Knowledge Base page's design (#kb-about): the title, three paragraphs in a readable column, then
       "We believe construction decisions..." as the closing line under a short Teal bar.
       ================================================================== -->
  <section class="os-sec os-sec--<?php echo $ci_tone(); ?>" id="kb-about" aria-labelledby="kb-about-title">
    <div class="os-wrap">
      <div class="os-head">
        <h2 class="os-title" id="kb-about-title">About <span>Crest Cost Consultants</span></h2>
      </div>
      <div class="os-copy kb-copy">
        <p>At Crest Cost Consultants, we help clients understand what their construction projects should cost, scrutinise what they are being charged and account for expenditure from early planning to final account.</p>
        <p>Our quantity surveying and project management approach connects cost planning with the realities of procurement and construction. We assess quantities, review rates and quotations, monitor variations, evaluate payment claims and help clients understand the financial implications of project decisions.</p>
        <p>Our team's experience spans projects valued at more than KES 10.34 billion, across residential, commercial, government projects, data centers, office fitouts, among others.</p>
      </div>
      <p class="oc-close">We believe construction decisions should be based on clear numbers, <span class="ci-nb">project-specific</span> evidence and professional judgement—not generic estimates or unexplained charges.</p>
    </div>
  </section>

  <!-- ==================================================================
       PLANNING A CONSTRUCTION PROJECT?: the title, "Before committing your money..." as a bold line under it, the paragraph, then the
       Our Story page's Deep panel: the Lime button (it opens the booking pop-up), the phone number and email address, and the line on
       the review in small print.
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
