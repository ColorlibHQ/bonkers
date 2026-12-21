/*
 * Front Page Sections: drag to reorder, click to scroll the preview.
 *
 * Until 1.1.1 this looked for the Bonkers Addons panel and saved through that
 * plugin's AJAX handler, so on a site without the plugin the sections could not
 * be moved at all. It now works on the theme's own panel and writes the
 * `bonkers_sections_order` setting: the preview refreshes in the new order, and
 * nothing is saved until Publish, like every other Customizer change.
 */
( function( api, $ ) {
  var PREFIX = 'bonkers_section_';

  api.bind( 'ready', function() {
    api.panel( 'bonkers_front_page', function( panel ) {
      panel.deferred.embedded.done( function() {
        var $list = panel.contentContainer;

        // Not inside the panel description: WordPress keeps that folded away
        // behind the help icon, where nobody would learn the list can move.
        $list.children( '.panel-meta' ).first().after(
          $( '<li class="bonkers-sortable-desc"></li>' )
            .css( { padding: '12px 14px 10px', margin: 0, fontStyle: 'italic', color: '#50575e' } )
            .text( bonkersCustomizerAdmin.sortableText )
        );

        $list.sortable( {
          items: '> li.control-section',
          axis: 'y',
          helper: 'clone',
          // Each section title is a <button>, and sortable ignores a press on
          // a button by default, so nothing could be picked up. The distance
          // keeps a plain click opening the section.
          cancel: 'input, textarea, select, option',
          distance: 6,
          update: function() {
            var slugs = [];

            $list.children( 'li.control-section' ).each( function() {
              var id = ( this.id || '' ).replace( 'accordion-section-', '' );

              if ( 0 === id.indexOf( PREFIX ) ) {
                slugs.push( id.slice( PREFIX.length ) );
              }
            } );

            // Keep the priorities in step, or the next reflow of the pane
            // would put the sections back in their old order.
            slugs.forEach( function( slug, i ) {
              var section = api.section( PREFIX + slug );

              if ( section ) {
                section.priority( ( i + 1 ) * 10 );
              }
            } );

            api( 'bonkers_sections_order' ).set( slugs.join( ',' ) );
          }
        } );
      } );
    } );

    // Opening a section scrolls the preview to it, when it is on the page.
    api.section.each( function( section ) {
      if ( 0 !== section.id.indexOf( PREFIX ) ) {
        return;
      }

      section.expanded.bind( function( isExpanded ) {
        var target;

        if ( ! isExpanded ) {
          return;
        }

        target = $( '#customize-preview iframe' ).contents().find( '#bonkers-' + section.id.slice( PREFIX.length ) + '-section' );

        if ( target.length && target.is( ':visible' ) ) {
          $( target[0].ownerDocument ).find( 'html, body' ).animate( { scrollTop: target.offset().top - 30 }, 600 );
        }
      } );
    } );
  } );
} )( wp.customize, jQuery );

wp.customize.controlConstructor[ 'bonkers-checkbox-multiple' ] = wp.customize.Control.extend( {
  ready: function() {
    var control = this;
    var values = [];
    control.container.on( 'change', '.bonkers-multi-checkbox', function() {
      values = [];
      control.container.find( '.bonkers-multi-checkbox' ).each( function() {
        if ( jQuery( this ).is( ':checked' ) ) {
          values.push( jQuery( this ).val() );
        }
      } );
      control.setting( values );
    } );
  }
} );
