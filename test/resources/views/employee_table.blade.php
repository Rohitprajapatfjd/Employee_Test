@foreach($employees as $index => $employee)
<tr>
    <td>{{ $employees->firstItem() + $index }}</td>
    <td>{{ $employee->name }}</td>
    <td>{{ $employee->email }}</td>
    <td>{{ $employee->phone }}</td>
    <td>{{ $employee->designation }}</td>
    <td>{{ $employee->salary }}</td>
    <td>{{ $employee->created_at->format('d-m-Y') }}</td>
</tr>
@endforeach
