<?php
/**
 * Title: Front page
 * Slug: bjork/hidden-front-page
 * Description: The front page content, with a hero, two columns of text and featured items.
 * Inserter: no
 */
?>
<!-- wp:cover {"dimRatio":0,"overlayColor":"quaternary","minHeight":90,"minHeightUnit":"vh","isDark":false,"align":"wide","style":{"spacing":{"padding":{"top":"0vh","right":"0vh","bottom":"0vh","left":"0vh"}}}} -->
<div class="wp-block-cover alignwide is-light"
	style="padding-top:0vh;padding-right:0vh;padding-bottom:0vh;padding-left:0vh;min-height:90vh"><span
		aria-hidden="true"
		class="wp-block-cover__background has-quaternary-background-color has-background-dim-0 has-background-dim"></span>
	<div class="wp-block-cover__inner-container">
		<!-- wp:group {"align":"wide","style":{"spacing":{"padding":{"bottom":"0vh","top":"0vh"},"blockGap":"2rem"}},"textColor":"foreground"} -->
		<div class="wp-block-group alignwide has-foreground-color has-text-color"
			style="padding-top:0vh;padding-bottom:0vh">
			<!-- wp:paragraph {"style":{"spacing":{"margin":{"top":"0px"}},"typography":{"fontWeight":"600","lineHeight":"var(--wp--custom--typography--line-height--headings--large)","letterSpacing":"var(--wp--custom--typography--letter-spacing--gigantic)"}},"textColor":"secondary","fontSize":"extra-large"} -->
			<p class="has-secondary-color has-text-color has-extra-large-font-size" style="margin-top:0px;font-weight:600;letter-spacing:var(--wp--custom--typography--letter-spacing--gigantic);line-height:var(--wp--custom--typography--line-height--headings--large)"><?php echo esc_html_x( 'Hi there!', 'Hero greeting', 'bjork' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php echo esc_html_x( 'My name is Björk, and I am a podcaster and writer. This is my little corner on the web.', 'Hero introduction', 'bjork' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:buttons {"style":{"spacing":{"blockGap":"1em"}}} -->
			<div class="wp-block-buttons"><!-- wp:button {"style":{"color":[]}} -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button"><?php echo esc_html_x( 'Get In Touch', 'Hero button', 'bjork' ); ?></a></div>
				<!-- /wp:button -->

				<!-- wp:button {"textColor":"primary","className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a
						class="wp-block-button__link has-primary-color has-text-color wp-element-button"><?php echo esc_html_x( 'About Me', 'Hero button', 'bjork' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:group -->
	</div>
</div>
<!-- /wp:cover -->

<!-- wp:separator {"backgroundColor":"tertiary","className":"is-style-bjork-angled-separator-wide"} -->
<hr
	class="wp-block-separator has-text-color has-tertiary-color has-alpha-channel-opacity has-tertiary-background-color has-background is-style-bjork-angled-separator-wide" />
<!-- /wp:separator -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"5vh","bottom":"5vh"}}}} -->
<div class="wp-block-columns alignwide" style="padding-top:5vh;padding-bottom:5vh"><!-- wp:column -->
	<div class="wp-block-column"><!-- wp:paragraph -->
		<p>Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut
			labore et
			dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi
			ut aliquip ex
			ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillum.
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"style":{"spacing":{"blockGap":"1em"}}} -->
	<div class="wp-block-column"><!-- wp:paragraph -->
		<p>Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque
			laudantium, totam rem
			aperiam, eaque ipsa quae ab illo inventore veritatis et quasi architecto beatae vitae dicta
			sunt explicabo.
		</p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->

<!-- wp:pattern {"slug":"bjork/general-featured-items"} /-->
