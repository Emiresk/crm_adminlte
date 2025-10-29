</div>
<?php
$port = get_info_port($_GET['id'],$_GET['port']);
?>
<div class="box box-primary">
					<div class="box-header">
						
	<table class='table table-hover table-striped h4'>
                        <thead><td><b>PORT</b></td><td><b>VLAN</b></td><td><b>STATE</b></td><td><b>TX OK</b></td><td><b>RX OK</b></td></thead>
	    <tr><td><?=$_GET['port']?></td><td><?=@$port['vlan']?></td><td><?=@$port['state']?></td><td><?=@$port['TXOK']?></td><td><?=@$port['RXOK']?></td></tr>
	</table>
<hr>
	<form method="POST" class="conteiner">
											<div class="row">
												<div class="col-md-3">
													<div class="form-group">
														<label><b>CHANGE VLAN</b></label>
															
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
														<label><b>CHANGE STATE</b></label>	
															<select class="form-control" name="portstate"><option value="1">UP</option><option value="2">DOWN</option></select><a href='&state' class='btn btn-info'>CHANGE</a>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
													<label><b>TEST CABLE</b></label>
														<a href='&cabletest=run' class='btn btn-success'>START</a>
													</div>
												</div>
												<div class="col-md-3">
													<div class="form-group">
													<label>RESULT</label>
														
													</div>
												</div>
										</div>
	

						
	</form>

	
