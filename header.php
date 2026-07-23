<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'brandiv' ); ?></a>

<header class="site-header" data-header>
	<div class="container header-inner">
		<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( brandiv_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="220" height="52" decoding="async">
		</a>

		<nav class="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'brandiv' ); ?>">
			<?php
			if ( has_nav_menu( 'primary' ) ) {
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'nav-list',
						'fallback_cb'    => false,
						'depth'          => 2,
					)
				);
			} else {
				?>
				<ul class="nav-list">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'brandiv' ); ?></a></li>
					<li class="menu-item-has-children">
						<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'brandiv' ); ?></a>
						<ul class="sub-menu">
							<?php foreach ( brandiv_theme_service_pages() as $svc ) : ?>
								<li><a href="<?php echo esc_url( $svc['url'] ); ?>"><?php echo esc_html( $svc['title'] ); ?></a></li>
							<?php endforeach; ?>
						</ul>
					</li>
					<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'brandiv' ); ?></a></li>
					<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'brandiv' ); ?></a></li>
				</ul>
				<?php
			}
			?>
		</nav>

		<a class="btn btn-primary header-cta" href="<?php echo esc_url( brandiv_option( 'header_cta_url', home_url( '/contact/' ) ) ); ?>">
			<?php if ( function_exists( 'brandiv_the_icon' ) ) { brandiv_the_icon( 'calendar' ); } ?>
			<span><?php echo esc_html( brandiv_option( 'header_cta_text', 'Get Free Proposal' ) ); ?></span>
		</a>

		<button class="nav-toggle" type="button" aria-expanded="false" aria-controls="mobile-nav" data-nav-toggle>
			<span></span><span></span><span></span>
			<span class="sr-only"><?php esc_html_e( 'Menu', 'brandiv' ); ?></span>
		</button>
	</div>

	<div class="mobile-nav" id="mobile-nav" data-mobile-nav hidden>
		<ul class="nav-list">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'brandiv' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'brandiv' ); ?></a></li>
			<?php foreach ( brandiv_theme_service_pages() as $svc ) : ?>
				<li class="mobile-sub"><a href="<?php echo esc_url( $svc['url'] ); ?>"><?php echo esc_html( $svc['title'] ); ?></a></li>
			<?php endforeach; ?>
			<li><a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About Us', 'brandiv' ); ?></a></li>
			<li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'brandiv' ); ?></a></li>
			<li>
				<a class="btn btn-primary" href="<?php echo esc_url( brandiv_option( 'header_cta_url', home_url( '/contact/' ) ) ); ?>">
					<?php echo esc_html( brandiv_option( 'header_cta_text', 'Get Free Proposal' ) ); ?>
				</a>
			</li>
		</ul>
	</div>
</header>

<main id="main">
