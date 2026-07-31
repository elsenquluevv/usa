<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Global Certification Center | Elite Authority</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy: #0A1128;
            --blue: #0056B3;
            --red: #E63946;
            --white: #ffffff;
            --gray: #F8F9FA;
            --text-muted: #6B7280;
            --border: rgba(0, 0, 0, 0.08);
            --transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: var(--white); 
            color: var(--navy); 
            line-height: 1.6;
            overflow-x: hidden;
        }

        /* --- Navigation & Hamburger --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; background: var(--white);
            position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid var(--border);
        }
        .logo { font-weight: 800; font-size: 24px; text-decoration: none; color: var(--navy); letter-spacing: -1px; }
        .logo span { color: var(--red); }

        .nav-links { display: flex; gap: 30px; list-style: none; align-items: center; }
        .nav-links a { text-decoration: none; color: var(--navy); font-weight: 700; font-size: 14px; transition: var(--transition); }
        .nav-links a:hover { color: var(--blue); }

        .btn-quote { 
            background: var(--blue); color: white !important; 
            padding: 12px 25px; border-radius: 50px; 
            display: flex; align-items: center; gap: 8px;
        }

        #menu-toggle { display: none; }
        .hamburger { display: none; cursor: pointer; flex-direction: column; gap: 5px; }
        .hamburger span { width: 25px; height: 3px; background: var(--navy); border-radius: 10px; transition: 0.3s; }

        /* --- Hero Section --- */
        .hero {
            display: grid; grid-template-columns: 1fr 1fr;
            padding: 100px 8%; gap: 60px; align-items: center;
        }
        .hero h1 { font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 800; line-height: 1.1; margin-bottom: 25px; }
        .hero p { font-size: 1.1rem; color: var(--text-muted); margin-bottom: 35px; max-width: 500px; }
        
        .hero-btns { display: flex; gap: 15px; }
        .btn { padding: 18px 35px; font-weight: 700; border-radius: 4px; border: none; cursor: pointer; transition: var(--transition); text-decoration: none; display: inline-block; }
        .btn-blue { background: var(--blue); color: white; }
        .btn-outline { background: transparent; border: 2px solid var(--navy); color: var(--navy); }
        .btn:hover { transform: translateY(-5px); box-shadow: 0 10px 20px rgba(0,0,0,0.1); }

        /* --- Services / Sectors (Steps Style) --- */
        .section-padding { padding: 100px 8%; background: var(--gray); }
        .section-header { text-align: center; margin-bottom: 60px; }
        .section-header h2 { font-size: 2.5rem; font-weight: 800; }

        .grid-steps { display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; }
        .step-card { 
            background: white; padding: 50px 40px; border-radius: 10px; 
            text-align: center; position: relative; border: 1px solid var(--border);
            transition: var(--transition);
        }
        .step-card:hover { transform: translateY(-10px); box-shadow: 0 30px 60px rgba(0,0,0,0.05); }
        .step-num { 
            width: 40px; height: 40px; background: var(--blue); color: white; 
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px; font-weight: 800;
        }
        .step-card h3 { font-size: 1.5rem; margin-bottom: 15px; }
        .step-card p { color: var(--text-muted); font-size: 14px; }

        /* --- Featured Project (IDEO Style) --- */
        .featured-project { padding: 100px 8%; display: flex; gap: 60px; align-items: center; }
        .project-img { flex: 1; position: relative; }
        .project-img img { width: 100%; border-radius: 4px; box-shadow: 20px 20px 0 var(--blue); }
        .project-text { flex: 1; }
        .project-text h2 { font-size: 3rem; margin-bottom: 20px; font-weight: 800; }

        /* --- Newsletter (Dark Blue) --- */
        .newsletter {
            background: var(--navy); color: white; padding: 60px 8%;
            display: flex; justify-content: space-between; align-items: center; border-radius: 4px;
            margin: 0 8% 100px;
        }
        .newsletter h3 { font-size: 24px; font-weight: 700; }
        .input-group { display: flex; gap: 10px; }
        .input-group input { padding: 15px 20px; width: 350px; border-radius: 4px; border: none; }
        .input-group button { background: var(--blue); color: white; padding: 15px 30px; border: none; font-weight: 700; border-radius: 4px; cursor: pointer; }

        /* --- Footer (Solvior Dark) --- */
        footer { background: var(--navy); color: white; padding: 100px 8% 50px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1.5fr; gap: 50px; }
        .footer-col h4 { font-size: 12px; text-transform: uppercase; letter-spacing: 2px; color: var(--blue); margin-bottom: 30px; }
        .footer-col ul { list-style: none; }
        .footer-col li { margin-bottom: 15px; opacity: 0.6; font-size: 14px; transition: 0.3s; cursor: pointer; }
        .footer-col li:hover { opacity: 1; color: var(--blue); padding-left: 5px; }

        /* --- Mobile Responsive --- */
        @media (max-width: 1024px) {
            .hero, .grid-steps, .featured-project, .footer-grid { grid-template-columns: 1fr; }
            .newsletter { flex-direction: column; gap: 30px; text-align: center; margin: 0 5% 60px; }
            .input-group { flex-direction: column; width: 100%; }
            .input-group input { width: 100%; }
            .nav-links { display: none; }
            .hamburger { display: flex; }
            .hero { text-align: center; }
            .hero-btns { justify-content: center; }
            .project-img { order: -1; }
        }
    </style>
