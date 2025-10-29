    <div class="wrapper">
      <div class="content-wrapper">
        <section class="content-header">
          <h1>
            Профиль пользователя <?=$_SESSION['login']?>
          </h1>
        </section>

        <section class="content">
          <div class="row">
            <div class="col-md-3">
              <div class="box box-primary">
                <div class="box-body box-profile">
                  <img class="profile-user-img img-responsive img-circle" src="<?=$user_profile['pfoto']?>" alt="User profile picture">
                  <h3 class="profile-username text-center"><?=$user_profile['caption']?></h3>
                  <p class="text-muted text-center"><?=db_get_caption('group',$user_profile['access'])?></p>
                  <center>
					  <div class="btn-group ">		
						<a href="profile.php?mode=private&type=read" class="btn btn-primary"><b>Личные сообщения</b></a>
						<a href="admin.php" class="btn btn-danger"><b>Системные настройки</b></a>
					  </div>
				  </center>
                </div>
              </div>
            </div><!-- /.col -->			
            <div class="col-md-6"><form method="post" class="form-horizontal">
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                  <li class="active"><a href="#activity" data-toggle="tab">Детальная информация</a></li>
                </ul>
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">				
                      <div class="form-group">
                        <label class="col-sm-3 control-label">Имя и Фамилия</label>
                        <div class="col-sm-8">
                          <input type="text" name="caption" class="form-control" value="<?=$user_profile['caption']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-3 control-label">Email</label>
                        <div class="col-sm-8">
                          <input type="email" name="email" class="form-control" placeholder="Email" value="<?=$user_profile['email']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-3 control-label">День рождения</label>
                        <div class="col-sm-8">
                          <input type="date" name="birthday" class="form-control" value="<?=$user_profile['birthday']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-3 control-label">Телефон (Осн.)</label>
                        <div class="col-sm-3">
                          <input type="tel" name="pnumber" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$user_profile['pnumber']?>">
                        </div> 
						<label class="col-sm-2 control-label">Телефон (Доп.)</label>						
						<div class="col-sm-3">
                          <input type="tel" name="pnumber2" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$user_profile['pnumber2']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-3 control-label">ICQ</label>
                        <div class="col-sm-3">
							<input type="text" name="icq" class="form-control" placeholder="Number" value="<?=$user_profile['icq']?>">
                        </div>
						<label class="col-sm-2 control-label">Skype</label>
						<div class="col-sm-3">
							<input type="text" name="skype" class="form-control" placeholder="Skype login" value="<?=$user_profile['skype']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="col-sm-offset-3 col-sm-2">
                          <button type="submit" class="btn btn-success">Сохранить</button>
                        </div>
                      </div>
                  </div>
                </div>
              </div>
            </div>			
			<div class="col-md-3">
              <div class="nav-tabs-custom">
			    <ul class="nav nav-tabs">
                  <li class="active"><a href="#activity" data-toggle="tab">Уведомления</a></li>
                </ul>
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">		
                      <div class="form-group">
						<div class="checkbox">
							<label><input type="checkbox" name="notify_sms" <?=$notify['sms']?>>СМС (СМС будут высланы на 1 номер телефона)</label>
						</div>
						<div class="checkbox">
							<label><input type="checkbox" name="notify_email" <?=$notify['email']?>>Email</label>
						</div>
						<div class="checkbox">
							<label><input type="checkbox" name="notify_icq" <?=$notify['icq']?>>ICQ</label>
						</div>
                      </div>
                  </div>
                </div>
              </div>
            </div>
          </div><input type="hidden" name="save_form"></form>
        </section>
      </div>

