<?php
/**
 * Title: Full-height hero
 * Slug: bjork/general-hero-full-height
 * Description: A greeting, a short introduction and two buttons, filling most of the screen.
 * Categories: bjork-general
 */
?>
<!-- wp:cover {"dimRatio":0,"overlayColor":"quaternary","minHeight":90,"minHeightUnit":"vh","isDark":false,"style":{"spacing":{"padding":{"top":"0vh","right":"0vh","bottom":"0vh","left":"0vh"}}}} -->
<div class="wp-block-cover is-light" style="padding-top:0vh;padding-right:0vh;padding-bottom:0vh;padding-left:0vh;min-height:90vh"><span aria-hidden="true" class="wp-block-cover__background has-quaternary-background-color has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
		<!-- wp:group {"style":{"spacing":{"blockGap":"1.5em","margin":{"top":"0px","bottom":"0px"}}},"textColor":"foreground"} -->
		<div class="wp-block-group has-foreground-color has-text-color" style="margin-top:0px;margin-bottom:0px">
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html_x( 'Hi there!', 'Hero greeting', 'bjork' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"fontSize":"large"} -->
			<p class="has-large-font-size"><?php echo esc_html_x( 'I’m Björk, and I’m a writer and podcaster. This is my little corner on the web.', 'Hero introduction', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->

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
	</div></div>
<!-- /wp:cover -->
