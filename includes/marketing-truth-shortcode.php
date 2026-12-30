<?php
/**
 * CMGalaxy Marketing Truth Section Shortcode: [cmg_marketing_truth]
 * Responsive Tailwind CSS layout using the dashboard image from [cmg_insights_cta].
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Helper: Return crisp inline SVG portrait avatar for badge/pill fallback.
 *
 * @param string $bg_from Gradient start color.
 * @param string $bg_to   Gradient end color.
 * @param string $skin    Skin fill color.
 * @param string $hair    Hair fill color.
 * @param string $shirt   Shirt fill color.
 * @param bool   $long_hair Whether to render longer hair silhouette.
 * @return string
 */
function cmg_mt_avatar_svg( $bg_from, $bg_to, $skin, $hair, $shirt, $long_hair = false ) {
	$uid = wp_unique_id( 'cmg_av_' );
	ob_start();
	?>
	<svg class="w-full h-full block rounded-full" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
		<defs>
			<linearGradient id="<?php echo esc_attr( $uid ); ?>" x1="0" y1="0" x2="64" y2="64" gradientUnits="userSpaceOnUse">
				<stop offset="0%" stop-color="<?php echo esc_attr( $bg_from ); ?>"/>
				<stop offset="100%" stop-color="<?php echo esc_attr( $bg_to ); ?>"/>
			</linearGradient>
		</defs>
		<rect width="64" height="64" rx="32" fill="url(#<?php echo esc_attr( $uid ); ?>)"/>
		<?php if ( $long_hair ) : ?>
			<path d="M17 34c0-10.5 6.7-18 15-18s15 7.5 15 18v15H17V34z" fill="<?php echo esc_attr( $hair ); ?>"/>
		<?php endif; ?>
		<path d="M12 64c2.2-11.2 9.8-17 20-17s17.8 5.8 20 17H12z" fill="<?php echo esc_attr( $shirt ); ?>"/>
		<rect x="27" y="38" width="10" height="10" rx="4" fill="<?php echo esc_attr( $skin ); ?>"/>
		<circle cx="32" cy="30" r="11.5" fill="<?php echo esc_attr( $skin ); ?>"/>
		<?php if ( $long_hair ) : ?>
			<path d="M20.5 29.5c0-7.2 5.1-13 11.5-13s11.5 5.8 11.5 13c-2.5-3.8-6.4-5.5-11.5-5.5s-9 1.7-11.5 5.5z" fill="<?php echo esc_attr( $hair ); ?>"/>
		<?php else : ?>
			<path d="M20.5 28c0-6.8 5.1-12.5 11.5-12.5S43.5 21.2 43.5 28c-1.8-3.4-5.5-5-11.5-5s-9.7 1.6-11.5 5z" fill="<?php echo esc_attr( $hair ); ?>"/>
		<?php endif; ?>
	</svg>
	<?php
	return ob_get_clean();
}

