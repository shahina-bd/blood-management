<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Requests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Blood Requests List</h3>

                        <a href="{{ route('blood-requests.create') }}" class="btn btn-primary">
                            + Add Blood Request
                        </a>
                    </div>

                    {{-- Flash message --}}
                    @if (session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="card">
                        <div class="card-body p-0">

                            <table class="table table-bordered table-hover mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>Hospital</th>
                                        <th>Blood Group</th>
                                        <th>Quantity</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Accepted By</th>
                                        <th width="160">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($bloodRequests as $request)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $request->hospital->hospital_name ?? 'N/A' }}</td>
                                            <td>{{ $request->bloodGroup->name ?? 'N/A' }}</td>
                                            <td>{{ $request->quantity }}</td>
                                            <td>{{ $request->request_date }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $request->status === 'approved' || $request->status === 'fulfilled' ? 'success' : ($request->status === 'pending' ? 'warning' : 'danger') }}">
                                                    {{ ucfirst($request->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $request->acceptedBy->name ?? '-' }}</td>
                                            <td>
                                                <a href="{{ route('blood-requests.edit', $request->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="{{ route('blood-requests.delete', $request->id) }}"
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
                                            <td colspan="8" class="text-center py-3">
                                                No blood requests found.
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
    </div>
</x-app-layout>