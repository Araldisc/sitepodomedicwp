/* ============================================================ */
/* 🔧 CONFIGURAÇÕES DA UNIDADE LOCAL                            */
/* Altere APENAS este bloco para personalizar cada unidade.     */
/* ============================================================ */

const UNIDADE = {
    nome: "PodoMedic",
    cidade: "Brusque - SC",
    cidadeCurta: "Brusque",
    estado: "SC",
    logoUrl: "img/logo-podomedic.png",
    logoFallback: "img/logo-podomedic.png",
    whatsappNumero: "5547996173805",
    whatsappExibicao: "(47) 99617-3805",
    whatsappMensagem: "Olá, gostaria de agendar uma avaliação gratuita na PodoMedic Brusque!",
    instagramUrl: "https://www.instagram.com/podomedic.brusque/",
    enderecoLinha1: "Rua Mathilde Hoffmann, 45 - Sala 02",
    enderecoLinha2: "Centro 2, Brusque - SC, 88353-120",
    enderecoReferencia: "(Ao lado do Gaúcho Lanches)",
    enderecoResumido: "Rua Mathilde Hoffmann, 45",
    horarios: [
        { dias: "Segunda a Sexta", horas: "09:00 às 19:00", destaque: false, fechado: false },
        { dias: "Sábado", horas: "08:00 às 12:00", destaque: true, fechado: false },
        { dias: "Domingo", horas: "Fechado", destaque: false, fechado: true },
    ],
    fotoClinicaUrl: "img/fachada-clinica.jpg",
    fotoClinicaAlt: "Fachada da Clínica PodoMedic",
    depoimento: {
        texto: "Fui muito bem atendida na Podomedic! Equipe extremamente atenciosa, ambiente limpo e acolhedor. Saí super satisfeita com o resultado e com o cuidado em cada detalhe. Super recomendo!",
        autorNome: "Janaina dos Santos",
        autorInicial: "J",
        autorDescricao: "Cliente Podomedic Brusque",
    },
    textoConvenio: "Temos parceria e somos conveniados com diversos sindicatos da cidade de Brusque para promover descontos aos nossos pacientes associados. Consulte-nos!",
    cnpj: "23.497.844/0001-95",
    anoFooter: "2026",
    franquiaUrl: "https://podomedic.com.br/",
};

UNIDADE.whatsappLink = `https://wa.me/${UNIDADE.whatsappNumero}?text=${encodeURIComponent(UNIDADE.whatsappMensagem)}`;
UNIDADE.whatsappLinkSimples = `https://wa.me/${UNIDADE.whatsappNumero}`;
