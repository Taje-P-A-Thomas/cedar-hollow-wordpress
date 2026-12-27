<?php
/**
 * Plugin Name: Cedar Hollow enhancements
 * Description: A search description, a concept-site label, a tidier phone header and a My Account page that shows one form at a time. Built by Taje Thomas.
 * Version: 1.1.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'TAJE_SITE_DESC', 'Cedar Hollow Residents Association: community news, events, dues and resources for residents in one easy place. A concept site by Taje Thomas.' );
define( 'TAJE_SITE_IMG', '' );

/* ---- Shared portfolio extras: search description + concept label ---- */
if ( ! function_exists( 'taje_polish_meta' ) ) {
	function taje_polish_desc() {
		$d = TAJE_SITE_DESC;
		if ( is_singular() && ! is_front_page() ) {
			$p = get_queried_object();
			$t = '';
			if ( $p && ! empty( $p->post_excerpt ) ) {
				$t = $p->post_excerpt;
			} elseif ( $p && ! empty( $p->post_content ) ) {
				$t = $p->post_content;
			}
			$t = trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $t ) ) ) );
			if ( strlen( $t ) > 60 ) {
				$d = wp_html_excerpt( $t, 155, '…' );
			}
		}
		return $d;
	}
	function taje_polish_meta() {
		if ( is_admin() ) {
			return;
		}
		$d     = esc_attr( taje_polish_desc() );
		$title = esc_attr( wp_get_document_title() );
		echo "\n" . '<meta name="description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n" . '<meta property="og:description" content="' . esc_attr( $d ) . '">' . "\n";
		echo '<meta property="og:type" content="website">' . "\n" . '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . "\">\n";
		if ( TAJE_SITE_IMG ) {
			echo '<meta property="og:image" content="' . esc_url( home_url( TAJE_SITE_IMG ) ) . "\">\n<meta name=\"twitter:card\" content=\"summary_large_image\">\n";
		}
	}
	add_action( 'wp_head', 'taje_polish_meta', 1 );

	function taje_polish_label() {
		if ( is_admin() ) {
			return;
		}
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> designed and built by Taje Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
		echo '<style>.taje-concept-note{background:#14141a;color:#ececf1;font:500 13px/1.5 system-ui,-apple-system,"Segoe UI",sans-serif;text-align:center;padding:12px 16px;margin:0}.taje-concept-note span{display:inline-block;background:#ececf1;color:#14141a;font-weight:700;letter-spacing:.04em;text-transform:uppercase;font-size:11px;padding:2px 8px;border-radius:999px;margin-right:6px}</style>';
	// Dropdown parents that link to "#": point them at their first sub-page so tapping them goes somewhere.
		echo '<script>document.querySelectorAll(\'li.menu-item-has-children > a[href="#"]\').forEach(function(a){var s=a.parentNode.querySelector(".sub-menu a[href]:not([href=\\"#\\"])");if(s){a.setAttribute("href",s.getAttribute("href"));}});</script>';
	}
	add_action( 'wp_footer', 'taje_polish_label', 99 );

	// Status of the one-time clean-ups (counts only), for checking the changes went through.
	add_action(
		'template_redirect',
		function () {
			if ( ! isset( $_GET['taje_polish_report'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only query value used for display; nothing is saved.
				return;
			}
			global $wpdb;
			$rows = $wpdb->get_results( "SELECT option_name, option_value FROM {$wpdb->options} WHERE option_name LIKE 'taje\\_%\\_v1'", ARRAY_A );
			wp_send_json(
				array(
					'site'   => get_bloginfo( 'name' ),
					'polish' => '1.0.0',
					'runs'   => $rows,
				)
			);
		}
	);
}

/* ---- Phone header, spacing and tap targets ---- */
add_action(
	'wp_head',
	function () {
		if ( is_admin() ) {
			return;
		}
		echo '<style id="cedar-hollow-enhancements">'
			. '@media (max-width:600px){.site-logo .site-title,.site-logo a,.site-logo p{font-size:clamp(15px,4.6vw,19px)!important;line-height:1.2!important}'
			. '.site-logo{max-width:calc(100% - 64px)}main .wp-block-cover p,main .wp-block-group p{padding-left:4px;padding-right:4px}}'
			. '.navbar-toggle,.menu-mobile-toggle{min-width:44px;min-height:44px}'
			. 'footer a,.site-footer a,.metaslider .flex-control-nav a,.metaslider .flex-direction-nav a{display:inline-block;min-height:24px;min-width:24px;line-height:24px}'
			. '.ch-tabs{display:flex;flex-wrap:wrap;gap:8px;margin:0 0 20px}.ch-tabs button{min-height:44px;padding:0 18px;border-radius:999px;border:1px solid #1f4d3a;background:#fff;color:#1f4d3a;font:600 15px/1 inherit;cursor:pointer}'
			. '.ch-tabs button[aria-selected="true"]{background:#1f4d3a;color:#fff}.ch-hide{display:none!important}'
			. '</style>';
	},
	30
);

/* ---- My Account: one form at a time, plain labels, typo fixed ---- */
add_action(
	'wp_footer',
	function () {
		if ( is_admin() || ! is_page() ) {
			return;
		}
		?>
<script>
(function(){
	var loggedIn = <?php echo wp_json_encode( is_user_logged_in() ); ?>;
	var names = {'Please Signup':'Create an account','Please Login':'Log in','Forgot Password':'Forgot password','Change Password':'Change password'};
	function blockFor(el){
		var n = el;
		while (n && n !== document.body) {
			if (n.querySelectorAll && n.querySelectorAll('button,input[type=submit]').length === 1 && n.querySelector('input')) { return n; }
			n = n.parentElement;
		}
		return null;
	}
	var found = [];
	document.querySelectorAll('main *').forEach(function(el){
		if (el.children.length) { return; }
		var t = (el.textContent || '').trim();
		if (names[t]) { var b = blockFor(el); if (b) { el.textContent = names[t]; found.push({key:t, label:names[t], block:b}); } }
	});
	var walk = document.createTreeWalker(document.querySelector('main') || document.body, NodeFilter.SHOW_TEXT);
	while (walk.nextNode()) { var tn = walk.currentNode; if (tn.nodeValue.indexOf('Dont have account?') > -1) { tn.nodeValue = tn.nodeValue.replace('Dont have account?', "Don\u2019t have an account?"); } }
	if (found.length < 3) { return; }
	var show = found.filter(function(f){ return loggedIn ? f.key === 'Change Password' : f.key !== 'Change Password'; });
	found.forEach(function(f){ if (show.indexOf(f) < 0) { f.block.classList.add('ch-hide'); } });
	if (show.length < 2) { return; }
	var order = ['Please Login','Please Signup','Forgot Password'];
	show.sort(function(a,b){ return order.indexOf(a.key) - order.indexOf(b.key); });
	var bar = document.createElement('div'); bar.className = 'ch-tabs'; bar.setAttribute('role','tablist');
	function pick(i){
		show.forEach(function(f,j){ f.block.classList.toggle('ch-hide', i !== j); f.btn.setAttribute('aria-selected', i === j ? 'true' : 'false'); });
	}
	show.forEach(function(f,i){
		var b = document.createElement('button'); b.type = 'button'; b.setAttribute('role','tab'); b.textContent = f.label;
		b.addEventListener('click', function(){ pick(i); }); f.btn = b; bar.appendChild(b);
	});
	var first = found[0].block; first.parentNode.insertBefore(bar, first);
	var want = /register|signup/.test(location.hash) ? 1 : 0;
	pick(want);
	document.querySelectorAll('a').forEach(function(a){
		var t = (a.textContent || '').trim().toUpperCase();
		if (t === 'SIGNUP' || t === 'SIGN UP') { a.addEventListener('click', function(e){ e.preventDefault(); pick(1); }); }
		if (t === 'LOST YOUR PASSWORD') { a.textContent = 'Forgot your password?'; a.addEventListener('click', function(e){ e.preventDefault(); pick(2); }); }
	});
})();
</script>
		<?php
	},
	50
);
