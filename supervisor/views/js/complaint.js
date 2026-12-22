import {save,esc} from "./data.js";
import { renderLayout, showToast } from "./supervisor_layout.js";
import { complaints } from "./data.js";

renderLayout();

const content = document.getElementById("pageContent");
function draw() {
 content.innerHTML = `<h2>Customer Complaints</h2>
  <table>
        <thead>
         <tr>
          <th>ID</th>
          <th>Customer</th>
          <th>Subject</th>
          <th>Date</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        ${complaints.map(c=>`<tr>
          <td>${esc(c.id)}</td>
          <td>${esc(c.customer)}</td>
          <td>${esc(c.subject)}</td>
          <td>${esc(c.date)}</td>
          <td>
            <select data-id="${esc(c.id)}">
              ${["Pending","Under Review","Resolved","Forwarded"].map(s=>`<option ${c.status===s?"selected":""}>${s}</option>`).join("")}
            </select>
          </td>
        </tr>`).join("")}
      </tbody>
    </table>`;
 content.querySelectorAll("select").forEach(el => el.addEventListener("change", async e => {
   const complaint = complaints.find(x => x.id === e.target.dataset.id);
   if (!complaint) {
     showToast("Complaint could not be found.", "error");
     return;
   }
   try { await save("complaint",{id:complaint.id,value:e.target.value}); complaint.status = e.target.value; } catch(err) { showToast(err.message,"error"); draw(); return; }
   showToast(`Complaint ${complaint.id} status updated successfully.`, "success");
 }));
}
draw();
