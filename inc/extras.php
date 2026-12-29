<?php
/**
 * Custom functions that act independently of the theme templates.
 *
 * Eventually, some of the functionality here could be replaced by core features.
 *
 * @package Bonkers
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 *
 * @return array
 */
function bonkers_body_classes( $classes ) {

	$bonkers_theme_data = wp_get_theme();

	$classes[] = sanitize_title( $bonkers_theme_data['Name'] );
	$classes[] = 'v' . $bonkers_theme_data['Version'];

	// Add Animations Class
	$bonkers_site_animations = get_theme_mod( 'bonkers_site_animations', 'true' );
	if ( 'true' == $bonkers_site_animations ) {
		$classes[] = 'ql_animations';
	}

	//Add class if there is Sidebar
	if ( is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'bonkers-with-sidebar';
	} else {
		$classes[] = 'bonkers-with-out-sidebar';
	}

	return $classes;
}

add_filter( 'body_class', 'bonkers_body_classes' );


if ( ! function_exists( 'bonkers_new_content_more' ) ) {
	function bonkers_new_content_more( $more ) {
		global $post;

		return ' <br><a href="' . esc_url( get_permalink() ) . '" class="more-link read-more">' . esc_html__( 'Read more', 'bonkers' ) . ' <i class="bonkers-icon-arrow-right"></i></a>';
	}
}// End if().
add_filter( 'the_content_more_link', 'bonkers_new_content_more' );


/**
 * Convert HEX colors to RGB
 */
function hex2rgb( $colour ) {
	$colour = str_replace( '#', '', $colour );
	if ( strlen( $colour ) == 6 ) {
		list( $r, $g, $b ) = array( $colour[0] . $colour[1], $colour[2] . $colour[3], $colour[4] . $colour[5] );
	} elseif ( strlen( $colour ) == 3 ) {
		list( $r, $g, $b ) = array( $colour[0] . $colour[0], $colour[1] . $colour[1], $colour[2] . $colour[2] );
	} else {
		return false;
	}
	$r = hexdec( $r );
	$g = hexdec( $g );
	$b = hexdec( $b );

	return array(
		'red'   => $r,
		'green' => $g,
		'blue'  => $b,
	);
}


/**
 * Avoid undefined functions if Meta Box is not activated
 *
 * @return bool
 */
if ( ! function_exists( 'rwmb_meta' ) ) {
	function rwmb_meta( $key, $args = '', $post_id = null ) {
		return false;
	}
}


/**
 * Display Portfolio or Post navigation
 *
 * @return html
 */
if ( ! function_exists( 'bonkers_post_navigation' ) ) {
	function bonkers_post_navigation() {

		$post_nav_bck      = '';
		$post_nav_bck_next = '';
		$prev_post         = get_previous_post();
		if ( ! empty( $prev_post ) ) :
			$portfolio_image = wp_get_attachment_image_src( get_post_thumbnail_id( $prev_post->ID ), 'bonkers_post' );
			if ( ! empty( $portfolio_image ) ) {
				$post_nav_bck = ' style="background-image: url(' . esc_url( $portfolio_image[0] ) . ');"';
			}
		endif;
		$next_post = get_next_post();
		if ( ! empty( $next_post ) ) :
			$portfolio_image = wp_get_attachment_image_src( get_post_thumbnail_id( $next_post->ID ), 'bonkers_post' );
			if ( ! empty( $portfolio_image ) ) {
				$post_nav_bck_next = ' style="background-image: url(' . esc_url( $portfolio_image[0] ) . ');"';
			}
		endif;

		if ( ! empty( $prev_post ) || ! empty( $next_post ) ) :
			?>
			<nav class="navigation post-navigation">
				<div class="nav-links">
					<?php if ( ! empty( $prev_post ) ) : ?>
						<div class="nav-previous" <?php echo $post_nav_bck; ?>>
							<?php
							$prev_text = esc_html__( 'Previous Post', 'bonkers' );
							?>
							<a href="<?php echo esc_url( get_permalink( $prev_post->ID ) ); ?>" rel="prev"><span><?php echo $prev_text; ?></span><?php echo esc_html( $prev_post->post_title ); ?>
							</a>
						</div>
					<?php endif; ?>
					<?php if ( ! empty( $next_post ) ) : ?>
						<div class="nav-next" <?php echo $post_nav_bck_next; ?>>
							<?php
							$next_text = esc_html__( 'Next Post', 'bonkers' );
							?>
							<a href="<?php echo esc_url( get_permalink( $next_post->ID ) ); ?>" rel="next"><span><?php echo $next_text; ?></span><?php echo esc_html( $next_post->post_title ); ?>
							</a>
						</div>
					<?php endif; ?>
				</div>
			</nav>
		<?php
		endif;

	}
}// End if().

