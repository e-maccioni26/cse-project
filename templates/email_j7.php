<?php
$company = htmlspecialchars($row['company_name']);
$contact = htmlspecialchars($row['contact_name']);
$code = htmlspecialchars($row['unique_code']);

$cse_link = CSE_PAGE_URL . "?code=" . $code;
$qr_url = "cid:qrcodeimg";
?>

<?php
$message_j7 = '
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Votre espace CSE</title>
</head>

<body style="font-family:Arial; background:#F7F8FA; padding:0; margin:0;">

<table width="100%" bgcolor="#F7F8FA">
<tr><td align="center">

<table width="600" bgcolor="#ffffff" style="border-radius:6px;">

<tr>
<td align="center" style="padding:25px;">
  <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/marque-paris.png" width="100">
</td>
</tr>

<tr>
<td style="padding:20px; font-size:17px; color:#071621;">
  <p>Bonjour <strong>'.$contact.'</strong>,</p>

  <p>
  Comme prévu, voici les informations à transmettre à vos collaborateurs concernant
  les avantages CSE de votre entreprise <strong>'.$company.'</strong>.
  </p>

  <p>
  Code privilège :<br>
  <span style="font-size:28px; font-weight:bold; color:#009597;">'.$code.'</span>
  </p>

<p>
Lien d’accès aux offres :<br>
<a href="'.$cse_link.'" style="font-size:18px; color:#009597;">'.$cse_link.'</a>
</p>



  <p>
  QR Code à diffuser :
  </p>

  <img src="cid:qrcodeimg" width="160" height="160" alt="QR Code">

  <br><br>

  <p>Vous trouverez également ci-joint un document PDF à diffuser en interne.</p>

</td>
</tr>

<tr>
<td bgcolor="#071621" style="color:white; padding:25px; text-align:center;">
  © Crédit Agricole d\'Île-de-France<br>
  Message automatique – ne pas répondre.
</td>
</tr>

</table>

</td></tr>
</table>

</body>
</html>
';

echo $message_j7;
?>
