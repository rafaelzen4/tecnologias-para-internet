<?php
require __DIR__.'/../includes/bootstrap.php'; require __DIR__.'/../includes/listagem.php';
$pdo=banco(); $q=campo($_GET,'q'); $categoria=campo($_GET,'categoria'); $ordem=campo($_GET,'ordem');
$ordens=['az'=>'nome ASC, id ASC','za'=>'nome DESC, id DESC','recentes'=>'id DESC','antigos'=>'id ASC'];
if(!isset($ordens[$ordem])) $ordem='az';
if(!in_array($categoria,categorias(),true)) $categoria='';
$where=' WHERE 1=1'; $params=[];
if($q!=='') { $where.=' AND nome LIKE :q'; $params[':q']='%'.$q.'%'; }
if($categoria!=='') { $where.=' AND categoria = :categoria'; $params[':categoria']=$categoria; }
[$registros,$total,$pagina,$paginas]=paginar($pdo,'FROM cursos',$where,$params,'SELECT id,nome,categoria,carga_horaria',$ordens[$ordem]);
$base='../'; $titulo='Cursos'; require __DIR__.'/../includes/header.php'; ?>
<div class="eyebrow">Administração / 01</div><div class="head"><div><h1>Cursos temporais</h1><p>Gerencie o catálogo acadêmico da Cronos.</p></div><a class="btn" href="formulario.php">+ Novo curso</a></div>
<section class="panel"><form class="filters" method="get"><label>Pesquisar nome<input name="q" value="<?= e($q) ?>" placeholder="Ex.: Quântica"></label><label>Categoria<select name="categoria"><option value="">Todas</option><?php opcoes(mapa(categorias()),$categoria); ?></select></label><label>Ordenação<select name="ordem"><?php opcoes(ordenacoes(),$ordem); ?></select></label><button>Buscar</button></form><p class="muted"><?= e($total) ?> registro(s) · 5 por página · <a href="index.php">Limpar filtros</a></p><div class="scroll"><table><thead><tr><th>ID</th><th>Curso</th><th>Categoria</th><th>Horas</th><th>Ações</th></tr></thead><tbody>
<?php foreach($registros as $r): ?><tr><td><?= e($r['id']) ?></td><td><?= e($r['nome']) ?></td><td><?= e($r['categoria']) ?></td><td><?= e($r['carga_horaria']) ?></td><td class="tableactions"><a href="formulario.php?id=<?= e($r['id']) ?>">Editar</a><a href="excluir.php?id=<?= e($r['id']) ?>">Excluir</a></td></tr><?php endforeach; ?>
<?php if(!$registros): ?><tr><td colspan="5">Nenhum curso encontrado.</td></tr><?php endif; ?></tbody></table></div><?php paginacao($pagina,$paginas,['q'=>$q,'categoria'=>$categoria,'ordem'=>$ordem]); ?></section>
<?php require __DIR__.'/../includes/footer.php'; ?>
