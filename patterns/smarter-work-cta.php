<?php
/**
 * Title: Smarter work CTA
 * Slug: sm-luxelle/smarter-work-cta
 * Categories: call-to-action, banner
 * Block Types: core/group, core/image, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:image {"align":"right","width":40,"height":40,"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-smarter-cta"} -->
	<figure class="wp-block-image alignright size-full is-resized sm-luxelle-smarter-cta"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/decor-dot-warm.svg' ) ); ?>" alt="" width="40" height="40"/></figure>
	<!-- /wp:image -->

	<!-- wp:heading {"textAlign":"center","style":{"typography":{"textTransform":"capitalize","fontSize":"clamp(2rem, 4vw, 3.4rem)","lineHeight":"1.2","fontStyle":"normal","fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="font-size:clamp(2rem, 4vw, 3.4rem);font-style:normal;font-weight:700;line-height:1.2;text-transform:capitalize"><?php echo esc_html_x( 'Your hard work is now made smarter', 'sample heading', 'sm-luxelle' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"20px","lineHeight":"1.6"},"spacing":{"margin":{"top":"1em"}}}} -->
	<p class="has-text-align-center" style="margin-top:1em;font-size:20px;line-height:1.6"><?php echo esc_html_x( "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s.", 'sample content', 'sm-luxelle' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"},"style":{"spacing":{"margin":{"top":"2em","bottom":"1em"}}}} -->
	<div class="wp-block-buttons" style="margin-top:2em;margin-bottom:1em">
		<!-- wp:button {"style":{"typography":{"fontSize":"17px","fontStyle":"normal","fontWeight":"700","textTransform":"uppercase"},"border":{"radius":"10px"}}} -->
		<div class="wp-block-button has-custom-font-size" style="font-size:17px;font-style:normal;font-weight:700;text-transform:uppercase"><a class="wp-block-button__link wp-element-button" style="border-radius:10px" href="#"><?php echo esc_html_x( 'Learn More', 'sample button', 'sm-luxelle' ); ?></a></div>
		<!-- /wp:button -->

		<!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontSize":"17px","textTransform":"uppercase","fontStyle":"normal","fontWeight":"700"},"border":{"radius":"10px"}}} -->
		<div class="wp-block-button has-custom-font-size is-style-outline" style="font-size:17px;font-style:normal;font-weight:700;text-transform:uppercase"><a class="wp-block-button__link wp-element-button" style="border-radius:10px" href="#"><?php echo esc_html_x( 'Get Started', 'sample button', 'sm-luxelle' ); ?></a></div>
		<!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:image {"align":"left","width":40,"height":40,"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-smarter-cta"} -->
	<figure class="wp-block-image alignleft size-full is-resized sm-luxelle-smarter-cta"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/decor-dot-dark.svg' ) ); ?>" alt="" width="40" height="40"/></figure>
	<!-- /wp:image -->

</div>
<!-- /wp:group -->
