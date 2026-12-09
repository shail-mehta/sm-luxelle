<?php
/**
 * Title: Company stats
 * Slug: sm-luxelle/company-stats
 * Categories: featured, columns
 * Block Types: core/columns, core/group
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_stats = array(
	array(
		'number' => '100+',
		'label'  => _x( 'Projects', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '150+',
		'label'  => _x( 'Employees', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '15+',
		'label'  => _x( 'Experience', 'sample content', 'sm-luxelle' ),
	),
	array(
		'number' => '10+',
		'label'  => _x( 'Countries', 'sample content', 'sm-luxelle' ),
	),
);
?>
<!-- wp:columns {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","right":"var:preset|spacing|30","bottom":"var:preset|spacing|50","left":"var:preset|spacing|30"}}},"backgroundColor":"base"} -->
<div class="wp-block-columns alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--30)">
	<?php foreach ( $sm_luxelle_stats as $sm_luxelle_stat ) : ?>
	<!-- wp:column -->
	<div class="wp-block-column">
		<!-- wp:group {"className":"sm-luxelle-stat-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group sm-luxelle-stat-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
			<!-- wp:heading {"textAlign":"center","level":3,"style":{"typography":{"lineHeight":"1","fontSize":"2em"}}} -->
			<h3 class="wp-block-heading has-text-align-center" style="font-size:2em;line-height:1"><strong><?php echo esc_html( $sm_luxelle_stat['number'] ); ?></strong></h3>
			<!-- /wp:heading -->

			<!-- wp:paragraph {"align":"center","style":{"typography":{"lineHeight":"1","fontSize":"0.9em"}}} -->
			<p class="has-text-align-center" style="font-size:0.9em;line-height:1"><?php echo esc_html( $sm_luxelle_stat['label'] ); ?></p>
			<!-- /wp:paragraph -->
		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	<?php endforeach; ?>
</div>
<!-- /wp:columns -->
