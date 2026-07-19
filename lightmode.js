document.addEventListener('DOMContentLoaded', () => {
    const toggleBtn = document.getElementById('mode-toggle');
    const writingContainer = document.querySelector('.writing-post-container');
    if (!toggleBtn || !writingContainer) return;
  
    if (localStorage.getItem('theme') === 'dark') {
      writingContainer.classList.add('dark-mode');
    }
  
    toggleBtn.addEventListener('click', () => {
      writingContainer.classList.toggle('dark-mode');
  
      if (writingContainer.classList.contains('dark-mode')) {
        localStorage.setItem('theme', 'dark');
      } else {
        localStorage.setItem('theme', 'light');
      }
    });
  });
  

  document.addEventListener("DOMContentLoaded", () => {
    const toggleBtn = document.getElementById("mode-toggle");
    const prefersDark = localStorage.getItem("theme") !== "light";
  
    if (prefersDark) {
      document.body.classList.remove("light-mode");
      toggleBtn.textContent = "🌖"; // dark mode
    } else {
      document.body.classList.add("light-mode");
      toggleBtn.textContent = "🌒"; // light mode
    }
  
    toggleBtn.addEventListener("click", () => {
      document.body.classList.toggle("light-mode");
      const isLight = document.body.classList.contains("light-mode");
  
      localStorage.setItem("theme", isLight ? "light" : "dark");
      toggleBtn.textContent = isLight ? "🌒" : "🌖";
    });
  });