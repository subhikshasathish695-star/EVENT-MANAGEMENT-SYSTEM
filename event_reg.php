<?php $event_name = $_GET['event'] ?? 'Event'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - Eventora</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; display: flex; justify-content: center; padding: 20px; }
        .box { background: white; padding: 30px; border-radius: 10px; shadow: 0 0 10px rgba(0,0,0,0.1); width: 400px; }
        input, select, textarea { width: 100%; padding: 10px; margin: 10px 0; border: 1px solid #ccc; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #ff00cc; color: white; border: none; border-radius: 5px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>
    <div class="box">
        <h2>Register for <?php echo htmlspecialchars($event_name); ?></h2>
        <form action="save_event_registration.php" method="POST">
            <input type="hidden" name="event_name" value="<?php echo htmlspecialchars($event_name); ?>">
            
            <label>Full Name</label>
            <input type="text" name="name" required>

            <label>College Name</label>
            <input type="text" name="college_name" required>

            <label>Department</label>
            <input type="text" name="dept" required>

            <label>Class/Year</label>
            <input type="text" name="class" required>

            <label>Gender</label>
            <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
            </select>

            <label>Phone Number</label>
            <input type="text" name="phone" required>

            <label>Address</label>
            <textarea name="address" required></textarea>

            <button type="submit">Complete Registration</button>
        </form>
    </div>
</body>
</html>