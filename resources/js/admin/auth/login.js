//# sourceMappingURL=adminlte.min.js.map
document.addEventListener("DOMContentLoaded", function () {
    const passwordInput = document.getElementById("loginPassword");
    const toggleButton = document.getElementById("togglePassword");
    const toggleIcon = document.getElementById("toggleIcon");

    if (toggleButton && passwordInput) {
        toggleButton.addEventListener("click", function () {
            // تغییر نوع اینپوت از password به text و بالعکس
            const type =
                passwordInput.getAttribute("type") === "password"
                    ? "text"
                    : "password";
            passwordInput.setAttribute("type", type);

            // تغییر آیکون چشم
            toggleIcon.classList.toggle("bi-eye");
            toggleIcon.classList.toggle("bi-eye-slash");
        });
    }
});
document.addEventListener("DOMContentLoaded", () => {
    const timerEl = document.getElementById("timer");
    const submitBtn = document.querySelector('button[type="submit"]'); // finding submit button

    if (timerEl) {
        let seconds = parseInt(timerEl.textContent);

        // disable login button when countdown starts
        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.classList.add("disabled"); // for disabled bootstrap style AdminLTE
        }

        const interval = setInterval(() => {
            seconds--;
            timerEl.textContent = seconds;

            if (seconds <= 0) {
                clearInterval(interval);

                // 
                if (submitBtn) {
                    submitBtn.disabled = false;
                    submitBtn.classList.remove("disabled");
                }

                document.getElementById("throttle-alert").innerHTML =
                    "زمان تمام شد، لطفاً مجدداً تلاش کنید.";
            }
        }, 1000);
    }
});
