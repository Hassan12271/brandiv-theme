<?php
/**
 * Solutions with icons.
 *
 * @package Brandiv
 */

$solutions = brandiv_get_posts( 'brandiv_solution' );
$icons     = array( 'pipeline', 'influencer', 'ambassador', 'ownership' );
?>
<section class="section solutions-section" id="solutions">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'solutions_eyebrow', 'HOW WE SOLVE IT' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'solutions_heading', '360° Digital Marketing Solutions For All Industries' ) ); ?></h2>
		<p class="section-sub reveal delay-1"><?php echo esc_html( brandiv_option( 'solutions_subheading', 'We research your audience, then implement marketing strategies step by step.' ) ); ?></p>
		<div class="section-intro reveal delay-1"><?php brandiv_kses( brandiv_option( 'solutions_text', 'Brandiv Technologies plugs into your brand like a growth partner — strategy, creatives, ads, web, and SEO under one roof.' ) ); ?></div>

		<?php if ( ! empty( $solutions ) ) : ?>
			<div class="solutions-grid">
				<?php foreach ( $solutions as $i => $item ) : ?>
					<?php $icon = brandiv_meta( $item->ID, 'solution_icon', $icons[ $i % count( $icons ) ] ); ?>
					<article class="solution-card reveal" style="--d: <?php echo esc_attr( (string) ( $i * 0.07 ) ); ?>s">
						<div class="card-icon xl"><?php brandiv_the_icon( $icon ); ?></div>
						<h3><?php echo esc_html( get_the_title( $item ) ); ?></h3>
						<div class="solution-body"><?php echo wp_kses_post( wpautop( $item->post_content ) ); ?></div>
						<?php
						$best = brandiv_meta( $item->ID, 'solution_best_for' );
						if ( $best ) :
							?>
							<p class="best-for"><span><?php esc_html_e( 'Best for:', 'brandiv' ); ?></span> <?php echo esc_html( $best ); ?></p>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<p class="solutions-footer reveal"><strong><?php echo esc_html( brandiv_option( 'solutions_footer', 'This is what running a creator program the right way actually looks like.' ) ); ?></strong></p>
	</div>
</section>