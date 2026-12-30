<?php

namespace LoyalAxisTheme;

defined( 'ABSPATH' ) || exit;

/**
 * Which package this is. The release tool writes "wporg" here for the package that goes to the
 * WordPress.org theme directory, whose rules leave out some of the features. See
 * docs/standards-and-release.md.
 */
final class Edition {

	const NAME = 'full';

	public static function full(): bool {
		return self::NAME === 'full';
	}
}
