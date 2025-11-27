<?php
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
    rel="stylesheet"
    integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
    crossorigin="anonymous"
  />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/mobile.css" />
  <link rel="stylesheet" href="css/tablette.css">
  <link
    rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
  />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link
    href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
    rel="stylesheet"
  />
  <title>Les avantages Crédit Agricole d'Ile-de-France</title>
</head>
<body onload="openModal()">
  <header class="m-bottom-header">
    <div style="background-color: #F4F9F3;" class="grid-header position-relative">
      <!-- Colonne de gauche : image + logo CA -->
      <div class="position-relative header-img-container">
        <img
          class="header-image"
          src="img/famille.jpg"
          alt="famille"
          style="width: 100%; height: auto;"
        />
        <!-- Logo Crédit Agricole en position absolue -->
        <img
          class="logo"
          src="img/logo.png"
          alt="Logo Crédit-Agricole"
        />

        <div class="span-icones">
          <div class="span-styles" style="transform: rotate(356deg);">
            <img src="img/icones/card-green.svg" alt="icone-carte">
            <span>15€ offerts</span>
          </div>
          <div class="span-styles" style="transform: rotate(2deg);">
            <img src="img/icones/card-blue.svg" alt="icone-carte">
            <span>Carte offerte</span>
          </div>
        </div>
        <div class="bienvenue-span" style="transform: rotate(1deg);">
          <div class="span-styles">
            <img src="img/icones/bienvenue-blue.svg" alt="icone-carte">
            <span>Offre de bienvenue<sup>(1)</sup></span>
          </div>
        </div>
      </div>

      <!-- Colonne de droite : titre + texte -->
      <div class="d-flex justify-content-center flex-column pm">
        <h1 id="main-title" class="fw-bold h1">
          Découvrez nos offres exclusives <br>
        </h1>
        <p id="main-subtitle" class="p-header">
          Au Crédit Agricole Ile-de-France, nous comprenons l'importance de vous offrir des solutions adaptées à vos besoins. C'est pourquoi nous avons développé une gamme d'offres spécialement conçues pour vous. Profitez de nombreux avantages pour faciliter votre quotidien, optimiser votre patrimoine et protéger ce qui compte le plus pour vous.
        </p>
        <div>
          <button class="btn btn-primary mb-2">
            <a class="text-decoration-none text-white" href="#">Être rappelé(e)</a>
          </button>
        </div>
      </div>

      <!-- Logo Partenaire (caché par défaut) -->
      <img
        id="partnerLogo"
        src=""
        alt="Logo partenaire"
        style="
          display:none;
          position:absolute;
          top: 20px;
          right: 20px;
          width: 140px;
          height: auto;
          z-index: 10;
        "
      />
    </div>
  </header>

  <section class="m-bottom">
    <h2 class="text-center fw-bold">Votre banque au quotidien</h2>
    <p class="text-center fw-bold">*Exonération des frais de retrait et de paiement à l'étranger sur toutes les cartes rattachées aux formules</p>
    <div class="container mt-5">
      <div class="grid">
        <!-- Colonne de gauche -->
        <div class="card-left-container">
          <div>
            <img
              class="size-img"
              src="img/bienvenue.jpg"
              alt="Illustration Offre de bienvenue"
            />
          </div>
          <div class="card-content">
            <div class="d-flex align-items-center gap-2">
              <img class="mb-3" src="img/icones/bienvenue.svg" alt="Icône-bienvenue" />
              <h3 id="title-card" class="mb-4">Offre de bienvenue<sup>(1)</sup></h3>
            </div>
            <p>
              Bénéficiez de 3 mois offerts sur la cotisation des formules de banque au
              quotidien (Essentiel, Premium, Prestige). Ces formules incluent des
              services bancaires essentiels tels que la gestion de compte, les virements,
              les prélèvements automatiques et bien plus encore, pour vous simplifier la
              vie.
            </p>
          </div>
        </div>
        <!-- Colonne de droite -->
        <div class="card-right-container">
          <div class="card-right-content-grid">
            <!-- Carte 1 -->
            <div class="card-right-content">
              <!-- image-wrapper pour forcer l'image à occuper tout l'espace vertical -->
              <div class="image-wrapper">
                <img class="display" src="img/card-gold.png" alt="Carte Premium offerte" />
                <img class="display-img" src="img/carte-gold-mobile.png" alt="Carte Premium offerte" />
              </div>
              <div class="content-card">
                <img class="mb-3" src="img/icones/carte.svg" alt="Icône carte" />
                <h3 id="title-card">Carte Premium offerte<sup>(2)</sup></h3>
                <p class="card-p">
                  Pour votre conjoint sur les formules Premium et Prestige. La Carte
                  Premium offre des avantages exclusifs comme des assurances voyages, des
                  plafonds de paiement et de retrait élevés, ainsi que des services de
                  conciergerie.
                </p>
              </div>
            </div>
            <!-- Carte 2 -->
            <div class="card-right-content">
              <div class="image-wrapper">
                <img class="display" src="img/card-mozaic.png" alt="Carte Mozaic offerte" />
                <img class="display-img" src="img/carte-mozaic-mobile.png" alt="Carte Mozaic offerte" />
              </div>
              <div class="content-card">
                <img class="mb-3" src="img/icones/carte.svg" alt="Icône carte" />
                <h3 id="title-card">Carte Mozaic offerte<sup>(3)</sup></h3>
                <p class="card-p">
                  Pour tous les enfants âgés de 12 à 17 ans. La Carte Mozaic est une carte
                  bancaire spécialement conçue pour les jeunes, leur permettant de gérer
                  leur argent de poche en toute sécurité et d'apprendre à gérer un budget.
                </p>
              </div>
            </div>
            <!-- Carte 3 -->
            <div class="card-right-content">
              <div class="image-wrapper">
                <img class="display" src="img/15€-offerts.png" alt="15€ offerts" />
                <img class="display-img" src="img/15€-offerts-mobile.png" alt="15€ offerts" />
              </div>
              <div class="content-card">
                <img class="mb-3" src="img/icones/euro.svg" alt="Icône euro" />
                <h3 id="title-card">
                  15 € offerts pour l'ouverture du premier compte épargne de votre enfant<sup>(4)</sup>
                </h3>
                <p class="card-p">
                  Que ce soit un Livret A ou un PEL, profitez de 15 € offerts pour aider
                  votre enfant à bien démarrer dans la gestion de son épargne.
                </p>
              </div>
            </div>
            <!-- Carte 4 -->
            <div class="card-right-content">
              <div class="image-wrapper">
                <img class="display" src="img/un-conseiller.png" alt="Conseiller dédié" />
                <img class="display-img" src="img/conseiller-mobile.png" alt="Conseiller dédié" />
              </div>
              <div class="content-card">
                <img class="mb-3" src="img/icones/casque.svg" alt="Icône casque" />
                <h3 id="title-card">
                  Un conseiller dédié pour un accompagnement personnalisé
                </h3>
                <p class="card-p">
                  Un conseiller vous accompagne dans toutes vos démarches bancaires, vous
                  offrant des conseils sur mesure et un suivi régulier pour répondre à vos
                  besoins spécifiques.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div class="text-center mt-5">
      <button class="btn btn-primary">
        <a class="text-decoration-none text-white" href="#">Être rappelé(e)</a>
      </button>
    </div>
  </section>

  <section class="container m-bottom">
    <div class="grid-section2">
      <div class="d-flex justify-content-center tab">
        <img
          class="img-section2"
          src="img/homme.jpg"
          alt="Étude patrimoniale"
        />
      </div>
      <div class="d-flex justify-content-center flex-column">
        <h3 id="h3-section2" style="margin-bottom: 25px;">
          Optimiser et développer <br />
          son patrimoine
        </h3>
        <h4 id="h4-section2" style="margin-bottom: 25px;">Étude patrimoniale offerte<sup>(5)</sup></h4>
        <p>
          Recevez une analyse personnalisée de votre situation financière et patrimoniale.
          Cette étude vous aide à mieux comprendre vos actifs, vos revenus et vos
          dépenses. Elle permet d’élaborer une stratégie pour optimiser votre patrimoine,
          que ce soit pour préparer votre retraite, investir dans l'immobilier ou
          planifier la transmission de votre patrimoine.
        </p>
        <div>
          <button class="btn btn-primary">
            <a class="text-decoration-none text-white" href="#">Être rappelé(e)</a>
          </button>
        </div>
      </div>
    </div>
  </section>

  <section class="section3 m-bottom mt-5">
    <div class="container">
      <div class="grid-section2">
        <div class=" m-top-header">
          <img
            class="d-none img-mobile-none"
            src="img/personnes.jpg"
            alt="Protection"
          />
          <h3 id="h3-section2" class="mb-4">Se protéger des aléas de la vie</h3>
          <div class="mt-4">
            <div class="d-flex align-items-center mb-3 gap-3">
              <img src="img/icones/check.svg" alt="icone-check">
              <h4 id="h4" class="fw-bold">2 mois remboursés sur nos assurances<sup>(6)</sup></h4>
            </div>
            <p>Profitez de 2 mois remboursés pour toute souscription de contrat d’assurance Habitation, Auto, 2 roues, Santé et Assurance accidents de la vie. Ces assurances vous offrent une protection complète en cas d’imprévu, que ce soit pour votre domicile, votre véhicule, votre santé ou votre famille.
            </p>
          </div>
          <div class="mt-4">
            <div class="d-flex align-items-center mb-3 gap-3">
              <img src="img/icones/check-blue.svg" alt="icone-check">
              <h4 id="h4" class="fw-bold">Offre Spéciale Assurance Habitation Jeune</h4>
            </div>
            <p>Protégez le logement de votre enfant pour seulement 6€ par mois ! Un tarif unique avec des garanties exclusives.</p>
          </div>
        </div>
        <div class="img-section3 d-flex justify-content-center none-mobile">
          <img
            class="img-fluid rounded-4"
            src="img/personnes.jpg"
            alt="Protection"
          />
        </div>
      </div>
    </div>
  </section>

  <div class="container my-5 d-flex gap-5 m-bottom mobile-flex">
    <div class="row card-custom">
      <div class="col-md-6 card-right p-4 d-flex flex-column justify-content-between">
        <img 
          src="img/icones/home_work.svg" 
          alt="Icône crédit" 
          class="icon"
        />
        <h3 class="fw-semibold">
          Pôle Expertise <br>Crédit Conso
        </h3>
      </div>
      <div class="col-md-6 card-left bg-white text-dark p-4 d-flex align-items-center">
        <p class="mb-0">
          Bénéficiez de taux avantageux pour vos besoins de financement. 
          Le crédit à la consommation peut être utilisé pour financer divers 
          projets personnels comme l’achat d’une voiture, des travaux de rénovation, 
          des voyages ou encore des équipements électroménagers.<sup>(8)</sup>
        </p>
      </div>
    </div>

  
    <!-- Deuxième "card" -->
    <div class="row card-custom">
      <div style="background-color: #004652;" class="col-md-6 card-right p-4 d-flex flex-column justify-content-between">
        <img 
          src="img/icones/account_balance.svg" 
          alt="Icône maison" 
          class="icon"
        />
        <h3 class="fw-semibold">
          Pôle expertise <br>E-immo Crédit <br>habitat
        </h3>
      </div>
      <div class="col-md-6 card-left bg-white text-dark p-4 d-flex align-items-center">
        <p class="mb-0">
          Accédez à des taux préférentiels pour vos projets immobiliers 
          et à un suivi personnalisé. Que vous souhaitiez acheter votre maison, 
          rénover, investir dans un bien locatif ou négocier votre prêt immobilier, 
          nos experts sont là pour vous accompagner dans votre projet.<sup>(7)</sup>
        </p>
      </div>
    </div>
  </div>

  <div class="background-green d-flex justify-content-center flex-column text-center m-bottom">
    <h2 class="text-white fw-bold">Nous sommes là pour vous accompagner<br> à chaque étape de votre vie.</h2>
    <p class="text-white"> Rejoignez-nous et découvrez tous les avantages que nous vous réservons !</p>
      <a class="text-white fw-bold fs-5" href="#">Être rappelé(e) 
        <i class="bi bi-arrow-right"></i>
      </a>
  </div>

  <!-- <div class="container m-bottom">
    <h2 class="fw-bold text-center mb-5 br">Des outils à votre<br id="br"> disposition</h2>
    <div class="last-bloc gap-5">
      <div>
        <div class="bloc-icone-text gap-3 mb-3">
          <img src="img/icones/web.svg" alt="icone-web">
          <h4>Site intranet CSE</h4>
        </div>
        <div>
          <p>Les CSE peuvent insérer un lien sur leur site intranet présentant toutes les offres. Cela permet aux salariés d'accéder facilement à toutes les informations et avantages proposés par le Crédit Agricole.</p>
        </div>
      </div>

      <div>
        <div class="bloc-icone-text gap-3 mb-3">
          <img src="img/icones/qrcode.svg" alt="icone-qrcode">
          <h4>QR code</h4>
        </div>
        <div>
          <p>À utiliser lors des animations dans les locaux de l'entreprise. Les salariés peuvent scanner le QR code pour découvrir instantanément les offres et avantages qui leur sont réservés.</p>
        </div>
      </div>

      <div>
        <div class="bloc-icone-text gap-3 mb-3">
          <img src="img/icones/kit.svg" alt="icone-kit">
          <h4>Kit conquête</h4>
        </div>
        <div>
          <p>Kakemonos, affiches et supports disponibles pour promouvoir nos offres. Ces outils de communication sont à disposition pour aider les entreprises à informer leurs salariés des avantages exclusifs offerts par le Crédit Agricole.</p>
        </div>
      </div>
    </div>
  </div> -->

  <!-- Modale : demande du code partenaire -->
  <div id="modalOverlay" class="modal-overlay">
    <div id="modalContentCode" class="modal-content d-flex align-items-center">
      <img src="img/icones/lock.svg" alt="lock" style="width:40px; margin-bottom:1rem;">
      <h2>Code privilège</h2>
      <p>Pour accéder aux offres exclusives du Crédit Agricole Ile-de-France, rentrez votre code entreprise :</p>
      <input type="text" id="privilegeCode" placeholder="ex : DECAT123" autofocus />
      <button onclick="validerCode()">Débloquer</button>
    </div>
  </div>

  <section id="mentions">
    <p class="mentions-p">
      (1) Offre de bienvenue : Offre valable du 17/05/2023 au 31/12/2025. Offre réservée à tous nos
      nouveaux clients (personne morale ou physique). Les trois premiers mois de cotisation de la formule
      bancaire sont offerts à l'ouverture d’un compte bancaire avec la souscription au choix d’une formule
      Essentiel, Premium, Prestige ou Eko
      <br><br>
      (2)Carte Premium offerte : Une carte classique (Visa ou Mastercard) ou une carte haut de gamme (Visa
      Premier ou Mastercard Gold) offerte pour votre conjoint.e (marié.e, pacsé.e ou en concubinage)
      <br><br>
      (3) Carte Mozaïc :  Carte délivrée après étude préalable et sous réserve d’acceptation de votre demande
      par la Caisse régionale. Le titulaire doit être âgé de 12 à 17 ans au moment de la souscription de la
      carte. La carte Mozaïc Black à autorisation automatique peut être refusée par certains commerçants
      ou pour certaines opérations. Les opérations par carte sont possibles dans la limite du solde disponible
      sauf incident exceptionnel lié au contrôle du solde.
      <br><br>
      (4) Taux nominal annuel brut du LIVRET A = 2,4% fixé par les pouvoirs publics, en vigueur depuis le
      01/02/2025, susceptible de variations. Une même personne physique, ne peut être titulaire que d’un
      seul LIVRET A ou compte spécial sur livret du Crédit Mutuel (Livret Bleu), tous établissements bancaires
      confondus. Les fonds déposés sur le LIVRET A sont protégés par la garantie de l’État opérée par le
      Fonds de Garantie des Dépôts et de Résolution : www.garantiedesdepots.fr. Plafond fixé par les
      pouvoirs publics depuis le 01/10/2012 = 22.950 € et susceptible de variations Les intérêts générés
      chaque année continuent à s'ajouter, sans limite, tant que le livret reste ouvert. Le LIVRET A n’est pas
      transférable dans un autre établissement bancaire.
      <br><br>
      Réservé aux personnes physiques. Le souscripteur ne peut détenir qu’un seul PEL tout établissement
      bancaire confondu. En cas de détention d’un CEL, le PEL doit être souscrit auprès du même
      établissement bancaire. Montant des versements réguliers minimums obligatoires : 45 € par mois, 135
      € par trimestre ou 270 € par semestre soit par an 540 €. Plafond des versements : 61.200 €. Durée
      minimum du placement pour l’obtention de la totalité des avantages liés au PEL : 4 ans possibilité de
      prorogation de 10 ans. Les retraits partiels d’un PEL sont impossibles. Tout retrait total entraîne la
      clôture du PEL. Le versement de la prime d’Etat est subordonné à la réalisation d’un prêt d’un montant
      supérieur à 5.000 € destiné à financer l’acquisition, la construction ou des travaux sur la résidence
      principale. 
      <br><br>
      (5) Offre soumise à conditions, dans les limites et modalités prévues pour le contrat, selon la
      réglementation en vigueur. Tout investissement comporte des risques. Pour vérifier l’adéquation d’un
      produit avec votre situation personnelle et vos objectifs de placement, renseignez-vous-auprès de votre
      conseiller
      <br><br>
      (6) Le contrat d'assurance est assuré par PACIFICA, filiale d'assurance dommages de Crédit Agricole
      Assurances. PACIFICA, S.A. au capital entièrement libéré de 281 415 225 €, entreprise régie par le code
      des assurances - Siège social : 8/10, Boulevard de Vaugirard 75724 Paris Cedex 15 - 352 358 865 RCS
      Paris. Evénements garantis et conditions indiqués au contrat. L’adhésion à l’assurance est
      subordonnée à l’acceptation de l’assureur. Ce contrat sont est distribué par votre Caisse Régionale de
      Crédit Agricole, immatriculée auprès de l'ORIAS en qualité de courtier. Offre réservée aux clients
      personnes physiques de la Caisse Régionale disposant d'un crédit automobile au Crédit Agricole,
      valable pour toute souscription d'un contrat d'assurance Automobile PACIFICA (hors assurance
      Automobile pour un véhicule à usage professionnel), Accidents de la Vie, Habitation, 2 roues ou Santé.
      Le montant des deux mensualités de cotisation sera remboursé par le crédit du compte support du
      paiement des cotisations d'assurance de l'assuré, 94 jours après la date de prise d'effet de ce contrat,
      à la condition que le contrat soit toujours en vigueur.
      <br><br>
      (7) Sous réserve de l’acceptation de votre dossier par l’assureur l’assurance emprunteur à hauteur de
      100 % du capital emprunté proposée par le Crédit Agricole Ile de France et assurée par PREDICA,
      Compagnie d'assurances de personnes, filiale de Crédit Agricole SA. SA au capital de 997 087 050 €
      entièrement libéré. 334 028 123 RCS Paris Siège social 50-56 rue de la Procession 75015 Paris.
      Entreprises régies par le Code des assurances. Les événements garantis et les conditions figurent au
      contrat.
      Le recours au crédit immobilier suppose l’acceptation de votre dossier par la banque et dépend de
      votre capacité de remboursement.
      <br><br>
      L’emprunteur dispose d’un délai légal de réflexion de 10 jours pour accepter l’offre de prêt Habitat.
      La vente est subordonnée à l’obtention du prêt. Si celui-ci n’est pas obtenu, le vendeur doit lui
      rembourser la totalité des sommes versées.
      Caisse Régionale de Crédit Agricole Mutuel de Paris et d'Ile-de-France. Société coopérative à capital
      variable. Etablissement de crédit. Société de courtage d'assurances. 26 quai de la Rapée 75 012
      PARIS.N° 775.665.615 RCS PARIS. Immatriculée au Registre des Intermédiaires en Assurance sous le
      numéro 07 008 015.
      <br></br>
      Le recours au crédit à la consommation suppose l’acceptation de votre dossier par la banque, prêteur,
      et dépend de la situation personnelle et de la capacité de remboursement de l’emprunteur. Vous
      disposez d’un délai de 14 jours à compter du jour de l’acceptation de l’offre. Vous pouvez vous
      opposer sans frais à l’utilisation de vos données personnelles à des fins de prospection commerciale,
      en écrivant à : Caisse Régionale de Crédit Agricole Mutuel de Paris et d’Ile-de-France, 26 quai de la
      Râpée, 75012, Paris»
    </p>
  </section>

  <script
    src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"
  ></script>
  <script src="js/script.js"></script>

  <script type = "text/javascript">
    tc_vars = {};
    tc_vars.page_nom = "kit_conquete_cse";
    tc_vars.environnement_id_CR = "88200";
    tc_vars.site_origine = "npc";
    tc_vars.environnement_technique_du_site = "Production";
    tc_vars.utilisateur_code_origine = "1";
  </script>
 
    <script src="https://cdn.tagcommander.com/3315/tc_PortailClientCreditAgricole_3.js"></script>
</body>
</html>
