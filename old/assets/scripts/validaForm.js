document.addEventListener("DOMContentLoaded", function () {
    const nome = document.getElementById("nome");
    const assunto = document.getElementById("assunto");
    const mensagem = document.getElementById("mensagem");
    const denuncia = document.getElementById("denuncia");
    const cpfInput = document.getElementById("cpf");
    const cnpjInput = document.getElementById("cnpj");
    const telefoneInputs = document.querySelectorAll(".celular");
    const cepInput = document.querySelectorAll(".cep");
    const cep_empresaInput = document.getElementById("cep_empresa");
    const form = document.querySelector("form");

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

    const camposInteragidos = new Set();

    /*  
=======================================================
  VALIDA CONTADORES
======================================================= 
  */
    ["nome", "email", "assunto", "mensagem", "denuncia"].forEach(function (id) {
        const input = document.getElementById(id);
        if (!input) return;

        input.addEventListener("input", function () {
            camposInteragidos.add(id);
        });

        input.addEventListener("blur", function () {
            camposInteragidos.add(id);
            const valor = input.value.trim();

            if (!valor) {
                mostrarErro(input, "Campo obrigatório.");
            } else {
                limparErro(input);
            }
        });
    });

    // Tamanhos máximos personalizados
    const limites = {
        nome: { min: 3, max: 50 },
        assunto: 30,
        mensagem: 200,
        denuncia: 1000,
    };

    // Atualiza contadores de caracteres
    Object.keys(limites).forEach((id) => {
        const campo = document.getElementById(id);
        const contador = document.querySelector(`.charCounter[data-for="${id}"]`);
        if (!campo || !contador) return;

        function atualizarContador() {
            const max = limites[id];
            const atual = campo.value.length;
            contador.textContent = `${atual}/${max}`;
            contador.style.color = atual >= max ? "var(--counter-danger)" : atual >= max - 10 ? "var(--counter-warning)" : "var(--counter-normal)";
        }

        campo.addEventListener("input", atualizarContador);
        campo.addEventListener("paste", () => setTimeout(atualizarContador, 10));
        atualizarContador(); // Inicial
    });

    if (nome) {
        nome.addEventListener("blur", function () {
            const valor = this.value.trim();
            const len = valor.length;
            if (len < 3 || len > 50) {
                mostrarErro(this, "Nome deve ter entre 3 e 50 caracteres.");
            } else {
                limparErro(this);
            }
        });
    }

    if (assunto) {
        assunto.addEventListener("blur", function () {
            const len = this.value.trim().length;
            if (len < 3 || len > 30) {
                mostrarErro(this, "Assunto deve ter entre 3 e 30 caracteres.");
            } else {
                limparErro(this);
            }
        });
    }

    if (mensagem) {
        mensagem.addEventListener("blur", function () {
            const len = this.value.trim().length;
            if (len < 10 || len > 200) {
                mostrarErro(this, "Mensagem deve ter entre 10 e 200 caracteres.");
            } else {
                limparErro(this);
            }
        });
    }
    if (denuncia) {
        denuncia.addEventListener("blur", function () {
            const len = this.value.trim().length;
            if (len < 10 || len > 200) {
                mostrarErro(this, "Denúncia deve ter entre 10 e 200 caracteres.");
            } else {
                limparErro(this);
            }
        });
    }

    /* 
=======================================================
  VALIDA CPF
=======================================================
*/
    cpfInput?.addEventListener("input", function () {
        this.value = this.value
            .replace(/\D/g, "")
            .slice(0, 11)
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d)/, "$1.$2")
            .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
    });

    cpfInput?.addEventListener("blur", function () {
        const cleaned = this.value.replace(/\D/g, "");
        if (cleaned.length !== 11 || !validarCPF(cleaned)) {
            this.value = "";
            mostrarErro(this, "CPF inválido.");
        } else {
            limparErro(this);
        }
    });

    /*
=======================================================
  VALIDA CNPJ
=======================================================
*/
    cnpjInput?.addEventListener("input", function () {
        this.value = this.value
            .replace(/\D/g, "")
            .slice(0, 14)
            .replace(/^(\d{2})(\d)/, "$1.$2")
            .replace(/^(\d{2})\.(\d{3})(\d)/, "$1.$2.$3")
            .replace(/\.(\d{3})(\d)/, ".$1/$2")
            .replace(/(\d{4})(\d)/, "$1-$2");
    });

    cnpjInput?.addEventListener("blur", function () {
        const cleaned = this.value.replace(/\D/g, "");
        if (cleaned.length !== 14) {
            this.value = "";
            mostrarErro(this, "CNPJ inválido.");
        } else {
            limparErro(this);
        }
    });

    /* 
=======================================================
  VALIDA TELEFONE
=======================================================
*/
    telefoneInputs?.forEach(function (input) {
        input.addEventListener("input", function () {
            this.value = this.value
                .replace(/\D/g, "")
                .slice(0, 11)
                .replace(/^(\d{2})(\d)/, "($1) $2")
                .replace(/(\d{5})(\d)/, "$1-$2");
        });

        input.addEventListener("blur", function () {
            const cleaned = this.value.replace(/\D/g, "");
            if (cleaned.length !== 11) {
                this.value = "";
                mostrarErro(this, "Telefone inválido. Formato (XX) XXXXX-XXXX.");
            } else {
                limparErro(this);
            }
        });
    });

    /* 
=======================================================
  VALIDA CEP
=======================================================
*/
    cepInput?.forEach(function (input) {
        input.addEventListener("input", function () {
            this.value = this.value
                .replace(/\D/g, "")
                .slice(0, 8)
                .replace(/^(\d{5})(\d)/, "$1-$2");
        });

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
    /* 
=======================================================
  VALIDA CPF
=======================================================
*/
    function validarCPF(cpf) {
        if (/^(\d)\1+$/.test(cpf)) return false;

        let soma = 0;
        for (let i = 0; i < 9; i++) soma += parseInt(cpf.charAt(i)) * (10 - i);
        let resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;
        if (resto !== parseInt(cpf.charAt(9))) return false;

        soma = 0;
        for (let i = 0; i < 10; i++) soma += parseInt(cpf.charAt(i)) * (11 - i);
        resto = 11 - (soma % 11);
        if (resto === 10 || resto === 11) resto = 0;
        return resto === parseInt(cpf.charAt(10));
    }

    /* 
=======================================================
  VALIDAÇÃO NO SUBMIT DO FORMULÁRIO
=======================================================
*/
    if (form) {
        form.addEventListener("submit", function (e) {
            let isValid = true;

            //Limpa todos os erros antes de revalidar
            form.querySelectorAll(".is-invalid").forEach((el) => {
                el.classList.remove("is-invalid");
            });

            // 1. Valida campos obrigatórios
            const requiredFields = form.querySelectorAll("[required]");
            requiredFields.forEach(function (field) {
                if (!field.value.trim()) {
                    mostrarErro(field, "Este campo é obrigatório.");
                    isValid = false;
                }
            });

            // 2. Valida limites de caracteres
            const camposComLimite = {
                nome: { min: 3, max: 50 },
                assunto: { min: 3, max: 30 },
                mensagem: { min: 10, max: 200 },
                denuncia: { min: 10, max: 1000 },
            };

            Object.entries(camposComLimite).forEach(([id, limites]) => {
                const campo = document.getElementById(id);
                if (campo && campo.value.trim()) {
                    const len = campo.value.trim().length;
                    if (len < limites.min || len > limites.max) {
                        mostrarErro(campo, `${id.charAt(0).toUpperCase() + id.slice(1)} deve ter entre ${limites.min} e ${limites.max} caracteres.`);
                        isValid = false;
                    }
                }
            });

            // 3. Valida e-mail
            const email = document.getElementById("email");
            if (email && email.value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(email.value.trim())) {
                    mostrarErro(email, "E-mail inválido.");
                    isValid = false;
                }
            }

            // 4. Valida CPF
            if (cpfInput && cpfInput.value) {
                const cleaned = cpfInput.value.replace(/\D/g, "");
                if (cleaned.length !== 11 || !validarCPF(cleaned)) {
                    mostrarErro(cpfInput, "CPF inválido.");
                    isValid = false;
                }
            }

            // 5. Valida CNPJ
            if (cnpjInput && cnpjInput.value) {
                const cleaned = cnpjInput.value.replace(/\D/g, "");
                if (cleaned.length !== 14) {
                    mostrarErro(cnpjInput, "CNPJ inválido.");
                    isValid = false;
                }
            }

            // 6. Valida telefones
            telefoneInputs.forEach(function (input) {
                const cleaned = input.value.replace(/\D/g, "");
                if (input.value && cleaned.length !== 11) {
                    mostrarErro(input, "Telefone inválido. Formato (XX) XXXXX-XXXX.");
                    isValid = false;
                }
            });

            // 7. Valida CEP
            if (cepInput && cepInput.value) {
                const cleaned = cepInput.value.replace(/\D/g, "");
                if (cleaned.length !== 8) {
                    mostrarErro(cepInput, "CEP inválido.");
                    isValid = false;
                }
            }

            // Se inválido, previne o envio e mostra erros
            if (!isValid) {
                e.preventDefault();
                const primeiroErro = form.querySelector(".is-invalid");
                if (primeiroErro) {
                    primeiroErro.scrollIntoView({ behavior: "smooth", block: "center" });
                }
            }
        });
    }
});
