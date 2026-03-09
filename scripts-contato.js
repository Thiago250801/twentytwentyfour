/**
 * FAQ Accordion - Página de Contato
 * Permite abrir/fechar perguntas frequentes
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // ============================================
  // 1. FAQ ACCORDION
  // ============================================
  
  const faqItems = document.querySelectorAll('.faq-item');
  
  faqItems.forEach((item, index) => {
    const button = item.querySelector('.faq-question');
    
    // Adicionar atributo aria para acessibilidade
    button.setAttribute('aria-expanded', 'false');
    button.setAttribute('aria-controls', 'faq-answer-' + index);
    
    const answer = item.querySelector('.faq-answer');
    if (answer) {
      answer.setAttribute('id', 'faq-answer-' + index);
    }
    
    // Evento de clique
    button.addEventListener('click', function(e) {
      e.preventDefault();
      
      // Verificar se está aberto
      const isActive = item.classList.contains('active');
      
      // Fechar outros itens
      faqItems.forEach(otherItem => {
        if (otherItem !== item) {
          otherItem.classList.remove('active');
          const otherButton = otherItem.querySelector('.faq-question');
          if (otherButton) {
            otherButton.setAttribute('aria-expanded', 'false');
          }
        }
      });
      
      // Abrir/Fechar item clicado
      if (isActive) {
        item.classList.remove('active');
        button.setAttribute('aria-expanded', 'false');
      } else {
        item.classList.add('active');
        button.setAttribute('aria-expanded', 'true');
      }
    });
    
    // Permitir abrir com Enter/Space
    button.addEventListener('keydown', function(e) {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        button.click();
      }
    });
  });
  
  // ============================================
  // 2. FORMULÁRIO - VALIDAÇÃO BÁSICA
  // ============================================
  
  const contactForm = document.querySelector('.contact-form-html');
  
  if (contactForm) {
    contactForm.addEventListener('submit', function(e) {
      const nameInput = contactForm.querySelector('#name');
      const emailInput = contactForm.querySelector('#email');
      const subjectInput = contactForm.querySelector('#subject');
      const messageInput = contactForm.querySelector('#message');
      
      let isValid = true;
      
      if (!nameInput || !nameInput.value.trim()) {
        nameInput.style.borderColor = '#ff4444';
        isValid = false;
      }
      
      if (!emailInput || !isEmailValid(emailInput.value)) {
        emailInput.style.borderColor = '#ff4444';
        isValid = false;
      }
      
      if (!subjectInput || !subjectInput.value.trim()) {
        subjectInput.style.borderColor = '#ff4444';
        isValid = false;
      }
      
      if (!messageInput || !messageInput.value.trim()) {
        messageInput.style.borderColor = '#ff4444';
        isValid = false;
      }
      
      if (!isValid) {
        e.preventDefault();
        alert('Por favor, preencha todos os campos corretamente.');
      }
    });
  }
  
  // ============================================
  // 3. VALIDAÇÃO DE EMAIL
  // ============================================
  
  function isEmailValid(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
  }
  
  // ============================================
  // 4. REMOVER BORDA VERMELHA AO FOCAR
  // ============================================
  
  const formInputs = document.querySelectorAll('.form-group input, .form-group textarea');
  
  formInputs.forEach(input => {
    input.addEventListener('focus', function() {
      this.style.borderColor = '';
    });
  });
  
  console.log('Página de contato carregada com sucesso!');
  
});