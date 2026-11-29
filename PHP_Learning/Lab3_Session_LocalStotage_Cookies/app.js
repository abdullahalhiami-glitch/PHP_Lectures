/* ==========================================================================
   Shared Lightweight Course UI Helper (Multi-Page Architecture)
   Redesigned by Abdullah Al-Hiami Design
   ========================================================================== */

(function () {
  "use strict";

  const THEME_KEY = "ahd_course_theme";
  const PROGRESS_KEY = "ahd_course_progress";

  // 1. Theme Toggle + Automatic Logo Switch (White-01.png / Black-01.png)
  const themeToggle = document.getElementById("themeToggle");
  function applyTheme(theme) {
    document.documentElement.setAttribute("data-theme", theme);
    if (themeToggle) {
      themeToggle.textContent = theme === "dark" ? "☀️" : "🌙";
      themeToggle.title = theme === "dark" ? "الوضع النهاري (Light)" : "الوضع الليلي (Dark)";
    }
    localStorage.setItem(THEME_KEY, theme);
  }
  applyTheme(localStorage.getItem(THEME_KEY) || "dark");
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      const current = document.documentElement.getAttribute("data-theme");
      applyTheme(current === "dark" ? "light" : "dark");
    });
  }

  // 2. Module Progress Tracking (Shared across all 5 pages via localStorage)
  function getProgress() {
    try {
      return JSON.parse(localStorage.getItem(PROGRESS_KEY)) || {};
    } catch {
      return {};
    }
  }

  function refreshProgressUI() {
    const prog = getProgress();
    const modules = ["m1", "m2", "m3", "m4"];
    let doneCount = 0;

    modules.forEach((m) => {
      const isDone = Boolean(prog[m]);
      if (isDone) doneCount++;
      const statusEl = document.getElementById("status-" + m);
      if (statusEl) {
        statusEl.classList.toggle("done", isDone);
        statusEl.textContent = isDone ? "✓" : "";
      }
      const badgeEl = document.getElementById("card-status-" + m);
      if (badgeEl) {
        badgeEl.textContent = isDone ? "✓ مكتملة" : "غير مكتملة";
        badgeEl.style.color = isDone ? "var(--success)" : "var(--text-muted)";
      }
      const btn = document.querySelector(`.complete-btn[data-module="${m}"]`);
      if (btn) {
        btn.textContent = isDone ? "✓ تم إنجاز هذه الوحدة" : "✓ تحديد الوحدة كمكتملة";
        btn.classList.toggle("btn-accent", isDone);
        btn.classList.toggle("btn-outline-accent", !isDone);
      }
    });

    const pct = Math.round((doneCount / modules.length) * 100);
    const progressText = document.getElementById("progressText");
    const roadmapPercent = document.getElementById("roadmapPercent");
    if (progressText) progressText.textContent = `${doneCount} / 4`;
    if (roadmapPercent) roadmapPercent.textContent = `${pct}%`;
  }

  document.querySelectorAll(".complete-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const mod = btn.getAttribute("data-module");
      const prog = getProgress();
      prog[mod] = !prog[mod];
      localStorage.setItem(PROGRESS_KEY, JSON.stringify(prog));
      refreshProgressUI();
    });
  });

  refreshProgressUI();

  // 3. Copy Code Buttons
  document.querySelectorAll(".copy-btn").forEach((btn) => {
    btn.addEventListener("click", () => {
      const target = document.getElementById(btn.getAttribute("data-copy"));
      if (!target) return;
      navigator.clipboard?.writeText(target.textContent).then(() => {
        const old = btn.textContent;
        btn.textContent = "Copied!";
        setTimeout(() => (btn.textContent = old), 1500);
      });
    });
  });

  // 4. Per-Page Quick Self-Check Quiz (reads data-correct on .mini-quiz)
  document.querySelectorAll(".mini-quiz").forEach((quizBox) => {
    const correctIdx = Number(quizBox.getAttribute("data-correct"));
    const explanation = quizBox.getAttribute("data-explanation") || "";
    const feedbackEl = quizBox.querySelector(".quiz-feedback");
    const buttons = quizBox.querySelectorAll(".quiz-opt");

    buttons.forEach((btn, idx) => {
      btn.addEventListener("click", () => {
        buttons.forEach((b, i) => {
          b.disabled = true;
          if (i === correctIdx) b.classList.add("correct");
        });
        if (idx !== correctIdx) {
          btn.classList.add("wrong");
        }
        if (feedbackEl) {
          feedbackEl.style.display = "block";
          feedbackEl.textContent =
            (idx === correctIdx ? "✓ إجابة صحيحة! " : "✕ إجابة غير صحيحة. ") + explanation;
        }
      });
    });
  });
})();
