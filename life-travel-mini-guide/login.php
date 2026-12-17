
<?php
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    try {

        // Database connection
        $conn = new PDO(
            "mysql:host=localhost;dbname=life-travel-guide;charset=utf8mb4",
            "root",
            ""
        );

        $conn->setAttribute(
            PDO::ATTR_ERRMODE,
            PDO::ERRMODE_EXCEPTION
        );

        // Check username in database
        $sql = "SELECT username,password FROM users WHERE username = ?";
        $stmt = $conn->prepare($sql);
        $stmt->execute([$username]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        // Verify password
     // Verify password
if ($user && password_verify($password, $user["password"])) {

    session_regenerate_id(true);

    $_SESSION["username"] = $user["username"];

    // Open next page after successful login
    header("Location: welcome.php");
    exit();

} else {

    $message = "Incorrect username or password!";

}

    } catch (PDOException $e) {

        $message = "Unable to login. Please try again.";

    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
   

    <title>User Login | Life & Travel Mini Guide</title>

    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Libre+Baskerville:wght@400;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(
               -90deg,
        #be81df 0%,
        #f7f1f5 43%,
        #edae50 100%
            );
            font-family: 'Libre Baskerville', serif;
            color: #263451;
        }
    
        header {
            text-align: center;
            padding: 30px 15px 15px;
        }

        header h1 {
            font-family: 'Great Vibes', cursive;
            font-size: 55px;
        }

        header p {
            font-size: 13px;
            margin-top: 5px;
        }

        nav {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            padding: 15px;
            margin: 10px auto 35px;
            width: 90%;
            max-width: 700px;
            background: rgba(255,255,255,0.55);
            border-radius: 40px;
        }

        nav a {
            text-decoration: none;
            color: #263451;
            padding: 10px 20px;
            border-radius: 25px;
            font-size: 13px;
        }

        nav a:hover,
        nav a.active {
            background: #263451;
            color: white;
        }

        .login-container {
            width: 90%;
            max-width: 430px;
            margin: 30px auto;
            padding: 35px;
            background: rgba(255,255,255,0.85);
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(38,52,81,0.12);
        }

        .login-container h2 {
            text-align: center;
            margin-bottom: 10px;
            font-size: 25px;
        }

        .subtitle {
            text-align: center;
            font-size: 12px;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin: 15px 0 8px;
            font-size: 13px;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #d4cde2;
            border-radius: 9px;
            outline: none;
            font-family: inherit;
        }

        input:focus {
            border-color: #263451;
        }

        .password-box {
            position: relative;
        }

        .password-box input {
            padding-right: 65px;
        }

        .show-password {
            position: absolute;
            right: 12px;
            top: 13px;
            border: none;
            background: none;
            color: #263451;
            cursor: pointer;
            font-size: 12px;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            margin-top: 25px;
            background: #263451;
            color: white;
            border: none;
            border-radius: 25px;
            cursor: pointer;
            font-family: inherit;
        }

        .login-button:hover {
            background: #405477;
        }

        .message {
            text-align: center;
            color: #b3261e;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .register-link {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
        }

        .register-link a {
            color: #263451;
            font-weight: bold;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #263451;
            font-size: 12px;
            text-decoration: none;
        }

        footer {
            text-align: center;
            padding: 25px;
            font-size: 11px;
            color: #777;
        }

    </style>

</head>

<body>

<header>
    <h1>Life & Travel</h1>
    <p>Your little guide to a beautiful life and memorable journeys</p>
</header>

<nav>
    <a href="index.php">Home</a>
    <a href="user.php" class="active">User</a>
    <a href="admin_login.php">Admin</a>
</nav>

<div class="login-container">

    <h2>User Login</h2>

    <p class="subtitle">
        Welcome back! Enter your login details.
    </p>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST" action="login.php">

        <label>Username</label>

        <input
            type="text"
            name="username"
            placeholder="Enter your username"
            required
        >

        <label>Password</label>

        <div class="password-box">

            <input
                type="password"
                name="password"
                id="password"
                placeholder="Enter your password"
                required
            >

            <button
                type="button"
                class="show-password"
                onclick="togglePassword()"
            >
                Show
            </button>

        </div>

        <button type="submit" class="login-button">
            Login
        </button>

    </form>

    <div class="register-link">
        Don't have an account?
        <a href="register.php">Register here</a>
    </div>

    <a href="user.php" class="back-link">
        ← Back to User Portal
    </a>

</div>

<footer>
    © 2026 Life & Travel Mini Guide
</footer>

<script>

function togglePassword() {

    const password = document.getElementById("password");
    const button = document.querySelector(".show-password");

    if (password.type === "password") {

        password.type = "text";
        button.textContent = "Hide";

    } else {

        password.type = "password";
        button.textContent = "Show";

    }
}

</script>

</body>
</html>
