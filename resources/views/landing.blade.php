@extends('layout.app')

@section('title', 'Bogor Innovation Award')

@section('head')

<style>
    body {
        font-family: 'Open Sans', Arial, sans-serif;
        scroll-behavior: smooth;
        background: transparent;
    }

    /* Popup modal */
    .modal-bia {
        display: none;
        position: fixed;
        z-index: 1000;
        inset: 0;
        width: 100%;
        height: 100%;
        overflow: auto;
        background-color: rgba(0, 0, 0, 0.6);
    }

    .modal-bia-content {
        background-color: #fff;
        margin: 4% auto;
        padding: 12px;
        border-radius: 12px;
        width: 85%;
        max-width: 900px;
        box-shadow: 0 15px 40px rgba(15, 23, 42, 0.3);
        animation: fadeIn 0.4s ease-out;
    }

    .modal-bia-close {
        float: right;
        font-size: 22px;
        font-weight: bold;
        cursor: pointer;
        color: #64748b;
    }

    .modal-bia-close:hover {
        color: #0f172a;
    }

    .modal-bia-images {
        display: flex;
        gap: 10px;
    }

    .modal-bia-images img {
        flex: 1;
        width: 100%;
        height: auto;
        max-height: 420px;
        border-radius: 8px;
        object-fit: cover;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(-18px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .section-header h3 {
        font-weight: 700;
        letter-spacing: 0.04em;
    }

    .section-header p {
        color: #4b5563;
    }

    #gradient-band {
        background: transparent;
        background-image: none;
        position: relative;
    }

    #gradient-band #main,
    #gradient-band #main > section {
        background: transparent !important;
        background-image: none !important;
    }

    #gradient-band #floating-content,
    #gradient-band #about,
    #gradient-band #services,
    #gradient-band #facts.home-key-figures,
    #gradient-band #call-to-action,
    #gradient-band #portfolio,
    #gradient-band #team,
    #gradient-band #contact {
        background: transparent !important;
        background-image: none !important;
    }

    #gradient-band #services .section-header h3,
    #gradient-band #portfolio .section-header h3,
    #gradient-band #team .section-title h2,
    #gradient-band #contact .section-header h3 {
        color: #0f172a !important;
    }

    #gradient-band #services .section-header p,
    #gradient-band #portfolio .section-header p,
    #gradient-band #team .section-title p,
    #gradient-band #contact .section-header p {
        color: #475569 !important;
    }

    #gradient-band #floating-content,
    #gradient-band #main > section {
        border-top: 0 !important;
        border-bottom: 0 !important;
        outline: 0 !important;
    }

    #gradient-band #main > section + section {
        margin-top: -1px;
    }

    #gradient-band hr {
        display: none !important;
        border: 0 !important;
        height: 0 !important;
    }

    /* Visi & Misi section */
    #featured-services {
        background: transparent;
        padding: 70px 0 80px;
    }

    #featured-services .features-row {
        justify-content: space-between;
        column-gap: 0;
        max-width: 1100px;
        margin-left: auto;
        margin-right: auto;
        --bs-gutter-x: 2rem;
        --bs-gutter-y: 1.5rem;
    }

    /* Modern list style: tanpa kotak, ikon di kiri, teks rapi */
    #featured-services .box {
        background: transparent;
        color: #0f172a;
        border-radius: 0;
        box-shadow: none;
        border: none;
        padding: 0;
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr);
        column-gap: 16px;
        align-items: start;
        min-height: auto;
        width: 100%;
        max-width: none;
        margin: 0;
    }

    #featured-services .box i {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        background: rgba(255, 255, 255, 0.12);
        backdrop-filter: blur(2px);
        box-shadow: 0 12px 28px rgba(2, 6, 23, 0.25);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0;
        color: transparent;
        margin-bottom: 0;
        background-repeat: no-repeat;
        background-position: center;
        background-size: 24px 24px;
    }

    #featured-services .box i::before { display: none; }
    #featured-services .box.visi i { background-image: url('/images/visi.svg'); }
    #featured-services .box.misi i { background-image: url('/images/misi.svg'); }

    #featured-services .box .title {
        grid-column: 2;
        text-transform: uppercase;
        font-weight: 700;
        font-size: 16px;
        letter-spacing: 0.05em;
        margin-bottom: 8px;
    }

    #featured-services .box .description,
    #featured-services .box ol {
        grid-column: 2;
        margin-bottom: 0;
        font-size: 14px;
        line-height: 1.7;
        color: #334155;
        text-align: justify;
        text-justify: inter-word;
    }

    #featured-services .box ol li + li {
        margin-top: 4px;
    }

    #services .box {
        border-radius: 14px;
        border: none;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        background: #ffffff;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        height: 100%;
        padding: 18px 22px; /* ruang kiri-kanan agar teks tidak mepet */
        text-align: center; /* ketengahkan teks */
    }

    #services .box:hover {
        transform: translateY(-6px);
        box-shadow: 0 22px 45px rgba(15, 23, 42, 0.12);
    }

    #services .img img {
        filter: drop-shadow(0 12px 20px rgba(148, 163, 184, 0.45));
    }

    #services .box .img {
        display: flex;
        justify-content: center; /* pastikan gambar di tengah kartu */
    }

    #services .box .title { text-align: center; }
    #services .box .description { text-align: center !important; }

    #services {
        background: transparent !important;
        background-image: none !important;
        padding-top: 1rem;
    }

    #gradient-band #services {
        background: transparent !important;
        background-image: none !important;
        position: relative;
        overflow: visible;
    }

    #gradient-band #services::before {
        content: none;
    }

    #gradient-band #services::after {
        content: none;
    }

    #services .container {
        padding-left: 24px;
        padding-right: 24px;
        position: relative;
        z-index: 1;
    }

    #services .bidang-swiper { overflow: visible; }
    #services .bidang-swiper .swiper-wrapper { align-items: stretch; }
    #services .bidang-swiper .swiper-slide { height: auto; display: flex; }
    #services .bidang-swiper .swiper-slide > .box { width: 100%; }
    #services .bidang-row + .bidang-row { margin-top: 24px; }
    #services .bidang-row:first-of-type { margin-top: 0; }

    #services .section-header { margin-bottom: 0; }
    #services .section-header h3 { margin-bottom: 6px; }
    #services .section-header p { margin: 0; }

    #services .bidang-accordion {
        max-width: 1100px;
        margin-left: auto;
        margin-right: auto;
        display: flex;
        flex-direction: column;
        gap: 14px;
        padding-top: 6px;
    }

    #services .bidang-item {
        background: #F8FAFF;
        border-radius: 12px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    #services .bidang-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 14px 18px;
    }

    #services .bidang-left {
        display: flex;
        align-items: center;
        gap: 14px;
        min-width: 0;
        flex: 1 1 auto;
    }

    #services .bidang-icon {
        width: 54px;
        height: 54px;
        border-radius: 12px;
        background: #f1f5f9;
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        overflow: hidden;
    }

    #services .bidang-icon img {
        width: 40px;
        height: 40px;
        object-fit: contain;
    }

    #services .bidang-title {
        font-weight: 700;
        font-size: 18px;
        font-family: 'Poppins', 'Montserrat', 'Open Sans', Arial, sans-serif;
        color: #0f172a;
        text-align: left;
        margin: 0;
        line-height: 1.25;
        white-space: normal;
        overflow: visible;
        text-overflow: clip;
    }

    #services .bidang-toggle {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #0f172a;
        display: grid;
        place-items: center;
        flex: 0 0 auto;
        transition: background 0.15s ease, border-color 0.15s ease;
    }

    #services .bidang-toggle i {
        font-size: 16px;
        transition: transform 240ms ease;
    }

    #services .bidang-toggle[aria-expanded="true"] i {
        transform: rotate(180deg);
    }

    #services .bidang-toggle:hover {
        background: #eef2f7;
        border-color: #cbd5e1;
    }

    #services .bidang-body {
        padding: 0 18px 18px;
        color: #334155;
        font-size: 15px;
        font-family: 'Poppins', 'Montserrat', 'Open Sans', Arial, sans-serif;
        line-height: 1.7;
        text-align: justify;
        text-justify: inter-word;
    }

    #services .bidang-body p {
        margin: 0;
    }

    @media (max-width: 576px) {
        #services .container { padding-left: 16px; padding-right: 16px; }
        #services .bidang-header { padding: 12px 14px; }
        #services .bidang-title { font-size: 15px; }
        #services .bidang-icon { width: 48px; height: 48px; border-radius: 11px; }
        #services .bidang-icon img { width: 36px; height: 36px; }
        #services .bidang-toggle { width: 36px; height: 36px; }
        #services .bidang-toggle i { font-size: 15px; }
        #services .bidang-body { padding: 0 14px 14px; font-size: 14px; }
    }

    /* Team Section (Juri BIA) - Exact Match Design */
    #team {
        background: transparent !important;
        background-image: none !important;
        padding: 80px 0;
    }

    #team .section-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 46px;
        text-align: left;
    }

    #team .section-header .header-left {
        max-width: 520px;
    }

    #team .section-header h3 {
        font-size: 42px;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 12px;
        position: relative;
        display: inline-block;
    }

    #team .section-header h3::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: #3b82f6;
        border-radius: 2px;
    }

    #team .section-header p {
        color: #334155;
        font-size: 16px;
        margin-top: 16px;
    }

    #team .team-controls {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    #team .team-control-btn {
        padding: 0;
        outline: none;
        appearance: none;
    }

    #team .team-prev,
    #team .team-next {
        width: 44px;
        height: 44px;
        border-radius: 999px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #2563eb;
        display: grid;
        place-items: center;
        transition: transform 0.18s ease, background 0.18s ease, border-color 0.18s ease;
        cursor: pointer;
        user-select: none;
    }

    #team .team-prev:hover,
    #team .team-next:hover {
        transform: translateY(-1px);
        background: #eff6ff;
        border-color: #60a5fa;
    }

    #team .team-prev::after,
    #team .team-next::after {
        content: none;
    }

    #team .team-swiper {
        padding: 6px 2px 4px;
        overflow: hidden;
    }

    #team .team-pagination {
        position: relative;
        margin-top: 18px;
        text-align: center;
    }

    #team .team-pagination {
        display: none !important;
    }

    #team .team-pagination .swiper-pagination-bullet {
        width: 9px;
        height: 9px;
        background: #cbd5e1;
        opacity: 1;
        margin: 0 6px;
        transition: transform 0.18s ease, background 0.18s ease;
    }

    #team .team-pagination .swiper-pagination-bullet-active {
        background: #60a5fa;
        transform: scale(1.15);
    }

    #team .team-swiper .swiper-slide {
        height: auto;
    }

    #team .section-title {
        text-align: center;
    }

    #team .section-title h2,
    #team .section-title p {
        color: #0f172a !important;
    }

    #team .section-title h2 {
        font-size: 42px;
        font-weight: 800;
        margin-bottom: 12px;
        position: relative;
        display: inline-block;
        letter-spacing: 0.02em;
    }

    #team .section-title h2::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: #3b82f6;
        border-radius: 2px;
    }

    #team .section-title p {
        color: #334155 !important;
        font-size: 16px;
        margin-top: 16px;
        margin-bottom: 0;
    }

    #team .team-header h2,
    #team .team-header p {
        color: #0f172a !important;
    }

    #team .team-header h2 {
        font-weight: 800;
        margin-bottom: 10px;
    }

    #team .team-header p {
        margin: 0;
        color: #334155;
    }

    #team .team-card {
        background: #ffffff !important;
        border-radius: 16px;
        box-shadow: none;
        overflow: hidden;
    }

    #team .team-card .member-img {
        background: #ffffff !important;
    }

    #team .team-card .member-info {
        color: #0f172a;
    }

    /* Team Card */
    #team .team-card {
        background: #ffffff !important;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: none;
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    #team .team-card:hover {
        transform: translateY(-5px);
        box-shadow: none;
    }

    /* Member Image Section - Kurangi border putih */
    #team .member-img {
        background: #ffffff !important;
        padding: 18px;
        position: relative;
        overflow: hidden;
        flex: 0 0 auto;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #team .member-img img {
        width: 100%;
        max-width: 100%;
        height: 260px;
        object-fit: contain;
        object-position: center;
        border-radius: 14px;
        display: block;
        background: #ffffff;
    }

    #team .juri-label {
        position: absolute;
        left: 50%;
        bottom: 14px;
        transform: translateX(-50%);
        display: inline-block;
        padding: 4px 10px;
        border-radius: 999px;
        background: rgba(0, 0, 0, 0.35);
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        font-style: italic;
        letter-spacing: 0.14em;
        text-transform: uppercase;
        z-index: 3;
        pointer-events: none;
        text-shadow: 0 2px 8px rgba(0, 0, 0, 0.55);
    }

    /* Social Overlay */
    #team .social-overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transition: opacity 0.3s ease;
        border-radius: 15px 15px 0 0;
        z-index: 2;
    }

    #team .team-card:hover .social-overlay {
        opacity: 1;
    }

    #team .social-links {
        display: flex;
        gap: 12px;
    }

    #team .social-links a {
        width: 40px;
        height: 40px;
        background: rgba(255, 255, 255, 0.9);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #0f172a;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    #team .social-links a:hover {
        background: #ffffff;
        transform: scale(1.1);
    }

    /* Member Info Section - Compact */
    #team .member-info {
        background: #ffffff;
        padding: 18px 16px 20px;
        text-align: center;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 6px;
    }

    /* Featured Card - Blue Background saat click/hover */
    #team .team-card.active .member-info,
    #team .team-card:active .member-info {
        background: #ffffff;
    }

    #team .team-card.active .member-badge,
    #team .team-card:active .member-badge {
        background: #e2e8f0;
        color: #0b1a4a;
    }

    #team .team-card.active h4,
    #team .team-card:active h4 {
        color: #0b1a4a;
    }

    #team .team-card.active p,
    #team .team-card:active p {
        color: #334155;
    }

    /* Member Badge */
    #team .member-badge {
        display: inline-block;
        background: #e2e8f0;
        color: #0b1a4a;
        padding: 6px 16px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        width: fit-content;
        margin: 0 auto 10px;
    }

    /* Member Name - Rapi dan rata kanan kiri */
    #team .member-info h4 {
        font-size: 17px;
        font-weight: 700;
        color: #0b1a4a;
        margin: 0;
        line-height: 1.3;
        text-align: center;
        word-spacing: normal;
        letter-spacing: 0;
        padding: 0 8px;
    }

    /* Adjust font size for longer names */
    #team .member-info h4.long-name {
        font-size: 15px;
        line-height: 1.35;
    }

    /* Member Title */
    #team .member-info p {
        font-size: 14px;
        color: #334155;
        margin: 0;
        line-height: 1.5;
        font-weight: 400;
    }

    /* Call To Action Section (Dokumen Persyaratan Lomba) - Background Gradient */
    #call-to-action {
        background: transparent;
        padding: 64px 0;
        position: relative;
        overflow: visible;
    }

    #call-to-action .container {
        max-width: 1320px;
        margin: 0 auto;
        padding: 0 20px;
        position: relative;
        z-index: 2;
    }

    #call-to-action .cta-panel {
        background-image:
            linear-gradient(135deg, rgba(255, 255, 255, 0.08) 0%, rgba(255, 255, 255, 0) 58%),
            radial-gradient(520px 360px at 18% 82%, rgba(26, 50, 80, 0.18) 0%, rgba(26, 50, 80, 0) 72%),
            radial-gradient(560px 380px at 86% 24%, rgba(250, 163, 2, 0.20) 0%, rgba(250, 163, 2, 0) 70%),
            linear-gradient(135deg, rgba(26, 50, 80, 0.97) 0%, rgba(26, 50, 80, 0.90) 38%, rgba(250, 163, 2, 0.84) 100%);
        border-radius: 22px;
        padding: clamp(22px, 3vw, 42px);
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 54px rgba(2, 6, 23, 0.22);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 28px;
    }

    #call-to-action .cta-panel::before {
        content: '';
        position: absolute;
        top: -60px;
        right: -60px;
        width: 220px;
        height: 220px;
        background: rgba(255, 255, 255, 0.16);
        border-radius: 50%;
        opacity: 0.38;
    }

    #call-to-action .cta-panel::after {
        content: '';
        position: absolute;
        bottom: -36px;
        left: -36px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.12);
        border-radius: 50%;
        opacity: 0.32;
    }

    #call-to-action .cta-left {
        position: relative;
        z-index: 2;
        max-width: 760px;
        text-align: left;
    }

    /* Tag atas */
    #call-to-action .cta-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
        color: #ffffff;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        margin-bottom: 12px;
    }

    #call-to-action .cta-tag i {
        font-size: 16px;
        color: #fbbf24;
    }

    /* Heading */
    #call-to-action .cta-heading {
        font-size: 38px;
        font-weight: 700;
        color: #ffffff;
        margin: 0 0 12px 0;
        line-height: 1.2;
    }

    /* Deskripsi */
    #call-to-action .cta-description {
        font-size: 16px;
        color: rgba(255, 255, 255, 0.95);
        line-height: 1.6;
        max-width: 900px;
        margin: 0 0 0;
        text-align: justify;
        text-justify: inter-word;
    }

    /* Buttons Container */
    #call-to-action .cta-buttons {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 14px;
        position: relative;
        z-index: 2;
        flex: 0 0 auto;
    }

    /* Primary Button (Putih dengan border abu-abu tipis, teks biru gelap) */
    #call-to-action .cta-btn-primary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: #ffffff;
        color: #1e3a8a;
        border: 1px solid #d1d5db;
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    #call-to-action .cta-btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        background: #f8f9fa;
        border-color: #9ca3af;
    }

    #call-to-action .cta-btn-primary i {
        font-size: 18px;
        color: #005697;
    }

    #call-to-action .cta-btn-secondary {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        background: transparent;
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.28);
        padding: 12px 28px;
        border-radius: 10px;
        font-size: 16px;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: none;
    }

    #call-to-action .cta-btn-secondary:hover {
        transform: translateY(-2px);
        border-color: rgba(255, 255, 255, 0.42);
        background: rgba(255, 255, 255, 0.08);
    }

    #call-to-action .cta-btn-secondary i {
        font-size: 18px;
        color: #ffffff;
    }

    /* Responsive */
    @media (max-width: 768px) {
        #call-to-action {
            padding: 60px 0;
        }

        #call-to-action .cta-panel {
            flex-direction: column;
            align-items: flex-start;
        }

        #call-to-action .cta-heading {
            font-size: 28px;
        }

        #call-to-action .cta-description {
            font-size: 16px;
            margin-bottom: 30px;
            padding: 0;
        }

        #call-to-action .cta-buttons {
            width: 100%;
            justify-content: flex-start;
            flex-wrap: wrap;
        }

        #call-to-action .cta-btn-primary {
            width: 100%;
            justify-content: center;
        }

        #call-to-action .cta-btn-secondary {
            width: 100%;
            justify-content: center;
        }
    }

    /* Portfolio Section (Kegiatan BIA 2025) - Modern Design */
    #portfolio {
        background: transparent;
        padding: 80px 0;
    }

    #portfolio .section-header {
        text-align: center;
        margin-bottom: 50px;
    }

    #portfolio .section-header h3 {
        font-size: 42px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 12px;
        position: relative;
        display: inline-block;
    }

    #portfolio .section-header h3::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 50%;
        transform: translateX(-50%);
        width: 60px;
        height: 4px;
        background: #3b82f6;
        border-radius: 2px;
    }

    #portfolio .section-header p {
        color: #64748b;
        font-size: 16px;
        margin-top: 16px;
        max-width: 700px;
        margin-left: auto;
        margin-right: auto;
    }

    /* Portfolio Filters - Perfect Spacing */
    #portfolio .portfolio-filters {
        display: flex;
        justify-content: center;
        margin-bottom: 70px;
        padding: 0 20px;
    }

    #portfolio .portfolio-filters ul {
        display: flex;
        list-style: none;
        padding: 0;
        margin: 0;
        gap: 18px;
        flex-wrap: nowrap;
        justify-content: center;
        align-items: center;
        background: #ffffff;
        border-radius: 999px;
        padding: 10px 12px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        border: 1px solid #e2e8f0;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }

    #portfolio .portfolio-filters ul::-webkit-scrollbar {
        height: 0;
    }

    #portfolio .portfolio-filters li {
        padding: 10px 22px;
        border-radius: 999px;
        font-size: 14px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s ease;
        background: transparent;
        color: #495057;
        border: 1px solid transparent;
        white-space: nowrap;
        user-select: none;
    }

    #portfolio .portfolio-filters li:hover {
        background: #f1f5f9;
        border-color: #e2e8f0;
        transform: translateY(-2px);
    }

    #portfolio .portfolio-filters li.filter-active {
        background: rgba(26, 50, 80, 0.95);
        color: #ffffff;
        border-color: rgba(26, 50, 80, 0.95);
        box-shadow: 0 4px 12px rgba(2, 6, 23, 0.22);
    }

    /* Portfolio Container - Perfect Spacing */
    #portfolio .portfolio-container {
        margin: 0 -20px;
        padding: 0;
        position: relative;
    }

    #portfolio .portfolio-container.row {
        display: block !important;
    }

    /* Portfolio Items - Perfect Spacing (Atas, Bawah, Kanan, Kiri) */
    #portfolio .portfolio-item {
        transition: opacity 220ms ease;
        opacity: 1;
        padding: 20px;
        margin: 0;
        will-change: opacity;
        width: 33.3333%;
    }

    @media (max-width: 992px) {
        #portfolio .portfolio-item { width: 50%; }
    }

    @media (max-width: 576px) {
        #portfolio .portfolio-item { width: 100%; }
    }

    /* Portfolio Cards - Perfect Design */
    #portfolio .portfolio-card {
        background: #ffffff;
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        transition: transform 520ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 520ms cubic-bezier(0.22, 1, 0.36, 1), border-color 520ms ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        margin: 0;
        border: 1px solid #f1f5f9;
        will-change: transform;
        transform: translateZ(0);
        backface-visibility: hidden;
    }

    #portfolio .portfolio-card.bia-reveal {
        opacity: 0;
        transform: translate3d(0, 18px, 0);
        transition: opacity 900ms cubic-bezier(0.22, 1, 0.36, 1), transform 900ms cubic-bezier(0.22, 1, 0.36, 1), box-shadow 520ms cubic-bezier(0.22, 1, 0.36, 1), border-color 520ms ease;
        will-change: transform, opacity;
    }

    #portfolio .portfolio-card.bia-reveal.is-revealed {
        opacity: 1;
        transform: translate3d(0, 0, 0);
    }

    #portfolio .portfolio-card:hover {
        transform: none;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.12);
        border-color: #e2e8f0;
    }

    /* Portfolio Image Wrapper */
    #portfolio .portfolio-image-wrapper {
        position: relative;
        width: 100%;
        overflow: hidden;
        border-radius: 15px 15px 0 0;
        background: transparent;
        padding: 0;
        border: 0;
        aspect-ratio: 16 / 9;
    }

    #portfolio .portfolio-image-wrapper a {
        display: block;
        width: 100%;
    }

    #portfolio .portfolio-image-wrapper img {
        width: 100%;
        height: 100%;
        display: block;
        transition: transform 650ms cubic-bezier(0.22, 1, 0.36, 1);
        background: transparent;
        will-change: transform;
        transform: translateZ(0);
        backface-visibility: hidden;
        object-fit: cover;
    }

    #portfolio .portfolio-card:hover .portfolio-image-wrapper img {
        transform: none;
    }

    @media (hover: none) {
        #portfolio .portfolio-card:hover {
            transform: none;
        }

        #portfolio .portfolio-card:hover .portfolio-image-wrapper img {
            transform: none;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        #portfolio .portfolio-card,
        #portfolio .portfolio-image-wrapper img {
            transition: none !important;
        }
    }

    #portfolio .portfolio-badge,
    #portfolio .portfolio-featured,
    #portfolio .portfolio-description,
    #portfolio .portfolio-tags {
        display: none !important;
    }

    #portfolio .portfolio-footer {
        justify-content: flex-end;
        padding-top: 0;
        border-top: 0;
    }

    /* Portfolio Badge (Top-Left) */
    #portfolio .portfolio-badge {
        position: absolute;
        top: 15px;
        left: 15px;
        background: rgba(241, 245, 249, 0.95);
        backdrop-filter: blur(10px);
        color: #475569;
        padding: 8px 16px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
        z-index: 2;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Portfolio Featured Badge (Top-Right) */
    #portfolio .portfolio-featured {
        position: absolute;
        top: 15px;
        right: 15px;
        background: #3b82f6;
        color: #ffffff;
        padding: 8px 14px;
        border-radius: 25px;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        display: flex;
        align-items: center;
        gap: 5px;
        z-index: 2;
        box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
    }

    #portfolio .portfolio-featured i {
        font-size: 12px;
    }

    /* Portfolio Content */
    #portfolio .portfolio-content {
        padding: 24px;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    #portfolio .portfolio-title {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 10px 0;
        line-height: 1.4;
        text-align: center;
    }

    #portfolio .portfolio-description {
        font-size: 14px;
        color: #64748b;
        line-height: 1.7;
        margin: 0 0 18px 0;
        flex: 1;
    }

    /* Portfolio Footer (Tags & Year) */
    #portfolio .portfolio-footer {
        display: block;
        margin-top: auto;
        padding-top: 0;
        border-top: 0;
        text-align: right;
    }

    #portfolio .portfolio-tags {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    #portfolio .portfolio-tags .tag {
        background: #dbeafe;
        color: #3b82f6;
        padding: 6px 14px;
        border-radius: 15px;
        font-size: 12px;
        font-weight: 600;
        border: 1px solid #bfdbfe;
    }

    #portfolio .portfolio-year {
        font-size: 14px;
        color: #94a3b8;
        font-weight: 500;
    }

    /* Responsive */
    @media (max-width: 992px) {
        #portfolio .portfolio-container {
            margin: 0 -15px;
        }

        #portfolio .portfolio-item {
            padding: 15px;
        }
    }

    @media (max-width: 768px) {
        #portfolio {
            padding: 60px 0;
        }

        #portfolio .section-header {
            margin-bottom: 40px;
        }

        #portfolio .section-header h3 {
            font-size: 32px;
        }

        #portfolio .portfolio-filters {
            margin-bottom: 52px;
            padding: 0 15px;
        }

        #portfolio .portfolio-filters ul {
            gap: 12px;
        }

        #portfolio .portfolio-filters li {
            padding: 10px 20px;
            font-size: 13px;
        }

        #portfolio .portfolio-container {
            margin: 0 -10px;
        }

        #portfolio .portfolio-item {
            padding: 12px;
        }

        #portfolio .portfolio-content {
            padding: 20px;
        }

        #portfolio .portfolio-title {
            font-size: 18px;
        }

        #portfolio .portfolio-description {
            font-size: 13px;
            margin-bottom: 16px;
        }

        #portfolio .portfolio-footer {
            padding-top: 14px;
        }
    }

    @media (max-width: 576px) {
        #portfolio .portfolio-filters ul {
            gap: 8px;
        }

        #portfolio .portfolio-filters li {
            padding: 8px 16px;
            font-size: 12px;
        }

        #portfolio .portfolio-container {
            margin: 0 -5px;
        }

        #portfolio .portfolio-item {
            padding: 8px;
        }
    }

    #about {
        background: transparent !important;
        background-image: none !important;
        width: 100%;
        min-height: auto;
        padding-bottom: 24px;
    }

    #about .bia-about-body {
        background: #F8FAFF;
        border: 1px solid rgba(26, 50, 80, 0.28);
        border-radius: 22px;
        padding: clamp(16px, 2.6vw, 28px);
        box-shadow: 0 18px 48px rgba(2, 6, 23, 0.14);
    }

    #about.pt-5 {
        padding-top: 0 !important;
    }

    #about > .container {
        max-width: none !important;
        width: 100% !important;
        padding-left: 0 !important;
        padding-right: 0 !important;
    }

    #about::before,
    #about::after {
        content: none !important;
    }

    #about .bia-about-card {
        background: transparent;
        border-radius: 0;
        box-shadow: none;
        padding: clamp(18px, 4vw, 56px);
        padding-bottom: clamp(18px, 4vw, 44px);
        overflow: visible;
        max-width: 1180px;
        margin-left: auto;
        margin-right: auto;
    }

    #about .bia-about-tabs {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 34px;
        padding: 12px;
        border-radius: 20px;
        background: #F8FAFF;
        border: 1px solid #e2e8f0;
        box-shadow: 0 16px 40px rgba(15, 23, 42, 0.08);
    }

    #about .bia-about-tab {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 18px;
        border-radius: 16px;
        border: 0;
        background: transparent;
        color: #0f172a;
        text-align: left;
        cursor: pointer;
        transition: background 0.18s ease, transform 0.18s ease;
    }

    #about .bia-about-tab:hover {
        transform: translateY(-1px);
        background: rgba(15, 23, 42, 0.04);
    }

    #about .bia-about-tab.active {
        background: rgba(26, 50, 80, 0.95);
        box-shadow: 0 12px 30px rgba(2, 6, 23, 0.22);
        color: #ffffff;
    }

    #about .bia-about-step {
        width: 36px;
        height: 36px;
        border-radius: 999px;
        background: #e2e8f0;
        display: grid;
        place-items: center;
        font-weight: 800;
        font-size: 12px;
        flex: 0 0 auto;
    }

    #about .bia-about-tab.active .bia-about-step {
        background: rgba(255, 255, 255, 0.22);
    }

    #about .bia-about-tab-title {
        font-weight: 800;
        font-size: 13px;
        line-height: 1.1;
        margin: 0;
    }

    #about .bia-about-tab-subtitle {
        font-size: 11px;
        line-height: 1.15;
        color: #475569;
        margin: 2px 0 0;
    }

    #about .bia-about-tab.active .bia-about-tab-subtitle {
        color: rgba(255, 255, 255, 0.85);
    }

    #about .bia-about-body {
        display: grid;
        grid-template-columns: minmax(0, 0.95fr) minmax(0, 1.05fr);
        gap: clamp(22px, 4vw, 64px);
        align-items: center;
        min-height: auto;
    }

    #about .bia-about-content {
        border-radius: 0;
        background: transparent;
        padding: 0;
        min-height: 0;
        color: #0f172a;
    }

    #about .bia-about-content h2 {
        color: #0f172a;
        font-weight: 800;
        letter-spacing: 0.01em;
        margin: 0 0 12px 0;
        font-size: clamp(22px, 2.3vw, 34px);
        text-transform: none;
    }

    #about .bia-about-content p {
        color: #334155;
        font-size: 15px;
        line-height: 1.7;
        margin: 0;
        text-align: left;
        text-justify: auto;
        word-spacing: normal;
        letter-spacing: normal;
        overflow-wrap: break-word;
        hyphens: auto;
    }

    #about .bia-about-pane { display: none; }
    #about .bia-about-pane.active { display: block; }

    #about .bia-about-content ol {
        margin: 10px 0 0;
        padding-left: 18px;
        color: #334155;
        font-size: 15px;
        line-height: 1.7;
        text-align: left;
        text-justify: auto;
        word-spacing: normal;
        letter-spacing: normal;
        overflow-wrap: break-word;
        hyphens: auto;
    }

    #about .bia-about-content ol li + li {
        margin-top: 6px;
    }

    #about .bia-about-media {
        border-radius: 18px;
        overflow: hidden;
        background: #f8fafc;
        box-shadow: none;
        width: min(720px, 100%);
        justify-self: end;
    }

    #about .bia-about-media img {
        width: 100%;
        height: auto;
        aspect-ratio: 16 / 9;
        object-fit: cover;
        display: block;
    }

    @media (max-width: 992px) {
        #about .bia-about-tabs {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        #about .bia-about-body {
            grid-template-columns: 1fr;
        }

        #about .bia-about-media img {
            height: 300px;
        }
    }

    #about .section-header {
        text-align: center;
        max-width: 980px;
        margin: 0 auto 28px;
    }

    #about .section-header .description {
        max-width: 860px;
        margin: 0 auto;
        color: #475569;
        font-size: 16px;
        line-height: 1.7;
        text-align: justify;
        text-justify: inter-word;
        text-align-last: left;
        hyphens: auto;
    }

    #about .about-cols {
        row-gap: 24px;
        column-gap: 0;
        gap: 0;
        align-items: stretch;
    }

    #about .about-cols > [class^="col-"],
    #about .about-cols > [class*=" col-"] {
        display: flex;
    }

    #about .about-col {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.08);
        height: 100%;
        border: none;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        display: flex;
        flex-direction: column;
    }

    #about .about-col:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 40px rgba(15, 23, 42, 0.12);
    }

    #about .about-col .img {
        position: relative;
        height: 180px;
        overflow: hidden;
    }

    #about .about-col .img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    #about .about-col .img .icon {
        position: absolute;
        bottom: -22px;
        left: 16px;
        width: 44px;
        height: 44px;
        border-radius: 999px;
        background: linear-gradient(145deg, #22c55e, #16a34a);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        box-shadow: 0 10px 24px rgba(22, 163, 74, 0.35);
    }

    #about .about-col h2.title {
        margin: 34px 18px 10px;
        font-size: 18px;
        font-weight: 700;
    }

    #about .about-col h6 {
        margin: 0 18px 6px;
    }

    #about .about-col ol {
        margin: 0 18px 18px;
        padding-left: 18px;
        color: #4b5563;
        line-height: 1.6;
    }

    #about .about-col ol li + li {
        margin-top: 4px;
    }

    /* Data Kategori Peserta (stat cards) */
    #facts.home-key-figures {
        background: transparent;
        padding: 80px 0 90px;
        position: relative;
        overflow: hidden;
    }

    #gradient-band #facts.home-key-figures {
        background: transparent !important;
        background-image: none !important;
    }

    #facts.home-key-figures .wrapper {
        background: rgba(255, 255, 255, 0.74);
        border-radius: 24px;
        padding: 34px 20px;
        box-shadow: 0 18px 52px rgba(2, 6, 23, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.58);
        backdrop-filter: blur(14px);
        position: relative;
        z-index: 1;
    }

    #facts {
        font-family: 'Montserrat', 'Open Sans', Arial, sans-serif;
    }

    /* Override overlay putih bawaan template pada #facts */
    #facts.home-key-figures::before {
        content: none !important;
    }

    #facts.home-key-figures::after {
        content: none !important;
    }

    #facts .wrapper {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 15px;
    }

    #facts .facts-layout {
        display: grid;
        grid-template-columns: minmax(0, 1fr) minmax(0, 1.2fr);
        gap: 40px;
        align-items: center;
    }

    #facts .facts-content {
        min-width: 0;
    }

    #facts .facts-media {
        min-width: 0;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    #facts .title {
        max-width: 640px;
        margin: 0 auto 32px;
    }

    #facts .facts-content .title {
        max-width: none;
        margin: 0 0 26px;
        text-align: left;
    }

    #facts .title h6 {
        font-size: 13px;
        font-weight: 700;
        letter-spacing: 0.22em;
        text-transform: uppercase;
        color: #2563eb;
        margin-bottom: 12px;
    }

    #facts .title h2 {
        font-size: 30px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.22;
        margin-top: 2px;
        margin-bottom: 10px;
    }

    #facts .figures {
        margin-top: 0;
    }

    #facts .facts-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 18px 18px;
        align-items: stretch;
    }

    @media (max-width: 768px) {
        #facts .facts-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 576px) {
        #facts .facts-grid {
            grid-template-columns: 1fr;
        }
    }

    #facts .figures .inner {
        background: transparent;
        border-radius: 0;
        box-shadow: none;
        padding: 16px 10px 14px;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
        width: 100%;
        min-height: 0;
    }

    #facts .figures .inner:hover {
        transform: none;
        box-shadow: none;
    }

    #facts .fact-top {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        margin-bottom: 10px;
    }

    #facts .fact-icon {
        display: none;
    }

    #facts .inner.peserta-card .fact-icon {
        color: #0ea5e9;
    }

    #facts .fact-number {
        font-size: 40px;
        font-weight: 800;
        line-height: 1;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    #facts .fact-label {
        font-size: 13px;
        font-weight: 600;
        color: #475569;
        margin: 0;
        line-height: 1.5;
        text-align: center;
        max-width: 220px;
        overflow-wrap: break-word;
        word-break: normal;
        white-space: normal;
    }

    #facts .fact-label.fact-label-long {
        font-size: 12px;
        line-height: 1.55;
        hyphens: none;
        overflow-wrap: break-word;
        text-align: center;
        text-justify: auto;
    }

    #facts .facts-img {
        margin-top: 0;
        width: 100%;
        max-width: 640px;
        flex: 0 1 640px;
        display: flex;
        justify-content: center;
    }

    #facts .facts-media-stack {
        position: relative;
        width: 100%;
        max-width: 680px;
        height: 420px;
        margin: 0 auto;
        pointer-events: none;
        overflow: visible;
        opacity: 0;
        transform: translateY(18px) scale(0.985);
        transition: opacity 700ms ease, transform 900ms cubic-bezier(0.2, 0.8, 0.2, 1);
    }

    #facts .facts-img.in-view .facts-media-stack {
        opacity: 1;
        transform: translateY(0) scale(1);
    }

    #facts .facts-media,
    #facts .facts-img,
    #facts .facts-media-stack {
        isolation: isolate;
    }

    #facts .facts-media::before,
    #facts .facts-media::after,
    #facts .facts-img::before,
    #facts .facts-img::after,
    #facts .facts-media-stack::before,
    #facts .facts-media-stack::after {
        content: none !important;
    }

    #facts .facts-media-item {
        position: absolute;
        display: block;
        margin: 0;
        border-radius: 22px;
        background-color: #ffffff;
        border: 1px solid rgba(15, 23, 42, 0.08);
        box-shadow: 0 26px 64px rgba(2, 6, 23, 0.16);
        overflow: hidden;
        opacity: 1 !important;
        visibility: visible !important;
        will-change: transform;
    }

    #facts .facts-media-primary {
        inset: 16px;
        transform: rotate(0deg) translateY(-6px);
        z-index: 10;
        background-image: url('/images/5013046-removebg-preview.png') !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: contain !important;
    }

    #facts .facts-media-secondary {
        width: 66%;
        height: 66%;
        right: -62px;
        bottom: -22px;
        transform: rotate(9deg);
        z-index: 11;
        background-image: url('/images/5278822-removebg-preview.png') !important;
        background-repeat: no-repeat !important;
        background-position: center !important;
        background-size: contain !important;
    }

    #facts .facts-media-badge {
        position: absolute;
        top: 14px;
        left: 14px;
        z-index: 12;
        background: rgba(15, 23, 42, 0.9);
        color: rgba(255, 255, 255, 0.96);
        padding: 10px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 600;
        letter-spacing: 0.01em;
        box-shadow: 0 10px 22px rgba(0, 0, 0, 0.18);
        pointer-events: none;
    }

    #facts .facts-img.in-view .facts-media-primary {
        animation: factsFloatPrimary 7s ease-in-out infinite;
    }

    #facts .facts-img.in-view .facts-media-secondary {
        animation: factsFloatSecondary 8.5s ease-in-out infinite;
    }

    @keyframes factsFloatPrimary {
        0%, 100% { transform: rotate(0deg) translateY(-6px); }
        50% { transform: rotate(0deg) translateY(-12px); }
    }

    @keyframes factsFloatSecondary {
        0%, 100% { transform: rotate(9deg) translateY(0); }
        50% { transform: rotate(9deg) translateY(-10px); }
    }

    #facts .facts-img > img {
        border-radius: 0;
        box-shadow: none;
        width: 100%;
        max-width: 640px;
        height: auto;
        display: block;
    }

    @media (max-width: 992px) {
        #facts .facts-layout {
            grid-template-columns: 1fr;
            gap: 28px;
        }

        #facts .facts-media {
            order: 2;
        }

        #facts .facts-content {
            order: 1;
        }

        #facts .facts-content .title {
            text-align: center;
        }

        #facts .facts-img {
            margin-top: 8px;
        }

        #facts .facts-illustrations {
            height: 320px;
        }

        #facts .title h2 {
            font-size: 30px;
        }
    }

    @media (max-width: 576px) {
        #facts .facts-illustrations {
            height: 260px;
        }
    }

    #facts .title.animating-element,
    #facts .facts-img.animating-element {
        transform: none !important;
        opacity: 1 !important;
        visibility: visible !important;
    }

    #facts .figures.animating-element {
        transform: none !important;
        opacity: 1 !important;
        visibility: visible !important;
    }


    #contact .contact-info .contact-address,
    #contact .contact-info .contact-phone,
    #contact .contact-info .contact-email {
        display: grid;
        grid-template-columns: 64px minmax(0, 1fr);
        column-gap: 14px;
        align-items: start;
        text-align: left;
        min-height: 56px;
        border: 0 !important;
        padding: 0 !important;
        row-gap: 6px;
    }

    #contact .contact-info .contact-address i,
    #contact .contact-info .contact-phone i,
    #contact .contact-info .contact-email i {
        grid-row: 1 / -1;
        grid-column: 1;
        width: 56px;
        height: 56px;
        border-radius: 16px;
        background: #005697;
        border: 1px solid rgba(0, 86, 151, 0.22);
        background-repeat: no-repeat;
        background-position: center;
        background-size: 24px 24px;
        color: transparent;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0;
        box-shadow: 0 12px 28px rgba(2, 6, 23, 0.14);
        flex-shrink: 0;
    }

    #contact .contact-info .contact-address i { background-image: url('/images/contact-address.svg'); }
    #contact .contact-info .contact-phone i { background-image: url('/images/contact-phone.svg'); }
    #contact .contact-info .contact-email i { background-image: url('/images/contact-email.svg'); }

    #contact .contact-info .contact-address i::before,
    #contact .contact-info .contact-phone i::before,
    #contact .contact-info .contact-email i::before { display: none !important; }

    #contact .contact-info .contact-address h3,
    #contact .contact-info .contact-phone h3,
    #contact .contact-info .contact-email h3,
    #contact .contact-info .contact-address p,
    #contact .contact-info .contact-phone p,
    #contact .contact-info .contact-email p,
    #contact .contact-info .contact-address address,
    #contact .contact-info .contact-phone address,
    #contact .contact-info .contact-email address {
        grid-column: 2;
        margin: 0;
        max-width: 100%;
    }

    #contact .contact-info .contact-address h3,
    #contact .contact-info .contact-phone h3,
    #contact .contact-info .contact-email h3 {
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 4px;
    }

    #contact .contact-info .contact-address p,
    #contact .contact-info .contact-phone p,
    #contact .contact-info .contact-email p,
    #contact .contact-info .contact-address address,
    #contact .contact-info .contact-phone address,
    #contact .contact-info .contact-email address {
        color: #4b5563;
        overflow-wrap: anywhere;
        word-break: break-word;
        white-space: normal;
        line-height: 1.6;
    }

    #contact .contact-info .contact-address::before,
    #contact .contact-info .contact-address::after,
    #contact .contact-info .contact-phone::before,
    #contact .contact-info .contact-phone::after,
    #contact .contact-info .contact-email::before,
    #contact .contact-info .contact-email::after {
        content: none !important;
    }


    footer#footer {
        background: #020617;
    }

    footer#footer .footer-top {
        background: #020617;
        border-top: 4px solid #0ea5e9;
        border-image: linear-gradient(to right, #0ea5e9, #22c55e) 1;
    }

    footer#footer .footer-top .row {
        row-gap: 28px;
    }

    footer#footer .footer-top h3,
    footer#footer .footer-top h4 {
        color: #ffffff;
        font-weight: 700;
        margin-bottom: 14px;
        letter-spacing: 0.02em;
    }

    footer#footer .footer-top h4 {
        position: relative;
        padding-bottom: 10px;
    }

    footer#footer .footer-top h4::after {
        content: '';
        position: absolute;
        left: 0;
        bottom: 0;
        width: 42px;
        height: 3px;
        background: #1a3250;
        border-radius: 999px;
        opacity: 1;
    }

    footer#footer .footer-info p {
        color: rgba(255, 255, 255, 0.72);
        margin: 10px 0 0;
        line-height: 1.7;
        max-width: 520px;
    }

    footer#footer .footer-links ul {
        list-style: none;
        padding: 0;
        margin: 0;
        display: grid;
        gap: 10px;
    }

    footer#footer .footer-links ul li a {
        color: rgba(255, 255, 255, 0.78);
        text-decoration: none;
        transition: color 0.2s ease;
    }

    footer#footer .footer-links h4::before {
        content: none !important;
    }

    footer#footer .footer-links ul li {
        border: 0 !important;
        padding: 0 !important;
        margin: 0 !important;
        box-shadow: none !important;
    }

    footer#footer .footer-links ul li a {
        border: 0 !important;
        box-shadow: none !important;
        padding: 0 !important;
        background: transparent !important;
    }

    footer#footer .footer-links ul li a:hover {
        color: #ffffff;
    }

    footer#footer .footer-contact p {
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
        line-height: 1.8;
        text-align: justify;
        text-justify: inter-word;
    }

    footer#footer .footer-contact strong {
        color: rgba(255, 255, 255, 0.92);
    }

    footer#footer .social-links {
        display: flex;
        gap: 10px;
        margin-top: 14px;
    }

    footer#footer .social-links a {
        width: 38px;
        height: 38px;
        border-radius: 999px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.12);
        color: #ffffff;
        transition: transform 0.2s ease, background 0.2s ease;
        text-decoration: none;
    }

    footer#footer .social-links a:hover {
        transform: translateY(-1px);
        background: rgba(255, 255, 255, 0.14);
    }

    footer#footer .copyright {
        color: rgba(255, 255, 255, 0.72);
        text-align: center;
        padding: 14px 0;
    }

    footer#footer .footer-contact p {
        color: #e5e7eb;
        text-align: justify;
        text-justify: inter-word;
    }

    .back-to-top {
        border-radius: 999px;
        width: 56px;
        height: 56px;
        right: 22px;
        bottom: 22px;
        background: #faa302 !important;
        color: #ffffff !important;
        font-size: 16px;
        box-shadow: 0 16px 34px rgba(2, 6, 23, 0.22);
        transition: transform 220ms ease, box-shadow 220ms ease, opacity 220ms ease;
    }

    .back-to-top i {
        font-size: 20px;
        line-height: 1;
    }

    .back-to-top:hover {
        transform: translateY(-2px);
        box-shadow: 0 18px 44px rgba(2, 6, 23, 0.26);
    }

    /* Modern Floating Rounded Navbar */
    #header {
        background: transparent !important;
        box-shadow: none !important;
        padding: 16px 20px !important;
        margin-top: 20px;
    }

    #header .navbar-container {
        background: rgba(26, 50, 80, 0.95);
        backdrop-filter: blur(10px);
        border-radius: 16px;
        padding: 14px 24px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.2);
        transition: background 0.25s ease, box-shadow 0.25s ease;
        max-width: 1280px;
        margin: 0 auto;
        width: calc(100% - 40px);
    }

    #header.header-scrolled .navbar-container {
        background: #faa302;
        box-shadow: 0 12px 40px rgba(0, 0, 0, 0.3);
        border-radius: 16px;
        max-width: 1280px;
        margin: 0 auto;
        width: calc(100% - 40px);
    }

    #header.header-transparent {
        background: transparent !important;
    }

    #header.header-scrolled {
        background: transparent !important;
        margin-top: 12px;
        padding: 16px 20px !important;
    }

    #header .navbar ul li a {
        color: #ffffff;
        font-weight: 600;
        font-size: 14px;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    #header .navbar ul li a:hover {
        color: #60a5fa;
    }

    #header .navbar .nav-link.active {
        color: #60a5fa;
    }

    /* Hero Section Carousel */
    #hero {
        position: relative;
        width: 100%;
        min-height: 72vh;
        overflow: hidden;
        margin-top: 0;
    }

    #hero .hero-container {
        position: relative;
        z-index: 3;
        text-align: center;
        padding: 92px 20px 56px;
        max-width: 1200px;
        margin: 0 auto;
        width: 100%;
    }

    /* Hero Swiper Pagination */
    #hero .hero-pagination {
        position: absolute;
        bottom: 40px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 10;
    }

    #hero .swiper-pagination-bullet {
        width: 12px;
        height: 12px;
        background: rgba(255, 255, 255, 0.4);
        opacity: 1;
        margin: 0 6px;
        transition: all 0.3s ease;
    }

    #hero .swiper-pagination-bullet-active {
        width: 32px;
        background: #ffffff;
        border-radius: 6px;
    }

    /* Floating Content Section */
    #floating-content {
        position: relative;
        z-index: 10;
    }

    #floating-content .floating-frame {
        background: rgba(255, 255, 255, 0.92);
        border-radius: 24px;
        border: 1px solid rgba(26, 50, 80, 0.28);
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.15);
        padding: 18px;
        overflow: hidden;
        position: relative;
    }

    #floating-content .floating-content-swiper {
        overflow: hidden;
    }

    #floating-content .floating-slide {
        border-radius: 18px;
        overflow: hidden;
        width: 100%;
        background: linear-gradient(135deg, #1a3250 0%, #2d4a7c 50%, #1a3250 100%);
        padding: 44px 32px;
        min-height: 320px;
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    #floating-content .floating-titlebar {
        position: absolute;
        bottom: 14px;
        left: 14px;
        right: 14px;
        background: rgba(0, 0, 0, 0.92);
        padding: 14px 18px;
        border-radius: 12px;
        box-shadow: 0 12px 26px rgba(0, 0, 0, 0.35);
    }

    #floating-content .swiper-button-prev,
    #floating-content .swiper-button-next {
        color: #0f172a !important;
        background: #ffffff !important;
        width: 54px;
        height: 54px;
        border-radius: 999px;
        box-shadow: 0 14px 34px rgba(15, 23, 42, 0.22);
        border: 1px solid rgba(15, 23, 42, 0.08);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        z-index: 20;
    }

    #floating-content .swiper-button-prev:hover,
    #floating-content .swiper-button-next:hover {
        transform: scale(1.06);
        box-shadow: 0 18px 44px rgba(15, 23, 42, 0.26);
    }

    #floating-content .swiper-button-prev::after,
    #floating-content .swiper-button-next::after {
        font-size: 20px;
        font-weight: 700;
        color: #0f172a;
    }

    /* Navbar Scroll Effect */
    #header.header-scrolled {
        background: transparent !important;
        box-shadow: none !important;
    }

    /* Responsive adjustments */
    @media (max-width: 992px) {
        #header .action-buttons {
            display: none !important;
        }

        #header .navbar ul {
            gap: 20px !important;
        }

        #header .mobile-nav-toggle {
            display: block !important;
        }

        #header .navbar-container {
            padding: 10px 16px;
        }
    }

    @media (max-width: 768px) {
        #header {
            margin-top: 10px;
            padding: 8px 12px !important;
        }

        #header .navbar-container {
            width: calc(100% - 24px);
            padding: 8px 12px;
            border-radius: 12px;
        }

        #header .logo-section h1 {
            font-size: 14px !important;
        }

        #header .logo-section p {
            font-size: 8px !important;
        }

        #header .logo-section > a > div:first-child {
            width: 32px !important;
            height: 32px !important;
        }

        #header .navbar ul {
            position: absolute;
            top: calc(100% + 10px);
            left: 20px;
            right: 20px;
            background: rgba(26, 50, 80, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 12px;
            flex-direction: column;
            padding: 20px;
            gap: 16px !important;
            display: none;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        }

        #header .navbar ul.mobile-open {
            display: flex !important;
        }

        #hero .hero-container {
            padding: 78px 20px 46px;
        }

        #hero .hero-container h1 {
            font-size: 28px !important;
        }

        #hero .hero-container p {
            font-size: 16px !important;
        }

        #floating-content {
            margin-top: -60px;
            padding: 0 12px;
        }

        #floating-content .floating-frame { padding: 14px; }
        #floating-content .floating-slide { padding: 34px 18px; min-height: 260px; }
        #floating-content .floating-titlebar { left: 12px; right: 12px; bottom: 12px; padding: 12px 14px; }

        #floating-content .swiper-slide h2 {
            font-size: 22px !important;
        }

        #floating-content .swiper-slide p {
            font-size: 16px !important;
        }

        #floating-content .swiper-button-prev,
        #floating-content .swiper-button-next {
            width: 46px;
            height: 46px;
        }

        /* Team Section Responsive */
        #team {
            padding: 60px 0;
        }

        #team .section-header h3 {
            font-size: 32px;
        }

        #team .section-header {
            margin-bottom: 40px;
        }

        #team .member-img {
            padding: 16px 16px 12px;
        }

        #team .member-info {
            padding: 14px 12px 16px;
        }

        #team .member-info h4 {
            font-size: 15px;
        }

        #team .member-info h4.long-name {
            font-size: 13px;
            line-height: 1.3;
        }

        #team .member-info p {
            font-size: 13px;
        }
    }

    @media (max-width: 768px) {
        .modal-bia-content {
            width: 95%;
            max-width: 95%;
        }

        .modal-bia-images {
            flex-direction: column;
        }
    }

    .section-header h3::after,
    .section-title h2::after,
    #portfolio .section-header h3::after,
    #team .section-header h3::after,
    #team .section-title h2::after {
        background: #1a3250 !important;
    }
