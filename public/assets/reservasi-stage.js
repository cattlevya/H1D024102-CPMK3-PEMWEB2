/* ============================================================
   RuangKita — Reservation Stage Engine
   Idle hub (reservasi_*) -> klik laptop (laptop_baru_*) -> form
                          -> klik papan  (board_baru_*)  -> jadwal
   ============================================================ */
(() => {
  "use strict";

  const DIR = "/assets/reservations";
  const PAD = 3, EXT = "png";
  const SEQ = {
    idle:   { prefix: "reservasi_new", start: 12, end: 64, fps: 12, loop: true },
    laptop: { prefix: "laptop_baru", start: 1, end: 64, fps: 28, loop: false },
    board:  { prefix: "board_baru",  start: 1, end: 64, fps: 28, loop: false },
  };

  const $ = (id) => document.getElementById(id);
  const stage = $("stage"), loader = $("loader"), barFill = $("barFill"), loaderPct = $("loaderPct");
  const app = $("app"), hub = $("hub"), resvApp = $("resvApp");
  const hotLaptop = $("hotLaptop"), hotBoard = $("hotBoard");
  const statusTag = $("statusTag"), hubCtx = $("hubCtx");
  const laptopScreen = $("laptopScreen"), laptopFrame = $("laptopFrame"), screenExit = $("screenExit");
  const boardScreen = $("boardScreen"), boardFrame = $("boardFrame");

  // Target yang dimuat di layar laptop & papan bisa di-override lewat
  // data-attribute pada #resvApp (admin-stage memuat /admin, dst).
  const LAPTOP_URL = (resvApp && resvApp.dataset.laptop) || "/dashboard";
  const LAPTOP_FILE = LAPTOP_URL.split("?")[0];
  const LAPTOP_LABEL = (resvApp && resvApp.dataset.laptopLabel) || "DASHBOARD";
  const ROOM_LABEL = (resvApp && resvApp.dataset.roomLabel) || "RUANG RESERVASI";
  const BOARD_URL = (resvApp && resvApp.dataset.board) || "/jadwal";
  const BOARD_FILE = BOARD_URL.split("?")[0];

  const cache = {};
  let state = "idle", rafId = null;

  const framePath = (p, i) => `${DIR}/${p}_${String(i).padStart(PAD, "0")}.${EXT}`;

  function preloadSeq(seq, onTick) {
    return new Promise((res) => {
      const imgs = []; let done = 0;
      const total = seq.end - seq.start + 1;
      for (let i = seq.start; i <= seq.end; i++) {
        const img = new Image();
        img.onload = img.onerror = () => { done++; onTick && onTick(); if (done === total) { cache[seq.prefix] = imgs; res(); } };
        img.src = framePath(seq.prefix, i); imgs.push(img);
      }
    });
  }
  async function preloadAll() {
    const seqs = Object.values(SEQ);
    const total = seqs.reduce((s, q) => s + (q.end - q.start + 1), 0); let n = 0;
    const tick = () => { n++; const p = Math.round(n / total * 100); barFill.style.width = p + "%"; loaderPct.textContent = `MEMUAT... ${p}%`; };
    await Promise.all(seqs.map((q) => preloadSeq(q, tick)));
  }

  function stop() { if (rafId) cancelAnimationFrame(rafId); rafId = null; }
  function play(prefix, { dir = 1, loop = false, fps = 12, onEnd } = {}) {
    stop();
    const frames = cache[prefix]; if (!frames) { onEnd && onEnd(); return; }
    const last = frames.length - 1;
    let idx = dir === 1 ? 0 : last, acc = 0, prev = performance.now();
    const interval = 1000 / fps;
    const step = (ts) => {
      acc += ts - prev; prev = ts;
      while (acc >= interval) {
        acc -= interval; stage.src = frames[idx].src; idx += dir;
        if (idx < 0 || idx > last) {
          if (loop) idx = dir === 1 ? 0 : last;
          else { stage.src = frames[dir === 1 ? last : 0].src; rafId = null; onEnd && onEnd(); return; }
        }
      }
      rafId = requestAnimationFrame(step);
    };
    rafId = requestAnimationFrame(step);
  }

  function showHub() {
    state = "idle";
    resvApp.classList.remove("viewing");
    hub.classList.remove("hide");
    laptopScreen.classList.remove("show"); laptopScreen.setAttribute("aria-hidden", "true");
    boardScreen.classList.remove("show"); boardScreen.setAttribute("aria-hidden", "true");
    screenExit.classList.remove("show");
    statusTag.textContent = ROOM_LABEL;
    play(SEQ.idle.prefix, { loop: true, fps: SEQ.idle.fps });
  }

  function goLaptop() {
    if (state !== "idle") return;
    state = "transitioning";
    hub.classList.add("hide"); statusTag.textContent = "MEMBUKA LAPTOP...";
    play(SEQ.laptop.prefix, { dir: 1, fps: SEQ.laptop.fps, onEnd: () => {
      state = "laptop";
      statusTag.textContent = LAPTOP_LABEL;
      // muat target laptop di dalam layar (sekali saja)
      if (!laptopFrame.src || laptopFrame.src === "about:blank" ||
          !laptopFrame.src.includes(LAPTOP_FILE)) {
        laptopFrame.src = LAPTOP_URL + "?embed=1" + (location.search ? "&" + location.search.slice(1) : "");
      }
      laptopScreen.classList.add("show"); laptopScreen.setAttribute("aria-hidden", "false");
      screenExit.classList.add("show");
      resvApp.classList.add("viewing");
    }});
  }
  function goBoard() {
    if (state !== "idle") return;
    state = "transitioning";
    hub.classList.add("hide"); statusTag.textContent = "MELIHAT PAPAN...";
    play(SEQ.board.prefix, { dir: 1, fps: SEQ.board.fps, onEnd: () => {
      state = "board";
      statusTag.textContent = "JADWAL";
      // muat jadwal di permukaan papan (sekali saja), gaya kapur
      if (!boardFrame.src || boardFrame.src === "about:blank" ||
          !boardFrame.src.includes(BOARD_FILE)) {
        boardFrame.src = BOARD_URL + (BOARD_URL.includes("?") ? "&" : "?") + "embed=1&board=1" + (location.search ? "&" + location.search.slice(1) : "");
      }
      boardScreen.classList.add("show"); boardScreen.setAttribute("aria-hidden", "false");
      screenExit.classList.add("show");
      resvApp.classList.add("viewing");
    }});
  }
  function backToRoom() {
    if (state !== "laptop" && state !== "board") { if (state === "idle") history.back(); return; }
    const seq = state === "board" ? SEQ.board : SEQ.laptop;
    resvApp.classList.remove("viewing");
    laptopScreen.classList.remove("show"); laptopScreen.setAttribute("aria-hidden", "true");
    boardScreen.classList.remove("show"); boardScreen.setAttribute("aria-hidden", "true");
    screenExit.classList.remove("show");
    state = "transitioning"; statusTag.textContent = "KEMBALI...";
    play(seq.prefix, { dir: -1, fps: seq.fps, onEnd: showHub });
  }

  // isi konteks ruangan terpilih pada panel pengantar hub
  function setHubContext() {
    if (!hubCtx) return;
    const rid = getParam("ruangan");
    const room = rid && typeof roomById === "function" ? roomById(rid) : null;
    if (room) { hubCtx.textContent = room.nama; return; }
    const tipe = (getParam("tipe") || "").toLowerCase();
    if (tipe === "lab") hubCtx.textContent = "Laboratorium";
    else if (tipe === "kelas") hubCtx.textContent = "Ruang kelas / aula";
    else hubCtx.textContent = "Semua ruangan";
  }

  // expose for inline buttons
  window.stageBack = backToRoom;
  window.stageGoLaptop = goLaptop;
  window.stageGoBoard = goBoard;

  hotLaptop.addEventListener("click", goLaptop);
  hotBoard.addEventListener("click", goBoard);
  screenExit.addEventListener("click", backToRoom);
  document.addEventListener("keydown", (e) => { if (e.key === "Escape") backToRoom(); });

  window.addEventListener("DOMContentLoaded", async () => {
    try { await preloadAll(); } catch (e) { console.error(e); }
    setTimeout(() => {
      loader.style.opacity = "0";
      loader.style.visibility = "hidden";
      setTimeout(() => { loader.style.display = "none"; }, 500);
      app.classList.remove("hidden"); app.setAttribute("aria-hidden", "false");
      if (window.lucide) window.lucide.createIcons();
      setHubContext();
      showHub();
    }, 300);
  });
})();
