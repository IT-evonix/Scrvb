<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    */

    'contact' => [
        'email' => 'info@scrvb.siu.edu.in',
        'phone' => '+020 XXXXXXXX',
        'phone_href' => 'tel:+02000000000',
        'address' => '5th Floor, Symbiosis Medical College For Women (SMCW) Building, Hill Base Campus, Symbiosis International University (SIU), Gram: Lavale, Tal: Mulshi, Dist: Pune Maharashtra, Pune - 412115, India.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Primary Navigation
    |--------------------------------------------------------------------------
    */

    'nav' => [
        ['label' => 'Home', 'route' => 'home'],
        ['label' => 'About Us', 'route' => 'about'],
        ['label' => 'Research', 'route' => 'research'],
        ['label' => 'Facilities', 'route' => 'facilities'],
        ['label' => 'Services', 'route' => 'services'],
        ['label' => 'Collaborations', 'route' => 'collaborations'],
        ['label' => 'Faculty', 'route' => 'faculty'],
        ['label' => 'Contact Us', 'route' => 'contact'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer Menus
    |--------------------------------------------------------------------------
    */

    'footer_menus' => [
        [
            'title' => 'Main Menu',
            'links' => [
                ['label' => 'Home', 'route' => 'home'],
                ['label' => 'About Us', 'route' => 'about'],
                ['label' => 'Research', 'route' => 'research'],
                ['label' => 'Facilities', 'route' => 'facilities'],
                ['label' => 'Services', 'route' => 'services'],
            ],
        ],
        [
            'title' => 'Other Menu',
            'links' => [
                ['label' => 'Faculty', 'route' => 'faculty'],
                ['label' => 'Careers', 'route' => 'contact'],
                ['label' => 'Contact Us', 'route' => 'contact'],
                ['label' => 'Privacy Policy', 'url' => '#'],
                ['label' => 'Terms & Condition', 'url' => '#'],
            ],
        ],
        [
            'title' => 'Quick Links',
            'links' => [
                ['label' => 'SIU', 'url' => '#'],
                ['label' => 'SCRI', 'url' => '#'],
                ['label' => 'SMCW & SUHRC', 'url' => '#'],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Home: Scientific Research Focus
    |--------------------------------------------------------------------------
    */

    'focus_areas' => [
        ['label' => 'Vaccine Research and Development', 'icon' => 'focus-vaccine.svg'],
        ['label' => 'Bioprocessing and purification', 'icon' => 'focus-bioprocessing.svg'],
        ['label' => 'Protein Characterization', 'icon' => 'focus-protein.svg'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Home: Industry Collaboration & R&D Support
    |--------------------------------------------------------------------------
    */

    'industry_cards' => [
        [
            'icon' => 'card-requirements.svg',
            'title' => 'Understanding Industry Requirements',
            'description' => 'Gaining a clear understanding of research objectives, industry needs and specific technical requirements.',
        ],
        [
            'icon' => 'card-consultation.svg',
            'title' => 'Scientific Consultation & Feasibility Assessment',
            'description' => 'Evaluating scientific objectives, technical feasibility and available resources and capabilities.',
        ],
        [
            'icon' => 'card-analysis.svg',
            'title' => 'Analysis & Scientific Evaluation',
            'description' => 'Conducting analytical assessments, interpreting experimental data and providing comprehensive scientific reports.',
        ],
        [
            'icon' => 'card-planning.svg',
            'title' => 'Collaborative R & D Planning',
            'description' => 'Developing a tailored research plan outlining the project scope, methodologies, timelines and expected deliverables.',
        ],
        [
            'icon' => 'card-execution.svg',
            'title' => 'Research & Technical Execution',
            'description' => 'Delivering specialized support in bioprocess development, purification and protein characterization to address defined research objectives.',
        ],
        [
            'icon' => 'card-ongoing.svg',
            'title' => 'Ongoing R&D Collaboration',
            'description' => 'Supporting continued research, process optimization, technology development and future collaborative opportunities.',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Home: Facilities
    |--------------------------------------------------------------------------
    */

    'facilities' => [
        ['label' => 'Bioengineering Bioreactor', 'image' => 'facility-bioreactor.jpg', 'fit' => 'cover'],
        ['label' => 'Sartorius TFF System', 'image' => 'facility-sartorius.jpg', 'fit' => 'fill'],
        ['label' => 'Octet BLI System', 'image' => 'facility-octet.jpg', 'fit' => 'cover'],
        ['label' => 'Agilent LC-MS', 'image' => 'facility-agilent.jpg', 'fit' => 'cover'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Home: News & Updates
    |--------------------------------------------------------------------------
    */

    'news' => [
        [
            'slug' => 'antimicrobial-drug-resistance',
            'type' => 'News',
            'title' => 'Antimicrobial drug resistance',
            'description' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque...',
            'image' => 'news-antimicrobial.png',
            'button' => 'light',
            'date' => '18 November 2026',
            'time' => '10:00 AM - 1:00 PM',
            'location' => 'SCRVB Seminar Hall, 5th Floor, SMCW Building, Lavale, Pune',
            'body' => [
                'Antimicrobial resistance is one of the most urgent public health challenges of our time. At SCRVB, our researchers are investigating how drug-resistant pathogens evolve, spread and evade existing therapies, with a focus on identifying new targets for vaccines and biologics.',
                'Through advanced bioprocessing, protein characterization and molecular surveillance, our team is building a deeper understanding of resistance mechanisms in clinically important bacteria. This work supports the development of next-generation interventions that can stay ahead of emerging resistant strains.',
                'The centre continues to collaborate with hospitals, academic institutions and industry partners to translate laboratory findings into practical solutions that strengthen antimicrobial stewardship and protect communities.',
            ],
            'highlights' => [
                'Mapping resistance patterns in priority bacterial pathogens',
                'Identifying novel vaccine and biologic targets',
                'Translational research with clinical and industry partners',
                'Strengthening antimicrobial stewardship through evidence-based insights',
            ],
        ],
        [
            'slug' => 'viral-infectious-diseases',
            'type' => 'Event',
            'title' => 'Viral infectious diseases',
            'description' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque...',
            'image' => 'news-viral.png',
            'button' => 'light',
            'date' => '05 December 2026',
            'time' => '09:30 AM - 04:00 PM',
            'location' => 'Auditorium, Symbiosis Medical College for Women (SMCW), Lavale, Pune',
            'body' => [
                'SCRVB is hosting a focused symposium on viral infectious diseases, bringing together scientists, clinicians and public health experts to discuss emerging viral threats and the next generation of vaccine platforms.',
                'The programme will cover rapid diagnostics, vaccine design, host immune responses and preparedness strategies for outbreaks. Speakers will share insights from ongoing research and real-world public health responses.',
                'Attendees will have the opportunity to engage with leading researchers during interactive sessions and explore opportunities for collaborative research and industry partnerships.',
            ],
            'highlights' => [
                'Expert talks on emerging viral threats',
                'Panel discussion on next-generation vaccine platforms',
                'Interactive session on pandemic preparedness',
                'Networking with researchers and industry leaders',
            ],
        ],
        [
            'slug' => 'host-pathogen-interactions',
            'type' => 'News',
            'title' => 'Host-pathogen interactions',
            'description' => 'Sed ut perspiciatis unde omnis iste natus error sit voluptatem accusantium doloremque...',
            'image' => 'news-host.png',
            'button' => 'light',
            'date' => '27 October 2026',
            'time' => '11:00 AM - 12:30 PM',
            'location' => 'SCRVB Research Lab, 5th Floor, SMCW Building, Lavale, Pune',
            'body' => [
                'Understanding how pathogens interact with host cells is central to developing effective vaccines and biological therapies. SCRVB researchers are using advanced molecular and cellular approaches to map these interactions in detail.',
                'Our work explores how pathogens attach, enter and manipulate host cells, and how the immune system recognises and responds to these threats. This knowledge informs the design of targeted interventions with greater potency and specificity.',
                'By integrating structural biology, protein characterization and immunology, the team is building a comprehensive picture of host-pathogen dynamics that will support future vaccine and therapeutic development.',
            ],
            'highlights' => [
                'Molecular mapping of host-pathogen interfaces',
                'Insights into immune recognition and evasion',
                'Structure-guided vaccine and biologic design',
                'Collaborative platform for translational immunology',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | News & Events Detail: Featured Item
    |--------------------------------------------------------------------------
    */

    'news_events_featured' => [
        [
            'slug' => 'vaccine-innovation-summit-2026',
            'type' => 'Event',
            'title' => 'Vaccine Innovation Summit 2026',
            'description' => 'A premier gathering of vaccine researchers, industry pioneers and public health leaders shaping the next generation of immunisation.',
            'image' => 'news-viral.png',
            'button' => 'light',
            'date' => '22 January 2027',
            'time' => '09:00 AM - 05:00 PM',
            'location' => 'Convention Centre, Symbiosis International (Deemed) University, Lavale, Pune',
            'body' => [
                'The Vaccine Innovation Summit 2026 brings together leading researchers, industry pioneers, policymakers and public health leaders to explore the future of vaccine development and immunisation.',
                'Across a full day of keynote talks, panel discussions and technical sessions, the summit will highlight advances in vaccine platforms, bioprocessing, cold-chain innovation and equitable access to life-saving immunisation.',
                'Participants will have the opportunity to connect with SCRVB scientists, discover collaborative research opportunities and engage with emerging technologies shaping the next generation of vaccines.',
            ],
            'highlights' => [
                'Keynotes from leading vaccine scientists and industry experts',
                'Sessions on novel platforms and next-generation bioprocessing',
                'Panel on equitable access and public health preparedness',
                'Collaboration and partnership networking opportunities',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Faculty
    |--------------------------------------------------------------------------
    */

    'faculty' => [
        [
            'name' => 'Dr. Ananya Deshmukh',
            'role' => 'Professor & Director, Vaccine Research',
            'image' => 'ananya-deshmukh.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Rajesh Kulkarni',
            'role' => 'Professor, Bioprocessing & Purification',
            'image' => 'rajesh-kulkarni.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Priya Nair',
            'role' => 'Associate Professor, Immunology',
            'image' => 'priya-nair.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Vikram Patil',
            'role' => 'Associate Professor, Protein Characterization',
            'image' => 'vikram-patil.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Sneha Iyer',
            'role' => 'Assistant Professor, Molecular Biology',
            'image' => 'sneha-iyer.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Arjun Mehta',
            'role' => 'Assistant Professor, Bioinformatics',
            'image' => 'arjun-mehta.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Kavita Joshi',
            'role' => 'Assistant Professor, Vaccine Development',
            'image' => 'kavita-joshi.jpg',
            'url' => '#',
        ],
        [
            'name' => 'Dr. Siddharth Rao',
            'role' => 'Assistant Professor, Clinical Research',
            'image' => 'siddharth-rao.jpg',
            'url' => '#',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Leadership: Director & Deputy Director
    |--------------------------------------------------------------------------
    */

    'leadership' => [
        'director' => [
            'title' => 'Director',
            'meta_description' => 'Dr. Meera Ranade, Director of the Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB) – leading vaccine research, biologicals development and industry–academia collaboration.',
            'banner_text' => 'Meet the Director of SCRVB, leading the centre in advancing vaccine and biological research through scientific innovation and collaboration.',
            'name' => 'Dr. Meera Ranade',
            'designation' => 'Director, Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)',
            'image' => 'images/leadership/director.jpg',
            'image_alt' => 'Portrait of Dr. Meera Ranade, Director of SCRVB',
            'lead' => 'Dr. Meera Ranade is a vaccine scientist and research leader with over two decades of experience in translational immunology, biologics development and academic–industry partnerships. As Director of SCRVB, she guides the centre\'s scientific vision, research programmes and collaborative partnerships.',
            'quote' => 'Our purpose is simple — to turn bold scientific ideas into vaccines and biologicals that protect people and strengthen public health.',
            'message_heading' => 'Message from the Director',
            'message' => [
                'It is a privilege to lead SCRVB at a moment when vaccine science and biopharmaceutical innovation are shaping the future of global health. Established through a unique partnership between Symbiosis International (Deemed University) and Serum Institute of India, SCRVB brings together academic rigour and industrial capability under one roof.',
                'Our centre is built around three pillars: vaccine research and development, bioprocessing and purification, and protein characterization. By investing in state-of-the-art infrastructure and bringing together talented researchers, we are creating an environment where ambitious questions can be asked — and answered.',
                'I invite industry partners, academic collaborators and young scientists to join us on this journey. Together, we can translate research into real-world solutions that address emerging scientific and public health needs.',
            ],
        ],

        'deputy_director' => [
            'title' => 'Deputy Director',
            'meta_description' => 'Dr. Nilesh Sathe, Deputy Director of the Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB) – leading research operations, bioprocessing and industry collaboration.',
            'banner_text' => 'Meet the Deputy Director of SCRVB, driving research operations, bioprocessing excellence and industry collaboration.',
            'name' => 'Dr. Nilesh Sathe',
            'designation' => 'Deputy Director, Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)',
            'image' => 'images/leadership/deputy-director.jpg',
            'image_alt' => 'Portrait of Dr. Nilesh Sathe, Deputy Director of SCRVB',
            'lead' => 'Dr. Nilesh Sathe brings over two decades of experience in bioprocess engineering, protein characterization and research management to SCRVB. As Deputy Director, he oversees research operations, industry collaboration projects and the delivery of technical services to partners.',
            'quote' => 'Great science depends on great process. Our goal is to make every promising discovery reproducible, scalable and ready for real-world impact.',
            'message_heading' => 'Message from the Deputy Director',
            'message' => [
                'Translating a scientific discovery into a reliable product requires more than a promising result. It demands robust processes, rigorous characterization and a culture of quality that runs through every stage of development. At SCRVB, this is the standard we set for ourselves every day.',
                'Our Industry Collaboration & Research Support Model is designed to bridge industry requirements with the expertise and infrastructure available at the centre. From feasibility assessment and process development to analytical evaluation, we work alongside partners to solve real technical challenges.',
                'Equally important is building the next generation of scientists and engineers. Through hands-on training, collaborative projects and access to advanced instrumentation, we are preparing a skilled workforce ready to lead the future of biopharmaceutical manufacturing.',
            ],
        ],
    ],

];
