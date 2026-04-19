<!DOCTYPE html>
<html>
<head>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

<form method="POST" action="/login" class="bg-white p-6 rounded shadow w-80">
    @csrf

    <h2 class="text-xl font-bold mb-4">Đăng nhập</h2>

    @if(session('error'))
        <p class="text-red-500">{{ session('error') }}</p>
    @endif

    <input type="email" name="email" placeholder="Email"
        class="w-full mb-3 px-3 py-2 border rounded">

    <input type="password" name="password" placeholder="Password"
        class="w-full mb-3 px-3 py-2 border rounded">

    <button class="w-full bg-blue-500 text-white py-2 rounded">
        Login
    </button>

    <p class="mt-3 text-sm">
        Chưa có tài khoản?
        <a href="/register" class="text-blue-500">Đăng ký</a>
    </p>
</form>

</body>
</html>