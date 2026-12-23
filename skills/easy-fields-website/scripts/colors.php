<?php
/**
 * A palette for theme.json from two colors, checked for contrast.
 *
 * php colors.php <ground> <accent> [dark|light]
 * php colors.php '#12343b' '#d9ae62' dark
 *
 * The ground gives the backgrounds and texts their tint, the accent is for links and buttons.
 */

function to_linear( float $c ): float {
	return $c <= 0.04045 ? $c / 12.92 : ( ( $c + 0.055 ) / 1.055 ) ** 2.4;
}

function rgb( string $hex ): array {
	return array_map( static fn( $pair ) => hexdec( $pair ) / 255, str_split( ltrim( $hex, '#' ), 2 ) );
}

// OKLCH: equal steps of lightness look equal in every hue, which HSL does not give.
function oklch( string $hex ): array {
	[ $r, $g, $b ] = array_map( 'to_linear', rgb( $hex ) );

	$l = ( 0.4122214708 * $r + 0.5363325363 * $g + 0.0514459929 * $b ) ** ( 1 / 3 );
	$m = ( 0.2119034982 * $r + 0.6806995451 * $g + 0.1073969566 * $b ) ** ( 1 / 3 );
	$s = ( 0.0883024619 * $r + 0.2817188376 * $g + 0.6299787005 * $b ) ** ( 1 / 3 );

	$a = 1.9779984951 * $l - 2.4285922050 * $m + 0.4505937099 * $s;
	$b = 0.0259040371 * $l + 0.7827717662 * $m - 0.8086757660 * $s;

	return array( 0.2104542553 * $l + 0.7936177850 * $m - 0.0040720468 * $s, hypot( $a, $b ), atan2( $b, $a ) );
}

// A tone the screen cannot show loses color, not lightness, so the contrast stays.
function hex( float $lightness, float $chroma, float $hue ): string {
	do {
		$a = $chroma * cos( $hue );
		$b = $chroma * sin( $hue );
		$l = ( $lightness + 0.3963377774 * $a + 0.2158037573 * $b ) ** 3;
		$m = ( $lightness - 0.1055613458 * $a - 0.0638541728 * $b ) ** 3;
		$s = ( $lightness - 0.0894841775 * $a - 1.2914855480 * $b ) ** 3;

		$linear = array(
			4.0767416621 * $l - 3.3077115913 * $m + 0.2309699292 * $s,
			-1.2684380046 * $l + 2.6097574011 * $m - 0.3413193965 * $s,
			-0.0041960863 * $l - 0.7034186147 * $m + 1.7076147010 * $s,
		);
		$chroma -= 0.002;
	} while ( $chroma > 0 && ( min( $linear ) < -0.0005 || max( $linear ) > 1.0005 ) );

	$out = '#';
	foreach ( $linear as $c ) {
		$c    = max( 0, min( 1, $c ) );
		$out .= sprintf( '%02x', (int) round( 255 * ( $c <= 0.0031308 ? 12.92 * $c : 1.055 * $c ** ( 1 / 2.4 ) - 0.055 ) ) );
	}
	return $out;
}

function contrast( string $one, string $two ): float {
	$light = static function ( string $hex ): float {
		[ $r, $g, $b ] = array_map( 'to_linear', rgb( $hex ) );
		return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
	};
	$a = $light( $one );
	$b = $light( $two );
	return ( max( $a, $b ) + 0.05 ) / ( min( $a, $b ) + 0.05 );
}

// The accent keeps its hue and moves in lightness until it can be read on both backgrounds.
function readable( array $color, array $backgrounds, float $step ): string {
	[ $lightness, $chroma, $hue ] = $color;
	do {
		$hex        = hex( $lightness, $chroma, $hue );
		$worst      = min( array_map( static fn( $background ) => contrast( $hex, $background ), $backgrounds ) );
		$lightness += $step;
	} while ( $worst < 4.6 && $lightness > 0 && $lightness < 1 );
	return $hex;
}

function palette( string $ground, string $accent, bool $dark ): array {
	[ , $chroma, $hue ] = oklch( $ground );
	$color              = oklch( $accent );
	$tint               = static fn( float $lightness, float $most ) => hex( $lightness, min( $chroma, $most ), $hue );

	$base    = $dark ? $tint( 0.21, 0.045 ) : $tint( 0.985, 0.006 );
	$section = $dark ? $tint( 0.27, 0.05 ) : $tint( 0.95, 0.014 );
	$link    = readable( $color, array( $base, $section ), $dark ? 0.01 : -0.01 );
	[ $lightness, $strength, $angle ] = oklch( $link );

	return array(
		'base'     => array( 'Background', $base ),
		'contrast' => array( 'Text', $dark ? $tint( 0.95, 0.012 ) : $tint( 0.24, 0.035 ) ),
		'accent-1' => array( 'Accent', $link ),
		'accent-2' => array( 'Accent, pointed at', hex( $lightness + ( $dark ? 0.06 : -0.06 ), $strength, $angle ) ),
		'accent-3' => array( 'Quiet accent', $dark ? hex( 0.36, min( $strength, 0.05 ), $angle ) : hex( 0.91, min( $strength, 0.05 ), $angle ) ),
		'accent-4' => array( 'Quiet text', $dark ? $tint( 0.77, 0.025 ) : $tint( 0.45, 0.03 ) ),
		'accent-5' => array( 'Section background', $section ),
		'accent-6' => array( 'Lines', $dark ? $tint( 0.38, 0.04 ) : $tint( 0.86, 0.02 ) ),
	);
}

// Text and background as they meet on a page.
const PAIRS = array(
	array( 'contrast', 'base' ),
	array( 'contrast', 'accent-5' ),
	array( 'contrast', 'accent-3' ),
	array( 'accent-4', 'base' ),
	array( 'accent-4', 'accent-5' ),
	array( 'accent-1', 'base' ),
	array( 'accent-1', 'accent-5' ),
	array( 'base', 'accent-1' ),
	array( 'base', 'accent-2' ),
);

// The folder can lie in the web root, so a visitor gets nothing.
if ( 'cli' !== PHP_SAPI || realpath( $_SERVER['SCRIPT_FILENAME'] ?? '' ) !== __FILE__ ) {
	return;
}

$ground = $argv[1] ?? '';
$accent = $argv[2] ?? '';
$mode   = $argv[3] ?? 'light';
if ( ! preg_match( '/^#[0-9a-f]{6}$/i', $ground ) || ! preg_match( '/^#[0-9a-f]{6}$/i', $accent ) || ! in_array( $mode, array( 'dark', 'light' ), true ) ) {
	fwrite( STDERR, "Usage: php colors.php '#12343b' '#d9ae62' [dark|light]\n" );
	exit( 2 );
}

$palette = palette( $ground, $accent, 'dark' === $mode );
$entries = array();
foreach ( $palette as $slug => [ $name, $value ] ) {
	$entries[] = array(
		'slug'  => $slug,
		'name'  => $name,
		'color' => $value,
	);
}
echo json_encode( $entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES ), "\n\n";

$failed = false;
foreach ( PAIRS as [ $text, $background ] ) {
	$ratio  = contrast( $palette[ $text ][1], $palette[ $background ][1] );
	$failed = $failed || $ratio < 4.5;
	printf( "%-9s on %-9s %5.2f:1 %s\n", $text, $background, $ratio, $ratio < 4.5 ? 'TOO LOW' : 'ok' );
}
exit( $failed ? 1 : 0 );
