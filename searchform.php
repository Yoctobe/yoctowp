<?php
/**
 * The search box.
 */
defined( 'ABSPATH' ) || exit;
$ywp_sid = wp_unique_id( 'find-' );
?>
<form class="yw-find" role="search" method="get" action="<?php echo esc_url( ywp_home() ); ?>">
	<label class="yw-sr" for="<?php echo esc_attr( $ywp_sid ); ?>"><?php echo esc_html( ywp_t( 'Search the site' ) ); ?></label>
	<input class="yw-field" id="<?php echo esc_attr( $ywp_sid ); ?>" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php echo esc_attr( ywp_t( 'Search the site' ) ); ?>" required>
	<button class="yw-go" type="submit"><?php echo esc_html( ywp_t( 'Search' ) ); ?></button>
</form>
