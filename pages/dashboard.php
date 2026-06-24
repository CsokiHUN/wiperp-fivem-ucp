<?php
	checkLoggedIn();

	include('inc/header.php');
?>

<script>
	const players = getServerPlayers()
	.then(data => {
		const span = document.querySelector('#currentPlayers')
		span.innerHTML = data.length
	})
</script>

<div id="wrapper">
	<section class="bg-grey-50 border-bottom-1 border-grey-200 relative">
		<div class="container">
			<div class="row">
				<div class="col-md-8 col-md-offset-2">
					<div class="title outline">
						<h4><i class="fa fa-sitemap"></i> Főoldal</h4>
						<p>Üdvözöllek a <b><?=$SERVER_NAME?></b> kezelőfelületén, kedves <b><?=$_SESSION['steamdata']['personaname']?></b>.</p>
					</div>
				</div>
			</div>
			
			<div class="row">
				<script src="https://cdn.jsdelivr.net/npm/chart.js@2.8.0"></script>
				<div class="col-md-8 col-md-offset-2" style="margin-bottom: 10vh;">
					<h5 style="margin-bottom: 1vh; float: left;">
						Játékos grafikon
					</h5>
					<div style="float: right;">
						Jelenleg: <span id="currentPlayers">...</span>/128
					</div>
					<canvas id="playersChart"></canvas>
				</div>
				<?php
					$chartData = require('inc/fivem/serverchart.php');
				?>
				<script>
					const chartData = <?=$chartData?>;
					const dates = chartData.map(elem => {
						const timestamp = parseInt(elem['thistime']);
						const date = new Date(timestamp * 1000);

						let hours = date.getHours();
						let minutes = date.getMinutes();
						let seconds = date.getSeconds();

						if (hours < 10) {
							hours = '0' + hours;
						}

						if (minutes < 10) {
							minutes = '0' + minutes;
						}

						if (seconds < 10) {
							seconds = '0' + seconds;
						}

						return hours + ':' + minutes + ':' + seconds;
					});
					const playerCounts = chartData.map(elem => parseInt(elem['playercount']));

					const chartCanvas = document.querySelector('#playersChart');

					const ctx = chartCanvas.getContext('2d');
					const chart = new Chart(ctx, {
						type: 'line',

						data: {
							labels: dates,
							datasets: [{
								label: 'Játékosok',
								fill: false,
								backgroundColor: SERVERCOLOR,
								borderColor: SERVERCOLOR,
								data: playerCounts
							}]
						},
						options: {
							layout: { //Line nevek listázása fent
								display: false
							},
							legend: {
								display: false
							},
							plugins: {
								filler: {
									propagate: false
								},
							},
							scales: {
								yAxes: [{
									ticks: {
										suggestedMin: 0,
										suggestedMax: 128,
										stepSize: 16
									}
								}]
							}
						}
					});
				</script>
			</div>

			<div class="row">

				<div class="col-md-8 col-md-offset-2">
					<div class="title outline">
						<h4><i class="fas fa-star"></i> Leg-ek</h4>
					</div>
				</div>

				<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
					<div class="card card-hover">					
						<div class="caption">
							<?php
								$query = $databases['fivem']->prepare('SELECT firstname, lastname, CAST(JSON_EXTRACT(accounts, "$.bank") AS INT) AS bank FROM users ORDER BY bank DESC');
								$query->execute();
								$kulakplayer = $query->fetch(PDO::FETCH_ASSOC);
							?>

							<h3 class="card-title"><?= $kulakplayer['firstname'] . ' ' . $kulakplayer['lastname'] ?></h3>
							<ul><li>Leggazdagabb játékos (<?= number_format($kulakplayer['bank']) . $MONEY_TYPE ?>).</li></ul>
						</div>
					</div>
				</div>
						
				<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
					<div class="card card-hover">					
						<div class="caption">
							<?php
								$query = $databases['fivem']->prepare('SELECT firstname, lastname, playedtime FROM users ORDER BY playedtime DESC LIMIT 1');
								$query->execute();
								$kockaplayer = $query->fetch(PDO::FETCH_ASSOC);
							?>

							<h3 class="card-title"><?= $kockaplayer['firstname'] . ' ' . $kockaplayer['lastname'] ?></h3>
							<ul><li>Legtöbbet játszott (<?= number_format($kockaplayer['playedtime'])?> másodperc).</li></ul>
						</div>
					</div>
				</div>
						
				<div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
					<div class="card card-hover">				
						<div class="caption">
							<h3 class="card-title">Daniel Xue</h3>
							<ul><li>Legnagyobb szabályszegő (999 adminjail).</li></ul>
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