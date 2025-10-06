<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form15">
        @CSRF
        <div class="mb-3">
            <label for="V1" class="form-label">peso (em kg)</label>
            <input type="number" id="V1" name="value1" class="form-control" required="">
        </div>

        <div class="mb-3">
            <label for="V2" class="form-label">altura (em metros)</label>
            <input type="number" id="V2" name="value2" class="form-control" required="">
        </div>

        <button type="submit" class="btn btn-primary">Calcular IMC</button>
    </form>

</body>