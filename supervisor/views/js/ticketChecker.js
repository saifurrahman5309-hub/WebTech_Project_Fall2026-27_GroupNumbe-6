import {save,esc} from "./data.js";
import { renderLayout, showToast } from "./supervisor_layout.js";
import { ticketCheckers, trips } from "./data.js";

renderLayout();

const content = document.getElementById("pageContent");

function draw() {
  content.innerHTML = `
    <h2>Ticket-Checker List</h2>
    <p class="assignment-help">
      Select a trip and assign it to a ticket-checker. Changes are saved to the database.
    </p>

    <div class="table-responsive">
      <table>
        <thead>
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Phone</th>
            <th>Assigned Trip</th>
            <th>Assign / Change Trip</th>
          </tr>
        </thead>
        <tbody>
          ${ticketCheckers.map(checker => `
            <tr>
              <td>${esc(checker.id)}</td>
              <td>${esc(checker.name)}</td>
              <td>${esc(checker.phone)}</td>
              <td>${esc(checker.assigned || "Not Assigned")}</td>
              <td>
                <select data-trip-select="${esc(checker.id)}" aria-label="Select trip for ${esc(checker.name)}">
                  <option value="">Choose trip</option>
                  ${trips.map(trip => `
                    <option value="${esc(trip.id)}" ${checker.assigned === trip.id ? "selected" : ""}>
                      ${esc(trip.id)} - ${esc(trip.route)}
                    </option>
                  `).join("")}
                </select>
                <button type="button" data-assign="${esc(checker.id)}">Assign</button>
                <button type="button" data-unassign="${esc(checker.id)}" class="secondary-btn">Unassign</button>
              </td>
            </tr>
          `).join("")}
        </tbody>
      </table>
    </div>
  `;

  content.querySelectorAll("[data-assign]").forEach(button => {
    button.addEventListener("click", async () => {
      const checkerId = button.dataset.assign;
      const select = content.querySelector(`[data-trip-select="${checkerId}"]`);

      if (!select || !select.value) {
        showToast("Please select a trip first.", "error");
        return;
      }

      const checker = ticketCheckers.find(item => item.id === checkerId);
      const selectedTrip = trips.find(item => item.id === select.value);

      if (!checker || !selectedTrip) {
        showToast("Ticket-checker or trip not found.", "error");
        return;
      }

      // Prevent assigning the same trip to more than one ticket-checker.
      const alreadyAssigned = ticketCheckers.find(
        item => item.id !== checkerId && item.assigned === selectedTrip.id
      );

      if (alreadyAssigned) {
        showToast(`${selectedTrip.id} is already assigned to ${alreadyAssigned.name}.`, "error");
        return;
      }

      try { await save("assign",{id:checker.id,value:selectedTrip.id}); } catch(e){showToast(e.message,"error");return;} checker.assigned = selectedTrip.id;
      draw();
      showToast(`${esc(checker.name)} successfully assigned to ${selectedTrip.id}.`, "success");
    });
  });

  content.querySelectorAll("[data-unassign]").forEach(button => {
    button.addEventListener("click", async () => {
      const checker = ticketCheckers.find(item => item.id === button.dataset.unassign);

      if (!checker) {
        showToast("Ticket-checker not found.", "error");
        return;
      }

      if (!checker.assigned || checker.assigned === "Not Assigned") {
        showToast("This ticket-checker has no assigned trip.", "error");
        return;
      }

      try { await save("assign",{id:checker.id,value:"Not Assigned"}); } catch(e){showToast(e.message,"error");return;} checker.assigned = "Not Assigned";
      draw();
      showToast(`${esc(checker.name)} has been unassigned successfully.`, "success");
    });
  });
}

draw();
