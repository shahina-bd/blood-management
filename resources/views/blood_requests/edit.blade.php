<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Blood Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('blood-requests.update', $bloodRequest->id) }}" method="POST">
                        @csrf
                        {{-- Using POST as requested in routes --}}

                        <div class="mb-3">
                            <label for="hospital_id" class="form-label">Hospital</label>
                            <select name="hospital_id" id="hospital_id" class="form-control" required>
                                <option value="">Select Hospital</option>
                                @foreach ($hospitals as $hospital)
                                    <option value="{{ $hospital->id }}"
                                        {{ old('hospital_id', $bloodRequest->hospital_id) == $hospital->id ? 'selected' : '' }}>
                                        {{ $hospital->hospital_name }}</option>
                                @endforeach
                            </select>
                            @error('hospital_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="blood_group_id" class="form-label">Blood Group</label>
                            <select name="blood_group_id" id="blood_group_id" class="form-control" required>
                                <option value="">Select Blood Group</option>
                                @foreach ($bloodGroups as $bg)
                                    <option value="{{ $bg->id }}"
                                        {{ old('blood_group_id', $bloodRequest->blood_group_id) == $bg->id ? 'selected' : '' }}>
                                        {{ $bg->name }}</option>
                                @endforeach
                            </select>
                            @error('blood_group_id')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="quantity" class="form-label">Quantity</label>
                            <input type="number" name="quantity" id="quantity" class="form-control" required min="1"
                                value="{{ old('quantity', $bloodRequest->quantity) }}">
                            @error('quantity')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="request_date" class="form-label">Request Date</label>
                            <input type="date" name="request_date" id="request_date" class="form-control" required
                                value="{{ old('request_date', $bloodRequest->request_date) }}">
                            @error('request_date')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="pending"
                                    {{ old('status', $bloodRequest->status) == 'pending' ? 'selected' : '' }}>Pending
                                </option>
                                <option value="approved"
                                    {{ old('status', $bloodRequest->status) == 'approved' ? 'selected' : '' }}>Approved
                                </option>
                                <option value="rejected"
                                    {{ old('status', $bloodRequest->status) == 'rejected' ? 'selected' : '' }}>Rejected
                                </option>
                                <option value="fulfilled"
                                    {{ old('status', $bloodRequest->status) == 'fulfilled' ? 'selected' : '' }}>
                                    Fulfilled</option>
                            </select>
                            @error('status')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary">Update Request</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
