document.addEventListener("DOMContentLoaded", () => {
    const codeInput = document.getElementById("ticket_code");
    if (codeInput) {
        codeInput.addEventListener("input", () => {
            codeInput.value = codeInput.value.toUpperCase();
        });
    }
});
