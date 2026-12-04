/**
 * Home hero: zero frame (map + mission) ↔ one static 5-tile featured mosaic.
 * Right once → featured news; left once → zero. No further slides.
 * Mount: [data-home-hero]
 * WP later: pool = latest posts with tag/meta «featured».
 */
(function (global) {
  'use strict';

  var HINT_LABEL = 'Новини Асоціації';

  function featuredPool() {
    var raw = (typeof global.AcsoData !== 'undefined' && Array.isArray(global.AcsoData.newsMosaicPool))
      ? global.AcsoData.newsMosaicPool
      : (global.AcsoNewsMosaic && global.AcsoNewsMosaic.DEFAULT_POOL) || [];
    var featured = raw.filter(function (item) { return !!item.featured; });
    return featured.slice(0, 5);
  }

  function initHomeHeroNews() {
    var hero = document.querySelector('[data-home-hero]');
    if (!hero || !global.AcsoNewsMosaic) return null;

    var zero = hero.querySelector('[data-home-hero-zero]');
    var mosaicWrap = hero.querySelector('[data-home-hero-mosaic]');
    var mosaicRoot = hero.querySelector('[data-news-mosaic-hero]');
    var controls = hero.querySelector('[data-home-hero-controls]');
    var prevBtn = hero.querySelector('[data-mosaic-prev]');
    var nextBtn = hero.querySelector('[data-mosaic-next]');
    var hint = hero.querySelector('[data-mosaic-hint]');
    if (!mosaicRoot || !mosaicWrap || !controls || !nextBtn) return null;

    var live = false;
    var mosaicApi = null;

    function setHint() {
      if (hint) hint.textContent = HINT_LABEL;
    }

    function setZeroControls() {
      if (prevBtn) prevBtn.disabled = true;
      if (nextBtn) nextBtn.disabled = false;
      setHint();
    }

    function showZeroFrame() {
      live = false;
      if (mosaicApi) {
        mosaicApi.destroy();
        mosaicApi = null;
      }
      hero.classList.remove('is-live');
      if (zero) {
        zero.hidden = false;
        zero.setAttribute('aria-hidden', 'false');
      }
      mosaicWrap.hidden = true;
      mosaicWrap.setAttribute('aria-hidden', 'true');
      setZeroControls();
      nextBtn.addEventListener('click', onZeroNext);
    }

    function enterNewsMode() {
      if (live) return;
      var pool = featuredPool();
      if (!pool.length) return;

      live = true;
      nextBtn.removeEventListener('click', onZeroNext);
      hero.classList.add('is-live');
      if (zero) {
        zero.hidden = true;
        zero.setAttribute('aria-hidden', 'true');
      }
      mosaicWrap.hidden = false;
      mosaicWrap.setAttribute('aria-hidden', 'false');
      if (mosaicApi) {
        mosaicApi.destroy();
        mosaicApi = null;
      }
      mosaicApi = global.AcsoNewsMosaic.mount(mosaicRoot, {
        pool: pool,
        autoplayMs: 0,
        staticFrame: true,
        hintText: HINT_LABEL,
        controlsRoot: controls,
        prevBtn: prevBtn,
        nextBtn: nextBtn,
        hint: hint,
        keyTarget: hero,
        onReachStart: showZeroFrame,
      });
      setHint();
    }

    function onZeroNext(e) {
      e.preventDefault();
      enterNewsMode();
    }

    nextBtn.addEventListener('click', onZeroNext);
    hero.addEventListener('keydown', function (e) {
      if (live) return;
      if (e.key === 'ArrowRight') enterNewsMode();
    });
    if (!hero.hasAttribute('tabindex')) hero.setAttribute('tabindex', '0');
    setZeroControls();

    return { enterNewsMode: enterNewsMode, showZeroFrame: showZeroFrame };
  }

  function initNewsMosaicPages() {
    if (!global.AcsoNewsMosaic) return;
    document.querySelectorAll('[data-news-mosaic]:not([data-news-mosaic-hero])').forEach(function (root) {
      global.AcsoNewsMosaic.mount(root);
    });
  }

  global.AcsoHomeHero = {
    init: initHomeHeroNews,
    initArchiveMosaics: initNewsMosaicPages,
  };
})(typeof window !== 'undefined' ? window : this);
