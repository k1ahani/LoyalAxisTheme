<?php

namespace LoyalAxisTheme\Templates;

defined( 'ABSPATH' ) || exit;

/** About, contact, terms and privacy pages for templates that do not bring their own. */
final class CommonPages {

	public static function add( array $template ): array {
		$shop    = $template['type'] === 'shop';
		$default = array(
			'about'   => array( 'title' => __( 'About us', 'loyalaxis' ), 'sections' => self::about( $template, $shop ) ),
			'contact' => array( 'title' => __( 'Contact us', 'loyalaxis' ), 'sections' => array(
				array( 'contact', array( 'title' => __( 'Contact us', 'loyalaxis' ), 'address' => __( 'Your address', 'loyalaxis' ), 'phone' => '021-00000000', 'hours' => __( "Saturday to Wednesday, 9 to 18\nThursday, 9 to 13", 'loyalaxis' ) ) ),
			) ),
			'terms'   => array( 'title' => __( 'Terms and conditions', 'loyalaxis' ), 'sections' => $shop ? self::shop_terms() : self::service_terms() ),
			'privacy' => array( 'title' => __( 'Privacy policy', 'loyalaxis' ), 'sections' => self::privacy( $shop ) ),
		);
		foreach ( $default as $key => $page ) {
			if ( ! isset( $template['pages'][ $key ] ) ) {
				$template['pages'][ $key ] = $page;
				if ( in_array( $key, array( 'terms', 'privacy' ), true ) && isset( $template['menus']['footer-2'] ) ) {
					$template['menus']['footer-2'][] = array( 'title' => $page['title'], 'page' => $key );
				}
			}
		}

		return $template;
	}

	private static function text( string $title, string $body, bool $main = false ): array {
		return array( 'text', array( 'title' => $title, 'body' => $body, 'main' => $main ) );
	}

	private static function about( array $template, bool $shop ): array {
		$intro = $template['about'] ?? ( $shop
			? __( 'Write here what the shop sells, where the products come from, and who answers when a customer calls.', 'loyalaxis' )
			: __( 'Write here what you do, who leads the team, and which kinds of clients you work with.', 'loyalaxis' ) );

		return array(
			self::text( __( 'About us', 'loyalaxis' ), $intro, true ),
			array( 'stats', array( 'tint' => true, 'items' => array(
				array( 'value' => '—', 'title' => __( 'Years in business', 'loyalaxis' ) ),
				array( 'value' => '—', 'title' => $shop ? __( 'Products in stock', 'loyalaxis' ) : __( 'Finished projects', 'loyalaxis' ) ),
				array( 'value' => '—', 'title' => __( 'People on the team', 'loyalaxis' ) ),
			) ) ),
			array( 'cta', array( 'title' => __( 'Do you have a question?', 'loyalaxis' ), 'button' => __( 'Contact us', 'loyalaxis' ), 'url' => '@page:contact' ) ),
		);
	}

	private static function legal( string $title, string $icon, array $points, array $parts, array $between = array() ): array {
		$head = array( 'policy-head', array(
			'badge'   => $icon,
			'title'   => $title,
			'text'    => __( 'Sample text. Replace it with the rules of your own business, and have it checked before you rely on it.', 'loyalaxis' ),
			'updated' => true,
			'items'   => $points,
			'links'   => array(
				array( 'title' => __( 'Terms and conditions', 'loyalaxis' ), 'url' => '@page:terms' ),
				array( 'title' => __( 'Privacy policy', 'loyalaxis' ), 'url' => '@page:privacy' ),
			),
		) );
		$body = array( 'policy', array(
			'items'      => $parts,
			'help_title' => __( 'Do you have a question?', 'loyalaxis' ),
			'help_text'  => __( 'Ask us about anything on this page that is not clear.', 'loyalaxis' ),
			'button'     => __( 'Contact us', 'loyalaxis' ),
			'url'        => '@page:contact',
		) );

		return array_merge( array( $head ), $between, array( $body ) );
	}

	private static function part( string $icon, string $title, string $body ): array {
		return array( 'icon' => $icon, 'title' => $title, 'body' => $body );
	}

	private static function point( string $icon, string $title, string $text ): array {
		return array( 'icon' => $icon, 'title' => $title, 'text' => $text );
	}

