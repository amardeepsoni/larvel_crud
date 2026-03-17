<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        h1 {
            font-weight: 10px;
            color: red;
            text-transform: uppercase;
        }
    </style>
</head>

<body>
    <div class="container">

        <h1>Hello</h1>
        <p>This is crud operation</p>

        <p>
            @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif
        </p>

        <h2>Employee Form</h2>

        <form action="{{url(config('app.crud'))}}" method="post">
            <div class="row g-3">

               
                    <input type="hidden" name="_token" value="{{ csrf_token() }}" />
        
         
                    <input type="hidden" name="id" value="{{$emp_id}}">
          
                <div class="col-sm-12 col-lg-4  ">
                    <input type="text" class="form-control" name="name" placeholder="Name*" value="{{@$emp_edit_data->name}}" required>
                </div>
                <div class="col-sm-12 col-lg-4  ">
                    <input type="text" class="form-control" name="salary" placeholder="Salary*" value="{{@$emp_edit_data->salary}}" required>
                </div>
                <div class="col-sm-12 col-lg-4  ">
                    <input type="text" class="form-control" name="dep" placeholder="Department*" value="{{@$emp_edit_data->departement}}" required>
                </div>
                <div class="col-sm-12 col-lg-4  ">
                    <input type="text" class="form-control" name="des" placeholder="Designation*" value="{{@$emp_edit_data->designation}}" required>
                </div>
                <div class="col-sm-12 col-lg-4  ">
                    <input type="text" class="form-control" name="loc" placeholder="Location*" value="{{@$emp_edit_data->location}}" required>
                </div>
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Add</button>
                </div>


            </div>

        </form>

        <h2>Employee List</h2>
        <table class="table responsive">
            <tr>
                <th>Name</th>
                <th>Salary</th>
                <th>Department</th>
                <th>Designation</th>
                <th>Location</th>
                <th>Action</th>
            </tr>
            @foreach($emp_data as $emp)
            <tr>
                <td>{{$emp->name}}</td>
                <td>{{$emp->salary}}</td>
                <td>{{$emp->departement}}</td>
                <td>{{$emp->designation}}</td>
                <td>{{$emp->location}}</td>
                <td><a href="{{url(config('app.crud').'?type=edit&dID='.$emp->id)}}">Edit</a> <a href="{{url(config('app.crud').'?type=delete&dID='.$emp->id)}}">Delete</a></td>
            </tr>
            @endforeach
        </table>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</html>