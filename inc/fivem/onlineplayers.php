<?php
	require($_SERVER['DOCUMENT_ROOT'] . '/inc/config.php');

	$players = file_get_contents($LOCALSERVER . "players.json");
	if (isset($players)) {
		echo $players;
	} else {
		echo 'FiveM server unrechable!';
	}
?>