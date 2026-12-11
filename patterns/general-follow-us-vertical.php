<?php
/**
 * Title: Follow us, vertical
 * Slug: bjork/general-follow-us-vertical
 * Description: A centered heading, a line of text and social icons, on the primary color.
 * Categories: bjork-general
 */
?>
<!-- wp:group {"style":{"border":{"radius":"8px"}},"backgroundColor":"primary","textColor":"background"} -->
<div class="wp-block-group has-background-color has-primary-background-color has-text-color has-background" style="border-radius:8px">
	<!-- wp:heading {"textAlign":"center","level":3} -->
	<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Follow Us!', 'Heading above social icons', 'bjork' ); ?></h3>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php echo esc_html_x( 'Stay up to date with the latest at the agency.', 'Text above social icons', 'bjork' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:separator {"backgroundColor":"background"} -->
	<hr class="wp-block-separator has-text-color has-background-color has-alpha-channel-opacity has-background-background-color has-background"/>
	<!-- /wp:separator -->

	<!-- wp:social-links {"iconColor":"background","iconColorValue":"#FFFFFF","className":"items-justified-center is-style-logos-only","layout":{"type":"flex","justifyContent":"center"}} -->
	<ul class="wp-block-social-links has-icon-color items-justified-center is-style-logos-only">
		<!-- wp:social-link {"url":"https://facebook.com","service":"facebook"} /-->

		<!-- wp:social-link {"url":"https://x.com","service":"x"} /-->

		<!-- wp:social-link {"url":"https://instagram.com","service":"instagram"} /-->
	</ul>
	<!-- /wp:social-links -->
</div>
<!-- /wp:group -->
