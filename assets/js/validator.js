document.addEventListener("DOMContentLoaded", () => {

    const fields = [
        {
            id: "company_name",
            regex: /^.{2,}$/,
            required: true
        },
        {
            id: "postalCode",
            regex: /^[0-9]{5}$/,
            required: true
        },
        {
            id: "city",
            regex: /^[A-Za-zÀ-ÖØ-öø-ÿ -]{2,}$/,
            required: true
        },
        {
            id: "siret",
            regex: /^[0-9]{14}$/,
            required: false
        },
        {
            id: "contact_lastname",
            regex: /^[A-Za-zÀ-ÖØ-öø-ÿ -]{2,}$/,
            required: true
        },
        {
            id: "contact_firstname",
            regex: /^[A-Za-zÀ-ÖØ-öø-ÿ -]{2,}$/,
            required: true
        },
        {
            id: "contact_phone",
            regex: /^(0[1-9])[0-9]{8}$/,
            required: true
        }
    ];

    function validateField(field, input) {
        const value = input.value.trim();

        if (!value && !field.required) {
            input.classList.remove("is-invalid");
            return true;
        }

        if (!value && field.required) {
            input.classList.add("is-invalid");
            return false;
        }

        if (!field.regex.test(value)) {
            input.classList.add("is-invalid");
            animateError(input);
            return false;
        }

        input.classList.remove("is-invalid");
        return true;
    }

    fields.forEach(field => {
        const input = document.getElementById(field.id);
        if (!input) return;

        input.addEventListener("input", () => validateField(field, input));
    });

    // Validation globale à la soumission
    const form = document.querySelector("form");
    form.addEventListener("submit", (e) => {
        let valid = true;

        fields.forEach(field => {
            const input = document.getElementById(field.id);
            if (!input) return;
            if (!validateField(field, input)) valid = false;
        });

        if (!valid) {
            e.preventDefault();
            window.scrollTo({ top: 0, behavior: "smooth" });
        }
    });
});

// Animation shake
function animateError(input) {
    input.classList.add("shake");
    setTimeout(() => input.classList.remove("shake"), 300);
}
