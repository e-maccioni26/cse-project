<?php
// VARIABLES DISPONIBLES :
// $contact_firstname, $contact_lastname, $contact_email, $company_name
?>
<!DOCTYPE html>
<html lang="fr" xmlns:v="urn:schemas-microsoft-com:vml">
<head>
  <meta charset="utf-8">
  <meta name="x-apple-disable-message-reformatting">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="format-detection" content="telephone=no, date=no, address=no, email=no">
  <meta name="color-scheme" content="light dark">
  <meta name="supported-color-schemes" content="light dark">

  <title>Alerte dispositifs complémentaires</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
  <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300;400;700&display=swap" rel="stylesheet" media="screen">

  <style>
    @media screen {
      @font-face {
        font-family: "Gotham XNarrow";
        font-style: normal;
        font-weight: 900;
        src: url(https://res.cloudinary.com/pommeclic/raw/upload/credit-agricole/GothamXNarrow-Black.woff2) format("woff2");
      }
    }
    @media (max-width: 600px) {
      .sm-px-5 { padding-left:20px !important; padding-right:20px !important; }
      .sm-text-xl { font-size:20px !important; }
      .sm-leading-6 { line-height:24px !important; }
    }
    .opensans{ font-family:"Open Sans", Arial, sans-serif; }
    .gotham{ font-family:"Gotham XNarrow", Arial, sans-serif; }
  </style>
</head>

<body style="margin:0; padding:0; width:100%; background-color:#F7F8FA;">
<div role="article" aria-label="Alerte dispositifs" lang="fr">

<table class="opensans" style="width:100%;" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center">

<table class="sm-w-full" style="width:560px;" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td style="background-color:#FFFFFF;">

<!-- LOGO -->
<table style="width:100%;" cellpadding="0" cellspacing="0" role="presentation">
<tr>
<td align="center" style="padding-top:20px;">
  <a href="https://www.credit-agricole.fr/" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/marque-paris.png"
         width="124" height="124" alt="CA" style="border:0; vertical-align:middle;">
  </a>
</td>
</tr>
</table>

<!-- TITRE -->
<table style="width:100%;" cellpadding="0" cellspacing="0">
<tr>
<td align="center" class="sm-px-5">
  <p class="gotham sm-text-xl"
     style="font-size:26px; font-weight:700; text-transform:uppercase; margin-top:10px; color:#009597;">
     Alerte – Dispositifs complémentaires
  </p>
</td>
</tr>
</table>

<!-- CONTENU PRINCIPAL -->
<table style="width:100%;" cellpadding="0" cellspacing="0">
<tr>
<td class="sm-px-5" style="padding:0 40px; font-size:16px; line-height:26px; color:#071621;">

  <p style="margin-top:24px;">
    Une entreprise a souhaité proposer des avantages à ses salariés, elle a coché la case
    <strong>dispositif complémentaire</strong>.
    <br><br>
    Nous vous invitons à la contacter.
  </p>

  <p style="margin-top:24px;">
    <strong>Entreprise :</strong> <?= htmlspecialchars($company_name) ?><br><br>

    <strong>Personne à contacter :</strong><br>
    - Nom : <?= htmlspecialchars($contact_lastname) ?><br>
    - Prénom : <?= htmlspecialchars($contact_firstname) ?><br>
    - Adresse mail : <?= htmlspecialchars($contact_email) ?><br>
  </p>

  <p style="margin-top:32px;">
    Bien cordialement,<br>
    Crédit Agricole d'Ile-de-France
  </p>

</td>
</tr>
</table>

<!-- FOOTER -->
<table style="width:100%; background-color:#071621; color:#fff;" cellpadding="0" cellspacing="0">
<tr>
<td align="center" style="padding:28px 0 12px 0;">

<!-- Socials -->
<table cellpadding="0" cellspacing="0">
<tr>
<td width="40" align="center">
  <a href="https://www.facebook.com/CreditAgricole/" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-rs-facebook.png" width="40">
  </a>
</td>
<td width="8"></td>

<td width="40" align="center">
  <a href="https://twitter.com/creditagricole" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-rs-twitter.png" width="40">
  </a>
</td>
<td width="8"></td>

<td width="40" align="center">
  <a href="https://www.youtube.com/user/CreditAgricole" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-rs-youtube.png" width="40">
  </a>
</td>
<td width="8"></td>

<td width="40" align="center">
  <a href="https://www.instagram.com/creditagricole/" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-rs-instagram.png" width="40">
  </a>
</td>
<td width="8"></td>

<td width="40" align="center">
  <a href="https://www.linkedin.com/company/credit-agricole/" target="_blank">
    <img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-rs-linkedin.png" width="40">
  </a>
</td>

</tr>
</table>

<hr style="border:0; height:1px; background:#666E8A; margin-top:24px;">

<img src="https://campagnes.ca-paris.credit-agricole.fr/assistance-technique/img/email2/footer-logo-ca.png"
     width="215" alt="Signature CA" style="margin-top:32px; display:block;">

<p style="margin-top:20px; font-size:14px;">
  Caisse Régionale de Crédit Agricole Ile-de-France.
</p>

</td>
</tr>
</table>

</td>
</tr>

<tr>
<td style="padding:20px; background:#F7F8FA; font-size:12px; line-height:20px; color:#071621;">
  Cet e-mail automatique a été envoyé par un système interne.
</td>
</tr>

</table>
</div>
</body>
</html>
