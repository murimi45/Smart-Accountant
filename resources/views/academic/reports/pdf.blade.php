<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Report card</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1f2937; }
        @include('academic.reports._styles')
    </style>
</head>
<body>
    @foreach($documents as $document)
        @include('academic.reports._document')
    @endforeach
</body>
</html>
