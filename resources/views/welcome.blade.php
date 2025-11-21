<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple UI</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        /* Light Mode */
        body {
            background: #fdfdfc;
            color: #1b1b18;
            padding: 20px;
            transition: 0.3s;
        }

        /* Dark Mode */
        body.dark {
            background: #0a0a0a;
            color: #ededec;
        }

        header {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 30px;
        }

        nav {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .btn {
            text-decoration: none;
            padding: 8px 16px;
            background: #1b1b18;
            color: white;
            border-radius: 4px;
            font-size: 14px;
            transition: 0.2s;
        }

        .btn:hover {
            opacity: 0.8;
        }

        .btn.outline {
            background: transparent;
            color: #1b1b18;
            border: 1px solid #1b1b18;
        }

        body.dark .btn.outline {
            color: #ededec;
            border-color: #ededec;
        }

        .toggle {
            background: none;
            border: none;
            font-size: 20px;
            cursor: pointer;
            transition: 0.2s;
        }

        .toggle:hover {
            opacity: 0.7;
        }

        .container {
            display: flex;
            max-width: 900px;
            margin: auto;
            gap: 20px;
        }

        .left {
            flex: 1;
            padding: 20px;
            background: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        body.dark .left {
            background: #161615;
        }

        .subtitle {
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .steps {
            list-style: none;
            margin-bottom: 20px;
        }

        .steps li {
            margin: 10px 0;
            padding-left: 10px;
            border-left: 2px solid #ccc;
        }

        .deploy-btn {
            display: inline-block;
            padding: 10px 18px;
            background: #1b1b18;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .right {
            width: 350px;
            background: #fff2f2;
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            transition: 0.3s;
        }

        body.dark .right {
            background: #1d0002;
        }
    </style>
</head>

<body>

<header>
    <nav>
        <a href="#" class="btn">Login</a>
        <a href="#" class="btn outline">Register</a>
        <button class="toggle" onclick="toggleDarkMode()">🌑</button>
    </nav>
</header>

<div class="container">
    <main class="left">
        <h1>Let’s get started</h1>
        <p class="subtitle">
            Laravel has an incredibly rich ecosystem.<br>
            We suggest starting with the following.
        </p>

        <ul class="steps">
            <li>Read the <a href="#">Documentation</a></li>
            <li>Watch video tutorials on <a href="#">Laracasts</a></li>
        </ul>

        <a href="#" class="deploy-btn">Deploy Now</a>
    </main>

    <div class="right">
        <h2>Logo / Image</h2>
        <!-- Add your SVG or image here -->
    </div>
</div>

<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark");
}
</script>

</body>
</html>