/**
 * Return a darker color in HEX
 *
 * @return string
 */
function bonkers_darken_color( $rgb, $darker = 2 ) {

	$hash = ( strpos( $rgb, '#' ) !== false ) ? '#' : '';
	$rgb  = ( strlen( $rgb ) == 7 ) ? str_replace( '#', '', $rgb ) : ( ( strlen( $rgb ) == 6 ) ? $rgb : false );
	if ( strlen( $rgb ) != 6 ) {
		return $hash . '000000';
	}
	$darker = ( $darker > 1 ) ? $darker : 1;

	list( $r16, $g16, $b16 ) = str_split( $rgb, 2 );

	$r = sprintf( '%02X', floor( hexdec( $r16 ) / $darker ) );
	$g = sprintf( '%02X', floor( hexdec( $g16 ) / $darker ) );
	$b = sprintf( '%02X', floor( hexdec( $b16 ) / $darker ) );

	return $hash . $r . $g . $b;
}


/**
 * Return CSS class for #content
 *
 * @return bool
 */
if ( ! function_exists( 'bonkers_content_css_class' ) ) {
	function bonkers_content_css_class() {

		// The file lives in page-templates/, so that is the name the page stores.
		// The bare name is kept for any page saved before it moved.
		if ( is_page_template( array( 'page-templates/template-full-width.php', 'template-full-width.php' ) ) ) {
			return 'col-md-12';
		}
		if ( is_page_template( 'template-fullscreen.php' ) ) {
			return '';
		}

		if ( is_active_sidebar( 'sidebar-1' ) ) {
			return 'col-md-8';
		} else {
			return 'col-md-12';
		}

	}
}


/**
 * Return CSS class for Main
 *
 * @return bool
 */
if ( ! function_exists( 'bonkers_main_css_class' ) ) {
	function bonkers_main_css_class() {
		//Default
		$main_css_class = 'row';

		if ( is_page_template( 'template-fullscreen.php' ) ) {
			$main_css_class = '';
		}

		return $main_css_class;

	}
}


/**
 * Return SVG markup.
 *
 * @param array $args  {
 *                     Parameters needed to display an SVG.
 *
 * @type string $icon  Required SVG icon filename.
 * @type string $title Optional SVG title.
 * @type string $desc  Optional SVG description.
 * }
 * @return string SVG markup.
 */
function bonkers_get_svg( $args = array() ) {
	// Make sure $args are an array.
	if ( empty( $args ) ) {
		return __( 'Please define default parameters in the form of an array.', 'bonkers' );
	}

	// Define an icon.
	if ( false === array_key_exists( 'icon', $args ) ) {
		return __( 'Please define an SVG icon filename.', 'bonkers' );
	}

	// Set defaults.
	$defaults = array(
		'icon'     => '',
		'title'    => '',
		'desc'     => '',
		'fallback' => false,
	);

	// Parse args.
	$args = wp_parse_args( $args, $defaults );

	// Set aria hidden.
	$aria_hidden = ' aria-hidden="true"';

	// Set ARIA.
	$aria_labelledby = '';

	/*
	 * Twenty Seventeen doesn't use the SVG title or description attributes; non-decorative icons are described with .screen-reader-text.
	 *
	 * However, child themes can use the title and description to add information to non-decorative SVG icons to improve accessibility.
	 *
	 * Example 1 with title: <?php echo bonkers_get_svg( array( 'icon' => 'arrow-right', 'title' => __( 'This is the title', 'bonkers' ) ) ); ?>
	 *
	 * Example 2 with title and description: <?php echo bonkers_get_svg( array( 'icon' => 'arrow-right', 'title' => __( 'This is the title', 'bonkers' ), 'desc' => __( 'This is the description', 'bonkers' ) ) ); ?>
	 *
	 * See https://www.paciellogroup.com/blog/2013/12/using-aria-enhance-svg-accessibility/.
	 */
	if ( $args['title'] ) {
		$aria_hidden     = '';
		$unique_id       = uniqid();
		$aria_labelledby = ' aria-labelledby="title-' . $unique_id . '"';

		if ( $args['desc'] ) {
			$aria_labelledby = ' aria-labelledby="title-' . $unique_id . ' desc-' . $unique_id . '"';
		}
	}

	// Begin SVG markup.
	$svg = '<svg class="icon icon-' . esc_attr( $args['icon'] ) . '"' . $aria_hidden . $aria_labelledby . ' role="img">';

	// Display the title.
	if ( $args['title'] ) {
		$svg .= '<title id="title-' . $unique_id . '">' . esc_html( $args['title'] ) . '</title>';

		// Display the desc only if the title is already set.
		if ( $args['desc'] ) {
			$svg .= '<desc id="desc-' . $unique_id . '">' . esc_html( $args['desc'] ) . '</desc>';
		}
	}

	/*
	 * Display the icon.
	 *
	 * The whitespace around `<use>` is intentional - it is a work around to a keyboard navigation bug in Safari 10.
	 *
	 * See https://core.trac.wordpress.org/ticket/38387.
	 */
	$svg .= ' <use href="#icon-' . esc_html( $args['icon'] ) . '" xlink:href="#icon-' . esc_html( $args['icon'] ) . '"></use> ';

	// Add some markup to use as a fallback for browsers that do not support SVGs.
	if ( $args['fallback'] ) {
		$svg .= '<span class="svg-fallback icon-' . esc_attr( $args['icon'] ) . '"></span>';
	}

	$svg .= '</svg>';

	return $svg;
}


