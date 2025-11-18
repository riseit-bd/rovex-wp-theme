<?php
/**
 * The template for displaying product quick view
 *
 * @package Top_Seller_Theme
 */

?>
<div class="quick-view-content">
	<?php
	while ( have_posts() ) :
		the_post();
		?>

		<div id="product-<?php the_ID(); ?>" <?php post_class( 'product' ); ?>>

			<div class="product-images">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'shop_single' );
				} else {
					echo '<img src="' . wc_placeholder_img_src() . '" alt="' . get_the_title() . '" />';
				}
				?>
			</div>

			<div class="summary entry-summary">

				<?php
				/**
				 * Hook: woocommerce_single_product_summary.
				 *
				 * @hooked woocommerce_template_single_title - 5
				 * @hooked woocommerce_template_single_rating - 10
				 * @hooked woocommerce_template_single_price - 10
				 * @hooked woocommerce_template_single_excerpt - 20
				 * @hooked woocommerce_template_single_add_to_cart - 30
				 * @hooked woocommerce_template_single_meta - 40
				 * @hooked woocommerce_template_single_sharing - 50
				 */
				do_action( 'woocommerce_single_product_summary' );
				?>

			</div><!-- .summary -->

		</div><!-- #product-<?php the_ID(); ?> -->

		<?php
	endwhile; // end of the loop.
	?>
</div>
