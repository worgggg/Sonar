(function () {
    const audio = document.querySelector(".js-mp-audio");
    const btnToggle = document.querySelector(".js-mp-toggle");
    const btnPrev = document.querySelector(".js-mp-prev");
    const btnNext = document.querySelector(".js-mp-next");
    const btnLike = document.querySelector(".js-mp-like");
  
    const elTitle = document.querySelector(".js-mp-title");
    const elArtist = document.querySelector(".js-mp-artist");
    const elCover = document.querySelector(".js-mp-cover");
  
    const elTime = document.querySelector(".js-mp-time");
    const elDur = document.querySelector(".js-mp-duration");
    const elProgress = document.querySelector(".js-mp-progress");
    const elVolume = document.querySelector(".js-mp-volume");
  
    if (!audio) return;
  
    // ===== state =====
    let queue = []; // [{id,title,artist,src,cover}]
    let currentIndex = -1;
  
    const LS_KEY = "sonar_player_state";
    const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute("content") || "";
    let likedSet = new Set(); // ids as strings (from DB)
  
    function fmt(sec) {
      if (!isFinite(sec)) return "0:00";
      sec = Math.floor(sec);
      const m = Math.floor(sec / 60);
      const s = sec % 60;
      return m + ":" + String(s).padStart(2, "0");
    }
  
    function setCover(url) {
      if (!elCover) return;
      if (url) {
        elCover.src = url;
        elCover.style.opacity = "1";
      } else {
        elCover.src = "";
        elCover.style.opacity = "0";
      }
    }
  
    function setPlayingUI(isPlaying) {
      if (!btnToggle) return;
      btnToggle.textContent = isPlaying ? "⏸" : "▶";
    }
  
    function getCurrentTrack() {
      if (currentIndex >= 0 && currentIndex < queue.length) return queue[currentIndex];
      return null;
    }
  
    function updateLikeUI(trackId) {
      if (!btnLike) return;
      const id = trackId ? String(trackId) : "";
      const liked = id && likedSet.has(id);
      btnLike.classList.toggle("is-liked", liked);
      btnLike.textContent = liked ? "♥" : "♡";
    }
  
    function setNow(track) {
      elTitle.textContent = track ? (track.title || "") : "Ничего не играет";
      elArtist.textContent = track ? (track.artist || "") : "";
      setCover(track ? track.cover : "");
      updateLikeUI(track?.id);
    }
  
    async function loadLikesFromServer() {
      // если пользователь не залогинен — /likes даст редирект на /login, поэтому просто ловим ошибку
      try {
        const res = await fetch("/likes", { headers: { "Accept": "application/json" } });
        if (!res.ok) return;
        const data = await res.json();
        likedSet = new Set((data.ids || []).map(String));
        updateLikeUI(getCurrentTrack()?.id);
      } catch {}
    }
  
    async function toggleLikeOnServer(trackId) {
      if (!trackId) return;
      try {
        const res = await fetch(`/tracks/${trackId}/like`, {
          method: "POST",
          headers: {
            "X-CSRF-TOKEN": csrf,
            "Accept": "application/json",
          },
        });
        if (!res.ok) return;
  
        const data = await res.json();
        const id = String(data.track_id);
  
        if (data.liked) likedSet.add(id);
        else likedSet.delete(id);
  
        updateLikeUI(id);
  
        // Если у тебя "Моя музыка" строится из БД — после лайка можно просто обновлять страницу,
        // но это необязательно. Пока оставим без перезагрузки.
      } catch {}
    }
  
    function buildQueueFromPage() {
      const btns = document.querySelectorAll(".js-play");
  
      queue = Array.from(btns)
        .map((b) => ({
          id: b.dataset.trackId || "",
          title: b.dataset.title || "",
          artist: b.dataset.artist || "",
          src: b.dataset.src || "",
          cover: b.dataset.cover || "",
        }))
        .filter((t) => t.src);
    }
  
    function playTrack(track, idx = -1) {
      if (!track?.src) return;
  
      if (!queue.length) buildQueueFromPage();
      if (idx >= 0) currentIndex = idx;
  
      if (audio.src !== track.src) audio.src = track.src;
  
      setNow(track);
  
      audio.play().catch(() => {});
      setPlayingUI(true);
      saveState();
    }
  
    function next() {
      if (!queue.length) buildQueueFromPage();
      if (!queue.length) return;
  
      if (currentIndex < 0) currentIndex = 0;
      currentIndex = (currentIndex + 1) % queue.length;
      playTrack(queue[currentIndex], currentIndex);
    }
  
    function prev() {
      if (!queue.length) buildQueueFromPage();
      if (!queue.length) return;
  
      if (currentIndex < 0) currentIndex = 0;
      currentIndex = (currentIndex - 1 + queue.length) % queue.length;
      playTrack(queue[currentIndex], currentIndex);
    }
  
    // ===== persist =====
    function saveState() {
      const track = getCurrentTrack();
      const state = {
        track,
        currentIndex,
        queue,
        time: audio.currentTime || 0,
        volume: audio.volume ?? 1,
        paused: audio.paused,
      };
      localStorage.setItem(LS_KEY, JSON.stringify(state));
    }
  
    function restoreState() {
      try {
        const raw = localStorage.getItem(LS_KEY);
        if (!raw) return;
  
        const st = JSON.parse(raw);
        if (st.queue && Array.isArray(st.queue)) queue = st.queue;
        if (typeof st.currentIndex === "number") currentIndex = st.currentIndex;
  
        if (st.track?.src) {
          audio.src = st.track.src;
          setNow(st.track);
        }
  
        if (typeof st.volume === "number") audio.volume = st.volume;
        if (elVolume) elVolume.value = String(audio.volume);
  
        const t = Number(st.time || 0);
        audio.addEventListener(
          "loadedmetadata",
          () => {
            if (t > 0 && t < audio.duration) audio.currentTime = t;
          },
          { once: true }
        );
  
        setPlayingUI(!st.paused);
  
        if (st.track?.src && st.paused === false) {
          audio.play().then(() => setPlayingUI(true)).catch(() => setPlayingUI(false));
        }
      } catch {}
    }
  
    // ===== events =====
    document.addEventListener("click", (e) => {
      const btn = e.target.closest(".js-play");
      if (!btn) return;
  
      buildQueueFromPage();
  
      const src = btn.dataset.src || "";
      const idx = queue.findIndex((t) => t.src === src);
      if (idx === -1) return;
  
      currentIndex = idx;
      playTrack(queue[currentIndex], currentIndex);
    });
  
    btnToggle?.addEventListener("click", () => {
      if (!audio.src) return;
      if (audio.paused) {
        audio.play().then(() => setPlayingUI(true)).catch(() => {});
      } else {
        audio.pause();
        setPlayingUI(false);
      }
      saveState();
    });
  
    btnNext?.addEventListener("click", next);
    btnPrev?.addEventListener("click", prev);
  
    btnLike?.addEventListener("click", () => {
      const track = getCurrentTrack();
      toggleLikeOnServer(track?.id);
    });
  
    elVolume?.addEventListener("input", () => {
      audio.volume = Number(elVolume.value);
      saveState();
    });
  
    audio.addEventListener("loadedmetadata", () => {
      if (elDur) elDur.textContent = fmt(audio.duration);
      saveState();
    });
  
    audio.addEventListener("timeupdate", () => {
      if (elTime) elTime.textContent = fmt(audio.currentTime);
      if (audio.duration && elProgress) {
        elProgress.value = String(Math.floor((audio.currentTime / audio.duration) * 1000));
      }
    });
  
    elProgress?.addEventListener("input", () => {
      if (!audio.duration) return;
      const pct = Number(elProgress.value) / 1000;
      audio.currentTime = pct * audio.duration;
      saveState();
    });
  
    audio.addEventListener("pause", () => {
      setPlayingUI(false);
      saveState();
    });
    audio.addEventListener("play", () => {
      setPlayingUI(true);
      saveState();
    });
    audio.addEventListener("ended", next);
  
    window.addEventListener("beforeunload", saveState);
  
    restoreState();
    loadLikesFromServer(); // <-- важно: подтянуть лайки из БД
  })();
  