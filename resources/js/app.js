import "./bootstrap";
import Alpine from "alpinejs";

window.Alpine = Alpine;
Alpine.start();

document.addEventListener("DOMContentLoaded", function () {
    const togglePasswordBtn = document.querySelector(".toggle-password");
    const passwordInput = document.getElementById("password");
    const toggleIcon = document.getElementById("toggleIcon");

    if (togglePasswordBtn && passwordInput && toggleIcon) {
        togglePasswordBtn.addEventListener("click", function () {
            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                toggleIcon.classList.remove("fa-eye");
                toggleIcon.classList.add("fa-eye-slash");
            } else {
                passwordInput.type = "password";
                toggleIcon.classList.remove("fa-eye-slash");
                toggleIcon.classList.add("fa-eye");
            }
        });
    }

    const roleSelect = document.querySelector(".role-select");
    if (roleSelect) {
        roleSelect.addEventListener("change", function (e) {
            const body = document.body;
            body.classList.remove("role-admin", "role-dosen", "role-mahasiswa");
            if (e.target.value) {
                body.classList.add(`role-${e.target.value}`);
            }
        });
    }

    const loginForm = document.querySelector(".login-form");
    if (loginForm) {
        loginForm.addEventListener("submit", function (e) {
            const role = document.getElementById("role").value;
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;

            if (!role) {
                alert("Silakan pilih role terlebih dahulu");
                return false;
            }
            if (!email) {
                alert("Email harus diisi");
                return false;
            }
            if (!password) {
                alert("Password harus diisi");
                return false;
            }

            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailPattern.test(email)) {
                alert("Format email tidak valid");
                return false;
            }
        });
    }

    const rememberMeCheckbox = document.querySelector('input[name="remember"]');
    const emailInput = document.getElementById("email");

    if (rememberMeCheckbox && emailInput) {
        const savedEmail = localStorage.getItem("rememberedEmail");
        if (savedEmail) {
            emailInput.value = savedEmail;
            rememberMeCheckbox.checked = true;
        }

        if (loginForm) {
            loginForm.addEventListener("submit", function () {
                if (rememberMeCheckbox.checked) {
                    localStorage.setItem("rememberedEmail", emailInput.value);
                } else {
                    localStorage.removeItem("rememberedEmail");
                }
            });
        }
    }
});

export function togglePassword() {
    const passwordInput = document.getElementById("password");
    const toggleIcon = document.getElementById("toggleIcon");

    if (passwordInput && toggleIcon) {
        if (passwordInput.type === "password") {
            passwordInput.type = "text";
            toggleIcon.classList.remove("fa-eye");
            toggleIcon.classList.add("fa-eye-slash");
        } else {
            passwordInput.type = "password";
            toggleIcon.classList.remove("fa-eye-slash");
            toggleIcon.classList.add("fa-eye");
        }
    }
}

window.togglePassword = togglePassword;