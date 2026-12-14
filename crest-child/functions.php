<?php
/**
 * Crest Child (child theme of Hello Elementor) - Crest Cost Consultants.
 *
 * style.css       - all site styles
 * script.js       - all site scripts
 * header.php      - site header (logo + menu) on every page
 * footer.php      - site footer (consultation call-to-action, links, contact) on every page
 * front.php       - Home page (used automatically for the front page)
 * diaspora.php    - Diaspora page (/diaspora/): the home page's hero, company logos, key figures and accreditations
 * developers.php  - Developers page (/developers/): the home page's hero, company logos, key figures and accreditations
 * contractors.php - Contractors page (/contractors/): the same template as Developers
 * commercial-buildings.php - Commercial Buildings page (/commercial-buildings/): the same template as Contractors
 * residential.php - Residential page (/residential/): the same template as Contractors
 * industrial.php - Industrial page (/industrial/): the same template as Contractors
 * housing.php - Housing page (/housing/): the same template as Contractors
 * healthcare.php - Healthcare page (/healthcare/): the same template as Contractors
 * hospitality.php - Hospitality page (/hospitality/): the same template as Contractors
 * education.php - Education page (/education/): the same template as Contractors
 * energy.php - Energy page (/energy/): the same template as Contractors
 * infrastructure.php - Infrastructure page (/infrastructure/): the same template as Contractors
 * fit-outs.php - Fit-outs page (/fit-outs/): the same template as Contractors
 * religious-institutions.php - Religious Institutions page (/religious-institutions/): the same template as Contractors
 * ports-maritime.php - Ports & Maritime page (/ports-maritime/): the same template as Contractors
 * our-story.php   - Our Story page (/our-story/): a page header as on WS Law, the story's sections, and the home page's company logos, key figures and accreditations
 * areas-we-serve.php - Areas We Serve page (/areas-we-serve/): the same template as Our Story
 * resources.php   - Resources page (/resources/): the same template as Our Story
 * contact-us.php  - Contact Us page (/contact-us/): the same template as Our Story
 * about-us.php    - About Us page (/about-us/): the same template as Our Story
 * case-studies.php - Case Studies page (/case-studies/): the same template as Our Story
 * faqs.php        - FAQs page (/faqs/): the same template as Our Story
 * careers.php     - Careers page (/careers/): the same template as Our Story
 * project-cost-review.php - Project Cost Review page (/project-cost-review/): the same template as Our Story
 * knowledge-base.php - Knowledge Base page (/knowledge-base/): the same template as Our Story
 * cpd.php         - CPD page (/cpd/, Continuous Professional Development): the same template as Our Story
 * calculators.php - Calculators page (/calculators/): the same template as Our Story
 * guides.php - Guides & Ebooks page (/guides/): the same template as Our Story
 * blog.php  - Blogs & News page (/blog/): the same template as Our Story
 * kenya-construction-cost-index.php - Construction Index page (/kenya-construction-cost-index/): the same template as Our Story; the index's figures are set at the top of the file
 * {slug}.php      - other pages, named after the page's URL slug, for example services.php for /services/
 * crest_menu(), crest_services_menu(), crest_sectors_menu(), crest_about_menu(), crest_resources_menu(), crest_hero_images(), crest_intro_images(), crest_who_images(), crest_how_images(), crest_mechs_video(), crest_service_images() and crest_reviewed_companies() below list the menu, the photos and the logos
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'CREST_CHILD_VERSION', '9.10.81' );

/* White logo shown in the header. */
define( 'CREST_LOGO', 'https://crestcostconsultants.com/wp-content/uploads/2026/10/logo-white.png' );

/* Contact details in the header top bar and footer (leave '' to hide). */
define( 'CREST_PHONE', '+254 700 903141' );
define( 'CREST_EMAIL', 'info@crestcostconsultants.com' );

/* Office address, shown in the header top bar and the footer, linked to the office in Google Maps. */
define( 'CREST_ADDRESS', 'Royal Offices, 4th Floor, Room 49, Mogotio Road Westlands, Nairobi' );
define( 'CREST_MAP_URL', 'https://www.google.com/maps/place/Royal+Offices,+4th+Floor+Mogotio+Rd,+Nairobi/@-1.266532,36.807053,17z/data=!4m6!3m5!1s0x182f173c31ec96e3:0xbdb9e6c674bf39a2!8m2!3d-1.266532!4d36.807053' );

/* The official BORAQS website, linked from the FAQ on the Contact Us page. Check this address and change it here if needed. */
define( 'CREST_BORAQS_URL', 'https://boraqs.or.ke/' );

/* The RICS membership and PMP certification pages, linked from the founder's credentials on the About Us page. Check them and change them here if needed. */
define( 'CREST_RICS_URL', 'https://www.rics.org/join-rics' );
define( 'CREST_PMP_URL', 'https://www.pmi.org/certifications/project-management-pmp' );

/* Office hours, shown under Get in Touch in the footer (leave '' to hide), for example: 'Mon - Fri 08:00 - 17:00, Sat - Sun Closed'. */
define( 'CREST_HOURS', '' );

/**
 * Small inline icons shared by the header and footer.
 *
 * @param string $name  arrow | pin | phone | mail | clock | globe
 * @param string $class CSS class for the <svg>.
 * @return string SVG markup.
 */
function crest_icon( $name, $class ) {
	$icons = array(
		'arrow' => array( '0 0 22 14', '<polygon points="0,5.5 15,5.5 11,1.5 13,0 22,7 13,14 11,12.5 15,8.5 0,8.5"/>' ),
		'pin'   => array( '0 0 16 20', '<path d="M8 0 16 6v7l-8 7-8-7V6zm0 5.5L5 8v3l3 2.5 3-2.5V8z"/>' ),
		'phone' => array( '0 0 16 16', '<path d="M1 1h5l1.5 4L5 7a10 10 0 0 0 4 4l2-2.5 4 1.5v5h-2C6.4 15 1 9.6 1 3z"/>' ),
		'mail'  => array( '0 0 18 14', '<path d="M0 0h18v1.5L9 8 0 1.5zm0 3.5L9 10l9-6.5V14H0z"/>' ),
		'clock' => array( '0 0 16 16', '<path d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm.9 3.5v4.1l3 1.8-.9 1.5-3.9-2.3V3.5z"/>' ),
		'globe' => array( '0 0 16 16', '<path fill-rule="evenodd" d="M8 0a8 8 0 1 0 0 16A8 8 0 0 0 8 0zm5.9 7h-2.4a12 12 0 0 0-1.2-4.7A6 6 0 0 1 13.9 7zM8 2.1c.7.9 1.4 2.6 1.5 4.9h-3C6.6 4.7 7.3 3 8 2.1zM5.7 2.3A12 12 0 0 0 4.5 7H2.1a6 6 0 0 1 3.6-4.7zM2.1 9h2.4a12 12 0 0 0 1.2 4.7A6 6 0 0 1 2.1 9zM8 13.9c-.7-.9-1.4-2.6-1.5-4.9h3c-.1 2.3-.8 4-1.5 4.9zm2.3-.2A12 12 0 0 0 11.5 9h2.4a6 6 0 0 1-3.6 4.7z"/>' ),
	);
	return '<svg class="' . esc_attr( $class ) . '" viewBox="' . $icons[ $name ][0] . '" aria-hidden="true" focusable="false">' . $icons[ $name ][1] . '</svg>';
}

/**
 * The office address as a link to the office in Google Maps (opens in a new tab).
 *
 * @param string $class CSS class for the link.
 * @param string $before Markup before the address inside the link (an icon).
 * @return string Link markup.
 */
function crest_address_link( $class = '', $before = '' ) {
	return '<a' . ( $class ? ' class="' . esc_attr( $class ) . '"' : '' ) . ' href="' . esc_url( CREST_MAP_URL ) . '" target="_blank" rel="noopener" title="Open in Google Maps">' . $before . esc_html( CREST_ADDRESS ) . '</a>';
}

/**
 * The social media pages, in this order: name => array( page address, icon ).
 * Shown as round icon buttons in the footer and in the phone menu. Remove a line to hide that page; leave the address '' to hide it too.
 *
 * @return array[] Name => array( URL, icon ).
 */
function crest_socials() {
	return array(
		'Facebook'  => array( 'https://www.facebook.com/share/18xDeksu2c/?mibextid=wwXIfr', 'facebook' ),
		'Instagram' => array( 'https://www.instagram.com/crestcostconsultants?gwpx=dzQ0YmsxZWdybW45', 'instagram' ),
		'TikTok'    => array( 'https://www.tiktok.com/@crestcostconsultants?_r=1', 'tiktok' ),
		'YouTube'   => array( 'https://www.youtube.com/@crestcostconsultants', 'youtube' ),
		'X'         => array( 'https://x.com/crestcost', 'x' ),
		'LinkedIn'  => array( 'https://www.linkedin.com/company/crest-cost-consultants/about/', 'linkedin' ),
	);
}

/**
 * Prints the social media pages as a row of round icon buttons, each opening in a new tab.
 *
 * @param string $class CSS class for the list (ft-social in the footer, hd-social in the phone menu).
 */
