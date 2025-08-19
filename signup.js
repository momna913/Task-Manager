document.addEventListener('DOMContentLoaded', function () {
    const form = document.querySelector('form');
    const nameInput = document.querySelector('input[name="name"]');
    const emailInput = document.querySelector('input[name="email"]');
    const passwordInput = document.querySelector('input[name="password"]');
    const roleSelect = document.querySelector('select[name="role"]');
    const submitButton = document.querySelector('button[type="submit"]');
    const togglePassword = document.querySelector('#togglePassword');

    // Email validation regex
    const emailRegex = /^[a-zA-Z0-9._-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,6}$/;

    // Form submission event listener
    form.addEventListener('submit', function (e) {
        // Clear previous error messages
        let errors = [];
        
        // Name validation
        if (nameInput.value.trim() === "") {
            errors.push("Name is required.");
        }

        // Email validation
        if (emailInput.value.trim() === "") {
            errors.push("Email is required.");
        } else if (!emailRegex.test(emailInput.value.trim())) {
            errors.push("Invalid email format.");
        }

        // Password validation
        if (passwordInput.value.trim() === "") {
            errors.push("Password is required.");
        } else if (passwordInput.value.length < 8) {
            errors.push("Password must be at least 8 characters long.");
        }

        // Role validation
        if (roleSelect.value === "") {
            errors.push("Please select a role.");
        }

        // If there are any errors, prevent form submission and show errors
        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join("\n"));
        }
    });

    // Toggle password visibility
    togglePassword.addEventListener('click', function () {
        // Toggle the type of the password field between "password" and "text"
        const type = passwordInput.type === "password" ? "text" : "password";
        passwordInput.type = type;

        // Toggle the eye icon between open and closed
        this.classList.toggle('fa-eye');
        this.classList.toggle('fa-eye-slash');
    });
});