/**
 * Add dropdown icon if menu item has children.
 *
 * @param  string $title The menu item's title.
 * @param  object $item  The current menu item.
 * @param  array  $args  An array of wp_nav_menu() arguments.
 * @param  int    $depth Depth of menu item. Used for padding.
 *
 * @return string $title The menu item's title with dropdown icon.
 */
function bonkers_dropdown_icon_to_menu_link( $title, $item, $args, $depth ) {
	if ( 'primary' === $args->theme_location ) {
		foreach ( $item->classes as $value ) {
			if ( 'menu-item-has-children' === $value || 'page_item_has_children' === $value ) {
				$title = $title . '<i class="fa-angle-down fa icon"></i>';
			}
		}
	}

	return $title;
}

add_filter( 'nav_menu_item_title', 'bonkers_dropdown_icon_to_menu_link', 10, 4 );

/**
 * A front-page section option.
 *
 * These settings used to live only in the Bonkers Addons plugin, as flat
 * `bonkers_addons_{name}` options. The theme now owns them in the Customizer, so
 * a fresh install configures itself with no plugin -- but the plugin's option is
 * still read when the theme mod has never been set, which is what keeps the
 * existing installs (and the demo) rendering exactly as before.
 *
 * Once the Customizer has saved a value the plugin's option is never consulted
 * again. A field emptied in the Customizer means the theme's default: in 1.1.0 an
 * empty value fell through to the old option, so clearing a headline on a site
 * that came from Bonkers Addons brought back the text it had just removed.
 *
 * @param string $name    Option name without the `bonkers_addons_` prefix.
 * @param mixed  $default Returned when neither source has a value.
 *
 * @return mixed
 */
function bonkers_option( $name, $default = '' ) {
	$mod = get_theme_mod( 'bonkers_' . $name, null );

	if ( null !== $mod ) {
		return '' === $mod ? $default : $mod;
	}

	return get_option( 'bonkers_addons_' . $name, $default );
}

/**
 * The front-page sections, in the order the theme ships them.
 *
 * Each slug is also the template part, `template-parts/section-{slug}.php`, and
 * the Customizer section, `bonkers_section_{slug}`.
 *
 * @return string[]
 */
function bonkers_front_page_default_order() {
	return array( 'welcome', 'services', 'work', 'image', 'phone', 'cta', 'video', 'stats', 'team', 'testimonials', 'subscribe', 'clients', 'contact' );
}

/**
 * The front-page sections in the order this site shows them.
 *
 * The order is the `bonkers_sections_order` theme mod, set by dragging sections
 * in the Customizer. Before 1.1.1 dragging only worked in the Bonkers Addons
 * panel, which stored `bonkers_addons_sortable_items`; that is read when the mod
 * has never been set, so a site keeps the order it already had.
 *
 * @return string[]
 */
