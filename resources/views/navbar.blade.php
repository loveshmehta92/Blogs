<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - My Thoughts</title>
    @vite('resources/css/app.css')
    {{-- <link rel="stylesheet" href="{{ asset('css/blog.css') }}"> --}}
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
        
</head>
<body class="bg-gray-100">

<nav class="fixed top-0 left-0 w-full bg-gray-900 text-gray-100 flex items-center justify-between px-6 h-16 z-50">
    <!-- Logo -->
    <div class="text-xl font-bold">
        My Thoughts
    </div>

    <!-- Menu -->
    <ul class="flex space-x-6">
        <li><a href="{{ route('welcome') }}" class="hover:text-gray-300">Home</a></li>
        <li><a href="{{ route('admin.manage_blogs') }}" class="hover:text-gray-300">Categories</a></li>
        <li><a href="{{ route('about') }}" class="hover:text-gray-300">About</a></li>
        <li><a href="#" class="hover:text-gray-300">Notification</a></li>
        <li><a href="#" class="hover:text-gray-300">Settings</a></li>
        <li><a href="#" class="hover:text-gray-300">Report</a></li>
        <li><a href="#" class="hover:text-gray-300">Support</a></li>
    </ul>
</nav>

<!-- Main Content (add padding so it doesn't hide under navbar) -->
<main class="pt-20 p-6 min-h-screen">
    @yield('content')
</main>

</body>
</html>
