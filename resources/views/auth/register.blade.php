<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#6b647a] flex items-center justify-center min-h-screen">

<div class="w-[1100px] h-[650px] bg-[#1e1b2e] rounded-2xl shadow-2xl flex overflow-hidden">

    <!-- LEFT -->
    <div class="w-1/2 relative">
        <img src="https://images.unsplash.com/photo-1501785888041-af3ef285b470"
             class="w-full h-full object-cover">

        <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>

        <div class="absolute bottom-6 left-6 text-white">
            <h2 class="text-xl font-semibold">Capturing Moments,</h2>
            <p class="text-sm opacity-70">Creating memories</p>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="w-1/2 p-10 text-white flex flex-col justify-center">

        <h1 class="text-3xl font-bold mb-2">Create an account</h1>
        <p class="text-sm text-gray-400 mb-6">
            Already have an account?
            <a href="/login" class="text-purple-400">Log in</a>
        </p>

        <!-- FORM -->
        <form method="POST" action="/register">
            @csrf

            <div class="flex gap-3 mb-4">
                <input type="text" name="first_name" placeholder="First name"
                    class="w-1/2 px-4 py-2 bg-[#2a2740] rounded border border-gray-600 focus:outline-none">

                <input type="text" name="last_name" placeholder="Last name"
                    class="w-1/2 px-4 py-2 bg-[#2a2740] rounded border border-gray-600 focus:outline-none">
            </div>

            <input type="email" name="email" placeholder="Email"
                class="w-full mb-4 px-4 py-2 bg-[#2a2740] rounded border border-gray-600">

            <input type="password" name="password" placeholder="Enter your password"
                class="w-full mb-4 px-4 py-2 bg-[#2a2740] rounded border border-gray-600">

            <!-- checkbox -->
            <div class="flex items-center mb-4 text-sm text-gray-300">
                <input type="checkbox" class="mr-2">
                I agree to the <span class="text-purple-400 ml-1">Terms & Conditions</span>
            </div>

            <!-- button -->
            <button class="w-full py-2 rounded bg-purple-600 hover:bg-purple-700 transition">
                Create account
            </button>

        </form>

        <!-- OR -->
        <div class="flex items-center my-6">
            <div class="flex-1 h-px bg-gray-600"></div>
            <span class="px-3 text-gray-400 text-sm">Or register with</span>
            <div class="flex-1 h-px bg-gray-600"></div>
        </div>

        <!-- SOCIAL -->
        <div class="flex gap-4">
            <button class="flex-1 border border-gray-600 py-2 rounded hover:bg-gray-700">
                Google
            </button>

            <button class="flex-1 border border-gray-600 py-2 rounded hover:bg-gray-700">
                Apple
            </button>
        </div>

    </div>

</div>

</body>
</html>