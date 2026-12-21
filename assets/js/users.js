
// 1. GET HTML ELEMENTS


const fullname = document.getElementById("fullname");
const username = document.getElementById("username");
const password = document.getElementById("password");
const role = document.getElementById("role");
const usernameMessage = document.getElementById("usernameMessage");
const userForm = document.getElementById("userForm");
const submitBtn = document.getElementById("submitBtn");


// 2. USERNAME STATUS VARIABLES


let usernameAvailable = false;
let usernameChecking = false;
let usernameTimer;


// 3. DISPLAY VALIDATION MESSAGES


function showMessage(input, messageId, message, isValid) {
  const messageElement = document.getElementById(messageId);

  messageElement.textContent = message;

  messageElement.className = isValid ? "text-success" : "text-danger";

  input.classList.toggle("is-valid", isValid);
  input.classList.toggle("is-invalid", !isValid);
}


// 4. FULL NAME VALIDATION


function validateFullname() {
  const value = fullname.value.trim();

  const namePattern = /^[a-zA-Z ]+$/;

  if (value === "") {
    showMessage(fullname, "fullnameMessage", "Full name is required", false);

    return false;
  }

  if (value.length < 3) {
    showMessage(
      fullname,
      "fullnameMessage",
      "Name must contain at least 3 characters",
      false,
    );

    return false;
  }

  if (!namePattern.test(value)) {
    showMessage(
      fullname,
      "fullnameMessage",
      "Only letters and spaces are allowed",
      false,
    );

    return false;
  }

  showMessage(fullname, "fullnameMessage", "Valid full name", true);

  return true;
}


// 5. PASSWORD VALIDATION


function validatePassword() {
  const value = password.value;

  if (value === "") {
    showMessage(password, "passwordMessage", "Password is required", false);

    return false;
  }

  if (value.length < 8) {
    showMessage(
      password,
      "passwordMessage",
      "Password must contain at least 8 characters",
      false,
    );

    return false;
  }

  showMessage(password, "passwordMessage", "Password length is valid", true);

  return true;
}


// 6. ROLE VALIDATION


function validateRole() {
  const value = role.value;

  if (value !== "manager" && value !== "storekeeper") {
    showMessage(role, "roleMessage", "Please select a valid role", false);

    return false;
  }

  showMessage(role, "roleMessage", "Valid role", true);

  return true;
}


// 7. DISPLAY USERNAME MESSAGE


function showUsernameMessage(message, isValid) {
  usernameMessage.textContent = message;

  if (isValid === true) {
    usernameMessage.className = "text-success";
  } else if (isValid === false) {
    usernameMessage.className = "text-danger";
  } else {
    usernameMessage.className = "text-secondary";
  }
}


// 8. AJAX USERNAME VALIDATION


username.addEventListener("input", function () {
  clearTimeout(usernameTimer);

  const value = username.value.trim();

  const usernamePattern = /^[a-zA-Z0-9_]+$/;

  usernameAvailable = false;

  // Empty validation
  if (value === "") {
    usernameChecking = false;

    showUsernameMessage("Username is required", false);

    validateForm();

    return;
  }

  // Length validation
  if (value.length < 4) {
    usernameChecking = false;

    showUsernameMessage("Username must contain at least 4 characters", false);

    validateForm();

    return;
  }

  // Character validation
  if (!usernamePattern.test(value)) {
    usernameChecking = false;

    showUsernameMessage("Only letters, numbers and underscores allowed", false);

    validateForm();

    return;
  }

  // Show checking message
  usernameChecking = true;

  showUsernameMessage("Checking username...", null);

  validateForm();

  // Wait 500 milliseconds before sending AJAX request
  usernameTimer = setTimeout(async function () {
    try {
      const formData = new FormData();

      formData.append("username", value);

      // Send AJAX request to PHP
      const response = await fetch(userForm.dataset.checkUsername, {
        method: "POST",
        body: formData,
      });

      if (!response.ok) {
        throw new Error("Server error: " + response.status);
      }

const responseText = await response.text();

console.log("SERVER RESPONSE:", responseText);

let data;

try {
  data = JSON.parse(responseText);
} catch (error) {
  console.error("JSON ERROR:", error);
  throw error;
}

      // Ignore outdated responses
      if (username.value.trim() !== value) {
        return;
      }

      usernameAvailable = data.available;

      usernameChecking = false;

      // Display PHP response
      showUsernameMessage(data.message, data.available);

      username.classList.toggle("is-valid", data.available);
      username.classList.toggle("is-invalid", !data.available);

      validateForm();
    } catch (error) {
      // Ignore outdated requests
      if (username.value.trim() !== value) {
        return;
      }

      usernameAvailable = false;

      usernameChecking = false;

      showUsernameMessage("Unable to check username. Try again.", false);

      validateForm();

      console.error(error);
    }
  }, 500);
});


// 9. VALIDATE COMPLETE FORM


function validateForm() {
  const nameValid = validateFullname();

  const passwordValid = validatePassword();

  const roleValid = validateRole();

  const formValid =
    nameValid &&
    passwordValid &&
    roleValid &&
    usernameAvailable &&
    !usernameChecking;

  submitBtn.disabled = !formValid;

  return formValid;
}


// 10. EVENT LISTENERS


// Full name validation while typing
fullname.addEventListener("input", validateForm);

// Password validation while typing
password.addEventListener("input", validateForm);

// Role validation when selected
role.addEventListener("change", validateForm);


// 11. PREVENT INVALID FORM SUBMISSION

userForm.addEventListener("submit", function (event) {
  if (!validateForm()) {
    event.preventDefault();
  }
});
