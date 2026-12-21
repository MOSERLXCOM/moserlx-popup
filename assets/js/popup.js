/**
 * Popup by MOSERLX — shows the popup after a delay unless the visitor closed it.
 *
 * The "already closed" check lives here (cookie) rather than in PHP so that
 * full-page caching does not break it.
 */
( function () {
	'use strict';

	var settings = window.mlxPop || {};
	var popup = document.getElementById( 'mlx-pop' );

	if ( ! popup || ! settings.cookieName ) {
		return;
	}

	var lastFocus = null;

	function hasCookie( name ) {
		return document.cookie.split( '; ' ).some( function ( c ) {
			return 0 === c.indexOf( name + '=' );
		} );
	}

	function setCookie( name, days ) {
		var expires = '';
		if ( days > 0 ) {
			var d = new Date();
			d.setTime( d.getTime() + days * 864e5 );
			expires = '; expires=' + d.toUTCString();
		}
		// days = 0 → session cookie (shows again in the next browser session).
		document.cookie = name + '=1' + expires + '; path=/; SameSite=Lax' +
			( 'https:' === location.protocol ? '; Secure' : '' );
	}

	function onKeydown( e ) {
		if ( 'Escape' === e.key ) {
			close();
		}
	}

	function open() {
		lastFocus = document.activeElement;
		popup.hidden = false;
		document.body.classList.add( 'mlx-pop-open' );
		document.addEventListener( 'keydown', onKeydown );

		var btn = popup.querySelector( '.mlx-pop__close' );
		if ( btn ) {
			btn.focus();
		}
	}

	function close() {
		popup.hidden = true;
		document.body.classList.remove( 'mlx-pop-open' );
		document.removeEventListener( 'keydown', onKeydown );
		setCookie( settings.cookieName, parseInt( settings.cookieDays, 10 ) || 0 );

		if ( lastFocus && lastFocus.focus ) {
			lastFocus.focus();
		}
	}

	if ( hasCookie( settings.cookieName ) ) {
		return;
	}

	popup.addEventListener( 'click', function ( e ) {
		if ( e.target.closest( '[data-mlx-pop-close]' ) ) {
			close();
		}
	} );

	setTimeout( open, ( parseInt( settings.delay, 10 ) || 0 ) * 1000 );
}() );
