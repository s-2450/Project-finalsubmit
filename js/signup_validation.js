document.addEventListener("DOMContentLoaded", function () {
  // Get the main form element
  const form = document.querySelector("form");
  if (!form) return;

  // Grab all the input fields we need to validate
  const usernameInput = document.getElementById("exampleInputUsername1");
  const emailInput = document.getElementById("exampleInputEmail1");
  const passwordInput = document.getElementById("exampleInputPassword1");
  const confirmInput = document.getElementById("exampleInputPassword2");
  const termsCheckbox = document.getElementById("termsCheckbox");

  // Get the Password Requirements list and individual list items
  const reqsContainer = document.getElementById("password-reqs-signup");
  const reqs = {
    length: document.getElementById("lengthReqSignup"),
    letter: document.getElementById("letterReqSignup"),
    number: document.getElementById("numberReqSignup"),
  };

  // Validation Rules
  const validationRules = {
    email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, // Basic email format regex
    // Must be at least 8 characters
    length: { regex: /^.{8,}$/, element: reqs.length },
    // Must contain at least one letter (A-Z or a-z)
    letter: { regex: /[A-Za-z]/, element: reqs.letter },
    // Must contain at least one number (0-9)
    number: { regex: /[0-9]/, element: reqs.number },
  };

  let isComplexityValid = false; // Flag to track if the password meets ALL complexity rules

  // Function to check password complexity and update the live feedback icons
  function checkPasswordComplexity() {
    const password = passwordInput.value;
    let allValid = true;

    for (const key of ["length", "letter", "number"]) {
      const rule = validationRules[key];
      if (!rule || !rule.element) continue; // Safety check in case HTML is missing an element

      const isValid = rule.regex.test(password);

      // Update text color
      rule.element.classList.toggle("text-success", isValid);
      rule.element.classList.toggle("text-danger", !isValid);

      // Update Icon
      const icon = rule.element.querySelector("i");
      if (icon) {
        icon.className = isValid
          ? "bi bi-check-circle-fill"
          : "bi bi-x-circle-fill";
      }

      if (!isValid) {
        allValid = false;
      }
    }
    isComplexityValid = allValid;
    return allValid;
  }

  // Function to check if confirmation password matches the first one
  function checkConfirmMatch() {
    const isMatch =
      passwordInput.value === confirmInput.value && confirmInput.value !== "";

    // Show validation state only if the user has typed something
    if (confirmInput.value !== "") {
      confirmInput.classList.toggle("is-valid", isMatch);
      confirmInput.classList.toggle("is-invalid", !isMatch);
    } else {
      // Clear status if empty
      confirmInput.classList.remove("is-valid", "is-invalid");
    }
    return isMatch;
  }

  // Function to check email format
  function checkEmailFormat() {
    const email = emailInput.value.trim();
    const isValid = validationRules.email.test(email);

    if (email !== "") {
      emailInput.classList.toggle("is-valid", isValid);
      emailInput.classList.toggle("is-invalid", !isValid);
    } else {
      emailInput.classList.remove("is-valid", "is-invalid");
    }
    return isValid;
  }

  // Live Validation for Email
  emailInput.addEventListener("input", checkEmailFormat);

  // Live Validation for Passwords
  passwordInput.addEventListener("input", function () {
    const complexityOK = checkPasswordComplexity(); // Re-check complexity instantly
    checkConfirmMatch(); // Re-check if the confirmation field still matches

    const isFilled = this.value !== "";
    this.classList.toggle("is-valid", isFilled && complexityOK);
    this.classList.toggle("is-invalid", isFilled && !complexityOK);

    // If password is still invalid, keep the requirements list visible
    if (!complexityOK && reqsContainer) {
      reqsContainer.style.display = "block";
    }
  });

  // Live Match Check for Confirmation Password
  confirmInput.addEventListener("input", checkConfirmMatch);

  // Terms Checkbox validation state
  termsCheckbox.addEventListener("change", function () {
    this.classList.toggle("is-valid", this.checked);
    this.classList.toggle("is-invalid", !this.checked);
  });

  // UX: Show/Hide Password Requirements on Focus/Blur
  if (reqsContainer) {
    // Show when focused
    passwordInput.addEventListener("focus", function () {
      reqsContainer.style.display = "block";
    });

    // Hide when blur (loses focus)
    passwordInput.addEventListener("blur", function () {
      // Only hide if the field is valid or empty
      if (isComplexityValid || this.value === "") {
        reqsContainer.style.display = "none";
      }
    });

    // Initial state: Hidden
    reqsContainer.style.display = "none";
    checkPasswordComplexity(); // Run once to set initial text colors/icons
  }

  // Submission Handler (Final check before PHP takes over)
  form.addEventListener("submit", function (event) {
    // Run final checks for all critical fields to set their invalid states
    const isEmailValid = checkEmailFormat();
    const isComplexityOK = checkPasswordComplexity();
    const isPasswordValid = passwordInput.value !== "" && isComplexityOK;
    const isConfirmValid = checkConfirmMatch();
    const areTermsAccepted = termsCheckbox.checked;

    // Trigger the 'was-validated' class to show all Bootstrap errors
    form.classList.add("was-validated");

    // Check our custom validations AND the browser's built-in checks (form.checkValidity())
    if (
      !isEmailValid ||
      !isPasswordValid ||
      !isConfirmValid ||
      !areTermsAccepted ||
      !form.checkValidity()
    ) {
      event.preventDefault(); // Stop the form submission
      event.stopPropagation();

      if (!isComplexityOK && reqsContainer) {
        reqsContainer.style.display = "block";
      }
    }
  });
});
