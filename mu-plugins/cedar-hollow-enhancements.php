<?php
/**
 * Plugin Name: Cedar Hollow enhancements
 * Description: A search description, a concept-site label, a tidier phone header, a My Account page that shows one form at a time, and lighter pages that only load what they use. Built by Taje Thomas.
 * Version: 1.2.0
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
define( 'TAJE_SITE_DESC', 'Cedar Hollow Residents Association: community news, events, dues and resources for residents in one easy place. A concept site. Designed and Developed by Tajé Pierre André Thomas.' );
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
		echo '<div class="taje-concept-note" role="note"><span>Concept site</span> Designed and Developed by Tajé Pierre André Thomas as a portfolio piece. Names, prices and orders are samples; nothing here is a real business or takes real payments.</div>';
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

/* ---- Lighter pages: plugin files load only where a page uses them ---- */

/**
 * Each plugin folder and the page text that shows a page uses it.
 */
function cedar_hollow_asset_groups() {
	return array(
		'/plugins/modern-events-calendar-lite/' => array( '[mec', 'wp:mec', 'mec-' ),
		'/plugins/asgaros-forum/'               => array( '[forum' ),
		'/plugins/anspress-question-answer/'    => array( '[anspress' ),
		'/plugins/dw-question-answer/'          => array( '[dwqa' ),
		'/plugins/simple-news/'                 => array( '[news', 'simple-news' ),
	);
}

/**
 * True when the page being shown needs a plugin's files. Plugin archives, posts and
 * events keep everything; plain pages and the home page drop what they don't use.
 */
function cedar_hollow_page_uses( $markers ) {
	if ( is_admin() || ( ! is_page() && ! is_front_page() ) ) {
		return true;
	}
	if ( ! is_page() ) {
		return false;
	}
	$content = (string) get_post_field( 'post_content', get_queried_object_id() );
	foreach ( $markers as $marker ) {
		if ( false !== stripos( $content, $marker ) ) {
			return true;
		}
	}
	return false;
}

function cedar_hollow_trim_queue( $deps ) {
	static $unused = null;
	if ( null === $unused ) {
		$unused = array();
		foreach ( cedar_hollow_asset_groups() as $folder => $markers ) {
			if ( ! cedar_hollow_page_uses( $markers ) ) {
				$unused[] = $folder;
			}
		}
	}
	if ( empty( $unused ) || ! ( $deps instanceof WP_Dependencies ) ) {
		return;
	}
	foreach ( (array) $deps->queue as $handle ) {
		$src = isset( $deps->registered[ $handle ] ) ? (string) $deps->registered[ $handle ]->src : '';
		foreach ( $unused as $folder ) {
			if ( '' !== $src && false !== strpos( $src, $folder ) ) {
				$deps->dequeue( $handle );
				break;
			}
		}
	}
}

add_action(
	'wp_print_styles',
	function () {
		cedar_hollow_trim_queue( wp_styles() );
	},
	999
);
add_action(
	'wp_print_scripts',
	function () {
		cedar_hollow_trim_queue( wp_scripts() );
	},
	999
);
add_action(
	'wp_print_footer_scripts',
	function () {
		cedar_hollow_trim_queue( wp_scripts() );
		cedar_hollow_trim_queue( wp_styles() );
	},
	1
);

/* Web fonts load without holding up the first paint. */
add_filter(
	'style_loader_tag',
	function ( $tag, $handle, $href ) {
		if ( is_admin() || false === strpos( (string) $href, 'fonts.googleapis.com' ) ) {
			return $tag;
		}
		return '<link rel="preload" as="style" href="' . esc_url( $href ) . '" onload="this.onload=null;this.rel=\'stylesheet\'">' // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- rewrites an enqueued tag.
			. '<noscript>' . $tag . '</noscript>';
	},
	10,
	3
);

/*
 * Home page slideshow: the first photo loads with the page and the other two right
 * after it, so they don't compete with the first paint.
 */
add_action(
	'template_redirect',
	function () {
		if ( ! is_front_page() || is_admin() || wp_doing_ajax() ) {
			return;
		}
		ob_start(
			function ( $html ) {
				$seen = 0;
				return preg_replace_callback(
					'/<img\b[^>]*\bclass="[^"]*\bmsDefaultImage\b[^"]*"[^>]*>/i',
					function ( $m ) use ( &$seen ) {
						++$seen;
						if ( 1 === $seen ) {
							return str_replace( '<img ', '<img fetchpriority="high" ', $m[0] );
						}
						return preg_replace( '/\s(src|srcset)="/i', ' data-ch-$1="', $m[0] );
					},
					$html
				);
			}
		);
	}
);

add_action(
	'wp_footer',
	function () {
		?>
<script>
(function(){
	// Load the held-back slideshow photos once the page is up, or sooner if someone uses the slider.
	var done = false;
	function loadSlides(){
		if (done) { return; } done = true;
		document.querySelectorAll('img[data-ch-src]').forEach(function(img){
			if (img.dataset.chSrcset) { img.setAttribute('srcset', img.dataset.chSrcset); img.removeAttribute('data-ch-srcset'); }
			img.setAttribute('src', img.dataset.chSrc); img.removeAttribute('data-ch-src');
		});
	}
	window.addEventListener('load', function(){ setTimeout(loadSlides, 300); });
	document.addEventListener('click', function(e){ if (e.target.closest && e.target.closest('.metaslider')) { loadSlides(); } }, true);
	// Slides are list items: keep them as list items for screen readers.
	function fixSlides(){
		document.querySelectorAll('.metaslider ul.slides > li[role]').forEach(function(li){
			li.removeAttribute('role'); li.removeAttribute('aria-roledescription');
		});
	}
	fixSlides();
	var box = document.querySelector('.metaslider');
	if (box && window.MutationObserver) {
		new MutationObserver(fixSlides).observe(box, { subtree: true, attributes: true, attributeFilter: ['role'] });
	}
})();
</script>
		<?php
	},
	60
);
