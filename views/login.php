<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Booststrape Link -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <!-- Custom login & register CSS -->
    <link rel="stylesheet" href="css/Auth.css">
    <title>Login</title>
</head>
<body>
    <?php
    @session_start();
    if(isset($_SESSION['user'])){
        redirect("/");
    }
    ?>

    <?php if(isset($_SESSION['success'])): ?>
    <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
        <div id="liveToast" class="toast align-items-center bg-success text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="d-flex">
                <div class="toast-body">
                    <?php echo htmlspecialchars($_SESSION['success']); ?>
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        </div>
    </div>
    <?php unset($_SESSION['success']); endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
        <div class="position-fixed top-0 end-0 p-3" style="z-index: 1055;">
            <div id="liveToast" class="toast align-items-center bg-danger text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <?php echo htmlspecialchars($_SESSION['error']); ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
    <?php unset($_SESSION['error']); endif; ?>

    <!-- start Login -->
    <section id="login" class="login-section py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-md-8 col-lg-6">
                    <div class="login-card p-4 p-md-5">
                        <h3 class="text-center mb-3 primary-color">Welcome back</h3>
                        <p class="text-center text-muted mb-4">Sign in to continue your fitness journey</p>
                        <form action="<?= route("new-login"); ?>" method="post" novalidate>
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" name="email" id="loginEmail" class="form-control form-control-lg" placeholder="name@example.com" data-validate="required|email|max:255">
                            </div>
                            <div class="mb-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <label class="form-label mb-0">Password</label>
                                </div>
                                <input type="password" name="password" id="loginPassword" class="form-control form-control-lg" placeholder="••••••••" data-validate="required|string|min:6">
                            </div>
                            <button type="submit" class="btn btn-primary btn-lg w-100">Sign in</button>
                        </form>
                        <div class="sep my-4 text-center"><span>or continue with</span></div>
                        <div class="row g-2">
                            <div class="col-12">
                                <a href="<?= route('google-login'); ?>" class="btn btn-google w-100">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg" class="me-2">
                                        <path d="M16.51 8H8.98v3h4.3c-.18 1-.74 1.48-1.6 2.04v2.01h2.6a7.8 7.8 0 002.38-5.88c0-.57-.05-.66-.15-1.18z" fill="#4285F4"/>
                                        <path d="M8.98 17c2.16 0 3.97-.72 5.3-1.94l-2.6-2.04a6.8 6.8 0 01-10.27-3.54H1.83v2.07A8 8 0 008.98 17z" fill="#34A853"/>
                                        <path d="M4.41 10.98a6.8 6.8 0 010-3.96V4.95H1.83a8 8 0 000 7.09l2.58-2.06z" fill="#FBBC05"/>
                                        <path d="M8.98 4.02c1.16 0 2.19.4 3.01 1.2l2.26-2.26A7.8 7.8 0 008.98 1a8 8 0 00-7.15 3.95l2.58 2.07c.64-1.9 2.4-3.02 4.57-3.02z" fill="#EA4335"/>
                                    </svg>
                                    Continue with Google
                                </a>
                            </div>
                        </div>
                        <p class="text-center text-muted mt-4 mb-0">Don’t have an account? <a href="<?= route("register"); ?>">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- end Login -->
    <!-- Back to Home Button -->
    <a href="<?= route("home"); ?>" class="back-to-home" title="Back to Home">
        🏠
    </a>
    <!-- Bootstrap Bundle with Popper -->
     <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- Error Handler (suppresses Chrome extension errors) -->
    <script src="js/error-handler.js"></script>
    <script src="js/validate.js"></script>
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                let toastEl = document.getElementById('liveToast');
                // Only show toast if element exists (i.e., there's an error or success message)
                if (toastEl) {
                    let toast = new bootstrap.Toast(toastEl, {
                        delay: 4000 // auto-close after 4s
                    });
                    toast.show();
                }

                // Auto-fill login form from localStorage if user just registered
                const justRegistered = localStorage.getItem('justRegistered');
                if (justRegistered === 'true') {
                    const savedEmail = localStorage.getItem('lastRegisteredEmail');
                    const savedPassword = localStorage.getItem('lastRegisteredPassword');
                    
                    const emailInput = document.getElementById('loginEmail');
                    const passwordInput = document.getElementById('loginPassword');
                    
                    if (emailInput && savedEmail) {
                        emailInput.value = savedEmail;
                    }
                    
                    if (passwordInput && savedPassword) {
                        passwordInput.value = savedPassword;
                    }
                    
                    // Clear the flag after auto-filling
                    localStorage.removeItem('justRegistered');
                    
                    // Optional: Show a success message
                    if (emailInput && passwordInput) {
                        console.log('Login form auto-filled with registration data');
                    }
                }
            });
        </script>
</body>
</html>