</style>
@endsection

@section('content')

    <!-- ======= Header (Modern Floating Rounded Navbar) ======= -->
    <header id="header" class="fixed-top d-flex align-items-center header-transparent" style="z-index: 1000;">
            <div class="navbar-container d-flex align-items-center justify-content-between w-100">
            <!-- Logo Section -->
            <div class="logo-section d-flex align-items-center" style="gap: 12px; padding-left: 8px;">
                <a href="#hero" style="text-decoration: none; display: flex; align-items: center; gap: 12px;">
                    <!-- Icon Logo -->
                    <div style="width: 40px; height: 40px; border-radius: 9999px; overflow: visible; display: flex; align-items: center; justify-content: center; background: transparent; position: relative;">
                        <img src="{{ asset('images/bia.png') }}" alt="Logo BIA" style="width: 64px; height: 64px; object-fit: contain; display: block; border-radius: 9999px; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); filter: drop-shadow(0 10px 18px rgba(2, 6, 23, 0.35));" />
                    </div>
                    <div>
                        <h1 class="mb-0" style="font-size: 20px; font-weight: 700; color: #ffffff; letter-spacing: 0.02em; line-height: 1.2; margin: 0;">BOGOR INNOVATION AWARD</h1>
                        <p class="mb-0" style="font-size: 11px; color: rgba(255, 255, 255, 0.8); font-weight: 400; letter-spacing: 0.05em; text-transform: uppercase; margin: 0;">EVENT PLATFORM</p>
                    </div>
                </a>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons d-flex align-items-center" style="gap: 12px;">
                <a href="#hero" class="btn-register" style="background: #1a3250; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.3s ease; text-decoration: none;" onmouseover="if(document.getElementById('header').classList.contains('header-scrolled')){this.style.background='#e99600'; this.style.borderColor='rgba(255,255,255,0.65)';} else {this.style.background='#2563eb'; this.style.borderColor='rgba(255,255,255,0.3)';} this.style.transform='translateY(-2px)'" onmouseout="if(document.getElementById('header').classList.contains('header-scrolled')){this.style.background='#faa302'; this.style.border='1px solid rgba(255,255,255,0.55)'; this.style.borderColor='rgba(255,255,255,0.55)';} else {this.style.background='#1a3250'; this.style.border='1px solid rgba(255, 255, 255, 0.2)'; this.style.borderColor='rgba(255,255,255,0.2)';} this.style.transform='translateY(0)'">
                    <i class="bi bi-house-door" style="font-size: 16px;"></i>
                    Home
                </a>
                <a href="https://bia.kotabogor.go.id/login" class="btn-login" style="background: #1a3250; color: #ffffff; border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 8px; padding: 10px 20px; font-size: 14px; font-weight: 600; display: flex; align-items: center; gap: 8px; cursor: pointer; transition: all 0.3s ease; text-decoration: none;" onmouseover="if(document.getElementById('header').classList.contains('header-scrolled')){this.style.background='#e99600'; this.style.borderColor='rgba(255,255,255,0.65)';} else {this.style.background='#2563eb'; this.style.borderColor='rgba(255,255,255,0.3)';} this.style.transform='translateY(-2px)'" onmouseout="if(document.getElementById('header').classList.contains('header-scrolled')){this.style.background='#faa302'; this.style.border='1px solid rgba(255,255,255,0.55)'; this.style.borderColor='rgba(255,255,255,0.55)';} else {this.style.background='#1a3250'; this.style.border='1px solid rgba(255, 255, 255, 0.2)'; this.style.borderColor='rgba(255,255,255,0.2)';} this.style.transform='translateY(0)'">
                    <i class="bi bi-person-plus" style="font-size: 16px;"></i>
                    Daftar
                </a>
            </div>
        </div>
    </header>
    <!-- End Header -->

    <!-- ======= Hero Section (Carousel dengan 2 Slides) ======= -->
    <section id="hero" style="position: relative; width: 100%; min-height: 72vh; overflow: hidden; margin-top: 0;">
        <div class="swiper hero-swiper" style="width: 100%; height: 100%;">
            <div class="swiper-wrapper">
                <!-- Slide 2 -->
                <div class="swiper-slide" style="position: relative; width: 100%; min-height: 72vh; display: flex; align-items: center; justify-content: center;">
                    <!-- Background Image with Overlay -->
                    <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-image: url('{{ asset('images/Gedung-Balai-Kota-Bogor-tampak-depan-Rxerself-wikipedia-2155310004.jpg') }}'); background-size: cover; background-position: center; background-repeat: no-repeat; z-index: 1;">
                        <!-- Dark Ocean-like Overlay -->
                        <div style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(15, 23, 42, 0.24) 0%, rgba(26, 50, 80, 0.40) 50%, rgba(15, 23, 42, 0.52) 100%); z-index: 2;"></div>
                    </div>
                    <!-- Content -->
                    <div class="hero-container" style="position: relative; z-index: 3; text-align: center; padding: 92px 20px 56px; max-width: 1200px; margin: 0 auto; width: 100%;">
                        <h1 style="font-size: clamp(24px, 3.6vw, 48px); font-weight: 700; color: #ffffff; margin-bottom: 18px; line-height: 1.15; text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3); letter-spacing: 0.02em;">
                            INOVASI TERBAIK KOTA BOGOR
                        </h1>
                        <p style="font-size: clamp(14px, 1.6vw, 20px); color: rgba(255, 255, 255, 0.95); font-weight: 400; line-height: 1.4; max-width: 900px; margin: 0 auto; text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2); white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            Dukung kreativitas dan inovasi masyarakat untuk kemajuan bersama
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Hero Section -->

    <div id="gradient-band">

    <!-- ======= Floating Content Section (Carousel) ======= -->
    <section id="floating-content" style="position: relative; z-index: 10; margin-top: -80px; padding: 0 20px;">
        <div style="max-width: 1180px; margin: 0 auto;">
            <div class="floating-frame">
                <div class="swiper floating-content-swiper" style="width: 100%; padding: 0;">
                    <div class="swiper-wrapper">
                        <!-- Menu 1 -->
                        <div class="swiper-slide">
                            <div class="floating-slide">
                                <!-- Navigation Arrows -->
                                
                                <!-- Content -->
                                <div style="text-align: center; color: #ffffff; z-index: 2;">
                                    <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 16px;">Visi Kota Bogor 2025-2030</h2>
                                    <p style="font-size: 18px; max-width: 700px; margin: 0 auto; color: #ffffff; opacity: 1;"><strong>BOGOR BERES - BOGOR MAJU</strong></p>
                                </div>
                                
                                <!-- Title Bar at Bottom -->
                                <div class="floating-titlebar">
                                    <h3 style="color: #ffffff; font-size: 18px; font-weight: 600; margin: 0;">Visi Kota Bogor 2025-2030</h3>
                                </div>
                            </div>
                        </div>
                        <!-- Menu 2 -->
                        <div class="swiper-slide">
                            <div class="floating-slide">
                                <!-- Navigation Arrows -->
                                
                                <!-- Content -->
                                <div style="text-align: center; color: #ffffff; z-index: 2;">
                                    <h2 style="font-size: 32px; font-weight: 700; margin-bottom: 16px;">Misi Kota Bogor 2025 - 2030</h2>
                                    <div style="font-size: 18px; opacity: 0.95; max-width: 700px; margin: 0 auto; text-align: left; display: inline-block;">
                                        <ol style="margin: 0; padding-left: 20px;">
                                            <li>Mewujudkan Kota Bogor yang Cerdas</li>
                                            <li>Mewujudkan Kota Bogor yang Sehat dan Sejahtera</li>
                                            <li>Mewujudkan Kota Bogor yang Lancar</li>
                                        </ol>
                                    </div>
                                </div>
                                
                                <!-- Title Bar at Bottom -->
                                <div class="floating-titlebar">
                                    <h3 style="color: #ffffff; font-size: 18px; font-weight: 600; margin: 0;">Misi Kota Bogor 2025 - 2030</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="swiper-button-prev floating-prev"></div>
                    <div class="swiper-button-next floating-next"></div>
                </div>
            </div>
        </div>
    </section>
    <!-- End Floating Content Section -->

    <!-- React Components Container (for future use) -->
    <div id="react-root-navbar-hero" style="display: none;"></div>

    <main id="main">

        <!-- ======= About Us Section ======= -->
        <section id="about" class="pt-5">
            <div class="container" data-aos="fade-up">
                <div id="react-root"></div>

                <div class="bia-about-card" id="biaAboutCard">
                    <div class="bia-about-tabs" role="tablist" aria-label="Bogor Innovation Award">
                        <button type="button" class="bia-about-tab active" data-bia-tab="tentang" data-bia-image="{{ asset('images/bia-landing.png') }}" role="tab" aria-selected="true">
                            <span class="bia-about-step">01</span>
                            <span>
                                <div class="bia-about-tab-title">Tentang BIA</div>
                                <div class="bia-about-tab-subtitle">Bogor Innovation Award</div>
                            </span>
                        </button>
                        <button type="button" class="bia-about-tab" data-bia-tab="maksud" data-bia-image="https://bia.kotabogor.go.id/assets/landing/img/goals.png" role="tab" aria-selected="false">
                            <span class="bia-about-step">02</span>
                            <span>
                                <div class="bia-about-tab-title">Maksud &amp; Tujuan</div>
                                <div class="bia-about-tab-subtitle">Tujuan pelaksanaan</div>
                            </span>
                        </button>
                        <button type="button" class="bia-about-tab" data-bia-tab="manfaat" data-bia-image="https://bia.kotabogor.go.id/assets/landing/img/about-plan.jpg" role="tab" aria-selected="false">
                            <span class="bia-about-step">03</span>
                            <span>
                                <div class="bia-about-tab-title">Manfaat</div>
                                <div class="bia-about-tab-subtitle">Benefit peserta</div>
                            </span>
                        </button>
                        <button type="button" class="bia-about-tab" data-bia-tab="dasar" data-bia-image="https://bia.kotabogor.go.id/assets/landing/img/DH.png" role="tab" aria-selected="false">
                            <span class="bia-about-step">04</span>
                            <span>
                                <div class="bia-about-tab-title">Dasar Hukum</div>
                                <div class="bia-about-tab-subtitle">Landasan regulasi</div>
                            </span>
                        </button>
                    </div>

                    <div class="bia-about-body">
                        <div class="bia-about-content">
                            <div class="bia-about-pane active" data-bia-pane="tentang" role="tabpanel">
                                <h2>BOGOR INNOVATION AWARD</h2>
                                <p>Bogor Innovation Award (BIA) adalah lomba inovasi yang diselenggarakan oleh Bapperida Kota Bogor ditujukan untuk warga Kota Bogor sebagai bentuk apresiasi pemerintah kepada warga Kota Bogor yang sudah berinovasi.</p>
                            </div>

                            <div class="bia-about-pane" data-bia-pane="maksud" role="tabpanel">
                                <h2>MAKSUD &amp; TUJUAN</h2>
                                <ol>
                                    <li>Mendorong kreativitas dan inovasi masyarakat Kota Bogor.</li>
                                    <li>Membentuk budaya kreatif dan inovatif di bidang IPTEK sebagai solusi peningkatan daya saing Kota Bogor.</li>
                                    <li>Memberikan penghargaan kepada masyarakat (pelajar, mahasiswa, peneliti, dan masyarakat umum) yang menghasilkan karya kreatif dan inovatif.</li>
                                    <li>Mendorong pertumbuhan industri kreatif di Kota Bogor.</li>
                                    <li>Meningkatkan Indeks Inovasi Daerah.</li>
                                    <li>Mendorong terwujudnya masyarakat yang cerdas.</li>
                                </ol>
                            </div>

                            <div class="bia-about-pane" data-bia-pane="manfaat" role="tabpanel">
                                <h2>MANFAAT</h2>
                                <p><b>Total hadiah 126.000.000</b></p>
                                <ol>
                                    <li>Mendapatkan hadiah uang.</li>
                                    <li>Mendapatkan sertifikat.</li>
                                    <li>Mendapatkan penghargaan.</li>
                                    <li>Difasilitasi untuk sertifikasi HKI.</li>
                                    <li>Siap diinkubasi dan menjadi Duta Inovasi Kota Bogor.</li>
                                </ol>
                            </div>

                            <div class="bia-about-pane" data-bia-pane="dasar" role="tabpanel">
                                <h2>DASAR HUKUM</h2>
                                <ol>
                                    <li>UU No. 11 Tahun 2019 tentang Sinasiptek.</li>
                                    <li>PP No. 38 Tahun 2017 tentang Inovasi Daerah.</li>
                                    <li>Permenpan RB No. 3 Tahun 2018 tentang Kompetisi Inovasi Pelayanan Publik.</li>
                                    <li>Peraturan Bersama Menristek dan Mendagri No. 03/2012 dan No. 36/2012 tentang SIDa.</li>
                                    <li>Permendagri No. 104/2018 tentang Penilaian dan Pemberian Penghargaan/Insentif Inovasi Daerah.</li>
                                    <li>Perda Kota Bogor No. 12/2023 tentang APBD Kota Bogor Tahun 2024.</li>
                                </ol>
                            </div>
                        </div>

                        <div class="bia-about-media">
                            <img id="biaAboutImage" src="{{ asset('images/bia-landing.png') }}" alt="Bogor Innovation Award">
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End About Us Section -->

        <!-- ======= Services Section (Bidang Lomba) ======= -->
        <section id="services" class="py-5">
            <div class="container" data-aos="fade-up">

                <header class="section-header wow fadeInUp">
                    <h3>Bidang Lomba</h3>
                    <p>Pilih bidang lomba yang sesuai dengan ide inovasi kamu untuk berpartisipasi dalam Bogor Innovation Award.</p>
                </header>

                <div id="bidangAccordion" class="bidang-accordion" data-aos="fade-up" data-aos-delay="50">
                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/energi.png" alt="Energi Terbarukan">
                                </div>
                                <h5 class="bidang-title">Energi Terbarukan</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-energi" aria-expanded="false" aria-controls="bidang-energi">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-energi" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Energi terbarukan merujuk pada sumber daya energi alam yang dapat diperbaharui secara terus-menerus dan tidak terbatas, seperti sinar matahari, angin, air, panas bumi, dan biomassa.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/agri.png" alt="Pangan dan Agribisnis">
                                </div>
                                <h5 class="bidang-title">Pangan &amp; Agribisnis</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-agri" aria-expanded="false" aria-controls="bidang-agri">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-agri" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Pangan dalam agribisnis merupakan suatu keharusan agar produk yang dihasilkan selalu mendapat tempat di mata konsumen dan memberikan nilai tambah yang optimal bagi para pelaku yang terlibat di dalamnya.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/tik.png" alt="Teknologi Informasi &amp; Komunikasi">
                                </div>
                                <h5 class="bidang-title">Teknologi Informasi &amp; Komunikasi</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-tik" aria-expanded="false" aria-controls="bidang-tik">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-tik" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Kompetisi yang bertujuan untuk merangsang kreativitas dan mendorong pengembangan ide-ide baru di bidang teknologi informasi dan komunikasi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/air.png" alt="Air Minum, Kebersihan dan Lingkungan Hidup">
                                </div>
                                <h5 class="bidang-title">Air Minum, Kebersihan dan Lingkungan Hidup</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-air" aria-expanded="false" aria-controls="bidang-air">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-air" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Bertujuan untuk mencari ide-ide kreatif dan solusi inovatif dalam mengatasi permasalahan terkait air bersih, sanitasi, dan lingkungan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/trans.png" alt="Transportasi Ramah Lingkungan">
                                </div>
                                <h5 class="bidang-title">Transportasi Ramah Lingkungan</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-trans" aria-expanded="false" aria-controls="bidang-trans">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-trans" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Transportasi ramah lingkungan atau Green Transportation merupakan inovasi berkelanjutan yang dipromosikan untuk mengurangi emisi karbon, mengurangi polusi, dan menghemat energi.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/pndidik.png" alt="Pendidikan">
                                </div>
                                <h5 class="bidang-title">Pendidikan</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-pendidikan" aria-expanded="false" aria-controls="bidang-pendidikan">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-pendidikan" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Inovasi pendidikan adalah gagasan, produk, atau pekerjaan baru yang dapat digunakan sebagai pembaharu untuk mencapai tujuan pendidikan atau memecahkan masalah dalam dunia pendidikan.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/kerajin.png" alt="Kerajinan Rumah Tangga">
                                </div>
                                <h5 class="bidang-title">Kerajinan Rumah Tangga</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-kerajin" aria-expanded="false" aria-controls="bidang-kerajin">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-kerajin" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Penerapan ide baru dalam pembuatan barang kerajinan di rumah, dengan memanfaatkan teknik, bahan, atau desain inovatif untuk meningkatkan kualitas, fungsi, dan efisiensi produk.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/sosial.png" alt="Sosial">
                                </div>
                                <h5 class="bidang-title">Sosial</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-sosial" aria-expanded="false" aria-controls="bidang-sosial">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-sosial" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Inovasi sosial adalah kegiatan pemberdayaan yang dapat menyelesaikan permasalahan/kebutuhan sosial dan mendorong perbaikan kapabilitas dan hubungan sosial, serta pemanfaatan aset dan sumber daya yang lebih baik.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/ekonomi.png" alt="Ekonomi Kreatif">
                                </div>
                                <h5 class="bidang-title">Ekonomi Kreatif</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-ekonomi" aria-expanded="false" aria-controls="bidang-ekonomi">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-ekonomi" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Ekonomi kreatif merupakan proses ekonomi yang mencakup kegiatan produksi dan distribusi barang serta jasa yang membutuhkan gagasan kreatif dan kemampuan intelektual dalam pengembangannya.</p>
                            </div>
                        </div>
                    </div>

                    <div class="bidang-item">
                        <div class="bidang-header">
                            <div class="bidang-left">
                                <div class="bidang-icon">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/obat.png" alt="Kesehatan &amp; Obat-obatan">
                                </div>
                                <h5 class="bidang-title">Kesehatan &amp; Obat-obatan</h5>
                            </div>
                            <button class="bidang-toggle" type="button" data-bs-toggle="collapse" data-bs-target="#bidang-obat" aria-expanded="false" aria-controls="bidang-obat">
                                <i class="bi bi-chevron-down"></i>
                            </button>
                        </div>
                        <div id="bidang-obat" class="collapse bidang-collapse" data-bs-parent="#bidangAccordion">
                            <div class="bidang-body">
                                <p>Inovasi dalam kesehatan dan obat-obatan mencakup berbagai terobosan dan kemajuan yang dirancang untuk meningkatkan kualitas perawatan kesehatan, mengatasi penyakit, dan memperbaiki kualitas hidup pasien.</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- End Services Section -->

        <!-- ======= Facts Section (Data Kategori Peserta) ======= -->
        <section id="facts" class="home-section home-key-figures">
            <div class="trigger trigger-facts"></div>
            <div class="wrapper">
                <div class="facts-layout">
                    <div class="facts-content">
                        <div class="title animating-element">
                            <h6>DATA PESERTA 2025</h6>
                            <h2>Data kategori peserta Bogor Innovation Award</h2>
                        </div>

                        <div class="figures animating-element">
                            <div class="facts-grid">
                                <div class="inner peserta-card">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-people-fill"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label">Total Peserta</p>
                                </div>

                                <div class="inner">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-mortarboard-fill"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label">Pelajar SMP/MTS</p>
                                </div>

                                <div class="inner">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-mortarboard"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label">Pelajar SMA/SMK/MA</p>
                                </div>

                                <div class="inner">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-building"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label fact-label-long">Perguruan Tinggi / Lembaga / Pelaku Usaha</p>
                                </div>

                                <div class="inner">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-people"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label">Masyarakat</p>
                                </div>

                                <div class="inner">
                                    <div class="fact-top">
                                        <div class="fact-icon"><i class="bi bi-person-badge-fill"></i></div>
                                        <div class="fact-number"><span class="counting">0</span></div>
                                    </div>
                                    <p class="fact-label">ASN</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="facts-media">
                        <div class="facts-img animating-element text-center">
                            <div class="facts-media-stack" aria-hidden="true">
                                <div class="facts-media-item facts-media-primary" style="background: #ffffff url('/images/5013046-removebg-preview.png') center/contain no-repeat !important;"></div>
                                <div class="facts-media-item facts-media-secondary" style="background: #ffffff url('/images/5278822-removebg-preview.png') center/contain no-repeat !important;"></div>
                                <div class="facts-media-badge">Curabitur congue pretium</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Facts Section -->

        <!-- ======= Call To Action Section (Dokumen Persyaratan Lomba) ======= -->
        <section id="call-to-action" class="py-5">
            <div class="container" data-aos="zoom-in">
                <div class="cta-panel">
                    <div class="cta-left">
                        <div class="cta-tag">
                            <i class="bi bi-lightning-charge-fill"></i>
                            <span>SIAP MULAI?</span>
                        </div>

                        <h3 class="cta-heading">Dokumen Persyaratan Lomba</h3>

                        <p class="cta-description">
                                Unduh dan lengkapi dokumen persyaratan berikut untuk berpartisipasi dalam Bogor Innovation Award.
                                Pastikan semua berkas yang diperlukan telah dipenuhi dan diisi dengan benar.
                            </p>
                    </div>

                    <div class="cta-buttons">
                        <a href="https://drive.google.com/drive/folders/1e-EcFPIT0KZGvvBHEHFS9QDmLXjVGTti?usp=sharing" class="cta-btn-primary" target="_blank">
                            <span>Unduh Dokumen</span>
                            <i class="bi bi-file-earmark-arrow-down"></i>
                        </a>
                        <a href="#" class="cta-btn-secondary" role="button" data-bs-toggle="modal" data-bs-target="#ctaVideoModal" aria-controls="ctaVideoModal">
                            <span>Lihat Video</span>
                            <i class="bi bi-play-circle"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="modal fade" id="ctaVideoModal" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered modal-lg">
                    <div class="modal-content">
                        <div class="modal-body p-0">
                            <div class="ratio ratio-16x9">
                                <iframe id="ctaYoutubeFrame" src="" title="YouTube video" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- End Call To Action Section -->

        <!-- ======= Portfolio Section (Kegiatan BIA 2025) ======= -->
        <section id="portfolio" class="py-5">
            <div class="container">

                <header class="section-header">
                    <h3 class="section-title">Kegiatan BIA 2025</h3>
                    <p>Berbagai kegiatan dan aktivitas dalam rangkaian acara Bogor Innovation Award 2025</p>
                </header>

                <!-- Filter Buttons -->
                <div class="portfolio-filters">
                    <ul>
                        <li class="filter-active" data-filter="*">Semua Kegiatan</li>
                        <li data-filter=".filter-kickoff">Kick Off</li>
                        <li data-filter=".filter-validasi">Validasi</li>
                        <li data-filter=".filter-festival">Festival</li>
                    </ul>
                </div>

                <div class="row portfolio-container">

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-1.png" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-1.png" class="img-fluid" alt="Kegiatan BIA 1">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award tahun 2025</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">2025</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-kickoff">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-2.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-2.JPG" class="img-fluid" alt="Kick Off BIA 2025">
                                </a>
                                <span class="portfolio-badge">KICK OFF</span>
                                <span class="portfolio-featured">
                                    <i class="bi bi-star-fill"></i>
                                    FEATURED
                                </span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kick Off BIA 2025</h4>
                                <p class="portfolio-description">Acara pembukaan resmi Bogor Innovation Award tahun 2025</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">Kick Off</span>
                                        <span class="tag">Opening</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-3.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-3.JPG" class="img-fluid" alt="Kegiatan BIA 3">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">Event</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-4.jpg" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-4.jpg" class="img-fluid" alt="Kegiatan BIA 4">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">Event</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-validasi">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-5.jpg" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-5.jpg" class="img-fluid" alt="Validasi Lapangan">
                                </a>
                                <span class="portfolio-badge">VALIDASI</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Validasi Lapangan</h4>
                                <p class="portfolio-description">Proses validasi dan verifikasi inovasi peserta di lapangan</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">Validasi</span>
                                        <span class="tag">Verifikasi</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-6.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-6.JPG" class="img-fluid" alt="Kegiatan BIA 6">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">Event</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-7.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-7.JPG" class="img-fluid" alt="Kegiatan BIA 7">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">Event</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-festival">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-8.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-8.JPG" class="img-fluid" alt="Festival BIA">
                                </a>
                                <span class="portfolio-badge">FESTIVAL</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Festival BIA 2025</h4>
                                <p class="portfolio-description">Festival inovasi dan pameran karya peserta Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">Festival</span>
                                        <span class="tag">Pameran</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-md-6 portfolio-item filter-umum">
                        <div class="portfolio-card">
                            <div class="portfolio-image-wrapper">
                                <a href="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-9.JPG" class="portfolio-lightbox" data-gallery="portfolio-gallery">
                                    <img src="https://bia.kotabogor.go.id/assets/landing/img/portfolio/bia25-9.JPG" class="img-fluid" alt="Kegiatan BIA 9">
                                </a>
                                <span class="portfolio-badge">UMUM</span>
                            </div>
                            <div class="portfolio-content">
                                <h4 class="portfolio-title">Kegiatan BIA 2025</h4>
                                <p class="portfolio-description">Berbagai kegiatan dalam rangkaian acara Bogor Innovation Award</p>
                                <div class="portfolio-footer">
                                    <div class="portfolio-tags">
                                        <span class="tag">BIA</span>
                                        <span class="tag">Event</span>
                                    </div>
                                    <span class="portfolio-year">2025</span>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- End Portfolio Section -->

        <!-- ======= Team Section (Juri BIA) ======= -->
        <section id="team" class="py-5">
            <div class="container aos-init aos-animate" data-aos="fade-up" data-aos-delay="100">
                <div class="container section-title" data-aos="fade-up">
                    <h2>JURI BIA</h2>
                    <p>Bogor Innovation Award Tahun 2025</p>
                </div>

                <div class="team-controls d-flex justify-content-end mb-3">
                    <button class="team-control-btn team-prev" type="button" tabindex="0" aria-label="Previous slide"><i class="bi bi-chevron-left"></i></button>
                    <button class="team-control-btn team-next" type="button" tabindex="0" aria-label="Next slide"><i class="bi bi-chevron-right"></i></button>
                </div>

                <div class="swiper team-swiper">
                    <div class="swiper-wrapper">
                        <div class="swiper-slide">
                            <div class="team-card">
                                <div class="member-img">
                                    <img src="{{ asset('images/akbar-removebg-preview.png') }}" class="img-fluid" alt="Dr. Drs. Akbar Ali, M.Si">
                                    <div class="juri-label">JURI 1</div>
                                    <div class="social-overlay">
                                        <div class="social-links">
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4 class="long-name">Dr. Drs. Akbar Ali, M.Si</h4>
                                    <p>Ketua Juri</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="team-card">
                                <div class="member-img">
                                    <img src="{{ asset('images/irwan-removebg-preview.png') }}" class="img-fluid" alt="Irwan Budhi Iswanto, ST, MBA">
                                    <div class="juri-label">JURI 2</div>
                                    <div class="social-overlay">
                                        <div class="social-links">
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4 class="long-name">Irwan Budhi Iswanto, ST, MBA</h4>
                                    <p>Anggota Juri</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="team-card">
                                <div class="member-img">
                                    <img src="{{ asset('images/lin-removebg-preview.png') }}" class="img-fluid" alt="R. Iin Roseptina Maryam, S.E., M.Si">
                                    <div class="juri-label">JURI 3</div>
                                    <div class="social-overlay">
                                        <div class="social-links">
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4 class="long-name">R. Iin Roseptina Maryam, S.E., M.Si</h4>
                                    <p>Anggota Juri</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="team-card">
                                <div class="member-img">
                                    <img src="{{ asset('images/heny-removebg-preview.png') }}" class="img-fluid" alt="Henny Nurliani, S.Pi, M.M">
                                    <div class="juri-label">JURI 4</div>
                                    <div class="social-overlay">
                                        <div class="social-links">
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4>Henny Nurliani, S.Pi, M.M</h4>
                                    <p>Anggota Juri</p>
                                </div>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="team-card">
                                <div class="member-img">
                                    <img src="{{ asset('images/tri-removebg-preview.png') }}" class="img-fluid" alt="Dr. Ir. Tri Prartono, M.Sc">
                                    <div class="juri-label">JURI 5</div>
                                    <div class="social-overlay">
                                        <div class="social-links">
                                            <a href="#"><i class="bi bi-twitter-x"></i></a>
                                            <a href="#"><i class="bi bi-linkedin"></i></a>
                                            <a href="#"><i class="bi bi-instagram"></i></a>
                                        </div>
                                    </div>
                                </div>
                                <div class="member-info">
                                    <h4>Dr. Ir. Tri Prartono, M.Sc</h4>
                                    <p>Anggota Juri</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
        <!-- End Team Section -->

        <!-- ======= Modal Popup Bapperida ======= -->
        <div id="biaModal" class="modal-bia">
            <div class="modal-bia-content">
                <span class="modal-bia-close">&times;</span>
                <div class="modal-bia-images">
                    <img src="https://bapperida.kotabogor.go.id/assets/portal/img/pop-up-bapperida.png" alt="Pop up Bapperida" />
                    <img src="https://bapperida.kotabogor.go.id/po-content/uploads/hasil_skm_semester_i_tahun_2025.jpg" alt="Hasil SKM" />
                </div>
            </div>
        </div>
        <!-- End Modal Popup -->

        <!-- ======= Contact Section ======= -->
        <section id="contact" class="py-5">
            <div class="container" data-aos="fade-up">

                <div class="section-header">
                    <h3>Hubungi Kami</h3>
                    <p>Customer Service</p>
                </div>

                <div class="row contact-info">

                    <div class="col-md-4">
                        <div class="contact-address">
                            <i class="bi bi-geo-alt"></i>
                            <h3>Alamat</h3>
                            <address>Jl. Kapten Muslihat No.21 Bogor 16121</address>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-phone">
                            <i class="bi bi-phone"></i>
                            <h3>Nomor Whatsapp</h3>
                            <p>Lusi <a href="https://wa.me/62818720014">0818720014</a></p>
                            <p>Amsal <a href="https://wa.me/6281282875814">081282875814</a></p>
                            <p>Dwi Hari <a href="https://wa.me/6282221863282">082221863282</a></p>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="contact-email">
                            <i class="bi bi-envelope"></i>
                            <h3>Email</h3>
                            <p><a href="mailto:litbangbappeda@kotabogor.go.id">litbangbappeda@kotabogor.go.id</a></p>
                        </div>
                    </div>

                </div>

            </div>
        </section>
        <!-- End Contact Section -->

    </main>

    </div>

    <!-- ======= Footer ======= -->
    <footer id="footer">
        <div class="footer-top">
            <div class="container">
                <div class="row">

                    <div class="col-lg-5 col-md-12 footer-info">
                        <h3>
                            <img src="https://bia.kotabogor.go.id/assets/landing/img/hom.png" style="width: 180px; height: auto;" alt="Bapperida Kota Bogor">
                        </h3>
                        <p>
                            Badan Perencanaan Pembangunan Riset dan
                            Inovasi Daerah (Bapperida) Kota Bogor
                        </p>
                    </div>

                    <div class="col-lg-3 col-md-6 footer-links">
                        <h4>Useful Links</h4>
                        <ul>
                            <li><a href="#hero">Home</a></li>
                            <li><a href="#about">Bogor Innovation Award</a></li>
                            <li><a href="#services">Bidang Lomba</a></li>
                            <li><a href="#portfolio">Kegiatan BIA 2025</a></li>
                            <li><a href="#team">Juri BIA</a></li>
                            <li><a href="#contact">Kontak</a></li>
                        </ul>
                    </div>

                    <div class="col-lg-4 col-md-6 footer-contact">
                        <h4>Kontak Kami</h4>
                        <p>
                            Jl. Kapten Muslihat No.21<br>
                            Bogor 16121<br>
                            <strong>Phone:</strong> 0251-8338052<br>
                            <strong>Email:</strong> bapperida@kotabogor.go.id<br>
                            <strong>Instagram:</strong> @bapperida.kotabogor<br>
                            <strong>Website:</strong> www.bapperida.kotabogor.go.id
                        </p>

                        <div class="social-links">
                            <a href="https://www.bapperida.kotabogor.go.id" target="_blank" rel="noopener" class="twitter"><i class="bi bi-twitter"></i></a>
                            <a href="https://www.bapperida.kotabogor.go.id" target="_blank" rel="noopener" class="facebook"><i class="bi bi-facebook"></i></a>
                            <a href="https://www.instagram.com/bapperida.kotabogor/" target="_blank" rel="noopener" class="instagram"><i class="bi bi-instagram"></i></a>
                            <a href="https://www.bapperida.kotabogor.go.id" target="_blank" rel="noopener" class="linkedin"><i class="bi bi-linkedin"></i></a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="container">
            <div class="copyright">
                Copyright &copy; 2025 <strong>Pemerintah Kota Bogor</strong>. All Rights Reserved
            </div>
            <div class="credits"></div>
        </div>
    </footer>
    <!-- End Footer -->

    <a href="#" class="back-to-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

