(function () {
    if (!localStorage.getItem('token')) {
        window.location.href = '/login';
    }

    $('#dashboardLink').on('click', function () {
        $('#employeeSection').hide();
        $('#dashboardLink').addClass('active');
        $('#employeeListLink').removeClass('active');
        $('#content h1').text('Dashboard');
        $('#content p').show();
    });

    $('#employeeListLink').on('click', function () {
        $('#employeeSection').show();
        $('#dashboardLink').removeClass('active');
        $('#employeeListLink').addClass('active');
        $('#content h1').text('Employee Details');
        $('#content p').hide();
        currentPage = 1;
        fetchEmployees();
    });

    $('#logoutBtn').on('click', function () {
        $.ajax({
            url: '/api/user/logout',
            type: 'POST',
            headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
            success: function () {
                localStorage.removeItem('token');
                window.location.href = '/login';
            },
            error: function () {
                localStorage.removeItem('token');
                window.location.href = '/login';
            }
        });
    });

    $('#viewProfileBtn').on('click', function () {
        const profileModal = new bootstrap.Modal(document.getElementById('profileModal'));
        profileModal.show();
        $('#profileModalBody').text('Loading...');

        $.ajax({
            url: '/api/user/profile',
            headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
            success: function (data) {
                const html = `
                    <p><strong>ID:</strong> ${data.id}</p>
                    <p><strong>Username:</strong> ${data.username}</p>
                    <p><strong>Email:</strong> ${data.email}</p>
                `;
                $('#profileModalBody').html(html);
            },
            error: function () {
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
            headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
            success: function (res) {
                employees = res.employees || [];
                filteredEmployees = employees;
                renderTable();
            },
            error: function () {
                alert('Unauthorized. Please login again.');
                localStorage.removeItem('token');
                window.location.href = '/login';
            }
        });
    }

    function renderTable() {
        const tbody = $('#employeeTable tbody');
        tbody.empty();

        const start = (currentPage - 1) * pageSize;
        const paginated = filteredEmployees.slice(start, start + pageSize);

        if (paginated.length === 0) {
            tbody.append('<tr><td colspan="4" class="text-center">No employees found.</td></tr>');
            return;
        }

        paginated.forEach(emp => {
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

    $('#searchInput').on('input', function () {
        const term = $(this).val().toLowerCase();
        filteredEmployees = employees.filter(emp =>
            emp.employee_name.toLowerCase().includes(term) ||
            emp.department.toLowerCase().includes(term)
        );
        currentPage = 1;
        renderTable();
    });

    $('#prevPageBtn').on('click', function () {
        if (currentPage > 1) {
            currentPage--;
            renderTable();
        }
    });

    $('#nextPageBtn').on('click', function () {
        if (currentPage * pageSize < filteredEmployees.length) {
            currentPage++;
            renderTable();
        }
    });

    window.deleteEmployee = function (id) {
        if (!confirm('Are you sure?')) return;

        $.ajax({
            url: '/api/employees/' + id,
            type: 'DELETE',
            headers: { Authorization: 'Bearer ' + localStorage.getItem('token') },
            success: function () {
                employees = employees.filter(emp => emp.id !== id);
                filteredEmployees = filteredEmployees.filter(emp => emp.id !== id);
                renderTable();
            },
            error: function () {
                alert('Failed to delete employee.');
            }
        });
    };

    $('#dashboardLink').trigger('click');

})();
