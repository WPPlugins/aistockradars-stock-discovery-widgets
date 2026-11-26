<?php
/**
 * Plugin Name:       AIStockRadars Stock Discovery Widgets
 * Plugin URI:        https://www.aistockradars.com/widgets
 * Description:       Free AIR widgets for your site: tonight's widest Discovery Gaps, a company's reading, or a badge. A block and a shortcode; no account, no key, no cookies.
 * Version:           1.0.0
 * Requires at least: 6.3
 * Requires PHP:      7.4
 * Author:            AIStockRadars
 * Author URI:        https://www.aistockradars.com
 * License:           GPLv2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       aistockradars-stock-discovery-widgets
 *
 * WIDGET-2 (D-138) — a wrapper around the AIR widgets that
 * https://www.aistockradars.com/widgets hands out. The block and the
 * shortcode print the same iframe (or, for the badge, linked image) as the
 * /widgets snippets. The plugin stores nothing but block attributes, runs no
 * script on the front end and contacts no server itself: the visitor's
 * browser loads the widget from AIR.
 *
 * @package AIStockRadarsStockDiscoveryWidgets
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AISTOCKRADARS_VERSION', '1.0.0' );

// The one origin every widget loads from (AIR's production site).
define( 'AISTOCKRADARS_ORIGIN', 'https://www.aistockradars.com' );

// Accepted tickers: the same pattern the AIR embeds accept
// (apps/web/lib/embed/widgets.ts TICKER_RE; pinned by tests/widget-2.test.ts).
define( 'AISTOCKRADARS_TICKER_PATTERN', '/^[A-Za-z0-9.-]{1,10}$/' );

// Gap-list rows: the full list, and the one compact variant (?rows=3).
define( 'AISTOCKRADARS_GAP_ROWS', 5 );
define( 'AISTOCKRADARS_GAP_ROWS_COMPACT', 3 );

/**
 * Snippet sizes in CSS px, as on /widgets. The widgets run no script, so
 * they cannot resize their own frame; each layout is drawn to fit these.
 *
 * @return array<string, array{width: int, height: int}>
 */
function aistockradars_sizes() {
	return array(
		'gaps'        => array( 'width' => 360, 'height' => 420 ),
		'gapsCompact' => array( 'width' => 360, 'height' => 300 ),
		'company'     => array( 'width' => 360, 'height' => 440 ),
		'badge'       => array( 'width' => 250, 'height' => 28 ),
	);
}

/**
 * An absolute AIR link carrying the widget's utm pair, as on /widgets.
 *
 * @param string $path Path on the AIR site, starting with "/".
 * @param string $kind gaps, company or badge.
 * @return string
 */
function aistockradars_link( $path, $kind ) {
	return AISTOCKRADARS_ORIGIN . $path . '?utm_source=widget&utm_content=' . $kind;
}

/**
 * The ticker, upper-cased, or null when it cannot be a ticker.
 *
 * @param mixed $raw Ticker as entered.
 * @return string|null
 */
function aistockradars_sanitize_ticker( $raw ) {
	if ( ! is_string( $raw ) ) {
		return null;
	}
	$ticker = trim( $raw );
	return 1 === preg_match( AISTOCKRADARS_TICKER_PATTERN, $ticker ) ? strtoupper( $ticker ) : null;
}

/**
 * Normalise block or shortcode settings.
 *
 * @param array $atts Raw settings.
 * @return array{type: string, ticker: string|null, rows: int, credit: bool}|null Null when the type is unknown.
 */
function aistockradars_normalize( $atts ) {
	$type = isset( $atts['type'] ) ? sanitize_key( $atts['type'] ) : 'gaps';
	if ( ! in_array( $type, array( 'gaps', 'company', 'badge' ), true ) ) {
		return null;
	}
	$rows = isset( $atts['rows'] ) ? absint( $atts['rows'] ) : AISTOCKRADARS_GAP_ROWS;
	return array(
		'type'   => $type,
		'ticker' => isset( $atts['ticker'] ) ? aistockradars_sanitize_ticker( $atts['ticker'] ) : null,
		'rows'   => AISTOCKRADARS_GAP_ROWS_COMPACT === $rows ? AISTOCKRADARS_GAP_ROWS_COMPACT : AISTOCKRADARS_GAP_ROWS,
		'credit' => ! empty( $atts['credit'] ),
	);
}

/**
 * The widget iframe.
 *
 * @param string $src   Widget URL.
 * @param string $title Accessible title.
 * @param array  $size  width and height in px.
 * @return string
 */
function aistockradars_iframe( $src, $title, $size ) {
	return sprintf(
		'<iframe src="%1$s" title="%2$s" width="%3$d" height="%4$d" style="border:0;max-width:100%%" loading="lazy"></iframe>',
		esc_url( $src ),
		esc_attr( $title ),
		(int) $size['width'],
		(int) $size['height']
	);
}

