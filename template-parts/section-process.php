<?php
/**
 * Process steps.
 *
 * @package Brandiv
 */

$terms = get_terms(
	array(
		'taxonomy'   => 'process_program',
		'hide_empty' => true,
	)
);
?>
<section class="section process-section" id="process">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'process_eyebrow', 'PROCESS' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'process_heading', 'How We Deliver Results' ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'process_intro', 'A clear process from research to execution — so campaigns improve every month.' ) ); ?></p>

		<?php if ( ! empty( $terms ) && ! is_wp_error( $terms ) ) : ?>
			<div class="process-tabs reveal" data-tabs>
				<div class="tab-list" role="tablist">
					<?php foreach ( $terms as $i => $term ) : ?>
						<button type="button" class="tab-btn<?php echo 0 === $i ? ' is-active' : ''; ?>" role="tab" aria-selected="<?php echo 0 === $i ? 'true' : 'false'; ?>" data-tab="<?php echo esc_attr( $term->slug ); ?>">
							<?php echo esc_html( $term->name ); ?>
						</button>
					<?php endforeach; ?>
				</div>

				<?php foreach ( $terms as $i => $term ) : ?>
					<?php
					$steps = brandiv_get_posts(
						'brandiv_process',
						-1,
						array(
							array(
								'taxonomy' => 'process_program',
								'field'    => 'term_id',
								'terms'    => $term->term_id,
							),
						)
					);
					?>
					<div class="tab-panel<?php echo 0 === $i ? ' is-active' : ''; ?>" data-panel="<?php echo esc_attr( $term->slug ); ?>" <?php echo 0 === $i ? '' : 'hidden'; ?>>
						<div class="process-steps">
							<?php foreach ( $steps as $si => $step ) : ?>
								<div class="process-step reveal" style="--d: <?php echo esc_attr( (string) ( $si * 0.08 ) ); ?>s">
									<span class="step-num"><?php echo esc_html( brandiv_meta( $step->ID, 'process_number', str_pad( (string) ( $si + 1 ), 2, '0', STR_PAD_LEFT ) ) ); ?></span>
									<div class="step-icon"><?php brandiv_the_icon( array( 'team', 'check', 'camera', 'pipeline' )[ $si % 4 ] ); ?></div>
									<h3><?php echo esc_html( brandiv_meta( $step->ID, 'process_title', get_the_title( $step ) ) ); ?></h3>
									<?php if ( $si < count( $steps ) - 1 ) : ?>
										<span class="step-connector" aria-hidden="true"></span>
									<?php endif; ?>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>