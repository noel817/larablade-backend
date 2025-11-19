<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Users Page') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h1 class="text-2xl font-bold mb-6 text-center">Daftar Pengguna</h1>

                    @if($users->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full bg-white border border-gray-200">
                                <thead class="bg-gray-100 border-b">
                                    <tr>
                                        <th class="py-3 px-4 text-left border-r">No</th>
                                        <th class="py-3 px-4 text-left border-r">Nama</th>
                                        <th class="py-3 px-4 text-left border-r">Email</th>
                                        <th class="py-3 px-4 text-left">Tanggal Dibuat</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($users as $index => $user)
                                        <tr class="border-b hover:bg-gray-50">
                                            <td class="py-2 px-4 border-r">{{ $index + 1 }}</td>
                                            <td class="py-2 px-4 border-r">{{ $user->name }}</td>
                                            <td class="py-2 px-4 border-r">{{ $user->email }}</td>
                                            <td class="py-2 px-4">{{ $user->created_at->format('d M Y H:i') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-gray-600 mt-4">Belum ada pengguna yang terdaftar.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