function crest_social_links( $class ) {
	$icons = array(
		'facebook'  => '<path d="M13.5 21v-7.6h2.6l.4-3h-3V8.5c0-.9.3-1.5 1.5-1.5H16.6V4.3c-.3 0-1.2-.1-2.3-.1-2.3 0-3.8 1.4-3.8 3.9v2.3H8v3h2.5V21z"/>',
		'instagram' => '<path fill-rule="evenodd" d="M7.5 2h9A5.5 5.5 0 0 1 22 7.5v9a5.5 5.5 0 0 1-5.5 5.5h-9A5.5 5.5 0 0 1 2 16.5v-9A5.5 5.5 0 0 1 7.5 2zm0 1.8a3.7 3.7 0 0 0-3.7 3.7v9a3.7 3.7 0 0 0 3.7 3.7h9a3.7 3.7 0 0 0 3.7-3.7v-9a3.7 3.7 0 0 0-3.7-3.7zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.8a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4zm5.3-3.2a1.2 1.2 0 1 1 0 2.4 1.2 1.2 0 0 1 0-2.4z"/>',
		'tiktok'    => '<path d="M16.6 2h-3.3v13.2a2.9 2.9 0 1 1-2.9-2.9c.3 0 .6 0 .9.1V9a6.3 6.3 0 1 0 5.3 6.2V8.7a7.6 7.6 0 0 0 4.4 1.4V6.8A4.4 4.4 0 0 1 16.6 2z"/>',
		'youtube'   => '<path fill-rule="evenodd" d="M21.6 7.2a2.5 2.5 0 0 0-1.8-1.8C18.2 5 12 5 12 5s-6.2 0-7.8.4a2.5 2.5 0 0 0-1.8 1.8A26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.8 1.8C5.8 19 12 19 12 19s6.2 0 7.8-.4a2.5 2.5 0 0 0 1.8-1.8A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8zM10 15V9l5.2 3z"/>',
		'x'         => '<path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/>',
		'linkedin'  => '<path d="M6.9 8.8H3.4V21h3.5zM5.2 3a2 2 0 1 0 0 4 2 2 0 0 0 0-4zM21 13.6c0-3.3-1.8-5.1-4.3-5.1a4 4 0 0 0-3.5 1.9V8.8H9.8V21h3.5v-6.4c0-1.7.6-2.9 2.2-2.9 1.5 0 2 1.2 2 2.9V21H21z"/>',
	);
	$items = '';
	foreach ( crest_socials() as $name => $page ) {
		if ( empty( $page[0] ) || empty( $icons[ $page[1] ] ) ) {
			continue;
		}
		$items .= '<li><a href="' . esc_url( $page[0] ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( 'Crest Cost Consultants on ' . $name ) . '" title="' . esc_attr( $name ) . '"><svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $icons[ $page[1] ] . '</svg></a></li>';
	}
	if ( $items ) {
		echo '<ul class="' . esc_attr( $class ) . '">' . $items . '</ul>';
	}
}

/**
 * Languages offered by the switcher in the header: Google Translate code => the language's own name.
 * English is the site's own language. Add or remove lines to change the list.
 *
 * @return string[] Code => name.
 */
function crest_languages() {
	return array(
		'en'    => 'English',
		'sw'    => 'Kiswahili',
		'fr'    => 'Français',
		'de'    => 'Deutsch',
		'es'    => 'Español',
		'it'    => 'Italiano',
		'pt'    => 'Português',
		'nl'    => 'Nederlands',
		'ar'    => 'العربية',
		'zh-CN' => '中文（简体）',
		'hi'    => 'हिन्दी',
		'ru'    => 'Русский',
	);
}

/**
 * Prints the language switcher for header.php: a globe button showing the current language, and the list of languages.
 * Picking a language translates the page with Google Translate (script.js loads it only once a visitor picks a language other than English).
 */
function crest_language_switcher() {
	echo '<div class="hd-lang notranslate" translate="no">';
	echo '<button class="hd-lang__btn" type="button" aria-expanded="false" aria-controls="crest-lang" aria-label="Language: English. Change language" title="Change language">' . crest_icon( 'globe', 'hd-lang__ico' ) . '<span class="hd-lang__code">EN</span><span class="hd-lang__caret" aria-hidden="true"></span></button>';
	echo '<ul class="hd-lang__list" id="crest-lang" hidden>';
	foreach ( crest_languages() as $code => $name ) {
		echo '<li><button type="button" data-lang="' . esc_attr( $code ) . '" lang="' . esc_attr( $code ) . '">' . esc_html( $name ) . '</button></li>';
	}
	echo '</ul></div>';
}

/**
 * A page's address, but only once that page is published: '' until then, so the menus show its name without a link.
 *
 * @param string $slug The page's URL slug.
 * @return string URL, or '' while the page is not live.
 */
function crest_page_url( $slug ) {
	static $urls = array();
	if ( ! isset( $urls[ $slug ] ) ) {
		$page           = get_page_by_path( $slug );
		$urls[ $slug ] = ( $page && 'publish' === $page->post_status ) ? home_url( '/' . $slug . '/' ) : '';
	}
	return $urls[ $slug ];
}

/**
 * One menu link for the header: a link when there is a URL; otherwise the name alone, not clickable (no href).
 *
 * @param string $url   URL, or '' for a page that is not live yet.
 * @param string $label The text.
 * @param string $attrs Extra attributes (already escaped), e.g. ' class="hd-link"'.
 * @return string HTML.
 */
function crest_menu_link( $url, $label, $attrs = '' ) {
	if ( '' === $url ) {
		return '<a' . $attrs . ' aria-disabled="true">' . esc_html( $label ) . '</a>';
	}
	return '<a' . $attrs . ' href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>';
}

/**
 * Header menu, in order: label => page slug ('' = home page).
 * A tab whose page is not published yet (Services, Sectors, Diaspora Hub) shows its name without a link (crest_menu_items()).
 */
function crest_menu() {
	return array(
		'Home'         => '',
		'Services'     => 'services',
		'Sectors'      => 'sectors',
		'Diaspora Hub' => 'diaspora-hub',   // the Diaspora page itself sits under Sectors > Diaspora Builders
		'About Us'     => 'about-us',
		'Resources'    => 'resources',
		'Contact'      => 'contact-us',
	);
}

/**
 * Services mega menu: columns of groups of links. Column => ( group => ( label => URL ) ).
 * Each service links to its own page (https://crestcostconsultants.com/{slug}/) through crest_page_url(): a link once that page is
 * published, its name alone (not clickable) until then.
 *
 * @return array[] Columns.
 */
function crest_services_menu() {
	return array(
		array(
			'Pre-project' => array(
				'Project feasibility study services'         => crest_page_url( 'project-feasibility-study-in-kenya' ),
				'Project scope and requirements planning'    => crest_page_url( 'project-scope-planning-in-kenya' ),
				'Project planning and budgeting services'    => crest_page_url( 'project-planning-and-budgeting-in-kenya' ),
				'Project risk assessment and management'     => crest_page_url( 'project-risk-assessment-in-kenya' ),
				'Contractor selection and tender management' => crest_page_url( 'contractor-selection-and-tender-management-in-kenya' ),
			),
		),
		array(
			'During project' => array(
				'Construction project management'            => crest_page_url( 'construction-project-management-in-kenya' ),
				'Project monitoring and progress reporting'  => crest_page_url( 'project-monitoring-and-progress-reporting-in-kenya' ),
				'Project cost control and budget management' => crest_page_url( 'project-cost-control-in-kenya' ),
				'Project scheduling and resource management' => crest_page_url( 'project-scheduling-and-resource-management-in-kenya' ),
				'Project risk, issue and change management'  => crest_page_url( 'project-risk-and-change-management-in-kenya' ),
				'Stakeholder management and communication'   => crest_page_url( 'project-stakeholder-management-in-kenya' ),
			),
		),
		array(
			'Post-project' => array(
				'Project closeout and handover services'               => crest_page_url( 'project-closeout-and-handover-in-kenya' ),
				'Project completion and contract closure'              => crest_page_url( 'project-completion-and-contract-closure-in-kenya' ),
				'Project financial reconciliation and final reporting' => crest_page_url( 'project-financial-reconciliation-in-kenya' ),
				'Post-project review and lessons learned'              => crest_page_url( 'post-project-review-in-kenya' ),
				'Project documentation and records management'         => crest_page_url( 'project-documentation-and-records-in-kenya' ),
			),
		),
	);
}

/**
 * Where the Sectors links go. There are no sector pages yet, so they lead to the consultation card.
 * Change this one line when a Sectors page exists.
 *
 * @return string URL.
 */
function crest_sector_url() {
	return home_url( '/#consultation' );
}

/**
 * Sectors mega menu: group => { icon, photo, items }. Items are label => URL, or { url, subs } for an item with smaller links under it.
 * The photo shows beside the group's items - replace any file name with a better-matched photo.
 * Items whose page is live link to it through crest_page_url(): Property Developers, Business Premises (and its Fit-Out & Refurbishment),
 * Hospitality, Home Builders, Diaspora Builders, Healthcare, Education, Faith-Based Institutions, the three Industrial items that the Industrial
 * page covers, Infrastructure & Civil works, Energy & Power, Ports & Maritime and Contractors. Every other name shows without a link ('') -
 * put crest_page_url( 'its-slug' ) in place of its $url once its page is live.
 *
 * @return array[] Groups.
 */
function crest_sectors_menu() {
	$url  = '';   // no page yet
	$subs = function ( $labels, $main = '' ) use ( $url ) {
		return array(
			'url'  => $main,
			'subs' => array_fill_keys( $labels, $url ),
		);
	};
	return array(
		'Investors & Businesses'     => array(
			'icon'  => 'building',
			'photo' => 'slide-3.jpg',
			'items' => array(
				'Property Developers'                       => $subs( array( 'Apartments', 'Mixed-Use' ), crest_page_url( 'developers' ) ),
				'Commercial Buildings'                      => array( 'url' => crest_page_url( 'commercial-buildings' ), 'subs' => array( 'Fit-Out & Refurbishment' => crest_page_url( 'fit-outs' ) ) ),
				'Hospitality'                               => $subs( array( 'Hotels', 'Lodges', 'Resorts' ), crest_page_url( 'hospitality' ) ),
				'Banking & Financial Institutions'          => $url,
				'Landmark Buildings & Complex Developments' => $url,
				'Sports Venues'                             => $url,
			),
		),
		'Individuals & Families'     => array(
			'icon'  => 'home',
			'photo' => 'slide-2.jpg',
			'items' => array(
				'Residential Homes' => $subs( array( 'First Home', 'Family Home', 'Rental', 'Renovation' ), crest_page_url( 'residential' ) ),
				'Diaspora Builders' => crest_page_url( 'diaspora' ),
			),
		),
		'Institutions & Community'   => array(
			'icon'  => 'community',
			'photo' => 'slide-2.jpg',
			'items' => array(
				'Healthcare'               => crest_page_url( 'healthcare' ),
				'Education'                => $subs( array( 'Schools', 'Colleges', 'Universities' ), crest_page_url( 'education' ) ),
				'Faith-Based Institutions' => crest_page_url( 'religious-institutions' ),
			),
		),
		'Industry & Operations'      => array(
			'icon'  => 'factory',
			'photo' => 'slide-3.jpg',
			'items' => array(
				'Industrial Facilities'         => crest_page_url( 'industrial' ),   // the Industrial page, once, under its own name
				'Manufacturing'                 => $url,
				'Warehouses & Logistics'        => $url,
				'Data Centers & Telecom'        => $url,
				'Power, Plant & Technical'      => $url,
				'Special industrial Facilities' => $url,
				'Life Sciences'                 => $url,
			),
		),
		'Public Works & Utilities'   => array(
			'icon'  => 'bolt',
			'photo' => 'slide-2.jpg',
			'items' => array(
				'Infrastructure & Civil works' => crest_page_url( 'infrastructure' ),
				'Energy & Power'               => crest_page_url( 'energy' ),
				'Water Resources'              => $url,
				'Ports & Maritime'             => crest_page_url( 'ports-maritime' ),
				'Urban transport & Highways'   => $subs( array( 'Rail', 'Aviation', 'Transmission & Distribution', 'Clean Energy' ) ),
			),
		),
		'Public & Donor-Funded'      => array(
			'icon'  => 'public',
			'photo' => 'slide-3.jpg',
			'items' => array(
				'Government & Public Entities'   => $url,
				'NGOs & Donor-Funded Programmes' => $url,
				'Defence and Security'           => $url,
			),
		),
		'Professional Partners'      => array(
			'icon'  => 'square',
			'photo' => 'slide-2.jpg',
			'items' => array(
				'Architectural Firms' => $url,
				'Engineering Firms'   => $url,
			),
		),
		'Contractors'                => array(
			'icon'  => 'hat',
			'photo' => 'slide-3.jpg',
			'items' => array(
				'Contractors & Construction Businesses' => crest_page_url( 'contractors' ),
			),
		),
	);
}

/**
 * Line icons for the Sectors menu.
 *
 * @param string $name Icon name from crest_sectors_menu().
 * @return string SVG markup.
 */
function crest_sector_icon( $name ) {
	$paths = array(
		'home'      => '<path d="M3 11.5 12 4l9 7.5M5.5 10v10h13V10M10 20v-6h4v6"/>',
		'building'  => '<rect x="5" y="3" width="14" height="18" rx="1.5"/><path d="M9 7.5h2M13 7.5h2M9 11.5h2M13 11.5h2M10 21v-5h4v5"/>',
		'community' => '<path d="M12 20.5s-7.5-4.6-9-9.4A4.7 4.7 0 0 1 12 8a4.7 4.7 0 0 1 9 3.1c-1.5 4.8-9 9.4-9 9.4z"/>',
		'factory'   => '<path d="M3 21V10.5l6 3.5v-3.5l6 3.5V4h6v17zM7.5 17.5h2M12.5 17.5h2M17 17.5h1.5"/>',
		'bolt'      => '<path d="M13 2.5 4.5 13.5H11l-1 8 8.5-11H12z"/>',
		'public'    => '<path d="M3 9.5 12 3.5l9 6M5.5 9.5v8.5M9.8 9.5v8.5M14.2 9.5v8.5M18.5 9.5v8.5M3 20.5h18"/>',
		'square'    => '<path d="M4 20.5V4l16.5 16.5zM8 16.5h3.5L8 13z"/>',
		'hat'       => '<path d="M3 18.5h18M5 18.5v-3a7 7 0 0 1 14 0v3M10 8.8V5.5h4v3.3"/>',
	);
	return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * Prints the Services mega menu panel for header.php.
 *
 * @param string  $id      Panel id.
 * @param array[] $columns From crest_services_menu().
 */
function crest_mega_panel( $id, $columns ) {
	echo '<div class="hd-mega" id="' . esc_attr( $id ) . '"><div class="hd-wrap"><div class="hd-mega__in">';
	foreach ( $columns as $groups ) {
		echo '<div class="hd-mega__col">';
		foreach ( $groups as $group => $links ) {
			echo '<p class="hd-mega__head">' . esc_html( $group ) . '</p><ul class="hd-mega__links">';
			foreach ( $links as $label => $url ) {
				echo '<li>' . crest_menu_link( $url, $label ) . '</li>';
			}
			echo '</ul>';
		}
		echo '</div>';
	}
	echo '</div></div></div>';
}

/**
 * Prints the Sectors mega menu for header.php: all eight groups at once, four to a row, each with its items
 * (an item's smaller links sit under it as one quiet line). On phones the groups simply follow one another.
 *
 * @param string $id Panel id.
 */
function crest_sectors_panel( $id ) {
	echo '<div class="hd-mega" id="' . esc_attr( $id ) . '"><div class="hd-wrap"><div class="hd-sx"><div class="hd-sx__grid">';
	foreach ( crest_sectors_menu() as $group => $data ) {
		echo '<div class="hd-sx__pane"><p class="hd-sx__title">' . esc_html( $group ) . '</p><ul class="hd-sx__items">';
		foreach ( $data['items'] as $label => $link ) {
			$url  = is_array( $link ) ? $link['url'] : $link;
			$subs = is_array( $link ) ? $link['subs'] : array();
			echo '<li>' . crest_menu_link( $url, $label, ' class="hd-sx__item"' );
			if ( $subs ) {
				echo '<ul class="hd-sx__subs">';
				foreach ( $subs as $sub => $sub_url ) {
					echo '<li>' . crest_menu_link( $sub_url, $sub ) . '</li>';
				}
				echo '</ul>';
			}
			echo '</li>';
		}
		echo '</ul></div>';
	}
	echo '</div></div></div></div>';
}

/**
 * About Us dropdown: the dark card (sentence taken from the home page) and the links.
 * There are no About pages yet, so the links lead to the closest part of the home page - change a URL here once its page exists.
 *
 * @return array { title, text, button, url, links }
 */
function crest_about_menu() {
	return array(
		'title'  => 'About Us',
		'text'   => 'We scrutinise the assumptions, track the changes and challenge the costs that deserve to be questioned.',
		'button' => 'About Us',
		'url'    => home_url( '/about-us/' ),
		'links'  => array(
			'Our Story'      => crest_page_url( 'our-story' ),
			'Areas We Serve' => crest_page_url( 'areas-we-serve' ),
			'Case Studies'   => crest_page_url( 'case-studies' ),
		),
	);
}

/**
 * Resources dropdown: the dark card (its button goes to the Resources page) and the links.
 *
 * @return array { title, text, button, url, links }
 */
function crest_resources_menu() {
	return array(
		'title'  => 'Resources',
		'text'   => 'Guides, FAQs, calculators and construction updates to help you plan and control your project costs.', // DRAFT wording
		'button' => 'Resources',
		'url'    => home_url( '/resources/' ),
		'links'  => array(
			'Blogs & News'                              => crest_page_url( 'blog' ),
			'Knowledge Base'                            => crest_page_url( 'knowledge-base' ),
			'Guides & E-Books'                          => crest_page_url( 'guides' ),
			'FAQs'                                      => crest_page_url( 'faqs' ),
			'Calculators'                               => crest_page_url( 'calculators' ),
			'Project Cost Review'                       => crest_page_url( 'project-cost-review' ),
			'Construction Index'                        => crest_page_url( 'kenya-construction-cost-index' ),
			'Careers'                                   => crest_page_url( 'careers' ),
			'Continuous Professional Development (CPD)' => crest_page_url( 'cpd' ),
		),
	);
}

/**
 * Prints a dropdown for header.php, laid out like the WS Law menus: a dark card (title, one sentence, a Lime button)
 * beside columns of links, each column under a small uppercase heading.
 *
 * @param string  $id      Panel id.
 * @param array   $card    { title, text, button, url }
 * @param array[] $columns Columns; each is heading => ( label => URL ), one or more groups per column.
 *                         An item may be { url, subs } (Sectors): its smaller links show in the phone menu only.
 * @param string  $class   Extra class for the panel.
 */
function crest_drop_panel( $id, $card, $columns, $class = '' ) {
	echo '<div class="hd-mega hd-mega--drop' . ( $class ? ' ' . esc_attr( $class ) : '' ) . '" id="' . esc_attr( $id ) . '"><div class="hd-drop">';
	echo '<div class="hd-drop__card"><p class="hd-drop__title">' . esc_html( $card['title'] ) . '</p><p class="hd-drop__text">' . esc_html( $card['text'] ) . '</p><a class="hd-drop__btn" href="' . esc_url( $card['url'] ) . '">' . esc_html( $card['button'] ) . '</a></div>';
	echo '<div class="hd-drop__cols">';
	foreach ( $columns as $groups ) {
		echo '<div class="hd-drop__col">';
		foreach ( $groups as $head => $links ) {
			echo '<p class="hd-drop__head' . ( 'Explore' === $head ? ' hd-drop__head--explore' : '' ) . '">' . esc_html( $head ) . '</p><ul class="hd-drop__links">';
			foreach ( $links as $label => $link ) {
				$url  = is_array( $link ) ? $link['url'] : $link;
				$subs = is_array( $link ) ? $link['subs'] : array();
				echo '<li>' . crest_menu_link( $url, $label );
				if ( $subs ) {
					echo '<ul class="hd-sx__subs">';
					foreach ( $subs as $sub => $sub_url ) {
						echo '<li>' . crest_menu_link( $sub_url, $sub ) . '</li>';
					}
					echo '</ul>';
				}
				echo '</li>';
			}
			echo '</ul>';
		}
		echo '</div>';
	}
	echo '</div></div></div>';
}

/**
 * The dark card at the left of the Services and Sectors dropdowns: { title, text, button, url }.
 * Its "Book Cost Review" button opens the booking pop-up (script.js opens it for every link to #crest-form); on a page that has no
 * pop-up (one not built from the theme's own page files, or the Error 404 page) it goes to the booking form on the home page.
 * DRAFT wording: the Services sentence is the Services section's own subtitle; change any line here.
 *
 * @param string $menu services | sectors
 * @return array
 */
function crest_drop_card( $menu ) {
	$book  = crest_has_booking_popup() ? '#crest-form' : home_url( '/#crest-form' );
	$cards = array(
		'services' => array(
			'title'  => 'Our Services',
			'text'   => 'Every stage of construction has a cost decision. We help you make the right one.',
			'button' => 'Book Cost Review',
			'url'    => $book,
		),
		'sectors'  => array(
			'title'  => 'Sectors We Serve',
			'text'   => 'We support property developers, project owners, investors, contractors and Kenyans building from abroad, wherever the project is.',
			'button' => 'Book Cost Review',
			'url'    => $book,
		),
	);
	return $cards[ $menu ];
}

/**
 * The Sectors groups arranged in four columns of two groups each, for the dropdown.
 *
 * @return array[] Columns of heading => items.
 */
function crest_sectors_columns() {
	$columns = array();
	$col     = array();
	foreach ( crest_sectors_menu() as $group => $data ) {
		$col[ $group ] = $data['items'];
		if ( 2 === count( $col ) ) {
			$columns[] = $col;
			$col       = array();
		}
	}
	if ( $col ) {
		$columns[] = $col;
	}
	return $columns;
}

/**
 * Menu items with URLs and the current page worked out, for header.php.
 *
 * @return array[] { label, url, current, mega, home }
 */
function crest_menu_items() {
	$items = array();
	foreach ( crest_menu() as $label => $slug ) {
		$mega = in_array( $slug, array( 'services', 'sectors', 'about-us', 'resources' ), true ) ? $slug : '';
		$url  = $slug ? crest_page_url( $slug ) : home_url( '/' );   // '' while the tab's page is not live: its name shows without a link
		$items[] = array(
			'label'   => $label,
			'url'     => $url,
			'current' => $slug ? is_page( $slug ) : is_front_page(),
			'mega'    => $mega,
			'home'    => '' === $slug,
		);
	}
	return $items;
}

/**
 * Styles and scripts.
 * The stylesheet sent is style.min.css (style.css with its comments and spacing taken out: a third of the size, the same rules) when that
 * file is present and was built from this version of style.css (its first line says which); otherwise style.css itself. Build it with
 * recover/tools/cssmin.py after changing style.css. Poppins and DM Sans come from the theme's own fonts folder (declared at the top of
 * style.css), so nothing is fetched from Google Fonts before the page can show.
 */
function crest_child_assets() {
	$dir  = get_stylesheet_directory();
	$file = 'style.css';
	if ( file_exists( $dir . '/style.min.css' ) ) {
		$head = (string) file_get_contents( $dir . '/style.min.css', false, null, 0, 80 );
		if ( false !== strpos( $head, 'v' . CREST_CHILD_VERSION . ' ' ) ) {
			$file = 'style.min.css';
		}
	}
	wp_enqueue_style( 'crest-child', get_stylesheet_directory_uri() . '/' . $file, array(), CREST_CHILD_VERSION );
	wp_enqueue_script( 'crest-child', get_stylesheet_directory_uri() . '/script.js', array(), CREST_CHILD_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
}
add_action( 'wp_enqueue_scripts', 'crest_child_assets', 20 );

/**
 * Pages built from the theme's own sections, with the hero at the top: the home page and the Diaspora, Developers, Contractors and
 * Commercial Buildings pages.
 *
 * @return bool
 */
function crest_is_hero_page() {
	return is_front_page() || is_page( array( 'diaspora', 'developers', 'contractors', 'commercial-buildings', 'residential', 'industrial', 'housing', 'healthcare', 'hospitality', 'education', 'energy', 'infrastructure', 'fit-outs', 'religious-institutions', 'ports-maritime' ) );
}

/**
 * Speed: the pages built from the theme's own page files (and the Error 404 page) are made of the theme's own markup, so they use none of
 * WordPress's block styles, Elementor's styles and scripts (its own, its kit's, and the Roboto fonts its settings ask for), the parent
 * theme's menu script, or jQuery. All of those are left off these pages. jQuery goes only when no script still on the page needs it
 * (nothing left lists it as a dependency and no inline script mentions it). The sweep runs each time styles or scripts are about to be
 * printed, so it also catches what is queued late.
 */
function crest_child_trim_assets() {
	if ( ! ( is_404() || crest_has_booking_popup() ) ) {
		return;
	}
	$styles = wp_styles();
	foreach ( (array) $styles->queue as $handle ) {
		$src = isset( $styles->registered[ $handle ] ) ? (string) $styles->registered[ $handle ]->src : '';
		if ( in_array( $handle, array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ), true )
			|| 0 === strpos( $handle, 'elementor-' ) || false !== strpos( $src, '/elementor/' ) ) {
			wp_dequeue_style( $handle );
		}
	}
	$scripts = wp_scripts();
	foreach ( (array) $scripts->queue as $handle ) {
		$src = isset( $scripts->registered[ $handle ] ) ? (string) $scripts->registered[ $handle ]->src : '';
		if ( in_array( $handle, array( 'jquery-ui-core', 'hello-theme-frontend' ), true ) || 0 === strpos( $handle, 'elementor-' ) || false !== strpos( $src, '/elementor/' ) ) {
			wp_dequeue_script( $handle );
		}
	}
	$jquery = array( 'jquery', 'jquery-core', 'jquery-migrate' );
	$needed = false;
	foreach ( (array) $scripts->queue as $handle ) {
		if ( in_array( $handle, $jquery, true ) ) {
			continue;
		}
		if ( crest_script_depends_on( $scripts, $handle, 'jquery' ) ) {
			$needed = true;
			break;
		}
		foreach ( array( 'before', 'after', 'data' ) as $key ) {
			$inline = $scripts->get_data( $handle, $key );
			if ( $inline && false !== strpos( is_array( $inline ) ? implode( ' ', $inline ) : (string) $inline, 'jQuery' ) ) {
				$needed = true;
				break 2;
			}
		}
	}
	if ( ! $needed ) {
		foreach ( $jquery as $handle ) {
			wp_dequeue_script( $handle );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'crest_child_trim_assets', 1000 );
add_action( 'wp_print_styles', 'crest_child_trim_assets', 1000 );
add_action( 'wp_print_scripts', 'crest_child_trim_assets', 1000 );
add_action( 'wp_print_footer_scripts', 'crest_child_trim_assets', 1 );

/**
 * Whether a registered script needs another, directly or through the scripts it depends on.
 *
 * @param WP_Scripts $scripts The scripts.
 * @param string     $handle  The script.
 * @param string     $needle  The script looked for among its dependencies.
 * @param string[]   $seen    (internal) Handles already checked.
 * @return bool
 */
function crest_script_depends_on( $scripts, $handle, $needle, $seen = array() ) {
	if ( ! isset( $scripts->registered[ $handle ] ) || in_array( $handle, $seen, true ) ) {
		return false;
	}
	$seen[] = $handle;
	foreach ( (array) $scripts->registered[ $handle ]->deps as $dep ) {
		if ( $dep === $needle || crest_script_depends_on( $scripts, $dep, $needle, $seen ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Speed: the cookie notice's and Contact Form 7's scripts run once the page has been read (defer) instead of holding it up; each still runs
 * in its turn. Where a script has inline code that must run right after it, WordPress leaves that one as it was.
 */
function crest_child_defer_scripts() {
	foreach ( array( 'cookieadmin_pro_js', 'cookieadmin_js', 'swv', 'contact-form-7' ) as $handle ) {
		if ( wp_script_is( $handle, 'registered' ) ) {
			wp_script_add_data( $handle, 'strategy', 'defer' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'crest_child_defer_scripts', 1000 );

/**
 * Speed: the font files every page needs first (DM Sans for the text, Poppins 600, 700 and 800 for the headings and menus) and the first
 * hero photo are asked for straight away, before the stylesheets have been read, so they arrive together and the page is laid out once. (On a page built from the theme's files the photo's address is
 * swapped for its WebP copy on the way out: crest_images_rewrite().)
 */
function crest_child_preload_hero() {
	$dir = get_stylesheet_directory();
	$uri = get_stylesheet_directory_uri();
	foreach ( array( 'dmsans-var-latin.woff2', 'poppins-700-latin.woff2', 'poppins-600-latin.woff2', 'poppins-800-latin.woff2' ) as $font ) {
		if ( file_exists( $dir . '/fonts/' . $font ) ) {
			echo '<link rel="preload" as="font" type="font/woff2" href="' . esc_url( $uri . '/fonts/' . $font ) . '" crossorigin>' . "\n";
		}
	}
	$images = crest_is_hero_page() ? crest_hero_images() : array();
	if ( $images ) {
		echo '<link rel="preload" as="image" href="' . esc_url( $images[0] ) . '" fetchpriority="high">' . "\n";
	}
}
add_action( 'wp_head', 'crest_child_preload_hero', 1 );

/* Speed: WordPress's emoji script is not needed (every browser shows emoji itself). */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );

/**
 * Whether this page carries the booking pop-up: every page built from the theme's own page files (front.php or {slug}.php) does.
 *
 * @return bool
 */
function crest_has_booking_popup() {
	return '' !== crest_child_page_files( '' );
}

/**
 * Page files: front.php for the home page, {slug}.php for any other page.
 * A page uses its file automatically when one exists; otherwise WordPress carries on as normal.
 */
function crest_child_page_files( $template ) {
	$dir = get_stylesheet_directory();

	if ( is_front_page() && file_exists( $dir . '/front.php' ) ) {
		return $dir . '/front.php';
	}

	if ( is_page() ) {
		$slug     = get_post_field( 'post_name', get_queried_object_id() );
		$reserved = array( 'front', 'functions', 'index', 'home', 'page', 'single', 'header', 'footer', 'sidebar', 'search', 'archive', 'comments', '404' );
		if ( $slug && preg_match( '/^[a-z0-9-]+$/', $slug ) && ! in_array( $slug, $reserved, true ) && file_exists( $dir . '/' . $slug . '.php' ) ) {
			return $dir . '/' . $slug . '.php';
		}
	}

	return $template;
}
add_filter( 'template_include', 'crest_child_page_files', 99 );

/* =====================================================================
   THE PHOTOS, SERVED SMALL: the site's photos in the Media Library are PNG files of 2 to 3 MB each (1672 x 941 pixels). The theme's img
   folder holds each of them as WebP at 640, 960 and 1280 pixels wide (40 to 120 KB), a softer 1200-pixel copy for the hero background
   (blurred under the dark wash anyway), and the white logo at 290 and 580 pixels; img/manifest.json lists them (img/README.txt explains
   how they are built). On the pages built from the theme's own files, the finished page passes through crest_images_rewrite() on its way
   out: every <img> showing one of those PNGs is given the WebP files instead (a srcset, so each screen fetches only the size it needs, and
   width and height, so the page does not jump while it loads), and the hero background, its preload and the other hero slides get the
   hero copy. A photo with no WebP files in the folder is left exactly as it was, so a new photo simply shows as its PNG until its WebP
   files are added. The PNG addresses in the page files and the Media Library are not touched.
   ===================================================================== */

/**
 * The list of photos that have WebP files: photo name => { w, h, sizes }, from img/manifest.json (an empty list when there is none).
 *
 * @return array[]
 */
function crest_images_manifest() {
	static $manifest = null;
	if ( null === $manifest ) {
		$file     = get_stylesheet_directory() . '/img/manifest.json';
		$manifest = file_exists( $file ) ? json_decode( (string) file_get_contents( $file ), true ) : array();
		if ( ! is_array( $manifest ) ) {
			$manifest = array();
		}
	}
	return $manifest;
}

/**
 * Starts collecting the page so crest_images_rewrite() can swap the photos as it is sent (pages built from the theme's own files only).
 */
function crest_images_start() {
	if ( crest_has_booking_popup() && crest_images_manifest() ) {
		ob_start( 'crest_images_rewrite' );
	}
}
add_action( 'template_redirect', 'crest_images_start' );

/**
 * Swaps the Media Library PNGs for the theme's WebP files throughout a finished page: in <img> tags (src, srcset, sizes, width, height),
 * and wherever the hero uses a photo (the first slide's background-image, the other slides' data-bg, the preload in the head).
 *
 * @param string $html The page.
 * @return string
 */
function crest_images_rewrite( $html ) {
	$manifest = crest_images_manifest();
	if ( ! $manifest || '' === $html ) {
		return $html;
	}
	$dir = get_stylesheet_directory_uri() . '/img/';
	$png = '~https?://[^"\'\s)<>]*/uploads/\d{4}/\d{2}/([A-Za-z0-9_.-]+)\.png~';   // a Media Library PNG; its name is the key in the manifest

	// the <img> tags
	$html = preg_replace_callback(
		'~<img\b[^>]*>~',
		function ( $match ) use ( $manifest, $dir, $png ) {
			$tag = $match[0];
			if ( ! preg_match( '~\ssrc="([^"]+)"~', $tag, $src ) || ! preg_match( $png, $src[1], $file ) || empty( $manifest[ $file[1] ]['sizes'] ) ) {
				return $tag;
			}
			$photo  = $manifest[ $file[1] ];
			$widths = array_map( 'intval', (array) $photo['sizes'] );
			sort( $widths );
			$set = array();
			foreach ( $widths as $w ) {
				$set[] = esc_url( $dir . $file[1] . '-' . $w . '.webp' ) . ' ' . $w . 'w';
			}
			$main  = $dir . $file[1] . '-' . $widths[ min( 1, count( $widths ) - 1 ) ] . '.webp';   // the middle size for browsers that read only src
			$sizes = 0 === strpos( $file[1], 'logo' ) ? '150px' : '(max-width: 1000px) 100vw, 50vw';
			$attrs = 'src="' . esc_url( $main ) . '"';
			if ( false === strpos( $tag, ' srcset=' ) ) {
				$attrs .= ' srcset="' . implode( ', ', $set ) . '"' . ( false === strpos( $tag, ' sizes=' ) ? ' sizes="' . esc_attr( $sizes ) . '"' : '' );
			}
			$tag = str_replace( 'src="' . $src[1] . '"', $attrs, $tag );
			if ( ! preg_match( '~\swidth=~', $tag ) && ! empty( $photo['w'] ) && ! empty( $photo['h'] ) ) {
				$tag = substr_replace( $tag, ' width="' . (int) $photo['w'] . '" height="' . (int) $photo['h'] . '"', 4, 0 );
			}
			return $tag;
		},
		$html
	);

	// the hero: the first slide's background, the other slides, and the preload
	return preg_replace_callback(
		'~(background-image:url\(\'|data-bg="|as="image" href=")(' . substr( $png, 1, -1 ) . ')~',
		function ( $match ) use ( $manifest, $dir ) {
			if ( empty( $manifest[ $match[3] ]['hero'] ) ) {
				return $match[0];
			}
			return $match[1] . esc_url( $dir . 'hero/' . $match[3] . '.webp' );
		},
		$html
	);
}

/**
 * Company logos in the hero, above the form: company name => logo URL.
 * Upload each logo to the Media Library and add it here, for example:
 * 'Company Name' => 'https://crestcostconsultants.com/wp-content/uploads/2026/11/company-logo.png',
 * The logo row stays hidden until at least one logo is listed.
 *
 * @return string[] Company name => logo URL.
 */
function crest_reviewed_companies() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'Huawei'           => $base . 'Huawei.jpg',
		'KCB'              => $base . 'KCB.png',
		'Equity'           => $base . 'Equity.webp',
		'Safaricom'        => $base . 'safaricom.png',
		'Rubis'            => $base . 'Rubis.png',
		'Co-operative Bank' => $base . 'cooperative.jpg',
		'Absa'             => $base . 'Absa.jpg',
		'Airtel'           => $base . 'Airtel.png',
		'Air France'       => $base . 'AirFrance.jpg',
		'KTDA'             => $base . 'KTDA.jpg',
		'KERRA'            => $base . 'KERRA.jpg',
	);
}

/**
 * Prints the logo row in the hero (script.js slides it when there are more logos than fit).
 */
/**
 * Official websites for the client and accreditation logos.
 *
 * @param string $name Logo name.
 * @return string Website URL, or an empty string when no destination is set.
 */
function crest_logo_website_url( $name ) {
	$urls = array(
		'Huawei'            => 'https://www.huawei.com/ke',
		'KCB'               => 'https://kcbgroup.com/',
		'Equity'            => 'https://equitygroupholdings.com/ke/',
		'Safaricom'         => 'https://www.safaricom.co.ke/',
		'Rubis'             => 'https://rubiskenya.com/',
		'Co-operative Bank' => 'https://www.co-opbank.co.ke/',
		'Absa'              => 'https://www.absabank.co.ke/',
		'Airtel'            => 'https://www.airtelkenya.com/',
		'Air France'        => 'https://www.airfrance.ke/',
		'KTDA'              => 'https://ktdateas.com/',
		'KERRA'             => 'https://kerra.go.ke/',
		'BORAQS'            => 'https://boraqs.go.ke/',
		'IQSK'              => 'https://iqskenya.org/',
		'RICS'              => 'https://www.rics.org/',
		'PMP'               => 'https://www.pmi.org/certifications/project-management-pmp',
		'GoodFirms'         => 'https://www.goodfirms.co/',
		'KEOnline'          => 'https://keonline.biz/',
	);

	return isset( $urls[ $name ] ) ? $urls[ $name ] : '';
}

function crest_reviewed_logos() {
	$logos = crest_reviewed_companies();
	if ( ! $logos ) {
		return;
	}
	echo '<p class="ch-logos__head">Companies Reviewed</p><div class="ch-logos"><ul>';
	foreach ( $logos as $name => $url ) {
		$website = crest_logo_website_url( $name );
		echo '<li>';
		if ( $website ) {
			echo '<a href="' . esc_url( $website ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( 'Visit ' . $name . ' website' ) . '">';
		}
		echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $name ) . '" decoding="async">';
		if ( $website ) {
			echo '</a>';
		}
		echo '</li>';
	}
	echo '</ul></div>';
}

/**
 * Prints the social proof beside the hero eyebrow: the first few logos from crest_reviewed_companies() as overlapping circles,
 * then the Clients figure from crest_proof_stats() in a Lime circle.
 *
 * @param int $count How many logos to show.
 */
function crest_proof_faces( $count = 6 ) {
	$logos = array_slice( crest_reviewed_companies(), 0, $count, true );
	if ( ! $logos ) {
		return;
	}
	$stats = crest_proof_stats();
	echo '<p class="ch-faces">';
	foreach ( $logos as $name => $url ) {
		$website = crest_logo_website_url( $name );
		echo '<span class="ch-face" title="' . esc_attr( $name ) . '">';
		if ( $website ) {
			echo '<a href="' . esc_url( $website ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( 'Visit ' . $name . ' website' ) . '">';
		}
		echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $name ) . '" width="34" height="34" decoding="async">';
		if ( $website ) {
			echo '</a>';
		}
		echo '</span>';
	}
	if ( ! empty( $stats['Clients'] ) ) {
		echo '<span class="ch-face ch-face--n">' . esc_html( $stats['Clients'] ) . '<span class="ch-sr"> Clients</span></span>';
	}
	echo '</p>';
}

/**
 * Client reviews, shown one at a time in "See What Our Clients Say", in this order of project stage.
 * Add each review under its stage as 'Quote' or array( 'Quote', 'Who said it' ); a stage with no reviews is simply skipped,
 * and the stage bar above the quotes (crest_review_tabs()) shows which stage each review belongs to. The reviews under '' have no stage yet
 * and show after the others.
 *
 * @return array[] Stage => reviews.
 */
function crest_client_reviews() {
	return array(
		// DRAFT placement: the five reviews we have, each put under the stage it seems to describe - move any line to its true stage.
		'During project review' => array(
			'He calmed my mind. It made me see the project from the view of an expert.',
		),
		'Before construction'   => array(
			'Peace of mind. He was very honest and I appreciated it.',
		),
		'During construction'   => array(
			'When I am overwhelmed I call him to help.',
			'Basically, they helped us manage our construction project from a cost point of view.',
		),
		'After construction'    => array(
			'He saved me money.',
		),
		''                      => array(),
	);
}

/**
 * Prints the review cards for the "See What Our Clients Say" sliders (script.js moves through them).
 */
function crest_review_cards() {
	$mark = '<svg class="rv-mark" viewBox="0 0 32 24" aria-hidden="true" focusable="false"><path d="M0 24V14C0 6.3 4.6 1.6 12 0l1.6 3.2C9.3 4.6 7.2 7.3 7 11h6v13zm18 0V14c0-7.7 4.6-12.4 12-14l1.6 3.2C27.3 4.6 25.2 7.3 25 11h6v13z"/></svg>';
	$n = 0;
	foreach ( crest_client_reviews() as $stage => $reviews ) {
		$n++;
		foreach ( $reviews as $review ) {
			$quote = is_array( $review ) ? $review[0] : $review;
			$by    = is_array( $review ) && ! empty( $review[1] ) ? $review[1] : 'Client feedback';
			echo '<figure class="rv-card"' . ( $stage ? ' data-stage="' . (int) $n . '"' : '' ) . '>';
			echo $mark . '<blockquote><p>&ldquo;' . esc_html( $quote ) . '&rdquo;</p></blockquote><figcaption>&mdash; ' . esc_html( $by ) . '</figcaption></figure>';
		}
	}
}

/**
 * Prints the stage bar above the quotes in "See What Our Clients Say": the stages that have reviews, numbered in order.
 * script.js shows it, lights the stage of the quote on show and jumps to a stage's reviews when it is picked
 * (without script.js every quote simply shows, so the bar stays hidden).
 */
function crest_review_tabs() {
	$n    = 0;
	$tabs = '';
	foreach ( crest_client_reviews() as $stage => $reviews ) {
		$n++;
		if ( '' === $stage || ! $reviews ) {
			continue;
		}
		$tabs .= '<button class="rv-step" type="button" data-stage="' . (int) $n . '" aria-pressed="false"><span class="rv-step__n" aria-hidden="true">' . sprintf( '%02d', $n ) . '</span><span class="rv-step__name">' . esc_html( $stage ) . '</span></button>';
	}
	if ( $tabs ) {
		echo '<div class="rv-steps" role="group" aria-label="Reviews by project stage" hidden>' . $tabs . '</div>';
	}
}

/**
 * Where each service's "Learn more" link goes, in "Dependable Quantity Surveying Services in Kenya": card id => URL.
 * There are no service pages yet, so each one leads to the booking form. Replace a '' with the page's address once it exists,
 * for example 'feasibility' => home_url( '/services/project-feasibility/' ),
 *
 * @return string[] Card id => URL ('' = the booking form).
 */
function crest_service_links() {
	return array(
		'feasibility' => '', // Project Feasibility & Cost Planning
		'boq'         => '', // Bills of Quantities & Cost Estimation
		'value'       => '', // Value Engineering & Cost Optimisation
		'procurement' => '', // Procurement & Tender Management
		'pm'          => '', // Construction Project Management
		'cost'        => '', // Cost Control
		'contract'    => '', // Contract Administration
		'final'       => '', // Final Accounts
		'forensic'    => '', // Forensic Audit & Dispute Support
	);
}

/**
 * Prints the "Learn more" link at the foot of a service card.
 *
 * @param string $key  Card id from crest_service_links().
 * @param string $name The service's name (read out by screen readers after "Learn more about").
 */
function crest_learn_more( $key, $name ) {
	$links = crest_service_links();
	$url   = ! empty( $links[ $key ] ) ? $links[ $key ] : '#crest-form';
	echo '<div class="sv-foot"><a class="sv-more" href="' . esc_url( $url ) . '">Learn more<span class="sv-sr"> about ' . esc_html( $name ) . '</span><span class="sv-more__go" aria-hidden="true">' . crest_icon( 'arrow', 'sv-more__arrow' ) . '</span></a></div>';
}

/**
 * Where each client card's "Learn more" goes, in "Looking for Quantity Surveyors in Kenya Who Understand Your Project...": card => URL.
 * The Diaspora card links to its dedicated page; blank entries continue to use the booking form.
 *
 * @return string[] Card => URL ('' = the booking form).
 */
function crest_fit_links() {
	return array(
		'developers'  => 'https://crestcostconsultants.com/developers/', // Property Developers
		'commercial'  => 'https://crestcostconsultants.com/commercial-buildings/', // Commercial & Business Property Owners
		'industrial'  => 'https://crestcostconsultants.com/industrial', // Industrial, Logistics & Technical Project Owners
		'investors'   => '', // Investors & Joint-Venture Developers
		'diaspora'    => 'https://crestcostconsultants.com/diaspora/', // Kenyans in the Diaspora
		'contractors' => 'https://crestcostconsultants.com/contractors/', // Contractors & Construction Businesses
		'best'        => 'https://crestcostconsultants.com/case-studies/', // The Clients We Work Best With
	);
}

/**
 * Prints the "Learn more" link under a client card's words (the same white pill as on the service cards).
 *
 * @param string $key  Card from crest_fit_links().
 * @param string $name  The card's heading (read out by screen readers after the link label).
 * @param string $label Visible link label. Defaults to 'Learn more'.
 */
function crest_fit_more( $key, $name, $label = 'Learn more' ) {
	$links = crest_fit_links();
	$url   = ! empty( $links[ $key ] ) ? $links[ $key ] : '#crest-form';
	echo '<p class="wk-foot"><a class="wk-more" href="' . esc_url( $url ) . '">' . esc_html( $label ) . '<span class="wk-sr"> about ' . esc_html( $name ) . '</span><span class="wk-more__go" aria-hidden="true">' . crest_icon( 'arrow', 'wk-more__arrow' ) . '</span></a></p>';
}

/**
 * Where each resource card's "Explore" link goes, in "Quantity Surveying in Kenya: Resources" on the home page and on the Resources page: card => URL.
 * There are no resource pages yet: Project Cost Review opens the booking form, the others lead to the consultation card
 * in the footer, as the Resources menu does. Replace a '' with the page's address once it exists,
 * for example 'blog' => home_url( '/blog/' ),
 *
 * @return string[] Card => URL ('' = the consultation card).
 */
/**
 * Resource card destinations for the home page and Resources page.
 *
 * @return string[] Card => URL.
 */
function crest_resource_links() {
	return array(
		'blog'        => 'https://crestcostconsultants.com/blog',
		'guides'      => 'https://crestcostconsultants.com/guides',
		'calculators' => 'https://crestcostconsultants.com/calculators/',
		'knowledge'   => 'https://crestcostconsultants.com/knowledge-base/',
		'index'       => 'https://crestcostconsultants.com/kenya-construction-cost-index/',
		'review'      => 'https://crestcostconsultants.com/project-cost-review/',
		'faqs'        => 'https://crestcostconsultants.com/faqs/',
		'careers'     => 'https://crestcostconsultants.com/careers/',
		'cpd'         => 'https://crestcostconsultants.com/cpd/',
		'circle'      => '', // Built Environment Stewardship Circle (Resources page only)
	);
}
/**
 * Prints the "Explore" link at the foot of a resource card: the word and an arrow in a small rounded square.
 *
 * @param string $key   Card from crest_resource_links().
 * @param string $name  The resource's name (read out by screen readers after "Explore").
 * @param string $label The link's own words in place of "Explore" (optional).
 */
function crest_resource_more( $key, $name, $label = '' ) {
	$links = crest_resource_links();
	$url   = ! empty( $links[ $key ] ) ? $links[ $key ] : '#consultation';
	$text  = '' !== $label ? esc_html( $label ) : 'Explore<span class="rs-sr"> ' . esc_html( $name ) . '</span>';   // its own words (the Our Story page), or "Explore"
	echo '<p class="rs-foot"><a class="rs-more" href="' . esc_url( $url ) . '">' . $text . '<span class="rs-more__go" aria-hidden="true">' . crest_icon( 'arrow', 'rs-more__arrow' ) . '</span></a></p>';
}

/**
 * Where the "Project Cost Calculator" buttons go (FAQs page): the Calculators link in crest_resource_links(), or the consultation
 * section until that link is set.
 *
 * @return string URL.
 */
function crest_calculator_url() {
	$links = crest_resource_links();
	return ! empty( $links['calculators'] ) ? $links['calculators'] : '#consultation';
}

/**
 * The figures in the band under the hero: label => figure.
 *
 * @return string[] Label => figure.
 */
function crest_proof_stats() {
	return array(
		'Years in Business'           => '8',
		'Clients'                     => '50+',
		'Project Costs'               => 'KES 10.34 billion +',
		'Reported Client Satisfaction' => '98.24%',
	);
}

/**
 * Accreditation and membership logos under the figures: name => logo URL.
 * Upload each logo to the Media Library and add it here. Until one is listed, the row shows empty cards.
 *
 * @return string[] Name => logo URL.
 */
function crest_accreditation_logos() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'BORAQS'    => $base . 'BORAQs.jpg',
		'IQSK'      => $base . 'IQSK.png',
		'RICS'      => $base . 'RICS.png',
		'PMP'       => $base . 'PMP.png',
		'GoodFirms' => $base . 'Goodfirms.jpg',
		'KEOnline'  => $base . 'KEOnline.png',
	);
}

/**
 * Accreditations still in progress: their tiles show the logo in its own colours on a dashed outline, with a small "Working on" badge on the tile's top edge.
 * Remove a name from this list once that accreditation is held.
 *
 * @return string[] Names, as listed in crest_accreditation_logos().
 */
function crest_accreditation_in_progress() {
	return array( 'RICS', 'PMP' );
}

/**
 * Prints a row of logos on white tiles for the section under the hero.
 *
 * @param string[] $logos    Name => logo URL.
 * @param int      $blanks   How many empty cards to show when there are no logos yet.
 * @param string[] $progress Names whose tiles are shown as in progress.
 */
function crest_proof_logos( $logos, $blanks = 0, $progress = array() ) {
	echo '<ul class="pf-logos">';
	foreach ( $logos as $name => $url ) {
		$wip     = in_array( $name, $progress, true );
		$website = crest_logo_website_url( $name );
		echo '<li' . ( $wip ? ' class="is-progress"' : '' ) . '>';
		if ( $website ) {
			echo '<a href="' . esc_url( $website ) . '" target="_blank" rel="noopener noreferrer" aria-label="' . esc_attr( 'Visit ' . $name . ' website' ) . '">';
		}
		echo '<img src="' . esc_url( $url ) . '" alt="' . esc_attr( $name ) . '" loading="lazy" decoding="async">';
		if ( $website ) {
			echo '</a>';
		}
		if ( $wip ) {
			echo '<span class="pf-badge">Working on</span>';
		}
		echo '</li>';
	}
	if ( ! $logos ) {
		echo str_repeat( '<li aria-hidden="true"></li>', (int) $blanks );
	}
	echo '</ul>';
}

/* Hero form uploads: allowed file types, how many files, and the total size (the email has to carry them). */
define( 'CREST_FORM_FILE_TYPES', 'pdf,dwg,dxf,jpg,jpeg,png,doc,docx,xls,xlsx,zip' );
define( 'CREST_FORM_MAX_FILES', 5 );
define( 'CREST_FORM_MAX_MB', 10 );

/* =====================================================================
   CONTACT FORM 7: the booking form (in the hero, the pop-up and "Planning a Project...") and the Contact Us page's form are Contact Form 7
   forms. Each is found by its title in Contact > Contact Forms (or put the form's numeric id here instead). The form templates to paste
   into Contact Form 7 are in the theme's cf7 folder (cf7/README.txt explains). If the plugin is off or a form is missing, the theme's own
   forms below take over, so the site never shows an empty card.
   ===================================================================== */
define( 'CREST_BOOKING_FORM', 'Free Project Cost Review' );   // the booking form's title in Contact Form 7 (or its id)
define( 'CREST_CONTACT_FORM', 'Send Us a Message' );          // the Contact Us page form's title in Contact Form 7 (or its id)

/**
 * The HTML of a Contact Form 7 form, or '' when the plugin is off or no form has that title / id.
 *
 * @param string|int $form Form title, or id.
 * @param string[]   $atts Shortcode attributes (html_id, html_class, html_title).
 * @return string HTML, or ''.
 */
function crest_cf7( $form, $atts = array() ) {
	if ( ! function_exists( 'wpcf7_contact_form' ) || '' === trim( (string) $form ) ) {
		return '';
	}
	$shortcode = '[contact-form-7 ' . ( is_numeric( $form ) ? 'id="' . (int) $form . '"' : 'title="' . esc_attr( $form ) . '"' );
	foreach ( $atts as $key => $value ) {
		$shortcode .= ' ' . $key . '="' . esc_attr( $value ) . '"';
	}
	$html = do_shortcode( $shortcode . ']' );
	return false !== strpos( $html, 'wpcf7-form' ) ? $html : '';   // "[contact-form-7 404 "Not Found"]" when the form is missing
}

// The form templates are written as the theme's own markup: no automatic paragraphs around them.
add_filter( 'wpcf7_autop_or_not', '__return_false' );

/**
 * Finishes Contact Form 7's fields so they behave like the theme's own: the browser's "required" check (Contact Form 7 prints only
 * aria-required, and the step buttons rely on checkValidity), and the booking form's upload field taking several files
 * (name="crest_files[]" and multiple, which Contact Form 7 reads as one list) with the limits script.js checks before sending.
 *
 * @param string $html The form's fields.
 * @return string
 */
function crest_cf7_form_elements( $html ) {
	$html = str_replace( 'aria-required="true"', 'aria-required="true" required', $html );
	$html = preg_replace(
		'/<input([^>]*) name="crest_files"/',
		'<input$1 multiple data-max-files="' . (int) CREST_FORM_MAX_FILES . '" data-max-mb="' . (int) CREST_FORM_MAX_MB . '" aria-describedby="ch-files-hint" name="crest_files[]"',
		$html
	);
	return $html;
}
add_filter( 'wpcf7_form_elements', 'crest_cf7_form_elements' );

/**
 * The trap field (crest_website) in both Contact Form 7 templates: people never see it, so anything typed in it is a bot.
 *
 * @param bool             $spam       Whether another check already marked the submission as spam.
 * @param WPCF7_Submission $submission The submission.
 * @return bool
 */
function crest_cf7_spam( $spam, $submission ) {
	if ( $spam ) {
		return $spam;
	}
	$trap = $submission->get_posted_data( 'crest_website' );
	return is_string( $trap ) && '' !== trim( $trap );
}
add_filter( 'wpcf7_spam', 'crest_cf7_spam', 10, 2 );

/* =====================================================================
   THE EMAILS THE FORMS SEND (the booking form, the Contact Us form and the job application form, whether sent by Contact Form 7 or by
   the theme's own forms): laid out so every answer sits on its own labelled row and reads clearly in any email program or mail log.
   A Deep band with what the email is and who sent it; a two-column table of the answers (the question in Teal Dark, the answer in
   Deep); longer text in its own soft box with its line breaks kept; the page it was sent from and the files attached at the foot.
   Plain tables and inline styles only, which email programs show the same way.
   ===================================================================== */

/**
 * One value in an email: escaped, with any web address or email address made a link.
 *
 * @param string $value The answer as typed.
 * @return string HTML.
 */
function crest_mail_value( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '-';
	}
	if ( is_email( $value ) ) {
		return '<a href="mailto:' . esc_attr( $value ) . '" style="color:#0B7A72;text-decoration:underline;">' . esc_html( $value ) . '</a>';
	}
	return preg_replace( '~(https?://[^\s<]+)~i', '<a href="$1" style="color:#0B7A72;text-decoration:underline;">$1</a>', esc_html( $value ) );
}

/**
 * The HTML of a form email.
 *
 * @param string   $title  What the email is (its heading).
 * @param string   $intro  One line under the heading (who sent it, and when).
 * @param string[] $rows   Question => answer: the short answers, one row each.
 * @param string[] $blocks Label => text: longer text, each in its own box with its line breaks kept.
 * @param string[] $notes  Lines for the foot (the page it was sent from, the files attached).
 * @return string HTML.
 */
function crest_mail_html( $title, $intro, $rows, $blocks = array(), $notes = array() ) {
	$font = "font-family:'Segoe UI',Arial,Helvetica,sans-serif;";
	$h    = '<!DOCTYPE html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width"><title>' . esc_html( $title ) . '</title></head>';
	$h   .= '<body style="margin:0;padding:0;background:#F6F4EF;">';
	$h   .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#F6F4EF;"><tr><td align="center" style="padding:28px 16px;">';
	$h   .= '<table role="presentation" width="600" cellpadding="0" cellspacing="0" border="0" style="width:100%;max-width:600px;background:#FFFFFF;border-radius:14px;overflow:hidden;' . $font . '">';

	// the band: what the email is, who sent it
	$h .= '<tr><td style="background:#0E2A33;padding:26px 30px 24px;border-top:4px solid #00D1C1;">';
	$h .= '<p style="margin:0 0 10px;' . $font . 'font-size:11px;line-height:1.3;letter-spacing:2px;text-transform:uppercase;font-weight:700;color:#00D1C1;">Crest Cost Consultants</p>';
	$h .= '<h1 style="margin:0;' . $font . 'font-size:22px;line-height:1.25;font-weight:700;color:#FFFFFF;">' . esc_html( $title ) . '</h1>';
	if ( '' !== (string) $intro ) {
		$h .= '<p style="margin:10px 0 0;' . $font . 'font-size:14px;line-height:1.5;color:#B8C7CC;">' . esc_html( $intro ) . '</p>';
	}
	$h .= '</td></tr>';

	// the answers, one row each
	if ( $rows ) {
		$h .= '<tr><td style="padding:8px 30px 6px;"><table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0">';
		foreach ( $rows as $label => $value ) {
			$h .= '<tr>';
			$h .= '<td width="38%" valign="top" style="padding:13px 16px 13px 0;border-bottom:1px solid #E9E2D6;' . $font . 'font-size:13px;line-height:1.45;font-weight:700;color:#0B7A72;">' . esc_html( $label ) . '</td>';
			$h .= '<td valign="top" style="padding:13px 0;border-bottom:1px solid #E9E2D6;' . $font . 'font-size:15px;line-height:1.45;color:#0E2A33;">' . crest_mail_value( $value ) . '</td>';
			$h .= '</tr>';
		}
		$h .= '</table></td></tr>';
	}

	// longer text, each in its own box
	foreach ( $blocks as $label => $text ) {
		$text = trim( (string) $text );
		$h   .= '<tr><td style="padding:20px 30px 0;">';
		$h   .= '<p style="margin:0 0 8px;' . $font . 'font-size:13px;line-height:1.45;font-weight:700;color:#0B7A72;">' . esc_html( $label ) . '</p>';
		$h   .= '<div style="padding:14px 16px;border-radius:10px;background:#F6F4EF;' . $font . 'font-size:15px;line-height:1.6;color:#0E2A33;">' . ( '' !== $text ? nl2br( esc_html( $text ) ) : '-' ) . '</div>';
		$h   .= '</td></tr>';
	}

	// the foot
	$h .= '<tr><td style="padding:22px 30px 26px;">';
	foreach ( $notes as $note ) {
		$h .= '<p style="margin:0 0 5px;' . $font . 'font-size:13px;line-height:1.5;color:#4A5F66;">' . crest_mail_value( $note ) . '</p>';
	}
	$h .= '<p style="margin:' . ( $notes ? '12px' : '0' ) . ' 0 0;' . $font . 'font-size:12px;line-height:1.5;color:#869499;">Reply to this email to answer the sender.</p>';
	$h .= '</td></tr>';

	$h .= '</table></td></tr></table></body></html>';
	return $h;
}

/**
 * The headers for a form email sent by the theme's own forms: HTML, and replies going to the sender.
 *
 * @param string $reply_to The sender's email address.
 * @return string[]
 */
function crest_mail_headers( $reply_to ) {
	return array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $reply_to );
}

/**
 * The line under an email's heading: who sent it, and when (the site's time zone).
 *
 * @param string $name The sender's name.
 * @return string
 */
function crest_mail_intro( $name ) {
	return 'From ' . $name . ', sent ' . wp_date( 'j F Y \a\t H:i' );
}

/**
 * Contact Form 7: the booking form's and the Contact Us form's emails are laid out with crest_mail_html(), in place of the plain text
 * typed in the form's Mail tab (who it goes to, the subject, the Reply-To header and the attachments set there still apply). Without
 * this, the lines typed there run into one another wherever the email is shown as HTML. Only the first mail of each form (Mail, not
 * Mail (2)) is changed.
 *
 * @param array              $components  subject, sender, body, recipient, additional_headers, attachments.
 * @param WPCF7_ContactForm  $contact_form The form.
 * @param WPCF7_Mail         $mail         The mail being composed.
 * @return array
 */
function crest_cf7_mail( $components, $contact_form = null, $mail = null ) {
	$submission = class_exists( 'WPCF7_Submission' ) ? WPCF7_Submission::get_instance() : null;
	if ( ! $submission || ! $contact_form || ( $mail && method_exists( $mail, 'name' ) && 'mail' !== $mail->name() ) ) {
		return $components;
	}
	$title = $contact_form->title();
	$id    = $contact_form->id();
	$is    = function ( $form ) use ( $title, $id ) {
		return is_numeric( $form ) ? (int) $form === (int) $id : (string) $form === (string) $title;
	};
	$data = $submission->get_posted_data();
	$get  = function ( $key ) use ( $data ) {
		$value = isset( $data[ $key ] ) ? $data[ $key ] : '';
		if ( is_array( $value ) ) {
			$value = implode( ', ', $value );
		}
		return trim( (string) $value );
	};
	$page = (string) $submission->get_meta( 'url' );

	if ( $is( CREST_BOOKING_FORM ) ) {
		$files = method_exists( $submission, 'uploaded_files' ) ? $submission->uploaded_files() : array();
		$count = isset( $files['crest_files'] ) ? count( (array) $files['crest_files'] ) : 0;
		$body  = crest_mail_html(
			'Free Project Cost Review request',
			crest_mail_intro( $get( 'crest_name' ) ),
			array(
				'Full Name'                        => $get( 'crest_name' ),
				'Email'                            => $get( 'crest_email' ),
				'Phone'                            => $get( 'crest_phone' ),
				'What Do you Intend to Build?'     => $get( 'crest_build' ),
				'Where Do You Intend To Build it?' => $get( 'crest_location' ),
				'How is the Project Being Funded?' => $get( 'crest_funding' ),
				"What's the Intended Outcome?"     => $get( 'crest_outcome' ),
				'Who is the Target Audience?'      => $get( 'crest_audience' ),
				'Any Contractor Preference'        => $get( 'crest_contractor' ),
			),
			array( 'Additional Information' => $get( 'crest_message' ) ),
			array( 'Files attached: ' . $count, 'Sent from: ' . $page )
		);
	} elseif ( $is( CREST_CONTACT_FORM ) ) {
		$body = crest_mail_html(
			'Website message: ' . $get( 'crest_c_subject' ),
			crest_mail_intro( $get( 'crest_c_name' ) ),
			array(
				'Name'    => $get( 'crest_c_name' ),
				'Email'   => $get( 'crest_c_email' ),
				'Phone'   => $get( 'crest_c_phone' ),
				'Subject' => $get( 'crest_c_subject' ),
			),
			array( 'Message' => $get( 'crest_c_message' ) ),
			array( 'Sent from: ' . $page )
		);
	} else {
		return $components;
	}

	$components['body']               = $body;
	$components['additional_headers'] = trim( "Content-Type: text/html; charset=UTF-8\n" . (string) $components['additional_headers'] );
	return $components;
}
add_filter( 'wpcf7_mail_components', 'crest_cf7_mail', 10, 3 );

/**
 * Prints the booking form: the Contact Form 7 form titled CREST_BOOKING_FORM (its template is cf7/booking-form.txt), with the theme's
 * own form below as the stand-in when the plugin is off or the form is missing (that one is sent by crest_hero_form_send() below).
 * It shows in the hero ('hero'), again in "Planning a Project or Need Cost Clarity?" near the foot of the page ('ask'), and in the
 * pop-up that every "Book Free Project Cost Review" button opens ('pop'). The other copies get their own ids; with the stand-in form,
 * after sending, the message shows only on the copy that was sent (a pop-up request shows its message on the hero form).
 *
 * @param string $where hero | ask | pop
 */
function crest_hero_form( $where = 'hero' ) {
	$where  = in_array( $where, array( 'ask', 'ask2', 'pop' ), true ) ? $where : 'hero';
	$at     = isset( $_GET['crest_at'] ) && in_array( $_GET['crest_at'], array( 'ask', 'ask2' ), true ) ? sanitize_key( wp_unslash( $_GET['crest_at'] ) ) : 'hero';
	$status = $at === $where && isset( $_GET['crest_form'] ) ? sanitize_key( wp_unslash( $_GET['crest_form'] ) ) : '';
	$html   = crest_cf7( CREST_BOOKING_FORM, array( 'html_id' => 'crest-form', 'html_class' => 'ch-form', 'html_title' => 'Get A Free Cost Review & Custom Quote' ) );
	if ( '' === $html ) {   // Contact Form 7 is off or the form is missing: the theme's own form
		ob_start();
	$accept = '.' . str_replace( ',', ',.', CREST_FORM_FILE_TYPES );
	$req    = '<span class="ch-req" aria-hidden="true">*</span>';
	$text   = function ( $id, $name, $label, $extra = '', $wide = false ) use ( $req ) {
		echo '<p class="ch-field' . ( $wide ? ' ch-field--wide' : '' ) . '"><label for="' . esc_attr( $id ) . '">' . esc_html( $label ) . $req . '</label><input id="' . esc_attr( $id ) . '" type="text" name="' . esc_attr( $name ) . '" maxlength="200" required' . $extra . '></p>';
	};
	?>
	<form class="ch-form" id="crest-form" aria-labelledby="ch-offer-title" method="post" enctype="multipart/form-data" action="<?php echo esc_url( add_query_arg( 'action', 'crest_hero_form', admin_url( 'admin-post.php' ) ) ); ?>">
		<input type="hidden" name="action" value="crest_hero_form">
		<input type="hidden" name="crest_from" value="<?php echo esc_attr( $where ); ?>">
		<input type="hidden" name="crest_page" value="<?php echo esc_url( is_front_page() ? home_url( '/' ) : get_permalink() ); ?>">
		<?php if ( 'sent' === $status ) : ?>
			<p class="ch-form__note ch-form__note--ok" role="status">Thank you. We will be in touch shortly.</p>
		<?php elseif ( 'big' === $status ) : ?>
			<p class="ch-form__note ch-form__note--bad" role="alert">Your files are too large. Please upload up to <?php echo (int) CREST_FORM_MAX_FILES; ?> files, <?php echo (int) CREST_FORM_MAX_MB; ?> MB in total, or email them to us at <?php echo esc_html( antispambot( CREST_EMAIL ) ); ?>.</p>
		<?php elseif ( 'type' === $status ) : ?>
			<p class="ch-form__note ch-form__note--bad" role="alert">One of your files is a type we cannot accept. Please upload PDF, DWG, DXF, image, Word, Excel or ZIP files.</p>
		<?php elseif ( 'error' === $status ) : ?>
			<p class="ch-form__note ch-form__note--bad" role="alert">Your request could not be sent. Please call us on <?php echo esc_html( CREST_PHONE ); ?>.</p>
		<?php endif; ?>

		<!-- three steps of up to four fields, two per row; script.js shows one step at a time (without it, all show in one list) -->
		<div class="ch-steps">
			<div class="ch-step ch-form__grid">
				<?php $text( 'ch-name', 'crest_name', 'Full Name', ' autocomplete="name" placeholder="Your full name"' ); ?>
				<p class="ch-field"><label for="ch-email">Email<?php echo $req; ?></label><input id="ch-email" type="email" name="crest_email" autocomplete="email" placeholder="you@example.com" maxlength="100" required></p>
				<p class="ch-field"><label for="ch-phone">Phone<?php echo $req; ?></label><input id="ch-phone" type="tel" name="crest_phone" autocomplete="tel" placeholder="+254 7XX XXX XXX" maxlength="30" required></p>
				<?php $text( 'ch-build', 'crest_build', 'What Do you Intend to Build?', ' placeholder="e.g. a family home"' ); ?>
			</div>
			<div class="ch-step ch-form__grid">
				<?php
				$text( 'ch-location', 'crest_location', 'Where Do You Intend To Build it?', ' autocomplete="address-level2" placeholder="e.g. Kiambu, Nairobi"' );
				$text( 'ch-funding', 'crest_funding', 'How is the Project Being Funded?', ' placeholder="e.g. savings, bank loan"' );
				$text( 'ch-outcome', 'crest_outcome', "What's the Intended Outcome?", ' placeholder="e.g. to live in, to rent out"' );
				$text( 'ch-audience', 'crest_audience', 'Who is the Target Audience?', ' placeholder="e.g. my family, tenants"' );
				?>
			</div>
			<div class="ch-step ch-form__grid">
				<?php $text( 'ch-contractor', 'crest_contractor', 'Any Contractor Preference', ' placeholder="e.g. none yet"' ); ?>
				<p class="ch-field"><label for="ch-message">Additional Information (Optional)</label><textarea id="ch-message" name="crest_message" rows="1" maxlength="2000" placeholder="Anything else we should know"></textarea></p>
				<p class="ch-field ch-field--wide"><label for="ch-files">Upload Project Files (Optional)</label><input id="ch-files" type="file" name="crest_files[]" multiple accept="<?php echo esc_attr( $accept ); ?>" data-max-files="<?php echo (int) CREST_FORM_MAX_FILES; ?>" data-max-mb="<?php echo (int) CREST_FORM_MAX_MB; ?>" aria-describedby="ch-files-hint"><span class="ch-form__hint" id="ch-files-hint">PDF, DWG, DXF, images, Word, Excel or ZIP. Up to <?php echo (int) CREST_FORM_MAX_FILES; ?> files, <?php echo (int) CREST_FORM_MAX_MB; ?> MB in total.</span></p>
			</div>
		</div>

		<div class="ch-progress">
			<p class="ch-progress__count" aria-live="polite"><span class="ch-sr">Step </span><span class="ch-progress__now">1</span>/3</p>
			<span class="ch-progress__bar" aria-hidden="true"><i></i></span>
		</div>

		<!-- left empty by people; bots that fill it in are ignored -->
		<p class="ch-trap" aria-hidden="true"><label for="ch-website">Website</label><input id="ch-website" type="text" name="crest_website" tabindex="-1" autocomplete="off"></p>

		<div class="ch-nav">
			<button class="ch-back" type="button">Back</button>
			<button class="ch-form__btn ch-next" type="button">Next</button>
			<button class="ch-form__btn ch-submit" type="submit">Tell Me What My Project Will Cost</button>
		</div>
	</form>
	<?php
		$html = ob_get_clean();
	}
	if ( 'hero' !== $where ) {   // the other copies get their own ids
		$ids  = 'ask' === $where ? array( 'crest-ask-form', 'ca-offer-title', 'ca-' ) : ( 'ask2' === $where ? array( 'crest-ask2-form', 'ca2-offer-title', 'ca2-' ) : array( 'crest-pop-form', 'pp-offer-title', 'pp-' ) );
		$html = str_replace(
			array( 'id="crest-form"', 'aria-labelledby="ch-offer-title"', 'id="ch-', 'for="ch-', 'aria-describedby="ch-' ),
			array( 'id="' . $ids[0] . '"', 'aria-labelledby="' . $ids[1] . '"', 'id="' . $ids[2], 'for="' . $ids[2], 'aria-describedby="' . $ids[2] ),
			$html
		);
	}
	echo $html;
}

/**
 * Moves the hero form's uploaded files into a private temporary folder so they can be emailed.
 * They are never put anywhere the public can reach, and crest_hero_form_cleanup() deletes them once the email is sent.
 *
 * @param string $status Set to 'big', 'type' or 'error' when the files cannot be used.
 * @return string[]|false File paths (empty when nothing was uploaded), or false.
 */
function crest_hero_form_files( &$status ) {
	if ( empty( $_FILES['crest_files']['name'] ) || ! is_array( $_FILES['crest_files']['name'] ) ) {
		return array();
	}
	$files   = $_FILES['crest_files'];
	$allowed = explode( ',', CREST_FORM_FILE_TYPES );
	$paths   = array();
	$dir     = '';
	$total   = 0;
	$fail    = function ( $why ) use ( &$status, &$paths, &$dir ) {
		$status = $why;
		crest_hero_form_cleanup( $paths, $dir );
		return false;
	};

	foreach ( $files['name'] as $i => $name ) {
		$error = (int) $files['error'][ $i ];
		if ( UPLOAD_ERR_NO_FILE === $error ) {
			continue;
		}
		if ( UPLOAD_ERR_INI_SIZE === $error || UPLOAD_ERR_FORM_SIZE === $error ) {
			return $fail( 'big' );
		}
		if ( UPLOAD_ERR_OK !== $error || ! is_uploaded_file( $files['tmp_name'][ $i ] ) ) {
			return $fail( 'error' );
		}
		$ext = strtolower( pathinfo( $name, PATHINFO_EXTENSION ) );
		if ( ! in_array( $ext, $allowed, true ) ) {
			return $fail( 'type' );
		}
		$total += (int) $files['size'][ $i ];
		if ( count( $paths ) >= CREST_FORM_MAX_FILES || $total > CREST_FORM_MAX_MB * 1024 * 1024 ) {
			return $fail( 'big' );
		}
		if ( '' === $dir ) {
			$dir = trailingslashit( get_temp_dir() ) . 'crest-form-' . wp_generate_password( 16, false );
			if ( ! wp_mkdir_p( $dir ) ) {
				$dir = '';
				return $fail( 'error' );
			}
		}
		$safe = sanitize_file_name( $name );
		$dest = $dir . '/' . ( count( $paths ) + 1 ) . '-' . ( '' !== $safe ? $safe : 'file.' . $ext );
		if ( ! move_uploaded_file( $files['tmp_name'][ $i ], $dest ) ) {
			return $fail( 'error' );
		}
		$paths[] = $dest;
	}
	return $paths;
}

/**
 * Deletes the hero form's temporary files and their folder.
 *
 * @param string[] $paths File paths.
 * @param string   $dir   The folder, if known.
 */
function crest_hero_form_cleanup( $paths, $dir = '' ) {
	foreach ( $paths as $path ) {
		if ( is_file( $path ) ) {
			unlink( $path );
		}
	}
	if ( '' === $dir && $paths ) {
		$dir = dirname( $paths[0] );
	}
	if ( '' !== $dir && is_dir( $dir ) ) {
		rmdir( $dir );
	}
}

/**
 * Emails a hero form request (with any uploaded files attached) to CREST_EMAIL, then returns the visitor to the form, on the page it was sent from, with a message.
 * No nonce: this public form changes nothing on the site, and a cached page's expired nonce would lose real enquiries.
 */
function crest_hero_form_send() {
	$status = 'error';
	$files  = array();

	if ( empty( $_POST ) && ! empty( $_SERVER['CONTENT_LENGTH'] ) ) {
		$status = 'big'; // larger than the server accepts: the fields never arrive
	} else {
		$field = function ( $key ) {
			return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		};
		$answers = array(
			'Full Name'                        => $field( 'crest_name' ),
			'Email'                            => sanitize_email( $field( 'crest_email' ) ),
			'Phone'                            => $field( 'crest_phone' ),
			'What Do you Intend to Build?'     => $field( 'crest_build' ),
			'Where Do You Intend To Build it?' => $field( 'crest_location' ),
			'How is the Project Being Funded?' => $field( 'crest_funding' ),
			"What's the Intended Outcome?"     => $field( 'crest_outcome' ),
			'Who is the Target Audience?'      => $field( 'crest_audience' ),
			'Any Contractor Preference'        => $field( 'crest_contractor' ),
		);
		$message = isset( $_POST['crest_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crest_message'] ) ) : '';

		if ( '' !== $field( 'crest_website' ) ) {
			$status = 'sent'; // a bot: send nothing and give it no reason to try again
		} elseif ( ! in_array( '', $answers, true ) && is_email( $answers['Email'] ) ) {
			$files = crest_hero_form_files( $status );
			if ( false !== $files ) {
				$page   = isset( $_POST['crest_page'] ) ? esc_url_raw( wp_unslash( $_POST['crest_page'] ) ) : home_url( '/' );
				$body   = crest_mail_html(
					'Free Project Cost Review request',
					crest_mail_intro( $answers['Full Name'] ),
					$answers,
					array( 'Additional Information' => $message ),
					array( 'Files attached: ' . count( $files ), 'Sent from: ' . $page )
				);
				$sent   = wp_mail( CREST_EMAIL, 'Free Project Cost Review request from ' . $answers['Full Name'], $body, crest_mail_headers( $answers['Email'] ), $files );
				$status = $sent ? 'sent' : 'error';
			}
		}
	}

	crest_hero_form_cleanup( is_array( $files ) ? $files : array() );
	$ask = isset( $_POST['crest_from'] ) && in_array( $_POST['crest_from'], array( 'ask', 'ask2' ), true );
	$ask_at = $ask ? sanitize_key( wp_unslash( $_POST['crest_from'] ) ) : 'ask';
	$args = $ask ? array( 'crest_form' => $status, 'crest_at' => $ask_at ) : array( 'crest_form' => $status );
	$page = isset( $_POST['crest_page'] ) ? esc_url_raw( wp_unslash( $_POST['crest_page'] ) ) : '';
	$page = $page ? strtok( wp_validate_redirect( $page, home_url( '/' ) ), '?#' ) : home_url( '/' );   // back to the page the form was sent from (this site only)
	wp_safe_redirect( add_query_arg( $args, $page ) . ( $ask ? ( 'ask2' === $ask_at ? '#crest-ask2-form' : '#crest-ask-form' ) : '#crest-form' ) );
	exit;
}
add_action( 'admin_post_nopriv_crest_hero_form', 'crest_hero_form_send' );
add_action( 'admin_post_crest_hero_form', 'crest_hero_form_send' );

/**
 * Emails a message from the contact form on the Contact Us page ("Send Us a Message", #cu-message) to CREST_EMAIL, then returns the visitor to the
 * form with a message: sent, missing (a required field left empty: name, email, subject or message) or error. A field that only bots fill in is checked first.
 * No nonce, for the same reason as the booking form: a cached page's expired nonce would lose real enquiries.
 */
function crest_contact_form_send() {
	$field = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	};
	$name    = $field( 'crest_c_name' );
	$email   = sanitize_email( $field( 'crest_c_email' ) );
	$phone   = $field( 'crest_c_phone' );
	$subject = $field( 'crest_c_subject' );
	$message = isset( $_POST['crest_c_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crest_c_message'] ) ) : '';

	if ( '' !== $field( 'crest_website' ) ) {
		$status = 'sent'; // a bot: send nothing and give it no reason to try again
	} elseif ( '' === $name || ! is_email( $email ) || '' === $subject || '' === $message ) {
		$status = 'missing';
	} else {
		$page   = isset( $_POST['crest_page'] ) ? esc_url_raw( wp_unslash( $_POST['crest_page'] ) ) : home_url( '/contact-us/' );
		$body   = crest_mail_html(
			'Website message: ' . $subject,
			crest_mail_intro( $name ),
			array( 'Name' => $name, 'Email' => $email, 'Phone' => $phone, 'Subject' => $subject ),
			array( 'Message' => $message ),
			array( 'Sent from: ' . $page )
		);
		$sent   = wp_mail( CREST_EMAIL, $subject . ' - website message from ' . $name, $body, crest_mail_headers( $email ) );
		$status = $sent ? 'sent' : 'error';
	}

	$page = isset( $_POST['crest_page'] ) ? esc_url_raw( wp_unslash( $_POST['crest_page'] ) ) : '';
	$page = $page ? strtok( wp_validate_redirect( $page, home_url( '/contact-us/' ) ), '?#' ) : home_url( '/contact-us/' );   // back to the page the form was sent from (this site only)
	wp_safe_redirect( add_query_arg( 'crest_contact', $status, $page ) . '#cu-form' );
	exit;
}
add_action( 'admin_post_nopriv_crest_contact_form', 'crest_contact_form_send' );
add_action( 'admin_post_crest_contact_form', 'crest_contact_form_send' );

/**
 * CAREERS PAGE: the open roles, listed in "We're Currently Hiring for the Following Roles" and offered in the application form.
 * STAND-INS: replace these with the real roles (add or remove lines as needed).
 *
 * @return string[] Role titles.
 */
function crest_careers_roles() {
	return array(
		'Quantity Surveyor',
		'Assistant Quantity Surveyor',
		'Construction Project Manager',
		'Quantity Surveying Intern',
	);
}

/**
 * CAREERS PAGE: the choices for "Years of Experience" in the application form.
 *
 * @return string[] Choices.
 */
function crest_careers_years() {
	return array( 'Less than 1 year', '1–2 years', '3–5 years', '6–10 years', 'More than 10 years' );
}

/** Largest CV the application form accepts, in MB. */
define( 'CREST_CV_MAX_MB', 5 );

/**
 * CAREERS PAGE: sends the application form (careers.php, #cr-apply) to CREST_EMAIL, the CV attached.
 * The CV must be a PDF or Word file of up to CREST_CV_MAX_MB; it is stored only for the moment it takes to send, then deleted.
 * The visitor is sent back to the form with ?crest_apply=sent|missing|file|error.
 */
function crest_careers_form_send() {
	$field = function ( $key ) {
		return isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
	};
	$role     = $field( 'crest_a_role' );
	$name     = $field( 'crest_a_name' );
	$email    = sanitize_email( $field( 'crest_a_email' ) );
	$phone    = $field( 'crest_a_phone' );
	$location = $field( 'crest_a_location' );
	$years    = $field( 'crest_a_years' );
	$message  = isset( $_POST['crest_a_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['crest_a_message'] ) ) : '';
	$cv       = isset( $_FILES['crest_a_cv'] ) && is_array( $_FILES['crest_a_cv'] ) ? $_FILES['crest_a_cv'] : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput

	if ( '' !== $field( 'crest_website' ) ) {
		$status = 'sent'; // a bot: send nothing and give it no reason to try again
	} elseif ( ! in_array( $role, crest_careers_roles(), true ) || '' === $name || ! is_email( $email ) || '' === $phone || '' === $location
		|| ! in_array( $years, crest_careers_years(), true ) || ! $cv || UPLOAD_ERR_NO_FILE === (int) $cv['error'] ) {
		$status = 'missing';
	} else {
		$mimes = array(
			'pdf'  => 'application/pdf',
			'doc'  => 'application/msword',
			'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
		);
		$type  = wp_check_filetype_and_ext( $cv['tmp_name'], $cv['name'], $mimes );
		if ( UPLOAD_ERR_OK !== (int) $cv['error'] || (int) $cv['size'] > CREST_CV_MAX_MB * 1024 * 1024 || empty( $type['ext'] ) ) {
			$status = 'file';
		} else {
			require_once ABSPATH . 'wp-admin/includes/file.php';
			$cv['name'] = sanitize_file_name( 'CV-' . $name . '.' . $type['ext'] );
			$up         = wp_handle_upload( $cv, array( 'test_form' => false, 'mimes' => $mimes ) );
			if ( empty( $up['file'] ) || ! empty( $up['error'] ) ) {
				$status = 'file';
			} else {
				$body   = crest_mail_html(
					'Job application: ' . $role,
					crest_mail_intro( $name ),
					array( 'Role' => $role, 'Name' => $name, 'Email' => $email, 'Phone' => $phone, 'Location' => $location, 'Years of experience' => $years ),
					array( 'Tell us more' => $message ),
					array( 'The CV is attached.', 'Sent from: ' . home_url( '/careers/' ) )
				);
				$sent   = wp_mail( CREST_EMAIL, 'Job application: ' . $role . ' - ' . $name, $body, crest_mail_headers( $email ), array( $up['file'] ) );
				$status = $sent ? 'sent' : 'error';
				wp_delete_file( $up['file'] );
			}
		}
	}

	$page = isset( $_POST['crest_page'] ) ? esc_url_raw( wp_unslash( $_POST['crest_page'] ) ) : '';
	$page = $page ? strtok( wp_validate_redirect( $page, home_url( '/careers/' ) ), '?#' ) : home_url( '/careers/' );   // back to the page the form was sent from (this site only)
	wp_safe_redirect( add_query_arg( 'crest_apply', $status, $page ) . '#cr-apply' );
	exit;
}
add_action( 'admin_post_nopriv_crest_careers_form', 'crest_careers_form_send' );
add_action( 'admin_post_crest_careers_form', 'crest_careers_form_send' );

/**
 * Hero background photos, in the order they show. They cross-fade one to the next every 3 seconds (--slide-time in style.css);
 * the first loads with the page, the rest once the page has finished loading. One photo alone simply stays put.
 *
 * @return string[] Image URLs.
 */
function crest_hero_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		$base . 'Photo-showing-a-construction-project-manager-in-Kenya-explaing-a-beach-plot-blueprint-to-a-client.png',
		$base . 'Photo-of-a-Kenyan-quantity-surveyor-and-a-commercial-building-client-reviewing-plans-on-site.png',
		$base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png',
		$base . 'Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png',
		$base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png',
		$base . 'Photo-of-three-quantity-surveyors-in-Kenya-reviewing-building-blueprints.png',
		$base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png',
		$base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png',
		$base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png',
		$base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png',
	);
}

/**
 * Photos for the home page "Make the Project Make Sense" section.
 *
 * @return string[] Slot => image URL.
 */
function crest_intro_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'story' => $base . 'Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png', // beside the opening text
	);
}

