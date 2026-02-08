<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Blood Inventory') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('blood-inventories.store') }}" method="POST">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="donor_id" class="form-label">Donor</label>
                                <select name="donor_id" id="donor_id" class="form-control" required>
                                    <option value="">Select Donor</option>
                                    @foreach ($donors as $donor)
                                        <option value="{{ $donor->id }}" {{ old('donor_id') == $donor->id ? 'selected' : '' }}>
                                            {{ $donor->name }} ({{ $donor->bloodGroup->name ?? 'Unknown' }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('donor_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="request_id" class="form-label">Blood Request</label>
                                <select name="request_id" id="request_id" class="form-control" required>
                                    <option value="">Select Request</option>
                                    @foreach ($requests as $req)
                                        <option value="{{ $req->id }}" {{ old('request_id') == $req->id ? 'selected' : '' }}>
                                            #{{ $req->id }} - {{ $req->hospital->hospital_name }}
                                            ({{ $req->bloodGroup->name }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('request_id')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="quantity" class="form-label">Quantity</label>
                                <input type="number" name="quantity" id="quantity" class="form-control" required min="1"
                                    value="{{ old('quantity') }}">
                                @error('quantity')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select name="status" id="status" class="form-control" required>
                                    <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>
                                        Available
                                    </option>
                                    <option value="issued" {{ old('status') == 'issued' ? 'selected' : '' }}>Issued
                                    </option>
                                    <option value="discarded" {{ old('status') == 'discarded' ? 'selected' : '' }}>
                                        Discarded
                                    </option>
                                </select>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary">Save to Inventory</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>