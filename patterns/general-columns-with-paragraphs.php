<?php
/**
 * Title: Two columns of text
 * Slug: bjork/general-columns-with-paragraphs
 * Description: Two paragraphs side by side, at the wide width.
 * Categories: bjork-general
 */
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"5vh","bottom":"5vh"}}}} -->
<div class="wp-block-columns alignwide" style="padding-top:5vh;padding-bottom:5vh">
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'I started writing here to keep track of what I read, what I listen to and what I make. Over time, it turned into a place for longer thoughts, and for the stories that don’t fit anywhere else.', 'Sample text in a pattern', 'bjork' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"style":{"spacing":{"blockGap":"1em"}}} -->
	<div class="wp-block-column">
		<!-- wp:paragraph -->
		<p><?php echo esc_html_x( 'Every week, I talk with someone about the work they do and why they do it. You’ll find the episodes, show notes and the occasional essay on the blog.', 'Sample text in a pattern', 'bjork' ); ?></p>
		<!-- /wp:paragraph -->
	</div>
	<!-- /wp:column -->
</div>
<!-- /wp:columns -->
