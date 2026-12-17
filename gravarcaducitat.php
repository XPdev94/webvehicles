<?php
require_once('Connections/LLUIS.php');
session_start();
mysqli_select_db($LLUIS, $database_LLUIS);
$fecha = trim((string) ($_POST['CADUCA'] ?? ''));
$id = (int) ($_GET['ID'] ?? 0);
if ($fecha !== '' && $id > 0) {
	$parts = preg_split('/[\/\.-]/', $fecha);
	if ($parts !== false && count($parts) === 3) {
		$dia = (int) $parts[0];
		$mes = (int) $parts[1];
		$ano = (int) $parts[2];
		if (checkdate($mes, $dia, $ano)) {
			$fechamysql = sprintf('%04d-%02d-%02d', $ano, $mes, $dia);
			$updateSQL = "UPDATE CHECKINGVEHICLESRESPOSTES SET CADUCITAT='".$fechamysql."' WHERE IDCHECKINGRESPOSTA=".$id;
			$Result1 = mysqli_query($LLUIS, $updateSQL) or die(mysqli_error($LLUIS));
		}
	}
}
header("Location:checklist.php");
exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
</body>
</html>