document.addEventListener('DOMContentLoaded', () => {

  const overlay = document.getElementById('overlay');
  const closeModal = document.querySelector('.closeModal');
  const slideAction = document.querySelector('.slide__action');
  const lang = document.querySelector('.lang');

  function toggleModal() {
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