/**
 * The photo beside the four "who it is for" paragraphs ("You may be a property developer...").
 *
 * @return string[] Slot => image URL.
 */
function crest_who_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'photo' => $base . 'Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png',
	);
}

/**
 * Photos for the home page "Who Understand Why Projects Fail" section.
 *
 * @return string[] Slot => image URL.
 */
function crest_how_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'problem' => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // beside the section title
		'close'   => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // beside "Our approach reflects..."
	);
}

/**
 * The silent background video behind the four mechanisms on the home page.
 * Upload a short MP4 or WebM file to the Media Library (ideally under 10 MB, 10-30 seconds, no sound needed) and paste its URL between the quotes,
 * for example: 'https://crestcostconsultants.com/wp-content/uploads/2026/11/site-video.mp4'
 * It plays muted, on a loop, with no controls, under a dark wash so the cards stay readable. Leave it empty for the plain dark band.
 * (YouTube is no longer used here: YouTube can show a "Sign in to confirm you're not a bot" notice inside the background.)
 *
 * @return string Video file URL, or '' for none.
 */
function crest_mechs_video() {
	$file = '';
	return preg_match( '~^https?://\S+\.(mp4|webm)(\?\S*)?$~i', $file ) ? $file : '';
}

/**
 * Photos for the home page "Services" section, one per service.
 * Currently re-using the slider photos - replace any URL with a better-matched photo.
 *
 * @return string[] Service => image URL.
 */
