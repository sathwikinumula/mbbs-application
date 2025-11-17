<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MBBS Application Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="container py-5">
  <div class="card shadow-sm">
    <div class="card-body">
      <h1 class="h3 mb-4 text-center text-primary">MBBS Application Form</h1>

      <form id="mbbsForm" action="submit.php" method="post" novalidate>
        <div class="row g-3">

          <!-- Name -->
          <div class="col-md-6">
            <label for="first_name" class="form-label">First Name</label>
            <input type="text" class="form-control" id="first_name" name="first_name" required>
            <div class="invalid-feedback">Please enter first name.</div>
          </div>

          <div class="col-md-6">
            <label for="last_name" class="form-label">Last Name</label>
            <input type="text" class="form-control" id="last_name" name="last_name" required>
            <div class="invalid-feedback">Please enter last name.</div>
          </div>

          <!-- DOB and Gender -->
          <div class="col-md-4">
            <label for="dob" class="form-label">Date of Birth</label>
            <input type="date" class="form-control" id="dob" name="dob" required>
            <div class="invalid-feedback">Enter your date of birth.</div>
          </div>

          <div class="col-md-4">
            <label for="gender" class="form-label">Gender</label>
            <select class="form-select" id="gender" name="gender" required>
              <option value="">Choose...</option>
              <option>Male</option>
              <option>Female</option>
              <option>Other</option>
            </select>
            <div class="invalid-feedback">Please select gender.</div>
          </div>

          <div class="col-md-4">
            <label for="category" class="form-label">Category</label>
            <select class="form-select" id="category" name="category">
              <option>General</option>
              <option>OBC</option>
              <option>SC</option>
              <option>ST</option>
              <option>EWS</option>
              <option>Other</option>
            </select>
          </div>

          <!-- Contact Info -->
          <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control" id="email" name="email" required>
            <div class="invalid-feedback">Enter a valid email address.</div>
          </div>

          <div class="col-md-6">
            <label for="phone" class="form-label">Phone</label>
            <input type="tel" class="form-control" id="phone" name="phone" required pattern="[0-9()+\-\\s]{7,20}">
            <div class="invalid-feedback">Enter a valid phone number.</div>
          </div>

          <!-- Address -->
          <div class="col-12">
            <label for="address" class="form-label">Address</label>
            <textarea class="form-control" id="address" name="address" rows="2"></textarea>
          </div>

          <div class="col-md-4">
            <label for="city" class="form-label">City</label>
            <input type="text" class="form-control" id="city" name="city">
          </div>

          <div class="col-md-4">
            <label for="state" class="form-label">State</label>
            <input type="text" class="form-control" id="state" name="state">
          </div>

          <div class="col-md-4">
            <label for="zipcode" class="form-label">Zipcode</label>
            <input type="text" class="form-control" id="zipcode" name="zipcode">
          </div>

          <!-- Education -->
          <div class="col-md-8">
            <label for="qualification" class="form-label">Highest Qualification</label>
            <input type="text" class="form-control" id="qualification" name="qualification" placeholder="e.g., 12th, A-Levels">
          </div>

          <div class="col-md-4">
            <label for="percentage" class="form-label">Percentage / GPA</label>
            <input type="number" step="0.01" max="100" class="form-control" id="percentage" name="percentage">
          </div>

        </div>

        <div class="mt-4 text-center">
          <button type="submit" class="btn btn-primary px-4">Submit Application</button>
          <button type="reset" class="btn btn-secondary ms-2 px-4">Reset</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Bootstrap client-side validation
(function () {
  'use strict'
  const form = document.getElementById('mbbsForm')
  form.addEventListener('submit', function (event) {
    if (!form.checkValidity()) {
      event.preventDefault()
      event.stopPropagation()
    }
    form.classList.add('was-validated')
  }, false)
})()
</script>
</body>
</html>
