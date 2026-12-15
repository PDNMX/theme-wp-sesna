/**
 * Modal de video de YouTube de los recursos de Riesgos e Inteligencia.
 *
 * Mismo patrón que script/organos-colegiados-video.js, apuntando al modal
 * #ri-video-modal / #ri-video-iframe de page-riesgos-inteligencia.php.
 */
document.addEventListener('DOMContentLoaded', function () {
    var videoModalEl = document.getElementById('ri-video-modal');
    if (!videoModalEl) return;
    var iframe = document.getElementById('ri-video-iframe');
    var title = document.getElementById('ri-video-modal-label');

    document.addEventListener('click', function(e) {
        var trigger = e.target.closest('[data-video-id]');
        if (!trigger) return;
        var targetAttr = trigger.getAttribute('data-modal-target');
        if (targetAttr && targetAttr !== '#ri-video-modal') return;

        e.preventDefault();
        var videoId = trigger.getAttribute('data-video-id') || '';
        var videoTitle = trigger.getAttribute('data-video-title') || 'Ver video';
        if (title) title.textContent = videoTitle;
        if (iframe && videoId) {
            iframe.src = 'https://www.youtube.com/embed/' + videoId + '?autoplay=1&rel=0';
        }
        if (window.sndModal) {
            window.sndModal.show(videoModalEl, trigger);
        }
    });

    videoModalEl.addEventListener('hidden.bs.modal', function () {
        if (iframe) iframe.src = '';
        if (title) title.textContent = 'Ver video';
    });
});
