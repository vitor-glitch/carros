<html>
    <head>
        <title>Consultoria de Carros</title>

    </head>

	<style>
		.divLogin{
			border: 1px solid #969696;
			width: 15%;
			position: absolute;
			right: 3%;
		}
	</style>
	
    <body>

		<div class="divLogin">
			<form method="post" action="procurar_carro.php">
				<label>>modelo do carro: </label>
				<input type="text" name="modelo_carro" id="modelo_carro" size="20"><br />
				
				<label>>placa do carro: </label>
				<input type="text" name="placa_carro" id="placa_carro" size="20">

                <label>>Data de lançamento do carro: </label>
                <input type="text" name="lancamento_carro" id="lancamento_carro" size="20"> 
				<br>
				<center>
					<input type="submit" value="procurar"  />
				</center>
			</form>
		</div>

	<center>
		<a href="cadastrar_carro.php">Cadastrar carro</a>
	</center>

    </body>
</html>