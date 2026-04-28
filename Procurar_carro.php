<html>
    <body>
		
		<?php
			// iniciar uma sessão
			session_start();
			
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

				$sql="SELECT `modelo_carro`, `placa_carro` FROM `modelo_de_carros`
					WHERE `modelo_carro` = '$modelo_carro'
					AND `placa_carro` = '$placa_carro'
					AND `lancamento_carro` = '$lancamento_carro';";

echo $sql;
				$resultado = $conexao->query($sql);
				
				if($resultado->num_rows != 0)
				{
				$row = $resultado -> fetch_array();
                echo $row[1];
					exit();
				} else {
					
					$conexao -> close();
					header('Location: index.php', true, 301);
				}
			}
		?>
	</body>
</html>