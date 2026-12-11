<?php
/**
 * Title: Follow us, horizontal
 * Slug: bjork/general-follow-us-horizontal
 * Description: A heading and social icons side by side, on the primary color.
 * Categories: bjork-general
 */
?>
<!-- wp:group {"align":"wide","style":{"border":{"radius":"8px"}},"backgroundColor":"primary","textColor":"background","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group alignwide has-background-color has-primary-background-color has-text-color has-background" style="border-radius:8px">
	<!-- wp:heading {"textAlign":"center","level":3} -->
	<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Follow Us!', 'Heading above social icons', 'bjork' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:social-links {"iconColor":"foreground","iconColorValue":"inherit","className":"items-justified-center is-style-logos-only","layout":{"type":"flex","justifyContent":"center"}} -->
	<ul class="wp-block-social-links has-icon-color items-justified-center is-style-logos-only">
		<!-- wp:social-link {"url":"https://facebook.com","service":"facebook"} /-->

		<!-- wp:social-link {"url":"https://x.com","service":"x"} /-->

		<!-- wp:social-link {"url":"https://instagram.com","service":"instagram"} /-->
	</ul>
	<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
