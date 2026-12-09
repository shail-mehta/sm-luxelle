<?php
/**
 * Title: Job openings
 * Slug: sm-luxelle/job-openings
 * Categories: featured, call-to-action
 * Block Types: core/columns, core/group, core/buttons
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_jobs = array(
	array(
		'title'    => _x( 'WordPress Developer', 'sample heading', 'sm-luxelle' ),
		'exp'      => _x( '(4+ Year Exp)', 'sample content', 'sm-luxelle' ),
		'location' => _x( 'Ahmedabad, Gujarat', 'sample content', 'sm-luxelle' ),
	),
	array(
		'title'    => _x( 'HTML Developer', 'sample heading', 'sm-luxelle' ),
		'exp'      => _x( '(5+ Year Exp)', 'sample content', 'sm-luxelle' ),
		'location' => _x( 'Mumbai, Maharashtra', 'sample content', 'sm-luxelle' ),
	),
	array(
		'title'    => _x( 'Full Stack Developer', 'sample heading', 'sm-luxelle' ),
		'exp'      => _x( '(3+ Year Exp)', 'sample content', 'sm-luxelle' ),
		'location' => _x( 'Ahmedabad, Gujarat', 'sample content', 'sm-luxelle' ),
	),
	array(
		'title'    => _x( 'Project Manager', 'sample heading', 'sm-luxelle' ),
		'exp'      => _x( '(8+ Year Exp)', 'sample content', 'sm-luxelle' ),
		'location' => _x( 'Pune, Maharashtra', 'sample content', 'sm-luxelle' ),
	),
);

$sm_luxelle_job_rows = array_chunk( $sm_luxelle_jobs, 2 );
?>
<!-- wp:group {"align":"wide","backgroundColor":"primary","style":{"border":{"radius":"10px"},"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide has-primary-background-color has-background" style="border-radius:10px;padding-top:var(--wp--preset--spacing--50);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50);padding-left:var(--wp--preset--spacing--40)">

	<!-- wp:heading {"textAlign":"center","style":{"typography":{"fontSize":"32px","textTransform":"uppercase","fontStyle":"normal","fontWeight":"700","lineHeight":"1"}}} -->
	<h2 class="wp-block-heading has-text-align-center" style="font-size:32px;font-style:normal;font-weight:700;line-height:1;text-transform:uppercase"><strong><?php echo esc_html_x( 'Current Job Openings', 'sample heading', 'sm-luxelle' ); ?></strong></h2>
	<!-- /wp:heading -->

	<!-- wp:heading {"textAlign":"center","level":3,"textColor":"secondary","style":{"typography":{"fontSize":"18px","textTransform":"capitalize","fontStyle":"normal","fontWeight":"700"}}} -->
	<h3 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-size:18px;font-style:normal;font-weight:700;text-transform:capitalize"><strong><?php echo esc_html_x( 'Wanting to become a vital part of an ever-challenging work environment?', 'sample content', 'sm-luxelle' ); ?></strong></h3>
	<!-- /wp:heading -->

	<?php foreach ( $sm_luxelle_job_rows as $sm_luxelle_row_index => $sm_luxelle_row ) : ?>
	<!-- wp:columns {"style":{"spacing":{"padding":{"top":"var:preset|spacing|30"}}}} -->
	<div class="wp-block-columns" style="padding-top:var(--wp--preset--spacing--30)">
		<?php foreach ( $sm_luxelle_row as $sm_luxelle_job ) : ?>
		<!-- wp:column {"className":"sm-luxelle-job-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}}} -->
		<div class="wp-block-column sm-luxelle-job-card" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--30)">

			<!-- wp:heading {"level":5,"textColor":"secondary","style":{"typography":{"textTransform":"uppercase","lineHeight":"1.3","fontSize":"18px"}}} -->
			<h5 class="wp-block-heading has-secondary-color has-text-color" style="font-size:18px;line-height:1.3;text-transform:uppercase"><strong><?php echo esc_html( $sm_luxelle_job['title'] ); ?></strong> <?php echo esc_html( $sm_luxelle_job['exp'] ); ?></h5>
			<!-- /wp:heading -->

			<!-- wp:heading {"level":5,"style":{"typography":{"textTransform":"uppercase","fontSize":"14px"}}} -->
			<h5 class="wp-block-heading" style="font-size:14px;text-transform:uppercase"><strong><?php echo esc_html( $sm_luxelle_job['location'] ); ?></strong></h5>
			<!-- /wp:heading -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button {"className":"is-style-outline","style":{"typography":{"fontSize":"18px"},"spacing":{"padding":{"top":"10px","bottom":"10px","left":"20px","right":"20px"}},"border":{"radius":"0px"}}} -->
				<div class="wp-block-button has-custom-font-size is-style-outline" style="font-size:18px"><a class="wp-block-button__link wp-element-button" style="border-radius:0px;padding-top:10px;padding-right:20px;padding-bottom:10px;padding-left:20px" href="#"><?php echo esc_html_x( 'Apply Now', 'sample button', 'sm-luxelle' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->

		</div>
		<!-- /wp:column -->
		<?php endforeach; ?>
	</div>
	<!-- /wp:columns -->
	<?php endforeach; ?>

</div>
<!-- /wp:group -->
