<?php
/**
 * Site footer (replaces Hello Elementor's footer on every page), laid out like the WS Law footer.
 * Menu, logo and contact details are set in functions.php (crest_menu(), CREST_LOGO, CREST_PHONE, CREST_EMAIL, CREST_ADDRESS, CREST_HOURS).
 * The call-to-action card at the top is the #consultation target of the "Book Cost Review" buttons (every "Hire Us" button opens an email).
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_book    = home_url( '/contact-us/' );
$crest_tel     = preg_replace( '/[^0-9+]/', '', CREST_PHONE );
$crest_arrow   = crest_icon( 'arrow', 'ft-arrow' );
?>
<footer id="crest-footer" class="crest-footer">
	<div class="ft-wrap">

		<!-- call to action: a small label, the title, one line of words, and the two buttons (the call first, in Lime) -->
		<section id="consultation" class="ft-cta" aria-labelledby="ft-cta-title">
			<div class="ft-cta__copy">
				<p class="ft-cta__label"><?php echo crest_icon( 'phone', 'ft-ico' ); ?>Get Started Today</p>
				<h2 class="ft-cta__title" id="ft-cta-title">Let's Discuss <span>Your Project</span></h2>
				<p class="ft-cta__text">For a free, no-obligation project cost review &amp; quote, including how much you can save, get in touch with our friendly team.</p>
			</div>
			<div class="ft-cta__actions">
				<?php if ( CREST_PHONE ) : ?>
					<a class="ft-btn ft-btn--call" href="tel:<?php echo esc_attr( $crest_tel ); ?>"><?php echo crest_icon( 'phone', 'ft-ico' ); ?>Call for a Cost Review</a>
				<?php endif; ?>
				<a class="ft-btn ft-btn--line" href="<?php echo esc_url( $crest_book ); ?>">Book Cost Review<?php echo $crest_arrow; ?></a>
			</div>
		</section>

		<!-- about | menu | sectors | get in touch -->
		<div class="ft-main">
			<div class="ft-brand">
				<a class="ft-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( CREST_LOGO ); ?>" alt="Crest Cost Consultants" loading="lazy" decoding="async"></a>
				<p class="ft-about">Trusted quantity surveyors for property developers, commercial &amp; industrial project owners, investors, contractors and Kenyans building from abroad</p>
				<?php crest_social_links( 'ft-social' ); ?>
			</div>

			<nav class="ft-col" aria-label="Footer">
				<h3 class="ft-head">Menu</h3>
				<ul class="ft-links">
					<?php
					foreach ( crest_menu_items() as $item ) :
						if ( in_array( $item['label'], array( 'Home', 'Sectors', 'Resources' ), true ) ) {
							continue; // kept short so the columns end together: the logo leads home, and Sectors has its own column
						}
						?>
						<li><?php echo crest_menu_link( $item['url'], $item['label'], $item['current'] ? ' aria-current="page"' : '' ); // no link while its page is not live ?></li>
					<?php endforeach; ?>
				</ul>
			</nav>

			<div class="ft-col">
				<h3 class="ft-head">Sectors</h3>
				<ul class="ft-links">
					<?php foreach ( array( 'Residential' => 'residential', 'Commercial' => 'commercial-buildings', 'Industrial' => 'industrial', 'Infrastructure' => 'infrastructure' ) as $sector => $sector_slug ) : ?>
						<li><?php echo crest_menu_link( crest_page_url( $sector_slug ), $sector ); // each sector's page once it is live, the name alone until then ?></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="ft-col">
				<h3 class="ft-head">Get in Touch</h3>
				<ul class="ft-contact">
					<li><?php echo crest_icon( 'pin', 'ft-ico' ); ?><span><strong>Our Office</strong><?php echo crest_address_link(); ?></span></li>
					<?php if ( CREST_PHONE ) : ?>
						<li><?php echo crest_icon( 'phone', 'ft-ico' ); ?><a href="tel:<?php echo esc_attr( $crest_tel ); ?>"><?php echo esc_html( CREST_PHONE ); ?></a></li>
					<?php endif; ?>
					<?php if ( CREST_EMAIL ) : ?>
						<li><?php echo crest_icon( 'mail', 'ft-ico' ); ?><a href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><?php echo esc_html( antispambot( CREST_EMAIL ) ); ?></a></li>
					<?php endif; ?>
					<?php if ( CREST_HOURS ) : ?>
						<li><?php echo crest_icon( 'clock', 'ft-ico' ); ?><span><?php echo esc_html( CREST_HOURS ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<!-- copyright, and the floating Back to top button (it stays in the corner of the screen) -->
		<div class="ft-bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Crest Cost Consultants. All rights reserved.</p>
			<a class="ft-top" href="#" aria-label="Back to top" title="Back to top"><?php echo $crest_arrow; ?></a>
		</div>

	</div>
</footer>

<!-- the call bar: fixed to the foot of the screen on every page while the visitor scrolls (style.css: THE CALL BAR; script.js: initBar).
     Its × closes it for the rest of the visit. -->
<div id="crest-bar" class="crest-bar" role="complementary" aria-label="Call us for free expert advice">
	<div class="crest-bar__in">
		<p class="crest-bar__text"><strong class="crest-bar__q">Not sure how to proceed?</strong> For a FREE, <span class="crest-bar__nb">no-obligation</span> friendly expert advice call us now on <a class="crest-bar__call" href="tel:+254700903141"><span class="crest-bar__ico"><?php echo crest_icon( 'phone', 'crest-bar__svg' ); ?></span>+254700903141</a></p>
		<button class="crest-bar__close" type="button" aria-label="Close this bar"><span aria-hidden="true"></span></button>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
