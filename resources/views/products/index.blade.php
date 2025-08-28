<h1>Listado de Productos</h1>

@if(!empty($products) && is_array($products))
    <ul>
        @foreach($products as $product)
            <li>{{ $product['name'] }} - ${{ $product['price'] }} - ${{$product['description']}}</li>
        @endforeach
    </ul>
@else
    <p>No hay productos disponibles.</p>
@endif