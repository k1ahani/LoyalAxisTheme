<?php

namespace LoyalAxisTheme;

defined( 'ABSPATH' ) || exit;

/** Dates on the website: Jalali on Persian pages, Gregorian everywhere else. */
final class Dates {

	public static function format( int $time ): string {
		if ( ! Theme::is_persian() ) {
			return (string) wp_date( (string) get_option( 'date_format' ), $time );
		}
		// Not wp_date(): calendar plugins change its output on some sites.
		$date   = ( new \DateTimeImmutable( '@' . $time ) )->setTimezone( wp_timezone() );
		$months = array( 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند' );
		list( $year, $month, $day ) = self::jalali( (int) $date->format( 'Y' ), (int) $date->format( 'n' ), (int) $date->format( 'j' ) );

		return $day . ' ' . $months[ $month - 1 ] . ' ' . $year;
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
