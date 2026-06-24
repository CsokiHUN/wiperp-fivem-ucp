<?php

isLoggedin();

include("inc/header.php");

?>
	<div id="wrapper">
		<section class="hero hero-panel" style="background-image: url(assets/img/cover/cover-login.png);">
			<div class="container relative">
				<div class="row">
					<div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 pull-none margin-auto">
						<div class="panel panel-default panel-login">
							<div class="panel-heading">
								<h3 class="panel-title"><i class="fa fa-user"></i> Bejelentkezés</h3>
							</div>
							
							<div class="animated fadeIn">
								<div class="panel-body">							
									<form name="login">
										<div id="ajax"></div>
										<div class="w-100 text-center">
											Bejelentkezéshez kattints a Steam logóra!
											<i class="fab fa-steam fa-10x" id="steamIcon" onclick="loginUser()"></i>
											
											<i class="mt-3">Fontos hogy az autentikáció során azt a fiókot használd amit a játék során is!</i>
										</div>
									</form>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</div>
	
	<?php include('inc/footer.php') ?>
	
	<script type="text/javascript">
	$(document).ready(function()
	{
		setInterval(function(){
			$("#message").slideUp("slow");
		}, 6000);
	});
	</script>
	
	<!-- AJAX -->
	<script src="assets/ajax/login.js" type="text/javascript"></script>
