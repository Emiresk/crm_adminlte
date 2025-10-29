var _BackDoor = '/stack/runtime/node/ajax.php';

$(document).ready(function(){
	$('#uindlist')
		.DataTable();
});

function ahostping ( ipaddr ){
	
	req = 'met=ping&pars=' + ipaddr;
	
	$.ajax({
		url: _BackDoor,
		type: "GET",
		data: req,
		
		beforeSend: function(){
			$("#ahostping2").hide();
			
			adestaddr = $("#ahostping").text();
			
			$("#ahostping").html ( 'Проверка связи... <br/> <div class="ui active inline loader"></div> ' );
		}
		,
		complete: function(){
			$("#ahostping").text ( adestaddr );
		}
		,
		success: function( data ) {
			$("#aheader") . text ( "Результат проверки хоста : " + ipaddr );
			$("#aresult") . text ( data );
			
			$('.ui.modal').modal('show');
		}	
		
	});
	
}