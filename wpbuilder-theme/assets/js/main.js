/* wpbuilder — landing page interactions (vanilla JS, no React) */
(function () {
  'use strict';

  document.addEventListener('DOMContentLoaded', function () {

    /* ---------- FAQ accordion (one open at a time) ---------- */
    var faqItems = document.querySelectorAll('.cd-acc-item');
    faqItems.forEach(function (item) {
      var q = item.querySelector('.cd-acc-q');
      if (!q) return;
      q.addEventListener('click', function () {
        var isOpen = item.classList.contains('is-open');
        faqItems.forEach(function (other) {
          other.classList.remove('is-open');
          var a = other.querySelector('.cd-acc-a');
          if (a) a.hidden = true;
          var ic = other.querySelector('.cd-acc-q .ic');
          if (ic) ic.textContent = '+';
        });
        if (!isOpen) {
          item.classList.add('is-open');
          var a = item.querySelector('.cd-acc-a');
          if (a) a.hidden = false;
          var ic = q.querySelector('.ic');
          if (ic) ic.textContent = '−';
        }
      });
    });

    /* ---------- Special Offer: gift list toggle ---------- */
    var giftToggle = document.querySelector('.cd-gift-toggle');
    var giftList = document.querySelector('.cd-gift-list');
    if (giftToggle && giftList) {
      giftToggle.addEventListener('click', function () {
        var open = !giftList.hidden;
        giftList.hidden = open;
        var ic = giftToggle.querySelector('.ic');
        var label = giftToggle.querySelector('.cd-gift-label');
        if (open) {
          if (ic) ic.textContent = '+';
          if (label) label.textContent = 'ดูรายละเอียดของแถมทั้งหมด';
        } else {
          if (ic) ic.textContent = '−';
          if (label) label.textContent = 'ซ่อนรายละเอียดของแถม';
        }
      });
    }

    /* ---------- RTB count-up numbers (animate once on scroll into view) ---------- */
    var counters = document.querySelectorAll('.cd-rtb-card .num[data-value]');
    var animated = [];
    function animateCounter(el) {
      var target = parseInt(el.getAttribute('data-value'), 10) || 0;
      var suffix = el.getAttribute('data-suffix') || '';
      var duration = 1400;
      var start = Date.now();
      var id = setInterval(function () {
        var t = Math.min((Date.now() - start) / duration, 1);
        var eased = 1 - Math.pow(1 - t, 3); // easeOutCubic
        el.textContent = Math.round(eased * target) + suffix;
        if (t >= 1) clearInterval(id);
      }, 30);
    }
    function checkCounters() {
      var vh = window.innerHeight || document.documentElement.clientHeight;
      counters.forEach(function (el) {
        if (animated.indexOf(el) !== -1) return;
        var r = el.getBoundingClientRect();
        if (r.top < vh * 0.85 && r.bottom > 0) {
          animated.push(el);
          animateCounter(el);
        }
      });
      if (animated.length === counters.length) {
        window.removeEventListener('scroll', checkCounters);
      }
    }
    if (counters.length) {
      checkCounters();
      window.addEventListener('scroll', checkCounters, { passive: true });
    }

  });
})();
