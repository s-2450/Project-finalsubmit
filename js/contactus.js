// in contactus.php via PHP server-side injection.
const STORAGE_KEY = "contactMessages";

/**
 * Loads and displays the simulated 'Sent Mail' inbox content for the current user
 * from the browser's Local Storage.
 */
function loadInbox() {
  // Check if the necessary global variables are available (user must be logged in)
  if (!IS_LOGGED_IN || !CURRENT_USER_EMAIL) return;

  const inboxList = document.getElementById("inboxList");
  const emptyMessage = document.getElementById("inbox-empty-message");
  const clearBtn = document.getElementById("clearInboxBtn");

  // Clear existing list content
  inboxList.innerHTML = "";

  // Read all messages from Local Storage
  let messages;
  try {
    messages = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");
  } catch (e) {
    // Log the error for debugging purposes if JSON parsing fails
    console.error("Error parsing messages from Local Storage:", e);
    messages = [];
  }

  // Only show messages where the saved emailAddress matches
  const userMessages = messages.filter(
    (msg) =>
      msg.emailAddress &&
      msg.emailAddress.toLowerCase() === CURRENT_USER_EMAIL.toLowerCase()
  );

  // Handle Empty Inbox Scenario
  if (userMessages.length === 0) {
    if (emptyMessage) emptyMessage.classList.remove("d-none");
    if (clearBtn) clearBtn.classList.add("d-none");
    return;
  }

  // Show clear button, hide empty message
  if (emptyMessage) emptyMessage.classList.add("d-none");
  if (clearBtn) clearBtn.classList.remove("d-none");

  // Reverse the array to show the newest message first
  userMessages.sort((a, b) => new Date(b.sentAt) - new Date(a.sentAt));

  userMessages.forEach((msg, index) => {
    // Create the list item element
    const item = document.createElement("div");
    item.className =
      "list-group-item list-group-item-action flex-column align-items-start";

    // Format the timestamp
    const dateOptions = {
      year: "numeric",
      month: "short",
      day: "numeric",
      hour: "2-digit",
      minute: "2-digit",
      second: "2-digit",
      hour12: false,
    };
    const sentTime = new Date(msg.sentAt).toLocaleTimeString(
      "en-US",
      dateOptions
    );

    // HTML structure for the message snippet
    item.innerHTML = `
        <div class="d-flex w-100 justify-content-between">
            <h5 class="mb-1 text-primary">${
              msg.emailSubject || "(No Subject)"
            }</h5>
            <small class="text-muted">${sentTime}</small>
        </div>
        <p class="mb-1"><strong>To:</strong> ${msg.recipientAddress}</p>
        <p class="mb-1"><strong>From:</strong> ${msg.emailAddress} (You)</p>
        <small class="text-break">${msg.emailMessage}</small>
    `;
    inboxList.appendChild(item);
  });
}

// Initialization and Form Handling
document.addEventListener("DOMContentLoaded", () => {
  const emailInput = document.getElementById("emailAddress");
  // Initialization for Logged-in State: Pre-fill Email and Load Inbox
  if (IS_LOGGED_IN) {
    // Pre-fill the logged-in user's Email
    if (emailInput && CURRENT_USER_EMAIL) {
      emailInput.value = CURRENT_USER_EMAIL;
      // Make the Email field read-only to prevent logged-in users from changing the sender
      emailInput.readOnly = true;
    }
    loadInbox();
  }

  const contactForm = document.getElementById("contactForm");
  const statusMessage = document.getElementById("status-message");
  const clearInboxBtn = document.getElementById("clearInboxBtn");

  // Form Submission Handler (Simulated Send)
  if (contactForm) {
    contactForm.addEventListener("submit", function (event) {
      event.preventDefault(); // Stop the default browser submission
      event.stopPropagation();

      // Bootstrap's built-in form validation check
      if (!this.checkValidity()) {
        this.classList.add("was-validated");
        return;
      }

      this.classList.add("was-validated");

      // Collect Form Data
      const formData = new FormData(this);
      const messageData = {
        sentAt: new Date().toISOString(), // Store the sent time
        emailAddress: formData.get("emailAddress"),
        recipientAddress: formData.get("recipientAddress"),
        emailSubject: formData.get("emailSubject"),
        emailMessage: formData.get("emailMessage"),
      };

      // Save to Local Storage
      let messages = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");
      messages.push(messageData);
      localStorage.setItem(STORAGE_KEY, JSON.stringify(messages));

      // Display Success Message
      if (statusMessage) {
        statusMessage.classList.remove("d-none", "alert-danger");
        statusMessage.classList.add("alert-success");
        statusMessage.textContent =
          "Message Sent Successfully. Check your inbox below.";
      }

      // Reset Form and Reload Inbox
      this.reset();
      this.classList.remove("was-validated");

      // Restore email input valuefor logged-in users
      if (IS_LOGGED_IN && emailInput && CURRENT_USER_EMAIL) {
        emailInput.value = CURRENT_USER_EMAIL;
      }

      if (IS_LOGGED_IN) {
        loadInbox(); // Reload to show the new message
      }
    });
  }

  // Clear Inbox Button Handler
  if (clearInboxBtn) {
    clearInboxBtn.addEventListener("click", () => {
      if (
        !confirm(
          "Do you really want to clear your simulated sent messages? This cannot be undone."
        )
      ) {
        return;
      }

      // Read all messages
      let allMessages = JSON.parse(localStorage.getItem(STORAGE_KEY) || "[]");

      // Filter out only the current user's messages
      const remainingMessages = allMessages.filter(
        (msg) =>
          !msg.emailAddress ||
          msg.emailAddress.toLowerCase() !== CURRENT_USER_EMAIL.toLowerCase()
      );

      // Save the filtered list back to Local Storage
      localStorage.setItem(STORAGE_KEY, JSON.stringify(remainingMessages));

      // Reload the inbox (which will now show the empty message)
      loadInbox();
    });
  }
});
