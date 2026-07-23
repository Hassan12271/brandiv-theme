<?php
/**
 * Stats strip.
 *
 * @package Brandiv
 */

$stats      = brandiv_get_posts( 'brandiv_stat' );
$stat_icons = array( 'users', 'award', 'globe', 'clock', 'spark' );
if ( empty( $stats ) ) {
	return;
}
?>
<section class="section stats-section" id="stats">
	<div class="container">
		<h2 class="section-title center reveal">
			<?php echo esc_html( brandiv_option( 'stats_heading', 'A Passionate Digital Agency In Karachi, Pakistan' ) ); ?>
		</h2>
		<div class="stats-grid">
			<?php foreach ( $stats as $i => $stat ) : ?>
				<div class="stat-item reveal" style="--d: <?php echo esc_attr( (string) ( $i * 0.08 ) ); ?>s">
					<div class="stat-icon"><?php brandiv_the_icon( $stat_icons[ $i % count( $stat_icons ) ] ); ?></div>
					<div class="stat-value" data-count><?php echo esc_html( brandiv_meta( $stat->ID, 'stat_value', get_the_title( $stat ) ) ); ?></div>
					<div class="stat-label"><?php echo esc_html( brandiv_meta( $stat->ID, 'stat_label', '' ) ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
		<div class="platform-row reveal">
			<span class="platform-badge platform-badge--instagram" title="Instagram"><?php brandiv_the_icon( 'instagram', 'lg' ); ?></span>
			<span class="platform-badge platform-badge--tiktok" title="TikTok"><?php brandiv_the_icon( 'tiktok', 'lg' ); ?></span>
			<span class="platform-badge platform-badge--youtube" title="YouTube"><?php brandiv_the_icon( 'youtube', 'lg' ); ?></span>
			<span class="platform-badge platform-badge--meta" title="Meta"><?php brandiv_the_icon( 'meta', 'lg' ); ?></span>
		</div>
	</div>
</section>