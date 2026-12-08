/**
 * Admin console shell behaviour: mobile drawer, nav filter, active item.
 * Plain JS, no dependencies, safe if the elements are absent.
 */
(function () {
  'use strict';

  function ready(fn) {
    if (document.readyState !== 'loading') fn();
    else document.addEventListener('DOMContentLoaded', fn);
  }

  ready(function () {
    var body = document.body;
    if (!body.classList.contains('mm-admin')) return;

    var toggle = document.querySelector('.mm-topbar__toggle');
    var backdrop = document.querySelector('.mm-rail-backdrop');
    var rail = document.querySelector('.mm-rail');

    function closeNav() {
      body.classList.remove('is-nav-open');
      if (toggle) toggle.setAttribute('aria-expanded', 'false');
    }

    function openNav() {
      body.classList.add('is-nav-open');
      if (toggle) toggle.setAttribute('aria-expanded', 'true');
    }

    if (toggle) {
      toggle.addEventListener('click', function () {
        body.classList.contains('is-nav-open') ? closeNav() : openNav();
      });
    }

    if (backdrop) backdrop.addEventListener('click', closeNav);

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeNav();
    });

    // Close the drawer after choosing a destination on small screens.
    if (rail) {
      rail.addEventListener('click', function (e) {
        if (e.target.closest('.mm-nav__item') && window.innerWidth < 992) closeNav();
      });
    }

    // Filter the rail by the text typed in the rail search box.
    var filter = document.querySelector('.mm-rail__filter input');
    if (filter && rail) {
      filter.addEventListener('input', function () {
        var q = filter.value.trim().toLowerCase();
        rail.querySelectorAll('.mm-nav__group').forEach(function (group) {
          var shown = 0;
          group.querySelectorAll('.mm-nav__item').forEach(function (item) {
            var match = !q || item.textContent.toLowerCase().indexOf(q) !== -1;
            item.style.display = match ? '' : 'none';
            if (match) shown++;
          });
          group.style.display = shown ? '' : 'none';
        });
      });

      filter.addEventListener('keydown', function (e) {
        if (e.key !== 'Enter') return;
        e.preventDefault();
        var first = rail.querySelector('.mm-nav__item');
        if (first) first.click();
      });
    }

    // Keep the current page visible in a long rail.
    var active = rail ? rail.querySelector('.mm-nav__item.is-active') : null;
    if (active && active.scrollIntoView) {
      var scroller = active.closest('.mm-rail__scroll');
      if (scroller) {
        var top = active.offsetTop - scroller.offsetTop - scroller.clientHeight / 2;
        scroller.scrollTop = Math.max(0, top);
      }
    }
  });
})();
