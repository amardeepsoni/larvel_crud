<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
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
        <div>
            <form action="{{url('/')}}" method="post">
                <div class="form-group">
                    <input type="hidden" class="form-control" name="_token" value="{{ csrf_token() }}" />
                </div>
                <div class="form-group">
                    <input type="hidden" class="form-control" name="id" value="{{$emp_id}}">
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="name" placeholder="Name*" value="{{@$emp_edit_data->name}}" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="salary" placeholder="Salary*" value="{{@$emp_edit_data->salary}}" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="dep" placeholder="Department*" value="{{@$emp_edit_data->departement}}" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="des" placeholder="Designation*" value="{{@$emp_edit_data->designation}}" required>
                </div>
                <div class="form-group">
                    <input type="text" class="form-control" name="loc" placeholder="Location*" value="{{@$emp_edit_data->location}}" required>
                </div>

                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        
        </div>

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
                <td><a href="{{url('/?type=edit&dID='.$emp->id)}}">Edit</a> <a href="{{url('/?type=delete&dID='.$emp->id)}}">Delete</a></td>
            </tr>
            @endforeach
        </table>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>

</html>