</head>
<body>

    <nav>
        <a href="#" class="logo">SİTE<span>LOGO</span></a>
        
        <input type="checkbox" id="menu-toggle">
        <label for="menu-toggle" class="hamburger">
            <span></span>
            <span></span>
            <span></span>
        </label>

        <ul class="nav-links">
            <li><a href="#">Home</a></li>
            <li><a href="#">Services</a></li>
            <li><a href="#">Portfolio</a></li>
            <li><a href="#">Blog</a></li>
            <li><a href="#" class="btn-quote">Get a Quote <i class="fas fa-arrow-right"></i></a></li>
        </ul>
    </nav>

    <main>
        <section class="hero-slider" style="position: relative; min-height: 750px; background: #ffffff; display: flex; align-items: center; padding: 80px 8% 120px; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif;">
    
    <div style="position: absolute; top: 0; right: 0; width: 45%; height: 100%; background: url('h2-hero-shapes.png') no-repeat right top; background-size: contain; opacity: 0.3; z-index: 1;"></div>

    <div class="container" style="width: 100%; max-width: 1400px; margin: 0 auto; display: flex; align-items: center; justify-content: space-between; z-index: 5; position: relative; gap: 40px; flex-wrap: wrap;">
        
        <div class="hero-text" style="flex: 1.2; min-width: 450px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: #f8f9fa; padding: 10px 22px; border-radius: 50px; margin-bottom: 30px; border: 1px solid rgba(0,0,0,0.03);">
               
            </div>

            <h1 style="font-size: clamp(3rem, 5.5vw, 6rem); font-weight: 800; color: #0A1128; line-height: 1.05; margin-bottom: 30px; letter-spacing: -3px;">
                Steering Your <br>
                <span style="position: relative; display: inline-block; padding: 0 10px; margin: 0 -10px;">
                    Business
                    <div style="position: absolute; inset: 0; border: 1px solid #0A1128; opacity: 0.2; pointer-events: none;"></div>
                    <div style="position: absolute; top: -3px; left: -3px; width: 6px; height: 6px; background: #0A1128;"></div>
                    <div style="position: absolute; top: -3px; right: -3px; width: 6px; height: 6px; background: #0A1128;"></div>
                    <div style="position: absolute; bottom: -3px; left: -3px; width: 6px; height: 6px; background: #0A1128;"></div>
                    <div style="position: absolute; bottom: -3px; right: -3px; width: 6px; height: 6px; background: #0A1128;"></div>
                </span> <br>
                Toward Success
            </h1>

            <p style="font-size: 1.15rem; color: #6B7280; max-width: 520px; line-height: 1.7; margin-bottom: 45px; font-weight: 400;">
                We provide dependable and tailored consulting services that help your business navigate challenges and seize new opportunities.
            </p>

            <div style="display: flex; align-items: center; gap: 35px; flex-wrap: wrap;">
                <a href="#" style="background: #0A1128; color: white; padding: 22px 48px; border-radius: 50px; font-weight: 800; text-decoration: none; display: flex; align-items: center; gap: 15px; transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1); box-shadow: 0 15px 30px rgba(10,17,40,0.15);">
                    Get Started 
                    <span style="background: white; color: #0A1128; width: 26px; height: 26px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 11px;">
                        <i class="fas fa-arrow-right" style="transform: rotate(-45deg);"></i>
                    </span>
                </a>
                
                <div style="display: flex; align-items: center; gap: 15px;">
                    <div style="width: 55px; height: 55px; border-radius: 50%; background: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #0056B3; font-size: 18px; border: 1px solid rgba(0,0,0,0.03);">
                        <i class="fas fa-phone-alt"></i>
                    </div>
                    <div>
                        <p style="font-size: 12px; color: #6B7280; margin: 0; font-weight: 600; text-transform: uppercase; letter-spacing: 1px;">Need help?</p>
                        <p style="font-size: 18px; font-weight: 800; color: #0A1128; margin: 0;">(307) 555-0133</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="hero-visual" style="flex: 1; position: relative; min-width: 500px; height: 620px;">
            <div style="position: absolute; top: 0; right: 0; width: 92%; height: 82%; border-radius: 24px; overflow: hidden; box-shadow: 0 40px 80px rgba(0,0,0,0.08);">
                <img src="https://images.unsplash.com/photo-1556761175-b413da4baf72?auto=format&fit=crop&w=1000&q=80" style="width: 100%; height: 100%; object-fit: cover;">
            </div>

            <div style="position: absolute; bottom: 0; left: 0; display: flex; gap: 12px; z-index: 10; padding-left: 5%;">
                <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=300&q=80" style="width: 140px; height: 175px; border-radius: 16px; border: 6px solid white; object-fit: cover; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                <img src="https://images.unsplash.com/photo-1542744173-8e7e53415bb0?auto=format&fit=crop&w=300&q=80" style="width: 140px; height: 175px; border-radius: 16px; border: 6px solid white; object-fit: cover; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
                <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=300&q=80" style="width: 140px; height: 175px; border-radius: 16px; border: 6px solid white; object-fit: cover; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
            </div>
        </div>
    </div>

    <style>
        /* Düymə üzərinə gələndə animasiya */
        .hero-text a:hover {
            transform: translateY(-5px);
            background: #0056B3 !important;
            box-shadow: 0 20px 40px rgba(0,86,179,0.2) !important;
        }
        
        @media (max-width: 1024px) {
            .hero-slider { padding: 60px 5%; min-height: auto; }
            .container { flex-direction: column; text-align: center; }
            .hero-text { min-width: 100%; order: 2; margin-top: 40px; }
            .hero-visual { min-width: 100%; height: 450px; order: 1; }
            .hero-text h1 { font-size: 2.8rem !important; }
            .hero-text p { margin: 0 auto 30px; }
            .hero-text div { justify-content: center; }
            .hero-visual div:last-child { justify-content: center; padding: 0; width: 100%; }
            .hero-visual img[style*="width: 140px"] { width: 100px; height: 130px; }
        }
    </style>
