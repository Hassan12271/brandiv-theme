<?php
/**
 * Multi-page service content helpers (from brandivtech.com).
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Service pages list for nav / overview.
 *
 * @return array
 */
function brandiv_theme_service_pages() {
	$base = array(
		array(
			'slug'    => 'digital-marketing',
			'title'   => 'Digital Marketing',
			'excerpt' => '360° digital strategies to grow your brand, reach the right audience, and boost sales.',
			'icon'    => 'pipeline',
		),
		array(
			'slug'    => 'social-media-marketing',
			'title'   => 'Social Media Marketing',
			'excerpt' => 'Creative social strategies on Facebook, Instagram, LinkedIn, YouTube, Twitter & TikTok.',
			'icon'    => 'influencer',
		),
		array(
			'slug'    => 'seo',
			'title'   => 'Search Engine Optimization',
			'excerpt' => 'On-page, off-page, technical & local SEO to rank on Google’s first page.',
			'icon'    => 'chart',
		),
		array(
			'slug'    => 'web-development',
			'title'   => 'Web Development',
			'excerpt' => 'WordPress, Shopify, e-commerce, custom & landing pages that convert.',
			'icon'    => 'ownership',
		),
		array(
			'slug'    => 'design-branding',
			'title'   => 'Design & Branding',
			'excerpt' => 'Logo, company profile, social creatives, brochures & brand identity.',
			'icon'    => 'ambassador',
		),
	);

	foreach ( $base as &$item ) {
		$page = get_page_by_path( $item['slug'] );
		$item['url'] = $page ? get_permalink( $page ) : home_url( '/' . $item['slug'] . '/' );
	}
	unset( $item );

	return $base;
}

/**
 * Full service page data by slug.
 *
 * @param string $slug Page slug.
 * @return array
 */
