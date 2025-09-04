<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Employee - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-warning text-dark">
                        <h4 class="mb-0">Edit Employee</h4>
                    </div>
                    <div class="card-body">
                        <form id="editForm">
                            <div class="mb-3">
                                <label>Employee Name</label>
                                <input type="text" name="employee_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Department</label>
                                <input type="text" name="department" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-warning w-100">Update Employee</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <a href="/employees" class="btn btn-link">← Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        if (!localStorage.getItem('token')) {
            window.location.href = '/login';
        }

        const id = window.location.pathname.split('/').pop();

        function loadEmployee() {
            $.ajax({
                url: '/api/employees/' + id,
                type: 'GET',
                headers: {
                    Authorization: 'Bearer ' + localStorage.getItem('token')
                },
                success: function(response) {
                    const emp = response.employee;
                    $('input[name="employee_name"]').val(emp.employee_name);
                    $('input[name="department"]').val(emp.department);
                },
                error: function() {
                    alert('Employee not found or unauthorized.');
                    window.location.href = '/employees';
                }
            });
        }

        $('#editForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: '/api/employees/' + id,
                type: 'PUT',
                contentType: 'application/json',
                headers: {
                    Authorization: 'Bearer ' + localStorage.getItem('token')
                },
                data: JSON.stringify({
                    employee_name: $('input[name="employee_name"]').val(),
                    department: $('input[name="department"]').val()
                }),
                success: function() {
                    alert('Employee updated successfully.');
                    window.location.href = '/employees';
                },
                error: function() {
                    alert('Update failed.');
                }
            });
        });

        loadEmployee();
    </script>
</body>
</html>
