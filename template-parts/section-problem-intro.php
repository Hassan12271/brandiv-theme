<?php
/**
 * Problem intro with visual.
 *
 * @package Brandiv
 */

$defaults = array(
	array( 'icon' => 'chart', 'text' => 'Weak online presence — competitors show up, you stay invisible' ),
	array( 'icon' => 'camera', 'text' => 'Outdated website that does not convert visitors into leads' ),
	array( 'icon' => 'team', 'text' => 'Social & ads without a system — posting, but not growing' ),
);

$pain_points = brandiv_option( 'problem_intro_points', $defaults );
if ( ! is_array( $pain_points ) || empty( array_filter( $pain_points ) ) ) {
	$pain_points = $defaults;
}

$lead = brandiv_option( 'problem_intro_lead', '' );
if ( ! $lead ) {
	$legacy = brandiv_option( 'problem_intro_text', '' );
	$lead   = $legacy ? strtok( $legacy, "\n" ) : 'Poorly executed websites, inconsistent social, and no clear marketing system hold growth back. Brandiv Technologies fixes that end-to-end.';
}

$visual = brandiv_option( 'problem_intro_visual' );
$img    = brandiv_image_url( $visual, 'problem-visual.jpg' );
?>
<section class="section problem-intro" id="problem-intro">
	<div class="container">
		<div class="problem-intro-head reveal">
			<p class="eyebrow"><?php echo esc_html( brandiv_option( 'problem_intro_eyebrow', 'THE REALITY' ) ); ?></p>
			<h2 class="section-title problem-intro-title"><?php echo esc_html( brandiv_option( 'problem_intro_title', 'Tired of weak online presence and not enough leads?' ) ); ?></h2>
		</div>

		<div class="problem-intro-layout">
			<div class="problem-intro-visual reveal">
				<div class="intro-visual">
					<img src="<?php echo esc_url( $img ); ?>" alt="" loading="lazy">
					<span class="chaos-badge"><?php esc_html_e( "There's no system. Just chaos.", 'brandiv' ); ?></span>
				</div>
				<div class="intro-float intro-float--dm">
					<?php brandiv_the_icon( 'email' ); ?>
					<span><?php esc_html_e( 'Cold DMs', 'brandiv' ); ?></span>
				</div>
				<div class="intro-float intro-float--ghost">
					<?php brandiv_the_icon( 'burn' ); ?>
					<span><?php esc_html_e( 'Ghosted', 'brandiv' ); ?></span>
				</div>
			</div>

			<div class="problem-intro-content reveal delay-1">
				<p class="lead"><?php echo esc_html( brandiv_option( 'problem_intro_subtitle', "You're a business owner — not a full digital department." ) ); ?></p>
				<p class="problem-intro-lead"><?php echo esc_html( $lead ); ?></p>

				<ul class="problem-pain-list">
					<?php foreach ( $pain_points as $point ) : ?>
						<?php
						$icon = is_array( $point ) ? ( $point['icon'] ?? 'spark' ) : 'spark';
						$text = is_array( $point ) ? ( $point['text'] ?? $point['label'] ?? '' ) : $point;
						if ( ! $text ) {
							continue;
						}
						?>
						<li>
							<span class="pain-icon"><?php brandiv_the_icon( $icon ); ?></span>
							<span><?php echo esc_html( $text ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>

				<div class="chaos-callout">
					<?php brandiv_the_icon( 'burn' ); ?>
					<div>
						<strong><?php esc_html_e( "There's no system.", 'brandiv' ); ?></strong>
						<span><?php esc_html_e( 'Just chaos.', 'brandiv' ); ?></span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
