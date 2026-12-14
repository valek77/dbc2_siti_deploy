const backLink = document.querySelector('[data-back-link]');

if (backLink && document.referrer) {
  const previous = new URL(document.referrer);
  const current = new URL(location.href);
  const siteDirectory = new URL('.', current);
  previous.hash = '';
  current.hash = '';

  if (previous.origin === current.origin &&
      new URL('.', previous).pathname === siteDirectory.pathname &&
      previous.href !== current.href) {
    backLink.href = previous.href;

    backLink.addEventListener('click', event => {
      if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

      const entries = window.navigation?.entries();
      const priorEntry = entries?.[window.navigation.currentEntry.index - 1];
      if (!priorEntry?.url) return;

      const priorUrl = new URL(priorEntry.url);
      priorUrl.hash = '';
      if (priorUrl.href === previous.href) {
        event.preventDefault();
        history.back();
      }
    });
  }
}