/**
 * Render [cmg_marketing_truth] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_marketing_truth_shortcode( $atts ) {
	if ( function_exists( 'cmg_register_gsap_scripts' ) ) {
		cmg_register_gsap_scripts();
	}
	wp_enqueue_script( 'cm-gsap-sections' );

	$default_img = 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2026/svg/dashboard.svg';

	$atts = shortcode_atts(
		array(
			'rating'           => '5.0',
			'rating_label'     => 'Rated By Users',
			'title_before'     => 'CMGalaxy: Your Single Source of',
			'title_highlight'  => 'Marketing',
			'title_after'      => 'Truth',
			'subtitle'         => 'The platform performance marketers love. Improve ROAS by 20% with accuracy, first-party data (cookie-loss resilient), automated reports and AI powered recommendations.',
			'image'            => $default_img,
			'image_alt'        => 'CMGalaxy Dashboard and Lex AI Assistant',
			'interactive'      => '0',
			'avatar_left'      => '',
			'avatar_top_right' => '',
			'avatar_bot_right' => '',
			'tour_url'         => '#',
			'features_heading' => 'Simple to set up. Impossible to go back from.',
			'feature_1_text'   => 'See the whole picture, not just the last click. Every touchpoint, from first click to final sale, unified into one clear customer journey.',
			'feature_2_text'   => 'Know what to scale. Reach who matters. See exactly which creative earned the sale, and deliver the right message to the right customer.',
			'feature_3_text'   => 'Know who to target. Know what to do next. Real customers, grouped by real behavior. Every next move backed by data, not a hunch.',
		),
		$atts,
		'cmg_marketing_truth'
	);

	$image_url = trim( (string) $atts['image'] );
	if ( '' === $image_url || false === filter_var( $image_url, FILTER_VALIDATE_URL ) ) {
		$image_url = $default_img;
	}
	$is_svg = (bool) preg_match( '/\.svg(\?.*)?$/i', $image_url );

	$feature_icon = '<svg class="w-8 h-8 shrink-0" width="32" height="32" viewBox="0 0 32 32" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true"><path d="M9.44035 21.4657C8.96035 21.4657 8.48036 21.3457 8.04036 21.0924C7.14703 20.5857 6.61369 19.679 6.61369 18.6657V13.9057C6.61369 13.559 6.38702 12.9724 6.10702 12.639L2.74699 9.10567C2.12032 8.49234 1.66699 7.42568 1.66699 6.61235V4.5457C1.66699 2.93236 2.89363 1.65234 4.46696 1.65234H16.3337C17.8803 1.65234 19.1336 2.90569 19.1336 4.45235V6.4257C19.1336 7.4657 18.5337 8.61235 17.947 9.19902L14.0404 12.6523C13.7337 12.9057 13.4803 13.519 13.4803 13.9724V17.839C13.4803 18.759 12.9203 19.7857 12.187 20.2257L10.9603 21.0257C10.4803 21.319 9.96035 21.4657 9.44035 21.4657ZM4.46696 3.66569C4.01363 3.66569 3.66699 4.05237 3.66699 4.55904V6.62569C3.66699 6.85236 3.89368 7.4257 4.18701 7.71904L7.62695 11.3324C8.13362 11.959 8.62695 12.9857 8.62695 13.9057V18.6657C8.62695 19.0657 8.88036 19.2657 9.04036 19.3457C9.2537 19.4657 9.6003 19.5324 9.89364 19.3457L11.1336 18.5457C11.2936 18.4524 11.4803 18.079 11.4803 17.8524V13.9857C11.4803 12.9323 12.0003 11.7723 12.7336 11.1457L16.5736 7.74569C16.8136 7.50569 17.1336 6.85237 17.1336 6.4257V4.45235C17.1336 4.01235 16.7737 3.65234 16.3337 3.65234H4.46696V3.66569Z" fill="white"/><path d="M20.0003 30.332H12.0003C4.76033 30.332 1.66699 27.2387 1.66699 19.9987V15.9987C1.66699 15.452 2.12033 14.9987 2.66699 14.9987C3.21366 14.9987 3.66699 15.452 3.66699 15.9987V19.9987C3.66699 26.1454 5.85366 28.332 12.0003 28.332H20.0003C26.147 28.332 28.3337 26.1454 28.3337 19.9987V11.9987C28.3337 8.13202 27.427 5.892 25.387 4.732C25.1736 4.612 24.467 4.29203 22.4403 3.97203C21.8937 3.89203 21.5204 3.37201 21.6137 2.82534C21.707 2.27868 22.227 1.90535 22.7603 1.99868C24.507 2.27868 25.6937 2.59867 26.3737 2.98534C29.067 4.51867 30.3337 7.38535 30.3337 11.9987V19.9987C30.3337 27.2387 27.2403 30.332 20.0003 30.332Z" fill="white"/><path d="M23.9997 18.332H17.333C16.7863 18.332 16.333 17.8787 16.333 17.332C16.333 16.7854 16.7863 16.332 17.333 16.332H23.9997C24.5463 16.332 24.9997 16.7854 24.9997 17.332C24.9997 17.8787 24.5463 18.332 23.9997 18.332Z" fill="white"/><path d="M24.0003 23.668H14.667C14.1203 23.668 13.667 23.2146 13.667 22.668C13.667 22.1213 14.1203 21.668 14.667 21.668H24.0003C24.547 21.668 25.0003 22.1213 25.0003 22.668C25.0003 23.2146 24.547 23.668 24.0003 23.668Z" fill="white"/></svg>';

	$features = array(
		array(
			'text' => $atts['feature_1_text'],
			'icon' => $feature_icon,
		),
		array(
			'text' => $atts['feature_2_text'],
			'icon' => $feature_icon,
		),
		array(
			'text' => $atts['feature_3_text'],
			'icon' => $feature_icon,
		),
	);

	ob_start();
	?>
	<style>
		.cmg-mt-section {
			background:
				radial-gradient(62% 52% at 12% 72%, rgba(28, 86, 224, 0.72) 0%, rgba(16, 52, 160, 0.28) 46%, rgba(5, 11, 36, 0) 78%),
				radial-gradient(50% 42% at 88% 14%, rgba(30, 64, 175, 0.34) 0%, rgba(5, 11, 36, 0) 70%),
				linear-gradient(180deg, #04091e 0%, #071238 48%, #0a1f66 100%);
			font-family: 'Onest', sans-serif;
		}
		.cmg-mt-gradient {
			background: linear-gradient(90deg, #4b8bff 0%, #38bdf8 50%, #34d399 100%);
			-webkit-background-clip: text;
			background-clip: text;
			-webkit-text-fill-color: transparent;
			color: transparent;
			display: inline-block;
			padding-top: 0.04em;
			margin-top: -0.04em;
			padding-bottom: 0.14em;
			margin-bottom: -0.14em;
		}
		.cmg-mt-obj-frame {
			position: relative;
			width: 100%;
			overflow: hidden;
		}
		.cmg-mt-obj-frame object,
		.cmg-mt-obj-frame img {
			width: 100%;
			height: auto;
			display: block;
		}
		.cmg-mt-obj-frame object {
			aspect-ratio: 1078 / 697;
			pointer-events: none;
		}
		.cmg-mt-scroll-expand {
			transform-origin: center center;
			will-change: transform;
			backface-visibility: hidden;
		}
		.cmg-mt-tour-backdrop {
			position: absolute;
			inset: 0;
			z-index: 20;
			display: flex;
			align-items: center;
			justify-content: center;
			padding: 16px;
			border-radius: inherit;
			background: rgba(15, 23, 42, 0.24);
			backdrop-filter: blur(2px);
			-webkit-backdrop-filter: blur(2px);
			opacity: 0;
			pointer-events: none;
			will-change: opacity;
		}
		.cmg-mt-tour-backdrop.is-visible {
			pointer-events: auto;
		}
		.cmg-mt-avatar-img {
			width: 100% !important;
			height: 100% !important;
			object-fit: cover !important;
			border-radius: 9999px !important;
			display: block !important;
		}
		.cmg-mt-tour-modal {
			width: 100%;
			max-width: 440px;
			background: #ffffff;
			border-radius: 24px;
			padding: 20px 22px 24px;
			box-shadow: 0 28px 64px -14px rgba(15, 23, 42, 0.32), 0 0 0 1px rgba(15, 23, 42, 0.06);
			text-align: center;
			color: #0f172a;
			opacity: 0;
			transform: translateY(18px) scale(0.94);
			pointer-events: none;
			will-change: transform, opacity;
		}
		.cmg-mt-tour-modal.is-visible {
			pointer-events: auto;
		}
		.cmg-mt-tour-preview {
			position: relative;
			border-radius: 16px;
			padding: 18px 20px 0;
			overflow: hidden;
			background:
				radial-gradient(circle at 12% 24%, rgba(254, 240, 138, 0.45) 0%, transparent 48%),
				radial-gradient(circle at 86% 20%, rgba(125, 211, 252, 0.72) 0%, transparent 55%),
				radial-gradient(circle at 75% 88%, rgba(167, 243, 208, 0.52) 0%, transparent 55%),
				linear-gradient(135deg, #f8fafc 0%, #e0f2fe 52%, #bae6fd 100%);
		}
		.cmg-mt-tour-mini {
			background: #ffffff;
			border-radius: 12px 12px 0 0;
			padding: 14px 16px 0;
			box-shadow: 0 8px 24px rgba(15, 23, 42, 0.07);
			text-align: left;
		}
		.cmg-mt-tour-play {
			position: absolute;
			left: 50%;
			top: 56%;
			transform: translate(-50%, -50%);
			width: 54px;
			height: 54px;
			border-radius: 9999px;
			border: 0;
			background: linear-gradient(135deg, #60a5fa 0%, #3b82f6 100%);
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 12px 26px rgba(59, 130, 246, 0.42);
			cursor: pointer;
			transition: transform 0.2s ease, box-shadow 0.2s ease;
		}
		.cmg-mt-tour-play:hover {
			transform: translate(-50%, -50%) scale(1.06);
			box-shadow: 0 14px 30px rgba(59, 130, 246, 0.52);
		}
		@media (max-width: 639px) {
			.cmg-mt-tour-modal {
				max-width: 92%;
				padding: 14px 14px 18px;
				border-radius: 18px;
			}
			.cmg-mt-tour-preview {
				padding: 12px 12px 0;
			}
			.cmg-mt-tour-play {
				width: 44px;
				height: 44px;
			}
		}
	</style>

	<section class="cmg-mt-section relative w-full overflow-x-clip py-14 sm:py-16 lg:py-24 text-white">
		<div class="mx-auto w-full px-[8%] box-border">

			<!-- Top Rating Pill -->
			<div class="flex justify-center mb-5 sm:mb-7">
				<div class="inline-flex items-center gap-2.5 rounded-full border border-solid border-white/15 bg-white/5 px-3.5 py-1.5 backdrop-blur-sm">
					<div class="flex items-center -space-x-2">
						<span class="inline-block h-6 w-6 rounded-full overflow-hidden ring-2 ring-[#071238]">
							<?php echo cmg_mt_avatar_svg( '#dbeafe', '#93c5fd', '#f1c27d', '#3b2f2f', '#1e3a8a', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="inline-block h-6 w-6 rounded-full overflow-hidden ring-2 ring-[#071238]">
							<?php echo cmg_mt_avatar_svg( '#fce7f3', '#fbcfe8', '#e0ac69', '#4a2c2a', '#0f766e', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="inline-block h-6 w-6 rounded-full overflow-hidden ring-2 ring-[#071238]">
							<?php echo cmg_mt_avatar_svg( '#e0e7ff', '#a5b4fc', '#8d5524', '#1f1b24', '#1e293b', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<span class="inline-block h-6 w-6 rounded-full overflow-hidden ring-2 ring-[#071238]">
							<?php echo cmg_mt_avatar_svg( '#dcfce7', '#86efac', '#f5cba7', '#2c1e16', '#334155', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
					<div class="flex items-center gap-1.5 text-xs sm:text-sm text-white/90">
						<svg class="h-3.5 w-3.5 text-white shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
							<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
						</svg>
						<span class="font-semibold text-white"><?php echo esc_html( $atts['rating'] ); ?></span>
						<span class="text-slate-300"><?php echo esc_html( $atts['rating_label'] ); ?></span>
					</div>
				</div>
			</div>

			<!-- Heading & Subtitle -->
			<div class="w-full text-center">
				<h2 class="m-0 text-[26px] sm:text-4xl lg:text-[44px] font-medium tracking-tight leading-[1.24] text-white">
					<?php echo esc_html( $atts['title_before'] ); ?>
					<span class="cmg-mt-gradient">
						<?php echo esc_html( $atts['title_highlight'] ); ?>
					</span>
					<?php echo esc_html( $atts['title_after'] ); ?>
				</h2>
				<p class="mx-auto mt-4 sm:mt-5 max-w-4xl text-[15px] sm:text-[18px] lg:text-[20px] font-normal leading-relaxed text-slate-300">
					<?php echo esc_html( $atts['subtitle'] ); ?>
				</p>
			</div>

			<!-- Dashboard Mockup (Interactive or Image from cmg_insights_cta) -->
			<?php $is_interactive = in_array( strtolower( (string) $atts['interactive'] ), array( '1', 'true', 'yes' ), true ); ?>
			<div class="cmg-mt-scroll-expand relative mt-8 sm:mt-10 lg:mt-12 w-full">
				<?php if ( $is_interactive && function_exists( 'cmg_interactive_dashboard_shortcode' ) ) : ?>
					<?php echo cmg_interactive_dashboard_shortcode( array( 'wrapped' => '1' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php else : ?>
					<div class="cmg-mt-obj-frame rounded-2xl">
						<?php if ( $is_svg ) : ?>
							<object type="image/svg+xml"
									data-cmg-src="<?php echo esc_url( $image_url ); ?>"
									aria-label="<?php echo esc_attr( $atts['image_alt'] ); ?>"></object>
						<?php else : ?>
							<img src="<?php echo esc_url( $image_url ); ?>"
								 alt="<?php echo esc_attr( $atts['image_alt'] ); ?>"
								 class="rounded-xl sm:rounded-2xl shadow-2xl"
								 loading="lazy"
								 decoding="async" />
						<?php endif; ?>

						<!-- Centered Product Tour Modal (revealed when dashboard reaches viewport center) -->
						<div class="cmg-mt-tour-backdrop">
							<div class="cmg-mt-tour-modal" role="dialog" aria-label="Product tour preview">
								<div class="cmg-mt-tour-preview">
									<div class="cmg-mt-tour-mini">
										<div class="flex items-center justify-between mb-3">
											<span class="text-[13px] font-medium text-slate-900">Funnel Analysis</span>
											<span class="text-slate-400 text-xs tracking-widest leading-none">•••</span>
										</div>
										<div class="grid grid-cols-4 gap-2 text-[10px] mb-2">
											<div>
												<div class="text-slate-400">Reach</div>
												<div class="font-semibold text-slate-900 text-[11px]">114k</div>
											</div>
											<div>
												<div class="text-slate-400">Impressions</div>
												<div class="font-semibold text-slate-900 text-[11px]">80k</div>
											</div>
											<div>
												<div class="text-slate-400">Leads</div>
												<div class="font-semibold text-slate-900 text-[11px]">1250</div>
											</div>
											<div>
												<div class="text-slate-400">Conversions</div>
												<div class="font-semibold text-slate-900 text-[11px]">330</div>
											</div>
										</div>
										<svg viewBox="0 0 320 96" class="w-full h-auto block" aria-hidden="true">
											<text x="8" y="64" fill="#64748b" font-size="8" font-family="Onest, sans-serif" transform="rotate(-90 8 64)">All Stages</text>
											<line x1="22" y1="8" x2="22" y2="92" stroke="#e2e8f0" stroke-width="1"/>
											<line x1="96" y1="8" x2="96" y2="92" stroke="#e2e8f0" stroke-width="1"/>
											<line x1="170" y1="8" x2="170" y2="92" stroke="#e2e8f0" stroke-width="1"/>
											<line x1="244" y1="8" x2="244" y2="92" stroke="#e2e8f0" stroke-width="1"/>
											<path d="M22 14 L96 34 L96 92 L22 92 Z" fill="#2563eb"/>
											<path d="M22 50 L96 62 L96 92 L22 92 Z" fill="#3b82f6" opacity="0.5"/>
											<path d="M96 34 L170 46 L170 92 L96 92 Z" fill="#0ea5e9"/>
											<path d="M96 62 L170 68 L170 92 L96 92 Z" fill="#38bdf8" opacity="0.55"/>
											<path d="M170 46 L244 52 L244 92 L170 92 Z" fill="#22c55e"/>
											<path d="M170 68 L244 72 L244 92 L170 92 Z" fill="#4ade80" opacity="0.6"/>
											<path d="M244 52 L316 54 L316 92 L244 92 Z" fill="#4ade80"/>
											<path d="M244 72 L316 74 L316 92 L244 92 Z" fill="#86efac" opacity="0.7"/>
										</svg>
									</div>
									<button type="button" class="cmg-mt-tour-play" aria-label="Start a product tour">
										<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
											<path d="M8 5.5v13l10.5-6.5L8 5.5z"/>
										</svg>
									</button>
								</div>

								<h3 class="mt-4 sm:mt-5 text-[18px] sm:text-[21px] font-semibold leading-snug text-slate-900">
									See what drives sales<br />and where to spend next
								</h3>
								<p class="mt-2.5 text-[12px] sm:text-[13px] leading-relaxed text-slate-600">
									Compare performance across channels and trace sales from first click to purchase. See which campaigns and creatives contributed, then ask Lex AI what to scale, cut, or investigate.
								</p>
								<div class="mt-4">
									<a href="<?php echo esc_url( $atts['tour_url'] ); ?>"
									   class="cmg-mt-tour-cta inline-flex items-center justify-center rounded-full bg-black px-6 py-2.5 text-[13px] font-medium text-white no-underline hover:bg-slate-800 transition-colors">
										Start a product tour
									</a>
								</div>
								<p class="mt-3 mb-0 text-[11px] text-slate-400">
									Explore with sample data. No account setup required.
								</p>
							</div>
						</div>
					</div>

					<!-- Floating Avatar Left -->
					<div class="hidden md:block z-30 absolute top-[28%] -left-8 lg:-left-11 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
						<?php if ( ! empty( $atts['avatar_left'] ) && filter_var( $atts['avatar_left'], FILTER_VALIDATE_URL ) ) : ?>
							<img src="<?php echo esc_url( $atts['avatar_left'] ); ?>" alt="" class="cmg-mt-avatar-img w-full h-full object-cover rounded-full" />
						<?php else : ?>
							<?php echo cmg_mt_avatar_svg( '#fde68a', '#f59e0b', '#e6b89c', '#5c3a21', '#1e3a8a', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#3b82f6] text-white shadow ring-2 ring-[#071238]">
							<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M3 12h2V8H3v4zm4 0h2V4H7v8zm4 0h2V6h-2v6z"/></svg>
						</span>
					</div>

					<!-- Floating Avatar Top-Right -->
					<div class="hidden md:block z-30 absolute top-2 -right-8 lg:-right-10 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
						<?php if ( ! empty( $atts['avatar_top_right'] ) && filter_var( $atts['avatar_top_right'], FILTER_VALIDATE_URL ) ) : ?>
							<img src="<?php echo esc_url( $atts['avatar_top_right'] ); ?>" alt="" class="cmg-mt-avatar-img w-full h-full object-cover rounded-full" />
						<?php else : ?>
							<?php echo cmg_mt_avatar_svg( '#c7d2fe', '#6366f1', '#8d5524', '#1f1b24', '#0f172a', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-slate-700 text-white shadow ring-2 ring-[#071238]">
							<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1.5l1.5 3.6L13 6.6l-3.5 1.5L8 11.7 6.5 8.1 3 6.6l3.5-1.5L8 1.5z"/></svg>
						</span>
					</div>

					<!-- Floating Avatar Bottom-Right -->
					<div class="hidden md:block z-30 absolute -bottom-6 right-16 lg:right-28 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
						<?php if ( ! empty( $atts['avatar_bot_right'] ) && filter_var( $atts['avatar_bot_right'], FILTER_VALIDATE_URL ) ) : ?>
							<img src="<?php echo esc_url( $atts['avatar_bot_right'] ); ?>" alt="" class="cmg-mt-avatar-img w-full h-full object-cover rounded-full" />
						<?php else : ?>
							<?php echo cmg_mt_avatar_svg( '#d1fae5', '#34d399', '#f1c27d', '#3e2723', '#1e293b', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<?php endif; ?>
						<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-slate-700 text-white shadow ring-2 ring-[#071238]">
							<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><circle cx="4.5" cy="8" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="11.5" cy="8" r="1.2"/></svg>
						</span>
					</div>
				<?php endif; ?>
			</div>

			<!-- Features Subheading & 3-Column Unified Card Grid -->
			<div class="mt-10 sm:mt-12 lg:mt-14 w-full">
				<p class="mb-4 sm:mb-5 text-[17px] sm:text-[20px] font-semibold text-white">
					<?php echo esc_html( $atts['features_heading'] ); ?>
				</p>

				<div class="grid grid-cols-1 md:grid-cols-3 rounded-2xl border border-solid border-white/20 bg-transparent overflow-hidden">
					<?php foreach ( $features as $feature ) : ?>
						<div class="p-6 sm:p-8 flex flex-col gap-6 sm:gap-8 border-0 border-t md:border-t-0 md:border-l first:border-t-0 md:first:border-l-0 border-solid border-white/15">
							<div>
								<?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p class="m-0 text-[15px] sm:text-[16px] font-normal leading-relaxed text-white/90">
								<?php echo esc_html( $feature['text'] ); ?>
							</p>
						</div>
					<?php endforeach; ?>
				</div>
			</div>

		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_marketing_truth', 'cmg_marketing_truth_shortcode' );
