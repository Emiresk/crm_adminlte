<?php
$entry = get_head_info($_GET['id']);
?>
<div class="content-wrapper">
<section class="content-header">
		  <h1>
			<i class="fa fa-sitemap"></i> Просмотр устройства
		  </h1>
<br>
<div class="box box-success">
					<div class="box-header">
						
	<table class='table table-hover table-striped h4'>
                        <thead><td><b>HOSTNAME</b></td><td><b>IP ADDRESS</b></td><td><b>DEST ADDRESS</b></td><td><b>CURRENT UPTIME</b></td><td><b>MODEM MODEL</b></td></thead>
	    <tr><td><?=@$entry['hostname']?></td><td><?=@$entry['ipaddress']?></td><td><?=@$entry['alias']?></td><td><?=@$entry['uptime']?></td><td><?=@$entry['model']?></td></tr>
	</table>
	
	<?=get_sys_info($entry)?>
	
