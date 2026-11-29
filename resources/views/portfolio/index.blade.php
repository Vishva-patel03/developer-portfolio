@extends('layouts.portfolio')

@section('title', 'Vishva Patel | Laravel Developer')

@section('content')

    <!-- ============================================
         TOP HEADER
    ============================================= -->

    <header class="platform-header">

        <div class="platform-logo">

            <!-- <div class="logo-mark"></div> -->

            <div>
               VISHVA PATEL — 
                <span class="logo-subtitle">
                    LARAVEL DEVELOPER
                </span>
            </div>

        </div>


        <div class="platform-search">

            <span class="platform-search-icon">
                ⌕
            </span>

            Search

        </div>


        <!-- <div class="platform-actions">

            <a href="#contact" class="submit-btn">
                Submit Portfolio
            </a>

            <a href="#contact" class="login-btn">
                Log in/Signup
            </a>

        </div> -->

    </header>



    <!-- ============================================
         SIDEBAR
    ============================================= -->

    <aside class="sidebar" id="sidebar">

        <div class="profile-area">

            <img
                src="{{ asset('images/vishva_patel.jpeg') }}"
                alt="Vishva Patel"
                class="profile-image"
            >

            <div class="open-work">
                💼 Open to Work
            </div>


            <h1 class="profile-name">
                Vishva Patel
            </h1>


            <div class="profile-role">
                Laravel Developer
            </div>


            <div class="profile-location">
                📍 Ahmedabad
            </div>


            <div class="experience-text">
                1+ Years Experience Includes:
            </div>


            <div class="company-logos">

                <div class="company-logo">
                    PHP
                </div>

                <div class="company-logo">
                    Laravel
                </div>
                <!-- <div class="company-logo">
                    WordPress
                </div> -->

            </div>

        </div>



        <!-- SIDEBAR ACTIONS -->

        <div class="sidebar-actions">

            <a
                href="mailto:vishvapatel0320@gmail.com"
                class="message-btn"
            >
                ✉ &nbsp; Message
            </a>


            <button
                type="button"
                class="bookmark-btn"
            >
                ♡
            </button>

        </div>



        <!-- SIDEBAR NAV -->

        <nav class="side-navigation">

            <a href="#about">
                <span class="nav-icon">
                    ♙
                </span>

                Profile
            </a>


            <a
                href="#portfolio"
                class="active"
            >
                <span class="nav-icon">
                    ▣
                </span>

                Portfolio
            </a>


            <a href="#experience">

                <span class="nav-icon">
                    ▤
                </span>

                Experience

            </a>


            <a href="#skills">

                <span class="nav-icon">
                    ⚙
                </span>

                Skills

            </a>


            <a href="#certifications">

                <span class="nav-icon">
                    ◇
                </span>

                Certifications

            </a>


            <a href="#contact">

                <span class="nav-icon">
                    ✉
                </span>

                Contact

            </a>

        </nav>

    </aside>



    <!-- MOBILE MENU -->

    <button
        type="button"
        class="mobile-menu"
        id="mobileMenu"
    >
        ☰
    </button>



    <!-- ============================================
         MAIN CONTENT
    ============================================= -->

    <main class="main-content">


        <!-- ========================================
             PORTFOLIO NAV
        ========================================= -->

        <nav class="portfolio-nav">

            <div class="portfolio-name">
                Vishva Patel
            </div>


            <div class="portfolio-links">

                <a href="#portfolio">
                    Portfolio
                </a>

                <a href="#experience">
                    Experience
                </a>

                <a href="#certifications">
                    Certifications
                </a>

                <a href="#contact">
                    Contact
                </a>


                <a
                    href="{{ asset('documents/vishva-patel-cv.pdf') }}"
                    target="_blank"
                    class="cv-btn"
                >
                    Download CV
                </a>

            </div>

        </nav>



        <!-- ========================================
             HERO
        ========================================= -->

        <section
            class="hero"
            id="home"
        >

            <div class="hero-content">

    <div class="available-badge">
        <span class="available-dot"></span>
        LARAVEL DEVELOPER · BACKEND ENGINEER
    </div>

    <h2 class="hero-title">
        Engineering software
        <span class="purple">
            built to last.
        </span>
    </h2>

    <p class="hero-subtitle">
        Laravel developer building reliable web applications, scalable APIs,
        and clean backend systems — with a focus on performance,
        maintainability, and real-world impact.
    </p>

    <div class="hero-contact">

        <a
            href="mailto:vishvapatel0320@gmail.com"
            class="connect-btn"
        >
            → &nbsp; Let's Connect
        </a>

        <a
            href="mailto:vishvapatel0320@gmail.com"
            class="email-link"
        >
            vishvapatel0320@gmail.com
        </a>

    </div>

    <div class="hero-location">
        INDIA
        &nbsp; — &nbsp;
        OPEN TO OPPORTUNITIES
    </div>