</section>

      <section class="section-padding" style="padding: 100px 8%; background-color: #f9f9f9; text-align: center;">
    
    <div class="section-header" style="margin-bottom: 80px;">
        <span style="color: #0056B3; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">[ Working Process ]</span>
        <h2 style="font-size: 3rem; font-weight: 800; color: #0A1128; margin-top: 10px;">Three steps transform <br>your business</h2>
    </div>

    <div class="grid-steps" style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 40px;">
        
        <div class="step-card" style="background: white; padding: 60px 40px; border-radius: 10px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: 0.3s;">
            <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%) rotate(90deg); font-size: 40px; font-weight: 900; color: #f0f0f0; letter-spacing: 5px; pointer-events: none;">STEPS.</div>
            
            <div style="position: relative; width: 180px; height: 180px; margin: 0 auto 30px;">
                <div style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; border: 15px solid #edf5ff;">
                    <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?auto=format&fit=crop&w=400&q=80" alt="Diagnosis" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="step-num" style="position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 45px; height: 45px; background: #0056B3; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 4px solid white; font-size: 14px;">01.</div>
            </div>

            <h3 style="font-size: 1.5rem; font-weight: 800; color: #0A1128; margin-bottom: 15px;">SMM Certification</h3>
            <p style="font-size: 15px; color: #6B7280; line-height: 1.6;">Professional accreditation for digital strategy and social media management based on global standards.</p>
        </div>

        <div class="step-card" style="background: white; padding: 60px 40px; border-radius: 10px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: 0.3s;">
            <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%) rotate(90deg); font-size: 40px; font-weight: 900; color: #f0f0f0; letter-spacing: 5px; pointer-events: none;">STEPS.</div>
            
            <div style="position: relative; width: 180px; height: 180px; margin: 0 auto 30px;">
                <div style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; border: 15px solid #edf5ff;">
                    <img src="https://images.unsplash.com/photo-1517245386807-bb43f82c33c4?auto=format&fit=crop&w=400&q=80" alt="Planning" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="step-num" style="position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 45px; height: 45px; background: #0056B3; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 4px solid white; font-size: 14px;">02.</div>
            </div>

            <h3 style="font-size: 1.5rem; font-weight: 800; color: #0A1128; margin-bottom: 15px;">IT Management</h3>
            <p style="font-size: 15px; color: #6B7280; line-height: 1.6;">Advanced system infrastructure and cybersecurity validation for modern tech organizations.</p>
        </div>

        <div class="step-card" style="background: white; padding: 60px 40px; border-radius: 10px; position: relative; box-shadow: 0 10px 30px rgba(0,0,0,0.03); transition: 0.3s;">
            <div style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%) rotate(90deg); font-size: 40px; font-weight: 900; color: #f0f0f0; letter-spacing: 5px; pointer-events: none;">STEPS.</div>
            
            <div style="position: relative; width: 180px; height: 180px; margin: 0 auto 30px;">
                <div style="width: 100%; height: 100%; border-radius: 50%; overflow: hidden; border: 15px solid #edf5ff;">
                    <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?auto=format&fit=crop&w=400&q=80" alt="Support" style="width: 100%; height: 100%; object-fit: cover;">
                </div>
                <div class="step-num" style="position: absolute; bottom: 0; left: 50%; transform: translateX(-50%); width: 45px; height: 45px; background: #0056B3; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; border: 4px solid white; font-size: 14px;">03.</div>
            </div>

            <h3 style="font-size: 1.5rem; font-weight: 800; color: #0A1128; margin-bottom: 15px;">HR Leadership</h3>
            <p style="font-size: 15px; color: #6B7280; line-height: 1.6;">Accrediting human resource specialists with the tools needed for international team management.</p>
        </div>

    </div>
