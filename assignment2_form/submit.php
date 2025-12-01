<!DOCTYPE html>
<html>
<head>
    <title>Application Submitted</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background-color: #f4f6f8;
            margin: 40px;
        }
        h1 {
            text-align: center;
            color: #2c3e50;
        }
        table {
            margin: auto;
            border-collapse: collapse;
            width: 50%;
            background-color: white;
        }
        td {
            padding: 10px;
            border: 1px solid #555;
        }
        td:first-child {
            font-weight: bold;
            background-color: #eef2f7;
        }
        a {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-weight: bold;
            color: #2c3e50;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <h1>Application Submitted Successfully</h1>

    <table>
        <tr>
            <td>Full Name</td>
            <td><?php echo $_POST["name"]; ?></td>
        </tr>
        <tr>
            <td>Email</td>
            <td><?php echo $_POST["email"]; ?></td>
        </tr>
        <tr>
            <td>Mobile Number</td>
            <td><?php echo $_POST["phone"]; ?></td>
        </tr>
        <tr>
            <td>Gender</td>
            <td><?php echo $_POST["gender"]; ?></td>
        </tr>
        <tr>
            <td>Course</td>
            <td><?php echo $_POST["course"]; ?></td>
        </tr>
        <tr>
            <td>Address</td>
            <td><?php echo $_POST["address"]; ?></td>
        </tr>
    </table>

    <a href="form.html">Go Back to Form</a>

</body>
</html>
