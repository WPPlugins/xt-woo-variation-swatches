/**
 * Variation Swatches, settings preview states (printed in preview frames only, see
 * XT_Woo_Variation_Swatches_V3::preview_states_script()).
 *
 * The settings app runs these for the states of the schema (`'action' => 'xtWoovsPreview.<name>'`), so
 * settings that only show while shopping can be seen: a chosen swatch in each attribute (selected
 * colours, the clear link, the selected value), the next swatch as if the pointer were on it (hover
 * colours, through the `xt_woovs-preview-hover` class the hover rules also match) and the tooltip of a
 * swatch; in grids also an open swatches modal or drawer.
 */
( function () {
	'use strict';

	var HOVER = 'xt_woovs-preview-hover';

	function forms( scope ) {
		var all = document.querySelectorAll( 'archives' === scope ? 'form.xt_woovs-archives-product' : 'form.xt_woovs-single-product' );
		// Grids: the first few cards are enough and keep the page calm.
		return Array.prototype.slice.call( all, 0, 'archives' === scope ? 4 : 1 );
	}

	function lists( scope ) {
		var out = [];
		forms( scope ).forEach( function ( form ) {
			Array.prototype.forEach.call( form.querySelectorAll( 'ul.xt_woovs-swatches' ), function ( ul ) {
				out.push( ul );
			} );
		} );
		return out;
	}

	function free( ul ) {
		return Array.prototype.filter.call( ul.querySelectorAll( 'li.swatch' ), function ( li ) {
			return ! li.classList.contains( 'xt_woovs-disabled' ) && ! li.classList.contains( 'xt_woovs-selected' );
		} );
	}

	function select( scope ) {
		lists( scope ).forEach( function ( ul ) {
			if ( ul.querySelector( 'li.xt_woovs-selected' ) ) {
				return;
			}
			var first = free( ul )[ 0 ];
			if ( first ) {
				first.click();
			}
		} );
	}

	function hover( scope ) {
		lists( scope ).forEach( function ( ul ) {
			var li = free( ul )[ 0 ];
			if ( li ) {
				li.classList.add( HOVER );
			}
		} );
	}

	// The tooltip of each hovered swatch, built like the plugin's own (frontend.js onTooltipEnter) but one per
	// attribute and inside its form, so every enabled tooltip kind shows at once and belongs to its grid card.
	function tooltip( scope ) {
		forms( scope ).forEach( function ( form ) {
			Array.prototype.forEach.call( form.querySelectorAll( '.xt_woovs-tooltip' ), function ( old ) {
				old.remove();
			} );
			Array.prototype.forEach.call( form.querySelectorAll( 'li.' + HOVER + '.xt_woovs-has-tooltip' ), function ( li ) {
				var type = li.getAttribute( 'data-tooltip_type' ) || 'text';
				var value = li.getAttribute( 'data-tooltip_value' ) || '';
				var tip = document.createElement( 'span' );
				tip.className = 'xt_woovs-tooltip tooltip-' + type;
				if ( 'text' === type ) {
					tip.textContent = value;
				} else {
					var img = document.createElement( 'img' );
					img.src = value;
					img.alt = '';
					tip.appendChild( img );
				}
				form.appendChild( tip );
				tip.style.display = 'block';
				var place = function () {
					var parent = tip.offsetParent || document.body;
					var p = parent.getBoundingClientRect();
					var r = li.getBoundingClientRect();
					tip.style.top = ( r.top - p.top - tip.offsetHeight - 8 ) + 'px';
					tip.style.left = ( r.left - p.left + r.width / 2 ) + 'px';
				};
				place();
				tip.addEventListener( 'load', place, true );
			} );
		} );
	}

	function active( scope ) {
		return function () {
			select( scope );
			// After the choice settles (WooCommerce updates the form), mark the hovered swatch and the tooltip.
			setTimeout( function () {
				hover( scope );
				tooltip( scope );
			}, 400 );
		};
	}

	window.xtWoovsPreview = {
		singleActive: active( 'single' ),
		archivesActive: active( 'archives' ),
		// Grid swatches shown on demand (modal or drawer): open the first card's.
		archivesOpen: function () {
			var button = document.querySelector( '.xt_woovs-on-demand' ) && document.querySelector( '.xt_woovs_select_options_button' );
			if ( button ) {
				button.click();
			}
		},
	};
}() );
