<?php

namespace LoyalAxisTheme;

defined( 'ABSPATH' ) || exit;

/** Inline line icons on a 24 px grid. Categories and Elementor widgets refer to them by name. */
final class Icons {

	const PATHS = array(
		'search'      => '<circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/>',
		'cart'        => '<path d="M3 4h2l2.4 11h10.2L20 7H6"/><circle cx="9" cy="19.5" r="1.5"/><circle cx="16.5" cy="19.5" r="1.5"/>',
		'user'        => '<circle cx="12" cy="8" r="4"/><path d="M4.5 20c1-4 4-5.5 7.5-5.5s6.5 1.5 7.5 5.5"/>',
		'sun'         => '<circle cx="12" cy="12" r="4"/><path d="M12 2.5v2M12 19.5v2M2.5 12h2M19.5 12h2M5.3 5.3l1.4 1.4M17.3 17.3l1.4 1.4M18.7 5.3l-1.4 1.4M6.7 17.3l-1.4 1.4"/>',
		'moon'        => '<path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5z"/>',
		'logout'      => '<path d="M14 4.5H6v15h8M11 12h9.5M17 8.5l3.5 3.5-3.5 3.5"/>',
		'printer'     => '<path d="M7 8V3.5h10V8M7 17H4.5a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h13a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1H17M7 14h10v6.5H7z"/>',
		'info'        => '<circle cx="12" cy="12" r="8.5"/><path d="M12 11v5.5M12 7.8h.01"/>',
		'menu'        => '<path d="M4 7h16M4 12h16M4 17h16"/>',
		'close'       => '<path d="m6 6 12 12M18 6 6 18"/>',
		'home'        => '<path d="m4 11 8-7 8 7v9h-5.5v-6h-5v6H4z"/>',
		'grid'        => '<rect x="4" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"/><rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"/><rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"/>',
		'list'        => '<rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 3h6v3H9zM8.5 11h7M8.5 15h7"/>',
		'phone'       => '<path d="M5 4h4l1.5 4.5L8 10.5a12 12 0 0 0 5.5 5.5l2-2.5L20 15v4c0 1-1 1.5-2 1.5C10.5 20 4 13.5 3.5 6c0-1 .5-2 1.5-2z"/>',
		'pin'         => '<path d="M12 21c4.5-4.5 7-8 7-11a7 7 0 0 0-14 0c0 3 2.5 6.5 7 11z"/><circle cx="12" cy="10" r="2.5"/>',
		'mail'        => '<rect x="3.5" y="5.5" width="17" height="13" rx="2"/><path d="m4 7 8 6 8-6"/>',
		'clock'       => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3.5 2"/>',
		'plus'        => '<path d="M12 5v14M5 12h14"/>',
		'minus'       => '<path d="M5 12h14"/>',
		'trash'       => '<path d="M4.5 7h15M9 7V4.5h6V7M6.5 7l1 13h9l1-13M10 11v5M14 11v5"/>',
		'arrow'       => '<path d="M4.5 12h15M13.5 6l6 6-6 6"/>',
		'layers'      => '<path d="m12 4 8.5 4.5L12 13 3.5 8.5zM3.5 12.5 12 17l8.5-4.5M3.5 16.5 12 21l8.5-4.5"/>',
		'building'    => '<path d="M5 20.5v-17h9v17M14 9h5v11.5M3 20.5h18M8 7.5h3M8 11h3M8 14.5h3"/>',
		'ruler'       => '<path d="m3.5 15.5 12-12 5 5-12 12zM7 12l2 2M10 9l2 2M13 6l2 2"/>',
		'quote'       => '<path d="M10 7c-3 .8-5 3-5 6.5V17h5v-5H7.5M19 7c-3 .8-5 3-5 6.5V17h5v-5h-2.5"/>',
		'pause'       => '<path d="M9 6v12M15 6v12"/>',
		'chevron'     => '<path d="m9 5 7 7-7 7"/>',
		'filter'      => '<path d="M4 6h16M7 12h10M10 18h4"/>',
		'star'        => '<path d="m12 3.5 2.6 5.4 5.9.8-4.3 4.1 1 5.9-5.2-2.8-5.2 2.8 1-5.9L3.5 9.7l5.9-.8z"/>',
		'check'       => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'truck'       => '<path d="M3 6h11v10H3zM14 9.5h4l3 3.5v3h-7"/><circle cx="7.5" cy="17.5" r="2"/><circle cx="17" cy="17.5" r="2"/>',
		'moto'        => '<circle cx="6" cy="16.5" r="3"/><circle cx="18.5" cy="16.5" r="3"/><path d="M6 16.5h6.5l3-6.5H10L8.5 13M13.5 6h2.5l2.5 10.5M3 8h5v4H3z"/>',
		'box'         => '<path d="m12 3.5 8 4v9l-8 4-8-4v-9zM4 7.5l8 4 8-4M12 11.5v9M8 5.5l8 4"/>',
		'transfer'    => '<path d="M4 8.5h14M14.5 5 18 8.5 14.5 12M20 15.5H6M9.5 12 6 15.5 9.5 19"/>',
		'bank'        => '<path d="M4 9.5 12 4.5l8 5zM5 20h14M5 17h14M6.5 9.5V17M10.2 9.5V17M13.8 9.5V17M17.5 9.5V17"/>',
		'shield'      => '<path d="M12 3.5 19 6v5.5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6z"/><path d="m9 12 2.2 2.2L15.2 10"/>',
		'return'      => '<path d="M5 9h9.5a5 5 0 0 1 0 10H8"/><path d="M8.5 5.5 5 9l3.5 3.5"/>',
		'support'     => '<path d="M5 13v-1.5a7 7 0 0 1 14 0V13"/><rect x="3.5" y="12.5" width="4" height="6" rx="1.5"/><rect x="16.5" y="12.5" width="4" height="6" rx="1.5"/><path d="M18.5 18.5c0 2-2 2.5-4.5 2.5"/>',
		'calendar'    => '<rect x="4" y="5.5" width="16" height="15" rx="2"/><path d="M4 10h16M8.5 3.5v4M15.5 3.5v4"/>',
		'card'        => '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3 10h18M6.5 15h4"/>',
		'gift'        => '<path d="M4.5 11h15v9.5h-15zM3.5 7.5h17V11h-17zM12 7.5v13M12 7.5c-5 0-5-4.5-2.5-4 1.5.3 2.5 4 2.5 4s1-3.7 2.5-4c2.5-.5 2.5 4-2.5 4z"/>',
		'tag'         => '<path d="M4 4h8l8.5 8.5-8 8L4 12z"/><circle cx="8" cy="8" r="1.3"/>',
		'paw'         => '<ellipse cx="7" cy="10.5" rx="1.7" ry="2.3"/><ellipse cx="10.3" cy="6.5" rx="1.7" ry="2.4"/><ellipse cx="14" cy="6.5" rx="1.7" ry="2.4"/><ellipse cx="17.2" cy="10.5" rx="1.7" ry="2.3"/><path d="M12 11.5c-2.5 0-5 3-5 5.3 0 1.7 1.2 2.5 2.5 2.2 1.7-.4 3.3-.4 5 0 1.3.3 2.5-.5 2.5-2.2 0-2.3-2.5-5.3-5-5.3z"/>',
		'dog'         => '<path d="M7 5 4.5 6.5 4 12l3 .5M17 5l2.5 1.5.5 5.5-3 .5M7 5h10v8.5c0 3.5-2 6-5 6s-5-2.5-5-6z"/><path d="M9.8 10h.01M14.2 10h.01M10.5 13.5h3L12 15zM12 15v1.5"/>',
		'cat'         => '<path d="m5.5 4 3.5 3h6l3.5-3v9.5c0 4-2.8 6.5-6.5 6.5s-6.5-2.5-6.5-6.5z"/><path d="M9.5 12h.01M14.5 12h.01M11 15h2l-1 1zM3 13.5l3 .5M3 17l3.2-.8M21 13.5l-3 .5M21 17l-3.2-.8"/>',
		'bird'        => '<path d="M16 7.5a4 4 0 0 0-8 0v3.5c-1 4 1.5 7.5 5 7.5 4 0 6.5-3 6.5-7V9z"/><path d="m16 7.5 4-.5-2 2.5M12 7.5h.01M8 14l-4.5 4 5.5-.5M12 18.5V21M15 18v3M10 12c1 2 3 2.5 5 1.5"/>',
		'fish'        => '<path d="M3.5 12C6 8 9.5 6.5 13 6.5c3 0 5.5 2 7.5 5.5-2 3.5-4.5 5.5-7.5 5.5-3.5 0-7-1.5-9.5-5.5z"/><path d="M3.5 12 2 7.5M3.5 12 2 16.5M16 11h.01M12 9.5c1 1.5 1 3.5 0 5"/>',
		'bone'        => '<path d="M8.5 13.5 13.5 8.5c-1-2 .5-4 2.3-3.5.8.2 1.2 1 1.2 2 1 0 1.8.4 2 1.2.5 1.8-1.5 3.3-3.5 2.3l-5 5c1 2-.5 4-2.3 3.5-.8-.2-1.2-1-1.2-2-1 0-1.8-.4-2-1.2-.5-1.8 1.5-3.3 3.5-2.3z"/>',
		'bowl'        => '<path d="M3 11.5h18L19 19H5zM6 11.5c1-3.5 3.5-5 6-5s5 1.5 6 5"/><path d="M10 9h.01M13.5 9.5h.01"/>',
		'heart'       => '<path d="M12 20C6 15.5 3.5 12.5 3.5 9a4.3 4.3 0 0 1 8.5-1.3A4.3 4.3 0 0 1 20.5 9c0 3.5-2.5 6.5-8.5 11z"/>',
		'pulse'       => '<path d="M3 12.5h4l2-6 4 12 2.5-6H21"/>',
		'tooth'       => '<path d="M8 4c-3 0-4.5 2.5-4 5.5.5 3 1.5 4.5 2 7.5.4 2.5 2.7 3.5 3.3 1l1-4c.3-1.3 1.1-1.3 1.4 0l1 4c.6 2.5 2.9 1.5 3.3-1 .5-3 1.5-4.5 2-7.5.5-3-1-5.5-4-5.5-1.5 0-2 1-3 1s-1.5-1-3-1z"/>',
		'stethoscope' => '<path d="M6 4H4.5v5a4.5 4.5 0 0 0 9 0V4H12M9 13.5V16a5 5 0 0 0 10 0v-2.5"/><circle cx="19" cy="11.5" r="2"/>',
		'users'       => '<circle cx="9" cy="8.5" r="3.5"/><path d="M2.5 19.5c.7-3.5 3-5 6.5-5s5.8 1.5 6.5 5M15.5 5.5a3.5 3.5 0 0 1 0 6M18 15c2 .7 3 2.2 3.5 4.5"/>',
		'briefcase'   => '<rect x="3.5" y="7.5" width="17" height="12" rx="2"/><path d="M8.5 7.5v-3h7v3M3.5 12.5h17M12 11.5v2.5"/>',
		'scale'       => '<path d="M12 4v16M7.5 20h9M5 7h14M5 7l-2.5 6.5h5zM19 7l-2.5 6.5h5z"/>',
		'chart'       => '<path d="M4 4v16h16M8 16v-4M12.5 16V8M17 16v-6"/>',
		'gear'        => '<circle cx="12" cy="12" r="3"/><path d="M12 3.5v3M12 17.5v3M3.5 12h3M17.5 12h3M6 6l2.1 2.1M15.9 15.9 18 18M18 6l-2.1 2.1M8.1 15.9 6 18"/>',
		'engine'      => '<path d="M7 9V7h7v2h2.5l2 2H20v7h-1.5l-2 1.5H9L7 17H5V9zM3 10.5v5M10.5 7V5M8.5 5h4"/>',
		'brake'       => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="3"/><path d="M12 6h.01M17.2 9h.01M17.2 15h.01M12 18h.01M6.8 15h.01M6.8 9h.01"/>',
		'battery'     => '<rect x="3.5" y="8" width="17" height="11" rx="1.5"/><path d="M7 8V5.5h3V8M14 8V5.5h3V8M7 13.5h3M14 13.5h3M15.5 12v3"/>',
		'oil'         => '<path d="M12 3.5c3.5 4.5 5.5 7.5 5.5 10.5a5.5 5.5 0 0 1-11 0c0-3 2-6 5.5-10.5z"/><path d="M9.5 14.5a2.5 2.5 0 0 0 2.5 2.5"/>',
		'tire'        => '<circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4"/><path d="M12 8v8M8.5 10l7 4M15.5 10l-7 4"/>',
		'lamp'        => '<path d="M11 6h4c3 0 5 2.5 5 6s-2 6-5 6h-4zM11 6c-2 1.5-3 3.5-3 6s1 4.5 3 6M3 8.5l3 .5M2.5 12H6M3 15.5l3-.5"/>',
		'car'         => '<path d="m5 11 2-5h10l2 5M3.5 11h17v6h-17zM6 17v2M18 17v2M7 14h.01M17 14h.01"/>',
		'device'      => '<rect x="7" y="3" width="10" height="18" rx="2"/><path d="M11 18h2"/>',
		'shirt'       => '<path d="m8.5 4-5 3 2 4 2-1v10h9V10l2 1 2-4-5-3c-.5 1.5-2 2.5-3.5 2.5S9 5.5 8.5 4z"/>',
		'sofa'        => '<path d="M5 11V7.5A2 2 0 0 1 7 5.5h10a2 2 0 0 1 2 2V11M5 11a2 2 0 0 0-2 2v5h18v-5a2 2 0 0 0-4 0v1.5H7V13a2 2 0 0 0-2-2zM5.5 18v2M18.5 18v2"/>',
		'beauty'      => '<path d="M9 11V6l3-2.5V11M8 11h5v3H8zM7 14h7v6.5H7zM17 8.5v12M16 20.5h2"/>',
		'book'        => '<path d="M12 6.5C10 5 7.5 4.5 4 4.5v14c3.5 0 6 .5 8 2 2-1.5 4.5-2 8-2v-14c-3.5 0-6 .5-8 2zM12 6.5v14"/>',
		'toy'         => '<rect x="4" y="12" width="7" height="7" rx="1"/><rect x="13" y="12" width="7" height="7" rx="1"/><rect x="8.5" y="4" width="7" height="7" rx="1"/>',
		'locate'      => '<circle cx="12" cy="12" r="6.5"/><circle cx="12" cy="12" r="2"/><path d="M12 2.5v3M12 18.5v3M2.5 12h3M18.5 12h3"/>',
		'play'        => '<path d="M8 5.5v13a.7.7 0 0 0 1.1.6l9.6-6.5a.7.7 0 0 0 0-1.2L9.1 4.9A.7.7 0 0 0 8 5.5z"/>',
		'lock'        => '<rect x="5" y="10.5" width="14" height="10" rx="2"/><path d="M8 10.5V8a4 4 0 0 1 8 0v2.5M12 14.5v2.5"/>',
		'headphones'  => '<path d="M4 15v-3a8 8 0 0 1 16 0v3"/><rect x="3.5" y="13.5" width="4.5" height="7" rx="1.8"/><rect x="16" y="13.5" width="4.5" height="7" rx="1.8"/>',
		'file'        => '<path d="M6 3.5h8l4.5 4.5v12.5H6zM14 3.5V8h4.5M9 13h6.5M9 16.5h6.5"/>',
		'download'    => '<path d="M12 4v11M7.5 10.5 12 15l4.5-4.5M4.5 17v3h15v-3"/>',
		'quiz'        => '<rect x="4" y="3.5" width="16" height="17" rx="2"/><path d="m7.5 8.5 1.3 1.3L11 7.5M13.5 9H17M7.5 15l1.3 1.3L11 14M13.5 15.5H17"/>',
		'pencil'      => '<path d="m4 20 1-4.5L16.5 4 20 7.5 8.5 19zM14 6.5 17.5 10"/>',
		'certificate' => '<circle cx="12" cy="9.5" r="5.5"/><path d="m8.5 14-1.5 7 5-2.5L17 21l-1.5-7M10 9.5l1.4 1.4L14 8.2"/>',
		'cap'         => '<path d="m2.5 9.5 9.5-5 9.5 5-9.5 5zM6.5 12v4.5c1.5 1.6 3.3 2.3 5.5 2.3s4-.7 5.5-2.3V12M21.5 9.5v6"/>',
		'code'        => '<path d="M8.5 7 3.5 12l5 5M15.5 7l5 5-5 5M13.5 4.5l-3 15"/>',
		'palette'     => '<path d="M12 3.5a8.5 8.5 0 1 0 0 17c1.5 0 2-1 1.6-2.2-.5-1.5.4-2.8 2-2.8h2.2a2.7 2.7 0 0 0 2.7-2.7C20.5 7.5 16.7 3.5 12 3.5z"/><path d="M7.8 12h.01M9.5 8h.01M14 7.5h.01"/>',
		'camera'      => '<path d="M4 7.5h3.5L9 5h6l1.5 2.5H20a1 1 0 0 1 1 1V18a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V8.5a1 1 0 0 1 1-1z"/><circle cx="12" cy="13" r="3.5"/>',
		'language'    => '<path d="M3.5 6h9M8 4v2M10.5 6c-.7 4-3 6.5-6.5 8M5.5 9c1 2.2 2.8 3.8 5 5M12 20l4-9.5 4 9.5M13.4 17h5.2"/>',
		'music'       => '<path d="M9 17.5V5.5l10.5-2v12"/><circle cx="6.5" cy="17.5" r="2.5"/><circle cx="17" cy="15.5" r="2.5"/>',
		'chef'        => '<path d="M7 14.5a4 4 0 0 1-.5-8 5.5 5.5 0 0 1 11 0 4 4 0 0 1-.5 8v5.5H7zM7 17h10M10 14.5v-2M14 14.5v-2"/>',
		'windows'     => '<path d="M4 6.5 11 5.5v6H4zM13 5.2l7-1v7.3h-7zM4 12.7h7v6L4 17.7zM13 12.7h7V20l-7-1z"/>',
		'android'     => '<path d="M5 17a7 7 0 0 1 14 0zM8 10.8 6.5 8M16 10.8 17.5 8M9.2 14.2h.01M14.8 14.2h.01"/>',
		'apple'       => '<path d="M12 8c1.2 0 2-.8 3.5-.8 1.6 0 2.9.8 3.7 2-3 1.7-2.5 5.8.6 7-1 2.4-2.4 4.3-4 4.3-1.3 0-1.8-.7-3.3-.7s-2 .7-3.3.7C6.5 20.5 4 16.5 4 13c0-3.5 2.3-5.7 4.7-5.7C10 7.3 11 8 12 8zM12 5.5c0-1.7 1.3-3 3-3"/>',
		'linux'       => '<path d="M4 5.5h16v13H4zM7.5 9.5 10 12l-2.5 2.5M12 15h4.5"/>',
		'instagram'   => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.7"/><path d="M16.7 7.3h.01"/>',
		'telegram'    => '<path d="M20.5 4.5 3.5 11.5l5 2 2 6 3-4 4.5 3.5zM8.5 13.5l8-6"/>',
		'whatsapp'    => '<path d="m4 20 1.3-4A8 8 0 1 1 8.2 19z"/><path d="M9 9c0 3.5 2.5 6 6 6l.8-1.8-2-1-1 1c-1.2-.5-2-1.3-2.5-2.5l1-1-1-2z"/>',
		'linkedin'    => '<rect x="4" y="4" width="16" height="16" rx="2.5"/><path d="M8 10.5V16M8 8h.01M12 16v-5.5M12 13c0-3 4-3.3 4-.3V16"/>',
		'x'           => '<path d="M5 4.5h3.5L19 19.5h-3.5zM18.5 4.5 13 11M11 13.2 5.5 19.5"/>',
	);

	public static function get( string $name, int $size = 24 ): string {
		$path = self::PATHS[ $name ] ?? '';

		return $path === '' ? '' : '<svg class="la-icon la-icon-' . esc_attr( $name ) . '" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $path . '</svg>';
	}

	/** Names for a select control. */
	public static function choices(): array {
		$names = array_keys( self::PATHS );

		return array( '' => '—' ) + array_combine( $names, $names );
	}
}