@endsection

@section('script')
@vite('resources/js/app.jsx')
<script>
    // Navbar scroll effect
    window.addEventListener('scroll', function() {
        const header = document.getElementById('header');
        const homeBtn = document.querySelector('#header .action-buttons .btn-register');
        const daftarBtn = document.querySelector('#header .action-buttons .btn-login');
        if (window.scrollY > 50) {
            header.classList.add('header-scrolled');
            if (homeBtn) {
                homeBtn.style.background = '#faa302';
                homeBtn.style.border = '1px solid rgba(255,255,255,0.55)';
                homeBtn.style.borderColor = 'rgba(255,255,255,0.55)';
                homeBtn.style.color = '#ffffff';
            }
            if (daftarBtn) {
                daftarBtn.style.background = '#faa302';
                daftarBtn.style.border = '1px solid rgba(255,255,255,0.55)';
                daftarBtn.style.borderColor = 'rgba(255,255,255,0.55)';
                daftarBtn.style.color = '#ffffff';
            }
        } else {
            header.classList.remove('header-scrolled');
            if (homeBtn) {
                homeBtn.style.background = '#1a3250';
                homeBtn.style.border = '1px solid rgba(255, 255, 255, 0.2)';
                homeBtn.style.borderColor = 'rgba(255,255,255,0.2)';
                homeBtn.style.color = '#ffffff';
            }
            if (daftarBtn) {
                daftarBtn.style.background = '#1a3250';
                daftarBtn.style.border = '1px solid rgba(255, 255, 255, 0.2)';
                daftarBtn.style.borderColor = 'rgba(255,255,255,0.2)';
                daftarBtn.style.color = '#ffffff';
            }
        }
    });

    // Team card click effect - biru saat diklik
    document.addEventListener('DOMContentLoaded', function() {
        const teamCards = document.querySelectorAll('#team .team-card');
        teamCards.forEach(card => {
            card.style.cursor = 'default';
        });

        // Portfolio Filter Functionality
        const portfolioFilters = document.querySelectorAll('#portfolio .portfolio-filters li');
        const portfolioItems = document.querySelectorAll('#portfolio .portfolio-item');
        const portfolioContainer = document.querySelector('#portfolio .portfolio-container');

        const portfolioSection = document.querySelector('#portfolio');
        if (portfolioSection) {
            portfolioSection.querySelectorAll('[data-aos]').forEach((el) => {
                el.removeAttribute('data-aos');
                el.removeAttribute('data-aos-delay');
                el.removeAttribute('data-aos-duration');
                el.removeAttribute('data-aos-easing');
                el.removeAttribute('data-aos-offset');
            });
        }

        let portfolioRevealObserver = null;
        const setupPortfolioReveal = () => {
            const cards = Array.from(document.querySelectorAll('#portfolio .portfolio-card'));
            if (!cards.length) return;

            cards.forEach((card, idx) => {
                if (!card.classList.contains('bia-reveal')) {
                    card.classList.add('bia-reveal');
                }
                if (!card.style.transitionDelay) {
                    card.style.transitionDelay = `${Math.min(idx * 70, 280)}ms`;
                }
            });

            if (!('IntersectionObserver' in window)) {
                cards.forEach((card) => card.classList.add('is-revealed'));
                return;
            }

            portfolioRevealObserver = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;
                    const el = entry.target;
                    el.classList.add('is-revealed');
                    portfolioRevealObserver.unobserve(el);
                });
            }, { threshold: 0.16, rootMargin: '0px 0px -10% 0px' });

            cards.forEach((card) => {
                if (!card.classList.contains('is-revealed')) {
                    portfolioRevealObserver.observe(card);
                }
            });
        };

        setupPortfolioReveal();

        if (typeof GLightbox !== 'undefined') {
            GLightbox({ selector: '#portfolio .portfolio-lightbox' });
        }

        let iso = null;
        const whenPortfolioImagesReady = (container, cb) => {
            if (!container) return cb();
            const imgs = Array.from(container.querySelectorAll('img'));
            let pending = imgs.length;
            if (!pending) return cb();

            const done = () => {
                pending -= 1;
                if (pending <= 0) cb();
            };

            imgs.forEach((img) => {
                if (img.complete) return done();
                img.addEventListener('load', done, { once: true });
                img.addEventListener('error', done, { once: true });
            });
        };

        if (portfolioContainer && typeof Isotope !== 'undefined') {
            whenPortfolioImagesReady(portfolioContainer, () => {
                iso = new Isotope(portfolioContainer, {
                    itemSelector: '.portfolio-item',
                    layoutMode: 'fitRows',
                    percentPosition: true,
                    transitionDuration: '0.45s',
                    hiddenStyle: {
                        opacity: 0
                    },
                    visibleStyle: {
                        opacity: 1
                    },
                    stagger: 0
                });
            });
        }

        portfolioFilters.forEach(filter => {
            filter.addEventListener('click', function() {
                portfolioFilters.forEach(f => f.classList.remove('filter-active'));
                this.classList.add('filter-active');
                const filterValue = this.getAttribute('data-filter');

                if (iso) {
                    iso.arrange({ filter: filterValue, layoutInstant: true });
                    if (portfolioRevealObserver) {
                        window.requestAnimationFrame(() => {
                            document.querySelectorAll('#portfolio .portfolio-card.bia-reveal:not(.is-revealed)').forEach((card) => {
                                portfolioRevealObserver.observe(card);
                            });
                        });
                    }
                    return;
                }

                portfolioItems.forEach((item) => {
                    const shouldShow = filterValue === '*' || item.classList.contains(filterValue.replace('.', ''));
                    item.style.display = shouldShow ? '' : 'none';
                });
            });
        });

        const ctaVideoModal = document.getElementById('ctaVideoModal');
        const ctaYoutubeFrame = document.getElementById('ctaYoutubeFrame');
        if (ctaVideoModal && ctaYoutubeFrame) {
            const ctaYoutubeEmbed = 'https://www.youtube.com/embed/gcyeIBsOpz8?autoplay=1&rel=0';
            ctaVideoModal.addEventListener('shown.bs.modal', function() {
                ctaYoutubeFrame.src = ctaYoutubeEmbed;
            });
            ctaVideoModal.addEventListener('hidden.bs.modal', function() {
                ctaYoutubeFrame.src = '';
            });
        }
    });

    // Initialize Hero Carousel (2 slides)
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Swiper !== 'undefined') {
            // Hero Swiper
            const heroSwiper = document.querySelector('.hero-swiper');
            if (heroSwiper) {
                new Swiper(heroSwiper, {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    loop: false,
                    effect: 'fade',
                    fadeEffect: {
                        crossFade: true
                    },
                });
            }

            // Floating Content Swiper (2 menus)
            const floatingContentSwiper = document.querySelector('.floating-content-swiper');
            if (floatingContentSwiper) {
                new Swiper(floatingContentSwiper, {
                    slidesPerView: 1,
                    spaceBetween: 0,
                    loop: false,
                    rewind: true,
                    initialSlide: 0,
                    navigation: {
                        nextEl: floatingContentSwiper.querySelector('.floating-next'),
                        prevEl: floatingContentSwiper.querySelector('.floating-prev'),
                    },
                    autoplay: {
                        delay: 4000,
                        disableOnInteraction: false,
                    },
                });
            }

            const teamSwiperEl = document.querySelector('#team .team-swiper');
            if (teamSwiperEl) {
                new Swiper(teamSwiperEl, {
                    slidesPerView: 1.15,
                    spaceBetween: 18,
                    loop: true,
                    speed: 700,
                    grabCursor: true,
                    autoplay: {
                        delay: 3500,
                        disableOnInteraction: false,
                    },
                    navigation: {
                        nextEl: document.querySelector('#team .team-next'),
                        prevEl: document.querySelector('#team .team-prev'),
                    },
                    breakpoints: {
                        576: { slidesPerView: 2, spaceBetween: 18 },
                        768: { slidesPerView: 2.4, spaceBetween: 18 },
                        992: { slidesPerView: 3, spaceBetween: 20 },
                        1200: { slidesPerView: 4, spaceBetween: 22 }
                    }
                });
            }
        }

        const aboutCard = document.getElementById('biaAboutCard');
        if (aboutCard) {
            const tabs = aboutCard.querySelectorAll('.bia-about-tab');
            const panes = aboutCard.querySelectorAll('.bia-about-pane');
            const imageEl = document.getElementById('biaAboutImage');

            tabs.forEach((tab) => {
                tab.addEventListener('click', function() {
                    const key = tab.getAttribute('data-bia-tab');

                    tabs.forEach((t) => {
                        t.classList.remove('active');
                        t.setAttribute('aria-selected', 'false');
                    });
                    tab.classList.add('active');
                    tab.setAttribute('aria-selected', 'true');

                    panes.forEach((pane) => {
                        pane.classList.toggle('active', pane.getAttribute('data-bia-pane') === key);
                    });

                    if (imageEl) {
                        const img = tab.getAttribute('data-bia-image');
                        if (img) imageEl.setAttribute('src', img);
                    }
                });
            });
        }
    });

    // Mobile menu toggle
    document.addEventListener('DOMContentLoaded', function() {
        const mobileNavToggle = document.getElementById('mobile-nav-toggle');
        const navbar = document.getElementById('navbar');
        const navUl = navbar.querySelector('ul');
        
        if (mobileNavToggle) {
            let isOpen = false;
            
            mobileNavToggle.addEventListener('click', function() {
                isOpen = !isOpen;
                if (isOpen) {
                    navUl.classList.add('mobile-open');
                    mobileNavToggle.classList.remove('bi-list');
                    mobileNavToggle.classList.add('bi-x');
                } else {
                    navUl.classList.remove('mobile-open');
                    mobileNavToggle.classList.remove('bi-x');
                    mobileNavToggle.classList.add('bi-list');
                }
            });

            // Close menu when clicking on a link
            const navLinks = navUl.querySelectorAll('a');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        navUl.classList.remove('mobile-open');
                        mobileNavToggle.classList.remove('bi-x');
                        mobileNavToggle.classList.add('bi-list');
                        isOpen = false;
                    }
                });
            });
        }
    });
