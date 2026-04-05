<?php 
/**
 * Header Component
 */
$pageTitle = isset($pageTitle) ? $pageTitle : "Marcenaria Digital | Móveis Planejados e Sob Medida em São José dos Campos";
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $pageTitle; ?></title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Especialistas em móveis planejados, cozinhas, closets e projetos sob medida de alto padrão em São José dos Campos e Vale do Paraíba. Solicite seu orçamento de marcenaria inteligente.">
    <!-- As palavras erradas estão ocultas nas keywords para captura de busca -->
    <meta name="keywords" content="móveis planejados, marcenaria sob medida, cozinha planejada, reforma de móveis, armário planejado, closet inteligente, marcenaria em são josé dos campos, móveis planejados sjc, moveis planeados, masenaria, mrcenaria, movel planejado, reforma d moveis, closed planejado, armarios sobmedida, cozina planejada">
    <meta name="author" content="Marcenaria Digital">
    <meta name="robots" content="index, follow">
    <meta name="geo.region" content="BR-SP">
    <meta name="geo.placename" content="São José dos Campos">
    
    <!-- Open Graph (WhatsApp, Facebook) -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Marcenaria Digital | Móveis Planejados e Sob Medida">
    <meta property="og:description" content="Projetos sob medida de alto padrão no Vale do Paraíba. Transforme sua casa!">
    <meta property="og:image" content="assets/images/logo (2).svg">
    <meta property="og:locale" content="pt_BR">
    <!-- Google Fonts -->
    <link rel="icon" href="assets/images/icon_64fd5d2e47d1016282ac223107bfbd86.ico" type="image/x-icon">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&family=Outfit:wght@400;600;800&display=swap" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Boxicons for modern icons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<header class="header" id="header">
    <div class="nav-container">
        <a href="#" class="logo">
            <img src="assets/images/logo (2).svg" alt="Marcenaria Digital">
        </a>

        <div class="nav-menu" id="nav-menu">
            <ul class="nav-list">
                <li class="nav-item"><a href="#home" class="nav-link active">Início</a></li>
                <li class="nav-item"><a href="#sobre" class="nav-link">Sobre</a></li>
                <li class="nav-item"><a href="#servicos" class="nav-link">Serviços</a></li>
                <li class="nav-item"><a href="#portfolio" class="nav-link">Portfólio</a></li>
                <li class="nav-item"><a href="#contato" class="nav-link">Contato</a></li>
            </ul>
        </div>

        <div class="nav-buttons">
            <a href="https://wa.me/5512992010847?text=Olá,%20gostaria%20de%20um%20orçamento%!" target="_blank" class="btn btn-primary btn-sm">Orçamento</a>
            <div class="nav-toggle" id="nav-toggle">
                <i class='bx bx-menu'></i>
            </div>
        </div>
    </div>
</header>
<main>
