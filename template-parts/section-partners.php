<?php
/**
 * Partner logo marquee.
 *
 * @package Brandiv
 */

$partners = brandiv_option( 'partner_logos', array() );
$defaults = array(
	'partner-1.png',
	'partner-2.png',
	'partner-3.png',
	'partner-4.png',
	'partner-5.png',
	'partner-6.png',
);
?>
<section class="partners-section" id="partners">
	<div class="container">
		<p class="partners-label reveal"><?php echo esc_html( brandiv_option( 'partners_label', 'Trusted by growing brands across industries' ) ); ?></p>
	</div>
	<div class="partners-marquee" aria-hidden="true">
		<div class="partners-track">
			<?php
			$logos = ! empty( $partners ) ? $partners : $defaults;
			$loop  = array_merge( $logos, $logos );
			foreach ( $loop as $logo ) :
				$url = is_array( $logo ) ? brandiv_image_url( $logo['logo'] ?? $logo, '' ) : brandiv_img( $logo );
				if ( ! $url ) {
					continue;
				}
				?>
				<img src="<?php echo esc_url( $url ); ?>" alt="" loading="lazy">
			<?php endforeach; ?>
		</div>
	</div>
</section>