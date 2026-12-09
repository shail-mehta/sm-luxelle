<?php
/**
 * Title: Counter section
 * Slug: sm-luxelle/counter-section
 * Categories: featured, columns
 * Block Types: core/group, core/columns
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_counters = array(
	array(
		'number' => '20K',
		'label'  => _x( 'Projects Completed', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '50+',
		'label'  => _x( 'Active Clients', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '530+',
		'label'  => _x( 'Cups of Coffee', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '18K',
		'label'  => _x( 'Happy Clients', 'sample content', 'sm-luxelle' ),
	),
);
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"inherit":false,"contentSize":"1200px"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--40)">
	<!-- wp:columns {"verticalAlignment":"top","isStackedOnMobile":false} -->
	<div class="wp-block-columns are-vertically-aligned-top is-not-stacked-on-mobile">
		<?php foreach ( $sm_luxelle_counters as $sm_luxelle_counter ) : ?>
		<!-- wp:column {"verticalAlignment":"top"} -->
		<div class="wp-block-column is-vertically-aligned-top">
			<!-- wp:paragraph {"align":"center","className":"sm-luxelle-counter-number"} -->
			<p class="has-text-align-center sm-luxelle-counter-number"><strong><?php echo esc_html( $sm_luxelle_counter['number'] ); ?></strong></p>
			<!-- /wp:paragraph -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"textTransform":"capitalize","fontSize":"18px"}}} -->
			<p class="has-text-align-center" style="font-size:18px;text-transform:capitalize"><?php echo esc_html( $sm_luxelle_counter['label'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
