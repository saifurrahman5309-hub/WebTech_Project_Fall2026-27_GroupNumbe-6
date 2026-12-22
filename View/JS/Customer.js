console.log("Customer.js Connected");

let selectedScheduleId = 0;
let selectedFare = 0;

function showError(id, msg) {
    let el = document.getElementById(id);
    if (el) el.innerHTML = msg;
}

function clearError(id) {
    let el = document.getElementById(id);
    if (el) el.innerHTML = "";
}

function getTodayString() {
    let now = new Date();
    return now.getFullYear() + "-" +
           String(now.getMonth() + 1).padStart(2, "0") + "-" +
           String(now.getDate()).padStart(2, "0");
}

/* ---------- BOOK TICKET: SEARCH AJAX ---------- */
function searchBusesAJAX() {
    let from = document.getElementById("FromCity").value;
    let to = document.getElementById("ToCity").value;
    let date = document.getElementById("TravelDate").value;
    let type = document.getElementById("CoachType").value;
    let result = document.getElementById("SearchResult");

    let ok = true;
    if (from === "") { showError("FromError", "Select departure city."); ok = false; } else clearError("FromError");
    if (to === "") { showError("ToError", "Select destination city."); ok = false; }
    else if (to === from) { showError("ToError", "Departure and destination cannot be the same."); ok = false; }
    else clearError("ToError");
    if (!date) { showError("TravelDateError", "Select a travel date."); ok = false; }
    else if (date < getTodayString()) { showError("TravelDateError", "Date cannot be in the past."); ok = false; }
    else clearError("TravelDateError");

    if (!ok) {
        result.className = "failed";
        result.innerHTML = "Please fix the errors.";
        return false;
    }

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            result.className = "success";
            result.innerHTML = this.responseText;
        }
    };
    xhttp.open("POST", "../../Controller/BookingController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=search&from=" + encodeURIComponent(from) + "&to=" + encodeURIComponent(to) +
               "&date=" + encodeURIComponent(date) + "&coach_type=" + encodeURIComponent(type));
    return false;
}

function loadSeats(scheduleId, label, fare) {
    selectedScheduleId = scheduleId;
    selectedFare = fare;
    document.getElementById("busLabel").innerHTML = "Selected Bus: " + label + " (Fare: " + fare + " BDT)";
    clearError("SeatError");
    document.getElementById("SeatResult").innerHTML = "";

    document.querySelectorAll(".seat").forEach(s => {
        if (!s.classList.contains("booked")) s.classList.remove("selected");
    });

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let bookedSeats = this.responseText ? this.responseText.split(",") : [];
            document.querySelectorAll(".seat").forEach(s => {
                if (bookedSeats.includes(s.textContent.trim())) {
                    s.classList.add("booked");
                    s.classList.remove("selected");
                } else {
                    s.classList.remove("booked");
                }
            });
        }
    };
    xhttp.open("POST", "../../Controller/BookingController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=getSeats&schedule_id=" + scheduleId);
}

document.addEventListener("DOMContentLoaded", function () {
    let seats = document.querySelectorAll(".seat");
    seats.forEach(s => {
        s.addEventListener("click", function () {
            if (this.classList.contains("booked")) return;
            this.classList.toggle("selected");
            clearError("SeatError");
        });
    });
});

function validateSeatSelection() {
    let selected = document.querySelectorAll(".seat.selected");
    let result = document.getElementById("SeatResult");

    if (selectedScheduleId === 0) {
        showError("SeatError", "Please search and select a bus first.");
        return;
    }
    if (selected.length === 0) {
        showError("SeatError", "Please select at least one seat.");
        return;
    }
    if (selected.length > 5) {
        showError("SeatError", "You can select a maximum of 5 seats.");
        return;
    }
    clearError("SeatError");
    let names = [];
    selected.forEach(s => names.push(s.textContent.trim()));

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.split("|");
            if (parts[0] === "success") {
                result.className = "success";
                result.innerHTML = parts[1];
            } else {
                result.className = "failed";
                result.innerHTML = parts[1] || "Booking failed.";
            }
        }
    };
    xhttp.open("POST", "../../Controller/BookingController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=book&schedule_id=" + selectedScheduleId + "&seats=" + encodeURIComponent(names.join(",")) + "&fare=" + selectedFare);
}

