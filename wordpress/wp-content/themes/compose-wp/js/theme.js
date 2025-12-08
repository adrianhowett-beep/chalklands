( function( $ ) {
	var body    = $( 'body' ),
		_window = $( window );
		
// Enable menu toggle for small screens.
	( function() {
		var nav = $( '#primary-navigation' ), button, menu;
		if ( ! nav ) {
			return;
		}

		button = nav.find( '.menu-toggle' );
		if ( ! button ) {
			return;
		}

		// Hide button if menu is missing or empty.
		menu = nav.find( '.nav-menu' );
		if ( ! menu || ! menu.children().length ) {
			button.hide();
			return;
		}

		$( '.menu-toggle' ).on( 'click.compose', function() {
			nav.toggleClass( 'toggled-on' );
		} );
	} )();
	} )( jQuery );

// Compose Specific jQuery + JavaScript

//	- November, 2014
//		. v0.1
//		. v0.2 - added CSS class to select dropdown

	// Basic FitVids
	jQuery(".container").fitVids();
	
	// Basic FitVids
	jQuery(".container-fluid").fitVids();
	
	// Bootstrap Tooltip - This activates all tooltips with the placement at the top
	jQuery('[data-toggle="tooltip"]').tooltip();
	
	// Bootstrap Popover
	jQuery('[data-toggle="popover"]').popover({trigger: 'click'});
	
	// Add CSS class to <select> dropdowns
	jQuery(document).ready(function() {
		jQuery('select').addClass('form-control');

		// Archive Widget - Load More functionality
		jQuery('.widget_archive').each(function() {
			var $widget = jQuery(this);
			var $list = $widget.find('ul');
			var $items = $list.find('> li');
			var limit = 10;

			// Only add button if there are more than 10 items
			if ($items.length > limit) {
				var hiddenCount = $items.length - limit;
				var $loadMoreBtn = jQuery('<button class="archive-load-more">Show More (' + hiddenCount + ')</button>');

				$list.after($loadMoreBtn);

				$loadMoreBtn.on('click', function() {
					$list.addClass('show-all');
					jQuery(this).fadeOut(200, function() {
						jQuery(this).remove();
					});
				});
			}
		});
	});

	// Start Carousel
	jQuery('.carousel').carousel()