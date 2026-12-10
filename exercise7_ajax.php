<?php
// KAWTHAR DAHLAL - GRP2
// Exercise 7: Another AJAX use case
// Use case: Auto-saving attendance
//
// When the professor checks or unchecks the "Present" or "Participated"
// checkbox, the changes are sent to the PHP server using AJAX and saved
// in the database without reloading the page.
//
// Benefits:
// - Automatically saves attendance.
// - No need for a Save button.
// - Provides immediate feedback.
// - Avoids reloading the webpage.

/*
 * PHP code: handle the AJAX request.
 * This is kept in the same file as the jQuery code.
 */

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["student_id"])) {
    $id = (int) $_POST["student_id"];
    $present = (int) $_POST["present"];
    $participated = (int) $_POST["participated"];

    if ($present == 0) {
        $participated = 0;
    }

    $db = mysqli_connect("localhost", "root", "", "mydb");

    if (!$db) {
        die("Connection failed");
    }

    $sql = "UPDATE attendance
            SET present = ?, participated = ?
            WHERE student_id = ?";

    $stmt = mysqli_prepare($db, $sql);

    mysqli_stmt_bind_param($stmt, "iii", $present, $participated, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo "Saved.";
    } else {
        echo "Error while saving.";
    }

    mysqli_stmt_close($stmt);
    mysqli_close($db);
    exit;
}
?>

<!-- jQuery code: automatically save attendance without reloading the page. -->
<script>
$(document).ready(function () {

    $("#rows").on("change", ".present, .participated", function () {

        var row = $(this).closest("tr");

        var studentId = row.data("id");

        var present = row.find(".present").is(":checked") ? 1 : 0;

        var participated = row.find(".participated").is(":checked") ? 1 : 0;

        if (present == 0) {
            participated = 0;
            row.find(".participated").prop("checked", false);
        }

        $.ajax({
            url: "exercise7_ajax.php",
            type: "POST",
            data: {
                student_id: studentId,
                present: present,
                participated: participated
            },

            success: function (response) {
                $("#save-msg").text(response);
            },

            error: function () {
                $("#save-msg").text("Error while saving.");
            }
        });

    });

});
</script>
