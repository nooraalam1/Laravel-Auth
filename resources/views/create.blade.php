<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create</title>
</head>
<body>
        <form method="post" action={{route('store')}}>
        @csrf
        <div>
             <label >Name:</label>
             <input type="text" name="name"> <br>
             
             <label >Price:</label>
             <input type="text" name="price"> <br>

             <label >Quantity:</label>
             <input type="text" name="quantity"> <br>

             <label >Description:</label>
             <input type="text" name="description"> <br>

            <button type="submit">Submit</button>
        </div>
        
        </form>
</body>
</html>