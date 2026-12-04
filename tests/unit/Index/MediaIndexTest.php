<?php
/**
 * Tests MediaIndex detection of the Loupe library.
 *
 * @package VmfaSearch\Tests
 */

declare(strict_types=1);

use VmfaSearch\Index\MediaIndex;

it( 'is unavailable when no Loupe classes exist', function () {
	expect( ( new MediaIndex() )->is_available() )->toBeFalse();
} );

it( 'is available when Loupe Search provides only prefixed classes', function () {
	// A child process keeps the stand-in classes out of this test run, where
	// other tests rely on Loupe being absent.
	$script = <<<'PHP'
foreach ( [ 'Configuration', 'Loupe', 'LoupeFactory', 'SearchParameters' ] as $name ) {
	eval( "namespace Soderlind\\Plugin\\LoupeSearch\\Vendor\\Loupe\\Loupe; class {$name} {}" );
}
echo json_encode( [
	( new VmfaSearch\Index\MediaIndex() )->is_available(),
	( new ReflectionClass( 'Loupe\\Loupe\\SearchParameters' ) )->getName(),
] );
PHP;

	$output = shell_exec(
		escapeshellarg( PHP_BINARY ) . ' -r ' . escapeshellarg( 'require ' . var_export( dirname( __DIR__ ) . '/bootstrap.php', true ) . ';' . $script ) . ' 2>&1'
	);

	expect( json_decode( (string) $output, true ) )->toBe( [
		true,
		'Soderlind\\Plugin\\LoupeSearch\\Vendor\\Loupe\\Loupe\\SearchParameters',
	] );
} );