function crest_service_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/10/';
	return array(
		'feasibility' => $base . 'slide-2.jpg', // Project Feasibility & Cost Planning
		'boq'         => $base . 'slide-3.jpg', // Bills of Quantities & Cost Estimation
		'value'       => $base . 'slide-1.jpg', // Value Engineering & Cost Optimisation
		'procurement' => $base . 'slide-2.jpg', // Procurement & Tender Management
		'contract'    => $base . 'slide-3.jpg', // Contract Administration & Final Accounts
		'forensic'    => $base . 'slide-1.jpg', // Forensic Audit & Dispute Support
	);
}

/**
 * The two blanks in the free consultation offer on the home page.
 * 'reason' follows "For a limited time" (leave '' to leave it out), for example: 'while we open our new office'.
 * 'title'  follows "session with a" (leave '' to leave "with a ..." out), for example: 'chartered quantity surveyor'.
 *
 * @return string[] reason, title.
 */
function crest_consult_offer() {
	return array(
		'reason' => '',
		'title'  => '',
	);
}

/**
 * The photos beside the paragraphs in "Why Clients Trust Our Construction Project Management Services in Kenya".
 * They fade from one to the next every few seconds. Add or remove URLs to change them (two or more).
 * Currently re-using the slider photos - replace them with better-matched photos (site or team photos work best).
 *
 * @return string[] Image URLs.
 */
