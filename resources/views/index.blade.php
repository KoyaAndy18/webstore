@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold mb-8">Our Motorcycles</h1>
    
    <!-- Search & Filters -->
    <div class="bg-gray-100 p-4 rounded-lg mb-8">
        <form action="{{ route('motorcycles.index') }}" method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <input type="text" name="search" placeholder="Search by brand or model" 
                   value="{{ request('search') }}" 
                   class="px-4 py-2 border rounded">
            
            <select name="brand" class="px-4 py-2 border rounded">
                <option value="">All Brands</option>
                <option value="Honda" {{ request('brand') == 'Honda' ? 'selected' : '' }}>Honda</option>
                <option value="Yamaha" {{ request('brand') == 'Yamaha' ? 'selected' : '' }}>Yamaha</option>
                <option value="Kawasaki" {{ request('brand') == 'Kawasaki' ? 'selected' : '' }}>Kawasaki</option>
                <option value="Suzuki" {{ request('brand') == 'Suzuki' ? 'selected' : '' }}>Suzuki</option>
                <option value="Harley-Davidson" {{ request('brand') == 'Harley-Davidson' ? 'selected' : '' }}>Harley-Davidson</option>
            </select>
            
            <input type="number" name="min_price" placeholder="Min Price" 
                   value="{{ request('min_price') }}" 
                   class="px-4 py-2 border rounded">
            <input type="number" name="max_price" placeholder="Max Price" 
                   value="{{ request('max_price') }}" 
                   class="px-4 py-2 border rounded">
            
            <button type="submit" class="bg-red-600 text-white px-6 py-2 rounded hover:bg-red-700">
                Filter
            </button>
        </form>
    </div>
    
    <!-- Motorcycles Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($motorcycles as $motorcycle)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                @if($motorcycle->image)
                    <img src="{{ asset('storage/'.$motorcycle->image) }}" 
                         alt="{{ $motorcycle->model }}" 
                         class="w-full h-48 object-cover">
                @endif
                <div class="p-4">
                    <div class="flex justify-between items-start mb-2">
                        <h3 class="text-xl font-bold">{{ $motorcycle->brand }} {{ $motorcycle->model }}</h3>
                        <span class="text-sm text-gray-500">{{ $motorcycle->year }}</span>
                    </div>
                    <p class="text-gray-600 mb-2">{{ $motorcycle->engine_size }} • {{ $motorcycle->color }}</p>
                    <p class="text-red-600 font-bold text-2xl">${{ number_format($motorcycle->price) }}</p>
                    <p class="text-gray-600 text-sm mt-2">{{ Str::limit($motorcycle->description, 100) }}</p>
                    
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('motorcycles.show', $motorcycle) }}" 
                           class="flex-1 text-center bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                            View Details
                        </a>
                        @auth
                            <button onclick="openAppointmentModal({{ $motorcycle->id }})"
                                    class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700">
                                Book Test Ride
                            </button>
                        @endauth
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full text-center py-12">
                <p class="text-gray-500 text-lg">No motorcycles found.</p>
            </div>
        @endforelse
    </div>
    
    <!-- Pagination -->
    <div class="mt-8">
        {{ $motorcycles->links() }}
    </div>
</div>

<!-- Appointment Modal -->
@auth
<div id="appointmentModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
        <div class="mt-3">
            <h3 class="text-lg font-medium leading-6 text-gray-900 mb-4">Book a Test Ride</h3>
            <form action="{{ route('appointments.store', '') }}" method="POST" id="appointmentForm">
                @csrf
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Preferred Date</label>
                    <input type="date" name="appointment_date" required class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Preferred Time</label>
                    <input type="time" name="appointment_time" required class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-4">
                    <label class="block text-gray-700 text-sm font-bold mb-2">Notes (Optional)</label>
                    <textarea name="notes" rows="3" class="w-full px-3 py-2 border rounded"></textarea>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                        Book Appointment
                    </button>
                    <button type="button" onclick="closeModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openAppointmentModal(motorcycleId) {
    const modal = document.getElementById('appointmentModal');
    const form = document.getElementById('appointmentForm');
    form.action = `/appointments/${motorcycleId}`;
    modal.classList.remove('hidden');
}

function closeModal() {
    const modal = document.getElementById('appointmentModal');
    modal.classList.add('hidden');
}
</script>
@endauth
@endsection