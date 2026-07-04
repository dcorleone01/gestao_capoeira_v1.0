<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ficha_Docente_<?php echo e($docente->nome); ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #000; background: #fff; padding: 20px; font-size: 14px; line-height: 1.5; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; font-size: 24px; text-transform: uppercase; letter-spacing: 1px; }
        .header p { margin: 5px 0 0 0; color: #555; }
        .section-title { font-weight: bold; text-transform: uppercase; background: #eee; padding: 6px; margin: 20px 0 10px 0; border-left: 4px solid #000; font-size: 13px; }
        .grid { display: table; width: 100%; table-layout: fixed; margin-bottom: 10px; }
        .row { display: table-row; }
        .cell { display: table-cell; padding: 8px; border: 1px solid #ddd; vertical-align: top; }
        label { font-size: 11px; text-transform: uppercase; color: #666; display: block; margin-bottom: 4px; font-weight: bold; }
        .val { font-size: 14px; font-weight: 500; }
        .footer-signatures { margin-top: 80px; width: 100%; display: table; }
        .sig-block { display: table-cell; width: 50%; text-align: center; padding: 0 20px; }
        .line { border-top: 1px solid #000; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>SISTEMA CAPOEIRANDO!</h1>
        <h2 style="margin: 5px 0; font-size: 16px;">FICHA CADASTRAL DE DOCENTE / INSTRUTOR</h2>
        <p>Emitido em: <?php echo e(date('d/m/Y H:i')); ?></p>
    </div>

    <div class="section-title">1. Informações Pessoais</div>
    <div class="grid">
        <div class="row">
            <div class="cell" style="width: 50%;"><label>Nome Completo</label><div class="val"><?php echo e($docente->nome); ?></div></div>
            <div class="cell" style="width: 25%;"><label>Apelido</label><div class="val"><?php echo e($docente->apelido ?? '-'); ?></div></div>
            <div class="cell" style="width: 25%;"><label>Data de Nascimento</label><div class="val"><?php echo e(date('d/m/Y', strtotime($docente->nascimento))); ?></div></div>
        </div>
    </div>
    <div class="grid">
        <div class="row">
            <div class="cell" style="width: 35%;"><label>Celular</label><div class="val"><?php echo e($docente->celular); ?></div></div>
            <div class="cell" style="width: 65%;"><label>E-mail</label><div class="val"><?php echo e($docente->email ?? '-'); ?></div></div>
        </div>
    </div>

    <div class="section-title">2. Dados Técnicos e Histórico</div>
    <div class="grid">
        <div class="row">
            <div class="cell" style="width: 33%;"><label>Graduação / Titulação</label><div class="val" style="font-weight: bold;"><?php echo e($docente->graduacao); ?></div></div>
            <div class="cell" style="width: 34%;"><label>Unidade sob Responsabilidade</label><div class="val"><?php echo e($docente->unidade_responsavel); ?></div></div>
            <div class="cell" style="width: 33%;"><label>Tempo de Prática</label><div class="val"><?php echo e($docente->tempo_pratica ?? '-'); ?></div></div>
        </div>
    </div>
    <div class="grid">
        <div class="row">
            <div class="cell"><label>Observações / Notas Curriculares</label><div class="val" style="min-height: 60px;"><?php echo e($docente->observacoes ?? 'Nada declarado.'); ?></div></div>
        </div>
    </div>

    <div class="footer-signatures">
        <div class="row">
            <div class="sig-block">
                <div class="line"></div>
                <p style="font-size: 11px; margin: 0;">Assinatura do Docente</p>
            </div>
            <div class="sig-block">
                <div class="line"></div>
                <p style="font-size: 11px; margin: 0;">Direção Geral / Supervisão</p>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/docentes/print.blade.php ENDPATH**/ ?>