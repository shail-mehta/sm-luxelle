<?php
/**
 * Title: Blog post preview
 * Slug: sm-luxelle/blog-post-preview
 * Categories: posts, featured
 * Block Types: core/group, core/image, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"wide","layout":{"type":"constrained","contentSize":"640px"}} -->
<div class="wp-block-group alignwide">
	<!-- wp:group {"className":"sm-luxelle-blog-card","backgroundColor":"base","layout":{"type":"constrained"}} -->
	<div class="wp-block-group sm-luxelle-blog-card has-base-background-color has-background">

		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-blog-thumbnail","style":{"spacing":{"margin":{"top":"0","right":"0","bottom":"0","left":"0"}}}} -->
		<figure class="wp-block-image size-full sm-luxelle-blog-thumbnail" style="margin-top:0;margin-right:0;margin-bottom:0;margin-left:0"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/blog-post-thumbnail.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Blog post featured image', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
		<!-- /wp:image -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">

			<!-- wp:paragraph {"textColor":"secondary","className":"sm-luxelle-blog-meta","style":{"typography":{"fontSize":"14px"}}} -->
			<p class="has-secondary-color has-text-color sm-luxelle-blog-meta" style="font-size:14px"><?php echo esc_html_x( 'Design', 'sample content', 'sm-luxelle' ); ?> · <?php echo esc_html( date_i18n( get_option( 'date_format' ) ) ); ?> · <?php echo esc_html_x( 'By Admin', 'sample content', 'sm-luxelle' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:heading {"level":2} -->
			<h2 class="wp-block-heading"><?php echo esc_html_x( 'How to design a website that people actually love to use', 'sample heading', 'sm-luxelle' ); ?></h2>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the standard dummy text ever since the 1500s.', 'sample content', 'sm-luxelle' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="#"><?php echo esc_html_x( 'Read More', 'sample button', 'sm-luxelle' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->

	</div>
	<!-- /wp:group -->
</div>
<!-- /wp:group -->
