<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Blood Test') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('blood-tests.update', $bloodTest->id) }}" method="POST">
                        @csrf
                        {{-- Using POST as per routes --}}

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donor_id" class="form-label">Donor</label>
                                <select name="donor_id" id="donor_id" class="form-control" required>
                                    <option value="">Select Donor</option>
                                    @foreach ($donors as $donor)
                                        <option value="{{ $donor->id }}"
                                            {{ old('donor_id', $bloodTest->donor_id) == $donor->id ? 'selected' : '' }}>
                                            {{ $donor->name }} ({{ $donor->bloodGroup->name ?? 'Unknown' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('donor_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="blood_group_id" class="form-label">Blood Group</label>
                                <select name="blood_group_id" id="blood_group_id" class="form-control" required>
                                    <option value="">Select Blood Group</option>
                                    @foreach ($bloodGroups as $bg)
                                        <option value="{{ $bg->id }}"
                                            {{ old('blood_group_id', $bloodTest->blood_group_id) == $bg->id ? 'selected' : '' }}>
                                            {{ $bg->name }}</option>
                                    @endforeach
                                </select>
                                @error('blood_group_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <hr class="my-4">
                        <h5>Viral Markers</h5>

                        <div class="row">
                            @foreach (['hiv' => 'HIV', 'hepatitis_b' => 'Hepatitis B', 'hepatitis_c' => 'Hepatitis C', 'malaria' => 'Malaria', 'dengue' => 'Dengue', 'chikungunya' => 'Chikungunya'] as $field => $label)
                                <div class="col-md-4 mb-3">
                                    <label for="{{ $field }}" class="form-label">{{ $label }}</label>
                                    <select name="{{ $field }}" id="{{ $field }}" class="form-control">
                                        <option value="">Select Result</option>
                                        <option value="Negative"
                                            {{ old($field, $bloodTest->$field) == 'Negative' ? 'selected' : '' }}>
                                            Negative</option>
                                        <option value="Positive"
                                            {{ old($field, $bloodTest->$field) == 'Positive' ? 'selected' : '' }}>
                                            Positive</option>
                                    </select>
                                    @error($field)
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <div class="mb-3">
                            <label for="other" class="form-label">Other Tests/Remarks</label>
                            <textarea name="other" id="other" class="form-control">{{ old('other', $bloodTest->other) }}</textarea>
                            @error('other')
                                <div class="text-danger">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="result" class="form-label">Overall Result</label>
                                <input type="text" name="result" id="result" class="form-control"
                                    value="{{ old('result', $bloodTest->result) }}" placeholder="e.g. Fit to Donate">
                                @error('result')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="pending"
                                        {{ old('status', $bloodTest->status) == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="approved"
                                        {{ old('status', $bloodTest->status) == 'approved' ? 'selected' : '' }}>Approved
                                    </option>
                                    <option value="rejected"
                                        {{ old('status', $bloodTest->status) == 'rejected' ? 'selected' : '' }}>Rejected
                                    </option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Blood Test</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
