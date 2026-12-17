<?php
require_once('Connections/LLUIS.php');
session_start();

$MAXID = (int) ($_SESSION['MAXID'] ?? 0);
$NOMTREB = $_SESSION['NOMTREB'] ?? '';

if ($MAXID <= 0) {
	header('Location:llistat.php');
	exit;
}

mysqli_select_db($LLUIS, $database_LLUIS);
$query_PREGUNTES = "SELECT * FROM CHECKINGVEHICLESRESPOSTES WHERE IDVEHICLETREB= ".$MAXID." AND RESPOSTA IS NULL";
$PREGUNTES = mysqli_query($LLUIS, $query_PREGUNTES) or die(mysqli_error($LLUIS));
$i = mysqli_num_rows($PREGUNTES);
mysqli_free_result($PREGUNTES);

$query_PREGUNTES = "SELECT * FROM CHECKINGVEHICLESRESPOSTES LEFT JOIN CHECKINGVEHICLESPREGUNTES ON CHECKINGVEHICLESRESPOSTES.IDVEHICLECHECKING=CHECKINGVEHICLESPREGUNTES.IDVEHICLECHECKING WHERE CHECKINGVEHICLESPREGUNTES.TIPOARTICULO='M' AND CHECKINGVEHICLESRESPOSTES.CADUCITAT IS NULL AND CHECKINGVEHICLESRESPOSTES.IDVEHICLETREB= ".$MAXID;
$PREGUNTES = mysqli_query($LLUIS, $query_PREGUNTES) or die(mysqli_error($LLUIS));
$i = $i + mysqli_num_rows($PREGUNTES);
mysqli_free_result($PREGUNTES);

if($i>0){
	header('Location:checklist.php?error');
	exit;
} else {
	$updateSQL = "UPDATE VEHICLESTREBS SET FINALCHECKLIST=-1 WHERE IDVEHICLETREB=".$MAXID;
	$Result1 = mysqli_query($LLUIS, $updateSQL) or die(mysqli_error($LLUIS));
	header('Location:afegirfotos.php');
	exit;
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
<h1>CHECKLIST COMPLETAT</h1>
<h1>GR&Agrave;CIES</h1>
</body>
</html>