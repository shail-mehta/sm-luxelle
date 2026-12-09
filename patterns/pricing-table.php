<?php
/**
 * Title: Pricing table
 * Slug: sm-luxelle/pricing-table
 * Categories: featured, columns
 * Block Types: core/columns, core/group, core/list, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_plans = array(
	array(
		'name'       => _x( 'Starter', 'sample heading', 'sm-luxelle' ),
		'price'      => _x( '$10 / Monthly', 'sample content', 'sm-luxelle' ),
		'highlight'  => false,
		'button'     => 'is-style-outline',
	),
	array(
		'name'       => _x( 'Premium', 'sample heading', 'sm-luxelle' ),
		'price'      => _x( '$30 / Quarterly', 'sample content', 'sm-luxelle' ),
		'highlight'  => true,
		'button'     => '',
	),
	array(
		'name'       => _x( 'Advanced', 'sample heading', 'sm-luxelle' ),
		'price'      => _x( '$80 / Yearly', 'sample content', 'sm-luxelle' ),
		'highlight'  => false,
		'button'     => 'is-style-outline',
	),
);

$sm_luxelle_feature = _x( 'Lorem Ipsum', 'sample content', 'sm-luxelle' );
?>
<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}}} -->
<div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">
	<?php foreach ( $sm_luxelle_plans as $sm_luxelle_plan ) : ?>
	<!-- wp:column {"verticalAlignment":"center"} -->
	<div class="wp-block-column is-vertically-aligned-center">
		<!-- wp:group {"className":"sm-luxelle-pricing-card<?php echo $sm_luxelle_plan['highlight'] ? ' sm-luxelle-pricing-highlight' : ''; ?>","backgroundColor":"<?php echo $sm_luxelle_plan['highlight'] ? 'base' : 'primary'; ?>","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
		<div class="wp-block-group sm-luxelle-pricing-card<?php echo $sm_luxelle_plan['highlight'] ? ' sm-luxelle-pricing-highlight' : ''; ?> has-<?php echo $sm_luxelle_plan['highlight'] ? 'base' : 'primary'; ?>-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">

			<!-- wp:heading {"textAlign":"center","level":4,"textColor":"secondary","style":{"typography":{"fontSize":"18px","textTransform":"uppercase","lineHeight":"1"}}} -->
			<h4 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-size:18px;line-height:1;text-transform:uppercase"><?php echo esc_html( $sm_luxelle_plan['name'] ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:heading {"textAlign":"center","level":4,"style":{"typography":{"fontSize":"30px"}}} -->
			<h4 class="wp-block-heading has-text-align-center" style="font-size:30px"><?php echo esc_html( $sm_luxelle_plan['price'] ); ?></h4>
			<!-- /wp:heading -->

			<!-- wp:list {"style":{"typography":{"fontSize":"16px","lineHeight":"1.5"}}} -->
			<ul class="wp-block-list" style="font-size:16px;line-height:1.5">
				<?php for ( $i = 0; $i < 5; $i++ ) : ?>
				<!-- wp:list-item -->
				<li><?php echo esc_html( $sm_luxelle_feature ); ?></li>
				<!-- /wp:list-item -->
				<?php endfor; ?>
			</ul>
			<!-- /wp:list -->

			<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
			<div class="wp-block-buttons">
				<!-- wp:button <?php echo $sm_luxelle_plan['button'] ? '{"className":"' . esc_attr( $sm_luxelle_plan['button'] ) . '","style":{"border":{"radius":"10px"},"typography":{"fontSize":"18px"}}}' : '{"style":{"border":{"radius":"10px"},"typography":{"fontSize":"18px"}}}'; ?> -->
				<div class="wp-block-button has-custom-font-size<?php echo $sm_luxelle_plan['button'] ? ' ' . esc_attr( $sm_luxelle_plan['button'] ) : ''; ?>" style="font-size:18px"><a class="wp-block-button__link wp-element-button" style="border-radius:10px" href="#"><?php echo esc_html_x( 'Buy Now', 'sample button', 'sm-luxelle' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:group -->
	</div>
	<!-- /wp:column -->
	<?php endforeach; ?>
</div>
<!-- /wp:columns -->
