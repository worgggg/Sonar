document.addEventListener("DOMContentLoaded", () => {
    const items = document.querySelectorAll(".js-track-duration");
    if (!items.length) return;
  
    const fmt = (sec) => {
      if (!isFinite(sec) || sec <= 0) return "--:--";
      sec = Math.floor(sec);
      const m = Math.floor(sec / 60);
      const s = sec % 60;
      return `${m}:${String(s).padStart(2, "0")}`;
    };
  
    items.forEach((el) => {
      const src = el.dataset.src;
      if (!src) return;
  
      const a = new Audio();
      a.preload = "metadata";
      a.src = src;
  
      a.addEventListener("loadedmetadata", () => {
        el.textContent = fmt(a.duration);
      });
  
      a.addEventListener("error", () => {
        el.textContent = "--:--";
      });
    });
  });
  