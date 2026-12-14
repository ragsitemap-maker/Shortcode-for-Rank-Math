( function () {
	'use strict';

	function selectCode( button ) {
		var control = button.closest( '.sfrm-copy-control' );
		var code = control ? control.querySelector( '.sfrm-shortcode-code' ) : null;
		var selection;
		var range;

		if ( ! code || ! window.getSelection || ! document.createRange ) {
			return;
		}

		range = document.createRange();
		range.selectNodeContents( code );
		selection = window.getSelection();
		selection.removeAllRanges();
		selection.addRange( range );
	}

	function legacyCopy( value ) {
		var textarea = document.createElement( 'textarea' );
		var copied = false;

		textarea.value = value;
		textarea.setAttribute( 'readonly', '' );
		textarea.style.position = 'fixed';
		textarea.style.opacity = '0';
		document.body.appendChild( textarea );
		textarea.select();

		try {
			copied = document.execCommand( 'copy' );
		} catch ( error ) {
			copied = false;
		}

		document.body.removeChild( textarea );
		return copied;
	}

	function setButtonState( button, successful ) {
		var label = successful ? button.dataset.copiedLabel : button.dataset.failedLabel;
		var status = button.parentNode.querySelector( '[data-sfrm-copy-status]' );

		button.textContent = label;
		if ( status ) {
			status.textContent = label;
		}

		window.setTimeout( function () {
			button.textContent = button.dataset.copyLabel;
			if ( status ) {
				status.textContent = '';
			}
		}, 1800 );
	}

	function copyShortcode( button ) {
		var value = button.dataset.sfrmCopy;

		if ( navigator.clipboard && window.isSecureContext ) {
			navigator.clipboard.writeText( value ).then(
				function () {
					setButtonState( button, true );
				},
				function () {
					selectCode( button );
					setButtonState( button, false );
				}
			);
			return;
		}

		if ( legacyCopy( value ) ) {
			setButtonState( button, true );
			return;
		}

		selectCode( button );
		setButtonState( button, false );
	}

	document.querySelectorAll( '[data-sfrm-copy]' ).forEach( function ( button ) {
		button.addEventListener( 'click', function () {
			copyShortcode( button );
		} );
	} );
}() );

