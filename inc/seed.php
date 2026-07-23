<?php
/**
 * Seed default CPT content on theme activation.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Run seeder once.
 */
function brandiv_maybe_seed() {
	if ( get_option( 'brandiv_seeded_v3' ) ) {
		return;
	}
	if ( ! get_option( 'brandiv_seeded_v2' ) ) {
		brandiv_seed_content();
		update_option( 'brandiv_seeded_v1', 1 );
		update_option( 'brandiv_seeded_v2', 1 );
	}
	brandiv_seed_pages_and_menu();
	update_option( 'brandiv_seeded_v3', 1 );
}
add_action( 'after_switch_theme', 'brandiv_maybe_seed' );

/**
 * Also seed on init if empty (first load without switch).
 */
function brandiv_seed_if_empty() {
	if ( ! get_option( 'brandiv_seeded_v2' ) ) {
		if ( get_option( 'brandiv_seeded_v1' ) ) {
			brandiv_reseed_agency_content();
			update_option( 'brandiv_seeded_v2', 1 );
		} else {
			$existing = get_posts(
				array(
					'post_type'      => 'brandiv_stat',
					'posts_per_page' => 1,
					'post_status'    => 'any',
					'fields'         => 'ids',
				)
			);
			if ( empty( $existing ) ) {
				brandiv_seed_content();
				update_option( 'brandiv_seeded_v1', 1 );
				update_option( 'brandiv_seeded_v2', 1 );
			}
		}
	}

	if ( ! get_option( 'brandiv_seeded_v3' ) ) {
		brandiv_seed_pages_and_menu();
		update_option( 'brandiv_seeded_v3', 1 );
	}
}
add_action( 'init', 'brandiv_seed_if_empty', 20 );

/**
 * Delete theme CPT posts so we can re-seed cleanly.
 */
function brandiv_clear_cpt_content() {
	$types = array(
		'brandiv_stat',
		'brandiv_problem',
		'brandiv_solution',
		'brandiv_service',
		'brandiv_process',
		'brandiv_founder',
		'brandiv_testimonial',
		'brandiv_faq',
	);
	foreach ( $types as $type ) {
		$posts = get_posts(
			array(
				'post_type'      => $type,
				'posts_per_page' => -1,
				'post_status'    => 'any',
				'fields'         => 'ids',
			)
		);
		foreach ( $posts as $pid ) {
			wp_delete_post( (int) $pid, true );
		}
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'process_program',
			'hide_empty' => false,
			'fields'     => 'ids',
		)
	);
	if ( ! is_wp_error( $terms ) ) {
		foreach ( $terms as $term_id ) {
			wp_delete_term( (int) $term_id, 'process_program' );
		}
	}
}

/**
 * Re-seed for existing sites (v1 → agency content).
 */
function brandiv_reseed_agency_content() {
	brandiv_clear_cpt_content();
	brandiv_seed_content( true );
}

/**
 * Insert default posts + option defaults.
 *
 * @param bool $skip_front Skip front page option updates when reseeding.
 */
