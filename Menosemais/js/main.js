// =============================================
// Menos é Mais - JavaScript Principal
// =============================================

document.addEventListener('DOMContentLoaded', function () {

    // --- Navbar scroll effect ---
    const navbar = document.getElementById('mainNavbar');
    if (navbar) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    }

    // --- Marcar link ativo na navbar ---
    const currentPage = window.location.pathname.split('/').pop();
    document.querySelectorAll('#mainNavbar .nav-link').forEach(link => {
        const href = link.getAttribute('href');
        if (href && href.includes(currentPage) && currentPage !== '') {
            link.classList.add('active');
        }
    });

    // --- Scroll reveal ---
    const revealElements = document.querySelectorAll('.reveal');
    if (revealElements.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry, i) => {
                if (entry.isIntersecting) {
                    setTimeout(() => {
                        entry.target.classList.add('visible');
                    }, i * 100);
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });

        revealElements.forEach(el => observer.observe(el));
    }

    // --- Validação do formulário de contacto ---
    const contactForm = document.getElementById('contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', function (e) {
            e.preventDefault();
            let valid = true;

            // Limpar erros anteriores
            contactForm.querySelectorAll('.is-invalid').forEach(el => el.classList.remove('is-invalid'));
            contactForm.querySelectorAll('.invalid-feedback').forEach(el => el.textContent = '');

            // Nome
            const nome = document.getElementById('nome');
            if (!nome.value.trim() || nome.value.trim().length < 2) {
                showError(nome, 'Por favor, insira o seu nome completo.');
                valid = false;
            }

            // Apelido
            const apelido = document.getElementById('apelido');
            if (!apelido.value.trim() || apelido.value.trim().length < 2) {
                showError(apelido, 'Por favor, insira o seu apelido.');
                valid = false;
            }

            // Data de nascimento
            const dataNasc = document.getElementById('data_nascimento');
            if (!dataNasc.value) {
                showError(dataNasc, 'Por favor, insira a sua data de nascimento.');
                valid = false;
            } else {
                const hoje = new Date();
                const nasc = new Date(dataNasc.value);
                const idade = hoje.getFullYear() - nasc.getFullYear();
                if (idade < 5 || idade > 120) {
                    showError(dataNasc, 'Por favor, insira uma data válida.');
                    valid = false;
                }
            }

            // Email
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email.value.trim())) {
                showError(email, 'Por favor, insira um email válido.');
                valid = false;
            }

            // Telefone
            const telefone = document.getElementById('telefone');
            const telRegex = /^[\d\s\+\-\(\)]{9,20}$/;
            if (!telRegex.test(telefone.value.trim())) {
                showError(telefone, 'Por favor, insira um telefone válido (mín. 9 dígitos).');
                valid = false;
            }

            // Mensagem
            const mensagem = document.getElementById('mensagem');
            if (!mensagem.value.trim() || mensagem.value.trim().length < 10) {
                showError(mensagem, 'A mensagem deve ter pelo menos 10 caracteres.');
                valid = false;
            }

            if (valid) {
                showSuccessMessage();
                contactForm.reset();
            }
        });
    }

    function showError(field, msg) {
        field.classList.add('is-invalid');
        let feedback = field.nextElementSibling;
        if (!feedback || !feedback.classList.contains('invalid-feedback')) {
            feedback = document.createElement('div');
            feedback.classList.add('invalid-feedback');
            field.parentNode.insertBefore(feedback, field.nextSibling);
        }
        feedback.textContent = msg;
    }

    function showSuccessMessage() {
        const successDiv = document.getElementById('successMessage');
        if (successDiv) {
            successDiv.style.display = 'block';
            successDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => { successDiv.style.display = 'none'; }, 5000);
        }
    }

    // --- Confirmação de exclusão ---
    document.querySelectorAll('[data-confirm]').forEach(btn => {
        btn.addEventListener('click', function (e) {
            const msg = this.getAttribute('data-confirm') || 'Tem a certeza?';
            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });

    // --- Auto-fechar alertas Bootstrap ---
    document.querySelectorAll('.alert-dismissible').forEach(alert => {
        setTimeout(() => {
            const bsAlert = bootstrap.Alert.getOrCreateInstance(alert);
            if (bsAlert) bsAlert.close();
        }, 4000);
    });

    // --- Particles no hero ---
    const particlesContainer = document.querySelector('.hero-particles');
    if (particlesContainer) {
        const colors = ['#FFD700', '#FF6B35', '#00A859', '#E63946', '#7B2FBE'];
        for (let i = 0; i < 18; i++) {
            const p = document.createElement('div');
            p.classList.add('particle');
            const size = Math.random() * 10 + 4;
            p.style.cssText = `
                width: ${size}px;
                height: ${size}px;
                background: ${colors[Math.floor(Math.random() * colors.length)]};
                left: ${Math.random() * 100}%;
                top: ${Math.random() * 100}%;
                opacity: ${Math.random() * 0.5 + 0.2};
                animation-delay: ${Math.random() * 6}s;
                animation-duration: ${Math.random() * 4 + 4}s;
            `;
            particlesContainer.appendChild(p);
        }
    }

    // --- Quantity controls no carrinho ---
    document.querySelectorAll('.qty-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const input = this.closest('.qty-control').querySelector('.qty-input');
            let val = parseInt(input.value);
            if (this.dataset.action === 'plus') val = Math.min(val + 1, 99);
            if (this.dataset.action === 'minus') val = Math.max(val - 1, 1);
            input.value = val;
        });
    });

});