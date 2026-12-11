<?php
/**
 * Title: 404 content
 * Slug: bjork/hidden-404
 * Description: The heading, text and search form on the 404 page.
 * Inserter: no
 */
?>
<!-- wp:heading {"level":1} -->
<h1><?php echo esc_html_x( 'Error 404', '404 page heading', 'bjork' ); ?></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"fontSize":"large"} -->
<p class="has-large-font-size"><?php echo esc_html_x( 'It seems like we couldn’t find the page you’re looking for. You can search for it in the form below.', '404 page text', 'bjork' ); ?></p>
<!-- /wp:paragraph -->

<!-- wp:search {"label":"<?php echo esc_attr_x( 'Search', 'Search form label', 'bjork' ); ?>","showLabel":false,"placeholder":"<?php echo esc_attr_x( 'Search...', 'Search form placeholder', 'bjork' ); ?>","width":500,"widthUnit":"px","buttonText":"<?php echo esc_attr_x( 'Search', 'Search form button', 'bjork' ); ?>","borderColor":"tertiary"} /-->
