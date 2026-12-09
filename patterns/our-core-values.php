<?php
/**
 * Title: Our core values
 * Slug: sm-luxelle/our-core-values
 * Categories: featured, columns
 * Block Types: core/cover, core/columns, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_cv_bg = get_theme_file_uri( 'assets/images/patterns/core-values-background.svg' );

$sm_luxelle_values = array(
	array(
		'icon'  => 'icon-mission.svg',
		'title' => _x( 'Mission', 'sample heading', 'sm-luxelle' ),
		'text'  => _x( 'In publishing and graphic design, Lorem ipsum is a placeholder text used to demonstrate the visual form of a document.', 'sample content', 'sm-luxelle' ),
	),
	array(
		'icon'  => 'icon-vision.svg',
		'title' => _x( 'Vision', 'sample heading', 'sm-luxelle' ),
		'text'  => _x( 'In publishing and graphic design, Lorem ipsum is a placeholder text used to demonstrate the visual form of a document.', 'sample content', 'sm-luxelle' ),
	),
	array(
		'icon'  => 'icon-values.svg',
		'title' => _x( 'Values', 'sample heading', 'sm-luxelle' ),
		'text'  => _x( 'In publishing and graphic design, Lorem ipsum is a placeholder text used to demonstrate the visual form of a document.', 'sample content', 'sm-luxelle' ),
	),
);
?>
<!-- wp:cover {"url":"<?php echo esc_url( $sm_luxelle_cv_bg ); ?>","id":0,"dimRatio":40,"customOverlayColor":"#000000","align":"full","minHeight":300,"style":{"spacing":{"padding":{"top":"var:preset|spacing|30","bottom":"var:preset|spacing|30","left":"var:preset|spacing|40","right":"var:preset|spacing|40"}}}} -->
<div class="wp-block-cover alignfull" style="padding-top:var(--wp--preset--spacing--30);padding-right:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--30);padding-left:var(--wp--preset--spacing--40);min-height:300px">
	<span aria-hidden="true" class="wp-block-cover__background has-background-dim-40 has-background-dim" style="background-color:#000000"></span>
	<img class="wp-block-cover__image-background" alt="" src="<?php echo esc_url( $sm_luxelle_cv_bg ); ?>" data-object-fit="cover"/>
	<div class="wp-block-cover__inner-container">

		<!-- wp:columns {"align":"wide","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}}}} -->
		<div class="wp-block-columns alignwide" style="padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
			<?php foreach ( $sm_luxelle_values as $sm_luxelle_value ) : ?>
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:group {"className":"sm-luxelle-value-card","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|30","right":"var:preset|spacing|30"}}},"layout":{"type":"constrained"}} -->
				<div class="wp-block-group sm-luxelle-value-card" style="padding-top:var(--wp--preset--spacing--40);padding-right:var(--wp--preset--spacing--30);padding-bottom:var(--wp--preset--spacing--40);padding-left:var(--wp--preset--spacing--30)">

					<!-- wp:image {"sizeSlug":"full","linkDestination":"none"} -->
					<figure class="wp-block-image size-full"><img src="<?php echo esc_url( get_theme_file_uri( 'assets/images/patterns/' . $sm_luxelle_value['icon'] ) ); ?>" alt=""/></figure>
					<!-- /wp:image -->

					<!-- wp:heading {"level":3,"style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"22px","fontStyle":"normal","fontWeight":"400","lineHeight":"1.5"},"spacing":{"padding":{"top":"10px"}}}} -->
					<h3 class="wp-block-heading has-text-color" style="color:#ffffff;padding-top:10px;font-size:22px;font-style:normal;font-weight:400;line-height:1.5"><?php echo esc_html( $sm_luxelle_value['title'] ); ?></h3>
					<!-- /wp:heading -->

					<!-- wp:paragraph {"style":{"color":{"text":"#ffffff"},"typography":{"fontSize":"16px","lineHeight":"1.5"}}} -->
					<p class="has-text-color" style="color:#ffffff;font-size:16px;line-height:1.5"><?php echo esc_html( $sm_luxelle_value['text'] ); ?></p>
					<!-- /wp:paragraph -->

				</div>
				<!-- /wp:group -->
			</div>
			<!-- /wp:column -->
			<?php endforeach; ?>
		</div>
		<!-- /wp:columns -->

	</div>
</div>
<!-- /wp:cover -->
