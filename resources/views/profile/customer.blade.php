@extends('layouts.app')

@section('content')
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl shadow-xl shadow-black/5 overflow-hidden border border-gray-100">
                <div class="p-8 sm:p-12">
                    <div class="mb-10 text-center">
                        <h1 class="text-3xl font-black text-gray-900 tracking-tight">Profil Saya</h1>
                        <p class="mt-2 text-gray-500">Perbarui informasi akun Anda di bawah ini.</p>
                    </div>

                    @if (session('success'))
                        <div
                            class="mb-8 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-2xl flex items-center">
                            <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd" />
                            </svg>
                            <span class="text-sm font-bold">{{ session('success') }}</span>
                        </div>
                    @endif

                    <!-- Form Informasi Profil -->
                    <form action="{{ route('profile.update-info') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat
                                    Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Nomor
                                    Telepon</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm {{ empty($user->phone) ? 'ring-2 ring-yellow-400 bg-yellow-50 placeholder-yellow-600' : '' }}"
                                    placeholder="Masukkan nomor telepon Anda (e.g. 08123456789)" maxlength="20">
                                @if (empty($user->phone))
                                    <p class="mt-2 text-xs text-yellow-600 font-bold flex items-center">
                                        <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Mohon lengkapi nomor telepon Anda.
                                    </p>
                                @endif
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="address"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Alamat
                                    Lengkap</label>
                                <textarea name="address" id="address" rows="3"
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Province & Regency Grid -->
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Province -->
                                <div>
                                    <label for="province_id"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Provinsi</label>
                                    <select id="province_id" name="province_id"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach(\App\Models\Province::all() as $province)
                                            <option value="{{ $province->id }}" {{ $user->province_id == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Regency -->
                                <div>
                                    <label for="regency_id"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Kota/Kabupaten</label>
                                    <select id="regency_id" name="regency_id" {{ !$user->province_id ? 'disabled' : '' }}
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm disabled:bg-gray-100 disabled:cursor-not-allowed">
                                        <option value="">Pilih Kota/Kabupaten</option>
                                        @if($user->province_id)
                                            @foreach(\App\Models\Regency::where('province_id', $user->province_id)->get() as $regency)
                                                <option value="{{ $regency->id }}" {{ $user->regency_id == $regency->id ? 'selected' : '' }}>{{ $regency->name }}</option>
                                            @endforeach
                                        @endif
                                    </select>
                                </div>
                            </div>

                            <!-- Religion -->
                            <div>
                                <label for="religion_id"
                                    class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Agama</label>
                                <select id="religion_id" name="religion_id"
                                    class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                    <option value="">Pilih Agama</option>
                                    @foreach(\App\Models\Religion::all() as $religion)
                                        <option value="{{ $religion->id }}" {{ $user->religion_id == $religion->id ? 'selected' : '' }}>{{ $religion->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="mt-4 pt-4 border-t border-gray-100 flex justify-end">
                                <a href="{{ route('profile.pdf') }}" target="_blank"
                                    class="px-5 py-2.5 mr-3 bg-gray-100 text-gray-700 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-gray-200 transition-all flex items-center">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                        </path>
                                    </svg>
                                    Unduh PDF
                                </a>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-black text-white px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-gray-800 transition-all shadow-xl shadow-black/10 active:scale-95">
                                Simpan Profil
                            </button>
                        </div>
                    </form>

                    <div class="my-10 border-t border-gray-100"></div>

                    <!-- Form Ganti Password -->
                    <form action="{{ route('profile.update-password') }}" method="POST" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <h3 class="text-sm font-black text-gray-900 uppercase tracking-widest mb-1">Ganti Password
                            </h3>
                            <p class="text-xs text-gray-500 mb-6">Amankan akun Anda dengan password yang kuat.</p>

                            <div class="space-y-6">
                                <div>
                                    <label for="current_password"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password
                                        Saat Ini</label>
                                    <input type="password" name="current_password" id="current_password"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                    @error('current_password')
                                        <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Password
                                        Baru</label>
                                    <input type="password" name="password" id="password"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                    @error('password')
                                        <p class="mt-1 text-xs text-red-500 font-bold">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="password_confirmation"
                                        class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">Konfirmasi
                                        Password Baru</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="w-full bg-gray-50 border-none rounded-2xl py-4 px-6 focus:ring-2 focus:ring-black transition-all font-bold text-gray-900 shadow-sm">
                                </div>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-gray-200 text-gray-900 px-10 py-4 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-gray-300 transition-all shadow-lg active:scale-95">
                                Ganti Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Email Validation
            $('#email').on('change', function () {
                const email = $(this).val();
                if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                    alert('Isian email harus dengan format email (contoh@domain.com)');
                }
            });

            // Phone Validation
            $('#phone').on('input', function () {
                const phone = $(this).val();
                if (/[^0-9]/.test(phone)) {
                    alert('Isian nomor HP harus berupa angka');
                    $(this).val(phone.replace(/[^0-9]/g, ''));
                }
            });

            // Fetch Regencies
            $('#province_id').change(function () {
                var provinceId = $(this).val();
                if (provinceId) {
                    $('#regency_id').prop('disabled', true).html('<option>Sedang memuat...</option>');

                    $.ajax({
                        url: '/ajax/regencies/' + provinceId,
                        type: 'GET',
                        dataType: 'json',
                        success: function (data) {
                            $('#regency_id').empty().append('<option value="">Pilih Kota/Kabupaten</option>');
                            $.each(data, function (key, value) {
                                $('#regency_id').append('<option value="' + value.id + '">' + value.name + '</option>');
                            });
                            $('#regency_id').prop('disabled', false);
                        },
                        error: function (xhr, status, error) {
                            console.error('Error fetching regencies:', error);
                            alert('Gagal mengambil data Kota/Kabupaten. Silakan periksa koneksi internet Anda atau refresh halaman.');
                            $('#regency_id').prop('disabled', true).html('<option value="">Gagal memuat</option>');
                        }
                    });
                } else {
                    $('#regency_id').empty().append('<option value="">Pilih Kota/Kabupaten</option>').prop('disabled', true);
                }
            });
        });
    </script>
@endsection