@extends('layouts.AdminMaster')
@section('content')

<!DOCTYPE html>
<html>
<head>
    <title>DateWise Booking Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #4a90e2;
        }

        /* Form styling */
        form {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin: 20px auto;
            padding: 10px;
        }

        input[type="date"] {
            padding: 8px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #fff;
        }

        button {
            padding: 10px 15px;
            background-color: #4a90e2;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #357abd;
        }

        /* Table styling */
        table {
            width: 90%;
            margin: 20px auto;
            border-collapse: collapse;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            background-color: #fff;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border: 1px solid #ddd;
        }

        th {
            background-color: #4a90e2;
            color: #fff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        /* Download link styling */
        .download-link {
            display: block;
            text-align: center;
            margin: 20px auto;
            padding: 10px 15px;
            width: 200px;
            font-size: 16px;
            background-color: #4a90e2;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s;
        }

        .download-link:hover {
            background-color: #357abd;
        }
    </style>
</head>
<body>
    <h1> Request For Resource Date From {{ $from_date }} to {{ $to_date }}</h1>

    <form method="get" action="{{ route('datewisereport') }}">
        <input type="date" id="from_date" name="from_date" value="{{ old('from_date', $from_date) }}" required>
        <input type="date" id="to_date" name="to_date" value="{{ old('to_date', $to_date) }}" required class="form-control" disabled>
        <button type="submit">Filter</button>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const fromDate = document.getElementById('from_date');
            const toDate = document.getElementById('to_date');

            // Set the max date for to_date to today when the page is loaded
            const today = new Date().toISOString().split('T')[0]; // Get today's date in YYYY-MM-DD format
            toDate.setAttribute('max', today);

            // Enable "to_date" when "from_date" is selected
            fromDate.addEventListener('change', function() {
                toDate.disabled = false;
                // Set the minimum value for the "to_date" to be the "from_date"
                toDate.setAttribute('min', fromDate.value);
            });
        });
    </script>

    @if (!empty($from_date) && !empty($to_date))
        @if ($resources->isNotEmpty())
            <table>
                <thead>
                    <tr>
                        <th>Customer Name</th>
                        <th>Resource Name</th>
                        <th>Session</th>
                        <th>Required Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($resources as $resource)
                        <tr>
                            <td>{{ $resource->customer->name }}</td>
                            <td>{{ $resource->resource->name }}</td>
                            <td>{{ $resource->session }}</td>
                            <td>{{ $resource->requireddate }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <p style="text-align: center;">No requests found for the selected dates.</p>
        @endif
    @endif

</body>
</html>

@endsection
