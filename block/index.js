/**
 * AIStockRadars Widget — the block's editor UI (WIDGET-2, D-138).
 *
 * Runs only in the block editor. The front end is rendered in PHP
 * (aistockradars_render in aistockradars-stock-discovery-widgets.php) and runs no script. This file is
 * the source: no build step, no minification.
 */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var TextControl = wp.components.TextControl;
	var ToggleControl = wp.components.ToggleControl;
	var Placeholder = wp.components.Placeholder;
	var ServerSideRender = wp.serverSideRender;

	// The same pattern the PHP side and the AIR embeds accept.
	var TICKER_PATTERN = /^[A-Za-z0-9.-]{1,10}$/;

	function Edit( props ) {
		var attributes = props.attributes;
		var setAttributes = props.setAttributes;
		var type = attributes.type;
		var needsTicker = type === 'company' || type === 'badge';
		var tickerOk = TICKER_PATTERN.test( ( attributes.ticker || '' ).trim() );

		var controls = el(
			InspectorControls,
			null,
			el(
				PanelBody,
				{ title: __( 'Widget', 'aistockradars-stock-discovery-widgets' ) },
				el( SelectControl, {
					label: __( 'Widget type', 'aistockradars-stock-discovery-widgets' ),
					value: type,
					options: [
						{ label: __( 'Tonight’s widest gaps', 'aistockradars-stock-discovery-widgets' ), value: 'gaps' },
						{ label: __( 'Company card', 'aistockradars-stock-discovery-widgets' ), value: 'company' },
						{ label: __( 'Badge — an image linking to the company’s AIR page', 'aistockradars-stock-discovery-widgets' ), value: 'badge' },
					],
					onChange: function ( value ) {
						setAttributes( { type: value } );
					},
				} ),
				needsTicker &&
					el( TextControl, {
						label: __( 'Ticker', 'aistockradars-stock-discovery-widgets' ),
						help: __( 'A US ticker covered by AIR, for example USAR.', 'aistockradars-stock-discovery-widgets' ),
						value: attributes.ticker,
						onChange: function ( value ) {
							setAttributes( { ticker: value } );
						},
					} ),
				type === 'gaps' &&
					el( SelectControl, {
						label: __( 'Rows', 'aistockradars-stock-discovery-widgets' ),
						value: String( attributes.rows ),
						options: [
							{ label: '5', value: '5' },
							{ label: '3', value: '3' },
						],
						onChange: function ( value ) {
							setAttributes( { rows: Number( value ) } );
						},
					} ),
				type !== 'badge' &&
					el( ToggleControl, {
						label: __( 'Show a “Powered by AIR” link below the widget', 'aistockradars-stock-discovery-widgets' ),
						help: __( 'Off by default. When on, your page shows a visible link to aistockradars.com.', 'aistockradars-stock-discovery-widgets' ),
						checked: !! attributes.credit,
						onChange: function ( value ) {
							setAttributes( { credit: value } );
						},
					} )
			)
		);

		var body =
			needsTicker && ! tickerOk
				? el( Placeholder, {
						icon: 'chart-bar',
						label: __( 'AIStockRadars Widget', 'aistockradars-stock-discovery-widgets' ),
						instructions: __( 'Enter a ticker in the block settings.', 'aistockradars-stock-discovery-widgets' ),
				  } )
				: el( ServerSideRender, { block: 'aistockradars-stock-discovery-widgets/widget', attributes: attributes } );

		return el( 'div', useBlockProps(), controls, body );
	}

	wp.blocks.registerBlockType( 'aistockradars-stock-discovery-widgets/widget', {
		edit: Edit,
		save: function () {
			return null;
		},
	} );
} )( window.wp );
