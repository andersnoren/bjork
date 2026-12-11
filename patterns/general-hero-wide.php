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
	<!-- wp:heading {"level":1,"style":{"spacing":{"margin":{"top":"0px"}}},"textColor":"secondary","fontSize":"extra-large"} -->
	<h1 class="wp-block-heading has-secondary-color has-text-color has-extra-large-font-size" style="margin-top:0px"><?php echo esc_html_x( 'Hi there!', 'Hero greeting', 'bjork' ); ?></h1>
	<!-- /wp:heading -->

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
