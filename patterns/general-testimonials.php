<?php
/**
 * Title: Testimonials
 * Slug: bjork/general-testimonials
 * Description: Two quotes side by side, each with an avatar, the name and a role.
 * Categories: bjork-general
 */
?>
<!-- wp:columns {"align":"wide"} -->
<div class="wp-block-columns alignwide">
	<!-- wp:column {"backgroundColor":"foreground"} -->
	<div class="wp-block-column has-foreground-background-color has-background">
		<!-- wp:group {"style":{"border":{"radius":"0px"},"spacing":{"blockGap":"2.5rem","padding":{"top":"2.5em","bottom":"2.5em"}}},"backgroundColor":"foreground","textColor":"background"} -->
		<div class="wp-block-group has-background-color has-foreground-background-color has-text-color has-background" style="border-radius:0px;padding-top:2.5em;padding-bottom:2.5em">
			<!-- wp:image {"width":"100px","sizeSlug":"full","linkDestination":"none","align":"center","className":"is-style-rounded"} -->
			<figure class="wp-block-image aligncenter size-full is-resized is-style-rounded"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/illustrations/avatar.png" alt="" style="width:100px"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center"><?php echo esc_html_x( '“Every episode feels like a conversation with a friend who’s read more than you have.”', 'Sample testimonial', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
			<div class="wp-block-group">
				<!-- wp:separator {"backgroundColor":"secondary","className":"is-style-bjork-angled-separator"} -->
				<hr class="wp-block-separator has-text-color has-secondary-color has-alpha-channel-opacity has-secondary-background-color has-background is-style-bjork-angled-separator"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"medium"} -->
			<p class="has-text-align-center has-medium-font-size" style="font-style:normal;font-weight:400"><strong><?php echo esc_html_x( 'Maria Lindgren', 'Sample testimonial author', 'bjork' ); ?></strong><br><?php echo esc_html_x( 'Listener', 'Sample testimonial author role', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"backgroundColor":"foreground"} -->
	<div class="wp-block-column has-foreground-background-color has-background">
		<!-- wp:group {"style":{"border":{"radius":"0px"},"spacing":{"blockGap":"2.5rem","padding":{"top":"2.5em","bottom":"2.5em"}}},"backgroundColor":"foreground","textColor":"background"} -->
		<div class="wp-block-group has-background-color has-foreground-background-color has-text-color has-background" style="border-radius:0px;padding-top:2.5em;padding-bottom:2.5em">
			<!-- wp:image {"width":"100px","sizeSlug":"full","linkDestination":"none","align":"center","className":"is-style-rounded"} -->
			<figure class="wp-block-image aligncenter size-full is-resized is-style-rounded"><img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/illustrations/avatar.png" alt="" style="width:100px"/></figure>
			<!-- /wp:image -->

			<!-- wp:paragraph {"align":"center"} -->
			<p class="has-text-align-center"><?php echo esc_html_x( '“Thoughtful, warm and always worth the time. It’s the first thing I read on a Sunday.”', 'Sample testimonial', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:group {"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
			<div class="wp-block-group">
				<!-- wp:separator {"backgroundColor":"secondary","className":"is-style-bjork-angled-separator"} -->
				<hr class="wp-block-separator has-text-color has-secondary-color has-alpha-channel-opacity has-secondary-background-color has-background is-style-bjork-angled-separator"/>
				<!-- /wp:separator -->
			</div>
			<!-- /wp:group -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"fontStyle":"normal","fontWeight":"400"}},"fontSize":"medium"} -->
			<p class="has-text-align-center has-medium-font-size" style="font-style:normal;font-weight:400"><strong><?php echo esc_html_x( 'Jonas Berg', 'Sample testimonial author', 'bjork' ); ?></strong><br><?php echo esc_html_x( 'Reader', 'Sample testimonial author role', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
