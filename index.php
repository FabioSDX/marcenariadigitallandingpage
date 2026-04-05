<?php 
/**
 * Main Layout
 */
$pageTitle = "Marcenaria Digital | Móveis Planejados e Cozinhas em SJ Campos";
include 'includes/header.php'; 
?>

<!-- ==================== HERO SECTION ==================== -->
<section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-content container">
        <span class="hero-subtitle fade-in">Marcenaria Sob Medida & Reforma de Móveis</span>
        <h1 class="hero-title fade-in delay-1">Móveis planejados que <span class="text-orange">transformam</span> o seu espaço.</h1>
        <p class="hero-desc fade-in delay-2">Soluções inteligentes em cozinhas planejadas, closets e projetos premium com excelência no Vale do Paraíba.</p>
        <div class="hero-btns fade-in delay-3">
            <a href="https://wa.me/5512992010847?text=Olá,%20gostaria%20de%20solicitar%20um%20orçamento" class="btn btn-primary" target="_blank">
                <i class='bx bxl-whatsapp'></i> Solicitar Orçamento
            </a>
            <a href="#portfolio" class="btn btn-outline">Ver Portfólio</a>
        </div>
    </div>
    <div class="scroll-down">
        <a href="#sobre"><i class='bx bx-mouse'></i></a>
    </div>
</section>

<!-- ==================== ABOUT SECTION ==================== -->
<section class="about section" id="sobre">
    <div class="container about-container">
        <div class="about-data reveal-left">
            <h2 class="section-title">A Marcenaria Digital</h2>
            <p class="section-desc">Combinamos a precisão do design digital 3D com a tradição da marcenaria artesanal. Nosso objetivo é entregar não apenas móveis, mas experiências e ambientes que reflitam sua personalidade.</p>
            <ul class="about-list">
                <li><i class='bx bx-check-circle'></i> Projetos 3D e visualização.</li>
                <li><i class='bx bx-check-circle'></i> Acabamento de alto padrão.</li>
                <li><i class='bx bx-check-circle'></i> Prazos respeitados rigorosamente.</li>
            </ul>
        </div>
        <div class="about-img_container reveal-right">
            <div class="about-card-stat">
                <h3>10+</h3>
                <p>Anos de <br>Experiência</p>
            </div>
            <!-- Placeholder for a beautiful generated image -->
            <img src="assets/images/about-wood.jpg" alt="Marcenaria" class="about-img" id="aboutImg">
        </div>
    </div>
</section>

<!-- ==================== SERVICES SECTION ==================== -->
<section class="services section bg-alt" id="servicos">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <h2 class="section-title">Nossos Serviços</h2>
            <p class="section-desc">Soluções completas para ambientes residenciais e corporativos.</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card reveal-up delay-1">
                <div class="service-icon"><i class='bx bx-home-alt-2'></i></div>
                <h3 class="service-title">Residencial</h3>
                <p class="service-desc">Cozinhas, dormitórios, banheiros e painéis elaborados perfeitamente para o seu lar.</p>
            </div>
            <div class="service-card reveal-up delay-2">
                <div class="service-icon"><i class='bx bx-buildings'></i></div>
                <h3 class="service-title">Corporativo</h3>
                <p class="service-desc">Estações de trabalho, recepções e escritórios com ergonomia e design sofisticado.</p>
            </div>
            <div class="service-card reveal-up delay-3">
                <div class="service-icon"><i class='bx bx-cube-alt'></i></div>
                <h3 class="service-title">Projetos 3D</h3>
                <p class="service-desc">Visualização realista do seu projeto antes da fabricação, garantindo total precisão do resultado final.</p>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PORTFOLIO SECTION ==================== -->
