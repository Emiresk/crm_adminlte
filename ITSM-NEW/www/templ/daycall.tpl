<div class="content-wrapper">
	<section class="content-header">
		<div class="btn-group">		
			<a href="calendar.php?month=<?=$_GET['month']?>&year=<?=$_GET['year']?>" class="btn btn-warning"><i class="ion-arrow-left-a"></i></a>
		</div>
	</section>
	<div class="col-md-12">
		<section class="content">
			<div class="row">
				
					<div class="box box-primary"> 
						<div class="box-header with-border">        
							<h3 class="box-title">Просмотр активных событий на <?=$_GET['day']?> <?=$Call->monthy[$_GET['month']]?> месяц <?=$_GET['year']?> года</h3>
						</div>
						<div class="mailbox-read-message">