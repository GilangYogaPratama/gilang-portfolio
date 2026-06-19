<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Gilang Yoga Pratama | UI/UX Designer</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;700&family=Outfit:wght@300;400;700;900&family=Noto+Sans+JP:wght@400;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/aos@next/dist/aos.css" />
    
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'japanese-red': '#E60012',
                        'japanese-black': '#1A1A1A',
                        'cyber-green': '#00FF41',
                    },
                    fontFamily: {
                        sans: ['Outfit', 'Noto Sans JP', 'sans-serif'],
                        mono: ['JetBrains Mono', 'monospace'],
                    }
                }
            }
        }
    </script>
    
    <style>
        [x-cloak] { display: none !important; }

        /* ======================================
           DARK MODE CSS VARIABLES
        ====================================== */
        :root {
            --dm-bg-primary: #F8F8F8;
            --dm-bg-secondary: #ffffff;
            --dm-bg-card: #ffffff;
            --dm-text-primary: #1A1A1A;
            --dm-text-muted: rgba(0,0,0,0.4);
            --dm-border: rgba(0,0,0,0.1);
            --dm-border-light: #e5e7eb;
            --dm-nav-bg: rgba(255,255,255,0.95);
            color-scheme: light;
        }

        html.dark {
            --dm-bg-primary: #0A0A0A;
            --dm-bg-secondary: #111111;
            --dm-bg-card: #181818;
            --dm-text-primary: #EEEEEE;
            --dm-text-muted: rgba(255,255,255,0.35);
            --dm-border: rgba(255,255,255,0.08);
            --dm-border-light: rgba(255,255,255,0.07);
            --dm-nav-bg: rgba(10,10,10,0.97);
            color-scheme: dark;
        }

        /* Smooth transition for dark mode */
        *, *::before, *::after {
            transition: background-color 0.3s ease, border-color 0.3s ease, color 0.2s ease;
        }
        /* Exclude animations from transition override */
        .scanning-line, .loading-bar, [data-aos] { transition: none; }
        [data-aos] { transition: opacity 0.8s ease, transform 0.8s ease !important; }

        /* ======================================
           DARK MODE GLOBAL OVERRIDES
        ====================================== */
        html.dark body { background-color: var(--dm-bg-primary); color: var(--dm-text-primary); }

        /* Navbar */
        html.dark header { border-color: rgba(255,255,255,0.05) !important; }
        html.dark header.bg-white\/95, html.dark header[style] { background-color: var(--dm-nav-bg) !important; }
        html.dark header a { color: var(--dm-text-primary); }
        html.dark header .border-gray-200 { border-color: rgba(255,255,255,0.08) !important; }
        html.dark header .text-gray-400 { color: rgba(255,255,255,0.3) !important; }
        html.dark header svg { color: inherit; }

        /* Mobile Menu */
        html.dark .fixed.bg-white { background-color: #0F0F0F !important; color: var(--dm-text-primary); }
        html.dark .fixed.bg-white .border-gray-100 { border-color: rgba(255,255,255,0.06) !important; }
        html.dark .fixed.bg-white a { color: var(--dm-text-primary); }
        html.dark .fixed.bg-white .text-gray-400 { color: rgba(255,255,255,0.3) !important; }

        /* Sections */
        html.dark section { background-color: var(--dm-bg-primary) !important; }
        html.dark section.bg-white { background-color: var(--dm-bg-secondary) !important; }
        html.dark section.border-t,
        html.dark section.border-y,
        html.dark section.border-gray-100 { border-color: rgba(255,255,255,0.05) !important; }

        /* Cards / Containers */
        html.dark .bg-white { background-color: var(--dm-bg-card) !important; }
        html.dark .bg-gray-50, html.dark .bg-gray-50\/50 { background-color: #111111 !important; }
        html.dark [class*="bg-\[#F8F8F8\]"] { background-color: var(--dm-bg-primary) !important; }
        html.dark [class*="bg-white\/5"] { background-color: rgba(255,255,255,0.05) !important; }

        /* Text overrides */
        html.dark .text-japanese-black { color: var(--dm-text-primary) !important; }
        html.dark .text-gray-500 { color: #9ca3af !important; }
        html.dark .text-gray-400 { color: #6b7280 !important; }
        html.dark .text-gray-600 { color: #6b7280 !important; }
        html.dark h1, html.dark h2, html.dark h3, html.dark h4 { color: var(--dm-text-primary); }
        html.dark p { color: #9ca3af; }

        /* Borders */
        html.dark .border-gray-100 { border-color: rgba(255,255,255,0.06) !important; }
        html.dark .border-gray-200 { border-color: rgba(255,255,255,0.08) !important; }
        html.dark .border-gray-200\/50 { border-color: rgba(255,255,255,0.05) !important; }
        html.dark .tech-border { border-color: rgba(255,255,255,0.08) !important; }
        html.dark .bg-gray-100 { background-color: rgba(255,255,255,0.05) !important; }

        /* Data readout in dark mode */
        html.dark .data-readout { color: rgba(255,255,255,0.35) !important; }

        /* Experience section */
        html.dark .before\:bg-gray-200::before { background-color: rgba(255,255,255,0.08) !important; }

        /* Skill cards hover */
        html.dark .hover\:bg-japanese-black:hover { background-color: #000000 !important; }

        /* Cert cards */
        html.dark .border-gray-100.bg-white { background-color: var(--dm-bg-card) !important; border-color: rgba(255,255,255,0.07) !important; }
        html.dark .hover\:border-japanese-red:hover { border-color: #E60012 !important; }

        /* Quote section */
        html.dark .text-japanese-black { color: var(--dm-text-primary) !important; }

        /* Skills section hard skills cards */
        html.dark .bg-white.p-10.tech-border span { color: var(--dm-text-primary); }

        /* Contact form */
        html.dark .border-b.border-white\/20 { border-color: rgba(255,255,255,0.15) !important; }

        /* Education section */
        html.dark .bg-gray-50\/50 { background-color: rgba(255,255,255,0.03) !important; }

        /* Dark mode toggle button */
        .dark-toggle {
            width: 42px; height: 24px;
            border-radius: 12px;
            border: 1.5px solid rgba(0,0,0,0.15);
            background: #e5e7eb;
            position: relative;
            cursor: pointer;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }
        .dark-toggle::after {
            content: '';
            position: absolute;
            top: 2px; left: 2px;
            width: 16px; height: 16px;
            border-radius: 50%;
            background: #1A1A1A;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }
        html.dark .dark-toggle {
            background: #E60012;
            border-color: #E60012;
        }
        html.dark .dark-toggle::after {
            transform: translateX(18px);
            background: #ffffff;
        }

        .tech-border {
            position: relative;
            border: 1px solid rgba(0,0,0,0.1);
        }
        
        .tech-border::before {
            content: '';
            position: absolute;
            top: -1px; left: -1px;
            width: 10px; height: 10px;
            border-top: 2px solid #E60012;
            border-left: 2px solid #E60012;
        }

        .scanning-line {
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 2px;
            background: rgba(230, 0, 18, 0.2);
            box-shadow: 0 0 15px rgba(230, 0, 18, 0.5);
            animation: scan 4s linear infinite;
            pointer-events: none;
        }

        @keyframes scan {
            0% { transform: translateY(-100vh); }
            100% { transform: translateY(100vh); }
        }

        .glitch-hover:hover {
            animation: glitch 0.3s cubic-bezier(.25,.46,.45,.94) both infinite;
        }

        @keyframes glitch {
            0% { transform: translate(0); }
            20% { transform: translate(-2px, 2px); }
            40% { transform: translate(-2px, -2px); }
            60% { transform: translate(2px, 2px); }
            80% { transform: translate(2px, -2px); }
            100% { transform: translate(0); }
        }

        .data-readout {
            font-family: 'JetBrains Mono', monospace;
            font-size: 10px;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: rgba(0,0,0,0.4);
        }

        .vertical-text {
            writing-mode: vertical-rl;
            text-orientation: mixed;
        }

        .glow-red {
            text-shadow: 0 0 20px rgba(230, 0, 18, 0.3);
        }

        /* Preloader Styles */
        .boot-sequence { font-family: 'JetBrains Mono', monospace; }
        .loading-bar { 
            transition: width 0.1s ease, background 0.3s ease, box-shadow 0.3s ease;
        }
        .scanner {
            position: absolute;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, transparent, rgba(230, 0, 18, 0.05), transparent);
            animation: preloader-scan 2s linear infinite;
        }
        @keyframes preloader-scan {
            0% { transform: translateY(-100%); }
            100% { transform: translateY(100%); }
        }

        /* Scrollbar dark mode */
        html.dark ::-webkit-scrollbar { background: #111111; }
        html.dark ::-webkit-scrollbar-thumb { background: #333333; }
        html.dark ::-webkit-scrollbar-thumb:hover { background: #E60012; }

        /* ======================================
           EXTRA DARK MODE SECTION OVERRIDES
        ====================================== */
        /* Hero section bg-[#F8F8F8] */
        html.dark .min-h-screen.bg-\[\#F8F8F8\] { background-color: #0A0A0A !important; }
        html.dark .relative.min-h-screen { background-color: #0A0A0A !important; }

        /* Work/projects section bg-white */
        html.dark #work { background-color: #0F0F0F !important; }
        html.dark #about { background-color: #111111 !important; }
        html.dark #experience { background-color: #0F0F0F !important; }
        html.dark #education { background-color: #0A0A0A !important; }
        html.dark #contact { background-color: #000000 !important; }

        /* Education left accent */
        html.dark .w-2.md\:w-3.bg-japanese-red { background-color: #E60012 !important; }

        /* Profile document (keep white for print appearance) */
        html.dark #profile-page-1,
        html.dark #profile-page-2 {
            background-color: #1a1a1a !important;
            color: #eeeeee !important;
        }
        html.dark #profile-document-container .bg-white {
            background-color: #1a1a1a !important;
        }

        /* System Profile Modal bg */
        html.dark .bg-\[\#111111\] { background-color: #080808 !important; }
        html.dark .bg-\[\#080808\] { background-color: #040404 !important; }

        /* Contact section stays dark, override only the form card */
        html.dark #contact .bg-white\/5 { background-color: rgba(255,255,255,0.04) !important; }

        /* Kanji background text */
        html.dark .opacity-\[0\.02\] span { color: #ffffff !important; }
        html.dark .opacity-\[0\.03\] span { color: #ffffff !important; }

        /* Project cards hover state */
        html.dark .bg-gray-50\/50.hover\:bg-white:hover { background-color: #1e1e1e !important; }
        html.dark .group.cursor-pointer.tech-border.p-4 { background-color: #141414 !important; }
        html.dark .group.cursor-pointer.tech-border.p-4:hover { background-color: #1e1e1e !important; }

        /* Experience timeline line */
        html.dark .before\:bg-gray-200 { --tw-before-bg-color: rgba(255,255,255,0.08); }

        /* Pill tag borders */
        html.dark .border-japanese-black { border-color: rgba(255,255,255,0.3) !important; }
        html.dark .border-japanese-black.hover\:bg-japanese-black:hover { border-color: rgba(255,255,255,0.1) !important; }

        /* Footer is already dark, keep it */
        html.dark footer.bg-japanese-black { background-color: #000000 !important; }

        /* Resume modal */
        html.dark .bg-\[\#0A0A0A\]\/95 { background-color: rgba(10,10,10,0.97) !important; }

        /* Mobile menu background */
        html.dark .inset-0.z-\[100\].bg-white { background-color: #0F0F0F !important; }

        /* Projects page */
        html.dark #projects-container { background-color: #0A0A0A !important; }
        html.dark #projects-container h1,
        html.dark #projects-container h3 { color: #EEEEEE !important; }
        html.dark .project-view-link { 
            color: #EEEEEE !important; 
            border-color: rgba(255,255,255,0.4) !important; 
        }
        html.dark .project-view-link:hover { border-color: #E60012 !important; }

        /* Skills section (no ID) - override via bg class */
        html.dark .py-32.bg-\[\#F8F8F8\] { background-color: #0A0A0A !important; }
        html.dark .py-32.bg-white { background-color: #0F0F0F !important; }

        /* Experience timeline vertical line */
        html.dark .before\:bg-gray-200::before { background-color: rgba(255,255,255,0.08) !important; }

        /* Smooth navbar logo text */
        html.dark header .text-japanese-black,
        html.dark header a.text-japanese-black { color: #EEEEEE !important; }
    </style>
</head>
<body class="antialiased overflow-x-hidden" 
      :class="{ 'overflow-hidden': loading }"
      x-data="{ 
        loading: true,
        progress: 0,
        step: 0,
        scrolled: false, 
        currentLang: 'EN',
        mobileMenuOpen: false,
        showProfile: false,
        showResumeOptions: false,
        zoomLevel: 1,
        darkMode: false,
        init() {
            // Dark mode init from localStorage
            this.darkMode = localStorage.getItem('darkMode') === 'true';
            if (this.darkMode) document.documentElement.classList.add('dark');
            this.$watch('darkMode', val => {
                localStorage.setItem('darkMode', val);
                if (val) {
                    document.documentElement.classList.add('dark');
                } else {
                    document.documentElement.classList.remove('dark');
                }
            });
            let interval = setInterval(() => {
                this.progress += Math.floor(Math.random() * 5) + 2;
                if (this.progress >= 25) this.step = 1;
                if (this.progress >= 50) this.step = 2;
                if (this.progress >= 75) this.step = 3;
                if (this.progress >= 95) this.step = 4;
                if (this.progress >= 100) {
                    this.progress = 100;
                    clearInterval(interval);
                    setTimeout(() => { 
                        this.loading = false; 
                        // Refresh AOS after content is visible
                        setTimeout(() => { AOS.refresh(); }, 100);
                    }, 800);
                }
            }, 50);
            window.addEventListener('scroll', () => { this.scrolled = (window.pageYOffset > 50) });
            window.addEventListener('change-lang', (e) => { this.currentLang = e.detail });
        },
        translations: {
            EN: {
                hero_title: 'UI/UX',
                hero_subtitle: 'DESIGNER',
                hero_protocol: 'PROTOCOL: DESIGN_OS_01',
                about_title: 'About Me',
                about_p1: 'let\'s build project together and make it wonderfull',
                about_p2: 'I am a fresh graduate Informatics Engineering student at the Muhammadiyah University of Magelang. I have an interest in the process of user experience research and user interface design. My interest in software development has led me to win several awards in UI/UX design and user research competitions.\n\nIn the application design development process, I put more emphasis on the user centered design method which can improve the user experience and encourage the expected results. Proficient in design tools such as Figma, Adobe Illustrator and Canva. I also enjoy discovering new things that can improve the quality of soft skills and hard skills.',
                skills_title: 'Hard & Soft Skills',
                work_title: 'Featured Work',
                contact_title: 'Establish Connection',
                btn_resume: 'DOWNLOAD_RESUME',
                btn_connect: 'CONNECT_TERMINAL',
                btn_archive: 'VIEW_DATABASE',
                btn_certs: 'VIEW_CERTIFICATIONS',
                nav_about: 'ABOUT',
                nav_work: 'WORK',
                nav_contact: 'CONTACT',
                system_outro: 'SYSTEM_OUTRO',
                footer_title_1: 'Let\'s build the',
                footer_title_2: 'future',
                footer_title_3: 'together.',
                footer_desc: 'Architecting digital experiences at the intersection of human emotion and machine precision.',
                projects_back: 'BACK_TO_HOME',
                projects_title: 'Project Database',
                projects_view: 'VIEW_PROJECT',
                status_accessed: 'STATUS: ACCESSED',
                stat_exp: 'CYCLES_EXP',
                stat_proj: 'DATA_PROJECTS',
                stat_nodes: 'NODES_GLOBAL',
                stat_awards: 'SECURED_AWARDS',
                exp_title: 'Experience',
                exp_present: 'Present',
                hard_skills: 'HARD_SKILLS // SYSTEMS',
                soft_skills: 'SOFT_SKILLS // COGNITIVE',
                comms_channel: 'COMMS_CHANNEL',
                comms_desc: 'Currently available for high-level tactical design collaborations and freelance missions.',
                enc_secure: 'ENCRYPTION: SECURE',
                status_awaiting: 'STATUS: AWAITING_INPUT',
                ident_name: 'IDENT_NAME',
                name_input: 'Your Name',
                ident_mail: 'IDENT_MAIL',
                addr_input: 'Your Email',
                payload_msg: 'PAYLOAD_MESSAGE',
                desc_mission: 'Your Message',
                edu_awards_title: 'Academic & Achievements',
                edu_title: 'Awards & Achievements',
                edu_degree: 'Informatics Engineering',
                edu_uni: 'Universitas Muhammadiyah Magelang',
                edu_desc: 'An Informatics Engineering student with a GPA of 3.80 who actively develops skills through scientific activities, seminars, and academic engagement. Has a strong interest in UI/UX and consistently participates in training and discussions to strengthen both conceptual understanding and practical skills in designing user-centered digital solutions.',
                award_1: 'Silver Medal Winner in the 2023 Muhammadiyah Student Competition (KMM)',
                award_1_sub: 'UI/UX Design Competition',
                award_2: 'Top 10 Indonesian Finalists in Asean International Student Competition (AISC)',
                award_2_sub: 'Business model canvas competition',
                cert_title: 'CERTIFICATIONS // VALIDATED',
                tools_title: 'TOOLS & TECHNOLOGIES',
                quote_p1: 'if you lose, its not over.',
                quote_p2: 'if you stop then it will be over.',
                system_philosophy: 'SYSTEM_PHILOSOPHY',
                btn_return: 'RETURN_TO_INTERFACE',
                transmission_complete: 'TRANSMISSION_COMPLETE',
                success_title: 'SUCCESS',
                success_desc: 'Payload successfully delivered to target coordinates. Encryption secure. Connection terminated.',
                uploading: 'UPLOADING_DATA...',
                verified_node: 'VERIFIED_NODE',
                skill_h1: 'UI Architecture', skill_h2: 'UX Research', skill_h3: 'Design Systems', skill_h4: 'Interactive Prototyping', skill_h5: 'Visual Design', skill_h6: 'Web Development',
                skill_s1: 'Creative Thinking', skill_s2: 'Team Leadership', skill_s3: 'Strategic Planning', skill_s4: 'Problem Solving', skill_s5: 'Communication', skill_s6: 'User Empathy',
                cert_1_title: 'Junior Graphic Designer', cert_1_org: 'BNSP', cert_1_date: 'October 2025',
                cert_2_title: 'Professional Certificate', cert_2_org: 'EnglishScore', cert_2_date: 'September 2024',
                cert_3_title: 'Intro to UI/UX Gold', cert_3_org: 'Skilvul', cert_3_date: 'July 2024',
                cert_4_title: 'User Experience Design, User Interface Design, UX Writing', cert_4_org: 'MySkill', cert_4_date: 'July 2024',
                ticket_mission_title: 'Mission Credentials',
                ticket_issue_date: 'Issue_Date',
                ticket_passenger: 'Passenger_Ident',
                ticket_destination: 'Destination_Node',
                ticket_payload: 'Payload_Manifest',
                ticket_auth: 'Authentication_Scan',
                ticket_status: 'Access_Status',
                ticket_granted: 'GRANTED',
                btn_download_pass: 'DOWNLOAD_PASS',
                btn_close_interface: 'CLOSE_INTERFACE',
                btn_profile: 'SYSTEM_PROFILE',
                profile_title: 'INDIVIDUAL_DATA_REPORT',
                profile_subtitle: 'BIOMETRIC & PROFESSIONAL CLEARANCE',
                btn_download_profile: 'EXPORT_PDF',
                btn_close_profile: 'EXIT_REPORT',
                label_bio: '01_CORE_BIOGRAPHY',
                label_skills: '02_SKILLS_MATRIX',
                label_achievements: '03_ACHIEVEMENTS',
                label_exp: '04_DEPLOYMENT_HISTORY',
                label_certs: '05_VALIDATED_CERTIFICATIONS',
                label_projects: '06_PROJECT_INVENTORY',
                label_tech: 'TECHNICAL_SPECIFICATIONS',
                label_report_no: 'REPORT NO.',
                label_reg_id: 'REGISTRATION ID',
                label_reg_date: 'REGISTRATION DATE',
                label_initial_clearance: 'INITIAL CLEARANCE',
                label_approval_code: 'APPROVAL CODE',
                label_owner_name: 'NAME OF OWNER',
                label_designation: 'PRIMARY DESIGNATION',
                label_address: 'ADDRESS OF OWNER',
                label_period: 'PERIOD',
                label_status: 'STATUS',
                label_verified_asset: 'VERIFIED ASSET REPOSITORY',
                label_annex: 'ANNEX_A',
                label_footnote: 'REPORT_FOOTNOTE',
                label_auth_signature: 'AUTHORIZED SIGNATURE',
                label_address_val: 'TANGERANG, BANTEN, INDONESIA // COORDINATES: 6.1783° S, 106.6319° E',
                label_individual_profile: 'Individual Profile',
                label_recovery_id: 'RECOVERY_ID',
                label_scan: 'SCAN_FOR_DECRYPTION',
                label_node: 'NODE_CLEARANCE_A1',
                label_checksum: 'CHECKSUM',
                label_timestamp: 'TIMESTAMP',
                label_ministry: 'MINISTRY_OF_DESIGN',
                label_record: 'RECORD_STREAM_LATEST',
                label_project_assets: 'PROJECT_ASSETS',
                label_doc_ref: 'DOC_REFERENCE',
                label_pending: 'PENDING_VERIFICATION',
                label_footnote_text: 'THE INDIVIDUAL IDENTIFIED AS GILANG YOGA PRATAMA HAS SUCCESSFULLY COMPLETED THE ASSET CLEARANCE PROTOCOL. ALL DIGITAL ENTITIES LISTED IN THIS REPOSITORY HAVE BEEN VERIFIED FOR ARCHITECTURAL INTEGRITY AND USER-CENTRIC ALIGNMENT.',
                label_disclaimer: 'The information contained is matched against the Ministry\'s database and approved.'
            },
            ID: {
                hero_title: 'UI/UX',
                hero_subtitle: 'DESAINER',
                hero_protocol: 'PROTOKOL: DESAIN_OS_01',
                about_title: 'Tentang Saya',
                about_p1: 'mari bangun proyek bersama dan buat menjadi luar biasa',
                about_p2: 'Saya adalah mahasiswa lulusan baru Teknik Informatika di Universitas Muhammadiyah Magelang. Saya memiliki ketertarikan pada proses riset pengalaman pengguna (UX research) dan desain antarmuka pengguna (UI design). Ketertarikan saya pada pengembangan perangkat lunak telah membawa saya memenangkan beberapa penghargaan dalam kompetisi desain UI/UX dan riset pengguna.\n\nDalam proses pengembangan desain aplikasi, saya lebih menekankan pada metode desain yang berpusat pada pengguna (user centered design) yang dapat meningkatkan pengalaman pengguna dan mendorong hasil yang diharapkan. Mahir dalam alat desain seperti Figma, Adobe Illustrator, dan Canva. Saya juga senang menemukan hal-hal baru yang dapat meningkatkan kualitas soft skill dan hard skill saya.',
                skills_title: 'Hard & Soft Skill',
                work_title: 'Karya Unggulan',
                contact_title: 'Bangun Koneksi',
                btn_resume: 'UNDUH_RESUME',
                btn_connect: 'HUBUNGKAN_TERMINAL',
                btn_archive: 'LIHAT_DATABASE',
                btn_certs: 'LIHAT_SERTIFIKASI',
                nav_about: 'TENTANG',
                nav_work: 'KARYA',
                nav_contact: 'KONTAK',
                system_outro: 'SISTEM_AKHIR',
                footer_title_1: 'Mari bangun',
                footer_title_2: 'masa depan',
                footer_title_3: 'bersama.',
                footer_desc: 'Merancang pengalaman digital di persimpangan antara emosi manusia dan presisi mesin.',
                projects_back: 'KEMBALI_KE_BERANDA',
                projects_title: 'Database Proyek',
                projects_view: 'LIHAT_PROYEK',
                status_accessed: 'STATUS: DIAKSES',
                stat_exp: 'SIKLUS_PENGALAMAN',
                stat_proj: 'DATA_PROYEK',
                stat_nodes: 'NODE_GLOBAL',
                stat_awards: 'PENGHARGAAN',
                exp_title: 'Pengalaman',
                exp_present: 'Sekarang',
                hard_skills: 'KETERAMPILAN_TEKNIS // SISTEM',
                soft_skills: 'KETERAMPILAN_LUNAK // KOGNITIF',
                comms_channel: 'SALURAN_KOMUNIKASI',
                comms_desc: 'Saat ini tersedia untuk kolaborasi desain taktis tingkat tinggi dan misi lepas.',
                enc_secure: 'ENKRIPSI: AMAN',
                status_awaiting: 'STATUS: MENUNGGU_INPUT',
                ident_name: 'IDENTITAS_NAMA',
                name_input: 'Nama Anda',
                ident_mail: 'IDENTITAS_EMAIL',
                addr_input: 'Email Anda',
                payload_msg: 'PESAN_PAYLOAD',
                desc_mission: 'Pesan Anda',
                edu_awards_title: 'Akademik & Penghargaan',
                edu_title: 'Penghargaan & Prestasi',
                edu_degree: 'Teknik Informatika',
                edu_uni: 'Universitas Muhammadiyah Magelang',
                edu_desc: 'Mahasiswa Teknik Informatika dengan IPK 3.80 yang aktif mengembangkan keterampilan melalui kegiatan ilmiah, seminar, dan keterlibatan akademis. Memiliki minat yang kuat di bidang UI/UX dan konsisten mengikuti pelatihan serta diskusi untuk memperkuat pemahaman konseptual dan keterampilan praktis dalam merancang solusi digital yang berpusat pada pengguna.',
                award_1: 'Peraih Medali Perak dalam Kompetisi Mahasiswa Muhammadiyah (KMM) 2023',
                award_1_sub: 'Kompetisi Desain UI/UX',
                award_2: 'Top 10 Finalis Indonesia di Asean International Student Competition (AISC)',
                award_2_sub: 'Kompetisi Business Model Canvas',
                cert_title: 'SERTIFIKASI // TERVALIDASI',
                tools_title: 'ALAT & TEKNOLOGI',
                quote_p1: 'jika kamu kalah, itu belum berakhir.',
                quote_p2: 'jika kamu berhenti maka itu akan berakhir.',
                system_philosophy: 'FILOSOFI_SISTEM',
                btn_return: 'KEMBALI_KE_ANTARMUKA',
                transmission_complete: 'TRANSMISI_LENGKAP',
                success_title: 'BERHASIL',
                success_desc: 'Payload berhasil dikirim ke koordinat target. Enkripsi aman. Koneksi diputuskan.',
                uploading: 'MENGUNGGAH_DATA...',
                verified_node: 'NODE_TERVERIFIKASI',
                skill_h1: 'Arsitektur UI', skill_h2: 'Riset UX', skill_h3: 'Sistem Desain', skill_h4: 'Prototipe Interaktif', skill_h5: 'Desain Visual', skill_h6: 'Pengembangan Web',
                skill_s1: 'Berpikir Kreatif', skill_s2: 'Kepemimpinan Tim', skill_s3: 'Perencanaan Strategis', skill_s4: 'Penyelesaian Masalah', skill_s5: 'Komunikasi', skill_s6: 'Empati Pengguna',
                cert_1_title: 'Desainer Grafis Junior', cert_1_org: 'BNSP', cert_1_date: 'Oktober 2025',
                cert_2_title: 'Sertifikat Profesional', cert_2_org: 'EnglishScore', cert_2_date: 'September 2024',
                cert_3_title: 'Intro to UI/UX Gold', cert_3_org: 'Skilvul', cert_3_date: 'Juli 2024',
                cert_4_title: 'Desain Pengalaman Pengguna, Desain Antarmuka, Penulisan UX', cert_4_org: 'MySkill', cert_4_date: 'Juli 2024',
                ticket_mission_title: 'Kredensial Misi',
                ticket_issue_date: 'Tanggal_Terbit',
                ticket_passenger: 'Identitas_Penumpang',
                ticket_destination: 'Node_Tujuan',
                ticket_payload: 'Manifes_Muatan',
                ticket_auth: 'Pemindaian_Otentikasi',
                ticket_status: 'Status_Akses',
                ticket_granted: 'DIIZINKAN',
                btn_download_pass: 'UNDUH_PAS',
                btn_close_interface: 'TUTUP_ANTARMUKA',
                btn_profile: 'PROFIL_SISTEM',
                profile_title: 'LAPORAN_DATA_INDIVIDU',
                profile_subtitle: 'KLERENS_BIOMETRIK & PROFESIONAL',
                btn_download_profile: 'EKSPOR_PDF',
                btn_close_profile: 'KELUAR_LAPORAN',
                label_bio: '01_BIOGRAFI_UTAMA',
                label_skills: '02_MATRIKS_KEMAMPUAN',
                label_achievements: '03_PENCAPAIAN',
                label_exp: '04_RIWAYAT_PENEMPATAN',
                label_certs: '05_SERTIFIKASI_TERVALIDASI',
                label_projects: '06_INVENTARIS_PROYEK',
                label_tech: 'SPESIFIKASI_TEKNIS',
                label_report_no: 'NOMOR LAPORAN',
                label_reg_id: 'ID REGISTRASI',
                label_reg_date: 'TANGGAL REGISTRASI',
                label_initial_clearance: 'KLERENS AWAL',
                label_approval_code: 'KODE PERSETUJUAN',
                label_owner_name: 'NAMA PEMILIK',
                label_designation: 'PENETAPAN UTAMA',
                label_address: 'ALAMAT PEMILIK',
                label_period: 'PERIODE',
                label_status: 'STATUS',
                label_verified_asset: 'REPOSITORI ASET TERVERIFIKASI',
                label_annex: 'LAMPIRAN_A',
                label_footnote: 'CATATAN_LAPORAN',
                label_auth_signature: 'TANDA TANGAN OTORITAS',
                label_address_val: 'TANGERANG, BANTEN, INDONESIA // KOORDINAT: 6.1783° S, 106.6319° E',
                label_individual_profile: 'Profil Individu',
                label_recovery_id: 'ID_PEMULIHAN',
                label_scan: 'PINDAI_DEKRIPSI',
                label_node: 'IZIN_NODE_A1',
                label_checksum: 'CHECKSUM',
                label_timestamp: 'TIMESTAMP',
                label_ministry: 'KEMENTERIAN_DESAIN',
                label_record: 'REKAMAN_TERBARU',
                label_project_assets: 'ASET_PROYEK',
                label_doc_ref: 'REFERENSI_DOK',
                label_pending: 'MENUNGGU_VERIFIKASI',
                label_footnote_text: 'INDIVIDU YANG TERIDENTIFIKASI SEBAGAI GILANG YOGA PRATAMA TELAH BERHASIL MENYELESAIKAN PROTOKOL KLERENS ASET. SEMUA ENTITAS DIGITAL YANG TERCANTUM DALAM REPOSITORI INI TELAH DIVERIFIKASI UNTUK INTEGRITAS ARSITEKTUR DAN KESELARASAN YANG BERPUSAT PADA PENGGUNA.',
                label_disclaimer: 'Informasi yang tercantum dicocokkan dengan database Kementerian dan disetujui.'
            },
            JP: {
                hero_title: 'UI/UX',
                hero_subtitle: 'デザイナー',
                hero_protocol: 'プロトコル: デザイン_OS_01',
                about_title: '私について',
                about_p1: '一緒にプロジェクトを築き、素晴らしいものにしましょう',
                about_p2: '私はマゲラン・ムハマディヤ大学の情報工学部の新卒生です。ユーザーエクスペリエンス調査とユーザーインターフェース設計のプロセスに興味があります。ソフトウェア開発への関心から、UI/UXデザインやユーザー調査のコンペティションでいくつかの賞を受賞しました。\n\nアプリケーション設計開発プロセスでは、ユーザーエクスペリエンスを向上させ、期待される結果を促進できるユーザー中心設計手法に重点を置いています。Figma、Adobe Illustrator、Canvaなどのデザインツールに精通しています。また、ソフトスキルとハードスキルの質を向上させることができる新しい発見を楽しんでいます。',
                skills_title: 'スキルと能力',
                work_title: '注目の作品',
                contact_title: '接続を確立する',
                btn_resume: '履歴書をダウンロード',
                btn_connect: 'ターミナル接続',
                btn_archive: 'データベースを表示',
                btn_certs: '資格を表示',
                nav_about: '概要',
                nav_work: '作品',
                nav_contact: '連絡先',
                system_outro: 'システム終了',
                footer_title_1: '共に',
                footer_title_2: '未来',
                footer_title_3: 'を創りましょう。',
                footer_desc: '人間の感情と機械の精密さが交差するデジタル体験を構築します。',
                projects_back: 'ホームに戻る',
                projects_title: 'プロジェクトデータベース',
                projects_view: 'プロジェクトを表示',
                status_accessed: 'ステータス：アクセス済み',
                stat_exp: '経験サイクル',
                stat_proj: 'データプロジェクト',
                stat_nodes: 'グローバルノード',
                stat_awards: '獲得アワード',
                exp_title: '経歴',
                exp_present: '現在',
                hard_skills: 'ハードスキル // システム',
                soft_skills: 'ソフトスキル // 認知',
                comms_channel: '通信チャンネル',
                comms_desc: '高度な戦術的デザインコラボレーションやフリーランスのミッションに現在対応可能です。',
                enc_secure: '暗号化：安全',
                status_awaiting: 'ステータス：入力待ち',
                ident_name: '識別名',
                name_input: 'お名前',
                ident_mail: 'メール識別',
                addr_input: 'メールアドレス',
                payload_msg: 'メッセージデータ',
                desc_mission: 'メッセージを入力',
                edu_awards_title: '教育と受賞歴',
                edu_title: '受賞歴と実績',
                edu_degree: '情報工学',
                edu_uni: 'ムハマディヤ・マゲラン大学',
                edu_desc: 'GPA 3.80の情報工学の学生で、科学的活動、セミナー、学術的な取り組みを通じてスキルを積極的に開発しています。UI/UXに強い関心を持ち、ユーザー中心のデジタルソリューションを設計するための概念的理解と実践的スキルの両方を強化するために、トレーニングや議論に一貫して参加しています。',
                award_1: '2023年ムハマディヤ学生コンペティション（KMM）銀メダル受賞',
                award_1_sub: 'UI/UXデザインコンペティション',
                award_2: 'アセアン国際学生コンペティション（AISC）インドネシアトップ10ファイナリスト',
                award_2_sub: 'ビジネスモデルキャンバスコンペティション',
                cert_title: '認証 // 確認済み',
                tools_title: 'ツールとテクノロジー',
                quote_p1: '負けても終わりではない。',
                quote_p2: 'やめてしまったら終わりだ。',
                system_philosophy: 'システム哲学',
                btn_return: 'インターフェースに戻る',
                transmission_complete: '送信完了',
                success_title: '成功',
                success_desc: 'ペイロードはターゲット座標に正常に配信されました。暗号化は安全です。接続が終了しました。',
                uploading: 'データをアップロード中...',
                verified_node: '認証済みノード',
                skill_h1: 'UIアーキテクチャ', skill_h2: 'UXリサーチ', skill_h3: 'デザインシステム', skill_h4: 'プロトタイプ制作', skill_h5: 'ビジュアルデザイン', skill_h6: 'ウェブ開発',
                skill_s1: 'クリエイティブシンキング', skill_s2: 'チームリーダーシップ', skill_s3: '戦略計画', skill_s4: '問題解決', skill_s5: 'コミュニケーション', skill_s6: 'ユーザー共感',
                cert_1_title: 'ジュニアグラフィックデザイナー', cert_1_org: 'BNSP', cert_1_date: '2025年10月',
                cert_2_title: '専門資格証', cert_2_org: 'EnglishScore', cert_2_date: '2024年9月',
                cert_3_title: 'Intro to UI/UX Gold', cert_3_org: 'Skilvul', cert_3_date: '2024年7月',
                cert_4_title: 'ユーザーエクスペリエンスデザイン、ユーザーインターフェースデザイン、UXライティング', cert_4_org: 'MySkill', cert_4_date: '2024年7月',
                ticket_mission_title: 'ミッション資格情報',
                ticket_issue_date: '発行日',
                ticket_passenger: '乗客識別',
                ticket_destination: '目的地ノード',
                ticket_payload: 'ペイロードマニフェスト',
                ticket_auth: '認証スキャン',
                ticket_status: 'アクセスステータス',
                ticket_granted: '承認済み',
                btn_download_pass: 'パスをダウンロード',
                btn_close_interface: 'インターフェースを閉じる',
                btn_profile: 'システムプロファイル',
                profile_title: '個人データレポート',
                profile_subtitle: '生体認証および専門家承認',
                btn_download_profile: 'PDFエクスポート',
                btn_close_profile: 'レポートを閉じる',
                label_bio: '01_主要経歴',
                label_skills: '02_スキルマトリックス',
                label_achievements: '03_実績',
                label_address_val: 'インドネシア、バンテン、タンゲラン // 座標: 6.1783° S, 106.6319° E',
                label_exp: '04_配属履歴',
                label_certs: '05_検証済み資格',
                label_projects: '06_プロジェクト目録',
                label_tech: '技術仕様',
                label_report_no: '報告番号',
                label_reg_id: '登録番号',
                label_reg_date: '登録年月日',
                label_initial_clearance: '初度承認年月',
                label_approval_code: '承認番号',
                label_owner_name: '所有者の氏名又は名称',
                label_designation: '専門指定',
                label_address: '所有者の住所',
                label_period: '期間',
                label_status: '状態',
                label_verified_asset: '承認済みアセットリポジトリ',
                label_annex: '付録_A',
                label_footnote: '報告書備考',
                label_auth_signature: '承認署名',
                label_individual_profile: '個人承認証明書',
                label_recovery_id: '登録識別番号',
                label_scan: '復号化スキャン',
                label_node: 'ノード承認_A1',
                label_checksum: 'チェックサム',
                label_timestamp: 'タイムスタンプ',
                label_ministry: 'デザイン省',
                label_record: '最新記録ストリーム',
                label_project_assets: 'プロジェクト資産',
                label_doc_ref: 'ドキュメント参照',
                label_pending: '検証待ち',
                label_footnote_text: 'ギラン・ヨガ・プラタマとして特定された個人は、アセット承認プロトコルを正常に完了しました。このリポジトリにリストされているすべてのデジタルエンティティは、アーキテクチャの整合性とユーザー中心のアラインメントについて検証されています。',
                label_disclaimer: '記載されている事項は、当省のデータベースと照合され、承認されました。'
            }
        },
        t(key) {
            return this.translations[this.currentLang][key] || key;
        },
        parseT(data) {
            if (!data) return '';
            try {
                let obj = typeof data === 'string' ? JSON.parse(data) : data;
                if (typeof obj === 'object' && obj !== null) {
                    const lang = this.currentLang || 'EN';
                    return obj[lang] || obj[lang.toUpperCase()] || obj[lang.toLowerCase()] || obj['EN'] || obj['en'] || Object.values(obj)[0] || '';
                }
                return data;
            } catch(e) {
                return data;
            }
        }
      }">

    <!-- Sci-Fi Preloader -->
    <div x-show="loading" 
         x-transition:leave="transition ease-in duration-1000" 
         x-transition:leave-start="opacity-100" 
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-[100] bg-[#0A0A0A] flex flex-col items-center justify-center p-10">
        
        <div class="w-full max-w-lg relative z-10">
            <!-- HUD Frame -->
            <div class="absolute -top-6 -left-6 md:-top-12 md:-left-12 w-12 h-12 md:w-24 md:h-24 border-t border-l opacity-30" :class="progress >= 100 ? 'border-cyber-green' : 'border-japanese-red'"></div>
            <div class="absolute -bottom-6 -right-6 md:-bottom-12 md:-right-12 w-12 h-12 md:w-24 md:h-24 border-b border-r opacity-30" :class="progress >= 100 ? 'border-cyber-green' : 'border-japanese-red'"></div>
            
            <!-- Terminal Text -->
            <div class="boot-sequence space-y-2 mb-8 font-mono relative">
                <div class="flex items-center space-x-3">
                    <span class="w-2 h-2 animate-pulse" :class="progress >= 100 ? 'bg-cyber-green' : 'bg-japanese-red'"></span>
                    <span class="text-[10px] tracking-[0.3em] uppercase transition-colors duration-500" :class="progress >= 100 ? 'text-cyber-green' : 'text-japanese-red'">System_Boot_Sequence</span>
                </div>
                <div class="text-white/40 text-[9px] uppercase tracking-widest leading-loose">
                    <p x-show="step >= 1">> Initializing Core_Modules...</p>
                    <p x-show="step >= 2">> Calibrating Design_Nodes...</p>
                    <p x-show="step >= 3">> Verifying Identity_Protocols...</p>
                    <p x-show="step >= 4">> Establishing Uplink: Gilang_Yoga...</p>
                </div>
            </div>

            <!-- Progress Bar -->
            <div class="relative w-full h-px bg-white/10 overflow-hidden">
                <div class="loading-bar absolute top-0 left-0 h-full" :class="progress >= 100 ? 'bg-cyber-green shadow-[0_0_10px_#00FF41]' : 'bg-japanese-red shadow-[0_0_10px_#E60012]'" :style="`width: ${progress}%`"></div>
            </div>
            
            <div class="flex justify-between items-center mt-4">
                <span class="font-mono text-[8px] tracking-[0.4em] transition-colors duration-500" :class="progress >= 100 ? 'text-cyber-green' : 'text-japanese-red'" x-text="progress + '%'"></span>
                <span class="text-white/20 font-mono text-[8px] tracking-[0.4em]" x-text="step >= 4 ? 'ACCESS_GRANTED' : 'AUTHORIZING...'"></span>
            </div>
        </div>
    </div>

    <!-- Main Content wrapper -->
    <div x-show="!loading" x-cloak x-transition:enter="transition ease-out duration-1000" x-transition:enter-start="opacity-0 translate-y-4" x-transition:enter-end="opacity-100 translate-y-0">
        <div id="app">
            <!-- Header / Navigation -->
            <header :class="{ 
                    'py-4 border-b border-gray-100/50': scrolled, 
                    'bg-transparent py-8': !scrolled,
                    'bg-[#0A0A0A]/95 backdrop-blur-md': scrolled && darkMode,
                    'bg-white/95 backdrop-blur-md': scrolled && !darkMode
                }" class="fixed top-0 left-0 w-full z-50 transition-all duration-500">
                <div class="container mx-auto px-6 flex justify-between items-center">
                    <div class="flex items-center space-x-8">
                        <a href="/" class="text-2xl font-black tracking-tighter uppercase flex items-center">
                            <span class="text-japanese-red mr-1">G</span>PRATAMA<span class="text-japanese-red ml-1">.</span>
                        </a>
                        
                        <!-- Language Switcher -->
                        <div class="hidden lg:flex items-center space-x-3 border-l border-gray-200 pl-8 h-6">
                            <template x-for="lang in ['EN', 'ID', 'JP']">
                                <button 
                                    @click="$dispatch('change-lang', lang)"
                                    :class="{ 'text-japanese-red font-bold': currentLang === lang, 'text-gray-400': currentLang !== lang }"
                                    class="text-[10px] font-mono hover:text-japanese-black transition-colors"
                                    x-text="lang"
                                ></button>
                            </template>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-12">
                        <nav class="hidden lg:flex space-x-10">
                            <a href="/#about" class="text-[10px] font-mono uppercase tracking-[0.2em] hover:text-japanese-red transition-colors flex items-center group">
                                <span class="mr-2 opacity-30 text-[8px] group-hover:opacity-100">01</span><span x-text="t('nav_about')">ABOUT</span>
                            </a>
                            <a href="/#work" class="text-[10px] font-mono uppercase tracking-[0.2em] hover:text-japanese-red transition-colors flex items-center group">
                                <span class="mr-2 opacity-30 text-[8px] group-hover:opacity-100">02</span><span x-text="t('nav_work')">WORK</span>
                            </a>
                            <a href="/#contact" class="text-[10px] font-mono uppercase tracking-[0.2em] hover:text-japanese-red transition-colors flex items-center group">
                                <span class="mr-2 opacity-30 text-[8px] group-hover:opacity-100">03</span><span x-text="t('nav_contact')">CONTACT</span>
                            </a>
                        </nav>

                        <!-- Dark Mode Toggle (Desktop) -->
                        <div class="hidden lg:flex items-center space-x-3 border-l border-gray-200 pl-8">
                            <span class="font-mono text-[8px] tracking-widest uppercase" :class="darkMode ? 'text-japanese-red' : 'text-gray-400'" x-text="darkMode ? 'DARK' : 'LITE'"></span>
                            <button @click="darkMode = !darkMode" class="dark-toggle" :aria-label="darkMode ? 'Switch to Light Mode' : 'Switch to Dark Mode'"></button>
                        </div>

                        <!-- Social Icons -->
                        <div class="hidden lg:flex items-center space-x-4 border-l border-gray-200 pl-8">
                            <a href="https://www.facebook.com/YoshiShimuraSan" target="_blank" class="text-gray-400 hover:text-japanese-red transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                            </a>
                            <a href="https://www.instagram.com/gilangyoga._" target="_blank" class="text-gray-400 hover:text-japanese-red transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.805.249 2.227.412.56.217.96.477 1.38.897.42.42.68.82.897 1.38.163.422.358 1.057.412 2.227.059 1.266.071 1.646.071 4.85s-.012 3.584-.07 4.85c-.054 1.17-.249 1.805-.412 2.227-.217.56-.477.96-.897 1.38-.42.42-.82.68-1.38.897-.422.163-1.057.358-2.227.412-1.266.059-1.646.071-4.85.071s-3.584-.012-4.85-.07c-1.17-.054-1.805-.249-2.227-.412-.56-.217-.96-.477-1.38-.897-.42-.42-.68-.82-.897-1.38-.163-.422-.358-1.057-.412-2.227-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.249-1.805.412-2.227.217-.56.477-.96.897-1.38.42-.42.82-.68 1.38-.897.422-.163 1.057-.358 2.227-.412 1.266-.059 1.646-.071 4.85-.071zM12 0C8.741 0 8.333.014 7.053.072 5.775.132 4.905.333 4.14.63c-.789.306-1.459.717-2.126 1.384S.935 3.35.63 4.14C.333 4.905.131 5.775.072 7.053.012 8.333 0 8.741 0 12s.014 3.667.072 4.947c.06 1.277.261 2.148.558 2.913.306.788.717 1.459 1.384 2.126s1.336 1.079 2.126 1.384c.766.296 1.636.499 2.913.558C8.333 23.986 8.741 24 12 24s3.667-.014 4.947-.072c1.277-.06 2.148-.262 2.913-.558.788-.306 1.459-.718 2.126-1.384s1.079-1.338 1.384-2.126c.296-.765.499-1.636.558-2.913.058-1.28.072-1.687.072-4.947s-.014-3.667-.072-4.947c-.06-1.277-.262-2.149-.558-2.913-.306-.789-.718-1.459-1.384-2.126s-1.338-1.079-2.126-1.384c-.765-.296-1.636-.499-2.913-.558C15.667.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                            </a>
                            <a href="https://www.linkedin.com/in/gilang-yoga-pratama/" target="_blank" class="text-gray-400 hover:text-japanese-red transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.761 0 5-2.239 5-5v-14c0-2.761-2.239-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                            </a>
                            <a href="https://wa.me/6281325001074" target="_blank" class="text-gray-400 hover:text-japanese-red transition-colors">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12.031 0C5.383 0 0 5.385 0 12.035c0 2.12.551 4.186 1.597 6.002L.153 23.36l5.465-1.433A11.96 11.96 0 0012.031 24c6.648 0 12.031-5.385 12.031-12.035S18.679 0 12.031 0zm0 21.986c-1.796 0-3.553-.482-5.093-1.394l-.364-.216-3.782.991.99-3.69-.236-.376A10.021 10.021 0 011.986 12.035C1.986 6.51 6.486 2.015 12.031 2.015c5.545 0 10.045 4.495 10.045 10.02 0 5.526-4.5 10.02-10.045 10.02zm5.502-7.514c-.301-.151-1.785-.881-2.062-.981-.277-.101-.48-.151-.682.151-.202.302-.782.981-.958 1.182-.176.201-.353.226-.655.075-.302-.151-1.275-.471-2.428-1.5-.898-.802-1.504-1.793-1.68-2.095-.176-.302-.019-.465.132-.615.135-.135.302-.352.453-.528.151-.176.202-.302.302-.503.101-.201.051-.377-.025-.528-.076-.151-.682-1.645-.935-2.251-.247-.591-.497-.512-.682-.521-.176-.008-.377-.01-.58-.01-.201 0-.529.076-.806.377-.277.302-1.057 1.03-1.057 2.514 0 1.484 1.082 2.918 1.233 3.12.151.201 2.128 3.245 5.155 4.549.718.31 1.278.495 1.716.634.721.229 1.378.197 1.895.119.58-.088 1.785-.729 2.037-1.433.251-.704.251-1.308.176-1.433-.075-.125-.277-.201-.58-.352z"/></svg>
                            </a>
                        </div>
                    </div>
    
                    <div class="lg:hidden flex items-center">
                        <!-- Mobile Menu Toggle -->
                        <button class="text-japanese-black p-2" @click="mobileMenuOpen = true">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 8h16M4 16h16"></path></svg>
                        </button>
                    </div>
                </div>
            </header>

            <!-- Mobile Menu Overlay -->
            <div x-show="mobileMenuOpen" 
                 x-cloak
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 translate-x-full"
                 x-transition:enter-end="opacity-100 translate-x-0"
                 x-transition:leave="transition ease-in duration-300"
                 x-transition:leave-start="opacity-100 translate-x-0"
                 x-transition:leave-end="opacity-0 translate-x-full"
                 class="fixed inset-0 z-[100] bg-white flex flex-col p-8">
                
                <div class="flex justify-between items-center mb-16">
                    <span class="text-xl font-black tracking-tighter uppercase"><span class="text-japanese-red">G</span>PRATAMA</span>
                    <button @click="mobileMenuOpen = false" class="text-japanese-black p-2">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <nav class="flex flex-col space-y-8">
                    <a href="/#about" @click="mobileMenuOpen = false" class="text-4xl font-black uppercase tracking-tighter hover:text-japanese-red transition-colors" x-text="t('nav_about')"></a>
                    <a href="/#work" @click="mobileMenuOpen = false" class="text-4xl font-black uppercase tracking-tighter hover:text-japanese-red transition-colors" x-text="t('nav_work')"></a>
                    <a href="/#contact" @click="mobileMenuOpen = false" class="text-4xl font-black uppercase tracking-tighter hover:text-japanese-red transition-colors" x-text="t('nav_contact')"></a>
                </nav>

                <div class="mt-auto pt-12 border-t border-gray-100">
                    <p class="text-[10px] font-mono uppercase tracking-[0.4em] text-gray-400 mb-6">SELECT_LANGUAGE</p>
                    <div class="flex space-x-6 mb-8">
                        <template x-for="lang in ['EN', 'ID', 'JP']">
                            <button 
                                @click="$dispatch('change-lang', lang); mobileMenuOpen = false"
                                :class="{ 'text-japanese-red font-bold underline': currentLang === lang, 'text-gray-400': currentLang !== lang }"
                                class="text-sm font-mono uppercase tracking-widest"
                                x-text="lang"
                            ></button>
                        </template>
                    </div>
                    <!-- Dark Mode Toggle (Mobile) -->
                    <div class="flex items-center space-x-4">
                        <span class="font-mono text-[10px] tracking-widest uppercase text-gray-400">DISPLAY_MODE</span>
                        <button @click="darkMode = !darkMode" class="dark-toggle"></button>
                        <span class="font-mono text-[9px] tracking-widest uppercase" :class="darkMode ? 'text-japanese-red' : 'text-gray-400'" x-text="darkMode ? 'DARK_MODE' : 'LITE_MODE'"></span>
                    </div>
                </div>
            </div>
    
            <main>
                @yield('content')
            </main>
    
            <!-- Footer -->
            <footer class="bg-japanese-black text-white py-24 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-full h-px bg-white/10"></div>
                
                <!-- Background Logo -->
                <div class="absolute right-0 top-1/2 -translate-y-1/2 translate-x-1/4 opacity-[0.05] pointer-events-none z-0">
                    <img src="{{ asset('images/logo.png') }}" class="w-80 h-80 md:w-[40rem] md:h-[40rem] object-contain brightness-0 invert">
                </div>
                <div class="container mx-auto px-6 relative z-10">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                        <div>
                            <span class="text-japanese-red font-mono text-[10px] uppercase tracking-widest mb-6 block" x-text="t('system_outro')"></span>
                            <h2 class="text-3xl md:text-5xl font-black uppercase tracking-tighter mb-8 leading-none">
                                <span x-text="t('footer_title_1')"></span> <br> <span class="text-japanese-red" x-text="t('footer_title_2')"></span> <span x-text="t('footer_title_3')"></span>
                            </h2>
                            <p class="text-gray-400 font-medium max-w-sm" x-text="t('footer_desc')"></p>
                        </div>
                        <div class="flex flex-col items-start md:items-end">
                            <div class="space-y-6 text-left md:text-right w-full">
                                <p class="text-[10px] font-mono uppercase tracking-[0.5em] text-gray-500">COMMS_LINK</p>
                                <p class="text-xl md:text-2xl font-black uppercase tracking-tighter break-all">gilangy538@gmail.com</p>
                                <div class="flex space-x-8 justify-start md:justify-end pt-6">
                                    <a href="https://www.facebook.com/YoshiShimuraSan" target="_blank" class="text-xs font-mono hover:text-japanese-red transition-colors">FB</a>
                                    <a href="https://www.linkedin.com/in/gilang-yoga-pratama/" target="_blank" class="text-xs font-mono hover:text-japanese-red transition-colors">LNKD</a>
                                    <a href="https://www.instagram.com/gilangyoga._" target="_blank" class="text-xs font-mono hover:text-japanese-red transition-colors">INST</a>
                                    <a href="https://wa.me/6281325001074" target="_blank" class="text-xs font-mono hover:text-japanese-red transition-colors">WA</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-24 pt-12 border-t border-white/5 flex flex-col md:flex-row justify-between text-[8px] font-mono uppercase tracking-[0.5em] text-gray-600">
                        <p>&copy; {{ date('Y') }} G-PRATAMA // DESIGN_OS_01</p>
                        <p>STATUS: OPERATIONAL</p>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://unpkg.com/aos@next/dist/aos.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            AOS.init({
                duration: 800,
                once: false, // Allow animations to repeat when scrolling back up
                offset: 50,
                easing: 'ease-in-out-sine'
            });
        });
    </script>
</body>
</html>
