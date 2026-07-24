
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link rel="stylesheet" href="{{ asset('css/style.css') }}">

<title>FJ | Portfolio</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<style>
    .fjai{

padding:120px 9%;
background:#0b0b26;
text-align:center;

}

.fjai h2{

font-size:55px;
margin-bottom:30px;

}

.ai-box{

width:450px;
max-width:100%;
margin:auto;
background:#15153a;
padding:30px;
border-radius:25px;
box-shadow:0 0 30px cyan;

}

.ai-message{

background:#09091f;
padding:20px;
border-radius:15px;
margin-bottom:25px;
color:#d8d8d8;
line-height:28px;

}

.ai-input{

display:flex;
gap:10px;

}

.ai-input input{

flex:1;
padding:15px;
border-radius:30px;
border:none;
outline:none;

}

.ai-input button{

padding:15px 25px;
border:none;
border-radius:30px;
background:#42e8ff;
font-weight:bold;
cursor:pointer;

}

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:'Poppins',sans-serif;
scroll-behavior:smooth;
}

body{

background:#09091f;
color:white;
overflow-x:hidden;

}

header{

position:fixed;
top:0;
left:0;
width:100%;
padding:20px 9%;
display:flex;
justify-content:space-between;
align-items:center;
z-index:999;

}

.logo{

font-size:35px;
font-weight:700;
color:#42e8ff;
text-decoration:none;

}

nav{

background:rgba(255,255,255,.10);
padding:10px 30px;
border-radius:50px;
backdrop-filter:blur(12px);
border:1px solid rgba(255,255,255,.2);

}

nav a{

color:#fff;
text-decoration:none;
margin:0 18px;
font-weight:500;
transition:.4s;

}

nav a:hover{

color:#42e8ff;

}

.home{

width:100%;
height:100vh;
display:flex;
justify-content:space-between;
align-items:center;
padding:0 9%;

background:
linear-gradient(rgba(5,5,25,0.65),rgba(5,5,25,0.65)),
url('/images/bg.jpg');

background-size:cover;
background-position:center;
background-repeat:no-repeat;

}

.home-text{

max-width:650px;

}

.tag{

display:inline-block;
padding:10px 28px;
background:#42e8ff;
color:#111;
font-weight:600;
border-radius:40px;
margin-bottom:25px;

}

.home-text h1{

font-size:95px;
line-height:95px;
font-weight:800;
text-shadow:0 0 30px cyan;

}

.home-text h2{

font-size:38px;
margin:20px 0;

}

.home-text p{

font-size:18px;
line-height:33px;
color:#d8d8d8;
margin-bottom:40px;

}

.btn{

display:inline-block;
padding:15px 38px;
background:#42e8ff;
color:#111;
font-weight:bold;
border-radius:40px;
text-decoration:none;
transition:.4s;

}

.btn:hover{

transform:translateY(-7px);
box-shadow:0 0 30px cyan;

}

.home-image{

width:430px;
height:430px;
border-radius:50%;
overflow:hidden;
border:8px solid #42e8ff;
box-shadow:0 0 45px cyan;

}

.home-image img{

width:100%;
height:100%;
object-fit:cover;

}

.about{

padding:120px 9%;
display:flex;
justify-content:space-between;
align-items:center;
gap:70px;
background:#0b0b26;

}

.about-image{

width:380px;
height:380px;
border-radius:50%;
overflow:hidden;
border:7px solid #42e8ff;
box-shadow:0 0 35px cyan;

}

.about-image img{

width:100%;
height:100%;
object-fit:cover;

}

.about-text{

flex:1;

}

.about-text h4{

color:#42e8ff;
font-size:22px;
margin-bottom:15px;

}

.about-text h2{

font-size:55px;
margin-bottom:25px;

}

.about-text p{

font-size:18px;
line-height:34px;
color:#d8d8d8;
margin-bottom:35px;

}

.about-info{

display:grid;
grid-template-columns:repeat(2,1fr);
gap:20px;

}

.info-box{

background:#15153a;
padding:25px;
border-radius:18px;
transition:.4s;

}

.info-box:hover{

transform:translateY(-10px);
box-shadow:0 0 25px cyan;

}

.info-box h3{

color:#42e8ff;
margin-bottom:10px;

}

.info-box p{

font-size:15px;
line-height:28px;

}

.skills{

padding:120px 9%;
background:#09091f;
text-align:center;

}

.skills h2{

font-size:55px;
margin-bottom:70px;

}

.skill-grid{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
gap:30px;

}

.skill-card{

background:#15153a;
padding:40px;
border-radius:25px;
transition:.5s;

}

.skill-card:hover{

transform:translateY(-15px);
box-shadow:0 0 30px cyan;

}

