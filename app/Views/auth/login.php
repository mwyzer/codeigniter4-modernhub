<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<div class="min-h-screen flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-gradient-to-br from-primary-400 to-primary-600 rounded-2xl shadow-lg shadow-primary-200 mb-4">
                <i class="ri-building-2-line text-white text-3xl"></i>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Welcome to ModernHub</h1>
            <p class="text-gray-500 mt-1">Sign in to manage your projects</p>
        </div>

        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('error')): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm"><?= session()->getFlashdata('error') ?></div>
        <?php endif; ?>
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="mb-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <p><?= esc($error) ?></p>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <div class="bg-white rounded-2xl shadow-xl shadow-gray-200/50 p-8">
            <form action="/login" method="POST">
                <?= csrf_field() ?>
                
                <div class="space-y-5">
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-1.5">Email Address</label>
                        <div class="relative">
                            <i class="ri-mail-line absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="email" id="email" name="email" value="<?= old('email') ?>" 
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm"
                                   placeholder="admin@modernhub.dev" required autofocus>
                        </div>
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <i class="ri-lock-line absolute left-3.5 top-1/2 -translate-y-1/2 text-gray-400"></i>
                            <input type="password" id="password" name="password" 
                                   class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all text-sm"
                                   placeholder="Enter your password" required>
                        </div>
                    </div>

                    <button type="submit" 
                            class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2.5 px-4 rounded-lg transition-colors shadow-sm shadow-primary-200 flex items-center justify-center gap-2">
                        <i class="ri-login-circle-line"></i>
                        Sign In
                    </button>
                </div>
            </form>
        </div>

        <!-- Register Link -->
        <p class="text-center mt-6 text-sm text-gray-500">
            Don't have an account? 
            <a href="/register" class="text-primary-600 hover:text-primary-700 font-medium">Create one</a>
        </p>

        <!-- Demo Credentials -->
        <div class="mt-6 bg-indigo-50 rounded-xl border border-indigo-100 p-4">
            <p class="text-xs font-semibold text-indigo-600 uppercase tracking-wider mb-2">Demo Credentials</p>
            <div class="space-y-1.5 text-xs text-indigo-700">
                <p><span class="font-medium">Admin:</span> admin@modernhub.dev / admin123</p>
                <p><span class="font-medium">Manager:</span> manager@modernhub.dev / manager123</p>
                <p><span class="font-medium">Member:</span> member@modernhub.dev / member123</p>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