function bonkers_front_page_section_order() {
	$default = bonkers_front_page_default_order();
	$stored  = get_theme_mod( 'bonkers_sections_order', '' );
	$order   = array();

	if ( is_string( $stored ) && '' !== $stored ) {
		$order = explode( ',', $stored );
	} else {
		foreach ( (array) get_option( 'bonkers_addons_sortable_items', array() ) as $item ) {
			$order[] = preg_replace( '/^bonkers_addons_(.+)_section$/', '$1', (string) $item );
		}
	}

	$order = array_values( array_unique( array_intersect( $order, $default ) ) );

	if ( ! $order ) {
		return $default;
	}

	/*
	 * An order saved before a section existed does not mention it. Rather than
	 * silently leaving it out, put it straight after the section it follows by
	 * default -- its default index means little once the others have moved.
	 * Walking the defaults in order means that section is always placed by now.
	 */
	foreach ( $default as $index => $slug ) {
		if ( in_array( $slug, $order, true ) ) {
			continue;
		}

		$after = $index ? array_search( $default[ $index - 1 ], $order, true ) : -1;
		array_splice( $order, false === $after ? count( $order ) : $after + 1, 0, array( $slug ) );
	}

	return $order;
}

/**
 * Back-compat shim.
 *
 * Read the serialized `bonkers_addons` array, which nothing ever wrote. Kept
 * because a child theme may call it.
 *
 * @deprecated 1.1.0 Use bonkers_option().
 */
function bonkers_get_option( $setting, $default ) {
	$options = get_option( 'bonkers_addons', array() );

	return isset( $options[ $setting ] ) ? $options[ $setting ] : $default;
}

/**
 * The Google Maps API key for this site.
 *
 * Themes must not ship third-party credentials. Until 1.1.0 the geocoding call
 * below carried a hardcoded Colorlib key, which meant every install on the
 * internet geocoded through one account -- and once billing lapsed on it the
 * lookup returned REQUEST_DENIED, so the map silently stopped working for
 * everyone rather than failing loudly for anyone.
 *
 * The key now belongs to the site. The Customizer's Contact section saves it as
 * the `bonkers_contact_key` theme mod, and bonkers_option() falls back to the
 * `bonkers_addons_contact_key` option Bonkers Addons used, so existing installs
 * keep their map without touching anything. 1.1.0 read a `bonkers_maps_api_key`
 * mod that nothing writes, so a key typed into the Customizer never loaded a
 * map; that name is still read in case a child theme set it.
 *
 * @return string Empty when the site has not set one.
 */
function bonkers_maps_api_key() {
	$key = (string) bonkers_option( 'contact_key', '' );

	if ( '' === trim( $key ) ) {
		$key = (string) get_theme_mod( 'bonkers_maps_api_key', '' );
	}

	return trim( $key );
}

/**
 * Hook the template part so child overrides also get the map scripts.
 */
function bonkers_enqueue_contact_map() {
	if ( ! bonkers_option( 'contact_enable', true ) && ! is_customize_preview() ) {
		return;
	}

	if ( '' !== bonkers_maps_api_key() && false !== bonkers_get_coordinates() ) {
		wp_enqueue_script( 'bonkers_google_maps_custom' );
	}
}
add_action( 'get_template_part_template-parts/section-contact', 'bonkers_enqueue_contact_map' );

/**
 * Also supply coordinates to plugins that enqueue the map as a dependency.
 */
function bonkers_localize_contact_map() {
	if ( ! wp_script_is( 'bonkers_google_maps_custom' ) ) {
		return;
	}

	$coordinates = bonkers_get_coordinates();
	if ( $coordinates ) {
		wp_localize_script(
			'bonkers_google_maps_custom',
			'bonkersGMaps',
			array(
				'lat'  => (float) $coordinates[0],
				'lon'  => (float) $coordinates[1],
				'zoom' => absint( get_option( 'bonkers_addons_contact_zoom', '13' ) ),
			)
		);
	}
}
add_action( 'wp_print_footer_scripts', 'bonkers_localize_contact_map', 1 );

/**
 * Geocode the contact address, caching the result per address.
 *
 * @return array|false [ lat, lng ], or false when there is no key or the
 *                     lookup fails -- callers fall back to plain text.
 */
