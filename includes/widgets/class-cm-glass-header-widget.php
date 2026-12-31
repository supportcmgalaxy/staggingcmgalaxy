<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Elementor Widget: CM Glass Header (Transparent + Full-Width Tailwind Mega Dropdown)
 */
class CM_Glass_Header_Widget extends Widget_Base {

	public function get_name() {
		return 'cm_glass_header';
	}

	public function get_title() {
		return esc_html__( 'CM Glass Header', 'hello-elementor' );
	}

	public function get_icon() {
		return 'eicon-nav-menu';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	private function default_icon_svg( $name = 'sparkles' ) {
		$icons = [
			'users'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
			'book'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
			'calendar'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>',
			'chat'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
			'layers'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 12-8.58 3.91a2 2 0 0 1-1.66 0L2 12"/><path d="m22 17-8.58 3.91a2 2 0 0 1-1.66 0L2 17"/></svg>',
			'crown'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m2 4 3 12h14l3-12-6 7-4-7-4 7-6-7zm3 16h14"/></svg>',
			'sparkles'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9.937 15.5A2 2 0 0 0 8.5 14.063l-6.135-1.582a.5.5 0 0 1 0-.962L8.5 9.936A2 2 0 0 0 9.937 8.5l1.582-6.135a.5.5 0 0 1 .963 0L14.063 8.5A2 2 0 0 0 15.5 9.937l6.135 1.581a.5.5 0 0 1 0 .964L15.5 14.063a2 2 0 0 0-1.437 1.437l-1.582 6.135a.5.5 0 0 1-.963 0z"/></svg>',
			'bot'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M9.5 12h5M12 9.5v5"/></svg>',
			'zap'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>',
			'code'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"/><polyline points="8 6 2 12 8 18"/></svg>',
			'layout'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M3 9h18"/><path d="M9 21V9"/></svg>',
			'mail'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
			'card'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="5" rx="2"/><line x1="2" x2="22" y1="10" y2="10"/></svg>',
			'chart'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>',
			'arrow-up'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M7 17 17 7"/><path d="M7 7h10v10"/></svg>',
			'settings'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>',
		];
		return isset( $icons[ $name ] ) ? $icons[ $name ] : $icons['sparkles'];
	}

	private function make_item_repeater( $defaults ) {
		$rep = new Repeater();
		$rep->add_control(
			'icon_svg',
			[
				'label'   => esc_html__( 'Icon SVG (Optional)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			]
		);
		$rep->add_control(
			'title',
			[
				'label'   => esc_html__( 'Heading (16px / 500)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Feature Title',
			]
		);
		$rep->add_control(
			'badge',
			[
				'label'   => esc_html__( 'Badge (e.g. New)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '',
			]
		);
		$rep->add_control(
			'description',
			[
				'label'   => esc_html__( 'Paragraph (12px / 400)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Short single-line description',
			]
		);
		$rep->add_control(
			'url',
			[
				'label'   => esc_html__( 'Link URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		return $rep;
	}

	protected function register_controls() {
		/* ---- 1. Brand & Colors ---- */
		$this->start_controls_section(
			'sec_brand',
			[
				'label' => esc_html__( 'Brand & Header Colors', 'hello-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'logo_image',
			[
				'label'   => esc_html__( 'Logo Image', 'hello-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [
					'url' => 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2025/09/cmgalaxy-logo.svg',
				],
			]
		);

		$this->add_control(
			'logo_url',
			[
				'label'   => esc_html__( 'Logo Link URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => home_url( '/' ) ],
			]
		);

		$this->add_control(
			'logo_height',
			[
				'label'   => esc_html__( 'Logo Height (px)', 'hello-elementor' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 40,
				'min'     => 16,
				'max'     => 64,
			]
		);

		$this->add_control(
			'nav_text_color',
			[
				'label'   => esc_html__( 'Nav Links Color', 'hello-elementor' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#334155',
			]
		);

		$this->add_control(
			'right_text_color',
			[
				'label'   => esc_html__( 'Right Actions Color (Sign in / CTA)', 'hello-elementor' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#ffffff',
			]
		);

		$this->add_control(
			'signin_text',
			[
				'label'   => esc_html__( 'Sign In Text', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Sign in',
			]
		);

		$this->add_control(
			'signin_url',
			[
				'label'   => esc_html__( 'Sign In URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => 'https://app.cmgalaxy.com/' ],
			]
		);

		$this->add_control(
			'cta_text',
			[
				'label'   => esc_html__( 'CTA Button Text', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Sign up for free',
			]
		);

		$this->add_control(
			'cta_url',
			[
				'label'   => esc_html__( 'CTA Button URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => 'https://app.cmgalaxy.com/signup' ],
			]
		);

		$this->end_controls_section();

		/* ---- 2. Main Navigation Items ---- */
		$this->start_controls_section(
			'sec_nav',
			[
				'label' => esc_html__( 'Navigation Menu', 'hello-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$nav_rep = new Repeater();
		$nav_rep->add_control(
			'label',
			[
				'label'   => esc_html__( 'Label', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Menu Item',
			]
		);
		$nav_rep->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);
		$nav_rep->add_control(
			'prefix_icon',
			[
				'label'   => esc_html__( 'Prefix Icon SVG (Optional)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => '',
			]
		);
		$nav_rep->add_control(
			'has_dropdown',
			[
				'label'        => esc_html__( 'Open Mega Dropdown', 'hello-elementor' ),
				'type'         => Controls_Manager::SWITCHER,
				'return_value' => 'yes',
				'default'      => '',
			]
		);

		$this->add_control(
			'nav_items',
			[
				'label'       => esc_html__( 'Top Nav Links', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $nav_rep->get_controls(),
				'title_field' => '{{{ label }}}',
				'default'     => [
					[ 'label' => 'Home', 'url' => [ 'url' => '/' ], 'has_dropdown' => '' ],
					[ 'label' => 'Features', 'url' => [ 'url' => '#' ], 'has_dropdown' => 'yes' ],
					[
						'label'        => 'Lex',
						'url'          => [ 'url' => '#' ],
						'prefix_icon'  => '<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l2.2 6.8L21 11l-6.8 2.2L12 20l-2.2-6.8L3 11l6.8-2.2L12 2z"/></svg>',
						'has_dropdown' => '',
					],
					[ 'label' => 'About Us', 'url' => [ 'url' => '/about/' ], 'has_dropdown' => '' ],
					[ 'label' => 'Resources', 'url' => [ 'url' => '/blog/' ], 'has_dropdown' => '' ],
				],
			]
		);

		$this->end_controls_section();

		/* ---- 3. Mega Dropdown Columns (3 Columns) ---- */
		$this->start_controls_section(
			'sec_dropdown_cols',
			[
				'label' => esc_html__( 'Mega Dropdown Columns', 'hello-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'col1_heading',
			[
				'label'   => esc_html__( 'Column 1 Heading (14px / 500)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'ATTRIBUTION',
			]
		);
		$rep1 = $this->make_item_repeater( [] );
		$this->add_control(
			'col1_items',
			[
				'label'       => esc_html__( 'Column 1 Items', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep1->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[ 'title' => 'Multi-Touch Tracking', 'description' => 'First click to last click clarity', 'icon_svg' => $this->default_icon_svg( 'users' ) ],
					[ 'title' => 'Funnel Analytics', 'description' => 'Spot drop-offs across every stage', 'icon_svg' => $this->default_icon_svg( 'book' ) ],
					[ 'title' => 'Cohort Reports', 'description' => 'Track retention & repeat revenue', 'icon_svg' => $this->default_icon_svg( 'calendar' ) ],
					[ 'title' => 'Creative Insights', 'description' => 'See which ad creative drives sales', 'icon_svg' => $this->default_icon_svg( 'chat' ) ],
					[ 'title' => 'Custom Dashboards', 'description' => 'Tailor KPIs for every team', 'icon_svg' => $this->default_icon_svg( 'layers' ) ],
					[ 'title' => 'ROAS Optimization', 'description' => 'Scale winners with confidence', 'icon_svg' => $this->default_icon_svg( 'crown' ) ],
				],
			]
		);

		$this->add_control(
			'col2_heading',
			[
				'label'     => esc_html__( 'Column 2 Heading (14px / 500)', 'hello-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'AI & AUTOMATION',
				'separator' => 'before',
			]
		);
		$rep2 = $this->make_item_repeater( [] );
		$this->add_control(
			'col2_items',
			[
				'label'       => esc_html__( 'Column 2 Items', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep2->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[ 'title' => 'Lex AI', 'badge' => 'New', 'description' => 'Ask anything about your ad performance', 'icon_svg' => $this->default_icon_svg( 'sparkles' ) ],
					[ 'title' => 'AI Agents', 'description' => 'Automated budget & bid alerts', 'icon_svg' => $this->default_icon_svg( 'bot' ) ],
					[ 'title' => 'AI Workflows', 'description' => 'Turn insights into instant actions', 'icon_svg' => $this->default_icon_svg( 'zap' ) ],
					[ 'title' => 'Smart Rules', 'description' => 'Pause underperforming campaigns', 'icon_svg' => $this->default_icon_svg( 'zap' ) ],
					[ 'title' => 'MCP', 'description' => 'Connect CMGalaxy to your AI stack', 'icon_svg' => $this->default_icon_svg( 'layers' ) ],
					[ 'title' => 'Headless API', 'description' => 'Stream clean metrics anywhere', 'icon_svg' => $this->default_icon_svg( 'code' ) ],
				],
			]
		);

		$this->add_control(
			'col3_heading',
			[
				'label'     => esc_html__( 'Column 3 Heading (14px / 500)', 'hello-elementor' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'GROW AND SCALE',
				'separator' => 'before',
			]
		);
		$rep3 = $this->make_item_repeater( [] );
		$this->add_control(
			'col3_items',
			[
				'label'       => esc_html__( 'Column 3 Items', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep3->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[ 'title' => 'Landing Pages', 'description' => 'Connect post-click journeys', 'icon_svg' => $this->default_icon_svg( 'layout' ) ],
					[ 'title' => 'Email & CRM Sync', 'description' => 'Unify Klaviyo, HubSpot & ads', 'icon_svg' => $this->default_icon_svg( 'mail' ) ],
					[ 'title' => 'Revenue Tracking', 'description' => 'Match Stripe & Shopify orders', 'icon_svg' => $this->default_icon_svg( 'card' ) ],
					[ 'title' => 'Cross-Channel ROI', 'description' => 'Meta, Google, TikTok & DV360', 'icon_svg' => $this->default_icon_svg( 'chart' ) ],
					[ 'title' => 'Audiences', 'badge' => 'New', 'description' => 'Build high-LTV lookalikes', 'icon_svg' => $this->default_icon_svg( 'arrow-up' ) ],
					[ 'title' => 'Integrations', 'description' => 'Connect 50+ marketing tools', 'icon_svg' => $this->default_icon_svg( 'settings' ) ],
				],
			]
		);

		$this->end_controls_section();

		/* ---- 4. Dropdown Bottom Bar & Right Featured Cards ---- */
		$this->start_controls_section(
			'sec_dropdown_extras',
			[
				'label' => esc_html__( 'Dropdown Bottom Bar & Right Cards', 'hello-elementor' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$bot_rep = new Repeater();
		$bot_rep->add_control(
			'thumb',
			[
				'label'   => esc_html__( 'Thumbnail Image', 'hello-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => '' ],
			]
		);
		$bot_rep->add_control(
			'title',
			[
				'label'   => esc_html__( 'Heading (16px / 500)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Book a demo',
			]
		);
		$bot_rep->add_control(
			'description',
			[
				'label'   => esc_html__( 'Paragraph (12px / 400)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Get connected to our team',
			]
		);
		$bot_rep->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'bottom_items',
			[
				'label'       => esc_html__( 'Bottom Bar Cards (3 items)', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $bot_rep->get_controls(),
				'title_field' => '{{{ title }}}',
				'default'     => [
					[ 'title' => 'Book a demo', 'description' => 'Get connected to our team' ],
					[ 'title' => 'Marketing Audit', 'description' => 'Free 60-second account check' ],
					[ 'title' => 'Live Product Tour', 'description' => 'Explore with sample data' ],
				],
			]
		);

		$promo_rep = new Repeater();
		$promo_rep->add_control(
			'heading',
			[
				'label'   => esc_html__( 'Column Heading (14px / 500)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'CMGALAXY PLUS',
			]
		);
		$promo_rep->add_control(
			'image',
			[
				'label'   => esc_html__( 'Card Image', 'hello-elementor' ),
				'type'    => Controls_Manager::MEDIA,
				'default' => [ 'url' => '' ],
			]
		);
		$promo_rep->add_control(
			'caption_title',
			[
				'label'   => esc_html__( 'Caption Heading (16px / 500)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '',
			]
		);
		$promo_rep->add_control(
			'caption',
			[
				'label'   => esc_html__( 'Caption Paragraph (12px / 400)', 'hello-elementor' ),
				'type'    => Controls_Manager::TEXTAREA,
				'rows'    => 2,
				'default' => 'Explore the platform powering today\'s fastest-growing marketing teams.',
			]
		);
		$promo_rep->add_control(
			'url',
			[
				'label'   => esc_html__( 'URL', 'hello-elementor' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'promo_cards',
			[
				'label'       => esc_html__( 'Right Sidebar Cards (2 items)', 'hello-elementor' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $promo_rep->get_controls(),
				'title_field' => '{{{ heading }}}',
				'default'     => [
					[
						'heading' => 'CMGALAXY PLUS',
						'caption' => 'Explore the platform powering today\'s fastest-growing marketing teams.',
					],
					[
						'heading' => 'PRODUCT UPDATES',
						'caption' => 'See what\'s new in attribution & Lex AI.',
					],
				],
			]
		);

		$this->end_controls_section();
	}

	private function render_dropdown_column( $heading, $items ) {
		if ( empty( $heading ) && empty( $items ) ) {
			return;
		}
		?>
		<div class="min-w-0">
			<?php if ( ! empty( $heading ) ) : ?>
				<div class="cm-gh-col-heading mb-4 text-[#4361ee] uppercase tracking-[0.06em]">
					<?php echo esc_html( $heading ); ?>
				</div>
			<?php endif; ?>
			<div class="flex flex-col gap-3">
				<?php foreach ( (array) $items as $item ) :
					$title = isset( $item['title'] ) ? $item['title'] : '';
					$desc  = isset( $item['description'] ) ? $item['description'] : '';
					$badge = isset( $item['badge'] ) ? trim( (string) $item['badge'] ) : '';
					$url   = ! empty( $item['url']['url'] ) ? $item['url']['url'] : '#';
					$icon  = ! empty( $item['icon_svg'] ) ? $item['icon_svg'] : $this->default_icon_svg( 'sparkles' );
					?>
					<a href="<?php echo esc_url( $url ); ?>"
					   class="group flex items-start gap-3 rounded-xl p-2 -mx-2 no-underline transition-colors hover:bg-slate-900/[0.04]">
						<span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center text-slate-700 [&>svg]:h-[18px] [&>svg]:w-[18px]">
							<?php echo $icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="min-w-0">
							<span class="flex items-center gap-2">
								<span class="cm-gh-item-title text-slate-900 group-hover:text-[#3b82f6] transition-colors">
									<?php echo esc_html( $title ); ?>
								</span>
								<?php if ( '' !== $badge ) : ?>
									<span class="inline-flex items-center rounded-full border border-slate-300 px-2 py-0.5 text-[11px] font-medium leading-none text-slate-700">
										<?php echo esc_html( $badge ); ?>
									</span>
								<?php endif; ?>
							</span>
							<?php if ( ! empty( $desc ) ) : ?>
								<span class="cm-gh-item-desc mt-0.5 block text-slate-500">
									<?php echo esc_html( $desc ); ?>
								</span>
							<?php endif; ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}

	protected function render() {
		$s       = $this->get_settings_for_display();
		$uid     = 'cmgh-' . $this->get_id();
		$logo    = ! empty( $s['logo_image']['url'] ) ? $s['logo_image']['url'] : '';
		$logo_h  = ! empty( $s['logo_height'] ) ? absint( $s['logo_height'] ) : 40;
		$logo_to = ! empty( $s['logo_url']['url'] ) ? $s['logo_url']['url'] : home_url( '/' );
		$nav_col = ! empty( $s['nav_text_color'] ) ? $s['nav_text_color'] : '#334155';
		$rhs_col = ! empty( $s['right_text_color'] ) ? $s['right_text_color'] : '#ffffff';
		$navs    = ! empty( $s['nav_items'] ) && is_array( $s['nav_items'] ) ? $s['nav_items'] : [];
		$bots    = ! empty( $s['bottom_items'] ) && is_array( $s['bottom_items'] ) ? $s['bottom_items'] : [];
		$promos  = ! empty( $s['promo_cards'] ) && is_array( $s['promo_cards'] ) ? $s['promo_cards'] : [];
		?>
		<style>
			#<?php echo esc_attr( $uid ); ?> {
				font-family: 'Onest', sans-serif;
				transition: transform 0.28s ease, background-color 0.25s ease, box-shadow 0.25s ease;
			}
			body:not(.elementor-editor-active) .ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>),
			body:not(.elementor-editor-active) .elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>),
			body:not(.elementor-editor-active) [data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>) {
				position: fixed !important;
				top: 0;
				left: 0;
				right: 0;
				width: 100%;
				z-index: 9999;
				transition: transform 0.28s ease, background-color 0.25s ease, box-shadow 0.25s ease;
			}
			body.admin-bar:not(.elementor-editor-active) .ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>),
			body.admin-bar:not(.elementor-editor-active) .elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>),
			body.admin-bar:not(.elementor-editor-active) [data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>) {
				top: 32px;
			}
			@media (max-width: 782px) {
				body.admin-bar:not(.elementor-editor-active) .ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>),
				body.admin-bar:not(.elementor-editor-active) .elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>),
				body.admin-bar:not(.elementor-editor-active) [data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>) {
					top: 46px;
				}
			}
			.ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>).is-hidden,
			.elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>).is-hidden,
			[data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>).is-hidden,
			#<?php echo esc_attr( $uid ); ?>.is-hidden {
				transform: translateY(-120%);
				pointer-events: none;
			}
			.ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>).is-scrolled,
			.elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>).is-scrolled,
			[data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>).is-scrolled,
			#<?php echo esc_attr( $uid ); ?>.is-scrolled,
			.ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>).is-mobile-open,
			.elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>).is-mobile-open,
			[data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>).is-mobile-open,
			#<?php echo esc_attr( $uid ); ?>.is-mobile-open {
				background: #ffffff !important;
				backdrop-filter: none !important;
				-webkit-backdrop-filter: none !important;
				box-shadow: 0 8px 28px rgba(15, 23, 42, 0.08);
			}
			.is-mobile-open #<?php echo esc_attr( $uid ); ?> {
				border-bottom: 1px solid rgba(15, 23, 42, 0.08);
			}
			.is-scrolled #<?php echo esc_attr( $uid ); ?> .cm-gh-right-link,
			#<?php echo esc_attr( $uid ); ?>.is-scrolled .cm-gh-right-link,
			.is-mobile-open #<?php echo esc_attr( $uid ); ?> .cm-gh-right-link,
			#<?php echo esc_attr( $uid ); ?>.is-mobile-open .cm-gh-right-link {
				color: #0f172a;
			}
			.is-scrolled #<?php echo esc_attr( $uid ); ?> .cm-gh-cta-btn,
			#<?php echo esc_attr( $uid ); ?>.is-scrolled .cm-gh-cta-btn,
			.is-mobile-open #<?php echo esc_attr( $uid ); ?> .cm-gh-cta-btn,
			#<?php echo esc_attr( $uid ); ?>.is-mobile-open .cm-gh-cta-btn {
				color: #0f172a;
				border-color: rgba(15, 23, 42, 0.3);
				background: rgba(15, 23, 42, 0.04);
			}
			@media (max-width: 1023px) {
				body:not(.elementor-editor-active) .ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>),
				body:not(.elementor-editor-active) .elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>),
				body:not(.elementor-editor-active) [data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>) {
					position: sticky !important;
					top: 0;
					background: #ffffff !important;
				}
				.ekit-template-content-header:has(#<?php echo esc_attr( $uid ); ?>) .e-con:has(#<?php echo esc_attr( $uid ); ?>),
				.elementor-location-header:has(#<?php echo esc_attr( $uid ); ?>) .e-con:has(#<?php echo esc_attr( $uid ); ?>),
				[data-elementor-type="header"]:has(#<?php echo esc_attr( $uid ); ?>) .e-con:has(#<?php echo esc_attr( $uid ); ?>) {
					padding-left: 16px !important;
					padding-right: 16px !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-logo] img {
					height: 32px !important;
				}
				#<?php echo esc_attr( $uid ); ?> .cm-gh-cta-btn {
					color: #ffffff !important;
					background: #11110D !important;
					border-color: #11110D !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-toggle],
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-back],
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-sub-open] {
					padding: 0 !important;
					background: transparent !important;
					border: 0 !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-toggle] svg,
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-back] svg {
					width: 32px !important;
					height: 32px !important;
					min-width: 32px !important;
					min-height: 32px !important;
					display: block;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-icon-open].hidden,
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-icon-close].hidden {
					display: none !important;
				}
				#<?php echo esc_attr( $uid ); ?>.is-mobile-open [data-cmgh-cta-bar],
				.is-mobile-open #<?php echo esc_attr( $uid ); ?> [data-cmgh-cta-bar] {
					display: none !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-panel] {
					position: fixed;
					left: 0;
					right: 0;
					top: var(--cmgh-bar-h, 64px);
					bottom: 0;
					height: calc(100dvh - var(--cmgh-bar-h, 64px));
					max-height: calc(100vh - var(--cmgh-bar-h, 64px));
					background: #ffffff;
					z-index: 9998;
					box-shadow: 0 24px 48px -12px rgba(15, 23, 42, 0.18);
					animation: cmghMobileSlideIn 0.28s cubic-bezier(0.22, 1, 0.36, 1);
				}
				@keyframes cmghMobileSlideIn {
					from { opacity: 0; transform: translateY(-8px); }
					to { opacity: 1; transform: translateY(0); }
				}
				@keyframes cmghSlideFromRight {
					from { opacity: 0; transform: translateX(40px); }
					to { opacity: 1; transform: translateX(0); }
				}
				@keyframes cmghSlideFromLeft {
					from { opacity: 0; transform: translateX(-32px); }
					to { opacity: 1; transform: translateX(0); }
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-main] {
					display: flex;
					flex-direction: column;
					gap: 4px !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-main].hidden {
					display: none !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-main] > a,
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-main] > button {
					height: 48px !important;
					min-height: 48px !important;
					padding: 0 !important;
					margin: 0 !important;
					display: flex !important;
					align-items: center !important;
					line-height: 1.4 !important;
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-sub]:not(.hidden) {
					animation: cmghSlideFromRight 0.28s cubic-bezier(0.22, 1, 0.36, 1);
				}
				#<?php echo esc_attr( $uid ); ?> [data-cmgh-mobile-main].is-back-enter:not(.hidden) {
					animation: cmghSlideFromLeft 0.26s cubic-bezier(0.22, 1, 0.36, 1);
				}
				#<?php echo esc_attr( $uid ); ?> .cm-gh-mob-icon-wrap {
					width: 32px !important;
					height: 32px !important;
					min-width: 32px !important;
					min-height: 32px !important;
					padding: 8px !important;
					box-sizing: border-box !important;
				}
				#<?php echo esc_attr( $uid ); ?> .cm-gh-mob-icon-wrap svg {
					width: 16px !important;
					height: 16px !important;
					display: block !important;
				}
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-col-heading {
				font-size: 14px !important;
				font-weight: 500 !important;
				line-height: 1.35 !important;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-item-title {
				font-size: 16px !important;
				font-weight: 500 !important;
				line-height: 1.35 !important;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-item-desc {
				font-size: 12px !important;
				font-weight: 400 !important;
				line-height: 1.45 !important;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-nav-link {
				color: <?php echo esc_attr( $nav_col ); ?>;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-right-link {
				color: <?php echo esc_attr( $rhs_col ); ?>;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-cta-btn {
				color: <?php echo esc_attr( $rhs_col ); ?>;
				border-color: <?php echo esc_attr( $rhs_col ); ?>;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-mega {
				opacity: 0;
				visibility: hidden;
				transform: translateY(8px);
				pointer-events: none;
				transition: opacity 0.22s ease, transform 0.22s ease, visibility 0.22s ease;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-mega.is-open {
				opacity: 1;
				visibility: visible;
				transform: none;
				pointer-events: auto;
			}
			#<?php echo esc_attr( $uid ); ?> .cm-gh-mega .dg-glass-light {
				background: linear-gradient(155deg, rgba(255, 255, 255, 0.60) 0%, rgba(255, 255, 255, 0.44) 100%) !important;
				backdrop-filter: blur(32px) saturate(185%) !important;
				-webkit-backdrop-filter: blur(32px) saturate(185%) !important;
				border: 1px solid rgba(255, 255, 255, 0.78) !important;
				box-shadow: 0 24px 60px -12px rgba(15, 23, 42, 0.16), 0 0 0 1px rgba(15, 23, 42, 0.04), inset 0 1px 1px rgba(255, 255, 255, 0.95) !important;
			}
		</style>

		<header id="<?php echo esc_attr( $uid ); ?>" class="cm-gh-root relative w-full bg-transparent z-50">
			<div data-cmgh-topbar class="w-full flex items-center justify-between gap-3 py-3">
				<!-- Left: Brand + Mobile Submenu Back + Desktop Nav -->
				<div class="flex items-center gap-7 lg:gap-9 min-w-0">
					<button type="button"
							data-cmgh-mobile-back
							aria-label="Back to menu"
							class="hidden lg:hidden items-center justify-center w-9 h-9 -ml-1.5 bg-transparent border-0 text-[#11110D] cursor-pointer">
						<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<polyline points="15 18 9 12 15 6"/>
						</svg>
					</button>

					<?php if ( ! empty( $logo ) ) : ?>
						<a href="<?php echo esc_url( $logo_to ); ?>" data-cmgh-logo class="inline-flex items-center shrink-0 no-underline">
							<img src="<?php echo esc_url( $logo ); ?>"
								 alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>"
								 style="height: <?php echo esc_attr( $logo_h ); ?>px; width: auto; display: block;" />
						</a>
					<?php endif; ?>

					<nav class="hidden lg:flex items-center gap-6" aria-label="Primary Navigation">
						<?php foreach ( $navs as $nav ) :
							$label   = isset( $nav['label'] ) ? $nav['label'] : '';
							$url     = ! empty( $nav['url']['url'] ) ? $nav['url']['url'] : '#';
							$has_dd  = ( isset( $nav['has_dropdown'] ) && 'yes' === $nav['has_dropdown'] );
							$prefix  = ! empty( $nav['prefix_icon'] ) ? $nav['prefix_icon'] : '';
							?>
							<?php if ( $has_dd ) : ?>
								<button type="button"
										data-cmgh-trigger
										aria-expanded="false"
										class="cm-gh-nav-link inline-flex items-center gap-1.5 bg-transparent border-0 p-0 text-[15px] font-medium cursor-pointer hover:opacity-80 transition-opacity">
									<?php if ( ! empty( $prefix ) ) : ?>
										<span class="inline-flex items-center shrink-0"><?php echo $prefix; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php endif; ?>
									<span><?php echo esc_html( $label ); ?></span>
									<svg class="w-3.5 h-3.5 transition-transform duration-200" data-cmgh-chevron viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
										<path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z" clip-rule="evenodd"/>
									</svg>
								</button>
							<?php else : ?>
								<a href="<?php echo esc_url( $url ); ?>"
								   class="cm-gh-nav-link inline-flex items-center gap-1.5 text-[15px] font-medium no-underline hover:opacity-80 transition-opacity">
									<?php if ( ! empty( $prefix ) ) : ?>
										<span class="inline-flex items-center shrink-0"><?php echo $prefix; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php endif; ?>
									<span><?php echo esc_html( $label ); ?></span>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>
					</nav>
				</div>

				<!-- Center (Mobile Submenu Title) -->
				<span data-cmgh-mobile-subtitle class="hidden lg:hidden text-[17px] font-semibold text-[#11110D] truncate"></span>

				<!-- Right: Sign In + Sign Up CTA + Mobile Hamburger -->
				<div class="flex items-center gap-3 lg:gap-4 shrink-0">
					<?php if ( ! empty( $s['signin_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $s['signin_url']['url'] ) ? $s['signin_url']['url'] : '#' ); ?>"
						   class="cm-gh-right-link hidden lg:inline-flex items-center gap-1.5 text-[14px] font-medium no-underline hover:opacity-85 transition-opacity">
							<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
								<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
							</svg>
							<span><?php echo esc_html( $s['signin_text'] ); ?></span>
						</a>
					<?php endif; ?>

					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $s['cta_url']['url'] ) ? $s['cta_url']['url'] : '#' ); ?>"
						   data-cmgh-cta-bar
						   class="cm-gh-cta-btn inline-flex items-center justify-center rounded-full border border-solid px-3.5 py-2 lg:px-5 lg:py-2 text-[13px] lg:text-[14px] font-semibold lg:font-medium whitespace-nowrap no-underline bg-white/5 backdrop-blur-sm hover:bg-white/15 transition-colors">
							<?php echo esc_html( $s['cta_text'] ); ?>
						</a>
					<?php endif; ?>

					<button type="button"
							data-cmgh-mobile-toggle
							aria-expanded="false"
							aria-label="Toggle Menu"
							class="lg:hidden inline-flex items-center justify-center w-10 h-10 -mr-1.5 bg-transparent border-0 text-[#11110D] cursor-pointer">
						<svg data-cmgh-icon-open class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
							<line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
						</svg>
						<svg data-cmgh-icon-close class="hidden w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
							<line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
						</svg>
					</button>
				</div>
			</div>

			<!-- Desktop Full-Width Mega Dropdown (Deepgram Glassmorphism .dg-glass-light) -->
			<div data-cmgh-mega class="cm-gh-mega hidden lg:block absolute left-0 right-0 top-full pt-0 z-50">
				<div class="dg-glass-light w-full rounded-2xl shadow-2xl">
					<div class="grid grid-cols-12">
						<!-- Left 9 Cols: 3 Columns + Bottom Bar -->
						<div class="col-span-9 flex flex-col justify-between">
							<div class="grid grid-cols-3 gap-8 p-7 xl:p-8">
								<?php
								$this->render_dropdown_column( $s['col1_heading'], $s['col1_items'] );
								$this->render_dropdown_column( $s['col2_heading'], $s['col2_items'] );
								$this->render_dropdown_column( $s['col3_heading'], $s['col3_items'] );
								?>
							</div>

							<?php if ( ! empty( $bots ) ) : ?>
								<div class="grid grid-cols-3 gap-6 px-7 xl:px-8 py-5 border-0 border-t border-solid border-slate-900/10">
									<?php foreach ( $bots as $bot ) :
										$b_url   = ! empty( $bot['url']['url'] ) ? $bot['url']['url'] : '#';
										$b_thumb = ! empty( $bot['thumb']['url'] ) ? $bot['thumb']['url'] : '';
										?>
										<a href="<?php echo esc_url( $b_url ); ?>"
										   class="group flex items-center gap-3.5 no-underline rounded-xl p-1.5 -m-1.5 hover:bg-slate-900/[0.04] transition-colors">
											<?php if ( ! empty( $b_thumb ) ) : ?>
												<img src="<?php echo esc_url( $b_thumb ); ?>"
													 alt="<?php echo esc_attr( $bot['title'] ); ?>"
													 class="h-12 w-12 rounded-xl object-cover shrink-0 shadow-sm" />
											<?php else : ?>
												<span class="h-12 w-12 rounded-xl bg-gradient-to-br from-blue-600 to-cyan-400 text-white flex items-center justify-center shrink-0 shadow-sm">
													<svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
												</span>
											<?php endif; ?>
											<span class="min-w-0">
												<span class="cm-gh-item-title block text-slate-900 group-hover:text-[#3b82f6] transition-colors">
													<?php echo esc_html( $bot['title'] ); ?>
												</span>
												<?php if ( ! empty( $bot['description'] ) ) : ?>
													<span class="cm-gh-item-desc block text-slate-500 mt-0.5">
														<?php echo esc_html( $bot['description'] ); ?>
													</span>
												<?php endif; ?>
											</span>
										</a>
									<?php endforeach; ?>
								</div>
							<?php endif; ?>
						</div>

						<!-- Right 3 Cols: Featured Promo Cards -->
						<?php if ( ! empty( $promos ) ) : ?>
							<div class="col-span-3 border-0 border-l border-solid border-slate-900/10 p-7 xl:p-8 flex flex-col gap-6 bg-white/30">
								<?php foreach ( $promos as $promo ) :
									$p_url = ! empty( $promo['url']['url'] ) ? $promo['url']['url'] : '#';
									$p_img = ! empty( $promo['image']['url'] ) ? $promo['image']['url'] : '';
									?>
									<a href="<?php echo esc_url( $p_url ); ?>" class="group block no-underline">
										<?php if ( ! empty( $promo['heading'] ) ) : ?>
											<div class="cm-gh-col-heading mb-3 text-[#4361ee] uppercase tracking-[0.06em]">
												<?php echo esc_html( $promo['heading'] ); ?>
											</div>
										<?php endif; ?>
										<div class="overflow-hidden rounded-xl mb-2.5 bg-gradient-to-br from-slate-900 via-blue-900 to-indigo-700 aspect-[16/9]">
											<?php if ( ! empty( $p_img ) ) : ?>
												<img src="<?php echo esc_url( $p_img ); ?>"
													 alt="<?php echo esc_attr( $promo['heading'] ); ?>"
													 class="w-full h-full object-cover transition-transform duration-300 group-hover:scale-105" />
											<?php endif; ?>
										</div>
										<?php if ( ! empty( $promo['caption_title'] ) ) : ?>
											<div class="cm-gh-item-title text-slate-900 mb-0.5">
												<?php echo esc_html( $promo['caption_title'] ); ?>
											</div>
										<?php endif; ?>
										<?php if ( ! empty( $promo['caption'] ) ) : ?>
											<p class="cm-gh-item-desc m-0 text-slate-600">
												<?php echo esc_html( $promo['caption'] ); ?>
											</p>
										<?php endif; ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>

			<!-- Mobile / Tablet Zendesk-Style Drill-Down Drawer -->
			<div data-cmgh-mobile-panel class="hidden lg:hidden flex flex-col justify-between bg-white">
				<div class="flex-1 overflow-y-auto px-4 pt-3 pb-6">
					<!-- Level 1: Main Navigation List -->
					<div data-cmgh-mobile-main class="flex flex-col">
						<?php foreach ( $navs as $nav ) :
							$label  = isset( $nav['label'] ) ? $nav['label'] : '';
							$url    = ! empty( $nav['url']['url'] ) ? $nav['url']['url'] : '#';
							$has_dd = ( isset( $nav['has_dropdown'] ) && 'yes' === $nav['has_dropdown'] );
							$prefix = ! empty( $nav['prefix_icon'] ) ? $nav['prefix_icon'] : '';
							?>
							<?php if ( $has_dd ) : ?>
								<button type="button"
										data-cmgh-mobile-sub-open
										data-sub-title="<?php echo esc_attr( $label ); ?>"
										class="w-full flex items-center gap-2 py-3 bg-transparent border-0 text-left text-[16px] font-semibold text-[#11110D] cursor-pointer">
									<?php if ( ! empty( $prefix ) ) : ?>
										<span class="inline-flex items-center shrink-0"><?php echo $prefix; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php endif; ?>
									<span><?php echo esc_html( $label ); ?></span>
									<svg class="w-4 h-4 text-[#11110D] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<polyline points="9 18 15 12 9 6"/>
									</svg>
								</button>
							<?php else : ?>
								<a href="<?php echo esc_url( $url ); ?>"
								   class="inline-flex items-center gap-2 py-3 text-[16px] font-semibold text-[#11110D] no-underline">
									<?php if ( ! empty( $prefix ) ) : ?>
										<span class="inline-flex items-center shrink-0"><?php echo $prefix; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<?php endif; ?>
									<span><?php echo esc_html( $label ); ?></span>
								</a>
							<?php endif; ?>
						<?php endforeach; ?>

						<?php if ( ! empty( $s['signin_text'] ) ) : ?>
							<a href="<?php echo esc_url( ! empty( $s['signin_url']['url'] ) ? $s['signin_url']['url'] : '#' ); ?>"
							   class="inline-flex items-center gap-2.5 py-3 text-[16px] font-semibold text-[#11110D] no-underline">
								<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
									<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
								</svg>
								<span><?php echo esc_html( $s['signin_text'] ); ?></span>
							</a>
						<?php endif; ?>
					</div>

					<!-- Level 2: Sub-Menu Drill-Down List -->
					<div data-cmgh-mobile-sub class="hidden flex flex-col gap-4 pt-1">
						<?php
						$col_groups = [ $s['col1_items'], $s['col2_items'], $s['col3_items'] ];
						foreach ( $col_groups as $g_idx => $g_items ) :
							if ( empty( $g_items ) || ! is_array( $g_items ) ) {
								continue;
							}
							if ( $g_idx > 0 ) : ?>
								<div class="border-0 border-t border-solid border-slate-200/80 my-1"></div>
							<?php endif; ?>
							<div class="flex flex-col gap-1">
								<?php foreach ( $g_items as $item ) :
									$i_title = isset( $item['title'] ) ? $item['title'] : '';
									$i_desc  = isset( $item['description'] ) ? $item['description'] : '';
									$i_badge = isset( $item['badge'] ) ? trim( $item['badge'] ) : '';
									$i_url   = ! empty( $item['url']['url'] ) ? $item['url']['url'] : '#';
									$i_icon  = ! empty( $item['icon_svg'] ) ? $item['icon_svg'] : '';
									?>
									<a href="<?php echo esc_url( $i_url ); ?>"
									   class="flex items-start gap-4 p-3 rounded-2xl hover:bg-slate-50 no-underline transition-colors">
										<?php if ( ! empty( $i_icon ) ) : ?>
											<span class="cm-gh-mob-icon-wrap w-8 h-8 p-2 rounded-lg bg-slate-100 text-slate-800 flex items-center justify-center shrink-0">
												<?php echo $i_icon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
											</span>
										<?php endif; ?>
										<div class="min-w-0 flex-1">
											<div class="flex items-center gap-2">
												<span class="text-[15px] font-semibold text-[#11110D] leading-snug">
													<?php echo esc_html( $i_title ); ?>
												</span>
												<?php if ( '' !== $i_badge ) : ?>
													<span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-slate-900/5 text-slate-700 border border-slate-900/15 leading-none">
														<?php echo esc_html( $i_badge ); ?>
													</span>
												<?php endif; ?>
											</div>
											<?php if ( '' !== $i_desc ) : ?>
												<p class="m-0 mt-0.5 text-[13px] font-normal text-slate-600 leading-snug">
													<?php echo esc_html( $i_desc ); ?>
												</p>
											<?php endif; ?>
										</div>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<!-- Pinned Bottom CTA Stack -->
				<div class="shrink-0 bg-white px-4 pt-3 pb-4 border-0 border-t border-solid border-slate-100 flex flex-col gap-2.5">
					<?php if ( ! empty( $s['cta_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $s['cta_url']['url'] ) ? $s['cta_url']['url'] : '#' ); ?>"
						   class="w-full h-[44px] rounded-full bg-[#11110D] text-white text-[15px] font-semibold flex items-center justify-center no-underline">
							<?php echo esc_html( $s['cta_text'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $s['signin_text'] ) ) : ?>
						<a href="<?php echo esc_url( ! empty( $s['signin_url']['url'] ) ? $s['signin_url']['url'] : '#' ); ?>"
						   class="w-full h-[44px] rounded-full border border-solid border-slate-300 bg-transparent text-[#11110D] text-[15px] font-semibold flex items-center justify-center no-underline">
							<?php echo esc_html( $s['signin_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</header>

		<script>
			(function () {
				var root = document.getElementById('<?php echo esc_js( $uid ); ?>');
				if (!root || root.dataset.cmghInit === '1') return;
				root.dataset.cmghInit = '1';

				var mega = root.querySelector('[data-cmgh-mega]');
				var triggers = root.querySelectorAll('[data-cmgh-trigger]');
				var closeTimer = null;

				function setMegaOpen(open) {
					if (!mega) return;
					mega.classList.toggle('is-open', open);
					triggers.forEach(function (t) {
						t.setAttribute('aria-expanded', open ? 'true' : 'false');
						var chev = t.querySelector('[data-cmgh-chevron]');
						if (chev) chev.style.transform = open ? 'rotate(180deg)' : 'rotate(0deg)';
					});
				}

				triggers.forEach(function (btn) {
					btn.addEventListener('mouseenter', function () {
						if (closeTimer) clearTimeout(closeTimer);
						setMegaOpen(true);
					});
					btn.addEventListener('click', function (e) {
						e.preventDefault();
						var isOpen = mega && mega.classList.contains('is-open');
						setMegaOpen(!isOpen);
					});
				});

				if (mega) {
					mega.addEventListener('mouseenter', function () {
						if (closeTimer) clearTimeout(closeTimer);
					});
					mega.addEventListener('mouseleave', function () {
						closeTimer = setTimeout(function () { setMegaOpen(false); }, 150);
					});
				}

				root.addEventListener('mouseleave', function () {
					closeTimer = setTimeout(function () { setMegaOpen(false); }, 180);
				});

				document.addEventListener('click', function (e) {
					if (!root.contains(e.target)) setMegaOpen(false);
				});
				var stickyHost = root.closest('.ekit-template-content-header, .elementor-location-header, [data-elementor-type="header"]') || root;
				var mobToggle = root.querySelector('[data-cmgh-mobile-toggle]');
				var mobPanel = root.querySelector('[data-cmgh-mobile-panel]');
				var mobMain = root.querySelector('[data-cmgh-mobile-main]');
				var mobSub = root.querySelector('[data-cmgh-mobile-sub]');
				var mobBack = root.querySelector('[data-cmgh-mobile-back]');
				var mobSubtitle = root.querySelector('[data-cmgh-mobile-subtitle]');
				var mobLogo = root.querySelector('[data-cmgh-logo]');
				var iconOpen = root.querySelector('[data-cmgh-icon-open]');
				var iconClose = root.querySelector('[data-cmgh-icon-close]');

				function setMobileSub(open, title, fromBack) {
					if (!mobMain || !mobSub) return;
					mobMain.classList.toggle('hidden', open);
					mobMain.classList.toggle('is-back-enter', !open && !!fromBack);
					mobSub.classList.toggle('hidden', !open);
					if (mobBack) {
						mobBack.classList.toggle('hidden', !open);
						mobBack.classList.toggle('inline-flex', open);
					}
					if (mobLogo) mobLogo.classList.toggle('hidden', open);
					if (mobSubtitle) {
						mobSubtitle.textContent = open ? (title || '') : '';
						mobSubtitle.classList.toggle('hidden', !open);
					}
				}

				function setMobileOpen(open) {
					if (!mobPanel) return;
					if (open) {
						var rect = root.getBoundingClientRect();
						root.style.setProperty('--cmgh-bar-h', Math.round(rect.bottom) + 'px');
					}
					mobPanel.classList.toggle('hidden', !open);
					stickyHost.classList.toggle('is-mobile-open', open);
					if (mobToggle) mobToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
					if (iconOpen) iconOpen.classList.toggle('hidden', open);
					if (iconClose) iconClose.classList.toggle('hidden', !open);
					if (!open) setMobileSub(false, '');
					onScroll();
				}

				if (mobToggle && mobPanel) {
					mobToggle.addEventListener('click', function () {
						setMobileOpen(mobPanel.classList.contains('hidden'));
					});
				}

				root.querySelectorAll('[data-cmgh-mobile-sub-open]').forEach(function (btn) {
					btn.addEventListener('click', function () {
						setMobileSub(true, btn.getAttribute('data-sub-title') || '');
					});
				});

				if (mobBack) {
					mobBack.addEventListener('click', function () {
						setMobileSub(false, '', true);
					});
				}

				document.addEventListener('keydown', function (e) {
					if (e.key === 'Escape') {
						setMegaOpen(false);
						setMobileOpen(false);
					}
				});
				var lastY = window.scrollY || window.pageYOffset || 0;
				function onScroll() {
					var y = window.scrollY || window.pageYOffset || 0;
					var megaOpen = mega && mega.classList.contains('is-open');
					var mobOpen = mobPanel && !mobPanel.classList.contains('hidden');

					if (y <= 40) {
						stickyHost.classList.remove('is-scrolled', 'is-hidden');
					} else {
						stickyHost.classList.add('is-scrolled');
						if (megaOpen || mobOpen) {
							stickyHost.classList.remove('is-hidden');
						} else if (y > lastY + 4 && y > 80) {
							stickyHost.classList.add('is-hidden');
						} else if (y < lastY - 4) {
							stickyHost.classList.remove('is-hidden');
						}
					}
					lastY = y <= 0 ? 0 : y;
				}
				window.addEventListener('scroll', onScroll, { passive: true });
				onScroll();
			})();
		</script>
		<?php
	}
}
