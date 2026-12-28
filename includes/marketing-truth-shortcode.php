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
 * Render [cmg_marketing_truth] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_marketing_truth_shortcode( $atts ) {
	$default_img = 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2026/svg/welcom-screen.svg';

	$atts = shortcode_atts(
		array(
			'rating'             => '5.0',
			'rating_label'       => 'Rated By Users',
			'title_before'       => 'CMGalaxy: Your Single Source of',
			'title_highlight'    => 'Marketing',
			'title_after'        => 'Truth',
			'subtitle'           => 'The platform performance marketers love. Improve ROAS by 20% with accuracy, first-party data (cookie-loss resilient), automated reports and AI powered recommendations.',
			'image'              => $default_img,
			'image_alt'          => 'CMGalaxy Dashboard and Lex AI Assistant',
			'features_heading'   => 'Simple to set up. Impossible to go back from.',
			'feature_1_text'     => 'See the whole picture, not just the last click. Every touchpoint, from first click to final sale, unified into one clear customer journey.',
			'feature_2_text'     => 'Know what to scale. Reach who matters. See exactly which creative earned the sale, and deliver the right message to the right customer.',
			'feature_3_text'     => 'Know who to target. Know what to do next. Real customers, grouped by real behavior. Every next move backed by data, not a hunch.',
		),
		$atts,
		'cmg_marketing_truth'
	);

	$image_url = trim( (string) $atts['image'] );
	if ( '' === $image_url || false === filter_var( $image_url, FILTER_VALIDATE_URL ) ) {
		$image_url = $default_img;
	}

	$features = array(
		array(
			'text' => $atts['feature_1_text'],
			'icon' => '<svg class="w-7 h-7 text-white/90 shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4h9l5 5v13a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M17 4v5h5"/><path d="M10.5 14h7l-2.6 3.1v2.6l-1.8.9v-3.5L10.5 14z"/></svg>',
		),
		array(
			'text' => $atts['feature_2_text'],
			'icon' => '<svg class="w-7 h-7 text-white/90 shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h8l-2.8 3.6v2.8l-2.4 1.2V9.6L10 6z"/><rect x="5" y="4" width="18" height="20" rx="2.5"/><path d="M9.5 17.5h9M9.5 20.5h6"/></svg>',
		),
		array(
			'text' => $atts['feature_3_text'],
			'icon' => '<svg class="w-7 h-7 text-white/90 shrink-0" viewBox="0 0 28 28" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M8 4h9l5 5v13a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z"/><path d="M17 4v5h5"/><path d="M10 13.5h8l-3 3.4v2.6l-2 1v-3.6l-3-3.4z"/></svg>',
		),
	);

	ob_start();
	?>
	<style>
		.cmg-mt-section {
			background:
				radial-gradient(65% 55% at 15% 88%, rgba(29, 78, 216, 0.55) 0%, rgba(15, 38, 122, 0) 70%),
				radial-gradient(55% 45% at 88% 12%, rgba(30, 64, 175, 0.35) 0%, rgba(10, 22, 70, 0) 70%),
				linear-gradient(180deg, #060b22 0%, #09133a 48%, #0f2573 100%);
			font-family: 'Onest', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
		}
	</style>

	<section class="cmg-mt-section relative w-full overflow-hidden py-14 sm:py-16 lg:py-24 px-4 sm:px-6 lg:px-8 text-white">
		<div class="mx-auto w-full max-w-5xl">

			<!-- Top Rating Pill -->
			<div class="flex justify-center mb-5 sm:mb-6">
				<div class="inline-flex items-center gap-2.5 rounded-full border border-white/15 bg-white/5 px-3.5 py-1.5 backdrop-blur-sm">
					<div class="flex items-center -space-x-2">
						<span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-indigo-500 text-[10px] font-semibold text-white ring-2 ring-[#0b1538]">A</span>
						<span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-sky-500 text-[10px] font-semibold text-white ring-2 ring-[#0b1538]">M</span>
						<span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500 text-[10px] font-semibold text-white ring-2 ring-[#0b1538]">R</span>
						<span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-violet-500 text-[10px] font-semibold text-white ring-2 ring-[#0b1538]">S</span>
					</div>
					<div class="flex items-center gap-1.5 text-xs sm:text-sm text-white/90">
						<svg class="h-3.5 w-3.5 text-amber-400 shrink-0" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
							<path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
						</svg>
						<span class="font-semibold text-white"><?php echo esc_html( $atts['rating'] ); ?></span>
						<span class="text-slate-300"><?php echo esc_html( $atts['rating_label'] ); ?></span>
					</div>
				</div>
			</div>

			<!-- Heading & Subtitle -->
			<div class="mx-auto max-w-4xl text-center">
				<h2 class="m-0 text-3xl sm:text-4xl lg:text-5xl font-semibold tracking-tight leading-tight text-white">
					<?php echo esc_html( $atts['title_before'] ); ?>
					<span class="bg-gradient-to-r from-[#4b8bff] via-[#38bdf8] to-[#34d399] bg-clip-text text-transparent">
						<?php echo esc_html( $atts['title_highlight'] ); ?>
					</span>
					<?php echo esc_html( $atts['title_after'] ); ?>
				</h2>
				<p class="mx-auto mt-4 max-w-3xl text-sm sm:text-base lg:text-lg leading-relaxed text-slate-300">
					<?php echo esc_html( $atts['subtitle'] ); ?>
				</p>
			</div>

			<!-- Dashboard Mockup (Image from cmg_insights_cta) -->
			<div class="relative mx-auto mt-10 sm:mt-12 lg:mt-14 w-full max-w-5xl">
				<img
					src="<?php echo esc_url( $image_url ); ?>"
					alt="<?php echo esc_attr( $atts['image_alt'] ); ?>"
					class="block w-full h-auto rounded-xl sm:rounded-2xl shadow-2xl"
					loading="lazy"
					decoding="async"
				/>

				<!-- Floating Badge Left -->
				<div class="hidden md:flex items-center justify-center absolute top-[26%] -left-5 w-12 h-12 rounded-full bg-gradient-to-br from-rose-400 to-amber-300 text-slate-950 font-bold text-xs shadow-lg ring-2 ring-white/25" aria-hidden="true">
					<span>EK</span>
					<span class="absolute -bottom-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-indigo-600 text-white ring-2 ring-[#0b1538]">
						<svg class="w-3 h-3" viewBox="0 0 16 16" fill="currentColor"><path d="M2 12h2V7H2v5zm5 0h2V4H7v8zm5 0h2V9h-2v3z"/></svg>
					</span>
				</div>

				<!-- Floating Badge Top-Right -->
				<div class="hidden md:flex items-center justify-center absolute -top-4 -right-4 w-12 h-12 rounded-full bg-gradient-to-br from-sky-400 to-indigo-500 text-white font-bold text-xs shadow-lg ring-2 ring-white/25" aria-hidden="true">
					<span>JD</span>
					<span class="absolute -bottom-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-slate-800 text-emerald-400 ring-2 ring-[#0b1538]">
						<svg class="w-3 h-3" viewBox="0 0 16 16" fill="currentColor"><path d="M8 1l1.8 4.2L14 7l-4.2 1.8L8 13l-1.8-4.2L2 7l4.2-1.8L8 1z"/></svg>
					</span>
				</div>

				<!-- Floating Badge Bottom-Right -->
				<div class="hidden md:flex items-center justify-center absolute -bottom-4 right-20 lg:right-28 w-12 h-12 rounded-full bg-gradient-to-br from-emerald-400 to-cyan-500 text-slate-950 font-bold text-xs shadow-lg ring-2 ring-white/25" aria-hidden="true">
					<span>SR</span>
					<span class="absolute -bottom-1 -right-1 flex h-5 w-5 items-center justify-center rounded-full bg-slate-700 text-white ring-2 ring-[#0b1538]">
						<svg class="w-3 h-3" viewBox="0 0 16 16" fill="currentColor"><circle cx="4.5" cy="8" r="1.2"/><circle cx="8" cy="8" r="1.2"/><circle cx="11.5" cy="8" r="1.2"/></svg>
					</span>
				</div>
			</div>

			<!-- Features Subheading & 3-Column Unified Card Grid -->
			<div class="mt-10 sm:mt-12 lg:mt-14">
				<p class="mb-4 sm:mb-5 text-base sm:text-lg font-medium text-white">
					<?php echo esc_html( $atts['features_heading'] ); ?>
				</p>

				<div class="grid grid-cols-1 md:grid-cols-3 rounded-2xl border border-white/15 bg-white/5 backdrop-blur-sm divide-y md:divide-y-0 md:divide-x divide-white/15 overflow-hidden">
					<?php foreach ( $features as $feature ) : ?>
						<div class="p-6 sm:p-7 lg:p-8 flex flex-col gap-5">
							<div>
								<?php echo $feature['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<p class="m-0 text-sm sm:text-[15px] leading-relaxed text-slate-200">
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
