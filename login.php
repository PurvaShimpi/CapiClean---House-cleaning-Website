<?php
require ("./db/db_connect.php");
include ("./header.php");
$hiddenEmail = "";
?>

<input type="hidden" id="hiddenAnswer">

<?php
if (isset($_POST["loginSubmit"])) {
    $loginEmail = validateData($_POST["loginEmail"]);
    $loginPassword = $_POST["loginPassword"];

    $sql = "SELECT * FROM `users` WHERE `email` = '$loginEmail'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        $hiddenEmail = $row['email'];
        echo "<script>
                document.getElementById('hiddenAnswer').value = '" . $row['recovery'] . "';
                </script>";

        if ($row["password"] == $loginPassword) {
            header("Location: ./dashboard/dashboard.php");
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Login Failed!</strong> Incorrect Password Entered!.
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                </div>';
        }
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Login Failed!</strong> \'' . $loginEmail . '\' Not Found!.
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                </div>';
    }
}

if (isset($_POST["changePasswordSubmit"])) {
    $email = validateData($_POST['newEmail']);
    $newPassword = $_POST["newPassword"];

    $sql = "SELECT * FROM `users` WHERE `email` = '$email'";
    $result = mysqli_query($conn, $sql);
    if (mysqli_num_rows($result) > 0) {
        $sql = "UPDATE `users` SET `password` = '$newPassword' WHERE `email` = '$email'";
        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo '<div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Password Updated!</strong> \'' . $email . '\', Your Password Has Changed Successfully!.
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                </div>';
        } else {
            echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Password Cannot Be Updated!</strong> Something Error Occurred!.
                    <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                    </div>';
        }
    } else {
        echo '<div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Password Cannot Be Updated!</strong> \'' . $email . '\' Not Found!.
                <button type="button" class="close" data-bs-dismiss="alert" aria-label="Close">&times;</button>
                </div>';
    }
}
?>

<?php include ("./navbar.php") ?>

<div class="container d-flex justify-content-center">
    <div class="mainn my-5">
        <h2>Login Form</h2>
        <form action="./login.php" method="POST" onsubmit="return validateLogin()">
            <div class="form-floating">
                <input type="text" class="form-control" id="loginEmail" name="loginEmail" placeholder="Email *">
                <label for="loginEmail">Email *</label>
                <p class="text-danger px-2 m-0" id="loginEmailError">&nbsp;</p>
            </div>

            <div class="form-floating">
                <input type="password" class="form-control" id="loginPassword" name="loginPassword"
                    placeholder="Password *">
                <label for="loginPassword">Password *</label>
                <p class="text-danger px-2 m-0" id="loginPasswordError">&nbsp;</p>
            </div>

            <button class="btn btn-primary px-4 py-2 mt-4" type="submit" name="loginSubmit"> Login </button>
        </form>

        <div class="text-center">
            <button class="mb-0 btn btn-link" id="forgotPassword" data-bs-toggle="modal"
                data-bs-target="#forgotPasswordModal"
                onclick="if (document.getElementsByClassName('alert').length > 0) document.getElementsByClassName('alert')[0].remove(); ">Forgot
                Password?</button>
        </div>

        <div class="text-center">
            <p class="mb-0 text-dark">Don't Have an Account? <a href="register.php"
                    class="btn btn-link text-primary">Create One</a>
            </p>
        </div>
    </div>
</div>


<!-- Modal -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Forgot Password</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="col-lg-12 m-auto">
                    <h2 class="text-center mb-3">What's your Recovery Answer?</h2>
                    <div class="comment-form-wrap">
                        <div class="form-floating">
                            <input type="text" class="form-control" id="answer" placeholder="Answer *">
                            <label for="answer">Answer *</label>
                            <p class="text-danger px-2 m-0" id="answerError">&nbsp;</p>
                        </div>

                        <div class="d-flex justify-content-end">
                            <button class="btn btn-primary py-3 px-5" onclick="checkRecovery()">Check
                                Answer</button>
                        </div>
                        <hr class="my-3">
                        <form action="./login.php" method="POST" onsubmit="return validateChangePassword()">
                            <div class="form-floating">
                                <input type="text" class="form-control disabled" id="newEmail" name="newEmail"
                                    placeholder="Email *">
                                <label for="newEmail">Email *</label>
                                <p class="text-danger px-2 m-0" id="newEmailError">&nbsp;</p>
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control disabled" id="newPassword" name="newPassword"
                                    placeholder="New Password *">
                                <label for="newPassword">New Password *</label>
                                <p class="text-danger px-2 m-0" id="newPasswordError">&nbsp;</p>
                            </div>

                            <div class="form-floating">
                                <input type="text" class="form-control disabled" id="confirmPassword"
                                    placeholder="Confirm Password *">
                                <label for="confirmPassword">Confirm Password *</label>
                                <p class="text-danger px-2 m-0" id="confirmPasswordError">&nbsp;</p>
                            </div>

                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary py-3 px-5 disabled"
                                    id="changePasswordSubmit" name="changePasswordSubmit">Change Password</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger py-2 px-3" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<?php include ("./footer.php") ?>