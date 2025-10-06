<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form13to14">
        @CSRF
        <div class="mb-3">
            <select id="V1" name="value1" class="form-select" required="">
                <option value="1">metros para centímetros</option>
                <option value="2">quilômetros para milhas</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="V2" class="form-label">Valor 2</label>
            <input type="number" id="V2" name="value2" class="form-control" required="">
        </div>

        <button type="submit" class="btn btn-primary">Calcular</button>
    </form>

</body>