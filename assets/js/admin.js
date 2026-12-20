"use strict";
// Dialog konfirmasi hapus dan pratinjau berkas. Tanpa JS, form hapus memakai confirm() bawaan.

const dialog = document.querySelector("#confirm-dialog");
let pendingForm = null; // form hapus yang sedang menunggu konfirmasi

// cegat submit form hapus sebelum terkirim
document.addEventListener("submit", (event) => {
  const form = event.target.closest("form[data-confirm]");
  if (!form || !dialog || typeof dialog.showModal !== "function") return;
  event.preventDefault();
  event.stopImmediatePropagation();
  pendingForm = form;
  document.querySelector("#confirm-text").textContent =
    `“${form.dataset.confirm}” akan dihapus permanen, termasuk berkas yang terunggah.`;
  dialog.showModal();
}, true);

// tombol dialog dan klik di luar kotak
dialog?.addEventListener("click", (event) => {
  if (event.target.closest("[data-confirm-yes]")) {
    dialog.close();
    pendingForm?.submit(); // submit() langsung, tidak memicu konfirmasi lagi
  } else if (event.target.closest("[data-confirm-no]") || event.target === dialog) {
    dialog.close();
  }
});

// pratinjau berkas yang baru dipilih
document.addEventListener("change", (event) => {
  const input = event.target.closest("input[type=file][data-preview]");
  const box = input && document.getElementById(input.dataset.preview);
  const file = input?.files[0];
  if (!box || !file) return;
  box.replaceChildren();
  if (file.type.startsWith("image/")) {
    const img = document.createElement("img");
    img.src = URL.createObjectURL(file);
    img.alt = "Pratinjau berkas baru";
    box.append(img);
  }
  const note = document.createElement("small");
  note.textContent = `Berkas baru: ${file.name} (${Math.round(file.size / 1024)} KB). Tersimpan setelah kamu klik Simpan.`;
  box.append(note);
});
