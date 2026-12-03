@extends('layouts.app')

@section('content')
<div class="flex justify-center items-center min-h-[75vh]">
    <div class="card w-full max-w-lg bg-base-100 shadow-2xl border border-base-200">
        <div class="card-body">
            <h2 class="card-title text-4xl font-black text-center justify-center mb-1">Daftar</h2>
            <p class="text-xs text-base-content/60 text-center mb-4">Mulai perjalanan angkat bebanmu bersama teman-teman</p>

            <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
                @csrf
                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Nama</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="input input-bordered w-full" placeholder="Contoh: Gyro Zeppeli" />
                </div>

                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Email</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="input input-bordered w-full" placeholder="gyro@example.com" />
                </div>

                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Password</span></label>
                    <input type="password" name="password" required class="input input-bordered w-full" placeholder="Min. 8 karakter" />
                </div>

                <div class="form-control mb-3">
                    <label class="label py-1"><span class="label-text font-semibold">Konfirmasi Password</span></label>
                    <input type="password" name="password_confirmation" required class="input input-bordered w-full" placeholder="Ulangi password" />
                </div>

                <div class="grid grid-cols-3 gap-3 mb-4">
                    <div class="form-control">
                        <label class="label py-1"><span class="label-text font-semibold">Berat Badan (kg)</span></label>
                        <input type="number" step="0.1" name="bodyweight" value="{{ old('bodyweight') }}" class="input input-bordered w-full" placeholder="65" />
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
                    <div class="form-control mb-5">
                        <label class="label py-1">
                            <span class="label-text font-semibold">Foto Profil (Opsional)</span>
                            <span class="label-text-alt text-xs text-base-content/50">Maks. 2MB</span>
                        </label>
                        <input type="file" name="avatar" accept="image/jpeg,image/png,image/jpg,image/webp" 
                            class="file-input file-input-bordered file-input-sm w-full" />
                    </div>
                <button type="submit" class="btn btn-primary w-full">Buat Akun & Masuk</button>
            </form>

            {{-- <!-- Tombol Login dengan Google -->
            <a href="{{ route('auth.google') }}" class="btn btn-outline w-full gap-2 mb-3 border-base-content/20 hover:bg-base-200 hover:text-base-content">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 48 48">
                    <path fill="#FFC107" d="M43.611 20.083H42V20H24v8h11.303c-1.649 4.657-6.08 8-11.303 8c-6.627 0-12-5.373-12-12s5.373-12 12-12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C12.955 4 4 12.955 4 24s8.955 20 20 20s20-8.955 20-20c0-1.341-.138-2.65-.389-3.917z"/>
                    <path fill="#FF3D00" d="m6.306 14.691l6.571 4.819C14.655 15.108 18.961 12 24 12c3.059 0 5.842 1.154 7.961 3.039l5.657-5.657C34.046 6.053 29.268 4 24 4C16.318 4 9.656 8.337 6.306 14.691z"/>
                    <path fill="#4CAF50" d="M24 44c5.166 0 9.86-1.977 13.409-5.192l-6.19-5.238A11.91 11.91 0 0 1 24 36c-5.202 0-9.619-3.317-11.283-7.946l-6.522 5.025C9.505 39.556 16.227 44 24 44z"/>
                    <path fill="#1976D2" d="M43.611 20.083H42V20H24v8h11.303a12.04 12.04 0 0 1-4.087 5.571l.003-.002l6.19 5.238C36.971 39.205 44 34 44 24c0-1.341-.138-2.65-.389-3.917z"/>
                </svg>
                Lanjutkan dengan Google
            </a> --}}

            <div class="divider my-3">Sudah punya akun?</div>
            <a href="{{ route('login') }}" class="btn btn-ghost btn-sm w-full">Masuk ke Akun Anda</a>
        </div>
    </div>
</div>
@endsection