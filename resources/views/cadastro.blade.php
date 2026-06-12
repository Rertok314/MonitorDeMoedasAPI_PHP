<h1>Monitor de Moedas - Cadastro</h1>
<form method="POST" action="/cadastro">
    @csrf
    <input type="text" name="nome" placeholder="Nome completo" required>
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Cadastrar</button>
</form>
<br>
<a href="/login">Já tenho uma conta</a>