<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    @vite('resources/css/app.css')

</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-2xl shadow w-96">

        <h1 class="text-3xl font-bold mb-6 text-center">
            Login
        </h1>

        <form action="/login" method="POST">

            @csrf

            <input type="text"
            name="username"
            placeholder="Username"

            class="w-full border rounded-lg px-4 py-3 mb-4">

            <input type="password"
            name="password"
            placeholder="Password"

            class="w-full border rounded-lg px-4 py-3 mb-6">

            <button type="submit"

            class="w-full bg-blue-500 hover:bg-blue-600 text-white py-3 rounded-lg">

                Login

            </button>

        </form>

    </div>

</body>
</html>