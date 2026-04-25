<!DOCTYPE html>
<html>
<head>
    <title>Bootstrap Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
    <h2 class="mb-4 text-center">fetch Table</h2>

    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>PASSWORD</th>
                <th>CITY</th>
                <th>AGE</th>
                <th>EDIT</th>
                <th>DELETE</th>
            </tr>
             @foreach($student as $value)
             <tr>
                <td>{{ $value->id}}</td>
                  <td>{{ $value->name}}</td>
                    <td>{{ $value->email}}</td>
                      <td>{{ $value->pass}}</td>
                        <td>{{ $value->city}}</td>
                          <td>{{ $value->age}}</td>
                          <td><a href="" class="btn btn-success">edit</a></td>
                          <td><a href="" class="btn btn-danger">delete</a></td>
             </tr>




             @endforeach

        </thead>
        </tbody>
    </table>
</div>

</body>
</html>