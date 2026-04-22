<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center">

<div class="bg-white p-8 rounded-lg shadow-md w-96">

    <h2 class="text-2xl font-bold text-center mb-6">Login</h2>

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    {{-- LOGIN ERROR --}}
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    {{-- VALIDATION ERROR --}}
    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            <ul class="list-disc ml-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="/login" method="POST">
        @csrf

        {{-- EMAIL --}}
        <div class="mb-4">
            <label class="block text-gray-700 mb-1">Email</label>
            <input 
                type="email"
                name="email"
                value="{{ old('email') }}"
                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                placeholder="Masukkan email"
                required
            >
        </div>

        {{-- PASSWORD --}}
        <div class="mb-6">
            <label class="block text-gray-700 mb-1">Password</label>
            <input 
                type="password"
                name="password"
                class="w-full border border-gray-300 p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-400"
                placeholder="Masukkan password"
                required
            >
        </div>

        {{-- BUTTON LOGIN --}}
        <button 
            type="submit"
            class="w-full bg-blue-500 text-white p-2 rounded hover:bg-blue-600 transition duration-200"
        >
            Login
        </button>

    </form>


    <p class="text-center text-gray-500 text-sm mt-4">Banyu Ganteng</p>

</div>

</body>
</html>