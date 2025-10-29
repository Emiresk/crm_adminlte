<script type="text/javascript">
$(function() {
    $("#txtTitle").keyup(function() {      
        var searchString    = $("#txtTitle").val();
        var data = 'query='+ searchString;
        if(searchString) {
            
            $.ajax({
                type: "POST",
                url: "action/ticket.ajax.php",
                data: data,
                
                beforeSend: function(html) { 
                    $("#mask_search").html('');
                    $("#mask_search").show();
                    $("#span").html(searchString);
               },
               
               success: function(html){ 
                    $("#mask_search").show();
                    $("#mask_search").append(html);
              }
            });
        }
        return false;
    });
});
</script>
<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="fa fa-search"></i> Динамический поиск заявок</h1>
	</section>	
	<section class="content">
		<div id="form">
			<form method="post" onsubmit="return false">  
				<div><label for="txtTitle">Что ищем?</label>
				<input class="form-control" id="txtTitle" type="text" placeholder="Введите запрос" autocomplet="off"/>
				</div>
			</form><br>
			<div class="box box-success">
					<div class="box-header">
						<table class="table table-hover table-striped">
							<p id="mask_search" class='table table-striped'></p>
