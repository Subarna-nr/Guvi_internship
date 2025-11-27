$(document).ready(function () {
  const token = localStorage.getItem("sessionToken");
  const username = localStorage.getItem("username");

  if (!token) {
    // No session token → redirect to login
    window.location.href = "login.html";
    return;
  }

  // Pre-fill username (readonly)
  $("#username").val(username);

  // Fetch profile details from backend
  $.ajax({
    url: "php/profile.php",
    type: "POST",
    data: JSON.stringify({ token: token, action: "fetch" }),
    contentType: "application/json",
    success: function (response) {
      if (response.status === "success") {
        const profile = response.profile;
        $("#age").val(profile.age);
        $("#dob").val(profile.dob);
        $("#contact").val(profile.contact);
      } else {
        $("#profileMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
      }
    },
    error: function () {
      $("#profileMessage").html('<div class="alert alert-danger">Error fetching profile</div>');
    }
  });

  // Handle profile update
  $("#profileForm").on("submit", function (e) {
    e.preventDefault();

    const age = $("#age").val().trim();
    const dob = $("#dob").val().trim();
    const contact = $("#contact").val().trim();

    $.ajax({
      url: "php/profile.php",
      type: "POST",
      data: JSON.stringify({
        token: token,
        action: "update",
        age: age,
        dob: dob,
        contact: contact
      }),
      contentType: "application/json",
      success: function (response) {
        if (response.status === "success") {
          $("#profileMessage").html('<div class="alert alert-success">' + response.message + '</div>');
        } else {
          $("#profileMessage").html('<div class="alert alert-danger">' + response.message + '</div>');
        }
      },
      error: function () {
        $("#profileMessage").html('<div class="alert alert-danger">Error updating profile</div>');
      }
    });
  });

  // Handle logout
  $("#logoutBtn").on("click", function () {
    localStorage.removeItem("sessionToken");
    localStorage.removeItem("username");
    window.location.href = "login.html";
  });
});
