
<?php
// ---------------- DATABASE CONNECTION ----------------

$servername = "localhost";
$username = "root";
$password = "";
$database = "travel_world";
$port = 3306;

$conn = new mysqli($servername, $username, $password, $database, $port);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

session_start();

$success = "";
$error = "";

// ---------------- REGISTRATION HANDLER ----------------

if (isset($_POST['submit_register'])) {

    $rname = trim($_POST['rname']);
    $remail = trim($_POST['remail']);
    $rphone = trim($_POST['rphone']);
    $rpassword = $_POST['rpassword'];

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $remail);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {

        $error = "Email already registered!";

    } else {

        $hashedPassword = password_hash($rpassword, PASSWORD_DEFAULT);

        $stmt = $conn->prepare(
            "INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)"
        );

        $stmt->bind_param("ssss", $rname, $remail, $rphone, $hashedPassword);

        if ($stmt->execute()) {
            $success = "Registration Successful! Welcome, " . htmlspecialchars($rname);
        } else {
            $error = "Registration failed. Please try again.";
        }

        $stmt->close();
    }

    $check->close();
}

// ---------------- LOGIN HANDLER ----------------

if (isset($_POST['submit_login'])) {

    $lemail = trim($_POST['lemail']);
    $lpassword = $_POST['lpassword'];

    $stmt = $conn->prepare("SELECT name, password FROM users WHERE email = ?");
    $stmt->bind_param("s", $lemail);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $row = $result->fetch_assoc();

        if (password_verify($lpassword, $row['password'])) {

            $_SESSION['user'] = $row['name'];

            $success = "Login successful! Welcome, " .
                       htmlspecialchars($row['name']);

        } else {
            $error = "Invalid Email or Password!";
        }

    } else {
        $error = "Invalid Email or Password!";
    }

    $stmt->close();
}

// ---------------- LOGOUT ----------------

if (isset($_GET['logout'])) {

    session_destroy();

    header("Location: ?page=home");
    exit();
}

// ---------------- FEEDBACK HANDLER ----------------

if (isset($_POST['submit_feedback'])) {

    $fname = trim($_POST['fname']);
    $femail = trim($_POST['femail']);
    $fphone = trim($_POST['fphone']);
    $fmessage = trim($_POST['fmessage']);

    $stmt = $conn->prepare(
        "INSERT INTO feedback (name, email, phone, message) VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssss", $fname, $femail, $fphone, $fmessage);

    if ($stmt->execute()) {
        $success = "Thank you for your feedback, " .
                   htmlspecialchars($fname) . "!";
    } else {
        $error = "Feedback submission failed.";
    }

    $stmt->close();
}

// ---------------- PAGE SELECTION ----------------

$page = $_GET['page'] ?? 'home';

