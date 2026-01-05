<?php
require ("./db/db_connect.php");
include ("./header.php");
?>

<?php
if (isset($_POST["registerSubmit"])) {
    $name = validateData($_POST["registerName"]);
    $email = validateData($_POST["registerEmail"]);
    $password = $_POST["registerPassword"];
    $recovery = validateData($_POST["registerRecovery"]);

    $sql = "INSERT INTO `users` VALUES ('$name', '$email', '$password', '$recovery')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
            <strong>User Registered!</strong> \'' . $name . '\', Your Account is Created Successfully!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Error Occurred!</strong> Account Already Created by \'' . $email . '\' Email!.
            <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
            </div>';
    }
}
?>

<?php include ("./navbar.php") ?>

<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Registration Form</h2>
        <form action="./register.php" method="POST" onsubmit="return validateRegister()">
            <div class="form-floating">
                <input type="text" class="form-control" id="registerName" name="registerName" placeholder="Name *">
                <label for="registerName">Name *</label>
                <p class="text-danger px-2 m-0" id="registerNameError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="text" class="form-control" id="registerEmail" name="registerEmail" placeholder="Email *">
                <label for="registerEmail">Email *</label>
                <p class="text-danger px-2 m-0" id="registerEmailError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="password" class="form-control" id="registerPassword" name="registerPassword"
                    placeholder="Password *">
                <label for="registerPassword">Password *</label>
                <p class="text-danger px-2 m-0" id="registerPasswordError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="password" class="form-control" id="registerConfirmPassword"
                    placeholder="Confirm Password *">
                <label for="registerConfirmPassword">Confirm Password *</label>
                <p class="text-danger px-2 m-0" id="registerConfirmPasswordError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="text" class="form-control" id="registerRecovery" name="registerRecovery"
                    placeholder="Recovery Answer *">
                <label for="registerRecovery">Recovery Answer *</label>
                <p class="text-danger px-2 m-0" id="registerRecoveryError">&nbsp;</p>
            </div>

            <div class="text-center">
                <p class="px-2 m-0">(Required if you Forgot Password)</p>
            </div>

            <button class="btn btn-primary px-4 py-2 mt-4" type="submit" name="registerSubmit">
                Register
            </button>
        </form>

        <div class="text-center">
            <p class="mb-0 text-dark">Already Have an Account?
                <a href="login.php" class="btn btn-link text-primary">Log In</a>
            </p>
        </div>
    </div>
</div>

<?php include ("./footer.php") ?>