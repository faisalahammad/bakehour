const { test, expect } = require( '@playwright/test' );
const { AxeBuilder } = require( '@axe-core/playwright' );

// Name, path and a body class that proves the right page was served.
const pages = [
	[ 'home', '/', 'home' ],
	[ 'menu', '/menu/', 'page-template-page-night' ],
	[ 'visit', '/visit/', 'page-template-page-sunrise' ],
	[ 'about', '/about/', 'page-template-page-night' ],
	[ 'plain page', '/allergen-list/', 'page-template-default' ],
	[ 'bake', '/seeded-rye/', 'single-post' ],
	[ 'post', '/why-the-rye-sells-out-before-the-croissants/', 'single-post' ],
	[ 'category', '/category/bread/', 'category-bread' ],
	[ 'bakes', '/category/bakes/', 'category-bakes' ],
	[ 'search', '/?s=rye', 'search-results' ],
	[ 'empty search', '/?s=zzzz', 'search-no-results' ],
	[ 'not found', '/missing/', 'error404' ],
];

for ( const [ name, path, bodyClass ] of pages ) {
	test( `${ name } renders cleanly on phone and desktop`, async ( { page } ) => {
		const errors = [];
		page.on( 'pageerror', ( error ) => errors.push( error.message ) );

		for ( const width of [ 390, 1440 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			const response = await page.goto( path );

			expect( response.status() ).toBe( name === 'not found' ? 404 : 200 );
			await expect( page.locator( 'body' ) ).toContainClass( bodyClass );
			await expect( page.locator( 'h1' ) ).toHaveCount( 1 );
			expect( await page.content() ).not.toMatch( /<b>(Warning|Notice|Deprecated|Fatal error)<\/b>/ );
			expect(
				await page.evaluate( () => document.documentElement.scrollWidth ),
				`no sideways scrolling at ${ width }px`
			).toBeLessThanOrEqual( width );
		}

		// Core's page list puts a list directly inside a list, in every block theme.
		const { violations } = await new AxeBuilder( { page } )
			.exclude( '.wp-block-navigation' )
			.analyze();
		expect( violations.map( ( { id, nodes } ) => `${ id }: ${ nodes[ 0 ].html }` ) ).toEqual( [] );
		expect( errors ).toEqual( [] );
	} );
}

test( 'bakes stay out of the blog list and post navigation', async ( { page } ) => {
	await page.goto( '/' );
	const list = page.locator( 'main .wp-block-post-title' );
	await expect( list ).toHaveCount( 6 );
	await expect( list.filter( { hasText: 'Seeded rye' } ) ).toHaveCount( 0 );

	await page.goto( '/what-to-do-with-half-a-baguette/' );
	await expect( page.locator( '.bakehour-post-nav' ) ).toContainText( 'A short defense of the burnt edge' );
	await expect( page.locator( '.bakehour-post-nav' ) ).not.toContainText( 'Seeded rye' );
} );

test( 'a bake gets its own template and lists other bakes', async ( { page } ) => {
	await page.goto( '/seeded-rye/' );
	const others = page.locator( '.is-style-bakehour-daybreak .wp-block-post-title' );
	await expect( others ).toHaveText( [ 'Country sourdough', 'Potato focaccia', 'Baguettes' ] );

	await page.goto( '/why-the-rye-sells-out-before-the-croissants/' );
	await expect( others ).toHaveCount( 0 );
} );

test( 'the timeline shows how long each bake stays warm', async ( { page } ) => {
	for ( const width of [ 390, 1440 ] ) {
		await page.setViewportSize( { width, height: 900 } );
		await page.goto( '/menu/' );
		const share = ( style ) =>
			page
				.locator( `.is-style-bakehour-warm-${ style }` )
				.first()
				.evaluate(
					( row ) => parseFloat( getComputedStyle( row, '::after' ).height ) / row.offsetHeight
				);
		expect( await share( 'long' ) ).toBeGreaterThan( await share( 'medium' ) );
		expect( await share( 'medium' ) ).toBeGreaterThan( await share( 'short' ) );
		expect( await share( 'none' ) ).toBe( 0 );
	}
} );

test( 'every band covers the gap above it when the browser is zoomed', async ( { page } ) => {
	for ( const path of [ '/', '/missing/', '/seeded-rye/' ] ) {
		await page.goto( path );
		const uncovered = await page.evaluate( () =>
			[ ...document.querySelectorAll( 'main .alignfull[class*="has-band-"], .is-style-bakehour-daybreak > li' ) ]
				.map( ( band ) => getComputedStyle( band ) )
				.filter( ( style ) => ! style.boxShadow.startsWith( style.backgroundColor ) ).length
		);
		expect( uncovered ).toBe( 0 );
	}
} );

test( 'loads nothing from other servers', async ( { page, baseURL } ) => {
	const outside = [];
	page.on( 'request', ( request ) => {
		const url = request.url();
		if ( ! url.startsWith( baseURL ) && ! url.startsWith( 'data:' ) && ! url.startsWith( 'blob:' ) ) {
			outside.push( url );
		}
	} );
	for ( const path of [ '/', '/menu/', '/seeded-rye/' ] ) {
		await page.goto( path, { waitUntil: 'networkidle' } );
	}
	expect( outside ).toEqual( [] );
} );

test( 'mobile menu works with the keyboard', async ( { page } ) => {
	await page.setViewportSize( { width: 390, height: 800 } );
	await page.goto( '/' );
	const open = page.getByRole( 'button', { name: 'Open menu' } );
	const menu = page.locator( '.wp-block-navigation__responsive-container.is-menu-open' );

	await open.focus();
	await page.keyboard.press( 'Enter' );
	await expect( menu ).toBeVisible();
	await page.keyboard.press( 'Escape' );
	await expect( menu ).toHaveCount( 0 );
	await expect( open ).toBeFocused();
} );
