"use strict";

// Interaksi halaman publik: menu, filter proyek, modal detail, shimmer gambar.


// CSS memakai kelas .js untuk menampilkan fitur yang butuh JavaScript
document.documentElement.classList.add("js");


// Detail proyek disusun index.php dari tabel projects (kunci = slug) dan ditaruh di #project-data.
const PROJECT_DETAILS = JSON.parse(
  document.querySelector("#project-data")?.textContent || "{}"
);


// ---- fungsi bantu ----

// singkatan querySelector
const $ = (selector, root = document) => root.querySelector(selector);
const $$ = (selector, root = document) => [...root.querySelectorAll(selector)];

// buat elemen dari teks biasa, bukan innerHTML
function el(tag, attrs = {}, ...children) {
  const node = document.createElement(tag);
  for (const [key, value] of Object.entries(attrs)) node.setAttribute(key, value);
  node.append(...children);
  return node;
}


// ---- navigasi ----
function initNav() {
  const toggle = $(".nav-toggle");
  const menu = $("#nav-menu");
  if (!toggle || !menu) return;

  // buka/tutup menu mobile
  const setOpen = (open) => {
    menu.classList.toggle("is-open", open);
    toggle.setAttribute("aria-expanded", String(open));
  };

  toggle.addEventListener("click", () => {
    setOpen(toggle.getAttribute("aria-expanded") !== "true");
  });

  // satu listener untuk semua tautan menu, gulir halus diurus CSS
  menu.addEventListener("click", (event) => {
    if (event.target.closest("a")) setOpen(false);
  });

  document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") setOpen(false);
  });

  // menu aktif = section terakhir yang melewati garis 35% layar. Footer terlalu
  // pendek untuk mencapai garis itu, jadi di dasar halaman Kontak diaktifkan langsung
  const links = $$("a[href^='#']", menu);
  const sections = links
    .map((a) => document.getElementById(a.getAttribute("href").slice(1)))
    .filter(Boolean);

  function markActive() {
    const line = window.innerHeight * 0.35;
    const atBottom = window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4;
    let current = atBottom ? sections[sections.length - 1] : null;
    if (!current) {
      sections.forEach((s) => {
        if (s.getBoundingClientRect().top <= line) current = s;
      });
    }
    links.forEach((a) => {
      if (current && a.getAttribute("href") === `#${current.id}`) {
        a.setAttribute("aria-current", "true");
      } else {
        a.removeAttribute("aria-current");
      }
    });
  }

  let queued = false;
  const onScroll = () => {
    if (queued) return;
    queued = true;
    requestAnimationFrame(() => {
      markActive();
      queued = false;
    });
  };
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("resize", onScroll);
  markActive();
}


// ---- filter + pencarian proyek ----
function initProjectFilter() {
  const list = $("#project-list");
  const filters = $(".filters");
  const search = $("#project-search");
  const empty = $("#project-empty");
  if (!list || !filters || !search || !empty) return;

  const items = $$(".project", list);
  const state = { category: "semua", query: "" }; // satu sumber kebenaran

  // tampilkan proyek yang cocok dengan kategori dan kata kunci
  function apply() {
    let visible = 0;
    items.forEach((item) => {
      const matchCategory = state.category === "semua" || item.dataset.category === state.category;
      const matchQuery = item.textContent.toLowerCase().includes(state.query);
      item.hidden = !(matchCategory && matchQuery);
      if (!item.hidden) visible += 1;
    });
    empty.hidden = visible > 0;
  }

  // filter lewat event delegation
  filters.addEventListener("click", (event) => {
    const button = event.target.closest("[data-filter]");
    if (!button) return;
    state.category = button.dataset.filter;
    $$("[data-filter]", filters).forEach((chip) => {
      const active = chip === button;
      chip.classList.toggle("is-active", active);
      chip.setAttribute("aria-pressed", String(active));
    });
    apply();
  });

  search.addEventListener("input", () => {
    state.query = search.value.trim().toLowerCase();
    apply();
  });
}


// ---- modal detail proyek ----
function initDetailDialog() {
  const dialog = $("#detail-dialog");
  const title = $("#detail-title");
  const body = $("#detail-body");
  if (!dialog || !title || !body || typeof dialog.showModal !== "function") return;

  // isi modal dari satu objek data
  function render(detail) {
    title.textContent = detail.title;
    body.replaceChildren(el("p", {}, detail.summary));

    if (detail.metrics?.length) {
      const dl = el("dl", { class: "metrics" });
      detail.metrics.forEach((m) => dl.append(el("div", {}, el("dt", {}, m.label), el("dd", {}, m.value))));
      body.append(dl);
    }

    if (detail.code) {
      body.append(
        el("p", { class: "code-label" }, `${detail.code.language}: ${detail.code.caption}`),
        el("pre", { tabindex: "0" }, el("code", {}, detail.code.text))
      );
    }

    if (detail.links?.length) {
      const ul = el("ul", { class: "links" });
      detail.links.forEach((l) => ul.append(el("li", {}, el("a", { href: l.href }, l.label))));
      body.append(ul);
    }
  }

  // delegation: tombol detail mana pun
  document.addEventListener("click", (event) => {
    const opener = event.target.closest("[data-detail]");
    if (opener) {
      const detail = PROJECT_DETAILS[opener.dataset.detail];
      if (!detail) return;
      render(detail);
      dialog.showModal(); // fokus terkunci di dalam dialog, Esc menutup
      return;
    }
    // tombol Tutup atau klik di luar kotak
    if (event.target.closest("[data-close]") || event.target === dialog) dialog.close();
  });
}


// Shimmer pada .media berhenti saat gambar siap, gagal, atau lewat 8 detik.
function initMedia() {
  $$(".media").forEach((box) => {
    const img = $("img", box);
    if (!img) return;
    const mark = (cls) => box.classList.add(cls);
    if (img.complete && img.naturalWidth) return mark("is-loaded");
    img.addEventListener("load", () => mark("is-loaded"), { once: true });
    img.addEventListener("error", () => mark("is-error"), { once: true });
    setTimeout(() => mark("is-loaded"), 8000);
  });
}


// ---- mulai ----
initNav();
initProjectFilter();
initDetailDialog();
initMedia();
