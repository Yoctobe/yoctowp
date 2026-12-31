<?php
/**
 * A page. One that brings its own design is shown edge to edge and left exactly as it is; a plain text page
 * gets a title and a comfortable reading column.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$ywp_has_h1 = (bool) preg_match( '/<h1[\s>]/i', (string) get_post()->post_content );
$ywp_own    = function_exists( 'ywp_shop' ) && ywp_shop() && ( is_cart() || is_checkout() || is_account_page() );

if ( 'canvas' === ywp_layout() ) : ?>
<main id="main" class="yw-mn yw-mn--canvas">
	<div class="yw-cv site-content">
		<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry-content yw-base' ); ?>>
			<?php if ( ! $ywp_has_h1 ) : ?>
				<h1 class="yw-sr"><?php the_title(); ?></h1>
			<?php endif; ?>
			<?php the_content(); ?>
		</article>
	</div>
</main>
<?php else : ?>
<main id="main" class="yw-mn yw-mn--prose">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'yw-col yw-col--narrow' ); ?>>
		<?php
		if ( ! $ywp_own ) {
			ywp_crumbs();
		}
		?>
		<?php if ( ! $ywp_has_h1 ) : ?>
			<h1 class="yw-ti"><?php the_title(); ?></h1>
		<?php endif; ?>
		<div class="<?php echo $ywp_own ? 'ys-own' : 'yw-prose entry-content'; ?>">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<nav class="yw-pager">', 'after' => '</nav>' ) );
			?>
		</div>
		<?php
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
</main>
<?php
endif;
get_footer();
