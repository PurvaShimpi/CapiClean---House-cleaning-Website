<?php
require ("./db/db_connect.php");
include ("./header.php");
?>

<?php
if (isset($_POST["quoteSubmit"])) {
    $quoteName = validateData($_POST["quoteName"]);
    $quoteEmail = validateData($_POST["quoteEmail"]);
    $quoteQuerySubject = validateData($_POST["quoteQuerySubject"]);
    $quoteQueryMessage = validateData($_POST["quoteQueryMessage"]);

    $sql = "INSERT INTO `quote_quories` VALUES ('$quoteName', '$quoteEmail', '$quoteQuerySubject', '$quoteQueryMessage')";
    $result = mysqli_query($conn, $sql);

    if ($result) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>Data Submitted!</strong> \'' . $quoteName . '\', Your Query is Submitted Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> Query Already Submitted by \'' . $quoteEmail . '\' Email!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    }
}
?>

<?php include ("./navbar.php") ?>

<!-- quote section start -->
<div class="banner_section layout_padding pt-4 d-flex justify-content-center">
    <div class="mainn my-2">
        <h2>Get a Quote</h2>
        <form action="./quote.php" method="POST" onsubmit="return validateQuote()">
            <div class="form-floating">
                <input type="text" class="form-control" id="quoteName" name="quoteName" placeholder="Name *">
                <label for="quoteName">Name *</label>
                <p class="text-danger px-2 m-0" id="quoteNameError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="text" class="form-control" id="quoteEmail" name="quoteEmail" placeholder="Email *">
                <label for="quoteEmail">Email *</label>
                <p class="text-danger px-2 m-0" id="quoteEmailError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="text" class="form-control" id="quoteQuerySubject" name="quoteQuerySubject"
                    placeholder="Query Subject *">
                <label for="quoteQuerySubject">Query Subject *</label>
                <p class="text-danger px-2 m-0" id="quoteQuerySubjectError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <textarea id="quoteQueryMessage" name="quoteQueryMessage" class="form-control"
                    placeholder="Query Message *"></textarea>
                <label for="quoteQueryMessage">Query Message *</label>
                <p class="text-danger px-2 m-0" id="quoteQueryMessageError">&nbsp;</p>
            </div>

            <button class="btn btn-primary px-4 py-2 mt-4" type="submit" name="quoteSubmit">
                Submit Query
            </button>
        </form>
    </div>
</div>
<!-- quote section end -->

<?php include ("./footer.php") ?>