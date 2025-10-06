<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Template</title>
</head>

<body>

    <form method="post" action="/Form1to4and12">
        @CSRF
        <div class="mb-3">
            <label for="V1" class="form-label">Valor 1</label>
            <input type="number" id="V1" name="value1" class="form-control" required="">
        </div>

        <div class="mb-3">
            <select id="V3" name="value3" class="form-select" required="">
                <option value="Somar">Somado</option>
                <option value="Subtrair">Subtraido</option>
                <option value="Multiplicar">Multiplicado</option>
                <option value="Dividir">Dividido</option>
                <option value="Elevar">Elevado</option>
            </select>
            <label for="V3" class="form-label">A/Por</label>
        </div>

        <div class="mb-3">
            <label for="V2" class="form-label">Valor 2</label>
            <input type="number" id="V2" name="value2" class="form-control" required="">
        </div>



        <button type="submit" class="btn btn-primary">Calcular</button>
    </form>

</body>