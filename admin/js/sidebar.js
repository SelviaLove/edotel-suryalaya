document.addEventListener("DOMContentLoaded", function () {
  const el = document.getElementById("wrapper");
  const toggleButton = document.getElementById("menu-toggle");
  const sidebar = document.getElementById("sidebar-wrapper");

  if (toggleButton) {
    toggleButton.onclick = function (e) {
      e.preventDefault();
      e.stopPropagation();
      el.classList.toggle("toggled");
    };
  }

  document.addEventListener("click", function (e) {
    if (
      el.classList.contains("toggled") &&
      !sidebar.contains(e.target) &&
      !toggleButton.contains(e.target)
    ) {
      el.classList.remove("toggled");
    }
  });
});
