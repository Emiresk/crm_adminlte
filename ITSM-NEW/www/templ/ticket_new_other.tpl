<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="ion-paper-airplane"></i> Оформление новой свободной заявки</h1>
	</section>	
	<section class="content">
		<div class="row">
			<section class="col-lg-12">
				<div class="container-fluid">
					<form method="post">
					<input name="create_ticket_other" type="hidden">	
						<div class="form-group">
							<label>Заголовок:</label>
							<input class="form-control" id="street" type="text" name="t_head" required>
						</div>
						<div class="form-group">
							<label>Описание:</label>
							<textarea class="form-control" name="t_body" required></textarea>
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
									<select class="form-control" name="t_prio"><?=select_tag('priority');?>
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
									<select class="form-control" name="t_otdl"><?=select_tag('group');?>
									</select>
								</div>
							</div>
							<div class="col-md-6"></div>
							<div class="col-md-3">
								<div class="form-group">
									<label>Дата/Время начала:</label>
									  <div class="input-group date">
										<input class="form-control" type="text" id="datetimepicker" name="t_stdtime" value="">
										<span class="input-group-addon"><span class="fa fa-calendar"></span></span>
									  </div>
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

var Street = [
	'Серафимовича',
	'Бучмы',
	'Березняковская',
	'Тычины',
	'Леси Украинки',
	'Бориспольская',
	'Освиты',
	'Кривоноса',
	'Днепровская набережная',
	'Юрия Шумского'
];

$('#street').autocomplete({
	source:[Street]
});
</script>
