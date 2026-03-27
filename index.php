<?php include "db.php"; ?>
<!DOCTYPE html>
<html>

<head>
  <title>Business Rating System</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/style.css">

  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/jquery.raty.min.js"></script>
</head>

<body class="container mt-4">

  <div class="d-flex justify-content-between align-items-center mb-4">

    <h2 class="text-center flex-grow-1 fw-bold">
      ⭐ Business Rating System
    </h2>

    <button class="btn btn-primary shadow-sm"
      data-bs-toggle="modal"
      data-bs-target="#addModal">
      + Add Business
    </button>

  </div>

  <div class="card shadow-lg border-0">
    <div class="card-body">
      <div id="tableData"></div>
    </div>
  </div>

  <!-- ================= ADD MODAL ================= -->
  <div class="modal fade" id="addModal">
    <div class="modal-dialog">
      <form id="addForm" class="modal-content">
        <div class="modal-header">
          <h5>Add Business</h5>
        </div>

        <div class="modal-body">
          <input name="name" class="form-control mb-2" placeholder="Enter Business Name" required>

          <input name="address" class="form-control mb-2" placeholder="Enter Address">

          <input name="phone" type="tel" pattern="[0-9]{10}"
            class="form-control mb-2" placeholder="Enter 10-digit Phone Number" required>

          <input name="email" type="email"
            class="form-control mb-2" placeholder="Enter Email Address" required>
        </div>

        <div class="modal-footer">
          <button class="btn btn-success">Save</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ================= EDIT MODAL ================= -->
  <div class="modal fade" id="editModal">
    <div class="modal-dialog">
      <form id="editForm" class="modal-content">

        <input type="hidden" name="id" id="edit_id">

        <div class="modal-header">
          <h5>Edit Business</h5>
        </div>

        <div class="modal-body">
          <input name="name" id="edit_name"
            class="form-control mb-2" placeholder="Enter Business Name" required>

          <input name="address" id="edit_address"
            class="form-control mb-2" placeholder="Enter Address">

          <input name="phone" id="edit_phone" type="tel" pattern="[0-9]{10}"
            class="form-control mb-2" placeholder="Enter 10-digit Phone Number" required>

          <input name="email" id="edit_email" type="email"
            class="form-control mb-2" placeholder="Enter Email Address" required>
        </div>

        <div class="modal-footer">
          <button class="btn btn-warning">Update</button>
        </div>
      </form>
    </div>
  </div>

  <!-- ================= RATING MODAL ================= -->
  <div class="modal fade" id="ratingModal">
    <div class="modal-dialog">
      <form id="ratingForm" class="modal-content">

        <input type="hidden" name="business_id" id="business_id">
        <input type="hidden" name="rating" id="ratingValue">

        <div class="modal-header">
          <h5>Give Rating</h5>
        </div>

        <div class="modal-body">
          <input name="name" class="form-control mb-2"
            placeholder="Enter Your Name" required>

          <input name="email" type="email" class="form-control mb-2"
            placeholder="Enter Your Email" required>

          <input name="phone" type="tel" pattern="[0-9]{10}"
            class="form-control mb-2" placeholder="Enter Your Phone Number" required>

          <div id="starRating"></div>
        </div>

        <div class="modal-footer">
          <button class="btn btn-success">Submit Rating</button>
        </div>
      </form>
    </div>
  </div>

  <script>
    // ================= LOAD TABLE =================
    function loadTable() {
      $("#tableData").load("ajax/fetch_business.php");
    }
    loadTable();

    // ================= VALIDATION =================
    function validateForm(name, email, phone) {

      if (name.trim() === "") {
        alert("Name is required");
        return false;
      }

      let emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
      if (!emailPattern.test(email)) {
        alert("Enter valid email");
        return false;
      }

      let phonePattern = /^[0-9]{10}$/;
      if (!phonePattern.test(phone)) {
        alert("Enter valid 10-digit phone number");
        return false;
      }

      return true;
    }

    // ================= ADD =================
    $("#addForm").submit(function(e) {
      e.preventDefault();

      let name = $("input[name='name']").val();
      let email = $("input[name='email']").val();
      let phone = $("input[name='phone']").val();

      if (!validateForm(name, email, phone)) return;

      $.post("ajax/add_business.php", $(this).serialize(), function() {
        $("#addModal").modal('hide');
        $("#addForm")[0].reset();
        loadTable();
      });
    });

    // RESET ADD MODAL
    $('#addModal').on('show.bs.modal', function() {
      $("#addForm")[0].reset();
    });

    // ================= EDIT =================
    function editBusiness(id, name, address, phone, email) {
      $("#edit_id").val(id);
      $("#edit_name").val(name);
      $("#edit_address").val(address);
      $("#edit_phone").val(phone);
      $("#edit_email").val(email);

      $("#editModal").modal('show');
    }

    $("#editForm").submit(function(e) {
      e.preventDefault();

      let name = $("#edit_name").val();
      let email = $("#edit_email").val();
      let phone = $("#edit_phone").val();

      if (!validateForm(name, email, phone)) return;

      $.post("ajax/update_business.php", $(this).serialize(), function(res) {
        console.log(res); // DEBUG
        $("#editModal").modal('hide');
        loadTable();
      });
    });

    // ================= DELETE =================
    function deleteBusiness(id) {
      if (confirm("Delete this business?")) {
        $.post("ajax/delete_business.php", {
          id: id
        }, function() {
          loadTable();
        });
      }
    }

    // ================= RATING =================
    $('#starRating').raty({
      half: true,
      path: "https://cdnjs.cloudflare.com/ajax/libs/raty/2.7.1/images",
      click: function(score) {
        $("#ratingValue").val(score);
      }
    });

    function openRatingModal(id) {
      $("#business_id").val(id);
      $("#ratingForm")[0].reset();
      $("#ratingValue").val("");
      $('#starRating').raty('score', 0);
      $("#ratingModal").modal('show');
    }

    $("#ratingForm").submit(function(e) {
      e.preventDefault();

      let name = $("#ratingForm input[name='name']").val();
      let email = $("#ratingForm input[name='email']").val();
      let phone = $("#ratingForm input[name='phone']").val();
      let rating = $("#ratingValue").val();

      if (!validateForm(name, email, phone)) return;

      if (rating == "" || rating == 0) {
        alert("Please select rating");
        return;
      }

      $.post("ajax/submit_rating.php", $(this).serialize(), function() {
        $("#ratingModal").modal('hide');
        $("#ratingForm")[0].reset();
        loadTable();
      });
    });
  </script>

</body>

</html>