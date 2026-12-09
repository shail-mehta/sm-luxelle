<?php
/**
 * Title: Upcoming features
 * Slug: sm-luxelle/upcoming-features
 * Categories: featured, columns
 * Block Types: core/group, core/columns, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_upcoming = array(
	array(
		'icon'  => 'icon-notification.svg',
		'title' => _x( 'Notification', 'sample heading', 'sm-luxelle' ),
	),
	array(
		'icon'  => 'icon-certification.svg',
		'title' => _x( 'Certification', 'sample heading', 'sm-luxelle' ),
	),
	array(
		'icon'  => 'icon-campus.svg',
		'title' => _x( 'Campus', 'sample heading', 'sm-luxelle' ),
	),
);
?>
<!-- wp:group {"tagName":"section","align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","bottom":"var:preset|spacing|60"}}},"layout":{"type":"default"}} -->
<section class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:heading {"textAlign":"center","textColor":"secondary","style":{"typography":{"fontSize":"32px","textTransform":"uppercase"}}} -->
	<h2 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-size:32px;text-transform:uppercase"><?php echo esc_html_x( 'Upcoming Features', 'sample heading', 'sm-luxelle' ); ?></h2>
	<!-- /wp:heading -->

	<!-- wp:separator {"className":"is-style-dots"} -->
	<hr class="wp-block-separator has-alpha-channel-opacity is-style-dots"/>
	<!-- /wp:separator -->

	<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--40)">
		<?php foreach ( $sm_luxelle_upcoming as $sm_luxelle_item ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-arch-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-arch-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
				<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
				<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/' . $sm_luxelle_item['icon'] ) ); ?>" alt=""/></figure>
				<!-- /wp:image -->

				<!-- wp:heading {"textAlign":"center","level":6,"textColor":"secondary","style":{"typography":{"textTransform":"uppercase","fontSize":"18px"}}} -->
				<h6 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-size:18px;text-transform:uppercase"><?php echo esc_html( $sm_luxelle_item['title'] ); ?></h6>
				<!-- /wp:heading -->

				<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"16px"}}} -->
				<p class="has-text-align-center" style="font-size:16px"><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

</section>
<!-- /wp:group -->
