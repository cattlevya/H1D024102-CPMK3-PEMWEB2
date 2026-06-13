/* ============================================================
   RuangKita — Shared App JS (prototype helpers)
   ============================================================ */

// Render Lucide icons
function refreshIcons() { if (window.lucide) window.lucide.createIcons(); }

document.addEventListener("DOMContentLoaded", () => {
  refreshIcons();
  fixEmbedLinks();

  // mobile nav toggle
  const toggle = document.querySelector(".nav-toggle");
  const links = document.querySelector(".nav-links");
  if (toggle && links) {
    toggle.addEventListener("click", () => links.classList.toggle("open"));
  }
});

/* ---------- EMBED (layar laptop pada reservasi-stage) ----------
   Saat halaman tampil DI DALAM layar laptop, navigasi harus tetap di dalam
   laptop. Dua aturan mencegah loop & duplikasi:
   - link ke /reservasi-stage (ruang interaktif) -> arahkan ke /reservasi,
     supaya stage tidak tampil ulang di dalam laptop.
   - link ke /jadwal -> disembunyikan; jadwal adalah tugas PAPAN, bukan laptop.
   Param embed=1 dipertahankan agar halaman tujuan tetap mode embed.
   Panggil lagi (mis. fixEmbedLinks()) setelah me-render link secara dinamis. */
function fixEmbedLinks(root) {
  if (!document.documentElement.classList.contains("embed")) return;
  (root || document).querySelectorAll("a[href]").forEach((a) => {
    const href = a.getAttribute("href");
    if (!href || /^(#|https?:|mailto:|tel:|about:)/i.test(href)) return;
    let [path, qs] = href.split("?");
    if (path === "/jadwal") { a.style.display = "none"; return; }
    if (path === "/reservasi-stage") path = "/reservasi";
    const p = new URLSearchParams(qs || "");
    p.set("embed", "1");
    a.setAttribute("href", path + "?" + p.toString());
  });
}

/* ---------- TOASTS ---------- */
function toast(msg, type = "ok") {
  let host = document.getElementById("toasts");
  if (!host) { host = document.createElement("div"); host.id = "toasts"; document.body.appendChild(host); }
  const icons = { ok: "check-circle-2", bad: "x-circle", warn: "alert-triangle", info: "info" };
  const el = document.createElement("div");
  el.className = "toast " + (type === "ok" ? "" : type);
  el.innerHTML = `<i data-lucide="${icons[type] || "info"}"></i><span>${msg}</span>`;
  host.appendChild(el);
  refreshIcons();
  setTimeout(() => { el.style.opacity = "0"; el.style.transition = "opacity .3s"; }, 2600);
  setTimeout(() => el.remove(), 3000);
}

/* ---------- MODAL ---------- */
function openModal(id) { const o = document.getElementById(id); if (o) o.classList.add("show"); }
function closeModal(id) { const o = document.getElementById(id); if (o) o.classList.remove("show"); }
document.addEventListener("click", (e) => {
  if (e.target.classList && e.target.classList.contains("overlay")) e.target.classList.remove("show");
  const c = e.target.closest && e.target.closest("[data-close]");
  if (c) closeModal(c.getAttribute("data-close"));
});
document.addEventListener("keydown", (e) => {
  if (e.key === "Escape") document.querySelectorAll(".overlay.show").forEach((o) => o.classList.remove("show"));
});
