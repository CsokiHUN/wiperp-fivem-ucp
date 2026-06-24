<?php
ob_start();
if (!isset($_SESSION)) {
	session_start();
}
require($_SERVER['DOCUMENT_ROOT'] . '/inc/functions.php');


if (isset($_GET['login'])) {
	require 'openid.php';
	try {
		require 'SteamConfig.php';
		$openid = new LightOpenID($steamauth['domainname']);
		
		$result = [
			"error" => "No result!",
		];

		if(!$openid->mode) {
			$openid->identity = 'https://steamcommunity.com/openid';
			// header('Location: ' . $openid->authUrl());
			$result = [
				"location" => $openid->authUrl(),
			];
		} elseif ($openid->mode == 'cancel') {
			$result = [
				"error" => 'Felhasználó megszakította az autentikációt!',
			];
		} else {
			if($openid->validate()) { 
				$id = $openid->identity;
				$ptn = "/^https?:\/\/steamcommunity\.com\/openid\/id\/(7[0-9]{15,25}+)$/";
				preg_match($ptn, $id, $matches);
				
				$steamid = $matches[1];
				$_SESSION['steamid'] = $steamid;

				if (!headers_sent()) {
					$_SESSION['steam:fivem'] = 'steam:' . dechex($steamid);

					$steamdata = getSteamData($steamid);
					$_SESSION['steamdata'] = $steamdata;

					addLog($steamdata['personaname'] . ' bejelentkezett az UCP-be.', null, $steamid, $steamid);

					header('Location: /?page=dashboard');
					exit;
				// } else {
				// 	$result = [
				// 		"innerHTML" => '<script type="text/javascript">
				// 							window.location.href="' . $steamauth["loginpage"] . '";
				// 						</script>
				// 						<noscript>
				// 							<meta http-equiv="refresh" content="0;url=' . $steamauth["loginpage"] . '" />
				// 						</noscript>',
				// 	];
					// exit;
				}
			} else {
				$result = [
					"error" => 'Felhasználó nincs bejelentkezve!',
				];
			}
		}

		echo json_encode($result);
	} catch(ErrorException $e) {
		echo $e->getMessage();
	}
}

function getSteamData($steamid) {
	if (!isset($steamid) && strlen($steamid) > 0) {
		return json_encode([ 'error' => 'steamid not received!']);
	}

	require('SteamConfig.php');

	$fileContent = file_get_contents("https://api.steampowered.com/ISteamUser/GetPlayerSummaries/v0002/?key=" . $steamauth['apikey'] . "&steamids=" .$steamid); 

	$data = json_decode($fileContent, true);
	$newData = $data['response']['players'][0];

	if (isset($_SESSION['steamid']) && $_SESSION['steamid'] == $steamid) {
		$_SESSION['steamdata'] = $newData;
	}

	return $newData;
}

// if (isset($_GET['update'])){
// 	unset($_SESSION['steam_uptodate']);
// 	require 'userInfo.php';
// 	header('Location: '.$_SERVER['PHP_SELF']);
// 	exit;
// }
?>
