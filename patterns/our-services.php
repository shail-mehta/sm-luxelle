<?php
/**
 * Title: Our services
 * Slug: sm-luxelle/our-services
 * Categories: featured, columns
 * Block Types: core/group, core/columns, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */
?>
<!-- wp:group {"align":"full","className":"sm-luxelle-services-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull sm-luxelle-services-section has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

	<!-- wp:heading {"textAlign":"center","level":5,"style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px"}},"textColor":"secondary"} -->
	<h5 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="letter-spacing:1px;text-transform:uppercase"><?php echo esc_html_x( 'What We Can Do For You', 'sample heading', 'sm-luxelle' ); ?></h5>
	<!-- /wp:heading -->

	<!-- wp:heading {"textAlign":"center","level":2} -->
	<h2 class="wp-block-heading has-text-align-center"><?php echo esc_html_x( 'Services we can help you with', 'sample heading', 'sm-luxelle' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<p class="has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
	<!-- /wp:paragraph -->

	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-web-development.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Web development icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Web development', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-online-marketing.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Online marketing icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Online Marketing', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-web-technologies.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Web technologies icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Web Technologies', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}} -->
	<div class="wp-block-columns alignwide" style="margin-top:var(--wp--preset--spacing--50)">

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-business-solution.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Business solution icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Business Solution', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-content-strategy.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Content strategy icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Content strategy', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-service-card","layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-service-card">
				<!-- wp:image {"sizeSlug":"full","linkDestination":"none","className":"sm-luxelle-service-icon"} -->
				<figure class="wp-block-image size-full sm-luxelle-service-icon"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/icon-graphic-design.svg' ) ); ?>" alt="<?php echo esc_attr_x( 'Graphic designing icon', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"level":4} -->
				<h4 class="wp-block-heading"><?php echo esc_html_x( 'Graphic Designing', 'sample heading', 'sm-luxelle' ); ?></h4>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

</div>
<!-- /wp:group -->
