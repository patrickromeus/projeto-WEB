<!-- resources/views/cartas/index.blade.php -->

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cartas Pokémon</title>

    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f4f4f4;
            margin: 0;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h1 {
            text-align: center;
            color: #333;
        }

        .btn {
            display: inline-block;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            margin-bottom: 20px;
        }

        .btn:hover {
            background: #0056b3;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table th {
            background: #222;
            color: white;
            padding: 12px;
        }

        table td {
            padding: 10px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        table tr:hover {
            background: #f1f1f1;
        }

        img {
            border-radius: 8px;
        }

        .editar {
            color: green;
            text-decoration: none;
            font-size: 20px;
        }

        .excluir {
            color: red;
            text-decoration: none;
            font-size: 20px;
        }
    </style>
</head>

<body>

    <div class="container">

        <h1>📘 Aqui está a lista de Cartas</h1>

        <a class="btn" href="{{ route('cartas.inserir') }}"> ➕ Adicionar Carta </a>

        <table>

            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Tipo</th>
                <th>Foto</th>
                <th>Número</th>
                <th>Editar</th>
                <th>Excluir</th>
            </tr>
            @foreach($cartas as $carta)

            <tr>

                <td>{{ $carta->id }}</td>

                <td>{{ $carta->nome }}</td>

                <td>{{ $carta->tipo }}</td>

                <td>

                    @if($carta->foto)

                    <img src="{{ asset('storage/' . $carta->foto) }}"
                        width="80">

                    @endif

                </td>

                <td>{{ $carta->numero }}</td>

                <td>
                    <a class="editar"
                        href="{{ route('cartas.editar', $carta->id) }}">
                        ✏️
                    </a>
                </td>

                <td>
                    <a class="excluir"
                        href="{{ route('cartas.excluir', $carta->id) }}">
                        🗑️
                    </a>
                </td>

            </tr>

            @endforeach

        </table>

    </div>

</body>

</html>