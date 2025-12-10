<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Confirmation</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            color: #333;
        }
        .email-container {
            max-width: 600px;
            margin: 20px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #007bff;
            color: #ffffff;
            text-align: center;
            padding: 20px;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .email-body {
            padding: 20px;
            line-height: 1.6;
            color: #555;
        }
        .email-body p {
            margin-bottom: 20px;
        }
        .email-body table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .email-body table th,
        .email-body table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: left;
        }
        .email-body table th {
            background-color: #f4f4f4;
            font-weight: bold;
        }
        .email-footer {
            background-color: #f1f1f1;
            text-align: center;
            padding: 10px;
            font-size: 14px;
            color: #666;
        }
        .button {
            display: inline-block;
            background-color: #28a745;
            color: #ffffff;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            margin-top: 20px;
            font-size: 16px;
        }
        .button:hover {
            background-color: #218838;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <!-- Header -->
        <div class="email-header">
            <h1>Booking Confirmation</h1>
        </div>

        <!-- Body -->
        
            <table>
                <tr>
                    <th>Resource Name</th>
                    <td>{{ $booking->resource->name }}</td>
                </tr>
                <tr>
                    <th>Category</th>
                    <td>{{ $booking->resource->category->categoryname }}</td>
                </tr>
                <tr>
                    <th>Required Date</th>
                    <td>{{ $booking->requireddate }}</td>
                </tr>
                <tr>
                    <th>Session</th>
                    <td>{{ $booking->session }}</td>
                </tr>
                <tr>
                    <th>Remark</th>
                    <td>{{ $booking->remark }}</td>
                </tr>
            </table>
            <p>If you have any questions or need further assistance, please feel free to contact us.</p>
            <a href="mailto:support@example.com" class="button">Contact Support</a>
        </div>

        <!-- Footer -->
        <div class="email-footer">
            <p>&copy; {{ date('Y') }} Your Organization. All rights reserved.</p>
            <p><a href="https://www.yourwebsite.com">Visit our website</a></p>
        </div>
    </div>
</body>
</html>
