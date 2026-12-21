<?php
$bonkers_enable_section = bonkers_option( 'services_enable', true );
// Nothing to show until a widget is in the area; is_active_sidebar() also tells
// the Customizer this area belongs on the page, so it can still be filled there.
if ( ( $bonkers_enable_section || is_customize_preview() ) && is_active_sidebar( 'services-section' ) ) :

	?>
	<div id="bonkers-services-section" class="bonkers-services-section" <?php echo ( $bonkers_enable_section ) ? '' : 'style="display: none;"'; ?>>
		<div class="container">
			<div class="row">
				<?php
				if ( is_active_sidebar( 'services-section' ) ) {

					dynamic_sidebar( 'services-section' );

				}
				?>
			</div><!-- row-->
		</div><!-- /container -->
	</div><!-- services-section -->
<?php
endif;
