<!DOCTYPE html>
<html>
<head>
<title>ITStorm</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta content="width=device-width, initial-scale=1, user-scalable=yes" name="viewport">
	
	<link rel="stylesheet" href="style/css/bootstrap-datetimepicker.min.css">
	<link rel="stylesheet" href="style/css/bootstrap.min.css">
	<link rel="stylesheet" href="style/css/AdminLTE.min.css">
	<link rel="stylesheet" href="style/css/skins/_all-skins.min.css">
	<link rel="stylesheet" href="style/css/font-awesome.css">
	<link rel="stylesheet" href="style/css/ionicons.css">
	<link rel="stylesheet" href="style/css/jquery.autocomplete.css">
	<link rel="stylesheet" href="style/css/calendar.css">
	<?=@$link_array;?>
    <script src="style/js/jQuery-2.1.4.min.js"></script>
	<script src="style/js/app.min.js"></script>
	<script src="style/js/bootstrap.js"></script>
	<script src="style/js/jquery-ui.min.js"></script>
	<script src="style/js/jquery.datetimepicker.full.js"></script>
	<script src="style/js/jquery.autocomplete.js"></script>
	
</head>

<body class="hold-transition skin-blue sidebar-mini">
<header class="main-header">
	<a href="#" class="logo"><span class="logo-mini"><b>I</b>ST</span><span class="logo-lg"><b>IT</b>Storm</span></a>
	<nav class="navbar navbar-static-top" role="navigation">
		<a href="#" class="sidebar-toggle" data-toggle="offcanvas" role="button"><span class="sr-only">Toggle navigation</span></a>        
		<div class="navbar-custom-menu">
			<ul class="nav navbar-nav">
				<li class="dropdown user user-menu">
					<a href="#" class="dropdown-toggle" data-toggle="dropdown">
					<img src="<?=$_SESSION['pfoto'];?>" class="user-image" alt="User Image">
					<span class="hidden-xs"><?=$_SESSION['caption'];?></span></a>
						<ul class="dropdown-menu">
							<li class="user-header">
								<img src="<?=$_SESSION['pfoto'];?>" class="img-circle" alt="User Image">
								<p><?=$_SESSION['caption'];?></p>
							</li>
							<li class="user-body">
								<div class="col-xs-12 text-center">
									<a href="admin.php">Админка</a>
								</div>
							</li>
							<li class="user-footer">
								<div class="pull-left">
									<a href="profile.php" class="btn btn-default btn-flat">Профиль</a>
								</div>
								<div class="pull-right">
									<a href="login.php?exit" class="btn btn-default btn-flat">Выход</a>
								</div>
							</li>
						</ul>
				</li>
			</ul>
		</div>
	</nav>
</header>
    <div class="wrapper">
	
	
<aside class="main-sidebar">
	<section class="sidebar">
		<div class="user-panel">
			<div class="pull-left image">
				<img src="<?=$_SESSION['pfoto'];?>" class="img-circle" alt="User Image">
			</div>
			<div class="pull-left info">
				<p><?=$_SESSION['caption'];?></p>
			</div>
		</div>
		<ul class="sidebar-menu">
			<li class="header">MAIN</li>
			<li><a href="index.php"><i class="fa fa-bullhorn"></i> <span>Главная</span></a></li>
			<li class="treeview"><a href="#"><i class="fa fa-copy"></i><span>Заявки</span><i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">
					<li><a href="ticket.php?mode=new"><i class="fa fa-plus-circle text-lime"></i> Добавить</a></li>
					<li><a href="ticket.php?mode=find"><i class="fa fa-search text-maroon"></i> Поиск</a></li>
					<li><a href="ticket.php?mode=list&view=all"><i class="fa fa-circle text-primary"></i> Все заявки</a></li>
					<li><a href="ticket.php?mode=list&view=unclose"><i class="fa fa-circle text-green"></i> В работе</a></li>
					<li><a href="ticket.php?mode=list&view=freeze"><i class="fa fa-circle text-aqua"></i> Замороженые</a></li>
					<li><a href="ticket.php?mode=list&view=expired"><i class="fa fa-circle text-red"></i> Просроченые</a></li>
					<li><a href="ticket.php?mode=list&view=onme"><i class="fa fa-circle text-yellow"></i> Назначены мне</a></li>
					<li><a href="ticket.php?mode=list&view=fromme"><i class="fa fa-circle text-purple"></i> Поданы мной</a></li>
				</ul>
			</li>		
			<li><a href="calendar.php"><i class="fa fa-calendar"></i> <span>Календарь</span></a></li>
			<li class="header">COVER & HARDWARE</li>
			<li class="treeview"><a href="#"><i class="ion-ios-speedometer-outline"></i><span> Модем</span><i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">
					<li><a href="switch.php"><i class="fa fa-circle-o"></i> Устройство</a></li>
					<li><a href="build.php"><i class="fa fa-circle-o"></i> Покрытие</a></li>
				</ul>
			</li>
			<li class="treeview"><a href="#"><i class="ion-android-locate"></i><span> Дом</span><i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">
					<li><a href="build.php?find"><i class="fa fa-circle-o"></i> Поиск</a></li>
					<li><a href="build.php?cover"><i class="fa fa-circle-o"></i> Покрытие</a></li>
				</ul>
			</li>
			<li class="treeview"><a href="#"><i class="ion-map"></i><span> Карты</span><i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">
					<li><a href="map.php?show=logic"><i class="fa fa-circle-o"></i> Логика</a></li>
					<li><a href="map.php?show=fizik"><i class="fa fa-circle-o"></i> Физика</a></li>
				</ul>
			</li>
			<li class="header">OTHER</li>
			<li class="treeview">
				<a href="#"><i class="fa fa-archive"></i><span>Склад</span><i class="fa fa-angle-left pull-right"></i></a>
					<ul class="treeview-menu">
						<li><a href="stock.php"><i class="fa fa-circle-o"></i> Склад</a></li>
						<li><a href="stock.php?mode=actions"><i class="fa fa-circle-o"></i> Приход/Списание</a></li>
						<li><a href="stock.php?mode=report"><i class="fa fa-circle-o"></i> Отчеты</a></li>
					</ul>
			</li>
			<li class="treeview"><a href="#"><i class="fa fa-pie-chart"></i><span>Статистика</span><i class="fa fa-angle-left pull-right"></i></a>
				<ul class="treeview-menu">
					<li><a href="reports.php"><i class="fa fa-circle-o"></i> Отчеты</a></li>
				</ul>
			</li>
		</ul>
	</section>
</aside>
