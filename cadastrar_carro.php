<html>
    <head>
        <title>Cadastrar carro</title>
    
		<style>
			.imagemLogo{
				width:8%;
				height:12%;
			}
			
			.tituloSite{
				position:absolute;
				top:22px;
				font-size:44px;
				text-shadow:2px 2px #ff0000;
			}
		</style>
	</head>
	
    <body>
		<form method="post" action="consultoria_carros.php">
			<label>>modelo do carro: </label>
			<input type="text" name="modelo_carro" id="modelo_carro" size="20"><br />
		
			<label>>placa do carro: </label>
			<input type="text" name="placa_carro" id="placa_carro" size="20">

            <label>>Data de lançamento do carro: </label>
            <input type="text" name="lancamento_carro" id="lancamento_carro" size="20">

			<br>
			<center>
				<input type="submit" value="CADASTRAR"  />
			</center>
		</form>
	</body>
</html>