<section class="portfolio section" id="portfolio">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <h2 class="section-title">Nosso Portfólio</h2>
            <p class="section-desc">Conheça alguns dos ambientes transformados por nós.</p>
        </div>

        <div class="portfolio-grid" id="dynamic-portfolio">
            <?php
            $baseDir = 'assets/fotos para site';
            // Suppress errors during scan if dir doesn't exist just in case
            if (is_dir($baseDir)) {
                $projects = array_filter(glob($baseDir . '/*'), 'is_dir');
                $delay = 1;
                foreach ($projects as $projectPath) {
                    $projectName = basename($projectPath);
                    $coverImage = '';
                    $allMedia = [];
                    
                    if ($handle = opendir($projectPath)) {
                        while (false !== ($file = readdir($handle))) {
                            if ($file != "." && $file != "..") {
                                $filePath = $projectPath . '/' . $file;
                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'mp4', 'mkv'])) {
                                    $allMedia[] = $filePath;
                                    // Set cover if it's the first valid image
                                    if (empty($coverImage) && in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                                        $coverImage = $filePath;
                                    }
                                }
                            }
                        }
                        closedir($handle);
                    }
                    
                    // Fallback visually if no image but there's a video
                    if (empty($coverImage) && !empty($allMedia)) {
                        $coverImage = 'assets/images/portfolio1.jpg';
                    }

                    if (!empty($allMedia)) {
                        $mediaJson = htmlspecialchars(json_encode(array_values($allMedia)), ENT_QUOTES, 'UTF-8');
                        ?>
                        <div class="portfolio-card reveal-up delay-<?= $delay ?>" data-media="<?= $mediaJson ?>" data-title="<?= htmlspecialchars($projectName) ?>">
                            <img src="<?= $coverImage ?>" alt="<?= htmlspecialchars($projectName) ?>" class="portfolio-img">
                            <div class="portfolio-overlay">
                                <h3 class="portfolio-title"><?= htmlspecialchars($projectName) ?></h3>
                                <p class="portfolio-category">Visualizar Albúm <i class='bx bx-images'></i></p>
                            </div>
                        </div>
                        <?php
                        $delay = ($delay % 3) + 1; // 1, 2, 3 loop
                    }
                }
            } else {
                echo "<p class='text-center'>Nenhum projeto encontrado.</p>";
            }
            ?>
        </div>
    </div>
</section>

