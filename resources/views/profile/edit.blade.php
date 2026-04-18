<x-app-layout>
    @php
        $initials = collect(explode(' ', trim($user->name)))
            ->filter()
            ->map(fn ($part) => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('');
    @endphp

    <div class="min-h-screen bg-slate-100">
        <section class="bg-slate-950 text-white">
            <div class="mx-auto grid max-w-7xl gap-8 px-4 py-10 sm:px-6 lg:grid-cols-[1fr_340px] lg:px-8">
                <div>
                    <p class="text-xs font-bold uppercase tracking-[0.35em] text-orange-300">Rider account</p>
                    <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">
                        Manage your profile.
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-7 text-slate-300">
                        Update your personal information, secure your password, and keep your
                        Nador Bus Online account ready for tickets and recharges.
                    </p>
                </div>

                <aside class="rounded-3xl border border-white/10 bg-white/10 p-6 shadow-2xl backdrop-blur">
                    <div class="flex items-center gap-4">
                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-orange-400 text-xl font-black text-slate-950">
                            {{ $initials ?: 'NB' }}
                        </div>
                        <div>
                            <strong class="block text-lg">{{ $user->name }}</strong>
                            <span class="block text-sm text-slate-300">{{ $user->email }}</span>
                        </div>
                    </div>

                    <div class="mt-6 grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-2xl bg-white/10 p-4">
                            <strong class="block text-2xl">24/7</strong>
                            <span class="text-slate-300">Portal access</span>
                        </div>
                        <div class="rounded-2xl bg-white/10 p-4">
                            <strong class="block text-2xl">Secure</strong>
                            <span class="text-slate-300">User account</span>
                        </div>
                    </div>
                </aside>
            </div>
        </section>

        <section class="mx-auto grid max-w-7xl gap-6 px-4 py-8 sm:px-6 lg:grid-cols-[1fr_0.9fr] lg:px-8">
            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">
                    <h2 class="text-lg font-bold text-slate-950">Account summary</h2>
                    <div class="mt-5 space-y-4 text-sm">
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Name</span>
                            <strong class="text-right text-slate-900">{{ $user->name }}</strong>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Email</span>
                            <strong class="text-right text-slate-900">{{ $user->email }}</strong>
                        </div>
                        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                            <span class="text-slate-500">Created</span>
                            <strong class="text-right text-slate-900">{{ $user->created_at?->format('d M Y') }}</strong>
                        </div>
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">Status</span>
                            <strong class="rounded-full bg-emerald-100 px-3 py-1 text-xs uppercase tracking-[0.18em] text-emerald-700">
                                Active
                            </strong>
                        </div>
                    </div>
                </div>

                <div class="rounded-3xl border border-red-100 bg-red-50 p-6 shadow-sm sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </section>
    </div>
</x-app-layout>
