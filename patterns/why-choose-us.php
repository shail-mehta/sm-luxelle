<?php
/**
 * Title: Why choose us
 * Slug: sm-luxelle/why-choose-us
 * Categories: featured, columns
 * Block Types: core/group, core/columns
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_reasons = array(
	1 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
	2 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
	3 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
	4 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
	5 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
	6 => _x( 'Lorem ipsum dolor sit amet, consectetuer adipiscing elit.', 'sample content', 'sm-luxelle' ),
);
$sm_luxelle_reason_rows = array_chunk( $sm_luxelle_reasons, 3, true );
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|60","right":"var:preset|spacing|50","bottom":"var:preset|spacing|60","left":"var:preset|spacing|50"}}}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--60);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--60);padding-left:var(--wp--preset--spacing--50)">

	<!-- wp:heading {"textAlign":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|50"}}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--50)"><?php echo esc_html_x( 'Why choose us?', 'sample heading', 'sm-luxelle' ); ?></h2>
	<!-- /wp:heading -->

	<?php foreach ( $sm_luxelle_reason_rows as $sm_luxelle_row ) : ?>
	<!-- wp:columns -->
	<div class="wp-block-columns">
		<?php foreach ( $sm_luxelle_row as $sm_luxelle_num => $sm_luxelle_text ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"style":{"spacing":{"blockGap":"var:preset|spacing|40"}},"layout":{"type":"flex","allowOrientation":false,"flexWrap":"nowrap"}} -->
			<div class="wp-block-group">
				<!-- wp:paragraph {"textColor":"secondary","className":"sm-luxelle-reason-number"} -->
				<p class="has-secondary-color has-text-color sm-luxelle-reason-number"><strong><?php echo esc_html( $sm_luxelle_num ); ?></strong></p>
				<!-- /wp:paragraph -->

				<!-- wp:paragraph {"style":{"typography":{"fontSize":"18px"}}} -->
				<p style="font-size:18px"><?php echo esc_html( $sm_luxelle_text ); ?></p>
				<!-- /wp:paragraph -->
			</div>
			<!-- /wp:group -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
	<?php endforeach; ?>

</div>
<!-- /wp:group -->
