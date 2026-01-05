<script src="./js/validation/contactValidation.js"></script>
<script src="./js/validation/forgotPasswordValidation.js"></script>
<script src="./js/validation/loginValidation.js"></script>
<script src="./js/validation/quoteValidation.js"></script>
<script src="./js/validation/registerValidation.js"></script>

<!-- Javascript files-->
<script src="./js/bs.bundle.min.js"></script>
<script src="./js/jquery.min.js"></script>
<script src="./js/bootstrap.bundle.min.js"></script>
<script src="./js/jquery-3.0.0.min.js"></script>
<script src="./js/jquery.fancybox.min.js"></script>
<script>
    $(document).ready(function () {
        $(".fancybox").fancybox({
            openEffect: "none",
            closeEffect: "none"
        });

        $(".zoom").hover(function () {

            $(this).addClass('transition');
        }, function () {

            $(this).removeClass('transition');
        });
    });
</script>
<script>
    function openNav() {
        document.getElementById("myNav").style.width = "100%";
    }
    function closeNav() {
        document.getElementById("myNav").style.width = "0%";
    }
</script>
</body>