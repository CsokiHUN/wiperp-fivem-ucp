<?php
	$steamid = $_SESSION['steamid'];

	addLog($_SESSION['steamdata']['personaname'] . ' kijelentkezett az UCP-ből.', null, $steamid, $steamid);

	unset($_SESSION['steamid']);
	unset($_SESSION['steam:fivem']);
	unset($_SESSION['steamdata']);
	unset($steamid);
	
	session_destroy();	
	header("Location: /?page=login");
?>