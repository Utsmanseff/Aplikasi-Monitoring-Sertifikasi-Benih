<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran Sertifikasi Benih</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">

    <!-- Navbar -->
    <header class="bg-blue-600 text-white sticky top-0 z-50 shadow-md">
        <div class="container mx-auto flex justify-between items-center p-4">
            <h1 class="text-2xl font-semibold">
                <img src="img/logo.png" alt="BPSB-TPH Kalsel Logo" class="h-12 w-16 inline-block">
            </h1>
            <nav>
                <ul class="flex space-x-6">
                    <li><a href="/" class="hover:text-gray-200">Beranda</a></li>
                    <li><a href="/pendaftaran" class="hover:text-gray-200">Daftar Online</a></li>
                    <li><a href="/admin/login" class="hover:text-gray-200">Login</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- Main Content: Pendaftaran Form -->
    <main class="min-h-screen flex items-center justify-center py-10">
        <div class="w-full max-w-lg bg-white p-8 rounded-lg shadow-lg">
            <h1 class="text-2xl font-semibold text-center mb-6 text-gray-800">Pendaftaran Sertifikasi Benih</h1>

            @if(session('success'))
                <p class="text-green-600 text-center mb-4">{{ session('success') }}</p>
            @endif

            <form action="{{ route('pendaftaran.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="space-y-4">
                    <!-- Nama Lengkap -->
                    <div>
                        <label for="nama_lengkap" class="block text-sm font-medium text-gray-700">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" id="nama_lengkap" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <!-- NIK -->
                    <div>
                        <label for="nik" class="block text-sm font-medium text-gray-700">NIK/NIB</label>
                        <input type="text" name="nik" id="nik" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <!-- Alamat -->
                    <div>
                        <label for="alamat" class="block text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="alamat" id="alamat" rows="3" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required></textarea>
                    </div>

                    <!-- No HP -->
                    <div>
                        <label for="no_hp" class="block text-sm font-medium text-gray-700">Nomor HP</label>
                        <input type="text" name="no_hp" id="no_hp" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700">Email (opsional)</label>
                        <input type="email" name="email" id="email" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Jenis Usaha -->
                    <div>
                        <label for="jenis_usaha" class="block text-sm font-medium text-gray-700">Jenis Usaha</label>
                        <select name="jenis_usaha" id="jenis_usaha" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                            <option value="perorangan">Perorangan</option>
                            <option value="kelompok tani">Kelompok Tani</option>
                            <option value="perusahaan">Perusahaan</option>
                        </select>
                    </div>

                    <!-- Status Pemohon -->
                    <div>
                        <label for="status_pemohon_id" class="block text-sm font-medium text-gray-700">Status Pemohon</label>
                        <select name="status_pemohon_id" id="status_pemohon_id" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500" required>
                            @foreach($statusPemohon as $status)
                                <option value="{{ $status->id }}">{{ $status->nama_status_pemohon }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Surat Rekomendasi -->
                    <div>
                        <label for="surat_rekomendasi" class="block text-sm font-medium text-gray-700">Surat Rekomendasi (PDF, JPEG, PNG)</label>
                        <input type="file" name="surat_rekomendasi" id="surat_rekomendasi" accept=".pdf, .jpeg, .png" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- File KTP -->
                    <div>
                        <label for="file_ktp" class="block text-sm font-medium text-gray-700">File KTP (PDF, JPEG, PNG)</label>
                        <input type="file" name="file_ktp" id="file_ktp" accept=".pdf, .jpeg, .png" class="mt-1 block w-full p-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                    </div>

                    <!-- Submit Button -->
                    <div class="text-center mt-4">
                        <button type="submit" class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Daftar</button>
                    </div>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-blue-600 text-white text-center py-4">
        <p>&copy; 2025 BPSB-TPH Kalimantan Selatan. Semua hak dilindungi.</p>
    </footer>

</body>
</html>
