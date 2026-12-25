const { test, expect } = require( '@playwright/test' );

test.beforeEach( async ( { page } ) => {
	await page.goto( '/wp-login.php' );
	await page.locator( '#user_login' ).fill( 'admin' );
	await page.locator( '#user_pass' ).fill( 'password' );
	await page.locator( '#wp-submit' ).click();
	await expect( page.locator( '#wpadminbar' ) ).toBeAttached();
} );

test( 'passes Theme Check', async ( { page } ) => {
	await page.goto( '/wp-admin/themes.php?page=themecheck' );
	await page.locator( 'select[name="themename"]' ).selectOption( 'bakehour' );
	await page.locator( '.wrap form input[type="submit"]' ).first().click();
	await expect( page.locator( '.tc-box, .tc-result' ).first() ).toBeAttached( { timeout: 60_000 } );

	const problems = page.locator( '.tc-result li' ).filter( { hasText: /REQUIRED|WARNING/ } );
	expect( await problems.allInnerTexts() ).toEqual( [] );
	await expect( page.locator( '.wrap' ) ).toContainText( 'passed the tests' );
} );

test( 'patterns, templates and parts are valid in the editor', async ( { page } ) => {
	await page.goto( '/wp-admin/post-new.php?post_type=page' );
	await page.waitForFunction( () => window.wp?.blocks?.getBlockTypes().length > 50 );

	const result = await page.evaluate( async () => {
		const get = ( path ) => window.wp.apiFetch( { path } );
		const patterns = await get( '/wp/v2/block-patterns/patterns' );
		const templates = await get( '/wp/v2/templates?per_page=100' );
		const parts = await get( '/wp/v2/template-parts?per_page=100' );
		const items = [
			...patterns
				.filter( ( { name } ) => name.startsWith( 'bakehour/' ) )
				.map( ( { name, content } ) => [ name, content ] ),
			...[ ...templates, ...parts ]
				.filter( ( { theme } ) => theme === 'bakehour' )
				.map( ( { id, content } ) => [ id, content.raw ] ),
		];

		const invalid = [];
		const visit = ( name, blocks ) =>
			blocks.forEach( ( block ) => {
				if ( ! block.isValid || block.name === 'core/missing' ) {
					invalid.push( `${ name }: ${ block.name }` );
				}
				visit( name, block.innerBlocks );
			} );
		items.forEach( ( [ name, content ] ) => visit( name, window.wp.blocks.parse( content ) ) );

		return { checked: items.length, invalid };
	} );

	expect( result.checked ).toBeGreaterThan( 30 );
	expect( result.invalid ).toEqual( [] );
} );

test( 'a static homepage and the blog page use their own designs', async ( { page } ) => {
	await page.goto( '/wp-admin/post-new.php?post_type=page' );
	await page.waitForFunction( () => window.wp?.apiFetch && window.wp?.blocks );

	const ids = await page.evaluate( async () => {
		const { apiFetch } = window.wp;
		const patterns = await apiFetch( { path: '/wp/v2/block-patterns/patterns' } );
		const { content } = patterns.find( ( { name } ) => name === 'bakehour/page-home' );
		const create = ( data ) =>
			apiFetch( { path: '/wp/v2/pages', method: 'POST', data: { status: 'publish', ...data } } );
		const home = await create( { title: 'Home', content, template: 'page-night' } );
		const journal = await create( { title: 'Journal' } );
		await apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: { show_on_front: 'page', page_on_front: home.id, page_for_posts: journal.id },
		} );
		return [ home.id, journal.id ];
	} );

	try {
		await page.goto( '/' );
		await expect( page.locator( 'body' ) ).toContainClass( `page-id-${ ids[ 0 ] }` );
		await expect( page.locator( 'main h1' ) ).toContainText( 'still dark' );
		await expect( page.locator( 'main' ) ).toContainText( 'Butter croissants' );

		await page.goto( '/journal/' );
		await expect( page.locator( 'body' ) ).toContainClass( 'blog' );
		await expect( page.locator( 'main h1' ) ).toHaveText( 'Written between batches' );
		const titles = page.locator( '.is-style-bakehour-daybreak .wp-block-post-title' );
		await expect( titles ).toHaveCount( 6 );
		await expect( titles.filter( { hasText: 'Seeded rye' } ) ).toHaveCount( 0 );

		for ( const width of [ 390, 1440 ] ) {
			await page.setViewportSize( { width, height: 900 } );
			expect( await page.evaluate( () => document.documentElement.scrollWidth ) ).toBeLessThanOrEqual( width );
		}
	} finally {
		await page.goto( '/wp-admin/post-new.php?post_type=page' );
		await page.waitForFunction( () => window.wp?.apiFetch );
		await page.evaluate( async ( pages ) => {
			const { apiFetch } = window.wp;
			await apiFetch( { path: '/wp/v2/settings', method: 'POST', data: { show_on_front: 'posts' } } );
			for ( const id of pages ) {
				await apiFetch( { path: `/wp/v2/pages/${ id }?force=true`, method: 'DELETE' } );
			}
		}, ids );
	}
} );
