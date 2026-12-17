<?php
require_once('Connections/LLUIS.php');
session_start();

$EMPRESATREB = $_SESSION['EMPRESATREB'] ?? '';
$CODIEMPRESA = (int) ($_SESSION['CODIEMPRESA'] ?? 0);
$empresatrebEsc = mysqli_real_escape_string($LLUIS, (string) $EMPRESATREB);

function GetSQLValueString($theValue, $theType, $theDefinedValue = "", $theNotDefinedValue = "") 
{ 
  global $LLUIS;
  $theValue = mysqli_real_escape_string($LLUIS, (string) ($theValue ?? ''));

  switch ($theType) {
    case "text":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;    
    case "long":
    case "int":
      $theValue = ($theValue != "") ? intval($theValue) : "NULL";
      break;
    case "double":
      $theValue = ($theValue != "") ? "'" . doubleval($theValue) . "'" : "NULL";
      break;
    case "date":
      $theValue = ($theValue != "") ? "'" . $theValue . "'" : "NULL";
      break;
    case "defined":
      $theValue = ($theValue != "") ? $theDefinedValue : $theNotDefinedValue;
      break;
  }
  return $theValue;
}

mysqli_select_db($LLUIS, $database_LLUIS);
$query_MAXVEHICLETREB = "SELECT max(IDVEHICLETREB) as MAXID FROM VEHICLESTREBS WHERE EMPRESATREB='".$empresatrebEsc."'";
$MAXVEHICLETREB = mysqli_query($LLUIS, $query_MAXVEHICLETREB) or die(mysqli_error($LLUIS));
$row_MAXVEHICLETREB = mysqli_fetch_assoc($MAXVEHICLETREB);
$totalRows_MAXVEHICLETREB = mysqli_num_rows($MAXVEHICLETREB);
$maxId = (int) ($row_MAXVEHICLETREB['MAXID'] ?? 0);
$_SESSION['MAXID'] = $maxId;

if ($maxId <= 0) {
	mysqli_free_result($MAXVEHICLETREB);
	header('Location:llistat.php');
	exit;
}

$query_TRIAT = "SELECT * FROM VEHICLESTREBS WHERE IDVEHICLETREB=".$maxId;
$TRIAT = mysqli_query($LLUIS, $query_TRIAT) or die(mysqli_error($LLUIS));
$row_TRIAT = mysqli_fetch_assoc($TRIAT);
$totalRows_TRIAT = mysqli_num_rows($TRIAT);

if (!$row_TRIAT) {
	mysqli_free_result($MAXVEHICLETREB);
	mysqli_free_result($TRIAT);
	header('Location:llistat.php');
	exit;
}

$triatCodEmpresa = (int) ($row_TRIAT['CODIEMPRESA'] ?? 0);
$triatCodObraEsc = mysqli_real_escape_string($LLUIS, (string) ($row_TRIAT['CODIOBRA'] ?? ''));

$query_ANTERIOR = "SELECT max(CHECKINGVEHICLESRESPOSTES.IDVEHICLETREB) as MAXID FROM VEHICLESTREBS LEFT JOIN CHECKINGVEHICLESRESPOSTES ON VEHICLESTREBS.IDVEHICLETREB=CHECKINGVEHICLESRESPOSTES.IDVEHICLETREB WHERE CODIEMPRESA=".$triatCodEmpresa." AND CODIOBRA='".$triatCodObraEsc."' AND CHECKINGVEHICLESRESPOSTES.IDVEHICLETREB<".$maxId." AND VEHICLESTREBS.FINALCHECKLIST=-1";
$ANTERIOR = mysqli_query($LLUIS, $query_ANTERIOR) or die(mysqli_error($LLUIS));
$row_ANTERIOR = mysqli_fetch_assoc($ANTERIOR);
$totalRows_ANTERIOR = mysqli_num_rows($ANTERIOR);
$ant = (int) ($row_ANTERIOR['MAXID'] ?? 0);
$_SESSION['ANT'] = $ant;

$query_VEHICLESTREBS = "SELECT * FROM VEHICLESTREBS WHERE IDVEHICLETREB= ".$maxId;
$VEHICLESTREBS = mysqli_query($LLUIS, $query_VEHICLESTREBS) or die(mysqli_error($LLUIS));
$row_VEHICLESTREBS = mysqli_fetch_assoc($VEHICLESTREBS);
$totalRows_VEHICLESTREBS = mysqli_num_rows($VEHICLESTREBS);

if (!$row_VEHICLESTREBS) {
	mysqli_free_result($MAXVEHICLETREB);
	mysqli_free_result($ANTERIOR);
	mysqli_free_result($TRIAT);
	mysqli_free_result($VEHICLESTREBS);
	header('Location:llistat.php');
	exit;
}

