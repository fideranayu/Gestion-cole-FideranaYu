<template>
    <div class="hero">
      <!-- Navbar -->
      <nav class="navbar">
        <a href="#">Accueil</a>
        <a href="#">Inscription</a>
        <a href="#">Connexion</a>
      </nav>
  
      <!-- Texte -->
      <div class="content">
        <h1>Bienvenue Dans<br />Notre Ecole...</h1>
      </div>
    </div>
  </template>
  
  <script>
  export default {
    name: "Home",
  };
  </script>
  
  <style scoped>
  /* Section principale */
  .hero {
    height: 100vh;
    background-image: url("/images/Amphithéatre.jpg"); /* image */
    background-size: cover;
    background-position: center;
    position: relative;
    font-family: Arial, sans-serif;
  }
  
  /* Navbar */
  .navbar {
    position: absolute;
    top: 20px;
    right: 40px;
    background-color: rgba(255, 193, 7, 0.9);
    padding: 10px 20px;
    border-radius: 5px;
  }
  
  .navbar a {
    color: #000;
    text-decoration: none;
    margin-left: 15px;
    font-weight: bold;
  }
  
  .navbar a:hover {
    text-decoration: underline;
  }
  
  /* Texte principal */
  .content {
    position: absolute;
    top: 35%;
    left: 60px;
  }
  
  .content h1 {
    color: white;
    font-size: 42px;
    font-style: italic;
    text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.8);
  }
  </style>
  