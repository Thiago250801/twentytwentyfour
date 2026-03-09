<?php
/**
 * Template: Página de Contato
 * Description: Página moderna para contato
 */
$portfolio_id = isset($_GET['portfolio_id']) ? intval($_GET['portfolio_id']) : null;
get_header();
?>

<div class="contact-wrapper">
    <?php if ($portfolio_id): ?>
        <div class="contact-back" style="padding-top: 20px; padding-bottom: 20px;">
            <a href="<?php echo get_permalink($portfolio_id); ?>">
                ← Voltar para o projeto: <?php echo get_the_title($portfolio_id); ?>
            </a>
        </div>
        <?php endif; ?>

    <!-- HEADER DA PÁGINA -->
    <div class="contact-header">
        <h1 class="contact-title">
            Entre em Contato
            <span class="title-underline"></span>
        </h1>
        <p class="contact-subtitle">
            Tenho um projeto interessante para você? Vamos conversar!
        </p>
    </div>

    <!-- CONTEÚDO PRINCIPAL -->
    <div class="contact-container">

        <!-- COLUNA 1: FORMULÁRIO -->
        <div class="contact-form-section">
            <h2>Envie uma Mensagem</h2>
            <p class="form-description">
                Preencha o formulário abaixo e entrarei em contato em breve.
            </p>

            <!-- FORMULÁRIO WORDPRESS -->
            <div class="contact-form">
                <?php
                // Se usar Contact Form 7
                if (function_exists('do_shortcode')) {
                    echo do_shortcode('[contact-form-7 id="ID_DO_SEU_FORM" title="Formulário de Contato"]');
                } else {
                    // Formulário HTML básico (backup)
                    ?>
                    <form method="POST" class="contact-form-html">
                        <div class="form-group">
                            <label for="name">Seu Nome</label>
                            <input type="text" id="name" name="name" placeholder="João Silva" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" placeholder="seu@email.com" required>
                        </div>

                        <div class="form-group">
                            <label for="phone">Telefone (Opcional)</label>
                            <input type="tel" id="phone" name="phone" placeholder="(11) 99999-9999">
                        </div>

                        <div class="form-group">
                            <label for="subject">Assunto</label>
                            <input type="text" id="subject" name="subject" placeholder="Ex: Projeto Web Design" required>
                        </div>

                        <div class="form-group">
                            <label for="message">Sua Mensagem</label>
                            <textarea id="message" name="message" placeholder="Descreva sua ideia ou projeto..." rows="6"
                                required></textarea>
                        </div>

                        <button type="submit" class="form-submit">
                            Enviar Mensagem
                        </button>
                    </form>
                    <?php
                }
                ?>
            </div>

        </div>

        <!-- COLUNA 2: INFORMAÇÕES -->
        <div class="contact-info-section">
            <h2>Entre em Contato Diretamente</h2>

            <!-- EMAIL -->
            <div class="contact-info-block">
                <div class="info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z" />
                        <polyline points="22,6 12,13 2,6" />
                    </svg>
                </div>
                <div class="info-content">
                    <h3>Email</h3>
                    <p>
                        <a href="mailto:seu@email.com">
                            seu@email.com
                        </a>
                    </p>
                    <p class="info-description">
                        Respondo em até 24 horas
                    </p>
                </div>
            </div>

            <!-- TELEFONE -->
            <div class="contact-info-block">
                <div class="info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path
                            d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                    </svg>
                </div>
                <div class="info-content">
                    <h3>Telefone</h3>
                    <p>
                        <a href="tel:+5511999999999">
                            (11) 99999-9999
                        </a>
                    </p>
                    <p class="info-description">
                        Segunda a Sexta, 9h-18h
                    </p>
                </div>
            </div>

            <!-- LOCALIZAÇÃO -->
            <div class="contact-info-block">
                <div class="info-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                        <circle cx="12" cy="10" r="3" />
                    </svg>
                </div>
                <div class="info-content">
                    <h3>Localização</h3>
                    <p>Manaus, AM</p>
                    <p class="info-description">
                        Trabalho remotamente também
                    </p>
                </div>
            </div>

            <!-- REDES SOCIAIS -->
            <div class="contact-social">
                <h3>Siga-me</h3>
                <div class="social-links">
                    <a href="https://www.linkedin.com/in/thiago-arthur-1898a91a2/" class="social-link" title="LinkedIn" target="_blank">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M20.5 2h-17A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM8 19H5v-9h3zM6.5 8.25A1.75 1.75 0 118.3 6.5a1.78 1.78 0 01-1.8 1.75zM19 19h-3v-4.74c0-1.42-.6-1.93-1.38-1.93A1.74 1.74 0 0013 14.19a.66.66 0 000 .14V19h-3v-9h2.9v1.3a3.11 3.11 0 012.7-1.4c1.55 0 3.36.86 3.36 3.66z" />
                        </svg>
                    </a>
                    <a href="https://github.com/Thiago250801" class="social-link" title="GitHub" target="_blank">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path
                                d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v 3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z" />
                        </svg>
                    </a>
                    <a href="https://instagram.com/instagram" class="social-link" title="Instagram" target="_blank">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <rect x="2" y="2" width="20" height="20" rx="5" ry="5" fill="none" stroke="currentColor"
                                stroke-width="2" />
                            <path d="M16 11.37A4 4 0 1112.63 8 4 4 0 0116 11.37z" fill="none" stroke="currentColor"
                                stroke-width="2" />
                            <circle cx="17.5" cy="6.5" r="1.5" fill="currentColor" />
                        </svg>
                    </a>
                </div>
            </div>

            <!-- TEMPO DE RESPOSTA -->
            <div class="contact-response-time">
                <p>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="20" height="20">
                        <circle cx="12" cy="12" r="10" />
                        <polyline points="12 6 12 12 16 14" />
                    </svg>
                    Respondo em até 24 horas
                </p>
            </div>

        </div>

    </div>

    <!-- FAQ (Opcional) -->
    <section class="contact-faq">
        <h2>Perguntas Frequentes</h2>

        <div class="faq-item">
            <button class="faq-question">
                Qual é o seu tempo médio de projeto?
            </button>
            <div class="faq-answer">
                <p>Varia bastante, mas geralmente projetos de web design levam de 2-4 semanas. Faço uma análise
                    detalhada durante a conversa inicial.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Você trabalha com projetos menores?
            </button>
            <div class="faq-answer">
                <p>Sim! Trabalho com projetos de qualquer tamanho. Se tiver um projeto pequeno, podemos conversar e
                    achar a melhor solução.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Quais são seus métodos de pagamento?
            </button>
            <div class="faq-answer">
                <p>Aceito transferência bancária, PIX e cartão de crédito. Posso oferecer parcelamento para projetos
                    maiores.</p>
            </div>
        </div>

        <div class="faq-item">
            <button class="faq-question">
                Você oferece manutenção depois do projeto?
            </button>
            <div class="faq-answer">
                <p>Sim! Ofereço pacotes de manutenção e suporte pós-projeto com preços especiais para clientes.</p>
            </div>
        </div>

    </section>

</div>

<?php get_footer(); ?>