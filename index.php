<?php
/**
 * Every list of articles: the blog, a category, a tag, an author, a date, and search results.
 */
defined( 'ABSPATH' ) || exit;
get_header();
global $wp_query;

if ( is_search() ) {
	$ywp_title = sprintf( ywp_t( 'Search results for %s' ), '“' . get_search_query() . '”' );
	$ywp_lead  = '';
} elseif ( is_home() ) {
	$ywp_page  = (int) get_option( 'page_for_posts' );
	$ywp_title = $ywp_page ? get_the_title( $ywp_page ) : ywp_t( 'Articles' );
	$ywp_lead  = '';
} else {
	$ywp_title = is_category() || is_tag() || is_tax() ? single_term_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
	$ywp_lead  = trim( wp_strip_all_tags( (string) get_the_archive_description() ) );
}
$ywp_paged = max( 1, (int) get_query_var( 'paged' ) );
?>
<main id="main" class="yw-mn yw-mn--list">
	<div class="yw-in">
		<header>
			<?php ywp_crumbs(); ?>
			<p class="yw-eyebrow"><?php echo esc_html( get_bloginfo( 'name' ) ); ?></p>
			<h1 class="yw-ti"><?php echo esc_html( $ywp_title ); ?><?php if ( $ywp_paged > 1 ) : ?> <span class="yw-sr">— <?php echo esc_html( sprintf( ywp_t( 'Page %d' ), $ywp_paged ) ); ?></span><?php endif; ?></h1>
			<?php if ( $ywp_lead ) : ?>
				<p class="yw-lead" style="max-width:760px"><?php echo esc_html( $ywp_lead ); ?></p>
			<?php endif; ?>
			<?php if ( is_search() ) : ?>
				<div style="margin:0 0 32px"><?php get_search_form(); ?></div>
			<?php endif; ?>
		</header>
		<?php if ( have_posts() ) : ?>
			<ul class="yw-cards" style="--yw-cols:3;margin-top:28px">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<li><?php echo ywp_card( get_post() ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_card(). ?></li>
				<?php endwhile; ?>
			</ul>
			<?php echo ywp_pager( $wp_query->max_num_pages, $ywp_paged ); // phpcs:ignore WordPress.Security.EscapeOutput ?>
		<?php else : ?>
			<p class="yw-lead"><strong><?php echo esc_html( ywp_t( 'Nothing found' ) ); ?>.</strong> <?php echo esc_html( ywp_t( 'Try other words, or go back to the home page.' ) ); ?></p>
			<p><a class="yw-cta" href="<?php echo esc_url( ywp_home() ); ?>"><?php echo esc_html( ywp_t( 'Back to the home page' ) ); ?></a></p>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
