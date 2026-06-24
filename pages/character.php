<?php 
	checkLoggedIn();

	require('inc/header.php');

	// $license = '11798e63eb435a4eff85999fc62002448644a361'; //Ide csak egy random id tesztelésnek :D
	$license = '0763af5b942de73f622a395c88390c87a8d0a7da'; //Ide csak egy random id tesztelésnek :D
	// $license = 'e852bc25372ece1ed27753a9d95864aee97b8b5f'; //Ide csak egy random id tesztelésnek :D

	if (isset($_GET['license'])) {
		$license = htmlspecialchars($_GET['license'], ENT_QUOTES);
	}

	$characterData = getCharacter($license);
	if (count($characterData) == 0) { //nem található, valami infobox?
		header("Location: /?page=dashboard");
	}

	$characterName = $characterData['firstname'] . ' ' . $characterData['lastname'];
	$moneyData = json_decode($characterData['accounts'], true);
?>

<div id="wrapper">
	<section class="bg-grey-50 border-bottom-1 border-grey-200 relative">
		<div class="container">
			<div class="row">
				<script>
					isPlayerOnline(<?php echo(json_encode($license)) ?>)
						.then(online => {
							const elem = document.querySelector('#playerOnline')

							elem.innerText = '(' + (online ? 'online' : 'offline') + ')'
						})
				</script>

				<div class="text-center" style="margin-bottom: 10vh; margin-top: 10vh;">
					<h2><?=$characterName?></h2>
					<i id="playerOnline"></i>
				</div>

				<div class="tab-select">
					<ul class="nav nav-tabs">
						<li class="active"><a href="#tabs1" data-toggle="tab"><i class="fa fa-user"></i> Karakter</a></li>
						<li><a href="#tabs2" data-toggle="tab"><i class="fa fa-car"></i> Járművek</a></li>
						<li><a href="#tabs3" data-toggle="tab"><i class="fa fa-suitcase"></i> Tárgyak</a></li>
						<li><a href="#tabs4" data-toggle="tab"><i class="fa fa-gavel"></i> Admin</a></li>
					</ul>

					<div class="tab-content border-1 border-grey-300 padding-20">
						<!-- Karakter -->
						<div class="tab-pane fade in active" id="tabs1">
							<div class="row">
								<div class="col-md-4">
									<div class="container-fluid" id="characterData">
										<h4>Általános információk</h4>
										<strong>FiveM ID:</strong> <?=$characterData['identifier']?><br>
										<strong>Email:</strong> (nincs)<br>
										<strong>Utolsó bejelentkezés:</strong> (nincs)
										<br><br>
										<strong>Játszott idő:</strong> (nincs) óra<br>
										<strong>Telefonszám:</strong>
										<?php 
										if(strlen($characterData['phone_number']) > 0) { 
											echo($characterData['phone_number']);
										} else {
											echo('Nincs');
										}
										?><br>
										<strong>Nem:</strong> 
										<?php 
											$gender = 'Férfi';
											if ($characterData['sex'] == 'f') {
												$gender = 'Nő';
											}
											echo($gender);
										?><br>
										<strong>Születési idő:</strong> <?=$characterData['dateofbirth']?><br>
										<strong>Magasság:</strong> <?=$characterData['height'] . 'cm'?><br>
									</div>
								</div>
											
								<div class="col-md-4">
									<div class="container-fluid" id="characterData">
										<h4>Vagyon</h4>
										<strong>Készpénz:</strong> <?=number_format($moneyData['money']) . $MONEY_TYPE?><br>
										<strong>Banki egyenleg:</strong> <?=number_format($moneyData['bank']) . $MONEY_TYPE?><br>
										<strong>Piszkos pénz:</strong> <?=number_format($moneyData['black_money']) . $MONEY_TYPE?><br>
										<strong>Prémium Pont:</strong> <?=number_format($characterData['premiumpont']) . 'PP'?>
										<br><br>
										<strong>Munka:</strong> <?php 
											$jobInfo = getJobInfo($characterData['job'], $characterData['job_grade']);
											echo($jobInfo['name'] . ' - ' . $jobInfo['rankName']);
										?>
										<br>
										<strong>Fizetés:</strong> <?php 
											echo(number_format($jobInfo['payment']) . $MONEY_TYPE);
										?>
										<br>
									</div>
								</div>
								
								<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
									<div class="container-fluid" id="characterData">
										<h4>Egyéb</h4>
										<strong>Halott:</strong> 
										<?php 
											if ($characterData['is_dead'] == 1) {
												echo('Igen');
											} else {
												echo('Nem');
											}
										?><br>
										<strong>Admin:</strong> 
										<?php
											if ($characterData['group'] == 'user') {
												echo('Nem');
											} else {
												echo($characterData['group']);
											}
										?>
									</div>
								</div>
							</div>

							<!-- ADMIN CHECK -->
							<div class="panel panel-info margin-top-20">
								<div class="panel-heading">
									<h3 class="panel-title">Admin</h3>
								</div>

								<div class="panel-body text-center">
									<button class="btn btn-info" onclick='nameChange(<?=json_encode(array( "license" => $license, "oldname" => $characterName ))?>)'>Név csere</button>
									<button class="btn btn-secondary" onclick='jobChange(<?=json_encode(array( "license" => $license, "oldjob" => $characterData["job"]))?>)'>Munka beállítása</button>
									<button class="btn btn-danger">Admin szint módosítás</button>
								</div>
							</div>

							<div class="panel panel-danger margin-top-20">
								<div class="panel-heading">
									<h3 class="panel-title">Pénz Beállítása</h3>
								</div>

								<div class="panel-body text-center">
									<button class="btn btn-warning" onclick='moneyChange(
										<?=json_encode(array( "license" => $license, "typ" => "money", "oldvalue" => $moneyData["money"] ))?>
									)'>Készpénz</button>
									<button class="btn btn-primary" onclick='moneyChange(
										<?=json_encode(array( "license" => $license, "typ" => "bank", "oldvalue" => $moneyData["bank"] ))?>
									)'>Banki egyenleg</button>
									<button class="btn btn-danger" onclick='moneyChange(
										<?=json_encode(array( "license" => $license, "typ" => "black_money", "oldvalue" => $moneyData["black_money"] ))?>
									)'>Piszkos pénz</button>
								</div>
							</div>
						</div>

						<!-- Járművek -->	
						<div class="tab-pane fade in" id="tabs2">
							<div class="row">
								<div class="text-center">
									<button class="btn btn-danger" onclick='deleteAllVehicle(<?=json_encode($license)?>)'>Összes jármű törlése</button>
								</div>

								<?php
									$vehicles = getCharacterVehicles($license);
									if (count($vehicles) > 0) {
										?>
											<div class="container-fluid padding-20" id="characterData">
												<?php
													foreach ($vehicles as $key => $value) {
														$vehicleData = json_decode($value['vehicle'], true);
														$modelData = getVehicleModelData($value['modelname']);
														?>
															<div class="card col-md-4 border-1 border-grey-200 padding-10">
																<center>
																	<img class="card-img-top" id="vehicleImage" src="<?=$modelData['imglink']?>" onerror="this.src = 'assets/img/car-solid.svg'"/>
																</center>
																<div class="card-body margin-top-10">
																	<div class="card-title text-center padding-bottom-5"><?=$modelData['name']?></div>
																	<div class="card-text">
																		<br>
																			<h4>Alap adatok</h4>
																		<br>
																		<b>Model: </b><?=$vehicleData['model'] . ' / ' . $value['modelname']?><br>
																		<b>Rendszám: </b><?=$value['plate']?><br>
																		<b>Üzemanyag: </b><?=round($vehicleData['fuelLevel'], 1) . '%'?><br>
																		<b>Kaszni állapot: </b><?=round($vehicleData['bodyHealth'] / 10, 1) . '%'?><br>
																		<b>Motor állapot: </b><?=round($vehicleData['engineHealth'] / 10, 1) . '%'?><br>
																		<b>Koszosság: </b><?php echo(($vehicleData['dirtLevel'] > 0) ? 'Koszos' : 'Tiszta'); ?><br>
																		<b>Szín: </b>
																		<div id="colorSquare" style="background-color: <?=getVehicleColor($vehicleData['color1'])['hex']?>"></div>
																		<div id="colorSquare" class="margin-top-5" style="background-color: <?=getVehicleColor($vehicleData['color2'])['hex']?>"></div>
																		</div>

																		<div class="text-center">
																			<button class="btn btn-warning" onclick='deleteVehicle(<?=json_encode($vehicleData)?>)'>Jármű törlése</button>
																		</div>
																</div>
															</div>
														<?php
													}
												?>
											</div>
										<?php
									} else {
										?>
										<h2 class="text-center" style="margin-top: 10vh; margin-bottom: 10vh;">Nincs egyetlen járműved sem.</h2>
										<?php
									}
								?>
							</div>
						</div>

						<!-- Inventory -->
						<?php
							//Sorok, oszlopok száma -> 12x5 = 60 slot
							$COLUMN_MAX = 12;
							$ROW_MAX = 5;
							$items = getCharacterItems($license);
						?>
						<div class="tab-pane fade in" id="tabs3">
							<div class="row">
								<div id="inventory">
									<h4 class="text-center padding-bottom-10"><?=count($items) . '/' . ($COLUMN_MAX * $ROW_MAX)?>db tárgyad van.</h4>

									<div class="container-fluid" id="characterData" onselectstart="return false">
									<?php
										$row = $column = 0;
										for ($slot=0; $slot < $COLUMN_MAX * $ROW_MAX; $slot++) { 
											?>
											<!-- <?=$slot?> -->
											<div class="itemSlot">
												<?php
													if (isset($items[$slot])) {
														$item = $items[$slot];
														?>
															<div id="item" class="tooltip-custom">
																<img src="assets/items_image/<?=$item['name']?>.png" onerror="this.src = 'assets/items_image/burger.png'"/>
																<span id="itemCount"><?=$item['count']?></span>

																<span class="tooltiptext">
																	<b><?=$item['label']?></b>
																	<br>
																	<?='Súly: ' . ($item['count'] * (float)$item['weight']) . 'kg'?>
																	<br>
																	<?='Eldobható: ' . ($item['canRemove'] ? 'Igen' : 'Nem')?>
																	<!-- ADMIN -->
																	<br>
																	<b>Admin:</b>
																	<br>
																	<span class="text-danger">törléshez kattints a tárgyra!</span>
																</span>
															</div>
														<?php
													}
												?>
											</div>
											<?php
											$column = $column + 1;
											if ($column >= $COLUMN_MAX) {
												$column = 0;
												$row++;
											}
										}
									?>
									</div>
									<div class="margin-top-30">
										<h4 class="text-center padding-bottom-10">Admin</h4>
										<button class="btn btn-success">Tárgy adása</button>
										<button class="btn btn-danger">Összes tárgy törlése</button>
									</div>
								</div>
							</div>
						</div>

						<!-- Adminjail / Kitiltások -->
						<div class="tab-pane fade in" id="tabs4">
							<div class="row">
								<div class="col-lg-12">
									<h4>Admin börtön</h4>
									<div class="container-fluid" id="characterData">
										<table class="table table-striped">
											<thead>
												<tr>
													<th>Aktuális</th>
													<th>Dátum</th>
													<th style="width: 45%;">Indok</th>
													<th>Idő</th>
													<th>Admin</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>Igen</td>
													<td><?=gDate(2)?></td>
													<td>Indokocska ami nagyon</td>
													<td>60 perc</td>
													<td>Csoki</td>
												</tr>
											</tbody>
										</table>

									</div>
									<hr class="margin-top-35 padding-bottom-10">
									<h4>Kitiltások</h4>
									<div class="container-fluid" id="characterData">
										<table class="table table-striped">
											<thead>
												<tr>
													<th>Aktuális</th>
													<th>Dátum</th>
													<th style="width: 45%;">Indok</th>
													<th>Idő</th>
													<th>Admin</th>
												</tr>
											</thead>
											<tbody>
												<tr>
													<td>Igen</td>
													<td><?=gDate(2)?></td>
													<td>Indokocska ami nagyon</td>
													<td>60 perc</td>
													<td>Csoki</td>
												</tr>
											</tbody>
										</table>
									</div>
								</div>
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