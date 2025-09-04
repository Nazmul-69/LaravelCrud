<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        body {
            min-height: 100vh;
            display: flex;
            background-color: #f4f6f8;
        }
        #sidebar {
            width: 250px;
            background-color: #343a40;
            color: white;
            display: flex;
            flex-direction: column;
            height: 100vh;
            position: fixed;
        }
        #sidebar .sidebar-header {
            padding: 1rem;
            font-size: 1.5rem;
            text-align: center;
            border-bottom: 1px solid #495057;
        }
        #sidebar .nav-link {
            color: #adb5bd;
            padding: 1rem 1.5rem;
            border-bottom: 1px solid #495057;
            cursor: pointer;
        }
        #sidebar .nav-link.active,
        #sidebar .nav-link:hover {
            background-color: #495057;
            color: white;
        }
        #content {
            margin-left: 250px;
            padding: 2rem;
            width: 100%;
            position: relative;
        }
        #topBar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 1rem;
        }
        #viewProfileBtn {
            cursor: pointer;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-header">Admin Panel</div>
        <a class="nav-link active" id="dashboardLink">Dashboard</a>
        <a class="nav-link" id="employeeListLink">Employee Details</a>
        <a class="nav-link" id="logoutBtn">Logout</a>
    </nav>

    <!-- Main Content -->
    <div id="content">
        <!-- Top Bar -->
        <div id="topBar">
            <button class="btn btn-primary" id="viewProfileBtn">View Profile</button>
        </div>

        <!-- Dashboard Title -->
        <h1>Dashboard</h1>
        <p>Welcome to your admin dashboard.</p>

        <!-- Dashboard Stats Cards -->
        <div id="dashboardStats" class="row row-cols-1 row-cols-md-2 g-4 mb-4">
            <!-- Total Employees -->
            <div class="col">
                <div class="card text-white bg-primary text-center shadow" style="font-size: 1.5rem;">
                    <div class="card-body py-5">
                        <div><strong>Total Employees</strong></div>
                        <div id="employeeCount" class="display-4 mt-2">Loading...</div>
                    </div>
                </div>
            </div>

            <!-- Total Departments -->
            <div class="col">
                <div class="card text-white bg-success text-center shadow" style="font-size: 1.5rem;">
                    <div class="card-body py-5">
                        <div><strong>Total Departments</strong></div>
                        <div id="departmentCount" class="display-4 mt-2">Loading...</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Employee Section -->
        <div id="employeeSection" style="display:none;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <input type="text" id="searchInput" placeholder="Search employees..." class="form-control w-25" />
                <a href="/employees/create" class="btn btn-success">Add Employee</a>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-striped" id="employeeTable">
                    <thead class="table-dark">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Department</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>

            <div class="d-flex justify-content-between">
                <button class="btn btn-secondary" id="prevPageBtn">Previous</button>
                <button class="btn btn-secondary" id="nextPageBtn">Next</button>
            </div>
        </div>
    </div>

    <!-- Profile Modal -->
    <div class="modal fade" id="profileModal" tabindex="-1" aria-labelledby="profileModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Your Profile</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="profileModalBody">Loading...</div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Dashboard Script -->
    <script>
        (function(){
            if (!localStorage.getItem('token')) {
                window.location.href = '/login';
            }

            $('#dashboardLink').on('click', function() {
                $('#employeeSection').hide();
                $('#dashboardLink').addClass('active');
                $('#employeeListLink').removeClass('active');
                $('#content h1').text('Dashboard');
                $('#content p').show();
                $('#dashboardStats').show();
            });

            $('#employeeListLink').on('click', function() {
                $('#employeeSection').show();
                $('#dashboardLink').removeClass('active');
                $('#employeeListLink').addClass('active');
                $('#content h1').text('Employee Details');
                $('#content p').hide();
                $('#dashboardStats').hide();
                currentPage = 1;
                fetchEmployees();
            });

            $('#logoutBtn').on('click', function() {
                $.ajax({
                    url: '/api/user/logout',
                    type: 'POST',
                    headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
                    success: function() {
                        localStorage.removeItem('token');
                        window.location.href = '/login';
                    },
                    error: function() {
                        localStorage.removeItem('token');
                        window.location.href = '/login';
                    }
                });
            });

            $('#viewProfileBtn').on('click', function() {
                const profileModal = new bootstrap.Modal(document.getElementById('profileModal'));
                profileModal.show();

                $('#profileModalBody').text('Loading...');
                $.ajax({
                    url: '/api/user/profile',
                    headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
                    success: function(data) {
                        const html = `
                            <p><strong>Username:</strong> ${data.username}</p>
                            <p><strong>Email:</strong> ${data.email}</p>
                            <p><strong>Id:</strong> ${data.id}</p>
                        `;
                        $('#profileModalBody').html(html);
                    },
                    error: function() {
                        $('#profileModalBody').text('Failed to load profile information.');
                    }
                });
            });

            let employees = [];
            let filteredEmployees = [];
            let currentPage = 1;
            const pageSize = 5;

            function fetchEmployees() {
                $.ajax({
                    url: '/api/employees',
                    type: 'GET',
                    headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
                    success: function(res) {
                        employees = res.employees || [];
                        filteredEmployees = employees;
                        renderTable();
                        updateDashboardStats();
                    },
                    error: function() {
                        alert('Unauthorized. Please login again.');
                        localStorage.removeItem('token');
                        window.location.href = '/login';
                    }
                });
            }

            function updateDashboardStats() {
                $('#employeeCount').text(employees.length);
                const uniqueDepartments = new Set(employees.map(emp => emp.department));
                $('#departmentCount').text(uniqueDepartments.size);
            }

            function renderTable() {
                const tbody = $('#employeeTable tbody');
                tbody.empty();

                const start = (currentPage - 1) * pageSize;
                const paginatedEmployees = filteredEmployees.slice(start, start + pageSize);

                if (paginatedEmployees.length === 0) {
                    tbody.append('<tr><td colspan="4" class="text-center">No employees found.</td></tr>');
                    return;
                }

                paginatedEmployees.forEach(emp => {
                    tbody.append(`
                        <tr>
                            <td>${emp.id}</td>
                            <td>${emp.employee_name}</td>
                            <td>${emp.department}</td>
                            <td>
                                <a href="/employees/edit/${emp.id}" class="btn btn-sm btn-warning me-2">Edit</a>
                                <button class="btn btn-sm btn-danger" onclick="deleteEmployee(${emp.id})">Delete</button>
                            </td>
                        </tr>
                    `);
                });
            }

            $('#searchInput').on('input', function() {
                const term = $(this).val().toLowerCase();
                filteredEmployees = employees.filter(emp =>
                    emp.employee_name.toLowerCase().includes(term) ||
                    emp.department.toLowerCase().includes(term)
                );
                currentPage = 1;
                renderTable();
            });

            $('#prevPageBtn').on('click', function() {
                if (currentPage > 1) {
                    currentPage--;
                    renderTable();
                }
            });

            $('#nextPageBtn').on('click', function() {
                if (currentPage * pageSize < filteredEmployees.length) {
                    currentPage++;
                    renderTable();
                }
            });

            function deleteEmployee(id) {
                if (!confirm('Are you sure you want to delete this employee?')) return;

                $.ajax({
                    url: '/api/employees/' + id,
                    type: 'DELETE',
                    headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
                    success: function() {
                        employees = employees.filter(emp => emp.id !== id);
                        filteredEmployees = filteredEmployees.filter(emp => emp.id !== id);
                        renderTable();
                        updateDashboardStats();
                    },
                    error: function() {
                        alert('Failed to delete employee.');
                    }
                });
            }

            window.deleteEmployee = deleteEmployee;

            // Initial dashboard view
            $('#dashboardLink').trigger('click');
        })();
    </script>
</body>
</html>