function crest_trust_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/10/';
	return array(
		$base . 'slide-2.jpg',
		$base . 'slide-1.jpg',
	);
}

/**
 * The photo beside each kind of client in "Looking for Quantity Surveyors in Kenya Who Understand Your Project...",
 * and beside "The Clients We Work Best With" at the end of it.
 *
 * @return string[] Client => image URL.
 */
function crest_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'developers'  => $base . 'Photo-showing-a-client-and-a-quantity-surveyor-before-and-after-the-construction-of-modern-apartments.png', // Property Developers
		'commercial'  => $base . 'Photo-showing-the-heros-journey-for-a-commercial-building-project.png', // Commercial & Business Property Owners
		'industrial'  => $base . 'Photo-showing-a-clients-journey-for-an-industrial-construction-project.png', // Industrial, Logistics & Technical Project Owners
		'investors'   => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Investors & Joint-Venture Developers
		'diaspora'    => $base . 'Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png', // Kenyans in the Diaspora
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors & Construction Businesses
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * "Areas We Serve" on the home page (after the kinds of clients we work with), laid out like WS Law's "Locations Served" section.
 * DRAFT: the wording, the towns and the countries below are a starting point - change any line to match where Crest actually works.
 * 'kenya' and 'abroad' are the tags in the left card; 'points' are the items on the right (icon => heading, words).
 *
 * @return array
 */
