<?php
/**
 * FAQ with founder side visual.
 *
 * @package Brandiv
 */

$faqs = brandiv_get_posts( 'brandiv_faq' );
?>
<section class="section faq-section" id="faq">
	<div class="container faq-layout">
		<div class="faq-intro reveal">
			<h2 class="section-title"><?php echo esc_html( brandiv_option( 'faq_heading', 'Questions Before You Book A Call?' ) ); ?></h2>
			<p class="section-intro"><?php echo nl2br( esc_html( brandiv_option( 'faq_intro', 'Straight answers about our services, process, and how to get started.' ) ) ); ?></p>
			<div class="faq-side-cta">
				<div class="avatar-stack">
					<img src="<?php echo esc_url( brandiv_img( 'founder-1.jpg' ) ); ?>" alt="" width="44" height="44">
					<img src="<?php echo esc_url( brandiv_img( 'founder-2.jpg' ) ); ?>" alt="" width="44" height="44">
				</div>
				<p><?php echo esc_html( brandiv_option( 'faq_cta_label', "Can't find your answer?" ) ); ?></p>
				<a class="btn btn-primary" href="<?php echo esc_url( brandiv_option( 'faq_cta_url', 'https://wa.me/923221763978' ) ); ?>" <?php echo false !== strpos( brandiv_option( 'faq_cta_url', 'https://wa.me/923221763978' ), 'wa.me' ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>>
					<?php brandiv_the_icon( 'phone' ); ?>
					<span><?php echo esc_html( brandiv_option( 'faq_cta_text', 'WhatsApp for a free proposal' ) ); ?></span>
				</a>
			</div>
		</div>

		<?php if ( ! empty( $faqs ) ) : ?>
			<div class="faq-list reveal delay-1" data-accordion>
				<?php foreach ( $faqs as $i => $faq ) : ?>
					<details class="faq-item" <?php echo 0 === $i ? 'open' : ''; ?>>
						<summary><?php echo esc_html( get_the_title( $faq ) ); ?></summary>
						<div class="faq-answer"><?php echo wp_kses_post( wpautop( $faq->post_content ) ); ?></div>
					</details>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>