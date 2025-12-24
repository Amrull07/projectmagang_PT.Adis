<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Arsip KOPKAR ADIS</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body,
        input,
        select,
        button {
            font-family: 'Roboto', sans-serif;
        }

        /* background */
        body {
            font-family: Arial, sans-serif;
            background-image: url('adiss.png');
            background-size: cover;
            background-position: center center;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f0f0f0;
            margin: 0;
            height: 100vh;
        }

        .container {
            width: 450px;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: rgba(255, 255, 255, 0.8);
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            margin-top: 20px;
            border-radius: 10px;
            overflow: hidden;
            text-align: left;
        }

        /* logo */
        .logo {
            display: flex;
            align-items: center;
            margin-bottom: 20px;
        }

        .logo img {
            max-width: 100px;
            height: auto;
            margin-right: 20px;
        }

        /* Judul */
        b {
            font-size: 36px;
            margin-bottom: 0;
        }


        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
            text-align: left;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        button {
            font-size: 18px;
            background-color: #007BFF;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            border-radius: 4px;
            width: 100%;
        }

        button:hover {
            opacity: 0.8;
        }

        p.error {
            color: red;
            margin-top: 10px;
            text-align: center;
        }

        p.success {
            color: green;
            margin-top: 10px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="kopkars.png" alt="Logo">
            <b>Login E-Arsip</b>
        </div>

        <form method="POST" action="proses_login.php">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Login</button>
            <?php
            session_start();

            // Menampilkan pesan kesalahan jika ada
            if (isset($_SESSION["login_error_message"])) {
                echo '<p class="error">' . $_SESSION["login_error_message"] . '</p>';
                unset($_SESSION["login_error_message"]); // Hapus pesan setelah ditampilkan
            }
            ?>
        </form>
    </div>
</body>

</html>