<?php
/**
 * Error 404 page: shown by WordPress whenever an address does not exist (the theme's 404.php, picked automatically).
 *
 * The same template as the Our Story page's header (#crest-pagehead, in the style of WS Law's inner pages): the small "Error 404" label,
 * the page's name large and centred, one paragraph and two buttons (home and the Contact Us page); then the pages people most often
 * look for, as small links (#nf-links), each shown only while its page is published (crest_page_url() in functions.php).
 * DRAFT wording: no copy was supplied for this page; change any line here.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Search engines: do not list this page.
add_filter( 'wp_robots', function ( $robots ) {
	$robots['noindex'] = true;
	$robots['follow']  = true;
	return $robots;
} );

// The places to point people to: label => page slug ('' = home page). Only pages that are live are shown.
$crest_nf_links = array(
	'Home'                => '',
	'Our Story'           => 'our-story',
	'Areas We Serve'      => 'areas-we-serve',
	'Property Developers' => 'developers',
	'Diaspora Builders'   => 'diaspora',
	'Contractors'         => 'contractors',
	'Resources'           => 'resources',
	'FAQs'                => 'faqs',
	'Contact Us'          => 'contact-us',
);

get_header();
?>
<main id="content" class="crest-page crest-404">

  <!-- ==================================================================
       PAGE HEADER, as on the Our Story page: on soft Paper with a faint Teal glow, the small "Error 404" label, the page's name large and
       centred ("Not Found" in Teal Dark), the paragraph, then the two buttons (the home page, and the Contact Us page outlined).
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <p class="nf-eye">Error 404</p>
      <h1 class="ph-title" id="crest-pagehead-title">Page <span>Not Found</span></h1>
      <div class="ph-text">
        <p>The page you are looking for may have moved, been renamed or no longer exists. Use the links below to find what you need, or contact us and we will point you in the right direction.</p>
      </div>
      <div class="ph-actions">
        <a class="ph-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Back to Home</a>
        <?php $crest_nf_contact = crest_page_url( 'contact-us' ); ?>
        <?php if ( $crest_nf_contact ) : ?>
          <a class="ph-btn ph-btn--line" href="<?php echo esc_url( $crest_nf_contact ); ?>">Contact Us</a>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- ==================================================================
       WHERE TO GO NEXT
       On White: a short line, then the live pages as small rounded links, centred and wrapping.
       ================================================================== -->
  <section class="os-sec os-sec--white" id="nf-links" aria-labelledby="nf-links-title">
    <div class="os-wrap">
      <h2 class="nf-links__title" id="nf-links-title">Popular pages</h2>
      <ul class="nf-links">
        <?php foreach ( $crest_nf_links as $crest_label => $crest_slug ) : ?>
          <?php $crest_url = $crest_slug ? crest_page_url( $crest_slug ) : home_url( '/' ); ?>
          <?php if ( $crest_url ) : ?>
            <li><a href="<?php echo esc_url( $crest_url ); ?>"><?php echo esc_html( $crest_label ); ?></a></li>
          <?php endif; ?>
        <?php endforeach; ?>
      </ul>
    </div>
  </section>

</main>
<?php
get_footer();
