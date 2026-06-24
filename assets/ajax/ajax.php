<?php

if(isset($_GET['function']))
{
	if($_GET['function'] !== '')
	{
		switch($_GET['function'])
		{
			// case 'userlogin': UserLogin(); break;
			case 'steamData': 
				if (isset($_POST['steamid'])) {
					unset($_GET['login']);
					require($_SERVER['DOCUMENT_ROOT'] . '/inc/steamauth/steamauth.php');
					echo getSteamData($_POST['steamid']);
					// echo json_encode([ 'error' => 'leftu' ]);

				} else {
					echo json_encode([ 'error' => 'steamid missing!' ]);
				}
				break;
			default: 
				echo 'error';
				break;
		}
	}
	else
	{
		header('Location: /?=login');
	}
}
else
{
	header('Location: /?=login');
}

?>