<html>

<head>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/css/bootstrap.min.css" integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
          crossorigin="anonymous">
    <style>
        @page {
            @bottom-right {
                content: counter(page) " of " counter(pages);
            }
        }
    </style>
    <script type="text/javascript">
        window.print();
        setTimeout(() => {
            history.back();
        }, 500);
    </script>
</head>

<body>
<div class="container" style="page-break-before: always;">
    <div class="row">
        <div class="col-12">
            <h4 class="text-center">Document Project Archives</h4>
            <h4 class="text-center">{{$course->code}} Department</h4>
        </div>
    </div>

    <table class="table table-bordered table-condensed text-center">
        <thead>
        <tr>
            <th class="text-center">Title</th>
            <th class="text-center">School Year</th>
            <th class="text-center">Authors</th>

        </tr>
        </thead>
        <tbody>
        @foreach($archives as $archive)
        <tr>
            <td> {{$archive->getTitle()}}</td>
            <td> {{$archive->getSchoolYear()}}</td>
            <td> {{$archive->getAuthors()}}</td>
        </tr>
        @endforeach
        </tbody>
    </table>



</div>
</body>

</html>