.skill-card h3{

font-size:28px;
margin-bottom:15px;
color:#42e8ff;

}

.skill-card p{

color:#d8d8d8;
line-height:30px;

}


.projects{

padding:120px 9%;
background:#0b0b26;
text-align:center;

}

.projects h2{

font-size:55px;
margin-bottom:60px;

}

.project-grid{

display:grid;
grid-template-columns:repeat(auto-fit,minmax(320px,1fr));
gap:35px;

}

.project-card{

background:#15153a;
border-radius:25px;
overflow:hidden;
transition:.5s;

}

.project-card:hover{

transform:translateY(-15px);
box-shadow:0 0 30px cyan;

}

.project-card img{

width:100%;
height:230px;
object-fit:cover;

}

.project-content{

padding:30px;

}

.project-content h3{

font-size:28px;
color:#42e8ff;
margin-bottom:15px;

}

.project-content p{

color:#d8d8d8;
line-height:30px;
margin-bottom:20px;

}

.contact{

padding:120px 9%;
background:#09091f;
text-align:center;

}

.contact h2{

font-size:55px;
margin-bottom:25px;

}

.contact p{

font-size:18px;
color:#d8d8d8;
margin-bottom:50px;

}

.contact-box{

display:flex;
justify-content:center;
gap:30px;
flex-wrap:wrap;

}

.contact-item{

background:#15153a;
padding:25px 40px;
border-radius:18px;
transition:.4s;

}

.contact-item:hover{

transform:translateY(-10px);
box-shadow:0 0 25px cyan;

}

.contact-item h3{

color:#42e8ff;
margin-bottom:10px;

}

.contact-item p{

color:#fff;

}

footer{

padding:30px;
text-align:center;
background:#060616;
color:#bbb;

}

footer span{

color:#42e8ff;
font-weight:600;

}

@media(max-width:991px){

header{

padding:20px 5%;
flex-direction:column;
gap:15px;

}

nav{

padding:12px 18px;

}

nav a{

margin:0 8px;
font-size:14px;

}

.home{

flex-direction:column-reverse;
justify-content:center;
text-align:center;
padding:120px 5% 80px;

}

.home-text h1{

font-size:60px;
line-height:65px;

}

.home-text h2{

font-size:28px;

}

.home-image{

width:300px;
height:300px;
margin-bottom:40px;

}

.about{

flex-direction:column;

}

.about-image{

width:280px;
height:280px;

}

.about-text h2,
.skills h2,
.projects h2,
.contact h2{

font-size:42px;

}

.about-info{

grid-template-columns:1fr;

}

}


</style>

</head>

<body>

<header>

<a href="#" class="logo">FJ</a>

<nav>

<a href="#home">Home</a>
<a href="#about">About</a>
<a href="#skills">Skills</a>
<a href="#projects">Projects</a>
<a href="#contact">Contact</a>
<a href="#fjai">FJ AI</a>

</nav>

</header>

<section class="home" id="home">

<div class="home-text">

<span class="tag">Welcome To My Portfolio</span>

<h1> Furqan Joyia</h1>

<h2>I'm a <span>Web Developer</span></h2>

<p>
I build modern, responsive and attractive websites using HTML, CSS,
Bootstrap, JavaScript, Laravel and MySQL with clean UI and smooth user experience.
</p>

<div class="home-buttons">
    <a href="#about" class="btn">Explore More</a>
    <a href="/files/FJ_CV.pdf" class="btn" download>Download CV</a>
</div>

</div>


<div class="home-image">

<img src="/images/coding.jpg" alt="FJ">

</div>

</section>

<section class="about" id="about">

<div class="about-image">

<img src="/images/coding.jpg" alt="FJ">

</div>

<div class="about-text">

<h4>About Me</h4>

<h2>Who Am I?</h2>

<p>
Hello! I'm <b>FJ</b>, a passionate Web Developer who enjoys creating
modern, responsive and user-friendly websites. I work with HTML, CSS,
Bootstrap, JavaScript, Laravel and MySQL to build clean and professional
web applications. My goal is to create attractive designs with smooth
user experience and high performance.
</p>

<div class="about-info">

<div class="info-box">
<h3>Experience</h3>
<p>Working on Frontend Development, Laravel Projects and Graphic Designing.</p>
</div>

<div class="info-box">
<h3>Education</h3>
<p>Student Of BS Computer Science</p>
</div>

<div class="info-box">
<h3>Location</h3>
<p>Pakistan</p>
</div>

<div class="info-box">
<h3>Freelancing</h3>
<p>Available for Portfolio & Website Development.</p>
</div>

</div>

</div>

</section>

<section class="skills" id="skills">

<h2>My Skills</h2>

<div class="skill-grid">

