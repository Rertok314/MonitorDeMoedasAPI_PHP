<h1>Dashboard - Monitor de Moedas</h1>

<form action="/logout" method="POST">
    @csrf
    <button type="submit">Sair do sistema</button>
</form>

<hr>

<h3>Consultar Nova Taxa</h3>
<form method="POST" action="/pesquisar">
    @csrf
    <label>De:</label>
    <select name="origem" required>
        <option value="USD">Dólar Americano (USD)</option>
        <option value="EUR">Euro (EUR)</option>
        <option value="BRL">Real Brasileiro (BRL)</option>
        <option value="GBP">Libra Esterlina (GBP)</option>
    </select>

    <label>Para:</label>
    <select name="destino" required>
        <option value="BRL">Real Brasileiro (BRL)</option>
        <option value="USD">Dólar Americano (USD)</option>
        <option value="EUR">Euro (EUR)</option>
        <option value="GBP">Libra Esterlina (GBP)</option>
    </select>

    <button type="submit">Consultar e Salvar</button>
</form>

<hr>

<h3>Seu Histórico de Consultas</h3>
<table border="1" width="100%">
    <tr>
        <th>Data da Consulta</th>
        <th>Moeda de Origem</th>
        <th>Moeda de Destino</th>
        <th>Valor da Taxa</th>
    </tr>
    @foreach($historico as $item)
    <tr>
        <td>{{ date('d/m/Y H:i:s', strtotime($item->data_consulta)) }}</td>
        <td>{{ $item->moeda_origem }}</td>
        <td>{{ $item->moeda_destino }}</td>
        <td>{{ number_format($item->valor_taxa, 4, ',', '.') }}</td>
    </tr>
    @endforeach
</table>