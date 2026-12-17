<?php
require_once('Connections/LLUIS.php');
session_start();
$CODIUSUARI = $_SESSION['CODIUSUARI'] ?? null;
$CODITREB = $_SESSION['CODITREB'] ?? null;
if($CODIUSUARI==NULL && $CODITREB==NULL){
	header('Location:index.php?error');
	exit;
}

$id = (int) ($_GET['IDVEHICLETREB'] ?? 0);
if ($id > 0) {
	$deleteSQL = "DELETE FROM VEHICLESTREBS WHERE IDVEHICLETREB=".$id;
	mysqli_select_db($LLUIS, $database_LLUIS);
	$Result1 = mysqli_query($LLUIS, $deleteSQL) or die(mysqli_error($LLUIS));
}
header("Location:llistat.php");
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