<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login StokProduk</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-700 via-indigo-700 to-cyan-500 flex items-center justify-center p-6">

<div class="w-full max-w-5xl bg-white/10 backdrop-blur-lg rounded-3xl shadow-2xl overflow-hidden grid md:grid-cols-2">

<div class="hidden md:flex flex-col justify-center items-center text-white p-10">
    <span class="material-icons text-8xl mb-5">inventory</span>
    <h1 class="text-4xl font-bold">StokProduk</h1>
    <p class="mt-4 text-center opacity-90">
        Sistem Manajemen Stok
    </p>
</div>

<div class="bg-white p-10">
    <h2 class="text-3xl font-bold text-gray-800">Welcome Back 👋</h2>
    <p class="text-gray-500 mb-8">Silakan login untuk melanjutkan.</p>

    <?php if (session('login_error')): ?>
    <div class="bg-red-100 border border-red-300 text-red-600 rounded-xl p-3 mb-4">
        <?= esc(session('login_error')) ?>
    </div>
    <?php endif; ?>

    <form action="<?= esc(base_url('login')) ?>" method="POST">
        <?= csrf_field() ?>

        <label class="font-semibold text-gray-600">Email</label>
        <div class="flex items-center border rounded-xl mt-2 mb-5 px-3">
            <span class="material-icons text-gray-400">mail</span>
            <input type="email" name="email" required class="w-full p-3 outline-none">
        </div>

        <label class="font-semibold text-gray-600">Password</label>
        <div class="flex items-center border rounded-xl mt-2 mb-6 px-3">
            <span class="material-icons text-gray-400">lock</span>
            <input type="password" name="password" required class="w-full p-3 outline-none">
        </div>

        <button class="w-full bg-blue-600 hover:bg-blue-700 transition text-white py-3 rounded-xl font-bold shadow-lg">
            LOGIN
        </button>
    </form>
</div>

</div>

</body>
</html>
