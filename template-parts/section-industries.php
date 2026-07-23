<?php
/**
 * Industries we cover — from brandivtech.com.
 *
 * @package Brandiv
 */

$industries = brandiv_option(
	'industries_list',
	array(
		array( 'label' => 'E-Commerce' ),
		array( 'label' => 'Real Estate' ),
		array( 'label' => 'Food Industry' ),
		array( 'label' => 'Educational Institute' ),
		array( 'label' => 'Healthcare Center' ),
		array( 'label' => 'New Business' ),
		array( 'label' => 'Beauty Care Center' ),
		array( 'label' => 'Tour & Travel' ),
		array( 'label' => 'Gaming Industry' ),
	)
);
if ( empty( $industries ) || ! is_array( $industries ) ) {
	$industries = array(
		array( 'label' => 'E-Commerce' ),
		array( 'label' => 'Real Estate' ),
		array( 'label' => 'Food Industry' ),
		array( 'label' => 'Educational Institute' ),
		array( 'label' => 'Healthcare Center' ),
		array( 'label' => 'New Business' ),
		array( 'label' => 'Beauty Care Center' ),
		array( 'label' => 'Tour & Travel' ),
		array( 'label' => 'Gaming Industry' ),
	);
}
?>
<section class="section industries-section" id="industries">
	<div class="container">
		<p class="eyebrow reveal"><?php echo esc_html( brandiv_option( 'industries_eyebrow', 'WE COVER ALL INDUSTRIES' ) ); ?></p>
		<h2 class="section-title reveal"><?php echo esc_html( brandiv_option( 'industries_heading', 'Custom Digital Solutions For Every Business' ) ); ?></h2>
		<p class="section-intro reveal delay-1"><?php echo esc_html( brandiv_option( 'industries_intro', 'Brandiv Technologies is a digital marketing agency in Karachi, Pakistan. We provide custom and diverse solutions for companies across industries.' ) ); ?></p>

		<div class="industries-grid">
			<?php foreach ( $industries as $i => $item ) : ?>
				<?php
				$label = is_array( $item ) ? ( $item['label'] ?? '' ) : $item;
				if ( ! $label ) {
					continue;
				}
				?>
				<div class="industry-card reveal" style="--d: <?php echo esc_attr( (string) ( $i * 0.05 ) ); ?>s">
					<span class="industry-icon"><?php brandiv_the_icon( 'spark' ); ?></span>
					<span class="industry-label"><?php echo esc_html( $label ); ?></span>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
