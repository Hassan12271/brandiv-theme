<?php
/**
 * Local ACF field groups.
 *
 * @package Brandiv
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register ACF local field groups.
 */
function brandiv_register_acf_fields() {
	if ( ! function_exists( 'acf_add_local_field_group' ) ) {
		return;
	}

	// Header.
	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_header',
			'title'  => 'Header Settings',
			'fields' => array(
				array(
					'key'   => 'field_header_logo',
					'label' => 'Logo',
					'name'  => 'header_logo',
					'type'  => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),
				array(
					'key'   => 'field_header_cta_text',
					'label' => 'CTA Button Text',
					'name'  => 'header_cta_text',
					'type'  => 'text',
					'default_value' => 'Schedule Strategy Call',
				),
				array(
					'key'   => 'field_header_cta_url',
					'label' => 'CTA Button URL',
					'name'  => 'header_cta_url',
					'type'  => 'text',
					'default_value' => '#contact',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'brandiv-header',
					),
				),
			),
		)
	);

	// Footer.
	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_footer',
			'title'  => 'Footer Settings',
			'fields' => array(
				array(
					'key'   => 'field_footer_email_label',
					'label' => 'Email Label',
					'name'  => 'footer_email_label',
					'type'  => 'text',
					'default_value' => 'Email',
				),
				array(
					'key'   => 'field_footer_email',
					'label' => 'Email Address',
					'name'  => 'footer_email',
					'type'  => 'email',
					'default_value' => 'info@brandiv.tech',
				),
				array(
					'key'   => 'field_footer_phone_label',
					'label' => 'Phone Label',
					'name'  => 'footer_phone_label',
					'type'  => 'text',
					'default_value' => 'Phone',
				),
				array(
					'key'   => 'field_footer_phone',
					'label' => 'Phone Number',
					'name'  => 'footer_phone',
					'type'  => 'text',
					'default_value' => '+1 (987) 765-6541',
				),
				array(
					'key'   => 'field_footer_copyright',
					'label' => 'Copyright Text',
					'name'  => 'footer_copyright',
					'type'  => 'text',
					'default_value' => '© Brandiv Technologies. All rights reserved.',
				),
				array(
					'key'          => 'field_footer_socials',
					'label'        => 'Social Links',
					'name'         => 'footer_socials',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Social',
					'sub_fields'   => array(
						array(
							'key'   => 'field_social_label',
							'label' => 'Label',
							'name'  => 'label',
							'type'  => 'text',
						),
						array(
							'key'   => 'field_social_url',
							'label' => 'URL',
							'name'  => 'url',
							'type'  => 'url',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'brandiv-footer',
					),
				),
			),
		)
	);

	// SMTP.
	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_smtp',
			'title'  => 'SMTP & Email Settings',
			'fields' => array(
				array(
					'key'   => 'field_smtp_host',
					'label' => 'SMTP Host',
					'name'  => 'smtp_host',
					'type'  => 'text',
					'instructions' => 'e.g. smtp.gmail.com or smtp.mailgun.org',
				),
				array(
					'key'   => 'field_smtp_port',
					'label' => 'SMTP Port',
					'name'  => 'smtp_port',
					'type'  => 'number',
					'default_value' => 587,
				),
				array(
					'key'           => 'field_smtp_encryption',
					'label'         => 'Encryption',
					'name'          => 'smtp_encryption',
					'type'          => 'select',
					'choices'       => array(
						'tls'  => 'TLS',
						'ssl'  => 'SSL',
						'none' => 'None',
					),
					'default_value' => 'tls',
				),
				array(
					'key'           => 'field_smtp_auth',
					'label'         => 'Use SMTP Auth',
					'name'          => 'smtp_auth',
					'type'          => 'true_false',
					'default_value' => 1,
					'ui'            => 1,
				),
				array(
					'key'   => 'field_smtp_username',
					'label' => 'SMTP Username',
					'name'  => 'smtp_username',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_smtp_password',
					'label' => 'SMTP Password',
					'name'  => 'smtp_password',
					'type'  => 'password',
				),
				array(
					'key'   => 'field_from_email',
					'label' => 'From Email',
					'name'  => 'from_email',
					'type'  => 'email',
					'instructions' => 'Email address used as the sender.',
				),
				array(
					'key'   => 'field_from_name',
					'label' => 'From Name',
					'name'  => 'from_name',
					'type'  => 'text',
					'default_value' => 'Brandiv Technologies',
				),
				array(
					'key'   => 'field_to_email',
					'label' => 'To Email',
					'name'  => 'to_email',
					'type'  => 'email',
					'instructions' => 'Where contact form submissions are delivered.',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'brandiv-smtp',
					),
				),
			),
		)
	);

	// Homepage sections.
	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_homepage',
			'title'  => 'Homepage Sections',
			'fields' => array(
				array(
					'key'   => 'field_tab_hero',
					'label' => 'Hero',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_hero_headline',
					'label' => 'Headline',
					'name'  => 'hero_headline',
					'type'  => 'textarea',
					'rows'  => 3,
					'default_value' => "UGC And Influencer Marketing\nFor D2C Brands Who Are Done Figuring It Out Themselves.",
				),
				array(
					'key'   => 'field_hero_text',
					'label' => 'Supporting Text',
					'name'  => 'hero_text',
					'type'  => 'wysiwyg',
					'tabs'  => 'all',
					'toolbar' => 'basic',
					'media_upload' => 0,
					'default_value' => "You've got a proven product and an active ad account doing <strong>\$500K–\$5M.</strong><br><br>What you don't have is time to <strong>source, brief, and manage creators</strong> on top of everything else. Brandiv becomes your embedded <strong>UGC</strong> and <strong>influencer team</strong>, running everything end-to-end, every single month.",
				),
				array(
					'key'   => 'field_hero_primary_cta',
					'label' => 'Primary CTA Text',
					'name'  => 'hero_primary_cta',
					'type'  => 'text',
					'default_value' => "Let's Build Your Strategy",
				),
				array(
					'key'   => 'field_hero_primary_url',
					'label' => 'Primary CTA URL',
					'name'  => 'hero_primary_url',
					'type'  => 'text',
					'default_value' => '#contact',
				),
				array(
					'key'   => 'field_hero_secondary_cta',
					'label' => 'Secondary CTA Text',
					'name'  => 'hero_secondary_cta',
					'type'  => 'text',
					'default_value' => 'Schedule Strategy Call',
				),
				array(
					'key'   => 'field_hero_secondary_url',
					'label' => 'Secondary CTA URL',
					'name'  => 'hero_secondary_url',
					'type'  => 'text',
					'default_value' => '#contact',
				),
				array(
					'key'   => 'field_hero_note',
					'label' => 'Hero Note',
					'name'  => 'hero_note',
					'type'  => 'textarea',
					'rows'  => 2,
					'default_value' => "Half an hour. We'll tell you what's broken, what's fixable, and what a real creator pipeline looks like for a brand your size.",
				),
				array(
					'key'           => 'field_hero_visual',
					'label'         => 'Hero Banner Image',
					'name'          => 'hero_visual',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
					'instructions'  => 'Right-side hero visual. Leave empty to use the default creator phones illustration.',
				),
				array(
					'key'          => 'field_hero_marquee',
					'label'        => 'Hero UGC Marquee Images',
					'name'         => 'hero_marquee',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Image',
					'sub_fields'   => array(
						array(
							'key'           => 'field_marquee_image',
							'label'         => 'Image',
							'name'          => 'image',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
						),
					),
				),
				array(
					'key'   => 'field_tab_partners',
					'label' => 'Partners',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_partners_label',
					'label' => 'Partners Label',
					'name'  => 'partners_label',
					'type'  => 'text',
					'default_value' => 'Trusted by growth-stage D2C brands',
				),
				array(
					'key'          => 'field_partner_logos',
					'label'        => 'Partner Logos',
					'name'         => 'partner_logos',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Logo',
					'sub_fields'   => array(
						array(
							'key'           => 'field_partner_logo',
							'label'         => 'Logo',
							'name'          => 'logo',
							'type'          => 'image',
							'return_format' => 'array',
							'preview_size'  => 'thumbnail',
						),
					),
				),

				array(
					'key'   => 'field_tab_stats',
					'label' => 'Stats',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_stats_heading',
					'label' => 'Stats Heading',
					'name'  => 'stats_heading',
					'type'  => 'text',
					'default_value' => 'This is What 5 Years of Doing it Right Looks Like.',
				),

				array(
					'key'   => 'field_tab_problem_intro',
					'label' => 'Problem Intro',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_problem_intro_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'problem_intro_eyebrow',
					'type'  => 'text',
					'default_value' => 'THE REALITY',
				),
				array(
					'key'   => 'field_problem_intro_title',
					'label' => 'Title',
					'name'  => 'problem_intro_title',
					'type'  => 'text',
					'default_value' => "Creator sourcing is eating your week",
				),
				array(
					'key'   => 'field_problem_intro_subtitle',
					'label' => 'Subtitle',
					'name'  => 'problem_intro_subtitle',
					'type'  => 'text',
					'default_value' => "You're a founder, not a talent agent.",
				),
				array(
					'key'   => 'field_problem_intro_lead',
					'label' => 'Lead Paragraph',
					'name'  => 'problem_intro_lead',
					'type'  => 'textarea',
					'rows'  => 3,
					'default_value' => "But somehow you're spending hours hunting creators, writing cold DMs, and getting ghosted by half of them.",
				),
				array(
					'key'   => 'field_problem_intro_text',
					'label' => 'Text (legacy)',
					'name'  => 'problem_intro_text',
					'type'  => 'textarea',
					'default_value' => "But somehow you're spending hours hunting creators, writing cold DMs, and getting ghosted by half of them.\n\nThere's no system.\nJust chaos.",
				),
				array(
					'key'          => 'field_problem_intro_points',
					'label'        => 'Pain Points',
					'name'         => 'problem_intro_points',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Point',
					'sub_fields'   => array(
						array(
							'key'   => 'field_pain_icon',
							'label' => 'Icon Key',
							'name'  => 'icon',
							'type'  => 'text',
							'instructions' => 'team, camera, chart, burn, legal, etc.',
						),
						array(
							'key'   => 'field_pain_text',
							'label' => 'Text',
							'name'  => 'text',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'           => 'field_problem_intro_visual',
					'label'         => 'Visual Image',
					'name'          => 'problem_intro_visual',
					'type'          => 'image',
					'return_format' => 'array',
					'preview_size'  => 'medium',
				),

				array(
					'key'   => 'field_tab_problems',
					'label' => 'Problems Section',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_problems_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'problems_eyebrow',
					'type'  => 'text',
					'default_value' => 'PROBLEM',
				),
				array(
					'key'   => 'field_problems_heading',
					'label' => 'Heading',
					'name'  => 'problems_heading',
					'type'  => 'text',
					'default_value' => "Still Doing This Yourself? That's the Problem.",
				),
				array(
					'key'   => 'field_problems_intro',
					'label' => 'Intro',
					'name'  => 'problems_intro',
					'type'  => 'textarea',
					'default_value' => 'Most D2C brands at your stage are dealing with at least three of these right now.',
				),

				array(
					'key'   => 'field_tab_solutions',
					'label' => 'Solutions',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_solutions_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'solutions_eyebrow',
					'type'  => 'text',
					'default_value' => 'HOW WE SOLVE IT',
				),
				array(
					'key'   => 'field_solutions_heading',
					'label' => 'Heading',
					'name'  => 'solutions_heading',
					'type'  => 'text',
					'default_value' => "You Don't Need Another Agency. You Need Someone Who Actually Owns It.",
				),
				array(
					'key'   => 'field_solutions_subheading',
					'label' => 'Subheading',
					'name'  => 'solutions_subheading',
					'type'  => 'text',
					'default_value' => 'Most agencies take your brief, deliver some content, and leave you to figure out the rest.',
				),
				array(
					'key'   => 'field_solutions_text',
					'label' => 'Body Text',
					'name'  => 'solutions_text',
					'type'  => 'wysiwyg',
					'toolbar' => 'basic',
					'media_upload' => 0,
					'default_value' => 'Brandiv plugs into your brand like a core team member and runs the whole creator program, so you never have to touch it.<br><br>We embed into your brand, learn your voice, your audience, your product, then run your creator program end-to-end. Sourcing, briefing, content approvals, reporting, ambassador and affiliate development across YouTube, Instagram, and TikTok.',
				),
				array(
					'key'   => 'field_solutions_footer',
					'label' => 'Footer Line',
					'name'  => 'solutions_footer',
					'type'  => 'text',
					'default_value' => 'This is what running a creator program the right way actually looks like.',
				),

				array(
					'key'   => 'field_tab_services',
					'label' => 'Services',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_services_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'services_eyebrow',
					'type'  => 'text',
					'default_value' => 'THINGS WE ARE GOOD AT',
				),
				array(
					'key'   => 'field_services_heading',
					'label' => 'Heading',
					'name'  => 'services_heading',
					'type'  => 'text',
					'default_value' => 'Leading-Edge Services To Grow Your Business',
				),
				array(
					'key'   => 'field_services_intro',
					'label' => 'Intro',
					'name'  => 'services_intro',
					'type'  => 'textarea',
					'default_value' => 'Digital Marketing, Social Media, SEO, Web Development, and Design & Branding — built to increase business and boost sales.',
				),
				array(
					'key'   => 'field_services_closing',
					'label' => 'Closing Text',
					'name'  => 'services_closing',
					'type'  => 'wysiwyg',
					'toolbar' => 'basic',
					'media_upload' => 0,
					'default_value' => 'Join Brandiv Technologies and take advantage of our leading-edge services to grow your business. <strong>WhatsApp +92 322 1763978 for a free proposal.</strong>',
				),

				array(
					'key'   => 'field_tab_industries',
					'label' => 'Industries',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_industries_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'industries_eyebrow',
					'type'  => 'text',
					'default_value' => 'WE COVER ALL INDUSTRIES',
				),
				array(
					'key'   => 'field_industries_heading',
					'label' => 'Heading',
					'name'  => 'industries_heading',
					'type'  => 'text',
					'default_value' => 'Custom Digital Solutions For Every Business',
				),
				array(
					'key'   => 'field_industries_intro',
					'label' => 'Intro',
					'name'  => 'industries_intro',
					'type'  => 'textarea',
					'default_value' => 'Brandiv Technologies provides custom and diverse solutions for companies across industries in Pakistan.',
				),
				array(
					'key'          => 'field_industries_list',
					'label'        => 'Industries',
					'name'         => 'industries_list',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Industry',
					'sub_fields'   => array(
						array(
							'key'   => 'field_industry_label',
							'label' => 'Label',
							'name'  => 'label',
							'type'  => 'text',
						),
					),
				),

				array(
					'key'   => 'field_tab_process',
					'label' => 'Process',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_process_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'process_eyebrow',
					'type'  => 'text',
					'default_value' => 'PROCESS',
				),
				array(
					'key'   => 'field_process_heading',
					'label' => 'Heading',
					'name'  => 'process_heading',
					'type'  => 'text',
					'default_value' => 'This Is Exactly How We Run It.',
				),
				array(
					'key'   => 'field_process_intro',
					'label' => 'Intro',
					'name'  => 'process_intro',
					'type'  => 'textarea',
					'default_value' => 'Just a clean process that runs the same way every time and gets better every month.',
				),

				array(
					'key'   => 'field_tab_founders',
					'label' => 'Founders',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_founders_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'founders_eyebrow',
					'type'  => 'text',
					'default_value' => 'FOUNDERS',
				),
				array(
					'key'   => 'field_founders_heading',
					'label' => 'Heading',
					'name'  => 'founders_heading',
					'type'  => 'text',
					'default_value' => "The Two People Who'll Actually Be Running Your Program.",
				),
				array(
					'key'   => 'field_founders_tagline',
					'label' => 'Tagline',
					'name'  => 'founders_tagline',
					'type'  => 'text',
					'default_value' => 'REAL experts with REAL experience. The actual humans behind every program we run.',
				),
				array(
					'key'   => 'field_founders_highlight',
					'label' => 'Highlight',
					'name'  => 'founders_highlight',
					'type'  => 'text',
					'default_value' => '5+ years of combined experience. 50+ brands across the US, UK & Europe.',
				),
				array(
					'key'   => 'field_founders_text',
					'label' => 'Body',
					'name'  => 'founders_text',
					'type'  => 'wysiwyg',
					'toolbar' => 'basic',
					'media_upload' => 0,
					'default_value' => "Between them, they've built UGC pipelines, run influencer campaigns, managed \$100K+ monthly creator budgets, and solved every creator problem a growing D2C brand can throw at them.<br><br>One owns UGC, paid creative strategy, and ad performance. The other owns influencer campaigns, whitelisting, ambassador programs, and everything in between.<br><br>Together, they run your entire creator program, end-to-end, every month, getting better as they go.",
				),
				array(
					'key'          => 'field_founders_skills',
					'label'        => 'Skill Tags',
					'name'         => 'founders_skills',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Skill',
					'sub_fields'   => array(
						array(
							'key'   => 'field_skill_label',
							'label' => 'Skill',
							'name'  => 'label',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'   => 'field_founders_closing',
					'label' => 'Closing Line',
					'name'  => 'founders_closing',
					'type'  => 'text',
					'default_value' => 'Between the two of them, your creator program is in very good hands.',
				),

				array(
					'key'   => 'field_tab_testimonials',
					'label' => 'Testimonials',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_testimonials_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'testimonials_eyebrow',
					'type'  => 'text',
					'default_value' => 'TESTIMONIALS',
				),
				array(
					'key'   => 'field_testimonials_heading',
					'label' => 'Heading',
					'name'  => 'testimonials_heading',
					'type'  => 'text',
					'default_value' => "Case Studies Are Great. But Here's What People Actually Say About Us.",
				),
				array(
					'key'   => 'field_testimonials_intro',
					'label' => 'Intro',
					'name'  => 'testimonials_intro',
					'type'  => 'textarea',
					'default_value' => "Unfiltered and unscripted. Straight from the founders and marketers we've worked with. No PR team involved. Just real people telling it like it is.",
				),

				array(
					'key'   => 'field_tab_faq',
					'label' => 'FAQ',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_faq_heading',
					'label' => 'Heading',
					'name'  => 'faq_heading',
					'type'  => 'text',
					'default_value' => 'Stop Googling. The Answers Are Right Here.',
				),
				array(
					'key'   => 'field_faq_intro',
					'label' => 'Intro',
					'name'  => 'faq_intro',
					'type'  => 'textarea',
					'default_value' => "The questions every founder asks before they finally stop overthinking and book the call.\n\nStill got one that's not on the list? Bring it to the call, we promise we won't judge.",
				),
				array(
					'key'   => 'field_faq_cta_label',
					'label' => 'Side CTA Label',
					'name'  => 'faq_cta_label',
					'type'  => 'text',
					'default_value' => "Can't find your answer?",
				),
				array(
					'key'   => 'field_faq_cta_text',
					'label' => 'Side CTA Button',
					'name'  => 'faq_cta_text',
					'type'  => 'text',
					'default_value' => "Book a call and let's Talk",
				),
				array(
					'key'   => 'field_faq_cta_url',
					'label' => 'Side CTA URL',
					'name'  => 'faq_cta_url',
					'type'  => 'text',
					'default_value' => '#contact',
				),

				array(
					'key'   => 'field_tab_cta',
					'label' => 'Final CTA',
					'type'  => 'tab',
				),
				array(
					'key'   => 'field_cta_eyebrow',
					'label' => 'Eyebrow',
					'name'  => 'cta_eyebrow',
					'type'  => 'text',
					'default_value' => 'The Best Time To Fix Your Creator Program Was Six Months Ago. Second Best Time Is Right Now.',
				),
				array(
					'key'   => 'field_cta_heading',
					'label' => 'Heading',
					'name'  => 'cta_heading',
					'type'  => 'text',
					'default_value' => 'Prepared to Stop Guessing and Begin Building a Real Influencer Program?',
				),
				array(
					'key'   => 'field_cta_text',
					'label' => 'Text',
					'name'  => 'cta_text',
					'type'  => 'textarea',
					'default_value' => "Book a free call with us. We dig into your current setup and tell you straight what's working, what's broken, and what to do next.",
				),
				array(
					'key'   => 'field_cta_primary',
					'label' => 'Primary CTA',
					'name'  => 'cta_primary',
					'type'  => 'text',
					'default_value' => "Let's Build Your Strategy",
				),
				array(
					'key'   => 'field_cta_secondary',
					'label' => 'Secondary CTA',
					'name'  => 'cta_secondary',
					'type'  => 'text',
					'default_value' => 'Schedule Strategy Call',
				),
				array(
					'key'   => 'field_cta_note',
					'label' => 'Note',
					'name'  => 'cta_note',
					'type'  => 'text',
					'default_value' => "You'll walk away knowing exactly what to do next, whether you work with us or not.",
				),
				array(
					'key'          => 'field_cta_perks',
					'label'        => 'Perks',
					'name'         => 'cta_perks',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Perk',
					'sub_fields'   => array(
						array(
							'key'   => 'field_perk_label',
							'label' => 'Perk',
							'name'  => 'label',
							'type'  => 'text',
						),
					),
				),
				array(
					'key'   => 'field_form_title',
					'label' => 'Form Title',
					'name'  => 'form_title',
					'type'  => 'text',
					'default_value' => 'Schedule Strategy Call',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'options_page',
						'operator' => '==',
						'value'    => 'brandiv-homepage',
					),
				),
			),
		)
	);

	// CPT meta fields.
	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_stat',
			'title'  => 'Stat Details',
			'fields' => array(
				array(
					'key'   => 'field_stat_value',
					'label' => 'Value',
					'name'  => 'stat_value',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_stat_label',
					'label' => 'Label',
					'name'  => 'stat_label',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_stat',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_problem',
			'title'  => 'Problem Details',
			'fields' => array(
				array(
					'key'   => 'field_problem_highlight',
					'label' => 'Highlight Line',
					'name'  => 'problem_highlight',
					'type'  => 'text',
				),
				array(
					'key'           => 'field_problem_icon',
					'label'         => 'Icon Key',
					'name'          => 'problem_icon',
					'type'          => 'select',
					'choices'       => array(
						'team'   => 'Team',
						'legal'  => 'Legal',
						'camera' => 'Camera',
						'chart'  => 'Chart',
						'burn'   => 'Burn',
					),
					'default_value' => 'team',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_problem',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_solution',
			'title'  => 'Solution Details',
			'fields' => array(
				array(
					'key'   => 'field_solution_best_for',
					'label' => 'Best For',
					'name'  => 'solution_best_for',
					'type'  => 'text',
				),
				array(
					'key'           => 'field_solution_icon',
					'label'         => 'Icon Key',
					'name'          => 'solution_icon',
					'type'          => 'select',
					'choices'       => array(
						'pipeline'   => 'Pipeline',
						'influencer' => 'Influencer',
						'ambassador' => 'Ambassador',
						'ownership'  => 'Ownership',
					),
					'default_value' => 'pipeline',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_solution',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_service',
			'title'  => 'Service Details',
			'fields' => array(
				array(
					'key'   => 'field_service_tag',
					'label' => 'Tag / Category',
					'name'  => 'service_tag',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_service_subtitle',
					'label' => 'Subtitle',
					'name'  => 'service_subtitle',
					'type'  => 'text',
				),
				array(
					'key'          => 'field_service_who',
					'label'        => "Who It's For",
					'name'         => 'service_who',
					'type'         => 'repeater',
					'layout'       => 'table',
					'button_label' => 'Add Point',
					'sub_fields'   => array(
						array(
							'key'   => 'field_who_point',
							'label' => 'Point',
							'name'  => 'point',
							'type'  => 'text',
						),
					),
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_service',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_process',
			'title'  => 'Process Step Details',
			'fields' => array(
				array(
					'key'   => 'field_process_number',
					'label' => 'Step Number',
					'name'  => 'process_number',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_process_title',
					'label' => 'Step Title',
					'name'  => 'process_title',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_process',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_founder',
			'title'  => 'Founder Details',
			'fields' => array(
				array(
					'key'   => 'field_founder_role',
					'label' => 'Role',
					'name'  => 'founder_role',
					'type'  => 'text',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_founder',
					),
				),
			),
		)
	);

	acf_add_local_field_group(
		array(
			'key'    => 'group_brandiv_testimonial',
			'title'  => 'Testimonial Details',
			'fields' => array(
				array(
					'key'   => 'field_testimonial_role',
					'label' => 'Role / Company',
					'name'  => 'testimonial_role',
					'type'  => 'text',
				),
				array(
					'key'   => 'field_testimonial_video',
					'label' => 'Video URL (optional)',
					'name'  => 'testimonial_video',
					'type'  => 'url',
				),
			),
			'location' => array(
				array(
					array(
						'param'    => 'post_type',
						'operator' => '==',
						'value'    => 'brandiv_testimonial',
					),
				),
			),
		)
	);
}
add_action( 'acf/init', 'brandiv_register_acf_fields' );