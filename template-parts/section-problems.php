<?php
/**
 * Problems with icons.
 *
 * @package Brandiv
 */

$problems = brandiv_get_posts( 'brandiv_problem' );
$icons    = array( 'team', 'legal', 'camera', 'chart', 'burn' );
?>
<section class="section problems-section" id="problems">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'problems_eyebrow', 'PROBLEM' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'problems_heading', "Still Guessing At Digital? That's The Problem." ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'problems_intro', 'Most brands in Karachi struggle with at least a few of these right now.' ) ); ?></p>

		<?php if ( ! empty( $problems ) ) : ?>
			<div class="problems-grid">
				<?php foreach ( $problems as $i => $problem ) : ?>
					<?php
					$icon = brandiv_meta( $problem->ID, 'problem_icon', $icons[ $i % count( $icons ) ] );
					?>
					<article class="problem-card reveal" style="--d: <?php echo esc_attr( (string) ( $i * 0.06 ) ); ?>s">
						<div class="card-icon"><?php brandiv_the_icon( $icon ); ?></div>
						<h3><?php echo esc_html( get_the_title( $problem ) ); ?></h3>
						<div class="problem-body"><?php echo wp_kses_post( wpautop( $problem->post_content ) ); ?></div>
					</article>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>