<!-- ==================== CATALOG SECTION ==================== -->
<section class="catalog section" id="catalogo">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <h2 class="section-title">Catálogo de Cores</h2>
            <p class="section-desc">Explore nossa ampla variedade de acabamentos e texturas pelas melhores do mercado.</p>
        </div>

        <?php
        $catalogDir = 'assets/catalogo de cores';
        $catalogData = [];
        
        if (is_dir($catalogDir)) {
            $manufacturers = array_filter(glob($catalogDir . '/*'), 'is_dir');
            foreach ($manufacturers as $mfgPath) {
                $mfgName = basename($mfgPath);
                $lines = array_filter(glob($mfgPath . '/*'), 'is_dir');
                
                $linesData = [];
                foreach ($lines as $linePath) {
                    $lineName = basename($linePath);
                    $colors = [];
                    
                    if ($handle = opendir($linePath)) {
                        while (false !== ($file = readdir($handle))) {
                            if ($file != "." && $file != "..") {
                                $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
                                if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
                                    $rawName = pathinfo($file, PATHINFO_FILENAME);
                                    // Remove tudo que estiver entre parênteses, incluindo os próprios parênteses
                                    $rawName = preg_replace('/\s*\(.*?\)\s*/', '', $rawName);
                                    // Substitui os underlines por espaços
                                    $colorName = trim(str_replace('_', ' ', $rawName));
                                    
                                    $colors[] = [
                                        'name' => ucwords($colorName),
                                        'path' => $linePath . '/' . $file
                                    ];
                                }
                            }
                        }
                        closedir($handle);
                    }
                    
                    if (!empty($colors)) {
                        $linesData[$lineName] = $colors;
                    }
                }
                
                if (!empty($linesData)) {
                    $catalogData[$mfgName] = $linesData;
                }
            }
        }
        
        if (!empty($catalogData)) {
            $firstMfg = array_key_first($catalogData);
            ?>
            <div class="catalog-tabs reveal-up">
                <?php foreach ($catalogData as $mfg => $lines): ?>
                    <button class="catalog-tab-btn" data-target="mfg-<?= htmlspecialchars(md5($mfg)) ?>" data-mfg="<?= htmlspecialchars($mfg) ?>">
                        <?= htmlspecialchars($mfg) ?>
                    </button>
                <?php endforeach; ?>
            </div>

            <div class="catalog-content reveal-up delay-1" id="catalog-content-container">
                <!-- Lazy load JSON data for JS rendering -->
                <script id="catalog-data-json" type="application/json">
                    <?= json_encode($catalogData, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>
                </script>

                <?php foreach ($catalogData as $mfg => $lines): ?>
                    <div class="catalog-panel" id="mfg-<?= htmlspecialchars(md5($mfg)) ?>">
                        <!-- Amostras (swatches) renderizadas via Javascript somente após clique -->
                    </div>
                <?php endforeach; ?>
            </div>
            <?php
        } else {
            echo "<p class='text-center'>Nenhuma cor encontrada no catálogo.</p>";
        }
        ?>
    </div>
</section>

<!-- ==================== TESTIMONIALS SECTION ==================== -->
<section class="testimonials section bg-alt" id="depoimentos">
    <div class="container">
        <div class="section-header text-center reveal-up">
            <h2 class="section-title">O que nossos clientes dizem</h2>
            <p class="section-desc">Avaliações reais retiradas do Google</p>
        </div>

        <div class="testimonials-grid">
            <!-- Review 1 -->
            <div class="testi-card reveal-up delay-1">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"O projeto digital, já estava bem bonito, mas depois de executado, ficou SENSACIONAL! Muito feliz, pois além de lindo é muito funcional.... No meu caso foi uma Cristaleira frontal, com uma dispensa acoplada! 😉"</p>
                <div class="testi-author">
                    <img src="assets/images/avatar1.png" class="testi-avatar" alt="Helena Assis">
                    <div class="testi-info">
                        <h4>Helena Assis</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

            <!-- Review 2 -->
            <div class="testi-card reveal-up delay-2">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"Profissional educado, rápido e entregou até mais do que o combinado. Serviço muito bem feito e sem enrolação! Recomendo."</p>
                <div class="testi-author">
                    <img src="assets/images/avatar2.png" class="testi-avatar" alt="Leo Ferreira">
                    <div class="testi-info">
                        <h4>Leo Ferreira</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

            <!-- Review 3 -->
            <div class="testi-card reveal-up delay-3">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"Excelente serviço, contratei para a o planejamento, confecção e instalação de um armário para a escola e não tive problemas. Super recomendo."</p>
                <div class="testi-author">
                    <img src="assets/images/avatar3.png" class="testi-avatar" alt="Lily Soares">
                    <div class="testi-info">
                        <h4>Lily Soares</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

            <!-- Review 4 -->
            <div class="testi-card reveal-up delay-1">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"Fábio é muito solícito e caprichoso e apresenta um orçamento coerente, recomendo!"</p>
                <div class="testi-author">
                    <img src="assets/images/avatar4.png" class="testi-avatar" alt="Caroline Martini">
                    <div class="testi-info">
                        <h4>Caroline Martini</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

            <!-- Review 5 -->
            <div class="testi-card reveal-up delay-2">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"Melhor Marcenaria de São José dos Campos !!! Entrem em contato com Fábio !! Top em todos quesitos"</p>
                <div class="testi-author">
                    <img src="assets/images/avatar5.png" class="testi-avatar" alt="Mc Mauri Seloko">
                    <div class="testi-info">
                        <h4>Mc Mauri Seloko</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

            <!-- Review 6 -->
            <div class="testi-card reveal-up delay-3">
                <div class="testi-stars">
                    <i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i><i class='bx bxs-star'></i>
                </div>
                <p class="testi-text">"O Fábio foi extremamente atencioso e prestativo. O serviço ficou excelente e o preço muito bom!"</p>
                <div class="testi-author">
                    <img src="assets/images/avatar6.png" class="testi-avatar" alt="Giovanna Martins">
                    <div class="testi-info">
                        <h4>Giovanna Martins</h4>
                        <span>Avaliação no Google</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==================== CTA SECTION ==================== -->
<section class="cta section" id="contato">
    <div class="container cta-container reveal-up">
        <div class="cta-content">
            <h2 class="cta-title">Pronto para transformar seu ambiente?</h2>
            <p class="cta-desc">Fale conosco pelo WhatsApp. É rápido e prático.</p>
            <a href="https://wa.me/5512992010847" class="btn btn-primary" target="_blank"><i class='bx bxl-whatsapp'></i> Iniciar conversa</a>
        </div>
    </div>
</section>

<!-- ==================== LIGHTBOX MODAL ==================== -->
<div id="portfolio-lightbox" class="lightbox-modal">
    <span class="lightbox-close">&times;</span>
    <div class="lightbox-content-wrapper">
        <button class="lightbox-prev" id="lightbox-prev"><i class='bx bx-chevron-left'></i></button>
        <div id="lightbox-media-container" class="lightbox-media-container">
            <!-- Dynamic Media Injected Here -->
        </div>
        <button class="lightbox-next" id="lightbox-next"><i class='bx bx-chevron-right'></i></button>
    </div>
    <div class="lightbox-footer">
        <div class="lightbox-caption" id="lightbox-caption"></div>
        <div class="lightbox-counter" id="lightbox-counter"></div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>
