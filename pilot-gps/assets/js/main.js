document.addEventListener('DOMContentLoaded', () => {

  const overlay = document.getElementById('overlay');
  const closeModal = document.querySelector('.closeModal');
  const slideAction = document.querySelector('.slide__action');
  const lang = document.querySelector('.lang');
  const iframe = overlay.querySelector('iframe');

  function toggleModal() {
    const targetElement = event.currentTarget;

    if (targetElement === slideAction) {
      const videoUrl = slideAction.getAttribute('data-video-url');

      iframe.src = videoUrl;
    } else {
      iframe.src = '';
    }

    overlay.classList.toggle('overlay--active');
  }

  if (overlay) {
    overlay.addEventListener('click', function(e) {
      if (e.target === this) toggleModal();
    });
  }

  if (slideAction) {
    slideAction.addEventListener('click', toggleModal);
  }

  if (closeModal) {
    closeModal.addEventListener('click', toggleModal);
  }

  if (lang) {
    lang.addEventListener('click', () => {
      lang.classList.toggle('lang--active');
    });
  }


});