<?php
/**
 * Template Name: About Page
 * About Us — content from brandivtech.com/about/
 *
 * @package Brandiv
 */

get_header();

$eyebrow = __( 'About Us', 'brandiv' );
$title   = __( 'About Brandiv Technologies', 'brandiv' );
$lead    = __( 'Digital marketing agency in Karachi, Pakistan — providing 360° digital marketing services worldwide.', 'brandiv' );
get_template_part( 'template-parts/page', 'hero', compact( 'eyebrow', 'title', 'lead' ) );
?>

<section class="section page-section">
	<div class="container about-layout">
		<div class="about-copy reveal">
			<p class="eyebrow"><?php esc_html_e( 'Who We Are', 'brandiv' ); ?></p>
			<h2 class="section-title"><?php esc_html_e( 'About Brandiv', 'brandiv' ); ?></h2>
			<div class="entry-content">
				<p><?php esc_html_e( 'Brandiv Tech is a digital agency dealing with Brand Design, Web Development, Digital Marketing, Social Media Marketing, Video Animation, and more. Having started by highly dedicated individuals, the agency has been growing ever since — from zero clients to a strong clientele today.', 'brandiv' ); ?></p>
				<p><?php esc_html_e( 'Customer satisfaction is the most valued factor at Brandiv Tech. Our clients are our assets. To meet their specifications, we provide utmost support so they love our work.', 'brandiv' ); ?></p>
			</div>
		</div>
		<div class="about-cards reveal delay-1">
			<article class="about-card">
				<div class="card-icon"><?php brandiv_the_icon( 'award' ); ?></div>
				<h3><?php esc_html_e( 'Mission', 'brandiv' ); ?></h3>
				<p><?php esc_html_e( 'We help companies build brands, both online and offline, by providing incomparable yet engaging design and development services.', 'brandiv' ); ?></p>
			</article>
			<article class="about-card">
				<div class="card-icon"><?php brandiv_the_icon( 'globe' ); ?></div>
				<h3><?php esc_html_e( 'Vision', 'brandiv' ); ?></h3>
				<p><?php esc_html_e( 'At Brandiv Technologies our aim is to expand our horizons while providing high-quality services to clients beyond borders.', 'brandiv' ); ?></p>
			</article>
		</div>
	</div>
</section>

<section class="section page-section page-section--tint">
	<div class="container">
		<p class="eyebrow reveal"><?php esc_html_e( 'Why Choose Us', 'brandiv' ); ?></p>
		<h2 class="section-title reveal"><?php esc_html_e( 'Experts Who Go The Extra Mile', 'brandiv' ); ?></h2>
		<div class="why-grid">
			<article class="why-card reveal">
				<div class="card-icon"><?php brandiv_the_icon( 'team' ); ?></div>
				<h3><?php esc_html_e( 'Handpicked Talent', 'brandiv' ); ?></h3>
				<p><?php esc_html_e( 'Skillful designers, marketers, animators, and content writers — experts who fulfill business needs and add creative touch.', 'brandiv' ); ?></p>
			</article>
			<article class="why-card reveal delay-1">
				<div class="card-icon"><?php brandiv_the_icon( 'chart' ); ?></div>
				<h3><?php esc_html_e( 'Transparent Results', 'brandiv' ); ?></h3>
				<p><?php esc_html_e( 'We keep a strict check on demographics, update you with results and graphs in real-time, and keep metrics transparent.', 'brandiv' ); ?></p>
			</article>
			<article class="why-card reveal delay-2">
				<div class="card-icon"><?php brandiv_the_icon( 'clock' ); ?></div>
				<h3><?php esc_html_e( 'Always Available', 'brandiv' ); ?></h3>
				<p><?php esc_html_e( 'Brandiv Technology never sleeps. We are available for your digital marketing needs — contact anytime, anywhere.', 'brandiv' ); ?></p>
			</article>
		</div>
	</div>
</section>

<?php
get_template_part( 'template-parts/page', 'cta' );
get_footer();
