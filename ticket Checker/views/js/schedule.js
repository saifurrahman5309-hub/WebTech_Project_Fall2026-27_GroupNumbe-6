function filterSchedules() {
    const input = document.getElementById("searchSchedule");
    if (!input) return;
    const filter = input.value.toLowerCase();
    const rows = document.querySelectorAll("#scheduleTable tbody tr");
    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = text.includes(filter) ? "" : "none";
    });
}
