<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>First PHP Task</title>
    <link href="https://googleapis.com" rel="stylesheet">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .container {
            width: 100%;
            max-width: 650px;
            background: rgba(30, 41, 59, 0.7);
            backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 30px;
            text-transform: capitalize;
            background: linear-gradient(to right, #38bdf8, #818cf8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 0.5px;
        }

        .links-list {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }

        .links-list a {
            display: flex;
            align-items: center;
            justify-content: space-between;
            text-decoration: none;
            color: #e2e8f0;
            background: rgba(15, 23, 42, 0.6);
            padding: 18px 24px;
            border-radius: 12px;
            border: 1px solid rgba(255, 255, 255, 0.06);
            font-size: 1rem;
            font-weight: 500;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .links-list a::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: linear-gradient(to bottom, #38bdf8, #818cf8);
            transform: scaleY(0);
            transition: transform 0.3s ease;
        }

        .links-list a::after {
            content: '→';
            font-size: 1.2rem;
            color: #38bdf8;
            transition: transform 0.3s ease;
        }

        .links-list a:hover {
            background: rgba(56, 189, 248, 0.1);
            border-color: rgba(56, 189, 248, 0.4);
            transform: translateX(6px);
            color: #ffffff;
        }

        .links-list a:hover::before {
            transform: scaleY(1);
        }

        .links-list a:hover::after {
            transform: translateX(5px);
        }

        @media (max-width: 480px) {
            .container {
                padding: 25px 20px;
            }
            h1 {
                font-size: 1.6rem;
            }
            .links-list a {
                padding: 15px 18px;
                font-size: 0.9rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>first php task</h1>
        <div class="links-list">
            <a href="problem-1.php">Problem 1: Order Discount & Shipping Calculator</a>
            <a href="problem-2.php">Problem 2: Student Grade & Pass/Fail Report</a>
            <a href="problem-3.php">Problem 3: Inventory Stock Alert & Restock List</a>
            <a href="problem-4.php">Problem 4: First Budget Exceeding Target</a>
            <a href="problem-5.php">Problem 5: Shopping Cart Total & Category Filter</a>
        </div>
    </div>
</body>
</html>
