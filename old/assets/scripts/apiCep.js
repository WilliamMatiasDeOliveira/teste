const estadosPorExtenso = {
    AC: "Acre",
    AL: "Alagoas",
    AP: "Amapá",
    AM: "Amazonas",
    BA: "Bahia",
    CE: "Ceará",
    DF: "Distrito Federal",
    ES: "Espírito Santo",
    GO: "Goiás",
    MA: "Maranhão",
    MT: "Mato Grosso",
    MS: "Mato Grosso do Sul",
    MG: "Minas Gerais",
    PA: "Pará",
    PB: "Paraíba",
    PR: "Paraná",
    PE: "Pernambuco",
    PI: "Piauí",
    RJ: "Rio de Janeiro",
    RN: "Rio Grande do Norte",
    RS: "Rio Grande do Sul",
    RO: "Rondônia",
    RR: "Roraima",
    SC: "Santa Catarina",
    SP: "São Paulo",
    SE: "Sergipe",
    TO: "Tocantins",
};

document.addEventListener("DOMContentLoaded", function () {
    const cepInput = document.getElementById("cep");
    const ruaInput = document.getElementById("rua");
    const bairroInput = document.getElementById("bairro");
    const cidadeInput = document.getElementById("cidade");
    const estadoInput = document.getElementById("estado");
    const cep_empresa = document.getElementById("cep_empresa");
    const rua_empresa = document.getElementById("rua_empresa");
    const cidade_empresa = document.getElementById("cidade_empresa");

    // Função para buscar e preencher os dados do CEP
    cepInput.addEventListener("blur", function () {
        const cep = this.value.replace(/\D/g, "");

        if (cep.length !== 8) {
            return;
        }

        const xhr = new XMLHttpRequest();
        xhr.onreadystatechange = function () {
            if (xhr.readyState === XMLHttpRequest.DONE) {
                if (xhr.status === 200) {
                    const endereco = JSON.parse(xhr.responseText);

                    if (!endereco.erro) {
                        ruaInput.value = endereco.logradouro || "";
                        bairroInput.value = endereco.bairro || "";
                        cidadeInput.value = endereco.localidade || "";
                        estadoInput.value = estadosPorExtenso[endereco.uf] || "";
                    } else {
                        // Se não encontrar o endereço, limpa os campos
                        ruaInput.value = "";
                        bairroInput.value = "";
                        cidadeInput.value = "";
                        estadoInput.value = "";
                    }
                } else {
                    alert("Erro ao buscar CEP.");
                }
            }
        };
        xhr.open("GET", `https://viacep.com.br/ws/${cep}/json/`);
        xhr.send();
    });

        cep_empresa.addEventListener("blur", function () {
        const cep_empresa = this.value.replace(/\D/g, "");

        if (cep_empresa.length !== 8) {
            return;
        }

        const xhr_empresa = new XMLHttpRequest();
        xhr_empresa.onreadystatechange = function () {
            if (xhr_empresa.readyState === XMLHttpRequest.DONE) {
                if (xhr_empresa.status === 200) {
                    const endereco_empresa = JSON.parse(xhr_empresa.responseText);

                    if (!endereco_empresa.erro) {
                        rua_empresa.value = endereco_empresa.logradouro || "";
                        cidade_empresa.value = endereco_empresa.localidade || "";
                    } else {
                        // Se não encontrar o endereço, limpa os campos
                        rua_empresa.value = "";
                        cidade_empresa.value = "";
                    }
                } else {
                    alert("Erro ao buscar CEP.");
                }
            }
        };
        xhr_empresa.open("GET", `https://viacep.com.br/ws/${cep_empresa}/json/`);
        xhr_empresa.send();
    });
});
