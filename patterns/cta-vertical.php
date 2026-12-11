<?php
/**
 * Title: Vertical call to action
 * Slug: bjork/cta-vertical
 * Description: A centered heading, a line of text and a button, on the primary color.
 * Categories: bjork-cta
 */
?>
<!-- wp:group {"style":{"border":{"radius":"8px"},"spacing":{"blockGap":"1.5rem"}},"backgroundColor":"primary","textColor":"background","layout":{"type":"constrained"}} -->
<div class="wp-block-group has-background-color has-primary-background-color has-text-color has-background" style="border-radius:8px">
	<!-- wp:heading {"textAlign":"center","level":3} -->
	<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Work With Us!', 'Call to action heading', 'bjork' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php echo esc_html_x( 'Have a project in mind? Tell us a little about it, and we’ll get back to you within a few days.', 'Call to action text', 'bjork' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"backgroundColor":"foreground","className":"is-style-fill"} -->
		<div class="wp-block-button is-style-fill"><a class="wp-block-button__link has-foreground-background-color has-background wp-element-button" href="#"><?php echo esc_html_x( 'Send us an email', 'Call to action button', 'bjork' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->
</div>
<!-- /wp:group -->
