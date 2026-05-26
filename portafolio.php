<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Portafolio Web</title>

  <style>
    *{
      margin:0;
      padding:0;
      box-sizing:border-box;
      font-family:Arial, Helvetica, sans-serif;
    }

    body{
      background:#0f172a;
      color:white;
      scroll-behavior:smooth;
    }

    header{
      background:#111827;
      padding:20px 10%;
      display:flex;
      justify-content:space-between;
      align-items:center;
      position:sticky;
      top:0;
      z-index:1000;
    }

    header h1{
      color:#38bdf8;
    }

    nav a{
      color:white;
      text-decoration:none;
      margin-left:20px;
      transition:0.3s;
    }

    nav a:hover{
      color:#38bdf8;
    }

    section{
      min-height:100vh;
      padding:80px 10%;
      display:flex;
      flex-direction:column;
      justify-content:center;
    }

    .inicio{
      display:flex;
      justify-content:space-between;
      align-items:center;
      flex-wrap:wrap;
      gap:40px;
    }

    .texto h2{
      font-size:50px;
      margin-bottom:10px;
    }

    .texto span{
      color:#38bdf8;
    }

    .texto p{
      margin:20px 0;
      line-height:1.6;
      max-width:500px;
    }

    .btn{
      display:inline-block;
      padding:12px 25px;
      background:#38bdf8;
      color:black;
      text-decoration:none;
      border-radius:8px;
      font-weight:bold;
      transition:0.3s;
      margin-top:15px;
    }

    .btn:hover{
      background:white;
    }

    .foto img{
      width:300px;
      border-radius:50%;
      border:5px solid #38bdf8;
      object-fit:cover;
    }

    h3{
      font-size:35px;
      margin-bottom:30px;
      color:#38bdf8;
      text-align:center;
    }

    .skills{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(200px,1fr));
      gap:20px;
    }

    .card{
      background:#1e293b;
      padding:30px;
      border-radius:15px;
      text-align:center;
      transition:0.3s;
    }

    .card:hover{
      transform:translateY(-10px);
      background:#334155;
    }

    .proyectos{
      display:grid;
      grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
      gap:20px;
    }

    .proyecto{
      background:#1e293b;
      padding:20px;
      border-radius:15px;
      transition:0.3s;
      text-align:center;
    }

    .proyecto:hover{
      transform:scale(1.03);
    }

    .proyecto img{
      width:100%;
      height:200px;
      object-fit:cover;
      border-radius:10px;
      margin-bottom:15px;
    }

    .proyecto h4{
      margin-bottom:10px;
      color:#38bdf8;
    }

    form{
      max-width:500px;
      margin:auto;
      display:flex;
      flex-direction:column;
      gap:15px;
    }

    input, textarea{
      padding:15px;
      border:none;
      border-radius:10px;
      outline:none;
    }

    footer{
      text-align:center;
      padding:20px;
      background:#111827;
    }

  @media(max-width:768px){
  .inicio{
    flex-direction:column;
    text-align:center;
  }

  .texto h2{
    font-size:40px;
  }

  .foto img{
    width:220px;
  }
}

/* CONTACTO PROFESIONAL */
.contacto-box{
  max-width:500px;
  margin:auto;
  display:flex;
  flex-direction:column;
  gap:18px;
  background:#1e293b;
  padding:30px;
  border-radius:15px;
  box-shadow:0 4px 15px rgba(0,0,0,0.3);
}

.contacto-box input{
  background:#0f172a;
  color:white;
  border:1px solid #38bdf8;
  padding:15px;
  border-radius:10px;
  font-size:16px;
}

</style>
</head>

<body>

  <header>
    <h1>Mi Portafolio</h1>

    <nav>
      <a href="#inicio">Inicio</a>
      <a href="#sobre">Sobre mí</a>
      <a href="#habilidades">Habilidades</a>
      <a href="#proyectos">Proyectos</a>
      <a href="#contacto">Contacto</a>
    </nav>
  </header>

  <!-- INICIO -->
  <section id="inicio">
    <div class="inicio">

      <div class="texto">
        <h2>Hola, soy <span>Andrea</span></h2>
        <h2>Desarrolladora Web</h2>

        <p>
          Bienvenido a mi portafolio profesional.
          Aquí podrás conocer mis habilidades,
          proyectos y experiencia como desarrolladora.
        </p>

        <a href="#proyectos" class="btn">Ver proyectos</a>
      </div>

      <div class="foto">
        <img src="img/andrea.jpeg" alt="Foto de Andrea">
      </div>

    </div>
  </section>

  <!-- SOBRE MI -->
  <section id="sobre">
    <h3>Sobre mí</h3>

    <p style="text-align:center; max-width:800px; margin:auto; line-height:1.8;">
      Soy estudiante de 3 SOFTWARE, y desarrolladora web apasionada por la tecnología.
      Me gusta crear sitios modernos, y funcionales utilizando
      HTML, CSS, JavaScript y bases de datos.
    </p>
  </section>

  <!-- HABILIDADES -->
  <section id="habilidades">
    <h3>Habilidades</h3>

    <div class="skills">

      <div class="card">
        <h4>HTML</h4>
        <p>Estructuración de páginas web modernas.</p>
      </div>

      <div class="card">
        <h4>CSS</h4>
        <p>Diseños responsivos y animaciones.</p>
      </div>

      <div class="card">
        <h4>JavaScript</h4>
        <p>Interactividad y dinamismo web.</p>
      </div>

      <div class="card">
        <h4>MySQL</h4>
        <p>Gestión y administración de bases de datos.</p>
      </div>

    </div>
  </section>

  <!-- PROYECTOS -->
  <section id="proyectos">
    <h3>Mis Proyectos</h3>

    <div class="proyectos">

      <div class="proyecto">

        <img src="img/pupuseria.jpeg" alt="Proyecto Pupusería">

        <h4>PUPUSERIA</h4>

        <p>
          Sitio web de pupusería con menú y presentación del negocio.
        </p>

        <a href="https://github.com/murillonathaly99-source/pupuseria" class="btn">
          Ver proyecto
        </a>

      </div>

    </div>
  </section>

  <!-- CONTACTO -->
<section id="contacto">
  <h3>Contacto</h3>

  <form class="contacto-box">

    <input type="text" value="Nathaly Murillo" readonly>

    <input type="email" value="nathalymurillo99@gmail.com" readonly>

    <input type="text" value="7533-2581" readonly>

  </form>
</section>
  <footer>
    <p>© 2026 - Portafolio de Andrea Ventura</p>
  </footer>

</body>
</html>