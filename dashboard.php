<?php
session_start();
if (!isset($_SESSION['email'])) {
  // Redirect to login page if not logged in
  header("Location: login.html");
  exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>User</title>


  <!-- Layout styles -->
  <link rel="stylesheet" href="assets/css/style.css">
  <!-- End layout styles -->
  <link rel="shortcut icon" href="assets/images/favicon.png" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script>
    $(document).ready(function() {
      $('#registerForm').submit(function(e) {
        e.preventDefault();

        var formData = $(this).serialize();

        $.ajax({
          type: 'POST',
          url: 'form.php', // your PHP file
          data: formData,
          dataType: 'json', // Expect JSON response
          success: function(response) {
            alert(response.message); // Show alert message from server response
            $('#registerForm')[0].reset(); // Reset form fields
          },
          error: function(xhr, status, error) {
            console.error(xhr.responseText);
          }
        });
      });
    });
  </script>
</head>

<body>

  <div class="container-scroller">
    <!-- partial:partials/_navbar.html -->
    <nav class="navbar default-layout-navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
      <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-start">
        <a class="navbar-brand brand-logo" href="#">Milky</a>
      </div>
      <div class="navbar-menu-wrapper d-flex align-items-stretch">
        <button class="navbar-toggler navbar-toggler align-self-center" type="button" data-toggle="minimize">
          <span><i class="bi bi-list"></i></span>
        </button>
        <div class="search-field d-none d-md-block">
          <form class="d-flex align-items-center h-100" action="#">
            <div class="input-group">
              <div class="input-group-prepend bg-transparent">
                <i class="bi bi-search input-group-text border-0"></i>
              </div>
              <input type="text" class="form-control bg-transparent border-0" placeholder="Search Service">
            </div>
          </form>
        </div>
        <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
          <span class="mdi mdi-menu"></span>
        </button>
      </div>
    </nav>
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item nav-profile">
            <a href="#" class="nav-link">
              <div class="nav-profile-image">
              <img src="img/admin.png" alt="profile" />
                <span class="login-status online"></span>
                <!--change to offline or busy as needed-->
              </div>
              <div class="nav-profile-text d-flex flex-column">
                <span class="text-secondary mb-2">Hello!</span>
                <span class="font-weight-bold"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
              </div>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#">
              <span class="menu-title">Dashboard</span>
              <i class="bi bi-house-gear menu-icon"></i>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="logout.php">
              <span class="menu-title">Log Out</span>
              <i class="bi bi-box-arrow-left menu-icon"></i>
            </a>
          </li>
        </ul>
      </nav>

      <div class="col-md-6 grid-margin stretch-card">
        <div class="card mx-5" style="background-color: rgba(238, 130, 238, 0.173);">
          <div class="card-body">
            <h4 class="card-title">Fill Registration form</h4>
            <p class="card-description"> For getting benifits </p>
            <form class="forms-sample" id="registerForm">
              <div class="form-group">
                <label for="name">Username</label>
                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($_SESSION['name']); ?>" readonly>
              </div>
              <div class="form-group">
                <label for="email">Email address</label>
                <input type="email" class="form-control" id="email" name="email" value="<?php echo htmlspecialchars($_SESSION['email']); ?>" readonly>
              </div>
              <div class="form-group">
                <label for="phone_no">Phone_no </label>
                <input type="number" class="form-control" id="phone_no" name="phone_no" placeholder="Phone_no">
              </div>
              <div class="form-group">
                <label for="aadhar">Aadhar Card Number </label>
                <input type="number" class="form-control" id="aadhar" name="aadhar" placeholder="Aadhar_no">
              </div>
              <div class="form-group">
                <label for="bankname">Bank name </label>
                <input type="text" class="form-control" id="bankname" name="bankname" placeholder="bankname">
              </div>
              <div class="form-group">
                <label for="account">Account_no </label>
                <input type="number" class="form-control" id="account" name="account" placeholder="Account_no">
              </div>
              <div class="form-group">
                <label for="taluka">Taluka</label>
                <select class="form-control" id="taluka" name="taluka" style="height: 46px;">
                  <option value="Satara">Select Here</option>
                  <option value="Satara">Satara</option>
                  <option value="Koregaon">Koregaon</option>
                  <option value="Wai">Wai</option>
                  <option value="Karad">Karad</option>
                </select>
              </div>
              <div class="form-group">
                <label for="village">Village</label>
                <select class="form-control" id="village" name="village" style="height: 46px;">
                  <option value="Satara">Select Here</option>
                  <option value="Varye">Varye</option>
                  <option value="Nele">Nele</option>
                  <option value="Kidgon">Kidgon</option>
                  <option value="Ramnager">Ramnager</option>
                </select>
              </div>
              <div class="form-group">
                <label for="address">Address:</label>
                <textarea class="form-control" id="address" name="address" rows="4" required placeholder="Adress.."></textarea>
              </div>
              <button type="submit" class="btn btn-gradient-primary me-2">Submit</button>

            </form>
          </div>
        </div>
      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>

</html>