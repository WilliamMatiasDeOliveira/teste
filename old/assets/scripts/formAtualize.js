/* =============================================================================================================
  VALIDAÇÕES FORM
=======================================================*/
document.addEventListener("DOMContentLoaded", function () {
    const form = document.querySelector("form");
    const cpfInput = document.getElementById("cpf");
    const cepInput = document.querySelectorAll(".cep");
    const maskCPF = document.querySelectorAll(".mask-cpf");
    const maskCEP = document.querySelectorAll(".mask-cep");
    const maskRG = document.querySelectorAll(".mask-rg");

    // CPF (blur)
    document.querySelectorAll(".mask-cpf").forEach((input) => {
        input.addEventListener("blur", function () {
            const cleaned = this.value.replace(/\D/g, "");

            if (cleaned.length !== 11 || !validarCPF(cleaned)) {
                this.value = "";
                mostrarErro(this, "CPF inválido.");
            } else {
                limparErro(this);
            }
        });
    });

    // CEP (blur)
    cepInput.forEach((input) => {
        input.addEventListener("blur", function () {
            const cleaned = this.value.replace(/\D/g, "");
            if (cleaned.length !== 8) {
                this.value = "";
                mostrarErro(this, "CEP inválido.");
            } else {
                limparErro(this);
            }
        });
    });

    /* ==========================
    CHAMA TODAS AS MASCARAS NO LOAD
    ============================= */

    maskCPF.forEach((input) => {
        if (input.value) {
            input.value = mascaraCPF(input.value);
        }
    });
    maskCEP.forEach((input) => {
        if (input.value) {
            input.value = mascaraCEP(input.value);
        }
    });
    maskRG.forEach((input) => {
        if (input.value) {
            input.value = mascaraRG(input.value);
        }
    });

    /* ==========================
       SUBMIT
    ========================== */
    form?.addEventListener("submit", function (e) {
        let isValid = true;

        form.querySelectorAll(".is-invalid").forEach((el) => el.classList.remove("is-invalid"));

        form.querySelectorAll("[required]").forEach((field) => {
            if (!field.value.trim()) {
                mostrarErro(field, "Este campo é obrigatório.");
                isValid = false;
            }
        });

        // CPF titular
        if (cpfInput?.value) {
            const cleaned = cpfInput.value.replace(/\D/g, "");
            if (!validarCPF(cleaned)) {
                mostrarErro(cpfInput, "CPF inválido.");
                isValid = false;
            }
        }

        if (!isValid) {
            e.preventDefault();
            form.querySelector(".is-invalid")?.scrollIntoView({ behavior: "smooth", block: "center" });
        }
    });
});

/* =======================================================
  ERROS PERSONALIZADOS
  =======================================================*/
function mostrarErro(input, msg) {
    // Modificado para procurar primeiro pelo col-md-6 ou container mais próximo
    const parent = input.closest(".col-md-6") || input.closest(".mb-3") || input.parentElement;
    const feedback = parent.querySelector(".invalid-feedback");

    if (feedback) {
        input.classList.add("is-invalid");
        feedback.querySelector(".msg").textContent = msg;
        feedback.style.display = "flex";
    }
}

function limparErro(input) {
    const parent = input.closest(".col-md-6") || input.closest(".mb-3") || input.parentElement;
    const feedback = parent.querySelector(".invalid-feedback");

    if (feedback) {
        input.classList.remove("is-invalid");
        feedback.style.display = "none";
        feedback.querySelector(".msg").textContent = "";
    }
}
