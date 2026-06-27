document.addEventListener("DOMContentLoaded", () => {
  const serviceRows = document.querySelectorAll(".service-row-item");

  serviceRows.forEach((row) => {
    // Triggers beautifully on desktop hover or mobile touch taps
    const activateRow = () => {
      serviceRows.forEach((r) => r.classList.remove("active"));
      row.classList.add("active");
    };

    row.addEventListener("mouseenter", activateRow);
    row.addEventListener("click", activateRow);
  });
});

document.addEventListener("DOMContentLoaded", () => {
  const faqItems = document.querySelectorAll(".faq-item");

  faqItems.forEach((item) => {
    item.addEventListener("click", () => {
      // Ignore click actions if item is already active
      if (item.classList.contains("active")) return;

      // Close current open row
      faqItems.forEach((otherItem) => {
        otherItem.classList.remove("active");
        const otherIcon = otherItem.querySelector(".faq-toggle-icon");
        if (otherIcon) otherIcon.innerText = "+";
      });

      // Expand clicked row
      item.classList.add("active");
      const currentIcon = item.querySelector(".faq-toggle-icon");
      if (currentIcon) currentIcon.innerText = "—";
    });
  });
});

// Global Scroll Reveal Animation Observer
document.addEventListener("DOMContentLoaded", () => {
  const revealElements = document.querySelectorAll(".reveal");

  if ("IntersectionObserver" in window) {
    const revealObserver = new IntersectionObserver((entries, observer) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add("active");
          observer.unobserve(entry.target); // Stop observing once animated
        }
      });
    }, {
      root: null, // Viewport
      rootMargin: "0px 0px -80px 0px", // Trigger slightly before entering viewport
      threshold: 0.05 // Trigger when 5% of element is visible
    });

    revealElements.forEach((el) => {
      revealObserver.observe(el);
    });
  } else {
    // Fallback if IntersectionObserver is not supported
    revealElements.forEach((el) => {
      el.classList.add("active");
    });
  }
});

// Scroll to Top Button Functionality
document.addEventListener("DOMContentLoaded", () => {
  const scrollTopBtn = document.getElementById("scroll-to-top");
  if (scrollTopBtn) {
    window.addEventListener("scroll", () => {
      if (window.scrollY > 300) {
        scrollTopBtn.classList.add("visible");
      } else {
        scrollTopBtn.classList.remove("visible");
      }
    });

    scrollTopBtn.addEventListener("click", () => {
      window.scrollTo({
        top: 0,
        behavior: "smooth"
      });
    });
  }
});