document.addEventListener('DOMContentLoaded', function () {
  const nav = document.querySelector('.navbar');
  const onScroll = () => {
    if (!nav) return;
    if (window.scrollY > 8) {
      nav.classList.add('shadow');
    } else {
      nav.classList.remove('shadow');
    }
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Enable Bootstrap tooltips if any
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.map(function (tooltipTriggerEl) {
    return new bootstrap.Tooltip(tooltipTriggerEl);
  });
});


