<!DOCTYPE html>
<html lang="en">
<head>
    <title>LeadCRM</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-slate-900 text-white p-5">
        <h1 class="text-xl font-bold mb-6">LeadCRM</h1>

        <nav class="space-y-2">
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Dashboard</a>
            <a href="#" class="block p-2 rounded hover:bg-slate-700">Leads</a>
        </nav>
    </aside>

    <!-- Content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

</div>

</body>
</html>