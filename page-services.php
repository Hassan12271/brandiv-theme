<?php
/**
 * Template Name: Services Overview
 * Services listing page.
 *
 * @package Brandiv
 */

get_header();

$services = brandiv_theme_service_pages();

$eyebrow = __( 'Services', 'brandiv' );
$title   = __( 'Things We Are Good At', 'brandiv' );
$lead    = __( 'Getting tired of poorly executed websites, weak online presence, and insufficient leads? Join Brandiv Technologies and grow your business.', 'brandiv' );
get_template_part( 'template-parts/page', 'hero', compact( 'eyebrow', 'title', 'lead' ) );
?>

<section class="section page-section">
	<div class="container">
		<div class="services-overview-grid">
			<?php foreach ( $services as $i => $service ) : ?>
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
	</div>
</section>

<?php
get_template_part( 'template-parts/page', 'cta' );
get_footer();
