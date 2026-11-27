/**
 * Custom JavaScript for Vashu International Hotel
 */
document.addEventListener('DOMContentLoaded', function () {
  // 1. Mobile Menu Auto-Close on link click
  var mobileLinks = document.querySelectorAll('#mobile-menu a, .mean-nav a');
  if (mobileLinks.length > 0) {
    mobileLinks.forEach(function (link) {
      link.addEventListener('click', function () {
        var meanClose = document.querySelector('.meanmenu-reveal.meanclose');
        if (meanClose) {
          meanClose.click();
        }
      });
    });
  }

  // Helper to safely clear #booking hash from URL
  function clearBookingHash() {
    if (window.location.hash === '#booking' || window.location.hash === '#book') {
      if (window.history && window.history.replaceState) {
        window.history.replaceState(null, null, window.location.pathname + window.location.search);
      } else {
        window.location.hash = '';
      }
    }
  }

  // Hook into Bootstrap modal hidden event
  if (window.jQuery) {
    jQuery('#bookingModal').on('hidden.bs.modal', function() {
      clearBookingHash();
    });
  }
});
