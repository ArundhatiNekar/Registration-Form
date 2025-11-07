$(document).ready(function () {

  const $form = $("#regForm");
  const $msg = $("#msg");
  const $saveBtn = $("#saveBtn");

  // -------------------------------
  // Load Table
  // -------------------------------
  function loadTable(callback = null) {
    $("#tableWrap").load("fetch.php", function () {
      if (callback) callback();
    });
  }
  loadTable();

  // -------------------------------
  // Reset Button
  // -------------------------------
  $("#resetBtn").on("click", function () {
    $form[0].reset();
    $("#id").val("");
    $saveBtn.text("Save");
    $msg.text("");
    $("#scoreOut").text("50");
  });

  // -------------------------------
  // INSERT / UPDATE
  // -------------------------------
  $form.on("submit", function (e) {
    e.preventDefault();

    $msg.text("Saving...");
    $saveBtn.prop("disabled", true);

    const formData = new FormData(this);
    const isUpdate = $("#id").val() !== "";
    const url = isUpdate ? "update.php" : "insert.php";

    $.ajax({
      url: url,
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,

      success: function (res) {
        $msg.text(res);
        $saveBtn.prop("disabled", false);

        loadTable(function () {
          let tableTop = $("#tableWrap").offset().top;

          // 🔥 Auto scroll after save
          $("html, body").animate({ scrollTop: tableTop - 20 }, 500);

          // 🔥 Highlight newly added or updated row
          $("#tableWrap table tbody tr:first")
            .css("background", "#d1fae5")
            .animate({ backgroundColor: "#ffffff" }, 2000);
        });

        if (!isUpdate) {
          $form[0].reset();
          $("#id").val("");
          $("#scoreOut").text("50");
        }

        $saveBtn.text("Save");
      },

      error: function () {
        $msg.text("Something went wrong.");
        $saveBtn.prop("disabled", false);
      },
    });
  });

  // -------------------------------
  // EDIT RECORD
  // -------------------------------
  $("#tableWrap").on("click", ".btn-edit", function () {
    const rowData = $(this).closest("tr").attr("data-row");

    try {
      const row = JSON.parse(rowData);

      // Fill form
      $("#id").val(row.id);
      $("#fullname").val(row.fullname);
      $("#email").val(row.email);
      $("#phone").val(row.phone);
      $("#password").val(""); // never fill password

      $("#age").val(row.age);
      $("#dob").val(row.dob ?? "");
      $("#gender").val(row.gender ?? "");
      $("#address").val(row.address ?? "");
      $("#state").val(row.state ?? "");
      $("#skills").val(row.skills ?? "");
      $("#website").val(row.website ?? "");

      $("#color").val(row.color && row.color !== "null" ? row.color : "#000000");

      $("#slot").val(row.slot ?? "");
      $("#linkedin").val(row.linkedin ?? "");
      $("#experience").val(row.experience ?? "");
      $("#marital").val(row.marital ?? "");
      $("#country").val(row.country ?? "");
      $("#pincode").val(row.pincode ?? "");
      $("#favmonth").val(row.favmonth ?? "");

      // ✅ Fix datetime-local formatting
      if (row.appointment) {
        $("#appointment").val(row.appointment.replace(" ", "T"));
      } else {
        $("#appointment").val("");
      }

      $("#agreement").prop("checked", row.agreement == 1);

      // ✅ Score slider update
      $("#score").val(row.score ?? 50);
      $("#scoreOut").text(row.score ?? 50);

      $saveBtn.text("Update");

      // Smooth scroll to top
      $("html, body").animate({ scrollTop: 0 }, 400);

      $msg.text("Editing record...");
    } catch (err) {
      console.error("JSON Parse Error:", err);
      $msg.text("Error reading data.");
    }
  });

  // -------------------------------
  // DELETE RECORD
  // -------------------------------
  $("#tableWrap").on("click", ".btn-del", function () {
    const id = $(this).data("id");

    if (!confirm("Are you sure you want to delete this record?")) return;

    $.post("delete.php", { id: id }, function (res) {
      $msg.text(res);

      loadTable(function () {
        $("html, body").animate({
          scrollTop: $("#tableWrap").offset().top - 20
        }, 400);
      });
    });
  });

});
