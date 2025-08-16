<?php
// index.php
// Guía interactiva de Git (separado: index + css + js)
// Requiere PHP 7+. Coloca css/style.css y js/app.js en subcarpetas css/ y js/

session_start();

$feedback = '';
$showResult = false;
$name = '';
$action = '';
$commandOutput = '';
$errorsServer = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Reset quiz
    if (isset($_POST['reset_quiz'])) {
        unset($_SESSION['quiz_taken'], $_SESSION['quiz_score']);
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }

    // Determinar qué formulario se envió
    if (isset($_POST['form']) && $_POST['form'] === 'command') {
        $name = trim($_POST['name'] ?? '');
        $action = $_POST['action'] ?? '';

        if ($name === '') {
            $errorsServer[] = 'El nombre es requerido.';
        }

        // Validaciones por acción
        if ($action === 'add') {
            $target = trim($_POST['target'] ?? '');
            if ($target === '')
                $errorsServer[] = 'Debes indicar el archivo o patrón a agregar (ej: . o src/*).';
            if (empty($errorsServer)) {
                $commandOutput = "git add {$target}";
                $feedback = "Hola {$name}, el comando para preparar (stage) tus cambios es:";
                $showResult = true;
            }
        } elseif ($action === 'commit') {
            $message = trim($_POST['message'] ?? '');
            if ($message === '')
                $errorsServer[] = 'Debes escribir un mensaje de commit.';
            if (empty($errorsServer)) {
                $m = str_replace("'", "\\'", $message);
                $commandOutput = "git commit -m '{$m}'";
                $feedback = "Hola {$name}, recuerda que los mensajes de commit deben ser cortos y descriptivos. El comando es:";
                $showResult = true;
            }
        } elseif ($action === 'push') {
            $remote = trim($_POST['remote'] ?? 'origin');
            $branch = trim($_POST['branch'] ?? 'main');
            if ($remote === '')
                $remote = 'origin';
            if ($branch === '')
                $branch = 'main';
            if (empty($errorsServer)) {
                $commandOutput = "git push {$remote} {$branch}";
                $feedback = "Hola {$name}, este comando envía tus commits al remoto especificado:";
                $showResult = true;
            }
        } elseif ($action === 'status') {
            $commandOutput = "git status";
            $feedback = "El comando para ver el estado actual de tu copia de trabajo es:";
            $showResult = true;
        } elseif ($action === 'clone') {
            $repo = trim($_POST['repo'] ?? '');
            if ($repo === '')
                $errorsServer[] = 'Debes pegar la URL del repositorio para clonar.';
            if (empty($errorsServer)) {
                $commandOutput = "git clone {$repo}";
                $feedback = "Este comando clona un repositorio remoto a tu máquina local:";
                $showResult = true;
            }
        } else {
            $errorsServer[] = 'Acción no válida.';
        }
    }

    // Quiz form
    if (isset($_POST['form']) && $_POST['form'] === 'quiz') {
        $score = 0;
        $q1 = $_POST['q1'] ?? '';
        $q2 = $_POST['q2'] ?? '';
        $q3 = $_POST['q3'] ?? '';
        if ($q1 === 'b')
            $score++;
        if ($q2 === 'a')
            $score++;
        if ($q3 === 'c')
            $score++;
        $_SESSION['quiz_score'] = $score;
        $_SESSION['quiz_taken'] = true;
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?><!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Guía básica de Git — Interactiva</title>

    <!-- Bootstrap 5 (CDN) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <!-- App CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <header class="brand-bar">
        <div class="container d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <div class="logo h4 mb-0">Guía Git <small class="d-block" style="font-size:0.6rem">Interáctiva —
                        Básicos</small></div>
                <div class="text-white-50 small">Aprende add · commit · push</div>
            </div>
            <div class="text-end text-white-50 small">Estilo corporativo • Demo</div>
        </div>
    </header>

    <main class="container my-5">
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="card shadow-sm p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h3 class="mb-1">Introducción rápida a Git</h3>
                            <p class="text-muted mb-0">Sigue los pasos básicos con ejemplos interactivos. Rellena el
                                formulario para ver el comando y la explicación.</p>
                        </div>
                        <div class="text-end">
                            <small class="text-muted">Nivel: Principiante</small>
                        </div>
                    </div>

                    <!-- Carousel -->
                    <div id="gitCarousel" class="carousel slide mb-4" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="https://images.unsplash.com/photo-1555949963-aa79dcee9810?q=80&w=1400&auto=format&fit=crop"
                                    class="d-block w-100 rounded" alt="Terminal con git">
                                <div class="carousel-caption d-none d-md-block text-start">
                                    <h5>Terminal y comandos</h5>
                                    <p>Practica comandos básicos en tu terminal.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="https://images.unsplash.com/photo-1515879218367-8466d910aaa4?q=80&w=1400&auto=format&fit=crop"
                                    class="d-block w-100 rounded" alt="Equipo colaborando">
                                <div class="carousel-caption d-none d-md-block text-start">
                                    <h5>Trabajo colaborativo</h5>
                                    <p>Git facilita el trabajo en equipo y el control de versiones.</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="https://images.unsplash.com/photo-1519389950473-47ba0277781c?q=80&w=1400&auto=format&fit=crop"
                                    class="d-block w-100 rounded" alt="Diagrama flujo git">
                                <div class="carousel-caption d-none d-md-block text-start">
                                    <h5>Flujo básico</h5>
                                    <p>Entiende el flujo: editar → add → commit → push.</p>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#gitCarousel"
                            data-bs-slide="prev">
                            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Anterior</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#gitCarousel"
                            data-bs-slide="next">
                            <span class="carousel-control-next-icon" aria-hidden="true"></span>
                            <span class="visually-hidden">Siguiente</span>
                        </button>
                    </div>

                    <!-- Formulario interactivo -->
                    <form id="commandForm" method="post" novalidate>
                        <input type="hidden" name="form" value="command">
                        <div class="mb-3">
                            <label for="name" class="form-label">Tu nombre</label>
                            <input id="name" name="name" type="text" class="form-control" placeholder="Ej: Ana"
                                value="<?= htmlspecialchars($name) ?>">
                            <div class="invalid-feedback">Por favor ingresa tu nombre.</div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Selecciona la acción</label>
                            <select id="action" name="action" class="form-select">
                                <option value="add">git add (preparar archivos)</option>
                                <option value="commit">git commit (guardar cambios)</option>
                                <option value="push">git push (enviar cambios)</option>
                                <option value="status">git status (ver estado)</option>
                                <option value="clone">git clone (clonar repositorio)</option>
                            </select>
                        </div>

                        <div id="field-add" class="mb-3 action-field">
                            <label class="form-label">Archivo / patrón a agregar</label>
                            <input id="target" name="target" type="text" class="form-control"
                                placeholder="Ej: .   o   src/*">
                            <div class="invalid-feedback">Indica el archivo o patrón (ej: . para todo).</div>
                        </div>

                        <div id="field-commit" class="mb-3 action-field" style="display:none">
                            <label class="form-label">Mensaje de commit</label>
                            <input id="message" name="message" type="text" class="form-control"
                                placeholder="Mensaje corto y descriptivo">
                            <div class="invalid-feedback">Escribe un mensaje para el commit.</div>
                        </div>

                        <div id="field-push" class="mb-3 action-field" style="display:none">
                            <div class="row g-2">
                                <div class="col-md-6"><label class="form-label">Remoto (remote)</label><input
                                        id="remote" name="remote" type="text" class="form-control" value="origin"></div>
                                <div class="col-md-6"><label class="form-label">Rama (branch)</label><input id="branch"
                                        name="branch" type="text" class="form-control" value="main"></div>
                            </div>
                        </div>

                        <div id="field-clone" class="mb-3 action-field" style="display:none">
                            <label class="form-label">URL del repositorio</label>
                            <input id="repo" name="repo" type="url" class="form-control"
                                placeholder="https://github.com/usuario/repositorio.git">
                            <div class="invalid-feedback">Pega la URL completa del repositorio.</div>
                        </div>

                        <div class="d-flex gap-2">
                            <button id="submitBtn" class="btn btn-primary" type="submit"><i
                                    class="bi bi-terminal-fill"></i> Generar comando</button>
                            <button type="button" id="resetBtn" class="btn btn-outline-secondary">Limpiar</button>
                            <button type="button" id="helpBtn" class="btn btn-outline-info ms-auto"
                                data-bs-toggle="modal" data-bs-target="#helpModal">
                                <i class="bi bi-question-circle"></i> Ayuda rápida
                            </button>
                        </div>

                        <?php if (!empty($errorsServer)): ?>
                            <div class="mt-3 alert alert-danger">
                                <ul class="mb-0">
                                    <?php foreach ($errorsServer as $e): ?>
                                        <li><?= htmlspecialchars($e) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        <?php endif; ?>

                    </form>

                    <!-- Resultado del servidor -->
                    <div id="serverResultArea" class="mt-4" style="<?= $showResult ? '' : 'display:none' ?>">
                        <?php if ($showResult): ?>
                            <h5 class="feature-title">Resultado</h5>
                            <p class="mb-2 text-muted"><?= htmlspecialchars($feedback) ?></p>
                            <div class="d-flex gap-2 align-items-start">
                                <div class="flex-grow-1 cmd-box"><code
                                        id="cmdTextServer"><?= htmlspecialchars($commandOutput) ?></code></div>
                                <div>
                                    <button class="btn btn-outline-light copy-btn" id="copyCmdServer"
                                        title="Copiar comando"><i class="bi bi-clipboard"></i> Copiar</button>
                                </div>
                            </div>
                            <p class="small text-muted mt-2">Consejo: antes de hacer <code>git push</code> puedes ejecutar
                                <code>git status</code> y <code>git log --oneline -5</code> para verificar.
                            </p>
                        <?php endif; ?>
                    </div>

                </div>

                <!-- Pequeña tarjeta con explicación de los pasos -->
                <div class="card shadow-sm p-3 mt-4">
                    <h6 class="mb-2">Explicación rápida</h6>
                    <ul class="mb-0">
                        <li><strong>git add &lt;archivo&gt;</strong> — Prepara los archivos modificados para incluirlos
                            en el próximo commit (staging area).</li>
                        <li><strong>git commit -m "mensaje"</strong> — Crea un commit en tu historial local con los
                            cambios preparados.</li>
                        <li><strong>git push origin main</strong> — Envía (sube) tus commits locales al repositorio
                            remoto y rama especificada.</li>
                    </ul>
                </div>

            </div> <!-- col-lg-7 -->

            <div class="col-lg-5">
                <div class="card shadow-sm p-4 mb-3">
                    <h5 class="mb-3">Mini-quiz: ¿lo entendiste?</h5>
                    <?php if (!empty($_SESSION['quiz_taken'])): ?>
                        <div class="alert alert-info">Has respondido el quiz. Puntuación:
                            <strong><?= intval($_SESSION['quiz_score']) ?>/3</strong>
                        </div>
                        <form method="post"><button class="btn btn-sm btn-outline-primary" name="reset_quiz"
                                type="submit">Volver a intentar</button></form>
                    <?php else: ?>
                        <form id="quizForm" method="post" novalidate>
                            <input type="hidden" name="form" value="quiz">
                            <div class="mb-3">
                                <label class="form-label">1. ¿Qué hace <code>git add .</code>?</label>
                                <div>
                                    <div><input type="radio" id="q1a" name="q1" value="a"> <label for="q1a">Sube los
                                            archivos a GitHub.</label></div>
                                    <div><input type="radio" id="q1b" name="q1" value="b"> <label for="q1b">Prepara los
                                            archivos para el próximo commit.</label></div>
                                    <div><input type="radio" id="q1c" name="q1" value="c"> <label for="q1c">Borra
                                            archivos</label></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">2. ¿Cuál es el objetivo de <code>git commit</code>?</label>
                                <div>
                                    <div><input type="radio" id="q2a" name="q2" value="a"> <label for="q2a">Guardar un
                                            snapshot en tu historial local.</label></div>
                                    <div><input type="radio" id="q2b" name="q2" value="b"> <label for="q2b">Enviar cambios a
                                            producción automáticamente.</label></div>
                                    <div><input type="radio" id="q2c" name="q2" value="c"> <label for="q2c">Crear una nueva
                                            rama remota</label></div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">3. ¿Qué hace <code>git push origin main</code>?</label>
                                <div>
                                    <div><input type="radio" id="q3a" name="q3" value="a"> <label for="q3a">Inicializa git
                                            en el proyecto.</label></div>
                                    <div><input type="radio" id="q3b" name="q3" value="b"> <label for="q3b">Crea un nuevo
                                            commit vacío.</label></div>
                                    <div><input type="radio" id="q3c" name="q3" value="c"> <label for="q3c">Envía tus
                                            commits locales a la rama main en el remoto llamado origin.</label></div>
                                </div>
                            </div>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-success">Enviar respuestas</button>
                            </div>
                        </form>
                    <?php endif; ?>

                    <hr>
                    <h6 class="mb-2">Recursos rápidos</h6>
                    <ul class="small mb-0">
                        <li>Documentación oficial: <strong>git-scm.com</strong> (busca "Pro Git book").</li>
                        <li>GitHub Guides: busca "GitHub Hello World" para ejercicios paso a paso.</li>
                        <li>Cheat sheet: busca "git cheat sheet" para una referencia rápida de comandos.</li>
                    </ul>
                    <div class="mt-3">
                        <button class="btn btn-outline-secondary btn-sm" id="openResourcesBtn" data-bs-toggle="modal"
                            data-bs-target="#resourcesModal">
                            Ver recursos y atajos
                        </button>
                    </div>
                </div>

                <div class="card shadow-sm p-3">
                    <h6 class="mb-2">Copiar comandos</h6>
                    <p class="small text-muted">Genera comandos desde el formulario o usa los ejemplos:</p>
                    <div class="d-grid gap-2">
                        <button id="exampleAdd" class="btn btn-outline-primary">Ejemplo: git add .</button>
                        <button id="exampleCommit" class="btn btn-outline-primary">Ejemplo: git commit -m
                            "Init"</button>
                        <button id="examplePush" class="btn btn-outline-primary">Ejemplo: git push origin main</button>
                    </div>
                </div>

            </div> <!-- col-lg-5 -->
        </div>

        <footer class="mt-5 text-center">
            <small>Ejemplo educativo — este archivo no ejecuta operaciones reales de Git.</small>
        </footer>
    </main>

    <!-- Help Modal -->
    <div class="modal fade" id="helpModal" tabindex="-1" aria-labelledby="helpModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="helpModalLabel">Ayuda rápida: flujo básico</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <h6>Paso 1 — Preparar cambios</h6>
                    <p>Modificas archivos en tu proyecto y ejecutas <code>git add &lt;archivo&gt;</code> para moverlos
                        al
                        área de staging.</p>
                    <img src="https://images.unsplash.com/photo-1555949963-aa79dcee9810?q=80&w=1200&auto=format&fit=crop"
                        class="img-fluid rounded mb-3" alt="terminal">

                    <h6>Paso 2 — Commit</h6>
                    <p>Cuando estés listo, ejecuta <code>git commit -m "mensaje"</code>. Esto crea un snapshot en el
                        historial local.</p>

                    <h6>Paso 3 — Enviar</h6>
                    <p>Finalmente, <code>git push origin main</code> envía tus commits locales al remoto y rama
                        indicados.</p>

                    <hr>
                    <h6>Atajos y buenas prácticas</h6>
                    <ul>
                        <li>Haz commits frecuentes y con mensajes claros.</li>
                        <li>Usa ramas para features/bugfixes y merge cuando estén listos.</li>
                        <li>Antes de push, siempre revisa <code>git status</code> y <code>git log --oneline -5</code>.
                        </li>
                    </ul>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Resources Modal -->
    <div class="modal fade" id="resourcesModal" tabindex="-1" aria-labelledby="resourcesModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="resourcesModalLabel">Recursos y cheat-sheet</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <h6>Enlaces recomendados</h6>
                    <ul>
                        <li><strong>git-scm.com</strong> — Documentación oficial y el libro "Pro Git".</li>
                        <li><strong>GitHub Guides</strong> — Guías prácticas para principiantes.</li>
                        <li><strong>Atajos</strong> — <code>git status</code>, <code>git add -p</code>,
                            <code>git log --oneline</code>.</li>
                    </ul>

                    <h6>Cheat-sheet esencial</h6>
                    <pre class="small bg-light p-2 rounded">
git init
git clone &lt;url&gt;
git status
git add &lt;file|.&gt;
git commit -m "mensaje"
git push &lt;remote&gt; &lt;branch&gt;
git pull
git branch
git checkout -b feature/x
            </pre>

                    <p class="small text-muted">Busca los recursos en tu navegador preferido (ej. "Pro Git book",
                        "GitHub Hello World").</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS (Popper incluido) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <!-- App JS -->
    <script src="js/app.js"></script>
</body>

</html> 