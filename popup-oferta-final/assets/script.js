(function () {
    let shown = sessionStorage.getItem('popupOfertaShown');


    function showPopup() {
        if (shown || !popupOferta.image || !popupOferta.enabled) return;
      

        const popup = document.getElementById('popup-oferta');
        const img = document.getElementById('popup-oferta-img');
        const link = document.getElementById('popup-oferta-link');

        img.src = popupOferta.image;
        link.href = popupOferta.link || '#';

        popup.classList.add('popup-visible');
        sessionStorage.setItem('popupOfertaShown', 'yes');
    }

    let scrolled = false;
    window.addEventListener('scroll', () => {
        if (!scrolled) {
            scrolled = true;
            setTimeout(showPopup, 300);
        }
    });


    document.addEventListener('DOMContentLoaded', () => {
        const popup = document.getElementById('popup-oferta');
        if (!popup) return;

        popup.addEventListener('click', (e) => {
            if (e.target === popup || e.target.classList.contains('popup-close')) {
                popup.classList.remove('popup-visible');
            }
        });
    });
})();