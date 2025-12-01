<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>
<div class="container mt-5">
    <div class="card p-4 shadow">
        <h3 class="mb-4">Employee Dashboard</h3>

        <!-- Search -->
        <input type="text" id="searchInput" class="form-control mb-3" placeholder="Search employee by name...">

        <!-- Employee Table -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped" id="employeeTable">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Designation</th>
                        <th>Salary</th>
                        <th>Created At</th>
                    </tr>
                </thead>
                <tbody id="tableBody">
                    @include('employee_table', ['employees' => $employees])
                </tbody>

            </table>

            <div id="pagination">
                {{ $employees->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
$(document).ready(function(){

    // CSRF token for AJAX
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Search employees
    $('#searchInput').on('keyup', function(){
        fetch_data(1, $(this).val());
    });

    // Pagination click
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        var page = $(this).attr('href').split('page=')[1];
        var search = $('#searchInput').val();
        fetch_data(page, search);
    });

    function fetch_data(page, search){
        $.ajax({
            url:"{{ url('/') }}?page="+page+"&search="+search,
            type:"GET",
            dataType:"json",
            success:function(data){
                $('#tableBody').html(data.data);
                $('#pagination').html(data.pagination);
            },
            error:function(){
                alert('Something went wrong!');
            }
        });
    }

});
</script>
</body>
</html>
