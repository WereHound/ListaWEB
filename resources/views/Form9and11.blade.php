<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form9and11">
        @CSRF
        <div class="mb-3">
            <label for="V1" class="form-label">Calcular do Circulo</label>
            <select id="V1" name="value1" class="form-select" required="">
                <option value="area">área</option>
                <option value="perimetro">perímetro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="V2" class="form-label">Raio</label>
            <input type="number" id="V2" name="value2" class="form-control" required="">
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>

</body>