import {save,esc} from "./data.js";
import { renderLayout, showToast } from "./supervisor_layout.js";
import { trips } from "./data.js";
renderLayout();
const content = document.getElementById("pageContent");
function draw() {
 const rows = trips.map(t => `<tr><td>${esc(t.id)}</td><td>${esc(t.route)}</td><td>${esc(t.bus)}</td><td>${esc(t.departure)}</td><td><select data-id="${esc(t.id)}" class="status-select">${["Scheduled","Running","Completed","Delayed","Cancelled"].map(s=>`<option ${t.status===s?"selected":""}>${s}</option>`).join("")}</select></td></tr>`).join("");
 content.innerHTML = `
 <div class="toolbar">
    <h2>Trip List</h2>
    <input id="search" placeholder="Search trips or routes...">
    </div>
    <table>
      <thead>
        <tr>
          <th>Trip ID</th>
          <th>Route</th>
          <th>Bus</th>
          <th>Departure</th>
          <th>Update Status</th>
        </tr>
      </thead>
      <tbody id="tripRows">${rows}</tbody>
    </table>`;
 content.querySelectorAll(".status-select").forEach(el => el.addEventListener("change", async e => {
   const trip = trips.find(x => x.id === e.target.dataset.id);
   if (!trip) {
     showToast("Trip could not be found.", "error");
     return;
   }
   try { await save("trip",{id:trip.id,value:e.target.value}); trip.status = e.target.value; } catch(err) { showToast(err.message,"error"); draw(); return; }
   showToast(`${esc(trip.id)} status updated to ${esc(trip.status)}.`, "success");
 }));
 document.getElementById("search").addEventListener("input", e=>{const q=e.target.value.toLowerCase();content.querySelectorAll("#tripRows tr").forEach(row=>row.hidden=!row.textContent.toLowerCase().includes(q));});
}
draw();
