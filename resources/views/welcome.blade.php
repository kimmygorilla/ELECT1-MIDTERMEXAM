<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home Page</title>

    <style> 
        body
            {
                font-family: Arial, sans-serif;
                margin: 0;
                padding: 0;
                background-color: #eba0d4ff;
                margin-bottom: 100px;
            }
        
        h1
            {
                background-color: #333;
                color: #e48ff0ff;
                text-align: center;
                padding: 20px;
            }
        
        div
            {
                 max-width: 800px;
                margin: 20px auto;
                padding: 20px;
                background-color: #ffffffff;
                border-radius: 8px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }
    </style>
</head>
<body>

    <div class="topnav" id="myTopnav">
          
            
            <a href="/"  class="active"  >Home Page</a>
            <a href="/About"   class="active"  >About Me</a>
            <a href="/Gallery"  class="active"  >Gallery</a>


    <section>
        <h1>WELCOME TO LARAVEL!</h1>
        <p>Welcome to the exciting world of <strong>Laravel!</strong> You're embarking on a fantastic journey into one of the most popular and elegant PHP frameworks, known for making web development a truly enjoyable experience. Get ready to discover powerful features, a clean structure, and a vibrant community that will help you build robust and beautiful applications with ease. Dive in, explore the magic of the framework, and let's start creating amazing things together!</p> 
        <h2>What is Laravel?</h2>
        <p>Laravel is a <strong>free, open-source PHP web framework</strong> designed to make building modern web applications faster, easier, and more enjoyable. It provides a structured approach, a rich set of pre-built tools, and an expressive, elegant syntax, earning it the reputation of being a framework for "web artisans."</p>
        <h2>Features of Laravel</h2>
            <ul>
                <li>Elegant and clean syntax.</li>
                <li>Built-in authentication system.</li>
                <li>Blade templating engine.</li>
                <li>Database migrations and seeding.</li>
                <li>RESTful routing.</li>
            </ul>
        <h2>How to setup Laravel?</h2>
        <p>Follow these steps to install and run Laravel:</p>
            <ol>
                <li><strong>Install PHP and Composer.</strong><br>
                Ensure PHP (version 8+) and Composer are installed on your system.</li><br>
                <li><strong>Install Laravel via Composer.</strong><br>
                Run this command in your terminal:
                <pre>composer create-project laravel/laravel my-laravel-app.</pre>
                </li>
                <li><strong>Navigate to the project folder.</strong>
                <pre>cd my-laravel-app.</pre>
                </li>
                <li><strong>Start the development server.</strong>
                <pre>php artisan serve.</pre>
                Then open your browser and visit your localhost.
                </li>
            </ol>
                
            <p>That's it! Your Laravel project is now running. You can start building your web application.</p>
            

    </section>
    
</body>
</html>
