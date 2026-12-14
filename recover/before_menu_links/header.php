<?php
/**
 * Site header (replaces Hello Elementor's header on every page).
 * Menu, logo and contact details are set in functions.php (crest_menu(), CREST_LOGO, CREST_PHONE, CREST_EMAIL, CREST_ADDRESS).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_pin     = crest_icon( 'pin', 'hd-pin' );
$crest_phone   = crest_icon( 'phone', 'hd-ico' );
$crest_mail    = crest_icon( 'mail', 'hd-ico' );
$crest_tel     = preg_replace( '/[^0-9+]/', '', CREST_PHONE );
ob_start();
echo '<li class="hd-top__lang"><span>' . crest_icon( 'globe', 'hd-ico' ) . 'Full Support for Non-English Speakers</span></li>';
if ( CREST_PHONE ) {
	echo '<li><a href="tel:' . esc_attr( $crest_tel ) . '">' . $crest_phone . esc_html( CREST_PHONE ) . '</a></li>';
}
if ( CREST_EMAIL ) {
	echo '<li><a href="mailto:' . antispambot( CREST_EMAIL ) . '">' . $crest_mail . antispambot( CREST_EMAIL ) . '</a></li>';
}
$crest_contact = ob_get_clean();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0E2A33">
	<!-- dark before the stylesheet arrives, so a refresh never flashes white -->
	<style>html,body.home{background:#0E2A33}html.crest-restoring body{visibility:hidden}</style>
	<?php /* A refresh returns to the same spot: this runs first, and the page stays hidden until it is in place, so the hero never flashes. */ ?>
	<script data-no-optimize="1" data-no-defer="1" data-cfasync="false">
	(function () {
		var store, key = 'crest-scroll:' + location.pathname, root = document.documentElement;
		try { store = window.sessionStorage; store.getItem(key); } catch (e) { return; }
		if (!('scrollRestoration' in history)) return;
		history.scrollRestoration = 'manual';
		var restoring = false, wait = 0;
		function save() { if (!restoring) { try { store.setItem(key, String(Math.round(window.pageYOffset))); } catch (e) {} } }
		window.addEventListener('scroll', function () { clearTimeout(wait); wait = setTimeout(save, 150); }, { passive: true });
		window.addEventListener('pagehide', save);
		var nav = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
		var y = nav && (nav.type === 'reload' || nav.type === 'back_forward') ? parseInt(store.getItem(key), 10) : 0;
		if (!(y > 0)) return;
		restoring = true;
		root.classList.add('crest-restoring');
		root.style.scrollBehavior = 'auto';
		var start = Date.now(), frames = 0;
		function show() { root.classList.remove('crest-restoring'); }
		function end() { if (restoring) { restoring = false; show(); root.style.scrollBehavior = ''; } }
		['wheel', 'touchstart', 'keydown', 'mousedown'].forEach(function (name) { window.addEventListener(name, end, { passive: true, once: true }); });
		window.addEventListener('load', function () { setTimeout(end, 800); });   /* the page has settled: hand over */
		setTimeout(end, 20000);   /* never hold on longer than this */
		(function tick() {
			if (!restoring) return;
			window.scrollTo(0, y);
			if (document.readyState !== 'loading' && ++frames >= 3) show();
			if (Date.now() - start > 6000) show();   /* a very slow connection: show the page anyway and keep the spot */
			requestAnimationFrame(tick);
		})();
	})();
	</script>
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#content">Skip to content</a>

<header id="crest-header" class="crest-header">

	<!-- Top info bar -->
	<div class="hd-top">
		<div class="hd-wrap hd-top__in">
			<p class="hd-top__addr"><?php echo crest_address_link( '', $crest_pin ); ?></p>
			<ul class="hd-top__contact"><?php echo $crest_contact; ?></ul>
		</div>
	</div>

	<!-- Main bar -->
	<div class="hd-main">
		<div class="hd-wrap hd-main__in">

			<a class="hd-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( CREST_LOGO ); ?>" alt="Crest Cost Consultants">
			</a>

			<nav id="crest-nav" class="hd-nav" aria-label="Main">
				<ul class="hd-menu">
					<?php
					$crest_i = 0;
					foreach ( crest_menu_items() as $crest_item ) :
						if ( $crest_item['home'] ) {
							continue; // the logo is the link home
						}
						$crest_i++;
						$crest_mega = $crest_item['mega'];
						$crest_drop = in_array( $crest_mega, array( 'about-us', 'resources' ), true );   // the small dropdowns sit under their item; Services and Sectors centre under the bar
						?>
						<li class="hd-item<?php echo $crest_mega ? ' hd-item--mega' : ''; ?><?php echo $crest_drop ? ' hd-item--drop' : ''; ?>" style="--i:<?php echo (int) $crest_i; ?>">
							<a class="hd-link<?php echo $crest_item['current'] ? ' is-current' : ''; ?>" href="<?php echo esc_url( $crest_item['url'] ); ?>"<?php echo $crest_item['current'] ? ' aria-current="page"' : ''; ?>><?php echo esc_html( $crest_item['label'] ); ?></a>
							<?php if ( $crest_mega ) : ?>
								<button class="hd-caret" type="button" aria-expanded="false" aria-controls="crest-mega-<?php echo esc_attr( $crest_mega ); ?>"><span class="screen-reader-text"><?php echo esc_html( $crest_item['label'] ); ?> menu</span></button>
								<?php
								if ( 'services' === $crest_mega ) {
									crest_drop_panel( 'crest-mega-services', crest_drop_card( 'services' ), crest_services_menu(), 'hd-mega--big hd-mega--services' );
								} elseif ( 'sectors' === $crest_mega ) {
									crest_drop_panel( 'crest-mega-sectors', crest_drop_card( 'sectors' ), crest_sectors_columns(), 'hd-mega--big hd-mega--sectors' );
								} elseif ( 'about-us' === $crest_mega ) {
									$crest_m = crest_about_menu();
									crest_drop_panel( 'crest-mega-about-us', $crest_m, array( array( 'Explore' => $crest_m['links'] ) ) );
								} else {
									$crest_m = crest_resources_menu();
									crest_drop_panel( 'crest-mega-resources', $crest_m, array( array( 'Explore' => $crest_m['links'] ) ), 'hd-mega--wide' );
								}
								?>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>

				<!-- Phone menu footer -->
				<div class="hd-mfoot">
					<?php if ( CREST_PHONE ) : ?><a class="hd-call" href="tel:<?php echo esc_attr( $crest_tel ); ?>"><span class="hd-call__ico"><?php echo $crest_phone; ?></span>Call Now</a><?php endif; ?>
					<p class="hd-top__addr"><?php echo crest_address_link( '', $crest_pin ); ?></p>
					<ul class="hd-top__contact"><?php echo $crest_contact; ?></ul>
					<?php crest_social_links( 'hd-social' ); ?>
				</div>
			</nav>

			<?php if ( CREST_PHONE ) : ?>
				<a class="hd-call hd-call--bar" href="tel:<?php echo esc_attr( $crest_tel ); ?>" aria-label="Call Now: <?php echo esc_attr( CREST_PHONE ); ?>"><span class="hd-call__ico"><?php echo $crest_phone; ?></span><span class="hd-call__text">Call Now</span></a>
			<?php endif; ?>

			<?php crest_language_switcher(); ?>

			<button class="hd-toggle" type="button" aria-expanded="false" aria-controls="crest-nav">
				<span class="hd-bars" aria-hidden="true"></span>
				<span class="screen-reader-text">Menu</span>
			</button>

		</div>
		<span class="hd-progress" aria-hidden="true"></span>
	</div>

</header>
