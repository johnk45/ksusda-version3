(() => {
  const loader = document.querySelector('.welcome-loader');

  if (!loader) {
    return;
  }

  const hideDelay = 10000;

  window.setTimeout(() => {
    loader.classList.add('is-hidden');
    window.setTimeout(() => loader.remove(), 700);
  }, hideDelay);
})();
