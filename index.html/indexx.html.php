<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Fashion Design Portfolio</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;1,400&family=Lato:wght@300;400;700&display=swap" rel="stylesheet">

<style>
:root {
    --pastel-pink: #fde6f0;
    --accent-pink: #d81b60;  
    --gold-light: #f9e79f;
    --gold-dark: #d4af37;
    --text-dark: #333333;
    --white: #ffffff;
}

* { margin:0; padding:0; box-sizing:border-box; }
body { font-family: 'Lato', sans-serif; background-color: var(--pastel-pink); color: var(--text-dark); line-height:1.6; overflow-x:hidden; }
h1,h2,h3 { font-family: 'Playfair Display', serif; }
a { text-decoration:none; color: var(--text-dark); transition:0.3s; }

/* ✨ GOLD SPARKS ✨ */
.sparkle-container { position: fixed; top:0; left:0; width:100%; height:100vh; overflow:hidden; z-index:-1; pointer-events:none; }
.sparkle { position:absolute; width:5px; height:5px; background: radial-gradient(circle, var(--gold-light) 0%, var(--gold-dark) 70%); border-radius:50%; opacity:0.8; box-shadow:0 0 10px var(--gold-light); }

/* HEADER */
header { position:fixed; top:0; width:100%; padding:20px 50px; display:flex; justify-content:space-between; align-items:center; background-color: rgba(255,255,255,0.85); backdrop-filter: blur(6px); z-index:1000; box-shadow:0 2px 15px rgba(0,0,0,0.05); }
.brand-name { font-size:1.5rem; font-weight:700; }
nav ul { display:flex; list-style:none; gap:30px; }
nav a:hover { color: var(--accent-pink); }

/* HERO */
.hero { height:100vh; display:flex; align-items:center; justify-content:center; text-align:center; padding:0 20px; }
.hero h1 { font-size:4rem; margin-bottom:20px; }
.hero span { color: var(--accent-pink); font-style: italic; }
.btn { padding:12px 30px; background-color: var(--accent-pink); color:white; border-radius:30px; border:1px solid var(--accent-pink); }
.btn:hover { background:transparent; color: var(--accent-pink); }
.section { padding:80px 50px; }

/* ABOUT */
.about-grid { display:grid; grid-template-columns:1fr 1fr; gap:50px; align-items:center; max-width:1200px; margin:0 auto; }
.large-profile { width:250px; height:250px; border-radius:50%; display:block; margin:0 auto; border:6px solid var(--gold-dark); box-shadow:0 0 25px rgba(212,175,55,0.6); transition:all 0.5s ease; }
.large-profile:hover { box-shadow:0 0 40px rgba(212,175,55,0.9), 0 0 60px rgba(249,231,159,0.6); }