/* ---------- MY TICKETS: CANCEL AJAX ---------- */
function cancelTicket(btn, ticketId) {
    let row = btn.parentNode.parentNode;
    if (!confirm("Cancel this ticket?")) return;

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.split("|");
            let result = document.getElementById("TicketResult");
            if (parts[0] === "success") {
                row.parentNode.removeChild(row);
                result.className = "success";
                result.innerHTML = parts[1];
            } else {
                result.className = "failed";
                result.innerHTML = parts[1];
            }
        }
    };
    xhttp.open("POST", "../../Controller/TicketController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=cancel&ticket_id=" + ticketId);
}

function downloadTicket(btn) {
    let c = btn.parentNode.parentNode.cells;
    let text = "BUS TICKET\n" +
               "Ticket No: " + c[0].textContent + "\n" +
               "Route: "     + c[1].textContent + "\n" +
               "Date: "      + c[2].textContent + "\n" +
               "Seat: "      + c[3].textContent + "\n" +
               "Fare: "      + c[4].textContent + "\n";
    let blob = new Blob([text], { type: "text/plain" });
    let link = document.createElement("a");
    link.href = URL.createObjectURL(blob);
    link.download = c[0].textContent + ".txt";
    link.click();
    URL.revokeObjectURL(link.href);
}

/* ---------- PROFILE: EDIT + AJAX UPDATE ---------- */
let profileFields = [
    { view: "NameView", input: "ProfileName" },
    { view: "EmailView", input: "ProfileEmail" },
    { view: "PhoneView", input: "ProfilePhone" },
    { view: "AddressView", input: "ProfileAddress" }
];

function setEditMode(editing) {
    profileFields.forEach(f => {
        document.getElementById(f.view).style.display = editing ? "none" : "inline";
        document.getElementById(f.input).style.display = editing ? "block" : "none";
    });
    document.getElementById("EditBtn").style.display = editing ? "none" : "inline-block";
    document.getElementById("SaveBtn").style.display = editing ? "inline-block" : "none";
    document.getElementById("CancelEditBtn").style.display = editing ? "inline-block" : "none";
}

function startEditProfile() {
    profileFields.forEach(f => {
        document.getElementById(f.input).value = document.getElementById(f.view).textContent.trim();
    });
    document.getElementById("ProfileResult").innerHTML = "";
    setEditMode(true);
}

function cancelEditProfile() {
    ["ProfileNameError", "ProfileEmailError", "ProfilePhoneError", "ProfileAddressError"].forEach(clearError);
    document.getElementById("ProfileResult").innerHTML = "";
    setEditMode(false);
}

function saveProfile() {
    let name = document.getElementById("ProfileName").value.trim();
    let email = document.getElementById("ProfileEmail").value.trim();
    let phone = document.getElementById("ProfilePhone").value.trim();
    let address = document.getElementById("ProfileAddress").value.trim();
    let result = document.getElementById("ProfileResult");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.split("|");
            if (parts[0] === "success") {
                document.getElementById("NameView").textContent = name;
                document.getElementById("EmailView").textContent = email;
                document.getElementById("PhoneView").textContent = phone;
                document.getElementById("AddressView").textContent = address;
                setEditMode(false);
                result.className = "success";
                result.innerHTML = parts[1];
            } else {
                result.className = "failed";
                result.innerHTML = parts[1];
            }
        }
    };
    xhttp.open("POST", "../../Controller/ProfileController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=update&name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) +
               "&phone=" + encodeURIComponent(phone) + "&address=" + encodeURIComponent(address));
}

/* ---------- SUPPORT: AJAX SEND ---------- */
function validateSupportForm() {
    let name = document.getElementById("SupportName").value.trim();
    let email = document.getElementById("SupportEmail").value.trim();
    let issue = document.getElementById("IssueType").value;
    let message = document.getElementById("SupportMessage").value.trim();
    let result = document.getElementById("ResultText");

    let xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function () {
        if (this.readyState == 4 && this.status == 200) {
            let parts = this.responseText.split("|");
            if (parts[0] === "success") {
                result.className = "success";
                result.innerHTML = parts[1];
            } else {
                result.className = "failed";
                result.innerHTML = parts[1];
            }
        }
    };
    xhttp.open("POST", "../../Controller/SupportController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("action=send&name=" + encodeURIComponent(name) + "&email=" + encodeURIComponent(email) +
               "&issue_type=" + encodeURIComponent(issue) + "&message=" + encodeURIComponent(message));
    return false;
}

function toggleFaq(cell) {
    let answerRow = cell.parentNode.nextElementSibling;
    answerRow.style.display = (answerRow.style.display === "none") ? "table-row" : "none";
}