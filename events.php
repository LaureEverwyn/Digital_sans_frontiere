<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Événements</title>
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<header>
  <div class="container nav">
    <div class="logo">
      <a href="./index.php">
        <img src="./assets/img/logo.png" alt="Logo IntergéMusicos">
        <h1>Intergé<span>Musicos</span></h1>
      </a>
    </div>

    <div class="burger">
      <div></div>
      <div></div>
      <div></div>
    </div>

    <ul class="menu">
      <li><a href="index.php">Accueil</a></li>
      <li><a href="events.php" class="active">Événements</a></li>
      <li><a href="contact.php">Réserver</a></li>
    </ul>
  </div>
</header>

<div class="container page">
  <h2>Nos <span class="gold">Concerts</span></h2>

  <div class="cards">

    <div class="card">
      <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80">
      <div class="card-text">
        <p class="date">21 Juin 2026</p>
        <h3>Fête de la musique</h3>
        <p>Concert sur la place du Théâtre</p>
      </div>
    </div>

    <div class="card">
      <img src="https://images.unsplash.com/photo-1511192336575-5a79af67a629?auto=format&fit=crop&w=800&q=80">
      <div class="card-text">
        <p class="date">5 septembre 2026</p>
        <h3>Braderie de Lille</h3>
        <p>Parade autour du parc Jean-Baptiste Lebas</p>
      </div>
    </div>

    <div class="card">
      <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?auto=format&fit=crop&w=800&q=80">
      <div class="card-text">
        <p class="date">31 Octobre 2026</p>
        <h3>Halloween</h3>
        <p>Concert d'Halloween sur la Grande Place</p>
      </div>
    </div>

  </div>
</div>

<footer class="footer">
  <div class="container footer-grid">

    <div class="footer-col">
      <h3>IntergéMusicos</h3>
      <p>Groupe de variété française disponible pour vos événements.</p>
    </div>

    <div class="footer-col">
      <h4>Navigation</h4>
      <ul>
        <li><a href="index.php">Accueil</a></li>
        <li><a href="events.php">Événements</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="index.php#about">À propos</a></li>
      </ul>
    </div>

    <div class="footer-col">
      <h4>Contact</h4>
      <p>06 42 34 52 21</p>
    </div>

    <div class="footer-col">
      <h4>Réseaux</h4>
      <div class="socials">
        <a href="https://www.facebook.com/profile.php?id=61550068890605"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="#000000" d="M12 2.04c-5.5 0-10 4.49-10 10.02c0 5 3.66 9.15 8.44 9.9v-7H7.9v-2.9h2.54V9.85c0-2.51 1.49-3.89 3.78-3.89c1.09 0 2.23.19 2.23.19v2.47h-1.26c-1.24 0-1.63.77-1.63 1.56v1.88h2.78l-.45 2.9h-2.33v7a10 10 0 0 0 8.44-9.9c0-5.53-4.5-10.02-10-10.02"/></svg></a>
        <a href="#"><svg xmlns="http://www.w3.org/2000/svg" width="40" height="40" viewBox="0 0 24 24"><path fill="#000000" d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2m-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4zm9.65 1.5a1.25 1.25 0 0 1 1.25 1.25A1.25 1.25 0 0 1 17.25 8A1.25 1.25 0 0 1 16 6.75a1.25 1.25 0 0 1 1.25-1.25M12 7a5 5 0 0 1 5 5a5 5 0 0 1-5 5a5 5 0 0 1-5-5a5 5 0 0 1 5-5m0 2a3 3 0 0 0-3 3a3 3 0 0 0 3 3a3 3 0 0 0 3-3a3 3 0 0 0-3-3"/></svg></a>
      </div>
    </div>

  </div>

  <div class="footer-bottom">
    <p>© 2026 IntergéMusicos</p>
  </div>
</footer>


<script src="assets/js/main.js"></script>
</body>
</html>