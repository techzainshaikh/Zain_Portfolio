<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Muhammad Zain Ul Abideen</title>
    <link rel="icon" type="image/x-icon" href="assets/images/favi-Photoroom.png">

    <!-- Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin="">
    <link href="../../css2?family=Inter:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <!-- Stylesheet -->
    <link rel="stylesheet" href="assets/vendor/line-awesome/css/line-awesome.min.css">
    <link href="assets/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/owl.carousel.min.css">
    <!-- <link rel="stylesheet" href="assets/css/owl.theme.default.min.css"> -->
    <link rel="stylesheet" href="assets/css/animate.min.css">
    <link rel="stylesheet" href="assets/css/smooth-scrollbar.css">
    <link rel="stylesheet" href="assets/css/lightbox.min.css">

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/responsive.css">

</head>
<body class="home1-page">

    <video class="body-overlay" muted="" autoplay="" loop="">
        <source src="assets/images/video1.mp4" type="video/mp4">
    </video>

    <div class="page-loader">
        <div class="bounceball"></div>
    </div>

    <span class="icon-menu">
        <span class="bar"></span>
        <span class="bar"></span>
    </span>

    <div class="global-color">
        <span class="setting-toggle">
            <i class="las la-cog"></i>
        </span>
        <div class="inner">
            <div class="overlay"></div>
            <div class="global-color-option">
                <span class="close-settings">
                    <i class="las la-times"></i>
                </span>
                <h2>Configuration</h2>
                <div class="global-color-option-inner">
                    <p>Colors</p>
                    <div class="color-boxed">
                        <a href="#"  class="clr-active" onclick="color1();"></a>
                        <a href="#" onclick="color2();"></a>
                        <a href="#" onclick="color3();"></a>
                        <a href="#" onclick="color4();"></a>
                        <a href="#" onclick="color5();"></a>
                        <a href="#" onclick="color6();"></a>
                        <a href="#" onclick="color7();"></a>
                        <a href="#" onclick="color8();"></a>
                    </div>

                    
                </div>
            </div>
        </div>
    </div>

    <div class="responsive-sidebar-menu">
        <div class="overlay"></div>
        <div class="sidebar-menu-inner">
            <div class="menu-wrap">
                <p>Menu</p>
                <ul class="menu scroll-nav-responsive d-flex">
                    <li>
                        <a class="scroll-to" href="#home">
                            <i class="las la-home"></i> <span>Home</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#about">
                            <i class="lar la-user"></i> <span>About</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#resume">
                            <i class="las la-briefcase"></i> <span>Resume</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#services">
                            <i class="las la-stream"></i> <span>Services</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#skills">
                            <i class="las la-shapes"></i> <span>Skills</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#testimonial">
                            <i class="lar la-comment"></i> <span>Testimonial</span>
                        </a>
                    </li>
                    <li>
                        <a class="scroll-to" href="#contact">
                            <i class="las la-envelope"></i> <span>Contact</span>
                        </a>
                    </li>
                </ul>
            </div>

            <div class="sidebar-social">
                <p>Social</p>
                <ul class="social-links d-flex align-items-center">
                    <li>
                        <a href=""><i class="lab la-twitter"></i></a>
                    </li>
                    <li>
                        <a href="https://www.facebook.com/profile.php?id=61555417767584"><i class="lab la-facebook-f"></i></a>
                    </li>
                    <li>
                <a href="https://www.linkedin.com/in/zainshaikh1/"><i class="lab la-linkedin-in"></i></a>
            </li>
            <li>
                <a href="https://github.com/techzainshaikh"><i class="lab la-github"></i></a>
            </li>
                </ul>
            </div>
        </div>
    </div>

    <ul class="menu scroll-nav d-flex">
        <li>
            <a class="scroll-to" href="#home">
                <span>Home</span> <i class="las la-home"></i>
            </a>
        </li>
        <li>
            <a class="scroll-to" href="#about">
                <span>About</span> <i class="lar la-user"></i>
            </a>
        </li>
        <li>
            <a class="scroll-to" href="#resume">
                <span>Resume</span> <i class="las la-briefcase"></i>
            </a>
        </li>
        <li>
            <a href="#services">
                <span>Services</span> <i class="las la-stream"></i>
            </a>
        </li>
        <li>
            <a class="scroll-to" href="#skills">
                <span>Skills</span> <i class="las la-shapes"></i>
            </a>
        </li>
        <li>
            <a class="scroll-to" href="#testimonial">
                <span>Testimonial</span> <i class="lar la-comment"></i>
            </a>
        </li>
        <li>
            <a class="scroll-to" href="#contact">
                <span>Contact</span> <i class="las la-envelope"></i>
            </a>
        </li>
    </ul>

    <div class="left-sidebar">
        <div class="sidebar-header d-flex align-items-center justify-content-between">
                <!-- <span class="designation">Framer Designer & Developer</span> -->
        </div>
        <img class="me" src="assets/images/personal.jpeg" alt="Me">
     
        <h2 class="address">Based in Karachi, PK</h2>
        <p class="copyright">&copy; 2027 Zain. All Rights Reserved.</p>
        <ul class="social-profile d-flex align-items-center flex-wrap justify-content-center">
            <li>
                <a href=""><i class="lab la-twitter"></i></a>
            </li>
            <li>
                <a href="https://www.facebook.com/profile.php?id=61555417767584"><i class="lab la-facebook-f"></i></a>
            </li>
            <li>
                <a href="https://www.linkedin.com/in/zainshaikh1/"><i class="lab la-linkedin-in"></i></a>
            </li>
            <li>
                <a href="https://github.com/techzainshaikh"><i class="lab la-github"></i></a>
            </li>
        </ul>
        <div class="sidebar-actions">
            <a href="mailto:techzainshaikh@gmail.com" class="theme-btn">
                <i class="las la-envelope"></i> Hire Me
            </a>
            <a href="assets/resume/zain-resume.pdf" download="Zain-ul-Abideen-Resume.pdf" target="_blank" class="theme-btn resume-btn">
                <i class="las la-download"></i> Resume
            </a>
        </div>
    </div>

    <main class="drake-main">
        <div id="smooth-wrapper">
            <div id="smooth-content">

                <div class="left-sidebar">
                    <div class="sidebar-header d-flex align-items-center justify-content-between">
                        <!-- <img src="assets/images/go.png" alt=""> -->
                        <!-- <span class="designation">Framer Designer & Developer</span> -->
                    </div>
                    <img class="me" src="assets/images/personal.jpeg" alt="Me">
                    <h2 class="address">Based in Karachi, PK</h2>
                    <p class="copyright">&copy; 2027 Zain. All Rights Reserved.</p>
                    <ul class="social-profile d-flex align-items-center flex-wrap justify-content-center">
                        <li>
                            <a href=""><i class="lab la-twitter"></i></a>
                        </li>
                        <li>
                <a href="https://www.facebook.com/profile.php?id=61555417767584"><i class="lab la-facebook-f"></i></a>
            </li>
            <li>
                <a href="https://www.linkedin.com/in/zainshaikh9/"><i class="lab la-linkedin-in"></i></a>
            </li>
            <li>
                <a href="https://github.com/techzainshaikh"><i class="lab la-github"></i></a>
            </li>
                    </ul>
                    <div class="sidebar-actions">
                        <a href="mailto:techzainshaikh@gmail.com" class="theme-btn">
                            <i class="las la-envelope"></i> Hire Me
                        </a>
                        <a href="assets/resume/zain-resume.pdf" download="Zain-ul-Abideen-Resume.pdf" target="_blank" class="theme-btn resume-btn">
                            <i class="las la-download"></i> Resume
                        </a>
                    </div>
                </div>

                <section class="hero-section page-section scroll-to-page" id="home">

                    <div class="custom-container">
                        <div class="hero-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-home"></i> Introduce
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">
                            Say Hi from <span class="anim">M Zain ul Abideen</span>, Full-Stack Developer & Cloud Data Engineer
                        </h1>
                        <p class="scroll-animation" data-animation="fade_from_bottom">
                           Passionate about building modern web applications, scalable data solutions, and AI-powered technologies. I focus on writing clean, efficient code and transforming complex ideas into practical digital solutions. My goal is to create innovative, user-friendly experiences that deliver real value and make a meaningful impact.
                        </p>

                            <a href="#resume" class="go-to-project-btn scroll-to scroll-animation" data-animation="rotate_up">
                                <img src="assets/images/round-text.png" alt="Rounded text">
                                <i class="las la-arrow-down"></i>
                            </a>
        
                            <div class="facts d-flex">
                                <div class="left scroll-animation" data-animation="fade_from_left">
                                    <h1>2+</h1>
                                    <p>Years of <br>Experience</p>
                                </div>
                                <div class="right scroll-animation" data-animation="fade_from_right">
                                    <h1>20+</h1>
                                    <p>projects completed on <br>5 countries</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
        
                <section class="about-area page-section scroll-to-page" id="about">
                    <div class="custom-container">
                        <div class="about-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="lar la-user"></i> About
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">Every great design begin with<br>
                                    an even <span>better story</span></h1>
                            </div>
                            <p class="scroll-animation" data-animation="fade_from_bottom">Almost two years ago, I started out as a freelance designer. Since then, I've worked remotely for agencies, provided startup consulting, and teamed up with great individuals to develop digital products for both consumer and corporate usage. 

                                I'm a naturally interested person that exudes confidence in my modest demeanor and am constantly striving to improve one chopsone design problem at a time.</p>
                        </div>
                    </div>
                </section>
        
        
                <section class="resume-area page-section scroll-to-page" id="resume">
                    <div class="custom-container">
                        <div class="resume-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-briefcase"></i> Resume
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">Education & <span>Experience</span></h1>
                            </div>
        
                            <div class="resume-timeline">
                                <div class="item scroll-animation" data-animation="fade_from_right">
                                    <span class="date">Sep 2023 - Sep 2024</span>
                                    <h2>Web Developer</h2>
                                    <p>Tria Tech Solution &mdash; Karachi, Pakistan</p>
                                    <p>Built and maintained responsive web applications with HTML, CSS, JavaScript, PHP and Laravel, designed RESTful APIs and optimized MySQL schemas for data-driven products.</p>
                                    <h2>Front-End Developer</h2>
                                    <p>Webify Sphere Solution</p>
                                </div>
                                <div class="item scroll-animation" data-animation="fade_from_right">
                                    <span class="date">Currently Teaching</span>
                                    <h2>Instructor</h2>
                                    <p>Al Noor Academy &mdash; Karachi, Pakistan</p>
                                    <p>Delivering structured lectures, planning lessons and tracking student progress with tests, quizzes and assignments.</p>
                                    <h2>Web Developer &amp; Co-Founder</h2>
                                    <p>Webify Sphere Solution</p>
                                    <h2>Web Designer</h2>
                                    <p>Freelance</p>
                                </div>
                                <div class="item scroll-animation" data-animation="fade_from_right">
                                    <span class="date">Nov 2024 - Dec 2025</span>
                                    <h2>Diploma in Cloud Data Engineering</h2>
                                    <p>Saylani Mass IT Training (SMIT) &mdash; Among the Top 10 Students</p>
                                </div>
                                <div class="item scroll-animation" data-animation="fade_from_right">
                                    <span class="date">Expected 2026</span>
                                    <h2>BS Computer Science</h2>
                                    <p>Benazir Bhutto Shaheed University Lyari (BBSUL)</p>
                                </div>
                                <div class="item scroll-animation" data-animation="fade_from_right">
                                    <span class="date">In Progress</span>
                                    <h2>Diploma in Agentic AI Engineering</h2>
                                    <p>Governor Sindh Initiative for AI &amp; Computing (GIAIC) &mdash; Governor House Sindh</p>
                                </div>
                            </div>
        
                        </div>
                    </div>
                </section>
        
        
                <section class="services-area page-section scroll-to-page" id="services">
                    <div class="custom-container">
                        <div class="services-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-stream"></i> Services
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">My <span>Specializations</span></h1>
                            </div>
        
                            <div class="services-items">
                                <div class="service-item scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-code"></i>
                                    <h2>Full-Stack Web Development</h2>
                                    <p>End-to-end web applications built with React, php, Laravel and — clean REST APIs, responsive interfaces and production-ready deployment.</p>
                                    <span class="projects">10 Projects</span>
                                </div>
                                <div class="service-item scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-database"></i>
                                    <h2>Cloud Data Engineering</h2>
                                    <p>ETL/ELT pipelines, dimensional data modeling and warehousing on AWS and Azure — turning raw sources into reliable, analytics-ready datasets.</p>
                                    <span class="projects">6 Projects</span>
                                </div>
                                <div class="service-item scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-server"></i>
                                    <h2>Database &amp; API Engineering</h2>
                                    <p>Normalized MySQL and SQL Server schemas, tuned queries and secured APIs that stay fast and consistent as your data volume grows.</p>
                                    <span class="projects">4 Projects</span>
                                </div>
                            </div>
        
                        </div>
                    </div>
                </section>
        
        
                <section class="skills-area page-section scroll-to-page" id="skills">
                    <div class="custom-container">
                        <div class="skills-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-shapes"></i> my skills
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">My <span>Advantages</span></h1>
                            </div>
        
                            <div class="row skills text-center">
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/html.png" alt="html">
                                            <h1 class="percent">95%</h1>
                                        </div>
                                        <p class="name">HTML</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/css.png" alt="Css">
                                            <h1 class="percent">93%</h1>
                                        </div>
                                        <p class="name">CSS</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/js.png" alt="Js">
                                            <h1 class="percent">80%</h1>
                                        </div>
                                        <p class="name">JAVASCRIPT</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/react.png" alt="React">
                                            <h1 class="percent">75%</h1>
                                        </div>
                                        <p class="name">React</p>
                                    </div>
                                </div>
                                
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/B.png" alt="Bootstrap">
                                            <h1 class="percent">93%</h1>
                                        </div>
                                        <p class="name">BOOTSTRAP</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/mysql.png" alt="Sql">
                                            <h1 class="percent">80%</h1>
                                        </div>
                                        <p class="name">MYSQL</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/query.png" alt="jquery">
                                            <h1 class="percent">90%</h1>
                                        </div>
                                        <p class="name">JQUERY</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/laravel.png" alt="Laravel">
                                            <h1 class="percent">85%</h1>
                                        </div>
                                        <p class="name">LARAVEL</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/python.svg" alt="Python" width="60" height="60">
                                            <h1 class="percent">80%</h1>
                                        </div>
                                        <p class="name">PYTHON</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/postgresql.svg" alt="PostgreSQL" width="60" height="60">
                                            <h1 class="percent">82%</h1>
                                        </div>
                                        <p class="name">POSTGRESQL</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/docker.svg" alt="Docker" width="60" height="60">
                                            <h1 class="percent">75%</h1>
                                        </div>
                                        <p class="name">DOCKER</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/aws.svg" alt="AWS">
                                            <h1 class="percent">72%</h1>
                                        </div>
                                        <p class="name">AWS</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/azure.svg" alt="Azure">
                                            <h1 class="percent">70%</h1>
                                        </div>
                                        <p class="name">AZURE</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/powerbi.svg" alt="Power BI">
                                            <h1 class="percent">70%</h1>
                                        </div>
                                        <p class="name">POWER BI</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/airflow.svg" alt="Apache Airflow">
                                            <h1 class="percent">65%</h1>
                                        </div>
                                        <p class="name">APACHE AIRFLOW</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/git.svg" alt="Git">
                                            <h1 class="percent">88%</h1>
                                        </div>
                                        <p class="name">GIT</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/php.svg" alt="PHP">
                                            <h1 class="percent">82%</h1>
                                        </div>
                                        <p class="name">PHP</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/pandas.svg" alt="Pandas">
                                            <h1 class="percent">78%</h1>
                                        </div>
                                        <p class="name">PANDAS</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/numpy.svg" alt="NumPy">
                                            <h1 class="percent">75%</h1>
                                        </div>
                                        <p class="name">NUMPY</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/matplotlib.svg" alt="Matplotlib">
                                            <h1 class="percent">72%</h1>
                                        </div>
                                        <p class="name">MATPLOTLIB</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/snowflake.svg" alt="Snowflake">
                                            <h1 class="percent">78%</h1>
                                        </div>
                                        <p class="name">SNOWFLAKE</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_top">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/spark.svg" alt="Apache Spark">
                                            <h1 class="percent">70%</h1>
                                        </div>
                                        <p class="name">APACHE SPARK</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/kafka.svg" alt="Apache Kafka">
                                            <h1 class="percent">68%</h1>
                                        </div>
                                        <p class="name">KAFKA</p>
                                    </div>
                                </div>
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_left">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/scraping.svg" alt="Web Scraping">
                                            <h1 class="percent">80%</h1>
                                        </div>
                                        <p class="name">WEB SCRAPING</p>
                                    </div>
                                </div>
                                    
                                
                                <div class="col-md-3 scroll-animation" data-animation="fade_from_right">
                                    <div class="skill">
                                        <div class="skill-inner">
                                            <img src="assets/images/bash.svg" alt="Bash">
                                            <h1 class="percent">70%</h1>
                                        </div>
                                        <p class="name">BASH</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
        
        
               <section class="portfolio-area page-section scroll-to-page" id="portfolio">
                    <div class="custom-container">
                        <div class="portfolio-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-grip-vertical"></i> portfolio
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">Data Engineering <span>Projects</span></h1>
                            </div>
        
                            <div class="row de-projects">
                                <div class="col-md-6 scroll-animation" data-animation="fade_from_left">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/aws.svg" alt="AWS">
                                            <h3>Olympics AWS ETL Pipeline</h3>
                                        </div>
                                        <p>End-to-end ETL that ingests Olympic Games datasets, transforms them into dimension and fact tables with Pandas, and loads clean output to Amazon S3.</p>
                                        <div class="de-tags">
                                            <span>Python</span>
                                            <span>Pandas</span>
                                            <span>Boto3</span>
                                            <span>S3</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/Olympics-AWS-Pipeline" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6 scroll-animation" data-animation="fade_from_right">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/airflow.svg" alt="Airflow">
                                            <h3>Airflow Stock Pipeline</h3>
                                        </div>
                                        <p>Orchestrated ETL workflows with Apache Airflow — scheduled and modular DAGs pushing stock price data into Microsoft SQL Server.</p>
                                        <div class="de-tags">
                                            <span>Airflow</span>
                                            <span>Python</span>
                                            <span>SQL Server</span>
                                            <span>Docker</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/Airflow_Project" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6 scroll-animation" data-animation="fade_from_left">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/python.svg" alt="Python">
                                            <h3>Banks ETL with Python</h3>
                                        </div>
                                        <p>Cloud data engineering project: extract, transform and load the world's largest banks data into CSV and a database, with logging and a query layer on top.</p>
                                        <div class="de-tags">
                                            <span>Python</span>
                                            <span>SQL</span>
                                            <span>Logging</span>
                                            <span>ETL</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/etl-with-python" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6 scroll-animation" data-animation="fade_from_right">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/pandas.svg" alt="Pandas">
                                            <h3>Orders ETL &amp; Analysis</h3>
                                        </div>
                                        <p>Pandas and SQL combined on an orders dataset — cleaning, transformation and business analysis queries written end to end.</p>
                                        <div class="de-tags">
                                            <span>Pandas</span>
                                            <span>SQL</span>
                                            <span>Analysis</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/ETL-using-Python-Pandas-SQL" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6 scroll-animation" data-animation="fade_from_left">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/query.png" alt="SQL Server">
                                            <h3>SQL Server with Python</h3>
                                        </div>
                                        <p>Production-style database layer using pyodbc and ODBC Driver 17: schema creation, inserts, updates, stored procedures and env based config.</p>
                                        <div class="de-tags">
                                            <span>pyodbc</span>
                                            <span>SQL Server</span>
                                            <span>DDL</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/sqlserver-python" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-6 scroll-animation" data-animation="fade_from_right">
                                    <div class="de-card">
                                        <div class="de-card-head">
                                            <img src="assets/images/matplotlib.svg" alt="EDA">
                                            <h3>Airbnb Market Trends EDA</h3>
                                        </div>
                                        <p>Merged messy CSV, Excel and TSV sources into a single dataset and analysed New York short-term rental trends for a real estate consultancy case study.</p>
                                        <div class="de-tags">
                                            <span>Pandas</span>
                                            <span>EDA</span>
                                            <span>Matplotlib</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/EDA-Project_1---Analyzing-Airbnb-Market-Trends" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>

                                <div class="col-md-12 scroll-animation" data-animation="fade_from_bottom">
                                    <div class="de-card de-card-wide">
                                        <div class="de-card-head">
                                            <img src="assets/images/kafka.svg" alt="Kafka">
                                            <h3>Real-Time &amp; Cloud Data Engineering Bundle</h3>
                                        </div>
                                        <p>Streaming and cloud pipelines collected in one repository: Kafka streaming projects, Twitter data pipeline on Airflow and AWS, real-time pipeline with AWS NiFi and Snowflake, S3 to Lambda triggers and web scraping ingestion.</p>
                                        <div class="de-tags">
                                            <span>Kafka</span>
                                            <span>Airflow</span>
                                            <span>AWS</span>
                                            <span>NiFi</span>
                                            <span>Snowflake</span>
                                            <span>Lambda</span>
                                        </div>
                                        <a href="https://github.com/techzainshaikh/Final_Project_Submission" target="_blank" rel="noopener" class="de-link">
                                            View on GitHub <i class="las la-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </div>
                </section>
        
        
                <section class="testimonial-area page-section scroll-to-page" id="testimonial">
                    <div class="custom-container">
                        <div class="testimonial-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="lar la-comment"></i> testimonial
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">Trusted by <span>Clients Worldwide</span></h1>
                            </div>
        
                            <div class="testimonial-slider-wrap scroll-animation" data-animation="fade_from_bottom">
                                <div class="owl-carousel testimonial-slider owl-theme">
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-inner">
                                            <div class="author d-flex align-items-center">
                                                <span class="avatar">A</span>
                                                <div class="right">
                                                    <h3>Arqam</h3>
                                                    <p class="designation">Founder of <span>Retail Tech Startup</span></p>
                                                </div>
                                            </div>
                                            <p>&ldquo;Zain rebuilt our store on Laravel and PHP, then wired up payments and inventory sync. Load times dropped noticeably and checkout finally just works. He explained every decision instead of hiding behind jargon.&rdquo;</p>
        
                                            <a href="#portfolio" class="project-btn">View Project</a>
                                        </div>
                                    </div>
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-inner">
                                            <div class="author d-flex align-items-center">
                                                <span class="avatar">SM</span>
                                                <div class="right">
                                                    <h3>Syed Mohib</h3>
                                                    <p class="designation">Product Manager at <span>SaaS Company</span></p>
                                                </div>
                                            </div>
                                            <p>&ldquo;We needed APIs and a reporting dashboard on a tight timeline. Zain delivered clean endpoints, documented them properly, and the React front end matched our design files exactly. Working with him again is an easy yes.&rdquo;</p>
        
                                            <a href="#portfolio" class="project-btn">View Project</a>
                                        </div>
                                    </div>
                                    <div class="testimonial-item">
                                        <div class="testimonial-item-inner">
                                            <div class="author d-flex align-items-center">
                                                <span class="avatar">DM</span>
                                                <div class="right">
                                                    <h3>Dawood Mirza</h3>
                                                    <p class="designation">Operations Lead at <span>Logistics Firm</span></p>
                                                </div>
                                            </div>
                                            <p>&ldquo;Our daily reports used to be manual spreadsheets. Zain built an ETL pipeline with Airflow and Snowflake, and now the numbers refresh on their own every morning. Three projects in and we are still coming back.&rdquo;</p>
        
                                            <a href="#portfolio" class="project-btn">View Project</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="testimonial-footer-nav">
                                    <div class="testimonial-nav d-flex align-items-center">
                                        <button class="prev"><i class="las la-angle-left"></i></button>
                                        <div id="testimonial-slide-count"></div>
                                        <button class="next"><i class="las la-angle-right"></i></button>
                                    </div>
                                </div>
                            </div>
        

         
                        </div>
                    </div>
                </section>
        
        


                <section class="contact-area page-section scroll-content" id="contact">
                    <div class="custom-container">
                        <div class="contact-content content-width">
                            <div class="section-header">
                                <h4 class="subtitle scroll-animation" data-animation="fade_from_bottom">
                                    <i class="las la-dollar-sign"></i> contact
                                </h4>
                                <h1 class="scroll-animation" data-animation="fade_from_bottom">Let's Work <span>Together!</span></h1>
                            </div>
                           

                            <form class="contact-form scroll-animation" data-animation="fade_from_bottom" method="POST" action="email.php" enctype="multipart/form-data">
                               <!--  <div class="alert alert-success messenger-box-contact__msg" style="display: none;" role="alert">
                                    Your message was sent successfully.
                                </div> -->
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="full-name">full Name <sup>*</sup></label>
                                            <input type="text" name="name" id="full-name" placeholder="Your Full Name" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="email">Email <sup>*</sup></label>
                                            <input type="email" name="email" id="email" placeholder="Your email adress" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="phone-number">phone <span>(optional)</span></label>
                                            <input type="text" name="phone" id="phone-number" placeholder="Your number phone" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="input-group">
                                            <label for="subject">subject <sup>*</sup></label>
                                            <select name="subject" id="subject">
                                                <option value="">Select a subject</option>
                                                <option value="subject1">Front-End</option>
                                                <option value="subject2">Back-End</option>
                                                <option value="subject3">Full Stack</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <label for="budget">your budget <span>(optional)</span></label>
                                            <input type="number" name="budget" id="budget" placeholder="A range budget for your project" required/>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="input-group">
                                            <label for="message">message</label>
                                            <textarea name="message" id="message" placeholder="Wrire your message here ..."></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="input-group upload-attachment">
                                            <div>
                                                <label for="upload-attachment">
                                                    <i class="las la-cloud-upload-alt"></i> add an attachment
                                                    <input type="file" name="file" id="upload-attachment" required/>
                                                </label>
                                                
                                            </div>  
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="input-group submit-btn-wrap">
                                            <button class="theme-btn" name="submit" type="submit" id="submit-form">send message</button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                        </div>
                    </div>
                </section>
            </div>
        </div>
    </main>
    

    <script src="assets/js/jquery.js"></script>
    <script src="assets/js/bootstrap.bundle.min.js"></script>
    <script src="assets/js/owl.carousel.js"></script>
    <script src="assets/js/gsap.min.js"></script>
    <script src="assets/js/ScrollTrigger.min.js"></script>
    <script src="assets/js/ScrollToPlugin.min.js"></script>
    <script src="assets/js/lightbox.min.js"></script>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/ajax-form.js"></script>
    <script src="assets/js/color.js"></script>
    <script src="assets/js/vanilla-tilt.js"></script>
    <script type="text/javascript">
        // Get all buttons from the DOM

