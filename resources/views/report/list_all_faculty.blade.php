<html>
<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.5.2/css/all.min.css">
    <style type="text/css" media="print">
        @page {
            size: auto;
            margin: 25px 0 25px 0;
        }
    </style>
    <style type="text/css" media="all">
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 20px;
            border-bottom: 1px solid #000;
            margin-bottom: 20px;
            position: relative;
        }
        .logo {
            max-width: 100px;
            margin-left: 150px;
        }
        .address {
            text-align: center;
            width: 100%;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            top: 20px;
        }

        table {
            border-collapse: collapse;
            font-size: 12px;
        }

        table, th, td {
            border: 1px solid grey;
        }

        th, td {
            text-align: center;
            vertical-align: middle;
        }

        p {
            font-weight: bold;
            margin-left: 20px;
            line-height: 2px;
        }

        table {
            width: 94%;
            margin-left: 3%;
            margin-right: 3%;
        }

        div.bs-table-print {
            text-align: center;
        }
    </style>
    <title>Print</title>
</head>

<body>
<div class="header">
    <div class="logo">
        <img width="80px" src="{{asset('img/unor.png')}}" alt="Company Logo">
    </div>
    <div class="address">
        <p>University of Negros Occidental – Recoletos</p>
        <p>#51 Lizares St, Bacolod City </p>
        <p>Negros Occidental, Philippines</p>
        <p>Phone: (123) 456-7890</p>
    </div>
</div>

<p>List of all Faculty</p>
<div class="bs-table-print">
    <table dir="ltr">
        <thead>
        <tr>
            <th>ID Number</th>
            <th>Complete Name</th>
            <th>Academic Program</th>
            <th>Department</th>
        </tr>
        </thead>
        <tbody>
        @foreach($faculties as $faculty)
            <tr>
                <td>{{$faculty->getIdNumber()}}</td>
                <td>{{$faculty->getCompleteName()}}</td>
                <td>{{$faculty->getDegree()}}</td>
                <td>{{$faculty->getDepartmentCode()}}</td>
            </tr>
        @endforeach


        </tbody>
    </table>
</div>


</body>

<script>
    window.print();
    window.onafterprint = back;

    function back() {
        window.history.back();
    }
</script>
</html>
