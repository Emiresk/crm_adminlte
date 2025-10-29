<?php
$data = ticket_show_id($_GET['id']);
?>
<div class="content-wrapper">
	<section class="content-header">
		<h1>View ticket ID №<?=$_GET['id'];?></h1>
	</section>	
	<section class="content">
		<div class="row">
			<section class="col-lg-12">			
				<div class="nav-tabs-custom">
					<ul class="nav nav-tabs pull-left">
						<li class="active"><a href="#main" data-toggle="tab">Основная</a></li>
						<li><a href="#comment" data-toggle="tab"> Комментарии  <span class="label label-success"><?=ticket_count_par('com');?></span></a></li>
						<li><a href="#history" data-toggle="tab">История изм. <span class="label label-warning"><?=ticket_count_par('his');?></span></a></li>
						<li><a href="#attach" data-toggle="tab">Документы <span class="label label-primary"><?=ticket_count_par('atc');?></span></a></li>
					</ul>
					<div class="tab-content no-padding">
						<div class="chart tab-pane active" id="main" style="position: relative;  height: auto;">
							<div class="box-body chat" id="chat-box">						
								<form method="POST" class="conteiner" action="ticket_post.php">
									<div class="form-group">
										<hr>
										<div class="row">
											<div class="col-md-3">
												<b>Автор: </b>
												<h4><a href="profile.php?id=<?=$data["user_id"];?>"><?=db_get_caption('users',$data['user_id']);?></a></h4>
											</div>
											<div class="col-md-3">
												<b>Создано: </b>
												<h4><?=dt_norm($data["cr_dtime"]);?></h4>
											</div>
											<div class="col-md-3">
												<b>Изменено:</b>
												<h4><?=dt_norm($data["ch_dtime"]);?></h4>
											</div>
											<div class="col-md-3">
												<label>Дата/Время начала:</label>
												<h4><?=dt_norm($data["st_dtime"]);?></h4>
											</div>
										</div>
										<hr>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
												<label>Статус:</label>
													<h4><?=db_get_caption("status",$data["status"]);?></h4>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Категория:</label>	
													<h4><?=db_get_caption("category",$data["category"]);?></h4>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Приоритет:</label>
													<h4><?=db_get_caption("priority",$data["priority"]);?></h4>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Назначен:</label>
													<h4><a href="profile.php?id=<?=$data["performer"];?>"><?=db_get_caption('users',$data['performer']);?></a></h4>
												</div>
											</div>
										</div>
										<hr>
										<label>Заголовок:</label>
										<div class="well">
										<?=$data["title"];?>
										</div>
										<label>Описание:</label>
										<div class="well">
										<?=$data["descr"];?>
										</div>
									</div>
								</form>
							</div>
						</div>
						<div class="chart tab-pane" id="comment" style="position: relative;  height: auto;">
							<div class="box-body chat" id="chat-box">
								<?=ticket_show_comm($_GET['id']);?>
							</div>				
						</div>
						<div class="chart tab-pane" id="history" style="position: relative; height: auto;">
								<?=ticket_show_changes($_GET['id']);?>
						</div>
						<div class="chart tab-pane" id="attach" style="position: relative; height: auto;">
							<div class="box-body chat" id="chat-box">
								<?=ticket_show_attach($_GET['id']);?>
							</div>
							<div class="box-footer">
								<form class="form-horizontal" method="post" enctype="multipart/form-data">
									<div class="form-group">
										<div class="col-md-2"></div>
									</div>
								</form>
							</div>
						</div>
					</div>
					<div class="box-footer">
						<form method="post">
							<div class="input-group">
								<button name="ticket_open" class="btn btn-primary">Открыть</button> 
								<input type="hidden" name="id" value=<?=$_GET['id'];?>>
							</div>
						</form>
					</div>
				</div>