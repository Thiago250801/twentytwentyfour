<?php 
/**
 * Archive Portfolio Template - VERSÃO PREMIUM
 * Exibe a listagem de todos os projetos do portfólio
 */

get_header(); 
?>

<div class="portfolio-wrapper">
    
    <!-- HEADER COM EFEITO VISUAL -->
    <div class="portfolio-header">
        <h1 class="portfolio-title">
            Meu Portfólio
            <span class="title-underline"></span>
        </h1>
        <p class="portfolio-subtitle">
            Explore alguns dos meus melhores projetos e trabalhos realizados
        </p>
    </div>

    <!-- FILTROS (Opcional - para estrutura futura) -->
    <div class="portfolio-filters" id="portfolioFilters">
        <!-- Deixar para implementar filtros depois -->
    </div>

    <!-- GRID DE PROJETOS -->
    <div class="portfolio-grid">

        <?php if (have_posts()): 
            $card_index = 0;
            while (have_posts()): 
                the_post(); 
                $card_index++;
        ?>

            <a class="portfolio-card" 
               href="<?php the_permalink(); ?>" 
               style="animation-delay: <?php echo ($card_index * 0.1); ?>s">

                <!-- IMAGEM COM OVERLAY -->
                <div class="portfolio-img">
                    <?php if (has_post_thumbnail()): ?>
                        <?php the_post_thumbnail('medium'); ?>
                    <?php else: ?>
                        <div class="portfolio-img-placeholder">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                <rect x="3" y="3" width="18" height="18" rx="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <path d="M21 15l-5-5L5 21"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                    
                    <!-- OVERLAY COM EFEITO -->
                    <div class="portfolio-overlay">
                        <span class="portfolio-view">Ver Projeto</span>
                    </div>
                </div>

                <!-- CONTEÚDO DO CARD -->
                <div class="portfolio-content">
                    <div class="portfolio-content-inner">
                        
                        <h2 class="portfolio-card-title">
                            <?php the_title(); ?>
                        </h2>

                        <p class="portfolio-meta">
                            <span class="portfolio-author">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                                    <circle cx="12" cy="7" r="4"/>
                                </svg>
                                <?php the_author(); ?>
                            </span>
                            <span class="portfolio-date">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <rect x="3" y="4" width="18" height="18" rx="2"/>
                                    <path d="M16 2v4M8 2v4M3 10h18"/>
                                </svg>
                                <?php echo get_the_date('d \d\e M, Y'); ?>
                            </span>
                        </p>

                        <p class="portfolio-desc">
                            <?php the_excerpt(); ?>
                        </p>

                        <div class="portfolio-card-footer">
                            <span class="portfolio-link-arrow">Explorar →</span>
                        </div>

                    </div>
                </div>

            </a>

        <?php 
            endwhile; 
        else: 
        ?>
            <div class="portfolio-empty">
                <p>Nenhum projeto encontrado ainda.</p>
            </div>
        <?php 
        endif; 
        ?>

    </div>

    <!-- PAGINAÇÃO -->
    <?php 
    $pagination = get_the_posts_pagination(array(
        'mid_size'  => 2,
        'prev_text' => '← Anterior',
        'next_text' => 'Próximo →',
    ));
    
    if ($pagination) { 
    ?>
        <div class="portfolio-pagination">
            <?php echo $pagination; ?>
        </div>
    <?php } ?>

</div>

<?php get_footer(); ?>