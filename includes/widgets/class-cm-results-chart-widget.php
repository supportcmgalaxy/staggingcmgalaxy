<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

class CM_Results_Chart_Widget extends Widget_Base {

	public function get_name() {
		return 'cm_results_chart';
	}

	public function get_title() {
		return esc_html__( 'CM Results Chart (3D)', 'cm-results-chart' );
	}

	public function get_icon() {
		return 'eicon-line-chart';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_script_depends() {
		return [ 'cm-threejs', 'cm-gsap-sections' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_content',
			[
				'label' => esc_html__( 'Heading & Metrics', 'cm-results-chart' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'heading_before',
			[
				'label'   => esc_html__( 'Heading Before Highlight', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'The ',
			]
		);

		$this->add_control(
			'heading_highlight',
			[
				'label'   => esc_html__( 'Highlighted Word', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'results',
			]
		);

		$this->add_control(
			'heading_after',
			[
				'label'   => esc_html__( 'Heading After Highlight', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => ' speak in Conversions',
			]
		);

		$rep = new Repeater();
		$rep->add_control(
			'label',
			[
				'label'   => esc_html__( 'Metric Label', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Increase in conversion rate',
			]
		);
		$rep->add_control(
			'value',
			[
				'label'   => esc_html__( 'Metric Value', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => '117%',
			]
		);

		$this->add_control(
			'metrics',
			[
				'label'       => esc_html__( 'Metrics List', 'cm-results-chart' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $rep->get_controls(),
				'title_field' => '{{{ value }}} — {{{ label }}}',
				'default'     => [
					[ 'label' => 'Increase in conversion rate', 'value' => '117%' ],
					[ 'label' => 'Revenue growth', 'value' => '50%' ],
					[ 'label' => 'ROAS', 'value' => '3.7x' ],
					[ 'label' => 'Increase in marketing ROI', 'value' => '44%' ],
				],
			]
		);

		$this->end_controls_section();

		$this->start_controls_section(
			'section_cta',
			[
				'label' => esc_html__( 'Bottom CTA Bar', 'cm-results-chart' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$this->add_control(
			'cta_title',
			[
				'label'   => esc_html__( 'CTA Title', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Engage smarter. Connect deeper. Grow faster.',
			]
		);

		$this->add_control(
			'cta_subtitle',
			[
				'label'   => esc_html__( 'CTA Subtitle', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => "It's concise, memorable, benefit-driven, and works particularly well as a SaaS website hero headline.",
			]
		);

		$this->add_control(
			'btn_primary_text',
			[
				'label'   => esc_html__( 'Primary Button Text', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Book a Demo',
			]
		);

		$this->add_control(
			'btn_primary_url',
			[
				'label'   => esc_html__( 'Primary Button URL', 'cm-results-chart' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->add_control(
			'btn_secondary_text',
			[
				'label'   => esc_html__( 'Secondary Button Text', 'cm-results-chart' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'Start free trial',
			]
		);

		$this->add_control(
			'btn_secondary_url',
			[
				'label'   => esc_html__( 'Secondary Button URL', 'cm-results-chart' ),
				'type'    => Controls_Manager::URL,
				'default' => [ 'url' => '#' ],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$s = $this->get_settings_for_display();
		$p_url = ! empty( $s['btn_primary_url']['url'] ) ? $s['btn_primary_url']['url'] : '#';
		$s_url = ! empty( $s['btn_secondary_url']['url'] ) ? $s['btn_secondary_url']['url'] : '#';
		?>
		<div class="w-full bg-white">
			<div class="cm-rc-section relative w-full overflow-hidden pt-6 md:pt-6 pb-6 md:pb-12 px-4 md:px-6">
				<canvas class="cm-rc-canvas absolute inset-0 w-full h-full pointer-events-none opacity-45 md:opacity-100"></canvas>
				<div class="relative z-10">
					<h2 class="text-3xl md:text-[44px] font-medium text-slate-900 mb-6 md:mb-10 leading-tight">
						<?php echo esc_html( $s['heading_before'] ); ?><span class="text-blue-500"><?php echo esc_html( $s['heading_highlight'] ); ?></span><?php echo esc_html( $s['heading_after'] ); ?>
					</h2>
					<div class="grid grid-cols-2 md:grid-cols-1 gap-x-4 gap-y-5 md:gap-6 md:max-w-xs">
						<?php if ( ! empty( $s['metrics'] ) ) : ?>
							<?php foreach ( $s['metrics'] as $m ) : ?>
								<div class="cm-rc-metric" style="opacity: 0; transform: translateY(20px); transition: opacity 0.55s ease, transform 0.6s cubic-bezier(0.22, 1, 0.36, 1);">
									<div class="text-slate-600 mb-1 text-xs sm:text-sm md:text-[16px] font-medium"><?php echo esc_html( $m['label'] ); ?></div>
									<div class="text-slate-900 tracking-tight text-4xl sm:text-5xl md:text-[54px] font-normal leading-[1.1]"><?php echo esc_html( $m['value'] ); ?></div>
								</div>
							<?php endforeach; ?>
						<?php endif; ?>
					</div>
				</div>
				<svg class="relative mt-4 h-36 w-full md:mt-0 md:absolute md:inset-0 md:h-full pointer-events-none" viewBox="0 0 1200 520" preserveAspectRatio="none" fill="none">
					<defs>
						<linearGradient id="cm-rc-line-grad" x1="0%" y1="100%" x2="100%" y2="0%">
							<stop offset="0%" stop-color="#dbeafe"/>
							<stop offset="35%" stop-color="#3b82f6"/>
							<stop offset="75%" stop-color="#10b981"/>
							<stop offset="100%" stop-color="#36d462"/>
						</linearGradient>
					</defs>
					<path d="M 145 478 L 220 462 L 295 458 L 370 422 L 445 408 L 520 365 L 585 380 L 645 345 L 700 305 L 755 320 L 810 270 L 865 275 L 920 225 L 975 200 L 1030 210 L 1095 155 L 1165 95"
						  stroke="url(#cm-rc-line-grad)" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
				</svg>
			</div>

			<div class="w-full px-4 md:px-6 py-8 flex flex-col md:flex-row items-start md:items-center justify-between gap-6" style="border-top: 1px solid #e2e8f0; padding-top: 32px; padding-bottom: 32px;">
				<div>
					<h3 class="text-xl md:text-2xl font-semibold text-slate-900 mb-1"><?php echo esc_html( $s['cta_title'] ); ?></h3>
					<p class="text-sm text-slate-600 m-0"><?php echo esc_html( $s['cta_subtitle'] ); ?></p>
				</div>
				<div class="flex flex-wrap items-center gap-3 shrink-0">
					<?php if ( ! empty( $s['btn_primary_text'] ) ) : ?>
						<a href="<?php echo esc_url( $p_url ); ?>" class="px-6 py-3 rounded-full bg-slate-950 text-white text-sm font-medium no-underline hover:bg-slate-800 transition-colors">
							<?php echo esc_html( $s['btn_primary_text'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $s['btn_secondary_text'] ) ) : ?>
						<a href="<?php echo esc_url( $s_url ); ?>" class="px-6 py-3 rounded-full text-slate-900 text-sm font-medium no-underline hover:bg-slate-50 transition-colors" style="border: 1px solid #cbd5e1;">
							<?php echo esc_html( $s['btn_secondary_text'] ); ?>
						</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
		<?php
	}
}
