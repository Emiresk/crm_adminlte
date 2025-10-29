    <div class="wrapper">
      <div class="content-wrapper">
        <section class="content-header">
          <h1>
            Регистрация нового пользователя
          </h1>
        </section>

        <section class="content">
          <div class="row">	
		  <form method="post" class="form-horizontal">
            <div class="col-md-6">
              <div class="nav-tabs-custom">
                <div class="tab-content">
                  <div class="active tab-pane">
                      <div class="form-group">
                        <label class="col-sm-2 control-label">Логин</label>
                        <div class="col-sm-3">
                          <input type="text" name="login" class="form-control" placeholder="Login" >
                        </div>
                      </div>
					  <div class="form-group">
                        <label class="col-sm-2 control-label">Пароль</label>
                        <div class="col-sm-3">
                          <input type="password" name="passw" class="form-control" placeholder="Pass" >
                        </div>
                      </div>				  
                      <div class="form-group">
                        <label class="col-sm-2 control-label">Имя и Фамилия</label>
                        <div class="col-sm-3">
                          <input type="text" name="caption" class="form-control" placeholder="FIO" >
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-2 control-label">Email</label>
                        <div class="col-sm-3">
                          <input type="email" name="email" class="form-control" placeholder="Email" >
                        </div>
                      </div>
					 <div class="form-group">
                        <label class="col-sm-2 control-label">Домашний адрес</label>
                        <div class="col-sm-3">
                          <input type="text" name="home_adr" class="form-control" placeholder="Addr" >
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-2 control-label">День рождения</label>
                        <div class="col-sm-3">
                          <input type="date" name="birthday" class="form-control" >
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-2 control-label">Телефон (Осн.)</label>
                        <div class="col-sm-3">
                          <input type="tel" name="pnumber" class="form-control" placeholder="+38 (0XX)... .. ..">
                        </div> 
						<label class="col-sm-2 control-label">Телефон (Доп.)</label>						
						<div class="col-sm-3">
                          <input type="tel" name="pnumber2" class="form-control" placeholder="+38 (0XX)... .. ..">
                        </div>
                      </div>
                      <div class="form-group">
                        <label class="col-sm-2 control-label">ICQ</label>
                        <div class="col-sm-3">
							<input type="number" name="icq" class="form-control" placeholder="Number">
                        </div>
						<label class="col-sm-2 control-label">Skype</label>
						<div class="col-sm-3">
							<input type="text" name="skype" class="form-control" placeholder="Skype login">
                        </div>
                      </div>
                      <div class="form-group">
                        <div class="col-sm-offset-1 col-sm-2">
                          <button type="submit" class="btn btn-success">OK</button>
                        </div>
                      </div>

                  </div>
                </div>
              </div>			  
            </div>
			<div class="col-md-3">
              <div class="nav-tabs-custom">
                <div class="tab-content">
                  <div class="active tab-pane">	
                      <div class="form-group">								
						<div class="col-sm-12">
							<div class="checkbox">
								<label><input type="checkbox" name="notify_sms">SMS (СМС будут высланы на 1 номер телефона)</label>
							</div>
							<div class="checkbox">
								<label><input type="checkbox" name="notify_email">Email</label>
							</div>
							<div class="checkbox">
								<label><input type="checkbox" name="notify_icq">ICQ</label>
							</div>
						</div>
                      </div>
                  </div>
                </div>
              </div>

			</div>
          </div>
		 <input type="hidden" name="create_new_user"></form>
        </section>
      </div>