</section>

        <section class="featured-project" style="padding: 100px 8%; background: #ffffff; display: flex; align-items: flex-start; gap: 50px; flex-wrap: wrap;">
    
    <div class="project-img-wrapper" style="flex: 1; min-width: 500px; position: relative; height: 500px;">
        <img src="https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=800&q=80" 
             alt="Team Meeting" 
             style="width: 80%; height: 400px; object-fit: cover; border-radius: 4px; display: block;">
        
        <div style="position: absolute; bottom: 0; right: 0; width: 55%; height: 300px; border-radius: 4px; overflow: hidden; box-shadow: 0 20px 40px rgba(0,0,0,0.1);">
            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=600&q=80" 
                 style="width: 100%; height: 100%; object-fit: cover;">
            <div style="position: absolute; bottom: 20px; left: 20px; color: white; z-index: 5;">
                <h2 style="font-size: 42px; font-weight: 800; margin: 0;">8.5x</h2>
                <p style="font-size: 13px; opacity: 0.9; text-transform: uppercase; letter-spacing: 1px;">Faster growth</p>
            </div>
            <div style="position: absolute; bottom: 25px; right: 20px; opacity: 0.5;">
                <i class="fas fa-chart-bar" style="font-size: 30px; color: white;"></i>
            </div>
            <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);"></div>
        </div>
    </div>

    <div class="project-text" style="flex: 1; min-width: 400px;">
        <span style="color: #0056B3; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px; display: block; margin-bottom: 15px;">
            [ ABOUT OUR COMPANY ]
        </span>
        <h2 style="font-size: 3rem; font-weight: 800; color: #0A1128; line-height: 1.1; margin-bottom: 30px; letter-spacing: -2px;">
            Building new businesses through our strategic & expert guidance
        </h2>
        <p style="font-size: 16px; color: #6B7280; line-height: 1.7; margin-bottom: 40px;">
            Our mission is to empower businesses of all sizes to thrive in an ever-changing marketplace. In today's dynamic business environment, the key to success lies in our mission to empower.
        </p>

        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 50px; border-top: 1px solid #eee; padding-top: 30px;">
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Expertise and experience
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Expertise and experience
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Client Centric approach
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Client Centric approach
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Commitment excellences
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-size: 15px; font-weight: 600; color: #0A1128;">
                <i class="fas fa-check" style="color: #0056B3;"></i> Commitment excellences
            </div>
        </div>

        <div style="display: flex; align-items: center; gap: 30px;">
            <a href="#" style="background: #0A1128; color: white; padding: 18px 40px; border-radius: 50px; font-weight: 700; text-decoration: none; display: flex; align-items: center; gap: 12px;">
                <i class="fas fa-arrow-right" style="background: #0056B3; color: white; width: 24px; height: 24px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px;"></i>
                Know more
            </a>
            
            <div style="display: flex; align-items: center;">
                <img src="https://i.pravatar.cc/100?u=1" style="width: 45px; height: 45px; border-radius: 50%; border: 3px solid white; margin-right: -15px;">
                <img src="https://i.pravatar.cc/100?u=2" style="width: 45px; height: 45px; border-radius: 50%; border: 3px solid white; margin-right: -15px;">
                <img src="https://i.pravatar.cc/100?u=3" style="width: 45px; height: 45px; border-radius: 50%; border: 3px solid white; margin-right: -15px;">
                <div style="width: 45px; height: 45px; border-radius: 50%; background: #0056B3; color: white; display: flex; align-items: center; justify-content: center; border: 3px solid white; font-weight: 800; font-size: 12px;">+</div>
            </div>
        </div>
    </div>

