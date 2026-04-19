<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    {{-- @vite('resources/css/app') --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">

<div class="flex h-screen">

    <!-- Sidebar -->
    <div class="w-64 bg-white border-r p-4">
        <h2 class="font-bold text-lg mb-4">Top repositories</h2>

        <input type="text" placeholder="Find a repository..."
            class="w-full mb-4 px-3 py-2 border rounded">

        <ul class="space-y-2">
            <li class="text-sm text-gray-700">dathehehehe/selenium-testing-vku</li>
            <li class="text-sm text-gray-700">dathehehehe/ai_demo</li>
        </ul>
    </div>

    <!-- Main -->
    <div class="flex-1 flex flex-col">

        <!-- Navbar -->
        <div class="bg-white border-b px-6 py-3 flex justify-between">
            <h1 class="font-semibold text-lg">Dashboard</h1>
            <input type="text" placeholder="Search..."
                class="px-3 py-1 border rounded">
        </div>

        <!-- Content -->
        <div class="flex p-6 gap-6">

            <!-- Center -->
            <div class="flex-1">

                <!-- Ask box -->
                <div class="bg-white p-4 rounded shadow mb-6">
                    <input type="text" placeholder="Ask anything"
                        class="w-full px-3 py-2 border rounded mb-3">

                    <div class="flex gap-2">
                        <button class="bg-gray-200 px-3 py-1 rounded">Ask</button>
                        <button class="bg-gray-200 px-3 py-1 rounded">All repositories</button>
                    </div>
                </div>

                <!-- Feed -->
                <div class="bg-white p-4 rounded shadow">
                    <h2 class="font-semibold mb-4">Trending repositories</h2>

                    <div class="border-b pb-3 mb-3">
                        <p class="font-medium">magnum6actual/flipoff</p>
                        <p class="text-sm text-gray-500">
                            Free split-flap display emulator for any TV
                        </p>
                    </div>

                    <div>
                        <p class="font-medium">JCodesMore/ai-website-cloner-template</p>
                        <p class="text-sm text-gray-500">
                            AI website clone template
                        </p>
                    </div>
                </div>

            </div>

            <!-- Right sidebar -->
            <div class="w-80 bg-white p-4 rounded shadow">
                <h2 class="font-semibold mb-4">Latest from our changelog</h2>

                <ul class="text-sm text-gray-600 space-y-2">
                    <li>Gemini 3 Pro deprecated</li>
                    <li>Credential revocation API updated</li>
                    <li>New pull requests dashboard</li>
                </ul>
            </div>

        </div>

    </div>

</div>

</body>
</html>