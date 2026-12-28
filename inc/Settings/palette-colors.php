<?php
/**
 * Built-in color palettes. Each has a light and a dark variant with every token of Palettes::TOKENS.
 * `php tools/check-palettes.php` tests the contrast of all of them.
 *
 * @package LoyalAxis
 */

defined( 'ABSPATH' ) || exit;

$loyalaxis_palette = static function ( $name, array $light, array $dark ) {
	$keys = array( 'primary', 'secondary', 'accent', 'bg', 'surface', 'card', 'text', 'muted', 'border', 'button', 'link', 'success', 'warning', 'error', 'header_bg', 'footer_bg' );

	return array( 'name' => $name, 'light' => array_combine( $keys, $light ), 'dark' => array_combine( $keys, $dark ) );
};

return array(
	'loyalaxis'     => $loyalaxis_palette(
		__( 'LoyalAxis', 'loyalaxis' ),
		array( '#0f5f57', '#2f6f8f', '#c8431c', '#ffffff', '#f1f5f4', '#ffffff', '#1c2326', '#5a666a', '#dde4e2', '#0f5f57', '#0f5f57', '#1d7a46', '#8a5a00', '#c02626', '#ffffff', '#12302d' ),
		array( '#5cc4b6', '#7fb8d6', '#ff8a65', '#101716', '#192321', '#162020', '#e7eeec', '#a0b0ac', '#2b3936', '#5cc4b6', '#74d1c4', '#63c98c', '#e6b450', '#ff8a80', '#131c1b', '#0b1110' )
	),
	'minimal'       => $loyalaxis_palette(
		__( 'Modern Minimal', 'loyalaxis' ),
		array( '#1a1a1a', '#5c5c5c', '#b3261e', '#ffffff', '#f5f5f5', '#ffffff', '#171717', '#616161', '#e2e2e2', '#1a1a1a', '#1a1a1a', '#1e7a3e', '#8a5a00', '#b3261e', '#ffffff', '#171717' ),
		array( '#f2f2f2', '#b5b5b5', '#ff8f85', '#121212', '#1e1e1e', '#191919', '#f0f0f0', '#a8a8a8', '#333333', '#f2f2f2', '#f2f2f2', '#6fcf97', '#e8b84a', '#ff8f85', '#121212', '#0a0a0a' )
	),
	'neutral'       => $loyalaxis_palette(
		__( 'Elegant Neutral', 'loyalaxis' ),
		array( '#5b5146', '#7d6b57', '#8c4a2f', '#fdfcfa', '#f3efe9', '#ffffff', '#2b2723', '#6b6259', '#e4ddd3', '#5b5146', '#6d4f34', '#3f6f42', '#855800', '#a93226', '#fdfcfa', '#322d28' ),
		array( '#d8c7b0', '#b8a58c', '#e39c7c', '#191715', '#24211e', '#201d1a', '#efe9e1', '#b0a699', '#3a352f', '#d8c7b0', '#e0cdb2', '#8fc48f', '#e2b45c', '#f0968a', '#1c1917', '#110f0e' )
	),
	'blue'          => $loyalaxis_palette(
		__( 'Modern Blue', 'loyalaxis' ),
		array( '#1d4ed8', '#475b8f', '#c2410c', '#ffffff', '#f1f5fd', '#ffffff', '#152033', '#566079', '#dbe3f1', '#1d4ed8', '#1d4ed8', '#15803d', '#8f5b00', '#c81e1e', '#ffffff', '#13224a' ),
		array( '#8fb4ff', '#a7b6dc', '#ff9f68', '#0e1420', '#182133', '#141c2c', '#e6ecf8', '#9eabc6', '#2a3650', '#8fb4ff', '#a1c0ff', '#66d08f', '#ebb94f', '#ff8f8f', '#101725', '#090d17' )
	),
	'purple'        => $loyalaxis_palette(
		__( 'Soft Purple', 'loyalaxis' ),
		array( '#6b46b8', '#8a5a9e', '#b8336a', '#fefdff', '#f6f2fc', '#ffffff', '#271f36', '#695f7a', '#e6def2', '#6b46b8', '#6b46b8', '#2a7a4b', '#8c5900', '#bf2648', '#fefdff', '#2c2142' ),
		array( '#c3a8f7', '#d3aee0', '#f593b8', '#15111d', '#211b2e', '#1c1727', '#eee9f7', '#ada3c0', '#372e49', '#c3a8f7', '#cfb8fa', '#7bcf9d', '#e8b95a', '#ff92a5', '#181321', '#0e0b14' )
	),
	'green'         => $loyalaxis_palette(
		__( 'Fresh Green', 'loyalaxis' ),
		array( '#1b7340', '#4c7a3f', '#b84a14', '#ffffff', '#f0f7f1', '#ffffff', '#17251c', '#56675b', '#d9e6db', '#1b7340', '#1b7340', '#1b7340', '#8a5a00', '#c02a2a', '#ffffff', '#14321f' ),
		array( '#74d398', '#a5cf94', '#ffa06f', '#0f1712', '#18241c', '#141f18', '#e6f1e9', '#9db1a3', '#293a2e', '#74d398', '#8bdcaa', '#74d398', '#e8ba52', '#ff9088', '#111b15', '#0a100c' )
	),
	'earth'         => $loyalaxis_palette(
		__( 'Warm Earth', 'loyalaxis' ),
		array( '#8f4a26', '#6d6a34', '#a8371f', '#fffdf9', '#f8f0e5', '#ffffff', '#33241a', '#73604f', '#eaddcb', '#8f4a26', '#8a4522', '#4a6f33', '#855700', '#b02a1c', '#fffdf9', '#3a271b' ),
		array( '#eba679', '#c9c583', '#ff9a7f', '#1a130e', '#271d16', '#211812', '#f5e9dd', '#bda995', '#40322a', '#eba679', '#f0b48d', '#a5cb86', '#e9b750', '#ff9686', '#1d1510', '#110c08' )
	),
	'luxury'        => $loyalaxis_palette(
		__( 'Luxury Dark', 'loyalaxis' ),
		array( '#74591a', '#4a4a55', '#8c2f39', '#fbfaf7', '#f1eee6', '#ffffff', '#1d1b18', '#655f55', '#e0dacb', '#2a2620', '#74591a', '#35703f', '#805600', '#a3262f', '#1c1a17', '#1c1a17' ),
		array( '#d9b65c', '#b9b3a6', '#e58a92', '#0f0e0c', '#1c1a16', '#171512', '#f3eee2', '#b0a894', '#35312a', '#d9b65c', '#e2c273', '#87c793', '#e5b54d', '#f08f95', '#12110e', '#080706' )
	),
	'ocean'         => $loyalaxis_palette(
		__( 'Ocean Blue', 'loyalaxis' ),
		array( '#0b6382', '#1f7a7a', '#c2410c', '#ffffff', '#edf6f9', '#ffffff', '#102a35', '#50666f', '#d4e4ea', '#0b6382', '#0b6382', '#1a7a4c', '#8a5a00', '#bd2a2a', '#ffffff', '#0a3040' ),
		array( '#6cc6e4', '#7fd1cb', '#ffa071', '#0b161b', '#13232b', '#101e25', '#e2f0f5', '#98b1bb', '#243a44', '#6cc6e4', '#83d0ea', '#6fcf9f', '#e8b953', '#ff918b', '#0d1a20', '#070f13' )
	),
	'vibrant'       => $loyalaxis_palette(
		__( 'Vibrant E-commerce', 'loyalaxis' ),
		array( '#c81e4a', '#5a3fc0', '#c2410c', '#ffffff', '#f7f5f8', '#ffffff', '#1f1a24', '#665f6e', '#e6e1ea', '#c81e4a', '#b81a43', '#13803f', '#8f5b00', '#b91c1c', '#ffffff', '#241b33' ),
		array( '#ff86a3', '#b4a2ff', '#ffa15e', '#131017', '#201b27', '#1a1621', '#f2edf5', '#aea5b8', '#37303f', '#ff86a3', '#ff9bb3', '#65d391', '#f0bb49', '#ff8f8f', '#16121b', '#0c0a0f' )
	),
	'blueprint'     => $loyalaxis_palette(
		__( 'Blueprint', 'loyalaxis' ),
		array( '#1b3a9c', '#4a5c91', '#f5b700', '#ffffff', '#eff2fa', '#ffffff', '#101a38', '#54607f', '#d6dced', '#1b3a9c', '#1b3a9c', '#1d7a46', '#865900', '#bf2626', '#ffffff', '#0d1c4d' ),
		array( '#a3b8ff', '#a9b6da', '#ffce3d', '#0a1024', '#131b36', '#10182f', '#e8ecfa', '#a2adcb', '#29345a', '#a3b8ff', '#b3c4ff', '#6fd09a', '#ebbb52', '#ff9490', '#0c1329', '#070c1c' )
	),
	'corporate'     => $loyalaxis_palette(
		__( 'Professional Corporate', 'loyalaxis' ),
		array( '#1f3f66', '#4b647f', '#a63d2f', '#ffffff', '#f3f5f8', '#ffffff', '#1a2430', '#586472', '#dce2e9', '#1f3f66', '#24507f', '#2b7346', '#865900', '#b32d2d', '#ffffff', '#182a40' ),
		array( '#93b8e3', '#a9bccf', '#f09a8a', '#10151b', '#1a222b', '#161d25', '#e7ecf2', '#a1aebc', '#2c3742', '#93b8e3', '#a5c5ea', '#7bcb98', '#e4b557', '#f79490', '#121820', '#0a0e12' )
	),
);
