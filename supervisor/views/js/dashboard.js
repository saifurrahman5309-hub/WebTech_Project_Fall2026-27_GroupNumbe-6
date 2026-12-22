import {save,esc} from "./data.js";
import { renderLayout } from "./supervisor_layout.js";
import { trips } from "./data.js";
renderLayout();
const tripsData = trips;
const content = document.getElementById("pageContent");
const count = status => trips.filter(t => t.status === status).length;
content.innerHTML = `
  <div class="stats-grid">
    <div class="stat-card"><p>Total Trips</p><strong>${trips.length}</strong></div>
    <div class="stat-card"><p>Running Trips</p><strong>${count("Running")}</strong></div>
    <div class="stat-card"><p>Completed Trips</p><strong>${count("Completed")}</strong></div>
    <div class="stat-card"><p>Delayed Trips</p><strong>${count("Delayed")}</strong></div>
  </div>
  <section class="content-card"><h2>Recent Trips</h2>${tripsTable(trips)}</section>
  <p class="dashboard-note">Live database trip summary.</p>`;
function tripsTable(items) {
 return `
 <table>
    <thead>
      <tr>
        <th>Trip ID</th>
        <th>Route</th>
        <th>Bus</th>
        <th>Departure</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody>
      ${items.map(t=>`
        <tr>
          <td>${esc(t.id)}</td>
          <td>${esc(t.route)}</td>
          <td>${esc(t.bus)}</td>
          <td>${esc(t.departure)}</td>
          <td><span class="status">${esc(t.status)}</span></td>
        </tr>`).join("")}
 </tbody></table>`;
}
