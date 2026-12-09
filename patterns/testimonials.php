<?php
/**
 * Title: Testimonials
 * Slug: sm-luxelle/testimonials
 * Categories: featured, columns
 * Block Types: core/group, core/columns
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_testimonials = array(
	array(
		'quote'  => _x( 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Nulla vitae lorem a neque imperdiet sagittis. Vivamus enim velit.', 'sample content', 'sm-luxelle' ),
		'author' => _x( '—Allison Taylor, Designer', 'sample content', 'sm-luxelle' ),
	),
	array(
		'quote'  => _x( 'Fusce at est sapien. Aliquam tempus et nulla nisi ut rhoncus, morbi convallis magna. Morbi viverra lobortis ante, volutpat ipsum.', 'sample content', 'sm-luxelle' ),
		'author' => _x( '—Anthony Breck, Developer', 'sample content', 'sm-luxelle' ),
	),
	array(
		'quote'  => _x( 'Quisque ullamcorper nulla eu elementum consectetur ex iaculis quis. Vestibulum et faucibus. Quisque vitae mi pellentesque.', 'sample content', 'sm-luxelle' ),
		'author' => _x( '—Rebecca Jones, Coach', 'sample content', 'sm-luxelle' ),
	),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","style":{"spacing":{"margin":{"top":"0px"}}},"layout":{"inherit":true}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="margin-top:0px">

	<!-- wp:spacer {"height":"70px"} -->
	<div style="height:70px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->

	<!-- wp:columns {"align":"wide"} -->
	<div class="wp-block-columns alignwide">
		<?php foreach ( $sm_luxelle_testimonials as $sm_luxelle_testimonial ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":4,"textColor":"secondary","style":{"typography":{"fontSize":72,"lineHeight":"1"}}} -->
			<h4 class="wp-block-heading has-secondary-color has-text-color" style="font-size:72px;line-height:1">"</h4>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px"}}} -->
			<p style="font-size:18px"><?php echo esc_html( $sm_luxelle_testimonial['quote'] ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"fontSize":"small"} -->
			<p class="has-small-font-size"><strong><?php echo esc_html( $sm_luxelle_testimonial['author'] ); ?></strong></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->

	<!-- wp:spacer {"height":"100px"} -->
	<div style="height:100px" aria-hidden="true" class="wp-block-spacer"></div>
	<!-- /wp:spacer -->

</div>
<!-- /wp:group -->
