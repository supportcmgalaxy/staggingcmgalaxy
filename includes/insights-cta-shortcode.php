<?php
/**
 * CMGalaxy Insights + AI CTA Section Shortcode: [cmg_insights_cta]
 * Self-contained responsive layout + WordPress latest blog posts query.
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
			'image'          => 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2026/svg/welcom-screen.svg',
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
	$default_img = 'https://y9xt93xns6.onrocket.site/wp-content/uploads/2026/svg/welcom-screen.svg';
	$image_url   = trim( (string) $atts['image'] );
	if ( '' === $image_url || false !== strpos( $image_url, 'YOUR_' ) ) {
		$image_url = $default_img;
	}
	$has_image = ( false !== filter_var( $image_url, FILTER_VALIDATE_URL ) );

	if ( function_exists( 'cmg_se_enqueue_scripts' ) ) {
		cmg_se_enqueue_scripts();
	}

	ob_start();
	?>
	<style>
		.cmg-ic-section {
			width: 100%;
			padding: 72px 24px 88px;
			box-sizing: border-box;
			overflow-x: clip;
			background: linear-gradient(180deg, #ffffff 0%, #f1f7ff 38%, #e4f0ff 72%, #ffffff 100%);
			font-family: 'Onest', sans-serif;
		}
		.cmg-ic-container {
			/* max-width: 1140px; */
			margin: 0 auto;
			padding: 0 6%;
			box-sizing: border-box;
		}
		.cmg-ic-header {
			text-align: center;
			max-width: 660px;
			margin: 0 auto 44px;
		}
		.cmg-ic-header h2 {
			font-size: clamp(30px, 4vw, 44px);
			font-weight: 500;
			line-height: 1.18;
			letter-spacing: -0.02em;
			color: #0f172a;
			margin: 0 0 14px;
		}
		.cmg-ic-header p {
			font-size: 15px;
			line-height: 1.6;
			color: #475569;
			margin: 0 auto 20px;
			max-width: 520px;
		}
		.cmg-ic-all-link {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			font-size: 14px;
			font-weight: 500;
			color: #0f172a !important;
			text-decoration: none !important;
		}
		.cmg-ic-all-link:hover {
			color: #2563eb !important;
		}
		.cmg-ic-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 22px;
			margin-bottom: 48px;
		}
		.cmg-ic-card {
			position: relative;
			background: #ffffff;
			border-radius: 18px;
			padding: 26px 26px 28px;
			min-height: 289px;
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			text-decoration: none !important;
			border: none;
			box-shadow: none;
			box-sizing: border-box;
			transition: transform 0.25s ease;
		}
		.cmg-ic-card:hover {
			transform: translateY(-3px);
			box-shadow: none;
		}
		.cmg-ic-card-type {
			font-size: 11px;
			font-weight: 600;
			letter-spacing: 0.06em;
			text-transform: uppercase;
			color: #475569;
		}
		.cmg-ic-card-date {
			font-size: 11px;
			font-weight: 400;
			letter-spacing: 0.04em;
			text-transform: uppercase;
			color: #94a3b8;
			margin-top: 4px;
		}
		.cmg-ic-card-title {
			font-size: 18px;
			font-weight: 500;
			line-height: 1.4;
			color: #0f172a;
			margin: 36px 0 0;
			padding-right: 64px;
		}
		.cmg-ic-card-notch {
			position: absolute;
			right: 0;
			bottom: 0;
			width: 66px;
			height: 66px;
			background: #e9f2ff;
			border-top-left-radius: 26px;
			display: flex;
			align-items: flex-end;
			justify-content: flex-end;
			padding: 6px;
			box-sizing: border-box;
			opacity: 0;
			transform: scale(0.85);
			transform-origin: bottom right;
			pointer-events: none;
			transition: opacity 0.32s cubic-bezier(0.22, 1, 0.36, 1), transform 0.35s cubic-bezier(0.22, 1, 0.36, 1);
		}
		.cmg-ic-card-notch::before,
		.cmg-ic-card-notch::after {
			content: "";
			position: absolute;
			width: 18px;
			height: 18px;
			background: radial-gradient(circle at 0 0, transparent 18px, #e9f2ff 18.5px);
			pointer-events: none;
		}
		.cmg-ic-card-notch::before {
			left: -18px;
			bottom: 0;
		}
		.cmg-ic-card-notch::after {
			right: 0;
			top: -18px;
		}
		.cmg-ic-card-arrow {
			width: 46px;
			height: 46px;
			border-radius: 9999px;
			background: #1682ff;
			color: #ffffff;
			display: flex;
			align-items: center;
			justify-content: center;
			font-size: 17px;
			box-shadow: none;
			transform: scale(0.75) translate(4px, 4px);
			transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), background 0.25s ease;
		}
		.cmg-ic-card:hover .cmg-ic-card-notch {
			opacity: 1;
			transform: scale(1);
		}
		.cmg-ic-card:hover .cmg-ic-card-arrow {
			transform: scale(1) translate(0, 0);
			background: #0d6efd;
		}
		.cmg-ic-cta-box {
			position: relative;
			border-radius: 24px;
			padding: 64px 32px <?php echo $has_image ? '0px' : '64px'; ?>;
			text-align: center;
			background: transparent;
		}
		.cmg-ic-cta-bg {
			position: absolute;
			inset: 0;
			z-index: 0;
			border-radius: 24px;
			pointer-events: none;
			will-change: transform;
			transform: translateZ(0);
			background: radial-gradient(80% 90% at 50% 105%, rgba(56, 189, 248, 0.55) 0%, rgba(59, 130, 246, 0.35) 35%, rgba(15, 23, 42, 0.96) 72%), linear-gradient(180deg, #1b1f2a 0%, #111827 100%);
		}
		.cmg-ic-cta-inner {
			position: relative;
			z-index: 2;
			max-width: 820px;
			margin: 0 auto;
		}
		.cmg-ic-cta-box h2 {
			font-size: clamp(28px, 4vw, 44px);
			font-weight: 500;
			line-height: 1.18;
			letter-spacing: -0.02em;
			color: #ffffff !important;
			margin: 0 0 12px;
		}
		.cmg-ic-cta-box p {
			font-size: 15px;
			line-height: 1.55;
			color: #cbd5e1 !important;
			margin: 0 0 28px;
		}
		.cmg-ic-cta-actions {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: center;
			gap: 12px;
			margin-bottom: 22px;
		}
		.cmg-ic-btn-primary {
			display: inline-block;
			padding: 12px 26px;
			border-radius: 9999px;
			background: #ffffff !important;
			color: #0f172a !important;
			font-size: 14px;
			font-weight: 500;
			text-decoration: none !important;
			transition: background 0.2s ease;
		}
		.cmg-ic-btn-primary:hover {
			background: #f1f5f9 !important;
		}
		.cmg-ic-btn-secondary {
			display: inline-block;
			padding: 12px 26px;
			border-radius: 9999px;
			background: transparent !important;
			color: #ffffff !important;
			border: 1px solid rgba(255, 255, 255, 0.45);
			font-size: 14px;
			font-weight: 500;
			text-decoration: none !important;
			transition: background 0.2s ease;
		}
		.cmg-ic-btn-secondary:hover {
			background: rgba(255, 255, 255, 0.1) !important;
		}
		.cmg-ic-cta-checks {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: center;
			gap: 20px;
			font-size: 12px;
			color: #e2e8f0 !important;
			margin-bottom: <?php echo $has_image ? '36px' : '0px'; ?>;
		}
		.cmg-ic-check-item {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			color: #e2e8f0 !important;
		}
		.cmg-ic-check-dot {
			width: 16px;
			height: 16px;
			border-radius: 9999px;
			background: rgba(255, 255, 255, 0.18);
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 10px;
		}
		.cmg-ic-cta-img-wrap {
			position: relative;
			z-index: 2;
			max-width: 920px;
			margin: 0 auto;
		}
		.cmg-ic-cta-img-wrap img {
			width: 100%;
			height: auto;
			border-radius: 16px 16px 0 0;
			display: block;
			box-shadow: 0 20px 50px rgba(0, 0, 0, 0.35);
		}
		.cmg-ic-mobile-nav {
			display: none;
		}
		.cmg-ic-nav-btn {
			width: 40px;
			height: 40px;
			border-radius: 9999px;
			border: none;
			background: #1682ff;
			color: #ffffff;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 16px;
			cursor: pointer;
			transition: background 0.2s ease, opacity 0.2s ease;
		}
		.cmg-ic-nav-btn:disabled {
			background: #d5dee8;
			color: #64748b;
			cursor: default;
		}
		@media (max-width: 900px) {
			.cmg-ic-container {
				padding: 0 16px;
			}
			.cmg-ic-grid {
				display: flex;
				flex-wrap: nowrap;
				overflow-x: auto;
				scroll-snap-type: x mandatory;
				-webkit-overflow-scrolling: touch;
				gap: 12px;
				margin: 0 -16px 18px;
				padding: 0 16px;
				scrollbar-width: none;
			}
			.cmg-ic-grid::-webkit-scrollbar {
				display: none;
			}
			.cmg-ic-card {
				flex: 0 0 calc(100% - 20px);
				scroll-snap-align: center;
				padding: 22px 16px 24px;
			}
			.cmg-ic-card-title {
				padding-right: 48px;
			}
			.cmg-ic-card-notch {
				opacity: 1;
				transform: scale(1);
			}
			.cmg-ic-card-arrow {
				transform: scale(1) translate(0, 0);
				border-radius: 9999px;
			}
			.cmg-ic-mobile-nav {
				display: flex;
				align-items: center;
				justify-content: flex-end;
				gap: 10px;
				margin-bottom: 32px;
			}
		}
		@media (max-width: 767px) {
			.cmg-ic-section {
				padding: 36px 0 24px;
			}
		}
	</style>

	<section class="cmg-ic-section">
		<div class="cmg-ic-container">
			<div class="cmg-ic-header">
				<h2><?php echo esc_html( $atts['heading'] ); ?></h2>
				<p><?php echo esc_html( $atts['subtitle'] ); ?></p>
				<a href="<?php echo esc_url( $atts['blog_url'] ); ?>" class="cmg-ic-all-link">
					<span><?php echo esc_html( $atts['blog_link_text'] ); ?></span>
					<span aria-hidden="true">&#8599;</span>
				</a>
			</div>

			<div class="cmg-ic-grid" data-cmg-ic-slider>
				<?php if ( $blog_query->have_posts() ) : ?>
					<?php while ( $blog_query->have_posts() ) : $blog_query->the_post(); ?>
						<a href="<?php the_permalink(); ?>" class="cmg-ic-card">
							<div>
								<div class="cmg-ic-card-type">BLOG</div>
								<div class="cmg-ic-card-date"><?php echo esc_html( strtoupper( get_the_date( 'F j, Y' ) ) ); ?></div>
							</div>
							<h3 class="cmg-ic-card-title"><?php the_title(); ?></h3>
							<span class="cmg-ic-card-notch" aria-hidden="true">
								<span class="cmg-ic-card-arrow">&#8599;</span>
							</span>
						</a>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php endif; ?>
			</div>

			<div class="cmg-ic-mobile-nav" data-cmg-ic-nav>
				<button type="button" class="cmg-ic-nav-btn" data-cmg-ic-prev aria-label="Previous article" disabled>&#8592;</button>
				<button type="button" class="cmg-ic-nav-btn" data-cmg-ic-next aria-label="Next article">&#8594;</button>
			</div>

			<div class="cmg-ic-cta-box cmg-scroll-expand">
				<div class="cmg-ic-cta-bg" aria-hidden="true"></div>
				<div class="cmg-ic-cta-inner">
					<h2><?php echo esc_html( $atts['cta_heading'] ); ?></h2>
					<p><?php echo esc_html( $atts['cta_subtitle'] ); ?></p>

					<div class="cmg-ic-cta-actions">
						<?php if ( ! empty( $atts['primary_text'] ) ) : ?>
							<a href="<?php echo esc_url( $atts['primary_url'] ); ?>" class="cmg-ic-btn-primary">
								<?php echo esc_html( $atts['primary_text'] ); ?>
							</a>
						<?php endif; ?>
						<?php if ( ! empty( $atts['secondary_text'] ) ) : ?>
							<a href="<?php echo esc_url( $atts['secondary_url'] ); ?>" class="cmg-ic-btn-secondary">
								<?php echo esc_html( $atts['secondary_text'] ); ?>
							</a>
						<?php endif; ?>
					</div>

					<div class="cmg-ic-cta-checks">
						<span class="cmg-ic-check-item">
							<span class="cmg-ic-check-dot">&#10003;</span>
							Free marketing audit
						</span>
						<span class="cmg-ic-check-item">
							<span class="cmg-ic-check-dot">&#10003;</span>
							No credit card required
						</span>
						<span class="cmg-ic-check-item">
							<span class="cmg-ic-check-dot">&#10003;</span>
							Secure data connections
						</span>
					</div>
				</div>

				<?php if ( $has_image ) : ?>
					<div class="cmg-ic-cta-img-wrap">
						<?php if ( preg_match( '/\.svg(\?.*)?$/i', $image_url ) ) : ?>
							<?php $ic_obj_aspect = ( $image_url === $default_img ) ? 'aspect-ratio:1053/395;' : 'height:auto;'; ?>
							<object type="image/svg+xml"
									data-cmg-src="<?php echo esc_url( $image_url ); ?>"
									aria-label="<?php echo esc_attr( $atts['cta_heading'] ); ?>"
									style="width:100%;<?php echo esc_attr( $ic_obj_aspect ); ?>display:block;pointer-events:none;border-radius:16px 16px 0 0;"></object>
						<?php else : ?>
							<img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $atts['cta_heading'] ); ?>" loading="lazy" decoding="async" />
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<script>
		(function () {
			var sliders = document.querySelectorAll('[data-cmg-ic-slider]');
			sliders.forEach(function (track) {
				if (track.dataset.cmgSliderInit === '1') return;
				track.dataset.cmgSliderInit = '1';
				var nav = track.nextElementSibling;
				if (!nav || !nav.hasAttribute('data-cmg-ic-nav')) return;
				var prevBtn = nav.querySelector('[data-cmg-ic-prev]');
				var nextBtn = nav.querySelector('[data-cmg-ic-next]');
				if (!prevBtn || !nextBtn) return;

				var btnRaf = 0;
				function updateBtns() {
					btnRaf = 0;
					var scrollLeft = track.scrollLeft;
					var maxScroll = track.scrollWidth - track.clientWidth;
					prevBtn.disabled = scrollLeft <= 4;
					nextBtn.disabled = maxScroll <= 4 || scrollLeft >= maxScroll - 4;
				}
				function scheduleUpdateBtns() {
					if (btnRaf) return;
					if (window.requestAnimationFrame) {
						btnRaf = window.requestAnimationFrame(updateBtns);
					} else {
						btnRaf = setTimeout(updateBtns, 16);
					}
				}
				function stepAmount() {
					var card = track.querySelector('.cmg-ic-card');
					return card ? card.getBoundingClientRect().width + 16 : 300;
				}
				prevBtn.addEventListener('click', function () {
					track.scrollBy({ left: -stepAmount(), behavior: 'smooth' });
				});
				nextBtn.addEventListener('click', function () {
					track.scrollBy({ left: stepAmount(), behavior: 'smooth' });
				});
				track.addEventListener('scroll', scheduleUpdateBtns, { passive: true });
				window.addEventListener('resize', scheduleUpdateBtns, { passive: true });
				scheduleUpdateBtns();
			});
		})();
	</script>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_insights_cta', 'cmg_insights_cta_shortcode' );
