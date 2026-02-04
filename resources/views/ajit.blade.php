<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Your Name — Senior Engineer Portfolio</title>
  <meta name="description" content="Elegant, modern, animated Bootstrap portfolio for a Senior Engineer." />

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

  <style>
    :root{
      --bg0:#070a12;
      --bg1:#0b1020;
      --text:#eaf0ff;
      --muted:rgba(234,240,255,.72);
      --card:rgba(255,255,255,.08);
      --card2:rgba(255,255,255,.12);
      --stroke:rgba(255,255,255,.14);
      --shadow: 0 24px 80px rgba(0,0,0,.38);
      --shadow2: 0 16px 48px rgba(0,0,0,.28);
      --radius: 22px;

      --a: #0d6efd;   /* blue */
      --b: #20c997;   /* teal */
      --c: #d63384;   /* pink */
      --d: #ffd43b;   /* yellow */

      --ease: cubic-bezier(.2,.8,.2,1);
    }

    /* Base */
    html, body { height:100%; }
    body{
      font-family: ui-sans-serif, system-ui, -apple-system, Segoe UI, Roboto, "Helvetica Neue", Arial, "Noto Sans";
      background: var(--bg0);
      color: var(--text);
      overflow-x:hidden;
      scroll-behavior:smooth;
    }
    a{ color: inherit; text-decoration:none; }
    .text-muted2{ color: var(--muted) !important; }

    /* Fancy animated background */
    .bg-wrap{
      position: fixed; inset: 0; z-index: -2;
      background:
        radial-gradient(1200px 700px at 10% 10%, rgba(13,110,253,.22), transparent 60%),
        radial-gradient(900px 600px at 92% 12%, rgba(32,201,151,.18), transparent 55%),
        radial-gradient(1100px 700px at 28% 92%, rgba(214,51,132,.16), transparent 55%),
        linear-gradient(180deg, #070a12, #070a12 40%, #050611);
      overflow:hidden;
    }
    .orb{
      position:absolute;
      width: 520px; height: 520px;
      filter: blur(30px);
      opacity:.55;
      border-radius: 50%;
      background: conic-gradient(from 90deg, rgba(13,110,253,.75), rgba(32,201,151,.65), rgba(214,51,132,.65), rgba(255,212,59,.55), rgba(13,110,253,.75));
      animation: floaty 14s var(--ease) infinite;
      transform: translate3d(0,0,0);
    }
    .orb.orb-1{ left:-140px; top:-160px; animation-duration: 16s; }
    .orb.orb-2{ right:-220px; top:120px; width: 620px; height: 620px; animation-duration: 20s; opacity:.45; }
    .orb.orb-3{ left: 10%; bottom:-260px; width: 700px; height: 700px; animation-duration: 22s; opacity:.35; }

    @keyframes floaty{
      0%   { transform: translate(0px,0px) scale(1) rotate(0deg); }
      35%  { transform: translate(40px,18px) scale(1.05) rotate(20deg); }
      70%  { transform: translate(-18px,36px) scale(0.98) rotate(50deg); }
      100% { transform: translate(0px,0px) scale(1) rotate(0deg); }
    }

    /* subtle noise */
    .noise{
      position: fixed; inset:0; z-index:-1;
      pointer-events:none;
      opacity:.08;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='160' height='160'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='.7' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='160' height='160' filter='url(%23n)' opacity='.35'/%3E%3C/svg%3E");
      background-size: 220px 220px;
      mix-blend-mode: overlay;
    }

    /* Glass + hover lift */
    .glass{
      background: var(--card);
      border: 1px solid var(--stroke);
      backdrop-filter: blur(10px);
      border-radius: var(--radius);
      box-shadow: var(--shadow2);
    }
    .lift{
      transition: transform .35s var(--ease), box-shadow .35s var(--ease), border-color .35s var(--ease);
    }
    .lift:hover{
      transform: translateY(-6px);
      box-shadow: var(--shadow);
      border-color: rgba(255,255,255,.22);
    }

    /* Navbar */
    .nav-blur{
      background: rgba(7,10,18,.55) !important;
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255,255,255,.10);
    }
    .brand-dot{
      width:10px; height:10px; border-radius:50%;
      background: linear-gradient(135deg, var(--a), var(--b), var(--c));
      display:inline-block;
      box-shadow: 0 0 18px rgba(13,110,253,.35);
    }
    .nav-link{
      color: rgba(234,240,255,.78) !important;
      position: relative;
    }
    .nav-link::after{
      content:"";
      position:absolute; left:.5rem; right:.5rem; bottom:.25rem;
      height:2px; border-radius:999px;
      background: linear-gradient(90deg, rgba(13,110,253,.0), rgba(32,201,151,.85), rgba(214,51,132,.0));
      transform: scaleX(0);
      transform-origin: center;
      transition: transform .28s var(--ease);
      opacity:.8;
    }
    .nav-link:hover::after{ transform: scaleX(1); }

    /* Hero */
    .hero{
      padding-top: 110px;
      padding-bottom: 70px;
    }
    .kicker{
      letter-spacing:.12em;
      text-transform: uppercase;
      font-size:.86rem;
      color: rgba(234,240,255,.70);
    }
    .headline{
      font-weight: 800;
      letter-spacing: -0.03em;
      line-height: 1.05;
    }
    .grad{
      background: linear-gradient(90deg, rgba(13,110,253,1), rgba(32,201,151,1), rgba(214,51,132,1));
      -webkit-background-clip: text;
      background-clip: text;
      color: transparent;
    }
    .lead{
      color: rgba(234,240,255,.78);
      max-width: 60ch;
    }

    /* Buttons */
    .btn-glow{
      border: 1px solid rgba(255,255,255,.14);
      background: linear-gradient(135deg, rgba(13,110,253,.95), rgba(32,201,151,.70));
      box-shadow: 0 16px 45px rgba(13,110,253,.25);
      transition: transform .25s var(--ease), box-shadow .25s var(--ease);
    }
    .btn-glow:hover{
      transform: translateY(-2px);
      box-shadow: 0 20px 60px rgba(13,110,253,.30);
    }
    .btn-ghost{
      border: 1px solid rgba(255,255,255,.22);
      background: rgba(255,255,255,.06);
      color: rgba(234,240,255,.92);
      backdrop-filter: blur(10px);
    }
    .btn-ghost:hover{
      background: rgba(255,255,255,.10);
      border-color: rgba(255,255,255,.30);
    }

    /* Section */
    section{ padding: 70px 0; }
    .section-title{
      letter-spacing:.14em;
      text-transform: uppercase;
      font-size:.82rem;
      color: rgba(234,240,255,.70);
    }

    /* Reveal animations */
    .reveal{
      opacity: 0;
      transform: translateY(18px);
      transition: opacity .75s var(--ease), transform .75s var(--ease);
      will-change: opacity, transform;
    }
    .reveal.in{
      opacity: 1;
      transform: translateY(0);
    }

    /* Fancy border gradient */
    .edge{
      position: relative;
    }
    .edge::before{
      content:"";
      position:absolute; inset:0;
      padding: 1px;
      border-radius: var(--radius);
      background: linear-gradient(135deg,
        rgba(13,110,253,.55),
        rgba(32,201,151,.35),
        rgba(214,51,132,.35),
        rgba(255,212,59,.20)
      );
      -webkit-mask:
        linear-gradient(#000 0 0) content-box,
        linear-gradient(#000 0 0);
      -webkit-mask-composite: xor;
      mask-composite: exclude;
      pointer-events:none;
      opacity:.7;
    }

    /* Avatar ring */
    .avatar-wrap{
      width: 96px; height: 96px;
      border-radius: 50%;
      padding: 3px;
      background: conic-gradient(from 180deg, var(--a), var(--b), var(--c), var(--d), var(--a));
      box-shadow: 0 0 40px rgba(13,110,253,.25);
    }
    .avatar{
      width: 100%; height: 100%;
      border-radius: 50%;
      object-fit: cover;
      border: 1px solid rgba(255,255,255,.12);
    }

    /* Chips */
    .chip{
      border: 1px solid rgba(255,255,255,.14);
      background: rgba(255,255,255,.06);
      padding: .42rem .72rem;
      border-radius: 999px;
      font-size: .9rem;
      color: rgba(234,240,255,.88);
    }

    /* Project cards */
    .project-thumb{
      height: 190px;
      object-fit: cover;
      border-radius: 16px;
      border: 1px solid rgba(255,255,255,.12);
    }
    .tag{
      border: 1px solid rgba(255,255,255,.14);
      background: rgba(255,255,255,.06);
      color: rgba(234,240,255,.85);
    }

    /* Timeline */
    .timeline{
      position: relative;
      padding-left: 18px;
    }
    .timeline::before{
      content:"";
      position:absolute;
      left: 4px; top: 6px; bottom: 6px;
      width: 2px;
      background: linear-gradient(180deg, rgba(13,110,253,.65), rgba(32,201,151,.45), rgba(214,51,132,.35));
      border-radius: 999px;
      opacity: .85;
    }
    .t-item{
      position: relative;
      padding-left: 22px;
      margin-bottom: 16px;
    }
    .t-item::before{
      content:"";
      position:absolute;
      left: -2px; top: 6px;
      width: 12px; height: 12px;
      border-radius: 50%;
      background: rgba(255,255,255,.14);
      border: 2px solid rgba(13,110,253,.65);
      box-shadow: 0 0 18px rgba(13,110,253,.25);
    }

    /* Footer */
    footer{
      border-top: 1px solid rgba(255,255,255,.10);
      background: rgba(7,10,18,.55);
      backdrop-filter: blur(10px);
    }

    /* Reduced motion */
    @media (prefers-reduced-motion: reduce){
      *{ animation: none !important; transition: none !important; scroll-behavior: auto !important; }
      .reveal{ opacity:1; transform:none; }
    }
  </style>
</head>

<body>
  <div class="bg-wrap">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
  </div>
  <div class="noise"></div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark nav-blur fixed-top">
    <div class="container">
      <a class="navbar-brand fw-semibold d-flex align-items-center gap-2" href="#top">
        <span class="brand-dot"></span>
        YourName
      </a>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div id="nav" class="collapse navbar-collapse">
        <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-2">
          <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
          <li class="nav-item"><a class="nav-link" href="#impact">Impact</a></li>
          <li class="nav-item"><a class="nav-link" href="#skills">Expertise</a></li>
          <li class="nav-item"><a class="nav-link" href="#projects">Work</a></li>
          <li class="nav-item"><a class="nav-link" href="#experience">Experience</a></li>
          <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
          <li class="nav-item ms-lg-2">
            <a class="btn btn-sm btn-glow" href="YOUR_RESUME_LINK.pdf" target="_blank" rel="noreferrer">
              <i class="bi bi-file-earmark-text me-1"></i> Resume
            </a>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Hero -->
  <header id="top" class="hero">
    <div class="container">
      <div class="row g-4 align-items-center">
        <div class="col-lg-7 reveal">
          <div class="kicker mb-2">Senior Engineer • Systems • Product</div>
          <h1 class="display-4 headline mb-3">
            I build <span class="grad">reliable, scalable</span> software that ships.
          </h1>
          <p class="lead mb-4">
            Senior Engineer focused on architecture, performance, and developer experience—turning complex requirements
            into maintainable systems with measurable impact.
          </p>

          <div class="d-flex gap-2 flex-wrap mb-4">
            <a class="btn btn-glow btn-lg" href="#projects">
              <i class="bi bi-stars me-2"></i>View Case Studies
            </a>
            <a class="btn btn-ghost btn-lg" href="#contact">
              <i class="bi bi-chat-dots me-2"></i>Let’s Talk
            </a>
          </div>

          <div class="d-flex flex-wrap gap-2">
            <span class="chip"><i class="bi bi-lightning-charge me-2"></i>Perf + Reliability</span>
            <span class="chip"><i class="bi bi-diagram-3 me-2"></i>Architecture</span>
            <span class="chip"><i class="bi bi-shield-check me-2"></i>Security-first</span>
            <span class="chip"><i class="bi bi-people me-2"></i>Mentorship</span>
          </div>

          <div class="d-flex gap-3 flex-wrap mt-4 text-muted2">
            <a href="https://github.com/YOUR_USERNAME" target="_blank" rel="noreferrer"><i class="bi bi-github me-2"></i>GitHub</a>
            <a href="https://linkedin.com/in/YOUR_USERNAME" target="_blank" rel="noreferrer"><i class="bi bi-linkedin me-2"></i>LinkedIn</a>
            <a href="mailto:you@email.com"><i class="bi bi-envelope me-2"></i>you@email.com</a>
          </div>
        </div>

        <div class="col-lg-5 reveal">
          <div class="glass edge lift p-4">
            <div class="d-flex align-items-center gap-3">
              <div class="avatar-wrap">
                <img class="avatar" src="https://via.placeholder.com/160" alt="Your profile photo">
              </div>
              <div>
                <div class="fs-5 fw-semibold">Your Name</div>
                <div class="text-muted2">Senior Software Engineer</div>
                <div class="text-muted2 small"><i class="bi bi-geo-alt me-1"></i>Dhaka • Remote-friendly</div>
              </div>
            </div>

            <hr class="border-white border-opacity-10 my-4">

            <div class="row g-3">
              <div class="col-6">
                <div class="glass lift p-3 rounded-4">
                  <div class="text-muted2 small">Experience</div>
                  <div class="fw-semibold fs-4"><span class="count" data-to="8">0</span>+</div>
                </div>
              </div>
              <div class="col-6">
                <div class="glass lift p-3 rounded-4">
                  <div class="text-muted2 small">Projects shipped</div>
                  <div class="fw-semibold fs-4"><span class="count" data-to="35">0</span>+</div>
                </div>
              </div>
              <div class="col-12">
                <div class="glass lift p-3 rounded-4">
                  <div class="text-muted2 small">Specialty</div>
                  <div class="fw-semibold">Scalable web systems • APIs • Cloud</div>
                </div>
              </div>
            </div>

            <div class="mt-4 d-flex gap-2 flex-wrap">
              <span class="chip"><i class="bi bi-cloud me-2"></i>AWS/GCP</span>
              <span class="chip"><i class="bi bi-hdd-network me-2"></i>Microservices</span>
              <span class="chip"><i class="bi bi-activity me-2"></i>Observability</span>
            </div>
          </div>
        </div>

      </div>
    </div>
  </header>

  <!-- About -->
  <section id="about">
    <div class="container">
      <div class="row g-4 align-items-stretch">
        <div class="col-lg-6 reveal">
          <div class="section-title mb-2">About</div>
          <h2 class="fw-bold mb-3">Engineering with taste: clarity, speed, and durability.</h2>
          <p class="text-muted2 mb-4">
            Replace this with your story: the domains you’ve worked in, scale you’ve handled, and what you optimize for
            (latency, cost, uptime, team velocity). Keep it concise and outcome-driven.
          </p>

          <div class="row g-3">
            <div class="col-md-6">
              <div class="glass edge lift p-4 h-100">
                <i class="bi bi-diagram-3 fs-3"></i>
                <div class="fw-semibold mt-2">Architecture</div>
                <div class="text-muted2">Designing clean boundaries and evolvable systems.</div>
              </div>
            </div>
            <div class="col-md-6">
              <div class="glass edge lift p-4 h-100">
                <i class="bi bi-speedometer2 fs-3"></i>
                <div class="fw-semibold mt-2">Performance</div>
                <div class="text-muted2">Profiling, caching, tuning—measurable improvements.</div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-lg-6 reveal">
          <div class="glass edge lift p-4 h-100">
            <div class="section-title mb-2">Highlights</div>
            <h3 class="h5 fw-semibold mb-3">What you’ll get working with me</h3>

            <div class="timeline">
              <div class="t-item">
                <div class="fw-semibold">Product-minded engineering</div>
                <div class="text-muted2 small">Translate business goals into technical plans and crisp delivery.</div>
              </div>
              <div class="t-item">
                <div class="fw-semibold">Reliability at scale</div>
                <div class="text-muted2 small">SLOs, alerting, incident response, and postmortems.</div>
              </div>
              <div class="t-item">
                <div class="fw-semibold">Team multiplier</div>
                <div class="text-muted2 small">Mentor, review, document, and unblock with empathy.</div>
              </div>
              <div class="t-item mb-0">
                <div class="fw-semibold">Security-first</div>
                <div class="text-muted2 small">Threat modeling, secure defaults, and least privilege.</div>
              </div>
            </div>

          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Impact / Metrics -->
  <section id="impact">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-5 reveal">
          <div class="section-title mb-2">Impact</div>
          <h2 class="fw-bold mb-3">Numbers that tell the story</h2>
          <p class="text-muted2 mb-0">
            Update these with real metrics (latency reduced, costs saved, uptime improved, throughput increased).
          </p>
        </div>
        <div class="col-lg-7 reveal">
          <div class="row g-3">
            <div class="col-md-4">
              <div class="glass edge lift p-4 text-center">
                <div class="display-6 fw-bold"><span class="count" data-to="40">0</span>%</div>
                <div class="text-muted2">Latency reduced</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="glass edge lift p-4 text-center">
                <div class="display-6 fw-bold"><span class="count" data-to="25">0</span>%</div>
                <div class="text-muted2">Infra cost saved</div>
              </div>
            </div>
            <div class="col-md-4">
              <div class="glass edge lift p-4 text-center">
                <div class="display-6 fw-bold"><span class="count" data-to="99">0</span>.<span class="count" data-to="95">0</span>%</div>
                <div class="text-muted2">Availability</div>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Expertise -->
  <section id="skills">
    <div class="container">
      <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4 reveal">
        <div>
          <div class="section-title mb-2">Expertise</div>
          <h2 class="fw-bold mb-0">Modern stack, proven practices</h2>
        </div>
        <div class="text-muted2">Edit to match your core strengths</div>
      </div>

      <div class="row g-4">
        <div class="col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="fw-semibold">Backend & APIs</div>
              <i class="bi bi-hdd-network fs-4"></i>
            </div>
            <hr class="border-white border-opacity-10">
            <div class="d-flex flex-wrap gap-2">
              <span class="badge tag rounded-pill">Node.js</span>
              <span class="badge tag rounded-pill">Java/Spring</span>
              <span class="badge tag rounded-pill">Python</span>
              <span class="badge tag rounded-pill">REST</span>
              <span class="badge tag rounded-pill">GraphQL</span>
              <span class="badge tag rounded-pill">gRPC</span>
            </div>
          </div>
        </div>

        <div class="col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="fw-semibold">Cloud & DevOps</div>
              <i class="bi bi-cloud-check fs-4"></i>
            </div>
            <hr class="border-white border-opacity-10">
            <div class="d-flex flex-wrap gap-2">
              <span class="badge tag rounded-pill">AWS</span>
              <span class="badge tag rounded-pill">Docker</span>
              <span class="badge tag rounded-pill">Kubernetes</span>
              <span class="badge tag rounded-pill">CI/CD</span>
              <span class="badge tag rounded-pill">Terraform</span>
            </div>
          </div>
        </div>

        <div class="col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <div class="d-flex align-items-center justify-content-between">
              <div class="fw-semibold">Quality & Reliability</div>
              <i class="bi bi-shield-check fs-4"></i>
            </div>
            <hr class="border-white border-opacity-10">
            <div class="d-flex flex-wrap gap-2">
              <span class="badge tag rounded-pill">Testing</span>
              <span class="badge tag rounded-pill">Observability</span>
              <span class="badge tag rounded-pill">SLO/SLA</span>
              <span class="badge tag rounded-pill">Security</span>
              <span class="badge tag rounded-pill">Performance</span>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Projects -->
  <section id="projects">
    <div class="container">
      <div class="row align-items-end g-4 mb-2">
        <div class="col-lg-8 reveal">
          <div class="section-title mb-2">Work</div>
          <h2 class="fw-bold mb-2">Case studies that show depth</h2>
          <p class="text-muted2 mb-0">Swap screenshots, titles, outcomes, and links with your real projects.</p>
        </div>
        <div class="col-lg-4 text-lg-end reveal">
          <a class="btn btn-ghost" href="https://github.com/YOUR_USERNAME" target="_blank" rel="noreferrer">
            <i class="bi bi-github me-2"></i>More on GitHub
          </a>
        </div>
      </div>

      <div class="row g-4 mt-1">
        <!-- Project 1 -->
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <img class="project-thumb w-100 mb-3" src="https://picsum.photos/seed/systems/1000/600" alt="Project screenshot">
            <div class="d-flex align-items-center justify-content-between">
              <h3 class="h5 fw-semibold mb-0">Platform Modernization</h3>
              <span class="badge rounded-pill tag">Case Study</span>
            </div>
            <p class="text-muted2 mt-2">
              Migrated monolith → services, improved deploy frequency and reduced incident rate.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <span class="badge tag rounded-pill">Microservices</span>
              <span class="badge tag rounded-pill">K8s</span>
              <span class="badge tag rounded-pill">Observability</span>
            </div>
            <div class="d-flex gap-2">
              <a class="btn btn-glow btn-sm" href="YOUR_LIVE_LINK" target="_blank" rel="noreferrer">
                <i class="bi bi-box-arrow-up-right me-1"></i>Live
              </a>
              <a class="btn btn-ghost btn-sm" href="YOUR_REPO_LINK" target="_blank" rel="noreferrer">
                <i class="bi bi-code-slash me-1"></i>Code
              </a>
            </div>
          </div>
        </div>

        <!-- Project 2 -->
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <img class="project-thumb w-100 mb-3" src="https://picsum.photos/seed/perf/1000/600" alt="Project screenshot">
            <div class="d-flex align-items-center justify-content-between">
              <h3 class="h5 fw-semibold mb-0">High-Throughput API</h3>
              <span class="badge rounded-pill tag">Case Study</span>
            </div>
            <p class="text-muted2 mt-2">
              Designed caching + async pipelines for low latency and predictable p95.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <span class="badge tag rounded-pill">Redis</span>
              <span class="badge tag rounded-pill">Queues</span>
              <span class="badge tag rounded-pill">Profiling</span>
            </div>
            <div class="d-flex gap-2">
              <a class="btn btn-glow btn-sm" href="YOUR_LIVE_LINK" target="_blank" rel="noreferrer">Live</a>
              <a class="btn btn-ghost btn-sm" href="YOUR_REPO_LINK" target="_blank" rel="noreferrer">Code</a>
            </div>
          </div>
        </div>

        <!-- Project 3 -->
        <div class="col-md-6 col-lg-4 reveal">
          <div class="glass edge lift p-4 h-100">
            <img class="project-thumb w-100 mb-3" src="https://picsum.photos/seed/security/1000/600" alt="Project screenshot">
            <div class="d-flex align-items-center justify-content-between">
              <h3 class="h5 fw-semibold mb-0">Secure Auth System</h3>
              <span class="badge rounded-pill tag">Case Study</span>
            </div>
            <p class="text-muted2 mt-2">
              Implemented RBAC, audit logging, and safe defaults across services.
            </p>
            <div class="d-flex flex-wrap gap-2 mb-3">
              <span class="badge tag rounded-pill">OAuth2</span>
              <span class="badge tag rounded-pill">RBAC</span>
              <span class="badge tag rounded-pill">Audit</span>
            </div>
            <div class="d-flex gap-2">
              <a class="btn btn-glow btn-sm" href="YOUR_LIVE_LINK" target="_blank" rel="noreferrer">Live</a>
              <a class="btn btn-ghost btn-sm" href="YOUR_REPO_LINK" target="_blank" rel="noreferrer">Code</a>
            </div>
          </div>
        </div>
      </div>

    </div>
  </section>

  <!-- Experience -->
  <section id="experience">
    <div class="container">
      <div class="row g-4">
        <div class="col-lg-5 reveal">
          <div class="section-title mb-2">Experience</div>
          <h2 class="fw-bold mb-3">Leadership + execution</h2>
          <p class="text-muted2 mb-0">
            Add your companies, roles, and the highest-impact bullets (ownership, scale, metrics).
          </p>
        </div>

        <div class="col-lg-7 reveal">
          <div class="glass edge lift p-4">
            <div class="timeline">
              <div class="t-item">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                  <div class="fw-semibold">Senior Software Engineer — Company</div>
                  <div class="text-muted2 small">2023 — Present</div>
                </div>
                <div class="text-muted2 small mt-1">
                  Owned core services; improved p95 latency; led incident reviews; mentored engineers.
                </div>
              </div>
              <div class="t-item">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                  <div class="fw-semibold">Software Engineer — Company</div>
                  <div class="text-muted2 small">2020 — 2023</div>
                </div>
                <div class="text-muted2 small mt-1">
                  Built new features end-to-end; implemented CI/CD; improved test coverage and code quality.
                </div>
              </div>
              <div class="t-item mb-0">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                  <div class="fw-semibold">Engineer — Company</div>
                  <div class="text-muted2 small">2018 — 2020</div>
                </div>
                <div class="text-muted2 small mt-1">
                  Delivered key modules; improved performance; collaborated closely with product & design.
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- Contact -->
  <section id="contact">
    <div class="container">
      <div class="row align-items-center g-4">
        <div class="col-lg-6 reveal">
          <div class="section-title mb-2">Contact</div>
          <h2 class="fw-bold mb-3">Let’s build something excellent</h2>
          <p class="text-muted2 mb-4">
            Share context, timelines, and what “success” looks like. I’ll respond quickly.
          </p>

          <div class="d-flex flex-column gap-2">
            <a class="text-muted2" href="mailto:you@email.com"><i class="bi bi-envelope me-2"></i>you@email.com</a>
            <a class="text-muted2" href="tel:+8801XXXXXXXXX"><i class="bi bi-telephone me-2"></i>+880 1XXXXXXXXX</a>
            <a class="text-muted2" href="https://linkedin.com/in/YOUR_USERNAME" target="_blank" rel="noreferrer">
              <i class="bi bi-linkedin me-2"></i>linkedin.com/in/YOUR_USERNAME
            </a>
          </div>
        </div>

        <div class="col-lg-6 reveal">
          <div class="glass edge lift p-4">
            <form onsubmit="return handleSubmit(event)">
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="form-label text-muted2">Name</label>
                  <input class="form-control bg-transparent text-white border border-white border-opacity-10"
                         type="text" placeholder="Your name" required>
                </div>
                <div class="col-md-6">
                  <label class="form-label text-muted2">Email</label>
                  <input class="form-control bg-transparent text-white border border-white border-opacity-10"
                         type="email" placeholder="you@email.com" required>
                </div>
                <div class="col-12">
                  <label class="form-label text-muted2">Message</label>
                  <textarea class="form-control bg-transparent text-white border border-white border-opacity-10"
                            rows="5" placeholder="Tell me about your project..." required></textarea>
                </div>
                <div class="col-12 d-flex align-items-center justify-content-between flex-wrap gap-2">
                  <button class="btn btn-glow" type="submit">
                    <i class="bi bi-send me-2"></i>Send
                  </button>
                  <div id="formStatus" class="text-success small d-none">
                    Ready ✓ (connect Formspree/Netlify to actually send)
                  </div>
                </div>
              </div>
            </form>
          </div>

          <div class="text-muted2 small mt-3">
            Tip: To make the form send emails, connect it to Formspree / Netlify Forms / a backend endpoint.
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Footer -->
  <footer class="py-4">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-2">
      <div class="text-muted2">© <span id="year"></span> Your Name. Built with Bootstrap.</div>
      <div class="d-flex gap-3">
        <a class="text-muted2" href="#top">Top</a>
        <a class="text-muted2" href="https://github.com/YOUR_USERNAME" target="_blank" rel="noreferrer">GitHub</a>
        <a class="text-muted2" href="https://linkedin.com/in/YOUR_USERNAME" target="_blank" rel="noreferrer">LinkedIn</a>
      </div>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    // Year
    document.getElementById("year").textContent = new Date().getFullYear();

    // Reveal on scroll
    const reveals = document.querySelectorAll(".reveal");
    const io = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (e.isIntersecting) {
          e.target.classList.add("in");
          io.unobserve(e.target);
        }
      });
    }, { threshold: 0.12 });
    reveals.forEach(el => io.observe(el));

    // Count-up animation (starts when in view)
    const counters = document.querySelectorAll(".count");
    const seen = new WeakSet();
    const countIO = new IntersectionObserver((entries) => {
      entries.forEach((e) => {
        if (!e.isIntersecting) return;
        const el = e.target;
        if (seen.has(el)) return;
        seen.add(el);

        const to = parseFloat(el.dataset.to || "0");
        const duration = 900; // ms
        const start = performance.now();
        const from = 0;

        function tick(now){
          const t = Math.min(1, (now - start) / duration);
          // easeOutCubic
          const eased = 1 - Math.pow(1 - t, 3);
          const val = from + (to - from) * eased;

          // If it's meant to look like an int, display as int; else keep 0 decimals
          const isInt = Number.isInteger(to);
          el.textContent = isInt ? Math.round(val) : val.toFixed(0);

          if (t < 1) requestAnimationFrame(tick);
        }
        requestAnimationFrame(tick);
      });
    }, { threshold: 0.35 });

    counters.forEach(c => countIO.observe(c));

    // Demo submit (frontend-only)
    function handleSubmit(e){
      e.preventDefault();
      const status = document.getElementById("formStatus");
      status.classList.remove("d-none");
      setTimeout(() => status.classList.add("d-none"), 2500);
      e.target.reset();
      return false;
    }
  </script>
</body>
</html>
