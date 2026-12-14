<?php
/**
 * Error 404 page: shown by WordPress whenever an address does not exist (the theme's 404.php, picked automatically).
 *
 * The same page header as the other inner pages (#crest-pagehead), in two columns on desktop: the illustration on the left (the lost tape
 * measure and the scale rule pointing the way, shown whole), and on the right the headline ("404." large in Teal Dark), the line, the
 * button to the home page and the small line. On phones and tablets the illustration sits above the words.
 * The illustration is images/404.webp in this theme's folder; to use another, change $crest_nf_image below.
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

// The illustration: its address, width and height (in pixels).
$crest_nf_image = array( get_stylesheet_directory_uri() . '/images/404.webp', 1600, 900 );

get_header();
?>
<main id="content" class="crest-page crest-404">

  <!-- ==================================================================
       PAGE HEADER, on soft Paper with a faint Teal glow: the illustration (decorative - the headline says what it shows), then the
       headline, the line, the Lime button to the home page and the small line.
       ================================================================== -->
  <section id="crest-pagehead" aria-labelledby="crest-pagehead-title">
    <div class="ph-wrap">
      <figure class="nf-art">
        <img src="<?php echo esc_url( $crest_nf_image[0] ); ?>" alt="" width="<?php echo (int) $crest_nf_image[1]; ?>" height="<?php echo (int) $crest_nf_image[2]; ?>" fetchpriority="high" decoding="async">
      </figure>
      <div class="nf-copy">
        <h1 class="ph-title" id="crest-pagehead-title"><span class="nf-num">404.</span> Our tape measure is lost, and our scale rule is sure it's that way.</h1>
        <div class="ph-text">
          <p>Looks like you've been lost. We measured twice, and it's definitely not here.</p>
        </div>
        <div class="ph-actions">
          <a class="ph-btn" href="<?php echo esc_url( home_url( '/' ) ); ?>">Take me to the home page</a>
        </div>
        <p class="ph-note">Or use the menu at the top or the links in the footer to find the page you need.</p>
      </div>
    </div>
  </section>

</main>
<?php
get_footer();
