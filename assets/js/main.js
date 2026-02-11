// Keep AOS but make it subtle
AOS.init({
  duration: 520,
  easing: "ease-out",
  once: true,
  offset: 90,
});

// iPhone-like page transition (slide card)
const page = document.querySelector(".page");

// Start as entering (so it animates in)
if (page) {
  page.classList.add("is-entering");
  requestAnimationFrame(() => {
    // next frame remove entering => animate to normal
    requestAnimationFrame(() => page.classList.remove("is-entering"));
  });
}

// Intercept internal navigation
document.querySelectorAll("a.link-out").forEach(a => {
  a.addEventListener("click", (e) => {
    const href = a.getAttribute("href");
    if (!href) return;

    const isHash = href.startsWith("#");
    const isExternal = a.hasAttribute("target") || href.startsWith("http");

    if (isHash || isExternal) return;

    e.preventDefault();
    page?.classList.add("is-leaving");
    setTimeout(() => { window.location.href = href; }, 240);
  });
});

/** Work page filter */
const filterButtons = document.querySelectorAll("[data-filter]");
const projectCards = document.querySelectorAll("[data-type]");

filterButtons.forEach(btn => {
  btn.addEventListener("click", () => {
    const val = btn.getAttribute("data-filter");

    filterButtons.forEach(b => b.classList.remove("ring-2","ring-blue-400/40"));
    btn.classList.add("ring-2","ring-blue-400/40");

    projectCards.forEach(card => {
      const type = card.getAttribute("data-type");
      card.style.display = (val === "All" || type === val) ? "" : "none";
    });
  });
});

/** Modal */
const modalBackdrop = document.getElementById("modalBackdrop");
const modalTitle = document.getElementById("modalTitle");
const modalDesc = document.getElementById("modalDesc");
const modalMeta = document.getElementById("modalMeta");
const modalStack = document.getElementById("modalStack");
const modalLive = document.getElementById("modalLive");
const modalRepo = document.getElementById("modalRepo");

function openModal(data){
  if (!modalBackdrop) return;
  modalTitle.textContent = data.name;
  modalDesc.textContent = data.desc;
  modalMeta.textContent = `${data.type} • ${data.year}`;

  modalStack.innerHTML = "";
  data.stack.forEach(s => {
    const span = document.createElement("span");
    span.className = "chip";
    span.textContent = s;
    modalStack.appendChild(span);
  });

  modalLive.href = data.live || "#";
  modalRepo.href = data.repo || "#";

  modalBackdrop.classList.add("show");
}

function closeModal(){
  modalBackdrop?.classList.remove("show");
}

document.querySelectorAll("[data-project]").forEach(btn => {
  btn.addEventListener("click", () => {
    try { openModal(JSON.parse(btn.getAttribute("data-project"))); } catch {}
  });
});

modalBackdrop?.addEventListener("click", (e) => {
  if (e.target === modalBackdrop) closeModal();
});

document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") closeModal();
});
