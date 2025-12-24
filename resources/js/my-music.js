(function () {
    const likedWrap = document.querySelector(".js-liked-tracks");
    const playlistsWrap = document.querySelector(".js-playlists");
    const form = document.querySelector(".js-playlist-form");
    const titleInput = document.querySelector(".js-playlist-title");
  
    if (!likedWrap && !playlistsWrap) return;
  
    const LS_LIKES = "sonar_likes";
    const LS_PLAYLISTS = "sonar_playlists"; // [{id,title,trackIds:[]}]
  
    function getLikes() {
      try { return JSON.parse(localStorage.getItem(LS_LIKES) || "[]"); }
      catch { return []; }
    }
  
    function getPlaylists() {
      try { return JSON.parse(localStorage.getItem(LS_PLAYLISTS) || "[]"); }
      catch { return []; }
    }
  
    function savePlaylists(items) {
      localStorage.setItem(LS_PLAYLISTS, JSON.stringify(items));
    }
  
    function renderLikes() {
      if (!likedWrap) return;
      const likes = getLikes();
  
      if (!likes.length) {
        likedWrap.innerHTML = `<p class="muted">Пока пусто. Лайкни трек — он появится здесь.</p>`;
        return;
      }
  
      // Пока без БД — покажем просто ID (в следующем шаге подтянем треки из БД)
      likedWrap.innerHTML = `
        <div class="liked-tracks__list">
          ${likes.map(id => `<div class="liked-tracks__item">Трек #${id}</div>`).join("")}
        </div>
        <p class="muted">Сейчас показываются ID. Следующим шагом сделаем нормальный список из базы.</p>
      `;
    }
  
    function renderPlaylists() {
      if (!playlistsWrap) return;
      const pls = getPlaylists();
  
      if (!pls.length) {
        playlistsWrap.innerHTML = `<p class="muted">Плейлистов пока нет.</p>`;
        return;
      }
  
      playlistsWrap.innerHTML = `
        <div class="playlists__list">
          ${pls.map(p => `
            <div class="playlists__item">
              <div class="playlists__name">${p.title}</div>
              <div class="playlists__meta muted">${(p.trackIds || []).length} треков</div>
            </div>
          `).join("")}
        </div>
      `;
    }
  
    form?.addEventListener("submit", (e) => {
      e.preventDefault();
      const title = (titleInput?.value || "").trim();
      if (!title) return;
  
      const pls = getPlaylists();
      pls.unshift({ id: Date.now(), title, trackIds: [] });
      savePlaylists(pls);
  
      titleInput.value = "";
      renderPlaylists();
    });
  
    renderLikes();
    renderPlaylists();

    document.addEventListener("DOMContentLoaded", () => {
        const items = document.querySelectorAll(".js-track-duration");
        if (!items.length) return;
      
        items.forEach((el) => {
          const src = el.dataset.src;
          if (!src) return;
      
          const a = new Audio();
          a.preload = "metadata";
          a.src = src;
      
          a.addEventListener("loadedmetadata", () => {
            const sec = a.duration;
            if (!isFinite(sec)) return;
      
            const m = Math.floor(sec / 60);
            const s = Math.floor(sec % 60);
            el.textContent = `${m}:${String(s).padStart(2, "0")}`;
          });
      
          a.addEventListener("error", () => {
            // оставим --:--
          });
        });
      });
  })();
  