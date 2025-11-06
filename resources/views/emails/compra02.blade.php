<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Confirmação de Pedido</title>
<style>
    body {
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 0;
    }
    .container {
        max-width: 600px;
        margin: 0;
        padding: 0;
        padding: 30px;
        margin-left: 10px;
      /* border: 1px solid black; */
    }
    h1 {
        color: #333;
    }
    h2 {
        color: #555;
    }
    table {
       
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 20px;
    }
    th, td {
        border: 1px solid #ddd;
        padding: 8px;
        text-align: left;
    }
    th {
        background-color: #f2f2f2;
    }


</style>
</head>
<body>
    <div class="container">
    <h1>Confirmação de Pedido</h1>

    <div style="display: flex; flex-wrap: wrap;">

        <div style="flex: 1 1 48%; text-align: left; margin-right:30px;">
            <h2 style="display: inline-block; margin-right: 2px;">Pedido:</h2>
            <h3 style="display: inline-block;">{{ $pedido->numero }}</h3>
        </div>
        <div style="flex: 1 1 48%; text-align: right;">
            <h2 style="display: inline-block; margin-right: 2px;">Data:</h2>
            <h3 style="display: inline-block;">{{ $pedido->created_at->format('d/m/Y H:i') }}</h3>
        </div>
    </div>
        
    <div style="margin-bottom: 15px;">
        <h2 style="display: inline-block; margin-right: 2px;">Cliente:</h2>
        <h3 style="display: inline-block;">{{ $clienteName }}</h3>
    </div>


    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th>Quantidade</th>
                <th>Preço Unitário</th>
            </tr>
        </thead>
        <tbody>
        @foreach($pedido['itens'] as $k => $v)
            <tr>
                <td>{{ $v['produto']['nome'] }}</td>
                <td>1</td>
                <td>R$ {{ getMoney($v['valor_total']) }}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Valor do Frete</td>
                <td>R$ {{ getMoney($pedido->valor_frete ?? '---') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="row">
        <div class="col text-end">
            <h2>Total do Pedido: R$ {{ getMoney($pedido->valor_total) }}</h2>
        </div>
    </div>
</div>

</body>
</html>