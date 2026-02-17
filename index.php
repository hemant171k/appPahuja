<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 100%;
            max-width: 350px;
        }

        .login-container h2 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .btn {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            width: 100%;
            font-size: 16px;
        }

        .btn:hover {
            background-color: #45a049;
        }

        .error-message {
            color: #ff0000;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Responsive adjustments */
        @media (max-width: 400px) {
            .login-container {
                padding: 15px;
                margin: 0 15px;
            }

            .btn {
                padding: 10px;
            }
        }

    </style>
</head>

<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php
        session_start();
        include("config.php");
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
        // Check if form is submitted
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $username = isset($_POST["username"]) ? trim($_POST["username"]) : '';
            $password = isset($_POST["password"]) ? $_POST["password"] : '';

            echo "here";
            // Ensure we have a database connection in $con
            if (!isset($con) || !$con) {
                //echo 'Current line: ' . __LINE__;
                // If you have a DB connection file, require it at the top, e.g.:
                // require_once 'db.php';
                echo '<div class="error-message">Database connection not found.</div>';
            } else {
                //echo 'Current line: ' . __LINE__;
                // IMPORTANT: Storing plaintext passwords is insecure. Use password_hash() when creating users
                // and password_verify() to check passwords. This example matches your request to check by
                // username/password directly, but you should migrate to hashed passwords.
        
                // Prepare a safe SELECT COUNT(*) query
                $stmt = $con->prepare("SELECT COUNT(*) as cnt FROM users WHERE username = ? AND password = ?");
                if (!$stmt) {
                    //echo 'Current line: ' . __LINE__;
                    echo '<div class="error-message">Prepare failed: ' . htmlspecialchars($con->error) . '</div>';
                } else {
                    //echo 'Current line: ' . __LINE__;
                    $stmt->bind_param("ss", $username, $password);
                    if (!$stmt->execute()) {
                        //echo 'Current line: ' . __LINE__;
                        echo '<div class="error-message">Execute failed: ' . htmlspecialchars($stmt->error) . '</div>';
                        $stmt->close();
                    } else {
                        // echo 'Current line: ' . __LINE__;
                        $result = $stmt->bind_result($count);
                        if ($stmt->fetch()) {
                            $count = (int) $count;
                            //echo 'Current line: ' . __LINE__ . $count;
                            //$count = isset($row['cnt']) ? (int) $row['cnt'] : 0;
                            if ($count > 0) {
                                //  echo 'Current line: ' . __LINE__;
                                // Successful login
                                $_SESSION["loggedin"] = true;
                                $_SESSION["username"] = $username;
                                header("Location: main.php");
                                exit;
                            } else {
                                //echo 'Current line: ' . __LINE__;
                                echo '<div class="error-message">Invalid username or password.</div>';
                            }
                        } else {

                            echo '<div class="error-message">Failed to fetch result: ' . htmlspecialchars($con->error) . '</div>';
                        }
                        $stmt->close();
                    }
                }
            }
        }
        ?>
        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>

</html>
