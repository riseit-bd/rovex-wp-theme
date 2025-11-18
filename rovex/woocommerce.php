<?php
/**
 * The template for displaying all WooCommerce pages
 *
 * @package Top_Seller_Theme
 */

get_header(); ?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">

		<?php woocommerce_content(); ?>

	</main><!-- #main -->
</div><!-- #primary -->

<?php
if ( is_shop() || is_product_category() || is_product_tag() ) {
	get_sidebar( 'shop' );
} else {
	get_sidebar();
}
get_footer();
