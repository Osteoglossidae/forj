@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-[70vh]">
    <div class="card w-full max-w-md bg-base-100 shadow-2xl border border-base-200">
        <div class="card-body">
            <h2 class="card-title text-2xl font-black text-center justify-center mb-1">⚡ Masuk ke Forj</h2>
            <p class="text-xs text-base-content/60 text-center mb-4">Masuk untuk mencatat PR dan bersaing di leaderboard</p>

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Email</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input input-bordered w-full" placeholder="email@kamu.com" />
                </div>

                <div class="form-control mb-4">
                    <label class="label py-1"><span class="label-text font-semibold">Password</span></label>
                    <input type="password" name="password" required class="input input-bordered w-full" placeholder="••••••••" />
                </div>

                <button type="submit" class="btn btn-primary w-full">Masuk 🔥</button>
            </form>

            <div class="divider my-4">Belum punya akun?</div>
            <a href="{{ route('register') }}" class="btn btn-outline btn-sm w-full">Daftar Akun Baru</a>
        </div>
    </div>
</div>
@endsection