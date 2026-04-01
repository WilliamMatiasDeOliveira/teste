// ===============================
// FUNÇÕES DE MÁSCARA
// ===============================
function mascaraNome(valor) {
    return valor
        .replace(/[^A-Za-zÀ-ÖØ-öø-ÿ\s]/g, "") // aceita letras acentuadas
        .replace(/\s{2,}/g, " "); // evita múltiplos espaços
}

function mascaraCPF(valor) {
    return valor
        .replace(/\D/g, "")
        .slice(0, 11)
        .replace(/(\d{3})(\d)/, "$1.$2")
        .replace(/(\d{3})(\d)/, "$1.$2")
        .replace(/(\d{3})(\d{1,2})$/, "$1-$2");
}

function mascaraCEP(valor) {
    return valor
        .replace(/\D/g, "")
        .slice(0, 8)
        .replace(/^(\d{5})(\d)/, "$1-$2");
}

function mascaraRG(valor) {
    return valor
        .replace(/\D/g, "")
        .slice(0, 9)
        .replace(/(\d{2})(\d)/, "$1.$2")
        .replace(/(\d{3})(\d)/, "$1.$2")
        .replace(/(\d{3})(\d)$/, "$1-$2");
}

function onlyNumbers(valor = "") {
    return valor.replace(/\D/g, "");
}

// Valida CPF (padrão módulo 11)
function validarCPF(cpf) {
    if (!cpf) return false;
    cpf = String(cpf).replace(/\D/g, "");
    if (cpf.length !== 11) return false;
    if (/^(\d)\1{10}$/.test(cpf)) return false; // todos iguais

    // primeiro dígito verificador
    let soma = 0;
    for (let i = 0; i < 9; i++) soma += parseInt(cpf.charAt(i), 10) * (10 - i);
    let resto = soma % 11;
    let dv1 = resto < 2 ? 0 : 11 - resto;
    if (dv1 !== parseInt(cpf.charAt(9), 10)) return false;

    // segundo dígito verificador
    soma = 0;
    for (let i = 0; i < 10; i++) soma += parseInt(cpf.charAt(i), 10) * (11 - i);
    resto = soma % 11;
    let dv2 = resto < 2 ? 0 : 11 - resto;
    return dv2 === parseInt(cpf.charAt(10), 10);
}

/* Formatar data */
function formatarData(data) {
    if (!data) return "";
    if (data.match(/^\d{4}-\d{2}-\d{2}$/)) return data;

    try {
        const date = new Date(data);
        if (!isNaN(date.getTime())) {
            return date.toISOString().split("T")[0];
        }
    } catch (e) {
        console.warn("Não foi possível formatar data:", data);
    }

    return "";
}

// ===============================
// APLICADOR AUTOMÁTICO
// ===============================
function aplicarMascaraComCursor(input, mascaraFunc) {
    const cursor = input.selectionStart;

    // quantos dígitos existiam antes do cursor
    const digitosAntes = input.value.substring(0, cursor).replace(/\D/g, "").length;

    // aplica máscara
    input.value = mascaraFunc(input.value);

    // encontra nova posição baseada na quantidade de dígitos
    let novaPos = 0;
    let digitosContados = 0;

    while (novaPos < input.value.length && digitosContados < digitosAntes) {
        if (/\d/.test(input.value[novaPos])) {
            digitosContados++;
        }
        novaPos++;
    }

    input.setSelectionRange(novaPos, novaPos);
}

function aplicarMascaras() {
    const mascaras = {
        "mask-cpf": mascaraCPF,
        "mask-cep": mascaraCEP,
        "mask-rg": mascaraRG,
    };

    const filtroInput = {
        "mask-nome": mascaraNome,
        "mask-numbers": onlyNumbers,
    };

    Object.entries(mascaras).forEach(([classe, funcMascara]) => {
        document.querySelectorAll("." + classe).forEach((input) => {
            input.addEventListener("input", function () {
                aplicarMascaraComCursor(this, funcMascara);
            });

            // aplica ao carregar página também
            if (input.value) {
                aplicarMascaraComCursor(input, funcMascara);
            }
        });
    });

    Object.entries(filtroInput).forEach(([classe, funcMascara]) => {
        document.querySelectorAll("." + classe).forEach((input) => {
            input.addEventListener("input", function () {
                input.value = funcMascara(input.value);
            });

            // aplica ao carregar página também
            if (input.value) {
                input.value = funcMascara(input.value);
            }
        });
    });
}

// garante que funcione mesmo se carregar antes do form
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", aplicarMascaras);
} else {
    aplicarMascaras();
}
