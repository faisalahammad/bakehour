const { test, expect } = require( '@playwright/test' );
const fs = require( 'node:fs' );
const path = require( 'node:path' );

const root = path.join( __dirname, '..' );
const read = ( name ) => JSON.parse( fs.readFileSync( path.join( root, name ), 'utf8' ) );
const files = [ 'theme.json', ...fs.readdirSync( path.join( root, 'styles' ) ).map( ( name ) => `styles/${ name }` ) ];

const luminance = ( hex ) => {
	const [ r, g, b ] = [ 1, 3, 5 ]
		.map( ( start ) => parseInt( hex.slice( start, start + 2 ), 16 ) / 255 )
		.map( ( value ) => ( value <= 0.03928 ? value / 12.92 : ( ( value + 0.055 ) / 1.055 ) ** 2.4 ) );
	return 0.2126 * r + 0.7152 * g + 0.0722 * b;
};
const contrast = ( a, b ) => {
	const [ low, high ] = [ luminance( a ), luminance( b ) ].sort( ( x, y ) => x - y );
	return ( high + 0.05 ) / ( low + 0.05 );
};

for ( const file of files ) {
	test( `text is readable on every color in ${ file }`, () => {
		const colors = Object.fromEntries(
			read( file ).settings.color.palette.map( ( { slug, color } ) => [ slug, color ] )
		);
		const pairs = [
			[ 'contrast', 'base' ],
			...[ 1, 2, 3, 4 ].map( ( band ) => [ 'early-text', `band-${ band }` ] ),
			...[ 5, 6, 7, 8 ].map( ( band ) => [ 'late-text', `band-${ band }` ] ),
		];
		for ( const [ text, background ] of pairs ) {
			expect( contrast( colors[ text ], colors[ background ] ), `${ text } on ${ background }` ).toBeGreaterThanOrEqual( 4.5 );
		}
	} );
}
