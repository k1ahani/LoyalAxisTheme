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

	private static function note( string $title ): array {
		return self::text( $title, __( 'Sample text. Replace it with the rules of your own business, and have it checked before you rely on it.', 'loyalaxis' ), true );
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

	private static function shop_terms(): array {
		return array(
			self::note( __( 'Terms and conditions', 'loyalaxis' ) ),
			self::text( __( 'Orders', 'loyalaxis' ), __( "An order is final once payment is confirmed.\n\nIf a product is out of stock after you have paid, we call you and return the full amount or send another product, as you prefer.", 'loyalaxis' ) ),
			self::text( __( 'Prices and payment', 'loyalaxis' ), __( 'The price shown when you place the order applies. Shipping is calculated separately and shown before payment.', 'loyalaxis' ) ),
			self::text( __( 'Delivery', 'loyalaxis' ), __( 'Write here how long delivery takes, which cities you deliver to, and what it costs.', 'loyalaxis' ) ),
			self::text( __( 'Returns', 'loyalaxis' ), __( 'Write here how many days a customer has to return a product, in what condition it must be, and who pays for sending it back.', 'loyalaxis' ) ),
		);
	}

	private static function service_terms(): array {
		return array(
			self::note( __( 'Terms and conditions', 'loyalaxis' ) ),
			self::text( __( 'Scope of the service', 'loyalaxis' ), __( 'Write here what your service covers and what is agreed separately.', 'loyalaxis' ) ),
			self::text( __( 'Appointments', 'loyalaxis' ), __( 'Write here how an appointment is booked, and until when it can be changed or cancelled free of charge.', 'loyalaxis' ) ),
			self::text( __( 'Fees and payment', 'loyalaxis' ), __( 'Write here how fees are calculated and when they are due.', 'loyalaxis' ) ),
			self::text( __( 'Content of this website', 'loyalaxis' ), __( 'The articles on this website give general information. They do not replace advice about your own case.', 'loyalaxis' ) ),
		);
	}

	private static function privacy( bool $shop ): array {
		return array(
			self::note( __( 'Privacy policy', 'loyalaxis' ) ),
			self::text( __( 'What we store', 'loyalaxis' ), $shop
				? __( 'Your name, phone number, address and orders, so that we can deliver what you buy and answer your questions.', 'loyalaxis' )
				: __( 'Your name, phone number and the message you send us, so that we can answer you.', 'loyalaxis' ) ),
			self::text( __( 'Who sees it', 'loyalaxis' ), $shop
				? __( 'Our staff, the delivery company and the payment service, each only as far as the order needs it.', 'loyalaxis' )
				: __( 'Only the staff who work on your request.', 'loyalaxis' ) ),
			self::text( __( 'Cookies', 'loyalaxis' ), __( 'The website stores small files in your browser, for example to keep you logged in. You can delete them in the browser settings.', 'loyalaxis' ) ),
			self::text( __( 'Your data', 'loyalaxis' ), __( 'Contact us if you want to see, correct or delete the information we hold about you.', 'loyalaxis' ) ),
		);
	}
}