<div class="skill-card">
<h3>HTML5</h3>
<p>Responsive layouts using semantic HTML.</p>
</div>

<div class="skill-card">
<h3>CSS3</h3>
<p>Modern UI, animations and attractive styling.</p>
</div>

<div class="skill-card">
<h3>Bootstrap</h3>
<p>Fast responsive websites using Bootstrap framework.</p>
</div>

<div class="skill-card">
<h3>JavaScript</h3>
<p>Interactive and dynamic web interfaces.</p>
</div>

<div class="skill-card">
<h3>Laravel</h3>
<p>Professional PHP framework for web applications.</p>
</div>

<div class="skill-card">
<h3>MySQL</h3>
<p>Database design, CRUD operations and relationships.</p>
</div>

</div>

</section>



</p>
<section class="projects" id="projects">

    <h2>My Projects</h2>

    <div class="project-card">

        <h3>🚀 Portfolio Website</h3>

        <p>
            This portfolio was built using HTML, CSS, JavaScript and Laravel.
            It showcases my skills, experience, CV and AI assistant.
        </p>

        <span class="status">Completed</span>
        <div class="project-buttons">
    <a href="#" class="btn">Live Demo</a>
    <a href="#" class="btn">GitHub</a>
</div>

    </div>

    <div class="project-card">

        <h3>🤖 Joyia AI</h3>

        <p>
            Currently under development. It will become an AI assistant that answers questions about me and my work.
        </p>

        <span class="status">In Progress</span>
        <div class="project-buttons">
    <a href="#" class="btn">Coming Soon</a>
</div>

    </div>

</section>
<section class="fjai" id="fjai">

    <h2>🤖 FJ AI</h2>

    <div class="ai-box">

        <div class="chat-box">

            <div class="ai-message">
                Hello 👋 I am FJ AI.<br><br>

                Ask me about:
                <br>• Furqan's Skills
                <br>• Projects
                <br>• Experience
                <br>• Contact Information
            </div>

        </div>

        <div class="ai-input">
            <input type="text" placeholder="Ask something...">
            <button>Send</button>
        </div>

    </div>

</section>
<section class="contact" id="contact">

<h2>Contact Me</h2>

<p>
Let's work together to create something amazing.

<div class="contact-box">

<div class="contact-item">
<h3>Email</h3>
<p>malikfurqanjoyia123@gmail.com</p>
</div>

<div class="contact-item">
<h3>Phone</h3>
<p>+92 3241343691</p>
</div>

<div class="contact-item">
<h3>Location</h3>
<p>Pakistan</p>
</div>

</div>

</section>

<footer>

<p>© 2026 <span>FJ</span> | All Rights Reserved.</p>

</footer>
<script>
let input = document.querySelector(".ai-input input");
let button = document.querySelector(".ai-input button");
let chatBox = document.querySelector(".chat-box");

button.addEventListener("click", function () {

    let message = input.value.trim();

    if (message === "") {
        return;
    }

    chatBox.innerHTML += `
        <div class="user-message" style="
            background:#42e8ff;
            color:#111;
            padding:10px;
            border-radius:10px;
            margin-bottom:10px;
            text-align:right;">
            ${message}
        </div>
    `;

    input.value = "";

    fetch("/fj-ai-chat", {
        method: "POST",

        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": "{{ csrf_token() }}"
        },

        body: JSON.stringify({
            message: message
        })
    })

    .then(response => response.json())

    .then(data => {

    chatBox.innerHTML += `
        <div class="ai-message typing">
            FJ AI is typing...
        </div>
    `;

    chatBox.scrollTop = chatBox.scrollHeight;


    setTimeout(() => {

        let typing = document.querySelector(".typing");

        if(typing){
            typing.remove();
        }

        chatBox.innerHTML += `
            <div class="ai-message">
                ${data.reply}
            </div>
        `;

        chatBox.scrollTop = chatBox.scrollHeight;

    }, 1000);

})

    .catch(error => {

        console.log(error);

        chatBox.innerHTML += `
            <div class="ai-message">
                Error! FJ AI connect nahi ho raha.
            </div>
        `;

    });

});

input.addEventListener("keypress", function (e) {

    if (e.key === "Enter") {
        button.click();
    }

});
</script>
<footer class="footer">

    <h3>FJ Furqan Joyia</h3>

    <p>Web Developer | Laravel Developer | UI Designer</p>

    <div class="footer-links">
        <a href="#home">Home</a>
        <a href="#about">About</a>
        <a href="#skills">Skills</a>
        <a href="#contact">Contact</a>
    </div>

    <p class="copyright">
        © 2026 FJ Furqan Joyia. All Rights Reserved.
    </p>

</footer>

</body>
</html>