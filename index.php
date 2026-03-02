<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laboratory Exam</title>

    <link href= https://getbootstrap.com/docs/5.3/forms/floating-labels/#textareas>
</head>
<body>
<div class="container">
    <h1>Register</h1>
    <form action="login.html">
        <div class="form-group">
            <label for="fullname">Full Name</label>
            <input type="text" id="fullname" required>
        </div>
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" required>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" required>
        </div>
        <div class="form-group">
            <label for="confirm-password">Confirm Password</label>
            <input type="password" id="confirm-password" required>
        </div>
        <button type="submit" class="login-btn">Register</button>
    </form>

    <p class="footer-text">
        Already have an account? <a href="login.html" class="nav-link">Login here</a>
    </p>
</div>

<div class="container">
    <h1>Login</h1>
    <form action="dashboard.html">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" required>
        </div>
        <button type="submit" class="login-btn">Login</button>
    </form>

    <p class="footer-text">
        Don't have an account? <a href="register.html" class="nav-link">Register here</a>
    </p>
</div>

<title>Dashboard</title>
<div class="container">
    <h1>Dashboard</h1>
    <p class="welcome-msg">Welcome to your dashboard!</p>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Course</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>1</td>
                <td>Ervie Nazareno</td>
                <td>e.nazareno553857@umindanao.edu.ph</td>
                <td>BSIT</td>
            </tr>
            <tr>
                <td>2</td>
                <td>Helena Montoya</td>
                <td>h.montoya552387@umindanao.edu.ph</td>
                <td>BSCS</td>
            </tr>
            <tr>
                <td>3</td>
                <td>Maricar Sampano</td>
                <td>m.sampano@umindanao.edu.ph</td>
                <td>BSIS</td>
            </tr>
        </tbody>
    </table>

    <a href="login.html" class="logout-link">Logout</a>
</div>
</body>
</html>