function brandiv_seed_content( $skip_front = false ) {
	$stats = array(
		array( '360°', 'Digital Marketing Solutions' ),
		array( '9+', 'Industries We Serve' ),
		array( 'Karachi', 'Based Digital Agency' ),
		array( '5+', 'Core Service Verticals' ),
		array( '100%', 'Dedicated Team Support' ),
	);
	foreach ( $stats as $i => $stat ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'brandiv_stat',
				'post_title'  => $stat[0],
				'post_status' => 'publish',
				'menu_order'  => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'stat_value', $stat[0], $id );
			update_field( 'stat_label', $stat[1], $id );
		} elseif ( $id ) {
			update_post_meta( $id, 'stat_value', $stat[0] );
			update_post_meta( $id, 'stat_label', $stat[1] );
		}
	}

	$problems = array(
		array(
			'Weak online presence is costing you customers',
			"Your competitors show up on Google, social, and ads — while your brand stays invisible.\n\nWithout a clear digital strategy, leads dry up and trust never builds.",
			'',
			'chart',
		),
		array(
			'Poorly executed websites kill conversions',
			"Slow pages, unclear messaging, and outdated design turn visitors away before they ever contact you.\n\nA beautiful site that does not convert is still a problem.",
			'',
			'camera',
		),
		array(
			'Social media without a system is just noise',
			"Random posts. No content calendar. No ads strategy.\n\nYou are posting — but you are not growing, and you are not measuring what works.",
			'',
			'team',
		),
		array(
			'SEO feels like a black box',
			"You know ranking matters, but keyword research, on-page fixes, and link building keep getting delayed.\n\nMeanwhile competitors own page one.",
			'',
			'legal',
		),
		array(
			'Not enough qualified leads',
			"Traffic without intent is vanity.\n\nYou need campaigns that reach the right audience in Karachi — and across Pakistan — with offers that convert.",
			'',
			'burn',
		),
	);
	foreach ( $problems as $i => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'brandiv_problem',
				'post_title'   => $item[0],
				'post_content' => $item[1],
				'post_status'  => 'publish',
				'menu_order'   => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'problem_highlight', $item[2], $id );
			update_field( 'problem_icon', $item[3], $id );
		} elseif ( $id ) {
			update_post_meta( $id, 'problem_icon', $item[3] );
		}
	}

	$solutions = array(
		array(
			'360° Digital Marketing, Built Around Your Brand',
			"We research your audience, plan the strategy, then execute across channels — ads, social, SEO, and web — so every piece works together.\n\nNot random tactics. A full growth system.",
			'Growing brands in Karachi & Pakistan',
			'pipeline',
		),
		array(
			'Social + Ads That Actually Generate Leads',
			"Content calendars, creative, and paid campaigns managed end-to-end.\n\nYou get consistent presence and measurable results — not guesswork.",
			'Businesses that need more inquiries',
			'influencer',
		),
		array(
			'Websites & Branding That Convert',
			"Modern design, clear messaging, and performance-focused development.\n\nYour site becomes a sales asset — not just a brochure.",
			'Brands ready to look premium online',
			'ambassador',
		),
		array(
			'SEO That Compounds Over Time',
			"Keyword strategy, on-page optimization, and technical fixes that help you rank and stay visible.\n\nSustainable traffic — not one-off spikes.",
			'Local & national search growth',
			'ownership',
		),
	);
	foreach ( $solutions as $i => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'brandiv_solution',
				'post_title'   => $item[0],
				'post_content' => $item[1],
				'post_status'  => 'publish',
				'menu_order'   => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'solution_best_for', $item[2], $id );
			update_field( 'solution_icon', $item[3], $id );
		} elseif ( $id ) {
			update_post_meta( $id, 'solution_best_for', $item[2] );
			update_post_meta( $id, 'solution_icon', $item[3] );
		}
	}

	$services = array(
		array(
			'Digital Marketing That Moves The Needle',
			'Digital Marketing',
			'Full-funnel campaigns from research to results',
			'Strategy, paid media, and performance tracking to grow your brand and boost sales with the right audience.',
			array(
				'You need a clear digital growth plan',
				'Ads and channels feel scattered',
				'You want measurable ROI, not vanity metrics',
				'Ready for a partner who owns execution',
			),
		),
		array(
			'Social Media Marketing That Builds Brands',
			'Social Media Marketing',
			'Content, community, and paid social — managed',
			'Consistent creative, posting, and campaigns across platforms so your brand stays visible and engaging.',
			array(
				'Inconsistent posting or weak engagement',
				'Need content + ads under one roof',
				'Want a professional brand presence',
				'Selling locally or nationwide on social',
			),
		),
		array(
			'SEO That Gets You Found',
			'Search Engine Optimization',
			'Rank higher. Get qualified traffic.',
			'Keyword research, on-page SEO, and technical improvements that help customers find you on Google.',
			array(
				'Competitors rank above you',
				'Website traffic is low or irrelevant',
				'You want long-term organic growth',
				'Local SEO for Karachi / Pakistan matters',
			),
		),
		array(
			'Web Development Built For Growth',
			'Web Development',
			'Fast, modern sites that convert visitors',
			'Custom websites designed to look sharp, load fast, and turn traffic into leads and sales.',
			array(
				'Your current site feels outdated',
				'Need WordPress or custom builds',
				'Mobile experience must be excellent',
				'Want forms, CTAs, and tracking wired in',
			),
		),
		array(
			'Design & Branding That Stands Out',
			'Design & Branding',
			'Identity, creatives, and visual systems',
			'Logos, brand guidelines, and marketing creatives that make your business look premium and consistent.',
			array(
				'Brand looks inconsistent online',
				'Need fresh creatives for ads & social',
				'Rebranding or launching something new',
				'Want design that matches your ambition',
			),
		),
	);
	foreach ( $services as $i => $item ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'brandiv_service',
				'post_title'   => $item[0],
				'post_content' => $item[3],
				'post_status'  => 'publish',
				'menu_order'   => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'service_tag', $item[1], $id );
			update_field( 'service_subtitle', $item[2], $id );
			$rows = array();
			foreach ( $item[4] as $point ) {
				$rows[] = array( 'point' => $point );
			}
			update_field( 'service_who', $rows, $id );
		}
	}

	$dm_term = term_exists( 'Digital Growth Program', 'process_program' );
	if ( ! $dm_term ) {
		$dm_term = wp_insert_term( 'Digital Growth Program', 'process_program' );
	}
	$web_term = term_exists( 'Website & Brand Program', 'process_program' );
	if ( ! $web_term ) {
		$web_term = wp_insert_term( 'Website & Brand Program', 'process_program' );
	}
	$dm_id  = is_array( $dm_term ) ? (int) $dm_term['term_id'] : (int) $dm_term;
	$web_id = is_array( $web_term ) ? (int) $web_term['term_id'] : (int) $web_term;

	$steps = array(
		array( '01', 'Discover Your Brand & Audience' ),
		array( '02', 'Plan Strategy & Channel Mix' ),
		array( '03', 'Execute Campaigns & Creatives' ),
		array( '04', 'Measure, Optimize, Scale' ),
	);
	foreach ( array( $dm_id, $web_id ) as $term_id ) {
		foreach ( $steps as $i => $step ) {
			$id = wp_insert_post(
				array(
					'post_type'   => 'brandiv_process',
					'post_title'  => $step[1],
					'post_status' => 'publish',
					'menu_order'  => $i,
				)
			);
			if ( $id ) {
				wp_set_object_terms( $id, array( $term_id ), 'process_program' );
				if ( function_exists( 'update_field' ) ) {
					update_field( 'process_number', $step[0], $id );
					update_field( 'process_title', $step[1], $id );
				} else {
					update_post_meta( $id, 'process_number', $step[0] );
					update_post_meta( $id, 'process_title', $step[1] );
				}
			}
		}
	}

	$founders = array(
		array( 'Brandiv Team', 'Digital Specialists' ),
		array( 'Strategy Desk', 'Growth & Creative' ),
	);
	foreach ( $founders as $i => $f ) {
		$id = wp_insert_post(
			array(
				'post_type'   => 'brandiv_founder',
				'post_title'  => $f[0],
				'post_status' => 'publish',
				'menu_order'  => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'founder_role', $f[1], $id );
		} elseif ( $id ) {
			update_post_meta( $id, 'founder_role', $f[1] );
		}
	}

	$testimonials = array(
		array(
			'Local Business Owner',
			'Karachi Client',
			'Brandiv helped us build a proper digital presence — website, social, and leads. Clear communication and solid delivery.',
		),
		array(
			'Growing Brand',
			'E-Commerce Partner',
			'From ads to creative, they handled the full stack. We finally have a system instead of random marketing experiments.',
		),
	);
	foreach ( $testimonials as $i => $t ) {
		$id = wp_insert_post(
			array(
				'post_type'    => 'brandiv_testimonial',
				'post_title'   => $t[0],
				'post_content' => $t[2],
				'post_status'  => 'publish',
				'menu_order'   => $i,
			)
		);
		if ( $id && function_exists( 'update_field' ) ) {
			update_field( 'testimonial_role', $t[1], $id );
		} elseif ( $id ) {
			update_post_meta( $id, 'testimonial_role', $t[1] );
		}
	}

	$faqs = array(
		array(
			'What services does Brandiv Technologies offer?',
			'We offer Digital Marketing, Social Media Marketing, SEO, Web Development, and Design & Branding — full 360° digital solutions for businesses in Karachi and across Pakistan.',
		),
		array(
			'Where is Brandiv based?',
			'We are a digital marketing agency based in Karachi, Pakistan, working with local and national brands across industries.',
		),
		array(
			'Which industries do you work with?',
			'E-commerce, real estate, food, education, healthcare, beauty, travel, gaming, new businesses, and more. We tailor solutions to your industry.',
		),
		array(
			'How do I get a free proposal?',
			'WhatsApp us on +92 322 1763978 or use the contact form on this site. Tell us about your project and we will share a free proposal.',
		),
		array(
			'Do you build websites as well as run ads?',
			'Yes. We handle web development and branding alongside performance marketing so your full digital stack works together.',
		),
		array(
			'How soon can we start?',
			'After a short discovery call we outline scope, timeline, and investment — then kick off strategy and creatives quickly.',
		),
	);
	foreach ( $faqs as $i => $faq ) {
		wp_insert_post(
			array(
				'post_type'    => 'brandiv_faq',
				'post_title'   => $faq[0],
				'post_content' => $faq[1],
				'post_status'  => 'publish',
				'menu_order'   => $i,
			)
		);
	}

	if ( function_exists( 'update_field' ) ) {
		brandiv_seed_options();
	}

	if ( $skip_front ) {
		return;
	}

	$front = get_page_by_path( 'home' );
	if ( ! $front ) {
		$front_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => 'Home',
				'post_name'    => 'home',
				'post_status'  => 'publish',
				'post_content' => '',
			)
		);
	} else {
		$front_id = $front->ID;
	}
	if ( $front_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
	}
}

