<script>
    const openLogin = document.getElementById("openLogin");
    const loginForm = document.getElementById('loginForm');
    const closeBtn = document.getElementById('closeBtn');

    openLogin.onclick = function() {
        <?php if (isset($_SESSION['email'])) { ?>
            window.location.href = "logOut.php";





        <?php } else { ?>
            loginForm.style.display = 'block';
        <?php } ?>


    }


    closeBtn.addEventListener('click', () => {
        loginForm.style.display = 'none';
    });









    const loginModal = document.getElementById('loginForm');
    const signupModal = document.getElementById('signupForm');


    document.querySelector('.membership').addEventListener('click', (e) => {
        e.preventDefault();
        loginModal.style.display = 'none';
        signupModal.style.display = 'block';
    });

    document.getElementById('backToSignInBtn').addEventListener('click', () => {
        signupModal.style.display = 'none';
        loginModal.style.display = 'block';
    });


    document.getElementById('signupCloseBtn').addEventListener('click', () => {
        signupModal.style.display = 'none';
    });
</script>