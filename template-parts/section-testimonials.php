<?php
/**
 * Testimonials — video-style Swiper cards.
 *
 * @package Brandiv
 */

$items     = brandiv_get_posts( 'brandiv_testimonial' );
$fallbacks = array( 'testimonial-1.jpg', 'testimonial-2.jpg', 'hero-creator-3.jpg', 'hero-creator-5.jpg' );
?>
<section class="section testimonials-section" id="testimonials">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'testimonials_eyebrow', 'TESTIMONIALS' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'testimonials_heading', "Case Studies Are Great. But Here's What People Actually Say About Us." ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'testimonials_intro', "Unfiltered and unscripted. Straight from the founders and marketers we've worked with. No PR team involved. Just real people telling it like it is." ) ); ?></p>
	</div>

	<?php if ( ! empty( $items ) ) : ?>
		<div class="testimonials-slider reveal swiper" data-testimonials>
			<div class="swiper-wrapper">
				<?php foreach ( $items as $i => $item ) : ?>
					<?php
					$photo = get_the_post_thumbnail_url( $item, 'large' );
					if ( ! $photo ) {
						$photo = brandiv_img( $fallbacks[ $i % count( $fallbacks ) ] );
					}
					$video = brandiv_meta( $item->ID, 'testimonial_video' );
					?>
					<div class="swiper-slide">
						<article class="testimonial-video-card">
							<div class="tv-media">
								<img src="<?php echo esc_url( $photo ); ?>" alt="" loading="lazy">
								<button type="button" class="tv-play" <?php echo $video ? 'data-video="' . esc_url( $video ) . '"' : ''; ?> aria-label="<?php esc_attr_e( 'Play testimonial', 'brandiv' ); ?>">
									<?php brandiv_the_icon( 'play' ); ?>
								</button>
							</div>
							<div class="tv-body">
								<div class="quote-mark" aria-hidden="true">“</div>
								<div class="testimonial-body"><?php echo wp_kses_post( wpautop( $item->post_content ) ); ?></div>
								<footer>
									<strong><?php echo esc_html( get_the_title( $item ) ); ?></strong>
									<span><?php echo esc_html( brandiv_meta( $item->ID, 'testimonial_role', '' ) ); ?></span>
								</footer>
							</div>
						</article>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="swiper-pagination"></div>
		</div>
	<?php endif; ?>
</section>