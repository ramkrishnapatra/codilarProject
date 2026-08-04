<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="navBar_svgs/logo.png">
    <title>H&M | Online Fasion Homeware & Kids Clothes |H&M IN</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/sidebar.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/register.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/navbar.css">
    <link rel="stylesheet" href="css/mobileSideBar.css">
    <link rel="stylesheet" href="css/searchbar.css">

</head>

<body>
    <div class="reUseDiv">
        <p>TOP PICKS | STYLES THAT EVERYONE IS LOVING STARTING &#8377;799</p>
        <img class="arrow" src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

    </div>

    <hr class="line">

    <?php
    require_once 'components/navBar.php';
    ?>






    <div class="container">
        <!-- i am geting this $categoryImage from nav bar  -->
        <img class="bigImage" src="<?php echo $categoryImage; ?>" alt="">


        <div style="display: flex; gap: 4px; position: absolute; top: 10%; left: 60%;">
            <div
                style="height: 20px; width: 20px; border: 1px solid gray; display: flex; justify-content: center; align-items: center;">
                <div style="height: 5px; width: 5px; background-color: white;">

                </div>
            </div>
            <p style="background-color: white;">Rs.2,299.00</p>
        </div>

        <img class="smallImage "
            src=""
            alt="">



        <div class="reUseDiv sticky1">
            <p>BREEZY TAILORING</p>
            <img src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

        </div>


        <div class="WrapDiv ">
            <div class="WrapDiv2">
                <img id="wrapImage1" class="wrapImage"
                    src=""
                    alt="">
                <div class="overlayText" style="display: flex; gap: 4px;">
                    <div
                        style="height: 20px; width: 20px; border: 1px solid gray; display: flex; justify-content: center; align-items: center;">
                        <div style="height: 5px; width: 5px; background-color: white;">

                        </div>
                    </div>
                    <p style="background-color: white;">Rs.2,299.00</p>
                </div>
                <div class="reUseDiv sticky1">
                    <p>EASY SILHOUETTES</p>
                    <img src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

                </div>
            </div>


            <div class="WrapDiv2">
                <img id="wrapImage2" class="wrapImage"
                    src=""
                    alt="">
                <div class="reUseDiv sticky2">
                    <p>VACATION MODE</p>
                    <img src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

                </div>
            </div>

        </div>




        <div class="blank"></div>
        <div class="reUseDiv">
            <p>NEW IN</p>
            <img src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

        </div>

        <div class="grid" id="gridItems">
            <!-- <ul>
        <li><img src="https://image.hm.com/assets/hm/89/6d/896d27c1b482f93527a3d1d1323ac652ab48564d.jpg?imwidth=384" alt=""></li>
          </ul> -->


        </div>


        <div id="cardContainer" class="cards">
            <!-- <div>
            <img src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/CE=Dresses-WCE-wk29.jpg?imwidth=1536" alt="">
            <div>
                <p style="color: white;">TROUSERS</p>
                <p>EXPLORE</p>
            </div>
        </div> -->
        </div>


        <!-- </div> -->
        <video
            src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/SS50263P02_16x9.mp4"
            autoplay loop muted controls></video>








        <div class="loginForm" id="loginForm">
            <div class="header">
                <h2>SIGN IN</h2>
                <i class="fa-solid fa-xmark" id="closeBtn"></i>
            </div>

            <p class="text">
                Sign in with your email or sign up to become an H&M member.
            </p>
            <!-- after submit it will go to the Form/loginHandler.php -->
            <form action="Form/loginHandler.php" method="post">
                <label for="emailInput">Email <span>*</span></label>
                <input type="email" id="emailInput" name="email" placeholder="Email" required>
                <p style="color:red;display:none" id="wrongPass_message">Wrong Password</p>
                <label for="passwordInput">Password <span>*</span></label>
                <input type="password" id="passwordInput" name="password" placeholder="Password" required>


                <button type="submit">CONTINUE</button>
            </form>

            <div class="secure">
                <i class="fa-solid fa-lock"></i>
                <p>All data is kept secure</p>
            </div>

            <a href="#" class="membership">H&M MEMBERSHIP</a>
        </div>





        <div class="signupForm" id="signupForm">

            <div class="header">
                <h3>BECOME AN H&M MEMBER</h3>
                <div class="cross" id="signupCloseBtn">&times;</div>
            </div>

            <div class="form-box">

                <!-- after submit it will go to Form/registerHandler.php  -->
                <form action="Form/registerHandler.php" method="post">
                    <label for="memberEmail">Email</label>
                    <input type="email" id="memberEmail" name="email" placeholder="Enter your email" required>

                    <label for="memberDob">Date of Birth</label>
                    <input type="date" id="memberDob" name="Dob" required>

                    <label for="memberPassword">Create a Password</label>
                    <input type="password" id="memberPassword" name="password" placeholder="Enter password" required>

                    <h3 class="title">ADD MORE AND GET MORE</h3>

                    <label for="firstName">First Name</label>
                    <input type="text" id="firstName" name="fname" placeholder="First name">

                    <label for="lastName">Last Name</label>
                    <input type="text" id="lastName" name="lname" placeholder="Last name">

                    <div class="check">
                        <input type="checkbox" id="termsCheck">
                        <label for="termsCheck">
                            I would like to receive personalised promotions from H&M,
                            a brand of the H&M Group, via email and text messages.
                            I confirm that I'm 18 years old or older.
                        </label>
                    </div>

                    <button type="submit">Become a Member</button>
                </form>

                <button type="button" class="login" id="backToSignInBtn">Back to Sign In</button>
            </div>

        </div>









        <?php
        require_once 'components/sideBar.php';
        require_once 'components/mobileSideBar.php';
        require_once 'components/footer.php';
        include 'Form/form.php';
        include 'components/productGrid.php';
        include 'components/searchbar.php'

        ?>


        <?php
        // checking is session set or not 
        if (!isset($_SESSION['email'])) {
            // checking if show signup set or not if yes then signup modal will open 
            if (isset($_GET['showSignup'])) {
                echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var signupModal = document.getElementById("signupForm");
        if (signupModal) signupModal.style.display = "block";
    });
    </script>';
            }

            // checking if show login set or not if yes then login modal will open
            if (isset($_GET['showLogin'])) {
                echo '<script>
    document.addEventListener("DOMContentLoaded", function() {
        var loginModal = document.getElementById("loginForm");
        if (loginModal) loginModal.style.display = "block";';
                // checking if show error set or not if yes then login modal will open with error
                if (isset($_GET['error']) && $_GET['error'] === 'wrongpass') {
                    echo 'var errorMsg = document.getElementById("wrongPass_message");
        if (errorMsg) errorMsg.style.display = "block";';
                }

                echo '});
    </script>';
            }
        }
        ?>



</body>

</html>