</div>

        </section>



        <!-- ========================================
             EXPERIENCE
        ========================================= -->

        <section
            class="section"
            id="experience"
        >

            <span class="section-label">
                WHY ME?
            </span>


            <h2 class="section-title">
                Experience
            </h2>


            <p class="section-subtitle">
                1+ Years of Experience in Laravel Development
            </p>


            <div class="experience-grid">


                <div class="experience-card">

                    <div class="company-icon">
                        PHP
                    </div>

                    <h3>
                        Laravel Development
                    </h3>

                    <p>
                        Laravel Developer
                    </p>

                </div>


                <div class="experience-card">

                    <div class="company-icon">
                        API
                    </div>

                    <h3>
                        REST API Development
                    </h3>

                    <p>
                        Backend Developer
                    </p>

                </div>


                <div class="experience-card">

                    <div class="company-icon">
                        DB
                    </div>

                    <h3>
                        Database Development
                    </h3>

                    <p>
                        MySQL / MariaDB
                    </p>

                </div>


                <div class="experience-card">

                    <div class="company-icon">
                        WEB
                    </div>

                    <h3>
                        Web Applications
                    </h3>

                    <p>
                        Full Stack Development
                    </p>

                </div>

            </div>


            <p class="experience-description">

                I've worked across backend development,
                REST APIs, database-driven applications and
                modern web interfaces.

                My strength lies in building
                <strong>
                    clean, scalable Laravel applications
                </strong>

                while solving real business problems through
                reliable and maintainable code.

            </p>

        </section>



        <!-- ========================================
             FEATURED PROJECTS
        ========================================= -->

        <section
            class="section"
            id="portfolio"
        >

            <div class="projects-heading">

                <h2>
                    <span>My Featured</span>
                    Projects
                </h2>

            </div>


            <div class="projects-grid">


                <!-- PROJECT 1 -->

                <article class="project-card">

                    <div class="project-year">
                        2025
                    </div>


                    <h3>
                        CRM & Lead Management System
                    </h3>


                    <p>
                        A Laravel-based CRM application for
                        managing leads, sales opportunities,
                        tasks and customer engagement.
                    </p>


                    <div class="tech-tags">

                        <span class="tech-tag">
                            Laravel
                        </span>

                        <span class="tech-tag">
                            PHP
                        </span>

                        <span class="tech-tag">
                            MySQL
                        </span>

                        <span class="tech-tag">
                            REST API
                        </span>

                    </div>


                    <div class="project-image">

                        <img
                            src="{{ asset('images/mleads.png') }}"
                            alt="CRM Project"
                        >

                    </div>

                </article>



                <!-- PROJECT 2 -->

                <article class="project-card">

                    <div class="project-year">
                        2025
                    </div>

                    <h3>
                        Restaurant Management System
                    </h3>

                    <p>
                        A web-based restaurant management system designed to streamline
                        daily operations, including menu management, table management,
                        order processing, customer management, billing, and business
                        reporting.
                    </p>

                    <div class="tech-tags">

                        <span class="tech-tag">
                            Laravel
                        </span>

                        <span class="tech-tag">
                            PHP
                        </span>

                        <span class="tech-tag">
                            MySQL
                        </span>

                        <span class="tech-tag">
                            JavaScript
                        </span>

                        <span class="tech-tag">
                            AJAX
                        </span>

                        <span class="tech-tag">
                            Bootstrap
                        </span>

                    </div>

                    <div class="project-image">

                        <img
                            src="{{ asset('images/truffle.png') }}"
                            alt="Restaurant Management System"
                        >

                    </div>

                </article>



                <!-- PROJECT 3 -->

                <article class="project-card">

                    <div class="project-year">
                        2026
                    </div>


                    <h3>
                        Host IT Smart
                    </h3>


                    <p>
                        A hosting and domain platform experience inspired by
                        Host IT Smart, focused on clear pricing, fast navigation,
                        promotional offers and responsive service discovery.
                    </p>


                    <div class="tech-tags">

                        <span class="tech-tag">
                            Laravel
                        </span>

                        <span class="tech-tag">
                            Blade
                        </span>

                        <span class="tech-tag">
                            Tailwind CSS
                        </span>

                        <span class="tech-tag">
                            JavaScript
                        </span>

                    </div>


                    <a
                        href="https://www.hostitsmart.com/"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="project-image hostitsmart-preview"
                        aria-label="View Host IT Smart website"
                    >

                        <img
                            src="{{ asset('images/hostitsmart-logo.png') }}"
                            alt="Host IT Smart"
                        >

                    </a>

                </article>

            </div>

        </section>



        <!-- ========================================
             ABOUT
        ========================================= -->

        <section
            class="section"
            id="about"
        >

            <div class="about-grid">


                <img
                    src="{{ asset('images/vishva_patel.jpeg') }}"
                    alt="Vishva Patel"
                    class="about-image"
                >


                <div class="about-content">

                    <span class="section-label">
                        ABOUT
                    </span>


                    <h2 class="about-title">

                        I am a

                        <span>
                            Laravel Developer
                        </span>

                        building modern
                        web applications.

                    </h2>


                    <p class="about-text">

                        I'm a Laravel Developer and Software
                        Engineer focused on building scalable
                        web applications, backend systems and
                        REST APIs.

                        <br><br>

                        My approach combines clean architecture,
                        practical problem-solving and
                        user-friendly interfaces.

                        I enjoy turning complex business
                        requirements into reliable software
                        that is easy to maintain and scale.

                    </p>


                    <div class="stats">

                        <div>

                            <div class="stat-label">
                                Years of experience
                            </div>

                            <div class="stat-number">
                                1+
                            </div>

                        </div>


                        <div>

                            <div class="stat-label">
                                Core technologies
                            </div>

                            <div class="stat-number">
                                10+
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- ========================================
             QUOTE
        ========================================= -->

        <section class="section quote-section">

            <div class="quote-card">

                <div class="quote-mark">
                    “
                </div>


                <div class="quote-text">

                    Building software that solves real
                    problems, performs reliably and creates
                    meaningful impact.

                </div>


                <p class="quote-description">

                    Good software is not just about writing
                    code.

                    It's about understanding the problem,
                    designing the right solution and
                    delivering something people can actually
                    rely on.

                </p>


                <div class="quote-author">

                    <div class="quote-line"></div>

                    Vishva Patel

                </div>

            </div>

        </section>



        <!-- ========================================
             SKILLS
        ========================================= -->

        <section
            class="section"
            id="skills"
        >

            <span class="section-label">
                TOOLS
            </span>


            <h2 class="section-title">
                Software Expertise
            </h2>


            <p class="section-subtitle">
                Building with the right tools for scalable applications
            </p>


            <div class="skills-grid">


                <div class="skill-card">

                    <h3>
                        Backend Development
                    </h3>

                    <div class="skill-list">

                        <span class="skill">PHP</span>
                        <span class="skill">Laravel</span>
                        <span class="skill">Lumen</span>
                        <span class="skill">REST API</span>
                        <span class="skill">MVC</span>
                        <span class="skill">Authentication</span>

                    </div>

                </div>



                <div class="skill-card">

                    <h3>
                        Frontend Development
                    </h3>

                    <div class="skill-list">

                        <span class="skill">HTML</span>
                        <span class="skill">CSS</span>
                        <span class="skill">JavaScript</span>
                        <span class="skill">Tailwind CSS</span>
                        <span class="skill">Blade</span>
                        <span class="skill">Axios</span>

                    </div>

                </div>



                <div class="skill-card">

                    <h3>
                        Database & Tools
                    </h3>

                    <div class="skill-list">

                        <span class="skill">MySQL</span>
                        <span class="skill">MariaDB</span>
                        <span class="skill">Git</span>
                        <span class="skill">GitHub</span>
                        <span class="skill">Bitbucket</span>
                        <span class="skill">Postman</span>

                    </div>

                </div>



                <div class="skill-card">

                    <h3>
                        Laravel Ecosystem
                    </h3>

                    <div class="skill-list">

                        <span class="skill">Eloquent</span>
                        <span class="skill">Migrations</span>
                        <span class="skill">Middleware</span>
                        <span class="skill">Services</span>
                        <span class="skill">Validation</span>
                        <span class="skill">Queues</span>

                    </div>

                </div>



                <div class="skill-card">

                    <h3>
                        Development
                    </h3>

                    <div class="skill-list">

                        <span class="skill">API Integration</span>
                        <span class="skill">Debugging</span>
                        <span class="skill">SQL</span>
                        <span class="skill">CRUD</span>
                        <span class="skill">Responsive UI</span>

                    </div>

                </div>



                <div class="skill-card">

                    <h3>
                        Workflow
                    </h3>

                    <div class="skill-list">

                        <span class="skill">Git</span>
                        <span class="skill">Branching</span>
                        <span class="skill">Code Review</span>
                        <span class="skill">Testing</span>
                        <span class="skill">Deployment</span>

                    </div>

                </div>

            </div>

        </section>



        <!-- ========================================
             CERTIFICATIONS
        ========================================= -->

        <section
            class="section"
            id="certifications"
        >

            <div class="certifications">

                <span class="section-label">
                    CERTIFICATIONS
                </span>


                <h2 class="section-title">
                    Certifications
                </h2>


                <p class="section-subtitle">
                    Continuous learning and professional development
                </p>


                <div class="cert-list">


                    <div class="cert-card">

                        <div>

                            <h3>
                                Laravel Development
                            </h3>

                            <p>
                                Add your certification provider
                            </p>

                        </div>

                        <div class="cert-year">
                            2025
                        </div>

                    </div>


                    <div class="cert-card">

                        <div>

                            <h3>
                                PHP Development
                            </h3>

                            <p>
                                Add your certification provider
                            </p>

                        </div>

                        <div class="cert-year">
                            2025
                        </div>

                    </div>


                    <div class="cert-card">

                        <div>

                            <h3>
                                Web Development
                            </h3>

                            <p>
                                Add your certification provider
                            </p>

                        </div>

                        <div class="cert-year">
                            2024
                        </div>

                    </div>

                </div>

            </div>

        </section>



        <!-- ========================================
             CONTACT
        ========================================= -->

        <section
            class="section"
            id="contact"
        >

            <div class="contact-content">

                <span class="section-label">
                    CONTACT
                </span>


                <h2>
                    Let's build something great.
                </h2>


                <p>

                    I'm open to Laravel development
                    opportunities, backend projects and
                    interesting software engineering
                    challenges.

                </p>


                <a
                    href="mailto:your-email@example.com"
                    class="contact-btn"
                >
                    Get In Touch
                </a>

            </div>

        </section>



        <!-- ========================================
             FOOTER
        ========================================= -->

        <footer class="portfolio-footer">

            <div>
                © {{ date('Y') }} Vishva Patel
            </div>

            <div>
                Laravel Developer · Software Engineer
            </div>

        </footer>

    </main>

