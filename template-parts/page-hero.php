<?php
/**
 * Shared inner-page hero.
 *
 * @package Brandiv
 */

$eyebrow   = isset( $args['eyebrow'] ) ? $args['eyebrow'] : '';
$title     = isset( $args['title'] ) ? $args['title'] : get_the_title();
$lead      = isset( $args['lead'] ) ? $args['lead'] : '';
$cta_url   = isset( $args['cta_url'] ) ? $args['cta_url'] : home_url( '/contact/' );
$cta_label = isset( $args['cta_label'] ) ? $args['cta_label'] : __( 'Get Free Proposal', 'brandiv' );
$icon      = isset( $args['icon'] ) ? $args['icon'] : '';
?>
<section class="page-hero">
	<div class="container page-hero-inner">
		<?php if ( $icon ) : ?>
			<div class="page-hero-icon" aria-hidden="true">
				<?php brandiv_the_icon( $icon ); ?>
			</div>
		<?php endif; ?>

		<?php if ( $eyebrow ) : ?>
			<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="page-hero-title"><?php echo esc_html( $title ); ?></h1>
		<?php if ( $lead ) : ?>
			<p class="page-hero-lead"><?php echo esc_html( $lead ); ?></p>
		<?php endif; ?>
		<div class="page-hero-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( $cta_url ); ?>">
				<?php brandiv_the_icon( 'calendar' ); ?>
				<span><?php echo esc_html( $cta_label ); ?></span>
			</a>
			<a class="btn btn-ghost" href="https://wa.me/923221763978" target="_blank" rel="noopener noreferrer">
				<?php brandiv_the_icon( 'phone' ); ?>
				<span><?php esc_html_e( 'WhatsApp Now', 'brandiv' ); ?></span>
			</a>
		</div>
	</div>
</section>
