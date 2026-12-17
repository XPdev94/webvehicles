<?php
require_once('Connections/LLUIS.php');
session_start();
mysqli_select_db($LLUIS, $database_LLUIS);
$codiTreb = mysqli_real_escape_string($LLUIS, (string) ($_POST['CODITREBALLADOR'] ?? ''));
$query_TREBS = "SELECT * FROM TREBALLADORS WHERE CODITREBALLADOR='".$codiTreb."'";
$TREBS = mysqli_query($LLUIS, $query_TREBS) or die(mysqli_error($LLUIS));
$row_TREBS = mysqli_fetch_assoc($TREBS);
$totalRows_TREBS = mysqli_num_rows($TREBS);

if ($row_TREBS) {
	$_SESSION['CODITREB'] = $codiTreb;
	$_SESSION['NOMTREB'] = $row_TREBS['NOMTREBALLADOR'] ?? '';
	if (isset($row_TREBS['EMPRESATREB'])) {
		$_SESSION['EMPRESATREB'] = $row_TREBS['EMPRESATREB'];
	}
}

mysqli_free_result($TREBS);
header("Location:llistat.php");
exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body>
</body>
</html>