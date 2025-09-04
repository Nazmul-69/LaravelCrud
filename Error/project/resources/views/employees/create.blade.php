<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Employee - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">Add New Employee</h4>
                    </div>
                    <div class="card-body">
                        <form id="createForm">
                            <div class="mb-3">
                                <label>Employee Name</label>
                                <input type="text" name="employee_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Department</label>
                                <input type="text" name="department" class="form-control" required>
                            </div>
                            <button type="submit" class="btn btn-primary w-100">Add Employee</button>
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

        $('#createForm').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: '/api/employees',
                type: 'POST',
                contentType: 'application/json',
                headers: {
                    Authorization: 'Bearer ' + localStorage.getItem('token')
                },
                data: JSON.stringify({
                    employee_name: $('input[name="employee_name"]').val(),
                    department: $('input[name="department"]').val()
                }),
                success: function() {
                    alert('Employee added successfully.');
                    window.location.href = '/employees';
                },
                error: function(xhr) {
                    alert('Failed to add employee. Please try again.');
                }
            });
        });
    </script>
</body>
</html>
