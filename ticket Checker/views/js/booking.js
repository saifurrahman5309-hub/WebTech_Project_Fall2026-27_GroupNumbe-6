document.addEventListener("DOMContentLoaded", () => {
    const busSelect = document.getElementById("bus_number");
    const routeInput = document.getElementById("route");
    const fareInput = document.getElementById("fare");

    if (busSelect) {
        busSelect.addEventListener("change", () => {
            const option = busSelect.options[busSelect.selectedIndex];
            if (option && option.dataset.route) {
                routeInput.value = option.dataset.route;
                fareInput.value = option.dataset.fare;
            }
        });
    }
});