</script>
<script>
    // Modal popup Bapperida
    document.addEventListener('DOMContentLoaded', function () {
        const modal = document.getElementById('biaModal');
        const closeBtn = document.querySelector('.modal-bia-close');

        if (modal && closeBtn) {
            // Tampilkan modal otomatis saat halaman selesai dimuat
            setTimeout(() => {
                modal.style.display = 'block';
            }, 800);

            closeBtn.addEventListener('click', function () {
                modal.style.display = 'none';
            });

            window.addEventListener('click', function (event) {
                if (event.target === modal) {
                    modal.style.display = 'none';
                }
            });
        }
    });
</script>
<script>
    // Animasi & slider untuk section Data Kategori Peserta (#facts)
    document.addEventListener('DOMContentLoaded', function () {
        const factsSection = document.getElementById('facts');
        if (!factsSection) return;

        const title = factsSection.querySelector('.title.animating-element');
        const figures = factsSection.querySelector('.figures.animating-element');
        const factsImg = factsSection.querySelector('.facts-img.animating-element');

        // Inisialisasi slider Bidang Lomba (2 baris x 5 item), arah berbeda
        const servicesSection = document.getElementById('services');
        if (servicesSection && typeof Swiper !== 'undefined') {
            const topSwiperEl = servicesSection.querySelector('.bidang-swiper-top');
            const bottomSwiperEl = servicesSection.querySelector('.bidang-swiper-bottom');

            if (topSwiperEl) {
                new Swiper(topSwiperEl, {
                    slidesPerView: 1.15,
                    spaceBetween: 16,
                    loop: true,
                    autoplay: {
                        delay: 2800,
                        disableOnInteraction: false,
                        reverseDirection: true // geser ke kanan
                    },
                    breakpoints: {
                        576: { slidesPerView: 2 },
                        768: { slidesPerView: 2.5 },
                        992: { slidesPerView: 4 },
                        1200: { slidesPerView: 5 }
                    }
                });
            }

            if (bottomSwiperEl) {
                new Swiper(bottomSwiperEl, {
                    slidesPerView: 1.15,
                    spaceBetween: 16,
                    loop: true,
                    autoplay: {
                        delay: 2800,
                        disableOnInteraction: false,
                        reverseDirection: false // geser ke kiri (default)
                    },
                    breakpoints: {
                        576: { slidesPerView: 2 },
                        768: { slidesPerView: 2.5 },
                        992: { slidesPerView: 4 },
                        1200: { slidesPerView: 5 }
                    }
                });
            }
        }

        if (servicesSection) {
            // Pastikan ikon toggle tetap chevron (bukan plus/minus)
            servicesSection.querySelectorAll('.bidang-toggle i').forEach(function (icon) {
                icon.classList.remove('bi-plus', 'bi-dash');
                if (!icon.classList.contains('bi-chevron-down') && !icon.classList.contains('bi-chevron-up')) {
                    icon.classList.add('bi-chevron-down');
                }
            });

            // Biar bisa klik dari mana saja pada header untuk toggle collapse
            servicesSection.querySelectorAll('.bidang-item').forEach(function (item) {
                const header = item.querySelector('.bidang-header');
                const toggleBtn = item.querySelector('.bidang-toggle');
                if (!header || !toggleBtn) return;

                header.addEventListener('click', function (e) {
                    // Kalau klik langsung di tombol, biarkan default
                    if (e.target && e.target.closest('.bidang-toggle')) return;
                    toggleBtn.click();
                });
            });
        }

        const activateFactsAnimation = function () {
            if (title) title.classList.add('in-view');
            if (figures) figures.classList.add('is-visible');
            if (factsImg) factsImg.classList.add('in-view');
        };

        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver(function (entries, obs) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        activateFactsAnimation();
                        obs.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.25 });

            observer.observe(factsSection);
        } else {
            // Fallback untuk browser lama
            activateFactsAnimation();
        }
    });
</script>
@endsection
