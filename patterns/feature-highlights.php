<?php
/**
 * Title: Feature highlights
 * Slug: sm-luxelle/feature-highlights
 * Categories: featured, columns
 * Block Types: core/columns, core/group, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:columns {"verticalAlignment":"center","align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}}} -->
<div class="wp-block-columns alignfull are-vertically-aligned-center has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">

		<!-- wp:heading {"textAlign":"center","level":3} -->
		<h3 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Special Features', 'sample heading', 'sm-luxelle' ); ?></h3>
		<!-- /wp:heading -->

		<!-- wp:separator {"className":"is-style-dots"} -->
		<hr class="wp-block-separator has-alpha-channel-opacity is-style-dots"/>
		<!-- /wp:separator -->

		<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--40)">

			<!-- wp:columns {"verticalAlignment":"center"} -->
			<div class="wp-block-columns are-vertically-aligned-center">
				<!-- wp:column {"verticalAlignment":"center","width":"25%","className":"sm-luxelle-feature-icon"} -->
				<div class="wp-block-column is-vertically-aligned-center sm-luxelle-feature-icon" style="flex-basis:25%">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-web-development.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Web development icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column {"verticalAlignment":"center","width":"75%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:75%">
					<!-- wp:heading {"level":4,"style":{"typography":{"textTransform":"uppercase","fontSize":"22px"}}} -->
					<h4 class="wp-block-heading" style="font-size:22px;text-transform:uppercase"><?php echo esc_html_x( 'Web Development', 'sample heading', 'sm-luxelle' ); ?></h4>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->

			<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-columns are-vertically-aligned-center" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:column {"verticalAlignment":"center","width":"25%","className":"sm-luxelle-feature-icon"} -->
				<div class="wp-block-column is-vertically-aligned-center sm-luxelle-feature-icon" style="flex-basis:25%">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-uiux-design.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'UI/UX design icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column {"verticalAlignment":"center","width":"75%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:75%">
					<!-- wp:heading {"level":4,"style":{"typography":{"textTransform":"uppercase","fontSize":"22px"}}} -->
					<h4 class="wp-block-heading" style="font-size:22px;text-transform:uppercase"><?php echo esc_html_x( 'UI/UX Design', 'sample heading', 'sm-luxelle' ); ?></h4>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->

			<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"margin":{"top":"var:preset|spacing|30"}}}} -->
			<div class="wp-block-columns are-vertically-aligned-center" style="margin-top:var(--wp--preset--spacing--30)">
				<!-- wp:column {"verticalAlignment":"center","width":"25%","className":"sm-luxelle-feature-icon"} -->
				<div class="wp-block-column is-vertically-aligned-center sm-luxelle-feature-icon" style="flex-basis:25%">
					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-online-marketing.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Digital marketing icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
					<!-- /wp:image -->
				</div>
				<!-- /wp:column -->

				<!-- wp:column {"verticalAlignment":"center","width":"75%"} -->
				<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:75%">
					<!-- wp:heading {"level":4,"style":{"typography":{"textTransform":"uppercase","fontSize":"22px"}}} -->
					<h4 class="wp-block-heading" style="font-size:22px;text-transform:uppercase"><?php echo esc_html_x( 'Digital Marketing', 'sample heading', 'sm-luxelle' ); ?></h4>
					<!-- /wp:heading -->

					<!-- wp:paragraph -->
					<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
					<!-- /wp:paragraph -->
				</div>
				<!-- /wp:column -->
			</div>
			<!-- /wp:columns -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->

	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-feature-illustration"} -->
		<figure class="wp-block-image size-full sm-luxelle-feature-illustration"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/feature-illustration.svg' ) ); ?>" alt=""/></figure>
		<!-- /wp:image -->
	</div>
	<!-- /wp:column -->

</div>
<!-- /wp:columns -->
