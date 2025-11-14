<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Números para contato</title><br>
  
       <style>
  :root {
    /* Cores do Tema Escuro */
    --bg-primary: #121212;         /* Fundo principal escuro */
    --bg-secondary: #1e1e1e;       /* Fundo de cards/cabeçalhos */
    --text-light: #e0e0e0;         /* Texto principal claro */
    --text-muted: #8a8a8a;         /* Texto secundário/sutil */
    --brand-color: #ee0000d2;        /* Cor primária de destaque (roxo) */
    --brand-hover: #b30000;        /* Cor primária ao passar o mouse */
    --danger-color:rgb(255, 0, 0);       /* Cor de perigo/erro/sair */
    --danger-hover: #B00020;
    --border-color:rgb(255, 255, 255);       /* Cor da borda para separação */
    --shadow-light: rgba(75, 64, 64, 0.5); /* Sombra suave */
}

/* Estilos Globais */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

body {
    background-color: var(--bg-primary);
    color: var(--text-light);
    line-height: 1.6;
    padding: 20px;
}

/* Containers e Layout */
.container,
form {
    max-width: 900px;
    margin: 40px auto;
    padding: 30px;
    background-color: var(--bg-secondary);
    border-radius: 12px;
    box-shadow: 0 4px 15px var(--shadow-light);
}
  
  
  
  .info-container {
    margin-top: 20px;
}

.info-box {
    background-color: #242424;
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid var(--brand-color); /* Destaque na borda */
    box-shadow: 0 2px 5px var(--shadow-light);
}

.info-box strong {
    color: #ffffff;
    display: block;
    margin-bottom: 5px;
}



.info-box a {
    float:right;
    font-weight: bold;
    color: var(--danger-color); /* Destacando o número de telefone */
    margin-top: 10px;
}

.search-box {
    text-align: center;
    margin-bottom: 30px;
}

.search-box input {
    max-width: 500px;
    display: inline-block;
}
.support-button {
            position: fixed;
            bottom: 25px;
            right: 25px;
            z-index: 9999; 
            background-color: var(--brand-color);
            color: var(--text-light);
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 50px;
            font-size: 1em;
            font-weight: bold;
            text-transform: uppercase;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.4);
            transition: background-color 0.3s, transform 0.3s, box-shadow 0.3s;
        }

    </style> 

    
