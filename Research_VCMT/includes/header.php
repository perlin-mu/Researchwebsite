<!DOCTYPE html>
<html>
<head>
    <title>Research Portal</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
        }

        header {
            background-color: white;
            padding: 16px 100px;
           
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
        }

        h1 {
            color: white;
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
        }
         .heading {
            color: black;
            margin: 0;
            font-size: 22px;
            display: flex;
            align-items: center;
        }

        h1 img {
            height: 40px;
            margin-right: 10px;
        }

        nav {
            display: flex;
            gap: 20px;
        }

        nav a {
            color: black;
            text-decoration: none;
            padding: 8px 12px;
            transition: 0.3s;
            font-size: 14px;
            border-bottom: 2px solid transparent;
        }

        nav a:hover,
        nav a.active {
            border-bottom: 2px solid #f39c12;
        }

        nav a.login-btn {
            background-color: #f39c12;
            color: white;
            border-radius: 5px;
            padding: 8px 14px;
        }

        nav a.login-btn:hover {
            background-color: #e67e22;
        }

        .menu-toggle {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .menu-toggle div {
            width: 25px;
            height: 3px;
            background-color: black;
            margin: 4px 0;
        }

        @media (max-width: 768px) {
            nav {
                display: none;
                flex-direction: column;
                width: 100%;
                background-color: black;
                margin-top: 10px;
            }

            nav a {
                padding: 12px 20px;
                border-bottom: 1px solid #333;
                color:white;
            }

            nav.show {
                display: flex;
            }

            .menu-toggle {
                display: flex;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1 class="heading">
            <img src="assests/Images/vcmt_logo.jpeg" alt="Logo">
            Research Portal
        </h1>

        <div class="menu-toggle" onclick="toggleMenu()">
            <div></div>
            <div></div>
            <div></div>
        </div>

        <nav id="navbar">
            <a href="index.php">Home</a>
            <a href="research.php">Sample Papers</a>
            <a href="callForPaper.php">Call For Paper</a>
            <a href="about.php">About</a>
            <a href="contact.php">Contact Us</a>
            <a href="archives.php">Archives</a>
            <a href="login.php" class="login-btn">Login</a>
            <a href="register.php" class="login-btn">Register</a>
        </nav>
    </header>

    <script>
        function toggleMenu() {
            const nav = document.getElementById('navbar');
            nav.classList.toggle('show');
        }
    </script>
</body>
</html>
