@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-[75vh]">
    <div class="card w-full max-w-lg bg-base-100 shadow-2xl border border-base-200">
        <div class="card-body">
            <h2 class="card-title text-2xl font-black text-center justify-center mb-1">⚡ Daftar Akun Baru</h2>
            <p class="text-xs text-base-content/60 text-center mb-4">Mulai perjalanan angkat bebanmu bersama teman-teman</p>

            <form method="POST" action="{{ route('register') }}">
                @csrf
                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Nama Lengkap</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input input-bordered w-full" placeholder="Contoh: Budi Santoso" />
                </div>

                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Email</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input input-bordered w-full" placeholder="budi@example.com" />
                </div>

                <div class="grid grid-cols-2 gap-3 mb-3">
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Password</span></label>
                        <input type="password" name="password" required class="input input-bordered w-full" placeholder="Min. 8 karakter" />
                    </div>
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Konfirmasi Password</span></label>
                        <input type="password" name="password_confirmation" required class="input input-bordered w-full" placeholder="Ulangi password" />
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Berat Badan (kg)</span></label>
                        <input type="number" step="0.1" name="bodyweight" value="{{ old('bodyweight') }}" class="input input-bordered w-full" placeholder="75.5" />
                    </div>
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Gender</span></label>
                        <select name="gender" class="select select-bordered w-full">
                            <option value="">Pilih</option>
                            <option value="male">Pria</option>
                            <option value="female">Wanita</option>
                        </select>
                    </div>
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Umur</span></label>
                        <input type="number" name="age" value="{{ old('age') }}" class="input input-bordered w-full" placeholder="24" />
                    </div>
                </div>

                <button type="submit" class="btn btn-primary w-full">Buat Akun & Masuk 🚀</button>
            </form>

            <div class="divider my-3">Sudah punya akun?</div>
            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm w-full">Masuk ke Akun Lama</a>
        </div>
    </div>
</div>
@endsection