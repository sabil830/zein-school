// CMS Sekolahku Plus — slider hero sederhana (tanpa library luar).
(function () {
  document.querySelectorAll('[data-plus-slider]').forEach(function (slider) {
    var slides = slider.querySelectorAll('.plus-slide');
    var dots = slider.querySelectorAll('[data-plus-dot]');
    if (slides.length < 2) return;
    var idx = 0, timer = null;
    function show(n) {
      idx = (n + slides.length) % slides.length;
      slides.forEach(function (s, i) { s.classList.toggle('active', i === idx); });
      dots.forEach(function (d, i) { d.classList.toggle('active', i === idx); });
    }
    function start() { timer = setInterval(function () { show(idx + 1); }, 5000); }
    function stop() { if (timer) clearInterval(timer); }
    dots.forEach(function (d, i) {
      d.addEventListener('click', function () { stop(); show(i); start(); });
    });
    slider.addEventListener('mouseenter', stop);
    slider.addEventListener('mouseleave', start);
    start();
  });
})();
