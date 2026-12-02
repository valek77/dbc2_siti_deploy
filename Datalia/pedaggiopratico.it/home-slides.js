const showcase = document.querySelector('[data-home-showcase]');

if (showcase) {
  const title = showcase.querySelector('[data-home-title]');
  const description = showcase.querySelector('[data-home-description]');
  const motion = window.matchMedia('(prefers-reduced-motion: reduce)');
  const messages = [
    [title.textContent, description.textContent],
    ['Dall’autostrada alla sosta.', 'Scopri come funzionano il telepedaggio e i parcheggi convenzionati per i tuoi viaggi di lavoro.'],
    ['Le spese della flotta, in ordine.', 'Verifica transiti, soste e fatture dei veicoli aziendali dagli strumenti previsti dal tuo contratto.'],
  ];
  let current = 0;
  let timer;

  function showMessage(index) {
    current = index;
    [title.textContent, description.textContent] = messages[index];

    if (!motion.matches && typeof title.animate === 'function') {
      const frames = [{ opacity: 0, transform: 'translateY(10px)' }, { opacity: 1, transform: 'translateY(0)' }];
      [title, description].forEach(element => element.animate(frames, { duration: 360, easing: 'ease-out' }));
    }
  }

  function updatePlayback() {
    window.clearInterval(timer);
    if (!document.hidden) {
      timer = window.setInterval(() => showMessage((current + 1) % messages.length), 6000);
    }
  }

  document.addEventListener('visibilitychange', updatePlayback);
  updatePlayback();
}