/* SKILLS */
.skills-section { background-color:#fbd3e9; text-align:center; }
.skills-container { display:flex; flex-wrap:wrap; justify-content:center; gap:20px; margin-top:40px; }
.skill-tag { background-color:white; padding:10px 25px; border-left:3px solid var(--gold-dark); font-family: 'Playfair Display', serif; }

/* PORTFOLIO */
.portfolio-header { text-align:center; margin-bottom:50px; }
.gallery { display:grid; grid-template-columns:repeat(auto-fit, minmax(300px,1fr)); gap:20px; max-width:1200px; margin:0 auto; }
.gallery-item { position:relative; height:400px; overflow:hidden; border-radius:12px; padding:4px; background: linear-gradient(45deg, var(--gold-light), var(--gold-dark), var(--gold-light)); box-shadow:0 0 15px rgba(212,175,55,0.4); transition: all 0.4s ease; }
.gallery-item img { width:100%; height:100%; object-fit:cover; border-radius:10px; transition:0.5s; }
.gallery-item:hover img { transform: scale(1.08); }
.gallery-overlay { position:absolute; bottom:0; width:100%; padding:20px; background: rgba(255,255,255,0.9); transform:translateY(100%); transition:0.3s; }
.gallery-item:hover .gallery-overlay { transform:translateY(0); }

/* CONTACT */
.contact { text-align:center; background-color:#2c2c2c; color:white; }
.contact a { color:var(--gold-light); display:inline-block; margin-top:20px; }

@media (max-width:768px){
    .about-grid { grid-template-columns:1fr; }
    nav{ display:none; }
    .hero h1{ font-size:2.5rem; }
}
</style>
</head>
<body>

<!-- ✨ GOLD SPARKLES -->
<div class="sparkle-container"></div>

<header>
    <div class="brand-name">𝐊𝐀𝐈'𝐒 𝐏𝐎𝐑𝐓𝐅𝐎𝐋𝐈𝐎</div>
    <nav>
        <ul>
            <li><a href="#home">Home</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#skills">Skills</a></li>
            <li><a href="#portfolio">Finish Projects</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>
    </nav>
</header>

<section id="home" class="hero">
    <div>
        <p>EST. 2024</p>
        <h1>Contemporary <br><span>Content Designer</span></h1>
        <p>Building Identities. Moving Stories.</p>
        <a href="#contact" class="btn">View Lookbook</a>
    </div>
</section>

<section id="about" class="section">
    <div class="about-grid">
        <img src="image/mekayy.png" class="large-profile">
        <div>
            <h2>Process & Purpose</h2>
            <p>I serve as the creative engine for brands that need more than just assets. I design core visual identity and direct short-form video that performs.</p>
        </div>
    </div>
</section>

<section id="skills" class="section skills-section">
    <h2>Her Skills</h2>
    <div class="skills-container">
        <div class="skill-tag">Motion Branding</div>
        <div class="skill-tag">Narrative Pacing & Sound Design</div>
        <div class="skill-tag">AI Co-creation</div>
        <div class="skill-tag">Logo & Brand Design</div>
        <div class="skill-tag">Reels / Short-Film Video</div>
    </div>
</section>

<section id="portfolio" class="section">
    <div class="portfolio-header">
        <h2>Her Latest Projects</h2>
        <p>2024–2026</p>
    </div>
    <div class="gallery">
        <div class="gallery-item">
            <img src="image/BOTANTE - POSTER.png" alt="BOTANTE Poster">
            <div class="gallery-overlay"><h3>BOTANTE</h3><p>Short Film</p></div>
        </div>
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80" alt="Corporate Chic">
            <div class="gallery-overlay"><h3>Corporate Chic</h3><p>Tailored Blazer Set</p></div>
        </div>
        <div class="gallery-item">
            <img src="https://images.unsplash.com/photo-1585487000160-6ebcfceb0d03?auto=format&fit=crop&w=800&q=80" alt="Summer Breeze">
            <div class="gallery-overlay"><h3>Summer Breeze</h3><p>Linen Collection</p></div>
        </div>
    </div>
</section>

<section id="contact" class="section contact">
    <h2>Let's Create Together</h2>
    <p>Open for collaborations and freelance projects.</p>
    <a href="mailto:email@example.com">mechailasoqt@yahoo.com</a>
</section>

<script>
// 💫 Create Gold Sparks dynamically
const sparkleContainer = document.querySelector('.sparkle-container');
for(let i=0; i<40; i++){
    const spark = document.createElement('div');
    spark.classList.add('sparkle');
    sparkle.style.left = Math.random()*100 + '%';
    sparkle.style.top = Math.random()*100 + '%';
    spark.style.width = spark.style.height = (Math.random()*5 + 3)+'px';
    spark.style.animationDuration = (Math.random()*10 + 10)+'s';
    sparkleContainer.appendChild(spark);
}

// 💫 Pulsating glow effect for gallery images
const galleryItems = document.querySelectorAll('.gallery-item img');
galleryItems.forEach(img => {
    let glow = 0;
    setInterval(()=>{
        glow = glow === 0 ? 1 : 0;
        img.style.boxShadow = glow 
            ? '0 0 25px rgba(212,175,55,0.8),0 0 50px rgba(249,231,159,0.6)'
            : '0 0 15px rgba(212,175,55,0.4)';
    }, 1000 + Math.random()*500);
});
</script>

</body>
</html>