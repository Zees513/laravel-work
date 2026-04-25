<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

    <div class="container">
        <div class="row">
            <div class="col-8 mx-auto">
                <form action="{{url('store-data')}}" method='POST'>
                    @csrf
                    <h2 class=" text-center">register</h2>
                    <input type="text" placeholder="ENTER YOUR NAME" class="form-control mt-3" name="name" required>
                      <input type="email" placeholder="ENTER YOUR EMAIL" class="form-control mt-3" name="email" required>
                     <input type="pass" placeholder="ENTER YOUR PASS" class="form-control mt-3" name="password" required>
                     <input type="text" placeholder="ENTER YOUR CITY" class="form-control mt-3" name="city" required>
                     <input type="number" placeholder="ENTER YOUR age" class="form-control mt-3 mb-3" name="age" required>
<!-- 
                     <input type="radio" class="form input-check" name="gender" value="male">male
                     
                     <input type="radio" class="form input-check" name="gender" value="female">FEMALE -->
                     
                   <button class="btn btn-hover btn-dark  d-flex mt-3">register</button>
                   
                </form>
            </div>
        </div>
    </div>
    


</body>
</html>