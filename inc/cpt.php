<?php
/**
 * Custom Post Types for loop content.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register all CPTs.
 */
function brandiv_register_cpts() {
	$types = array(
		'brandiv_stat'        => array(
			'label' => __( 'Stats', 'brandiv' ),
			'sing'  => __( 'Stat', 'brandiv' ),
			'icon'  => 'dashicons-chart-bar',
			'supports' => array( 'title', 'page-attributes' ),
		),
		'brandiv_problem'     => array(
			'label' => __( 'Problems', 'brandiv' ),
			'sing'  => __( 'Problem', 'brandiv' ),
			'icon'  => 'dashicons-warning',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'brandiv_solution'    => array(
			'label' => __( 'Solutions', 'brandiv' ),
			'sing'  => __( 'Solution', 'brandiv' ),
			'icon'  => 'dashicons-lightbulb',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
		'brandiv_service'     => array(
			'label' => __( 'Services', 'brandiv' ),
			'sing'  => __( 'Service', 'brandiv' ),
			'icon'  => 'dashicons-portfolio',
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		),
		'brandiv_process'     => array(
			'label' => __( 'Process Steps', 'brandiv' ),
			'sing'  => __( 'Process Step', 'brandiv' ),
			'icon'  => 'dashicons-editor-ol',
			'supports' => array( 'title', 'page-attributes' ),
		),
		'brandiv_founder'     => array(
			'label' => __( 'Founders', 'brandiv' ),
			'sing'  => __( 'Founder', 'brandiv' ),
			'icon'  => 'dashicons-groups',
			'supports' => array( 'title', 'thumbnail', 'page-attributes' ),
		),
		'brandiv_testimonial' => array(
			'label' => __( 'Testimonials', 'brandiv' ),
			'sing'  => __( 'Testimonial', 'brandiv' ),
			'icon'  => 'dashicons-format-quote',
			'supports' => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
		),
		'brandiv_faq'         => array(
			'label' => __( 'FAQs', 'brandiv' ),
			'sing'  => __( 'FAQ', 'brandiv' ),
			'icon'  => 'dashicons-editor-help',
			'supports' => array( 'title', 'editor', 'page-attributes' ),
		),
	);

	foreach ( $types as $slug => $args ) {
		register_post_type(
			$slug,
			array(
				'labels'              => array(
					'name'          => $args['label'],
					'singular_name' => $args['sing'],
					'add_new_item'  => sprintf( __( 'Add New %s', 'brandiv' ), $args['sing'] ),
					'edit_item'     => sprintf( __( 'Edit %s', 'brandiv' ), $args['sing'] ),
					'all_items'     => $args['label'],
				),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => true,
				'show_in_rest'        => true,
				'menu_icon'           => $args['icon'],
				'supports'            => $args['supports'],
				'has_archive'         => false,
				'exclude_from_search' => true,
				'publicly_queryable'  => false,
			)
		);
	}

	register_taxonomy(
		'process_program',
		'brandiv_process',
		array(
			'labels'            => array(
				'name'          => __( 'Programs', 'brandiv' ),
				'singular_name' => __( 'Program', 'brandiv' ),
			),
			'public'            => false,
			'show_ui'           => true,
			'show_admin_column' => true,
			'hierarchical'      => true,
			'show_in_rest'      => true,
		)
	);
}
add_action( 'init', 'brandiv_register_cpts' );

/**
 * Query helper for ordered CPT posts.
 *
 * @param string $post_type CPT slug.
 * @param int    $limit     Posts per page.
 * @param array  $tax_query Optional tax query.
 * @return WP_Post[]
 */
function brandiv_get_posts( $post_type, $limit = -1, $tax_query = array() ) {
	$args = array(
		'post_type'      => $post_type,
		'posts_per_page' => $limit,
		'post_status'    => 'publish',
		'orderby'        => 'menu_order title',
		'order'          => 'ASC',
	);

	if ( ! empty( $tax_query ) ) {
		$args['tax_query'] = $tax_query; // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
	}

	return get_posts( $args );
}