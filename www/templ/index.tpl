<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="ion-ios-home"></i>  Контрольная панель </h1>
	</section>
    
	<section class="content">
		<div class="row">
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-primary">
					<div class="inner">
						<h3><?=ticket_count();?></h3>
						<p>Всего заявок</p>
					</div>
					<div class="icon">
						<i class="ion-ios-list-outline"></i>
					</div>
					<a href="ticket.php?mode=list&view=all" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-green">
					<div class="inner">
						<h3><?=ticket_count(1);?></h3>
						<p>В работе</p>
					</div>
					<div class="icon">
						<i class="ion-ios-cog-outline"></i>
					</div>
					<a href="ticket.php?mode=list&view=unclose" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-aqua">
					<div class="inner">
						<h3><?=ticket_count(2);?></h3>
						<p>Замороженые</p>
					</div>
					<div class="icon">
						<i class="ion-ios-snowy"></i>
					</div>
					<a href="ticket.php?mode=list&view=freeze" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>			
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-red">
					<div class="inner">
						
						<p>Просроченые</p>
					</div>
					<div class="icon">
						<i class="ion-ios-alarm-outline"></i>
					</div>
					<a href="ticket.php?mode=list&view=expired" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>			
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-yellow">
					<div class="inner">
						
						<p>Назначены мне</p>
					</div>
					<div class="icon">
						<i class="ion-android-person"></i>
					</div>
					<a href="ticket.php?mode=list&view=onme" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>			
			<div class="col-lg-2 col-xs-6">    
				<div class="small-box bg-purple">
					<div class="inner">
						
						<p>Поданы мной</p>
					</div>
					<div class="icon">
						<i class="ion-edit"></i>
					</div>
					<a href="ticket.php?mode=list&view=fromme" class="small-box-footer">Просмотр <i class="fa fa-arrow-circle-right"></i></a>
				</div>
			</div>
		</div>
		<div class="row">
			<section class="col-lg-12">
              <div class="box box-success">
                <div class="box-header">
                  <i class="fa fa-comments-o"></i>
                  <h3 class="box-title">Чат</h3>
                  <div class="box-tools pull-right" data-toggle="tooltip" title="Status">
                  </div>
                </div>
                <div class="box-body chat" id="chat-box">
					
                </div>				
                <div class="box-footer">
					<form method="post">
						<div class="input-group">
							<input type="text" class="form-control" name="chat_mess" placeholder="Type message...">
							<div class="input-group-btn">
								<button class="btn btn-success"><i class="fa fa-plus"></i></button>
							</div>
						</div>
					</form>
                </div>
              </div>
			</section>
        </div>
	</section>

	<div class="row">
                        <section class="col-lg-12">
				 <div class="box box-success">
                <div class="box-header">
                  <i class="fa fa-comments-o"></i>
                  <h3 class="box-title">Чат</h3>
                  <div class="box-tools pull-right" data-toggle="tooltip" title="Status">
                  </div>
                </div>
                <div class="box-body chat" id="chat-box">
                                        
                </div>

			</section>
	</div>


</div>
</body>
</html>
