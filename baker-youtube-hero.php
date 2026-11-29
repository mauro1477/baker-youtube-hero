<?php
/**
 * Plugin Name: Baker YouTube Hero
 * Description: Full-screen YouTube background hero with an optional call-to-action. Includes a WPBakery element and shortcode.
 * Version: 1.1.3
 * Requires at least: 6.0
 * Requires PHP: 7.4
 * License: GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function byh_register() {
	add_shortcode( 'baker_youtube_hero', 'byh_render' );
}
add_action( 'init', 'byh_register' );

function byh_assets() {
	wp_enqueue_style( 'baker-youtube-hero', plugins_url( 'assets/hero.css', __FILE__ ), array(), '1.1.3' );
	wp_enqueue_script( 'baker-youtube-hero', plugins_url( 'assets/hero.js', __FILE__ ), array(), '1.1.3', true );
}
add_action( 'wp_enqueue_scripts', 'byh_assets' );

function byh_video_id( $input ) {
	$input = trim( $input );
	if ( preg_match( '/^[A-Za-z0-9_-]{11}$/D', $input ) ) {
		return $input;
	}

	$url = wp_parse_url( $input );
	$scheme = strtolower( $url['scheme'] ?? '' );
	$host = strtolower( $url['host'] ?? '' );
	$path = $url['path'] ?? '';
	$id = '';

	if ( ! in_array( $scheme, array( 'http', 'https' ), true ) ) {
		return '';
	}

	if ( in_array( $host, array( 'youtu.be', 'www.youtu.be' ), true ) ) {
		$id = trim( $path, '/' );
	} elseif ( in_array( $host, array( 'youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com' ), true ) ) {
		if ( '/watch' === $path ) {
			parse_str( $url['query'] ?? '', $query );
			$id = $query['v'] ?? '';
		} elseif ( preg_match( '#^/(?:embed|shorts|live)/([^/]+)/?$#D', $path, $matches ) ) {
			$id = $matches[1];
		}
	}

	return is_string( $id ) && preg_match( '/^[A-Za-z0-9_-]{11}$/D', $id ) ? $id : '';
}

function byh_render( $attributes ) {
	$fields = shortcode_atts(
		array(
			'video' => '',
			'eyebrow' => '',
			'heading' => '',
			'button_text' => '',
			'button_url' => '',
			'new_tab' => '',
			'poster_url' => '',
		),
		$attributes,
		'baker_youtube_hero'
	);

	$video_id = byh_video_id( $fields['video'] );
	$video_url = $video_id ? add_query_arg(
		array(
			'enablejsapi' => 1,
			'autoplay' => 1,
			'mute' => 1,
			'rel' => 0,
			// Keep the decorative background free of playback controls and keyboard shortcuts.
			'controls' => 0,
			'disablekb' => 1,
			'fs' => 0,
			'loop' => 1,
			'playlist' => $video_id,
			'playsinline' => 1,
		),
		'https://www.youtube.com/embed/' . $video_id
	) : '';
	$eyebrow = trim( $fields['eyebrow'] );
	$heading = trim( $fields['heading'] );
	$button_text = trim( $fields['button_text'] );
	$button_url = esc_url( trim( $fields['button_url'] ), array( 'http', 'https', 'mailto', 'tel' ) );
	$poster_url = esc_url( trim( $fields['poster_url'] ), array( 'http', 'https' ) );

	if ( ! $poster_url && $video_id ) {
		$poster_url = esc_url( 'https://i.ytimg.com/vi/' . $video_id . '/hqdefault.jpg' );
	}

	ob_start();
	?>
	<section class="byh-hero">
		<div class="byh-media" aria-hidden="true">
			<?php if ( $poster_url ) : ?>
				<img class="byh-poster" src="<?php echo $poster_url; ?>" alt="">
			<?php endif; ?>
			<?php if ( $video_url ) : ?>
				<template class="byh-video">
					<iframe src="<?php echo esc_url( $video_url ); ?>" title="YouTube background video" tabindex="-1" allow="autoplay; encrypted-media" referrerpolicy="strict-origin-when-cross-origin"></iframe>
				</template>
			<?php endif; ?>
		</div>
		<div class="container text-center white">
			<div class="m-auto">
				<?php if ( $eyebrow ) : ?>
					<p class="hero-subheading mb15" style=" font-size:40pt;"><?php echo esc_html( $eyebrow ); ?></p>
				<?php endif; ?>
				<?php if ( $heading ) : ?>
					<h1 class="h1-md mb20"><?php echo esc_html( $heading ); ?></h1>
				<?php endif; ?>
				<?php if ( $button_text && $button_url ) : ?>
					<a class="btn btn-circle btn-sm btn-lg btn-ghost-white" href="<?php echo $button_url; ?>"<?php if ( 'yes' === $fields['new_tab'] ) : ?> target="_blank" rel="noopener noreferrer"<?php endif; ?>><?php echo esc_html( $button_text ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php
	return ob_get_clean();
}

function byh_map_element() {
	if ( ! function_exists( 'vc_map' ) ) {
		return;
	}

	vc_map(
		array(
			'name' => __( 'YouTube Video Hero', 'baker-youtube-hero' ),
			'base' => 'baker_youtube_hero',
			'category' => __( 'Content', 'baker-youtube-hero' ),
			'params' => array(
				array(
					'type' => 'textfield',
					'heading' => __( 'YouTube URL or video ID', 'baker-youtube-hero' ),
					'param_name' => 'video',
					'description' => __( 'Use a YouTube video that allows embedding.', 'baker-youtube-hero' ),
				),
				array( 'type' => 'textfield', 'heading' => __( 'Text above heading', 'baker-youtube-hero' ), 'param_name' => 'eyebrow' ),
				array( 'type' => 'textfield', 'heading' => __( 'Main heading', 'baker-youtube-hero' ), 'param_name' => 'heading', 'admin_label' => true ),
				array( 'type' => 'textfield', 'heading' => __( 'Button text', 'baker-youtube-hero' ), 'param_name' => 'button_text' ),
				array( 'type' => 'textfield', 'heading' => __( 'Button URL', 'baker-youtube-hero' ), 'param_name' => 'button_url' ),
				array(
					'type' => 'checkbox',
					'heading' => __( 'Open button link in a new tab', 'baker-youtube-hero' ),
					'param_name' => 'new_tab',
					'value' => array( __( 'Yes', 'baker-youtube-hero' ) => 'yes' ),
				),
				array(
					'type' => 'textfield',
					'heading' => __( 'Fallback image URL', 'baker-youtube-hero' ),
					'param_name' => 'poster_url',
					'description' => __( 'Optional. Paste an image URL from the Media Library.', 'baker-youtube-hero' ),
				),
			),
		)
	);
}
add_action( 'vc_before_init', 'byh_map_element' );
