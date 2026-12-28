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
	$default_img = 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2026/svg/welcom-screen.svg';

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
			'avatar_left'      => '',
			'avatar_top_right' => '',
			'avatar_bot_right' => '',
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

	$features = array(
		array(
			'text' => $atts['feature_1_text'],
			'icon' => '<svg class="w-8 h-8 text-white shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.5h8.5l-3.1 3.7v3l-2.3 1.1v-4.1L5.5 7.5z"/><path d="M14.5 7.5H19a3 3 0 0 1 3 3v8.5a3 3 0 0 1-3 3H10a3 3 0 0 1-3-3v-1.5"/><path d="M11.5 14.5h6M11.5 18h4.5"/></svg>',
		),
		array(
			'text' => $atts['feature_2_text'],
			'icon' => '<svg class="w-8 h-8 text-white shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.5h8.5l-3.1 3.7v3l-2.3 1.1v-4.1L5.5 7.5z"/><path d="M14.5 7.5H19a3 3 0 0 1 3 3v8.5a3 3 0 0 1-3 3H10a3 3 0 0 1-3-3v-1.5"/><path d="M11.5 14.5h6M11.5 18h4.5"/></svg>',
		),
		array(
			'text' => $atts['feature_3_text'],
			'icon' => '<svg class="w-8 h-8 text-white shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5.5 7.5h8.5l-3.1 3.7v3l-2.3 1.1v-4.1L5.5 7.5z"/><path d="M14.5 7.5H19a3 3 0 0 1 3 3v8.5a3 3 0 0 1-3 3H10a3 3 0 0 1-3-3v-1.5"/><path d="M11.5 14.5h6M11.5 18h4.5"/></svg>',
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
			font-family: 'Onest', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}
		.cmg-mt-gradient {
			background: linear-gradient(90deg, #4b8bff 0%, #38bdf8 50%, #34d399 100%);
			-webkit-background-clip: text;
			background-clip: text;
			-webkit-text-fill-color: transparent;
			color: transparent;
			display: inline-block;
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
			aspect-ratio: 1053 / 395;
			pointer-events: none;
		}
	</style>

	<section class="cmg-mt-section relative w-full overflow-hidden py-14 sm:py-16 lg:py-24 text-white">
		<div class="mx-auto w-full px-[6%] box-border">

			<!-- Top Rating Pill -->
			<div class="flex justify-center mb-5 sm:mb-6">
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
				<h2 class="m-0 text-[26px] sm:text-4xl lg:text-[42px] xl:text-[46px] font-semibold tracking-tight leading-[1.18] text-white">
					<?php echo esc_html( $atts['title_before'] ); ?>
					<span class="cmg-mt-gradient">
						<?php echo esc_html( $atts['title_highlight'] ); ?>
					</span>
					<?php echo esc_html( $atts['title_after'] ); ?>
				</h2>
				<p class="mx-auto mt-3.5 sm:mt-4 max-w-2xl text-sm sm:text-base lg:text-[17px] leading-relaxed text-slate-300">
					<?php echo esc_html( $atts['subtitle'] ); ?>
				</p>
			</div>

			<!-- Dashboard Mockup (Image from cmg_insights_cta) -->
			<div class="relative mt-8 sm:mt-10 lg:mt-12 w-full">
				<div class="cmg-mt-obj-frame rounded-b-2xl">
					<?php if ( $is_svg ) : ?>
						<object type="image/svg+xml"
								data="<?php echo esc_url( $image_url ); ?>"
								aria-label="<?php echo esc_attr( $atts['image_alt'] ); ?>"></object>
					<?php else : ?>
						<img src="<?php echo esc_url( $image_url ); ?>"
							 alt="<?php echo esc_attr( $atts['image_alt'] ); ?>"
							 class="rounded-xl sm:rounded-2xl shadow-2xl"
							 loading="lazy"
							 decoding="async" />
					<?php endif; ?>
				</div>

				<!-- Floating Avatar Left -->
				<div class="hidden md:block absolute top-[28%] -left-5 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
					<?php if ( ! empty( $atts['avatar_left'] ) && filter_var( $atts['avatar_left'], FILTER_VALIDATE_URL ) ) : ?>
						<img src="<?php echo esc_url( $atts['avatar_left'] ); ?>" alt="" class="w-full h-full object-cover rounded-full" />
					<?php else : ?>
						<?php echo cmg_mt_avatar_svg( '#fde68a', '#f59e0b', '#e6b89c', '#5c3a21', '#1e3a8a', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-[#3b82f6] text-white shadow ring-2 ring-[#071238]">
						<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M3 12h2V8H3v4zm4 0h2V4H7v8zm4 0h2V6h-2v6z"/></svg>
					</span>
				</div>

				<!-- Floating Avatar Top-Right -->
				<div class="hidden md:block absolute top-1 -right-4 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
					<?php if ( ! empty( $atts['avatar_top_right'] ) && filter_var( $atts['avatar_top_right'], FILTER_VALIDATE_URL ) ) : ?>
						<img src="<?php echo esc_url( $atts['avatar_top_right'] ); ?>" alt="" class="w-full h-full object-cover rounded-full" />
					<?php else : ?>
						<?php echo cmg_mt_avatar_svg( '#c7d2fe', '#6366f1', '#8d5524', '#1f1b24', '#0f172a', false ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-slate-700 text-white shadow ring-2 ring-[#071238]">
						<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1.5l1.5 3.6L13 6.6l-3.5 1.5L8 11.7 6.5 8.1 3 6.6l3.5-1.5L8 1.5z"/></svg>
					</span>
				</div>

				<!-- Floating Avatar Bottom-Right -->
				<div class="hidden md:block absolute -bottom-5 right-24 lg:right-40 w-12 h-12 rounded-full shadow-lg ring-2 ring-white/25 bg-[#0f1f5c]" aria-hidden="true">
					<?php if ( ! empty( $atts['avatar_bot_right'] ) && filter_var( $atts['avatar_bot_right'], FILTER_VALIDATE_URL ) ) : ?>
						<img src="<?php echo esc_url( $atts['avatar_bot_right'] ); ?>" alt="" class="w-full h-full object-cover rounded-full" />
					<?php else : ?>
						<?php echo cmg_mt_avatar_svg( '#d1fae5', '#34d399', '#f1c27d', '#3e2723', '#1e293b', true ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php endif; ?>
					<span class="absolute -bottom-1 -right-1 flex h-6 w-6 items-center justify-center rounded-full bg-slate-700 text-white shadow ring-2 ring-[#071238]">
						<svg class="w-3.5 h-3.5" viewBox="0 0 16 16" fill="currentColor"><circle cx="4.5" cy="8" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="11.5" cy="8" r="1.2"/></svg>
					</span>
				</div>
			</div>

			<!-- Features Subheading & 3-Column Unified Card Grid -->
			<div class="mt-10 sm:mt-12 lg:mt-14 w-full">
				<p class="mb-4 sm:mb-5 text-base sm:text-lg font-medium text-white">
					<?php echo esc_html( $atts['features_heading'] ); ?>
				</p>

				<div class="grid grid-cols-1 md:grid-cols-3 rounded-2xl border border-solid border-white/20 bg-transparent overflow-hidden">
					<?php foreach ( $features as $feature ) : ?>
						<div class="p-6 sm:p-8 flex flex-col gap-6 sm:gap-8 border-0 border-t md:border-t-0 md:border-l first:border-t-0 md:first:border-l-0 border-solid border-white/15">
							<div>
								<?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p class="m-0 text-sm sm:text-[15px] leading-relaxed text-white/90">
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
