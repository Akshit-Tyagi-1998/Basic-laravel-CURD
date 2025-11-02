<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Adduser Page</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>

<body>
  <div class="container">
    <div class="row">
      <div class="col-4">
        <h3>Add new User.</h3>
        <form action="/adddata" method="POST">
          @csrf
          <input class="form-control my-2" name="username" type='text' placeholder="Name">
          <input class="form-control my-2" name="usercourse" type='text' placeholder="Course">
          <input class="form-control my-2" name="userage" type='number' placeholder="Age">
          <button class="btn btn-sm btn-primary">submit</button>
        </form>
      </div>
    </div>
  </div>
</body>

</html>