/**
 * Homepage / theme option defaults from brandivtech.com.
 */
function brandiv_seed_options() {
	if ( ! function_exists( 'update_field' ) ) {
		return;
	}

	update_field( 'hero_headline', "Digital Marketing Solutions\nFor Brands Ready To Grow.", 'option' );
	update_field( 'hero_text', 'Brandiv Technologies is a <strong class="text-primary">digital marketing agency in Karachi, Pakistan</strong>. We help businesses build strong brands with professionals across industries — delivering quality solutions that increase visibility, leads, and sales.', 'option' );
	update_field( 'hero_primary_cta', "Let's Build Something Great", 'option' );
	update_field( 'hero_primary_url', home_url( '/contact/' ), 'option' );
	update_field( 'hero_secondary_cta', 'Get Free Proposal', 'option' );
	update_field( 'hero_secondary_url', home_url( '/contact/' ), 'option' );
	update_field( 'hero_note', 'WhatsApp +92 322 1763978 for a free proposal. Tell us about your project — we will map the right digital plan.', 'option' );

	update_field( 'partners_label', 'Trusted by growing brands across industries', 'option' );

	update_field( 'stats_heading', 'A Passionate Digital Agency In Karachi, Pakistan', 'option' );

	update_field( 'problem_intro_eyebrow', 'THE REALITY', 'option' );
	update_field( 'problem_intro_title', 'Tired of weak online presence and not enough leads?', 'option' );
	update_field( 'problem_intro_subtitle', "You're a business owner — not a full digital department.", 'option' );
	update_field( 'problem_intro_lead', 'Poorly executed websites, inconsistent social, and no clear marketing system hold growth back. Brandiv Technologies fixes that end-to-end.', 'option' );

	update_field( 'problems_eyebrow', 'PROBLEM', 'option' );
	update_field( 'problems_heading', 'Still Guessing At Digital? That\'s The Problem.', 'option' );
	update_field( 'problems_intro', 'Most brands in Karachi struggle with at least a few of these right now.', 'option' );

	update_field( 'solutions_eyebrow', 'HOW WE SOLVE IT', 'option' );
	update_field( 'solutions_heading', '360° Digital Marketing Solutions For All Industries', 'option' );
	update_field( 'solutions_subheading', 'We research your audience, then implement marketing strategies step by step.', 'option' );
	update_field( 'solutions_text', 'Brandiv Technologies plugs into your brand like a growth partner — strategy, creatives, ads, web, and SEO under one roof.', 'option' );
	update_field( 'solutions_footer', 'This is what running digital the right way actually looks like.', 'option' );

	update_field( 'services_eyebrow', 'THINGS WE ARE GOOD AT', 'option' );
	update_field( 'services_heading', 'Leading-Edge Services To Grow Your Business', 'option' );
	update_field( 'services_intro', 'Digital Marketing, Social Media, SEO, Web Development, and Design & Branding — built to increase business and boost sales.', 'option' );

	update_field( 'industries_eyebrow', 'WE COVER ALL INDUSTRIES', 'option' );
	update_field( 'industries_heading', 'Custom Digital Solutions For Every Business', 'option' );
	update_field( 'industries_intro', 'Brandiv Technologies provides custom and diverse solutions for companies across industries in Pakistan.', 'option' );
	update_field(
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
		),
		'option'
	);

	update_field( 'process_eyebrow', 'PROCESS', 'option' );
	update_field( 'process_heading', 'How We Deliver Results', 'option' );
	update_field( 'process_intro', 'A clear process from research to execution — so campaigns improve every month.', 'option' );

	update_field( 'founders_eyebrow', 'OUR TEAM', 'option' );
	update_field( 'founders_heading', 'Passionate Specialists Behind Your Growth', 'option' );
	update_field( 'founders_tagline', 'Experienced digital marketers, designers, and developers working as one team.', 'option' );
	update_field( 'founders_highlight', 'Karachi-based agency. Multi-industry experience. Quality solutions that build brands.', 'option' );
	update_field( 'founders_closing', 'Between strategy and execution, your digital growth is in good hands.', 'option' );
	update_field(
		'founders_skills',
		array(
			array( 'label' => 'Digital Marketing' ),
			array( 'label' => 'Social Media' ),
			array( 'label' => 'SEO' ),
			array( 'label' => 'Web Development' ),
			array( 'label' => 'Design & Branding' ),
			array( 'label' => 'Performance Ads' ),
		),
		'option'
	);

	update_field( 'testimonials_eyebrow', 'TESTIMONIALS', 'option' );
	update_field( 'testimonials_heading', 'What Clients Say About Working With Us', 'option' );
	update_field( 'testimonials_intro', 'Real feedback from brands we have helped grow online.', 'option' );

	update_field( 'faq_heading', 'Questions Before You Book A Call?', 'option' );
	update_field( 'faq_intro', 'Straight answers about our services, process, and how to get started.', 'option' );
	update_field( 'faq_cta_label', "Can't find your answer?", 'option' );
	update_field( 'faq_cta_text', 'WhatsApp for a free proposal', 'option' );
	update_field( 'faq_cta_url', 'https://wa.me/923221763978', 'option' );

	update_field( 'cta_eyebrow', 'Got A Project For Us?', 'option' );
	update_field( 'cta_heading', "Let's Build Something Great Together", 'option' );
	update_field( 'cta_text', 'Get a free proposal. Tell us about your brand — we will recommend the right digital marketing plan.', 'option' );
	update_field( 'form_title', 'Get Free Consultation', 'option' );
	update_field(
		'cta_perks',
		array(
			array( 'label' => 'Free proposal' ),
			array( 'label' => 'WhatsApp support' ),
			array( 'label' => 'No obligation' ),
		),
		'option'
	);

	update_field( 'header_cta_text', 'Get Free Proposal', 'option' );
	update_field( 'header_cta_url', home_url( '/contact/' ), 'option' );
	update_field( 'footer_email', 'info@brandivtech.com', 'option' );
	update_field( 'footer_phone', '+92 322 1763978', 'option' );
	update_field( 'footer_copyright', '© Brandiv Technologies. All rights reserved.', 'option' );
	update_field( 'to_email', 'info@brandivtech.com', 'option' );
	update_field( 'from_email', 'info@brandivtech.com', 'option' );
	update_field( 'from_name', 'Brandiv Technologies', 'option' );

	update_field(
		'footer_socials',
		array(
			array( 'label' => 'Facebook', 'url' => 'https://www.facebook.com/', 'icon' => 'meta' ),
			array( 'label' => 'Instagram', 'url' => 'https://www.instagram.com/', 'icon' => 'instagram' ),
			array( 'label' => 'LinkedIn', 'url' => 'https://www.linkedin.com/', 'icon' => 'linkedin' ),
			array( 'label' => 'Twitter', 'url' => 'https://twitter.com/', 'icon' => 'twitter' ),
		),
		'option'
	);
}