</section>
<section class="how-it-works" style="padding: 120px 8%; background: #fcfcfd; display: flex; align-items: center; gap: 80px; flex-wrap: wrap;">
    
    <div class="works-visual" style="flex: 1; position: relative; min-width: 450px;">
        <div style="position: absolute; bottom: 0; left: 0; width: 100%; height: 70%; background: #007bff; border-radius: 40% 60% 70% 30% / 40% 50% 60% 70%; z-index: 1;"></div>
        
        <img src="https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=800&q=80" 
             alt="Professional" 
             style="width: 100%; position: relative; z-index: 2; display: block; filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1));">
        
        <div style="position: absolute; bottom: 40px; right: 40px; width: 120px; height: 120px; background: #0A1128; border-radius: 50%; display: flex; align-items: center; justify-content: center; z-index: 3; border: 8px solid rgba(255,255,255,0.1);">
            <div style="text-align: center; color: white;">
                <i class="fas fa-shield-alt" style="font-size: 24px; color: #007bff; margin-bottom: 5px;"></i>
                <p style="font-size: 9px; font-weight: 800; text-transform: uppercase; letter-spacing: 1px;">Award Winning Agency</p>
                <p style="font-size: 8px; opacity: 0.6;">SINCE 2019</p>
            </div>
        </div>
    </div>

    <div class="works-content" style="flex: 1.2; min-width: 450px;">
        <span style="color: #007bff; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px; display: block; margin-bottom: 20px;">
            [ HOW IT'S WORK ]
        </span>
        <h2 style="font-size: 3.5rem; font-weight: 800; color: #0A1128; line-height: 1.1; margin-bottom: 30px; letter-spacing: -2px;">
            Three steps transform <br>for our business
        </h2>
        
        <a href="#" style="background: #0A1128; color: white; padding: 15px 35px; border-radius: 50px; font-weight: 700; text-decoration: none; display: inline-flex; align-items: center; gap: 10px; margin-bottom: 60px;">
            <i class="fas fa-arrow-right" style="background: #007bff; color: white; width: 20px; height: 20px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 10px;"></i>
            Know more
        </a>

        <div class="steps-container" style="position: relative; padding-left: 80px;">
            <div style="position: absolute; left: 35px; top: 30px; bottom: 30px; width: 2px; background: #eee;"></div>

            <div class="step-item" style="position: relative; margin-bottom: 40px; background: white; padding: 30px 40px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.02);">
                <div style="position: absolute; left: -80px; top: 50%; transform: translateY(-50%); width: 70px; height: 70px; background: #007bff; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; border: 8px solid white; box-shadow: 0 5px 15px rgba(0,123,255,0.2); z-index: 2;">01</div>
                <h3 style="font-size: 20px; font-weight: 800; color: #0A1128; margin-bottom: 10px;">Diagnose & discover</h3>
                <p style="font-size: 14px; color: #6B7280; line-height: 1.6; margin-bottom: 10px;">We dive deep into your business uncovering strengths, bottlenecks, and hidden opportunities through workshops.</p>
                <a href="#" style="font-size: 13px; color: #0A1128; font-weight: 700; text-decoration: none;">Book discovery call <i class="fas fa-chevron-right" style="font-size: 10px; margin-left: 5px;"></i></a>
            </div>

            <div class="step-item" style="position: relative; margin-bottom: 40px; background: white; padding: 30px 40px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); opacity: 0.9;">
                <div style="position: absolute; left: -80px; top: 50%; transform: translateY(-50%); width: 70px; height: 70px; background: #f0f4f8; color: #0A1128; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; border: 8px solid white; z-index: 2;">02</div>
                <h3 style="font-size: 20px; font-weight: 800; color: #0A1128; margin-bottom: 10px;">Strategize & design</h3>
                <p style="font-size: 14px; color: #6B7280; line-height: 1.6; margin-bottom: 10px;">Clear picture of where you are, we build a tailored strategy aligned with your goals—whether it's scaling.</p>
                <a href="#" style="font-size: 13px; color: #0A1128; font-weight: 700; text-decoration: none;">Explore map <i class="fas fa-chevron-right" style="font-size: 10px; margin-left: 5px;"></i></a>
            </div>

            <div class="step-item" style="position: relative; background: white; padding: 30px 40px; border-radius: 8px; box-shadow: 0 10px 30px rgba(0,0,0,0.02); opacity: 0.9;">
                <div style="position: absolute; left: -80px; top: 50%; transform: translateY(-50%); width: 70px; height: 70px; background: #f0f4f8; color: #0A1128; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 18px; border: 8px solid white; z-index: 2;">03</div>
                <h3 style="font-size: 20px; font-weight: 800; color: #0A1128; margin-bottom: 10px;">Execute & Elevate</h3>
                <p style="font-size: 14px; color: #6B7280; line-height: 1.6; margin-bottom: 10px;">Roll up our sleeves and work side-by-side with your team to implement the strategy. From hands-on support.</p>
                <a href="#" style="font-size: 13px; color: #0A1128; font-weight: 700; text-decoration: none;">Book consultation <i class="fas fa-chevron-right" style="font-size: 10px; margin-left: 5px;"></i></a>
            </div>
        </div>
    </div>
</section>
<section class="faq-section" style="padding: 120px 8%; background: #ffffff; display: flex; gap: 40px; align-items: stretch; flex-wrap: wrap;">
    
    <div class="faq-questions" style="flex: 1.5; min-width: 450px;">
        <div style="margin-bottom: 50px;">
            <span style="color: #007bff; font-weight: 700; text-transform: uppercase; letter-spacing: 2px; font-size: 13px;">[ FAQ ]</span>
            <h2 style="font-size: 2.5rem; font-weight: 800; color: #0A1128; margin-top: 10px;">Common questions & answers</h2>
        </div>

        <div style="border-bottom: 1px solid #eee; padding: 25px 0; cursor: pointer;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4 style="font-size: 18px; font-weight: 700; color: #0A1128;">01. How do consultants add value to a business?</h4>
                <div style="width: 35px; height: 35px; border-radius: 50%; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus" style="font-size: 12px; color: #0A1128;"></i>
                </div>
            </div>
        </div>

        <div style="background: #f0f7ff; padding: 30px; border-radius: 8px; margin: 20px 0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h4 style="font-size: 18px; font-weight: 700; color: #007bff;">02. How do I know if my business needs a consultant?</h4>
                <div style="width: 35px; height: 35px; border-radius: 50%; background: #007bff; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-minus" style="font-size: 12px; color: white;"></i>
                </div>
            </div>
            <p style="font-size: 15px; color: #6B7280; line-height: 1.7;">
                You might need a consultant if you're facing specific challenges, such as stagnating our growth, operational inefficiencies, strategic issues, or if you lack expertise in certain areas. Consultants can also help if you need an objective perspective on your business businesses ever changing marketplace.
            </p>
        </div>

        <div style="border-bottom: 1px solid #eee; padding: 25px 0; cursor: pointer;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4 style="font-size: 18px; font-weight: 700; color: #0A1128;">03. How do business consultants charge for their services?</h4>
                <div style="width: 35px; height: 35px; border-radius: 50%; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus" style="font-size: 12px; color: #0A1128;"></i>
                </div>
            </div>
        </div>

        <div style="border-bottom: 1px solid #eee; padding: 25px 0; cursor: pointer;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4 style="font-size: 18px; font-weight: 700; color: #0A1128;">04. Can a business consultant guarantee results?</h4>
                <div style="width: 35px; height: 35px; border-radius: 50%; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus" style="font-size: 12px; color: #0A1128;"></i>
                </div>
            </div>
        </div>

        <div style="padding: 25px 0; cursor: pointer;">
            <div style="display: flex; justify-content: space-between; align-items: center;">
                <h4 style="font-size: 18px; font-weight: 700; color: #0A1128;">05. How can I measure the success of a consulting engagement?</h4>
                <div style="width: 35px; height: 35px; border-radius: 50%; border: 1px solid #eee; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-plus" style="font-size: 12px; color: #0A1128;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="faq-visual" style="flex: 1; min-width: 350px; position: relative; border-radius: 8px; overflow: hidden;">
        <img src="https://images.unsplash.com/photo-1573497019940-1c28c88b4f3e?auto=format&fit=crop&w=800&q=80" 
             style="width: 100%; height: 100%; object-fit: cover; display: block;">
        
        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(to bottom, rgba(10, 17, 40, 0.8), rgba(10, 17, 40, 0.4));"></div>
        
        <div style="position: absolute; top: 40px; left: 40px; right: 40px;">
            <h2 style="color: white; font-size: 40px; font-weight: 800; line-height: 1.2;">Questions and answers...</h2>
        </div>
        
        <div style="position: absolute; bottom: 40px; right: 40px; width: 60px; height: 60px; background: #007bff; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; box-shadow: 0 10px 20px rgba(0,0,0,0.2);">
            <i class="fas fa-question" style="font-size: 24px;"></i>
        </div>
    </div>

</section>
    </main>

   <footer style="font-family: 'Plus Jakarta Sans', sans-serif;">
    
    <div style="background: #007bff; color: white; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding: 30px 8%; gap: 20px;">
        <div style="display: flex; gap: 40px; flex-wrap: wrap;">
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                <i class="fas fa-phone-alt"></i> 1-888-452-1505
            </div>
            <div style="display: flex; align-items: center; gap: 10px; font-weight: 600;">
                <i class="fas fa-envelope"></i> support@globalcert.com
            </div>
        </div>
        <div style="display: flex; align-items: center; gap: 10px; font-weight: 600; background: rgba(0,0,0,0.1); padding: 10px 20px; border-radius: 4px;">
            <i class="far fa-clock"></i> Mon - Friday from 9:00 - 18:00
        </div>
    </div>

    <div style="background: #0A1128; color: white; padding: 100px 8% 50px;">
        <div style="display: grid; grid-template-columns: 1.5fr 1fr 1fr 1.5fr; gap: 60px;">
            
            <div>
                <a href="#" style="color: white; font-size: 32px; font-weight: 800; text-decoration: none; display: block; margin-bottom: 25px;">
                    GLOBAL<span style="color: #007bff;">CERT</span>
                </a>
                <p style="opacity: 0.6; font-size: 14px; line-height: 1.8; margin-bottom: 30px;">
                    UK GLOBAL CERTIFICATION CENTER LTD. Providing elite accreditation and professional standards for the global workforce. Registered in England & Wales.
                </p>
                <h5 style="text-transform: uppercase; font-size: 14px; letter-spacing: 1px; margin-bottom: 20px;">Follow Us:</h5>
                <div style="display: flex; gap: 15px;">
                    <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s;"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s;"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s;"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="width: 40px; height: 40px; border-radius: 50%; background: rgba(255,255,255,0.05); display: flex; align-items: center; justify-content: center; color: white; text-decoration: none; transition: 0.3s;"><i class="fab fa-linkedin-in"></i></a>
                </div>
            </div>

            <div>
                <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 30px;">Resources</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Contact us</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Privacy policy</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Recognitions</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Careers <span style="background: #007bff; font-size: 10px; padding: 2px 6px; border-radius: 10px; margin-left: 5px;">NEW</span></a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Blog</a></li>
                </ul>
            </div>

            <div>
                <h4 style="font-size: 18px; font-weight: 700; margin-bottom: 30px;">Services</h4>
                <ul style="list-style: none; padding: 0;">
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Strategic planning</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Market research</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Business process</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">Change management</a></li>
                    <li style="margin-bottom: 15px;"><a href="#" style="color: white; opacity: 0.6; text-decoration: none; font-size: 14px;">IT consulting</a></li>
                </ul>
            </div>

            <div style="background: rgba(255,255,255,0.03); padding: 40px; border-radius: 8px; border: 1px solid rgba(255,255,255,0.05);">
                <h4 style="font-size: 22px; font-weight: 700; margin-bottom: 20px;">Subscribe to our newsletter</h4>
                <div style="position: relative; margin-top: 30px;">
                    <input type="email" placeholder="Enter email" style="width: 100%; background: #151d35; border: none; padding: 20px; border-radius: 4px; color: white; outline: none;">
                    <button style="position: absolute; right: 10px; top: 50%; transform: translateY(-50%); background: #007bff; border: none; width: 45px; height: 45px; border-radius: 4px; color: white; cursor: pointer;">
                        <i class="fas fa-paper-plane"></i>
                    </button>
                </div>
            </div>
        </div>

        <div style="margin-top: 80px; padding-top: 40px; border-top: 1px solid rgba(255,255,255,0.05); display: flex; justify-content: space-between; align-items: center; font-size: 13px; opacity: 0.6;">
            <div>Trusted partner in business excellence</div>
            <div>© 2026 GLOBALCERT. All right reserved.</div>
            <div style="display: flex; gap: 20px;">
                <a href="#" style="color: white; text-decoration: none;">Policy & privacy</a>
                <a href="#" style="color: white; text-decoration: none;">Terms & conditions</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>