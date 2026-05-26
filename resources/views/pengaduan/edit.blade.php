<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Complaint</title>

    @vite('resources/css/app.css')

</head>

<body class="bg-gradient-to-br from-slate-100 to-slate-200 min-h-screen flex items-center justify-center p-5">

    <div class="w-full max-w-3xl">

        <!-- BACK BUTTON -->

        <a href="/pengaduan"

        class="inline-block mb-6 bg-slate-800 hover:bg-slate-700 transition duration-300 text-white px-5 py-3 rounded-2xl shadow-lg">

            ← Back to Dashboard

        </a>

        <!-- CARD -->

        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden">

            <!-- HEADER -->

            <div class="bg-slate-900 p-8 text-white">

                <h1 class="text-4xl font-bold">
                    Edit Complaint
                </h1>

                <p class="text-slate-300 mt-2">
                    Update complaint information and status
                </p>

            </div>

            <!-- FORM -->

            <div class="p-8">

                <form action="/pengaduan/{{ $pengaduan->id }}" method="POST"

                class="space-y-6">

                    @csrf
                    @method('PUT')

                    <!-- NAME -->

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">

                            Name

                        </label>

                        <input type="text"
                        name="nama"
                        value="{{ $pengaduan->nama }}"

                        pattern="[A-Za-z\s]+"

                        oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"

                        required

                        class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">

                    </div>

                    <!-- TITLE -->

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">

                            Title

                        </label>

                        <input type="text"
                        name="judul"
                        value="{{ $pengaduan->judul }}"

                        pattern="[A-Za-z\s]+"

                        oninput="this.value = this.value.replace(/[^A-Za-z\s]/g, '')"

                        required

                        class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">

                    </div>

                    <!-- CONTENT -->

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">

                            Complaint Content

                        </label>

                        <textarea
                        name="isi"
                        rows="5"
                        required

                        class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300 resize-none">{{ $pengaduan->isi }}</textarea>

                    </div>

                    <!-- STATUS -->

                    <div>

                        <label class="block text-gray-700 font-semibold mb-2">

                            Status

                        </label>

                        <select
                        name="status"

                        class="w-full border border-gray-300 rounded-2xl px-5 py-4 focus:outline-none focus:ring-2 focus:ring-blue-500 transition duration-300">

                            <option value="pending"

                            {{ $pengaduan->status == 'pending' ? 'selected' : '' }}>

                                Pending

                            </option>

                            <option value="diproses"

                            {{ $pengaduan->status == 'diproses' ? 'selected' : '' }}>

                                Processed

                            </option>

                            <option value="selesai"

                            {{ $pengaduan->status == 'selesai' ? 'selected' : '' }}>

                                Finished

                            </option>

                        </select>

                    </div>

                    <!-- BUTTON -->

                    <div class="flex flex-col md:flex-row gap-4 pt-4">

                        <button type="submit" onclick="return confirm('Are you sure you want to update this complaint?')"

                        class="bg-blue-500 hover:bg-blue-600 transition duration-300 text-white px-6 py-4 rounded-2xl shadow-lg w-full">

                            Save Changes

                        </button>

                        <button type="reset" onclick="return confirm('Are you sure you want to reset the form?')"

                        class="bg-gray-300 hover:bg-gray-400 transition duration-300 text-gray-800 px-6 py-4 rounded-2xl shadow-lg w-full">

                            Reset

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</body>
</html>