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
			'subtitle'        => 'Showcase what matters to you most',
			'title_before'    => 'Bring it all together in',
			'title_highlight' => 'one simple dashboard.',
			'button_text'     => 'Start free trial',
			'button_url'      => '#',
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
			height: 100vh;
			height: 100svh;
			margin-top: calc(-50vh + 210px);
			position: relative;
			pointer-events: none;
			box-sizing: border-box;
		}
		.orbit-stage {
			height: 100vh;
			height: 100svh;
			position: relative;
			overflow: hidden;
			isolation: isolate;
			display: grid;
			place-items: center;
			background: transparent;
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
		}
		.orbit-section.is-orbit-active .orbit-node {
			will-change: transform, opacity;
		}
		.orbit-tile {
			width: 100%;
			height: 100%;
			display: grid;
			place-items: center;
			border-radius: 50%;
			background: var(--fill, #ffffff);
			color: var(--ink, #17233d);
			font-size: 18px;
			font-weight: 760;
			letter-spacing: -0.06em;
			border: 1px solid #e2e8f0;
			box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
			contain: layout style paint;
		}
		.orbit-tile img,
		.orbit-tile svg {
			width: 58%;
			height: 58%;
			object-fit: contain;
			display: block;
		}
		.orbit-copy {
			position: relative;
			z-index: 2;
			text-align: center;
			width: min(92%, 680px);
			padding: 24px 10px;
			visibility: hidden;
			opacity: 0;
			pointer-events: auto;
		}
		.orbit-copy p {
			margin: 0 auto 14px;
			color: #0f172a;
			font-size: clamp(14px, 1.5vw, 17px);
			font-weight: 400;
		}
		.orbit-copy h1 {
			font-size: clamp(32px, 4.6vw, 56px);
			font-weight: 600;
			letter-spacing: -0.03em;
			line-height: 1.12;
			margin: 0 0 28px;
			color: #0d2438;
		}
		.orbit-copy h1 span {
			display: block;
		}
		.orbit-copy a {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			padding: 13px 34px;
			border-radius: 9999px;
			color: #ffffff;
			background: #000000;
			text-decoration: none;
			font-size: 14px;
			font-weight: 500;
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

	<section class="orbit-section" id="orbit">
		<div class="orbit-stage">
			<div class="orbit-field" aria-hidden="true">
				<?php
				$ih_settings = function_exists( 'cmg_ih_get_settings' ) ? cmg_ih_get_settings() : array();
				$ih_logos    = ! empty( $ih_settings['logos'] ) && is_array( $ih_settings['logos'] ) ? $ih_settings['logos'] : array();
				if ( count( $ih_logos ) % 2 !== 0 ) {
					$ih_logos[] = array(
						'name'   => 'Google Analytics',
						'preset' => 'ga4',
						'image'  => '',
					);
				}
				foreach ( $ih_logos as $idx => $logo ) :
					$name   = isset( $logo['name'] ) ? trim( (string) $logo['name'] ) : '';
					$preset = isset( $logo['preset'] ) ? trim( (string) $logo['preset'] ) : '';
					$image  = isset( $logo['image'] ) ? trim( (string) $logo['image'] ) : '';
					if ( 'ga4' === $preset ) {
						$svg = '<svg viewBox="0 0 24 24" fill="none"><rect x="15.5" y="3" width="4.5" height="18" rx="2.25" fill="#F9AB00"/><rect x="9.75" y="9.5" width="4.5" height="11.5" rx="2.25" fill="#E37400"/><circle cx="6.25" cy="18.75" r="2.25" fill="#E37400"/></svg>';
					} elseif ( 'dv360' === $preset ) {
						$svg = '<svg viewBox="0 0 24 24" fill="none"><path d="M5 17.5L13.5 4.5C14.3 3.3 15.9 3 17.1 3.8C18.3 4.6 18.6 6.2 17.8 7.4L9.3 20.4C8.5 21.6 6.9 21.9 5.7 21.1C4.5 20.3 4.2 18.7 5 17.5Z" fill="#81C995"/><path d="M5.7 13.5L14.2 20.4C15.3 21.3 16.9 21.1 17.8 20C18.7 18.9 18.5 17.3 17.4 16.4L8.9 9.5C7.8 8.6 6.2 8.8 5.3 9.9C4.4 11 4.6 12.6 5.7 13.5Z" fill="#34A853"/><circle cx="7.2" cy="18.8" r="2.6" fill="#1E8E3E"/></svg>';
					} else {
						$svg = ( '' !== $preset && function_exists( 'cmg_ih_get_preset_svg' ) ) ? cmg_ih_get_preset_svg( $preset ) : '';
					}
					$ring   = ( 0 === $idx % 2 ) ? '0' : '1';
					?>
					<div class="orbit-node" data-ring="<?php echo esc_attr( $ring ); ?>">
						<div class="orbit-tile" style="--fill: #ffffff; --ink: #17233d;">
							<?php if ( '' !== $image ) : ?>
								<img src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $name ); ?>" loading="lazy" />
							<?php elseif ( '' !== $svg ) : ?>
								<?php echo $svg; ?>
							<?php else : ?>
								<span><?php echo esc_html( mb_substr( '' !== $name ? $name : 'I', 0, 2 ) ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
			<div class="orbit-copy cm-scroll-shrink">
				<p><?php echo esc_html( $atts['subtitle'] ); ?></p>
				<h1><?php echo esc_html( $atts['title_before'] ); ?> <span class="text-gradient"><?php echo esc_html( $atts['title_highlight'] ); ?></span></h1>
				<a href="<?php echo esc_url( $atts['button_url'] ); ?>"><?php echo esc_html( $atts['button_text'] ); ?></a>
			</div>
			<div class="scroll-cue" aria-hidden="true"><span class="cue-line"></span> Scroll to explore</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}
add_shortcode( 'cmg_orbit_integrations', 'cmg_orbit_integrations_shortcode' );
