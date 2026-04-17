<?php
require_once 'config.php';
verificarLogin();
?>
<!DOCTYPE html>
<html>
<head>
	<base href="<?php echo getBaseUrl(); ?>">
	<title>Facebook - Logins</title>
	<link rel="stylesheet" type="text/css" href="css/index.css">
	<link rel="stylesheet" type="text/css" href="font-awesome-4.7.0/css/font-awesome.min.css">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<meta charset="utf-8">
	<script type="text/javascript">
		$(document).ready(function() {
			setTimeout(function() {
				location.reload();
			}, 5000);
		});
	</script>
</head>
<body>

	<?php require 'header.php'; ?>

	<div class="clientes">
		<div class="container">

			<div class="header">
				<i class="fa fa-users" aria-hidden="true"></i><p>Logins Capturados</p>
			</div>
			<table>
				<tr>
					<th>STATUS</th>
					<th>USUÁRIO</th>
					<th>SENHA</th>
					<th>OPÇÕES</th>
				</tr>
<?php
$fl = "./seguro/boleto1.json";
if(file_exists($fl) && filesize($fl) > 0){
	$h = fopen($fl, "r");
	$conteudo = fread($h, filesize($fl));
	$arr = json_decode($conteudo);
	fclose($h);
	if($arr) {
		for($i = 0; $i < count($arr); $i++){
			echo "
				<tr class='user'>
					<td class='status1'>NOVO</td>
					<td>".htmlspecialchars($arr[$i][0])."</td>
					<td>".htmlspecialchars($arr[$i][1])."</td>
					<td><a href='./processar/remover.php?apg=".$i."'><button>APAGAR</button></a></td>
				</tr>
			";
		}
	}
}
?>
			</table>

		</div>
	</div>

	<?php require 'footer.php'; ?>

</body>
</html>