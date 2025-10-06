<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form8and10">
        @CSRF
        <div class="mb-3">
            <label for="V1" class="form-label">Calcular do Retangulo</label>
            <select id="V1" name="value1" class="form-select" required="">
                <option value="area">área</option>
                <option value="perimetro">perímetro</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="V2" class="form-label">Largura</label>
            <input type="number" id="V2" name="value2" class="form-control" required="">
        </div>

        <div class="mb-3">
            <label for="V3" class="form-label">Altura</label>
            <input type="number" id="V3" name="value3" class="form-control" required="">
        </div>

        <button type="submit" class="btn btn-primary">Enviar</button>
    </form>

</body>