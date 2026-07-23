(() => {
  const header = document.querySelector("[data-header]");
  const toggle = document.querySelector("[data-nav-toggle]");
  const mobileNav = document.querySelector("[data-mobile-nav]");

  const onScroll = () => {
    if (!header) return;
    header.classList.toggle("is-scrolled", window.scrollY > 12);
  };
  onScroll();
  window.addEventListener("scroll", onScroll, { passive: true });

  if (toggle && mobileNav) {
    toggle.addEventListener("click", () => {
      const open = mobileNav.hasAttribute("hidden");
      if (open) {
        mobileNav.removeAttribute("hidden");
        toggle.setAttribute("aria-expanded", "true");
      } else {
        mobileNav.setAttribute("hidden", "");
        toggle.setAttribute("aria-expanded", "false");
      }
    });
    mobileNav.querySelectorAll("a").forEach((link) => {
      link.addEventListener("click", () => {
        mobileNav.setAttribute("hidden", "");
        toggle.setAttribute("aria-expanded", "false");
      });
    });
  }

  const reveals = document.querySelectorAll(".reveal");
  if ("IntersectionObserver" in window) {
    const io = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add("is-visible");
            io.unobserve(entry.target);
          }
        });
      },
      { threshold: 0.12, rootMargin: "0px 0px -40px 0px" }
    );
    reveals.forEach((el) => io.observe(el));
  } else {
    reveals.forEach((el) => el.classList.add("is-visible"));
  }

  document.querySelectorAll("[data-tabs]").forEach((tabs) => {
    const buttons = tabs.querySelectorAll("[data-tab]");
    const panels = tabs.querySelectorAll("[data-panel]");
    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.getAttribute("data-tab");
        buttons.forEach((b) => {
          b.classList.toggle("is-active", b === btn);
          b.setAttribute("aria-selected", b === btn ? "true" : "false");
        });
        panels.forEach((panel) => {
          const match = panel.getAttribute("data-panel") === id;
          panel.classList.toggle("is-active", match);
          if (match) panel.removeAttribute("hidden");
          else panel.setAttribute("hidden", "");
        });
      });
    });
  });

  const serviceTabs = document.querySelector("[data-service-tabs]");
  if (serviceTabs) {
    const buttons = serviceTabs.querySelectorAll("[data-service-tab]");
    const panels = document.querySelectorAll("[data-service-panel]");
    buttons.forEach((btn) => {
      btn.addEventListener("click", () => {
        const id = btn.getAttribute("data-service-tab");
        buttons.forEach((b) => b.classList.toggle("is-active", b === btn));
        panels.forEach((panel) => {
          const match = panel.getAttribute("data-service-panel") === id;
          panel.classList.toggle("is-active", match);
          if (match) panel.removeAttribute("hidden");
          else panel.setAttribute("hidden", "");
        });
      });
    });
  }

  if (window.Swiper && document.querySelector("[data-testimonials]")) {
    // eslint-disable-next-line no-new
    new Swiper("[data-testimonials]", {
      slidesPerView: 1.05,
      spaceBetween: 18,
      centeredSlides: true,
      loop: true,
      pagination: { el: ".swiper-pagination", clickable: true },
      breakpoints: {
        768: { slidesPerView: 1.25, spaceBetween: 22 },
        1100: { slidesPerView: 1.45, spaceBetween: 24 },
      },
    });
  }

  const form = document.querySelector("[data-contact-form]");
  if (form && window.brandivData) {
    const status = form.querySelector("[data-form-status]");
    form.addEventListener("submit", async (e) => {
      e.preventDefault();
      status.textContent = "Sending…";
      status.className = "form-status";
      const data = new FormData(form);
      data.append("action", "brandiv_contact");
      data.append("nonce", brandivData.nonce);
      try {
        const res = await fetch(brandivData.ajaxUrl, {
          method: "POST",
          body: data,
          credentials: "same-origin",
        });
        const json = await res.json();
        if (json.success) {
          status.textContent = json.data.message;
          status.classList.add("is-success");
          form.reset();
        } else {
          status.textContent = (json.data && json.data.message) || "Something went wrong.";
          status.classList.add("is-error");
        }
      } catch (err) {
        status.textContent = "Network error. Please try again.";
        status.classList.add("is-error");
      }
    });
  }
})();