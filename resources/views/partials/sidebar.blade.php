<nav>
    <img src="{{ asset('img/test-logo3.png') }}" alt="AMWAJ" class="text-logo">
    <ul class="space-y-2">
        <li><a href="{{ url('/dashboard') }}" class="block p-2 rounded hover:bg-blue-100"><i class="fa-solid fa-house mr-2 text-blue-500"></i>Dashboard</a></li>
        <li><a href="{{ url('/users') }}" class="block p-2 rounded hover:bg-blue-100"><i class="fa-solid fa-users mr-2 text-blue-500"></i>Users</a></li>
        <li><a href="{{ url('/products') }}" class="block p-2 rounded hover:bg-blue-100"><i class="fa-solid fa-box mr-2 text-blue-500"></i>Products</a></li>
    </ul>
</nav>

<div class="mt-6">
    <h2 class="font-semibold text-gray-700 mb-2">Categories</h2>
    <ul class="space-y-1">
        @foreach($categories as $category)
            <li class="text-sm text-gray-600">{{ $category->name }}</li>
        @endforeach
    </ul>
</div>