const buttons = document.querySelectorAll(".section-header");

// Loop through each button

buttons.forEach(button =>
{
    // Get the text that should be scrambled from each button

    const text = button.querySelector('.anim');

    // Get the original text of that same element

    const originalText = text.innerText;
    const delay = 90; //adjust this to change the speed of the scramble

    // Set a mouseover event to each button

    button.addEventListener("mouseover", () => 
    {   

        // Index variable
        let i = 0;

        /*Set an interval that will keep repeating the
        code inside with a specified delay between each itertation*/

        const interval = setInterval(() => 
        {
            const modifiedText = originalText
    
            // Split the original text into individual character
            
            .split("")

            // For each  character generate a random ASCII character
            
            .map(() => {

            return String.fromCharCode(Math.random() * (126 - 32) + 32);
            
            // ASCII characters from space to ~
        })

        // Join the characters together
        .join("");

        // Change the original text to the new generated text
        text.innerText = modifiedText;

        // Increment the index variable
        i++;

        /*Keep repeating this whole process untill
        the index variable reaches 10 (Or any other number of iterations you want)*/
    
        if (i > 10) //Change this number to control the duration of the effect 
        {
            // Stop changing the text
            clearInterval(interval);

            //Reset the text to its original value
            text.innerText = originalText;
        }

    }, delay);

    });

}); 

    </script>
    <script type="text/javascript">
        
        VanillaTilt.init(document.querySelectorAll(".skill"), 
        {
            max: 25,
            speed: 400
        });
    
    //It also supports NodeList
    // VanillaTilt.init(document.querySelectorAll(".your-element"));
    
    </script>
</body>
</html>