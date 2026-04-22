<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Warehouse Admin</title>
    @vite('resources/css/app.css')
</head>

<body class="bg-gray-100 text-gray-800">

<div class="flex">

    <!-- Sidebar -->
    <x-sidebar />

    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        <x-navbar />

        <!-- Content -->
        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>