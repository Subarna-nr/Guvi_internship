$(document).ready(function () {
  $("#loginForm").on("submit", function (e) {
    e.preventDefault(); // prevent default form submission

    const email = $("#email").val().trim();
    const password = $("#password").val().trim();

    // Basic validation
    if (!email || !password) {
      $("#loginMessage").html('<div class="alert alert-danger">Please fill all fields</div>');
      return;
    }

    // AJAX request to login.php
    $.ajax({
      url: "php/login.php",
      type: "POST",
      data: JSON.stringify({ email: email, password: password }),
      contentType: "application/json",
      success: function (response) {
        if (response.status === "success") {
          // Save token and username in localStorage
          localStorage.setItem("sessionToken", response.token);
          localStorage.setItem("username", response.username);

          $("#loginMessage").html('<div class="alert alert-success">' + response.message + '</div>');

          // Redirect to profile page after short delay
          setTimeout(() => {
            window.location.href = "profile.html";
          }, 1000);
        } else {
          $("#loginMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
        }
      },
      error: function () {
        $("#loginMessage").html('<div class="alert alert-danger">Server error. Please try again later.</div>');
      }
    });
  });
});
