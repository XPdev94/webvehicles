<?php
require_once('Connections/LLUIS.php');
session_start();
mysqli_select_db($LLUIS, $database_LLUIS);
$MAXID = (int) ($_SESSION['MAXID'] ?? 0);
if ($MAXID > 0) {
	$comentari = mysqli_real_escape_string($LLUIS, (string) ($_POST['COMENTARI'] ?? ''));
	$updateSQL = "UPDATE VEHICLESTREBS SET COMENTARI='".$comentari."' WHERE IDVEHICLETREB=".$MAXID;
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