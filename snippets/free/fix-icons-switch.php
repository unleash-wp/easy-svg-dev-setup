<?php
/**
 * Plugin Name: Easy SVG snippet: fix the icon library switch
 *
 * Keeps the icon library on for every site that runs this code. The switch
 * Manage icons under Easy SVG → Settings → General is then locked: nobody can
 * turn it off there, and the value the site had saved stays stored for the day
 * this snippet is removed.
 *
 * @package easy-svg-dev-setup
 * @license GPL-2.0-or-later
 */

/*
 * easy_svg_settings_forced( array $forced = array() ), since Easy SVG 5.1.0.
 * Only the key `icons` with a real true or false counts; anything else is
 * dropped. An older Easy SVG has no such filter and keeps its own switch.
 *
 * With Easy SVG Pro, set `"icons": true` under `features` in
 * wp-content/easy-svg-pro.json instead: Pro passes it through this filter at
 * priority 10. This snippet runs at 20, so it wins over the file.
 */
add_filter(
	'easy_svg_settings_forced',
	static function ( $forced ) {
		$forced          = is_array( $forced ) ? $forced : array();
		$forced['icons'] = true;
		return $forced;
	},
	20
);
