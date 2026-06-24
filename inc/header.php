<?php 
    // var_dump($menus); 
	$menus = [];

	// echo isLoggedin();
	if (Logged()) { //Ha be van logolva
		$menus = [
			[
				"text" => "Főoldal",
				"link" => "dashboard",
				// "target" => "_blank",
			],
			[
				"text" => "Karakter Áttekintés",
				"link" => "character",
			],
			[
				"text" => "Online Játékosok",
				"link" => "online",
			],
			[
				"text" => "Admin részleg",
				"link" => "staff-management",
			],
			[
				"text" => "Logok",
				"sub" => [
					[
						"text" => "UCP",
						"link" => "???"
					],
					[
						"text" => "Szerver",
						"link" => "???"
					]
				],
			],
		];
	} else { // főoldal, login nélkül
		$menus = [
			[
				"text" => "Főoldal",
			]
		];
	}

?>

<!DOCTYPE html>
<html lang="hu">
<head>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">

	<title><?=$SERVER_NAME?> - UCP</title>
	
	<!-- CORE CSS -->
	<link href="assets/plugins/bootstrap/css/bootstrap.min.css" rel="stylesheet">
	<link href="assets/plugins/fontawesome/css/all.min.css" rel="stylesheet">
	<link href='http://fonts.googleapis.com/css?family=Roboto:400,100,300,500,700' rel='stylesheet' type='text/css'> 

	<!-- THEME CSS -->
	<link href="assets/css/theme.min.css" rel="stylesheet">
	<link href="assets/css/custom.css" rel="stylesheet">

	<script src="assets/plugins/jquery/jquery-3.6.0.min.js"></script>
	<script src="assets/js/functions.js"></script>

	<!-- PLUGINS -->
	<link href="assets/plugins/animate/animate.min.css" rel="stylesheet">

	<link href="assets/plugins/alertify/css/alertify.min.css" rel="stylesheet">
	<link href="assets/plugins/alertify/css/themes/default.css" rel="stylesheet">
	<script src="assets/plugins/alertify/alertify.min.js"></script>

	<script src="https://cdnjs.cloudflare.com/ajax/libs/bootbox.js/5.5.2/bootbox.min.js"></script>
</head>

<body class="fixed-header">
	<header>
		<div class="container">
			<!--
				TODO: Fixelni kell mert nem működik!
				<span class="bar hide navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
					<i class="fas fa-bars"></i>
				</span>
			-->

			<a href="/?page=<?=(Logged() ? 'dashboard' : 'login')?>" class="logo"><img src="assets/img/logo.png" height="40" width="40"></a>

			<nav class="navbar">		
				<div id="navbar" class="navbar-collapse collapse">
					<ul>
                        <?php
                            if (isset($menus)) {
                                foreach ($menus as $key => $value) {
                                    if (!isset($value["link"])) {
                                        $value["link"] = "#";
                                    }

                                    $target = '';
                                    if (isset($value["target"])) {
                                        $target = 'target="' . $value["target"] . '"';
	                                }

									if (isset($value["sub"])) {
										echo('<li class="dropdown"><a href="#" data-toggle="dropdown" class="dropdown-toggle">' . $value["text"] . ' <i class="fas fa-sort-down"></i></a>');
										echo('<ul class="dropdown-menu default">');
										foreach($value["sub"] as $key2 => $value2) {
											echo('<li><a href="' . $value2["link"] . '">' . $value2["text"] . '</a></li>');
										}
										echo('</ul>');
										echo('</li>');
									} else {
										echo('<li><a href="?page=' . $value["link"] . '"' . $target . '>' . $value["text"] . '</a></li>');
									}
                                }
                            }
                        ?>
					</ul>
				</div>
			</nav>

			<?php 
				if (Logged()) {
					$steamdata = $_SESSION['steamdata'];
					?>
					<div class="nav-right">
						<div class="nav-profile dropdown">
							<a href="#" class="dropdown-toggle" data-toggle="dropdown"><img src="<?=$steamdata['avatar']?>" alt='avatar'><span><?=$steamdata['personaname']?> <i class="fas fa-sort-down drop-arrow"></i></span></a>
							
							<ul class="dropdown-menu">
								<li><a href="/?page=settings"><i class="fa fa-gear"></i> Beállítások</a></li>
								<li><a href="/?page=logout"><i class="fa fa-power-off"></i> Kijelentkezés</a></li>
							</ul>
						</div>
					</div>
					<?php
				}
			?>

		</div>
	</header>
