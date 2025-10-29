<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="ion-edit"></i> Оформление аргументированной заявки</h1>
	</section>	
	<section class="content">
		<div class="row">
			<section class="col-lg-12">
				<div class="container-fluid">
					<form method="post">
					<input name="create_ticket_address" type="hidden">
						<div class="row">						
							<div class="col-lg-3">
								<div class="form-group">
									<label>Логин: </label>
									<input name= "t_user_login" class="form-control" type="text" placeholder="Введите логин" required>
								</div>
							</div>								
							<div class="col-lg-3">
								<div class="form-group">
									<label>Улица: </label>
									<select class="form-control" name="t_user_street" required> <?=select_tag('street');?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label>Дом: </label>
									<input name= "t_user_build" class="form-control" type="text" placeholder="№ дома" required>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label>Квартира: </label>
									<input name= "t_user_apartm" class="form-control" type="text" placeholder="№ квартиры" required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-lg-3">
								<div class="form-group">
									<label>Статус:</label>
									<select class="form-control" name="t_stat" required><?=select_tag('status');?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label>Категория:</label>
									<select class="form-control" name="t_cat" required><?=select_tag('category');?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label>Приоритет:</label>
									<select class="form-control" name="t_prio"><?=select_tag('priority',2);?>
									</select>
								</div>
							</div>
							<div class="col-lg-3">
								<div class="form-group">
									<label>Назначить на:</label>
									<select class="form-control" name="t_perf"><?=select_tag('users');?>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-3">
								<div class="form-group">
									<label>Отдел исполнителей:</label>
									<select class="form-control" name="t_otdl"><?=select_tag('group',2);?>
									</select>
								</div>
							</div>
							<div class="col-md-6"></div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Дата/Время начала:</label>
									  <div class="input-group date">
										<input class="form-control" type="text" id="datetimepicker" name="t_stdtime" required>
										<span class="input-group-addon"><span class="fa fa-calendar"></span></span>
									  </div>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<div class="form-group">
									<label>Описание:</label>
									<textarea class="form-control" name="t_body" required></textarea>
								</div>
							</div>
						</div>
						<button class="btn btn-primary btn-success" type="submit"><span class="fa fa-check-square-o"></span> Создать</button>
					</form>
				</div>
			</section>
		</div>
	</section>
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


