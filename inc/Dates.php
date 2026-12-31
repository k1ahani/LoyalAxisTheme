<?php

namespace LoyalAxisTheme;

defined( 'ABSPATH' ) || exit;

/** Dates on the website: Jalali on Persian pages, Gregorian everywhere else. */
final class Dates {

	const MONTHS = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );

	const DAYS = array( 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه' );

	/** WordPress functions that print a date go through these filters. Stored dates are not touched. */
	public static function boot(): void {
		add_filter( 'get_the_date', static function ( $text, $format, $post ) {
			return self::shown( $text, $format, get_post_timestamp( $post ) );
		}, 20, 3 );
		add_filter( 'get_the_modified_date', static function ( $text, $format, $post ) {
			return self::shown( $text, $format, get_post_timestamp( $post, 'modified' ) );
		}, 20, 3 );
		add_filter( 'get_comment_date', static function ( $text, $format, $comment ) {
			return self::shown( $text, $format, strtotime( $comment->comment_date_gmt . ' UTC' ) );
		}, 20, 3 );
		add_filter( 'date_i18n', array( __CLASS__, 'order_date' ), 20, 3 );
		add_filter( 'get_the_archive_title', static function ( $title ) {
			return self::archive() ?: $title;
		}, 20 );
		add_filter( 'document_title_parts', static function ( $parts ) {
			$title = self::archive();

			return $title !== '' ? array( 'title' => $title ) + $parts : $parts;
		} );
		add_filter( 'get_archives_link', array( __CLASS__, 'archive_link' ), 20, 3 );
	}

	/** Whether dates of this request are for a visitor who reads Persian. */
	private static function active(): bool {
		return Theme::is_persian() && did_action( 'wp' ) && ! is_admin() && ! wp_doing_ajax() && ! is_feed() && ! Theme::is_panel_page();
	}

	/** Dates for programs, such as the datetime attribute and addresses, stay Gregorian. */
	private static function is_for_programs( string $format ): bool {
		return (bool) preg_match( '/^(c|r|U|[A-Za-z]|Ymd|Y-m-d(\W.*)?)$/', $format ) || strpos( $format, '\\T' ) !== false;
	}

	private static function shown( $text, $format, $time ) {
		$format = (string) $format;
		if ( ! $time || ! self::active() || self::is_for_programs( $format ) ) {
			return $text;
		}

		return $format === '' ? self::format( (int) $time ) : self::write( ( new \DateTimeImmutable( '@' . $time ) )->setTimezone( wp_timezone() ), $format );
	}

	/** Dates of orders. WordPress passes the local time of the site as if it were UTC. */
	public static function order_date( $text, $format, $time ) {
		if ( ! self::active() || self::is_for_programs( (string) $format ) || ( strpos( (string) $format, 'F' ) === false && $format !== get_option( 'date_format' ) ) ) {
			return $text;
		}

		return self::write( new \DateTimeImmutable( '@' . (int) $time ), (string) $format );
	}

	public static function format( int $time ): string {
		if ( ! Theme::is_persian() ) {
			return (string) wp_date( (string) get_option( 'date_format' ), $time );
		}

		// Not wp_date(): calendar plugins change its output on some sites.
		return self::write( ( new \DateTimeImmutable( '@' . $time ) )->setTimezone( wp_timezone() ), 'j F Y' );
	}

	/** Like DateTime::format(), in the Jalali calendar. */
	private static function write( \DateTimeImmutable $date, string $format ): string {
		list( $year, $month, $day ) = self::jalali( (int) $date->format( 'Y' ), (int) $date->format( 'n' ), (int) $date->format( 'j' ) );

		$parts = array(
			'd' => sprintf( '%02d', $day ),
			'j' => $day,
			'm' => sprintf( '%02d', $month ),
			'n' => $month,
			'F' => self::MONTHS[ $month - 1 ],
			'M' => self::MONTHS[ $month - 1 ],
			'Y' => $year,
			'o' => $year,
			'y' => substr( (string) $year, -2 ),
			'l' => self::DAYS[ (int) $date->format( 'w' ) ],
			'D' => self::DAYS[ (int) $date->format( 'w' ) ],
			'S' => '',
			'a' => $date->format( 'a' ) === 'am' ? 'ق.ظ' : 'ب.ظ',
			'A' => $date->format( 'a' ) === 'am' ? 'ق.ظ' : 'ب.ظ',
		);
		// "December 31, 2026" is the English order.
		$format = (string) preg_replace( '/([FM]) (jS?|d),? (Y)/', '$2 $1 $3', $format );

		return (string) preg_replace_callback( '/\\\\(.)|([A-Za-z])/su', static function ( $m ) use ( $parts, $date ) {
			return ( $m[1] ?? '' ) !== '' ? $m[1] : (string) ( $parts[ $m[2] ] ?? $date->format( $m[2] ) );
		}, $format );
	}

	/** Title of a date archive. A Gregorian month or year covers parts of two Jalali ones, so it is a range. */
	private static function archive(): string {
		if ( ! self::active() || ! is_date() ) {
			return '';
		}
		$year = (int) get_query_var( 'year' );
		if ( ! $year ) {
			return '';
		}

		return self::range( $year, (int) get_query_var( 'monthnum' ), (int) get_query_var( 'day' ) );
	}

	private static function range( int $year, int $month, int $day = 0 ): string {
		$first = new \DateTimeImmutable( sprintf( '%04d-%02d-%02d', $year, $month ?: 1, $day ?: 1 ), new \DateTimeZone( 'UTC' ) );
		$text  = self::write( $first, 'j F Y' );
		if ( $day ) {
			return $text;
		}

		/* translators: 1: first date, 2: last date */
		return sprintf( __( '%1$s to %2$s', 'loyalaxis' ), $text, self::write( $first->modify( $month ? 'last day of this month' : 'last day of december this year' ), 'j F Y' ) );
	}

	/** Monthly and yearly links of the archives widget. */
	public static function archive_link( $html, $url, $text ) {
		if ( ! self::active() || ! preg_match( '#(?:/|[?&]m=)(\d{4})/?(\d{2})?/?$#', (string) $url, $m ) ) {
			return $html;
		}

		return str_replace( '>' . $text . '<', '>' . esc_html( self::range( (int) $m[1], (int) ( $m[2] ?? 0 ) ) ) . '<', $html );
	}

	/** The current year, for the copyright line. */
	public static function year(): string {
		return Theme::is_persian() ? self::write( new \DateTimeImmutable( 'now', wp_timezone() ), 'Y' ) : (string) wp_date( 'Y' );
	}

	/** @return int[] Year, month and day in the Jalali calendar. */
	public static function jalali( int $year, int $month, int $day ): array {
		$before = array( 0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334 );
		$leap   = $month > 2 ? $year + 1 : $year;
		$days   = 355666 + 365 * $year + intdiv( $leap + 3, 4 ) - intdiv( $leap + 99, 100 ) + intdiv( $leap + 399, 400 ) + $day + $before[ $month - 1 ];
		$jalali = -1595 + 33 * intdiv( $days, 12053 );
		$days  %= 12053;
		$jalali += 4 * intdiv( $days, 1461 );
		$days  %= 1461;
		if ( $days > 365 ) {
			$jalali += intdiv( $days - 1, 365 );
			$days    = ( $days - 1 ) % 365;
		}

		return $days < 186
			? array( $jalali, 1 + intdiv( $days, 31 ), 1 + $days % 31 )
			: array( $jalali, 7 + intdiv( $days - 186, 30 ), 1 + ( $days - 186 ) % 30 );
	}
}
