<?php
/**
 * An article.
 */
defined( 'ABSPATH' ) || exit;
get_header();
the_post();
$ywp_post   = get_post();
$ywp_has_h1 = (bool) preg_match( '/<h1[\s>]/i', (string) $ywp_post->post_content );
$ywp_cats   = get_the_category();
$ywp_mod    = get_the_modified_date( 'Y-m-d' ) !== get_the_date( 'Y-m-d' );
?>
<div class="yw-progress" aria-hidden="true"></div>
<main id="main" class="yw-mn yw-mn--prose">
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'yw-col' ); ?>>
		<header>
			<?php ywp_crumbs(); ?>
			<?php if ( $ywp_cats ) : ?>
				<a class="yw-eyebrow" href="<?php echo esc_url( get_category_link( $ywp_cats[0] ) ); ?>"><?php echo esc_html( $ywp_cats[0]->name ); ?></a>
			<?php endif; ?>
			<?php if ( ! $ywp_has_h1 ) : ?>
				<h1 class="yw-ti"><?php the_title(); ?></h1>
			<?php endif; ?>
			<p class="yw-meta">
				<span><?php echo esc_html( sprintf( ywp_t( 'By %s' ), get_the_author() ) ); ?></span>
				<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				<?php if ( $ywp_mod ) : ?>
					<span><time datetime="<?php echo esc_attr( get_the_modified_date( 'c' ) ); ?>"><?php echo esc_html( sprintf( ywp_t( 'Updated %s' ), get_the_modified_date() ) ); ?></time></span>
				<?php endif; ?>
				<span><?php echo esc_html( sprintf( ywp_t( '%d min read' ), ywp_read_time( $ywp_post ) ) ); ?></span>
			</p>
		</header>
		<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
			<figure class="yw-hero-img">
				<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'decoding' => 'async', 'sizes' => '(max-width:890px) 96vw, 860px' ) ); ?>
			</figure>
		<?php endif; ?>
		<div class="<?php echo esc_attr( ywp_content_class() ); ?> entry-content">
			<?php
			the_content();
			wp_link_pages( array( 'before' => '<nav class="yw-pager">', 'after' => '</nav>' ) );
			?>
		</div>
		<?php
		$ywp_tags = get_the_tags();
		if ( $ywp_tags ) {
			echo '<ul class="yw-tags">';
			foreach ( $ywp_tags as $ywp_tag ) {
				echo '<li><a href="' . esc_url( get_tag_link( $ywp_tag ) ) . '" rel="tag">' . esc_html( $ywp_tag->name ) . '</a></li>';
			}
			echo '</ul>';
		}
		$ywp_prev = get_previous_post( true );
		$ywp_next = get_next_post( true );
		if ( $ywp_prev || $ywp_next ) {
			echo '<nav class="yw-steps" aria-label="' . esc_attr( ywp_t( 'Articles' ) ) . '">';
			if ( $ywp_prev ) {
				echo '<a rel="prev" href="' . esc_url( get_permalink( $ywp_prev ) ) . '"><small>' . esc_html( ywp_t( 'Previous' ) ) . '</small><b>' . esc_html( get_the_title( $ywp_prev ) ) . '</b></a>';
			}
			if ( $ywp_next ) {
				echo '<a class="yw-nx" rel="next" href="' . esc_url( get_permalink( $ywp_next ) ) . '"><small>' . esc_html( ywp_t( 'Next' ) ) . '</small><b>' . esc_html( get_the_title( $ywp_next ) ) . '</b></a>';
			}
			echo '</nav>';
		}
		if ( comments_open() || get_comments_number() ) {
			comments_template();
		}
		?>
	</article>
	<?php
	$ywp_rel = ywp_related( $ywp_post );
	if ( $ywp_rel ) :
		?>
		<aside class="yw-in yw-more" aria-labelledby="more-h">
			<h2 class="yw-sec-ti" id="more-h"><?php echo esc_html( ywp_t( 'Keep reading' ) ); ?></h2>
			<ul class="yw-cards" style="--yw-cols:3">
				<?php foreach ( $ywp_rel as $ywp_r ) : ?>
					<li><?php echo ywp_card( $ywp_r, 'compact' ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in ywp_card(). ?></li>
				<?php endforeach; ?>
			</ul>
		</aside>
	<?php endif; ?>
</main>
<?php
get_footer();
