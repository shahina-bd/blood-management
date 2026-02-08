<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Donors') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Blood Donors List</h3>

                        <a href="{{ route('blood-donors.create') }}" class="btn btn-primary">
                            + Add Blood Donor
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
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Blood Group</th>
                                        <th>Status</th>
                                        <th>Eligible</th>
                                        <th width="160">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($donors as $donor)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $donor->name }}</td>
                                            <td>{{ $donor->email }}</td>
                                            <td>{{ $donor->phone }}</td>
                                            <td>{{ $donor->bloodGroup->name ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $donor->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($donor->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                @if ($donor->is_eligible)
                                                    <span class="badge bg-success">Yes</span>
                                                @else
                                                    <span class="badge bg-danger">No</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('blood-donors.edit', $donor->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="{{ route('blood-donors.delete', $donor->id) }}" method="POST"
                                                    class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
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
                                                No blood donors found.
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