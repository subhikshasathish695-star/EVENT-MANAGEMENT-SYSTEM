<?php
session_start();
if(!isset($_SESSION['username']))
{
    header("Location: login.php");
    exit();
}
?>



<!DOCTYPE html>
<html>
<head>
    <title>Event Management System</title>
    <link rel="stylesheet" href="style.css">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            height: 100vh;
            background: linear-gradient(-45deg, #6a11cb, #2575fc, #ff512f, #dd2476);
            background-size: 400% 400%;
            animation: gradientBG 12s ease infinite;
            color: white;
        }

        @keyframes gradientBG {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            margin-top: 120px;
        }

        .hero h1 {
            font-size: 50px;
            text-shadow: 0 0 20px rgba(255,255,255,0.8);
        }

        .hero p {
            font-size: 20px;
            margin-top: 15px;
            opacity: 0.9;
        }

        .features {
            display: flex;
            justify-content: center;
            margin-top: 80px;
            gap: 30px;
            flex-wrap: wrap;
        }

        .card {
            width: 250px;
            padding: 25px;
            border-radius: 15px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            text-align: center;
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.3);


            .create-event-box {
    margin-top: 60px;
    text-align: center;
    padding: 40px;
    background: rgba(255,255,255,0.15);
    border-radius: 20px;
}

.create-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 12px 30px;
    background: white;
    color: #3a4fdc;
    text-decoration: none;
    font-weight: bold;
    border-radius: 30px;
    transition: 0.3s;
}

.create-btn:hover {
    background: #f1f1f1;
    transform: scale(1.05);
}
.card-btn {
    display: inline-block;
    margin-top: 15px;
    padding: 8px 20px;
    background: white;
    color: #ff4b2b;
    text-decoration: none;
    border-radius: 20px;
    font-weight: bold;
    transition: 0.3s;
}

.card-btn:hover {
    background: #f1f1f1;
    transform: scale(1.05);
}
        }
        

    </style>


<body>

<div class="navbar">
    <div class="logo">EVENTORA 👨‍🎓</div>
  
    <?php if(isset($_SESSION['username'])) { ?>
        
        <a href="logout.php">Logout</a>
    <?php } else { ?>
        <a href="login.php">Login</a>
    <?php } ?>

</div>
    <a href="login.php">Login</a>
</div>

    

<div class="hero">
    <h1>Mark your events ✨</h1>
    <p>Manage your college events</p>
</div>

<div class="features">
    <div class="card">
        <h3>🎊 Easy Planning</h3>
        <p>Create and manage events effortlessly.</p>
    </div>

    <div class="card">
        <h3>📅 Smart Scheduling</h3>
        <p>Organize dates and track attendees.</p>
    </div>

    <div class="card">
        <h3>💼 Professional Dashboard</h3>
        <p>Track all your events in one place.</p>
    </div> 

    <div class="card">
    <div class="create-event-box">
    <h2>Ready to create your event?</h2>
    <a href="create_event.php" class="create-btn">Create Event</a>
</div> 
<a href="upcoming_events.php" class="dashboard-box">
    Upcoming Events
</a>
</div>

</body>
</html>