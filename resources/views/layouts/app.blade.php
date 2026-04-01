<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SkillBantu - @yield('title', 'Platform Micro-Volunteering & Gig Economy')</title>
    <meta name="description"
        content="SkillBantu adalah platform micro-volunteering dan gig economy yang menghubungkan relawan dengan peluang berkontribusi.">

    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
    * {
        font-family: 'Inter', sans-serif;
    }

    html {
        scroll-behavior: smooth;
    }
    </style>
</head>

<body class="bg-gray-50">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')

    <!-- Custom JS -->
    <script src="{{ asset('js/script.js') }}"></script>
</body>

</html>