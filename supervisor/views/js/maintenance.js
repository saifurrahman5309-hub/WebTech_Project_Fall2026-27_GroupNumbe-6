import {save,esc} from "./data.js";
import { renderLayout, showToast } from "./supervisor_layout.js";
import { maintenanceRequests } from "./data.js";
renderLayout();
const content = document.getElementById("pageContent");
function draw() {
 content.innerHTML = `<div class="request-form">
 <h2>Submit Maintenance Request</h2>
   <form id="requestForm"><label>Bus Registration<input name="bus" required placeholder="e.g. DHA-11-2045"></label><label>Issue Description<textarea name="issue" required rows="3" placeholder="Describe the issue"></textarea></label><button>Submit Request</button></form></div><br><h2>Maintenance Requests</h2>
 <table>
    <thead>
      <tr>
       <th>Request ID</th>
       <th>Bus</th>
       <th>Issue</th>
       <th>Status</th>
      </tr>
    </thead>
    <tbody>
      ${maintenanceRequests.map(r=>`<tr>
        <td>${esc(r.id)}</td>
        <td>${esc(r.bus)}</td>
        <td>${esc(r.issue)}</td>
        <td><span class="status">${esc(r.status)}</span></td>
      </tr>`).join("")}
    </tbody>
  </table>`;
 document.getElementById("requestForm").addEventListener("submit", async e => {
   e.preventDefault();
   const form = e.target;
   if (!form.checkValidity()) {
     showToast("Please fill in all required fields.", "error");
     form.reportValidity();
     return;
   }
   try {
     const data = new FormData(form);
     const result=await save("maintenance",{bus:String(data.get("bus")).trim(),issue:String(data.get("issue")).trim()});
     maintenanceRequests.unshift({
       id: result.id,
       bus: String(data.get("bus")).trim(),
       issue: String(data.get("issue")).trim(),
       status: "Pending"
     });
     draw();
     showToast("Maintenance request submitted successfully.", "success");
   } catch (error) {
     showToast("Failed to submit maintenance request. Check bus registration and issue.", "error");
   }
 });
}
draw();