$vehCodObraEsc = mysqli_real_escape_string($LLUIS, (string) ($row_VEHICLESTREBS['CODIOBRA'] ?? ''));
$query_OBRES = "SELECT * FROM OBRES WHERE CODIEMPRESA=".$CODIEMPRESA." AND CODIOBRA='".$vehCodObraEsc."'";
$OBRES = mysqli_query($LLUIS, $query_OBRES) or die(mysqli_error($LLUIS));
$row_OBRES = mysqli_fetch_assoc($OBRES);
$totalRows_OBRES = mysqli_num_rows($OBRES);

if (!$row_OBRES) {
	mysqli_free_result($MAXVEHICLETREB);
	mysqli_free_result($ANTERIOR);
	mysqli_free_result($TRIAT);
	mysqli_free_result($VEHICLESTREBS);
	mysqli_free_result($OBRES);
	header('Location:llistat.php');
	exit;
}

$_SESSION['TIPUSUS'] = $row_OBRES['TIPUSUS'] ?? null;
$idTipusVehicle = (int) ($row_OBRES['IDTIPUSVEHICLE'] ?? 0);

$query_PREGUNTES = "SELECT CHECKINGVEHICLESTIPMAQ.*,CHECKINGVEHICLESRESPOSTES.CADUCITAT FROM CHECKINGVEHICLESTIPMAQ LEFT JOIN CHECKINGVEHICLESRESPOSTES ON CHECKINGVEHICLESRESPOSTES.IDVEHICLECHECKING=CHECKINGVEHICLESTIPMAQ.IDVEHICLECHECKING AND CHECKINGVEHICLESRESPOSTES.IDVEHICLETREB=".$ant." WHERE CODIGOTIPOMAQUINA = ".$idTipusVehicle;
$PREGUNTES = mysqli_query($LLUIS, $query_PREGUNTES) or die(mysqli_error($LLUIS));
$row_PREGUNTES = mysqli_fetch_assoc($PREGUNTES);
$totalRows_PREGUNTES = mysqli_num_rows($PREGUNTES);

if ($totalRows_PREGUNTES > 0) {
	do{
		$insertSQL = sprintf("INSERT INTO CHECKINGVEHICLESRESPOSTES (IDVEHICLETREB, ORDRE, TIPUSCHECKING, IDVEHICLECHECKING, CADUCITAT) VALUES (%s, %s, %s, %s, %s)",
						   GetSQLValueString($maxId, "int"),
						   GetSQLValueString($row_PREGUNTES['ORDEN'] ?? null, "int"),
						   GetSQLValueString($row_PREGUNTES['TIPUSCHECKING'] ?? null, "int"),
						   GetSQLValueString($row_PREGUNTES['IDVEHICLECHECKING'] ?? null, "int"),
						   GetSQLValueString($row_PREGUNTES['CADUCITAT'] ?? null, "date"));

		mysqli_select_db($LLUIS, $database_LLUIS);
		$Result1 = mysqli_query($LLUIS, $insertSQL) or die(mysqli_error($LLUIS));	
	} while ($row_PREGUNTES = mysqli_fetch_assoc($PREGUNTES));
}

if(($row_OBRES['TIPUSUS'] ?? 0)==999){
	mysqli_free_result($PREGUNTES);
	$query_PREGUNTES = "SELECT * FROM CHECKINGVEHICLESPREGUNTES WHERE TIPUSCHECKING=2";
	$PREGUNTES = mysqli_query($LLUIS, $query_PREGUNTES) or die(mysqli_error($LLUIS));
	$row_PREGUNTES = mysqli_fetch_assoc($PREGUNTES);
	$totalRows_PREGUNTES = mysqli_num_rows($PREGUNTES);
	
	if ($totalRows_PREGUNTES > 0) {
		do{
			$insertSQL = sprintf("INSERT INTO CHECKINGVEHICLESRESPOSTES (IDVEHICLETREB, ORDRE, TIPUSCHECKING, IDVEHICLECHECKING) VALUES (%s, %s, %s, %s)",
							   GetSQLValueString($maxId, "int"),
							   GetSQLValueString($row_PREGUNTES['ORDEN'] ?? null, "int"),
							   GetSQLValueString($row_PREGUNTES['TIPUSCHECKING'] ?? null, "int"),
							   GetSQLValueString($row_PREGUNTES['IDVEHICLECHECKING'] ?? null, "int"));
		
			mysqli_select_db($LLUIS, $database_LLUIS);
			$Result1 = mysqli_query($LLUIS, $insertSQL) or die(mysqli_error($LLUIS));	
		} while ($row_PREGUNTES = mysqli_fetch_assoc($PREGUNTES));
	}
}
mysqli_free_result($MAXVEHICLETREB);
mysqli_free_result($ANTERIOR);
mysqli_free_result($TRIAT);
mysqli_free_result($VEHICLESTREBS);
mysqli_free_result($OBRES);
mysqli_free_result($PREGUNTES);
header ('Location:checklist.php');
exit;
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<body>
</body>
</html>
<?php
mysqli_free_result($MAXVEHICLETREB);
mysqli_free_result($ANTERIOR);
mysqli_free_result($TRIAT);
mysqli_free_result($VEHICLESTREBS);
mysqli_free_result($OBRES);
mysqli_free_result($PREGUNTES);
?>