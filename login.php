<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/login_v2.css">
    <title>Attendance System - Login</title>
</head>
<body class="login-container">
    <div class="login-card">
        <img src="bdu_logo.png" alt="Bharathidasan University Logo" class="login-logo">
        <h2 class="login-title">BDU ONLINE ATTENDANCE SYSTEM</h2>
        
        <div class="input-group">
            <input type="text" id="txtUsername" placeholder=" " required autocomplete="off">
            <label for="txtUsername">Username</label>
        </div>

        <div class="input-group">
            <input type="password" id="txtPassword" placeholder=" " required autocomplete="off">
            <label for="txtPassword">Password</label>
        </div>

        <button class="btn-login" id="btnLogin">LOGIN</button>
        
        <div class="error-container" id="diverror">
            <span id="errormessage">Error message goes here</span>
        </div>
    </div>

    <!-- Professional Loader Overlay -->
    <div class="loader-overlay" id="lockscreen">
        <div class="custom-spinner"></div>
    </div>

    <script src="js/jquery.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
