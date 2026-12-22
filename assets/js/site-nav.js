/*
 * Mobile menu (header.php). Loaded on every page from <head>.
 *
 * The home, contact, legal and NCR city pages are rendered by the design-component (React)
 * runtime, which drops inline onclick="..." strings (React error #231), so the menu button never
 * worked there. One delegated listener on document works on those pages and on the
 * server-rendered ones alike, and the open state is a class on <html>, outside React's tree,
 * so a re-render cannot reset it.
 */
(function () {
  var root = document.documentElement;

  function isOpen() { return root.classList.contains('nav-open'); }

  function setOpen(open) {
    if (open) root.classList.add('nav-open'); else root.classList.remove('nav-open');
    var btns = document.querySelectorAll('[data-nav-toggle]');
    for (var i = 0; i < btns.length; i++) {
      btns[i].setAttribute('aria-expanded', open ? 'true' : 'false');
      btns[i].setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
    }
  }

  document.addEventListener('click', function (e) {
    var t = e.target;
    if (!t || !t.closest) return;
    if (t.closest('[data-nav-toggle]')) { setOpen(!isOpen()); return; }
    if (!isOpen()) return;
    if (t.closest('#mobile-menu a')) { setOpen(false); return; }  // a link was chosen (also same-page links like /#about)
    if (!t.closest('.hdr')) setOpen(false);                       // tap outside the header
  });

  document.addEventListener('keydown', function (e) {
    if ((e.key === 'Escape' || e.key === 'Esc') && isOpen()) {
      setOpen(false);
      var b = document.querySelector('[data-nav-toggle]');
      if (b) b.focus();
    }
  });

  // Back at desktop width the toggle is hidden: close the panel so it is not left open.
  if (window.matchMedia) {
    var mq = window.matchMedia('(min-width: 1081px)');
    var onChange = function () { if (mq.matches && isOpen()) setOpen(false); };
    if (mq.addEventListener) mq.addEventListener('change', onChange); else if (mq.addListener) mq.addListener(onChange);
  }
})();

/*
 * Arriving with a #fragment from another page (the footer's /#services, the menu's /#about): on the
 * design-component pages that section is drawn by the runtime after load, so the browser's own jump
 * to the fragment finds nothing and the visitor lands at the top. Jump once the section is drawn, and
 * again while the page settles, unless the visitor has started scrolling. Pages whose section is
 * already there (server-rendered ones) are left to the browser.
 */
(function () {
  var id;
  try { id = decodeURIComponent(location.hash.slice(1)); } catch (e) { return; }
  if (!id || !document.querySelectorAll) return;
  var nav = window.performance && performance.getEntriesByType ? performance.getEntriesByType('navigation')[0] : null;
  if (nav && (nav.type === 'reload' || nav.type === 'back_forward')) return;   // the browser restores the old scroll position

  function drawn() {
    var els = document.querySelectorAll('[id="' + id.replace(/["\\]/g, '\\$&') + '"]');
    for (var i = 0; i < els.length; i++) if (els[i].getClientRects().length) return els[i];
    return null;
  }
  if (drawn()) return;

  var root = document.documentElement, moved = false, found = false, start = Date.now(), obs = null;
  function stopWatching() { if (obs) { obs.disconnect(); obs = null; } }
  ['wheel', 'touchmove', 'keydown', 'mousedown'].forEach(function (ev) {
    window.addEventListener(ev, function () { moved = true; }, { passive: true, once: true });
  });
  function jump() {
    if (moved) return;
    var el = drawn();
    if (!el) return;
    var prev = root.style.scrollBehavior;
    root.style.scrollBehavior = 'auto';           // land on it, do not animate a long scroll
    el.scrollIntoView();                          // honours scroll-margin-top under the sticky header
    root.style.scrollBehavior = prev;
    if (!found) {
      found = true;
      stopWatching();
      setTimeout(jump, 400); setTimeout(jump, 1200);   // fonts and images above it can still move it
    }
  }
  if (window.MutationObserver) {
    obs = new MutationObserver(function () {
      if (Date.now() - start > 10000) { stopWatching(); return; }
      jump();
    });
    obs.observe(root, { childList: true, subtree: true });
  }
  window.addEventListener('load', function () { jump(); setTimeout(stopWatching, 3000); });
})();
