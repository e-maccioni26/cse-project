    // -------------------- CONFIG --------------------
    const codes = {
      "DECAT123": {
        logo: "img/Decathlon-Logo.png",
        nom: "Décathlon"
      },
      "FNAC001": {
        logo: "img/Fnac-Logo.png",
        nom: "Fnac"
      },
      "FNAC002":{
        logo: "img/Fnac-Logo.png",
        nom: "Fnac"
      }
      // Ajoutez ici d'autres codes si nécessaire
    };

    // -------------------- INITIALISATION --------------------
    function openModal() {
      // Empêche le scroll en arrière-plan
      document.body.classList.add("modal-open");
      // Affiche la couche semi-transparente
      document.getElementById("modalOverlay").style.display = "flex";
      // Affiche la boîte de dialogue de saisie du code
      document.getElementById("modalContentCode").style.display = "block";
    }

    // -------------------- VALIDATION CODE --------------------
async function validerCode() {
  const input = document.getElementById("privilegeCode");
  const code = input.value.trim().toUpperCase();

  if (!code) {
    alert("Merci de saisir votre code entreprise.");
    return;
  }

  // Anti-bot
  await new Promise((res) => setTimeout(res, 700));

  try {
    const response = await fetch(
      "api/get_company.php?code=" + encodeURIComponent(code),
      {
        method: "GET",
        headers: {
          "Accept": "application/json"
        }
      }
    );

    const data = await response.json();

    if (!response.ok || !data.success) {
      alert(data.message || "Code invalide. Veuillez réessayer.");
      return;
    }

    // Ici on récupère les données dans data.company
    const company = data.company;

    // ---- LOGO ----
    const logo = document.getElementById("partnerLogo");
    logo.src = company.logo_url;       // <-- LA BONNE VARIABLE
    logo.style.display = "block";

    // ---- TITRE ----
    const mainTitle = document.getElementById("main-title");
    mainTitle.innerHTML =
      `Découvrez nos offres exclusives pour les salariés de <strong>${company.company_name}</strong> !`;

    // ---- SOUS TITRE ----
    const mainSubtitle = document.getElementById("main-subtitle");
    mainSubtitle.innerHTML =
      `Au Crédit Agricole Ile-de-France, nous comprenons l'importance de vous offrir des solutions adaptées aux besoins des collaborateurs de ${company.company_name}.`;

    // ---- FERMETURE MODALE ----
    document.getElementById("modalOverlay").style.display = "none";
    document.body.classList.remove("modal-open");

  } catch (err) {
    console.error(err);
    alert("Une erreur est survenue. Merci de réessayer plus tard.");
  }
}
