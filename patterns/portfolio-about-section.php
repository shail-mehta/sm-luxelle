<?php
/**
 * Title: Portfolio about section
 * Slug: sm-luxelle/portfolio-about-section
 * Categories: about, featured
 * Block Types: core/group, core/columns, core/image, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"full","backgroundColor":"base","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">
	<!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
	<div class="wp-block-columns alignwide are-vertically-aligned-center">

		<!-- wp:column {"verticalAlignment":"center","width":"40%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:40%">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-portfolio-photo"} -->
			<figure class="wp-block-image size-full sm-luxelle-portfolio-photo"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/avatar-portfolio.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Portrait photo', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center","width":"60%"} -->
		<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:60%">

			<!-- wp:paragraph {"textColor":"secondary","style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px","fontStyle":"normal","fontWeight":"700"}}} -->
			<p class="has-secondary-color has-text-color" style="font-style:normal;font-weight:700;letter-spacing:1px;text-transform:uppercase"><?php echo esc_html_x( "― I'm Jordan Blake", 'sample heading', 'sm-luxelle' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"style":{"typography":{"fontStyle":"normal","fontWeight":"700","lineHeight":"1.2"}}} -->
			<h2 class="wp-block-heading" style="font-style:normal;font-weight:700;line-height:1.2"><?php echo esc_html_x( 'Web Designer &amp; Front-End Developer', 'sample heading', 'sm-luxelle' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px"},"spacing":{"margin":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|40"}}}} -->
			<p style="margin-top:var(--wp--preset--spacing--30);margin-bottom:var(--wp--preset--spacing--40);font-size:18px"><?php echo esc_html_x( "Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text.", 'sample content', 'sm-luxelle' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"style":{"typography":{"textTransform":"capitalize"},"border":{"radius":"50px"},"spacing":{"padding":{"top":"12px","bottom":"12px","left":"30px","right":"30px"}}}} -->
				<div class="wp-block-button" style="text-transform:capitalize"><a class="wp-block-button__link wp-element-button" style="border-radius:50px;padding-top:12px;padding-right:30px;padding-bottom:12px;padding-left:30px" href="#"><?php echo esc_html_x( 'More About Me ➜', 'sample button', 'sm-luxelle' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
