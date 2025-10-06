<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form19">
        @CSRF
        <div class="mb-3">
            <label for="V1" class="form-label">dias</label>
            <input type="float" id="V1" name="value1" class="form-control" required="">
        </div>

        <button type="submit" class="btn btn-primary">Converter para horas, minutos e segundos</button>
    </form>

</body>