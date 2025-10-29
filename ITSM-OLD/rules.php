<?php 
if (!isset ($_SESSION["user"])) {
				
}	
	elseif	($access_rules === '0') {
				include ("forms/index.html");
				echo "<center><h2>Страница находится в разработке</h2>";
				echo "<img src='style/img/underconstruction.png'></center>";
				exit;
}
	elseif ($_SESSION["access"] != $access_rules){
				include ("forms/index.html");
				echo "<h2>У Вас не достаточно прав для просмотра данного контента!</h2>";
				exit;
}	
?>
