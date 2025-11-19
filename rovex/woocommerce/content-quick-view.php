<?php
/**
 * The template for displaying product quick view
 *
 * @package Rovex
 */

?>
<div class="product">
	<div class="woocommerce-product-gallery">
		<?php woocommerce_show_product_images(); ?>
	</div>
	<div class="summary entry-summary">
		<?php
		do_action( 'woocommerce_single_product_summary' );
		?>
	</div>
</div>
