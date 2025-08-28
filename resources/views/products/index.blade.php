<ul>
    @foreach($products as $product)
        <li>
            <strong>{{ $product['name'] }}</strong> - ${{ $product['price'] }}<br>
            {{ $product['description'] ?? 'Sin descripción' }}<br>
            Stock: {{ $product['stock'] ?? 0 }}
        </li>
    @endforeach
</ul>
