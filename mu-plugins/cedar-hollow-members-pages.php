<?php
/**
 * Plugin Name: Cedar Hollow members pages
 * Description: Tells visitors why a residents-only page sent them to the home page and how to get in, puts the login, sign-up and dues forms in the association's greens, and keeps the footer year current. Built by Taje Thomas.
 * Version: 1.0.1
 * Author: Taje Thomas
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * The note shown when the membership plugin turns a visitor away from a residents-only page.
 * The plugin sends them to the home page with ?restricted= and says nothing, so this says why.
 *
 * @param string $login Login page address.
 * @param string $join  Sign-up page address.
 * @return string
 */
function cedar_hollow_members_notice_html( $login, $join ) {
	return '<div class="ch-members-note" role="status">'
	. '<p><strong>That page is for Cedar Hollow residents.</strong> Log in to see the news, events, gallery and forum, or join the association if you live here.</p>'
	. '<p class="ch-members-note__go"><a class="ch-members-note__btn" href="' . esc_url( $login ) . '">Log in</a>'
	. '<a class="ch-members-note__btn ch-members-note__btn--quiet" href="' . esc_url( $join ) . '">Join the association</a></p>'
	. '</div>';
}

add_action(
	'wp_body_open',
	function () {
		// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- read-only flag the membership plugin adds to its redirect.
		if ( ! is_front_page() || ! isset( $_GET['restricted'] ) || is_user_logged_in() ) {
			return;
		}
		echo cedar_hollow_members_notice_html( home_url( '/login/' ), home_url( '/register/' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts above.
	}
);

/* Login, sign-up and dues forms: the membership plugin's default blue, swapped for the site's greens. */
add_action(
	'wp_head',
	function () {
		if ( is_admin() ) {
			return;
		}
		?>
<style id="cedar-hollow-members-pages">
.ch-members-note{max-width:1100px;margin:18px auto 0;padding:16px 22px;background:#eaf5ee;border:1px solid #cfe3d4;border-left:5px solid #2f7d4f;border-radius:14px;color:#184a2d}
.ch-members-note p{margin:0 0 10px;color:#184a2d}
.ch-members-note__go{display:flex;flex-wrap:wrap;gap:10px;margin:0!important}
.ch-members-note__btn{display:inline-flex;align-items:center;min-height:44px;padding:0 20px;border-radius:999px;background:#184a2d;color:#fff!important;font-weight:600;text-decoration:none}
.ch-members-note__btn--quiet{background:#fff;color:#184a2d!important;border:1.5px solid #184a2d}
.arm_setup_form_title,.arm_form_heading_container,.arm_setup_section_title_wrapper{color:#184a2d!important}
.arm_module_plan_name,.arm_module_plan_price,.arm_module_plan_cycle_price,.arm_module_gateway_name,.arm_module_gateway_span,.arm_module_payment_cycle_name{color:#184a2d!important}
.arm_module_plans_ul li>label,.arm_module_gateways_ul li>label{border:1.5px solid #cfe3d4!important;border-radius:14px!important}
.arm_module_plans_ul li.arm_active>label,.arm_module_gateways_ul li.arm_active>label{border-color:#2f7d4f!important;background:#eaf5ee!important}
.arm_setup_check_circle{border-color:#2f7d4f!important;color:#2f7d4f!important}
li.arm_active .arm_setup_check_circle{background:#2f7d4f!important;color:#fff!important}
li.arm_active .arm_setup_check_circle i{color:#fff!important;opacity:1!important}
.arm_setup_summary_text{background:#f5f2ea!important;border:1px solid #e4ebe4!important;border-radius:14px!important;padding:16px 20px!important;color:#222a24!important}
.arm_setup_summary_text strong{color:#184a2d!important}
main [class*="arm"] a{color:#245639!important;font-weight:600}
form[class*="arm_"] button[type="submit"],form[class*="arm_"] .arm-df__form-control-submit-btn{background:#184a2d!important;border:2px solid #184a2d!important;color:#fff!important;border-radius:999px!important;min-height:50px;font-weight:600!important}
form[class*="arm_"] button[type="submit"]:hover,form[class*="arm_"] button[type="submit"]:focus-visible{background:#0e3420!important;border-color:#0e3420!important}
form[class*="arm_"] input:focus{border-bottom-color:#2f7d4f!important;box-shadow:0 1px 0 0 #2f7d4f!important}
form[class*="arm_"] input[type="checkbox"]:checked,form[class*="arm_"] input[type="radio"]:checked{accent-color:#2f7d4f}
footer .component-wrap::after{content:"\00A9  Cedar Hollow Residents' Association <?php echo (int) wp_date( 'Y' ); ?> \00B7  Designed and Developed by Tajé Pierre André Thomas"!important}
</style>
		<?php
	},
	30
);

/* The footer credit was typed with a fixed year; show the current one. */
add_action(
	'wp_footer',
	function () {
		$year = (int) wp_date( 'Y' );
		?>
<script>
(function(){
	var year = <?php echo (int) $year; ?>;
	var foot = document.querySelector('footer');
	if(!foot || !document.createTreeWalker) return;
	var walk = document.createTreeWalker(foot, NodeFilter.SHOW_TEXT, null), n;
	while((n = walk.nextNode())){
		// The year sits after "Association", or starts its own line before "· Built by".
		if(/Association\s+20\d\d|^\s*20\d\d\s*·/.test(n.nodeValue)){ n.nodeValue = n.nodeValue.replace(/(Association\s+|^\s*)20\d\d/, '$1' + year); }
		if(/Built by Taje Thomas/.test(n.nodeValue)){ n.nodeValue = n.nodeValue.replace(/Built by Taje Thomas/, 'Designed and Developed by Tajé Pierre André Thomas'); }
	}
})();
</script>
		<?php
	},
	70
);
