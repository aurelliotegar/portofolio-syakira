<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Syakira Modesty Ratu Anggun - Personal Portfolio Website">
  <title>Syakira Modesty | Portfolio</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap"
    rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('style.css?v=5.2') }}">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body>
  <!-- NAVBAR -->
  <header class="header" id="top">
    <nav class="navbar container">
      <a class="brand" href="#home">Syakira<span>Modesty</span></a>
      <button class="menu-toggle" id="menuToggle" aria-label="Toggle navigation"><i class="fa-solid fa-bars"></i></button>
      <div class="nav-links" id="navLinks">
        <a class="nav-link active" href="#home">Home</a>
        <a class="nav-link" href="#about">About</a>
        <a class="nav-link" href="#portfolio">Projects</a>
        <a class="nav-link" href="#education">Education</a>
        <a class="nav-link" href="#experience">Experience</a>
        <a class="nav-link" href="#certificates">Certifications</a>
        <a class="nav-link" href="#contact">Contact</a>
      </div>
      <div class="nav-actions">
        <button class="theme-toggle" id="themeToggle" aria-label="Toggle theme"><i
            class="fa-regular fa-moon"></i></button>
      </div>
    </nav>
  </header>

  <main>
    <!-- HERO SECTION -->
    <section class="hero section" id="home">
      <div class="container hero-grid">
        <div class="hero-content reveal">
          <div class="status"><span></span> Open to Work &middot; </div>
          <p class="hello">Hello, welcome to my portfolio 👋</p>
          <h1>Syakira Modesty Ratu Anggun <span></span></h1>
          <p class="hero-description">Informatics Management Graduate from Politeknik Negeri Sriwijaya.
          </p>
          <div class="hero-buttons">
            <a class="button primary" href="#contact"><i class="fa-regular fa-paper-plane"></i> Contact Me</a>
            <a class="button secondary" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_Indonesia.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - Indonesia.pdf"><i class="fa-solid fa-file-arrow-down"></i> Download CV (ID)</a>
            <a class="button secondary" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_English.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - English.pdf"><i class="fa-solid fa-file-arrow-down"></i> Download CV (EN)</a>
            <a class="button secondary" href="#portfolio"><i class="fa-solid fa-briefcase"></i> View Projects <i
                class="fa-solid fa-arrow-right"></i></a>
          </div>
          <div class="hero-stats">
            <div><strong>4+</strong><span>Projects</span></div>
            <div><strong>2023&ndash;2026</strong><span>Study Period</span></div>
            <div><strong>Open to Work</strong><span>Status</span></div>
          </div>
        </div>
        <div class="hero-photo-wrap reveal">
          <div class="photo-ring"><img src="{{ asset('assets/images/Profile.jpeg') }}" alt="Syakira Modesty Profile Photo"
              onerror="this.style.display='none';this.parentElement.classList.add('photo-placeholder')"><span
              class="photo-hint"><br></span></div>
          <div class="orbit orbit-one"></div>
          <div class="orbit orbit-two"></div>
          <div class="floating-note"><i class="fa-solid fa-sparkles"></i> Welcome to my portfolio</div>
        </div>
      </div>
    </section>

    <!-- ABOUT ME -->
    <section class="section section-soft" id="about">
      <div class="container">
        <div class="section-kicker">ABOUT ME</div>
        <div class="two-cards">
          <article class="info-card reveal">
            <h3><span class="accent-bar"></span> Profile Summary</h3>
            <p>I’m Syakira, an Informatics Management graduate with hands-on experience in web development through academic and personal projects. I have worked with PHP, MySQL, HTML, CSS, and JavaScript to develop web-based solutions for different needs, from information and catalog management to academic consultation and business process management.</p>
            <p>During my academic and internship experiences, I have also gained practical experience in data management, data processing, documentation, and administrative processes. These experiences have helped me develop a structured approach to solving problems and understanding how technology can support everyday workflows and business processes.</p>
            <p>I’m particularly interested in web development, data analytics, and information technology. I enjoy learning new technologies, exploring how systems can be improved, and turning ideas into practical digital solutions. Through this portfolio, I’m excited to showcase the projects and experiences I’ve worked on throughout my journey in Informatics Management.</p>
            <div class="cv-options-box" style="margin-top: 22px; display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
              <span style="font-size: 13px; font-weight: 600; color: var(--muted); margin-right: 4px;">Download CV:</span>
              <a class="button secondary" style="padding: 9px 15px; font-size: 13px;" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_Indonesia.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - Indonesia.pdf">
                <i class="fa-solid fa-file-arrow-down"></i> CV (Indonesian)
              </a>
              <a class="button secondary" style="padding: 9px 15px; font-size: 13px;" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_English.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - English.pdf">
                <i class="fa-solid fa-file-arrow-down"></i> CV (English)
              </a>
            </div>
          </article>
          <article class="info-card reveal">
            <h3><span class="accent-bar pink"></span> Let's Connect</h3>
            <p>I am open to job opportunities, professional collaborations, and networking discussions. Feel free to connect with me through the channels below:</p>
            <div class="social-links">
              <a href="https://wa.me/6281272995696" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
              <a href="https://mail.google.com/mail/?view=cm&fs=1&to=syakiramodesty@gmail.com" target="_blank" rel="noopener noreferrer" aria-label="Open Gmail"><i class="fa-regular fa-envelope"></i></a>
              <a href="https://www.linkedin.com/in/syakira-modesty-ratu-anggun-11b8a21ab/" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
              <a href="mailto:syakiramodesty@gmail.com" aria-label="Send Direct Email"><i class="fa-solid fa-paper-plane"></i></a>
            </div>
            <div class="email-box">
              <div><small>EMAIL</small><a href="https://mail.google.com/mail/?view=cm&fs=1&to=syakiramodesty@gmail.com" target="_blank" rel="noopener noreferrer" title="Click to open in Gmail" style="color: inherit; text-decoration: none;"><strong>syakiramodesty@gmail.com</strong></a></div><button class="copy-email"
                data-email="syakiramodesty@gmail.com"><i class="fa-regular fa-copy"></i> Copy</button>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- PORTFOLIO / PROYEK -->
    <section class="section" id="portfolio">
      <div class="container">
        <div class="section-kicker">PROJECT</div>
        <h2 class="section-title">Projects</h2>
        <p class="section-subtitle">Explore key web applications and digital systems I have developed. Click on any project card to view the complete screenshot gallery and technical details.</p>
        <div class="project-tools">
          <div class="filter-list" id="projectFilters">
            <button class="filter active" data-filter="all">All Projects</button>
            @foreach($projects as $p)
            <button class="filter" data-filter="{{ $p->category }}">{{ $p->category_name }}</button>
            @endforeach
          </div>
          <input type="search" id="projectSearch" placeholder="Search projects..." aria-label="Search projects">
        </div>
        <p class="result-count" id="resultCount">Showing all projects</p>
        <div class="project-grid" id="projectGrid">
          @foreach($projects as $project)
          <article class="project-card reveal" data-category="{{ $project->category }}" data-project-id="{{ $project->slug }}" data-title="{{ $project->title }}" onclick="openProjectModal('{{ $project->slug }}')">
            <div class="project-image">
              <span class="photo-count-badge"><i class="fa-regular fa-images"></i> {{ $project->photo_count }} Photos</span>
              <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" loading="lazy">
            </div>
            <div class="project-body">
              <div class="project-meta"><span>{{ $project->meta }}</span></div>
              <h3>{{ $project->title }}</h3>
              <p>{{ $project->summary }}</p>
              @if(!empty($project->tags))
              <div class="tag-list">
                @foreach($project->tags as $tag)
                <span>{{ $tag }}</span>
                @endforeach
              </div>
              @endif
              <button type="button" class="btn-project-detail" onclick="event.stopPropagation(); openProjectModal('{{ $project->slug }}');">
                <i class="fa-solid fa-layer-group"></i> Project Details & Screenshots <i class="fa-solid fa-arrow-right"></i>
              </button>
            </div>
          </article>
          @endforeach
        </div>
        <p class="empty-state" id="emptyState" hidden>No projects found matching your search.</p>
      </div>
    </section>

    <!-- EDUCATION -->
    <section class="section section-soft" id="education">
      <div class="container">
        <div class="section-kicker">EDUCATION</div>
        <h2 class="section-title">Education</h2>
        <p class="section-subtitle">Academic background and formal education.</p>
        <div class="timeline">
          @foreach($educations as $edu)
          <article class="timeline-item reveal">
            <div class="timeline-dot"></div>
            <div class="timeline-date">{{ $edu->period }}</div>
            <div class="timeline-card">
              <div style="display: flex; justify-content: space-between; align-items: flex-start; flex-wrap: wrap; gap: 8px; margin-bottom: 6px;">
                <h3 style="margin-bottom: 0; font-size: 20px;">{{ $edu->institution }}</h3>
                @if($edu->gpa)
                <span class="date-pill" style="font-weight: 700; color: var(--red); background: rgba(224, 58, 62, 0.1);"><i class="fa-solid fa-award"></i> GPA: {{ $edu->gpa }}</span>
                @endif
              </div>
              <p class="muted" style="margin-bottom: 12px; font-weight: 600; font-size: 14.5px;">{{ $edu->degree }} &middot; {{ $edu->period }} &middot; {{ $edu->location }}</p>
              <p style="line-height: 1.7; margin-bottom: 16px; color: var(--muted); font-size: 14px;">
                {{ $edu->description }}
              </p>
              @if(!empty($edu->areas_of_interest))
              <div style="font-size: 13px; color: var(--muted); padding-top: 12px; border-top: 1px dashed var(--line); display: flex; flex-wrap: wrap; align-items: center; gap: 8px;">
                <strong style="color: var(--ink);"><i class="fa-solid fa-compass" style="color: var(--red);"></i> Areas of Interest:</strong>
                <span style="display: inline-flex; gap: 6px; flex-wrap: wrap;">
                  @foreach($edu->areas_of_interest as $area)
                  <span style="background: var(--soft); border: 1px solid var(--line); padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600; color: var(--ink);">{{ $area }}</span>
                  @endforeach
                </span>
              </div>
              @endif
            </div>
          </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- EXPERIENCE -->
    <section class="section" id="experience">
      <div class="container">
        <div class="section-kicker">EXPERIENCE</div>
        <h2 class="section-title">Professional & Organizational Experience</h2>
        <p class="section-subtitle">Work experience, industry internships, and active student organization leadership.</p>
        <div class="experience-grid">
          @foreach($experiences as $exp)
          <article class="experience-card reveal" style="display: flex; flex-direction: column;" onclick="openExperienceModal('{{ $exp->slug }}')">
            <div class="experience-top">
              <div class="experience-icon {{ $exp->icon_style && !str_contains($exp->icon_style, ':') ? $exp->icon_style : '' }}" @if($exp->icon_style && str_contains($exp->icon_style, ':')) style="{{ $exp->icon_style }}" @endif>
                <i class="{{ $exp->icon }}"></i>
              </div>
              <span class="date-pill">{{ $exp->period }}</span>
            </div>
            <h3>{{ $exp->role }}</h3>
            <h4>{{ $exp->company }}</h4>
            @if($exp->summary)
            <p style="font-size: 13.5px; color: var(--muted); margin-bottom: 16px; line-height: 1.6;">
              {{ $exp->summary }}
            </p>
            @endif

            @if(!empty($exp->sections))
              @foreach($exp->sections as $sec)
                @if(!empty($sec['title']))
                <div class="experience-subgroup" style="margin-bottom: 14px;">
                  <strong style="font-size: 13.5px; color: var(--ink); display: flex; align-items: center; gap: 6px; margin-bottom: 4px;">
                    <i class="{{ $sec['icon'] ?? 'fa-solid fa-check' }}" style="color: var(--red); font-size: 12px;"></i> {{ $sec['title'] }}
                  </strong>
                  <ul>
                    @foreach($sec['items'] as $item)
                    <li>{{ $item }}</li>
                    @endforeach
                  </ul>
                </div>
                @else
                <ul>
                  @foreach($sec['items'] as $item)
                  <li>{{ $item }}</li>
                  @endforeach
                </ul>
                @endif
              @endforeach
            @endif

            <button type="button" class="btn-project-detail" style="margin-top: auto; width: 100%; justify-content: center;" onclick="event.stopPropagation(); openExperienceModal('{{ $exp->slug }}');">
              <i class="{{ $exp->button_icon }}"></i> {{ $exp->button_label }} <i class="fa-solid fa-arrow-right"></i>
            </button>
          </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- CERTIFICATIONS -->
    <section class="section section-soft" id="certificates">
      <div class="container">
        <div class="section-kicker">CERTIFICATIONS</div>
        <h2 class="section-title">Certifications & Training</h2>
        <p class="section-subtitle">Competency certifications, professional training, and verified technical credentials.</p>
        <div class="certificate-grid">
          @foreach($certifications as $cert)
          <article class="certificate-card reveal">
            <div class="certificate-image" title="Click to view full certificate">
              <img src="{{ asset($cert->image) }}" alt="{{ $cert->title }}" loading="lazy">
            </div>
            <div class="certificate-info">
              <span class="cert-badge">{{ $cert->badge }}</span>
              <h3>{{ $cert->title }}</h3>
              <p>{{ $cert->issuer }} &middot; {{ $cert->year }}</p>
              @if($cert->pdf_path)
              <a href="{{ asset($cert->pdf_path) }}" target="_blank" class="text-link">
                <i class="fa-regular fa-file-pdf"></i> View PDF Certificate <i class="fa-solid fa-arrow-up-right-from-square"></i>
              </a>
              @endif
            </div>
          </article>
          @endforeach
        </div>
      </div>
    </section>

    <!-- CONTACT -->
    <section class="section contact-section" id="contact">
      <div class="container contact-card reveal">
        <div>
          <div class="section-kicker">CONTACT</div>
          <h2 class="section-title">Let's Connect!</h2>
          <p>Have a career opportunity, project collaboration, or want to connect? I would love to hear from you.</p>
        </div>
        <div class="contact-actions">
          <a class="button primary" href="https://mail.google.com/mail/?view=cm&fs=1&to=syakiramodesty@gmail.com" target="_blank" rel="noopener noreferrer"><i class="fa-regular fa-envelope"></i> Send Email (Gmail)</a>
          <a class="button secondary" href="https://www.linkedin.com/in/syakira-modesty-ratu-anggun-11b8a21ab/" target="_blank" rel="noopener noreferrer" referrerpolicy="no-referrer"><i class="fa-brands fa-linkedin-in"></i> LinkedIn</a>
          <a class="button secondary" href="https://wa.me/6281272995696" target="_blank" rel="noopener noreferrer"><i class="fa-brands fa-whatsapp"></i> WhatsApp</a>
          <a class="button secondary" href="mailto:syakiramodesty@gmail.com"><i class="fa-solid fa-paper-plane"></i> Mail App</a>
          <a class="button secondary" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_Indonesia.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - Indonesia.pdf"><i class="fa-solid fa-file-arrow-down"></i> Download CV (ID)</a>
          <a class="button secondary" href="{{ asset('assets/cv/CV_Syakira_Modesty_Ratu_Anggun_English.pdf') }}" download="CV_Syakira Modesty Ratu Anggun - English.pdf"><i class="fa-solid fa-file-arrow-down"></i> Download CV (EN)</a>
        </div>
      </div>
    </section>
  </main>

  <footer class="footer">
    <div class="container">
      <p>&copy; <span id="year"></span> Syakira Modesty Ratu Anggun. Built with <i class="fa-solid fa-heart"></i>.</p>
      <a href="#top">Back to top &uarr;</a>
    </div>
  </footer>
  <!-- MODAL DETAIL PROYEK -->
  <div class="project-modal" id="projectModal" aria-hidden="true" role="dialog">
    <div class="modal-backdrop" id="modalBackdrop"></div>
    <div class="modal-dialog">
      <button class="modal-close" id="modalClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
      <div class="modal-header">
        <div class="modal-meta" id="modalMeta"></div>
        <h2 class="modal-title" id="modalTitle"></h2>
        <div class="modal-tags" id="modalTags"></div>
      </div>
      
      <div class="modal-body">
        <!-- Documentation & Gallery -->
        <div class="modal-section" style="margin-top: 0; padding-top: 0; border-top: none;">
          <h4 class="modal-subtitle"><i class="fa-regular fa-images"></i> Documentation & Gallery (<span id="modalPhotoCount">0</span> Photos)</h4>
          <p style="font-size: 13px; color: var(--muted); margin-bottom: 14px;">Click on any screenshot to view in high-resolution fullscreen.</p>
          <div class="modal-role-tabs" id="modalRoleTabs" style="display: none;"></div>
          <div class="modal-gallery" id="modalGallery"></div>
        </div>
        
        <!-- Project Overview & Details -->
        <div class="modal-section">
          <h4 class="modal-subtitle"><i class="fa-regular fa-file-lines"></i> Project Overview & Details</h4>
          <div class="modal-description" id="modalDescription"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- LIGHTBOX PREVIEW FOTO LENGKAP -->
  <div class="lightbox-modal" id="lightboxModal">
    <button class="lightbox-close" id="lightboxClose" aria-label="Close"><i class="fa-solid fa-xmark"></i></button>
    <img id="lightboxImg" src="" alt="Fullscreen Preview">
  </div>

  <button class="back-to-top" id="backToTop" aria-label="Back to top"><i class="fa-solid fa-arrow-up"></i></button>
  <script src="{{ asset('script.js?v=5.2') }}"></script>
</body>

</html>
