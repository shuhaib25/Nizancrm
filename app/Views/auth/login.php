<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Nizan Makeovers CRM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Lato:wght@400&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen flex items-center justify-center p-4 bg-slate-900 text-slate-200">

    <div class="w-full max-w-sm bg-slate-800/50 p-8 rounded-2xl shadow-xl border border-slate-700">
        
        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold font-playfair text-white mb-2">Staff Login</h1>
            <p class="text-slate-400 text-sm">Access the CRM Dashboard</p>
        </div>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="bg-red-500/20 text-red-200 p-3 rounded-lg mb-6 text-sm border border-red-500/50 text-center">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('auth/login') ?>" method="POST" class="space-y-6">
            <?= csrf_field() ?>
            
            <div class="space-y-2">
                <label class="text-xs uppercase tracking-wider text-slate-400 font-bold block">Username</label>
                <input type="text" name="username" required 
                    class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all text-white placeholder-slate-600">
            </div>

            <div class="space-y-2">
                <label class="text-xs uppercase tracking-wider text-slate-400 font-bold block">Password</label>
                <input type="password" name="password" required 
                    class="w-full bg-slate-900/50 border border-slate-600 rounded-lg px-4 py-3 outline-none focus:border-amber-500 focus:ring-1 focus:ring-amber-500 transition-all text-white placeholder-slate-600">
            </div>

            <button type="submit" 
                class="w-full bg-gradient-to-r from-amber-500 to-orange-600 hover:from-amber-400 hover:to-orange-500 text-white font-bold py-3 rounded-xl shadow-lg transform transition hover:-translate-y-1">
                Login
            </button>
        </form>

        <div class="mt-6 text-center text-xs text-slate-500">
            &copy; <?= date('Y') ?> Nizan Makeovers
        </div>
    </div>

</body>
</html>
