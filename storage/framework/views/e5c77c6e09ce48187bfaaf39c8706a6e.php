<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Diario_Aula_<?php echo e(date('d_m_Y', strtotime($diario->data_aula))); ?></title>
    <style>
        body { font-family: 'Arial', sans-serif; color: #000; background: #fff; padding: 20px; font-size: 14px; line-height: 1.6; }
        .header { text-align: center; border-bottom: 2px solid #000; padding-bottom: 15px; margin-bottom: 25px; }
        .header h1 { margin: 0; font-size: 22px; text-transform: uppercase; letter-spacing: 1px; }
        .header h2 { margin: 5px 0; font-size: 15px; color: #333; font-weight: normal; }
        .header p { margin: 5px 0 0 0; font-size: 12px; color: #555; }
        .section-title { font-weight: bold; text-transform: uppercase; background: #eee; padding: 6px; margin: 20px 0 10px 0; border-left: 4px solid #000; font-size: 12px; }
        .grid { display: table; width: 100%; table-layout: fixed; margin-bottom: 10px; }
        .row { display: table-row; }
        .cell { display: table-cell; padding: 8px; border: 1px solid #ddd; vertical-align: top; }
        label { font-size: 10px; text-transform: uppercase; color: #555; display: block; margin-bottom: 4px; font-weight: bold; }
        .val { font-size: 14px; font-weight: 500; }
        .content-box { border: 1px solid #ddd; padding: 12px; min-height: 90px; background: #fafafa; font-size: 14px; white-space: pre-wrap; }
        .footer-signatures { margin-top: 60px; width: 100%; display: table; }
        .sig-block { display: table-cell; width: 50%; text-align: center; padding: 0 30px; }
        .line { border-top: 1px solid #000; margin-bottom: 5px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>SISTEMA BERIMBAU</h1>
        <h2>RELATÓRIO PEDAGÓGICO - DIÁRIO DE AULA</h2>
        <p>Documento emitido em: <?php echo e(date('d/m/Y H:i')); ?></p>
    </div>

    <div class="section-title">1. Informações Gerais da Aula</div>
    <div class="grid">
        <div class="row">
            <div class="cell" style="width: 25%;"><label>Data da Aula</label><div class="val"><?php echo e(date('d/m/Y', strtotime($diario->data_aula))); ?></div></div>
            <div class="cell" style="width: 50%;"><label>Turma / Unidade</label><div class="val"><?php echo e($diario->turma_unidade); ?></div></div>
            <div class="cell" style="width: 25%;"><label>Alunos Presentes</label><div class="val"><?php echo e($diario->total_alunos); ?></div></div>
        </div>
    </div>
    <div class="grid">
        <div class="row">
            <div class="cell"><label>Docente Responsável pelo Lançamento</label><div class="val"><?php echo e($diario->user->name); ?> (<?php echo e(ucfirst($diario->user->nivel)); ?>)</div></div>
        </div>
    </div>

    <div class="section-title">2. Conteúdo Programático Ministrado</div>
    <div class="content-box" style="min-height: 40px; font-weight: bold;"><?php echo e($diario->conteudo); ?></div>

    <div class="section-title">3. Observações e Notas de Evolução</div>
    <div class="content-box"><?php echo e($diario->observacoes ?? 'Nenhuma observação ou ocorrência foi registrada para esta aula.'); ?></div>

    <div class="footer-signatures">
        <div class="row">
            <div class="sig-block">
                <div class="line"></div>
                <p style="font-size: 11px; margin: 0;">Assinatura do Mestre / Docente</p>
            </div>
            <div class="sig-block">
                <div class="line"></div>
                <p style="font-size: 11px; margin: 0;">Coordenação Pedagógica / Direção</p>
            </div>
        </div>
    </div>

    <script>
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html><?php /**PATH C:\apps\laravel\gestao_capoeira\resources\views/diarios/print.blade.php ENDPATH**/ ?>