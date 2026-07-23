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
</head>

<body>
    <div class="reUseDiv">
        <p>TOP PICKS | STYLES THAT EVERYONE IS LOVING STARTING &#8377;799</p>
        <img class="arrow" src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

    </div>


    <hr class="line">
    <nav class="navbar" style="padding: 12px 25px;">
        <div>

            <img style="height: 32px;" class="logo" src="navBar_svgs/hAndM.svg" alt="">

            <ul class="navTextList">
                <li>LADIES</li>
                <li>MEN</li>
                <li>KIDS</li>
                <li>HOME</li>
                <li>BEAUTY</li>
            </ul>
        </div>
        <ul class="navIconList">
            <li><img src="navBar_svgs/search.svg" alt="Search Icon"></li>
            <li id="openLogin"><img  src="navBar_svgs/userIcon.svg" alt="User Icon"></li>
            <li><img src="navBar_svgs/heartIcon.svg" alt="Heart Icon"></li>
            <li><img src="navBar_svgs/bagIcon.svg" alt="Bag Icon"></li>
            <li class="hamburger"><img src="footer_svgs/hamburger.svg" alt="Hamburger"></li>

        </ul>
    </nav>







    <div class="container">
        <img class="bigImage"
            src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk28/WA10263P76-16x9-startpage-wk28.jpg?imwidth=1920"
            alt="">

        <div style="display: flex; gap: 4px; position: absolute; top: 10%; left: 60%;">
            <div
                style="height: 20px; width: 20px; border: 1px solid gray; display: flex; justify-content: center; align-items: center;">
                <div style="height: 5px; width: 5px; background-color: white;">

                </div>
            </div>
            <p style="background-color: white;">Rs.2,299.00</p>
        </div>

        <img class="smallImage "
            src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk28/WA10263P76-2x3-startpage-wk28.jpg?imwidth=768"
            alt="">



        <div class="reUseDiv sticky1">
            <p>BREEZY TAILORING</p>
            <img src="navBar_svgs/arrow_right.svg" alt="arrow Icon" height="24" width="24">

        </div>

        <div class="WrapDiv ">
            <div class="WrapDiv2">
                <img class="wrapImage"
                    src="https://image.hm.com/content/dam/ind-local-assets/IN_dd10263p12_Wk28_2x3.jpg?imwidth=1024"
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
                <img class="wrapImage"
                    src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk28/WA10263P25-2x3-startpage-wk28.jpg?imwidth=1024"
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
        </div>
        <video
            src="https://image.hm.com/content/dam/global_campaigns/season_03/women/startpage-category-entries-assets/wk29/SS50263P02_16x9.mp4"
            autoplay loop muted controls></video>
        

  <div class="sidebar">
      <div class="sidebar-content">
        <ul id="contentUl1">
        </ul>
        <ul id="contentUl2">
        </ul>
        <p >H&M&RIO</p>

        <div class="sidebarFixDiv" >
    <p>SUSTAINABILITY</p>
    <p>CUSTOMER SERVICE</p>
    <p>NEWSLETTER</p>
    <p>FIND A STORE</p>
    <p>DOWNLOAD ANDROID</p>
    <p>DOWNLOAD IOS</p>
</div>
      </div>
      <div class="sidebarImg">
        <ul id="sidebarPhotoList"> </ul>
      </div>
    </div>





<div class="loginForm" id="loginForm">
    <div class="header">
        <h2>SIGN IN</h2>
        <i class="fa-solid fa-xmark" id="closeBtn"></i>
    </div>

    <p class="text">
        Sign in with your email or sign up to become an H&M member.
    </p>

    <form action="Form/loginHandler.php" method="post">
        <label for="emailInput"  >Email <span>*</span></label>
        <input type="email" id="emailInput" name="email" placeholder="Email" required>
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
        <form action="Form/registerHandler.php" method="post">
            <label for="memberEmail">Email</label>
            <input type="email" id="memberEmail" name="email" placeholder="Enter your email" required>

            <label for="memberDob">Date of Birth</label>
            <input type="date" id="memberDob"  name="Dob" required>

            <label for="memberPassword">Create a Password</label>
            <input type="password" id="memberPassword"  name="password" placeholder="Enter password" required>

            <h3 class="title">ADD MORE AND GET MORE</h3>

            <label for="firstName">First Name</label>
            <input type="text" id="firstName"  name="fname" placeholder="First name">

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







<footer class="footer">

    <div class="footer-top">

        <div class="footer-column">
            <h4>Shop</h4>
            <a href="#">LADIES</a>
            <a href="#">MEN</a>
            <a href="#">DIVIDED</a>
            <a href="#">BABY</a>
            <a href="#">KIDS</a>
            <a href="#">HOME</a>
        </div>

        <div class="footer-column">
            <h4>Corporate Info</h4>
            <a href="#">CAREER AT H&amp;M</a>
            <a href="#">ABOUT H&amp;M GROUP</a>
            <a href="#">SUSTAINABILITY</a>
            <a href="#">PRESS</a>
            <a href="#">INVESTOR RELATIONS</a>
            <a href="#">CORPORATE GOVERNANCE</a>
        </div>

        <div class="footer-column">
            <h4>Help</h4>
            <a href="#">CUSTOMER SERVICE</a>
            <a href="#">MY H&amp;M</a>
            <a href="#">FIND A STORE</a>
            <a href="#">LEGAL &amp; PRIVACY</a>
            <a href="#">CONTACT</a>
            <a href="#">COOKIE NOTICE</a>
            <a href="#">COOKIE SETTINGS</a>
        </div>

        <div class="footer-member">
            <h4>Become a member</h4>
            <p>Join now and get 10% off your first purchase!</p>
            <a href="#">SIGN UP NOW</a>
        </div>

    </div>


    <div class="footer-middle">

        <div class="footer-logo">
            <img src="footer_svgs/h&m.svg" alt="H&M">
        </div>

        <div class="footer-region">
            <a href="#">INDIA (Rs.)</a>
            <a href="#">CHANGE REGION</a>
        </div>

        <div class="footer-copyright">
            <p>
                The content of this site is copyright-protected and is the
                property of H &amp; M Hennes &amp; Mauritz AB.
            </p>
        </div>

    </div>


    <div class="footer-bottom">

        <div class="footer-payments">
            <h4>Payments</h4>

            <div class="payment-icons">
                <img src="footer_svgs/Cod.svg" alt="Cash on Delivery">
                <img src="footer_svgs/visa.svg" alt="Visa">
                <img src="footer_svgs/masterCard.svg" alt="MasterCard">
                <img src="footer_svgs/upi.svg" alt="UPI">

                <a href="#">View all payment options</a>
            </div>
        </div>

        <div class="footer-social">
            <a href="#"><img src="footer_svgs/insta.svg" alt="Instagram"></a>
            <a href="#"><img src="footer_svgs/youTube.svg" alt="YouTube"></a>
            <a href="#"><img src="footer_svgs/thread.svg" alt="Pinterest"></a>
            <a href="#"><img src="footer_svgs/x.svg" alt="Twitter"></a>
            <a href="#"><img src="footer_svgs/faceBook.svg" alt="Facebook"></a>
        </div>

    </div>

</footer>





    <script src="js/productGrid.js"></script>
    
    <script src="js/sideBar.js"></script>
    <?php
    include 'Form/form.php'
    ?>


<?php
if(isset($_GET['showSignup'])){
echo '
<script>
document.getElementById("signupForm").style.display = "block";
</script>
';
}
?>



</body>

</html>