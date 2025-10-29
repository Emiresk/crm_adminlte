<div class="wrapper">
	<div class="content-wrapper">
		<section class="content-header">
          <h1>
            Профиль пользователя <?=$user_data['login']?>
          </h1>
        </section>

        <section class="content">
			<div class="row">
				<div class="col-md-3">				
			  <!-- Left col -->
					<div class="box box-primary">
						<div class="box-body box-profile">
						<img class="profile-user-img img-responsive img-circle" src="<?=$user_data['pfoto']?>" alt="User profile picture">
						<h3 class="profile-username text-center"><?=$user_data['caption']?></h3>
						<p class="text-muted text-center"><?=db_get_caption('group',$user_data['access'])?></p>

							<ul class="list-group list-group-unbordered">
								<li class="list-group-item">
								<b>Заявки</b> <a class="pull-right">1,322</a>
								</li>
								<li class="list-group-item">
								<b>Комментарии</b> <a class="pull-right">543</a>
								</li>
							</ul>
							
						</div>
					</div>
				</div><!-- /.col -->

				<div class="col-md-9">
					<div class="nav-tabs-custom">
						<ul class="nav nav-tabs">
							<li class="active"><a href="#user_info" data-toggle="tab">Просмотр профиля</a></li>
						</ul>
						<div class="tab-content">
							<div class="tab-pane" id="user_info">
								<form class="form-horizontal">
									<div class="form-group">
										<label for="inputName" class="col-sm-2 control-label">Имя и Фамилия</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" placeholder="Name" value="<?=$user_data['caption']?>" disabled>
										</div>
									</div>
									<div class="form-group">
										<label for="inputEmail" class="col-sm-2 control-label">Email</label>
										<div class="col-sm-10">
											<input type="email" class="form-control" placeholder="Email" value="<?=$user_data['email']?>" disabled>
										</div>
									</div>
									<div class="form-group">
										<label for="inputName" class="col-sm-2 control-label">День рожденья</label>
										<div class="col-sm-10">
											<input type="date" class="form-control" placeholder="Day of bright" value="<?=$user_data['birthday']?>" disabled>
										</div>
									</div>
									<div class="form-group">
										<label for="inputExperience" class="col-sm-2 control-label">Контактные номера</label>
										<div class="col-sm-10">
											<input type="tel" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$user_data['pnumber']?>" disabled>
											<input type="tel" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$user_data['pnumber2']?>" disabled>
										</div>
									</div>
									<div class="form-group">
										<label for="inputSkills" class="col-sm-2 control-label">ICQ</label>
										<div class="col-sm-10">
											<input type="text" class="form-control" placeholder="icq number" value="<?=$user_data['icq']?>" disabled>
										</div>
									</div>

									<div class="form-group">
										<div class="col-sm-offset-2 col-sm-10">
											<button type="submit" class="btn btn-success">Сохранить</button>
										</div>
									</div>
								</form>
							</div>
						</div>
					</div>
				</div>
          </div>

        </section>
      </div>
   </div>
