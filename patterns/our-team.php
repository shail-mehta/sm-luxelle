<?php
/**
 * Title: Our team
 * Slug: sm-luxelle/our-team
 * Categories: team, featured
 * Block Types: core/group, core/columns, core/image
 *
 * @package sm-luxelle
 * @since 1.0.0
 */

$sm_luxelle_star = get_theme_file_uri( 'assets/images/patterns/icon-star-decor.svg' );

function sm_luxelle_team_avatar( $n ) {
	return esc_url( get_theme_file_uri( 'assets/images/patterns/avatar-member-' . $n . '.svg' ) );
}
?>
<!-- wp:group {"align":"full","backgroundColor":"primary","style":{"spacing":{"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|60"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull has-primary-background-color has-background" style="padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--60)">

	<!-- wp:image {"align":"left","width":36,"height":36,"sizeSlug":"full","className":"sm-luxelle-team-star"} -->
	<figure class="wp-block-image alignleft size-full is-resized sm-luxelle-team-star"><img src="<?php echo esc_url( $sm_luxelle_star ); ?>" alt=""/></figure>
	<!-- /wp:image -->

	<!-- wp:heading {"textAlign":"center","level":6,"style":{"typography":{"fontSize":"18px","fontStyle":"normal","fontWeight":"700"}}} -->
	<h6 class="wp-block-heading has-text-align-center" style="font-size:18px;font-style:normal;font-weight:700"><strong><?php echo esc_html_x( 'Creative Team', 'sample heading', 'sm-luxelle' ); ?></strong></h6>
	<!-- /wp:heading -->

	<!-- wp:heading {"textAlign":"center","textColor":"secondary","style":{"typography":{"fontSize":"40px","fontStyle":"normal","fontWeight":"700"}}} -->
	<h2 class="wp-block-heading has-text-align-center has-secondary-color has-text-color" style="font-size:40px;font-style:normal;font-weight:700"><strong><?php echo esc_html_x( 'We are a Professional Creative Team', 'sample heading', 'sm-luxelle' ); ?></strong></h2>
	<!-- /wp:heading -->

	<!-- wp:columns {"verticalAlignment":"center","style":{"spacing":{"padding":{"top":"var:preset|spacing|40"}}}} -->
	<div class="wp-block-columns are-vertically-aligned-center" style="padding-top:var(--wp--preset--spacing--40)">

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 1 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 2 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 3 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 4 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 5 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->

			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 6 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

		<!-- wp:column {"verticalAlignment":"center"} -->
		<div class="wp-block-column is-vertically-aligned-center">
			<!-- wp:image {"align":"center","sizeSlug":"full","linkDestination":"none","style":{"border":{"radius":"10px"}}} -->
			<figure class="wp-block-image aligncenter size-full" style="border-radius:10px"><img src="<?php echo sm_luxelle_team_avatar( 7 ); ?>" alt="<?php echo esc_attr_x( 'Team member', 'image alt text', 'sm-luxelle' ); ?>"/></figure>
			<!-- /wp:image -->
		</div>
		<!-- /wp:column -->

	</div>
	<!-- /wp:columns -->

	<!-- wp:image {"align":"right","width":36,"height":36,"sizeSlug":"full","className":"sm-luxelle-team-star"} -->
	<figure class="wp-block-image alignright size-full is-resized sm-luxelle-team-star"><img src="<?php echo esc_url( $sm_luxelle_star ); ?>" alt=""/></figure>
	<!-- /wp:image -->

</div>
<!-- /wp:group -->
