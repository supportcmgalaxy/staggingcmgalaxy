<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Icons_Manager;

class CM_Sidebar_Cards_Widget extends Widget_Base {

	public function get_name() {
		return 'cm_sidebar_cards';
	}

	public function get_title() {
		return esc_html__( 'CM Sidebar Feature Cards', 'cm-sidebar-cards' );
	}

	public function get_icon() {
		return 'eicon-posts-list';
	}

	public function get_categories() {
		return [ 'general' ];
	}

	public function get_script_depends() {
		return [ 'cm-gsap-sections' ];
	}

	protected function register_controls() {
		$this->start_controls_section(
			'section_cards',
			[
				'label' => esc_html__( 'Sidebar Icons & Cards', 'cm-sidebar-cards' ),
				'tab'   => Controls_Manager::TAB_CONTENT,
			]
		);

		$repeater = new Repeater();

		$repeater->add_control(
			'nav_icon',
			[
				'label'   => esc_html__( 'Sidebar Icon', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::ICONS,
				'default' => [
					'value'   => 'fas fa-mouse-pointer',
					'library' => 'fa-solid',
				],
			]
		);

		$repeater->add_control(
			'badge_text',
			[
				'label'   => esc_html__( 'Badge Text', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::TEXT,
				'default' => 'See Everything',
			]
		);

		$repeater->add_control(
			'title',
			[
				'label'   => esc_html__( 'Heading', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Every touchpoint, tracked. First click to last, fully credited.',
			]
		);

		$repeater->add_control(
			'description',
			[
				'label'   => esc_html__( 'Description', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => 'Down to the exact click — platform, device, and timestamp, every step of the way.',
			]
		);

		$repeater->add_control(
			'checklist',
			[
				'label'   => esc_html__( 'Checklist Items (One per line)', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::TEXTAREA,
				'default' => "Campaign and UTM detail at every step\nSession-level detail — pages viewed, time on page, exit point\nFirst Source vs. Last Source, side by side, on every conversion",
			]
		);

		$repeater->add_control(
			'right_image_url',
			[
				'label'       => esc_html__( 'Right Side Image URL', 'cm-sidebar-cards' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'https://example.com/image.png',
				'default'     => '',
			]
		);

		$repeater->add_control(
			'right_svg_code',
			[
				'label'       => esc_html__( 'Right Side Animated SVG / HTML Code', 'cm-sidebar-cards' ),
				'type'        => Controls_Manager::CODE,
				'language'    => 'html',
				'rows'        => 8,
				'default'     => '',
				'description' => esc_html__( 'Paste your animated SVG or HTML code here.', 'cm-sidebar-cards' ),
			]
		);

		$repeater->add_control(
			'badge_bg_color',
			[
				'label'   => esc_html__( 'Badge & Check BG Color', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#e0f2fe',
			]
		);

		$repeater->add_control(
			'badge_text_color',
			[
				'label'   => esc_html__( 'Badge & Check Text Color', 'cm-sidebar-cards' ),
				'type'    => Controls_Manager::COLOR,
				'default' => '#0284c7',
			]
		);

		$this->add_control(
			'cards',
			[
				'label'       => esc_html__( 'Cards List', 'cm-sidebar-cards' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ badge_text }}}',
				'default'     => [
					[
						'badge_text' => 'See Everything',
						'title'      => 'Every touchpoint, tracked. First click to last, fully credited.',
					],
					[
						'badge_text' => 'Down to the creative',
						'title'      => 'Know which ad actually sold the product — not just which campaign.',
					],
				],
			]
		);

		$this->end_controls_section();
	}

	protected function render() {
		$settings = $this->get_settings_for_display();
		if ( empty( $settings['cards'] ) ) {
			return;
		}
		?>
		<div class="cm-sc-wrapper w-full flex items-start gap-6 md:gap-10">
			<aside class="hidden md:flex flex-col gap-2 sticky shrink-0 bg-white rounded-full p-1.5 shadow-sm z-20" style="top: 195px; margin-top: 195px; border: 1.06px solid #E5E5E5;">
				<?php foreach ( $settings['cards'] as $index => $item ) :
					$is_first = ( 0 === $index );
					$btn_cls  = $is_first
						? 'is-active text-white shadow-sm'
						: 'text-slate-500 hover:bg-slate-100';
					?>
					<button type="button"
							aria-pressed="<?php echo $is_first ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( ! empty( $item['badge_text'] ) ? $item['badge_text'] : 'Card ' . ( $index + 1 ) ); ?>"
							class="cm-sc-nav-btn w-10 h-10 rounded-full flex items-center justify-center transition-colors cursor-pointer border-0 <?php echo esc_attr( $btn_cls ); ?>">
						<?php Icons_Manager::render_icon( $item['nav_icon'], [ 'aria-hidden' => 'true', 'class' => 'w-4 h-4' ] ); ?>
					</button>
				<?php endforeach; ?>
			</aside>

			<div class="cm-sc-cards-stage flex-1 min-w-0 flex flex-col gap-12 md:gap-20">
				<?php foreach ( $settings['cards'] as $item ) :
					$badge_bg  = ! empty( $item['badge_bg_color'] ) ? $item['badge_bg_color'] : '#e0f2fe';
					$badge_col = ! empty( $item['badge_text_color'] ) ? $item['badge_text_color'] : '#0284c7';
					$checklist = ! empty( $item['checklist'] ) ? explode( "\n", str_replace( "\r", '', $item['checklist'] ) ) : [];
					?>
					<div class="cm-sc-card w-full grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">
						<div class="lg:col-span-6 flex flex-col items-start">
							<?php if ( ! empty( $item['badge_text'] ) ) : ?>
								<span class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-semibold mb-4"
									  style="background-color: <?php echo esc_attr( $badge_bg ); ?>; color: <?php echo esc_attr( $badge_col ); ?>;">
									<?php if ( ! empty( $item['nav_icon']['value'] ) ) : ?>
										<span class="cm-sc-badge-icon inline-flex items-center justify-center shrink-0 text-white" style="width: 14px; height: 14px; color: #ffffff;">
											<?php Icons_Manager::render_icon( $item['nav_icon'], [ 'aria-hidden' => 'true', 'class' => 'w-3.5 h-3.5 text-white', 'style' => 'color: #ffffff; fill: #ffffff;' ] ); ?>
										</span>
									<?php endif; ?>
									<span><?php echo esc_html( $item['badge_text'] ); ?></span>
								</span>
							<?php endif; ?>

							<?php if ( ! empty( $item['title'] ) ) : ?>
								<h2 class="text-2xl md:text-4xl font-bold text-slate-900 leading-tight mb-4">
									<?php echo esc_html( $item['title'] ); ?>
								</h2>
							<?php endif; ?>

							<?php if ( ! empty( $item['description'] ) ) : ?>
								<p class="text-sm md:text-base text-slate-600 leading-relaxed mb-5">
									<?php echo esc_html( $item['description'] ); ?>
								</p>
							<?php endif; ?>

							<?php if ( ! empty( $checklist ) ) : ?>
								<ul class="flex flex-col gap-3 m-0 p-0 list-none">
									<?php foreach ( $checklist as $feat ) :
										$clean_feat = trim( $feat );
										if ( '' === $clean_feat ) {
											continue;
										}
										?>
										<li class="flex items-start gap-2.5 text-sm text-slate-700">
											<span class="w-[22px] h-[22px] rounded-full flex items-center justify-center shrink-0 mt-0.5"
												  style="background-color: <?php echo esc_attr( $badge_bg ); ?>; color: <?php echo esc_attr( $badge_col ); ?>;">
												<svg width="11" height="11" viewBox="0 0 12 12" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="2.5 6.5 5 9 9.5 3.5"/></svg>
											</span>
											<span><?php echo esc_html( $clean_feat ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
						</div>

						<div class="lg:col-span-6 flex justify-center lg:justify-end">
							<?php if ( ! empty( $item['right_image_url'] ) ) : ?>
								<div class="cm-sc-right-card w-full max-w-[550px]">
									<?php if ( preg_match( '/\.svg(\?.*)?$/i', $item['right_image_url'] ) ) : ?>
										<object type="image/svg+xml"
												data-cmg-src="<?php echo esc_url( $item['right_image_url'] ); ?>"
												aria-label="<?php echo esc_attr( $item['title'] ); ?>"
												class="w-full rounded-2xl block"
												style="width:100%;aspect-ratio:550/575;display:block;pointer-events:none;"></object>
									<?php else : ?>
										<img src="<?php echo esc_url( $item['right_image_url'] ); ?>"
											 alt="<?php echo esc_attr( $item['title'] ); ?>"
											 class="w-full h-auto rounded-2xl object-contain block"
											 loading="lazy"
											 decoding="async">
									<?php endif; ?>
								</div>
							<?php elseif ( ! empty( $item['right_svg_code'] ) ) : ?>
								<?php
								$svg_markup = trim( (string) $item['right_svg_code'] );
								if ( preg_match( '/<img[^>]+src=["\']([^"\']+\.svg(?:\?[^"\']*)?)["\'][^>]*>/i', $svg_markup, $m ) ) {
									$svg_markup = '<object type="image/svg+xml" data-cmg-src="' . esc_url( $m[1] ) . '" class="w-full rounded-2xl block" style="width:100%;aspect-ratio:550/575;display:block;pointer-events:none;"></object>';
								}
								?>
								<div class="cm-sc-right-card cm-sc-svg-wrap w-full max-w-[550px]">
									<?php echo $svg_markup; ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}
