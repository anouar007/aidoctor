// UI enhancements for AIDoctor
// Smooth scroll for anchor links
document.addEventListener('DOMContentLoaded', function () {
  // Smooth scroll for any anchor links with hashes
  document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
    anchor.addEventListener('click', function (e) {
      const targetId = this.getAttribute('href').substring(1);
      const target = document.getElementById(targetId);
      if (target) {
        e.preventDefault();
        target.scrollIntoView({ behavior: 'smooth' });
      }
    });
  });

  // Add subtle hover pulse to primary buttons
  const primaryButtons = document.querySelectorAll('.btn-primary');
  primaryButtons.forEach(function (btn) {
    btn.addEventListener('mouseenter', function () {
      this.classList.add('pulse');
    });
    btn.addEventListener('mouseleave', function () {
      this.classList.remove('pulse');
    });
  });
});

// CSS for pulse effect (inject via style tag)
const style = document.createElement('style');
style.innerHTML = `
@keyframes pulseAnim {
  0% { transform: scale(1); }
  50% { transform: scale(1.03); }
  100% { transform: scale(1); }
}
.pulse { animation: pulseAnim 0.8s ease-in-out infinite; }
`;
document.head.appendChild(style);
