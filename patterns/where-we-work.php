<?php
/**
 * Title: Where we work
 * Slug: sm-luxelle/where-we-work
 * Categories: featured, columns
 * Block Types: core/group, core/columns, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_offices = array(
	array(
		'city'    => _x( 'New York', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/CWaE8t7Vycxnxqe58',
	),
	array(
		'city'    => _x( 'Washington', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/p81sUBZtgkjafRc66',
	),
	array(
		'city'    => _x( 'Boston', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/FJnRr7tLCG8dd9Eh8',
	),
	array(
		'city'    => _x( 'Ahmedabad', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/BG7mavLucn61wAzRA',
	),
	array(
		'city'    => _x( 'Mumbai', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/BMryQm18HQv1DB7q6',
	),
	array(
		'city'    => _x( 'Australia', 'sample heading', 'sm-luxelle' ),
		'map_url' => 'https://goo.gl/maps/8mxfF6sic1H4kjnd7',
	),
);
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|70","bottom":"var:preset|spacing|70","left":"var:preset|spacing|50","right":"var:preset|spacing|50"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:var(--wp--preset--spacing--70);padding-right:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--70);padding-left:var(--wp--preset--spacing--50)">

	<!-- wp:heading {"textAlign":"center","level":5,"style":{"typography":{"textTransform":"uppercase","letterSpacing":"1px"}},"textColor":"secondary"} -->
	<h5 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="letter-spacing:1px;text-transform:uppercase"><?php echo esc_html_x( 'Our World Wide Offices', 'sample heading', 'sm-luxelle' ); ?></h5>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"align":"center","style":{"spacing":{"margin":{"bottom":"var:preset|spacing|60"}}}} -->
	<p class="has-text-align-center" style="margin-bottom:var(--wp--preset--spacing--60)"><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
	<!-- /wp:paragraph -->

	<?php
	$sm_luxelle_office_rows = array_chunk( $sm_luxelle_offices, 3 );
	foreach ( $sm_luxelle_office_rows as $sm_luxelle_row_index => $sm_luxelle_row ) :
		$sm_luxelle_row_style = 0 === $sm_luxelle_row_index ? '' : ' style="margin-top:var(--wp--preset--spacing--50)"';
		$sm_luxelle_row_attrs = 0 === $sm_luxelle_row_index ? '{"align":"wide"}' : '{"align":"wide","style":{"spacing":{"margin":{"top":"var:preset|spacing|50"}}}}';
		?>
	<!-- wp:columns <?php echo $sm_luxelle_row_attrs; ?> -->
	<div class="wp-block-columns alignwide"<?php echo $sm_luxelle_row_style; ?>>
		<?php foreach ( $sm_luxelle_row as $sm_luxelle_office ) : ?>
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:group {"className":"sm-luxelle-office-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
			<div class="wp-block-group sm-luxelle-office-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--40)">
				<!-- wp:heading {"level":3} -->
				<h3 class="wp-block-heading"><?php echo esc_html( $sm_luxelle_office['city'] ); ?></h3>
				<!-- /wp:heading -->

				<!-- wp:paragraph -->
				<p><?php echo esc_html_x( 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.', 'sample content', 'sm-luxelle' ); ?></p>
				<!-- /wp:paragraph -->

				<!-- wp:buttons -->
				<div class="wp-block-buttons">
					<!-- wp:button {"className":"is-style-outline"} -->
					<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $sm_luxelle_office['map_url'] ); ?>"><?php echo esc_html_x( 'View Map', 'sample button', 'sm-luxelle' ); ?></a></div>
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
	<?php endforeach; ?>

</div>
<!-- /wp:group -->
