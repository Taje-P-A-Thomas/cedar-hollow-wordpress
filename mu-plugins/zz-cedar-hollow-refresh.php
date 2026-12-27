<?php
/**
 * Plugin Name: Cedar Hollow — Refresh (look, nav, contrast, mobile)
 * Description: Refreshes the look (keeps the forest-green + Fraunces identity): richer hero with proper contrast, one-line menu, bigger phone tap targets, polished cards and buttons. Self-contained; edits no other files.
 * Version: 1.0.1
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action(
	'wp_head',
	function () {
		echo '<link rel="preconnect" href="https://fonts.googleapis.com">';
		echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
		$fonts = 'https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600;9..144,700&family=Inter:wght@400;500;600;700&display=swap';
		// Loaded without holding up the first paint; the noscript copy covers browsers without scripts.
		echo '<link rel="preload" as="style" href="' . esc_url( $fonts ) . '" onload="this.onload=null;this.rel=\'stylesheet\'">'; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- printed right after the preconnect hints so the fonts start loading early.
		echo '<noscript><link href="' . esc_url( $fonts ) . '" rel="stylesheet"></noscript>'; // phpcs:ignore WordPress.WP.EnqueuedResources.NonEnqueuedStylesheet -- fallback for the line above.

		$svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">'
		. '<rect width="64" height="64" rx="14" fill="#184a2d"/>'
		. '<path d="M32 14 52 30H12z" fill="#eaf5ee"/>'
		. '<rect x="18" y="30" width="28" height="20" fill="#ffffff"/>'
		. '<rect x="29" y="38" width="6" height="12" fill="#184a2d"/>'
		. '</svg>';
		echo '<link rel="icon" href="data:image/svg+xml,' . rawurlencode( $svg ) . '">' . "\n";
		?>
<style id="ch-refresh">
:root{--ch-green:#184a2d;--ch-green-d:#0e3420;--ch-green-l:#2f7d4f;--ch-cream:#f5f2ea;--ch-ink:#222a24;}
body{font-family:"Inter",system-ui,sans-serif;color:var(--ch-ink);}
h1,h2,h3,h4,.wp-block-heading{font-family:"Fraunces","Georgia",serif !important;letter-spacing:-.01em;}

/* ---- Top bar + one-line menu ---- */
.nv-navbar,.header-main{background:#fff !important;}
.site-title a,.site-title{color:var(--ch-green) !important;font-family:"Fraunces",serif !important;}
@media(min-width:1025px){
.primary-menu-ul .menu-item>a{font-size:14.5px !important;padding-left:11px !important;padding-right:11px !important;letter-spacing:0 !important;}
.primary-menu-ul.menu-desktop{flex-wrap:nowrap !important;}
.primary-menu-ul.menu-desktop>.menu-item{white-space:nowrap;}
}
.primary-menu-ul .menu-item>a{font-weight:600 !important;color:var(--ch-ink) !important;}
.primary-menu-ul .menu-item.current-menu-item>a,.primary-menu-ul .menu-item>a:hover{color:var(--ch-green-l) !important;}

/* ---- Hero: deepen for contrast ---- */
.wp-block-cover{min-height:72vh;}
.wp-block-cover .wp-block-cover__background,.wp-block-cover__gradient-background{
background:linear-gradient(155deg,#245639 0%,#163f28 55%,#0e3420 100%) !important;opacity:1 !important;}
.wp-block-cover .wp-block-cover__inner-container{position:relative;z-index:2;}
.wp-block-cover h1,.wp-block-cover h2{color:#fff !important;text-shadow:0 2px 20px rgba(0,0,0,.18);}
.wp-block-cover h1{font-size:clamp(2.5rem,5.5vw,4rem) !important;font-weight:600 !important;line-height:1.04 !important;}
.wp-block-cover p{color:#eaf2ea !important;}
.wp-block-cover .wp-block-heading.has-text-color,.wp-block-cover [style*="color"]{color:#cfe3d4 !important;}

/* ---- Buttons: solid, rounded, phone-friendly ---- */
.wp-block-button__link,a.button,.wp-element-button{
border-radius:999px !important;font-weight:600 !important;font-family:"Inter",sans-serif !important;
padding:14px 26px !important;min-height:48px !important;display:inline-flex !important;align-items:center;justify-content:center;
border:2px solid transparent !important;transition:transform .16s ease,box-shadow .16s ease,background .16s ease !important;}
/* Primary (filled) */
.wp-block-button:not(.is-style-outline) .wp-block-button__link{
background:var(--ch-cream) !important;color:var(--ch-green) !important;box-shadow:0 10px 24px rgba(0,0,0,.14) !important;}
.wp-block-button:not(.is-style-outline) .wp-block-button__link:hover{transform:translateY(-2px) !important;box-shadow:0 16px 30px rgba(0,0,0,.2) !important;}
/* Outline */
.wp-block-button.is-style-outline .wp-block-button__link{background:transparent !important;color:#fff !important;border-color:rgba(255,255,255,.7) !important;}
.wp-block-button.is-style-outline .wp-block-button__link:hover{background:rgba(255,255,255,.12) !important;}
/* Buttons that sit on white sections go green */
.entry-content > .wp-block-group .wp-block-button:not(.is-style-outline) .wp-block-button__link,
.wp-block-columns .wp-block-button:not(.is-style-outline) .wp-block-button__link{
background:var(--ch-green) !important;color:#fff !important;}

/* ---- Feature cards ---- */
.wp-block-column.has-border-color.has-background{
border-radius:18px !important;padding:26px !important;border:1px solid #e4ebe4 !important;background:#fff !important;
box-shadow:0 6px 22px rgba(20,52,33,.06) !important;transition:transform .18s ease,box-shadow .18s ease !important;}
.wp-block-column.has-border-color.has-background:hover{transform:translateY(-4px) !important;box-shadow:0 16px 34px rgba(20,52,33,.12) !important;}
.wp-block-column.has-border-color.has-background .wp-block-heading{color:var(--ch-green) !important;}
.wp-block-column.has-border-color.has-background a{color:var(--ch-green-l) !important;font-weight:600;}

/* ---- Contrast + links elsewhere ---- */
a{color:var(--ch-green-l);}
.entry-content h2{color:var(--ch-green) !important;}

/* ---- Mobile tap targets ---- */
@media(max-width:1024px){
.wp-block-button__link{min-height:50px !important;font-size:16px !important;}
.primary-menu-ul .menu-item>a{padding:12px 16px !important;min-height:44px;display:flex;align-items:center;}
.navbar-toggle,.menu_toggle,.nv-nav-toggle{min-width:44px;min-height:44px;}
}
</style>
		<?php
	},
	999
);
