<?php
/**
 * Final CTA with visual collage + form.
 *
 * @package Brandiv
 */

$perks = brandiv_option( 'cta_perks', array() );
if ( empty( $perks ) ) {
	$perks = array(
		array( 'label' => 'Free proposal' ),
		array( 'label' => 'WhatsApp support' ),
		array( 'label' => 'No obligation' ),
	);
}
?>
<section class="section cta-section" id="contact">
	<div class="cta-bg" aria-hidden="true"></div>
	<div class="container cta-layout">
		<div class="cta-copy reveal">
			<p class="cta-eyebrow"><?php echo esc_html( brandiv_option( 'cta_eyebrow', 'Got A Project For Us?' ) ); ?></p>
			<h2 class="section-title"><?php echo brandiv_highlight_headline( brandiv_option( 'cta_heading', "Let's Build Something Great Together" ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></h2>
			<p class="section-intro"><?php echo esc_html( brandiv_option( 'cta_text', 'Get a free proposal. Tell us about your brand — we will recommend the right digital marketing plan.' ) ); ?></p>

			<div class="cta-visual-stack">
				<img src="<?php echo esc_url( brandiv_img( 'cta-visual.jpg' ) ); ?>" alt="" loading="lazy">
				<img src="<?php echo esc_url( brandiv_img( 'hero-creator-2.jpg' ) ); ?>" alt="" loading="lazy">
				<img src="<?php echo esc_url( brandiv_img( 'service-ugc.jpg' ) ); ?>" alt="" loading="lazy">
			</div>

			<ul class="perk-list">
				<?php foreach ( $perks as $perk ) : ?>
					<li><?php brandiv_the_icon( 'spark' ); ?> <?php echo esc_html( is_array( $perk ) ? $perk['label'] : $perk ); ?></li>
				<?php endforeach; ?>
			</ul>
			<p class="cta-whatsapp">
				<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
					<?php brandiv_the_icon( 'calendar' ); ?>
					<span><?php esc_html_e( 'Open contact page', 'brandiv' ); ?></span>
				</a>
				&nbsp;·&nbsp;
				<a href="https://wa.me/923221763978" target="_blank" rel="noopener noreferrer">
					<?php brandiv_the_icon( 'phone' ); ?>
					<span><?php esc_html_e( 'WhatsApp +92 322 1763978', 'brandiv' ); ?></span>
				</a>
			</p>
		</div>

		<form class="contact-form reveal delay-1" id="contact-form" data-contact-form novalidate>
			<div class="form-head">
				<div class="avatar-stack">
					<img src="<?php echo esc_url( brandiv_img( 'founder-1.jpg' ) ); ?>" alt="" width="40" height="40">
					<img src="<?php echo esc_url( brandiv_img( 'founder-2.jpg' ) ); ?>" alt="" width="40" height="40">
				</div>
				<h3><?php echo esc_html( brandiv_option( 'form_title', 'Get Free Consultation' ) ); ?></h3>
			</div>
			<label>
				<span><?php esc_html_e( 'Name', 'brandiv' ); ?></span>
				<input type="text" name="name" required autocomplete="name">
			</label>
			<label>
				<span><?php esc_html_e( 'Email', 'brandiv' ); ?></span>
				<input type="email" name="email" required autocomplete="email">
			</label>
			<label>
				<span><?php esc_html_e( 'Phone', 'brandiv' ); ?></span>
				<input type="tel" name="phone" autocomplete="tel">
			</label>
			<label>
				<span><?php esc_html_e( 'Message', 'brandiv' ); ?></span>
				<textarea name="message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about your brand & ad spend…', 'brandiv' ); ?>"></textarea>
			</label>
			<button type="submit" class="btn btn-primary btn-block">
				<?php brandiv_the_icon( 'calendar' ); ?>
				<span><?php esc_html_e( 'Send Request', 'brandiv' ); ?></span>
			</button>
			<p class="form-status" data-form-status role="status" aria-live="polite"></p>
		</form>
	</div>
</section>