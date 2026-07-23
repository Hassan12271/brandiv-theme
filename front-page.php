<?php
/**
 * Front page template.
 *
 * @package Brandiv
 */

get_header();

$sections = array(
	'hero',
	'partners',
	'stats',
	'problem-intro',
	'problems',
	'solutions',
	'services',
	'industries',
	'process',
	'founders',
	'testimonials',
	'faq',
	'cta',
);

foreach ( $sections as $section ) {
	get_template_part( 'template-parts/section', $section );
}

get_footer();