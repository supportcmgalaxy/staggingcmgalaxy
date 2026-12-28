<?php
/**
 * CMGalaxy Interactive Dashboard + Lex AI Shortcode: [cmg_interactive_dashboard]
 * Full working, GSAP-animated, responsive Tailwind CSS conversion of Frame 1000004724.svg.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue interactive dashboard script and GSAP dependencies.
 */
function cmg_enqueue_interactive_dashboard_assets() {
	if ( function_exists( 'cmg_register_gsap_scripts' ) ) {
		cmg_register_gsap_scripts();
	}

	wp_enqueue_script( 'gsap' );
	wp_enqueue_script( 'gsap-scrolltrigger' );

	$js_path = get_template_directory() . '/assets/js/cmg-interactive-dashboard.js';
	$js_uri  = get_template_directory_uri() . '/assets/js/cmg-interactive-dashboard.js';

	wp_enqueue_script(
		'cmg-interactive-dashboard',
		$js_uri,
		array( 'gsap', 'gsap-scrolltrigger' ),
		file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0',
		true
	);
}

/**
 * Render [cmg_interactive_dashboard] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_interactive_dashboard_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'user_name'    => 'Olivia Wilson',
			'user_email'   => 'olivia@mail.com',
			'date_label'   => 'Monday, 10 July 2024',
			'account_name' => 'Master Account',
			'lex_title'    => "Hello, I'm Lex",
			'lex_subtitle' => 'Your AI Assistant, Ready to help you with your marketing data analysis needs!',
			'wrapped'      => '1',
			'scroll_expand'=> '1',
		),
		$atts,
		'cmg_interactive_dashboard'
	);

	cmg_enqueue_interactive_dashboard_assets();

	$logo_url  = get_template_directory_uri() . '/assets/images/cmg-dashboard-logo.png';
	$is_wrap   = ( '0' !== (string) $atts['wrapped'] && 'false' !== strtolower( (string) $atts['wrapped'] ) );
	$is_expand = ( '0' !== (string) $atts['scroll_expand'] && 'false' !== strtolower( (string) $atts['scroll_expand'] ) );

	$nav_items = array(
		array( 'key' => 'dashboard', 'label' => 'Dashboard', 'icon' => '<path d="M3 10.5L10 4l7 6.5V17a1 1 0 0 1-1 1h-4v-5H8v5H4a1 1 0 0 1-1-1v-6.5z"/>' ),
		array( 'key' => 'funnel', 'label' => 'Funnel', 'icon' => '<path d="M3 4h14l-5.2 6.2V16l-3.6 1.5v-7.3L3 4z"/>' ),
		array( 'key' => 'google', 'label' => 'Google', 'icon' => '<path d="M16.5 10.2c0-.5-.04-1-.12-1.45H10v2.8h3.65a3.1 3.1 0 0 1-1.35 2.05v1.7h2.18c1.28-1.18 2.02-2.92 2.02-5.1z"/><path d="M10 16.8c1.82 0 3.35-.6 4.47-1.63l-2.18-1.7c-.6.4-1.37.65-2.29.65-1.76 0-3.25-1.19-3.78-2.79H3.97v1.75A6.75 6.75 0 0 0 10 16.8z"/>' ),
		array( 'key' => 'meta', 'label' => 'Meta', 'icon' => '<path d="M4.2 12.2c0-2.1 1.4-4 3.1-4 1.3 0 2.1.8 2.7 1.8.6-1 1.4-1.8 2.7-1.8 1.7 0 3.1 1.9 3.1 4 0 1.8-1.1 3.1-2.5 3.1-1.2 0-2.1-.7-3.3-2.6-1.2 1.9-2.1 2.6-3.3 2.6-1.4 0-2.5-1.3-2.5-3.1z"/>' ),
		array( 'key' => 'linkedin', 'label' => 'LinkedIn', 'icon' => '<rect x="3" y="3" width="14" height="14" rx="2.5"/><path d="M6.8 8.8v4.8M6.8 6.4v.2M10 13.6V8.8m0 1.4c.5-.9 1.3-1.4 2.2-1.4 1.2 0 1.8.8 1.8 2.2v2.6"/>' ),
		array( 'key' => 'amazon', 'label' => 'Amazon', 'icon' => '<path d="M6 12.5c2.4 1.7 5.6 1.7 8 0M13 11.8l1.6.4-.3 1.6"/><circle cx="10" cy="8.5" r="2.6"/>' ),
		array( 'key' => 'x', 'label' => 'X/Twitter', 'icon' => '<path d="M4.5 4.5l11 11M15.5 4.5l-11 11"/>' ),
		array( 'key' => 'dv360', 'label' => 'DV360', 'icon' => '<path d="M5 4.5l10 5.5-10 5.5V4.5z"/>' ),
		array( 'key' => 'pinterest', 'label' => 'Pinterest', 'icon' => '<circle cx="10" cy="10" r="6.8"/><path d="M8.5 14.5l1-4.2m0 0a2.2 2.2 0 1 1 2.4 1.5"/>' ),
		array( 'key' => 'push', 'label' => 'Push Notification', 'icon' => '<path d="M10 4a4.5 4.5 0 0 1 4.5 4.5v3.2l1.2 1.8H4.3l1.2-1.8V8.5A4.5 4.5 0 0 1 10 4z"/><path d="M8.5 15.5a1.5 1.5 0 0 0 3 0"/>' ),
	);

	$kpi_cards = array(
		array( 'key' => 'spends', 'default' => '$212,728', 'label' => 'Spends', 'icon' => '<rect x="3" y="5" width="14" height="10" rx="2"/><circle cx="10" cy="10" r="2"/>' ),
		array( 'key' => 'impression', 'default' => '816,992', 'label' => 'Impression', 'icon' => '<path d="M2.5 10s2.8-4.5 7.5-4.5S17.5 10 17.5 10s-2.8 4.5-7.5 4.5S2.5 10 2.5 10z"/><circle cx="10" cy="10" r="2"/>' ),
		array( 'key' => 'clicks', 'default' => '30,964', 'label' => 'Clicks', 'icon' => '<path d="M5 3.5l9.5 4.2-4 1.6-1.6 4L5 3.5z"/><path d="M11 11l3.5 3.5"/>' ),
		array( 'key' => 'ctr', 'default' => '3.79%', 'label' => 'CTR', 'icon' => '<path d="M4.5 14.5l11-11"/><circle cx="6.5" cy="6" r="1.5"/><circle cx="13.5" cy="13" r="1.5"/>' ),
		array( 'key' => 'cpc', 'default' => '$6.87', 'label' => 'Avg. CPC', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.5v7M8 8.5c0-.8.9-1.3 2-1.3s2 .5 2 1.3-.8 1.2-2 1.4-2 .6-2 1.4.9 1.3 2 1.3 2-.5 2-1.3"/>' ),
		array( 'key' => 'orders', 'default' => '2,189', 'label' => 'Orders', 'icon' => '<path d="M4 5h2l1.2 6.8h6.8l1.2-4.8H6.5"/><circle cx="8" cy="14.8" r="1.1"/><circle cx="13.2" cy="14.8" r="1.1"/>' ),
		array( 'key' => 'cpm', 'default' => '$260', 'label' => 'Avg CPM', 'icon' => '<rect x="3.5" y="4.5" width="13" height="11" rx="2"/><path d="M6.5 9.5h7M6.5 12.2h4.5"/>' ),
		array( 'key' => 'ordersValue', 'default' => '$794,607', 'label' => 'Orders Value', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.8v6.4M7.2 10h5.6"/>' ),
	);

	$months = array( 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun' );

	ob_start();
	?>
	<style>
		.cmg-id-root {
			font-family: 'Onest', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}
		.cmg-id-lex-border {
			background: linear-gradient(210deg, #3A7DFF 0%, #36D462 100%);
		}
		.cmg-id-nav-scroll::-webkit-scrollbar,
		.cmg-id-lex-messages::-webkit-scrollbar {
			height: 4px;
			width: 4px;
		}
		.cmg-id-nav-scroll::-webkit-scrollbar-thumb,
		.cmg-id-lex-messages::-webkit-scrollbar-thumb {
			background: #CBD5E1;
			border-radius: 9999px;
		}
	</style>

	<div class="cmg-id-root w-full" data-cmg-interactive-dashboard data-scroll-expand="<?php echo $is_expand ? '1' : '0'; ?>">
		<div data-cmg-expand-stage class="<?php echo $is_wrap ? 'rounded-[22px] p-1.5 sm:p-2.5 lg:p-4 bg-white/15 border border-solid border-white/25 shadow-2xl backdrop-blur-sm' : ''; ?> <?php echo $is_expand ? 'lg:min-h-[88vh]' : ''; ?> flex flex-col lg:flex-row gap-3 items-stretch box-border">

			<!-- LEFT: Main CMGalaxy Dashboard Card -->
			<div class="flex-1 min-w-0 bg-white rounded-[17px] border border-solid border-[#E0E9F9] overflow-hidden flex flex-col lg:flex-row text-[#0F172A] shadow-sm">

				<!-- Sidebar -->
				<aside class="w-full lg:w-[172px] shrink-0 bg-white border-0 border-b lg:border-b-0 lg:border-r border-solid border-[#ECEFFF] flex flex-col justify-between">
					<div>
						<!-- Brand Row -->
						<div class="flex items-center justify-between lg:justify-start gap-2.5 px-4 py-3.5 border-0 border-b border-solid border-[#F1F5F9]">
							<div class="flex items-center gap-2">
								<span class="text-[#292D32] flex items-center" aria-hidden="true">
									<svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
								</span>
								<img src="<?php echo esc_url( $logo_url ); ?>" alt="CMGalaxy" class="h-5 w-auto object-contain block" />
							</div>
							<span class="lg:hidden text-[11px] font-medium text-[#3A7DFF] bg-[#EEF4FF] px-2 py-0.5 rounded-full">Interactive</span>
						</div>

						<!-- Nav List (Horizontal scroll on mobile, vertical on lg+) -->
						<nav class="cmg-id-nav-scroll flex lg:flex-col gap-1 px-2.5 py-2 lg:py-3 overflow-x-auto lg:overflow-visible" aria-label="Dashboard Channels">
							<?php foreach ( $nav_items as $idx => $item ) : ?>
								<button
									type="button"
									data-cmg-channel="<?php echo esc_attr( $item['key'] ); ?>"
									class="shrink-0 flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[11.5px] leading-tight text-left border-0 cursor-pointer transition-colors whitespace-nowrap <?php echo 0 === $idx ? 'bg-[#EEF4FF] text-[#3A7DFF] font-medium' : 'bg-transparent text-[#6B7280] hover:bg-slate-50'; ?>"
								>
									<svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<?php echo $item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</svg>
									<span><?php echo esc_html( $item['label'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</nav>
					</div>

					<!-- Sidebar Footer (Desktop) -->
					<div class="hidden lg:flex flex-col gap-1.5 px-2.5 pb-3 pt-2 border-0 border-t border-solid border-[#F1F5F9]">
						<button type="button" class="flex items-center gap-2 px-2.5 py-1 rounded-lg text-[11px] text-[#6B7280] hover:bg-slate-50 bg-transparent border-0 cursor-pointer text-left">
							<svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="10" r="2.5"/><path d="M10 3v2M10 15v2M3 10h2M15 10h2M5.1 5.1l1.4 1.4M13.5 13.5l1.4 1.4M14.9 5.1l-1.4 1.4M6.5 13.5l-1.4 1.4"/></svg>
							<span>Settings</span>
						</button>
						<button type="button" class="flex items-center gap-2 px-2.5 py-1 rounded-lg text-[11px] text-[#6B7280] hover:bg-slate-50 bg-transparent border-0 cursor-pointer text-left">
							<svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5"><circle cx="10" cy="10" r="7"/><path d="M8 8a2 2 0 1 1 2.8 1.8c-.6.3-.8.7-.8 1.4v.3M10 14h.01"/></svg>
							<span>Help and support</span>
						</button>
						<div class="mt-1 flex items-center justify-between gap-2 px-2 py-1.5 rounded-xl bg-[#F8FAFF] border border-solid border-[#ECEFFF]">
							<div class="flex items-center gap-2 min-w-0">
								<span class="w-6 h-6 rounded-full bg-gradient-to-br from-[#3A7DFF] to-[#36D462] text-white text-[10px] font-semibold flex items-center justify-center shrink-0">OW</span>
								<div class="min-w-0">
									<div class="text-[10.5px] font-medium text-[#0F172A] truncate"><?php echo esc_html( $atts['user_name'] ); ?></div>
									<div class="text-[9px] text-[#6B7280] truncate"><?php echo esc_html( $atts['user_email'] ); ?></div>
								</div>
							</div>
							<span class="text-[#818386] text-[10px]">&rsaquo;</span>
						</div>
					</div>
				</aside>

				<!-- Dashboard Main Canvas -->
				<div class="flex-1 min-w-0 p-3.5 sm:p-4 lg:p-5 bg-[#FAFCFF] flex flex-col gap-3">

					<!-- Top Greeting & Toolbar -->
					<div class="flex flex-wrap items-center justify-between gap-2">
						<div class="text-[12px] sm:text-[13px] font-medium text-[#3F4254]">
							Welcome back, <span class="text-[#0F172A]"><?php echo esc_html( $atts['user_name'] ); ?></span>
						</div>
						<div class="flex flex-wrap items-center gap-2 text-[10.5px] text-[#5F646F]">
							<span class="inline-flex items-center gap-1 bg-white border border-solid border-[#E2E8F0] rounded-lg px-2 py-1">
								<svg class="w-3 h-3 text-[#6B7280]" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><rect x="2" y="3" width="12" height="11" rx="2"/><path d="M5 1.5v2.5M11 1.5v2.5M2 6.5h12"/></svg>
								<span><?php echo esc_html( $atts['date_label'] ); ?></span>
							</span>
							<span class="hidden sm:inline-flex items-center gap-1 bg-white border border-solid border-[#E2E8F0] rounded-lg px-2 py-1">
								<span class="w-1.5 h-1.5 rounded-full bg-[#36D462]"></span>
								<span><?php echo esc_html( $atts['account_name'] ); ?></span>
							</span>
						</div>
					</div>

					<!-- Filter Bar -->
					<div class="grid grid-cols-2 sm:grid-cols-5 gap-2 items-center">
						<select data-cmg-filter class="w-full bg-white border border-solid border-[#E2E8F0] rounded-lg px-2.5 py-1.5 text-[11px] text-[#484A61] focus:outline-none">
							<option value="all">Campaign name</option>
							<option value="brand">Brand Awareness</option>
							<option value="retarget">Retargeting Q1</option>
							<option value="scale">Lookalike Scale</option>
						</select>
						<select data-cmg-filter class="w-full bg-white border border-solid border-[#E2E8F0] rounded-lg px-2.5 py-1.5 text-[11px] text-[#484A61] focus:outline-none">
							<option value="all">Product</option>
							<option value="core">Core Suite</option>
							<option value="enterprise">Enterprise Plan</option>
						</select>
						<select data-cmg-filter class="w-full bg-white border border-solid border-[#E2E8F0] rounded-lg px-2.5 py-1.5 text-[11px] text-[#484A61] focus:outline-none">
							<option value="all">Traffic Source</option>
							<option value="paid">Paid Search</option>
							<option value="social">Paid Social</option>
						</select>
						<select data-cmg-filter class="w-full bg-white border border-solid border-[#E2E8F0] rounded-lg px-2.5 py-1.5 text-[11px] text-[#484A61] focus:outline-none">
							<option value="all">Geo</option>
							<option value="us">United States</option>
							<option value="uk">United Kingdom</option>
							<option value="in">India</option>
						</select>
						<button type="button" data-cmg-search class="col-span-2 sm:col-span-1 w-full bg-[#3A7DFF] hover:bg-[#2563EB] text-white font-medium text-[11.5px] rounded-lg py-1.5 px-3 border-0 cursor-pointer transition-colors">
							Search
						</button>
					</div>

					<!-- 8 KPI Metric Cards -->
					<div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 bg-white rounded-xl border border-solid border-[#ECEFFF] p-2.5 sm:p-3">
						<?php foreach ( $kpi_cards as $kpi ) : ?>
							<div data-cmg-kpi-card class="flex items-center gap-2.5 p-2 rounded-lg hover:bg-[#F8FAFF] transition-colors">
								<span class="w-7 h-7 rounded-lg bg-[#EEF4FF] text-[#3A7DFF] flex items-center justify-center shrink-0" aria-hidden="true">
									<svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
										<?php echo $kpi['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</svg>
								</span>
								<div class="min-w-0">
									<div data-kpi="<?php echo esc_attr( $kpi['key'] ); ?>" class="text-[13px] sm:text-[14px] font-semibold text-[#101828] leading-tight truncate">
										<?php echo esc_html( $kpi['default'] ); ?>
									</div>
									<div class="text-[10px] text-[#6B7280] leading-tight mt-0.5 truncate">
										<?php echo esc_html( $kpi['label'] ); ?>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>

					<!-- Charts Row -->
					<div class="grid grid-cols-1 md:grid-cols-2 gap-3 flex-1">

						<!-- Spends by Campaign Donut Card -->
						<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between">
							<div class="flex items-center justify-between mb-2">
								<span class="text-[12px] font-medium text-[#333333]">Spends by Campaign</span>
								<span class="text-[#818386] text-xs tracking-widest">&bull;&bull;&bull;</span>
							</div>

							<div class="relative mx-auto my-2 w-[150px] h-[150px] flex items-center justify-center">
								<svg data-cmg-donut viewBox="0 0 150 150" class="w-full h-full -rotate-90"></svg>
								<div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none text-center">
									<span data-cmg-donut-value class="text-[18px] font-semibold text-[#101828] leading-none">$65.4K</span>
									<span data-cmg-donut-label class="text-[10.5px] text-[#5F646F] mt-1">Google</span>
								</div>
							</div>

							<div data-cmg-donut-legend class="flex flex-wrap items-center justify-center gap-x-3 gap-y-1 pt-1"></div>
						</div>

						<!-- Campaign ROAS Bar Chart Card -->
						<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between relative">
							<div class="flex items-center justify-between gap-2 mb-1">
								<span class="text-[12px] font-medium text-[#333333]">Campaign ROAS</span>
								<span class="text-[#818386] text-xs tracking-widest">&bull;&bull;&bull;</span>
							</div>

							<div class="flex flex-wrap items-center justify-end gap-2.5 text-[9.5px] text-[#484A61] mb-2">
								<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-[1px] bg-[#36D462] inline-block"></span>Google</span>
								<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-[1px] bg-[#3A7DFF] inline-block"></span>Meta</span>
								<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-[1px] bg-[#00B4FF] inline-block"></span>DV360</span>
								<span class="inline-flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-[1px] bg-[#5FE9F8] inline-block"></span>LinkedIn</span>
							</div>

							<div class="relative pt-12 pb-1">
								<!-- Dynamic Floating ROAS Popover -->
								<div data-cmg-roas-popover class="absolute top-0 -translate-x-1/2 z-10 bg-white border border-solid border-[#E0E9F9] rounded-lg px-2.5 py-1.5 shadow-md text-center transition-all duration-300 pointer-events-none" style="left: 25%;">
									<div data-cmg-popover-metrics class="flex items-center justify-center gap-2 text-[9.5px] font-medium text-[#101828] whitespace-nowrap"></div>
									<div data-cmg-popover-month class="text-[8.5px] font-medium text-[#6B7280] mt-0.5 tracking-wide">FEB 2025</div>
								</div>

								<!-- Dashed Grid Lines + 6 Month Columns -->
								<div class="relative h-[135px] flex items-end justify-between gap-2 px-1 border-0 border-b border-dashed border-[#E2E8F0]">
									<?php foreach ( $months as $m_idx => $m_label ) : ?>
										<div data-cmg-month-idx="<?php echo esc_attr( $m_idx ); ?>" class="flex-1 flex flex-col items-center justify-end h-full cursor-pointer group relative">
											<span data-cmg-bar-guide class="w-px h-full border-0 border-l border-dashed border-[#94A3B8] absolute top-0 left-1/2 -translate-x-1/2 pointer-events-none transition-opacity" style="opacity: <?php echo 1 === $m_idx ? '1' : '0'; ?>;"></span>
											<div data-cmg-bar-stack class="relative z-[1] w-3.5 sm:w-4 flex flex-col"></div>
										</div>
									<?php endforeach; ?>
								</div>

								<div class="flex items-center justify-between gap-2 px-1 mt-1.5">
									<?php foreach ( $months as $m_label ) : ?>
										<span class="flex-1 text-center text-[9.5px] text-[#484A61]"><?php echo esc_html( $m_label ); ?></span>
									<?php endforeach; ?>
								</div>
							</div>
						</div>

					</div>
				</div>
			</div>

			<!-- RIGHT: "Hello, I'm Lex" Interactive AI Assistant Card -->
			<div class="cmg-id-lex-border w-full lg:w-[275px] xl:w-[295px] shrink-0 rounded-[17px] p-[1.5px] shadow-sm flex">
				<div class="bg-white rounded-[15.5px] w-full flex flex-col justify-between overflow-hidden min-h-[430px] lg:min-h-0">

					<!-- Lex Header -->
					<div class="flex items-center justify-between px-3.5 py-2.5 border-0 border-b border-solid border-[#E0E9F9]">
						<div class="flex items-center gap-2">
							<span class="text-[#292D32]" aria-hidden="true">
								<svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"><path d="M3 6h14M3 10h14M3 14h14"/></svg>
							</span>
							<select data-cmg-lex-channel class="bg-[#EEF4FF] text-[#041543] text-[10.5px] font-medium rounded-full px-2.5 py-1 border-0 cursor-pointer focus:outline-none">
								<option value="Google">G Google</option>
								<option value="Meta">M Meta</option>
								<option value="All Channels">All Channels</option>
							</select>
						</div>
						<div class="flex items-center gap-2 text-[#5F646F]">
							<button type="button" data-cmg-lex-reset title="New chat" class="p-1 bg-transparent border-0 text-[#5F646F] hover:text-[#041543] cursor-pointer">
								<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.4"><path d="M11.5 2.5l2 2L6 12H4v-2l7.5-7.5z"/></svg>
							</button>
							<button type="button" data-cmg-lex-reset title="Reset chat" class="p-1 bg-transparent border-0 text-[#5F646F] hover:text-[#041543] cursor-pointer">
								<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M4 4l8 8M12 4l-8 8"/></svg>
							</button>
						</div>
					</div>

					<!-- Lex Body: Welcome Prompts OR Active Chat -->
					<div class="flex-1 flex flex-col justify-between p-3.5 overflow-hidden">

						<!-- Welcome Screen -->
						<div data-cmg-lex-welcome class="flex flex-col items-center text-center my-auto py-2">
							<div data-cmg-lex-orb class="w-12 h-12 rounded-full bg-gradient-to-br from-[#EEF4FF] to-[#E6FAF0] border border-solid border-[#DCE8FF] flex items-center justify-center shadow-sm mb-3">
								<svg class="w-6 h-6" viewBox="0 0 24 24" fill="none">
									<defs>
										<linearGradient id="cmg_lex_star_g" x1="2" y1="2" x2="22" y2="22" gradientUnits="userSpaceOnUse">
											<stop stop-color="#3A7DFF"/><stop offset="1" stop-color="#36D462"/>
										</linearGradient>
									</defs>
									<path d="M12 2l2.3 6.2L20.5 10.5l-6.2 2.3L12 19l-2.3-6.2L3.5 10.5l6.2-2.3L12 2z" fill="url(#cmg_lex_star_g)"/>
								</svg>
							</div>

							<div class="text-[15px] font-semibold text-[#041543]"><?php echo esc_html( $atts['lex_title'] ); ?></div>
							<p class="mt-1 mb-3 text-[10px] leading-relaxed text-[#5F646F] max-w-[220px]">
								<?php echo esc_html( $atts['lex_subtitle'] ); ?>
							</p>

							<!-- 4 Action Chips -->
							<div class="flex flex-wrap items-center justify-center gap-1.5 mb-4">
								<button type="button" data-cmg-prompt="Create Report for current channels" class="px-2.5 py-1 rounded-md border border-solid border-[#E2E8F0] bg-white hover:bg-[#F8FAFF] text-[10px] font-medium text-[#041543] cursor-pointer">Create Report</button>
								<button type="button" data-cmg-prompt="Suggest Budget Allocation improvements" class="px-2.5 py-1 rounded-md border border-solid border-[#E2E8F0] bg-white hover:bg-[#F8FAFF] text-[10px] font-medium text-[#041543] cursor-pointer">Budget Allocation</button>
								<button type="button" data-cmg-prompt="Show Day Wise Performance" class="px-2.5 py-1 rounded-md border border-solid border-[#E2E8F0] bg-white hover:bg-[#F8FAFF] text-[10px] font-medium text-[#041543] cursor-pointer">Day Wise Performance</button>
								<button type="button" data-cmg-prompt="Analyse Trend for clicks and CTR" class="px-2.5 py-1 rounded-md border border-solid border-[#E2E8F0] bg-white hover:bg-[#F8FAFF] text-[10px] font-medium text-[#041543] cursor-pointer">Analyse Trend</button>
							</div>

							<!-- Suggested Prompts -->
							<div class="w-full text-left border-0 border-t border-solid border-[#F1F5F9] pt-2.5">
								<div class="text-[10px] font-medium text-[#6B7280] mb-1.5">Google Suggested prompts:</div>
								<div class="flex flex-col gap-1">
									<button type="button" data-cmg-prompt="Show return on ad spend (ROAS) for the past month." class="text-left text-[10px] text-[#333333] hover:text-[#3A7DFF] bg-transparent border-0 p-0 cursor-pointer truncate">
										<span class="text-[#818386] mr-1">ROAS</span> Show return on ad spend for the past month.
									</button>
									<button type="button" data-cmg-prompt="How much did we spend in the last 30 days?" class="text-left text-[10px] text-[#333333] hover:text-[#3A7DFF] bg-transparent border-0 p-0 cursor-pointer truncate">
										<span class="text-[#818386] mr-1">Spends</span> How much did we spend in the last 30 days?
									</button>
									<button type="button" data-cmg-prompt="Ad clicks tracked in the past month?" class="text-left text-[10px] text-[#333333] hover:text-[#3A7DFF] bg-transparent border-0 p-0 cursor-pointer truncate">
										<span class="text-[#818386] mr-1">Clicks</span> Ad clicks tracked in the past month?
									</button>
									<button type="button" data-cmg-prompt="Number of orders from campaigns last 30 days?" class="text-left text-[10px] text-[#333333] hover:text-[#3A7DFF] bg-transparent border-0 p-0 cursor-pointer truncate">
										<span class="text-[#818386] mr-1">Order</span> Number of orders from campaigns last 30 days?
									</button>
								</div>
							</div>
						</div>

						<!-- Active Chat Thread -->
						<div data-cmg-lex-chat class="hidden flex-1 flex flex-col min-h-[210px]">
							<div class="flex items-center justify-between mb-2">
								<span class="text-[10px] font-medium text-[#3A7DFF]">Lex Live Insights</span>
								<button type="button" data-cmg-lex-reset class="text-[10px] text-[#6B7280] hover:text-[#041543] bg-transparent border-0 p-0 cursor-pointer">&larr; Back to prompts</button>
							</div>
							<div data-cmg-lex-messages class="cmg-id-lex-messages flex-1 overflow-y-auto flex flex-col gap-2 pr-1 max-h-[260px]"></div>
						</div>

					</div>

					<!-- Bottom Prompt Composer -->
					<div class="p-3 pt-0">
						<div class="rounded-xl border border-solid border-[#DCE8FF] bg-white p-2.5 shadow-sm">
							<div data-cmg-context-row class="hidden flex flex-wrap gap-1 mb-2">
								<button type="button" data-cmg-ctx="@GoogleAds" class="text-[9.5px] px-1.5 py-0.5 rounded bg-[#EEF4FF] text-[#3A7DFF] border-0 cursor-pointer">@GoogleAds</button>
								<button type="button" data-cmg-ctx="@ROAS" class="text-[9.5px] px-1.5 py-0.5 rounded bg-[#EEF4FF] text-[#3A7DFF] border-0 cursor-pointer">@ROAS</button>
								<button type="button" data-cmg-ctx="@Feb2025" class="text-[9.5px] px-1.5 py-0.5 rounded bg-[#EEF4FF] text-[#3A7DFF] border-0 cursor-pointer">@Feb2025</button>
							</div>

							<button type="button" data-cmg-context-btn class="inline-flex items-center gap-1 px-2 py-0.5 rounded-md border border-solid border-[#E2E8F0] bg-[#F8FAFF] text-[10px] text-[#5F646F] hover:text-[#041543] cursor-pointer mb-1.5">
								@ Add Context
							</button>

							<input
								type="text"
								data-cmg-lex-input
								placeholder="Ask me anything..."
								class="w-full border-0 bg-transparent text-[11.5px] text-[#041543] placeholder-[#828AA1] focus:outline-none py-1"
							/>

							<div class="flex items-center justify-between pt-1.5 mt-1 border-0 border-t border-solid border-[#F1F5F9]">
								<div class="flex items-center gap-1.5">
									<span class="w-5 h-5 rounded-full border border-solid border-[#E2E8F0] text-[#5F646F] text-xs flex items-center justify-center">+</span>
									<span class="inline-flex items-center gap-1 rounded-full bg-[#EEF4FF] text-[#3A7DFF] text-[10px] font-medium px-2 py-0.5">
										Ask by Lex
									</span>
								</div>
								<button type="button" data-cmg-lex-send title="Send" class="w-6 h-6 rounded-full bg-[#3A7DFF] hover:bg-[#2563EB] text-white border-0 flex items-center justify-center cursor-pointer transition-colors">
									<svg class="w-3 h-3" viewBox="0 0 16 16" fill="currentColor"><path d="M2 14l12-6L2 2v4.5l7.5 1.5L2 9.5V14z"/></svg>
								</button>
							</div>
						</div>
					</div>

				</div>
			</div>

		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_interactive_dashboard', 'cmg_interactive_dashboard_shortcode' );
