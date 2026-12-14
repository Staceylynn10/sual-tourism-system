<?php
session_start();

if (isset($_SESSION['admin_id'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Sual Tourism | Admin Login</title>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

<style>
* {
    box-sizing: border-box;
}

html,
body {
    margin: 0;
    min-height: 100%;
    font-family: "Poppins", sans-serif;
}

body {
    min-height: 100vh;
    background: #f5f7f8;
    color: #20252b;
}

.login-page {
    min-height: 100vh;
    display: grid;
    grid-template-columns: 1.08fr 0.92fr;
    background: #fff;
}

/* LEFT SIDE */
.login-visual {
    position: relative;
    min-height: 100vh;
    overflow: hidden;
    display: flex;
    align-items: center;
    padding: 70px;
    background:
        linear-gradient(135deg, rgba(122, 18, 25, .92), rgba(213, 52, 62, .72)),
        url("../assets/images/hero.jpg") center / cover no-repeat;
}

.login-visual::before {
    content: "";
    position: absolute;
    width: 430px;
    height: 430px;
    border: 1px solid rgba(255,255,255,.16);
    border-radius: 50%;
    right: -160px;
    top: -120px;
}

.login-visual::after {
    content: "";
    position: absolute;
    width: 330px;
    height: 330px;
    border: 1px solid rgba(255,255,255,.12);
    border-radius: 50%;
    left: -170px;
    bottom: -140px;
}

.visual-content {
    position: relative;
    z-index: 2;
    max-width: 610px;
    color: #fff;
}

.visual-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 8px 13px;
    border: 1px solid rgba(255,255,255,.28);
    border-radius: 30px;
    background: rgba(255,255,255,.10);
    backdrop-filter: blur(8px);
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.2px;
    text-transform: uppercase;
}

.visual-content h1 {
    margin: 25px 0 12px;
    font-size: clamp(44px, 5vw, 72px);
    line-height: .98;
    letter-spacing: -2.5px;
    font-weight: 800;
}

.visual-content h1 span {
    color: #ffd45a;
}

.visual-content > p {
    max-width: 570px;
    margin: 0;
    color: rgba(255,255,255,.88);
    font-size: 15px;
    line-height: 1.8;
}

.visual-points {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    margin-top: 30px;
}

.visual-point {
    padding: 9px 13px;
    border-radius: 10px;
    background: rgba(0,0,0,.16);
    border: 1px solid rgba(255,255,255,.13);
    color: rgba(255,255,255,.9);
    font-size: 11px;
    font-weight: 600;
}

/* RIGHT SIDE */
.login-panel {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 45px 55px;
    background: #fff;
}

.login-box {
    width: 100%;
    max-width: 450px;
}

.brand {
    display: flex;
    align-items: center;
    gap: 16px;
    margin-bottom: 30px;
}

.brand-logo {
    width: 68px;
    height: 68px;
    object-fit: contain;
}

.brand-text small {
    display: block;
    margin-bottom: 2px;
    color: #8b9197;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.3px;
    text-transform: uppercase;
}

.brand-text strong {
    display: block;
    color: #b51f29;
    font-size: 19px;
    line-height: 1.15;
    font-weight: 800;
}

.login-heading {
    margin-bottom: 27px;
}

.login-heading h2 {
    margin: 0 0 7px;
    color: #202832;
    font-size: 30px;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -.7px;
}

.login-heading p {
    margin: 0;
    color: #7a838b;
    font-size: 13px;
    line-height: 1.6;
}

.error-box {
    margin-bottom: 18px;
    padding: 12px 14px;
    border: 1px solid #f2b8bc;
    border-radius: 10px;
    background: #fff1f2;
    color: #b51f29;
    font-size: 12px;
    font-weight: 600;
}

.input-group {
    margin-bottom: 18px;
}

.input-group label {
    display: block;
    margin-bottom: 8px;
    color: #303840;
    font-size: 12px;
    font-weight: 700;
}

.input-wrap {
    position: relative;
}

.input-wrap i {
    position: absolute;
    left: 15px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ba2a8;
    font-size: 15px;
    font-style: normal;
    pointer-events: none;
}

.input-wrap input {
    width: 100%;
    height: 52px;
    padding: 0 45px 0 43px;
    border: 1px solid #dfe3e6;
    border-radius: 11px;
    outline: none;
    background: #fafbfb;
    color: #222930;
    font-family: inherit;
    font-size: 13px;
    transition: .2s ease;
}

.input-wrap input::placeholder {
    color: #a9afb4;
}

.input-wrap input:focus {
    border-color: #d83b46;
    background: #fff;
    box-shadow: 0 0 0 4px rgba(216,59,70,.09);
}

.password-toggle {
    position: absolute;
    right: 14px;
    top: 50%;
    transform: translateY(-50%);
    width: 28px;
    height: 28px;
    display: grid;
    place-items: center;
    border: 0;
    background: transparent;
    color: #8d969d;
    cursor: pointer;
    font-size: 15px;
}

.login-button {
    width: 100%;
    height: 53px;
    margin-top: 5px;
    border: 0;
    border-radius: 11px;
    background: linear-gradient(135deg, #b51f29, #df4650);
    color: #fff;
    font-family: inherit;
    font-size: 14px;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 9px 22px rgba(181,31,41,.20);
    transition: .2s ease;
}

.login-button:hover {
    transform: translateY(-1px);
    box-shadow: 0 12px 26px rgba(181,31,41,.27);
}

.login-button:active {
    transform: translateY(0);
}

.login-note {
    margin-top: 23px;
    padding-top: 19px;
    border-top: 1px solid #eceeef;
    text-align: center;
    color: #969da3;
    font-size: 10px;
    line-height: 1.7;
}

.login-note strong {
    color: #737b82;
}

/* RESPONSIVE */
@media (max-width: 900px) {
    .login-page {
        grid-template-columns: 1fr;
    }

    .login-visual {
        display: none;
    }

    .login-panel {
        min-height: 100vh;
        padding: 35px 25px;
    }
}

@media (max-width: 480px) {
    .login-panel {
        padding: 28px 20px;
    }

    .brand {
        margin-bottom: 25px;
    }

    .brand-logo {
        width: 58px;
        height: 58px;
    }

    .login-heading h2 {
        font-size: 27px;
    }
}
</style>
</head>

<body>

<div class="login-page">

    <section class="login-visual">
        <div class="visual-content">

            <div class="visual-label">
                📍 Municipal Tourism Office
            </div>

            <h1>Welcome to<br><span>Sual Tourism.</span></h1>

            <p>
                Tourism Information Management System for the Municipality of Sual,
                Pangasinan. Manage destinations, activities, accommodations, events,
                gallery content, and visitor feedback in one place.
            </p>

            <div class="visual-points">
                <div class="visual-point">Tourist Spots</div>
                <div class="visual-point">Activities</div>
                <div class="visual-point">Accommodations</div>
                <div class="visual-point">Events</div>
                <div class="visual-point">Gallery</div>
            </div>

        </div>
    </section>

    <section class="login-panel">
        <div class="login-box">

            <div class="brand">
                <img
                    class="brand-logo"
                    src="../assets/images/logo-tourism.png"
                    alt="Sual Tourism Office Logo">

                <div class="brand-text">
                    <small>Administration Portal</small>
                    <strong>Sual Tourism</strong>
                </div>
            </div>

            <div class="login-heading">
                <h2>Sign in to your account</h2>
                <p>Enter your administrator credentials to continue.</p>
            </div>

            <?php if (isset($_GET['error'])): ?>
                <div class="error-box">
                    Invalid username or password. Please try again.
                </div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">

                <div class="input-group">
                    <label for="username">Username</label>

                    <div class="input-wrap">
                        <i>👤</i>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            placeholder="Enter your username"
                            autocomplete="username"
                            required>
                    </div>
                </div>

                <div class="input-group">
                    <label for="password">Password</label>

                    <div class="input-wrap">
                        <i>🔒</i>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            placeholder="Enter your password"
                            autocomplete="current-password"
                            required>

                        <button
                            type="button"
                            class="password-toggle"
                            id="password-toggle"
                            aria-label="Show password"
                            onclick="togglePassword()">◉</button>
                    </div>
                </div>

                <button type="submit" class="login-button">
                    Sign In
                </button>

            </form>

            <div class="login-note">
                <strong>Sual Tourism Information Management System</strong><br>
                Authorized personnel only. Please keep your login credentials secure.
            </div>

        </div>
    </section>

</div>

<script>
function togglePassword() {
    const password = document.getElementById("password");
    const toggle = document.getElementById("password-toggle");

    if (password.type === "password") {
        password.type = "text";
        toggle.textContent = "◉";
        toggle.setAttribute("aria-label", "Hide password");
    } else {
        password.type = "password";
        toggle.textContent = "◉";
        toggle.setAttribute("aria-label", "Show password");
    }
}
</script>

</body>
</html>
