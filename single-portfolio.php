<?php 
/**
 * Single Portfolio Template - VERSÃO PREMIUM
 * Exibe um projeto individual do portfólio
 */

get_header(); 
?>

<div class="portfolio-single-wrapper">

    <?php if (have_posts()):
        while (have_posts()):
            the_post(); 
    ?>

        <!-- BREADCRUMB -->
        <div class="portfolio-breadcrumb">
            <a href="<?php echo get_post_type_archive_link('portfolio'); ?>" class="breadcrumb-link">
                ← Meu Portfólio
            </a>
        </div>

        <!-- HEADER DO PROJETO -->
        <header class="portfolio-single-header">
            
            <h1 class="portfolio-single-title">
                <?php the_title(); ?>
                <span class="title-line"></span>
            </h1>

            <div class="portfolio-single-meta">
                <span class="meta-item meta-author">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                        <circle cx="12" cy="7" r="4"/>
                    </svg>
                    <strong><?php the_author(); ?></strong>
                </span>

                <span class="meta-item meta-date">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <?php echo get_the_date('d \d\e M\ê\s \d\e Y'); ?>
                </span>

                <?php 
                // Mostrar tempo de leitura (opcional)
                $content = get_the_content();
                $word_count = str_word_count(strip_tags($content));
                $reading_time = ceil($word_count / 200);
                ?>
                <span class="meta-item meta-reading-time">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="10"/>
                        <polyline points="12 6 12 12 16 14"/>
                    </svg>
                    ~<?php echo $reading_time; ?> min de leitura
                </span>
            </div>

        </header>

        <!-- IMAGEM DESTACADA -->
        <?php if (has_post_thumbnail()): ?>
            <figure class="portfolio-single-image">
                <?php the_post_thumbnail('large'); ?>
            </figure>
        <?php endif; ?>

        <!-- CONTEÚDO PRINCIPAL -->
        <article class="portfolio-single-content">
            <?php the_content(); ?>
        </article>

        <!-- TAGS (Se houver) -->
        <?php 
        $terms = get_the_terms(get_the_ID(), 'portfolio_category');
        if ($terms && !is_wp_error($terms)): 
        ?>
            <div class="portfolio-terms">
                <h3 class="terms-title">Categorias:</h3>
                <div class="terms-list">
                    <?php foreach ($terms as $term): ?>
                        <span class="portfolio-tag">
                            <?php echo esc_html($term->name); ?>
                        </span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- CALL TO ACTION -->
        <section class="portfolio-cta">
            <h3>Interessado em um projeto similar?</h3>
            <p>Entre em contato comigo para discutir seu próximo projeto.</p>
            <a href="<?php echo home_url('/contato?portfolio_id=' . get_the_ID()); ?>" class="cta-button">
                Começar um Projeto
            </a>
        </section>

        <!-- PROJETOS RELACIONADOS -->
        <?php
        $args = array(
            'post_type'      => 'portfolio',
            'posts_per_page' => 3,
            'post__not_in'   => array(get_the_ID()),
            'orderby'        => 'rand',
        );
        
        $related = new WP_Query($args);
        
        if ($related->have_posts()): 
        ?>
            <section class="portfolio-related">
                <h2 class="related-title">Mais Projetos</h2>
                
                <div class="related-grid">
                    <?php 
                    $related_index = 0;
                    while ($related->have_posts()): 
                        $related->the_post();
                        $related_index++;
                    ?>
                        <div class="related-item" 
                             style="animation-delay: <?php echo ($related_index * 0.1); ?>s">
                            
                            <a href="<?php the_permalink(); ?>" class="related-image-link">
                                <?php if (has_post_thumbnail()): ?>
                                    <div class="related-image">
                                        <?php the_post_thumbnail('medium'); ?>
                                    </div>
                                <?php else: ?>
                                    <div class="related-image-placeholder">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                                            <circle cx="8.5" cy="8.5" r="1.5"/>
                                            <path d="M21 15l-5-5L5 21"/>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </a>

                            <h3 class="related-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <p class="related-meta">
                                <?php echo get_the_date('d/m/Y'); ?>
                            </p>

                        </div>
                    <?php endwhile; ?>
                </div>
            </section>
        <?php 
        wp_reset_postdata();
        endif; 
        ?>

        <!-- BOTÃO VOLTAR -->
        <div class="portfolio-footer">
            <a class="portfolio-back" 
               href="<?php echo get_post_type_archive_link('portfolio'); ?>">
                ← Voltar para o Portfólio
            </a>
        </div>

    <?php endwhile; endif; ?>

</div>

<?php get_footer(); ?>