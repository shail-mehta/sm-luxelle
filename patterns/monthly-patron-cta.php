<?php
/**
 * Title: Monthly patron CTA
 * Slug: sm-luxelle/monthly-patron-cta
 * Categories: call-to-action, banner
 * Block Types: core/group, core/columns, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--50)">
	<!-- wp:columns {"align":"full","verticalAlignment":"center"} -->
	<div class="wp-block-columns alignfull are-vertically-aligned-center">

		<!-- wp:column {"width":"66.66%"} -->
		<div class="wp-block-column" style="flex-basis:66.66%">
			<!-- wp:heading {"textAlign":"left","style":{"typography":{"lineHeight":"1"}}} -->
			<h2 class="wp-block-heading has-text-align-left" style="line-height:1"><?php echo esc_html_x( 'Become A Monthly Patron', 'sample heading', 'sm-luxelle' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"lineHeight":"1.5"}}} -->
			<p style="line-height:1.5"><?php echo esc_html_x( 'Our organization relies on regular donations to continue our support of the artistic community in the form of grants, classes, and special events.', 'sample content', 'sm-luxelle' ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"33.33%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:33.33%">
			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center","orientation":"horizontal"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline"} -->
				<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Join now →', 'sample button', 'sm-luxelle' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
