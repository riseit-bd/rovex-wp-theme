<?php
/**
 * The header for our theme
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @package Rovex
 */

?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<div id="page" class="site">
	<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'rovex' ); ?></a>

	<header id="masthead" class="site-header">
		<div class="site-branding">
			<?php
			the_custom_logo();
			if ( is_front_page() && is_home() ) :
				?>
				<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
				<?php
			else :
				?>
				<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
				<?php
			endif;
			$rovex_description = get_bloginfo( 'description', 'display' );
			if ( $rovex_description || is_customize_preview() ) :
				?>
				<p class="site-description"><?php echo esc_html( $rovex_description ); ?></p>
			<?php endif; ?>
		</div><!-- .site-branding -->

		<nav id="site-navigation" class="main-navigation">
			<button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e( 'Primary Menu', 'rovex' ); ?></button>
			<?php
			$menu_args = array(
				'theme_location' => 'menu-1',
				'menu_id'        => 'primary-menu',
			);
			if ( class_exists( 'Rovex_Mega_Menu_Walker' ) ) {
				$menu_args['walker'] = new Rovex_Mega_Menu_Walker();
			}
			wp_nav_menu( $menu_args );
			?>
		</nav><!-- #site-navigation -->

		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<div class="site-search">
				<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
					<label>
						<span class="screen-reader-text"><?php esc_html_e( 'Search for:', 'rovex' ); ?></span>
						<input type="search" class="search-field" placeholder="<?php esc_attr_e( 'Search products&hellip;', 'rovex' ); ?>" value="<?php echo get_search_query(); ?>" name="s" />
					</label>
					<input type="hidden" name="post_type" value="product" />
					<button type="submit" class="search-submit"><?php echo esc_html_x( 'Search', 'submit button', 'rovex' ); ?></button>
				</form>
				<div class="search-results"></div>
			</div>
		<?php endif; ?>

		<?php if ( class_exists( 'WooCommerce' ) ) : ?>
			<div class="site-cart">
				<a class="cart-contents" href="<?php echo esc_url( wc_get_cart_url() ); ?>" title="<?php esc_attr_e( 'View your shopping cart', 'rovex' ); ?>">
					<span class="count"><?php echo wp_kses_data( sprintf( _n( '%d item', '%d items', WC()->cart->get_cart_contents_count(), 'rovex' ), WC()->cart->get_cart_contents_count() ) ); ?></span> - <?php echo wp_kses_post( WC()->cart->get_cart_total() ); ?>
				</a>
				<div class="cart-drawer">
					<?php woocommerce_mini_cart(); ?>
				</div>
			</div>
		<?php endif; ?>
	</header><!-- #masthead -->
