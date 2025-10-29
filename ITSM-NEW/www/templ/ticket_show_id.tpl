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
								<form method="POST" class="conteiner">
									<div class="form-group">
										<hr>
										<div class="row">
											<div class="col-md-3">
												<b>Автор: </b><h4><a href="profile.php?id=<?=$data["user_id"];?>"><?=db_get_caption('users',$data['user_id']);?></a></h4>
											</div>
											<div class="col-md-3">
												<b>Создано: </b><h4><?=dt_norm($data["cr_dtime"]);?></h4>
											</div>
											<div class="col-md-3">
												<b>Изменено:</b><h4><?=dt_norm($data["ch_dtime"]);?></h4>
											</div>
											<div class="col-md-3">
												<label>Дата/Время начала:</label>
													<div class="input-group date">
														<input class="form-control" type="text" id="datetimepicker" name="stdtime" value="<?=$data["st_dtime"];?>" required>
														<span class="input-group-addon"><span class="fa fa-calendar"></span></span>
													</div>												
											</div>
										</div>
										<hr>
										<div class="row">
											<div class="col-md-3">
												<div class="form-group">
												<label>Статус:</label>
													<select class="form-control" name="status" required><?=select_tag('status',$data["status"]);?></select>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Категория:</label>	
													<select class="form-control" name="category" required><?=select_tag('category',$data["category"]);?></select>		
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Приоритет:</label>
													<select class="form-control" name="priority" required><?=select_tag('priority',$data["priority"]);?></select>
												</div>
											</div>
											<div class="col-md-3">
												<div class="form-group">
												<label>Назначен:</label>
													<select class="form-control" name="performer" required><?=select_tag('users',$data["performer"]);?></select>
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
									<div class="box-footer">
										<form method="post" action="_post.php">
											<div class="input-group">
												<button name="save" class="btn btn-success">Сохранить</button> 
												<button name="close" class="btn btn-danger">Закрыть</button>
												<input  type="hidden" name="tid" value="<?=$_GET['id'];?>">
											</div>
										</form>
									</div>
								</form>
							</div>
						</div>
						<div class="chart tab-pane" id="comment" style="position: relative;  height: auto;">
							<div class="box-body chat" id="chat-box">
								<?=ticket_show_comm($_GET['id']);?>
							</div>				
							<div class="box-footer">
								<form method="post" name="comment">
									<div class="input-group">
										<input type="text" class="form-control" name="tick_mess" placeholder="Type message...">
										<div class="input-group-btn">
											<button class="btn btn-info"><i class="fa fa-plus"></i></button>
										</div>
									</div>
								</form>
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
											<div class="col-md-2">
												<input name="file" class="input-file" type="file">
											</div>
										<div class="col-md-8">
											<button id="upload" name="upload" class="btn btn-primary">Отправить</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
<script>
$.datetimepicker.setLocale('ru');
$('#datetimepicker').datetimepicker({
		dayOfWeekStart: 1,
		format: 'Y-m-d H:i',
		step:30,
		allowTimes:['09:00','09:30','10:00','10:30','11:00','11:30','12:00','12:30','13:00','13:30','14:00','14:30','15:00','15:30','16:00','16:30','17:00','17:30','18:00','18:30','19:00','19:30']
});
</script>