</head>
<body>
    <div class="container">
        <h1  align="center" >Informações e Contatos</h1><br>
       <h2 align="center"> <a href='index.php'>Voltar</a></h2>

        <!-- Barra de pesquisa -->
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="Pesquise por informações..." onkeyup="filtrarInformacoes()">
        </div>

        <!-- Lista de informações -->
        <div id="info-container">
            <!-- As informações são inseridas automaticamente aqui -->
        </div>
    </div>

    <script>
        // Lista de informações pré-definidas
        
           const informacoes = [
    { nome: "Polícia Militar", numero: "190", descricao: "Número de emergência da Polícia Militar." },
    { nome: "Polícia Civil", numero: "197", descricao: "Número de emergência da Polícia Civil." },
    { nome: "Bombeiros", numero: "193", descricao: "Número de emergência dos Bombeiros." },
    { nome: "Ambulância", numero: "192", descricao: "Número de emergência para ambulâncias." },
    { nome: "Guarda Municipal", numero: "153", descricao: "Número de emergência da Guarda Municipal." },
    { nome: "Centro de Controle de Enchentes", numero: "0800-123-456", descricao: "Número de emergência para o controle de enchentes." },
    { nome: "Defesa Civil", numero: "199", descricao: "Número de emergência para a Defesa Civil." },
    { nome: "Polícia Rodoviária Federal", numero: "191", descricao: "Número de emergência da Polícia Rodoviária Federal." },
    { nome: "Polícia Rodoviária Estadual", numero: "198", descricao: "Número de emergência da Polícia Rodoviária Estadual." },
    { nome: "Prevenção ao suicidio", numero: "188", descricao: "Número de emergência da para prevenir suicidios." },
    { nome: "Direitos Humanos", numero: "100", descricao: "Número de denúncias de violações de direitos humanos." },
    { nome: "Precavenção de drogas", numero: "132", descricao: "informações sobre os riscos do uso indevido de drogas e seus efeitos no organismo" },
    { nome: "Central de Atendimento à Mulher", numero: "180", descricao: "Número de emergência para denúncias de violência contra a mulher." },
    { nome: "Ouvidoria Nacional de Direitos Humanos", numero: "121", descricao: "Número para orientações e denúncias gerais de direitos humanos." },
    { nome: "Ibama – Linha Verde", numero: "0800 61 8080", descricao: "Número para denúncias de crimes ambientais." },
    { nome: "ANATEL", numero: "1331", descricao: "Número de reclamações sobre serviços de telefonia e internet." },
    { nome: "ANEEL", numero: "167", descricao: "Número de reclamações sobre fornecimento de energia elétrica." },
    { nome: "ANAC", numero: "163", descricao: "Número de reclamações sobre transporte aéreo." },
    { nome: "Ouvidoria do SUS", numero: "136", descricao: "Número de informações e denúncias relacionadas à saúde pública." },
    { nome: "Ministério Público do Trabalho", numero: "0800 702 3838", descricao: "Número de denúncias sobre irregularidades trabalhistas." },
    { nome: "Polícia Federal", numero: "194", descricao: "Número para denúncias e emergências da Polícia Federal." },
    { nome: "Disque Denúncia RJ", numero: "2253-1177", descricao: "Número de denúncias anônimas de crimes no Rio de Janeiro." },
    { nome: "Disque Denúncia SP", numero: "181", descricao: "Número de denúncias anônimas de crimes em São Paulo." },
    { nome: "Disque Denúncia MG", numero: "181", descricao: "Número de denúncias anônimas de crimes em Minas Gerais." },
    { nome: "Disque Denúncia ES", numero: "181", descricao: "Número de denúncias anônimas de crimes no Espírito Santo." },
    { nome: "Disque Denúncia PE", numero: "181", descricao: "Número de denúncias anônimas de crimes em Pernambuco." },
    { nome: "Disque Denúncia AL", numero: "181", descricao: "Número de denúncias anônimas de crimes em Alagoas." },
    { nome: "Disque Denúncia PR", numero: "181", descricao: "Número de denúncias anônimas de crimes no Paraná." },
    { nome: "Disque Denúncia BA", numero: "181", descricao: "Número de denúncias anônimas de crimes na Bahia." },
    { nome: "Disque Denúncia CE", numero: "181", descricao: "Número de denúncias anônimas de crimes no Ceará." },
    { nome: "Disque Denúncia RS", numero: "181", descricao: "Número de denúncias anônimas de crimes no Rio Grande do Sul." },
];

        

        // Função para exibir as informações no div
        function exibirInformacoes(informacoes) {
            const infoContainer = document.getElementById("info-container");
            infoContainer.innerHTML = ""; // Limpa o conteúdo atual

            informacoes.forEach(info => {
                const infoBox = document.createElement("div");
                infoBox.classList.add("info-box");

                infoBox.innerHTML = `
                    <strong>${info.nome}</strong><br>
                    <span>${info.descricao}</span>
                    <a href="tel:${info.numero}" target="_blank">${info.numero}</a>
                `;
                
                infoContainer.appendChild(infoBox);
            });
        }

        // Função de pesquisa
        function filtrarInformacoes() {
            const searchInput = document.getElementById("searchInput").value.toLowerCase();
            const resultadoFiltrado = informacoes.filter(info => 
                info.nome.toLowerCase().includes(searchInput) ||
                info.numero.includes(searchInput) ||
                info.descricao.toLowerCase().includes(searchInput)
            );

            exibirInformacoes(resultadoFiltrado);
        }

        // Inicializa a lista de informações
        exibirInformacoes(informacoes);
    </script>
   <h1 ALIGN="CENTER"><img src="logg.png" width="100" ></h1>
   <a href="mailto:suportenexusalerta@gmail.com?subject=Solicitação de Suporte - Painel Admin" class="support-button">
Suporte
</a>
</body>
</html>
 
