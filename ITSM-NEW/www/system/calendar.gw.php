<?php
/**
 * Created by Emiresk.
 * User: svv
 * Date: 2/25/2016
 * Time: 4:28 PM
 */

require_once 'main.php';
require_once ACT. 'calendar.ajax.php';
require_once MDL. 'calendar.mod.php';

Rules::Guard();

$prev = ($_GET['month'] - 1) . "&year=". $_GET['year'];
$curr = date('n') . "&year=" . date("Y");
$next = ($_GET['month'] + 1) . "&year=". $_GET['year'];

if($_GET['month'] <= 0) go ("?month=12&year=" . ($_GET['year'] - 1));
if($_GET['month'] >= 13) go ("?month=1&year=" . ($_GET['year'] + 1));

if (!isset($_GET['month'])){
	if (!isset($_GET['mode'])){
		go ("?month=" . date('n') . "&year=" . date("Y"));
		}
}

if(isset($_GET['month'])){
		if(!isset($_GET['mode'])){
			$result = $_GET['month'];
			include TPL . 'defa.tpl';
			include TPL . 'call.tpl';
			$Call->parse_event();
		}
	}

if(isset($_GET['day'])){
		$result = $_GET['month'];
		include TPL . 'defa.tpl';
		include TPL . 'daycall.tpl';
		$Call->on_this_day();
}
?>