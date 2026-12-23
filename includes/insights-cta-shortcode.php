<?php
/**
 * CMGalaxy Insights + AI CTA Section Shortcode: [cmg_insights_cta]
 * Pure Tailwind CSS + WordPress latest blog posts query.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render [cmg_insights_cta] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_insights_cta_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'heading'        => 'Discover the latest insights and articles',
			'subtitle'       => 'Dive into our blog for industry insights, tips, and news. Stay informed and inspired with our latest articles and updates.',
			'blog_link_text' => 'See all Blogs',
			'blog_url'       => home_url( '/blog/' ),
			'posts'          => 3,
			'category'       => '',
			'cta_heading'    => 'Supercharge Your Marketing with AI',
			'cta_subtitle'   => 'Get instant insights, performance fixes, and campaign-ready recommendations—powered by Lex.',
			'primary_text'   => 'Start my marketing audit',
			'primary_url'    => '#',
			'secondary_text' => 'Start free trial',
			'secondary_url'  => '#',
			'image'          => '',
		),
		$atts,
		'cmg_insights_cta'
	);

	$query_args = array(
		'post_type'           => 'post',
		'post_status'         => 'publish',
		'posts_per_page'      => max( 1, absint( $atts['posts'] ) ),
		'ignore_sticky_posts' => true,
	);
	if ( ! empty( $atts['category'] ) ) {
		$query_args['category_name'] = sanitize_text_field( $atts['category'] );
	}

	$blog_query = new WP_Query( $query_args );

	ob_start();
	?>
	<section class="w-full py-16 md:py-24 px-4 md:px-8" style="background: linear-gradient(180deg, #ffffff 0%, #f1f7ff 38%, #e4f0ff 72%, #ffffff 100%);">
		<div class="max-w-6xl mx-auto">
			<!-- Insights Header -->
			<div class="text-center max-w-2xl mx-auto mb-10 md:mb-12">
				<h2 class="text-3xl md:text-5xl font-medium text-slate-900 tracking-tight mb-4">
					<?php echo esc_html( $atts['heading'] ); ?>
				</h2>
				<p class="text-sm md:text-base text-slate-600 leading-relaxed mb-5">
					<?php echo esc_html( $atts['subtitle'] ); ?>
				</p>
				<a href="<?php echo esc_url( $atts['blog_url'] ); ?>"
				   class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-900 no-underline hover:text-blue-600 transition-colors">
					<span><?php echo esc_html( $atts['blog_link_text'] ); ?></span>
					<span aria-hidden="true">&#8599;</span>
				</a>
			</div>

			<!-- 3-Column Blog Cards -->
			<div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-6 mb-10 md:mb-14">
				<?php if ( $blog_query->have_posts() ) : ?>
					<?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
						<a href="<?php the_permalink(); ?>"
						   class="group relative bg-white rounded-2xl p-6 md:p-7 min-h-[220px] flex flex-col justify-between no-underline border border-slate-100 shadow-sm hover:shadow-md transition-all duration-300">
							<div>
								<div class="text-xs font-semibold tracking-wider uppercase text-slate-500">BLOG</div>
								<div class="text-xs text-slate-400 uppercase mt-1">
									<?php echo esc_html( strtoupper( get_the_date( 'F j, Y' ) ) ); ?>
								</div>
							</div>
							<h3 class="text-base md:text-lg font-medium text-slate-900 leading-snug mt-10 mb-0 pr-8">
								<?php the_title(); ?>
							</h3>
							<span class="w-9 h-9 rounded-full bg-blue-500 text-white flex items-center justify-center absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-opacity duration-200 shadow-sm"
								  aria-hidden="true">&#8599;</span>
						</a>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>

			<!-- Dark AI CTA Banner -->
			<div class="relative rounded-3xl overflow-hidden pt-12 md:pt-16 px-6 md:px-12 pb-0 text-center"
				 style="background: radial-gradient(80% 90% at 50% 105%, rgba(56, 189, 248, 0.55) 0%, rgba(59, 130, 246, 0.35) 35%, rgba(15, 23, 42, 0.96) 72%), linear-gradient(180deg, #1b1f2a 0%, #111827 100%);">
				<div class="relative z-10 max-w-2xl mx-auto">
					<h2 class="text-3xl md:text-5xl font-medium text-white tracking-tight mb-3">
						<?php echo esc_html( $atts['cta_heading'] ); ?>
					</h2>
					<p class="text-sm md:text-base text-slate-300 leading-relaxed mb-7">
						<?php echo esc_html( $atts['cta_subtitle'] ); ?>
					</p>

					<div class="flex flex-wrap items-center justify-center gap-3 mb-6">
						<?php if ( ! empty( $atts['primary_text'] ) ) : ?>
							<a href="<?php echo esc_url( $atts['primary_url'] ); ?>"
							   class="px-6 py-3 rounded-full bg-white text-slate-900 text-sm font-medium no-underline hover:bg-slate-100 transition-colors">
								<?php echo esc_html( $atts['primary_text'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $atts['secondary_text'] ) ) : ?>
							<a href="<?php echo esc_url( $atts['secondary_url'] ); ?>"
							   class="px-6 py-3 rounded-full text-white text-sm font-medium no-underline hover:bg-white/10 transition-colors"
							   style="border: 1px solid rgba(255, 255, 255, 0.45);">
								<?php echo esc_html( $atts['secondary_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

					<div class="flex flex-wrap items-center justify-center gap-5 text-xs text-slate-300 mb-8 md:mb-10">
						<span class="inline-flex items-center gap-1.5">
							<span class="w-4 h-4 rounded-full bg-white/20 text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
							Free marketing audit
						</span>
						<span class="inline-flex items-center gap-1.5">
							<span class="w-4 h-4 rounded-full bg-white/20 text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
							No credit card required
						</span>
						<span class="inline-flex items-center gap-1.5">
							<span class="w-4 h-4 rounded-full bg-white/20 text-white inline-flex items-center justify-center text-[10px]">&#10003;</span>
							Secure data connections
						</span>
					</div>
				</div>

				<?php if ( ! empty( $atts['image'] ) ) : ?>
					<div class="relative z-10 max-w-4xl mx-auto">
						<img src="<?php echo esc_url( $atts['image'] ); ?>"
							 alt="<?php echo esc_attr( $atts['cta_heading'] ); ?>"
							 class="w-full h-auto rounded-t-2xl shadow-2xl block mx-auto" />
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_insights_cta', 'cmg_insights_cta_shortcode' );
