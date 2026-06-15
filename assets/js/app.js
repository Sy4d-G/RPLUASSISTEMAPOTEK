document.addEventListener("DOMContentLoaded", () => {
  document.querySelectorAll("[data-total]").forEach((o) => {});
  const s = document.querySelector("#resepSelect");
  if (s && s.options.length) {
    const set = () => {
      document.querySelector("#total").value =
        s.options[s.selectedIndex].dataset.total || 0;
    };
    s.addEventListener("change", set);
    set();
  }
});
function confirmAction(text = "Yakin ingin memproses data ini?") {
  return confirm(text);
}
