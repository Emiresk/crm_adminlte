<div class="content-wrapper">
	<section class="content-header">
		<h1><i class="fa fa-magic"></i>  Выберите тип создаваемой заявки</h1>
	</section>	

	<section class="content">
		<div class="row">
			<section class="col-lg-4">
					<select class="form-control" onchange="document.location=this.options[this.selectedIndex].value">
						<option value="#">Выбирите тип заявки</option>
						<option value="ticket.php?mode=new&type=address">Заявка указанием адреса</option>
						<option value="ticket.php?mode=new&type=ticket">Свободная заявка</option>
					</select>
			</section>
		</div>
	</section>
</div>

