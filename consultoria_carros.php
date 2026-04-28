<html>	
    <body>
		<?php
			$hostname = "127.0.0.1";
			$user = "root";
			$password = "";
			$database = "consultoria_carros";
		
			$conexao = new mysqli($hostname,$user,$password,$database);

			if ($conexao -> connect_errno) {
				echo "Failed to connect to MySQL: " . $conexao -> connect_error;
				exit();
			} else {
				// Evita caracteres especiais (SQL Inject)
				$modelo_carro = $conexao -> real_escape_string($_POST['modelo_carro']);
				$placa_carro = $conexao -> real_escape_string($_POST['placa_carro']);
				$lancamento_carro = $conexao -> real_escape_string($_POST['lancamento_carro']);


				$sql = "INSERT INTO `consultoria_carros`.`modelo_de_carros`
							(`modelo_carro`,  `placa_carro`, `lancamento_carro`)
						VALUES
							('".$modelo_carro."', '".$placa_carro."', '".$lancamento_carro."');";

				$resultado = $conexao->query($sql);
echo $sql;
				$conexao -> close();
				//header('Location: index.php', true, 301);
			}
		?>
	</body>
</html>