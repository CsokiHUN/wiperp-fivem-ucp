<?php
// 				  	  Functions
// ==================================================

// GENERAL FUNCTIONS
function IssetPage() {
	if(!isset($_GET['page'])) {
		header("Location: /?page=login");
	}
}

function isLoggedin() {
	if(isset($_SESSION['steamid'])) {
		header("Location: /?page=dashboard");
	}
}

function checkLoggedIn() {
	if (!isset($_SESSION['steamid'])) {
		header("Location: /?page=login");
	}
}

function isAdmin() {
	
}

function Logged() {
	if(isset($_SESSION['steamid'])) {
		return true;
	}
	return false;
}

function GetTimezone() {
	date_default_timezone_set('Europe/Budapest');
	setlocale (LC_ALL, 'hungarian');

														    // $dateString = "%B %d., %A";
														// setlocale(LC_ALL,'hungarian');
														// $res=strftime($dateString);
														// echo(iconv('ISO-8859-1', 'UTF-8', $res));
}

function gDate($type) {
	GetTimezone();

	switch ($type) {
		case 0: 
			$result = strftime('%F');
			break;
		case 1:
			$result = strftime('%Y.%m.%d');
			break;
		case 2:
			$result = strftime('%Y.%m.%d %H:%M:%S');
			break;
		case 3:
			$result = strftime('%Y %b %d');
			break;
		case 4:
			$result = strftime('%Y %b %d %H:%M:%S');
			break;
	}

	return iconv('ISO-8859-1', 'UTF-8', $result);
}

/*
NOT USED!

function GetIP() {
	$ip = $_SERVER['REMOTE_ADDR'];
	return $ip;
}

function GetHost() {
	return gethostbyaddr(GetIP());
}

function Browsers() {
	$u_agent = $_SERVER['HTTP_USER_AGENT']; 
	$bname = 'Unknown';
	$platform = 'Unknown';
	$version= "";

	if (preg_match('/linux/i', $u_agent))
	{
		$platform = 'Linux';
	}
	elseif (preg_match('/macintosh|mac os x/i', $u_agent))
	{
		$platform = 'Mac';
	}
	elseif (preg_match('/windows|win32/i', $u_agent))
	{
		$platform = 'Windows';
	}
	if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent)) 
	{ 
		$bname = 'Internet Explorer'; 
		$ub = "MSIE"; 
	} 
	elseif(preg_match('/Firefox/i',$u_agent)) 
	{ 
		$bname = 'Mozilla Firefox'; 
		$ub = "Firefox"; 
	} 
	elseif(preg_match('/Chrome/i',$u_agent)) 
	{ 
		$bname = 'Google Chrome'; 
		$ub = "Chrome"; 
	} 
	elseif(preg_match('/Safari/i',$u_agent)) 
	{ 
		$bname = 'Apple Safari'; 
		$ub = "Safari"; 
	} 
	elseif(preg_match('/Opera/i',$u_agent)) 
	{ 
		$bname = 'Opera'; 
		$ub = "Opera"; 
	} 
	elseif(preg_match('/Netscape/i',$u_agent)) 
	{ 
		$bname = 'Netscape'; 
		$ub = "Netscape"; 
	}
	
	$known = array('Version', $ub, 'other');
	$pattern = '#(?<browser>' . join('|', $known) .
	')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
	if (!preg_match_all($pattern, $u_agent, $matches))
	{
		
	}
	$i = count($matches['browser']);
	if ($i != 1)
	{
		if (strripos($u_agent,"Version") < strripos($u_agent,$ub))
		{
			$version= $matches['version'][0];
		}
		else
		{
			$version= $matches['version'][1];
		}
	}
	else
	{
		$version= $matches['version'][0];
	}
	if ($version==null || $version=="") {$version="?";}
	return array(
		'userAgent' => $u_agent,
		'name'      => $bname,
		'version'   => $version,
		'platform'  => $platform,
		'pattern'    => $pattern
	);
}

function GetBrowser() {
	$ua = Browsers();
	return $browser_name = "" . $ua['name'] . " (" .$ua['platform'] . ")";
}
*/

// MAIL FUNCTIONS
// function sendMail($mail_subject, $mail_recipient, $mail_message)
// {
// 	global $from_email;
// 	global $name;
// 	require($_SERVER['DOCUMENT_ROOT'].'/inc/phpmailer/class.phpmailer.php');
// 	include($_SERVER['DOCUMENT_ROOT'].'/inc/mailer.php');
	
// 	$sender = $from_email;
// 	$replyto = $from_email;
// 	$subject = $mail_subject;
// 	$recipient = $mail_recipient;
	
// 	$message = $mail_message;

// 	$mail->SetFrom($sender, $name);
// 	$mail->AddReplyTo($replyto, $name);
// 	$mail->Subject = $subject;
// 	$mail->MsgHTML($message);
// 	$mail->AddAddress($recipient, $name);

// 	$result = $mail->Send(); 
// 	return $result;
// 	unset($mail);
// }

