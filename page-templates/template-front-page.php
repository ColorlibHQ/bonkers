<?php
/**
 * Template Name: Front Page
 * The template for Front Page
 *
 * @link    https://codex.wordpress.org/Template_Hierarchy
 *
 * @package Bonkers
 */

get_header(); ?>


<?php
// The order is set by dragging sections in Customizer, Front Page Sections.
foreach ( bonkers_front_page_section_order() as $bonkers_section ) {
	get_template_part( 'template-parts/section-' . $bonkers_section, 'front-page' );
}
?>


<?php

get_footer();
