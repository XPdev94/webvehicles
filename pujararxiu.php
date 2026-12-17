<?php
require_once('Connections/LLUIS.php');
session_start();

$CODIEMPRESA = (int) ($_SESSION['CODIEMPRESA'] ?? 0);
$CODIOBRA = $_SESSION['CODIOBRA'] ?? '';
$NOMUSUARI = $_SESSION['NOMUSUARI'] ?? ($_SESSION['NOMTREB'] ?? '');
$MAXID = (int) ($_SESSION['MAXID'] ?? 0);
$codiobraEsc = mysqli_real_escape_string($LLUIS, (string) $CODIOBRA);

mysqli_select_db($LLUIS, $database_LLUIS);
$query_OBRES = "SELECT * FROM OBRES WHERE CODIEMPRESA=".$CODIEMPRESA." AND CODIOBRA='".$codiobraEsc."'";
$OBRES = mysqli_query($LLUIS, $query_OBRES) or die(mysqli_error($LLUIS));
$row_OBRES = mysqli_fetch_assoc($OBRES);
$totalRows_OBRES = mysqli_num_rows($OBRES);

$arxiu = $_FILES['arxiu']['name'] ?? '';
$tamany = (int) ($_FILES['arxiu']['size'] ?? 0);
$tmp = $_FILES['arxiu']['tmp_name'] ?? '';
$uploadErr = $_FILES['arxiu']['error'] ?? UPLOAD_ERR_NO_FILE;
$extensio = strtoupper((string) pathinfo($arxiu, PATHINFO_EXTENSION));
$matricula = $row_OBRES['MATRICULA'] ?? '';
$nomarxiu = date("Ymdgis")."-".$NOMUSUARI."-".$matricula.".".$extensio;

if ($tamany > 10485760 || $uploadErr === UPLOAD_ERR_INI_SIZE || $uploadErr === UPLOAD_ERR_FORM_SIZE) {
	mysqli_free_result($OBRES);
	header('Location:afegirfotos.php?error1');
	exit;
} else {
	if ($arxiu !== '' && $uploadErr === UPLOAD_ERR_OK && is_uploaded_file($tmp)) {
		if (move_uploaded_file($tmp, 'fotos/'.$nomarxiu)) {
			if ($MAXID > 0) {
				$updateSQL = "UPDATE VEHICLESTREBS SET TEFOTOGRAFIES=-1 WHERE IDVEHICLETREB=".$MAXID;
				$Result1 = mysqli_query($LLUIS, $updateSQL) or die(mysqli_error($LLUIS));
			}
			$_SESSION['ARXIUPUJAT'] = "SI";
		}
	}
	mysqli_free_result($OBRES);
	header('Location:afegirfotos.php');
	exit;
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
</head>
<body>
</body>
</html>