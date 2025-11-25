// assets/js/dashboard-realtime.js
async function cargarStats() {
  try {
    const res = await fetch('/maquinaria_agricola/api/estadisticas.php');
    const data = await res.json();
    const cont = document.getElementById('stats');
    if (!cont) return;
    cont.innerHTML = `
      <div class="row">
        <div class="col-md-3"><div class="card p-2">Total máquinas: <b>${data.total_maquinas||0}</b></div></div>
        <div class="col-md-3"><div class="card p-2">Disponibles: <b>${data.disponibles||0}</b></div></div>
        <div class="col-md-3"><div class="card p-2">En mantenimiento: <b>${data.en_mantenimiento||0}</b></div></div>
        <div class="col-md-3"><div class="card p-2">Alquiladas: <b>${data.alquiladas||0}</b></div></div>
      </div>
    `;
  } catch (e) {
    console.error("Error cargando stats", e);
  }
}

document.addEventListener('DOMContentLoaded', function() {
  cargarStats();
  setInterval(cargarStats, 30000);
});
