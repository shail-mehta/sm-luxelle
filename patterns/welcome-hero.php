<?php
/**
 * Title: Welcome hero
 * Slug: sm-luxelle/welcome-hero
 * Categories: banner, call-to-action
 * Block Types: core/group, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"full","gradient":"primary-white","style":{"spacing":{"padding":{"top":"7rem","bottom":"7.7rem","right":"var:preset|spacing|30","left":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-white-gradient-background has-background" style="padding-top:7rem;padding-right:var(--wp--preset--spacing--30);padding-bottom:7.7rem;padding-left:var(--wp--preset--spacing--30)">

	<!-- wp:heading {"textAlign":"center","fontSize":"huge"} -->
	<h2 class="wp-block-heading has-text-align-center has-huge-font-size"><?php echo esc_html_x( 'Welcome to our Demo Template', 'sample heading', 'sm-luxelle' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center"} -->
	<p class="has-text-align-center"><?php echo esc_html_x( 'Thank you for visiting our demo template! This is a default project that provides you with a variety of customizable options. Feel free to explore and make changes as needed.', 'sample content', 'sm-luxelle' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button {"textAlign":"center","style":{"border":{"radius":"4px"}}} -->
		<div class="wp-block-button"><a class="wp-block-button__link has-text-align-center wp-element-button" style="border-radius:4px" href="#"><?php echo esc_html_x( 'Demo', 'sample button', 'sm-luxelle' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"textAlign":"center","className":"is-style-outline"} -->
		<div class="wp-block-button is-style-outline"><a class="wp-block-button__link has-text-align-center wp-element-button" href="#"><?php echo esc_html_x( 'Link', 'sample button', 'sm-luxelle' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

</div>
<!-- /wp:group -->