$allowedPages = [
    'home',
    'destinations',
    'about',
    'register',
    'login',
    'contact',
    'feedback'
];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Travel World</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #e0f7fa;
        }

        header {
            background-color: #00796b;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }

        header h1 {
            margin: 0;
            font-size: 40px;
            font-weight: bold;
            letter-spacing: 2px;
        }

        header .login-section {
            position: absolute;
            right: 30px;
            top: 50%;
            transform: translateY(-50%);
        }

        .login-btn {
            background-color: white;
            color: #00796b;
            padding: 8px 16px;
            border: none;
            border-radius: 8px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-btn:hover {
            background-color: #b2dfdb;
        }

        nav {
            background-color: #004d40;
            text-align: center;
            padding: 12px;
        }

        nav a {
            display: inline-block;
            margin: 8px 20px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        section {
            padding: 20px;
            text-align: center;
            width: 85%;
            margin: 20px auto;
            background-color: white;
            border-radius: 15px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        img {
            border-radius: 10px;
            max-width: 100%;
        }

        footer {
            background-color: #00796b;
            color: white;
            text-align: center;
            padding: 10px;
            margin-top: 30px;
        }

        form {
            background-color: #e0f7fa;
            padding: 20px;
            border-radius: 15px;
            width: 90%;
            max-width: 500px;
            margin: 20px auto;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            box-sizing: border-box;
        }

        input, textarea {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 16px;
            margin-top: 10px;
            box-sizing: border-box;
        }

        textarea {
            min-height: 100px;
        }

        button {
            background-color: #00796b;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 10px;
            font-size: 16px;
            margin-top: 15px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #004d40;
        }

        .message {
            font-weight: bold;
            margin: 15px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        @media (max-width: 650px) {
            header {
                padding: 20px 10px;
                flex-direction: column;
                gap: 15px;
            }

            header .login-section {
                position: static;
                transform: none;
            }

            header h1 {
                font-size: 30px;
            }

            nav a {
                margin: 8px;
            }

            section {
                width: 90%;
                padding: 12px;
                box-sizing: border-box;
            }
        }

    </style>
</head>

<body>

<!-- ---------------- HEADER ---------------- -->

<header>

    <h1>Travel World</h1>

    <div class="login-section">

        <?php if (isset($_SESSION['user'])): ?>

            Welcome,
            <b><?php echo htmlspecialchars($_SESSION['user']); ?></b>

            |
            <a href="?logout=true" style="color:white;">Logout</a>

        <?php else: ?>

            <a href="?page=login">
                <button class="login-btn">Login</button>
            </a>

        <?php endif; ?>

    </div>

</header>

<!-- ---------------- NAVIGATION ---------------- -->

<nav>

    <a href="?page=home">Home</a>

    <a href="?page=destinations">Destinations</a>

    <a href="?page=about">About Us</a>

    <a href="?page=register">Register</a>

    <a href="?page=contact">Contact</a>

    <a href="?page=feedback">Feedback</a>

</nav>

<section>

    <?php if ($success != ""): ?>

        <p class="message success">
            <?php echo $success; ?>
        </p>

    <?php endif; ?>

    <?php if ($error != ""): ?>

        <p class="message error">
            <?php echo htmlspecialchars($error); ?>
        </p>

    <?php endif; ?>


    <?php

    // ---------------- HOME ----------------

    if ($page == 'home') {

    ?>

        <div style="
            display:flex;
            align-items:center;
            justify-content:space-around;
            flex-wrap:wrap;
            background-color:#ffffff;
            border-radius:20px;
            box-shadow:0 0 15px rgba(0,0,0,0.1);
            padding:40px;
        ">

            <div style="flex:1; min-width:280px; text-align:center;">

                <img src="images/travel.jpg"
                     style="width:90%; max-width:420px; border-radius:25px;
                     box-shadow:0 5px 15px rgba(0,0,0,0.2);">

            </div>

            <div style="flex:1; min-width:280px; padding:20px; text-align:left;">

                <h1 style="
                    font-size:60px;
                    color:#00796b;
                    margin-bottom:15px;
                    font-family:'Segoe UI',sans-serif;
                    letter-spacing:2px;
                    text-shadow:1px 1px 4px rgba(0,0,0,0.2);
                ">
                    Travel World
                </h1>

                <p style="
                    font-size:22px;
                    color:#444;
                    font-style:italic;
                    line-height:1.6;
                ">
                    Discover breathtaking destinations, create memories,
                    and explore the beauty of our planet with us.
                </p>

                <a href="?page=destinations">
                    <button>Explore Now</button>
                </a>

            </div>

        </div>

    <?php

    }

    // ---------------- DESTINATIONS ----------------

    elseif ($page == 'destinations') {

    ?>

        <h2>Popular Destinations</h2>

        <p>Discover breathtaking places around the world!</p>

        <div style="
            display:flex;
            justify-content:center;
            flex-wrap:wrap;
            gap:30px;
        ">

            <div>

                <img src="images/paris1.jpg" width="300" height="200">

                <p>
                    <b>Paris, France</b><br>
                    The city of lights and love.
                </p>

            </div>

            <div>

                <img src="images/bali.jpg" width="300" height="200">

                <p>
                    <b>Bali, Indonesia</b><br>
                    A tropical paradise full of culture and beaches.
                </p>

            </div>

            <div>

                <img src="images/kayoto.jpg" width="300" height="200">

                <p>
                    <b>Kyoto, Japan</b><br>
                    Ancient temples and serene cherry blossoms.
                </p>

            </div>

        </div>

    <?php

    }

    // ---------------- ABOUT ----------------

    elseif ($page == 'about') {

    ?>

        <h2>About Us</h2>

        <img src="images/about.jpg"
             width="600"
             height="300"
             style="border-radius:10px;">

        <p style="margin-top:20px;">

            Travel World is your trusted companion in exploring
            the beauty of our planet.

            We specialize in providing
            <b>personalized travel experiences</b>,
            connecting explorers to breathtaking destinations
            across continents.

        </p>

        <p>

            Our mission is to make travel
            <b>affordable, comfortable, and unforgettable</b>.

            Whether it’s a solo adventure, honeymoon, or family vacation,
            we ensure you have a hassle-free journey with quality service
            and support.

        </p>

        <h3>Our Values</h3>

        <ul style="text-align:left; display:inline-block;">

            <li>✈️ Passion for travel and adventure</li>

            <li>🌍 Commitment to sustainability and local culture</li>

            <li>🤝 Honesty and transparency in service</li>

            <li>💬 24/7 customer support and travel assistance</li>

        </ul>

    <?php

    }

    // ---------------- REGISTRATION ----------------

    elseif ($page == 'register') {

    ?>

        <h2>User Registration</h2>

        <form method="post">

            <label>Full Name:</label>

            <input type="text" name="rname" required>

            <label>Email Address:</label>

            <input type="email" name="remail" required>

            <label>Phone Number:</label>

            <input type="tel" name="rphone"
                   required pattern="[0-9]{10}">

            <label>Password:</label>

            <input type="password" name="rpassword"
                   required minlength="8">

            <button type="submit" name="submit_register">
                Register
            </button>

        </form>

    <?php

    }

    // ---------------- LOGIN ----------------

    elseif ($page == 'login') {

    ?>

        <h2>User Login</h2>

        <form method="post">

            <label>Email Address:</label>

            <input type="email" name="lemail" required>

            <label>Password:</label>

            <input type="password" name="lpassword" required>

            <button type="submit" name="submit_login">
                Login
            </button>

        </form>

    <?php

    }

    // ---------------- CONTACT ----------------

    elseif ($page == 'contact') {

    ?>

        <h2>Contact Us</h2>

        <p>
            <b>Email:</b> info@travelworld.com
        </p>

        <p>
            <b>Phone:</b> +91 98765 43210
        </p>

        <p>
            <b>Address:</b> 363 Wanderlust Avenue, Satara
        </p>

    <?php

    }

    // ---------------- FEEDBACK ----------------

    elseif ($page == 'feedback') {

    ?>

        <h2>We Value Your Feedback!</h2>

        <form method="post">

            <label>Full Name:</label>

            <input type="text" name="fname" required>

            <label>Email Address:</label>

            <input type="email" name="femail" required>

            <label>Phone Number:</label>

            <input type="tel" name="fphone"
                   required pattern="[0-9]{10}">

            <label>Your Message:</label>

            <textarea name="fmessage" required></textarea>

            <button type="submit" name="submit_feedback">
                Submit Feedback
            </button>

        </form>

    <?php

    }

    ?>

</section>

<!-- ---------------- FOOTER ---------------- -->

<footer>

    <p>&copy; 2025 Travel World</p>

</footer>

</body>
</html>
