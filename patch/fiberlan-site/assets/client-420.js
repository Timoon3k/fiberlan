(() => {
  'use strict';
  const el = document.getElementById('fl420-intro');
  if (!el || matchMedia('(prefers-reduced-motion: reduce)').matches || document.visibilityState === 'hidden') return;
  const key = 'fiberlan-intro-420';
  const force = new URLSearchParams(location.search).get('intro') === '1';
  try { if (!force && sessionStorage.getItem(key)) return; } catch (_) {}
  const count = el.querySelector('.fl420-count');
  const skip = el.querySelector('.fl420-skip');
  let done = false, raf = 0, timer = 0, fallback = 0;
  const previous = document.activeElement;
  const onKey = e => { if (e.key === 'Escape') { e.preventDefault(); close(); } else if (e.key === 'Tab' && !done) { e.preventDefault(); skip.focus(); } };
  const finish = () => { el.hidden = true; el.classList.remove('fl420-active', 'fl420-out'); if (document.activeElement === skip && previous && previous !== document.body && previous.isConnected) previous.focus({preventScroll:true}); };
  function close() {
    if (done) return; done = true;
    cancelAnimationFrame(raf); clearTimeout(timer); clearTimeout(fallback);
    document.removeEventListener('keydown', onKey);
    count.textContent = '20'; el.classList.add('fl420-out');
    setTimeout(finish, 500);
  }
  el.hidden = false;
  if (getComputedStyle(el).position !== 'fixed') { el.hidden = true; return; }
  try { sessionStorage.setItem(key, '1'); } catch (_) {}
  count.textContent = '0'; el.classList.add('fl420-active');
  skip.addEventListener('click', close, {once:true}); document.addEventListener('keydown', onKey);
  skip.focus({preventScroll:true});
  const start = performance.now();
  function tick(now) {
    if (done) return;
    const p = Math.min(1, Math.max(0, (now - start - 300) / 1500));
    count.textContent = String(Math.floor(20 * (1 - Math.pow(1-p, 2))));
    if (p < 1) raf = requestAnimationFrame(tick); else count.textContent = '20';
  }
  raf = requestAnimationFrame(tick); timer = setTimeout(close, 2200); fallback = setTimeout(close, 2700);
})();
