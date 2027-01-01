<?php
/**
 * The residents-only note says why the visitor landed on the home page and links to the login
 * and sign-up pages, with the addresses escaped.
 *
 * Run: php tests/members-pages-test.php
 */

define( 'ABSPATH', __DIR__ );

/** Stand-ins for the WordPress functions the file uses. */
function add_action() {}
function esc_url( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES, 'UTF-8' );
}

require dirname( __DIR__ ) . '/mu-plugins/cedar-hollow-members-pages.php';

$failures = 0;
$html     = cedar_hollow_members_notice_html( 'https://example.test/login/', 'https://example.test/register/?a="b"' );

$checks = array(
	'says the page is for residents'    => false !== strpos( $html, 'That page is for Cedar Hollow residents.' ),
	'links to the login page'           => false !== strpos( $html, 'href="https://example.test/login/"' ),
	'links to the sign-up page'         => false !== strpos( $html, 'https://example.test/register/' ),
	'escapes the addresses'             => false === strpos( $html, '"b"' ),
	'is announced to screen readers'    => false !== strpos( $html, 'role="status"' ),
);
foreach ( $checks as $what => $ok ) {
	if ( ! $ok ) {
		++$failures;
		echo "FAIL: {$what}\n";
	}
}

echo $failures ? "{$failures} checks failed\n" : "members pages: all checks passed\n";
exit( $failures ? 1 : 0 );
