<?php
require_once('Connections/LLUIS.php');
session_start();
mysqli_select_db($LLUIS, $database_LLUIS);
$resposta = (int) ($_GET['RESPOSTA'] ?? 0);
$id = (int) ($_GET['ID'] ?? 0);
if ($id > 0) {
	$updateSQL = "UPDATE CHECKINGVEHICLESRESPOSTES SET RESPOSTA=".$resposta." WHERE IDCHECKINGRESPOSTA=".$id;
	$Result1 = mysqli_query($LLUIS, $updateSQL) or die(mysqli_error($LLUIS));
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