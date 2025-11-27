<?php
$company = htmlspecialchars($data['company_name']);
$contact = htmlspecialchars($data['contact_name']);
$code = htmlspecialchars($unique_code);
$email = htmlspecialchars($data['contact_email']);
?>

<?php
// On réutilise ton template complet CA.
// On injecte uniquement les parties variables :
// - contact
// - entreprise
// - code unique
// - informations utiles

$messageclient = '
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
  <meta name="color-scheme" content="light dark">
  <meta name="supported-color-schemes" content="light dark">
  <title>Confirmation</title>
  <style>
      body { margin:0; font-family:"Open Sans", Arial; background:#F7F8FA; }
  </style>
</head>

<body>

<table style="width:100%; background:#F7F8FA;">
<tr><td align="center">

<table style="width:560px; background:#fff;" cellpadding="0" cellspacing="0">

<!-- HEADER LOGO -->
<tr>
<td align="center" style="padding:20px;">
  <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/marque-paris.png" width="124" height="124">
</td>
</tr>

<!-- TITRE -->
<tr>
<td align="center" style="padding:10px 40px;">
  <h1 style="font-size:28px; font-weight:700; text-transform:uppercase; color:#009597; margin:0;">
    Votre entreprise est bien enrôlée
  </h1>
</td>
</tr>

<!-- TEXTE INTRO -->
<tr>
<td style="padding:0 40px; font-size:16px; line-height:26px; color:#071621;">

<p style="margin-top:20px; text-align:center;">
Bonjour <strong>'.$contact.'</strong>,<br><br>
Votre demande d\'enrôlement pour <strong>'.$company.'</strong> a bien été prise en compte.<br/>
</p>

</td>
</tr>

<!-- RÉCAPITULATIF -->
<tr>
<td style="padding:0 40px; font-size:16px; line-height:26px; color:#071621;">

<p style="margin-top:20px;">
Voici votre code privilège à diffuser auprès de vos collaborateurs :
</p>

<p style="text-align:center; font-size:26px; font-weight:bold; color:#009597; margin:20px 0;">
'.$code.'
</p>

<p>
Ce code, accompagné d’un lien dédié, leur permettra d’accéder à vos avantages exclusifs CSE.
</p>

<p style="margin-top:20px;">
Vous recevrez un second e-mail dans <strong>7 jours</strong> contenant :
</p>

<ul>
  <li>Le lien d’accès à la page CSE</li>
  <li>Le QR Code de votre entreprise</li>
  <li>Votre code privilège</li>
  <li>Un document PDF d’information à transmettre en interne</li>
  <li>Le contact dédié Crédit Agricole IDF</li>
</ul>

</td>
</tr>

<!-- FOOTER (identique à ton template) -->
<tr>
<td style="padding-top:40px; background:#071621; color:white;" align="center">
  <p style="margin:0; padding:20px;">
  © Crédit Agricole d\'Île-de-France<br>
  Cet e-mail vous a été envoyé automatiquement, merci de ne pas répondre.
  </p>
</td>
</tr>

</table>

</td></tr>
</table>

</body>
</html>
';

echo $messageclient;
?>