@endsection



@push('scripts')

<script>

    /*
    |--------------------------------------------------------------------------
    | Mobile Sidebar
    |--------------------------------------------------------------------------
    */

    const mobileMenu =
        document.getElementById('mobileMenu');

    const sidebar =
        document.getElementById('sidebar');


    if (mobileMenu && sidebar) {

        mobileMenu.addEventListener('click', function () {

            sidebar.classList.toggle('mobile-open');

        });

    }



    /*
    |--------------------------------------------------------------------------
    | Close Mobile Menu
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.side-navigation a')
        .forEach(function(link) {

            link.addEventListener('click', function() {

                sidebar.classList.remove('mobile-open');

            });

        });



    /*
    |--------------------------------------------------------------------------
    | Active Sidebar Navigation
    |--------------------------------------------------------------------------
    */

    const sections =
        document.querySelectorAll('section[id]');

    const navLinks =
        document.querySelectorAll('.side-navigation a');


    window.addEventListener('scroll', function() {

        let current = '';

        sections.forEach(function(section) {

            const sectionTop =
                section.offsetTop - 180;

            if (window.scrollY >= sectionTop) {

                current =
                    section.getAttribute('id');

            }

        });


        navLinks.forEach(function(link) {

            link.classList.remove('active');

            const href =
                link.getAttribute('href');


            if (href === '#' + current) {

                link.classList.add('active');

            }

        });

    });

</script>

@endpush