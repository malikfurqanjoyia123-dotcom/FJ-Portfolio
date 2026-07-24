<!DOCTYPE html>
<html>
<head>
    <title>Contact - FK Furqan Joyia</title>

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .contact{
            min-height:100vh;
            background:#081b29;
            color:white;
            padding:60px 9%;
            display:flex;
            justify-content:center;
            align-items:center;
        }

        .contact-box{
            width:450px;
            background:#112e42;
            padding:35px;
            border-radius:15px;
            text-align:center;
        }

        .contact-box h1{
            font-size:40px;
            margin-bottom:25px;
        }

        .contact-box input,
        .contact-box textarea{
            width:100%;
            padding:12px;
            margin:10px 0;
            border:none;
            outline:none;
            border-radius:8px;
            background:#081b29;
            color:white;
        }

        .contact-box textarea{
            height:120px;
        }

        .contact-box button{
            padding:12px 30px;
            border:none;
            border-radius:25px;
            background:#00abf0;
            color:white;
            font-size:16px;
            cursor:pointer;
        }

        .contact-box button:hover{
            background:white;
            color:#081b29;
        }

    </style>

</head>

<body>

<section class="contact">

<div class="contact-box">

<h1>Contact Me</h1>

<input type="text" placeholder="Your Name">

<input type="email" placeholder="Your Email">

<textarea placeholder="Your Message"></textarea>

<button>Send Message</button>

</div>

</section>

</body>
</html>