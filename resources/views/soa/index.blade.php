<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Statement of Accounts') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class="mb-6">
                        <h3 class="text-lg font-semibold mb-2">
                            Account List for Statement Generation
                        </h3>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Select accounts to generate statements of account
                        </p>
                    </div>

                    <!-- Search & Filter (UI only for now) -->
                    <div class="mb-6 flex gap-4">
                        <input type="text" placeholder="Search by customer name or account number..."
                            class="flex-1 px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-200">

                        <select
                            class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md dark:bg-gray-700 dark:text-gray-200">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="overdue">Overdue</option>
                            <option value="paid">Paid</option>
                        </select>
                    </div>

                    <!-- 🔴 IMPORTANT: POST FORM START -->
                    <form method="POST" action="{{ route('soa.generateAll') }}">
                        @csrf

                        <!-- Accounts Table -->
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-900">
                                    <tr>
                                        <th class="px-6 py-3">
                                            <input type="checkbox" class="rounded">
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Account #</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Customer</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Principal</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Balance</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Status</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Last Payment</th>
                                        <th class="px-6 py-3 text-left text-xs font-medium uppercase">Actions</th>
                                    </tr>
                                </thead>

                                <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                    @foreach($accounts as $account)
                                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                            <td class="px-6 py-4">
                                                <input type="checkbox"
                                                    name="accounts[]"
                                                    value="{{ $account->id }}"
                                                    class="rounded">
                                            </td>

                                            <td class="px-6 py-4 font-medium">
                                                {{ $account->account_number }}
                                            </td>

                                            <td class="px-6 py-4">
                                                {{ $account->customer->name }}
                                            </td>

                                            <td class="px-6 py-4">
                                                ₱{{ number_format($account->principal_amount, 2) }}
                                            </td>

                                            <td class="px-6 py-4">
                                                ₱{{ number_format($account->balance, 2) }}
                                            </td>

                                            <td class="px-6 py-4">
                                                <span
                                                    class="px-2 text-xs font-semibold rounded-full bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200">
                                                    {{ ucfirst($account->status) }}
                                                </span>
                                            </td>

                                            <td class="px-6 py-4 text-sm text-gray-500">
                                                {{ $account->lastPaymentDate()
                                                    ? \Carbon\Carbon::parse($account->lastPaymentDate())->format('M d, Y')
                                                    : 'N/A' }}
                                            </td>

                                            <td class="px-6 py-4 text-sm">
                                                <span class="text-gray-400 italic">
                                                    Included in bulk
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        

                        <!-- Bulk Action -->
                        <div class="mt-6 flex justify-between items-center">
                            <div class="text-sm text-gray-600 dark:text-gray-400">
                                Showing {{ $accounts->count() }} accounts
                            </div>

                            <button type="submit"
                                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                Generate Selected SOAs
                            </button>
                        </div>
                    </form>
                    <!-- 🔴 FORM END -->

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
