<?php
require_once('Connections/LLUIS.php');
session_start();

$MAXID = (int) ($_SESSION['MAXID'] ?? 0);
$NOMTREB = $_SESSION['NOMTREB'] ?? '';
$tipus = (int) ($_POST['TIPUSINCIDENCIA'] ?? 0);
$observacions = (string) ($_POST['OBSERVACIONS'] ?? '');

if ($tipus == 0) {
	header('Location:afegirincidencia.php?error3');
	exit;
} else {
	if ($observacions == "") {
		header('Location:afegirincidencia.php?error2');
		exit;
	} else {
		mysqli_select_db($LLUIS, $database_LLUIS);
		if ($MAXID > 0) {
			$observacionsEsc = mysqli_real_escape_string($LLUIS, $observacions);
			$updateSQL = "UPDATE VEHICLESTREBS SET IDVEHICLEINC='".$tipus."', OBSERVACIONS='".$observacionsEsc."' WHERE IDVEHICLETREB=".$MAXID;
			$Result1 = mysqli_query($LLUIS, $updateSQL) or die(mysqli_error($LLUIS));
		}
		header('Location:afegirfotos.php');
		exit;
	}
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
<h1><?php echo $NOMTREB; ?></h1>
<h1>INCIDENCIA REGISTRADA</h1>
<h1>GR&Agrave;CIES</h1>
</body>
</html>