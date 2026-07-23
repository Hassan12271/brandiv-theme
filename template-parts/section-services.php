<?php
/**
 * Services overview on homepage — links to multi-page services.
 *
 * @package Brandiv
 */

$pages = brandiv_theme_service_pages();
?>
<section class="section services-section" id="services">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'services_eyebrow', 'THINGS WE ARE GOOD AT' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'services_heading', 'Leading-Edge Services To Grow Your Business' ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'services_intro', 'Digital Marketing, Social Media, SEO, Web Development, and Design & Branding — built to increase business and boost sales.' ) ); ?></p>

		<div class="services-overview-grid">
			<?php foreach ( $pages as $i => $service ) : ?>
				<a class="service-overview-card reveal" href="<?php echo esc_url( $service['url'] ); ?>" style="--d: <?php echo esc_attr( (string) ( $i * 0.06 ) ); ?>s">
					<div class="card-icon"><?php brandiv_the_icon( $service['icon'] ); ?></div>
					<h3><?php echo esc_html( $service['title'] ); ?></h3>
					<p><?php echo esc_html( $service['excerpt'] ); ?></p>
					<span class="service-overview-link">
						<?php esc_html_e( 'Learn more', 'brandiv' ); ?>
						<?php brandiv_the_icon( 'arrow' ); ?>
					</span>
				</a>
			<?php endforeach; ?>
		</div>

		<div class="services-closing reveal">
			<?php brandiv_kses( brandiv_option( 'services_closing', 'Join Brandiv Technologies and take advantage of our leading-edge services to grow your business. <strong><a href="' . esc_url( home_url( '/contact/' ) ) . '">Get a free proposal</a></strong>.' ) ); ?>
		</div>
	</div>
</section>
