<?php
/**
 * Title: Get in touch CTA
 * Slug: sm-luxelle/get-in-touch-cta
 * Categories: call-to-action, banner
 * Block Types: core/group, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"wide","backgroundColor":"primary","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-primary-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:heading {"textAlign":"center","textColor":"secondary","style":{"typography":{"fontStyle":"normal","fontWeight":"700","textTransform":"capitalize"}}} -->
	<h2 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-style:normal;font-weight:700;text-transform:capitalize"><strong><?php echo esc_html_x( 'Get In Touch', 'sample heading', 'sm-luxelle' ); ?></strong></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php echo esc_html_x( "Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.", 'sample content', 'sm-luxelle' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"className":"is-style-outline","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"10px","bottom":"10px"}}}} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" style="border-radius:10px;padding-top:10px;padding-bottom:10px" href="#"><?php echo esc_html_x( 'View More', 'sample button', 'sm-luxelle' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
