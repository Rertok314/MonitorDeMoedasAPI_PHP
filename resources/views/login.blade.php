<h1>Monitor de Moedas - Login</h1>
<form method="POST" action="/login">
    @csrf
    <input type="email" name="email" placeholder="E-mail" required>
    <input type="password" name="senha" placeholder="Senha" required>
    <button type="submit">Entrar</button>
</form>
<br>
<a href="/cadastro">Criar uma nova conta</a>