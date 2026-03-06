<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #2c3e50 0%, #e74c3c 100%);
            min-height: 100vh;
        }
        .navbar {
            background: rgba(0,0,0,0.25);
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
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .welcome-banner h2 { color: #333; margin-bottom: 8px; }
        .welcome-banner p { color: #666; }
        .role-badge {
            display: inline-block;
            background: #e74c3c;
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 8px;
        }

        .stats { display: grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card {
            background: white;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        .stat-card .number { font-size: 32px; font-weight: 700; color: #e74c3c; }
        .stat-card .label { color: #888; font-size: 13px; margin-top: 4px; }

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
    if (!isset($_SESSION["username"]) || $_SESSION["role"] != "admin") {
        header("Location: login.php");
        exit();
    }
    ?>

    <div class="navbar">
        <h1> Hotel Management — Admin Panel</h1>
        <div class="user-info">
            <span>Admin: <strong><?php echo htmlspecialchars($_SESSION["username"]); ?></strong></span>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>
    </div>

    <div class="container">
        <div class="welcome-banner">
            <h2>Admin Dashboard </h2>
            <p>Full control over hotel operations — manage rooms, users, bookings, and system settings.</p>
            <span class="role-badge">ADMIN</span>
        </div>

        <div class="stats">
            <div class="stat-card">
                <div class="number">0</div>
                <div class="label">Total Rooms</div>
            </div>
            <div class="stat-card">
                <div class="number">0</div>
                <div class="label">Active Bookings</div>
            </div>
            <div class="stat-card">
                <div class="number">0</div>
                <div class="label">Registered Users</div>
            </div>
            <div class="stat-card">
                <div class="number">0</div>
                <div class="label">Available Rooms</div>
            </div>
        </div>

        <div class="cards">
            <div class="card">
                <div class="icon">🛏️</div>
                <h3>Manage Rooms</h3>
                <p>Add, edit, or remove hotel rooms</p>
            </div>
            <div class="card">
                <div class="icon">👥</div>
                <h3>Manage Users</h3>
                <p>View and manage registered users</p>
            </div>
            <div class="card">
                <div class="icon">📋</div>
                <h3>All Bookings</h3>
                <p>View and manage all reservations</p>
            </div>
            <div class="card">
                <div class="icon">📊</div>
                <h3>Reports</h3>
                <p>Revenue and occupancy reports</p>
            </div>
            <div class="card">
                <div class="icon">⚙️</div>
                <h3>Settings</h3>
                <p>Configure hotel system settings</p>
            </div>
            <div class="card">
                <div class="icon">🧾</div>
                <h3>Invoices</h3>
                <p>Manage billing and payments</p>
            </div>
        </div>
    </div>
</body>
</html>