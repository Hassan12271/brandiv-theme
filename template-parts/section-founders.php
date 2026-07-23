<?php
/**
 * Founders — large photo cards like sharksfluence.
 *
 * @package Brandiv
 */

$founders = brandiv_get_posts( 'brandiv_founder' );
$skills   = brandiv_option( 'founders_skills', array() );
if ( empty( $skills ) ) {
	$skills = array(
		array( 'label' => 'Digital Marketing' ),
		array( 'label' => 'Social Media' ),
		array( 'label' => 'SEO' ),
		array( 'label' => 'Web Development' ),
		array( 'label' => 'Design & Branding' ),
		array( 'label' => 'Performance Ads' ),
	);
}
$fallback_photos = array( 'founder-1.jpg', 'founder-2.jpg' );
?>
<section class="section founders-section" id="founders">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'founders_eyebrow', 'OUR TEAM' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'founders_heading', 'Passionate Specialists Behind Your Growth' ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'founders_tagline', 'Experienced digital marketers, designers, and developers working as one team.' ) ); ?></p>

		<div class="founders-layout">
			<div class="founders-copy reveal">
				<div class="founders-badge" aria-hidden="true">
					<?php brandiv_the_icon( 'team' ); ?>
				</div>
				<h3 class="founders-highlight"><?php echo esc_html( brandiv_option( 'founders_highlight', 'Karachi-based agency. Multi-industry experience. Quality solutions that build brands.' ) ); ?></h3>
				<?php if ( brandiv_option( 'founders_text', '' ) ) : ?>
					<div class="founders-text"><?php brandiv_kses( brandiv_option( 'founders_text', '' ) ); ?></div>
				<?php endif; ?>
				<ul class="skill-list">
					<?php foreach ( $skills as $skill ) : ?>
						<li><?php echo esc_html( is_array( $skill ) ? $skill['label'] : $skill ); ?></li>
					<?php endforeach; ?>
				</ul>
				<p class="founders-closing"><?php echo esc_html( brandiv_option( 'founders_closing', 'Between strategy and execution, your digital growth is in good hands.' ) ); ?></p>
			</div>

			<?php if ( ! empty( $founders ) ) : ?>
				<div class="founders-grid">
					<?php foreach ( $founders as $i => $founder ) : ?>
						<?php
						$photo = get_the_post_thumbnail_url( $founder, 'large' );
						if ( ! $photo ) {
							$photo = brandiv_img( $fallback_photos[ $i % 2 ] );
						}
						$role = brandiv_meta( $founder->ID, 'founder_role', '' );
						?>
						<article class="founder-card reveal" style="--d: <?php echo esc_attr( (string) ( $i * 0.1 ) ); ?>s">
							<div class="founder-photo">
								<img src="<?php echo esc_url( $photo ); ?>" alt="<?php echo esc_attr( get_the_title( $founder ) ); ?>" loading="lazy">
								<div class="founder-overlay">
									<h3><?php echo esc_html( get_the_title( $founder ) ); ?></h3>
									<?php if ( $role ) : ?>
										<p><?php echo esc_html( $role ); ?></p>
									<?php endif; ?>
								</div>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>