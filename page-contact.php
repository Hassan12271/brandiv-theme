<?php
/**
 * Template Name: Contact Page
 * Contact — from brandivtech.com/contact/
 *
 * @package Brandiv
 */

get_header();

$eyebrow = __( 'Contact', 'brandiv' );
$title   = __( 'Get In Touch', 'brandiv' );
$lead    = __( 'Do you want to grow your business? You are in the right place. Let’s build something great together.', 'brandiv' );
get_template_part( 'template-parts/page', 'hero', compact( 'eyebrow', 'title', 'lead' ) );
?>

<section class="section page-section" id="contact">
	<div class="container contact-page-layout">
		<div class="contact-page-info reveal">
			<p class="eyebrow"><?php esc_html_e( 'Get Free Consultations', 'brandiv' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'Submit Your Question', 'brandiv' ); ?></h2>
			<p class="section-intro"><?php esc_html_e( 'Tell us about your brand and goals. We will share a free proposal.', 'brandiv' ); ?></p>

			<ul class="contact-details">
				<li>
					<?php brandiv_the_icon( 'globe' ); ?>
					<div>
						<span class="meta-label"><?php esc_html_e( 'Location', 'brandiv' ); ?></span>
						<strong><?php esc_html_e( 'Karachi, Pakistan', 'brandiv' ); ?></strong>
					</div>
				</li>
				<li>
					<?php brandiv_the_icon( 'phone' ); ?>
					<div>
						<span class="meta-label"><?php esc_html_e( 'Phone / WhatsApp', 'brandiv' ); ?></span>
						<a href="https://wa.me/923221763978" target="_blank" rel="noopener noreferrer"><strong>+92 322 1763978</strong></a>
					</div>
				</li>
				<li>
					<?php brandiv_the_icon( 'email' ); ?>
					<div>
						<span class="meta-label"><?php esc_html_e( 'Email', 'brandiv' ); ?></span>
						<a href="mailto:info@brandivtech.com"><strong>info@brandivtech.com</strong></a>
					</div>
				</li>
			</ul>
		</div>

		<form class="contact-form reveal delay-1" id="contact-form" data-contact-form novalidate>
			<div class="form-head">
				<h3><?php esc_html_e( 'Get Free Consultation', 'brandiv' ); ?></h3>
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
				<textarea name="message" rows="4" placeholder="<?php esc_attr_e( 'Tell us about your project…', 'brandiv' ); ?>"></textarea>
			</label>
			<button type="submit" class="btn btn-primary btn-block">
				<?php brandiv_the_icon( 'calendar' ); ?>
				<span><?php esc_html_e( 'Send Request', 'brandiv' ); ?></span>
			</button>
			<p class="form-status" data-form-status role="status" aria-live="polite"></p>
		</form>
	</div>
</section>

<?php
get_footer();
