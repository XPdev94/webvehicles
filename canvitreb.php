<?php
require_once('Connections/LLUIS.php');
session_start();

$CODIUSUARI = $_SESSION['CODIUSUARI'] ?? null;
$CODITREB = $_SESSION['CODITREB'] ?? null;
$CODIEMPRESA = (int) ($_SESSION['CODIEMPRESA'] ?? 0);
$NOMEMPRESA = $_SESSION['NOMEMPRESA'] ?? '';
$NOMUSUARI = $_SESSION['NOMUSUARI'] ?? '';

if($CODIUSUARI==NULL && $CODITREB==NULL){
	header('Location:index.php?error');
	exit;
}

mysqli_select_db($LLUIS, $database_LLUIS);

$query_TREBS = "SELECT * FROM TREBALLADORS WHERE CODIEMPRESA = ".$CODIEMPRESA." ORDER BY NOMTREBALLADOR";
$TREBS = mysqli_query($LLUIS, $query_TREBS) or die(mysqli_error($LLUIS));
$row_TREBS = mysqli_fetch_assoc($TREBS);
$totalRows_TREBS = mysqli_num_rows($TREBS);
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<title>VEHICLES OSG</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<body>
<h2><?php echo $NOMEMPRESA." - ".$NOMUSUARI;  ?></h2>
<table>
<?php if ($totalRows_TREBS > 0) { do { ?>
  <tr>
    <td><?php echo $row_TREBS['NOMTREBALLADOR']; ?> </td>
	<td><form method="post" action="canviartreb.php"><input name="submit" type="submit" value="CANVIAR"><input type="hidden" name="CODITREBALLADOR" value="<?php echo $row_TREBS['CODITREBALLADOR'];?>"></form></td>
  </tr>
  <?php } while ($row_TREBS = mysqli_fetch_assoc($TREBS)); } ?>
</table>  
</body>
</html>
<?php
mysqli_free_result($TREBS);
?>