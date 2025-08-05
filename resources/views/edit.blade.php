<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit</title>
</head>
<body>
            
        <form method="post" action={{route('update',['product'=>$product])}}>
        @csrf
        @method('put')
        <div>
             <label >Name:</label>
             <input type="text" name="name" value={{$product->name}}> <br>
             
             <label >Price:</label>
             <input type="text" name="price"value={{$product->price}}> <br>

             <label >Quantity:</label>
             <input type="text" name="quantity" value={{$product->quantity}}> <br>

             <label >Description:</label>
             <input type="text" name="description" value={{$product->description}}> <br>

            <button type="submit">Update</button>
        </div>
        
        </form>

</body>
</html>