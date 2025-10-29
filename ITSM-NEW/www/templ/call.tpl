<div class="content-wrapper">
	<section class="content-header">
		<div class="btn-group">		
			<a href="?month=<?=$prev?>" class="btn btn-warning"><i class="ion-arrow-left-a"></i></a>
			<a href="?month=<?=$curr?>" class="btn btn-warning"><i class="ion-home"></i></a>
			<a href="?month=<?=$next?>" class="btn btn-warning"><i class="ion-arrow-right-a"></i></a>
		</div>
        <div class="pull btn-group">	
            <a href="<?=$_SERVER['REQUEST_URI']?>&status=unclose" class="btn btn-success"><i class="ion-checkmark-round"></i></a>
            <a href="<?=$_SERVER['REQUEST_URI']?>&status=freeze" class="btn btn-info"><i class="ion-ios-snowy"></i></a>
            <a href="<?=$_SERVER['REQUEST_URI']?>&status=expired" class="btn btn-danger"><i class="ion-fireball"></i></a>            
        </div>
		<div class="pull-right btn-group">
			<?=$Call->select_nav()?>
		</div>
	</section>
	<div class="col-md-2">
		<section class="content">
				<div class="row">
					<div class="box box-primary">
						<div class="box-body box-profile">
							<center><h4>Легенда</h4></center>
							<table class="table">
								<?=WCall::clegend()?>
							</table>
						</div>
					</div>
				</div>
		</section>
	</div>
	<div class="col-md-10">
		<section class="content">
			<div class="row">
				
					<div class="box box-primary"> 
						<div class="box-header with-border">        
							<h3 class="box-title">Просмотр активных событий на <?=$Call->month[$_GET['month']]?> месяц <?=$_GET['year']?> года</h3>
						</div>
						<div class="mailbox-read-message">