/**
 * Create multi-page structure + primary menu (like brandivtech.com).
 */
function brandiv_seed_pages_and_menu() {
	$pages = array(
		array(
			'title'    => 'Services',
			'slug'     => 'services',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-services.php',
		),
		array(
			'title'    => 'Digital Marketing',
			'slug'     => 'digital-marketing',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-service.php',
		),
		array(
			'title'    => 'Social Media Marketing',
			'slug'     => 'social-media-marketing',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-service.php',
		),
		array(
			'title'    => 'Search Engine Optimization',
			'slug'     => 'seo',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-service.php',
		),
		array(
			'title'    => 'Web Development',
			'slug'     => 'web-development',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-service.php',
		),
		array(
			'title'    => 'Design & Branding',
			'slug'     => 'design-branding',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-service.php',
		),
		array(
			'title'    => 'About Us',
			'slug'     => 'about-us',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-about.php',
		),
		array(
			'title'    => 'Contact',
			'slug'     => 'contact',
			'content'  => '',
			'parent'   => 0,
			'template' => 'page-contact.php',
		),
	);

	$ids = array();

	// Ensure home exists as front page.
	$front = get_page_by_path( 'home' );
	if ( ! $front ) {
		$front_id = wp_insert_post(
			array(
				'post_type'   => 'page',
				'post_title'  => 'Home',
				'post_name'   => 'home',
				'post_status' => 'publish',
			)
		);
	} else {
		$front_id = $front->ID;
	}
	if ( $front_id ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $front_id );
		$ids['home'] = (int) $front_id;
	}

	foreach ( $pages as $page ) {
		$existing = get_page_by_path( $page['slug'] );
		if ( $existing ) {
			$ids[ $page['slug'] ] = (int) $existing->ID;
			update_post_meta( $existing->ID, '_wp_page_template', $page['template'] );
			continue;
		}

		$parent_id = 0;
		if ( ! empty( $page['parent'] ) && isset( $ids[ $page['parent'] ] ) ) {
			$parent_id = $ids[ $page['parent'] ];
		} elseif ( ! empty( $page['parent'] ) ) {
			$parent_page = get_page_by_path( $page['parent'] );
			$parent_id   = $parent_page ? (int) $parent_page->ID : 0;
		}

		$new_id = wp_insert_post(
			array(
				'post_type'    => 'page',
				'post_title'   => $page['title'],
				'post_name'    => $page['slug'],
				'post_content' => $page['content'],
				'post_status'  => 'publish',
				'post_parent'  => $parent_id,
			)
		);

		if ( $new_id && ! is_wp_error( $new_id ) ) {
			$ids[ $page['slug'] ] = (int) $new_id;
			update_post_meta( $new_id, '_wp_page_template', $page['template'] );
		}
	}

	// Primary menu.
	$menu_name = 'Brandiv Primary';
	$menu      = wp_get_nav_menu_object( $menu_name );
	if ( ! $menu ) {
		$menu_id = wp_create_nav_menu( $menu_name );
	} else {
		$menu_id = (int) $menu->term_id;
		$items   = wp_get_nav_menu_items( $menu_id );
		if ( $items ) {
			foreach ( $items as $item ) {
				wp_delete_post( $item->ID, true );
			}
		}
	}

	if ( ! is_wp_error( $menu_id ) && $menu_id ) {
		$order = 1;
		$top   = array(
			'home'     => 'Home',
			'services' => 'Services',
			'about-us' => 'About Us',
			'contact'  => 'Contact',
		);

		$parent_items = array();
		foreach ( $top as $slug => $label ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			$item_id = wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => $label,
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-position'  => $order++,
				)
			);
			if ( ! is_wp_error( $item_id ) ) {
				$parent_items[ $slug ] = $item_id;
			}
		}

		$service_children = array(
			'digital-marketing',
			'social-media-marketing',
			'seo',
			'web-development',
			'design-branding',
		);
		$services_parent = isset( $parent_items['services'] ) ? $parent_items['services'] : 0;
		foreach ( $service_children as $slug ) {
			if ( empty( $ids[ $slug ] ) ) {
				continue;
			}
			wp_update_nav_menu_item(
				$menu_id,
				0,
				array(
					'menu-item-title'     => get_the_title( $ids[ $slug ] ),
					'menu-item-object'    => 'page',
					'menu-item-object-id' => $ids[ $slug ],
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
					'menu-item-parent-id' => $services_parent,
					'menu-item-position'  => $order++,
				)
			);
		}

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = (int) $menu_id;
		$locations['footer']  = (int) $menu_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	if ( function_exists( 'update_field' ) ) {
		update_field( 'header_cta_url', home_url( '/contact/' ), 'option' );
		update_field( 'hero_primary_url', home_url( '/contact/' ), 'option' );
		update_field( 'hero_secondary_url', home_url( '/contact/' ), 'option' );
		update_field( 'faq_cta_url', home_url( '/contact/' ), 'option' );
	}

	flush_rewrite_rules( false );
}

