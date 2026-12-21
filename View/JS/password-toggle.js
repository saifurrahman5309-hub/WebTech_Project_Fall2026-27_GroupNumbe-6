document.addEventListener("DOMContentLoaded", function () {
    let toggles = document.querySelectorAll(".password-toggle");

    toggles.forEach(function (button) {
        button.addEventListener("click", function () {
            let wrap = button.closest(".password-wrap");
            let input = wrap.querySelector("input");
            let eyeIcon = button.querySelector(".icon-eye");
            let eyeOffIcon = button.querySelector(".icon-eye-off");

            if (input.type === "password") {
                input.type = "text";
                eyeIcon.style.display = "none";
                eyeOffIcon.style.display = "block";
                button.setAttribute("aria-label", "Hide password");
                button.setAttribute("aria-pressed", "true");
            } else {
                input.type = "password";
                eyeIcon.style.display = "block";
                eyeOffIcon.style.display = "none";
                button.setAttribute("aria-label", "Show password");
                button.setAttribute("aria-pressed", "false");
            }
        });
    });
});
