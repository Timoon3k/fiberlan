(() => {
  'use strict';
  if (window.__fl4176Measure || !('HTMLDialogElement' in window)) return;
  window.__fl4176Measure = true;
  const isHeading = h => /^(Przykładowe pomiary\b|(Sample|Example|Examples of|Typical) (test |optical )?(measurements|test results|measurement reports)\b)/iu.test(h.textContent.trim());
  // Detect existing Gutenberg markup even when the heading is in a nested group.
  const mark = () => {
    document.querySelectorAll('main h2,main h3,main h4,.wp-block-post-content h2,.wp-block-post-content h3').forEach(h => {
      if (!isHeading(h)) return;
      const marked = h.closest('.fl4176-measurements');
      if (marked && marked.querySelector('.wp-block-image img,.wp-block-gallery img')) return;
      let p = h.parentElement;
      while (p && !p.matches('main,.wp-block-post-content,body')) {
        if (p.querySelector('.wp-block-image img,.wp-block-gallery img')) { p.classList.add('fl4176-measurements'); return; }
        const next = p.nextElementSibling;
        if (next && next.matches('.wp-block-gallery,.wp-block-image') && next.querySelector('img')) { next.classList.add('fl4176-measurements'); return; }
        p = p.parentElement;
      }
    });
  };
  let dialog, image, stage, zoom, original, trigger;
  const en = document.documentElement.lang.toLowerCase().startsWith('en');
  const text = en ? { title:'Measurement preview', zoom:'Actual size', fit:'Fit to screen', original:'Open original', close:'Close' } : {title:'Podgląd pomiaru',zoom:'Rozmiar 1:1',fit:'Dopasuj do ekranu',original:'Otwórz oryginał',close:'Zamknij'};
  function build() {
    dialog = document.createElement('dialog'); dialog.className='fl4176-measure-dialog'; dialog.setAttribute('aria-label', text.title);
    const toolbar=document.createElement('div'); toolbar.className='fl4176-measure-toolbar';
    zoom=document.createElement('button'); zoom.type='button'; zoom.textContent=text.zoom; zoom.setAttribute('aria-pressed','false');
    original=document.createElement('a'); original.textContent=text.original; original.target='_blank'; original.rel='noopener noreferrer';
    const close=document.createElement('button'); close.type='button'; close.textContent=text.close;
    stage=document.createElement('div'); stage.className='fl4176-measure-stage'; image=document.createElement('img'); stage.append(image);
    toolbar.append(zoom,original,close); dialog.append(toolbar,stage); document.body.append(dialog);
    zoom.addEventListener('click', () => { const on=stage.classList.toggle('is-original'); zoom.textContent=on?text.fit:text.zoom; zoom.setAttribute('aria-pressed',String(on)); stage.scrollTop=stage.scrollLeft=0; });
    close.addEventListener('click',()=>dialog.close());
    dialog.addEventListener('click',e=>{ if(e.target===dialog) dialog.close(); });
    dialog.addEventListener('close',()=>{ image.removeAttribute('src'); if(trigger && trigger.isConnected) trigger.focus({preventScroll:true}); });
  }
  function source(img) {
    const a=img.closest('a[href]'); const href=a && /\.(avif|webp|png|jpe?g|gif)(?:[?#]|$)/i.test(a.href)?a.href:'';
    const src=img.dataset.fl4176Full || href || img.currentSrc || img.src;
    try {const url=new URL(src,document.baseURI);return /^https?:$/.test(url.protocol)?url.href:'';} catch{return '';}
  }
  function show(img,focus) {
    const src=source(img); if(!src) return false;
    if(!dialog) build(); trigger=focus;
    stage.classList.remove('is-original'); zoom.textContent=text.zoom; zoom.setAttribute('aria-pressed','false');
    image.alt=img.alt||text.title; image.src=src; original.href=src;
    if(!dialog.open) dialog.showModal(); stage.scrollTop=stage.scrollLeft=0; return true;
  }
  document.addEventListener('click', e => {
    if(e.button!==0 || e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || !(e.target instanceof Element)) return;
    const region=e.target.closest('.fl4176-measurements'); if(!region) return;
    const figure=e.target.closest('.wp-block-image'); if(!figure) return;
    const hit=e.target.closest('img,button,a'); if(!hit) return;
    const img=figure.querySelector('img'); if(!img) return;
    if(show(img,hit)){e.preventDefault();e.stopImmediatePropagation();}
  },true);
  function init() {
    mark();
    // Unlinked images also receive a keyboard-operable control.
    document.querySelectorAll('.fl4176-measurements .wp-block-image img').forEach(img=>{
      const fig=img.closest('.wp-block-image'); if(!fig || fig.querySelector('button,a[href]')) return;
      img.tabIndex=0; img.setAttribute('role','button'); img.setAttribute('aria-label',text.title+(img.alt?': '+img.alt:''));
      img.addEventListener('keydown',e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();show(img,img);}});
    });
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',init,{once:true}); else init();
})();
