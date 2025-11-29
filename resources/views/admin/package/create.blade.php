<x-app-layout>
    <div class="py-12 max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white p-6 shadow-sm sm:rounded-lg">
            <h2 class="text-xl font-bold mb-4">Buat Paket Soal Baru</h2>

            <form action="{{ route('admin.package.store') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Nama Paket</label>
                    <input type="text" name="title" class="w-full border-gray-300 rounded-md shadow-sm" required>
                </div>

                <div class="mb-4">
                    <label class="block font-medium text-sm text-gray-700">Durasi (Menit)</label>
                    <input type="number" name="duration" class="w-full border-gray-300 rounded-md shadow-sm" required>
                </div>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Simpan Paket</button>
            </form>
        </div>
    </div>
</x-app-layout>
