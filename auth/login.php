<!DOCTYPE html>
<html>
<head>

<title>Login Inventaris</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet"
href="../assets/css/style.css">

</head>

<body class="login-page">

<div class="login-card">

<h2 class="title">
Sistem Inventaris Barang
</h2>


<form action="cek_login.php" method="POST">

<div class="mb-3">

<label>
Username
</label>

<input
type="text"
name="username"
class="form-control"
required>

</div>

<div class="mb-3">

<label>
Password
</label>

<input
type="password"
name="password"
class="form-control"
required>

</div>

<button
type="submit"
class="btn btn-primary">

Login

</button>

</form>

</div>

</body>
</html>