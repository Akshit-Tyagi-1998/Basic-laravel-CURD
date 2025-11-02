<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Home Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <div class="container bordere rounded m-5">
    <div class="d-flex justify-content-between aligin-items-center">
      <h2>All Students Data</h2>
      <a style="width: 10rem;" class="btn btn-success btn-lg h-50" href="/adduser">Add</a>
    </div>
    <div>
      <table class="table">
        <thead>
          <th>ID</th>
          <th>Name</th>
          <th>Course</th>
          <th>Age</th>
          <th>Options</th>
        </thead>
        @foreach($data as $d)
        <tbody>
          <td>{{ $d->id}}</td>
          <td>{{ $d->Name}}</td>
          <td>{{ $d->course}}</td>
          <td>{{ $d->age}}</td>
          <td><a class="btn btn-warning btn-sm" href="{{ route('update',['id'=> $d->id]) }}">Update</a>
            <a class="btn btn-danger btn-sm" href="{{ route('deletestudent',['id'=> $d->id]) }}">Delete</a>
          </td>
        </tbody>
        @endforeach
      </table>
    </div>
  </div>
</body>

</html>