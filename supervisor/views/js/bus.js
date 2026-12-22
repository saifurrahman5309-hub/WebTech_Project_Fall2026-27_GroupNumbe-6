import {save,esc} from "./data.js";
import { renderLayout } from "./supervisor_layout.js";
import { buses } from "./data.js";


renderLayout();

const items = buses;

document.getElementById("pageContent").innerHTML = `
<h2>Bus List</h2>
<p class="bus-summary">View bus availability and operational status.</p>
<table>
  <thead>
    <tr>
      <th>Bus ID</th>
      <th>Registration</th>
      <th>Type</th>
      <th>Status</th>
    </tr>
  </thead>
  <tbody>
    ${items.map(bus=>`
      <tr>
        <td>${esc(bus.id)}</td>
        <td>${esc(bus.number)}</td>
        <td>${esc(bus.type)}</td>
        <td><span class="status">${esc(bus.status)}</span></td>
      </tr>`).join("")}
  </tbody>
</table>`;


