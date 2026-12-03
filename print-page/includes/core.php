<?php

if (!defined('ABSPATH')) exit;

// phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
if( !class_exists( 'PPBPlugin' ) ){
    // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedClassFound
    class PPBPlugin{
        function __construct(){
            $this -> loaded_classes();
        }
 
        function loaded_classes(){
			// Black Friday sale page (bpl-tools DealPage). Holds the sale facts the campaign card and the plugins-page link read.
			require_once PPB_DIR_PATH . 'includes/Deal.php';
			require_once PPB_DIR_PATH . 'includes/BFCMCamping.php';
			require_once PPB_DIR_PATH . 'includes/Init.php';
			require_once PPB_DIR_PATH . 'includes/AdminMenu.php';
			require_once PPB_DIR_PATH . 'includes/Enqueue.php';
			require_once PPB_DIR_PATH . 'includes/ShortCode.php';
			require_once PPB_DIR_PATH . 'includes/CustomColumn.php';
			require_once PPB_DIR_PATH . 'includes/Ajax.php';

			new PrintPage\Init();
			new PrintPage\AdminMenu();
			new PrintPage\Enqueue();
			new PrintPage\ShortCode();
			new PrintPage\CustomColumn();
			new PrintPage\Ajax();
		}
        
    }
    new PPBPlugin();
}