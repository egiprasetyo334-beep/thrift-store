// function updateClock() {
//   const now = new Date();
//   const hours = now.getHours().toString().padStart(2, '0');
//   const minutes = now.getMinutes().toString().padStart(2, '0');
//   const seconds = now.getSeconds().toString().padStart(2, '0');
//   document.getElementById('clock').textContent = `${hours}:${minutes}:${seconds}`;
// }
// setInterval(updateClock, 1000);

const searchInput = document.getElementById('searchInput');
const items = document.querySelectorAll('#dataList li');

searchInput.addEventListener('input', function() {
  const filter = this.value.toLowerCase(); // Ambil input dan ubah ke huruf kecil

  items.forEach(item => {
    const text = item.textContent.toLowerCase();
    // Tampilkan jika teks mengandung kata kunci, sembunyikan jika tidak
    if (text.includes(filter)) {
      item.style.display = "";
    } else {
      item.style.display = "none";
    }
  });
});