function brandiv_get_service_page_data( $slug ) {
	$all = array(
		'digital-marketing' => array(
			'title'            => 'Digital Marketing Services',
			'lead'             => 'Do you want to grow your business through digital marketing? Brandiv Tech delivers a strong 360° digital marketing strategy so your brand can be found wherever your customers are.',
			'intro'            => "You are starting a business or a company that you wish flourishes soon and turns into a brand? You need a strong 360 digital marketing strategy to break the ice and overrule other brands.\n\nInternet algorithms work amazingly — but you must have the right command over them. Building a business is hectic; following every strategy alone is hard. Brandiv Technologies knows how to handle your target audience and deliver high conversion rates.",
			'features_heading' => 'Our 360° Digital Marketing Toolkit',
			'features'         => array(
				array( 'icon' => 'chart', 'title' => 'SEO', 'text' => 'Rank on Google’s first page with keyword strategy, content, and technical optimization so customers find you first.' ),
				array( 'icon' => 'spark', 'title' => 'PPC / Google Ads', 'text' => 'High-converting ads and landing pages. We organize keywords so you get intent traffic — and Google charges less per click when quality is high.' ),
				array( 'icon' => 'influencer', 'title' => 'Social Media Marketing', 'text' => 'Creative campaigns on Facebook, LinkedIn, Instagram, Twitter, YouTube, and TikTok for awareness, traffic, and sales.' ),
				array( 'icon' => 'camera', 'title' => 'Content Marketing', 'text' => 'Engaging multimedia content that builds brand awareness, more clicks, and revenue — not just traffic.' ),
			),
		),
		'social-media-marketing' => array(
			'title'            => 'Social Media Marketing Services',
			'lead'             => 'Reach new audiences and stay connected with people who already follow you. Innovative social strategies that make your brand more active and memorable.',
			'intro'            => "Social media marketing spreads your business, creates brand awareness, drives traffic, and enhances sales. Brandiv Tech offers a creative team that markets your business on Facebook, LinkedIn, Instagram, Twitter, YouTube, and TikTok.\n\nWe connect your brand with new customers using emotional and factual ads so new and previous customers become long-term buyers.",
			'features_heading' => 'Social Platforms We Grow',
			'features'         => array(
				array( 'icon' => 'meta', 'title' => 'Facebook Marketing', 'text' => 'Brand awareness and sales ads for startups and growing brands on the world’s largest audience network.' ),
				array( 'icon' => 'instagram', 'title' => 'Instagram Marketing', 'text' => 'Optimized profiles and strategies that put your brand message in front of potential customers.' ),
				array( 'icon' => 'linkedin', 'title' => 'LinkedIn Marketing', 'text' => 'B2B leads, brand authority, career & product promotion with LinkedIn organic and paid strategies.' ),
				array( 'icon' => 'youtube', 'title' => 'YouTube Marketing', 'text' => 'Script, produce, and manage YouTube ads, channel growth, and video editing for maximum reach.' ),
				array( 'icon' => 'twitter', 'title' => 'Twitter Marketing', 'text' => 'Organic + paid strategies to build relationships, generate leads, and boost online presence.' ),
				array( 'icon' => 'pipeline', 'title' => 'Social Media Management', 'text' => 'Active management of your accounts — if you are not present on social, you are missing sales.' ),
			),
		),
		'seo' => array(
			'title'            => 'Search Engine Optimization Services',
			'lead'             => 'Take your website to Google’s first page. We plan and optimize your site so potential customers find you on search.',
			'intro'            => "Without SEO, even great content won’t rank on page one. Most customers only browse the first pages — and most clicks go to top results.\n\nBrandiv Tech offers SEO strategies so your business shows up for the keywords your customers search.",
			'features_heading' => 'SEO Services We Provide',
			'features'         => array(
				array( 'icon' => 'check', 'title' => 'On-Page SEO', 'text' => 'Audits, keyword research, content & meta optimization, SSL, mobile optimization, and analytics tracking.' ),
				array( 'icon' => 'globe', 'title' => 'Off-Page SEO', 'text' => 'Relevant, authoritative backlinks that help search engines understand and trust your brand.' ),
				array( 'icon' => 'ownership', 'title' => 'Technical SEO', 'text' => 'Site architecture, crawlability, indexing fixes, and protection against harmful algorithm changes.' ),
				array( 'icon' => 'award', 'title' => 'Local SEO', 'text' => 'Rank in local/mobile search for Karachi and nearby customers — more footfall and local leads.' ),
			),
		),
		'web-development' => array(
			'title'            => 'Web Development Services',
			'lead'             => 'A business without a website doesn’t exist. We design and develop powerful digital platforms with great UI/UX.',
			'intro'            => "Brandiv Technologies offers tools and techniques to build, enhance, and manage your website — static or dynamic — with strong front-end and back-end.\n\nWe work with WordPress, Shopify, JavaScript, PHP, Node.js, MongoDB, and more so your site stays fast and doesn’t die with time.",
			'features_heading' => 'Web Solutions',
			'features'         => array(
				array( 'icon' => 'ownership', 'title' => 'E-Commerce Websites', 'text' => 'Smooth, customer-friendly online stores for small and large businesses.' ),
				array( 'icon' => 'pipeline', 'title' => 'WordPress Websites', 'text' => 'Responsive, lightweight, premium themes tailored to your audience and business needs.' ),
				array( 'icon' => 'spark', 'title' => 'Custom Website Design', 'text' => 'Built with modern stacks — PHP, Node.js, HTML5, Angular, .NET, WordPress, and more.' ),
				array( 'icon' => 'chart', 'title' => 'Landing Pages', 'text' => 'High-converting landing pages that introduce your offer fast and drive leads and sales.' ),
				array( 'icon' => 'check', 'title' => 'Responsive Design', 'text' => 'Flawless experience on phones, tablets, and desktops.' ),
				array( 'icon' => 'clock', 'title' => 'Website Maintenance', 'text' => 'Content updates, fixes, and ongoing support so your site stays current and reliable.' ),
			),
		),
		'design-branding' => array(
			'title'            => 'Design & Branding Services',
			'lead'             => 'Branding is why people choose to work with you. Strong guidelines make marketing memorable for your target audience.',
			'intro'            => "We create logos, images, animations, vectors, graphic design, brochures, business cards, and unique brand imagery that links to what your customer wants.\n\nOur goal: help your audience recognize your brand in a creative way — memorable communication that sticks.",
			'features_heading' => 'Design Services',
			'features'         => array(
				array( 'icon' => 'ambassador', 'title' => 'Logo Design', 'text' => 'Professional brand identity — colors and marks that tell your story at first glance.' ),
				array( 'icon' => 'team', 'title' => 'Company Profile', 'text' => 'Well-designed profiles with history, management, mission, vision, and services.' ),
				array( 'icon' => 'instagram', 'title' => 'Social Media Design', 'text' => 'Covers, profile visuals, and creatives that clean up cluttered timelines.' ),
				array( 'icon' => 'camera', 'title' => 'Brochure & Flyer Design', 'text' => 'Custom corporate materials that deliver the right brand message to your audience.' ),
			),
		),
	);

	$fallback = array(
		'title'            => get_the_title(),
		'lead'             => '',
		'intro'            => '',
		'features_heading' => __( 'What We Offer', 'brandiv' ),
		'features'         => array(),
	);

	return isset( $all[ $slug ] ) ? $all[ $slug ] : $fallback;
}
