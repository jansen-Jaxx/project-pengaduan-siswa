<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    @vite('resources/css/app.css')

</head>

<body class="bg-gray-100 min-h-screen">

<div class="flex">

    <!-- SIDEBAR -->

    <aside class="w-72 min-h-screen bg-slate-900 text-white p-6 hidden md:block shadow-2xl">

        <h1 class="text-3xl font-bold mb-10">
            Student Panel
        </h1>

        <div class="space-y-4">

            <a href="/logout"

            class="block bg-red-500 hover:bg-red-600 transition duration-300 px-5 py-4 rounded-2xl text-center shadow-lg">

                Logout

            </a>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="flex-1 p-5 md:p-10">

        <!-- TOPBAR -->

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-5 mb-8">

            <div>

                <h1 class="text-4xl font-bold text-gray-800">
                    Student Dashboard
                </h1>

                <p class="text-gray-500 mt-2">
                    Send and view your complaints easily
                </p>

            </div>

            <!-- MOBILE LOGOUT -->

            <a href="/logout"

            class="md:hidden bg-red-500 hover:bg-red-600 text-white px-5 py-3 rounded-2xl shadow-lg text-center">

                Logout

            </a>

        </div>

        <!-- SUCCESS ALERT -->

        @if(session('success'))

        <div id="success-alert"

        class="bg-green-500 text-white px-5 py-4 rounded-2xl mb-6 shadow-lg transition-all duration-500">

            {{ session('success') }}

        </div>

        <script>

        setTimeout(() => {

            const alertBox = document.getElementById('success-alert');

            alertBox.style.opacity = '0';
            alertBox.style.transform = 'translateY(-10px)';

            setTimeout(() => {

                alertBox.style.display = 'none';

            }, 500);

        }, 2500);

        </script>

        @endif

        <!-- ADD BUTTON -->

        <div class="mb-8">

            <a href="/pengaduan/create"

            class="bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-6 py-3 rounded-2xl shadow-lg inline-block">

                + Add Complaint

            </a>

        </div>

        <!-- COMPLAINT LIST -->

        <div class="space-y-6">

            @foreach($data as $item)

            <div

            class="bg-white rounded-3xl p-7 shadow-lg hover:shadow-2xl transition duration-300 border border-gray-100">

                <h2 class="text-2xl font-bold text-gray-800">

                    {{ $item->judul }}

                </h2>

                <p class="text-gray-600 mt-3 leading-relaxed">

                    {{ $item->isi }}

                </p>

            </div>

            @endforeach

        </div>

    </main>

</div>

</body>
</html>