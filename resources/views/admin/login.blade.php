<x-admin title="Autentificare">
    <form method="POST" action="{{ route('admin.login') }}" class="glass mx-auto mt-16 max-w-sm space-y-5 rounded-3xl p-8">
        @csrf
        <h1 class="text-2xl font-semibold tracking-tight">Admin</h1>
        <label class="block">
            <span class="text-sm font-medium">Email</span>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="mt-1.5 w-full rounded-xl border border-[var(--line)] bg-[var(--bg)]/60 px-3.5 py-2.5">
        </label>
        <label class="block">
            <span class="text-sm font-medium">Parolă</span>
            <input type="password" name="password" required autocomplete="current-password"
                   class="mt-1.5 w-full rounded-xl border border-[var(--line)] bg-[var(--bg)]/60 px-3.5 py-2.5">
        </label>
        <label class="flex items-center gap-2 text-sm text-[var(--ink-2)]">
            <input type="checkbox" name="remember" value="1"> Ține-mă minte
        </label>
        @error('email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
        <button class="w-full rounded-full bg-[var(--ink)] py-3 font-medium text-[var(--bg)]">Intră</button>
    </form>
</x-admin>