function crest_areas() {
	return array(
		'intro'        => 'We provide quantity surveying and construction project support across the <a href="https://crestcostconsultants.com/areas-we-serve/" style="color:#000000;text-decoration:underline;">areas we serve</a>, supporting property developers, project owners, investors, contractors and Kenyans building from abroad.',
		'kenya_head'   => 'Within Kenya',
		'kenya_text'   => 'We work with clients on projects across the country, including:',
		'kenya'        => array( 'Nairobi', 'Mombasa', 'Kisumu', 'Nakuru', 'Eldoret', 'Thika', 'Kiambu', 'Machakos', 'Kajiado', 'Nyeri', 'Meru', 'Naivasha', 'Nanyuki', 'Kitale', 'Kakamega', 'Kisii', 'Kericho', 'Malindi', 'Kilifi', 'Garissa' ),
		'abroad_head'  => 'Kenyans Building From Abroad',
		'abroad_text'  => 'We oversee projects in Kenya for clients living in:',
		'abroad'       => array( 'United States', 'Canada', 'United Kingdom', 'Germany', 'France', 'Rest of Europe', 'The Middle East', 'Australia' ),
		'points'       => array(
			'pin'   => array( 'Our Office in Nairobi', 'Visit us at ' . CREST_ADDRESS . ' to talk through your project in person.', CREST_MAP_URL ),
			'check' => array( 'Free Project Feasibility Consultation', 'Start with our free Project Feasibility Consultation for projects within Nairobi.' ),
			'video' => array( 'Virtual Consultations', 'Arrange a virtual consultation if you are outside Nairobi or living abroad.' ),
			'car'   => array( 'Meetings Outside Nairobi', 'Contact us to discuss a meeting outside Nairobi.' ),
		),
	);
}

