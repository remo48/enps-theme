/* global MutationObserver, enpsMenu */
/**
 * Mobile menu: the hamburger stays visible above the overlay and turns into a
 * cross (CSS), so it must also close the menu. Core's button only opens it, so
 * while the overlay is open the click is forwarded to core's close button.
 *
 * The open state is read on pointerdown: some browsers (Safari) do not focus a
 * clicked button, and core closes the overlay on that focus loss before the
 * click arrives, which would otherwise reopen it immediately.
 *
 * Keyboard: core traps focus inside the overlay, so the cross itself cannot be
 * focused. Core's (visually hidden) close button takes its place; while it has
 * keyboard focus, the cross shows the focus ring.
 */
( () => {
	const OPEN = '.enps-header .wp-block-navigation__responsive-container-open';
	const CLOSE = '.wp-block-navigation__responsive-container-close';
	const labels = {
		open: 'Ouvrir le menu',
		close: 'Fermer le menu',
		...( typeof enpsMenu === 'object' ? enpsMenu : {} ),
	};

	const isOpen = ( button ) =>
		!! button
			.closest( '.wp-block-navigation' )
			?.querySelector(
				'.wp-block-navigation__responsive-container.is-menu-open'
			);

	let wasOpen = false;

	document.addEventListener(
		'pointerdown',
		( event ) => {
			const button = event.target.closest( OPEN );
			wasOpen = !! button && isOpen( button );
		},
		true
	);

	document.addEventListener(
		'click',
		( event ) => {
			const button = event.target.closest( OPEN );
			if ( ! button ) {
				return;
			}
			const open = isOpen( button );
			// A keyboard click has no pointerdown: use the current state.
			if ( ! wasOpen && ! open ) {
				return;
			}
			wasOpen = false;
			event.preventDefault();
			event.stopImmediatePropagation();
			if ( open ) {
				button
					.closest( '.wp-block-navigation' )
					?.querySelector( CLOSE )
					?.click();
			}
		},
		true
	);

	document.querySelectorAll( OPEN ).forEach( ( button ) => {
		const container = button.nextElementSibling;
		const header = button.closest( '.enps-header' );
		if ( ! container || ! header ) {
			return;
		}

		// The overlay's menu starts right below the header rule.
		const placeMenu = () =>
			document.documentElement.style.setProperty(
				'--enps-menu-top',
				`${ Math.round( header.getBoundingClientRect().bottom ) }px`
			);

		// Keep the button's label and state in sync for assistive technology.
		const sync = () => {
			const open = container.classList.contains( 'is-menu-open' );
			button.setAttribute( 'aria-expanded', String( open ) );
			button.setAttribute(
				'aria-label',
				open ? labels.close : labels.open
			);
			if ( open ) {
				placeMenu();
			} else {
				button.classList.remove( 'is-close-focused' );
			}
		};
		sync();
		new MutationObserver( sync ).observe( container, {
			attributes: true,
			attributeFilter: [ 'class' ],
		} );

		window.addEventListener( 'resize', () => {
			if ( container.classList.contains( 'is-menu-open' ) ) {
				placeMenu();
			}
		} );

		// Show keyboard focus on core's hidden close button on the cross.
		container.addEventListener( 'focusin', ( event ) => {
			button.classList.toggle(
				'is-close-focused',
				event.target.matches( `${ CLOSE }:focus-visible` )
			);
		} );
		container.addEventListener( 'focusout', () =>
			button.classList.remove( 'is-close-focused' )
		);
	} );
} )();
