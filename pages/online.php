<?php 
	checkLoggedIn();

	include('inc/header.php');
?>

<script>
	const getData = () => {
		const tbody = document.querySelector('#onlinePlayers')
		const playerCount = document.querySelector('#playerCount')
		playerCount.innerHTML = '<i>Betöltés...</i>'
		tbody.innerHTML = ''

		const players = getServerPlayers()
		.then(data => {
			tbody.innerHTML = ''

			let html = ''

			data.map((element) => {
				tbody.innerHTML = tbody.innerHTML + '<tr><td>' + element.id + '</td><td>' + element.name + '</td><td>' + element.ping + '</td></tr>'
			})

			playerCount.innerText = data.length
		})
	}

	window.onload = getData;
</script>


	<div id="wrapper">	
		<!-- <section class="hero" style="background-image: url(assets/img/cover/cover-game.png);">
			<div class="hero-bg"></div>
			<div class="container">
				<div class="page-header">
					<div class="page-title">Online players</div>
				</div>
			</div>
		</section> -->
		
		<section class="elements">
			<div class="container">
				<div class="row">
					<h4>Jelenleg <b><span id="playerCount"></span></b> játékos van a szerveren. <i class="fas fa-sync" onclick="getData()"></i></h4><br>
					<div class="row">
						<div class="col-lg-12">
							<div class="panel panel-default">
								<div class="panel-body">
									<table class="table table-striped">
										<thead>
											<tr>
												<th>#</th>
												<th>Név</th>
												<th>Ping</th>
											</tr>
										</thead>
										
										<tbody id="onlinePlayers"> <!-- JS -->
										</tbody>
									</table>	
								</div>
							</div>
						</div>
					</div>		
				</div>
			</div>
		</section>
	</div>
	
<?php
	include('inc/footer.php');
?>