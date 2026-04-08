@extends('layouts.app')

@section('content')
<div class="bg-white py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
                About Our Dealership
            </h1>
            <p class="mt-4 text-xl text-gray-500">
                Your premier destination for high-quality motorcycles and expert service.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl font-bold text-gray-900 mb-6">Our Mission</h2>
                <p class="text-lg text-gray-600 mb-4">
                    Founded with a passion for the open road, our dealership is dedicated to providing riders with the best performance bikes, cruisers, and commuters. We believe that every rider deserves a machine that matches their spirit.
                </p>
                <p class="text-lg text-gray-600">
                    Whether you are a seasoned veteran or a first-time buyer, we provide expert guidance to ensure you find the perfect motorcycle for your lifestyle and budget.
                </p>
            </div>
            
            <div class="rounded-xl overflow-hidden shadow-2xl bg-gray-100 aspect-video flex items-center justify-center">
                <span class="text-gray-400">Motorcycle Showroom Image</span>
            </div>
        </div>

        <div class="mt-20 grid grid-cols-1 gap-8 sm:grid-cols-3 text-center">
            <div class="p-6 border rounded-lg bg-gray-50 shadow-sm">
                <h3 class="text-2xl font-bold text-blue-600">500+</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wider">Bikes Sold</p>
            </div>
            <div class="p-6 border rounded-lg bg-gray-50 shadow-sm">
                <h3 class="text-2xl font-bold text-blue-600">100%</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wider">Authentic Parts</p>
            </div>
            <div class="p-6 border rounded-lg bg-gray-50 shadow-sm">
                <h3 class="text-2xl font-bold text-blue-600">24/7</h3>
                <p class="text-gray-500 font-medium uppercase tracking-wider">Support Service</p>
            </div>
        </div>

        <div class="mt-16 text-center">
            <a href="{{ route('contact') }}" class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 shadow-sm">
                Visit Our Showroom
            </a>
        </div>
    </div>
</div>
@endsection