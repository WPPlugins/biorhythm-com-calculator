<?php
/**
 * Remove the plugin settings when the plugin is deleted.
 *
 * @package BiorhythmComCalculator
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}
delete_option( 'biorhythm_com_calculator' );
delete_option( 'biorhythm_com_ask_credit' );
