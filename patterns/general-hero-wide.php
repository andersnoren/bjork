<?php
/**
 * Title: Wide hero
 * Slug: bjork/general-hero-wide
 * Description: A greeting, a large introduction and two buttons at the wide width.
 * Categories: bjork-general
 */
?>
<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"bottom":"5vh","top":"0vh"}}},"textColor":"foreground"} -->
<div class="wp-block-group alignwide has-foreground-color has-text-color" style="padding-top:0vh;padding-bottom:5vh">
	<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontWeight":"600","lineHeight":"var(--wp--custom--typography--line-height--headings--large)","letterSpacing":"var(--wp--custom--typography--letter-spacing--gigantic)"}},"textColor":"secondary","fontSize":"extra-large"} -->
	<p class="has-secondary-color has-text-color has-extra-large-font-size" style="margin-top:0px;font-weight:600;letter-spacing:var(--wp--custom--typography--letter-spacing--gigantic);line-height:var(--wp--custom--typography--line-height--headings--large)"><?php echo esc_html_x( 'Hi there!', 'Hero greeting', 'bjork' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:heading {"level":1} -->
	<h1 class="wp-block-heading"><?php echo esc_html_x( 'I’m Björk, and I’m a writer and podcaster. This is my little corner on the web.', 'Hero introduction', 'bjork' ); ?></h1>
	<!-- /wp:heading -->

	<!-- wp:buttons {"style":{"spacing":{"blockGap":"1em"}}} -->
	<div class="wp-block-buttons">
		<!-- wp:button -->
		<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Get In Touch', 'Hero button', 'bjork' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"textColor":"primary","className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-primary-color has-text-color wp-element-button" href="#"><?php echo esc_html_x( 'About Me', 'Hero button', 'bjork' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
