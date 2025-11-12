<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - My Thoughts</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="{{ asset('css/blog.css') }}">

</head>
<body class="bg-gray-100">

    <!-- Sidebar -->
    <aside class="fixed top-0 left-0 w-64 h-screen bg-gray-900 text-gray-100 flex flex-col">
        <!-- Logo -->
        <div class="flex items-center justify-center h-16 border-b border-gray-700">
            <span class="text-xl font-bold">My Thoughts</span>
        </div>

        <!-- Menu -->
        <nav class="flex-1 px-2 py-4">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Home</span>
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.manage_blogs') }}" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Manage Blogs</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Users</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center justify-between px-3 py-2 rounded hover:bg-gray-700">
                        <span>Notification</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Settings</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Report</span>
                    </a>
                </li>
                <li>
                    <a href="#" class="flex items-center px-3 py-2 rounded hover:bg-gray-700">
                        <span class="ml-2">Support</span>
                    </a>
                </li>
            </ul>
        </nav>

        <!-- Logout -->
        <form method="POST" action="{{ route('logout') }}" class="border-t border-gray-700">
            @csrf
            <button type="submit" class="w-full text-left px-3 py-3 text-sm hover:bg-gray-700">
                {{ __('Log Out') }}
            </button>
        </form>
    </aside>

    <!-- Main Content -->
    <main class="ml-64 p-6 min-h-screen">
        @yield('content')
    </main>

</body>
</html>
