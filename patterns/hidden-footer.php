<?php
/**
 * Title: Footer
 * Slug: bjork/hidden-footer
 * Description: The footer, with the copyright year, site title and credits.
 * Inserter: no
 */
?>
<!-- wp:group {"style":{"spacing":{"blockGap":"1em","padding":{"top":"var:preset|spacing|70"}},"margin":{"bottom":"0px"}},"layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"},"fontSize":"small"} -->
<div class="wp-block-group has-small-font-size" style="padding-top:var(--wp--preset--spacing--70)"><!-- wp:group {"style":{"spacing":{"blockGap":"1.5em"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
<div class="wp-block-group"><!-- wp:group {"style":{"spacing":{"blockGap":"0.5em"},"typography":{"fontWeight":"700"}},"layout":{"type":"flex","justifyContent":"left"}} -->
<div class="wp-block-group" style="font-weight:700"><!-- wp:paragraph {"metadata":{"bindings":{"content":{"source":"bjork/copyright-year"}}}} -->
<p>© 2026</p>
<!-- /wp:paragraph -->

<!-- wp:site-title {"level":0,"style":{"typography":{"fontWeight":"700"}}} /--></div>
<!-- /wp:group -->

<!-- wp:paragraph {"textColor":"secondary","className":"theme-credit"} -->
<p class="theme-credit has-secondary-color has-text-color"><?php printf( esc_html_x( 'Theme by %s', 'Footer credit. %s: the theme author’s name, linked to their website.', 'bjork' ), '<a href="https://andersnoren.se">Anders Norén</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:paragraph -->
<p><?php printf( esc_html_x( 'Powered by %s', 'Footer credit. %s: “WordPress”, linked to wordpress.org.', 'bjork' ), '<a href="https://wordpress.org">WordPress</a>' ); ?></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->