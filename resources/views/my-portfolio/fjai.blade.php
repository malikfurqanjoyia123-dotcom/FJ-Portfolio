<!DOCTYPE html>
<html>
<head>
    <title>FJ AI</title>
</head>
<body>

<h1>🤖 Welcome to FJ AI</h1>

<p>Ask anything about Furqan's skills and projects.</p>

</body>
</html>
<!DOCTYPE html>
<html>
<head>
    <title>FJ AI</title>

    <style>
        body{
            margin:0;
            font-family: Arial, sans-serif;
            background:#0b1120;
            color:white;
            display:flex;
            justify-content:center;
            align-items:center;
            height:100vh;
        }

        .chat-box{
            width:400px;
            height:550px;
            background:#111827;
            border-radius:20px;
            box-shadow:0 0 20px #000;
            overflow:hidden;
        }

        .header{
            background:#2563eb;
            padding:20px;
            text-align:center;
            font-size:22px;
            font-weight:bold;
        }

        .messages{
            height:390px;
            padding:15px;
            overflow-y:auto;
        }

        .ai{
            background:#1f2937;
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
        }

        .user{
            background:#2563eb;
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
            text-align:right;
        }

        .input-area{
            display:flex;
            padding:10px;
        }

        input{
            flex:1;
            padding:12px;
            border:none;
            border-radius:10px;
            outline:none;
        }

        button{
            margin-left:10px;
            padding:12px 18px;
            background:#2563eb;
            color:white;
            border:none;
            border-radius:10px;
            cursor:pointer;
        }

    </style>
</head>

<body>

<div class="chat-box">

    <div class="header">
        🤖 FJ AI
    </div>


    <div class="messages">

        <div class="ai">
            Hello 👋 I am FJ AI.<br>
            Ask me about Furqan's skills, projects and experience.
        </div>

    </div>


    <div class="input-area">

        <input type="text" placeholder="Ask something...">

        <button>
            Send
        </button>

    </div>

</div>


</body>
</html>