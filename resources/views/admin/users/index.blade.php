@extends('layouts.admin')

@section('admin_content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="font-display text-2xl sm:text-3xl font-bold text-stone-900">Users & Account Types</h1>
            <p class="text-xs text-stone-500 mt-1">Manage the two GreenGrocer account types: Admins and Users.</p>
        </div>
    </div>

    <!-- Role Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-stone-400 text-xs font-medium block">Total Accounts</span>
            <span class="text-2xl font-bold text-stone-900 mt-1 block">{{ $metrics['total_accounts'] }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-emerald-700 text-xs font-medium block">1. Admins (Full Operations Access)</span>
            <span class="text-2xl font-bold text-emerald-800 mt-1 block">{{ $metrics['admin_count'] }}</span>
        </div>
        <div class="bg-white rounded-2xl border border-stone-200 p-5 shadow-xs">
            <span class="text-stone-500 text-xs font-medium block">2. Users (Storefront Shoppers)</span>
            <span class="text-2xl font-bold text-stone-900 mt-1 block">{{ $metrics['user_count'] }}</span>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-white p-3 rounded-2xl border border-stone-200 shadow-xs">
        <div class="flex items-center gap-1.5 text-xs font-semibold">
            <a
                href="{{ route('admin.users.index') }}"
                class="px-3 py-1.5 rounded-lg border transition {{ !request('role') ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
            >
                All Accounts
            </a>
            <a
                href="{{ route('admin.users.index', ['role' => 'admin']) }}"
                class="px-3 py-1.5 rounded-lg border transition {{ request('role') === 'admin' ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
            >
                🛡️ Admins
            </a>
            <a
                href="{{ route('admin.users.index', ['role' => 'user']) }}"
                class="px-3 py-1.5 rounded-lg border transition {{ request('role') === 'user' ? 'bg-emerald-800 text-white border-emerald-800' : 'bg-stone-50 text-stone-700 hover:bg-stone-100 border-stone-200' }}"
            >
                👤 Users
            </a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
            @if(request('role')) <input type="hidden" name="role" value="{{ request('role') }}"> @endif
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search name or email..."
                class="text-xs bg-stone-50 border border-stone-200 rounded-lg px-3 py-1.5 text-stone-800 focus:outline-none focus:border-emerald-600"
            >
            <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white text-xs font-bold px-3 py-1.5 rounded-lg transition">
                Search
            </button>
        </form>
    </div>

    <!-- Users Table -->
    <div class="bg-white rounded-3xl border border-stone-200 overflow-hidden shadow-xs">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-stone-50 text-stone-500 uppercase tracking-wider font-semibold border-b border-stone-200">
                    <tr>
                        <th class="py-3.5 px-4">Account</th>
                        <th class="py-3.5 px-4">Verification</th>
                        <th class="py-3.5 px-4">Orders</th>
                        <th class="py-3.5 px-4">User Type</th>
                        <th class="py-3.5 px-4 text-right">Change Type</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($users as $account)
                        <tr class="hover:bg-stone-50/70 transition">
                            <td class="py-3.5 px-4">
                                <strong class="text-stone-900 block">{{ $account->name }}</strong>
                                <span class="text-stone-500 text-[11px]">{{ $account->email }}</span>
                            </td>
                            <td class="py-3.5 px-4">
                                @if($account->hasVerifiedEmail())
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        ✓ Verified
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        Pending
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 font-semibold text-stone-700">
                                {{ $account->orders_count }}
                            </td>
                            <td class="py-3.5 px-4">
                                @if($account->isAdmin())
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-stone-900 text-emerald-300 uppercase">
                                        🛡️ Admin
                                    </span>
                                @else
                                    <span class="inline-block px-2.5 py-1 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-800 uppercase">
                                        👤 User
                                    </span>
                                @endif
                            </td>
                            <td class="py-3.5 px-4 text-right">
                                <form action="{{ route('admin.users.role', $account->id) }}" method="POST" class="inline-flex items-center gap-1">
                                    @csrf
                                    <select
                                        name="role"
                                        class="text-xs bg-stone-50 border border-stone-200 rounded-lg px-2 py-1 text-stone-800 focus:outline-none focus:border-emerald-600"
                                    >
                                        <option value="user" {{ $account->isUser() ? 'selected' : '' }}>User</option>
                                        <option value="admin" {{ $account->isAdmin() ? 'selected' : '' }}>Admin</option>
                                    </select>
                                    <button type="submit" class="bg-stone-800 hover:bg-stone-900 text-white font-bold px-2.5 py-1 rounded-lg text-[10px] transition">
                                        Save
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 text-center text-stone-400">
                                No accounts found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($users->hasPages())
            <div class="p-4 border-t border-stone-200">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
