<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <script src="http://[::1]:5173/resources/js/color-modes.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    
    @vite("resources/css/index/index.css")
    @vite("resources/js/index/index.js")
</head>

<body >
    

    <div class="terminal">
        <div class="terminal-line">
            <span>root</span>@<span>game</span>:
            <span>~</span>$<span> play --help</span>
        </div>
        <div class="terminal-output">
            Play:
            <br>
            Uso: play [modo] [dificuldade]
            <br>
            Modos:
            <br>
            -c, --classic Modo clássico
            <br>
            Opções:
            <br>
            -e, --easy Dificuldade fácil
            <br>
            -m, --medium Dificuldade média
            <br>
            -h, --hard Dificuldade difícil
        </div>
        <div class="terminal-line">
            <span>root</span>@<span>game</span>:
            <span>~</span>$
            <input id="userInput" autocomplete="off" class="terminal-input" type="text">
        </div>
    </div>

    <div class="theme-selectors" style=" position: fixed;bottom: 0;left: 0;">
      <button
        type="button"
        class=" btn btn-light align-items-center"
        data-bs-theme-value="light"
        aria-pressed="false"
      >
        Light
      </button>
    
      <button
        type="button"
        class=" btn btn-dark align-items-center active"
        data-bs-theme-value="dark"
        aria-pressed="true"
      >
        Dark
      </button>
    </div>

</body>

</html>
