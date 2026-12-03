@extends('layouts.admin')

@section('title', 'Data Pelanggan')
@section('page_title', 'Daftar Pelanggan')

@section('content')
    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Nama</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Jumlah Pesanan</th>
                        <th class="px-4 py-3">Terdaftar</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($customers as $customer)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-medium text-[#18181B]">{{ $customer->name }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $customer->email }}</td>
                            <td class="px-4 py-3 font-semibold text-[#5B21B6]">{{ $customer->orders_count }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $customer->created_at?->format('d M Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-[#475569]">Belum ada pelanggan terdaftar.</td>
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
