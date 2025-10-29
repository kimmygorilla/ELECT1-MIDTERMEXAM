<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
   
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #ffb6e3ff;
            margin-bottom: 100px;
        }

        header {
            background-color: #333;
            color: #fff;
            text-align: center;
            padding: 20px;
        }

        section {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        img {
            width: 300px; 
            height: 300px; 
            border-radius: 50%;
            display: block;
            margin: 0 auto;
        }

        h2 {
            color: #000000;
            font-weight: bolder;
        }

        h1 {
            margin-top: 10vh;
            color: #fff;
            font-weight: bolder;
        }

        p {
            color: #000000;
            font-weight: bold;
        }

        #font-color {
            color: #fff;
        }

        ul {
            list-style-type: none;
            padding: 0;
        }

        li {
            margin-bottom: 10px;
        }

        .skill {
            margin-bottom: 10px;
        }

        .skill-label {
            display: inline-block;
            width: 100px;
            font-weight: bold;
        }

        .skill-bar {
            display: inline-block;
            width: 200px;
            height: 20px;
            background-color: #ddd;
            position: relative;
        }

        .skill-level {
            display: block;
            height: 100%;
            background-color: #dab2faea;
        }

        .text-container a {
            color: #fab8faff;
            text-decoration: none;
            margin-right: 10px;
        }

        .text-container a:hover {
            text-decoration: underline;
        }
    </style>
    <title>About Me</title>
</head>
<body>
    <div class="topnav" id="myTopnav">
          
            

            <a href="/"  class="active"  >Home Page</a>
            <a href="/About"   class="active"  >About Me</a>
            <a href="/Gallery"  class="active"  >Gallery</a>
         
          </a>
    </div>
    <header>
        <h1>Kimberly Abanto</h1>
        <p id="font-color"> Web Developer</p>
    </header>

    <section>
        <img src="{{ asset('image\mypic.jpg') }}" alt="Animation">
        <h2>Front End Web Developer</h2>
        <p>Skilled in designing and developing responsive, user-friendly websites and web applications. Proficient in HTML, CSS, 
        JavaScript, and modern frameworks such as React and Vue. Experienced in translating UI/UX designs into functional code, 
        optimizing performance, and ensuring cross-browser compatibility. Passionate about creating clean, accessible, and visually 
        appealing digital experiences.</p>

        <section>
            <h2>Skills</h2>
            <div class="skill">
                <span class="skill-label">HTML:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 80%;"></div>
                </div>
            </div>

            <div class="skill">
                <span class="skill-label">CSS:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 80%;"></div>
                </div>
            </div>

            <div class="skill">
                <span class="skill-label">JavaScript:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 80%;"></div>
                </div>
            </div>

            <div class="skill">
                <span class="skill-label">Laravel:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 30%;"></div>
                </div>    
            </div>
            <div class="skill">
                <span class="skill-label">Tailwind:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 30%;"></div>
                </div>    
            </div>
            <div class="skill">
                <span class="skill-label">Bootstrap:</span>
                <div class="skill-bar">
                    <div class="skill-level" style="width: 60%;"></div>
                </div>    
            </div>
        </section>

        <section>
           <h2>Educational Background</h2>
          <ul class="list-disc list-inside space-y-2 text-left max-w-2xl">
            <li>Primary: Babag 1 Elementary School </li>
            <li>Secondary: Babag National High School
	            Junior High School
	            Senior High School
	            Information and Communications Technology </li>
            <li>Tertiary: University of Cebu Lapu-lapu and Mandaue
	            Bachelor of Science in Information Technology</li>

          </ul>
        </section>


        <h2>Contacts:</h2>

        <div class="text-container">
            <p><i class="far fa-envelope"></i> Email: kimberlyabanto6@gmail.com<br>
            <i class="fas fa-phone"></i> Contact #: 09923206704<br>
            <i class="fab fa-facebook"></i> Facebook: https://web.facebook.com/KimmyDora.Abanto.24 <br>
            </p>
        </div>
        
    </section>
</body>
</html>