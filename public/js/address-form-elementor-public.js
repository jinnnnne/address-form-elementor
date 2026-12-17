( function ( $ ) {
	'use strict';

	$( function () {
		var settings = window.addressFormElementorSettings;

		if ( ! settings || ! settings.locationsUrl ) {
			return;
		}

		var $forms = $( '.elementor-form' );

		if ( ! $forms.length ) {
			return;
		}

		var locationsRequest = $.getJSON( settings.locationsUrl );

		$forms.each( function () {
		var $form = $( this );
		var $cityInput = $form.find( '#form-field-city' );
		var $districtInput = $form.find( '#form-field-district' );

		if ( ! $cityInput.length || ! $districtInput.length ) {
			return;
		}

		locationsRequest.done( function ( locations ) {
			if ( ! Array.isArray( locations ) ) {
				return;
			}

			var $citySelect = $( '<select>', {
				id: 'city-select-' + $cityInput.attr( 'id' ) + '-' + $form.index(),
				required: $cityInput.prop( 'required' ),
				'aria-label': $cityInput.attr( 'aria-label' ) || settings.cityPlaceholder
			} );
			var $districtSelect = $( '<select>', {
				id: 'district-select-' + $districtInput.attr( 'id' ) + '-' + $form.index(),
				required: $districtInput.prop( 'required' ),
				'aria-label': $districtInput.attr( 'aria-label' ) || settings.districtPlaceholder
			} );

			$citySelect.append( $( '<option>' ).val( '' ).text( settings.cityPlaceholder ) );
			$districtSelect.append( $( '<option>' ).val( '' ).text( settings.districtPlaceholder ) );

			locations.forEach( function ( location ) {
				$citySelect.append( $( '<option>' ).val( location.name ).text( location.name ) );
			} );

			$cityInput.after( $citySelect ).hide();
			$districtInput.after( $districtSelect ).hide();

			$citySelect.on( 'change', function () {
				var selectedCity = $( this ).val();
				var selectedLocation = locations.find( function ( location ) {
					return location.name === selectedCity;
				} );
				var districts = selectedLocation && Array.isArray( selectedLocation.wards ) ? selectedLocation.wards : [];

				$districtSelect.empty().append( $( '<option>' ).val( '' ).text( settings.districtPlaceholder ) );
				districts.forEach( function ( district ) {
					$districtSelect.append( $( '<option>' ).val( district.name ).text( district.name ) );
				} );

				$cityInput.val( selectedCity ).trigger( 'change' );
				$districtInput.val( '' ).trigger( 'change' );
			} );

			$districtSelect.on( 'change', function () {
				$districtInput.val( $( this ).val() ).trigger( 'change' );
			} );

			$form.on( 'submit', function () {
				$cityInput.val( $citySelect.val() );
				$districtInput.val( $districtSelect.val() );
			} );
		} );
	} );
	} );
} )( jQuery );