/**
 * Solid icons for "Areas We Serve".
 *
 * @param string $name pin | globe | check | video | car
 * @return string SVG markup.
 */
function crest_area_icon( $name ) {
	$paths = array(
		'pin'   => '<path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7zm0 9.5A2.5 2.5 0 1 1 12 6.5a2.5 2.5 0 0 1 0 5z"/>',
		'globe' => '<path fill-rule="evenodd" d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm7.9 9h-3.4a15 15 0 0 0-1.6-6.3A8 8 0 0 1 19.9 11zM12 4.2c.9 1.1 2.3 3.4 2.5 6.8h-5c.2-3.4 1.6-5.7 2.5-6.8zM9.1 4.7A15 15 0 0 0 7.5 11H4.1a8 8 0 0 1 5-6.3zM4.1 13h3.4a15 15 0 0 0 1.6 6.3A8 8 0 0 1 4.1 13zm7.9 6.8c-.9-1.1-2.3-3.4-2.5-6.8h5c-.2 3.4-1.6 5.7-2.5 6.8zm2.9-.5a15 15 0 0 0 1.6-6.3h3.4a8 8 0 0 1-5 6.3z"/>',
		'check' => '<path d="M12 2a10 10 0 1 0 0 20 10 10 0 0 0 0-20zm-1.4 14.2L6.4 12l1.4-1.4 2.8 2.8 5.6-5.6 1.4 1.4z"/>',
		'video' => '<path d="M3 6a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v3.2l4-2.7v11l-4-2.7V18a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'car'   => '<path d="M5.5 5h13l2.5 6v8a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-1H7v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-8zm1.3 2-1.6 4h13.6l-1.6-4zM6.5 13.5a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3zm11 0a1.5 1.5 0 1 0 0 3 1.5 1.5 0 0 0 0-3z"/>',
	);
	return '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">' . $paths[ $name ] . '</svg>';
}

/**
 * The photo beside "Quantity Surveyors in Kenya Who Know What Your Win Looks Like".
 *
 * @return string Image URL.
 */
function crest_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-construction-project-manager-in-Kenya-walking-a-client-through-their-project.png';
}

/**
 * The photo beside the opening paragraphs of "Reputable Project Managers for Kenyans Building from Abroad" on the Diaspora page.
 *
 * @return string Image URL.
 */
function crest_diaspora_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png';
}

/**
 * The photo beside the closing paragraphs of "Quantity Surveyors for Kenyans Building from Abroad Who Understand How Projects Back Home
 * Go Wrong" on the Diaspora page.
 *
 * @return string Image URL.
 */
function crest_diaspora_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png';
}

/**
 * The photo beside each view in "Looking for a Project Manager in Kenya Who Protects Your Money While You Build from Abroad?"
 * on the Diaspora page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_diaspora_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'plot'     => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // You own a plot and have no plan yet
		'building' => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // You're already building and can't see the site
		'family'   => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // You're building with family
		'home'     => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png', // You're building a home to retire in or to rent out
		'wrong'    => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // Your project has already gone wrong
		'best'     => $base . 'Photo-of-a-construction-project-manager-in-Kenya-walking-a-client-through-their-project.png', // The clients we work best with
		'not'      => $base . 'Photo-of-three-quantity-surveyors-in-Kenya-reviewing-building-blueprints.png', // Who we're not for
	);
}

/**
 * The photo beside "Project Managers in Kenya Who Help You Finish the House You Planned, Without the Sleepless Nights" on the Diaspora page.
 *
 * @return string Image URL.
 */
function crest_diaspora_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png';
}

/**
 * The photo beside the opening paragraphs of "Reputable Project Managers in Kenya for Developers" on the Developers page.
 *
 * @return string Image URL.
 */
function crest_developers_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-client-and-a-quantity-surveyor-before-and-after-the-construction-of-modern-apartments.png';
}

/**
 * The photo beside the closing paragraphs of "Quantity Surveyors in Kenya Who Know Why Developments Stall" on the Developers page.
 *
 * @return string Image URL.
 */
function crest_developers_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png';
}

/**
 * The photo beside each view in "Quantity Surveyors in Kenya for Developers Who Can't Afford a Cost Surprise" on the Developers page.
 * Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_developers_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'land'     => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // You're about to buy land or commit capital
		'midbuild' => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // You're mid-build, with a bank and off-plan buyers watching
		'jv'       => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // You're a joint-venture developer, or you're raising investors
		'drift'    => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // Your build is drifting
		'best'     => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // Who we work best with
	);
}

/**
 * The photo beside the points in "Project Managers in Kenya Who Help Developers Finish with Their Margin Intact" on the Developers page.
 *
 * @return string Image URL.
 */
function crest_developers_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png';
}

/**
 * The photo beside the opening paragraphs of "Project Managers in Kenya for Contractors Whose Margin Depends on the Numbers" on the
 * Contractors page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_contractors_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png';
}

/**
 * The photo beside the closing paragraphs of "Quantity Surveyors in Kenya Who Know Where Contractors Lose Margin" on the Contractors page.
 *
 * @return string Image URL.
 */
function crest_contractors_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png';
}

/**
 * The photo beside each view in "Quantity Surveyors in Kenya for Contractors Whose Margin Is on the Line" on the Contractors page.
 * Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_contractors_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'tender'      => $base . 'Photo-of-three-quantity-surveyors-in-Kenya-reviewing-building-blueprints.png', // You're pricing a tender
		'midcontract' => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // You're mid-contract and the valuations don't match the site
		'government'  => $base . 'Photo-showing-the-heros-journey-for-a-commercial-building-project.png', // You build for government and payment is slow
		'final'       => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png', // Your final account won't close
		'specialist'  => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // You're a specialist or subcontractor
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The contractors we work best with
		'not'         => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // Who we're not for
	);
}

/**
 * The photo beside the points in "Construction Project Managers in Kenya Who Help Contractors Finish with Their Margin Intact" on the
 * Contractors page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_contractors_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the opening paragraphs of "Construction Project Managers for Commercial Buildings in Kenya" on the Commercial Buildings
 * page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_commercial_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-commercial-building-project.png';
}

/**
 * The photo beside the closing paragraphs of "Quantity Survey Firm for Commercial Buildings in Kenya Which Knows Why Commercial Builds
 * Miss Their Numbers" on the Commercial Buildings page.
 *
 * @return string Image URL.
 */
function crest_commercial_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-Kenyan-quantity-surveyor-and-a-commercial-building-client-reviewing-plans-on-site.png';
}

/**
 * The photo beside each view in "Quantity Survey Firm for Commercial Building Owners in Kenya Whose Return Has No Room for a Surprise" on
 * the Commercial Buildings page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_commercial_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'let'         => $base . 'Photo-showing-a-property-developers-heros-journey-from-bare-plot-to-a-comemrcial-suite.png', // You're building offices or retail space to let
		'own'         => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // You're building premises for your own business
		'hospitality' => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png', // You're opening a hotel, restaurant or other hospitality space
		'fitout'      => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // You're fitting out or renovating a space
		'upgrade'     => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // You're upgrading an older building to compete
		'drift'       => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Your build is drifting
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The commercial clients we work best with
		'not'         => $base . 'Photo-of-three-quantity-surveyors-in-Kenya-reviewing-building-blueprints.png', // Who we're not for
	);
}

/**
 * The photo beside the points in "Quantity Survey Firm for Commercial Buildings in Kenya Which Helps Owners Open on Plan" on the
 * Commercial Buildings page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_commercial_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Residential Home Builders in Kenya Who Can't Afford a Surprise" on
 * the Residential page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_residential_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Residential Home Builders in Kenya Who Understand Why
 * Home Builds Go Over Budget" on the Residential page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_residential_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Your Home and Protect Your Savings?" on the
 * Residential page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_residential_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'first'      => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // First-Time Home Builders
		'family'     => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // Family Homes and Mansions
		'rent'       => $base . 'Photo-showing-a-client-and-a-quantity-surveyor-before-and-after-the-construction-of-modern-apartments.png', // Homes Built to Rent
		'renovation' => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // Renovations and Extensions
		'relative'   => $base . 'Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png', // Homes Built Through a Relative or Agent
		'best'       => $base . 'Photo-of-a-construction-project-manager-in-Kenya-walking-a-client-through-their-project.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Quantity Surveyors in Kenya Who Know What Your Win Looks Like" on the Residential page.
 * Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_residential_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Industrial Projects in Kenya Where Capex Has to Be Defended" on
 * the Industrial page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_industrial_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Industrial Projects in Kenya Who Understand Why Projects
 * Overrun" on the Industrial page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_industrial_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png';
}

/**
 * The photo beside each view in "Looking for Construction Project Managers in Kenya Who Understand Your Facility and Protect Your
 * Capital?" on the Industrial page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_industrial_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'manufacturers' => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // Manufacturers and Processors
		'logistics'     => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Warehouse and Logistics Developers
		'datacentre'    => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Data Centre, Telecommunications and Broadcast Owners and Investors
		'power'         => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Power Plant and Technical Facilities
		'sez'           => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // SEZ Operators and Tenants
		'midbuild'      => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'contractors'   => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors and Specialists on Technical Projects
		'best'          => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Quantity Surveyors in Kenya Who Know What Your Win Looks Like When the Board Asks" on the
 * Industrial page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_industrial_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for People Building a House in Kenya with Money They Can't Afford to
 * Lose" on the Housing page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_housing_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for People Building a House in Kenya Who Know Why House
 * Builds Go Over Budget" on the Housing page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_housing_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png';
}

/**
 * The photo beside each view in "Construction Project Managers in Kenya for People Building the Biggest Purchase of Their Lives" on the
 * Housing page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_housing_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'plot'     => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // You own a plot and have no plan yet
		'quote'    => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // You're holding a quote and can't tell if it's fair
		'midbuild' => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // You're mid-build and the last payment request felt wrong
		'family'   => $base . 'Photo-showing-a-typical-before-and-after-of-a-client-during-a-construction-project.png', // You're building with a spouse or siblings
		'retire'   => $base . 'Photo-showing-a-client-and-a-quantity-surveyor-before-and-after-the-construction-of-modern-apartments.png', // You're building to retire in or to rent out
		'wrong'    => $base . 'Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png', // Your build has already gone wrong
		'best'     => $base . 'Photo-of-a-construction-project-manager-in-Kenya-walking-a-client-through-their-project.png', // The homeowners we work best with
		'notfor'   => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Who we're not for
	);
}

/**
 * The photo beside the lines of "Construction Project Managers in Kenya Who Help You Finish the House You Planned" on the Housing page.
 * Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_housing_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Healthcare Facilities in Kenya Which Can't Afford a Building That
 * Can't Open" on the Healthcare page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_healthcare_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Healthcare Facilities in Kenya Who Know Why Hospital and
 * Clinic Builds Miss Their Numbers" on the Healthcare page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_healthcare_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-Kenyan-quantity-surveyor-and-a-commercial-building-client-reviewing-plans-on-site.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Your Healthcare Facility and Protect Your Capital?"
 * on the Healthcare page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_healthcare_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'syndicates'  => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // Doctor-Investor Syndicates
		'boards'      => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Hospital Groups and Institutional Boards
		'centres'     => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Day-Surgery, Diagnostic and Specialist Centres
		'beyond'      => $base . 'Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png', // Owners Expanding Beyond Nairobi
		'midbuild'    => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors and Specialists on Health Projects
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Quantity Surveyors in Kenya Who Know What Your Win Looks Like When the Doors Open" on the
 * Healthcare page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_healthcare_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Hospitality Facilities in Kenya Where Opening Day Is Revenue" on
 * the Hospitality page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_hospitality_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-heros-journey-for-a-commercial-building-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Hospitality Facilities in Kenya Who Understand Why
 * Hospitality Projects Overrun" on the Hospitality page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_hospitality_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png';
}

/**
 * The photo beside each view in "Looking for Construction Project Managers in Kenya Who Understand Your Facility and Protect Your
 * Capital?" on the Hospitality page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_hospitality_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'developers'  => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Hotel, Lodge and Resort Developers
		'funds'       => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // Institutional Funds and Investors
		'diaspora'    => $base . 'Photo-showing-a-construction-journey-from-idea-to-completion-while-viewing-remotely.png', // Diaspora and Family-Office Owners
		'groups'      => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Regional Hotel Groups
		'serviced'    => $base . 'Photo-showing-a-client-and-a-quantity-surveyor-before-and-after-the-construction-of-modern-apartments.png', // Serviced Apartments and Mixed-Use Owners
		'midbuild'    => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors and Specialists on Hospitality Projects
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Construction Project Managers in Kenya Who Know What Your Win Looks Like on Opening Day" on the
 * Hospitality page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_hospitality_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Education Institutions in Kenya Where the Fee Cycle Decides the
 * Budget" on the Education page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_education_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-construction-journey-from-project-inception-to-completion.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Education Institutions in Kenya Who Understand Why
 * School Projects Overrun" on the Education page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_education_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Your School and Protect Your Capital?" on the
 * Education page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_education_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'private'     => $base . 'Photo-of-a-construction-client-being-walked-through-the-development-plan-in-an-office.png', // Private School Owners and Directors
		'trusts'      => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Trusts and Boards of Trustees
		'colleges'    => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Colleges and Universities
		'labs'        => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Schools Adding Labs, ICT Rooms and Boarding
		'soil'        => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // Schools Building on Black Cotton Soil
		'midbuild'    => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors on School Projects
		'best'        => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Quantity Surveyors in Kenya Who Know What Your Win Looks Like on Opening Day" on the Education
 * page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_education_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Power Projects in Kenya Where a Missed Commissioning Date Costs
 * Millions" on the Energy page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_energy_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Energy Projects in Kenya Who Understand Why Energy
 * Projects Overrun" on the Energy page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_energy_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Your Energy Project and Protect Your Capital?"
 * on the Energy page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_energy_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'ipp'        => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Independent Power Producers and Private Developers
		'utilities'  => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Utilities and Public-Sector Project Teams
		'renewables' => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // Solar, Wind and Geothermal Developers
		'storage'    => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // Battery Storage, Substation and Grid Projects
		'midbuild'   => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'epc'        => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // EPC and Specialist Contractors
		'best'       => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Quantity Surveyors in Kenya Who Know What Your Win Looks Like on Commissioning Day" on the Energy
 * page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_energy_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Large Civil Projects in Kenya Where One Variation Can Move the
 * Budget by Millions" on the Infrastructure page. Chosen from the photos already on the site - replace the file name with a better-matched
 * photo.
 *
 * @return string Image URL.
 */
