</main>

<footer class="site-footer">
	<div class="container footer-grid footer-grid--pages">
		<div class="footer-brand reveal">
			<a class="site-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<img src="<?php echo esc_url( brandiv_logo_url() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>" width="200" height="48">
			</a>
			<p class="footer-copy"><?php echo esc_html( brandiv_option( 'footer_blurb', 'Brandiv Technologies is a digital agency helping your business make a brand. Professionals across industries deliver quality solutions.' ) ); ?></p>
			<p class="footer-location"><?php echo esc_html( brandiv_option( 'footer_location', 'Karachi, Pakistan' ) ); ?></p>
		</div>

		<div class="footer-links reveal">
			<span class="meta-label"><?php esc_html_e( 'Quick Links', 'brandiv' ); ?></span>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'brandiv' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/services/' ) ); ?>"><?php esc_html_e( 'Services', 'brandiv' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>"><?php esc_html_e( 'About', 'brandiv' ); ?></a>
			<a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>"><?php esc_html_e( 'Contact', 'brandiv' ); ?></a>
		</div>

		<div class="footer-links reveal">
			<span class="meta-label"><?php esc_html_e( 'Services', 'brandiv' ); ?></span>
			<?php foreach ( brandiv_theme_service_pages() as $svc ) : ?>
				<a href="<?php echo esc_url( $svc['url'] ); ?>"><?php echo esc_html( $svc['title'] ); ?></a>
			<?php endforeach; ?>
		</div>

		<div class="footer-contact reveal">
			<div class="footer-meta">
				<span class="meta-label"><?php echo esc_html( brandiv_option( 'footer_email_label', 'Email' ) ); ?></span>
				<a href="mailto:<?php echo esc_attr( brandiv_option( 'footer_email', 'info@brandivtech.com' ) ); ?>">
					<?php brandiv_the_icon( 'email' ); ?>
					<?php echo esc_html( brandiv_option( 'footer_email', 'info@brandivtech.com' ) ); ?>
				</a>
			</div>
			<div class="footer-meta">
				<span class="meta-label"><?php echo esc_html( brandiv_option( 'footer_phone_label', 'Phone / WhatsApp' ) ); ?></span>
				<a href="https://wa.me/<?php echo esc_attr( preg_replace( '/[^0-9]/', '', brandiv_option( 'footer_phone', '+92 322 1763978' ) ) ); ?>" target="_blank" rel="noopener noreferrer">
					<?php brandiv_the_icon( 'phone' ); ?>
					<?php echo esc_html( brandiv_option( 'footer_phone', '+92 322 1763978' ) ); ?>
				</a>
			</div>
			<?php
			$socials = brandiv_option( 'footer_socials', array() );
			if ( empty( $socials ) ) {
				$socials = array(
					array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/', 'icon' => 'meta' ),
					array( 'label' => 'Instagram', 'url' => 'https://www.instagram.com/', 'icon' => 'instagram' ),
					array( 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/', 'icon' => 'linkedin' ),
				);
			}
			?>
			<div class="footer-socials">
				<span class="meta-label"><?php esc_html_e( 'Follow Us', 'brandiv' ); ?></span>
				<div class="footer-social-icons">
					<?php foreach ( $socials as $social ) : ?>
						<a href="<?php echo esc_url( $social['url'] ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( $social['label'] ); ?>">
							<?php brandiv_the_icon( ! empty( $social['icon'] ) ? $social['icon'] : 'spark' ); ?>
						</a>
					<?php endforeach; ?>
				</div>
			</div>
		</div>
	</div>
	<div class="container footer-bottom">
		<p><?php echo esc_html( brandiv_option( 'footer_copyright', '© Brandiv Technologies. All rights reserved.' ) ); ?></p>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
