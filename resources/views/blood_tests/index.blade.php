<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Tests') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Blood Tests List</h3>

                        <a href="{{ route('blood-tests.create') }}" class="btn btn-primary">
                            + Add Blood Test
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
                                    <th>Blood Group</th>
                                    <th>Result</th>
                                    <th>Status</th>
                                    <th>Tested By</th>
                                    <th>Approved By</th>
                                    <th width="160">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($bloodTests as $test)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>
                                        <td>{{ $test->donor->name ?? 'N/A' }}</td>
                                        <td>{{ $test->bloodGroup->name ?? 'N/A' }}</td>
                                        <td>{{ $test->result ?? '-' }}</td>
                                        <td>
                                            <span
                                                class="badge bg-{{ $test->status === 'approved' ? 'success' : ($test->status === 'pending' ? 'warning' : 'danger') }}">
                                                {{ ucfirst($test->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $test->testedBy->name ?? '-' }}</td>
                                        <td>{{ $test->approvedBy->name ?? '-' }}</td>
                                        <td>
                                            <a href="{{ route('blood-tests.edit', $test->id) }}"
                                                class="btn btn-sm btn-warning">
                                                Edit
                                            </a>

                                            <form action="{{ route('blood-tests.delete', $test->id) }}" method="POST"
                                                class="d-inline">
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
                                            No blood tests found.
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