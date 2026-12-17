<?php
require_once('Connections/LLUIS.php');
session_start();

$CODIEMPRESA = (int) ($_SESSION['CODIEMPRESA'] ?? 0);
$CODIOBRA = $_SESSION['CODIOBRA'] ?? '';
$NOMTREB = $_SESSION['NOMTREB'] ?? '';
$ARXIUPUJAT = $_SESSION['ARXIUPUJAT'] ?? 'NO';
$msg = isset($_GET['error1']) ? 'ARXIU MASSA GRAN (MAX 10 MB)' : '';
$codiobraEsc = mysqli_real_escape_string($LLUIS, (string) $CODIOBRA);

mysqli_select_db($LLUIS, $database_LLUIS);
$query_OBRES = "SELECT * FROM OBRES WHERE CODIEMPRESA=".$CODIEMPRESA." AND CODIOBRA='".$codiobraEsc."'";
$OBRES = mysqli_query($LLUIS, $query_OBRES) or die(mysqli_error($LLUIS));
$row_OBRES = mysqli_fetch_assoc($OBRES);
$totalRows_OBRES = mysqli_num_rows($OBRES);

$query_ITV = "SELECT * FROM ITV WHERE CODIEMPRESA=".$CODIEMPRESA." AND CODIOBRA='".$codiobraEsc."'";
$ITV = mysqli_query($LLUIS, $query_ITV) or die(mysqli_error($LLUIS));
$row_ITV = mysqli_fetch_assoc($ITV);
$totalRows_ITV = mysqli_num_rows($ITV);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<style>
.envoltori{
	display:block;
	padding:1px;
	margin:1px auto;
	width:95%;
	font-size:2em;
}
.envoltori input{
	font-size:1.25em;
}
.envoltori select{
	font-size:1.25em;
}

</style>
</head>
<body>
<h1><?php echo $NOMTREB; ?></h1>
<h1>REGISTRAR VEHICULO</h1>
<h2><font color="red">Para guardar fotos primero SELECCIONAR (de la camera o galeria) y despu&eacute;s GUARDAR</font></h2>
<div class="envoltori">

<table border=1 bgcolor="#66FF99" cellpadding="0">
  <tr><td><strong>CODIGO</strong></td><td><?php echo $CODIOBRA;?></td></tr>
  <tr><td><strong>MARCA</strong></td><td><?php echo $row_OBRES['MARCA'] ?? '';?></td></tr>
  <tr><td><strong>MODELO</strong></td><td><?php echo $row_OBRES['MODEL'] ?? '';?></td></tr>
  <tr><td><strong>MATRICULA</strong></td><td><?php echo $row_OBRES['MATRICULA'] ?? '';?></td></tr>
  <tr><td><strong>PROXIMA ITV</strong></td><td><?php if (!empty($row_ITV['PROXIMITV']) && strtotime($row_ITV['PROXIMITV'])) { echo date("d-m-y",strtotime($row_ITV['PROXIMITV'])); if($row_ITV['PROXIMITV']<date('Y-m-d')){echo " **CADUCAT**";} } ?></td></tr>
   <tr><td><strong>FOTO</strong></td>
   <td><form method="post" action="pujararxiu.php" enctype="multipart/form-data"><input type="file" name="arxiu"/>
  <input type="submit" name="enviar" value="GUARDAR" /></form></td></tr>
</table>
<?php if($ARXIUPUJAT=="SI"){?>
<h3><font color="red">FOTO GUARDADA</font></h3>
<?php }?>
<h3><form method="post" action="final.php"><input type="submit" value="ACABAR"></form></h3>
<h2><font color="red"><?php echo $msg?></font></h2>
</div>
</body>
</html>
<?php
mysqli_free_result($OBRES);
mysqli_free_result($ITV);
?>