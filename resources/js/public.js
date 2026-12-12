/*
 * Animations et interactions de l'espace PUBLIC — fichier de la personne B.
 * Chaque bloc vérifie que ses éléments existent : le script ne plante pas
 * sur les pages (ou l'espace admin) qui ne les contiennent pas.
 */
document.addEventListener('DOMContentLoaded', () => {
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const finePointer = window.matchMedia('(pointer: fine)').matches;

    // 1. Écran de chargement (une seule fois par session)
    const preloader = document.getElementById('page-preloader');
    if (preloader) {
        const dejaVu = sessionStorage.getItem('preloader-vu') === '1';
        if (reducedMotion || dejaVu) {
            preloader.classList.add('done');
        } else {
            sessionStorage.setItem('preloader-vu', '1');
            setTimeout(() => preloader.classList.add('done'), 650);
        }
    }

    // 2. Titre du héro : apparition lettre par lettre
    const heroTitle = document.getElementById('hero-animated-title');
    if (heroTitle && !reducedMotion) {
        const text = heroTitle.textContent.trim();
        heroTitle.setAttribute('aria-label', text);
        heroTitle.textContent = '';
        let idx = 0;
        text.split(' ').forEach((word, wIdx, arr) => {
            const wordSpan = document.createElement('span');
            wordSpan.className = 'inline-block whitespace-nowrap';
            wordSpan.setAttribute('aria-hidden', 'true');
            for (const ch of word) {
                const span = document.createElement('span');
                span.textContent = ch;
                span.className = 'hero-char';
                span.style.animationDelay = (idx * 18) + 'ms';
                wordSpan.appendChild(span);
                idx++;
            }
            heroTitle.appendChild(wordSpan);
            if (wIdx < arr.length - 1) heroTitle.appendChild(document.createTextNode(' '));
        });
    }

    // 3. En-tête, barre de progression de lecture, bouton « retour en haut »
    const header = document.getElementById('site-header');
    const progress = document.getElementById('reading-progress');
    const backToTop = document.getElementById('back-to-top');

    function onScroll() {
        const scrollY = window.scrollY;
        if (header) header.classList.toggle('scrolled', scrollY > 40);
        if (progress) {
            const docH = document.documentElement.scrollHeight - window.innerHeight;
            progress.style.width = (docH > 0 ? Math.min(100, (scrollY / docH) * 100) : 0) + '%';
        }
        if (backToTop) {
            const show = scrollY > 360;
            backToTop.classList.toggle('opacity-0', !show);
            backToTop.classList.toggle('translate-y-4', !show);
            backToTop.classList.toggle('pointer-events-none', !show);
        }
    }
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    if (backToTop) {
        backToTop.addEventListener('click', () =>
            window.scrollTo({ top: 0, behavior: reducedMotion ? 'auto' : 'smooth' }));
    }

    // 4. Effets liés à la souris (ordinateur uniquement)
    if (!reducedMotion && finePointer) {
        const halo = document.getElementById('cursor-halo');
        if (halo) {
            document.addEventListener('mousemove', (e) => {
                halo.style.opacity = '1';
                halo.style.left = e.clientX + 'px';
                halo.style.top = e.clientY + 'px';
            });
        }

        const heroSection = document.getElementById('hero-section');
        const constellation = document.getElementById('hero-constellation');
        if (heroSection && constellation) {
            heroSection.addEventListener('mousemove', (e) => {
                const rect = heroSection.getBoundingClientRect();
                const x = ((e.clientX - rect.left) / rect.width - 0.5) * 24;
                const y = ((e.clientY - rect.top) / rect.height - 0.5) * 24;
                constellation.style.transform = `translate3d(${-x}px, ${-y}px, 0)`;
            });
        }

        document.querySelectorAll('.tilt-card').forEach((card) => {
            card.addEventListener('mousemove', (e) => {
                const r = card.getBoundingClientRect();
                const rx = ((e.clientY - r.top) / r.height - 0.5) * -14;
                const ry = ((e.clientX - r.left) / r.width - 0.5) * 14;
                card.style.animation = 'none';
                card.style.transform = `rotateX(${rx}deg) rotateY(${ry}deg) scale(1.06)`;
            });
            card.addEventListener('mouseleave', () => {
                card.style.transform = '';
                card.style.animation = '';
            });
        });

        document.querySelectorAll('.magnetic-btn').forEach((btn) => {
            btn.addEventListener('mousemove', (e) => {
                const r = btn.getBoundingClientRect();
                const dx = (e.clientX - r.left - r.width / 2) * 0.14;
                const dy = (e.clientY - r.top - r.height / 2) * 0.14;
                btn.style.transform = `translate3d(${dx}px, ${dy}px, 0)`;
            });
            btn.addEventListener('mouseleave', () => { btn.style.transform = ''; });
        });
    }

    // 5. Apparition au défilement et compteurs animés
    const revealEls = document.querySelectorAll('.reveal-on-scroll, .reveal-left');
    if ('IntersectionObserver' in window && !reducedMotion) {
        const obs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });
        revealEls.forEach((el) => obs.observe(el));

        const counterObs = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target, 10) || 0;
                const start = performance.now();
                const dur = 1200;
                const step = (now) => {
                    const p = Math.min(1, (now - start) / dur);
                    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
                    if (p < 1) requestAnimationFrame(step);
                };
                requestAnimationFrame(step);
                counterObs.unobserve(el);
            });
        }, { threshold: 0.3 });
        document.querySelectorAll('.counter').forEach((c) => counterObs.observe(c));
    } else {
        revealEls.forEach((el) => el.classList.add('is-visible'));
    }

    // 6. Compte à rebours (date de clôture dans data-date="2027-01-31T23:59:00")
    const box = document.getElementById('countdown-box');
    if (box && box.dataset.date) {
        const cible = new Date(box.dataset.date).getTime();
        const maj = () => {
            const diff = Math.max(0, cible - Date.now());
            const valeurs = {
                'cd-days': Math.floor(diff / 86400000),
                'cd-hours': Math.floor((diff % 86400000) / 3600000),
                'cd-mins': Math.floor((diff % 3600000) / 60000),
                'cd-secs': Math.floor((diff % 60000) / 1000),
            };
            Object.entries(valeurs).forEach(([id, v]) => {
                const el = document.getElementById(id);
                if (el) el.textContent = String(v).padStart(2, '0');
            });
        };
        maj();
        setInterval(maj, 1000);
    }

    // 7. Fenêtre vidéo (<dialog>)
    window.openVideoModal = (title, meta) => {
        const dlg = document.getElementById('video-modal');
        if (!dlg) return;
        document.getElementById('video-modal-title').textContent = title;
        document.getElementById('video-modal-meta').textContent = meta;
        dlg.showModal();
    };

    // 8. Cartes qui se retournent (clic ou clavier)
    document.querySelectorAll('.flip-card').forEach((card) => {
        card.addEventListener('click', () => card.classList.toggle('flipped'));
        card.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                card.classList.toggle('flipped');
            }
        });
    });

    // 9. Galerie : visionneuse plein écran (éléments [data-lb-item])
    const lbDialog = document.getElementById('gallery-lightbox');
    if (lbDialog) {
        const items = Array.from(document.querySelectorAll('[data-lb-item]'));
        let courant = 0;

        const afficher = () => {
            const el = items[courant];
            if (!el) return;
            document.getElementById('lb-title').textContent = el.dataset.title || '';
            document.getElementById('lb-sub').textContent = el.dataset.sub || '';
            document.getElementById('lb-text').textContent = el.dataset.text || '';
            document.getElementById('lb-count').textContent = (courant + 1) + ' / ' + items.length;
            const img = document.getElementById('lb-img');
            const vide = document.getElementById('lb-placeholder');
            if (el.dataset.image) {
                img.src = el.dataset.image;
                img.alt = el.dataset.title || '';
                img.classList.remove('hidden');
                vide.classList.add('hidden');
            } else {
                img.classList.add('hidden');
                vide.classList.remove('hidden');
            }
        };
        const ouvrir = (i) => { courant = i; afficher(); lbDialog.showModal(); };
        const pas = (d) => { courant = (courant + d + items.length) % items.length; afficher(); };

        items.forEach((el, i) => {
            el.addEventListener('click', () => ouvrir(i));
            el.addEventListener('keydown', (e) => {
                if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); ouvrir(i); }
            });
        });
        document.getElementById('lb-prev')?.addEventListener('click', () => pas(-1));
        document.getElementById('lb-next')?.addEventListener('click', () => pas(1));
        document.getElementById('lb-close')?.addEventListener('click', () => lbDialog.close());
        lbDialog.addEventListener('keydown', (e) => {
            if (e.key === 'ArrowLeft') pas(-1);
            if (e.key === 'ArrowRight') pas(1);
        });
    }

    // 10. Formulaire en étapes avec barre de progression ([data-stepper])
    document.querySelectorAll('[data-stepper]').forEach((form) => {
        const panels = Array.from(form.querySelectorAll('[data-step]'));
        const label = form.querySelector('[data-step-label]');
        const pct = form.querySelector('[data-step-pct]');
        const bar = form.querySelector('[data-step-bar]');
        let courant = Math.min(Math.max(parseInt(form.dataset.startStep || '1', 10) - 1, 0), panels.length - 1);

        const afficher = () => {
            panels.forEach((panel, i) => {
                panel.classList.toggle('hidden', i !== courant);
                panel.classList.toggle('flex', i === courant);
            });
            const pourcent = Math.round(((courant + 1) / panels.length) * 100);
            if (label) label.textContent = 'Étape ' + (courant + 1) + ' sur ' + panels.length + ' · ' + (panels[courant].dataset.titre || '');
            if (pct) pct.textContent = pourcent + ' %';
            if (bar) bar.style.width = pourcent + '%';
        };

        form.querySelectorAll('[data-step-next]').forEach((btn) => btn.addEventListener('click', () => {
            // On ne passe à l'étape suivante que si les champs de l'étape sont valides
            const champs = panels[courant].querySelectorAll('input, textarea, select');
            for (const champ of champs) {
                if (!champ.reportValidity()) return;
            }
            courant = Math.min(courant + 1, panels.length - 1);
            afficher();
        }));
        form.querySelectorAll('[data-step-prev]').forEach((btn) => btn.addEventListener('click', () => {
            courant = Math.max(courant - 1, 0);
            afficher();
        }));

        afficher();
    });
});
