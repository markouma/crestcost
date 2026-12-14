<?php
/**
 * Site footer (replaces Hello Elementor's footer on every page).
 * Menu, logo and contact details are set in functions.php (crest_menu(), CREST_LOGO, CREST_PHONE, CREST_EMAIL, CREST_ADDRESS, CREST_HOURS).
 * The call-to-action card at the top is the #consultation target of the "Book Cost Review" buttons (every "Hire Us" button opens an email).
 * The Services and Sectors columns mirror the header's menus (crest_services_menu(), crest_sectors_menu()): each group opens its links when clicked.
 * Layout and styling: style.css, "SITE FOOTER" and "FOOTER, REDESIGNED".
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$crest_book    = home_url( '/contact-us/' );
$crest_tel     = preg_replace( '/[^0-9+]/', '', CREST_PHONE );
$crest_arrow   = crest_icon( 'arrow', 'ft-arrow' );
$crest_ft_n    = 0;   // the running number beside each Services and Sectors group
?>
<footer id="crest-footer" class="crest-footer">
	<div class="ft-rule" aria-hidden="true"></div>
	<div class="ft-mark" aria-hidden="true"></div>
	<div class="ft-wrap">

		<!-- call to action: a Teal Dark card with a soft glow and the measuring scale along its foot; the call first, in Lime -->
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

		<!-- the brand and how to reach us | services | sectors -->
		<div class="ft-main">
			<div class="ft-brand">
				<a class="ft-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>"><img src="<?php echo esc_url( CREST_LOGO ); ?>" alt="Crest Cost Consultants" loading="lazy" decoding="async"></a>
				<p class="ft-about">Trusted quantity surveyors for property developers, commercial &amp; industrial project owners, investors, contractors and Kenyans building from abroad</p>

				<h3 class="ft-head">Get in Touch</h3>
				<ul class="ft-contact">
					<li><span class="ft-contact__ico"><?php echo crest_icon( 'pin', 'ft-ico' ); ?></span><span class="ft-contact__body"><span class="ft-contact__k">Our Office</span><?php echo crest_address_link(); ?></span></li>
					<?php if ( CREST_PHONE ) : ?>
						<li><span class="ft-contact__ico"><?php echo crest_icon( 'phone', 'ft-ico' ); ?></span><span class="ft-contact__body"><span class="ft-contact__k">Phone</span><a href="tel:<?php echo esc_attr( $crest_tel ); ?>"><?php echo esc_html( CREST_PHONE ); ?></a></span></li>
					<?php endif; ?>
					<?php if ( CREST_EMAIL ) : ?>
						<li><span class="ft-contact__ico"><?php echo crest_icon( 'mail', 'ft-ico' ); ?></span><span class="ft-contact__body"><span class="ft-contact__k">Email</span><a href="mailto:<?php echo esc_attr( antispambot( CREST_EMAIL ) ); ?>"><?php echo esc_html( antispambot( CREST_EMAIL ) ); ?></a></span></li>
					<?php endif; ?>
					<?php if ( CREST_HOURS ) : ?>
						<li><span class="ft-contact__ico"><?php echo crest_icon( 'clock', 'ft-ico' ); ?></span><span class="ft-contact__body"><span class="ft-contact__k">Office Hours</span><span><?php echo esc_html( CREST_HOURS ); ?></span></span></li>
					<?php endif; ?>
				</ul>

				<?php crest_social_links( 'ft-social' ); ?>
			</div>

			<nav class="ft-col" aria-label="Services">
				<h3 class="ft-head">Services</h3>
				<div class="ft-acc">
					<?php
					foreach ( crest_services_menu() as $ft_column ) :
						foreach ( $ft_column as $ft_group => $ft_links ) :
							$crest_ft_n++;
							?>
							<details class="ft-acc__item" name="ft-services">
								<summary class="ft-acc__btn"><span class="ft-acc__n" aria-hidden="true"><?php echo sprintf( '%02d', $crest_ft_n ); ?></span><span class="ft-acc__name"><?php echo esc_html( $ft_group ); ?></span><i class="ft-acc__caret" aria-hidden="true"></i></summary>
								<ul class="ft-links ft-acc__links">
									<?php foreach ( $ft_links as $ft_label => $ft_url ) : ?>
										<li><?php echo crest_menu_link( $ft_url, $ft_label ); // no link while its page is not live ?></li>
									<?php endforeach; ?>
								</ul>
							</details>
							<?php
						endforeach;
					endforeach;
					?>
				</div>
			</nav>

			<nav class="ft-col" aria-label="Sectors">
				<h3 class="ft-head">Sectors</h3>
				<div class="ft-acc">
					<?php
					$crest_ft_n = 0;
					foreach ( crest_sectors_menu() as $ft_group => $ft_data ) :
						$crest_ft_n++;
						?>
						<details class="ft-acc__item" name="ft-sectors">
							<summary class="ft-acc__btn"><span class="ft-acc__n" aria-hidden="true"><?php echo sprintf( '%02d', $crest_ft_n ); ?></span><span class="ft-acc__name"><?php echo esc_html( $ft_group ); ?></span><i class="ft-acc__caret" aria-hidden="true"></i></summary>
							<ul class="ft-links ft-acc__links">
								<?php
								foreach ( $ft_data['items'] as $ft_label => $ft_link ) :
									$ft_url  = is_array( $ft_link ) ? $ft_link['url'] : $ft_link;
									$ft_subs = is_array( $ft_link ) ? $ft_link['subs'] : array();
									?>
									<li>
										<?php echo crest_menu_link( $ft_url, $ft_label ); ?>
										<?php if ( $ft_subs ) : ?>
											<ul class="ft-acc__subs">
												<?php foreach ( $ft_subs as $ft_sub => $ft_sub_url ) : ?>
													<li><?php echo crest_menu_link( $ft_sub_url, $ft_sub ); ?></li>
												<?php endforeach; ?>
											</ul>
										<?php endif; ?>
									</li>
								<?php endforeach; ?>
							</ul>
						</details>
					<?php endforeach; ?>
				</div>
			</nav>
		</div>

		<!-- copyright, the other pages of the menu, and the floating Back to top button (it stays in the corner of the screen) -->
		<div class="ft-bottom">
			<p>&copy; <?php echo esc_html( wp_date( 'Y' ) ); ?> Crest Cost Consultants. All rights reserved.</p>
			<ul class="ft-nav" aria-label="More pages">
				<?php
				foreach ( crest_menu_items() as $item ) :
					if ( in_array( $item['label'], array( 'Home', 'Services', 'Sectors' ), true ) ) {
						continue; // the logo leads home; Services and Sectors have their own columns above
					}
					?>
					<li><?php echo crest_menu_link( $item['url'], $item['label'], $item['current'] ? ' aria-current="page"' : '' ); ?></li>
				<?php endforeach; ?>
			</ul>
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
