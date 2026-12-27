<!DOCTYPE html>
<html>
<head>
<title>Upcoming Events</title>
<link rel="stylesheet" href="style.css">

</head>


<style>
   body {
    margin: 0;
    padding: 0;
    font-family: Arial, sans-serif;
    min-height: 100vh;
    /* This multi-color gradient is what actually moves */
    background: linear-gradient(270deg, #ff6a00, #ff00cc, #00c6ff, #0072ff);
    background-size: 600% 600%; 
    animation: colorchange 10s ease infinite;
}

@keyframes colorchange {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

h2 {
    text-align: center;
    color: white;
    padding: 20px;
    margin: 0;
}
.event-card {
    background: rgba(255, 255, 255, 0.9); /* 90% white, 10% transparent */
    backdrop-filter: blur(8px);           /* The "Glass" effect */
    border-radius: 15px;
    padding: 20px;
    margin: 20px auto;
    width: 85%;
    max-width: 800px;
    display: flex;
    flex-direction: column;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

h2{
    text-align:center;
    color:white;
    padding:20px;
}

.events-container{
    width:80%;
    margin:auto;
}

.event-card{
    background:white;
    padding:20px;
    margin:20px 0;
    border-radius:10px;
    box-shadow:0 4px 8px rgba(0,0,0,0.2);
}

.event-card h3{
    color:#ff5722;
}

.event-card p{
    color:#333;
}/* --- Step 2: Description Reveal Logic --- */

/* 1. The Trigger (The text you touch) */
.desc-trigger {
    color: #ff00cc; /* A bright color to make it clickable */
    font-size: 0.9rem;
    font-weight: bold;
    cursor: pointer;
    margin-top: 10px;
    display: inline-block;
    border: 1px dashed #ff00cc;
    padding: 2px 8px;
    border-radius: 5px;
    transition: 0.3s;
}

/* 2. The Description (Hidden by default) */
.event-description {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
    transition: all 0.5s ease-in-out; 
    color: #333;
    background: rgba(255, 255, 255, 0.5); /* Semi-transparent background */
    border-radius: 8px;
    font-size: 0.85rem;
    line-height: 1.5;
}

/* 3. The Magic: Show description only when touching the trigger */
/* The '+' means "the element immediately after" */
.desc-trigger:hover + .event-description {
    max-height: 200px; /* Adjust if your text is very long */
    opacity: 1;
    padding: 10px;
    margin-top: 10px;
    border-left: 4px solid #ff00cc; /* Nice accent line */
}

/* Change trigger look when touched */
.desc-trigger:hover {
    background: #ff00cc;
    color: white;
}

</style>

<body>
    <div class="container">
        <h2>Upcoming Events ✨</h2>

        <div class="event-card">
            <div class="event-details">
                <h3>Hilaricas</h3>
                <p><strong>Date:</strong> 14 feb 2026</p>
                <p><strong>Location:</strong> open auditorium</p>
                <div class="desc-trigger">View Description ℹ️</div>
                <p class="event-description">
                    Hilaricas is our grand cultural fest featuring stand-up comedy, 
                    dance battles, and musical performances. Don't miss the fun!
                </p>
            </div>
            <a href="event_reg.php?event=Hilaricas" class="register-btn">Register</a>
        </div>

        <div class="event-card">
            <div class="event-details">
                <h3>cryptinas</h3>
                <p><strong>Date:</strong> 09 March 2026</p>
                <p><strong>Location:</strong> f block open auditorium</p>
                 <div class="desc-trigger">View Description ℹ️</div>
                <p class="event-description">
                  cryptinas is a event conducted by the department of bca,which has many technical and non-technical events
                </p>
            </div>
            <a href="event_reg.php?event=cryptinas" class="register-btn">Register</a>
        </div>

        <div class="event-card">
            <div class="event-details">
                <h3>tech symposium</h3>
                <p><strong>Date:</strong> 30 March 2026</p>
                <p><strong>Location:</strong> bharathiar hall</p>
                 <div class="desc-trigger">View Description ℹ️</div>
                <p class="event-description">
                  technical symposium is national level technical events which has cash prizes and winning student gets internship
                </p>
            </div>
            <a href="event_reg.php?event=tech symposium" class="register-btn">Register</a>
        </div>

         <div class="event-card">
            <div class="event-details">
                <h3>womens day celebration</h3>
                <p><strong>Date:</strong> 8 March 2026</p>
                <p><strong>Location:</strong> bharathiar hall</p>
                 <div class="desc-trigger">View Description ℹ️</div>
                <p class="event-description">
                international womens day celebration 
                </p>
            </div>
            <a href="event_reg.php?event=womens day celebration" class="register-btn">Register</a>
        </div>


    </div> </body>
</html>


    

