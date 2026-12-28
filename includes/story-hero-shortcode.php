<?php
/**
 * CMGalaxy Interactive Story Hero Shortcode: [cmg_story_hero]
 * Hightouch-inspired multi-scene GSAP Pan/Zoom + Card Approval + Radial Dissolve
 * transitioning into the live CMGalaxy Google Performance Dashboard.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue [cmg_story_hero] script and GSAP dependencies.
 */
function cmg_enqueue_story_hero_assets() {
	if ( function_exists( 'cmg_register_gsap_scripts' ) ) {
		cmg_register_gsap_scripts();
	}

	wp_enqueue_script( 'gsap' );
	wp_enqueue_script( 'gsap-scrolltrigger' );

	$js_path = get_template_directory() . '/assets/js/cmg-story-hero.js';
	$js_uri  = get_template_directory_uri() . '/assets/js/cmg-story-hero.js';

	wp_enqueue_script(
		'cmg-story-hero',
		$js_uri,
		array( 'gsap', 'gsap-scrolltrigger' ),
		file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0',
		true
	);
}

/**
 * Render [cmg_story_hero] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_story_hero_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'window_title'  => 'Fall Skincare Scale',
			'brief_title'   => 'T1 Skincare Q1 Scale',
			'brief_desc'    => 'Built to scale high-ROAS skincare campaigns across Google PMax & Paid Social using first-party attribution.',
			'audience'      => 'High-LTV repeat skincare buyers & lookalikes',
			'deliverables'  => 'Google PMax ads, social creatives, launch email & LP',
			'brand_kit'     => 'CMGalaxy Skincare: Natural Serum & Moisturizer #3',
			'autoplay'      => '1',
			'ad_1_image'    => '',
			'ad_2_image'    => '',
			'email_1_image' => '',
			'web_1_image'   => '',
		),
		$atts,
		'cmg_story_hero'
	);

	cmg_enqueue_story_hero_assets();

	$logo_url     = get_template_directory_uri() . '/assets/images/cmg-dashboard-logo.png';
	$is_autoplay  = ( '0' !== (string) $atts['autoplay'] && 'false' !== strtolower( (string) $atts['autoplay'] ) );

	$kpis = array(
		array( 'key' => 'spends', 'val' => '$246,879.44', 'label' => 'Spends', 'bg' => '#EEF4FF', 'color' => '#3A7DFF', 'icon' => '<rect x="3" y="5" width="14" height="10" rx="2"/><circle cx="10" cy="10" r="1.8"/>' ),
		array( 'key' => 'impressions', 'val' => '11,081,600', 'label' => 'Impressions', 'bg' => '#F3E8FF', 'color' => '#9333EA', 'icon' => '<path d="M2.5 10s2.8-4.5 7.5-4.5S17.5 10 17.5 10s-2.8 4.5-7.5 4.5S2.5 10 2.5 10z"/><circle cx="10" cy="10" r="2"/>' ),
		array( 'key' => 'clicks', 'val' => '126,800', 'label' => 'Clicks', 'bg' => '#ECFDF5', 'color' => '#16A34A', 'icon' => '<path d="M5 3.5l9.5 4.2-4 1.6-1.6 4L5 3.5z"/><path d="M11 11l3 3"/>' ),
		array( 'key' => 'ctr', 'val' => '1.14%', 'label' => 'CTR', 'bg' => '#FEF3C7', 'color' => '#D97706', 'icon' => '<path d="M4.5 14.5l11-11"/><circle cx="6.5" cy="6" r="1.4"/><circle cx="13.5" cy="13" r="1.4"/>' ),
		array( 'key' => 'cpc', 'val' => '$22.28', 'label' => 'Avg. CPC', 'bg' => '#FEF9C3', 'color' => '#CA8A04', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.5v7M8 8.5c0-.8.9-1.2 2-1.2s2 .4 2 1.2-.8 1.1-2 1.3-2 .5-2 1.3.9 1.2 2 1.2 2-.4 2-1.2"/>' ),
		array( 'key' => 'cpm', 'val' => '$1.95', 'label' => 'Avg. CPM', 'bg' => '#E0F2FE', 'color' => '#0284C7', 'icon' => '<rect x="3.5" y="4.5" width="13" height="11" rx="2"/><path d="M6.5 9.5h7M6.5 12h4.5"/>' ),
		array( 'key' => 'orders', 'val' => '408', 'label' => 'Orders', 'bg' => '#F3E8FF', 'color' => '#7C3AED', 'icon' => '<path d="M4 5h2l1.2 6.8h6.8l1.2-4.8H6.5"/><circle cx="8" cy="14.8" r="1"/><circle cx="13.2" cy="14.8" r="1"/>' ),
		array( 'key' => 'ordersValue', 'val' => '$1,038,098.41', 'label' => 'Orders Value', 'bg' => '#DCFCE7', 'color' => '#16A34A', 'icon' => '<circle cx="10" cy="10" r="6.5"/><path d="M10 6.8v6.4M7.2 10h5.6"/>' ),
		array( 'key' => 'cac', 'val' => '$605.10', 'label' => 'CAC', 'bg' => '#DCFCE7', 'color' => '#15803D', 'icon' => '<circle cx="8.5" cy="7.5" r="2.8"/><path d="M4 15c.6-2.5 2.4-3.8 4.5-3.8s3.9 1.3 4.5 3.8"/>' ),
		array( 'key' => 'roas', 'val' => '4.20', 'label' => 'ROAS', 'bg' => '#DBEAFE', 'color' => '#2563EB', 'icon' => '<path d="M4 13l4-4 3 3 5-5"/><path d="M12.5 7H16v3.5"/>' ),
		array( 'key' => 'aov', 'val' => '$2,544.36', 'label' => 'AOV', 'bg' => '#FEF3C7', 'color' => '#B45309', 'icon' => '<rect x="4" y="6" width="12" height="9" rx="2"/><path d="M7.5 6V4.8a2.5 2.5 0 0 1 5 0V6"/>' ),
		array( 'key' => 'convRate', 'val' => '4.29%', 'label' => 'Conversion Rate', 'bg' => '#FCE7F3', 'color' => '#BE185D', 'icon' => '<path d="M3.5 5h13l-4.8 5.6V15l-3.4 1.3v-5.7L3.5 5z"/>' ),
	);

	$table_rows = array(
		array( 'name' => 'CM - Performance Max - T...', 'id' => 'ID #223456200345', 'spend' => '177,680.38', 'imp' => '8,619,800', 'clicks' => '89,800', 'ctr' => '1.04', 'orders' => '384', 'val' => '1,519,536.44', 'roas' => '6.12', 'active' => true, 'rec' => 'Applied' ),
		array( 'name' => 'CM - Brand Audience', 'id' => 'ID #200345671', 'spend' => '25,148.22', 'imp' => '174,600', 'clicks' => '20,800', 'ctr' => '11.91', 'orders' => '472', 'val' => '239,005.91', 'roas' => '8.50', 'active' => true, 'rec' => '2 New' ),
		array( 'name' => 'T1 - Skin Care (Natural)', 'id' => 'ID #200345671', 'spend' => '830.92', 'imp' => '487,441', 'clicks' => '653,518', 'ctr' => '1.23', 'orders' => '4,578', 'val' => '7,589', 'roas' => '07.24', 'active' => false, 'rec' => 'New' ),
		array( 'name' => 'T1 - Moisturizer #3', 'id' => 'ID #200345671', 'spend' => '802.00', 'imp' => '558,612', 'clicks' => '653,518', 'ctr' => '1.70', 'orders' => '78', 'val' => '2,999', 'roas' => '08.62', 'active' => true, 'rec' => 'New' ),
	);

	ob_start();
	?>
	<style>
		.cmg-sh-root {
			font-family: 'Onest', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}
		.cmg-sh-canvas-bg {
			background-color: #f8fafc;
			background-image: radial-gradient(#cbd5e1 1px, transparent 1px);
			background-size: 20px 20px;
		}
		.cmg-sh-dissolve-layer {
			--dissolve: 0px;
			-webkit-mask-image: radial-gradient(circle at 82% 84%, transparent calc(var(--dissolve) - 320px), black var(--dissolve));
			mask-image: radial-gradient(circle at 82% 84%, transparent calc(var(--dissolve) - 320px), black var(--dissolve));
		}
		.cmg-sh-scroll-hide::-webkit-scrollbar {
			display: none;
		}
		.cmg-sh-scroll-hide {
			-ms-overflow-style: none;
			scrollbar-width: none;
		}
	</style>

	<section class="cmg-sh-root w-full py-6 sm:py-10 px-4 sm:px-[6%] box-border" data-cmg-story-hero data-autoplay="<?php echo $is_autoplay ? '1' : '0'; ?>">

		<!-- Interactive Story Timeline Step Bar -->
		<div class="mx-auto max-w-6xl mb-4 flex flex-wrap items-center justify-between gap-3">
			<div class="flex flex-wrap items-center gap-1.5 sm:gap-2">
				<button type="button" data-story-step="0" class="cmg-sh-step-btn px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-slate-900 text-white cursor-pointer transition-all">1. Campaign Brief</button>
				<button type="button" data-story-step="1" class="cmg-sh-step-btn px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-white text-slate-600 hover:text-slate-900 cursor-pointer transition-all">2. Zoom Creatives</button>
				<button type="button" data-story-step="2" class="cmg-sh-step-btn px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-white text-slate-600 hover:text-slate-900 cursor-pointer transition-all">3. Approve &amp; Launch</button>
				<button type="button" data-story-step="3" class="cmg-sh-step-btn px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-white text-slate-600 hover:text-slate-900 cursor-pointer transition-all">4. Google Performance</button>
			</div>

			<div class="flex items-center gap-2">
				<button type="button" data-story-toggle class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-white text-slate-700 hover:bg-slate-50 cursor-pointer">
					<span data-story-toggle-label>Pause</span>
				</button>
				<button type="button" data-story-replay class="inline-flex items-center gap-1 px-3 py-1.5 rounded-full text-xs font-medium border border-solid border-slate-200 bg-white text-slate-700 hover:bg-slate-50 cursor-pointer">
					Replay &#8635;
				</button>
			</div>
		</div>

		<!-- Story Viewport Window (Hightouch data-story-window pattern) -->
		<div data-story-window="true" class="mx-auto max-w-6xl relative rounded-[20px] border border-solid border-slate-200 bg-white shadow-2xl overflow-hidden">

			<!-- Window Top Browser Bar -->
			<div class="relative z-30 flex items-center justify-between px-4 py-2.5 bg-white border-0 border-b border-solid border-slate-200">
				<div class="flex items-center gap-2.5">
					<div class="flex items-center gap-1.5" aria-hidden="true">
						<span class="w-2.5 h-2.5 rounded-full bg-rose-400"></span>
						<span class="w-2.5 h-2.5 rounded-full bg-amber-400"></span>
						<span class="w-2.5 h-2.5 rounded-full bg-emerald-400"></span>
					</div>
					<img src="<?php echo esc_url( $logo_url ); ?>" alt="CMGalaxy" class="h-4 w-auto object-contain ml-2 block" />
					<span class="hidden sm:inline-block text-xs text-slate-400">/</span>
					<span data-story-chrome-title class="text-xs font-medium text-slate-700"><?php echo esc_html( $atts['window_title'] ); ?></span>
				</div>
				<div class="flex items-center gap-2">
					<span data-story-live-badge class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full bg-blue-50 text-[#3A7DFF] text-[11px] font-medium">
						<span class="w-1.5 h-1.5 rounded-full bg-[#3A7DFF] animate-pulse"></span>
						<span data-story-stage-label>Brief &amp; Creative Studio</span>
					</span>
				</div>
			</div>

			<!-- Stage Height Container -->
			<div class="relative w-full min-h-[600px] sm:min-h-[620px] lg:h-[630px] overflow-hidden bg-slate-50">

				<!-- LAYER B (Underneath): Live CMGalaxy Google Performance Dashboard (Revealed via Radial Dissolve) -->
				<div data-cmg-story-dashboard class="absolute inset-0 z-10 bg-[#FAFCFF] flex flex-col lg:flex-row overflow-y-auto lg:overflow-hidden text-[#0F172A]">

					<!-- Mini Left Sidebar matching screenshot -->
					<aside class="hidden lg:flex w-[190px] shrink-0 bg-white border-0 border-r border-solid border-slate-200 flex-col justify-between p-3">
						<div class="flex flex-col gap-1 text-[11.5px]">
							<div class="px-2.5 py-1.5 rounded-lg text-slate-600 flex items-center gap-2">
								<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Overall Dashboard
							</div>
							<div class="px-2.5 py-1.5 rounded-lg text-slate-600 flex items-center gap-2">
								<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Funnel Attribution
							</div>
							<div class="px-2.5 py-1.5 rounded-lg text-slate-600 flex items-center gap-2">
								<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> Recommendations
							</div>
							<div class="px-2.5 py-1.5 rounded-lg text-slate-600 flex items-center gap-2">
								<span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span> ICP Bucket
							</div>

							<div class="mt-2 rounded-lg bg-[#2563EB] text-white px-2.5 py-1.5 font-medium flex items-center justify-between">
								<span>Performance</span>
								<span>&#9652;</span>
							</div>
							<div class="pl-2 flex flex-col gap-0.5 mt-1">
								<div class="px-2.5 py-1.5 rounded-lg bg-[#EEF4FF] text-[#2563EB] font-medium">G &nbsp;Google Performance</div>
								<div class="px-2.5 py-1.5 rounded-lg text-slate-600">&infin; &nbsp;Meta Performance</div>
								<div class="px-2.5 py-1.5 rounded-lg text-slate-600">in &nbsp;Linkedin Performance</div>
								<div class="px-2.5 py-1.5 rounded-lg text-slate-600">&#9654; &nbsp;DV360 Performance</div>
								<div class="px-2.5 py-1.5 rounded-lg text-slate-600">a &nbsp;Amazon Performance</div>
								<div class="px-2.5 py-1.5 rounded-lg text-slate-600">X &nbsp;X Performance</div>
							</div>
						</div>

						<div class="border-0 border-t border-solid border-slate-100 pt-2.5 text-[11px] text-slate-500 flex flex-col gap-1">
							<div class="px-2 py-1">Broadcasts</div>
							<div class="px-2 py-1">Connectors</div>
						</div>
					</aside>

					<!-- Main Google Performance Content -->
					<div class="flex-1 min-w-0 p-3 sm:p-4 flex flex-col gap-3 overflow-y-auto cmg-sh-scroll-hide">
						<!-- Header Row -->
						<div class="flex flex-wrap items-center justify-between gap-2">
							<div>
								<div class="text-sm font-semibold text-slate-900">Google Performance</div>
								<div class="text-[10.5px] text-slate-500">CMGalaxy &middot; 478-522-9944 <span class="ml-1 px-1.5 py-0.5 rounded bg-blue-50 text-[#3A7DFF] text-[9.5px] font-medium">Master</span></div>
							</div>
							<div class="flex items-center gap-2">
								<span class="px-2.5 py-1 rounded-lg border border-solid border-blue-200 bg-blue-50/70 text-[#2563EB] text-[10.5px] font-medium">&#8594;| Sandbox</span>
								<span class="px-2.5 py-1 rounded-lg bg-[#2563EB] text-white text-[10.5px] font-medium">Get Data</span>
							</div>
						</div>

						<!-- 12 KPI Cards Grid (matching screenshot) -->
						<div class="grid grid-cols-2 sm:grid-cols-4 gap-2">
							<?php foreach ( $kpis as $kpi ) : ?>
								<div data-sh-kpi class="bg-white rounded-xl border border-solid border-slate-200/80 px-2.5 py-2 flex items-center gap-2.5 shadow-sm">
									<span class="w-7 h-7 rounded-lg flex items-center justify-center shrink-0" style="background: <?php echo esc_attr( $kpi['bg'] ); ?>; color: <?php echo esc_attr( $kpi['color'] ); ?>;">
										<svg class="w-3.5 h-3.5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
											<?php echo $kpi['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</svg>
									</span>
									<div class="min-w-0">
										<div class="text-xs font-semibold text-slate-900 truncate"><?php echo esc_html( $kpi['val'] ); ?></div>
										<div class="text-[10px] text-slate-500 truncate"><?php echo esc_html( $kpi['label'] ); ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>

						<!-- Time Graph Card -->
						<div class="bg-white rounded-xl border border-solid border-slate-200/80 p-3 relative">
							<div class="flex flex-wrap items-center justify-between gap-2 mb-2">
								<span class="text-xs font-semibold text-slate-800">Time Graph</span>
								<div class="flex items-center gap-3 text-[10px] text-slate-600">
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-[#3A7DFF] inline-block"></span>Spend</span>
									<span class="inline-flex items-center gap-1"><span class="w-2 h-2 rounded-sm bg-[#38BDF8] inline-block"></span>Clicks</span>
									<span class="inline-flex items-center gap-1 text-slate-400">Order</span>
									<span class="inline-flex items-center gap-1 text-slate-400">ROAS</span>
								</div>
							</div>

							<div class="relative h-[135px] w-full">
								<!-- Floating 23 Nov Tooltip matching screenshot -->
								<div class="hidden sm:block absolute top-1 left-[44%] -translate-x-1/2 z-10 bg-white border border-solid border-slate-200 rounded-lg px-2.5 py-1.5 shadow-md text-[9.5px]">
									<div class="font-semibold text-slate-800 mb-1">&bull; 23 Nov</div>
									<div class="grid grid-cols-2 gap-x-3 gap-y-0.5 text-slate-500">
										<span>Clicks</span><span class="font-semibold text-slate-900 text-right">8,800,000</span>
										<span>Spends</span><span class="font-semibold text-slate-900 text-right">$4,664,147</span>
										<span>ROAS</span><span class="font-semibold text-emerald-600 text-right">9.10x</span>
									</div>
								</div>

								<svg viewBox="0 0 700 130" class="w-full h-full overflow-visible" preserveAspectRatio="none">
									<line x1="0" y1="30" x2="700" y2="30" stroke="#F1F5F9" stroke-width="1"/>
									<line x1="0" y1="65" x2="700" y2="65" stroke="#F1F5F9" stroke-width="1"/>
									<line x1="0" y1="100" x2="700" y2="100" stroke="#F1F5F9" stroke-width="1"/>
									<line x1="308" y1="18" x2="308" y2="122" stroke="#94A3B8" stroke-dasharray="3 3" stroke-width="1"/>
									<!-- Spend Curve -->
									<path data-sh-line="spend" d="M10 92 C70 50, 120 75, 180 65 C240 55, 270 20, 315 24 C365 28, 410 75, 470 72 C530 69, 570 42, 620 68 C655 82, 680 60, 695 44" fill="none" stroke="#3A7DFF" stroke-width="2.5" stroke-linecap="round"/>
									<!-- Clicks Curve -->
									<path data-sh-line="clicks" d="M10 105 C70 80, 120 92, 180 84 C240 76, 270 46, 315 48 C365 50, 410 95, 470 88 C530 82, 570 30, 620 34 C655 38, 680 68, 695 82" fill="none" stroke="#38BDF8" stroke-width="2.5" stroke-linecap="round"/>
									<circle cx="308" cy="24" r="4" fill="#3A7DFF" stroke="#ffffff" stroke-width="2"/>
								</svg>
							</div>
							<div class="flex justify-between text-[9.5px] text-slate-400 px-1 pt-1">
								<span>Jan 31</span><span>Feb 31</span><span>Mar 31</span><span>Apr 31</span><span>May 31</span><span>Jun 31</span><span>Jul 31</span>
							</div>
						</div>

						<!-- Top Data Table Card -->
						<div class="bg-white rounded-xl border border-solid border-slate-200/80 p-3">
							<div class="flex items-center justify-between mb-2">
								<div class="flex items-center gap-4 text-[11px] font-medium">
									<span class="text-[#2563EB] border-0 border-b-2 border-solid border-[#2563EB] pb-1">Campaign</span>
									<span class="text-slate-500 pb-1">Ad Group</span>
									<span class="text-slate-500 pb-1">Asset Group</span>
									<span class="text-slate-500 pb-1">Ads</span>
								</div>
								<span class="text-[10px] text-slate-400">1-4 of 21</span>
							</div>

							<div class="overflow-x-auto">
								<table class="w-full text-left border-collapse text-[10.5px]">
									<thead>
										<tr class="text-slate-500 border-0 border-b border-solid border-slate-100">
											<th class="py-1.5 font-medium">Campaign Name</th>
											<th class="py-1.5 font-medium">Spends ($)</th>
											<th class="py-1.5 font-medium">Clicks</th>
											<th class="py-1.5 font-medium">Orders Value($)</th>
											<th class="py-1.5 font-medium">ROAS</th>
											<th class="py-1.5 font-medium">STATUS</th>
											<th class="py-1.5 font-medium">Recommendation</th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $table_rows as $row ) : ?>
											<tr class="border-0 border-b border-solid border-slate-50 hover:bg-slate-50/70">
												<td class="py-1.5 pr-2">
													<div class="font-medium text-slate-800"><?php echo esc_html( $row['name'] ); ?></div>
													<div class="text-[9px] text-slate-400"><?php echo esc_html( $row['id'] ); ?></div>
												</td>
												<td class="py-1.5 pr-2 text-slate-700"><?php echo esc_html( $row['spend'] ); ?></td>
												<td class="py-1.5 pr-2 text-slate-700"><?php echo esc_html( $row['clicks'] ); ?></td>
												<td class="py-1.5 pr-2 text-slate-700"><?php echo esc_html( $row['val'] ); ?></td>
												<td class="py-1.5 pr-2 font-semibold text-slate-900"><?php echo esc_html( $row['roas'] ); ?></td>
												<td class="py-1.5 pr-2">
													<span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-medium <?php echo $row['active'] ? 'bg-blue-50 text-[#2563EB]' : 'bg-slate-100 text-slate-500'; ?>">
														<span class="w-1.5 h-1.5 rounded-full <?php echo $row['active'] ? 'bg-[#2563EB]' : 'bg-slate-400'; ?>"></span>
														<?php echo $row['active'] ? 'Active' : 'Paused'; ?>
													</span>
												</td>
												<td class="py-1.5">
													<span data-sh-table-rec class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[9.5px] font-medium <?php echo 'Applied' === $row['rec'] ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700'; ?>">
														&bull; <?php echo esc_html( $row['rec'] ); ?>
													</span>
												</td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							</div>
						</div>
					</div>
				</div>

				<!-- LAYER A (Top): Hightouch-Style Pan/Zoom Creative Canvas + Radial Dissolve -->
				<div data-cmg-story-canvas class="cmg-sh-dissolve-layer cmg-sh-canvas-bg absolute inset-0 z-20 overflow-hidden">

					<!-- Pan & Zoom Inner Stage (transform-origin: 0 0) -->
					<div data-cmg-pan-stage class="relative w-full h-full p-4 sm:p-6 lg:p-8 box-border" style="transform-origin: 0 0;">

						<div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-start h-full">

							<!-- Left: Campaign Brief Card -->
							<div data-sh-brief class="md:col-span-4 bg-white rounded-2xl border border-solid border-slate-200 p-4 shadow-md">
								<div class="flex items-center gap-2 mb-3">
									<span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
									<span class="text-xs font-medium text-slate-500">Campaign brief</span>
								</div>
								<div class="text-base font-semibold text-slate-900 mb-1.5"><?php echo esc_html( $atts['brief_title'] ); ?></div>
								<p class="text-xs leading-relaxed text-slate-600 mb-4 m-0"><?php echo esc_html( $atts['brief_desc'] ); ?></p>

								<div class="flex flex-col gap-2.5 border-0 border-t border-solid border-slate-100 pt-3 text-xs">
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Audience</div>
										<div class="text-slate-800 mt-0.5"><?php echo esc_html( $atts['audience'] ); ?></div>
									</div>
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Deliverables</div>
										<div class="text-slate-800 mt-0.5"><?php echo esc_html( $atts['deliverables'] ); ?></div>
									</div>
									<div>
										<div class="text-[10.5px] font-medium text-slate-400">Brand kit &amp; SKUs</div>
										<div class="text-slate-800 mt-0.5"><?php echo esc_html( $atts['brand_kit'] ); ?></div>
									</div>
								</div>
							</div>

							<!-- Right: 4 Creative Preview Cards (Ad 1, Ad 2, Email 1, Web 1) -->
							<div class="md:col-span-8 grid grid-cols-2 sm:grid-cols-2 gap-3.5">

								<!-- Card 1: Ad 1 (T1 - Skin Care Natural) -->
								<div data-sh-creative class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Ad 1 &middot; T1 Natural</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[135px] sm:h-[160px] bg-gradient-to-br from-[#FBF6EE] to-[#EFE5D5] flex items-center justify-between p-3 relative">
										<?php if ( ! empty( $atts['ad_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['ad_1_image'] ); ?>" alt="Ad 1 Skincare" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="z-10 max-w-[58%]">
												<span class="inline-block text-[9px] uppercase tracking-wider font-semibold text-amber-800 bg-white/80 px-1.5 py-0.5 rounded mb-1.5">Natural Serum</span>
												<div class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug">Pure Botanical Radiance</div>
												<div class="mt-2 inline-block px-2 py-0.5 rounded-full bg-slate-900 text-white text-[9.5px] font-medium">ROAS 7.24x</div>
											</div>
											<!-- Botanical Serum Bottle Vector -->
											<svg class="w-16 sm:w-20 h-28 shrink-0" viewBox="0 0 80 120" fill="none" aria-hidden="true">
												<ellipse cx="40" cy="108" rx="22" ry="5" fill="#D6C6AE"/>
												<rect x="24" y="42" width="32" height="62" rx="8" fill="#FFFFFF" stroke="#E2D5C1" stroke-width="1.5"/>
												<rect x="28" y="54" width="24" height="36" rx="4" fill="#F3E8D6"/>
												<rect x="33" y="28" width="14" height="14" rx="2" fill="#C49A6C"/>
												<path d="M36 12h8c2 0 4 3 4 16H32c0-13 2-16 4-16z" fill="#334155"/>
												<circle cx="40" cy="70" r="6" fill="#36D462" fill-opacity="0.25"/>
											</svg>
										<?php endif; ?>
									</div>
								</div>

								<!-- Card 2: Ad 2 (T1 - Moisturizer #3) -->
								<div data-sh-creative class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Ad 2 &middot; Moisturizer #3</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[135px] sm:h-[160px] bg-gradient-to-br from-[#E6F3FF] to-[#CCE4FF] flex items-center justify-between p-3 relative">
										<?php if ( ! empty( $atts['ad_2_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['ad_2_image'] ); ?>" alt="Ad 2 Moisturizer" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="z-10 max-w-[58%]">
												<span class="inline-block text-[9px] uppercase tracking-wider font-semibold text-blue-700 bg-white/85 px-1.5 py-0.5 rounded mb-1.5">PMax Hero</span>
												<div class="text-xs sm:text-sm font-semibold text-slate-900 leading-snug">24H Barrier Hydration Lock</div>
												<div class="mt-2 inline-block px-2 py-0.5 rounded-full bg-[#3A7DFF] text-white text-[9.5px] font-medium">ROAS 8.62x</div>
											</div>
											<!-- Cream Jar Vector -->
											<svg class="w-16 sm:w-20 h-24 shrink-0" viewBox="0 0 80 100" fill="none" aria-hidden="true">
												<ellipse cx="40" cy="86" rx="26" ry="6" fill="#B3D4FC"/>
												<rect x="18" y="40" width="44" height="42" rx="10" fill="#FFFFFF" stroke="#BBD6F8" stroke-width="1.5"/>
												<rect x="20" y="26" width="40" height="16" rx="6" fill="#3A7DFF"/>
												<rect x="25" y="54" width="30" height="16" rx="4" fill="#EEF4FF"/>
											</svg>
										<?php endif; ?>
									</div>
								</div>

								<!-- Card 3: Email 1 -->
								<div data-sh-creative class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Email 1 &middot; VIP Ritual</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[135px] sm:h-[155px] border border-solid border-slate-100 bg-white p-2.5 flex flex-col justify-between">
										<?php if ( ! empty( $atts['email_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['email_1_image'] ); ?>" alt="Email 1 Campaign" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="rounded-lg bg-gradient-to-r from-[#ECFDF5] to-[#E0F2FE] p-2.5 flex items-center justify-between">
												<div>
													<div class="text-[10.5px] font-semibold text-slate-900">Your Evening Ritual, Upgraded</div>
													<div class="text-[9px] text-slate-500 mt-0.5">Repeat Buyer Offer &middot; 20% Off</div>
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

								<!-- Card 4: Web 1 (Landing Page) -->
								<div data-sh-creative class="bg-white rounded-2xl border border-solid border-slate-200 p-3 shadow-md">
									<div class="flex items-center justify-between gap-2 mb-2">
										<span class="text-[11px] font-medium text-slate-600">Web 1 &middot; Brand LP</span>
										<div class="relative h-5">
											<span data-sh-status="review" class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-solid border-amber-200 text-amber-700 text-[10px] font-medium">&#9203; In review</span>
											<span data-sh-status="approved" class="hidden inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-emerald-50 border border-solid border-emerald-200 text-emerald-700 text-[10px] font-medium">&#10003; Approved</span>
										</div>
									</div>
									<div class="rounded-xl overflow-hidden h-[135px] sm:h-[155px] border border-solid border-slate-100 bg-gradient-to-br from-slate-900 to-[#0f2573] p-3 text-white flex flex-col justify-between">
										<?php if ( ! empty( $atts['web_1_image'] ) ) : ?>
											<img src="<?php echo esc_url( $atts['web_1_image'] ); ?>" alt="Web 1 Landing" class="w-full h-full object-cover rounded-lg" />
										<?php else : ?>
											<div class="flex items-center justify-between text-[9px] text-slate-300">
												<span>Brand Audience LP</span>
												<span class="text-[#36D462] font-semibold">4.29% CVR</span>
											</div>
											<div>
												<div class="text-xs font-semibold leading-snug">Clinically Proven Skin Barrier Care</div>
												<div class="mt-2 inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-white text-slate-900 text-[9.5px] font-semibold">Explore Routine &rarr;</div>
											</div>
										<?php endif; ?>
									</div>
								</div>

							</div>
						</div>
					</div>

					<!-- Floating Bottom-Right Launch Button inside Canvas (trigger origin for dissolve) -->
					<button
						type="button"
						data-launch-button
						class="absolute bottom-4 right-4 sm:bottom-6 sm:right-6 z-30 inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-gradient-to-r from-[#3A7DFF] to-[#36D462] text-white text-xs font-semibold shadow-lg border-0 cursor-pointer"
					>
						<span>&#10024; Launch &amp; Sync to Google Ads</span>
					</button>
				</div>

				<!-- Expanding Ripple Wave Ring during Dissolve -->
				<div data-cmg-pulse-ring class="pointer-events-none absolute bottom-8 right-12 z-25 w-10 h-10 rounded-full border-4 border-solid border-[#3A7DFF]/40 opacity-0 scale-0"></div>

			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_story_hero', 'cmg_story_hero_shortcode' );
