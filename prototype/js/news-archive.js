/**
 * News archive: live search (from 3 characters, or when cleared), direction chips and
 * resource centre select, pagination without a full page reload. Works on the server-rendered archive;
 * without JS the GET form and links still work.
 *
 * Mount: [data-news-search] form, [data-news-results] block, [data-news-chips] (optional),
 * [data-news-center] select (optional, its name is the query parameter).
 */
(function () {
  'use strict';

  var MIN_CHARS = 3;
  var DEBOUNCE_MS = 300;

  function init() {
    var form = document.querySelector('[data-news-search]');
    var results = document.querySelector('[data-news-results]');
    var chips = document.querySelector('[data-news-chips]');
    if (!form || !results) return;

    var input = form.querySelector('input[name="q"]');
    var hiddenDirection = form.querySelector('input[name="direction"]');
    var center = document.querySelector('[data-news-center]');
    var state = {
      q: input ? input.value.trim() : '',
      direction: hiddenDirection ? hiddenDirection.value : '',
      center: center ? center.value : ''
    };
    var shownQuery = state.q;
    var timer = null;

    function urlFor() {
      var u = new URL(form.getAttribute('action'), window.location.href);
      u.search = '';
      if (state.q) u.searchParams.set('q', state.q);
      if (state.direction) u.searchParams.set('direction', state.direction);
      if (center && state.center) u.searchParams.set(center.name, state.center);
      return u;
    }

    function load(url, mode) {
      results.classList.add('is-loading');
      fetch(url.href, { credentials: 'same-origin' })
        .then(function (response) {
          if (!response.ok) throw new Error('HTTP ' + response.status);
          return response.text();
        })
        .then(function (html) {
          var doc = new DOMParser().parseFromString(html, 'text/html');
          var nextResults = doc.querySelector('[data-news-results]');
          var nextChips = doc.querySelector('[data-news-chips]');
          if (nextResults) results.innerHTML = nextResults.innerHTML;
          if (chips && nextChips) chips.innerHTML = nextChips.innerHTML;
          if (mode === 'push') {
            history.pushState(null, '', url.href);
          } else {
            history.replaceState(null, '', url.href);
          }
          shownQuery = state.q;
          results.classList.remove('is-loading');
        })
        .catch(function () {
          window.location.href = url.href;
        });
    }

    function refresh(mode) {
      state.q = input ? input.value.trim() : '';
      state.center = center ? center.value : '';
      if (hiddenDirection) hiddenDirection.value = state.direction;
      load(urlFor(), mode);
    }

    if (input) {
      input.addEventListener('input', function () {
        var value = input.value.trim();
        clearTimeout(timer);
        if (value === shownQuery) return;
        if (value.length !== 0 && value.length < MIN_CHARS) return;
        timer = setTimeout(function () { refresh('replace'); }, DEBOUNCE_MS);
      });
    }

    if (center) {
      center.addEventListener('change', function () {
        clearTimeout(timer);
        refresh('push');
      });
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault();
      clearTimeout(timer);
      refresh('push');
    });

    if (chips) {
      chips.addEventListener('click', function (event) {
        var link = event.target.closest('a.chip');
        if (!link) return;
        event.preventDefault();
        state.direction = new URL(link.href).searchParams.get('direction') || '';
        clearTimeout(timer);
        refresh('push');
      });
    }

    results.addEventListener('click', function (event) {
      var link = event.target.closest('.pagination a');
      if (!link) return;
      event.preventDefault();
      load(new URL(link.href), 'push');
    });

    window.addEventListener('popstate', function () {
      window.location.reload();
    });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', init);
  } else {
    init();
  }
})();
