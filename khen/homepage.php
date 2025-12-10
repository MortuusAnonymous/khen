<?php
session_start();
include("connect.php");

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Homepage</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="homepage.css">
</head>
<body>
      <!-- Navigation -->
  <nav>
    <a href="#home">Home</a>
    <a href="#about">About Me</a>
    <a href="#Portfolio">Portfolio</a>
    <a href="#contacts">Contacts</a>
    <a href="logout.php">Logout</a>
  </nav>

  <!-- Home Section -->
  <section id="home">
    <div class="container">
        <h1> Welcome to my Homepage</h1>
      "In the world of IT, if you're not learning, you're falling behind. My goal is continuous iteration and growth."
    </div>
  </section>

  <!-- About Me Section -->
  <section id="about">
  <div class="container">
    <h1>About Me</h1>
      </p>
    <h3>IT Student</h3>
    <h3>Hobby: (Watching movie, Study, Alcoholic)</h3>
    <h3>Playing Basketball</h3>
  
  </div>
</section>

   <!-- About Me Section -->
  <section id="Portfolio">
   <div class="container">
     <h1>Portfolio</h1>
</h2>
     <img src="image/14.png" alt="">
     <h2>Character name: Countess</h2>
     <h2>The Countess is calculating, manipulative, and fiercely ambitious. She maintains a veneer of 
aristocratic elegance and cool grace, viewing others as disposable tools. She is patient enough to 
enact long-term plans but exhibits a cruel, sadistic streak when opposed.
</h2>
     <img src="image/15.png" alt="">
     <h2>Character name: Vampire Girl</h2>
    <h2>She is stoic, strategic, and highly intelligent, possessing an unshakeable calm and a dry wit. She 
prefers manipulation over confrontation, operating with a detached sense of duty to maintain 
cosmic balance, despite her vampiric nature.</h2>
     <img src="image/16.png" alt="">
     <h2>Character Name: Gotoku</h2>
     <h2>Gotoku is a stoic, disciplined, and highly focused martial artist of few words. He maintains a 
calm, detached demeanor even in battle, operating by a strict personal code of honor that clashes 
with his mercenary lifestyle and exile's melancholic streak.</h2>

<img src="image/3.png" alt="">
 <h2>Character Name: Onre</h2>
 <h2>Onre is characterized by tormented despair and a fierce, unpredictable loyalty. She is rarely 
calm, driven by anger and sorrow, and relentlessly hunts practitioners of dark magic (like the 
Countess) to avenge her fallen legion.</h2>

<img src="image/4.png" alt="">
<h2>Character Name: Yunrie</h2>
<h2>Yunrie is characterized by serene ruthlessness and a profound, silent connection to nature. She is 
emotionless in her duty, communicating primarily through environmental shifts (sudden fog, 
rustling leaves) rather than speech. She is an absolute purist: the destruction of the natural world 
supersedes any human political conflict, making her an uncompromising force of nature.</h2>

   </div>
  </section>

  <!-- Contacts Section -->
  <section id="contacts">
  <div class="container">
      <h1>Contacts</h1>
    <h2>You can reach me</h2>
    <ul>
      <li>Name: "Josh Novela" </li>
      <li>Contact Number: 0966 724 9827</li>
      <li>Email: Joshnovela12@gmail.com</li>
    </ul>
  </div>
  </div>
  </section>
  

  

</body>
</html>