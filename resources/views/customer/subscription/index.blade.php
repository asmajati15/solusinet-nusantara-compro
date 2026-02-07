@extends('customer.layout')

@section('title', 'Langganan Saya')

@section('content')
<div class="p-4 border-2 border-gray-200 border-dashed rounded-lg bg-white">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Langganan Saya</h1>
        <a href="{{ route('services') }}" class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 transition">
            <i class='bx bx-plus mr-1'></i> Tambah Langganan
        </a>
    </div>

    <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
        <table class="w-full text-sm text-left text-gray-500">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50">
                <tr>
                    <th scope="col" class="px-6 py-3">Paket</th>
                    <th scope="col" class="px-6 py-3">Tanggal Pengajuan</th>
                    <th scope="col" class="px-6 py-3">Status</th>
                    <th scope="col" class="px-6 py-3">Aktif Sejak</th>
                    <th scope="col" class="px-6 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($subscriptions as $subscription)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $subscription->product->name ?? 'Paket Tidak Dikenal' }}
                            <div class="text-xs text-gray-400">{{ $subscription->product->price ?? '' }}</div>
                        </td>
                        <td class="px-6 py-4">
                            {{ $subscription->created_at->format('d M Y') }}
                        </td>
                        <td class="px-6 py-4">
                            @if($subscription->status == 'pending')
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Pending</span>
                            @elseif($subscription->status == 'approved')
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Disetujui</span>
                            @elseif($subscription->status == 'completed')
                                <span class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Aktif</span>
                            @elseif($subscription->status == 'rejected')
                                <span class="bg-red-100 text-red-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded">Ditolak / Batal</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            {{ $subscription->active_at ? $subscription->active_at->format('d M Y') : '-' }}
                        </td>
                        <td class="px-6 py-4">
                            <a href="{{ route('customer.subscriptions.show', $subscription->id) }}" class="font-medium text-blue-600 hover:underline">Detail</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-4 text-center">Belum ada data langganan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    <div class="mt-4">
        {{ $subscriptions->links() }}
    </div>
</div>
@endsection