function bonkers_get_coordinates() {
	$default_coordinates = array(
		'Central+Park%2C+New+York%2C+NY%2C+United+States' => array( '40.7828647', '-73.9675438' ),
	);

	$coordinates     = get_option( 'bonkers_maps_coordinates' );
	$all_coordinates = wp_parse_args( $coordinates, $default_coordinates );
	$address         = bonkers_option( 'contact_address', __( 'Central Park, New York, NY, United States', 'bonkers' ) );
	$encoded_adress  = rawurlencode( $address );

	// Older versions stored spaces as plus signs. Read both cache formats.
	foreach ( array( $encoded_adress, urlencode( $address ) ) as $index ) {
		if ( isset( $all_coordinates[ $index ] ) && is_array( $all_coordinates[ $index ] )
			&& isset( $all_coordinates[ $index ][0], $all_coordinates[ $index ][1] )
			&& is_numeric( $all_coordinates[ $index ][0] ) && is_numeric( $all_coordinates[ $index ][1] ) ) {
			return $all_coordinates[ $index ];
		}
	}

	$key = bonkers_maps_api_key();

	if ( '' === $key ) {
		return false;
	}

	// The enqueue hook and the template both check coordinates. Avoid
	// retrying the same failed lookup within a request.
	static $lookups = array();
	if ( isset( $lookups[ $key ][ $encoded_adress ] ) ) {
		return $lookups[ $key ][ $encoded_adress ];
	}
	$lookups[ $key ][ $encoded_adress ] = false;

	$response = wp_remote_get(
		add_query_arg(
			array(
				'key'     => rawurlencode( $key ),
				'address' => $encoded_adress,
			),
			'https://maps.googleapis.com/maps/api/geocode/json'
		)
	);

	if ( is_wp_error( $response ) ) {
		return false;
	}

	$g_response = json_decode( wp_remote_retrieve_body( $response ), true );

	if ( ! is_array( $g_response ) || ! isset( $g_response['status'] ) || 'OK' !== $g_response['status'] ) {
		return false;
	}

	$location = $g_response['results'][0]['geometry']['location'] ?? array();
	if ( ! isset( $location['lat'], $location['lng'] ) || ! is_numeric( $location['lat'] ) || ! is_numeric( $location['lng'] ) ) {
		return false;
	}

	$coordinates                    = is_array( $coordinates ) ? $coordinates : array();
	$coordinates[ $encoded_adress ] = array( $location['lat'], $location['lng'] );
	$lookups[ $key ][ $encoded_adress ] = $coordinates[ $encoded_adress ];
	update_option( 'bonkers_maps_coordinates', $coordinates );

	return $coordinates[ $encoded_adress ];
}

/**
 * Markup for whatever the video URL points at.
 *
 * YouTube and Vimeo are built directly rather than through wp_oembed_get(),
 * because oEmbed is an outbound HTTP request made while the page renders: on a
 * host that cannot reach the provider it returns nothing and the section
 * silently disappears, which is what happened on the demo server. Building the
 * iframe from the video id needs no network at all, and lets us use YouTube's
 * no-cookie host.
 *
 * Anything else still goes through oEmbed, and a media file through [video].
 *
 * @param string     $url    Video URL.
 * @param string|int $poster Poster image URL or attachment id, for a self-hosted file.
 *
 * @return string Empty when there is nothing embeddable.
 */
function bonkers_video_embed( $url, $poster = '' ) {
	$url = trim( (string) $url );

	if ( '' === $url ) {
		return '';
	}

	$path      = wp_parse_url( $url, PHP_URL_PATH );
	$extension = strtolower( (string) pathinfo( $path ? $path : '', PATHINFO_EXTENSION ) );

	/*
	 * A self-hosted file gets a native <video> rather than the [video] shortcode.
	 * The shortcode loads MediaElement's script and stylesheet and gives the
	 * player fixed pixel dimensions, which fight the 16:9 box the section draws;
	 * the native element sizes to that box, takes a poster, and makes no extra
	 * request.
	 */
	if ( in_array( $extension, wp_get_video_extensions(), true ) ) {
		if ( is_numeric( $poster ) ) {
			$poster = wp_get_attachment_url( (int) $poster );
		}

		$type = wp_check_filetype( $path ? $path : '' );

		return sprintf(
			'<div class="bonkers-video-embed is-file"><video controls preload="metadata" playsinline%s><source src="%s" type="%s" /></video></div>',
			$poster ? ' poster="' . esc_url( $poster ) . '"' : '',
			esc_url( $url ),
			esc_attr( $type['type'] ? $type['type'] : 'video/' . $extension )
		);
	}

	$frame = '';

	if ( preg_match( '#(?:youtube\.com/(?:watch\?v=|embed/|v/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{6,})#i', $url, $m ) ) {
		$frame = sprintf(
			'https://www.youtube-nocookie.com/embed/%s?rel=0',
			rawurlencode( $m[1] )
		);
	} elseif ( preg_match( '#vimeo\.com/(?:video/)?(\d+)#i', $url, $m ) ) {
		$frame = sprintf( 'https://player.vimeo.com/video/%s', rawurlencode( $m[1] ) );
	}

	if ( $frame ) {
		return sprintf(
			'<div class="bonkers-video-embed"><iframe src="%s" title="%s" loading="lazy" allowfullscreen allow="accelerometer; encrypted-media; picture-in-picture" referrerpolicy="strict-origin-when-cross-origin"></iframe></div>',
			esc_url( $frame ),
			esc_attr__( 'Video', 'bonkers' )
		);
	}

	$oembed = wp_oembed_get( $url );

	if ( $oembed ) {
		return '<div class="bonkers-video-embed">' . $oembed . '</div>';
	}

	return '';
}

