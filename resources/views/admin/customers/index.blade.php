@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Daftar Pelanggan')

@section('content')
    <div class="bg-white rounded-xl border border-purple-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama</th>
                        <th class="px-5 py-3">Email</th>
                        <th class="px-5 py-3">Jumlah Pesanan</th>
                        <th class="px-5 py-3">Terdaftar Sejak</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($customers as $customer)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $customer->name }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $customer->email }}</td>
                            <td class="px-5 py-3">{{ $customer->orders_count }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $customer->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $customers->links() }}
    </div>
@endsection
