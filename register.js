$(document).ready(function () {
  $("#registerForm").on("submit", function (e) {
    e.preventDefault(); // prevent default form submission

    const username = $("#username").val().trim();
    const email = $("#email").val().trim();
    const password = $("#password").val().trim();

    // Basic validation
    if (!username || !email || !password) {
      $("#registerMessage").html('<div class="alert alert-danger">Please fill all fields</div>');
      return;
    }

    // AJAX request to register.php
    $.ajax({
      url: "php/register.php",
      type: "POST",
      data: JSON.stringify({
        username: username,
        email: email,
        password: password
      }),
      contentType: "application/json",
      success: function (response) {
        if (response.status === "success") {
          $("#registerMessage").html('<div class="alert alert-success">' + response.message + '</div>');

          // Redirect to login page after short delay
          setTimeout(() => {
            window.location.href = "login.html";
          }, 1500);
        } else {
          $("#registerMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
        }
      },
      error: function () {
        $("#registerMessage").html('<div class="alert alert-danger">Server error. Please try again later.</div>');
      }
    });
  });
});