/**
 * The posts the front-page work grid shows.
 *
 * Uses a `portfolio` post type when a plugin registers one, and ordinary posts
 * otherwise. (Bonkers Addons, despite what 1.1.0 said, registers none.)
 *
 * @return WP_Query
 */
function bonkers_work_query() {
	$count = max( 1, (int) bonkers_option( 'work_count', 6 ) );
	$type  = post_type_exists( 'portfolio' ) ? 'portfolio' : 'post';

	$query = new WP_Query(
		array(
			'post_type'           => $type,
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);

	// A site with the plugin active but nothing in it yet should still show work.
	if ( 'portfolio' === $type && ! $query->have_posts() ) {
		$query = new WP_Query(
			array(
				'post_type'           => 'post',
				'posts_per_page'      => $count,
				'ignore_sticky_posts' => true,
				'no_found_rows'       => true,
			)
		);
	}

	return $query;
}

/**
 * Icon markup for a widget that can carry either an uploaded image or an icon class.
 *
 * The section widgets only ever accepted an image URL, so every icon meant
 * uploading a file -- and a site that had not done that got a bare column of
 * text. Font Awesome already ships with the theme, so a class name is the
 * cheaper option and it recolours with the design.
 *
 * @param string $image_uri Image URL, or ''.
 * @param string $icon      Icon class such as "fa fa-pencil", or ''.
 * @param string $class     Class for the rendered element.
 *
 * @return string
 */
function bonkers_icon_markup( $image_uri, $icon, $class ) {
	$image_uri = trim( (string) $image_uri );
	$icon      = trim( (string) $icon );

	if ( '' !== $image_uri ) {
		return sprintf(
			'<img src="%s" alt="" class="%s" loading="lazy" />',
			esc_url( $image_uri ),
			esc_attr( $class )
		);
	}

	if ( '' === $icon ) {
		return '';
	}

	// Decorative: the heading beside it already carries the meaning.
	return sprintf(
		'<span class="%s %s" aria-hidden="true"></span>',
		esc_attr( $class . '-glyph' ),
		esc_attr( $icon )
	);
}

/**
 * The shortcode that renders the configured contact form.
 *
 * The form is stored as a bare post id, and more than one form plugin can be
 * active at once. Guessing by "which plugin is installed" picks the wrong one:
 * the demo had a Contact Form 7 form but Kali Forms was also active, so the
 * theme emitted [kaliform id="6"] for a form Kali had never heard of and the
 * section printed the form's title as plain text. Resolve by looking at what
 * the id actually is.
 *
 * @param int|string $form_id Configured form id.
 *
 * @return string Rendered form, or '' when nothing can render it.
 */
function bonkers_contact_form_html( $form_id ) {
	$form_id = absint( $form_id );

	if ( ! $form_id ) {
		return '';
	}

	$type = get_post_type( $form_id );

	if ( 'wpcf7_contact_form' === $type && defined( 'WPCF7_VERSION' ) ) {
		return do_shortcode( '[contact-form-7 id="' . $form_id . '"]' );
	}

	if ( 'kaliforms_forms' === $type && defined( 'KALIFORMS_VERSION' ) ) {
		return do_shortcode( '[kaliform id="' . $form_id . '"]' );
	}

	if ( 'wpforms' === $type && function_exists( 'wpforms' ) ) {
		return do_shortcode( '[wpforms id="' . $form_id . '"]' );
	}

	return '';
}
