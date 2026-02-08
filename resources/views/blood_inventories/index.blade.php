<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Inventory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Blood Inventory List</h3>

                        <a href="{{ route('blood-inventories.create') }}" class="btn btn-primary">
                            + Add Blood Inventory
                        </a>
                    </div>

                    {{-- Flash message --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Donor</th>
                                    <th>Blood Request (Hospital)</th>
                                    <th>Quantity</th>
                                    <th>Status</th>
                                    <th>Issued By</th>
                                    <th width="160">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($bloodInventories as $inventory)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $inventory->donor->name ?? 'N/A' }}</td>
                                        <td>
                                            @if($inventory->bloodRequest)
                                                Request #{{ $inventory->bloodRequest->id }}
                                                ({{ $inventory->bloodRequest->hospital->hospital_name ?? 'N/A' }})
                                            @else
                                                N/A
                                            @endif
                                        </td>
                                        <td>{{ $inventory->quantity }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $inventory->status === 'available' ? 'success' : ($inventory->status === 'issued' ? 'info' : 'secondary') }}">
                                                {{ ucfirst($inventory->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $inventory->issuedBy->name ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('blood-inventories.edit', $inventory->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('blood-inventories.delete', $inventory->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-3">
                                            No blood inventory found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>