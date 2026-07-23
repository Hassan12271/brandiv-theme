<?php
/**
 * Template Name: Service Detail
 * Individual service page (Digital, Social, SEO, Web, Design).
 *
 * @package Brandiv
 */

get_header();

$slug    = get_post_field( 'post_name', get_the_ID() );
$service = brandiv_get_service_page_data( $slug );

// Resolve icon from service list.
$icon = 'spark';
foreach ( brandiv_theme_service_pages() as $item ) {
	if ( $item['slug'] === $slug ) {
		$icon = $item['icon'];
		break;
	}
}

get_template_part(
	'template-parts/page',
	'hero',
	array(
		'eyebrow' => __( 'Service', 'brandiv' ),
		'title'   => $service['title'],
		'lead'    => $service['lead'],
		'icon'    => $icon,
	)
);
?>

<section class="section page-section page-section--tint">
	<div class="container">
		<p class="eyebrow"><?php esc_html_e( 'What We Offer', 'brandiv' ); ?></p>
		<h2 class="section-title"><?php echo esc_html( $service['features_heading'] ); ?></h2>
		<?php if ( ! empty( $service['features'] ) ) : ?>
			<div class="service-features-grid">
				<?php foreach ( $service['features'] as $i => $feature ) : ?>
					<article class="service-feature-card">
						<div class="card-icon"><?php brandiv_the_icon( ! empty( $feature['icon'] ) ? $feature['icon'] : 'spark' ); ?></div>
						<h3><?php echo esc_html( $feature['title'] ); ?></h3>
						<p><?php echo esc_html( $feature['text'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>

<section class="section page-section">
	<div class="container service-detail-layout">
		<div class="service-detail-main">
			<?php if ( ! empty( $service['intro'] ) ) : ?>
				<p class="eyebrow"><?php esc_html_e( 'Overview', 'brandiv' ); ?></p>
				<div class="entry-content">
					<?php echo wp_kses_post( wpautop( $service['intro'] ) ); ?>
				</div>
			<?php endif; ?>

			<?php if ( have_posts() ) : ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php if ( trim( get_the_content() ) ) : ?>
						<div class="entry-content service-extra-content">
							<?php the_content(); ?>
						</div>
					<?php endif; ?>
				<?php endwhile; ?>
			<?php endif; ?>
		</div>

		<aside class="service-detail-side">
			<div class="service-side-card">
				<h3><?php esc_html_e( 'All Services', 'brandiv' ); ?></h3>
				<ul class="service-side-nav">
					<?php foreach ( brandiv_theme_service_pages() as $item ) : ?>
						<li class="<?php echo ( $item['slug'] === $slug ) ? 'is-active' : ''; ?>">
							<a href="<?php echo esc_url( $item['url'] ); ?>">
								<span class="service-side-icon"><?php brandiv_the_icon( $item['icon'] ); ?></span>
								<span><?php echo esc_html( $item['title'] ); ?></span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
				<a class="btn btn-primary btn-block" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php brandiv_the_icon( 'calendar' ); ?>
					<span><?php esc_html_e( 'Get Start', 'brandiv' ); ?></span>
				</a>
			</div>
		</aside>
	</div>
</section>

<?php
get_template_part( 'template-parts/page', 'cta' );
get_footer();