// DATABASE FUNCTIONS
function getCharacter($id) {
	if (!isset($id)) {
		return array();
	}

	include('db.php');
	$stmt = $databases['fivem']->prepare('SELECT * FROM users WHERE identifier=:id');
	$stmt->execute([
		':id' => $id
	]);
	if ($stmt->rowCount() <= 0) {
		return array();
	} else {
		return $stmt->fetch();
	}
}

function getJobInfo($jobName, $grade) {
	$realJobName = 'Ismeretlen';
	$rankName = 'Ismeretlen';
	$payment = 0;

	include('db.php');

	if (isset($jobName)) {
		$stmt = $databases['fivem']->prepare('SELECT * FROM jobs WHERE name=:name');
		$stmt->execute([
			':name' => $jobName
		]);
		if ($stmt->rowCount() > 0) {
			$result = $stmt->fetch();
			$realJobName = $result['label'];
		}
	}

	if (isset($grade)) {
		$stmt = $databases['fivem']->prepare('SELECT * FROM job_grades WHERE job_name=:jobName AND grade=:grade');
		$stmt->execute([
			':jobName' => $jobName,
			':grade' => $grade
		]);
		$result = $stmt->fetch();

		if ($stmt->rowCount() > 0) {
			$rankName = $result['label'];
			$payment = $result['salary'];
		}
	}

	return [
		'name' => $realJobName,
		'rankName' => $rankName,
		'payment' => $payment
	];
}

function getCharacterVehicles($id) {
	if (!isset($id)) {
		return array();
	}

	include('db.php');

	$stmt = $databases['fivem']->prepare('SELECT * FROM owned_vehicles WHERE owner=:id AND modelname!=""');
	$stmt->execute([
		':id' => $id
	]);

	if ($stmt->rowCount() > 0) {
		return $stmt->fetchAll();
	}

	return array();
}

function getVehicleModelData($model) {
	$model = strtolower($model);

	include('db.php');
	$stmt = $databases['fivem']->prepare('SELECT * FROM vehicles WHERE LOWER(model)=:model');
	$stmt->execute([
		':model' => $model
	]);

	if ($stmt->rowCount() > 0) {
		return $stmt->fetch();
	} else {
		$stmt = $databases['fivem']->prepare('SELECT * FROM premium WHERE LOWER(name)=:model');
		$stmt->execute([
			':model' => $model
		]);
		if ($stmt->rowCount() > 0) {
			$result = $stmt->fetch();

			return [
				'name' => $result['label'],
				'model' => $model,
				'price' => $result['price'],
				'isPremium' => true,
				'category' => 'car',
				'imglink' => $result['imglink']
			];
		}
	}

	return [
		'name' => $model,
		'model' => $model,
		'price' => 0,
		'category' => 'car',
		'imglink' => ''
 	];

}

function getVehicleColor($color) {
	$colors = json_decode(file_get_contents('assets/vehiclecolors.json'), true);

	return $colors[$color];
}

function getItemData($item) {
	$result = [
		'name' => $item,
		'label' => 'Ismeretlen',
		'weight' => 1,
		'rare' => 0,
		'can_remove' => 1
	];

	include('db.php');
	$stmt = $databases['fivem']->prepare('SELECT * FROM items WHERE name=:name');
	$stmt->execute([
		':name' => $item
	]);

	if ($stmt->rowCount() > 0) {
		return $stmt->fetch();
	}

	return $result;
}

function getCharacterItems($id) {
	if (!isset($id)) {
		return array();
	}

	include('db.php');
	$stmt = $databases['fivem']->prepare('SELECT inventory, loadout FROM users WHERE identifier=:id');
	$stmt->execute([
		':id' => $id		
	]);	
	
	if ($stmt->rowCount() > 0) {
		$result = $stmt->fetch();
		$items = array();

		$inventory = json_decode($result['inventory'], true);
		$loadout = json_decode($result['loadout'], true);

		foreach($inventory as $itemName => $count) {
			$itemData = getItemData($itemName);

			array_push($items, [
				'name' => $itemName,
				'label' => $itemData['label'],
				'count' => $count,
				'canRemove' => $itemData['can_remove'] ? true : false, //eldobható
				'weight' => $itemData['weight'],
			]);
		}

		foreach($loadout as $weaponName => $value) {
			$itemData = getItemData($itemName);

			array_push($items, [
				'name' => $weaponName,
				'label' => $itemData['label'],
				'count' => $value['ammo'],
				'canRemove' => true,
				'weight' => $itemData['weight'],
			]);
		}

		return $items;
	} 

	return array();
}

// UCP LOG FUNCTIONS
function addLog($content, $typ, $source, $target) {
	if (!isset($typ)) {
		$typ = 'ucp';
	}

	include('db.php');
	$stmt = $databases['ucp']->prepare('INSERT INTO logs SET content=:content, typ=:typ, source=:source, target=:target');
	$stmt->execute([
		':content' => $content,
		':typ' => $typ,
		':source' => $source,
		':target' => $target
	]);

	return true;
}

?>