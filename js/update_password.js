document.addEventListener("DOMContentLoaded", function () {
  const form = document.getElementById("updatePasswordForm");
  if (!form) return; // Exit if the form element is not found

  const emailInput = document.getElementById("resetEmail");
  const oldPasswordInput = document.getElementById("oldPassword");
  const newPasswordInput = document.getElementById("newPassword");
  const confirmPasswordInput = document.getElementById("confirmPassword");
  const statusMessage = document.getElementById("status-message"); // Element for displaying success/error messages

  // Elements for displaying password complexity requirements
  const reqs = {
    length: document.getElementById("lengthReq"),
    letter: document.getElementById("letterReq"),
    number: document.getElementById("numberReq"),
  };

  // Validation Rules (Synchronized with the required PHP Regex)
  const validationRules = {
    email: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
    length: { regex: /^.{8,}$/, element: reqs.length },
    letter: { regex: /[A-Za-z]/, element: reqs.letter },
    number: { regex: /[0-9]/, element: reqs.number },
  };

  let isComplexityValid = false;

  // Clears the content and hides the status message element.
  function showStatusMessage(type, message) {
    if (!statusMessage) return;
    statusMessage.classList.remove(
      "d-none",
      "alert-success",
      "alert-danger",
      "alert-warning"
    );
    statusMessage.classList.add(`alert-${type}`);
    statusMessage.textContent = message;
  }

  function clearStatusMessage() {
    if (!statusMessage) return; // Safety check
    statusMessage.classList.add("d-none");
  }

  // Check new password complexity and update the live feedback icons
  function checkNewPasswordComplexity() {
    const password = newPasswordInput.value;
    let allValid = true;

    // Checks the new password against all complexity rules
    for (const key of ["length", "letter", "number"]) {
      const rule = validationRules[key];
      if (!rule.element) continue;

      const isValid = rule.regex.test(password);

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

  // Check if the confirmation password matches the new password
  function checkConfirmPasswordMatch() {
    const isMatch =
      newPasswordInput.value === confirmPasswordInput.value &&
      confirmPasswordInput.value !== "";

    if (confirmPasswordInput.value !== "") {
      confirmPasswordInput.classList.toggle("is-valid", isMatch);
      confirmPasswordInput.classList.toggle("is-invalid", !isMatch);
    } else {
      confirmPasswordInput.classList.remove("is-valid", "is-invalid");
    }
    return isMatch;
  }

  // Check Email format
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

  // Event Listeners
  emailInput.addEventListener("input", checkEmailFormat);
  oldPasswordInput.addEventListener("input", function () {
    this.classList.toggle("is-valid", this.value !== "");
    this.classList.toggle("is-invalid", this.value === "");
  });

  // New Password input triggers complexity check and re-checks the confirmation match
  newPasswordInput.addEventListener("input", function () {
    checkNewPasswordComplexity();
    checkConfirmPasswordMatch();
    this.classList.toggle("is-valid", this.value !== "" && isComplexityValid);
    this.classList.toggle(
      "is-invalid",
      this.value === "" || !isComplexityValid
    );
  });

  confirmPasswordInput.addEventListener("input", checkConfirmPasswordMatch);

  // Form Submission Handler (Final client-side check)
  form.addEventListener("submit", function (event) {
    event.preventDefault(); // Stop! Let me check first.
    event.stopPropagation();
    clearStatusMessage();

    // Re-run all validations
    const emailValid = checkEmailFormat();
    const oldPassNotEmpty = oldPasswordInput.value !== "";
    const complexityValid = checkNewPasswordComplexity();
    const isMatch = checkConfirmPasswordMatch();

    // Apply validation style for Old Password
    oldPasswordInput.classList.toggle("is-invalid", !oldPassNotEmpty);

    // Ensure the new password gets the is-invalid state if it fails complexity/is empty
    if (newPasswordInput.value === "" || !complexityValid) {
      newPasswordInput.classList.add("is-invalid");
    }

    // Check overall front-end validity
    if (emailValid && oldPassNotEmpty && complexityValid && isMatch) {
      // Front-end passed! Sending it to PHP now
      form.submit();
    } else {
      // Only show a general message if the statusMessage element exists
      if (statusMessage) {
        showStatusMessage(
          "danger",
          "Please fix all errors in the form before submitting."
        );
      }
    }

    // Apply Bootstrap validation styles to show feedback
    form.classList.add("was-validated");
  });

  // Run once on initial load
  checkNewPasswordComplexity();
});
