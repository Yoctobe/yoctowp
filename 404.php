<?php
/**
 * A page that does not exist.
 */
defined( 'ABSPATH' ) || exit;
get_header();
?>
<main id="main" class="yw-mn">
	<div class="yw-lost">
		<div>
			<p class="yw-lost-n" aria-hidden="true">404</p>
			<h1 class="yw-ti"><?php echo esc_html( ywp_t( 'Page not found' ) ); ?></h1>
			<p class="yw-lead"><?php echo esc_html( ywp_t( 'This page does not exist, or it has moved.' ) ); ?></p>
			<?php get_search_form(); ?>
			<p style="margin-top:22px"><a href="<?php echo esc_url( ywp_home() ); ?>"><?php echo esc_html( ywp_t( 'Back to the home page' ) ); ?></a></p>
		</div>
	</div>
</main>
<?php
get_footer();
