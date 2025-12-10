@extends('Layouts.AdminMaster')
@section('content')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Most Booked Categories</title>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        #myPieChart {
            max-width: 600px;
            max-height: 600px;
            margin: 0 auto;
        }
        .table-container {
            margin: 20px auto;
            width: 80%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            text-align: center;
        }
        table th {
            background-color: #f4f4f4;
        }
    </style>
</head>
<body>
    
    <div>
        <canvas id="myPieChart"></canvas>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const ctx = document.getElementById('myPieChart').getContext('2d');
            
            const labels = @json($data->pluck('category_name'));
            const dataValues = @json($data->pluck('request_count'));

            const backgroundColors = [
                'rgba(255, 99, 132, 0.6)',
                'rgba(54, 162, 235, 0.6)',
                'rgba(255, 206, 86, 0.6)',
                'rgba(75, 192, 192, 0.6)',
                'rgba(153, 102, 255, 0.6)',
                'rgba(255, 159, 64, 0.6)',
                'rgba(100, 255, 218, 0.6)',
                'rgba(255, 204, 204, 0.6)',
                'rgba(204, 204, 255, 0.6)',
                'rgba(255, 255, 153, 0.6)',
            ];

            const data = {
                labels: labels,
                datasets: [{
                    label: 'Booking Count by Category',
                    data: dataValues,
                    backgroundColor: backgroundColors.slice(0, labels.length),
                    borderColor: 'rgba(0, 0, 0, 0.1)',
                    borderWidth: 1
                }]
            };

            const config = {
                type: 'pie',
                data: data,
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        },
                        title: {
                            display: true,
                            text: 'Category-wise Booking Count'
                        },
                        tooltip: {
                            callbacks: {
                                label: function(tooltipItem) {
                                    const dataIndex = tooltipItem.dataIndex;
                                    const total = data.datasets[0].data.reduce((acc, val) => acc + val, 0);
                                    const value = data.datasets[0].data[dataIndex];
                                    const percentage = ((value / total) * 100).toFixed(2);

                                    return `${data.labels[dataIndex]}: ${percentage}% (${value})`;
                                }
                            }
                        }
                    }
                }
            };

            new Chart(ctx, config);
        });
    </script>
</body>
</html>
@endsection
