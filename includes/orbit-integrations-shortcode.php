<?php
/**
 * CMGalaxy GSAP Scroll Orbital Integrations Shortcode: [cmg_orbit_integrations]
 * Uses theme's local GSAP + ScrollTrigger (cm-gsap-sections.js) with zero external CDN scripts.
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render [cmg_orbit_integrations] shortcode.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function cmg_orbit_integrations_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'title_before'    => 'Connect your',
			'title_highlight' => 'marketing stack.',
			'subtitle'        => 'Bring your campaigns, data and insights together in one connected workspace.',
			'button_text'     => 'View integrations',
			'button_url'      => '#integrations',
		),
		$atts,
		'cmg_orbit_integrations'
	);

	if ( function_exists( 'cmg_register_gsap_scripts' ) ) {
		cmg_register_gsap_scripts();
	}
	wp_enqueue_script( 'cm-gsap-sections' );

	ob_start();
	?>
	<style>
		.orbit-section {
			height: 320vh;
			height: 320svh;
			position: relative;
			width: 100%;
			box-sizing: border-box;
		}
		.orbit-stage {
			height: 100vh;
			height: 100svh;
			position: sticky;
			top: 0;
			overflow: hidden;
			isolation: isolate;
			display: grid;
			place-items: center;
			background: radial-gradient(ellipse at center, #fff 15%, #f5f7ff 100%);
			box-sizing: border-box;
		}
		.orbit-field {
			position: absolute;
			inset: 0;
			pointer-events: none;
			z-index: 0;
		}
		.orbit-node {
			position: absolute;
			top: 50%;
			left: 50%;
			width: 48px;
			height: 48px;
			margin: -24px 0 0 -24px;
			display: grid;
			place-items: center;
			will-change: transform, opacity;
		}
		.orbit-tile {
			width: 100%;
			height: 100%;
			display: grid;
			place-items: center;
			border-radius: 50%;
			background: var(--fill);
			color: var(--ink, #fff);
			font-size: 18px;
			font-weight: 760;
			letter-spacing: -0.06em;
			border: 1px solid #fff7;
			box-shadow: 0 6px 20px #1d305714;
		}
		.orbit-tile img {
			width: 65%;
			height: 65%;
			object-fit: contain;
		}
		.orbit-copy {
			position: relative;
			z-index: 2;
			text-align: center;
			width: min(90%, 560px);
			padding: 24px 10px;
			visibility: hidden;
			opacity: 0;
		}
		.orbit-copy h1 {
			font-size: clamp(30px, 4.6vw, 60px);
			font-weight: 650;
			letter-spacing: -0.055em;
			line-height: 1.02;
			margin: 0 0 18px;
			color: #17233d;
		}
		.orbit-copy h1 span {
			color: #6257ce;
		}
		.orbit-copy p {
			margin: 0 auto 24px;
			max-width: 390px;
			color: #637089;
			font-size: clamp(13px, 1.6vw, 17px);
		}
		.orbit-copy a {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			padding: 12px 20px;
			border-radius: 99px;
			color: #ffffff;
			background: #25345b;
			text-decoration: none;
			font-size: 14px;
			font-weight: 600;
		}
		.orbit-copy a:focus-visible {
			outline: 3px solid #9d93ff;
			outline-offset: 4px;
		}
		.scroll-cue {
			position: absolute;
			bottom: 22px;
			left: 50%;
			transform: translateX(-50%);
			display: flex;
			align-items: center;
			gap: 8px;
			font-size: 12px;
			color: #78849b;
			white-space: nowrap;
			z-index: 3;
		}
		.cue-line {
			height: 25px;
			width: 1px;
			background: #9c9db4;
		}
		@media (max-width: 600px) {
			.orbit-copy {
				width: min(78%, 320px);
			}
			.orbit-copy h1 {
				font-size: clamp(29px, 8vw, 39px);
			}
			.orbit-copy p {
				font-size: 13px;
			}
			.scroll-cue {
				bottom: 18px;
			}
		}
		@media (prefers-reduced-motion: reduce) {
			.orbit-section {
				height: 100vh;
				height: 100svh;
			}
			.orbit-copy {
				visibility: visible;
				opacity: 1;
			}
			.scroll-cue {
				display: none;
			}
		}
	</style>

	<section class="orbit-section w-full" id="orbit">
		<div class="orbit-stage">
			<div class="orbit-field" aria-hidden="true"></div>
			<div class="orbit-copy">
				<h1><?php echo esc_html( $atts['title_before'] ); ?> <span><?php echo esc_html( $atts['title_highlight'] ); ?></span></h1>
				<p><?php echo esc_html( $atts['subtitle'] ); ?></p>
				<a href="<?php echo esc_url( $atts['button_url'] ); ?>"><?php echo esc_html( $atts['button_text'] ); ?> <span aria-hidden="true">&#8599;</span></a>
			</div>
			<div class="scroll-cue" aria-hidden="true"><span class="cue-line"></span> Scroll to explore</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_orbit_integrations', 'cmg_orbit_integrations_shortcode' );
