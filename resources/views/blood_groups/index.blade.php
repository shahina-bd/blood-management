<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Blood Groups') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h3>Blood Groups List</h3>

                        <a href="{{ route('blood-groups.create') }}" class="btn btn-primary">
                            + Add Blood Group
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
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th width="160">Action</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($bloodGroups as $bloodGroup)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $bloodGroup->name }}</td>
                                            <td>{{ $bloodGroup->description ?? '-' }}</td>
                                            <td>
                                                <span
                                                    class="badge bg-{{ $bloodGroup->status === 'active' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($bloodGroup->status) }}
                                                </span>
                                            </td>
                                            <td>
                                                <a href="{{ route('blood-groups.edit', $bloodGroup->id) }}"
                                                    class="btn btn-sm btn-warning">
                                                    Edit
                                                </a>

                                                <form action="{{ route('blood-groups.delete', $bloodGroup->id) }}"
                                                    method="POST" class="d-inline">
                                                    @csrf
                                                    {{-- No @method('DELETE') because route is POST --}}
                                                    <button type="submit" class="btn btn-sm btn-danger"
                                                        onclick="return confirm('Are you sure?')">
                                                        Delete
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-3">
                                                No blood groups found.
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