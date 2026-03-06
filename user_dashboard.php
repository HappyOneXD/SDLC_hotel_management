<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(10px);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: white;
        }
        .navbar h1 { font-size: 22px; }
        .navbar .user-info { display: flex; align-items: center; gap: 15px; }
        .navbar .user-info span { font-size: 14px; }
        .logout-btn {
            background: rgba(255,255,255,0.2);
            color: white;
            border: 1px solid rgba(255,255,255,0.4);
            padding: 8px 18px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: background 0.3s;
        }
        .logout-btn:hover { background: rgba(255,255,255,0.35); }

        .container { padding: 40px 30px; }
        .welcome-banner {
            background: white;
            border-radius: 12px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .welcome-banner h2 { color: #333; margin-bottom: 8px; }
        .welcome-banner p { color: #666; }
        .role-badge {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }

        .cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 20px; }
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        .card .icon { font-size: 40px; margin-bottom: 12px; }
        .card h3 { color: #333; margin-bottom: 6px; }
        .card p { color: #888; font-size: 13px; }
    </style>
</head>

<body>
    <?php
    session_start();
    if (!isset($_SESSION["username"]) || $_SESSION["role"] != "user") {
        header("Location: login.php");
        exit();
    }
    ?>

    <div class="navbar">
        <h1> Nivago
        </h1>
        <div class="user-info">
            <span>Welcome, <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-banner">
            <h2>Hello, <?php echo htmlspecialchars($_SESSION["username"]); ?>! 👋</h2>
            <p>Welcome to your personal hotel dashboard. Browse rooms, make reservations, and manage your bookings.</p>
            <span class="role-badge">USER</span>
        </div>

        <div class="cards">
            <div class="card">
                <div class="icon">🛏️</div>
                <h3>Browse Rooms</h3>
                <p>Explore available rooms and their amenities</p>
            </div>
            <div class="card">
                <div class="icon">📅</div>
                <h3>My Bookings</h3>
                <p>View and manage your reservations</p>
            </div>
            <div class="card">
                <div class="icon">🔍</div>
                <h3>Search Availability</h3>
                <p>Check room availability for your dates</p>
            </div>
            <div class="card">
                <div class="icon">👤</div>
                <h3>My Profile</h3>
                <p>Update your personal information</p>
            </div>
        </div>
    </div>
</body>
</html>