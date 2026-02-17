<?php
// Initialize session
session_start();

// Check if user is logged in
if (!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <style>
        /* Base styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        
        .dashboard {
            max-width: 1000px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background-color: #333;
            color: white;
            padding: 15px 20px;
            border-radius: 8px 8px 0 0;
        }
        
        .welcome {
            font-size: 18px;
        }
        
        .content {
            background-color: white;
            padding: 20px;
            border-radius: 0 0 8px 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .logout-btn {
            background-color: #f44336;
            color: white;
            padding: 8px 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        
        .logout-btn:hover {
            background-color: #d32f2f;
        }
        
        /* Button grid styles */
        .button-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
            margin-top: 30px;
        }
        
        .menu-button {
            background-color: #4CAF50;
            color: white;
            padding: 25px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 18px;
            text-align: center;
            transition: all 0.3s ease;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        .menu-button:hover {
            background-color: #45a049;
            transform: translateY(-5px);
            box-shadow: 0 6px 8px rgba(0, 0, 0, 0.15);
        }
        
        .menu-button:nth-child(1) {
            background-color: #2196F3; /* Blue */
        }
        
        .menu-button:nth-child(1):hover {
            background-color: #0b7dda;
        }
        
        .menu-button:nth-child(2) {
            background-color: #ff9800; /* Orange */
        }
        
        .menu-button:nth-child(2):hover {
            background-color: #e68a00;
        }
        
        .menu-button:nth-child(3) {
            background-color: #9c27b0; /* Purple */
        }
        
        .menu-button:nth-child(3):hover {
            background-color: #7d1f8d;
        }
        
        .menu-button:nth-child(4) {
            background-color: #f44336; /* Red */
        }
        
        .menu-button:nth-child(4):hover {
            background-color: #d32f2f;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .button-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 600px) {
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .welcome {
                margin-bottom: 10px;
            }
            
            .menu-button {
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard">
        <div class="header">
            <div class="welcome">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
        <div class="content">
            <h2>Dashboard</h2>
            <p>Please select a module to continue:</p>
            
            <div class="button-grid">
                <button class="menu-button" onclick="location.href='rd_farms.php';">R&D/ Farms</button>
                <button class="menu-button" onclick="location.href='seed_production.php';">Seed Production</button>
                <button class="menu-button" onclick="location.href='marketing.php';">Marketing</button>
                <button class="menu-button" onclick="location.href='got.php';">GOT</button>
            </div>
        </div>
    </div>
</body>
</html>