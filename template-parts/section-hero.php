<?php
/**
 * Hero — Brandiv Tech digital agency.
 *
 * @package Brandiv
 */

$headline = brandiv_option(
	'hero_headline',
	"Digital Marketing Solutions\nFor Brands Ready To Grow."
);
$text = brandiv_option(
	'hero_text',
	'Brandiv Technologies is a <strong class="text-primary">digital marketing agency in Karachi, Pakistan</strong>. We help businesses build strong brands with professionals across industries — delivering quality solutions that increase visibility, leads, and sales.'
);

$marquee = array(
	'hero-creator-1.jpg',
	'hero-creator-2.jpg',
	'hero-creator-3.jpg',
	'hero-creator-4.jpg',
	'hero-creator-5.jpg',
	'hero-creator-1.jpg',
	'hero-creator-2.jpg',
	'hero-creator-3.jpg',
);
$custom_marquee = brandiv_option( 'hero_marquee', array() );
?>
<section class="hero" id="top">
	<div class="hero-vectors" aria-hidden="true">
		<span class="blob blob-a"></span>
		<span class="blob blob-b"></span>
	</div>

	<div class="container hero-top">
		<div class="hero-copy reveal">
			<p class="eyebrow"><?php esc_html_e( 'Brandiv Technologies', 'brandiv' ); ?></p>
			<h1 class="hero-title"><?php echo brandiv_highlight_headline( $headline ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h1>
			<div class="hero-text"><?php brandiv_kses( $text ); ?></div>

			<div class="founder-cta-widget reveal delay-1">
				<div class="founder-cta-left">
					<div class="avatar-stack">
						<img src="<?php echo esc_url( brandiv_img( 'founder-1.jpg' ) ); ?>" alt="" width="48" height="48">
						<img src="<?php echo esc_url( brandiv_img( 'founder-2.jpg' ) ); ?>" alt="" width="48" height="48">
					</div>
					<div>
						<div class="founder-cta-label"><?php echo esc_html( brandiv_option( 'hero_primary_cta', "Let's Build Something Great" ) ); ?></div>
						<a class="founder-cta-link" href="<?php echo esc_url( brandiv_option( 'hero_primary_url', home_url( '/contact/' ) ) ); ?>">
							<?php brandiv_the_icon( 'calendar' ); ?>
							<span><?php echo esc_html( brandiv_option( 'hero_secondary_cta', 'Get Free Proposal' ) ); ?></span>
						</a>
					</div>
				</div>
			</div>

			<p class="hero-note reveal delay-2">
				<?php echo esc_html( brandiv_option( 'hero_note', 'WhatsApp +92 322 1763978 for a free proposal. Tell us about your project — we will map the right digital plan.' ) ); ?>
			</p>
		</div>

		<div class="hero-visual reveal delay-1">
			<?php
			$hero_visual = brandiv_option( 'hero_visual' );
			$hero_img    = '';

			if ( is_array( $hero_visual ) && ! empty( $hero_visual['url'] ) ) {
				$hero_img = $hero_visual['url'];
			} elseif ( is_numeric( $hero_visual ) && (int) $hero_visual > 0 ) {
				$hero_img = wp_get_attachment_image_url( (int) $hero_visual, 'large' );
			}

			if ( $hero_img ) :
				?>
				<img class="hero-banner-img float-y" src="<?php echo esc_url( $hero_img ); ?>" alt="<?php esc_attr_e( 'Digital marketing solutions', 'brandiv' ); ?>" width="520" height="480" loading="eager">
			<?php else : ?>
				<div class="hero-banner-collage float-y" aria-hidden="true">
					<div class="hero-collage-badge hero-collage-badge--roas">
						<?php brandiv_the_icon( 'chart' ); ?>
						<span><strong>360°</strong> Digital</span>
					</div>
					<div class="hero-collage-badge hero-collage-badge--views">
						<?php brandiv_the_icon( 'globe' ); ?>
						<span><strong>Karachi</strong> Agency</span>
					</div>
					<img class="hero-collage-card hero-collage-card--left" src="<?php echo esc_url( brandiv_img( 'service-ugc.jpg' ) ); ?>" alt="" width="180" height="280" loading="eager">
					<img class="hero-collage-card hero-collage-card--center" src="<?php echo esc_url( brandiv_img( 'service-influencer.jpg' ) ); ?>" alt="" width="200" height="310" loading="eager">
					<img class="hero-collage-card hero-collage-card--right" src="<?php echo esc_url( brandiv_img( 'cta-visual.jpg' ) ); ?>" alt="" width="180" height="280" loading="eager">
					<div class="hero-collage-pill"><?php esc_html_e( 'Grow Your Brand Online', 'brandiv' ); ?></div>
				</div>
			<?php endif; ?>
			<div class="platform-chips">
				<span class="chip-instagram"><?php brandiv_the_icon( 'instagram' ); ?> <span>Social</span></span>
				<span class="chip-ads"><?php brandiv_the_icon( 'ads' ); ?> <span>Ads</span></span>
				<span class="chip-seo"><?php brandiv_the_icon( 'globe' ); ?> <span>SEO &amp; Web</span></span>
			</div>
		</div>
	</div>

	<div class="ugc-marquee reveal" aria-label="<?php esc_attr_e( 'Brand work', 'brandiv' ); ?>">
		<div class="ugc-track">
			<?php
			$items = ! empty( $custom_marquee ) ? $custom_marquee : $marquee;
			$loop  = array_merge( $items, $items );
			foreach ( $loop as $item ) :
				$url = is_array( $item ) ? brandiv_image_url( $item['image'] ?? $item, '' ) : brandiv_img( $item );
				if ( ! $url ) {
					continue;
				}
				?>
				<figure class="ugc-card">
					<img src="<?php echo esc_url( $url ); ?>" alt="" loading="lazy">
					<span class="play-badge"><?php brandiv_the_icon( 'play' ); ?></span>
				</figure>
			<?php endforeach; ?>
		</div>
	</div>
</section>