	private static function shop_terms(): array {
		return self::legal( __( 'Terms and conditions', 'loyalaxis' ), 'scale', array(
			self::point( 'card', __( 'Payment', 'loyalaxis' ), __( 'The price shown when you place the order applies.', 'loyalaxis' ) ),
			self::point( 'truck', __( 'Delivery', 'loyalaxis' ), __( 'Write the delivery time in one sentence.', 'loyalaxis' ) ),
			self::point( 'return', __( 'Returns', 'loyalaxis' ), __( 'Write the time limit for returns in one sentence.', 'loyalaxis' ) ),
		), array(
			self::part( 'cart', __( 'Orders', 'loyalaxis' ), __( "An order is final once payment is confirmed.\n\nIf a product is out of stock after you have paid, we call you and return the full amount or send another product, as you prefer.", 'loyalaxis' ) ),
			self::part( 'card', __( 'Prices and payment', 'loyalaxis' ), __( 'The price shown when you place the order applies. Shipping is calculated separately and shown before payment.', 'loyalaxis' ) ),
			self::part( 'truck', __( 'Delivery', 'loyalaxis' ), __( 'Write here how long delivery takes, which cities you deliver to, and what it costs.', 'loyalaxis' ) ),
			self::part( 'return', __( 'Returns', 'loyalaxis' ), __( 'Write here how many days a customer has to return a product, in what condition it must be, and who pays for sending it back.', 'loyalaxis' ) ),
			self::part( 'user', __( 'Your account', 'loyalaxis' ), __( 'Write here who can open an account, and what a customer has to do when somebody else has used it.', 'loyalaxis' ) ),
			self::part( 'info', __( 'Changes to these terms', 'loyalaxis' ), __( 'Write here how you announce a change, and from when it applies to new orders.', 'loyalaxis' ) ),
		) );
	}

	private static function service_terms(): array {
		return self::legal( __( 'Terms and conditions', 'loyalaxis' ), 'scale', array(), array(
			self::part( 'briefcase', __( 'Scope of the service', 'loyalaxis' ), __( 'Write here what your service covers and what is agreed separately.', 'loyalaxis' ) ),
			self::part( 'calendar', __( 'Appointments', 'loyalaxis' ), __( 'Write here how an appointment is booked, and until when it can be changed or cancelled free of charge.', 'loyalaxis' ) ),
			self::part( 'card', __( 'Fees and payment', 'loyalaxis' ), __( 'Write here how fees are calculated and when they are due.', 'loyalaxis' ) ),
			self::part( 'book', __( 'Content of this website', 'loyalaxis' ), __( 'The articles on this website give general information. They do not replace advice about your own case.', 'loyalaxis' ) ),
		) );
	}

	private static function privacy( bool $shop ): array {
		$time = __( 'Write the period', 'loyalaxis' );
		$rows = $shop ? array(
			array( 'icon' => 'user', 'title' => __( 'Name and phone number', 'loyalaxis' ), 'why' => __( 'Delivery and questions about the order', 'loyalaxis' ), 'who' => __( 'Our staff and the delivery company', 'loyalaxis' ), 'time' => $time ),
			array( 'icon' => 'pin', 'title' => __( 'Address', 'loyalaxis' ), 'why' => __( 'Sending the order', 'loyalaxis' ), 'who' => __( 'Our staff and the delivery company', 'loyalaxis' ), 'time' => $time ),
			array( 'icon' => 'cart', 'title' => __( 'Orders', 'loyalaxis' ), 'why' => __( 'Invoices, returns and support', 'loyalaxis' ), 'who' => __( 'Our staff', 'loyalaxis' ), 'time' => $time ),
			array( 'icon' => 'card', 'title' => __( 'Payment', 'loyalaxis' ), 'why' => __( 'Confirming that the order is paid', 'loyalaxis' ), 'who' => __( 'The payment service', 'loyalaxis' ), 'time' => $time ),
		) : array(
			array( 'icon' => 'user', 'title' => __( 'Name and phone number', 'loyalaxis' ), 'why' => __( 'Answering your message', 'loyalaxis' ), 'who' => __( 'Only the staff who work on your request.', 'loyalaxis' ), 'time' => $time ),
			array( 'icon' => 'mail', 'title' => __( 'Your message', 'loyalaxis' ), 'why' => __( 'Working on your request', 'loyalaxis' ), 'who' => __( 'Only the staff who work on your request.', 'loyalaxis' ), 'time' => $time ),
		);
		$table = array( 'data-use', array( 'title' => __( 'What we store', 'loyalaxis' ), 'items' => $rows, 'tint' => true ) );

		return self::legal( __( 'Privacy policy', 'loyalaxis' ), 'shield', array(), array(
			self::part( 'users', __( 'Who sees it', 'loyalaxis' ), $shop
				? __( 'Our staff, the delivery company and the payment service, each only as far as the order needs it.', 'loyalaxis' )
				: __( 'Only the staff who work on your request.', 'loyalaxis' ) ),
			self::part( 'gear', __( 'Cookies', 'loyalaxis' ), __( 'The website stores small files in your browser, for example to keep you logged in. You can delete them in the browser settings.', 'loyalaxis' ) ),
			self::part( 'user', __( 'Your data', 'loyalaxis' ), __( 'Contact us if you want to see, correct or delete the information we hold about you.', 'loyalaxis' ) ),
			self::part( 'info', __( 'Changes to this page', 'loyalaxis' ), __( 'Write here how you tell customers about a change.', 'loyalaxis' ) ),
		), array( $table ) );
	}
}
