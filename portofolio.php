<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>MyPortfolio</title>

<!-- FONT -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- 0 QR CODE -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

    <style>

        /* ================= RESET ================= */
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            scroll-behavior:smooth;
        }

        /* ================= BODY ================= */
        body{
            font-family:'Poppins',sans-serif;
            background:black;
            color:white;
            overflow-x:hidden;
            position:relative;
        }


        /* ================= CONTAINER ================= */
        .container{
            width:90%;
            max-width:1200px;
            margin:auto;
        }

        /* ================= SCROLLBAR ================= */
        ::-webkit-scrollbar{
            width:10px;
        }
        ::-webkit-scrollbar-thumb{
            background:#38bdf8;
            border-radius:20px;
        }

        /* ================= NAVBAR ================= */
        header{
            position:fixed;
            top:0;
            left:0;
            width:100%;
            z-index:1000;
            padding:20px 0;
            transition:0.3s;
        }
        header.scrolled{
            background:rgba(10,15,35,0.75);
            backdrop-filter:blur(12px);
            box-shadow:0 5px 25px rgba(0,0,0,0.3);
        }
        .navbar{
            display:flex;
            justify-content:space-between;
            align-items:center;
        }
        
        nav ul{
            display:flex;
            list-style:none;
            gap:30px;
        }
        nav a{
            color:white;
            text-decoration:none;
            font-weight:500;
            position:relative;
        }
        nav a::after{
            content:'';
            position:absolute;
            left:0;
            bottom:-5px;
            width:0;
            height:2px;
            background:#38bdf8;
            transition:0.3s;
        }
        nav a:hover::after{
            width:100%;
        }

        /* ================= HERO ================= */
        .hero{
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            text-align:center;
            padding:120px 20px;

            background:
            linear-gradient(rgba(0,0,0,0.6),rgba(0,0,0,0.7)),
            url('https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=2070&auto=format&fit=crop')
            center/cover;
        }
        .hero-content{
            max-width:800px;
            animation:fadeUp 1s ease;
        }
        .hero h1{
            font-size:70px;
            margin-bottom:20px;
        }
        .hero span{
            color:#38bdf8;
        }
        .hero p{
            color:#d1d5db;
            line-height:1.8;
            margin-bottom:40px;
        }

        /* ================= BUTTON ================= */
        .send-btn{
            width:100%;
            padding:20px;
            border:none;
            border-radius:24px;
            font-size:17px;
            font-weight:700;
            color:white;
            cursor:pointer;
            background:linear-gradient(
                135deg,
                #ff4fd8,
                #b84dff,
                #4f7dff,
                #ffffff
            );
            background-size:300% 300%;
            animation:borderMove 6s linear infinite;
            transition:0.3s ease;
        }

        .send-btn:hover{
            transform:translateY(-4px);
            box-shadow:
            0 15px 35px rgba(184,77,255,0.35),
            0 15px 45px rgba(79,125,255,0.25);
        }
        .btn{
            display:inline-block;
            padding:15px 35px;
            border-radius:50px;
            text-decoration:none;
            color:white;
            font-weight:600;
            background:linear-gradient(45deg,#38bdf8,#818cf8);
            transition:0.3s;
        }
        .btn:hover{
            transform:translateY(-5px);
        }

        /* ================= SECTION ================= */
        section{
            padding:100px 0;
        }
        .section-title{
            text-align:center;
            font-size:45px;
            margin-bottom:15px;
        }
        .section-desc{
            text-align:center;
            max-width:700px;
            margin:auto;
            color:#cbd5e1;
            line-height:1.8;
        }

        /* ================= ABOUT ================= */
        .about-box{
            margin-top:50px;
            padding:45px;
            border-radius:25px;
            background:rgba(255,255,255,0.05);
            backdrop-filter:blur(10px);
            border:1px solid rgba(255,255,255,0.05);
        }
        .about-box h2{
            margin-bottom:20px;
            color:#38bdf8;
        }
        .about-box p{
            line-height:1.8;
            color:#d1d5db;
        }

        /* ================= SKILLS ================= */
        .main-skills{
            display:flex;
            justify-content:center;
            align-items:flex-start;
            gap:80px;
            flex-wrap:wrap;
            margin-top:70px;
        }

        /* ================ QR ================ */
        .main-container{
            display: flex;
            align-items: flex-start;
            gap: 200px;
            width:fit-content;
            justify-content: center;
            align-items: center;
            padding: 50px;
        }
        .qr-wrapper{
            text-align:center;
        }
        .qr-box{
            background:white;
            padding:20px;
            border-radius:20px;
        }
        .qr-text{
            margin-top:15px;
            font-size:18px;
            background: #1d2d7a;
            color: white;
            border-radius: 999px;
        }

        /* ================ SOFT SKILLS ================ */
        .softskills{
            max-width:600px;
        }
        .softskills h2{
            font-size:45px;
            margin-bottom:30px;
        }
        .skills{
            display:flex;
            flex-wrap:wrap;
            gap:15px;
        }
        .skill{
            padding:12px 22px;
            border:none;
            border-radius:50px;
            border: 2px solid #555;
            background: #1a1a1a;
            color:white;
            font-size:15px;   
        }
        .dark{
            background:#1d2d7a;
            color:white;
        }

        /* ================ HARD SKILLS ================ */
        .skills-grid{
            margin-top:90px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
            gap:40px;
        }
        .skills-list{
            display:flex;
            flex-direction:column;
            gap: 25px;
            padding: 70px;
        }
        .skill-box{
            margin-bottom:25px;
        }
        .skill-box h3{
            margin-bottom:10px;
        }
        .bar{
            width:100%;
            height:14px;
            background:rgba(255,255,255,0.08);
            border-radius:20px;
            overflow:hidden;
        }
        .fill{
            height:100%;
            border-radius:20px;
            background:linear-gradient(45deg,#38bdf8,#818cf8);
        }

        /* ================ PROJECT ================ */
        .project-grid{
            margin-top:60px;
            display:grid;
            grid-template-columns:repeat(auto-fit,minmax(300px,1fr));
            gap:30px;
        }
        .project-card{
            background:rgba(255,255,255,0.05);
            border-radius:25px;
            overflow:hidden;
            transition:0.4s;
            border:1px solid rgba(255,255,255,0.05);
        }
        .project-card:hover{
            transform:translateY(-10px);
            box-shadow:0 20px 40px rgba(0,0,0,0.4);
        }
        .project-img{
            height:220px;
            background-size:cover;
            background-position:center;
        }
        .project-content{
            padding:30px;
        }
        .project-content h3{
            margin-bottom:15px;
            color:#38bdf8;
        }
        .project-content p{
            color:#cbd5e1;
            line-height:1.7;
            padding: 10px 22px;
            border-radius: 50px;
            font-size: 16px;
        }
        .project-content :is(button){
            padding: 5px 15px;
            border-radius: 50px;
            border: 1px solid #5c12f0;
            font-size: 16px;
            color: white;
            background: none;
        }

        /* ================= CONTACT ================= */
        .contact-wrapper{
            margin-top:80px;
            display:flex;
            justify-content:center;
        }
        .contact-card{
            position:relative;
            width:100%;
            max-width:850px;
            padding:55px;
            border-radius:40px;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.08);
            backdrop-filter:blur(20px);
            box-shadow:
            0 20px 60px rgba(0,0,0,0.35);
            overflow:hidden;
        }

        /* ================ ANIMATED BORDER ================ */
        .contact-card::before{
            content:'';
            position:absolute;
            inset:0;
            padding:2px;
            border-radius:40px;
            background:linear-gradient(
                135deg,
                #ff4fd8,
                #b84dff,
                #4f7dff,
                #ffffff,
                #ff4fd8
            );
            background-size:300% 300%;
            animation:borderMove 8s linear infinite;
            -webkit-mask:
                linear-gradient(#fff 0 0) content-box,
                linear-gradient(#fff 0 0);
            -webkit-mask-composite:xor;
                    mask-composite:exclude;
            pointer-events:none;
        }

        /* ================ INPUT ================ */
        .input-group{
            position:relative;
            margin-bottom:30px;
        }
        .input-group input,
        .input-group textarea{
            width:100%;
            padding:22px 24px;
            border:none;
            outline:none;
            border-radius:24px;
            background:rgba(255,255,255,0.04);
            color:white;
            font-size:16px;
            font-family:'Poppins',sans-serif;
            transition:0.25s ease;
            border:2px solid transparent;
        }
        .input-group textarea{
            height:170px;
            resize:none;
        }

        /* ================ RESPONSIVE CLICK ================ */
        .input-group input:focus,
        .input-group textarea:focus{
            transform:scale(1.02);
            background:rgba(255,255,255,0.08);
            border:2px solid #b84dff;
            box-shadow:
            0 0 15px rgba(255,79,216,0.35),
            0 0 30px rgba(79,125,255,0.25);
        }

        /* ================ LABEL ================ */
        .input-group label{
            position:absolute;
            top:22px;
            left:24px;
            color:#94a3b8;
            pointer-events:none;
            transition:0.25s ease;
        }

        /* ================ FLOAT LABEL ================ */
        .input-group input:focus + label,
        .input-group input:valid + label,
        .input-group textarea:focus + label,
        .input-group textarea:valid + label{
            top:-11px;
            left:18px;
            font-size:13px;
            padding:4px 12px;
            border-radius:20px;
            background:#050816;
            color:#ffffff;
        }

        /* ================= FOOTER ================= */

        footer{
            padding:30px;
            text-align:center;
            color:#94a3b8;
            background:#020617;
        }

        /* ================= ANIMATION ================= */
        @keyframes fadeUp{
            from{
                opacity:0;
                transform:translateY(50px);
            }
            to{
                opacity:1;
                transform:translateY(0);
            }
        }
        @keyframes borderMove{
            0%{
                background-position:0% 50%;
            }
            50%{
                background-position:100% 50%;
            }
            100%{
                background-position:0% 50%;
            }
        }

        /* ================= RESPONSIVE ================= */

        @media(max-width:768px){

            .navbar{
                flex-direction:column;
                gap:20px;
            }

            nav ul{
                gap:15px;
                flex-wrap:wrap;
                justify-content:center;
            }

            .hero h1{
                font-size:40px;
            }

            .section-title{
                font-size:35px;
            }

            .softskills h2{
                font-size:35px;
            }

            .contact-card{
                padding:30px 20px;
            }

            .main-skills{
                gap:50px;
            }

        }

        </style>
        </head>

        <body>

        <!-- ================= NAVBAR ================= -->

        <header id="navbar">

            <div class="container navbar">

                <div class="logo">
                    MyPortfolio
                </div>

                <nav>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#skills">Skills</a></li>
                        <li><a href="#project">Project</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </nav>

            </div>

        </header>

        <!-- ================= HERO ================= -->

        <section class="hero" id="home">

            <div class="hero-content">

                <h1>
                    Hi, Saya Naila 
                </h1>
                <h2>
                    <span>Naila Rahma</span>
                </h2>

                <p>
                    Membangun website modern, elegan, responsif,
                    dan profesional dengan pengalaman visual premium.
                </p>

                <a href="#project" class="btn">
                    Lihat Portfolio
                </a>

            </div>

        </section>

        <!-- ================= ABOUT ================= -->

        <section id="about">

            <div class="container">

                <h2 class="section-title">
                    About Me
                </h2>

                <p class="section-desc">
                    Developer yang fokus pada estetika, pengalaman pengguna,
                    dan tampilan modern premium.
                </p>

                <div class="about-box">

                    <h2>Developer & Kreativitas</h2>

                    <p>
                        Saya menyukai perpaduan teknologi dan seni visual
                        untuk menciptakan website yang tidak hanya
                        berfungsi dengan baik tetapi juga nyaman
                        digunakan dan menarik secara estetika.
                    </p>

                </div>

            </div>

        </section>

        <!-- ================= SKILLS ================= -->

        <section id="skills">

            <div class="container">

                

                <div class="main-skills">

                    <!-- QR -->

                    <div class="qr-wrapper">

                        <div class="qr-box">
                            <div id="qrcode"></div>
                        </div>

                        <p class="qr-text">
                            Scan QR untuk CV
                        </p>

                    </div>

                    <!-- SOFT SKILLS -->

                    <div class="softskills">

                        <h2>Soft Skills</h2>

                        <div class="skills">

                            <button class="skill dark">Problem Solving</button>
                            <button class="skill">Communication</button>
                            <button class="skill dark">Teamwork</button>
                            <button class="skill dark">Time Management</button>
                            <button class="skill">Critical Thinking</button>
                            <button class="skill dark">Adaptability</button>
                            <button class="skill dark">Creativity</button>
                            <button class="skill">Leadership</button>
                            <button class="skill dark">Emotional Intelligence</button>
                            <button class="skill">Empathy</button>

                        </div>

                    </div>

                </div>

                <!-- HARD SKILLS -->

                <div class="hardskills">
                        <div class="skills-list">
                            <div class="header">
                                <h1 class="hardskill-title">Hard Skills</h1>
                                <div class="circle"></div>
                            </div>
                            
                            <div class="skill-box">
                                <h3>MySQL</h3>
                                <div class="bar">
                                    <div class="fill" style="width:80%"></div>
                                </div>
                            </div>

                            <div class="skill-box">
                                <h3>PHP</h3>
                                <div class="bar">
                                    <div class="fill" style="width:90%"></div>
                                </div>
                            </div>
                            
                            <div class="skill-box">
                                <h3>HTML</h3>
                                <div class="bar">
                                    <div class="fill" style="width:95%"></div>
                                </div>
                            </div>

                            <div class="skill-box">
                                <h3>CSS</h3>
                                <div class="bar">
                                    <div class="fill" style="width:85%"></div>
                                </div>
                            </div>

                            <div class="skill-box">
                                <h3>JavaScript</h3>
                                <div class="bar">
                                    <div class="fill" style="width:75%"></div>
                                </div>
                            </div>

                            <div class="skill-box">
                                <h3>Grafis</h3>
                                <div class="bar">
                                    <div class="fill" style="width:90%"></div>
                                </div>
                            </div>

                            <div class="skill-box">
                                <h3>UI/UX</h3>
                                <div class="bar">
                                    <div class="fill" style="width:80%"></div>
                                </div>
                            </div>
                        </div>
                        
                    </div>

            </div>

        </section>

        <!--================= PROJECT================== -->
            <section id="project">
                <div class="container">

                    <h2 class="section-title">My Projects</h2>

                    <div class="project-grid">
                        <div class="project-card">
                            <div class="project-img" style="background-image:url('https://images.unsplash.com/photo-1460925895917-afdab827c52f?q=80&w=2015&auto=format&fit=crop');"></div>
                            <div class="project-content">
                                <h3>Company Website</h3>
                                <p>Membuat dan mengembangkan tampilan website, memperbaiki bug, dan membuat desain responsif</p>
                                <p>
                                    <button class="skill">Visual Studio Code</button>
                                    <button class="skill">Figma</button>
                                    <button class="skill">Photoshop</button>
                                    <button class="skill">Canva</button>
                                </p>
                            </div>
                        </div>

                        <div class="project-card">
                            <div class="project-img"style="background-image:url('https://images.unsplash.com/photo-1556740749-887f6717d7e4?q=80&w=2070&auto=format&fit=crop');"></div>

                            <div class="project-content">
                                <h3>E-Commerce</h3>
                                <p>Membuat dan mengembangkan tampilan toko online, mengelola dan membantu sistem, serta memperbaiki bug dan membuat desain responsif</p>
                                <p>
                                    <button class="skill">Visual Studio Code</button>
                                    <button class="skill">Backend</button>
                                    <button class="skill">API</button>
                                    <button class="skill">Database</button>
                                    <button class="skill">UI/UX</button>
                                </p>
                            </div>
                        </div>

                        <div class="project-card">
                            <div class="project-img"style="background-image:url('https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=2070&auto=format&fit=crop');"></div>
                            
                            <div class="project-content">
                                <h3>Admin Dashboard</h3>
                                <p>Mengembangkan tampilan dashboard admin yang responsif dan user-friendly serta mengolah data dan visualisasi.</p>
                                <p>
                                    <button class="skill">Visual Studio Code</button>
                                    <button class="skill">Frontend</button>
                                    <button class="skill">Database</button>
                                    <button class="skill">Analytics</button>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>

            </section>


            <!--============== CONTACT ===================-->
            <section id="contact">
                <div class="container">
                    <h2 class="section-title">Contact Me</h2>
                    <p class="section-desc">Silahkan hubungi saya melalui form di bawah ini.</p>

                    <div class="contact-wrapper">
                        <div class="contact-card">
                            <form>
                                <div class="input-group">
                                    <input type="text" id="nama" required>
                                    <label for="nama">Nama Lengkap</label>
                                </div>

                                <div class="input-group">
                                    <input type="email" id="email" required>
                                    <label for="email">Email</label>
                                </div>

                                <div class="input-group">
                                    <input type="text" id="subject" required>
                                    <label for="subject">Subject</label>
                                </div>

                                <div class="input-group">
                                    <textarea id="pesan" required></textarea>
                                    <label for="pesan">Pesan Anda</label>
                                </div>

                                <button type="submit" class="send-btn">
                                    Kirim Pesan
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
            </section>

        <!-- ================= FOOTER ================= -->

        <footer>
            © 2026 MyPortfolio - Web Design
        </footer>

        <!-- ================= JAVASCRIPT ================= -->

        <script>

        /* QR CODE */

        new QRCode(document.getElementById("qrcode"),{

            text:"https://canva.link/aycbyefmcmpbfi3",

            width:220,
            height:220

        });

        /* NAVBAR SCROLL */

        const navbar = document.getElementById('navbar');

        window.addEventListener('scroll',()=>{

            if(window.scrollY > 50){

                navbar.classList.add('scrolled');

            }else{

                navbar.classList.remove('scrolled');

            }

        });

</script>

</body>
</html>