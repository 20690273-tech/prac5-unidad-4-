<html>
<head>
<title>Calcular</title>
</head>
<body>
<?php
if ($_REQUEST['radiol'] == "suma") {
$suma = $_REQUEST['valor1'] + $_REQUEST['valor2'];
echo "La suma es:". $suma;
} elseif ($_REQUEST['radiol'] == "resta") {
$resta = $_REQUEST['valor1'] - $_REQUEST['valor2'];
echo "La resta es:" . $resta;
} elseif ($_REQUEST['radiol'] == "multi") {
$multi = $_REQUEST['valor1'] * $_REQUEST['valor2'];
echo "La multi es:" . $multi;
} elseif ($_REQUEST['radiol'] == "division") {
$division = $_REQUEST['valor1'] / $_REQUEST['valor2'];
echo "La division es:" . $division;
}
?>
<br> <br>
<a href="index.html">Inicio</a>
</body>
</html>