@extends('layouts.owner')

@section('title', 'Profil Owner')

@section('content')
    <div class="p-8">
        <div class="max-w-3xl">
            <div class="mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Profil Saya</h1>
                <p class="text-gray-500 text-sm">Perbarui informasi akun owner Anda di sini.</p>
            </div>

            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg flex items-center">
                    <svg class="h-5 w-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                            clip-rule="evenodd" />
                    </svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="space-y-6">
                <!-- Profile Info Form -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-900">Informasi Pribadi</h3>
                    </div>

                    <form action="{{ route('owner.profile.update-info') }}" method="POST" class="p-6 space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                                <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black">
                                @error('name')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Alamat Email</label>
                                <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}"
                                    required
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black">
                                @error('email')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    Telepon</label>
                                <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black {{ empty($user->phone) ? 'border-yellow-400 bg-yellow-50' : '' }}"
                                    placeholder="08xxxxxxxxxx" maxlength="20">
                                @if (empty($user->phone))
                                    <p class="mt-1 text-xs text-yellow-600 font-bold flex items-center">
                                        <svg class="w-3 h-3 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                                clip-rule="evenodd"></path>
                                        </svg>
                                        Mohon lengkapi data profil.
                                    </p>
                                @endif
                                @error('phone')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Address -->
                            <div>
                                <label for="address" class="block text-sm font-medium text-gray-700 mb-1">Alamat
                                    Lengkap</label>
                                <textarea name="address" id="address" rows="3"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black">{{ old('address', $user->address) }}</textarea>
                                @error('address')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <!-- Province -->
                                <div>
                                    <label for="province_id"
                                        class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                    <select id="province_id" name="province_id"
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black">
                                        <option value="">Pilih Provinsi</option>
                                        @foreach(\App\Models\Province::all() as $province)
                                            <option value="{{ $province->id }}" {{ $user->province_id == $province->id ? 'selected' : '' }}>{{ $province->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- Regency -->
                                <div>
                                    <label for="regency_id"
                                        class="block text-sm font-medium text-gray-700 mb-1">Kota/Kabupaten</label>
                                    <select id="regency_id" name="regency_id" {{ !$user->province_id ? 'disabled' : '' }}
                                        class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black disabled:bg-gray-100 disabled:cursor-not-allowed">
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
                                <label for="religion_id" class="block text-sm font-medium text-gray-700 mb-1">Agama</label>
                                <select id="religion_id" name="religion_id"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black">
                                    <option value="">Pilih Agama</option>
                                    @foreach(\App\Models\Religion::all() as $religion)
                                        <option value="{{ $religion->id }}" {{ $user->religion_id == $religion->id ? 'selected' : '' }}>{{ $religion->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-black text-white px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-gray-800 transition-colors shadow-sm">
                                Simpan Informasi
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Password Info Form -->
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                        <h3 class="text-sm font-bold text-gray-900">Ubah Password</h3>
                    </div>

                    <form action="{{ route('owner.profile.update-password') }}" method="POST" class="p-6 space-y-6">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="current_password" class="block text-xs text-gray-500 mb-1">Password Saat
                                    Ini</label>
                                <input type="password" name="current_password" id="current_password"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black font-mono">
                                @error('current_password')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="password" class="block text-xs text-gray-500 mb-1">Password Baru</label>
                                <input type="password" name="password" id="password"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black font-mono">
                                @error('password')
                                    <p class="mt-1 text-xs text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs text-gray-500 mb-1">Konfirmasi
                                    Password</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    class="w-full border-gray-300 rounded-lg shadow-sm focus:border-black focus:ring-black font-mono">
                            </div>
                        </div>
                        <p class="text-[10px] text-gray-400">Pastikan password minimal 8 karakter.</p>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-white border border-gray-300 text-gray-700 px-6 py-2.5 rounded-lg text-sm font-bold hover:bg-gray-50 transition-colors shadow-sm">
                                Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function () {
            // Validation for Phone Input
            $('input[name="phone"]').on('input', function () {
                var phone = $(this).val();
                if (/[^0-9]/.test(phone)) {
                    alert('Isian nomor HP harus berupa angka');
                    $(this).val(phone.replace(/[^0-9]/g, ''));
                }
            });

            // Fetch Regencies via AJAX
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