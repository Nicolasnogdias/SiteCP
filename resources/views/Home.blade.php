<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Campeonato Paulista</title>
    <link href="{{ asset('build/assets/styles.css') }}"  rel="stylesheet" >
</head>
<body> 
<header>
    <h1 class="principal">Campeonato Paulista 2025</h1>
</header>
    <div class="banner">
        <img src="{{ asset('build/assets/img/paulista.png') }}" alt="paulista">
    </div>
<div class="banner">
    <h1 class="secundário">O campeão do campeonato paulista 2025 foi o Corinthinas</h1>

    <img src="{{ asset('build/assets/img/champ.jpg') }}" alt="Campeão">

    <h1 class="titulo">Classificação do Campeonato Paulista 2025</h1>

    <table class="tabela">
        <tr>
            <th>Time</th>
            <th>Pontos</th>
        </tr>
        <tr>
            <td>Palmeiras</td>
            <td>23</td>
        </tr>
        <tr>
            <td>São Paulo</td>
            <td>21</td>
        </tr>
        <tr>
            <td>Corinthians</td>
            <td>18</td>
        </tr>
        <tr>
            <td>Santos</td>
            <td>17</td>
        </tr>
    </table>

</div><br><br>
<form class="form" method="post">
        <label for="nome">Nome:</label>
        <input type="text" id="nome" name="nome" required><br><br>

        <label for="email">E-mail:</label>
        <input type="email" id="email" name="email" required><br><br>

        <label for="mensagem">Mensagem:</label><br>
        <textarea id="mensagem" name="mensagem" rows="4" required></textarea><br><br>

        <button type="submit">Enviar</button>
    </form>

</body>
</html>