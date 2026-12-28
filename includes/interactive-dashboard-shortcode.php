<?php
/**
 * CMGalaxy Interactive Dashboard Shortcode: [cmg_interactive_dashboard]
 * Exact CMGalaxy Overall Dashboard UI + Hightouch-style GSAP Story Overlay
 * (Pan/Zoom, Approval Morph, Radial Dissolve) + Scroll-to-Fullscreen Expand.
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
		file_exists( $js_path ) ? filemtime( $js_path ) : '2.0.0',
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
			'account_id'    => '478-522-9944',
			'account_name'  => 'CMGalaxy',
			'wrapped'       => '1',
			'scroll_expand' => '1',
			'story'         => '1',
			'ad_1_image'    => '',
			'ad_2_image'    => '',
			'email_1_image' => '',
			'web_1_image'   => '',
		),
		$atts,
		'cmg_interactive_dashboard'
	);

	cmg_enqueue_interactive_dashboard_assets();

	$logo_url  = get_template_directory_uri() . '/assets/images/cmg-dashboard-logo.png';
	$is_wrap   = ( '0' !== (string) $atts['wrapped'] && 'false' !== strtolower( (string) $atts['wrapped'] ) );
	$is_expand = ( '0' !== (string) $atts['scroll_expand'] && 'false' !== strtolower( (string) $atts['scroll_expand'] ) );
	$is_story  = ( '0' !== (string) $atts['story'] && 'false' !== strtolower( (string) $atts['story'] ) );

	$top_nav = array(
		array( 'key' => 'overall', 'label' => 'Overall Dashboard', 'icon' => '<path d="M3 10.5L10 4l7 6.5V17a1 1 0 0 1-1 1h-4v-5H8v5H4a1 1 0 0 1-1-1v-6.5z"/>' ),
		array( 'key' => 'funnel', 'label' => 'Funnel Attribution', 'icon' => '<path d="M3 4h14l-5.2 6.2V16l-3.6 1.5v-7.3L3 4z"/>' ),
		array( 'key' => 'recs', 'label' => 'Recommendations', 'icon' => '<path d="M10 3l1.6 4.2L16 8.8l-4.4 1.6L10 14.6l-1.6-4.2L4 8.8l4.4-1.6L10 3z"/>' ),
		array( 'key' => 'icp', 'label' => 'ICP Bucket', 'icon' => '<rect x="4" y="6" width="12" height="10" rx="2"/><path d="M7.5 6V4.8a2.5 2.5 0 0 1 5 0V6"/>' ),
	);

	$perf_nav = array(
		array( 'key' => 'google', 'label' => 'Google Performance', 'badge' => 'G' ),
		array( 'key' => 'meta', 'label' => 'Meta Performance', 'badge' => '∞' ),
		array( 'key' => 'linkedin', 'label' => 'Linkedin Performance', 'badge' => 'in' ),
		array( 'key' => 'dv360', 'label' => 'DV360 Performance', 'badge' => '▶' ),
		array( 'key' => 'amazon', 'label' => 'Amazon Performance', 'badge' => 'a' ),
		array( 'key' => 'x', 'label' => 'X Performance', 'badge' => 'X' ),
		array( 'key' => 'pinterest', 'label' => 'Pinterest Performance', 'badge' => 'P' ),
		array( 'key' => 'teads', 'label' => 'Teads Performance', 'badge' => 'T' ),
		array( 'key' => 'pretture', 'label' => 'Pretture Performance', 'badge' => '•' ),
	);

	$kpi_cards = array(
		array( 'key' => 'spends', 'default' => '$815,988.88', 'label' => 'Spends', 'bg' => '#EEF4FF', 'color' => '#3A7DFF', 'icon' => '<rect x="3" y="5" width="14" height="10" rx="2"/><circle cx="10" cy="10" r="1.8"/>' ),
		array( 'key' => 'impressions', 'default' => '130,708,848', 'label' => 'Impressions', 'bg' => '#F3E8FF', 'color' => '#9333EA', 'icon' => '<path d="M2.5 10s2.8-4.5 7.5-4.5S17.5 10 17.5 10s-2.8 4.5-7.5 4.5S2.5 10 2.5 10z"/><circle cx="10" cy="10" r="2"/>' ),
		array( 'key' => 'clicks', 'default' => '462,243', 'label' => 'Clicks', 'bg' => '#ECFDF5', 'color' => '#16A34A', 'icon' => '<path d="M5 3.5l9.5 4.2-4 1.6-1.6 4L5 3.5z"/><path d="M11 11l3 3"/>' ),
		array( 'key' => 'ctr', 'default' => '0.35%', 'label' => 'CTR', 'bg' => '#FEF3C7', 'color' => '#D97706', 'icon' => '<path d="M4.5 14.5l11-11"/><circle cx="6.5" cy="6" r="1.4"/><circle cx="13.5" cy="13" r="1.4"/>' ),
		array( 'key' => 'cpc', 'default' => '$1.77', 'label' => 'Avg. CPC', 'bg' => '#FEF9C3', 'color' => '#CA8A04', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.5v7M8 8.5c0-.8.9-1.2 2-1.2s2 .4 2 1.2-.8 1.1-2 1.3-2 .5-2 1.3.9 1.2 2 1.2 2-.4 2-1.2"/>' ),
		array( 'key' => 'cpm', 'default' => '$6.24', 'label' => 'Avg. CPM', 'bg' => '#E0F2FE', 'color' => '#0284C7', 'icon' => '<rect x="3.5" y="4.5" width="13" height="11" rx="2"/><path d="M6.5 9.5h7M6.5 12h4.5"/>' ),
		array( 'key' => 'orders', 'default' => '1,854', 'label' => 'Orders', 'bg' => '#F3E8FF', 'color' => '#7C3AED', 'icon' => '<path d="M4 5h2l1.2 6.8h6.8l1.2-4.8H6.5"/><circle cx="8" cy="14.8" r="1"/><circle cx="13.2" cy="14.8" r="1"/>' ),
		array( 'key' => 'ordersValue', 'default' => '$1,352,933.26', 'label' => 'Orders Value', 'bg' => '#DCFCE7', 'color' => '#16A34A', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.8v6.4M7.2 10h5.6"/>' ),
	);

	$sparkle_svg = '<svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" aria-hidden="true"><defs><linearGradient id="cmg_sp_g" x1="2" y1="2" x2="22" y2="22" gradientUnits="userSpaceOnUse"><stop stop-color="#3A7DFF"/><stop offset="1" stop-color="#36D462"/></linearGradient></defs><path d="M12 2l2.1 5.6L19.7 9.7l-5.6 2.1L12 17.4l-2.1-5.6L4.3 9.7l5.6-2.1L12 2z" fill="url(#cmg_sp_g)"/></svg>';

	ob_start();
	?>
	<style>
		.cmg-id-root {
			font-family: 'Onest', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}
		.cmg-id-nav-scroll::-webkit-scrollbar {
			height: 4px;
			width: 4px;
		}
		.cmg-id-nav-scroll::-webkit-scrollbar-thumb {
			background: #CBD5E1;
			border-radius: 9999px;
		}
		.cmg-id-canvas-bg {
			background-color: #f8fafc;
			background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
			background-size: 20px 20px;
		}
		.cmg-id-dissolve-layer {
			--dissolve: 0px;
			-webkit-mask-image: radial-gradient(circle at 84% 86%, transparent calc(var(--dissolve) - 320px), black var(--dissolve));
			mask-image: radial-gradient(circle at 84% 86%, transparent calc(var(--dissolve) - 320px), black var(--dissolve));
		}
	</style>

	<div class="cmg-id-root w-full" data-cmg-interactive-dashboard data-scroll-expand="<?php echo $is_expand ? '1' : '0'; ?>" data-story="<?php echo $is_story ? '1' : '0'; ?>">

		<?php if ( $is_story ) : ?>
			<div class="mb-3 flex flex-wrap items-center justify-between gap-2">
				<div class="flex flex-wrap items-center gap-1.5">
					<button type="button" data-story-step="0" class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white text-slate-900 cursor-pointer transition-all">1. Campaign Brief</button>
					<button type="button" data-story-step="1" class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white/10 text-white hover:bg-white/20 cursor-pointer transition-all">2. Zoom Creatives</button>
					<button type="button" data-story-step="2" class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white/10 text-white hover:bg-white/20 cursor-pointer transition-all">3. Approve &amp; Launch</button>
					<button type="button" data-story-step="3" class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white/10 text-white hover:bg-white/20 cursor-pointer transition-all">4. Overall Dashboard</button>
				</div>
				<div class="flex items-center gap-1.5">
					<button type="button" data-story-toggle class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white/10 text-white hover:bg-white/20 cursor-pointer">
						<span data-story-toggle-label>Pause</span>
					</button>
					<button type="button" data-story-replay class="px-2.5 py-1 rounded-full text-[11px] font-medium border border-solid border-white/20 bg-white/10 text-white hover:bg-white/20 cursor-pointer">
						Replay &#8635;
					</button>
				</div>
			</div>
		<?php endif; ?>

		<div data-cmg-expand-stage class="relative overflow-hidden <?php echo $is_wrap ? 'rounded-[22px] p-1.5 sm:p-2.5 lg:p-3 bg-white/15 border border-solid border-white/25 shadow-2xl backdrop-blur-sm' : ''; ?> <?php echo $is_expand ? 'lg:min-h-[88vh]' : ''; ?> flex items-stretch box-border">

			<!-- BASE LAYER: Exact CMGalaxy Overall Dashboard -->
			<div class="w-full bg-white rounded-[17px] border border-solid border-[#E0E9F9] overflow-hidden flex flex-col lg:flex-row text-[#0F172A] shadow-sm">

				<!-- Left Sidebar -->
				<aside class="w-full lg:w-[196px] shrink-0 bg-white border-0 border-b lg:border-b-0 lg:border-r border-solid border-[#ECEFFF] flex flex-col justify-between">
					<div>
						<!-- Logo Row -->
						<div class="flex items-center justify-between px-3.5 py-3 border-0 border-b border-solid border-[#F1F5F9]">
							<img src="<?php echo esc_url( $logo_url ); ?>" alt="CMGalaxy" class="h-4 sm:h-5 w-auto object-contain block" />
							<span class="hidden lg:inline-flex text-slate-400 border border-solid border-slate-200 rounded p-0.5 text-[10px]">&#9776;</span>
						</div>

						<!-- Nav List -->
						<nav class="cmg-id-nav-scroll flex lg:flex-col gap-1 px-2.5 py-2.5 overflow-x-auto lg:overflow-visible" aria-label="CMGalaxy Navigation">
							<?php foreach ( $top_nav as $idx => $item ) : ?>
								<button
									type="button"
									data-cmg-channel="<?php echo esc_attr( $item['key'] ); ?>"
									class="shrink-0 flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[11px] leading-tight text-left border-0 cursor-pointer transition-colors whitespace-nowrap <?php echo 0 === $idx ? 'bg-[#3A7DFF] text-white font-medium' : 'bg-transparent text-[#475569] hover:bg-slate-50'; ?>"
								>
									<svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
										<?php echo $item['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</svg>
									<span><?php echo esc_html( $item['label'] ); ?></span>
								</button>
							<?php endforeach; ?>

							<div class="hidden lg:flex items-center justify-between px-2.5 py-1.5 mt-1 text-[11px] font-medium text-slate-800">
								<span>Performance</span>
								<span class="text-slate-400 text-[9px]">&#9650;</span>
							</div>

							<?php foreach ( $perf_nav as $p ) : ?>
								<button
									type="button"
									data-cmg-channel="<?php echo esc_attr( $p['key'] ); ?>"
									class="shrink-0 flex items-center gap-2 px-2.5 py-1.5 rounded-lg text-[11px] leading-tight text-left border-0 bg-transparent text-[#475569] hover:bg-slate-50 cursor-pointer transition-colors whitespace-nowrap"
								>
									<span class="w-3.5 text-center text-[10px] font-semibold text-slate-500 shrink-0"><?php echo esc_html( $p['badge'] ); ?></span>
									<span><?php echo esc_html( $p['label'] ); ?></span>
								</button>
							<?php endforeach; ?>
						</nav>
					</div>

					<!-- Sidebar Bottom -->
					<div class="hidden lg:flex flex-col gap-1 px-3 py-3 border-0 border-t border-solid border-[#F1F5F9] text-[11px] text-slate-600">
						<div class="flex items-center justify-between px-2 py-1"><span>Broadcasts</span><span class="text-slate-400">&#9662;</span></div>
						<div class="px-2 py-1">Connectors</div>
					</div>
				</aside>

				<!-- Main Dashboard Content -->
				<div class="flex-1 min-w-0 bg-[#FAFCFF] flex flex-col">

					<!-- Top Utility Bar -->
					<div class="bg-white px-4 py-2.5 border-0 border-b border-solid border-[#ECEFFF] flex flex-wrap items-center justify-between gap-2">
						<div>
							<div class="text-[12px] font-semibold text-slate-900 flex items-center gap-1">
								<span><?php echo esc_html( $atts['account_name'] ); ?></span>
								<span class="text-slate-400 text-[10px]">&#9662;</span>
							</div>
							<div class="text-[10px] text-slate-400">
								<?php echo esc_html( $atts['account_id'] ); ?>
								<span class="ml-1 px-1.5 py-0.5 rounded bg-purple-50 text-purple-600 text-[9px] font-medium">Master</span>
							</div>
						</div>
						<div class="flex flex-wrap items-center gap-2 text-[10.5px]">
							<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-solid border-blue-200 bg-blue-50/70 text-[#3A7DFF] font-medium">&#8594;| Sandbox</span>
							<span class="hidden sm:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg border border-solid border-slate-200 bg-white text-slate-500">Select date</span>
							<span class="relative inline-flex items-center justify-center w-7 h-7 rounded-lg bg-slate-50 text-slate-600">
								&#128276;
								<span class="absolute -top-0.5 -right-0.5 w-3.5 h-3.5 rounded-full bg-rose-500 text-white text-[8px] flex items-center justify-center font-semibold">8</span>
							</span>
							<span class="w-7 h-7 rounded-full bg-gradient-to-br from-[#3A7DFF] to-[#36D462] text-white text-[10px] font-semibold flex items-center justify-center">OW</span>
						</div>
					</div>

					<!-- Dashboard Body -->
					<div class="p-3.5 sm:p-4 flex flex-col gap-3 flex-1">

						<!-- Section Title + Filter Bar -->
						<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3 flex flex-col gap-2.5">
							<div class="text-[13px] font-semibold text-slate-900" data-cmg-view-title>Overall Dashboard</div>
							<div class="grid grid-cols-2 sm:grid-cols-5 gap-2 items-center">
								<select data-cmg-filter class="w-full bg-white border border-solid border-slate-200 rounded-lg px-2.5 py-1.5 text-[11px] text-slate-600 focus:outline-none">
									<option value="all">Select Platform</option>
									<option value="google">Google Ads</option>
									<option value="meta">Meta Ads</option>
									<option value="linkedin">LinkedIn</option>
								</select>
								<select data-cmg-filter class="w-full bg-white border border-solid border-slate-200 rounded-lg px-2.5 py-1.5 text-[11px] text-slate-600 focus:outline-none">
									<option value="all">Select Campaign</option>
									<option value="pmax">Performance Max</option>
									<option value="brand">Brand Audience</option>
								</select>
								<select data-cmg-filter class="w-full bg-white border border-solid border-slate-200 rounded-lg px-2.5 py-1.5 text-[11px] text-slate-600 focus:outline-none">
									<option value="all">Select Geo</option>
									<option value="us">United States</option>
									<option value="in">India</option>
								</select>
								<select data-cmg-filter class="w-full bg-white border border-solid border-slate-200 rounded-lg px-2.5 py-1.5 text-[11px] text-slate-600 focus:outline-none">
									<option value="all">Select Device</option>
									<option value="mobile">Mobile</option>
									<option value="desktop">Desktop</option>
								</select>
								<button type="button" data-cmg-search class="col-span-2 sm:col-span-1 w-full bg-[#3A7DFF] hover:bg-[#2563EB] text-white font-medium text-[11px] rounded-lg py-1.5 px-3 border-0 cursor-pointer transition-colors">
									Get Data
								</button>
							</div>
						</div>

						<!-- 8 KPI Cards (2 rows x 4 cols) -->
						<div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5">
							<?php foreach ( $kpi_cards as $kpi ) : ?>
								<div data-cmg-kpi-card class="bg-white rounded-xl border border-solid border-[#ECEFFF] px-3 py-2.5 flex items-center gap-2.5 shadow-sm">
									<span class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0" style="background: <?php echo esc_attr( $kpi['bg'] ); ?>; color: <?php echo esc_attr( $kpi['color'] ); ?>;">
										<svg class="w-4 h-4" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
											<?php echo $kpi['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</svg>
									</span>
									<div class="min-w-0">
										<div data-kpi="<?php echo esc_attr( $kpi['key'] ); ?>" class="text-[13px] sm:text-[14px] font-semibold text-slate-900 leading-tight truncate">
											<?php echo esc_html( $kpi['default'] ); ?>
										</div>
										<div class="text-[10px] text-slate-500 leading-tight mt-0.5 truncate">
											<?php echo esc_html( $kpi['label'] ); ?>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Middle Row: Platform Comparison + Attribution Gap (Aggregate) -->
						<div class="grid grid-cols-1 lg:grid-cols-2 gap-3">

							<!-- Left: Platform Comparison -->
							<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between relative">
								<div class="flex items-center justify-between mb-3">
									<span class="text-[12.5px] font-semibold text-slate-900">Platform Comparison</span>
									<?php echo $sparkle_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>

								<!-- Floating Popover -->
								<div data-cmg-pc-popover class="hidden sm:block absolute top-11 right-5 z-10 bg-white border border-solid border-slate-200 rounded-xl px-3 py-2 shadow-lg text-[10px] pointer-events-none">
									<div class="font-semibold text-slate-800 flex items-center gap-1.5 mb-1">
										<span data-cmg-pc-dot class="w-2 h-2 rounded-full bg-[#4FD1EB]"></span>
										<span data-cmg-pc-platform>Google</span>
									</div>
									<div class="flex items-center justify-between gap-4 text-slate-500">
										<span data-cmg-pc-metric>Spends</span>
										<span data-cmg-pc-val class="font-semibold text-slate-900">$246,879.44 (30.26%)</span>
									</div>
								</div>

								<div class="flex flex-col gap-3 my-1" data-cmg-pc-bars>
									<?php
									$pc_rows = array(
										array( 'label' => 'Spends', 'w' => array( 36, 26, 20, 18 ), 'val' => '$246,879.44 (30.26%)' ),
										array( 'label' => 'Clicks', 'w' => array( 44, 16, 20, 20 ), 'val' => '126,800 (27.43%)' ),
										array( 'label' => 'Orders', 'w' => array( 30, 46, 8, 16 ), 'val' => '408 (22.01%)' ),
										array( 'label' => 'Order Value', 'w' => array( 50, 27, 17, 6 ), 'val' => '$1,038,098 (76.7%)' ),
									);
									$pc_colors = array( '#4B7BF5', '#4FD1EB', '#8CE99A', '#69DB7C' );
									$pc_names  = array( 'Meta', 'Google', 'LinkedIn', 'DV360' );
									foreach ( $pc_rows as $r ) :
										?>
										<div class="flex items-center gap-2">
											<div class="flex-1 h-6 rounded overflow-hidden flex gap-0.5 cursor-pointer" data-cmg-pc-row="<?php echo esc_attr( $r['label'] ); ?>">
												<?php foreach ( $r['w'] as $si => $width ) : ?>
													<span class="h-full block transition-opacity hover:opacity-85" data-pc-seg data-pc-name="<?php echo esc_attr( $pc_names[ $si ] ); ?>" data-pc-color="<?php echo esc_attr( $pc_colors[ $si ] ); ?>" data-pc-metric="<?php echo esc_attr( $r['label'] ); ?>" data-pc-val="<?php echo esc_attr( $r['val'] ); ?>" style="width: <?php echo esc_attr( $width ); ?>%; background: <?php echo esc_attr( $pc_colors[ $si ] ); ?>;"></span>
												<?php endforeach; ?>
											</div>
											<span class="w-16 text-[9.5px] text-slate-500 text-right shrink-0"><?php echo esc_html( $r['label'] ); ?></span>
										</div>
									<?php endforeach; ?>
								</div>

								<div class="flex flex-wrap items-center justify-center gap-3 text-[10px] text-slate-600 mt-3 pt-1">
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#4B7BF5]"></span>Meta</span>
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#4FD1EB]"></span>Google</span>
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#8CE99A]"></span>LinkedIn</span>
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#69DB7C]"></span>DV360</span>
								</div>
							</div>

							<!-- Right: Attribution Gap (Aggregate) -->
							<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between relative">
								<div class="flex items-center justify-between gap-2 mb-3">
									<span class="text-[12.5px] font-semibold text-slate-900">Attribution Gap (Aggregate)</span>
									<div class="flex items-center gap-2">
										<div class="inline-flex rounded-lg bg-slate-100 p-0.5 text-[10px]">
											<button type="button" data-cmg-gap-tab="orders" class="px-2 py-0.5 rounded-md bg-white text-slate-900 font-medium border-0 cursor-pointer shadow-sm">Orders</button>
											<button type="button" data-cmg-gap-tab="revenue" class="px-2 py-0.5 rounded-md bg-transparent text-slate-500 border-0 cursor-pointer">Revenue</button>
										</div>
										<?php echo $sparkle_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									</div>
								</div>

								<div class="flex flex-col gap-3 text-[10.5px]">
									<div>
										<div class="flex justify-between font-medium text-slate-800 mb-1">
											<span>G &nbsp;Google Ads</span>
											<span data-gap-val="google">80 Orders</span>
										</div>
										<div class="h-3 rounded-full bg-slate-100 overflow-hidden">
											<div class="h-full rounded-full bg-[#4B7BF5]" style="width: 72%;"></div>
										</div>
									</div>

									<div>
										<div class="flex justify-between font-medium text-slate-800 mb-1">
											<span>&infin; &nbsp;Meta Ads</span>
											<span data-gap-val="meta">178 Orders</span>
										</div>
										<div class="h-3 rounded-full bg-slate-100 overflow-hidden">
											<div class="h-full rounded-full bg-[#4FD1EB]" style="width: 96%;"></div>
										</div>
									</div>

									<div class="relative">
										<div class="flex justify-between font-medium text-slate-800 mb-1">
											<span>Aggregate</span>
											<span data-gap-val="agg">250 Orders</span>
										</div>
										<div class="h-2 rounded-full bg-slate-100 overflow-hidden flex gap-0.5">
											<div class="h-full bg-[#4B7BF5]" style="width: 47%;"></div>
											<div class="h-full bg-[#4FD1EB]" style="width: 53%;"></div>
										</div>
										<div class="text-[9px] text-slate-400 mt-1">&bull; Google Aggregate : 117 &nbsp;&bull; Meta Aggregate : 133</div>
									</div>

									<div>
										<div class="flex justify-between font-medium text-slate-800 mb-1">
											<span>Last Click</span>
											<span data-gap-val="last">212 Orders</span>
										</div>
										<div class="h-2 rounded-full bg-slate-100 overflow-hidden flex gap-0.5">
											<div class="h-full bg-[#4B7BF5]" style="width: 39%;"></div>
											<div class="h-full bg-[#4FD1EB]" style="width: 61%;"></div>
										</div>
										<div class="text-[9px] text-slate-400 mt-1">&bull; Google Last Click : 83 &nbsp;&bull; Meta Last Click : 129</div>
									</div>
								</div>

								<div class="flex justify-between items-center border-0 border-t border-solid border-slate-100 pt-2 mt-2 text-[11px] font-semibold text-slate-900">
									<span>Total</span>
									<span data-gap-val="total">720 Orders</span>
								</div>
							</div>

						</div>

						<!-- Bottom Row: User & Revenue by Segments + Top 10 Products -->
						<div class="grid grid-cols-1 lg:grid-cols-2 gap-3">

							<!-- Left: User & Revenue by Segments -->
							<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between relative">
								<div class="flex items-start justify-between mb-2">
									<div>
										<div class="text-[12.5px] font-semibold text-slate-900">User &amp; Revenue by Segments</div>
										<div class="text-[10px] text-slate-400">New users vs Returning users</div>
									</div>
									<?php echo $sparkle_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>

								<div class="relative flex items-center justify-center my-2">
									<svg viewBox="0 0 160 160" class="w-36 h-36 -rotate-90">
										<circle cx="80" cy="80" r="54" fill="none" stroke="#4FD1EB" stroke-width="26"/>
										<circle cx="80" cy="80" r="54" fill="none" stroke="#4B7BF5" stroke-width="26" stroke-dasharray="254 340"/>
									</svg>
									<div class="hidden sm:block absolute right-3 top-3 bg-white border border-solid border-slate-200 rounded-xl px-2.5 py-2 shadow-md text-[9.5px] w-36">
										<div class="font-semibold text-slate-800 mb-1 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-[#4B7BF5]"></span>New Users</div>
										<div class="flex justify-between text-slate-500"><span>Share</span><span class="font-semibold text-slate-900">75.00%</span></div>
										<div class="flex justify-between text-slate-500"><span>Revenue</span><span class="font-semibold text-slate-900">$587.00</span></div>
										<div class="flex justify-between text-slate-500"><span>CAC</span><span class="font-semibold text-slate-900">$30.88</span></div>
										<div class="flex justify-between text-slate-500"><span>ROAS</span><span class="font-semibold text-slate-900">3.80</span></div>
									</div>
								</div>

								<div class="flex items-center justify-center gap-4 text-[10px] text-slate-600">
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#4B7BF5]"></span>New Users</span>
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-full bg-[#4FD1EB]"></span>Returning Users</span>
								</div>
							</div>

							<!-- Right: Top 10 Products -->
							<div class="bg-white rounded-xl border border-solid border-[#ECEFFF] p-3.5 flex flex-col justify-between relative">
								<div class="flex items-start justify-between mb-2">
									<div>
										<div class="text-[12.5px] font-semibold text-slate-900">Top 10 Products</div>
										<div class="text-[10px] text-slate-400">Revenue share by product</div>
									</div>
									<?php echo $sparkle_svg; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>

								<div class="relative flex items-center justify-center my-2">
									<svg data-cmg-prod-donut viewBox="0 0 160 160" class="w-36 h-36 -rotate-90"></svg>
									<div data-cmg-prod-popover class="hidden sm:block absolute right-1 top-4 bg-white border border-solid border-slate-200 rounded-xl px-2.5 py-2 shadow-md text-[9.5px] w-36">
										<div class="font-semibold text-slate-800 mb-1 flex items-center gap-1"><span class="w-1.5 h-1.5 rounded-full bg-[#4B7BF5]"></span><span data-prod-name>Solitaire Ring</span></div>
										<div class="flex justify-between text-slate-500"><span>Share</span><span data-prod-share class="font-semibold text-slate-900">17.70%</span></div>
										<div class="flex justify-between text-slate-500"><span>Revenue</span><span data-prod-rev class="font-semibold text-slate-900">$110.00</span></div>
										<div class="flex justify-between text-slate-500"><span>Orders</span><span data-prod-ord class="font-semibold text-slate-900">2</span></div>
										<div class="flex justify-between text-slate-500"><span>ROAS</span><span class="font-semibold text-slate-900">0.00</span></div>
									</div>
								</div>

								<div class="grid grid-cols-3 gap-x-2 gap-y-1 text-[9px] text-slate-500 mt-1">
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#4B7BF5] mr-1"></span>Gold Rush Cry...</span>
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#69DB7C] mr-1"></span>Silver Siren Han...</span>
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#A855F7] mr-1"></span>Leopard Temptre...</span>
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#4FD1EB] mr-1"></span>The Koko Runway...</span>
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#FBBF24] mr-1"></span>The Scarlet Mini...</span>
									<span class="truncate"><span class="inline-block w-1.5 h-1.5 rounded-full bg-[#7C3AED] mr-1"></span>OH V Furbie Hand...</span>
								</div>
							</div>

						</div>

					</div>
				</div>
			</div>

			<?php if ( $is_story ) : ?>
				<!-- STORY OVERLAY LAYER: Hightouch-style Pan/Zoom Creatives + Radial Dissolve into Overall Dashboard -->
				<div data-cmg-story-canvas class="cmg-id-dissolve-layer cmg-id-canvas-bg absolute inset-0 z-20 overflow-hidden">
					<div data-cmg-pan-stage class="relative w-full h-full p-4 sm:p-6 lg:p-8 box-border" style="transform-origin: 0 0;">
						<div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start h-full">

							<!-- Campaign Brief Card -->
							<div class="md:col-span-4 bg-white rounded-2xl border border-solid border-slate-200 p-4 shadow-md text-[#0F172A]">
								<div class="flex items-center gap-2 mb-3">
									<span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
									<span class="text-xs font-medium text-slate-500">Campaign brief</span>
								</div>
								<div class="text-base font-semibold text-slate-900 mb-1.5">Omnichannel Q1 Scale</div>
								<p class="text-xs leading-relaxed text-slate-600 mb-4 m-0">Built to unify Google, Meta &amp; LinkedIn attribution and scale top-performing product collections.</p>
								<div class="flex flex-col gap-2.5 border-0 border-t border-solid border-slate-100 pt-3 text-xs">
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Audience</div>
										<div class="text-slate-800 mt-0.5">New Users (75%) &amp; High-ROAS Returning Buyers</div>
									</div>
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Deliverables</div>
										<div class="text-slate-800 mt-0.5">Google PMax, Meta Reels, Launch Email &amp; LP</div>
									</div>
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Top Products</div>
										<div class="text-slate-800 mt-0.5">Solitaire Ring · Gold Rush · Koko Runway</div>
									</div>
								</div>
							</div>

							<!-- 4 Creative Preview Cards -->
							<div class="md:col-span-8 grid grid-cols-2 gap-3.5 text-[#0F172A]">
								<!-- Ad 1 -->
								<div class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Ad 1 &middot; Solitaire Ring</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[130px] sm:h-[165px] bg-gradient-to-br from-[#FBF6EE] to-[#EFE5D5] flex items-center justify-between p-3">
										<?php if ( ! empty( $atts['ad_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['ad_1_image'] ); ?>" alt="Ad 1" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="max-w-[58%]">
												<span class="inline-block text-[9px] uppercase tracking-wider font-semibold text-amber-800 bg-white/80 px-1.5 py-0.5 rounded mb-1.5">Meta Social</span>
												<div class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug">The Signature Solitaire Edit</div>
												<div class="mt-2 inline-block px-2 py-0.5 rounded-full bg-slate-900 text-white text-[9.5px] font-medium">17.7% Share</div>
											</div>
											<svg class="w-14 sm:w-20 h-24 sm:h-28 shrink-0" viewBox="0 0 80 120" fill="none" aria-hidden="true">
												<ellipse cx="40" cy="108" rx="22" ry="5" fill="#D6C6AE"/>
												<rect x="24" y="42" width="32" height="62" rx="8" fill="#FFFFFF" stroke="#E2D5C1" stroke-width="1.5"/>
												<rect x="28" y="54" width="24" height="36" rx="4" fill="#F3E8D6"/>
												<rect x="33" y="28" width="14" height="14" rx="2" fill="#C49A6C"/>
												<path d="M36 12h8c2 0 4 3 4 16H32c0-13 2-16 4-16z" fill="#334155"/>
											</svg>
										<?php endif; ?>
									</div>
								</div>

								<!-- Ad 2 -->
								<div class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Ad 2 &middot; Koko Runway</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[130px] sm:h-[165px] bg-gradient-to-br from-[#E6F3FF] to-[#CCE4FF] flex items-center justify-between p-3">
										<?php if ( ! empty( $atts['ad_2_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['ad_2_image'] ); ?>" alt="Ad 2" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="max-w-[58%]">
												<span class="inline-block text-[9px] uppercase tracking-wider font-semibold text-blue-700 bg-white/85 px-1.5 py-0.5 rounded mb-1.5">Google PMax</span>
												<div class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug">Koko Runway Collection</div>
												<div class="mt-2 inline-block px-2 py-0.5 rounded-full bg-[#3A7DFF] text-white text-[9.5px] font-medium">ROAS 3.80x</div>
											</div>
											<svg class="w-14 sm:w-20 h-20 sm:h-24 shrink-0" viewBox="0 0 80 100" fill="none" aria-hidden="true">
												<ellipse cx="40" cy="86" rx="26" ry="6" fill="#B3D4FC"/>
												<rect x="18" y="40" width="44" height="42" rx="10" fill="#FFFFFF" stroke="#BBD6F8" stroke-width="1.5"/>
												<rect x="20" y="26" width="40" height="16" rx="6" fill="#3A7DFF"/>
												<rect x="25" y="54" width="30" height="16" rx="4" fill="#EEF4FF"/>
											</svg>
										<?php endif; ?>
									</div>
								</div>

								<!-- Email 1 -->
								<div class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Email 1 &middot; VIP Drop</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[130px] sm:h-[155px] border border-solid border-slate-100 bg-white p-2.5 flex flex-col justify-between">
										<?php if ( ! empty( $atts['email_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['email_1_image'] ); ?>" alt="Email 1" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="rounded-lg bg-gradient-to-r from-[#ECFDF5] to-[#E0F2FE] p-2.5 flex items-center justify-between">
												<div>
													<div class="text-[10.5px] font-semibold text-slate-900">Gold Rush &amp; Scarlet Drop</div>
													<div class="text-[9px] text-slate-500 mt-0.5">Returning Users Exclusive</div>
												</div>
												<span class="px-2 py-1 rounded bg-[#3A7DFF] text-white text-[9px] font-medium shrink-0">Shop Now</span>
											</div>
											<div class="grid grid-cols-3 gap-1.5 mt-2">
												<div class="h-10 rounded bg-slate-100"></div>
												<div class="h-10 rounded bg-blue-50"></div>
												<div class="h-10 rounded bg-emerald-50"></div>
											</div>
										<?php endif; ?>
									</div>
								</div>

								<!-- Web 1 -->
								<div class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Web 1 &middot; Landing Hero</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[130px] sm:h-[155px] border border-solid border-slate-100 bg-gradient-to-br from-slate-900 to-[#0f2573] p-3 text-white flex flex-col justify-between">
										<?php if ( ! empty( $atts['web_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['web_1_image'] ); ?>" alt="Web 1" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="flex items-center justify-between text-[9px] text-slate-300">
												<span>Brand Audience LP</span>
												<span class="text-[#36D462] font-semibold">1,854 Orders</span>
											</div>
											<div>
												<div class="text-xs font-semibold leading-snug">Full-Funnel Revenue Attribution</div>
												<div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-slate-900 text-[9.5px] font-semibold">View Dashboard &rarr;</div>
											</div>
										<?php endif; ?>
									</div>
								</div>
							</div>
						</div>
					</div>

					<button
						type="button"
						data-launch-button
						class="absolute bottom-4 right-4 sm:bottom-6 sm:right-6 z-30 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-[#3A7DFF] to-[#36D462] text-white text-xs font-semibold shadow-lg border-0 cursor-pointer"
					>
						<span>&#10024; Launch &amp; Sync to Overall Dashboard</span>
					</button>
				</div>

				<div data-cmg-pulse-ring class="pointer-events-none absolute bottom-8 right-12 z-25 w-10 h-10 rounded-full border-4 border-solid border-[#3A7DFF]/40 opacity-0 scale-0"></div>
			<?php endif; ?>

		</div>
	</div>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_interactive_dashboard', 'cmg_interactive_dashboard_shortcode' );
