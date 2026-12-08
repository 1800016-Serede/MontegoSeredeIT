/* ==========================================================================
   Homepage departure board
   Rotates the rows of the hero board so the first fare keeps changing, the way
   a split-flap board does. Everything is progressive: without this file the
   server-rendered rows simply stay put, which is a perfectly good board.
   ========================================================================== */

(function () {
  'use strict';

  var ROTATE_MS = 5500;
  var FLIP_MS = 520;

  function init() {
    var board = document.querySelector('[data-mm-board]');
    if (!board) {
      return;
    }

    var list = board.querySelector('[data-mm-board-rows]');
    if (!list || list.children.length < 2) {
      return;
    }

    // Respect the visitor's motion preference: no rotation at all.
    var motionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (motionQuery.matches) {
      return;
    }

    var timer = null;
    var visible = true;
    var flipping = false;

    function rotate() {
      if (flipping || !visible || document.hidden || list.children.length < 2) {
        return;
      }

      var first = list.firstElementChild;
      if (!first) {
        return;
      }

      flipping = true;
      first.classList.add('is-flipping');

      window.setTimeout(function () {
        first.classList.remove('is-flipping');
        list.appendChild(first);
        flipping = false;
      }, FLIP_MS);
    }

    function start() {
      if (!timer) {
        timer = window.setInterval(rotate, ROTATE_MS);
      }
    }

    function stop() {
      if (timer) {
        window.clearInterval(timer);
        timer = null;
      }
    }

    // Only animate while the board is actually on screen.
    if ('IntersectionObserver' in window) {
      new IntersectionObserver(function (entries) {
        visible = entries[0] ? entries[0].isIntersecting : true;
        if (visible) {
          start();
        } else {
          stop();
        }
      }, { threshold: 0.25 }).observe(board);
    } else {
      start();
    }

    document.addEventListener('visibilitychange', function () {
      if (document.hidden) {
        stop();
      } else if (visible) {
        start();
      }
    });

    window.addEventListener('pagehide', stop);

    // Turning reduced motion on mid-session stops the rotation.
    if (motionQuery.addEventListener) {
      motionQuery.addEventListener('change', function (event) {
        if (event.matches) {
          stop();
        } else {
          start();
        }
      });
    }
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
