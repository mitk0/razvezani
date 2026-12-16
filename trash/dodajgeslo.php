<?php 

if(!$geslo=='') {
	$location = "http://razvezanijezik.org/t/?action=edit&page=" . $geslo;
	header("Location: $location") ;

} else {

?>

<html>
<head>
<META http-equiv="Content-Type" content="text/html; charset=utf-8">
</head>
<body>

<table width="100%" height="100%" border="0"><tr><td valign="middle" align="center">

Vpiši geslo, ki ga hočeš dodati:<br />
<form method="POST" action="">
<textarea name="geslo" rows="3" cols="40"></textarea><br />
<input type="submit" value="začni z urejanjem" />
</form>

</td></tr></table>

</body>
</html>

<?php

}

?>