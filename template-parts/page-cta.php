<?php
/**
 * Shared bottom CTA for inner pages.
 *
 * @package Brandiv
 */
?>
<section class="section page-cta-band" id="get-proposal">
	<div class="container page-cta-inner reveal">
		<div>
			<p class="eyebrow"><?php esc_html_e( 'Got A Project For Us?', 'brandiv' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( "Let's Build Something Great Together", 'brandiv' ); ?></h2>
			<p class="section-intro"><?php esc_html_e( 'Contact on WhatsApp +92 322 1763978 for a free proposal.', 'brandiv' ); ?></p>
		</div>
		<div class="page-cta-actions">
			<a class="btn btn-primary" href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">
				<?php brandiv_the_icon( 'calendar' ); ?>
				<span><?php esc_html_e( 'Contact Now', 'brandiv' ); ?></span>
			</a>
			<a class="btn btn-ghost" href="https://wa.me/923221763978" target="_blank" rel="noopener noreferrer">
				<?php brandiv_the_icon( 'phone' ); ?>
				<span><?php esc_html_e( 'WhatsApp', 'brandiv' ); ?></span>
			</a>
		</div>
	</div>
</section>
