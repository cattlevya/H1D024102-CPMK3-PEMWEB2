/* ============================================================
   RuangKita — Landing Page Engine (Pixel Stop-Motion)
   ------------------------------------------------------------
   - Preloads all frame sequences
   - Plays "corridor" as an idle loop
   - On door click: plays transition frames forward -> room panel
   - On "Kembali": plays the same frames in reverse -> idle loop
   ============================================================ */

(() => {
  "use strict";

  // ---- CONFIG ---------------------------------------------------
  const FRAME_DIR = "/frames";
  const PAD = 3;          // corridor_001.png
  const EXT = "png";

  const SEQUENCES = {
    corridor: { prefix: "corridor", count: 64, fps: 12, loop: true },
    to_lab:   { prefix: "to_lab",   count: 64, fps: 24, loop: false },
    to_class: { prefix: "to_class", count: 64, fps: 24, loop: false },
  };

  const ROOMS = {
    to_lab: {
      eyebrow: "LOKASI TERPILIH",
      title: "LABORATORIUM",
      desc: "Ruang praktik berisi komputer & perangkat lab. Cocok untuk kelas pemrograman, praktikum, dan pengujian sistem.",
      reserveType: "lab",
    },
    to_class: {
      eyebrow: "LOKASI TERPILIH",
      title: "RUANG KELAS / AULA",
      desc: "Ruang belajar & pertemuan dengan proyektor dan papan tulis. Cocok untuk perkuliahan, seminar, dan diskusi kelompok.",
      reserveType: "kelas",
    },
  };

  // ---- DOM ------------------------------------------------------
  const $ = (id) => document.getElementById(id);
  const loader = $("loader"), barFill = $("barFill"), loaderPct = $("loaderPct");
  const app = $("app"), stage = $("stage");
  const hero = $("hero"), doorClass = $("doorClass"), doorLab = $("doorLab");
  const hotLeft = $("hotLeft"), hotRight = $("hotRight");
  const roomPanel = $("roomPanel"), rpEyebrow = $("rpEyebrow"),
        rpTitle = $("rpTitle"), rpDesc = $("rpDesc");
  const btnReserve = $("btnReserve"), btnBack = $("btnBack");
  const statusTag = $("statusTag");

  // ---- STATE ----------------------------------------------------
  const cache = {};        // prefix -> [HTMLImageElement]
  let state = "idle";      // idle | transitioning | room
  let rafId = null;
  let soundOn = false;

  // ---- HELPERS --------------------------------------------------
  const framePath = (prefix, i) =>
    `${FRAME_DIR}/${prefix}_${String(i).padStart(PAD, "0")}.${EXT}`;

  function preloadSequence(seq, onProgress) {
    return new Promise((resolve) => {
      const imgs = [];
      let done = 0;
      for (let i = 1; i <= seq.count; i++) {
        const img = new Image();
        img.onload = img.onerror = () => {
          done++;
          onProgress && onProgress();
          if (done === seq.count) { cache[seq.prefix] = imgs; resolve(); }
        };
        img.src = framePath(seq.prefix, i);
        imgs[i - 1] = img;
      }
    });
  }

  async function preloadAll() {
    const seqs = Object.values(SEQUENCES);
    const total = seqs.reduce((s, q) => s + q.count, 0);
    let loaded = 0;
    const tick = () => {
      loaded++;
      const pct = Math.round((loaded / total) * 100);
      barFill.style.width = pct + "%";
      loaderPct.textContent = `MEMUAT... ${pct}%`;
    };
    await Promise.all(seqs.map((q) => preloadSequence(q, tick)));
  }

  // Stop any running animation loop
  function stopLoop() {
    if (rafId) { cancelAnimationFrame(rafId); rafId = null; }
  }

  // Play a frame sequence. dir = 1 forward, -1 reverse.
  function play(prefix, { dir = 1, loop = false, fps = 12, onEnd } = {}) {
    stopLoop();
    const frames = cache[prefix];
    if (!frames) return;
    const last = frames.length - 1;
    let idx = dir === 1 ? 0 : last;
    let acc = 0, prevTs = performance.now();
    const interval = 1000 / fps;

    const step = (ts) => {
      const delta = ts - prevTs; prevTs = ts; acc += delta;
      while (acc >= interval) {
        acc -= interval;
        stage.src = frames[idx].src;
        idx += dir;
        if (idx < 0 || idx > last) {
          if (loop) {
            idx = dir === 1 ? 0 : last;
          } else {
            stage.src = frames[dir === 1 ? last : 0].src;
            rafId = null;
            onEnd && onEnd();
            return;
          }
        }
      }
      rafId = requestAnimationFrame(step);
    };
    rafId = requestAnimationFrame(step);
  }

  function startIdle() {
    state = "idle";
    hero.classList.remove("hide");
    roomPanel.classList.remove("show");
    roomPanel.setAttribute("aria-hidden", "true");
    statusTag.textContent = "LORONG";
    play("corridor", { loop: true, fps: SEQUENCES.corridor.fps });
  }

  function enterRoom(seqKey) {
    if (state === "transitioning") return;
    state = "transitioning";
    hero.classList.add("hide");
    statusTag.textContent = "BERGERAK...";
    play(seqKey, {
      dir: 1, loop: false, fps: SEQUENCES[seqKey].fps,
      onEnd: () => {
        state = "room";
        const info = ROOMS[seqKey];
        rpEyebrow.textContent = info.eyebrow;
        rpTitle.textContent = info.title;
        rpDesc.textContent = info.desc;
        btnReserve.href = `#reservasi?tipe=${info.reserveType}`;
        roomPanel.classList.add("show");
        roomPanel.setAttribute("aria-hidden", "false");
        statusTag.textContent = info.reserveType.toUpperCase();
        btnReserve.focus({ preventScroll: true });
      },
    });
  }

  function backToCorridor(seqKey) {
    if (state !== "room") return;
    state = "transitioning";
    roomPanel.classList.remove("show");
    roomPanel.setAttribute("aria-hidden", "true");
    statusTag.textContent = "KEMBALI...";
    play(seqKey, {
      dir: -1, loop: false, fps: SEQUENCES[seqKey].fps,
      onEnd: startIdle,
    });
  }

  let lastSeq = "to_lab";

  // ---- EVENTS ---------------------------------------------------
  const goLab   = () => { lastSeq = "to_lab";   enterRoom("to_lab"); };
  const goClass = () => { lastSeq = "to_class"; enterRoom("to_class"); };

  doorLab.addEventListener("click", goLab);
  doorClass.addEventListener("click", goClass);
  hotRight.addEventListener("click", goLab);
  hotLeft.addEventListener("click", goClass);

  btnBack.addEventListener("click", () => backToCorridor(lastSeq));

  btnReserve.addEventListener("click", (e) => {
    e.preventDefault();
    const tipe = lastSeq === "to_lab" ? "lab" : "kelas";
    // masuk ke ruang reservasi (motion) dengan filter tipe
    location.href = `/reservasi-stage?tipe=${tipe}`;
  });

  // ESC returns to corridor
  document.addEventListener("keydown", (e) => {
    if (e.key === "Escape" && state === "room") backToCorridor(lastSeq);
  });

  // ---- BOOT -----------------------------------------------------
  window.addEventListener("DOMContentLoaded", async () => {
    try {
      await preloadAll();
    } catch (err) {
      console.error("Preload error:", err);
    }
    // small beat so 100% is visible
    setTimeout(() => {
      loader.classList.add("gone");
      app.classList.remove("hidden");
      app.setAttribute("aria-hidden", "false");
      if (window.lucide) window.lucide.createIcons();
      startIdle();
    }, 350);
  });
})();
