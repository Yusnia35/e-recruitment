<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Application Report</title>
    <style>
        body { font-family: sans-serif; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .details { width: 100%; border-collapse: collapse; }
        .details th, .details td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        .details th { background-color: #f4f4f4; width: 30%; }
    </style>
</head>
<body>
    <div class="header">
        <h2>Application Report</h2>
        <p>E-Recruitment System</p>
    </div>
    
    <table class="details">
        <tr>
            <th>Job Title</th>
            <td><?= $application['job_title'] ?></td>
        </tr>
        <tr>
            <th>Applicant Name</th>
            <td><?= $application['full_name'] ?></td>
        </tr>
        <tr>
            <th>Email</th>
            <td><?= $application['email'] ?></td>
        </tr>
        <tr>
            <th>Phone</th>
            <td><?= $application['phone'] ?></td>
        </tr>
        <tr>
            <th>Address</th>
            <td><?= $application['address'] ?></td>
        </tr>
        <tr>
            <th>Status</th>
            <td><?= ucfirst($application['status']) ?></td>
        </tr>
        <tr>
            <th>Applied At</th>
            <td><?= date('d-m-Y H:i:s', strtotime($application['applied_at'])) ?></td>
        </tr>
    </table>
</body>
</html>
