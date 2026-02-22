<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login / Register</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .wrapper {
            width: 380px;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 25px rgba(0,0,0,0.2);
        }

        .tab-box {
            display: flex;
            justify-content: space-around;
            margin-bottom: 20px;
        }

        .tab-box button {
            width: 50%;
            padding: 12px;
            background: #ddd;
            border: none;
            font-size: 16px;
            cursor: pointer;
        }

        .tab-box button.active {
            background: #007bff;
            color: white;
        }

        .form-box {
            display: none;
        }

        .form-box.active {
            display: block;
            animation: fade 0.5s ease;
        }

        @keyframes fade {
            from {opacity: 0;}
            to {opacity: 1;}
        }

        input {
            width: 92%;
            padding: 12px;
            margin: 10px 0;
            border: 1px solid #aaa;
            border-radius: 6px;
            font-size: 15px;
        }

        button.submit-btn {
            width: 100%;
            padding: 12px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 18px;
            cursor: pointer;
        }

        button.submit-btn:hover {
            background: #1e7e34;
        }
    </style>

</head>

<body>

<div class="wrapper">

    <!-- Tabs -->
    <div class="tab-box">
        <button class="active" onclick="showTab('login')">Login</button>
        <button onclick="showTab('register')">Register</button>
    </div>

    <!-- Login Form -->
    <div id="login" class="form-box active">
        <h2>Login</h2>

        <form action="login.inc.php" method="POST">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button class="submit-btn" type="submit">Login</button>
        </form>
    </div>

<!-- Register Form -->
<div id="register" class="form-box">
    <h2>Create Account</h2>

    <form action="register.inc.php" method="POST">
        <input type="text" name="name" placeholder="Your Full Name" required>
        <input type="email" name="email" placeholder="Email" required>
        <input type="text" name="phone" placeholder="Phone Number" required>
        <input type="text" name="national_id" placeholder="National ID" required>
        <input type="password" name="password" placeholder="Password" required>

        <button class="submit-btn" type="submit">Register</button>
    </form>
</div>

</div>

<script>
function showTab(tab) {
    // hide both forms
    document.querySelector("#login").classList.remove("active");
    document.querySelector("#register").classList.remove("active");

    // remove active class from tabs
    document.querySelectorAll(".tab-box button").forEach(btn => btn.classList.remove("active"));

    // show selected form + highlight tab
    if (tab === "login") {
        document.querySelector("#login").classList.add("active");
        document.querySelectorAll(".tab-box button")[0].classList.add("active");
    } else {
        document.querySelector("#register").classList.add("active");
        document.querySelectorAll(".tab-box button")[1].classList.add("active");
    }
}
</script>

</body>
</html>