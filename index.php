<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . "/config/config.php";
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>Enrôlement Entreprise - Crédit Agricole IDF</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

<!-- Header -->
<header class="page-header">
    <div class="container">
        <div class="header-content text-center">
            <h1>CRÉDIT AGRICOLE D'ILE DE FRANCE</h1>
            <h2 id="h2-enrolement">Enrôlement des Entreprises</h2>
            <p class="subtitle">Remplissez le formulaire afin de bénéficier du programme CSE Île-de-France</p>
        </div>
    </div>
</header>

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            <!-- Alerts -->
            <?php if (isset($_GET['success'])): ?>
                <div class="alert alert-success">
                    <i class="bi bi-check-circle-fill alert-icon"></i>
                    <div>
                        <strong>Enrôlement réussi !</strong><br>
                        Votre demande a bien été enregistrée. Un mail de confirmation vient de vous être envoyé.
                    </div>
                </div>
            <?php elseif (isset($_GET['error'])): ?>
                <?php if ($_GET['error'] === 'logo'): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill alert-icon"></i>
                        <div>
                            <strong>Erreur de téléchargement</strong><br>
                            Une erreur est survenue lors du traitement du logo. Merci de vérifier le format (PNG / JPG) et de réessayer.
                        </div>
                    </div>
                <?php elseif ($_GET['error'] === 'form'): ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill alert-icon"></i>
                        <div>
                            <strong>Informations incomplètes</strong><br>
                            Certaines informations sont manquantes ou invalides. Merci de vérifier les champs obligatoires.
                        </div>
                    </div>
                <?php elseif ($_GET['error'] === 'already'): ?>
                    <div class="alert alert-warning">
                        <i class="bi bi-info-circle-fill alert-icon"></i>
                        <div>
                            <strong>Entreprise déjà enregistrée</strong><br>
                            Cette entreprise a déjà été enrôlée. Impossible de soumettre une seconde fois.
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-circle-fill alert-icon"></i>
                        <div>
                            <strong>Erreur système</strong><br>
                            Une erreur est survenue lors de l'enregistrement. Merci de réessayer plus tard.
                        </div>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- Form Card -->
            <div class="form-card">
                <div class="form-body">
                    <form action="handle_form.php" method="POST" enctype="multipart/form-data" novalidate>

                        <!-- SECTION 1 : Informations Entreprise -->
                        <div class="form-section" data-section="1">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="bi bi-building"></i>
                                </div>
                                Informations Entreprise
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Nom de l'entreprise <span class="required">*</span></label>
                                <div class="input-with-icon">
                                    <i class="bi bi-briefcase input-icon"></i>
                                    <input type="text" class="form-control" name="company_name" placeholder="Ex: Ma Société SAS" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Secteur d'activité</label>
                                    <input type="text" class="form-control" name="sector" placeholder="Ex: Commerce, Industrie...">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Numéro SIRET</label>
                                    <input type="text" class="form-control" name="siret" id="siret" placeholder="14 chiffres">
                                    <div class="invalid-feedback">Le SIRET doit comporter exactement 14 chiffres.</div>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Localisation de l'entreprise <span class="required">*</span></label>
                                <select name="company_location" class="form-select" required>
                                    <option value="1">En Île-de-France</option>
                                    <option value="2">En France métropolitaine</option>
                                    <option value="3">En Europe</option>
                                    <option value="4">Hors Europe</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Adresse du siège social</label>
                                <div class="input-with-icon">
                                    <i class="bi bi-geo-alt input-icon"></i>
                                    <input type="text" class="form-control" name="company_address" placeholder="Numéro et nom de rue">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-4 mb-3">
                                    <label class="form-label">Code postal <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="company_postal_code" id="postalCode" placeholder="75001" required>
                                    <div class="invalid-feedback">Veuillez saisir un code postal valide (5 chiffres).</div>
                                </div>
                                <div class="col-md-8 mb-3">
                                    <label class="form-label">Ville <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="company_city" id="city" placeholder="Paris" required>
                                    <div class="invalid-feedback">Veuillez saisir une ville valide.</div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Nombre de salariés</label>
                                <input type="number" min="1" class="form-control" name="employees_count" placeholder="Ex: 50" style="max-width: 200px;">
                            </div>
                        </div>

                        <!-- SECTION 2 : Personne de contact -->
                        <div class="form-section" data-section="2">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="bi bi-person"></i>
                                </div>
                                Personne de contact
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Nom <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="contact_lastname" placeholder="Dupont" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Prénom <span class="required">*</span></label>
                                    <input type="text" class="form-control" name="contact_firstname" placeholder="Marie" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Fonction dans l'entreprise</label>
                                <input type="text" class="form-control" name="contact_role" placeholder="Ex: Responsable RH, Directeur...">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">E-mail professionnel <span class="required">*</span></label>
                                <div class="input-with-icon">
                                    <i class="bi bi-envelope input-icon"></i>
                                    <input type="email" class="form-control" name="contact_email" placeholder="contact@entreprise.fr" required>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Téléphone <span class="required">*</span></label>
                                <div class="input-with-icon">
                                    <i class="bi bi-telephone input-icon"></i>
                                    <input type="text" class="form-control" name="contact_phone" placeholder="01 23 45 67 89" required>
                                </div>
                            </div>
                        </div>

                        <!-- SECTION 3 : Logo -->
                        <div class="form-section" data-section="3">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="bi bi-image"></i>
                                </div>
                                Logo de l'entreprise
                            </div>

                            <div class="upload-zone" id="uploadZone">
                                <input type="file" class="upload-input" name="logo" id="logoInput" accept="image/png, image/jpeg" required>
                                <div class="upload-icon">
                                    <i class="bi bi-cloud-arrow-up"></i>
                                </div>
                                <div class="upload-text">Cliquez ou déposez votre logo ici</div>
                                <div class="upload-hint">PNG ou JPG • Taille max. 2 Mo</div>
                            </div>
                            <img id="logoPreview" class="logo-preview mx-auto d-block" alt="Aperçu logo">
                        </div>

                        <!-- SECTION 4 : Dispositif complémentaire -->
                        <div class="form-section" data-section="4">
                            <div class="section-title">
                                <div class="section-icon">
                                    <i class="bi bi-plus-circle"></i>
                                </div>
                                Dispositifs complémentaires
                            </div>

                            <p class="text-muted mb-3" style="font-size: 0.9rem;">
                                Souhaitez-vous accorder à vos salariés des dispositifs complémentaires ?
                                <br><small>Un chargé d'affaires reviendra vers vous pour en discuter.</small>
                            </p>

                            <div class="row mb-3">
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="wants_additional_services" id="serviceYes" value="1">
                                        <label class="radio-card" for="serviceYes">
                                            <span class="radio-indicator"></span>
                                            <span class="radio-label">Oui, je suis intéressé(e)</span>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="wants_additional_services" id="serviceNo" value="0" checked>
                                        <label class="radio-card" for="serviceNo">
                                            <span class="radio-indicator"></span>
                                            <span class="radio-label">Non, pas pour l'instant</span>
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="mb-0">
                                <label class="form-label">Précisions ou commentaires</label>
                                <textarea class="form-control" name="additional_services_details" rows="3" placeholder="Décrivez vos besoins éventuels..."></textarea>
                            </div>
                        </div>

                        <!-- Footer -->
                        <div class="form-footer">
                            <span class="required-note"><span style="color: #dc3545;" class="required">*</span> Champs obligatoires</span>
                            <button type="submit" class="btn btn-ca" id="submitBtn">
                                <span class="btn-text">
                                    Valider l'enrôlement
                                    <i class="bi bi-arrow-right"></i>
                                </span>
                                <span class="btn-loading" style="display: none;">
                                    <span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>
                                    Envoi en cours...
                                </span>
                            </button>
                        </div>

                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="assets/js/validator.js"></script>


</body>
</html>