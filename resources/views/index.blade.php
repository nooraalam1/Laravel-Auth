<h2>All Products</h2>

<table>
  <tr>
    <th>Name</th>
    <th>Quantity</th>
    <th>Price</th>
    <th>Description</th>
    <th>Action</th>
  </tr>
@foreach ($products as $product)
  <tr>
    <td>{{$product->name}}</td>
    <td>{{$product->quantity}}</td>
    <td>{{$product->price}}</td>
    <td>{{$product->description}}</td>
        <form method="post" action={{route('deletekor',['product'=>$product])}}>
    <td> <button> <a href={{route('edit',['product'=>$product])}}>Update </a></button> <button> 
        @csrf
        @method('delete')
        delete
    </button>
        </form>
    </td>
  </tr>


@endforeach
</table>