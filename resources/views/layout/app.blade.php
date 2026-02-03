<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>@yield('title', 'Bogor Innovation Award')</title>

    {{-- Vendor CSS --}}
    <link rel="icon" href="https://bia.kotabogor.go.id/assets/admin/images/bia.png" type="image/x-icon">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,700|Montserrat:300,400,500,700" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/aos/aos.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/animate.css/animate.min.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
    <link href="https://bia.kotabogor.go.id/assets/landing/css/style.css" rel="stylesheet">

    <style>
        html {
            background:
                radial-gradient(980px 560px at 12% 16%, rgba(56, 189, 248, 0.22), rgba(56, 189, 248, 0) 62%),
                radial-gradient(1040px 600px at 86% 16%, rgba(59, 130, 246, 0.18), rgba(59, 130, 246, 0) 62%),
                radial-gradient(980px 600px at 88% 64%, rgba(244, 114, 182, 0.14), rgba(244, 114, 182, 0) 62%),
                radial-gradient(920px 560px at 42% 88%, rgba(34, 197, 94, 0.11), rgba(34, 197, 94, 0) 64%),
                radial-gradient(860px 520px at 92% 44%, rgba(255, 165, 0, 0.07), rgba(255, 165, 0, 0) 62%),
                linear-gradient(135deg, #ffffff 0%, #f6fbff 46%, #fff6fb 72%, #f3fff7 88%, #ffffff 100%);
        }

        body {
            background: transparent;
            min-height: 100vh;
            overflow-x: hidden;
            position: relative;
            isolation: isolate;
        }

        body::before {
            content: '';
            position: fixed;
            inset: -220px;
            background:
                radial-gradient(560px 480px at 18% 22%, rgba(56, 189, 248, 0.44), rgba(56, 189, 248, 0) 72%),
                radial-gradient(640px 560px at 46% 90%, rgba(34, 197, 94, 0.18), rgba(34, 197, 94, 0) 74%),
                radial-gradient(640px 560px at 84% 20%, rgba(59, 130, 246, 0.34), rgba(59, 130, 246, 0) 72%),
                radial-gradient(640px 560px at 90% 58%, rgba(244, 114, 182, 0.22), rgba(244, 114, 182, 0) 74%),
                radial-gradient(620px 540px at 88% 44%, rgba(255, 165, 0, 0.11), rgba(255, 165, 0, 0) 72%),
                radial-gradient(760px 660px at 86% 84%, rgba(255, 165, 0, 0.055), rgba(255, 165, 0, 0) 74%);
            filter: blur(46px);
            opacity: 0.9;
            pointer-events: none;
            z-index: -1;
        }

        body::after {
            content: '';
            position: fixed;
            inset: -60px;
            background:
                radial-gradient(circle at 10% 34%, rgba(56, 189, 248, 0.07) 0 84px, rgba(56, 189, 248, 0.44) 84px 87px, rgba(56, 189, 248, 0) 87px 100%),
                radial-gradient(circle at 22% 62%, rgba(59, 130, 246, 0.045) 0 62px, rgba(59, 130, 246, 0.34) 62px 65px, rgba(59, 130, 246, 0) 65px 100%),
                radial-gradient(circle at 74% 18%, rgba(244, 114, 182, 0.04) 0 96px, rgba(244, 114, 182, 0.28) 96px 99px, rgba(244, 114, 182, 0) 99px 100%),
                radial-gradient(circle at 88% 64%, rgba(59, 130, 246, 0.045) 0 76px, rgba(59, 130, 246, 0.34) 76px 79px, rgba(59, 130, 246, 0) 79px 100%),
                radial-gradient(circle at 56% 82%, rgba(34, 197, 94, 0.03) 0 58px, rgba(34, 197, 94, 0.22) 58px 61px, rgba(34, 197, 94, 0) 61px 100%),
                radial-gradient(circle at 42% 18%, rgba(56, 189, 248, 0.03) 0 72px, rgba(56, 189, 248, 0.24) 72px 75px, rgba(56, 189, 248, 0) 75px 100%),
                radial-gradient(circle at 86% 40%, rgba(255, 165, 0, 0.018) 0 88px, rgba(255, 165, 0, 0.16) 88px 91px, rgba(255, 165, 0, 0) 91px 100%),
                radial-gradient(circle at 18% 40%, rgba(56, 189, 248, 0.05) 0 24px, rgba(56, 189, 248, 0.28) 24px 26px, rgba(56, 189, 248, 0) 26px 100%),
                radial-gradient(circle at 30% 72%, rgba(59, 130, 246, 0.04) 0 18px, rgba(59, 130, 246, 0.26) 18px 20px, rgba(59, 130, 246, 0) 20px 100%),
                radial-gradient(circle at 62% 20%, rgba(244, 114, 182, 0.04) 0 20px, rgba(244, 114, 182, 0.22) 20px 22px, rgba(244, 114, 182, 0) 22px 100%),
                radial-gradient(circle at 72% 76%, rgba(34, 197, 94, 0.035) 0 26px, rgba(34, 197, 94, 0.20) 26px 28px, rgba(34, 197, 94, 0) 28px 100%),
                radial-gradient(circle at 82% 86%, rgba(56, 189, 248, 0.03) 0 18px, rgba(56, 189, 248, 0.22) 18px 20px, rgba(56, 189, 248, 0) 20px 100%),
                radial-gradient(circle at 92% 30%, rgba(255, 165, 0, 0.015) 0 20px, rgba(255, 165, 0, 0.12) 20px 22px, rgba(255, 165, 0, 0) 22px 100%),
                radial-gradient(760px 620px at 44% 72%, rgba(255, 255, 255, 0.56), rgba(255, 255, 255, 0) 72%);
            filter: blur(0.6px);
            opacity: 0.9;
            pointer-events: none;
            z-index: -1;
        }

        :root {
            --bia-color-navy: #1a3250;
            --bia-color-orange: #faa302;
            --bia-color-text: #0f172a;
            --bia-color-muted: #475569;

            --bia-font-sans: 'Open Sans', Arial, sans-serif;
            --bia-font-display: 'Montserrat', 'Open Sans', Arial, sans-serif;

            --bia-fs-100: 12px;
            --bia-fs-200: 14px;
            --bia-fs-300: 16px;
            --bia-fs-400: 18px;
            --bia-fs-500: 20px;
            --bia-fs-600: 24px;
            --bia-fs-700: 32px;
            --bia-fs-800: 40px;

            --bia-lh-body: 1.65;

            --bia-space-1: 4px;
            --bia-space-2: 8px;
            --bia-space-3: 12px;
            --bia-space-4: 16px;
            --bia-space-5: 20px;
            --bia-space-6: 24px;
            --bia-space-7: 32px;
            --bia-space-8: 40px;
            --bia-space-9: 48px;
            --bia-space-10: 64px;

            --bia-radius-sm: 10px;
            --bia-radius-md: 14px;
            --bia-radius-lg: 18px;

            --bia-shadow-sm: 0 8px 20px rgba(2, 6, 23, 0.10);
            --bia-shadow-md: 0 14px 34px rgba(2, 6, 23, 0.14);
            --bia-shadow-lg: 0 22px 60px rgba(2, 6, 23, 0.16);

            --bia-container-max: 1280px;
        }

        html {
            font-size: 16px;
        }

        body {
            font-family: var(--bia-font-sans);
            font-size: var(--bia-fs-300);
            line-height: var(--bia-lh-body);
            color: var(--bia-color-text);
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: var(--bia-font-display);
            line-height: 1.2;
        }

        p {
            color: var(--bia-color-muted);
        }

        .bia-container {
            width: 100%;
            max-width: var(--bia-container-max);
            margin-left: auto;
            margin-right: auto;
            padding-left: 20px;
            padding-right: 20px;
        }

        .bia-section {
            padding-top: var(--bia-space-10);
            padding-bottom: var(--bia-space-10);
        }

        .bia-card {
            border-radius: var(--bia-radius-lg);
            box-shadow: var(--bia-shadow-md);
        }
    </style>

    @yield('head')
</head>

<body>

    @yield('content')

    {{-- Vendor JS --}}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.5.0/Chart.min.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/aos/aos.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/purecounter/purecounter_vanilla.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/glightbox/js/glightbox.min.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/isotope-layout/isotope.pkgd.min.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/swiper/swiper-bundle.min.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/waypoints/noframework.waypoints.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/vendor/php-email-form/validate.js"></script>
    <script src="https://bia.kotabogor.go.id/assets/landing/js/main.js"></script>

    @yield('script')
</body>
</html>
