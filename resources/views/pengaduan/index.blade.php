<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin</title>

    @vite('resources/css/app.css')

</head>

<body class="bg-gray-100 min-h-screen">

<div class="flex">

    <!-- SIDEBAR -->

    <aside class="w-72 min-h-screen bg-slate-900 text-white p-6 hidden md:block shadow-2xl">

        <h1 class="text-3xl font-bold mb-10">
            Admin Panel
        </h1>

        <div class="space-y-4">

            <a href="/pengaduan"

            class="block bg-slate-800 hover:bg-slate-700 transition duration-300 px-5 py-4 rounded-2xl">

                Dashboard

            </a>

            <a href="#complaints"

            class="block bg-slate-800 hover:bg-slate-700 transition duration-300 px-5 py-4 rounded-2xl">

                Complaints

            </a>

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
                    Complaint Dashboard
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage all student complaints easily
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

        <!-- STATS -->

        <div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-10">

            <div class="bg-white rounded-3xl p-6 shadow-lg">

                <h2 class="text-gray-500 text-sm">
                    Total Complaints
                </h2>

                <p class="text-4xl font-bold text-gray-800 mt-3">

                    {{ count($data) }}

                </p>

            </div>

            <div class="bg-yellow-100 rounded-3xl p-6 shadow-lg">

                <h2 class="text-yellow-700 text-sm">
                    Pending
                </h2>

                <p class="text-4xl font-bold text-yellow-800 mt-3">

                    {{ $data->where('status', 'pending')->count() }}

                </p>

            </div>

            <div class="bg-blue-100 rounded-3xl p-6 shadow-lg">

                <h2 class="text-blue-700 text-sm">
                    Processed
                </h2>

                <p class="text-4xl font-bold text-blue-800 mt-3">

                    {{ $data->where('status', 'diproses')->count() }}

                </p>

            </div>

            <div class="bg-green-100 rounded-3xl p-6 shadow-lg">

                <h2 class="text-green-700 text-sm">
                    Finished
                </h2>

                <p class="text-4xl font-bold text-green-800 mt-3">

                    {{ $data->where('status', 'selesai')->count() }}

                </p>

            </div>

        </div>

        <!-- COMPLAINT LIST -->

        <div id="complaints" class="space-y-6">

            @foreach($data as $item)

            <div

            class="bg-white rounded-3xl p-7 shadow-lg hover:shadow-2xl transition duration-300 border border-gray-100">

                <div class="flex flex-col md:flex-row md:justify-between md:items-start gap-5">

                    <div class="flex-1">

                        <h2 class="text-2xl font-bold text-gray-800">

                            {{ $item->judul }}

                        </h2>

                        <p class="text-gray-600 mt-3 leading-relaxed">

                            {{ $item->isi }}

                        </p>

                        <small class="text-gray-400 block mt-4">

                            Created by : {{ $item->nama }}

                        </small>

                    </div>

                    <!-- STATUS -->

                    <div>

                        @if($item->status == 'pending')

                        <span class="bg-yellow-100 text-yellow-700 px-4 py-2 rounded-full text-sm font-semibold">

                            Pending

                        </span>

                        @elseif($item->status == 'diproses')

                        <span class="bg-blue-100 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">

                            Processed

                        </span>

                        @elseif($item->status == 'selesai')

                        <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">

                            Finished

                        </span>

                        @endif

                    </div>

                </div>

                <!-- BUTTON -->

                <div class="flex flex-col md:flex-row gap-3 mt-7">

                    <a href="/pengaduan/{{ $item->id }}/edit"

                    onclick="return confirm('Edit this complaint?')"

                    class="bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-5 py-3 rounded-2xl text-center shadow-md">

                        Edit

                    </a>

                    <form action="/pengaduan/{{ $item->id }}" method="POST">

                        @csrf
                        @method('DELETE')

                        <button type="submit"

                        onclick="return confirm('Delete this complaint?')"

                        class="bg-red-500 hover:bg-red-600 transition duration-300 text-white px-5 py-3 rounded-2xl shadow-md w-full">

                            Delete

                        </button>

                    </form>

                </div>

            </div>

            @endforeach

        </div>

    </main>

</div>

</body>
</html>