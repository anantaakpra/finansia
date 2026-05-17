<x-app-layout>

    <div class="px-4 sm:px-6 lg:px-8 py-8 min-h-screen text-white">

        <div class="max-w-5xl mx-auto">

            <!-- Header -->
            <div class="mb-8">

                <p class="text-sm text-blue-300 mb-2">
                    Pengaturan Akun
                </p>

                <h1 class="text-3xl md:text-4xl font-extrabold tracking-tight">
                    Profile Settings
                </h1>

                <p class="text-gray-400 mt-2">
                    Kelola informasi akun, keamanan password, dan pengaturan profile kamu.
                </p>

            </div>

            <div class="space-y-6">

                <!-- Update Profile -->
                <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl p-6 sm:p-8">

                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-white">
                            Informasi Profile
                        </h2>

                        <p class="text-gray-400 mt-2 text-sm">
                            Update nama dan email akun FINANSIA kamu.
                        </p>
                    </div>

                    <div class="max-w-2xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                </div>

                <!-- Update Password -->
                <div class="rounded-[2rem] border border-white/10 bg-white/5 backdrop-blur-xl shadow-2xl p-6 sm:p-8">

                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-white">
                            Keamanan Password
                        </h2>

                        <p class="text-gray-400 mt-2 text-sm">
                            Gunakan password yang kuat untuk menjaga keamanan akun.
                        </p>
                    </div>

                    <div class="max-w-2xl">
                        @include('profile.partials.update-password-form')
                    </div>

                </div>

                <!-- Delete Account -->
                <div class="rounded-[2rem] border border-red-500/20 bg-red-500/5 backdrop-blur-xl shadow-2xl p-6 sm:p-8">

                    <div class="mb-6">
                        <h2 class="text-2xl font-bold text-red-300">
                            Hapus Akun
                        </h2>

                        <p class="text-red-200/70 mt-2 text-sm">
                            Tindakan ini permanen dan tidak dapat dibatalkan.
                        </p>
                    </div>

                    <div class="max-w-2xl">
                        @include('profile.partials.delete-user-form')
                    </div>

                </div>

            </div>

        </div>

    </div>

</x-app-layout>