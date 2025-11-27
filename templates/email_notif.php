<?php
$company = htmlspecialchars($data['company_name']);
$contact = htmlspecialchars($data['contact_name']);
$email = htmlspecialchars($data['contact_email']);
$phone = htmlspecialchars($data['contact_phone']);
$code  = htmlspecialchars($unique_code);
$details = nl2br(htmlspecialchars($data['dispositifs_details']));
?>

<?php
$message_notif = '
<html>
<body style="font-family:Arial; font-size:15px; color:#333;">
<p>Bonjour,</p>

<p>Une nouvelle entreprise vient de finaliser son enrôlement CSE :</p>

<ul>
  <li><strong>Entreprise :</strong> '.$company.'</li>
  <li><strong>Contact :</strong> '.$contact.'</li>
  <li><strong>Email :</strong> '.$email.'</li>
  <li><strong>Téléphone :</strong> '.$phone.'</li>
  <li><strong>Code unique :</strong> '.$code.'</li>
</ul>
';

if ($data['wants_dispositifs'] == 1) {
$message_notif .= '
<p style="color:#009597;"><strong>L\'entreprise souhaite bénéficier de dispositifs complémentaires.</strong></p>
<p><strong>Détails :</strong><br>'.$details.'</p>
';
} else {
$message_notif .= '<p>L\'entreprise ne souhaite pas de dispositifs complémentaires.</p>';
}

$message_notif .= '
<br>
<p>Cordialement,<br>Automate CSE Crédit Agricole IDF</p>

</body>
</html>
';

echo $message_notif;
?>
