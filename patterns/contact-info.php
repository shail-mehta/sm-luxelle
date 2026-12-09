<?php
/**
 * Title: Contact info
 * Slug: sm-luxelle/contact-info
 * Categories: featured, columns
 * Block Types: core/columns, core/group, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_contacts = array(
	array(
		'icon'    => 'icon-address.svg',
		'title'   => _x( 'Address', 'sample heading', 'sm-luxelle' ),
		'content' => '<a href="https://goo.gl/maps/Cz6LvSGEyJAe1Ecz6">' . esc_html_x( 'Ahmedabad, Gujarat 380015', 'sample content', 'sm-luxelle' ) . '</a>',
	),
	array(
		'icon'    => 'icon-phone.svg',
		'title'   => _x( 'Phone', 'sample heading', 'sm-luxelle' ),
		'content' => '<a href="tel:1234567890">+91 1234567890</a>',
	),
	array(
		'icon'    => 'icon-email.svg',
		'title'   => _x( 'Email', 'sample heading', 'sm-luxelle' ),
		'content' => '<a href="mailto:wordpresspattern@gmail.com">wordpresspattern@gmail.com</a>',
	),
);
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30)">
	<?php foreach ( $sm_luxelle_contacts as $sm_luxelle_contact ) : ?>
	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"className":"sm-luxelle-contact-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group sm-luxelle-contact-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">
			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none"} -->
			<figure class="wp-block-image aligncenter size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/' . $sm_luxelle_contact['icon'] ) ); ?>" alt=""/></figure>
			<!-- /wp:image -->

			<!-- wp:heading {"textAlign":"center","level":3,"fontSize":"medium"} -->
			<h3 class="wp-block-heading has-text-align-center has-medium-font-size"><?php echo esc_html( $sm_luxelle_contact['title'] ); ?></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"fontSize":"16px"}}} -->
			<p class="has-text-align-center" style="font-size:16px"><?php echo wp_kses_post( $sm_luxelle_contact['content'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	<?php endforeach; ?>
</div>
<!-- /wp:columns -->
