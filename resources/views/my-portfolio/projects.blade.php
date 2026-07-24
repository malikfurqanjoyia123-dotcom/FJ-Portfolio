<!DOCTYPE html>
<html>
<head>
    <title>Projects - FK Furqan Joyia</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .projects{
            min-height:100vh;
            padding:50px 9%;
            background:#081b29;
            color:white;
        }

        .projects h1{
            text-align:center;
            font-size:40px;
            margin-bottom:40px;
        }

        .cards{
            display:flex;
            gap:30px;
            flex-wrap:wrap;
            justify-content:center;
        }

        .card{
            width:300px;
            background:#112e42;
            padding:20px;
            border-radius:15px;
            text-align:center;
        }

        .card img{
            width:100%;
            height:170px;
            border-radius:10px;
        }

        .card h2{
            margin:15px 0;
        }

        .card p{
            color:#ddd;
        }
    </style>
</head>

<body>

<section class="projects">

<h1>My Projects</h1>

<div class="cards">

<div class="card">
<img src="{{ asset('images/project1.jpg') }}">

<h2>Portfolio Website</h2>

<p>Laravel based personal portfolio website with modern design.</p>

</div>


<div class="card">
<img src="{{ asset('images/project2.jpg') }}">

<h2>Joyia AI</h2>

<p>AI assistant project built using Laravel.</p>

</div>


<div class="card">
<img src="{{ asset('images/project3.jpg') }}">

<h2>Web Projects</h2>

<p>Different frontend and backend development projects.</p>

</div>


</div>

</section>

</body>
</html>