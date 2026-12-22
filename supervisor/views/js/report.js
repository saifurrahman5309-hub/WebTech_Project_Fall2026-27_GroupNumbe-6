import {save,esc} from "./data.js";
import { renderLayout } from "./supervisor_layout.js";
import { trips } from "./data.js";
renderLayout();
const tripsData = trips;
const statuses = ["Scheduled", "Running", "Completed", "Delayed", "Cancelled"];
document.getElementById("pageContent").innerHTML =
  `<h2>Trip Summary</h2>
  <div class="report-placeholder">Trip status summary from MySQL.</div><br>
<table>
  <thead>
    <tr>
      <th>Status</th>
      <th>Number of Trips</th>
    </tr>
  </thead>
  <tbody>
    ${statuses.map((s) => `<tr><td>${s}</td><td>${trips.filter((t) => t.status === s).length}</td></tr>`).join("")}
  </tbody>
</table>`;
