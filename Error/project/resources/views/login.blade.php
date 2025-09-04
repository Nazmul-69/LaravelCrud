<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <title>Login - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="bg-light">
    <div class="container">
        <div class="row justify-content-center align-items-center vh-100">
            <div class="col-md-5">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white text-center">
                        <h4>Admin Login</h4>
                    </div>
                    <div class="card-body">
                        <form id="loginForm">
                            <div class="mb-3">
                                <label>Email</label>
                                <input type="email" name="email" class="form-control" required />
                            </div>
                            <div class="mb-3">
                                <label>Password</label>
                                <input type="password" name="password" class="form-control" required />
                            </div>
                            <button class="btn btn-dark w-100" type="submit">Login</button>
                        </form>
                    </div>
                    <div class="card-footer text-center">
                        <p>Don't have an account? <a href="/register">Register</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

<script>
    // If token exists, redirect to dashboard
    if (localStorage.getItem('token')) {
        window.location.href = '/employees';
    }

    $('#loginForm').on('submit', function(e) {
        e.preventDefault();

        $.ajax({
            url: '/api/user/login',
            type: 'POST',
            contentType: 'application/json',
            data: JSON.stringify({
                email: $('input[name="email"]').val(),
                password: $('input[name="password"]').val()
            }),
            success: function(res) {
                localStorage.setItem('token', res.access_token);
                window.location.href = '/employees';
            },
            error: function(xhr) {
                alert('Login failed: ' + (xhr.responseJSON?.error || 'Check credentials.'));
            }
        });
    });
</script>
</body>
</html>