/**
 * The optional visible link below an iframe widget. Off unless the site
 * owner turns it on (WordPress.org plugin guideline 10).
 *
 * @param string $kind gaps or company.
 * @return string
 */
function aistockradars_credit( $kind ) {
	return sprintf(
		'<p><a href="%1$s">%2$s</a></p>',
		esc_url( aistockradars_link( '/', $kind ) ),
		esc_html__( 'Powered by AIR — aistockradars.com', 'aistockradars-stock-discovery-widgets' )
	);
}

/**
 * The widget markup for normalised settings; empty when a ticker is needed
 * and missing or invalid.
 *
 * @param array $s Output of aistockradars_normalize().
 * @return string
 */
function aistockradars_markup( $s ) {
	$sizes = aistockradars_sizes();

	if ( 'gaps' === $s['type'] ) {
		$compact = AISTOCKRADARS_GAP_ROWS_COMPACT === $s['rows'];
		$src     = AISTOCKRADARS_ORIGIN . '/embed/gaps' . ( $compact ? '?rows=' . AISTOCKRADARS_GAP_ROWS_COMPACT : '' );
		$html    = aistockradars_iframe(
			$src,
			__( 'Tonight’s widest gaps — AIR', 'aistockradars-stock-discovery-widgets' ),
			$compact ? $sizes['gapsCompact'] : $sizes['gaps']
		);
		return $s['credit'] ? $html . "\n" . aistockradars_credit( 'gaps' ) : $html;
	}

	if ( null === $s['ticker'] ) {
		return '';
	}
	$slug = strtolower( $s['ticker'] );

	if ( 'company' === $s['type'] ) {
		$html = aistockradars_iframe(
			AISTOCKRADARS_ORIGIN . '/embed/company/' . $slug,
			/* translators: %s: stock ticker, e.g. USAR. */
			sprintf( __( '%s — the Discovery Gap on AIR', 'aistockradars-stock-discovery-widgets' ), $s['ticker'] ),
			$sizes['company']
		);
		return $s['credit'] ? $html . "\n" . aistockradars_credit( 'company' ) : $html;
	}

	// The badge is an image inside a link to the company's AIR page: the
	// link is the widget itself, not a credit.
	return sprintf(
		'<a href="%1$s"><img src="%2$s" alt="%3$s" width="%4$d" height="%5$d"></a>',
		esc_url( aistockradars_link( '/company/' . $slug, 'badge' ) ),
		esc_url( AISTOCKRADARS_ORIGIN . '/embed/badge/' . $slug . '.svg' ),
		/* translators: %s: stock ticker, e.g. USAR. */
		esc_attr( sprintf( __( '%s: Discovery Gap reading on AIR', 'aistockradars-stock-discovery-widgets' ), $s['ticker'] ) ),
		(int) $sizes['badge']['width'],
		(int) $sizes['badge']['height']
	);
}

/**
 * The block's and the shortcode's shared output: the widget inside the
 * block's wrapper class.
 *
 * @param array $atts Raw settings.
 * @return string
 */
function aistockradars_render( $atts ) {
	$s = aistockradars_normalize( $atts );
	if ( null === $s ) {
		return '';
	}
	$inner = aistockradars_markup( $s );
	if ( '' === $inner ) {
		return '';
	}
	return '<div class="wp-block-aistockradars-stock-discovery-widgets-widget">' . $inner . '</div>';
}

/**
 * Block render callback.
 *
 * @param array $attributes Block attributes.
 * @return string
 */
function aistockradars_render_block( $attributes ) {
	return aistockradars_render( is_array( $attributes ) ? $attributes : array() );
}

/**
 * [aistockradars_widget type="gaps|company|badge" ticker="" rows="5|3" credit="yes"]
 *
 * @param array|string $atts Shortcode attributes.
 * @return string
 */
function aistockradars_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'type'   => 'gaps',
			'ticker' => '',
			'rows'   => (string) AISTOCKRADARS_GAP_ROWS,
			'credit' => 'no',
		),
		$atts,
		'aistockradars_widget'
	);
	$atts['credit'] = in_array( strtolower( (string) $atts['credit'] ), array( 'yes', 'true', '1' ), true );
	return aistockradars_render( $atts );
}

/**
 * Register the block and the shortcode.
 */
function aistockradars_init() {
	register_block_type( __DIR__ . '/block', array( 'render_callback' => 'aistockradars_render_block' ) );
	add_shortcode( 'aistockradars_widget', 'aistockradars_shortcode' );
}
add_action( 'init', 'aistockradars_init' );
