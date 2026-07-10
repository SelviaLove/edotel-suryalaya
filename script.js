document.addEventListener("DOMContentLoaded", () => {
  // Inisialisasi AOS (Animation On Scroll)
  if (window.AOS) {
    AOS.init({ duration: 1200, once: true });
  }

  const openToggle = document.querySelector(".open-toggle");
  const closeToggle = document.querySelector(".close-toggle");
  const navMenu = document.querySelector(".nav-menu");
  // body dan contentSections dihapus karena scroll lock dihilangkan.

  // Fungsi Toggle utama
  const toggleMenu = (isActive) => {
    navMenu.classList.toggle("active", isActive);

    // **Scroll Lock dan Content Shift Dihapus**
    // body.style.overflow = isActive ? "hidden" : "";

    // Update ARIA (Opsional)
    if (openToggle)
      openToggle.setAttribute("aria-expanded", isActive ? "true" : "false");
  };

  // Event Listener untuk Tombol BUKA (Hamburger)
  if (openToggle) {
    openToggle.addEventListener("click", () => toggleMenu(true));
  }

  // Event Listener untuk Tombol TUTUP (X)
  if (closeToggle) {
    closeToggle.addEventListener("click", () => toggleMenu(false));
  }

  // Tutup Menu Ketika Link Diklik (Hanya di mobile)
  const navLinks = document.querySelectorAll(".nav-menu ul li a");
  navLinks.forEach((link) => {
    link.addEventListener("click", () => {
      if (window.innerWidth <= 768) {
        toggleMenu(false);
      }
    });
  });
});
const logoutLink = document.getElementById("logout-link");
if (logoutLink) {
  logoutLink.addEventListener("click", function (e) {
    e.preventDefault();
    Swal.fire({
      title: "Yakin ingin keluar?",
      text: "Sesi Anda Akan Berakhir",
      icon: "warning",
      showCancelButton: true,
      confirmButtonColor: "#d33",
      cancelButtonColor: "#a07a51",
      confirmButtonText: "Ya, Keluar!",
      cancelButtonText: "Batal",
    }).then((result) => {
      if (result.isConfirmed) {
        window.location.href = "logout.php";
      }
    });
  });
}
