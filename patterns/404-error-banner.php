<?php
/**
 * Title: 404 error banner
 * Slug: sm-luxelle/404-error-banner
 * Categories: banner, call-to-action
 * Block Types: core/cover
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_404_bg = get_theme_file_uri( 'assets/images/patterns/space-404-background.svg' );
?>
<!-- wp:cover {"url":"<?php echo esc_url( $sm_luxelle_404_bg ); ?>","id":0,"dimRatio":70,"customOverlayColor":"#000000","focalPoint":{"x":0.4,"y":0.4},"minHeight":420,"align":"full","className":"sm-luxelle-404-cover","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}}} -->
<div class="wp-block-cover alignfull sm-luxelle-404-cover" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--30);min-height:420px">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim-70 has-background-dim" style="background-color:#000000"></span>
	<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $sm_luxelle_404_bg ); ?>" style="object-position:40% 40%" data-object-fit="cover" data-object-position="40% 40%"/>
	<div class="wp-block-cover__inner-container">

		<!-- wp:heading {"textAlign":"center","style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"32px","lineHeight":"1.4"}}} -->
		<h2 class="wp-block-heading has-text-align-center has-text-color" style="color:#ffffff;font-size:32px;line-height:1.4"><strong><?php echo esc_html_x( '404 - Page Not Found', 'sample heading', 'sm-luxelle' ); ?></strong></h2>
		<!-- /wp:heading -->

		<!-- wp:paragraph {"align":"center","style":{"color":{"text":"#ffffff"},"typography":{"lineHeight":"1.6"}},"fontSize":"medium"} -->
		<p class="has-text-align-center has-medium-font-size has-text-color" style="color:#ffffff;line-height:1.6"><?php echo esc_html_x( 'Hey captain, looks like you are heading in the wrong direction.', 'sample content', 'sm-luxelle' ); ?></p>
		<!-- /wp:paragraph -->

		<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
		<div class="wp-block-buttons">
			<!-- wp:button {"style":{"border":{"radius":"15px"}}} -->
			<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" style="border-radius:15px" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php echo esc_html_x( 'Back to Home', 'sample button', 'sm-luxelle' ); ?></a></div>
			<!-- /wp:button -->

			<!-- wp:button {"className":"is-style-outline sm-luxelle-404-outline-btn","style":{"border":{"radius":"15px"}}} -->
			<div class="wp-block-button is-style-outline sm-luxelle-404-outline-btn"><a class="wp-block-button__link wp-element-button" style="border-radius:15px" href="#"><?php echo esc_html_x( 'Contact Us', 'sample button', 'sm-luxelle' ); ?></a></div>
			<!-- /wp:button -->
		</div>
		<!-- /wp:buttons -->

	</div>
</div>
<!-- /wp:cover -->
