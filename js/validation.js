document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("loginForm");

  // Safety check, only run if the form exists
  if (!form) return;

  const emailInput = document.getElementById("loginEmail");

  // Validation Rule
  const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  // Function to check Email format and update status
  function checkEmailFormat() {
    if (!emailInput) return true;

    const email = emailInput.value.trim();
    const isValid = emailRegex.test(email);

    // This logic handles both the required check (if empty) and the format check (if not valid)
    if (email !== "") {
      emailInput.classList.toggle("is-valid", isValid);
      emailInput.classList.toggle("is-invalid", !isValid);
    } else {
      // If the field is empty, remove is-valid/is-invalid
      emailInput.classList.remove("is-valid", "is-invalid");
    }
    return isValid;
  }

  // Event Listeners
  // Live Validation for Email
  if (emailInput) {
    emailInput.addEventListener("input", checkEmailFormat);
  }

  // Submission Handler (Final check before PHP takes over)
  form.addEventListener("submit", function (event) {
    // Run final checks for the email format
    const isEmailValid = checkEmailFormat();

    // Trigger the overall form validation look
    form.classList.add("was-validated");

    // Check if the email is valid and the browser's built-in checks pass
    if (!isEmailValid || !form.checkValidity()) {
      event.preventDefault();
      event.stopPropagation();
    }
  });
});
