<div id="wrapper">	
	<section class="elements">
		<div class="container">
			<div class="row">
				<div class="bg-grey-50 border-bottom-1 border-grey-200 relative">
					<script>
						isPlayerOnline(<?php echo(json_encode($license)) ?>)
							.then(online => {
								const elem = document.querySelector('#playerOnline')

								elem.innerText = '(' + (online ? 'online' : 'offline') + ')'
							})
					</script>
					<div class="text-center" style="margin-bottom: 10vh">
						<h2><?=$characterData['firstname'] . ' ' . $characterData['lastname']?></h2>
						<i id="playerOnline"></i>
					</div>

					<div class="tab-select">
						<ul class="nav nav-tabs">
							<li class="active"><a href="#tabs1" data-toggle="tab"><i class="fa fa-user"></i> Karakter Áttekintés</a></li>
							<li><a href="#tabs2" data-toggle="tab"><i class="fa fa-car"></i> Járművek</a></li>
							<li><a href="#tabs3" data-toggle="tab"><i class="fa fa-suitcase"></i> Inventory</a></li>
							<li><a href="#tabs4" data-toggle="tab"><i class="fa fa-gavel"></i> Admin</a></li>
						</ul>
						
						<div class="tab-content border-1 border-grey-300 padding-20">
							<div class="tab-pane fade in active" id="tabs1">							
								<div class="row">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="container" id="characterData">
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
												
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="container" id="characterData">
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
										<div class="container" id="characterData">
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
							</div>
							
							<!-- <div class="tab-pane fade" id="tabs2">
								<div class="row">
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="container">
											<img src="assets/img/vehicles/402.png" draggable="false"><br><br>
											<h4>Buffalo (ID 402)</h4>
											<strong>Value:</strong> Donated<br>
											<strong>Car plate:</strong> 91837<br>
											<strong>Health:</strong> 100%<br>
											<strong>Fuel:</strong> 85%<br><br><br>
										</div>
									</div>
												
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="container">
											<img src="assets/img/vehicles/482.png" draggable="false"><br><br>
											<h4>Burrito (ID 482)</h4>
											<strong>Value:</strong> $85,000<br>
											<strong>Car plate:</strong> 91817<br>
											<strong>Health:</strong> 100%<br>
											<strong>Fuel:</strong> 35%<br><br><br>
										</div>
									</div>
									
									<div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
										<div class="container">
											<img src="assets/img/vehicles/560.png" draggable="false"><br><br>
											<h4>Sultan (ID 560)</h4>
											<strong>Value:</strong> Donated<br>
											<strong>Car plate:</strong> 91837<br>
											<strong>Health:</strong> 100%<br>
											<strong>Fuel:</strong> 85%<br><br><br>
										</div>
									</div>
								</div>
							</div>	
							
							<div class="tab-pane fade" id="tabs3">
								This feature is still in development.
							</div>
							
							<div class="tab-pane fade" id="tabs4">
								<h3>Admin jails</h3><br>
								<div class="row">
									<div class="col-lg-12">
										<div class="panel panel-default">
											<div class="panel-body">
												<table class="table table-striped">
													<thead>
														<tr>
															<th>Date</th>
															<th>Character name</th>
															<th>Reason</th>
															<th>Length</th>
															<th>Admin</th>
														</tr>
													</thead>
													
													<tbody>
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>Testing</td>
															<td>60 minutes</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>Testing</td>
															<td>60 minutes</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>Testing</td>
															<td>60 minutes</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>Testing</td>
															<td>60 minutes</td>
															<td>Tank</td>
														</tr>
													</tbody>
												</table>	
											</div>
										</div>
									</div>
								</div><br><br>
								
								<h3>Bans</h3><br>
								<div class="row">
									<div class="col-lg-12">
										<div class="panel panel-default">
											<div class="panel-body">
												<table class="table table-striped">
													<thead>
														<tr>
															<th>Date</th>
															<th>Character name</th>
															<th>IP address</th>
															<th>Reason</th>
															<th>Admin</th>
														</tr>
													</thead>
													
													<tbody>
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>127.0.0.1</td>
															<td>Testing</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>127.0.0.1</td>
															<td>Testing</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>127.0.0.1</td>
															<td>Testing</td>
															<td>Tank</td>
														</tr>
														
														<tr>
															<td>01/04/2017</td>
															<td>Albert_Gallo</td>
															<td>127.0.0.1</td>
															<td>Testing</td>
															<td>Tank</td>
														</tr>
													</tbody>
												</table>	
											</div>
										</div>
									</div>
								</div>
							</div>
							
							<div class="tab-pane fade" id="tabs5">
								This feature is still in development.
							</div> -->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
</div>
