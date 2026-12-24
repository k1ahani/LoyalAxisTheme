<?php
/**
 * Content of the panel under the account link. Loaded on demand by account.js.
 *
 * @package LoyalAxis
 *
 * @var array $args login, links, back
 */

defined( 'ABSPATH' ) || exit;

use LoyalAxisTheme\Elements;
use LoyalAxisTheme\Icons;

if ( is_user_logged_in() ) :
	$user = wp_get_current_user();
	?>
	<p class="la-account-hello"><strong><?php echo esc_html( $user->display_name ); ?></strong><bdi><?php echo esc_html( $user->user_email ); ?></bdi></p>
	<ul class="la-account-links">
		<?php foreach ( $args['links'] as list( $url, $label, $icon ) ) : ?>
			<li><a href="<?php echo esc_url( $url ); ?>"><?php echo Icons::get( $icon, 20 ); // phpcs:ignore WordPress.Security.EscapeOutput ?><?php echo esc_html( $label ); ?></a></li>
		<?php endforeach; ?>
	</ul>
	<?php
	return;
endif;

$methods = (array) $args['login']['methods'];
$titles  = array(
	'sms'      => __( 'Phone number', 'loyalaxis' ),
	'email'    => __( 'Email code', 'loyalaxis' ),
	'password' => __( 'Password', 'loyalaxis' ),
);
?>
<h2 class="la-account-title"><?php esc_html_e( 'Log in', 'loyalaxis' ); ?></h2>
<?php if ( ! $methods ) : ?>
	<a class="la-btn" href="<?php echo esc_url( Elements::account_url() ); ?>"><?php esc_html_e( 'Go to the login page', 'loyalaxis' ); ?></a>
<?php endif; ?>
<?php if ( count( $methods ) > 1 ) : ?>
	<div class="la-login-tabs" role="tablist">
		<?php foreach ( $methods as $i => $method ) : ?>
			<button type="button" role="tab" id="la-login-tab-<?php echo esc_attr( $method ); ?>" aria-controls="la-login-<?php echo esc_attr( $method ); ?>" aria-selected="<?php echo $i ? 'false' : 'true'; ?>"><?php echo esc_html( $titles[ $method ] ); ?></button>
		<?php endforeach; ?>
	</div>
<?php endif; ?>

<?php foreach ( $methods as $i => $method ) : ?>
	<form id="la-login-<?php echo esc_attr( $method ); ?>" class="la-login" method="post" data-la-login="<?php echo esc_attr( $method ); ?>"
		<?php echo $method === 'password' ? 'action="' . esc_url( Elements::account_url() ) . '"' : ''; ?><?php echo $i ? ' hidden' : ''; ?>>
		<?php if ( $method === 'sms' ) : ?>
			<label for="la-login-phone"><?php esc_html_e( 'Phone number', 'loyalaxis' ); ?></label>
			<input id="la-login-phone" name="phone" type="tel" dir="ltr" autocomplete="tel" inputmode="tel" required>
		<?php else : ?>
			<label for="la-login-user-<?php echo esc_attr( $method ); ?>"><?php esc_html_e( 'Email or username', 'loyalaxis' ); ?></label>
			<input id="la-login-user-<?php echo esc_attr( $method ); ?>" name="username" type="text" dir="ltr" autocomplete="username" required>
			<label for="la-login-pass-<?php echo esc_attr( $method ); ?>"><?php esc_html_e( 'Password', 'loyalaxis' ); ?></label>
			<input id="la-login-pass-<?php echo esc_attr( $method ); ?>" name="password" type="password" dir="ltr" autocomplete="current-password" required>
		<?php endif; ?>
		<label class="la-login-remember"><input type="checkbox" name="rememberme" value="forever" checked> <?php esc_html_e( 'Stay logged in on this device', 'loyalaxis' ); ?></label>
		<?php if ( $method === 'password' ) : ?>
			<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce', false ); ?>
			<input type="hidden" name="redirect" value="<?php echo esc_url( $args['back'] !== '' ? $args['back'] : Elements::account_url() ); ?>">
			<button type="submit" class="la-btn" name="login" value="1"><?php esc_html_e( 'Log in', 'loyalaxis' ); ?></button>
		<?php else : ?>
			<button type="submit" class="la-btn"><?php esc_html_e( 'Send the code', 'loyalaxis' ); ?></button>
		<?php endif; ?>
	</form>
<?php endforeach; ?>

<?php if ( array_diff( $methods, array( 'password' ) ) ) : ?>
	<form class="la-login" data-la-login="code" hidden>
		<p data-la-login-info></p>
		<label for="la-login-code"><?php esc_html_e( 'Code', 'loyalaxis' ); ?></label>
		<input id="la-login-code" name="code" type="text" dir="ltr" inputmode="numeric" autocomplete="one-time-code" maxlength="8" required>
		<button type="submit" class="la-btn"><?php esc_html_e( 'Confirm', 'loyalaxis' ); ?></button>
		<div class="la-login-row"><button type="button" class="la-login-link" data-la-login-again></button><button type="button" class="la-login-link" data-la-login-back><?php esc_html_e( 'Change the number or email', 'loyalaxis' ); ?></button></div>
	</form>
	<form class="la-login" data-la-login="name" hidden>
		<p><?php esc_html_e( 'One last step: tell us your name.', 'loyalaxis' ); ?></p>
		<label for="la-login-first"><?php esc_html_e( 'First name', 'loyalaxis' ); ?></label>
		<input id="la-login-first" name="firstname" type="text" autocomplete="given-name" required>
		<label for="la-login-last"><?php esc_html_e( 'Last name', 'loyalaxis' ); ?></label>
		<input id="la-login-last" name="lastname" type="text" autocomplete="family-name" required>
		<?php if ( ! empty( $args['login']['ask_email'] ) ) : ?>
			<label for="la-login-email"><?php esc_html_e( 'Email', 'loyalaxis' ); ?></label>
			<input id="la-login-email" name="email" type="email" dir="ltr" autocomplete="email" required>
		<?php endif; ?>
		<button type="submit" class="la-btn"><?php esc_html_e( 'Finish', 'loyalaxis' ); ?></button>
	</form>
<?php endif; ?>
<p class="la-login-error" role="alert" hidden></p>

<div class="la-login-row">
	<?php if ( ! empty( $args['login']['lost_url'] ) && in_array( 'password', $methods, true ) ) : ?>
		<a href="<?php echo esc_url( $args['login']['lost_url'] ); ?>"><?php esc_html_e( 'Forgot your password?', 'loyalaxis' ); ?></a>
	<?php endif; ?>
	<?php if ( ! empty( $args['login']['register_url'] ) ) : ?>
		<a href="<?php echo esc_url( $args['login']['register_url'] ); ?>"><?php esc_html_e( 'Create an account', 'loyalaxis' ); ?></a>
	<?php endif; ?>
</div>
