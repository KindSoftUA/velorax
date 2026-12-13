<?php
/**
 * WordPress Customizer settings for Velorax.
 * Provides full admin editing for Logo, Colors, Layout Mode, Hero,
 * Trusted Logos, Bento Features, Showcase Tabs, Case Studies,
 * Pricing Plans, Testimonials, FAQ, Blog/CTA, and Footer.
 *
 * @package Velorax
 * @since   1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper to register a single Customizer setting + control cleanly.
 *
 * @param WP_Customize_Manager $wp_customize Manager.
 * @param string               $id           Setting ID.
 * @param string               $section      Section ID.
 * @param string               $label        Control label.
 * @param mixed                $default      Default value.
 * @param string               $type         Control type.
 * @param string               $sanitize     Sanitize callback.
 * @param array                $extra        Extra control args.
 */
function velorax_add_control( $wp_customize, $id, $section, $label, $default, $type = 'text', $sanitize = 'sanitize_text_field', $extra = array() ) {
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
		)
	);

	$control_args = array_merge(
		array(
			'label'   => $label,
			'section' => $section,
			'type'    => $type,
		),
		$extra
	);

	$wp_customize->add_control( $id, $control_args );
}

/**
 * Register Customizer panels, sections, and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager instance.
 */
function velorax_customize_register( $wp_customize ) {
	// Site Identity (Logo) extras.
	velorax_add_control(
		$wp_customize,
		'velorax_show_logo_text',
		'title_tagline',
		esc_html__( 'Show Site Title next to Custom Logo', 'velorax' ),
		true,
		'checkbox',
		'velorax_sanitize_checkbox'
	);
	velorax_add_control(
		$wp_customize,
		'velorax_logo_height',
		'title_tagline',
		esc_html__( 'Logo Max Height (px)', 'velorax' ),
		36,
		'number',
		'absint',
		array(
			'input_attrs' => array(
				'min'  => 20,
				'max'  => 96,
				'step' => 2,
			),
		)
	);

	$wp_customize->add_panel(
		'velorax_theme_panel',
		array(
			'title'       => esc_html__( 'Velorax Theme Options', 'velorax' ),
			'description' => esc_html__( 'Edit every homepage & multi-page module, brand colors, pricing, FAQ, and footer directly from WordPress Admin.', 'velorax' ),
			'priority'    => 30,
		)
	);

	// 1. Appearance & Brand Colors.
	$wp_customize->add_section(
		'velorax_colors_section',
		array(
			'title' => esc_html__( '1. Appearance & Colors', 'velorax' ),
			'panel' => 'velorax_theme_panel',
		)
	);

	velorax_add_control(
		$wp_customize,
		'velorax_homepage_mode',
		'velorax_colors_section',
		esc_html__( 'Homepage Layout Mode', 'velorax' ),
		'sections',
		'select',
		'velorax_sanitize_homepage_mode',
		array(
			'description' => esc_html__( 'Use modular Customizer sections or Gutenberg Block Editor content on the Front Page.', 'velorax' ),
			'choices'     => array(
				'sections' => esc_html__( 'Modular Customizer Sections (Recommended)', 'velorax' ),
				'blocks'   => esc_html__( 'Gutenberg Block Editor Content', 'velorax' ),
			),
		)
	);

	velorax_add_control(
		$wp_customize,
		'velorax_default_color_mode',
		'velorax_colors_section',
		esc_html__( 'Default Color Mode', 'velorax' ),
		'dark',
		'select',
		'velorax_sanitize_color_mode',
		array(
			'choices' => array(
				'dark'  => esc_html__( 'Obsidian Dark (Recommended)', 'velorax' ),
				'light' => esc_html__( 'Clean Editorial Light', 'velorax' ),
			),
		)
	);

	$wp_customize->add_setting( 'velorax_accent_primary', array( 'default' => '#6366F1', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'velorax_accent_primary', array( 'label' => esc_html__( 'Primary Accent Color', 'velorax' ), 'section' => 'velorax_colors_section' ) ) );

	$wp_customize->add_setting( 'velorax_accent_secondary', array( 'default' => '#06B6D4', 'sanitize_callback' => 'sanitize_hex_color' ) );
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'velorax_accent_secondary', array( 'label' => esc_html__( 'Secondary Glow Accent', 'velorax' ), 'section' => 'velorax_colors_section' ) ) );

	// 2. Hero Module.
	$wp_customize->add_section( 'velorax_hero_section', array( 'title' => esc_html__( '2. Hero Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_hero', 'velorax_hero_section', esc_html__( 'Show Hero Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_hero_badge', 'velorax_hero_section', esc_html__( 'Eyebrow Badge', 'velorax' ), 'Velorax AI Engine 2.4 is live' );
	velorax_add_control( $wp_customize, 'velorax_hero_title', 'velorax_hero_section', esc_html__( 'Display Headline', 'velorax' ), 'Ship autonomous workflows at enterprise velocity.', 'textarea' );
	velorax_add_control( $wp_customize, 'velorax_hero_subtitle', 'velorax_hero_section', esc_html__( 'Subtitle', 'velorax' ), 'Orchestrate AI agents, real-time telemetry, and customer pipelines from one unified control plane designed for modern product teams.', 'textarea' );
	velorax_add_control( $wp_customize, 'velorax_hero_cta_text', 'velorax_hero_section', esc_html__( 'Primary CTA Label', 'velorax' ), 'Start Free Trial' );
	velorax_add_control( $wp_customize, 'velorax_hero_cta_url', 'velorax_hero_section', esc_html__( 'Primary CTA URL', 'velorax' ), '/pricing/', 'url', 'esc_url_raw' );
	velorax_add_control( $wp_customize, 'velorax_hero_secondary_text', 'velorax_hero_section', esc_html__( 'Secondary CTA Label', 'velorax' ), 'Book Live Demo' );
	velorax_add_control( $wp_customize, 'velorax_hero_secondary_url', 'velorax_hero_section', esc_html__( 'Secondary CTA URL', 'velorax' ), '/contact/', 'url', 'esc_url_raw' );

	$wp_customize->add_setting( 'velorax_hero_image', array( 'default' => '', 'sanitize_callback' => 'esc_url_raw' ) );
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, 'velorax_hero_image', array( 'label' => esc_html__( 'Hero Showcase Image (Optional override)', 'velorax' ), 'section' => 'velorax_hero_section' ) ) );

	$proof_defaults = array(
		1 => array( '14,000+', 'Active engineering teams' ),
		2 => array( '99.99%', 'Global edge uptime SLA' ),
		3 => array( '< 28ms', 'Median inference latency' ),
	);
	foreach ( $proof_defaults as $i => $pair ) {
		velorax_add_control( $wp_customize, "velorax_hero_stat_{$i}_val", 'velorax_hero_section', sprintf( esc_html__( 'Hero Metric %d Value', 'velorax' ), $i ), $pair[0] );
		velorax_add_control( $wp_customize, "velorax_hero_stat_{$i}_label", 'velorax_hero_section', sprintf( esc_html__( 'Hero Metric %d Label', 'velorax' ), $i ), $pair[1] );
	}

	// 3. Trusted Logos Module.
	$wp_customize->add_section( 'velorax_logos_section', array( 'title' => esc_html__( '3. Trusted Logos Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_logos', 'velorax_logos_section', esc_html__( 'Show Trusted Logos Strip', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_logos_label', 'velorax_logos_section', esc_html__( 'Section Label', 'velorax' ), 'Trusted by high-velocity software & AI teams worldwide' );
	velorax_add_control( $wp_customize, 'velorax_logos_list', 'velorax_logos_section', esc_html__( 'Partner Names (comma-separated)', 'velorax' ), 'Veloce Cloud, LinearOps, Quantix AI, StrataGrid, Northstar, PulseDB', 'textarea' );

	// 4. Bento Features Module.
	$wp_customize->add_section( 'velorax_features_section', array( 'title' => esc_html__( '4. Bento Features Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_features', 'velorax_features_section', esc_html__( 'Show Bento Features Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_features_kicker', 'velorax_features_section', esc_html__( 'Kicker', 'velorax' ), 'Capabilities' );
	velorax_add_control( $wp_customize, 'velorax_features_title', 'velorax_features_section', esc_html__( 'Heading', 'velorax' ), 'Everything required to ship production AI.' );
	velorax_add_control( $wp_customize, 'velorax_features_subtitle', 'velorax_features_section', esc_html__( 'Subtitle', 'velorax' ), 'Replace brittle glue scripts and fragmented monitoring dashboards with a cohesive engineering platform.', 'textarea' );

	$feature_defaults = array(
		1 => array( 'Core Engine', 'Autonomous Multi-Agent Pipelines', 'Chain specialized reasoning models, deterministic webhooks, and human-in-the-loop approvals inside a visual DAG canvas with full replay history.', '3.8x faster release cycles' ),
		2 => array( 'Performance', 'Sub-30ms Edge Routing', 'Intelligent model fallback and semantic caching across 38 global PoPs ensure zero cold starts.', '28ms p95 latency' ),
		3 => array( 'Governance', 'SOC 2 Type II & PII Guardrails', 'Automatic redaction, role-based access control, and immutable audit logs built into every API call.', 'Zero data retention' ),
		4 => array( 'Observability', 'Real-Time Cost & Token Telemetry', 'Attribute spend per tenant, workflow, or feature flag with anomaly alerts before budgets spike.', '-42% inference spend' ),
		5 => array( 'Developer Experience', 'Type-Safe SDKs & Instant Webhooks', 'Drop into TypeScript, Python, or Go in under five minutes. Local CLI sandboxing mirrors production environments down to every prompt version.', 'npm i @velorax/sdk' ),
	);
	foreach ( $feature_defaults as $i => $feat ) {
		velorax_add_control( $wp_customize, "velorax_feat_{$i}_tag", 'velorax_features_section', sprintf( esc_html__( 'Feature %d Tag', 'velorax' ), $i ), $feat[0] );
		velorax_add_control( $wp_customize, "velorax_feat_{$i}_title", 'velorax_features_section', sprintf( esc_html__( 'Feature %d Title', 'velorax' ), $i ), $feat[1] );
		velorax_add_control( $wp_customize, "velorax_feat_{$i}_desc", 'velorax_features_section', sprintf( esc_html__( 'Feature %d Description', 'velorax' ), $i ), $feat[2], 'textarea' );
		velorax_add_control( $wp_customize, "velorax_feat_{$i}_stat", 'velorax_features_section', sprintf( esc_html__( 'Feature %d Badge/Code', 'velorax' ), $i ), $feat[3] );
	}

	// 5. Showcase Tabs Module.
	$wp_customize->add_section( 'velorax_showcase_section', array( 'title' => esc_html__( '5. Platform Showcase Tabs', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_showcase', 'velorax_showcase_section', esc_html__( 'Show Platform Showcase Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_showcase_kicker', 'velorax_showcase_section', esc_html__( 'Kicker', 'velorax' ), 'Platform Architecture' );
	velorax_add_control( $wp_customize, 'velorax_showcase_title', 'velorax_showcase_section', esc_html__( 'Heading', 'velorax' ), 'Built for builders, trusted by leadership.' );

	$tab_defaults = array(
		1 => array( 'Workflow Studio', 'Versioned prompts & deterministic branching', 'Deploy prompt updates with canary rollouts, compare evaluation scores side-by-side, and roll back any regression in a single click.' ),
		2 => array( 'Edge Telemetry', 'Real-time observability across every trace', 'Inspect full token trees, tool latency, and semantic cache hit rates across 38 edge locations with OpenTelemetry export.' ),
		3 => array( 'SDK & API', 'Ship in 4 lines of strongly-typed code', 'Automatic retries, streaming SSE responses, and structured JSON schema enforcement out of the box.' ),
	);
	foreach ( $tab_defaults as $i => $tab ) {
		velorax_add_control( $wp_customize, "velorax_tab_{$i}_label", 'velorax_showcase_section', sprintf( esc_html__( 'Tab %d Label', 'velorax' ), $i ), $tab[0] );
		velorax_add_control( $wp_customize, "velorax_tab_{$i}_title", 'velorax_showcase_section', sprintf( esc_html__( 'Tab %d Heading', 'velorax' ), $i ), $tab[1] );
		velorax_add_control( $wp_customize, "velorax_tab_{$i}_desc", 'velorax_showcase_section', sprintf( esc_html__( 'Tab %d Description', 'velorax' ), $i ), $tab[2], 'textarea' );
	}

	// 6. Case Studies Module.
	$wp_customize->add_section( 'velorax_cases_section', array( 'title' => esc_html__( '6. Case Studies Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_cases', 'velorax_cases_section', esc_html__( 'Show Case Studies Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_cases_kicker', 'velorax_cases_section', esc_html__( 'Kicker', 'velorax' ), 'Customer Impact' );
	velorax_add_control( $wp_customize, 'velorax_cases_title', 'velorax_cases_section', esc_html__( 'Heading', 'velorax' ), 'Proven results across modern teams.' );
	velorax_add_control( $wp_customize, 'velorax_cases_cta', 'velorax_cases_section', esc_html__( 'Button Label', 'velorax' ), 'Explore All Case Studies' );
	velorax_add_control( $wp_customize, 'velorax_cases_cat', 'velorax_cases_section', esc_html__( 'WordPress Category Slug', 'velorax' ), 'case-studies' );

	// 7. Pricing Module.
	$wp_customize->add_section( 'velorax_pricing_section', array( 'title' => esc_html__( '7. Pricing Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_pricing', 'velorax_pricing_section', esc_html__( 'Show Pricing Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_pricing_kicker', 'velorax_pricing_section', esc_html__( 'Kicker', 'velorax' ), 'Transparent Pricing' );
	velorax_add_control( $wp_customize, 'velorax_pricing_title', 'velorax_pricing_section', esc_html__( 'Heading', 'velorax' ), 'Predictable plans that scale with you.' );
	velorax_add_control( $wp_customize, 'velorax_pricing_subtitle', 'velorax_pricing_section', esc_html__( 'Subtitle', 'velorax' ), 'Start free for 14 days. No credit card required. Switch or cancel anytime.', 'textarea' );

	$plan_defaults = array(
		1 => array( 'Starter', 'For early-stage startups and indie builders shipping their first AI product.', '29', '23', 'Start Free Trial', '/contact/', '', "Up to 250,000 workflow runs / mo\n3 team seats & Git prompt sync\nReal-time trace inspector (7-day retention)\nCommunity & email support" ),
		2 => array( 'Growth', 'For scaling SaaS teams needing multi-region edge routing and evals.', '99', '79', 'Upgrade to Growth', '/contact/', 'Most Popular', "Up to 2.5M workflow runs / mo\nUnlimited team seats & RBAC roles\nSemantic edge caching & auto-fallback\n90-day telemetry & OTLP export\nPriority Slack channel support" ),
		3 => array( 'Enterprise', 'Dedicated VPC deployment, custom SLAs, and compliance guarantees.', '349', '279', 'Contact Sales', '/contact/', '', "Unlimited runs & dedicated cluster\nSOC 2 Type II, HIPAA & BAA signing\nSAML SSO & SCIM directory sync\n99.99% uptime SLA & solutions architect" ),
	);
	foreach ( $plan_defaults as $i => $plan ) {
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_name", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Name', 'velorax' ), $i ), $plan[0] );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_desc", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Description', 'velorax' ), $i ), $plan[1], 'textarea' );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_monthly", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Monthly Price ($)', 'velorax' ), $i ), $plan[2] );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_annual", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Annual Price ($)', 'velorax' ), $i ), $plan[3] );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_cta", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Button Label', 'velorax' ), $i ), $plan[4] );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_url", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Button URL', 'velorax' ), $i ), $plan[5], 'url', 'esc_url_raw' );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_badge", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Highlight Badge (optional)', 'velorax' ), $i ), $plan[6] );
		velorax_add_control( $wp_customize, "velorax_plan_{$i}_features", 'velorax_pricing_section', sprintf( esc_html__( 'Plan %d Features (one per line)', 'velorax' ), $i ), $plan[7], 'textarea', 'sanitize_textarea_field' );
	}

	// 8. Testimonials Module.
	$wp_customize->add_section( 'velorax_testimonials_section', array( 'title' => esc_html__( '8. Testimonials Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_testimonials', 'velorax_testimonials_section', esc_html__( 'Show Testimonials Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_testimonials_kicker', 'velorax_testimonials_section', esc_html__( 'Kicker', 'velorax' ), 'Testimonials' );
	velorax_add_control( $wp_customize, 'velorax_testimonials_title', 'velorax_testimonials_section', esc_html__( 'Heading', 'velorax' ), 'Loved by product & infrastructure leaders.' );

	$quote_defaults = array(
		1 => array( '“Velorax cut our AI pipeline latency by 64% in the first week. Having evals, guardrails, and cost attribution in one place completely transformed how our squad ships.”', 'Elena Rostova', 'VP of Engineering, LinearOps' ),
		2 => array( '“We migrated off three separate orchestration tools onto Velorax. Our deployment cadence doubled while monthly token spend dropped by over forty percent.”', 'Marcus Chen', 'CTO, Quantix Cloud' ),
		3 => array( '“The TypeScript SDK and instant canary rollbacks feel like Vercel for AI agents. Security review passed SOC 2 compliance in under 48 hours.”', 'Sophia Lindqvist', 'Head of Platform, Veloce FinTech' ),
	);
	foreach ( $quote_defaults as $i => $q ) {
		velorax_add_control( $wp_customize, "velorax_quote_{$i}_text", 'velorax_testimonials_section', sprintf( esc_html__( 'Testimonial %d Quote', 'velorax' ), $i ), $q[0], 'textarea' );
		velorax_add_control( $wp_customize, "velorax_quote_{$i}_author", 'velorax_testimonials_section', sprintf( esc_html__( 'Testimonial %d Author', 'velorax' ), $i ), $q[1] );
		velorax_add_control( $wp_customize, "velorax_quote_{$i}_role", 'velorax_testimonials_section', sprintf( esc_html__( 'Testimonial %d Role & Company', 'velorax' ), $i ), $q[2] );
	}

	// 9. FAQ Module.
	$wp_customize->add_section( 'velorax_faq_section', array( 'title' => esc_html__( '9. FAQ Accordion Module', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_faq', 'velorax_faq_section', esc_html__( 'Show FAQ Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_faq_kicker', 'velorax_faq_section', esc_html__( 'Kicker', 'velorax' ), 'FAQ' );
	velorax_add_control( $wp_customize, 'velorax_faq_title', 'velorax_faq_section', esc_html__( 'Heading', 'velorax' ), 'Frequently asked questions.' );

	$faq_defaults = array(
		1 => array( 'How long does it take to integrate Velorax into an existing stack?', 'Most teams connect their first workflow in under 10 minutes using our TypeScript, Python, or Go SDKs—or by pointing any OpenAI-compatible client to the Velorax Edge Gateway URL.' ),
		2 => array( 'Does Velorax train models on our prompts or customer payloads?', 'Never. Enterprise and Growth workspaces run with strict zero-data-retention agreements, end-to-end TLS 1.3 encryption, and optional VPC peering.' ),
		3 => array( 'Can we bring our own API keys or self-hosted open-weight models?', 'Yes. Velorax supports BYOK for major foundation model providers as well as custom vLLM, Ollama, and private Hugging Face endpoints.' ),
		4 => array( 'Can I customize every page and module from WordPress Admin?', 'Yes! Every landing module, pricing plan, FAQ item, logo, and page template is editable directly via Appearance → Customize → Velorax Theme Options or the Gutenberg Block Editor.' ),
	);
	foreach ( $faq_defaults as $i => $faq ) {
		velorax_add_control( $wp_customize, "velorax_faq_{$i}_q", 'velorax_faq_section', sprintf( esc_html__( 'FAQ %d Question', 'velorax' ), $i ), $faq[0] );
		velorax_add_control( $wp_customize, "velorax_faq_{$i}_a", 'velorax_faq_section', sprintf( esc_html__( 'FAQ %d Answer', 'velorax' ), $i ), $faq[1], 'textarea' );
	}

	// 10. Blog & CTA Banner Module.
	$wp_customize->add_section( 'velorax_blog_cta_section', array( 'title' => esc_html__( '10. Latest Blog & CTA Banner', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_show_latest_posts', 'velorax_blog_cta_section', esc_html__( 'Show Latest Blog Section', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_blog_kicker', 'velorax_blog_cta_section', esc_html__( 'Blog Section Kicker', 'velorax' ), 'Engineering Journal' );
	velorax_add_control( $wp_customize, 'velorax_blog_title', 'velorax_blog_cta_section', esc_html__( 'Blog Section Heading', 'velorax' ), 'Latest insights & architecture notes.' );
	velorax_add_control( $wp_customize, 'velorax_show_cta', 'velorax_blog_cta_section', esc_html__( 'Show Pre-Footer CTA Banner', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
	velorax_add_control( $wp_customize, 'velorax_cta_kicker', 'velorax_blog_cta_section', esc_html__( 'CTA Kicker', 'velorax' ), 'Ready to launch?' );
	velorax_add_control( $wp_customize, 'velorax_cta_title', 'velorax_blog_cta_section', esc_html__( 'CTA Heading', 'velorax' ), 'Build your next flagship product on Velorax.' );
	velorax_add_control( $wp_customize, 'velorax_cta_subtitle', 'velorax_blog_cta_section', esc_html__( 'CTA Subtitle', 'velorax' ), 'Deploy in minutes with clean documentation, 3 niche demo presets, and enterprise-grade performance out of the box.', 'textarea' );
	velorax_add_control( $wp_customize, 'velorax_cta_btn1_text', 'velorax_blog_cta_section', esc_html__( 'CTA Primary Button Label', 'velorax' ), 'Start 14-Day Free Trial' );
	velorax_add_control( $wp_customize, 'velorax_cta_btn1_url', 'velorax_blog_cta_section', esc_html__( 'CTA Primary Button URL', 'velorax' ), '/pricing/', 'url', 'esc_url_raw' );
	velorax_add_control( $wp_customize, 'velorax_cta_btn2_text', 'velorax_blog_cta_section', esc_html__( 'CTA Secondary Button Label', 'velorax' ), 'Talk to Engineering' );
	velorax_add_control( $wp_customize, 'velorax_cta_btn2_url', 'velorax_blog_cta_section', esc_html__( 'CTA Secondary Button URL', 'velorax' ), '/contact/', 'url', 'esc_url_raw' );

	// 11. Header & Footer.
	$wp_customize->add_section( 'velorax_header_footer_section', array( 'title' => esc_html__( '11. Header & Footer', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_header_cta_label', 'velorax_header_footer_section', esc_html__( 'Header CTA Button Label', 'velorax' ), 'Get Started' );
	velorax_add_control( $wp_customize, 'velorax_header_cta_url', 'velorax_header_footer_section', esc_html__( 'Header CTA Button URL', 'velorax' ), '/pricing/', 'url', 'esc_url_raw' );
	velorax_add_control( $wp_customize, 'velorax_footer_status', 'velorax_header_footer_section', esc_html__( 'Footer Status Badge Text', 'velorax' ), 'All Systems Operational · 99.99% SLA' );
	velorax_add_control( $wp_customize, 'velorax_footer_copyright', 'velorax_header_footer_section', esc_html__( 'Footer Copyright Text', 'velorax' ), '© 2026 Velorax Cloud Inc. Crafted for high-growth teams.' );
	velorax_add_control(
		$wp_customize,
		'velorax_show_footer_credit',
		'velorax_header_footer_section',
		esc_html__( 'Display "Designed by KindSoftUA" footer credit', 'velorax' ),
		true,
		'checkbox',
		'velorax_sanitize_checkbox',
		array( 'description' => esc_html__( 'Uncheck to hide the designer attribution link in the site footer.', 'velorax' ) )
	);

	// 12. Contact & Newsletter Forms.
	$wp_customize->add_section( 'velorax_forms_section', array( 'title' => esc_html__( '12. Contact & Newsletter', 'velorax' ), 'panel' => 'velorax_theme_panel' ) );
	velorax_add_control( $wp_customize, 'velorax_form_recipient_email', 'velorax_forms_section', esc_html__( 'Form Recipient Email (notifications)', 'velorax' ), get_option( 'admin_email' ), 'email', 'sanitize_email' );
	velorax_add_control( $wp_customize, 'velorax_contact_display_email', 'velorax_forms_section', esc_html__( 'Contact Page Public Email', 'velorax' ), 'sales@veloraxcloud.example' );
	velorax_add_control( $wp_customize, 'velorax_contact_address', 'velorax_forms_section', esc_html__( 'Contact Page Office Locations', 'velorax' ), '548 Market St, San Francisco, CA · Berlin · Warsaw' );
	velorax_add_control( $wp_customize, 'velorax_newsletter_heading', 'velorax_forms_section', esc_html__( 'Newsletter Heading', 'velorax' ), 'Stay in the loop' );
	velorax_add_control( $wp_customize, 'velorax_newsletter_note', 'velorax_forms_section', esc_html__( 'Newsletter Description', 'velorax' ), 'Monthly product releases, benchmarks, and engineering notes.', 'textarea' );
	velorax_add_control( $wp_customize, 'velorax_newsletter_send_welcome', 'velorax_forms_section', esc_html__( 'Send welcome email to new subscribers', 'velorax' ), true, 'checkbox', 'velorax_sanitize_checkbox' );
}
add_action( 'customize_register', 'velorax_customize_register' );

/**
 * Sanitize color mode option.
 *
 * @param string $value Input value.
 * @return string
 */
function velorax_sanitize_color_mode( $value ) {
	return in_array( $value, array( 'dark', 'light' ), true ) ? $value : 'dark';
}

/**
 * Sanitize homepage layout mode option.
 *
 * @param string $value Input value.
 * @return string
 */
function velorax_sanitize_homepage_mode( $value ) {
	return in_array( $value, array( 'sections', 'blocks' ), true ) ? $value : 'sections';
}

/**
 * Sanitize checkbox value to boolean.
 *
 * @param mixed $checked Input value.
 * @return bool
 */
function velorax_sanitize_checkbox( $checked ) {
	return ( isset( $checked ) && true === (bool) $checked );
}
