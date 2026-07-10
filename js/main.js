document.addEventListener('DOMContentLoaded', function () {


    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(function (alert) {
        setTimeout(function () {
            alert.style.transition = 'opacity 0.6s ease';
            alert.style.opacity = '0';
            setTimeout(function () {
                alert.style.display = 'none';
            }, 600);
        }, 4000);
    });



    const filterBtns = document.querySelectorAll('.filter-btn[data-category]');
    const placeCards = document.querySelectorAll('.place-card[data-category]');
    const resultCount = document.getElementById('resultCount');

    if (filterBtns.length > 0 && placeCards.length > 0) {
        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function (e) {
                e.preventDefault();

                const selected = btn.getAttribute('data-category');


                filterBtns.forEach(function (b) { b.classList.remove('active'); });
                btn.classList.add('active');


                let visibleCount = 0;
                placeCards.forEach(function (card) {
                    const cardCat = card.getAttribute('data-category');
                    const show = (selected === 'all' || cardCat === selected);
                    card.style.transition = 'opacity 0.3s ease';

                    if (show) {
                        card.style.display = '';
                        setTimeout(function () { card.style.opacity = '1'; }, 10);
                        visibleCount++;
                    } else {
                        card.style.opacity = '0';
                        setTimeout(function () { card.style.display = 'none'; }, 300);
                    }
                });


                if (resultCount) {
                    const label = selected === 'all' ? 'all categories' : selected;
                    resultCount.innerHTML =
                        'Showing <strong>' + visibleCount + '</strong> place' +
                        (visibleCount !== 1 ? 's' : '') +
                        (selected !== 'all' ? ' in <strong>' + label + '</strong>' : '');
                }
            });
        });
    }



    const scrollBtn = document.getElementById('scrollTopBtn');
    if (scrollBtn) {
        window.addEventListener('scroll', function () {
            if (window.scrollY > 300) {
                scrollBtn.style.display = 'flex';
            } else {
                scrollBtn.style.display = 'none';
            }
        });

        scrollBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }



    const currentPage = window.location.pathname.split('/').pop() || 'index.php';
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(function (link) {
        const href = link.getAttribute('href');
        if (href && href.includes(currentPage)) {
            link.classList.add('active');
        }
    });


    const textareas = document.querySelectorAll('textarea.form-control[data-maxlength]');
    textareas.forEach(function (ta) {
        const max = parseInt(ta.getAttribute('data-maxlength')) || 500;
        const counter = document.createElement('div');
        counter.style.cssText = 'font-size:12px;color:var(--text-light);text-align:right;margin-top:4px;';
        counter.textContent = ta.value.length + ' / ' + max + ' characters';
        ta.parentNode.insertBefore(counter, ta.nextSibling);

        ta.addEventListener('input', function () {
            const len = ta.value.length;
            counter.textContent = len + ' / ' + max + ' characters';
            counter.style.color = len > max ? 'var(--danger)' : 'var(--text-light)';
        });
    });



    const dangerForms = document.querySelectorAll('form[data-confirm]');
    dangerForms.forEach(function (form) {
        form.addEventListener('submit', function (e) {
            const msg = form.getAttribute('data-confirm');
            if (!confirm(msg)) {
                e.preventDefault();
            }
        });
    });



    const planBadges = document.querySelectorAll('.plan-badge');
    planBadges.forEach(function (badge) {
        const count = parseInt(badge.textContent.trim());
        badge.style.display = (count > 0) ? 'inline-block' : 'none';
    });



    const placeImages = document.querySelectorAll('.place-card-img img, .detail-hero img');
    placeImages.forEach(function (img) {
        img.addEventListener('error', function () {
            img.style.display = 'none';
        });
    });

});