function crest_infrastructure_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Infrastructure Projects in Kenya Who Understand Why
 * Infrastructure Projects Overrun" on the Infrastructure page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_infrastructure_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png';
}

/**
 * The photo beside each view in "Looking for Audit-Ready Construction Project Managers in Kenya Who Understand Your Project and Protect
 * Your Capital?" on the Infrastructure page. Chosen from the photos already on the site - replace any file name with a better-matched
 * photo.
 *
 * @return string[] View => image URL.
 */
function crest_infrastructure_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'ppp'         => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Private and PPP Infrastructure Developers
		'nodes'       => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // Mixed-Use Node and Estate Developers
		'county'      => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // County and Public-Sector Project Teams
		'lenders'     => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // Lenders and Funds
		'midbuild'    => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Owners Already Mid-Build
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Contractors on Civil Projects
		'best'        => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // The Clients We Work Best With
	);
}

/**
 * The photo beside the paragraphs of "Construction Project Managers in Kenya Who Know What Your Win Looks Like on Handover Day" on the
 * Infrastructure page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_infrastructure_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Refurbishments in Kenya Where a Late Opening Costs You Rent and
 * Clients" on the Fit-outs page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_fit_outs_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Fit-Out Projects in Kenya Kenya Who Know Why
 * Refurbishments Overrun" on the Fit-outs page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_fit_outs_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png';
}

/**
 * The photo beside each view in "Construction Project Managers in Kenya for Fit-Outs Where Every Shilling Has to Show" on the Fit-outs
 * page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_fit_outs_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'lease'    => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // You're about to sign a lease
		'lumpsum'  => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // You're holding a lump-sum quote you can't judge
		'extras'   => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // The walls are open and the extras are arriving
		'opening'  => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // You're opening on a date
		'landlord' => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // You're a landlord upgrading older space
		'wrong'    => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Your fit-out has already gone wrong
		'best'     => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // The clients we work best with
		'notfor'   => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Who we're not for
	);
}

/**
 * The photo beside the five lines of "Settled-Mind Quantity Surveyors in Kenya Who Help You Open on Plan" on the Fit-outs page. Replace
 * the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_fit_outs_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Religious Institutions in Kenya Where Every Shilling Has a
 * Purpose" on the Religious Institutions page. Chosen from the photos already on the site - replace the file name with a better-matched
 * photo.
 *
 * @return string Image URL.
 */
function crest_religious_institutions_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png';
}

/**
 * The photo beside the closing paragraphs of "Construction Project Managers for Religious Institutions in Kenya Entrusted With
 * Congregational and Donor Funds" on the Religious Institutions page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_religious_institutions_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Religious Construction and Protect Your Building
 * Funds?" on the Religious Institutions page. Chosen from the photos already on the site - replace any file name with a better-matched
 * photo.
 *
 * @return string[] View => image URL.
 */
function crest_religious_institutions_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'churches' => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // Churches, Mosques & Ministries
		'dioceses' => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Dioceses, Denominations & Religious Governing Bodies
		'phases'   => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // Religious Institutions Building in Phases
		'schools'  => $base . 'Photo-showing-a-clients-journey-for-an-industrial-construction-project.png', // Faith-Based Schools, Hospitals & Community Facilities
		'trustees' => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // Trustees, Finance Committees & Building Fund Administrators
		'overruns' => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Religious Institutions Facing Cost Overruns or Disputes
		'best'     => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // The Institutions We Work Best With
	);
}

/**
 * The photo beside the six paragraphs of "Quantity Surveyors Who Help Religious Institutions in Kenya Build With Confidence" on the
 * Religious Institutions page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_religious_institutions_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * The photo beside the opening paragraphs of "Quantity Survey Firm for Maritime Projects in Kenya Where a Late Berth Costs Money" on the
 * Ports & Maritime page. Chosen from the photos already on the site - replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_ports_maritime_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-showing-a-clients-journey-for-an-industrial-construction-project.png';
}

/**
 * The photo beside the closing paragraphs of "Interface-Aware Construction Project Managers for Ports in Kenya Under Board and Lender
 * Scrutiny" on the Ports & Maritime page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_ports_maritime_close_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png';
}

/**
 * The photo beside each view in "Looking for Quantity Surveyors in Kenya Who Understand Ports and Maritime Projects and Protect Your
 * Capital?" on the Ports & Maritime page. Chosen from the photos already on the site - replace any file name with a better-matched photo.
 *
 * @return string[] View => image URL.
 */
function crest_ports_maritime_fit_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'authorities' => $base . 'Photo-of-three-construction-project-managers-in-Kenya-reviewing-industrial-bulding-plans-on-site.png', // Port Authorities & Terminal Operators
		'ppp'         => $base . 'Photo-of-a-quantity-surveyor-in-Kenya-walking-a-client-through-their-project-cost.png', // PPP Developers, Concessionaires & Investors
		'fishing'     => $base . 'Photo-showing-a-man-looking-a-bare-piece-of-land-while-holding-a-development-plan.png', // Fishing Ports, Jetties & Maritime-Logistics Developers
		'adjacent'    => $base . 'Photo-showing-the-before-and-after-of-a-vacant-plot-to-vibrant-development-project.png', // Port-Adjacent Industrial Investors & Operators
		'contractors' => $base . 'Photo-showing-the-heros-journey-for-a-contractor-and-construction-business.png', // Marine & Civil Contractors
		'consultants' => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png', // Consultants & Transaction Advisers
		'overruns'    => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png', // Owners Facing Overruns or Disputes
		'best'        => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-and-a-client-on-a-construction-site.png', // The Organisations We Work Best With
	);
}

/**
 * The photo beside the five paragraphs of "Construction Project Managers in Kenya Who Help Port & Maritime Projects Stay Financially
 * Accountable" on the Ports & Maritime page. Replace the file name with a better-matched photo.
 *
 * @return string Image URL.
 */
function crest_ports_maritime_win_image() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * Photos on the Our Story page: 'began' sits beside "Where We Began". Replace the file name with a better-matched photo
 * (a photo of the founder on site would suit it best).
 *
 * @return string[] Slot => image URL.
 */
function crest_our_story_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'began' => $base . 'Photo-of-a-Kenyan-quantity-surveyor-and-a-commercial-building-client-reviewing-plans-on-site.png',
	);
}

/**
 * Photos on the Areas We Serve page: 'need' sits beside "Do You Need Quantity Surveyors and Project Managers in Kenya?".
 * Replace the file name with a better-matched photo.
 *
 * @return string[] Slot => image URL.
 */
function crest_areas_page_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'need' => $base . 'Photo-of-two-construction-project-managers-in-Kenya-on-site-reviewing-blueprints.png',
	);
}

/**
 * Photos on the About Us page: 'concept' sits beside "Quantity Surveyors and Project Managers in Kenya, Supporting Your Projects from
 * Concept to Completion"; 'team' beside "Our Quantity Surveying and Project Management Team in Kenya" (a photo of the real team would
 * suit it best). Replace a file name with a better-matched photo.
 *
 * @return string[] Slot => image URL.
 */
function crest_about_images() {
	$base = 'https://crestcostconsultants.com/wp-content/uploads/2026/11/';
	return array(
		'concept' => $base . 'Photo-showing-a-construction-project-manager-in-Kenya-explaing-a-beach-plot-blueprint-to-a-client.png',
		'team'    => $base . 'Photo-of-a-group-of-quantity-serveyors-in-Kenya-collaborating-on-a-building-design.png',
	);
}

/**
 * The faint photo behind "Project Managers in Kenya Who Know What Each Project Means for You".
 * It sits under a white wash, so only a soft impression shows.
 *
 * @return string Image URL.
 */
function crest_founder_bg() {
	return 'https://crestcostconsultants.com/wp-content/uploads/2026/11/Photo-of-a-quantity-surveyor-in-Kenya-and-a-client-inspecting-a-complete.png';
}

/**
 * "Results at a Glance": the five groups of figures, word for word from "Crest Cost Consultants Results Banners.pdf".
 * Each group shows just before one of the home page's calls to action (crest_results() in front.php).
 * 'lead' is the large figure above the grid (or none); 'items' are figure => words; 'note' is the small print under the grid.
 *
 * @return array[] Group number => { name, lead, items, note }.
 */
function crest_results_data() {
	return array(
		1 => array(
			'name'  => 'Cost & Value: Feasibility to Tender',
			'lead'  => array( '7%', 'saved in overall project costs when engaged from the start' ),
			'items' => array(
				array( '75%', 'of projects start before design freeze' ),
				array( '5%–10%', 'final account vs preliminary budget †' ),
				array( '5%–8%', 'tender prices vs pre-tender cost plan' ),
				array( '6%–10%', 'CAPEX saved via value engineering' ),
				array( '4%–7%', 'redundant scope removed before tender' ),
				array( '20%–30%', 'shorter lead times with vetted local specs' ),
			),

		),
		2 => array(
			'name'  => 'Procurement & Contractor Selection',
			'lead'  => array(),
			'items' => array(
				array( '3–4 weeks', 'faster contractor appointment (tender cycles cut 25%–35%)' ),
				array( '8%–12%', 'of tendered items flagged as mispriced' ),
				array( '6%–10%', 'negotiated off initial tenders, full spec kept' ),
				array( '4–6 bids', 'vetted per tender, with a 20%–35% price spread' ),
				array( '40%–50%', 'of bidders filtered out by due diligence' ),
				array( '100%', 'of advance payments bank-guaranteed' ),
			),
			'note'  => '',
		),
		3 => array(
			'name'  => 'Construction Phase Control',
			'lead'  => array( '25%–40%', 'cut from unsubstantiated variation, disruption and prolongation claims' ),
			'items' => array(
				array( '3%–5%', 'non-client variations held to contract sum, 95%+ approved before work' ),
				array( '0.5%–1%', 'saved by remeasurement and provisional sum audits' ),
				array( '3%–5%', 'overstated claims corrected before payment' ),
				array( '5%–8%', 'cash-flow forecast variance vs certified spend' ),
				array( '50%–70%', 'of contingency preserved and returned unspent' ),
				array( '2–4 audits', 'per month, reports within 3 working days' ),
			),
			'note'  => '',
		),
		4 => array(
			'name'  => 'Final Account & Close-Out',
			'lead'  => array(),
			'items' => array(
				array( '60–90 days', 'to agree final account after completion ‡' ),
				array( '95%+', 'of projects closed without arbitration or litigation' ),
				array( '90%+', 'of retention released on schedule' ),
			),
			'note'  => '‡ Contingent on timely contractor claim/record submission and client sign-off.',
		),
		5 => array(
			'name'  => 'Assurance & Protection',
			'lead'  => array( '85%–90%', 'of projects completed within approved budget §, vs typical industry overruns of 10%–20%' ),
			'items' => array(
				array( '6%–10%', 'of material escalation exposure mitigated' ),
				array( '100%', 'led by a BORAQS-registered QS (Cap 525)' ),
				array( 'PI Insured', 'Professional Indemnity cover plus strict contract controls' ),
			),
			'note'  => '§ Adjusted for authorized client scope changes.',
		),
	);
}

/**
 * Prints one group of "Results at a Glance" figures: a small label, the group's name, the large figure (if any),
 * the other figures in a grid with fine lines between them, then the small print.
 *
 * @param int    $n    Group number from crest_results_data().
 * @param string $tone white | paper | deep (a full-width band).
 * @param string $tag  Heading tag: h2 between sections, h3 inside one.
 */
function crest_results( $n, $tone = 'white', $tag = 'h2' ) {
	$all = crest_results_data();
	if ( empty( $all[ $n ] ) ) {
		return;
	}
	$g   = $all[ $n ];
	$id  = 'crest-results-' . (int) $n;
	$tag = 'h3' === $tag ? 'h3' : 'h2';
	$fig = function ( $s ) {   // a number followed by a word: the word sits smaller beside the number
		if ( preg_match( '/^([0-9][0-9.,%+–-]*)\s+(.+)$/u', $s, $m ) ) {
			return esc_html( $m[1] ) . ' <span class="cr-res__unit">' . esc_html( $m[2] ) . '</span>';
		}
		return esc_html( $s );
	};
	$txt = function ( $s ) {   // the footnote marks stay on the line with the word before them
		$s = str_replace( array( ' †', ' ‡', ' §' ), array( '&nbsp;†', '&nbsp;‡', '&nbsp;§' ), esc_html( $s ) );
		return preg_replace( '/(\S+[-–]\S+)/u', '<span class="cr-res__nw">$1</span>', $s );   // a hyphenated word or a range (20%–35%) never splits at its dash
	};
	echo '<section class="cr-res cr-res--' . esc_attr( $tone ) . '" id="' . $id . '" aria-labelledby="' . $id . '-title"><div class="cr-res__in">';
	echo '<div class="cr-res__head"><p class="cr-res__label">Results at a Glance</p><' . $tag . ' class="cr-res__title" id="' . $id . '-title">' . esc_html( $g['name'] ) . '</' . $tag . '></div>';
	if ( $g['lead'] ) {
		echo '<p class="cr-res__lead"><strong class="cr-res__big">' . esc_html( $g['lead'][0] ) . '</strong><span class="cr-res__cap">' . $txt( $g['lead'][1] ) . '</span></p>';
	}
	echo '<ul class="cr-res__grid cr-res__grid--' . count( $g['items'] ) . '">';
	foreach ( $g['items'] as $item ) {
		echo '<li><strong class="cr-res__fig">' . $fig( $item[0] ) . '</strong><span class="cr-res__txt">' . $txt( $item[1] ) . '</span></li>';
	}
	echo '</ul>';
	if ( ! empty( $g['note'] ) ) {   // a group with no small print simply has none
		echo '<p class="cr-res__note">' . esc_html( $g['note'] ) . '</p>';
	}
	echo '</div></section>';
}

/**
 * Prints a call to action for the home page, with the same words and buttons as the others on the page, in one of three looks:
 * 'band'  - a full-width Teal Dark band, the words on the left and the buttons on the right (above "What Makes Crest Cost Consultants Different?")
 * 'card'  - a centred Deep card, the same design as the one above "You may be a property developer..." (above "Areas Served by Our Quantity Surveyors in Kenya")
 * 'line'  - a quiet Paper card, the words on the left and the buttons on the right (above "And What If Things Still Go Wrong?")
 *
 * @param string $look     band | card | line
 * @param string $hire_url Where "Hire Us" goes (an email to CREST_EMAIL unless given); '' leaves the Hire Us button out (the Contact Us page).
 */
function crest_cta( $look, $hire_url = null ) {
	if ( null === $hire_url ) {
		$hire_url = 'mailto:' . CREST_EMAIL;   // every Hire Us button opens an email to us
	}
	$tick    = '<span class="cc-cta__tick" aria-hidden="true"><svg viewBox="0 0 24 24" focusable="false"><polygon points="2,12.5 5.5,9 10,13.5 18.5,5 22,8.5 10,20.5"/></svg></span>';
	$copy    = '<div class="cc-cta__copy"><p class="cc-cta__title">Get A Free Cost Review &amp; Custom Quote</p><ul class="cc-cta__points"><li>' . $tick . '<span>Free Consultation with a technical expert</span></li><li>' . $tick . '<span>Early-stage estimate showing costs</span></li></ul></div>';
	$hire    = '' !== $hire_url ? '<a class="cc-cta__btn cc-cta__btn--ghost" href="' . esc_url( $hire_url ) . '">Hire Us</a>' : '';
	$actions = '<div class="cc-cta__actions"><a class="cc-cta__btn" href="#crest-form">Book Free Project Cost Review</a>' . $hire . '</div>';
	if ( 'card' === $look ) {
		echo '<div class="cc-cta cc-cta--card"><div class="cc-cta__card">' . $copy . $actions . '</div></div>';
		return;
	}
	echo '<div class="cc-cta cc-cta--' . ( 'line' === $look ? 'line' : 'band' ) . '"><div class="cc-cta__in">' . $copy . $actions . '</div></div>';
}
