    <div class="wrapper">
      <div class="content-wrapper">
        <section class="content-header">
          <h1>
            Профиль пользователя <?=$_SESSION['login']?>
          </h1>
        </section>

		<?var_dump($_SESSION)?>

        <section class="content">
          <div class="row">
            <div class="col-md-3">
              <div class="box box-primary">
                <div class="box-body box-profile">
                  <img class="profile-user-img img-responsive img-circle" src="<?=$_SESSION['pfoto']?>" alt="User profile picture">
                  <h3 class="profile-username text-center"><?=$_SESSION['caption']?></h3>
                  <p class="text-muted text-center"><?=db_get_caption('group',$_SESSION['access'])?></p>

                  <ul class="list-group list-group-unbordered">
                    <li class="list-group-item">
                      <b>Заявки</b> <a class="pull-right">1,322</a>
                    </li>
                    <li class="list-group-item">
                      <b>Комментарии</b> <a class="pull-right">543</a>
                    </li>
                    <li class="list-group-item">
                      <b>Friends</b> <a class="pull-right">13,287</a>
                    </li>
                  </ul>

                  <a href="#" class="btn btn-primary btn-block"><b>Follow</b></a>
                </div>
              </div>

             </div><!-- /.col -->
            <div class="col-md-9">
              <div class="nav-tabs-custom">
                <ul class="nav nav-tabs">
                  <li class="active"><a href="#activity" data-toggle="tab">Activity</a></li>
                  <li><a href="#timeline" data-toggle="tab">Настройки уведомлений</a></li>
                  <li><a href="#settings" data-toggle="tab">Настройки пользователя</a></li>
                </ul>
                <div class="tab-content">
                  <div class="active tab-pane" id="activity">
                  </div>
                  <div class="tab-pane" id="timeline">

                  </div>

                  <div class="tab-pane" id="settings">
                    <form class="form-horizontal">
                      <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">Имя и Фамилия</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" placeholder="Name" value="<?=$_SESSION['caption']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="inputEmail" class="col-sm-2 control-label">Email</label>
                        <div class="col-sm-10">
                          <input type="email" class="form-control" placeholder="Email" value="<?=$_SESSION['email']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="inputName" class="col-sm-2 control-label">День рожденья</label>
                        <div class="col-sm-10">
                          <input type="date" class="form-control" placeholder="Day of bright" value="<?=$_SESSION['birthday']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="inputExperience" class="col-sm-2 control-label">Контактные номера</label>
                        <div class="col-sm-10">
                          <input type="tel" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$_SESSION['pnumber']?>">
                          <input type="tel" class="form-control" placeholder="+38 (0XX)... .. .." value="<?=$_SESSION['pnumber2']?>">
                        </div>
                      </div>
                      <div class="form-group">
                        <label for="inputSkills" class="col-sm-2 control-label">ICQ</label>
                        <div class="col-sm-10">
                          <input type="text" class="form-control" id="inputSkills" placeholder="Skills">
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

